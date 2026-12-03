<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Livewire\Pages\OrderPage;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\OrangeMoney\OrangeMoneyPayments;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class OrderPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PermissionSeeder::class);

        config(['services.orange_money' => array_merge(config('services.orange_money'), [
            'base_url' => 'https://api-connect.orange.test',
            'client_id' => 'id', 'client_secret' => 'secret', 'api_key' => 'key', 'organization_id' => 'ORG',
            'merchant_msisdn' => '22675000000', 'api_username' => 'user', 'api_password' => 'pass',
        ])]);

        Http::fake([
            '*/auth/v2' => Http::response(['access_token' => 't', 'expires_in' => 3600]),
            '*/gate/v1/api/payment/otp' => Http::response(['status' => 'SUCCESS', 'referenceId' => 'REF-1']),
        ]);
    }

    private function client(): User
    {
        return User::factory()->create()->assignRole('Client');
    }

    private function assertNothingDebited(): void
    {
        $this->assertSame(0, Payment::count());
        Http::assertNotSent(fn (Request $r) => str_contains($r->url(), '/payment/otp'));
    }

    public function test_owner_opens_the_order_without_the_signed_link(): void
    {
        $user = $this->client();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->get(route('order.track', $order))
            ->assertOk()
            ->assertSee($order->reference)
            ->assertSee('Code OTP *')
            ->assertSee('NOINDEX,NOFOLLOW')
            ->assertSee('no-referrer');
    }

    public function test_the_page_is_refused_to_other_customers_and_guests(): void
    {
        $owned = Order::factory()->create(['user_id' => $this->client()->id]);
        $guestOrder = Order::factory()->create(['user_id' => null]);

        $this->get(route('order.track', $owned))->assertForbidden();
        $this->get(route('order.track', $guestOrder))->assertForbidden();

        $this->actingAs($this->client());
        $this->get(route('order.track', $owned))->assertForbidden();
        $this->get(route('order.track', $guestOrder))->assertForbidden();
    }

    public function test_signed_link_opens_the_order_for_a_guest(): void
    {
        $order = Order::factory()->create();
        $other = Order::factory()->create();

        $this->get($order->trackingUrl())->assertOk()->assertSee($order->reference);

        // A signature can't be altered nor reused for another order.
        $this->get($order->trackingUrl() . '0')->assertForbidden();
        $this->get(str_replace($order->id, $other->id, $order->trackingUrl()))->assertForbidden();
    }

    public function test_page_assets_do_not_depend_on_the_url_depth(): void
    {
        $html = $this->get(Order::factory()->create()->trackingUrl())->assertOk()->getContent();

        $this->assertDoesNotMatchRegularExpression('/(src|href|data-bg-src)="assets\//', $html);
    }

    public function test_an_unpaid_order_can_be_paid_later(): void
    {
        $user = $this->client();
        $order = Order::factory()->create(['user_id' => $user->id, 'customer_whatsapp' => '+22670000000']);

        $this->travel(2)->days();

        Livewire::actingAs($user)->test(OrderPage::class, ['order' => $order])
            ->set('otp', '482913')
            ->call('payOrder')
            ->assertHasNoErrors()
            ->assertSee('Commande payée');

        $this->assertSame(OrderStatus::PAID, $order->fresh()->status);
    }

    public function test_a_cancelled_order_is_never_debited(): void
    {
        $user = $this->client();
        $order = Order::factory()->create(['user_id' => $user->id, 'customer_whatsapp' => '+22670000000']);

        // The payment form is already open when the shop cancels the order.
        $page = Livewire::actingAs($user)->test(OrderPage::class, ['order' => $order])->assertSee('Code OTP *');
        $order->transitionTo(OrderStatus::CANCELLED);

        $page->set('otp', '482913')
            ->call('payOrder')
            ->assertSee('ne peut plus être payée')
            ->assertDontSee('Code OTP *');

        $this->assertNothingDebited();
        $this->assertSame(OrderStatus::CANCELLED, $order->fresh()->status);
    }

    public function test_the_payment_service_also_refuses_an_order_cancelled_meanwhile(): void
    {
        $order = Order::factory()->create();
        Order::find($order->id)->transitionTo(OrderStatus::CANCELLED);

        // $order still says "pending" here.
        $this->assertNull(app(OrangeMoneyPayments::class)->pay($order, '+22670000000', '482913'));

        $this->assertNothingDebited();
    }

    public function test_the_payer_number_is_not_shown(): void
    {
        $order = Order::factory()->create(['customer_whatsapp' => '+33612345678']);
        $order->startPayment('+22676543210')->markAsSuccessful('REF-9');

        $this->get($order->trackingUrl())
            ->assertOk()
            ->assertSee('REF-9')
            ->assertDontSee('76543210');
    }

    public function test_profile_lists_one_row_per_order_newest_first(): void
    {
        $user = $this->client();
        $old = Order::factory()->create(['user_id' => $user->id, 'created_at' => now()->subDay(), 'status' => OrderStatus::COMPLETED]);
        $new = Order::factory()->create(['user_id' => $user->id]);

        $html = $this->actingAs($user)->get(route('profile.view'))
            ->assertOk()
            ->assertSeeInOrder([$new->reference, 'Payer', $old->reference, 'Suivre'])
            ->assertSee(route('order.track', $new))
            ->getContent();

        // Header + two orders.
        $this->assertSame(3, substr_count($html, '<tr>'));
    }
}
