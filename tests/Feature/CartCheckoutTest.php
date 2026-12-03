<?php

namespace Tests\Feature;

use App\Enums\CartStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Livewire\Elements\ProductsList;
use App\Livewire\Pages\OrderPage;
use App\Models\Cart;
use App\Models\DeliveryAddress;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function carts(): CartService
    {
        return app(CartService::class);
    }

    public function test_guest_cart_is_persisted_and_reused(): void
    {
        $product = Product::factory()->create(['price' => 1500]);

        $cart = $this->carts()->add($product);
        $this->carts()->add($product);

        $this->assertSame(session(CartService::SESSION_KEY), $cart->id);
        $this->assertSame($cart->id, $this->carts()->find()->id);
        $this->assertSame(2, $this->carts()->find()->itemsCount());
        $this->assertSame(3000, $this->carts()->find()->total());

        $this->carts()->decrement($product);
        $this->assertSame(1, $this->carts()->find()->itemsCount());

        $this->carts()->remove($product);
        $this->assertSame(0, $this->carts()->find()->itemsCount());
        $this->assertSame(1, Cart::count());
    }

    public function test_find_does_not_create_a_cart(): void
    {
        $this->assertNull($this->carts()->find());
        $this->assertSame(0, Cart::count());
    }

    public function test_guest_cart_is_attached_to_user_on_login(): void
    {
        $product = Product::factory()->create();
        $guestCart = $this->carts()->add($product);

        $user = User::factory()->create();
        $this->actingAs($user);

        $cart = $this->carts()->find();
        $this->assertSame($guestCart->id, $cart->id);
        $this->assertSame($user->id, $cart->user_id);
    }

    public function test_guest_cart_is_merged_into_existing_user_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $other = Product::factory()->create();

        $userCart = Cart::factory()->create(['user_id' => $user->id]);
        $userCart->items()->create(['product_id' => $product->id, 'quantity' => 1]);

        $guestCart = $this->carts()->add($product);
        $this->carts()->add($other);

        $this->actingAs($user);
        $cart = $this->carts()->find();

        $this->assertSame($userCart->id, $cart->id);
        $this->assertSame(2, $cart->items->firstWhere('product_id', $product->id)->quantity);
        $this->assertSame(1, $cart->items->firstWhere('product_id', $other->id)->quantity);
        $this->assertSame(CartStatus::ABANDONED, $guestCart->fresh()->status);
    }

    public function test_checkout_creates_order_with_price_snapshot(): void
    {
        $product = Product::factory()->create(['name' => 'Gâteau', 'price' => 2500]);
        $this->carts()->add($product);
        $cart = $this->carts()->add($product);

        $order = $this->carts()->checkout($cart, [
            'customer_name' => 'Awa',
            'customer_whatsapp' => '+22670000000',
            'fulfillment' => 'pickup',
        ]);

        $product->update(['price' => 9999]);

        $this->assertMatchesRegularExpression('/^LD-\d{6}-[A-Z0-9]{4}$/', $order->reference);
        $this->assertSame(OrderStatus::PENDING, $order->status);
        $this->assertSame(5000, $order->total);
        $line = $order->items()->first();
        $this->assertSame('Gâteau', $line->product_name);
        $this->assertSame(2500, $line->unit_price);
        $this->assertSame(2, $line->quantity);
        $this->assertSame(CartStatus::CONVERTED, $cart->fresh()->status);
        $this->assertNull(session(CartService::SESSION_KEY));
    }

    public function test_livewire_checkout_validates_whatsapp_and_delivery_address(): void
    {
        $product = Product::factory()->create();
        $this->carts()->add($product);

        Livewire::test(ProductsList::class)
            ->set('customer_name', 'Awa')
            ->set('customer_whatsapp', '')
            ->set('fulfillment', 'delivery')
            ->call('placeOrder')
            ->assertHasErrors(['customer_whatsapp' => 'required', 'delivery_address_id' => 'required']);

        $this->assertSame(0, Order::count());
    }

    public function test_delivery_order_includes_the_chosen_zone_fee(): void
    {
        $zone = DeliveryAddress::create(['name' => 'Ouaga 2000', 'fee' => 1000]);
        $this->carts()->add(Product::factory()->create(['price' => 2500]));

        $component = Livewire::test(ProductsList::class)
            ->set('customer_name', 'Awa')
            ->set('customer_whatsapp', '+22670000000')
            ->set('fulfillment', 'delivery')
            ->set('delivery_address_id', $zone->id);

        $this->assertSame(1000, $component->get('deliveryFee'));
        $this->assertSame(3500, $component->get('orderTotal'));

        $component->call('placeOrder')
            ->assertHasNoErrors()
            ->assertRedirect(Order::sole()->trackingUrl());

        $order = Order::sole();
        $this->assertSame(2500, $order->subtotal);
        $this->assertSame(1000, $order->delivery_fee);
        $this->assertSame(3500, $order->total);
        $this->assertSame('Ouaga 2000', $order->delivery_address);

        // The fee is copied onto the order: changing the zone later doesn't affect it.
        $zone->update(['fee' => 5000]);
        $this->assertSame(1000, $order->fresh()->delivery_fee);
    }

    public function test_switching_back_to_pickup_removes_the_delivery_fee(): void
    {
        $zone = DeliveryAddress::create(['name' => 'Tampouy', 'fee' => 1500]);
        $this->carts()->add(Product::factory()->create(['price' => 2000]));

        $component = Livewire::test(ProductsList::class)
            ->set('customer_name', 'Awa')
            ->set('customer_whatsapp', '+22670000000')
            ->set('fulfillment', 'delivery')
            ->set('delivery_address_id', $zone->id)
            ->set('fulfillment', 'pickup')
            ->assertSet('delivery_address_id', null);

        $this->assertSame(0, $component->get('deliveryFee'));

        $component->call('placeOrder')->assertHasNoErrors();

        $order = Order::sole();
        $this->assertSame(0, $order->delivery_fee);
        $this->assertSame(2000, $order->total);
        $this->assertNull($order->delivery_address);
    }

    public function test_unknown_delivery_zone_is_rejected(): void
    {
        $this->carts()->add(Product::factory()->create());

        Livewire::test(ProductsList::class)
            ->set('customer_name', 'Awa')
            ->set('customer_whatsapp', '+22670000000')
            ->set('fulfillment', 'delivery')
            ->set('delivery_address_id', '01JUNKNOWNZONE0000000000000')
            ->call('placeOrder')
            ->assertHasErrors(['delivery_address_id' => 'exists']);

        $this->assertSame(0, Order::count());
    }

    public function test_products_in_stock_are_listed_first(): void
    {
        foreach (['Abricot' => 0, 'Banane' => 5, 'Cerise' => 0, 'Datte' => 2] as $name => $stock) {
            Product::factory()->create(['name' => $name, 'stock' => $stock]);
        }

        $names = Livewire::test(ProductsList::class)->get('products')->pluck('name')->all();

        $this->assertSame(['Banane', 'Datte', 'Abricot', 'Cerise'], $names);
    }

    public function test_floating_cart_button_shows_the_item_count_on_the_shop_step(): void
    {
        $product = Product::factory()->create();

        $component = Livewire::test(ProductsList::class)
            ->assertSeeHtml('class="cart-fab"')
            ->assertDontSeeHtml('cart-fab__count');

        $component->call('addProduct', $product->id)
            ->call('addProduct', $product->id)
            ->assertSeeHtml('<span class="cart-fab__count">2</span>')
            ->assertSeeHtml('Ouvrir mon panier (2 articles)');

        // Checkout step: the cart is shown as a table, no side panel nor floating button.
        $component->call('set_step_number')
            ->assertSet('step_number', 2)
            ->assertDontSeeHtml('class="cart-fab"');
    }

    public function test_whatsapp_number_from_any_country_is_accepted_and_normalized(): void
    {
        $this->carts()->add(Product::factory()->create());

        Livewire::test(ProductsList::class)
            ->set('customer_name', 'Claire')
            ->set('customer_whatsapp', '00 33 6.12-34-56-78')
            ->set('fulfillment', 'pickup')
            ->call('placeOrder')
            ->assertHasNoErrors()
            ->assertRedirect(Order::sole()->trackingUrl());

        $this->assertSame('+33612345678', Order::sole()->customer_whatsapp);
    }

    public function test_whatsapp_number_without_country_code_is_rejected(): void
    {
        $this->carts()->add(Product::factory()->create());

        Livewire::test(ProductsList::class)
            ->set('customer_name', 'Awa')
            ->set('customer_whatsapp', '70 00 00 00')
            ->set('fulfillment', 'pickup')
            ->call('placeOrder')
            ->assertHasErrors(['customer_whatsapp' => 'regex']);

        $this->assertSame(0, Order::count());
    }

    /**
     * Configure Orange Money and fake an answer that leaves payments pending.
     * Detailed Orange Money behaviour is covered in OrangeMoneyPaymentTest.
     */
    private function fakeOrangeMoney(): void
    {
        config(['services.orange_money' => array_merge(config('services.orange_money'), [
            'client_id' => 'id', 'client_secret' => 'secret', 'api_key' => 'key', 'organization_id' => 'ORG',
            'merchant_msisdn' => '22675000000', 'api_username' => 'user', 'api_password' => 'pass',
        ])]);

        Http::fake([
            '*/auth/v2' => Http::response(['access_token' => 't', 'expires_in' => 3600]),
            '*' => Http::response(['status' => 'PROCESSING']),
        ]);
    }

    public function test_livewire_place_order_then_pay_records_pending_payment_without_otp(): void
    {
        $this->fakeOrangeMoney();
        $product = Product::factory()->create(['price' => 1000]);

        $user = User::factory()->create();

        Livewire::actingAs($user)->test(ProductsList::class)
            ->call('addProduct', $product->id)
            ->assertDispatched('cart-updated', count: 1)
            ->set('customer_name', 'Awa')
            ->set('customer_whatsapp', '+226 70 00 00 00')
            ->set('fulfillment', 'pickup')
            ->call('placeOrder')
            ->assertHasNoErrors()
            ->assertRedirect(Order::sole()->trackingUrl());

        $order = Order::sole();
        $this->assertSame('+22670000000', $order->customer_whatsapp);

        Livewire::actingAs($user)->test(OrderPage::class, ['order' => Order::sole()])
            ->assertSet('payer_phone', '70000000')
            ->set('otp', '123456')
            ->call('payOrder')
            ->assertHasNoErrors()
            ->assertSet('otp', '');

        $payment = Payment::sole();
        $this->assertSame($order->id, $payment->order_id);
        $this->assertSame(1000, $payment->amount);
        $this->assertSame(PaymentStatus::PENDING, $payment->status);
        $this->assertSame('+22670000000', $payment->payer_phone);

        $row = json_encode(DB::table('payments')->first());
        $this->assertStringNotContainsString('123456', $row);
    }

    public function test_orange_money_number_must_be_from_burkina_faso(): void
    {
        $this->fakeOrangeMoney();
        $user = User::factory()->create();
        Order::factory()->create(['user_id' => $user->id, 'customer_whatsapp' => '+33612345678']);

        $component = Livewire::actingAs($user)->test(OrderPage::class, ['order' => Order::sole()])
            ->assertSet('payer_phone', '');

        $component->set('payer_phone', '+33612345678')
            ->set('otp', '123456')
            ->call('payOrder')
            ->assertHasErrors(['payer_phone' => 'regex']);
        $this->assertSame(0, Payment::count());

        $component->set('payer_phone', '00226 76 12 34 56')
            ->set('otp', '123456')
            ->call('payOrder')
            ->assertHasNoErrors();
        $this->assertSame('+22676123456', Payment::sole()->payer_phone);
    }

    public function test_successful_payment_marks_order_as_paid(): void
    {
        $order = Order::factory()->create();
        $payment = $order->startPayment('+22670000000');

        $payment->markAsSuccessful('OM-REF-1', '200', 'OK');

        $this->assertSame(PaymentStatus::SUCCESS, $payment->fresh()->status);
        $this->assertSame(OrderStatus::PAID, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->paid_at);
    }
}
