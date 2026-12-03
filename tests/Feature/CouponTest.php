<?php

namespace Tests\Feature;

use App\Exceptions\InvalidCouponException;
use App\Livewire\Elements\ProductsList;
use App\Livewire\Pages\OrderPage;
use App\Models\Coupon;
use App\Models\DeliveryAddress;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Services\CartService;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class CouponTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PermissionSeeder::class);
    }

    private function percent(int $value, array $attributes = []): Coupon
    {
        return Coupon::create(['code' => 'promo' . $value, 'type' => 'percentage', 'value' => $value, ...$attributes]);
    }

    private function client(string $whatsapp = '+22670000000'): User
    {
        return User::factory()->create(['phone' => $whatsapp])->assignRole('Client');
    }

    /**
     * Checkout step with a 10 000 FCFA cart, delivery in a 1 000 FCFA zone.
     * Logged in as a new client account, unless one is given or $guest is true.
     */
    private function checkout(string $whatsapp = '+22670000000', bool $delivery = true, ?User $user = null, bool $guest = false): Testable
    {
        $this->app['auth']->forgetGuards();
        session()->forget(CartService::SESSION_KEY);
        if (! $guest) {
            $this->actingAs($user ?? $this->client($whatsapp));
        }
        app(CartService::class)->add(Product::factory()->create(['price' => 10000]));
        $zone = DeliveryAddress::firstOrCreate(['name' => 'Ouaga 2000'], ['fee' => 1000]);

        return Livewire::test(ProductsList::class)
            ->call('set_step_number')
            ->assertSet('step_number', 2)
            ->set('customer_name', 'Awa')
            ->set('customer_whatsapp', $whatsapp)
            ->set('fulfillment', $delivery ? 'delivery' : 'pickup')
            ->set('delivery_address_id', $delivery ? $zone->id : null);
    }

    private function paidOrderWith(Coupon $coupon, string $whatsapp = '+22670000000', ?User $user = null): Order
    {
        return Order::factory()->create([
            'user_id' => $user?->id,
            'coupon_id' => $coupon->id,
            'coupon_code' => $coupon->code,
            'customer_whatsapp' => $whatsapp,
            'paid_at' => now(),
        ]);
    }

    public function test_guest_must_log_in_to_use_a_code(): void
    {
        $this->percent(10);

        $this->checkout(guest: true)
            ->assertSee('Vous avez un code promo ?')
            ->assertDontSeeHtml('wire:model="coupon_input"')
            ->set('coupon_input', 'PROMO10')
            ->call('applyCoupon')
            ->assertHasErrors('coupon_input')
            ->assertSee('Connectez-vous ou créez un compte pour utiliser un code promo.')
            ->assertSet('coupon_code', null);
    }

    public function test_checkout_refuses_a_code_without_an_account(): void
    {
        $this->percent(10);
        $cart = app(CartService::class)->add(Product::factory()->create(['price' => 10000]));

        try {
            app(CartService::class)->checkout($cart, [
                'customer_name' => 'Awa',
                'customer_whatsapp' => '+22670000000',
                'fulfillment' => 'pickup',
                'coupon_code' => 'PROMO10',
            ]);
            $this->fail('A guest must not get a promo code discount.');
        } catch (InvalidCouponException $e) {
            $this->assertStringContainsString('Connectez-vous', $e->getMessage());
        }

        $this->assertSame(0, Order::count());
    }

    public function test_guest_is_sent_to_log_in_then_back_to_the_shop(): void
    {
        $this->checkout(guest: true)
            ->call('loginForCoupon')
            ->assertRedirect(route('auth.login.view'));
        $this->assertSame(route('shop'), session('url.intended'));

        $client = $this->client();
        $this->post(route('auth.login.attempt'), ['email' => $client->email, 'password' => 'password'])
            ->assertRedirect(route('shop'));
    }

    public function test_login_without_intended_page_still_goes_to_the_profile(): void
    {
        $client = $this->client();

        $this->post(route('auth.login.attempt'), ['email' => $client->email, 'password' => 'password'])
            ->assertRedirect('/profile');
    }

    public function test_once_per_customer_also_blocks_the_same_account_with_another_number(): void
    {
        $coupon = $this->percent(10, ['once_per_customer' => true]);
        $client = $this->client('+22670000000');
        $this->paidOrderWith($coupon, '+22670000000', $client);

        $this->checkout('+22674444444', user: $client)
            ->set('coupon_input', 'PROMO10')
            ->call('applyCoupon')
            ->assertHasErrors('coupon_input')
            ->assertSee('Vous avez déjà utilisé ce code promo');
    }

    public function test_percentage_code_discounts_the_products(): void
    {
        $this->percent(10);

        $component = $this->checkout()
            ->set('coupon_input', ' Promo10 ')
            ->call('applyCoupon')
            ->assertHasNoErrors()
            ->assertSet('coupon_code', 'PROMO10');

        $this->assertSame(1000, $component->get('discount'));
        $this->assertSame(10000, $component->get('orderTotal'));

        $component->call('placeOrder')->assertHasNoErrors()->assertRedirect(Order::sole()->trackingUrl());

        $order = Order::sole();
        $this->assertSame(10000, $order->subtotal);
        $this->assertSame(1000, $order->delivery_fee);
        $this->assertSame(1000, $order->discount);
        $this->assertSame(10000, $order->total);
        $this->assertSame('PROMO10', $order->coupon_code);
    }

    public function test_free_delivery_code_cancels_the_delivery_fee_only(): void
    {
        Coupon::create(['code' => 'LIVOFFERTE', 'type' => 'free_delivery']);

        $this->checkout()
            ->set('coupon_input', 'livofferte')
            ->call('applyCoupon')
            ->call('placeOrder')
            ->assertHasNoErrors();

        $order = Order::sole();
        $this->assertSame(1000, $order->delivery_fee);
        $this->assertSame(1000, $order->discount);
        $this->assertSame(10000, $order->total);

        $pickup = $this->checkout('+22671111111', delivery: false)
            ->set('coupon_input', 'LIVOFFERTE')
            ->call('applyCoupon')
            ->assertSee('Ce code offre la livraison');
        $this->assertSame(0, $pickup->get('discount'));
    }

    public function test_unusable_codes_are_refused(): void
    {
        Coupon::create(['code' => 'OFF', 'type' => 'percentage', 'value' => 10, 'is_active' => false]);
        Coupon::create(['code' => 'OLD', 'type' => 'percentage', 'value' => 10, 'ends_at' => now()->subMinute()]);
        Coupon::create(['code' => 'SOON', 'type' => 'percentage', 'value' => 10, 'starts_at' => now()->addDay()]);

        $expected = [
            'NOPE' => 'n’existe pas',
            'OFF' => 'n’est pas valable',
            'OLD' => 'a expiré',
            'SOON' => 'n’est pas encore actif',
        ];

        foreach ($expected as $code => $message) {
            $this->checkout()
                ->set('coupon_input', $code)
                ->call('applyCoupon')
                ->assertHasErrors('coupon_input')
                ->assertSee($message)
                ->assertSet('coupon_code', null);
        }
    }

    public function test_max_uses_only_counts_paid_orders(): void
    {
        $coupon = $this->percent(10, ['max_uses' => 1]);
        Order::factory()->create(['coupon_id' => $coupon->id, 'coupon_code' => $coupon->code, 'paid_at' => null]);

        $this->checkout()->set('coupon_input', 'PROMO10')->call('applyCoupon')->assertHasNoErrors();

        $this->paidOrderWith($coupon, '+22679999999');

        $this->checkout()->set('coupon_input', 'PROMO10')->call('applyCoupon')
            ->assertHasErrors('coupon_input')
            ->assertSee('nombre maximum d’utilisations');
    }

    public function test_once_per_customer_is_checked_with_the_whatsapp_number(): void
    {
        $coupon = $this->percent(10, ['once_per_customer' => true]);
        $this->paidOrderWith($coupon, '+22670000000');

        // Same number: the code can be applied (number not checked yet) but the order is refused.
        $this->checkout('+22670000000')
            ->set('coupon_input', 'PROMO10')->call('applyCoupon')->assertHasNoErrors()
            ->call('placeOrder')
            ->assertHasErrors('coupon_input')
            ->assertSee('Vous avez déjà utilisé ce code promo')
            ->assertSet('coupon_code', null)
            ->assertSet('step_number', 2);
        $this->assertSame(1, Order::count());

        // Another number: accepted.
        $this->checkout('+22672222222')
            ->set('coupon_input', 'PROMO10')->call('applyCoupon')
            ->call('placeOrder')
            ->assertHasNoErrors()
            ->assertRedirect();
        $this->assertSame(1000, Order::latest('id')->where('customer_whatsapp', '+22672222222')->sole()->discount);
    }

    public function test_code_used_up_before_payment_is_removed_and_nothing_is_debited(): void
    {
        config(['services.orange_money' => array_merge(config('services.orange_money'), [
            'client_id' => 'id', 'client_secret' => 'secret', 'api_key' => 'key', 'organization_id' => 'ORG',
            'merchant_msisdn' => '22675000000', 'api_username' => 'user', 'api_password' => 'pass',
        ])]);
        Http::fake([
            '*/auth/v2' => Http::response(['access_token' => 't', 'expires_in' => 3600]),
            '*' => Http::response(['status' => 'PROCESSING']),
        ]);

        $coupon = $this->percent(10, ['max_uses' => 1]);

        $this->checkout()
            ->set('coupon_input', 'PROMO10')->call('applyCoupon')
            ->call('placeOrder')
            ->assertRedirect();
        $order = Order::where('customer_whatsapp', '+22670000000')->sole();
        $this->assertSame(10000, $order->total);

        // Someone else pays with the last use meanwhile.
        $this->paidOrderWith($coupon, '+22673333333');

        $component = Livewire::test(OrderPage::class, ['order' => $order])
            ->set('otp', '123456')
            ->call('payOrder');

        $this->assertSame(0, Payment::count());
        $order->refresh();
        $this->assertSame(0, $order->discount);
        $this->assertNull($order->coupon_code);
        $this->assertSame(11000, $order->total);
        $this->assertStringContainsString('11 000 FCFA', $component->get('payment_error'));
    }

    public function test_admin_manages_coupons(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));

        $this->get(route('coupons.index'))->assertOk();

        $this->post(route('coupons.store'), [
            'code' => 'bienvenue10', 'type' => 'percentage', 'value' => 10,
            'max_uses' => 50, 'once_per_customer' => '1', 'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $coupon = Coupon::sole();
        $this->assertSame('BIENVENUE10', $coupon->code);
        $this->assertTrue($coupon->once_per_customer);

        // Same code in another case: refused.
        $this->post(route('coupons.store'), ['code' => 'Bienvenue10', 'type' => 'free_delivery'])
            ->assertSessionHasErrors('code');
        // Percentage without a value: refused.
        $this->post(route('coupons.store'), ['code' => 'VIDE', 'type' => 'percentage'])
            ->assertSessionHasErrors('value');

        $this->put(route('coupons.update', $coupon->id), ['code' => 'BIENVENUE10', 'type' => 'free_delivery', 'value' => 10])
            ->assertSessionHasNoErrors();
        $coupon->refresh();
        $this->assertSame('free_delivery', $coupon->type->value);
        $this->assertNull($coupon->value);
        $this->assertFalse($coupon->is_active);

        // Past orders keep their code and discount.
        $order = $this->paidOrderWith($coupon);
        $order->update(['discount' => 500]);
        $this->delete(route('coupons.destroy', $coupon->id));
        $this->assertSame(0, Coupon::count());
        $order->refresh();
        $this->assertNull($order->coupon_id);
        $this->assertSame('BIENVENUE10', $order->coupon_code);
        $this->assertSame(500, $order->discount);
    }

    public function test_staff_without_permission_cannot_manage_coupons(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole(Role::findOrCreate('Vendeur', 'web')));

        $this->get(route('coupons.index'))->assertForbidden();
        $this->post(route('coupons.store'), ['code' => 'TEST', 'type' => 'free_delivery'])->assertForbidden();
        $this->assertSame(0, Coupon::count());
    }
}
