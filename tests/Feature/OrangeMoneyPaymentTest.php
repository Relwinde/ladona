<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Livewire\Elements\ProductsList;
use App\Livewire\Pages\OrderPage;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class OrangeMoneyPaymentTest extends TestCase
{
    use RefreshDatabase;

    private const OTP = '482913';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.orange_money' => array_merge(config('services.orange_money'), [
            'base_url' => 'https://api-connect.orange.test',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret-value',
            'api_key' => 'api-key-value',
            'api_key_header' => 'x-api-key',
            'organization_id' => 'ORG-1',
            'merchant_msisdn' => '+22675000000',
            'api_username' => 'merchant_user',
            'api_password' => 'merchant-password-value',
        ])]);
    }

    private function fakeOrange(array $payment, int $paymentStatus = 200, ?array $enquiry = null): void
    {
        Http::fake([
            '*/auth/v2' => Http::response(['access_token' => 'token-abc', 'token_type' => 'Bearer', 'expires_in' => 3600]),
            '*/gate/v1/api/payment/otp' => Http::response($payment, $paymentStatus),
            '*/gate/v1/api/payment/enquiry' => Http::response($enquiry ?? ['status' => 'PROCESSING']),
        ]);
    }

    /**
     * Attach the order to an account, so its page can be opened without the signed link.
     */
    private function owner(Order $order): User
    {
        $user = User::factory()->create();
        $order->update(['user_id' => $user->id]);

        return $user;
    }

    private function orderPlaced(int $price = 1500): Testable
    {
        app(CartService::class)->add(Product::factory()->create(['price' => $price]));

        Livewire::test(ProductsList::class)
            ->set('customer_name', 'Awa')
            ->set('customer_whatsapp', '+22670000000')
            ->set('fulfillment', 'pickup')
            ->call('placeOrder')
            ->assertRedirect(Order::sole()->trackingUrl());

        return Livewire::actingAs($this->owner(Order::sole()))->test(OrderPage::class, ['order' => Order::sole()]);
    }

    public function test_successful_payment_marks_the_order_as_paid(): void
    {
        $this->fakeOrange(['status' => 'SUCCESS', 'referenceId' => 'REF-987', 'message' => 'Transaction réussie']);

        $this->orderPlaced(1500)
            ->set('otp', self::OTP)
            ->call('payOrder')
            ->assertHasNoErrors()
            ->assertSet('otp', '')
            ->assertSee('Commande payée');

        $payment = Payment::sole();
        $this->assertSame(PaymentStatus::SUCCESS, $payment->status);
        $this->assertSame('REF-987', $payment->provider_reference);
        $this->assertSame(OrderStatus::PAID, Order::sole()->status);

        Http::assertSent(fn (Request $r) => str_ends_with($r->url(), '/auth/v2')
            && $r['client_id'] === 'client-id'
            && $r['client_secret'] === 'client-secret-value');

        Http::assertSent(fn (Request $r) => str_ends_with($r->url(), '/gate/v1/api/payment/otp')
            && $r->hasHeader('Authorization', 'Bearer token-abc')
            && $r->hasHeader('x-api-key', 'api-key-value')
            && $r['externalId'] === $payment->transaction_id
            && $r['amount'] === 1500
            && $r['phoneNumber'] === '22670000000'
            && $r['merchantMsisdn'] === '22675000000'
            && $r['organizationId'] === 'ORG-1'
            && $r['otpCode'] === self::OTP
            && $r['apiUsername'] === 'merchant_user'
            && $r['apiPassword'] === 'merchant-password-value'
            && str_contains($r['description'], Order::sole()->reference));
    }

    public function test_local_merchant_number_is_sent_with_the_country_code(): void
    {
        config(['services.orange_money.merchant_msisdn' => '75 00 00 00']);
        $this->fakeOrange(['status' => 'SUCCESS', 'referenceId' => 'REF-2']);

        $this->orderPlaced()
            ->set('payer_phone', '70 00 00 00')
            ->set('otp', self::OTP)
            ->call('payOrder')
            ->assertHasNoErrors();

        Http::assertSent(fn (Request $r) => str_ends_with($r->url(), '/gate/v1/api/payment/otp')
            && $r['phoneNumber'] === '22670000000'
            && $r['merchantMsisdn'] === '22675000000');
    }

    public function test_secrets_and_otp_are_never_stored(): void
    {
        $this->fakeOrange(['status' => 'SUCCESS', 'referenceId' => 'REF-1', 'otpCode' => self::OTP, 'access_token' => 'token-abc']);

        $this->orderPlaced()->set('otp', self::OTP)->call('payOrder');

        $stored = json_encode(DB::table('payments')->get()) . json_encode(DB::table('orders')->get());
        foreach ([self::OTP, 'merchant-password-value', 'client-secret-value', 'api-key-value', 'token-abc'] as $secret) {
            $this->assertStringNotContainsString($secret, $stored);
        }
    }

    public function test_refused_payment_shows_the_orange_message_and_allows_a_new_attempt(): void
    {
        $this->fakeOrange(['code' => 'OTP_INVALID', 'message' => 'Code OTP invalide'], 400);

        $this->orderPlaced()
            ->set('otp', self::OTP)
            ->call('payOrder')
            ->assertSet('payment_error', 'Le paiement a échoué : Code OTP invalide')
            ->assertSee('Code OTP *');

        $payment = Payment::sole();
        $this->assertSame(PaymentStatus::FAILED, $payment->status);
        $this->assertSame('OTP_INVALID', $payment->provider_code);
        $this->assertSame(OrderStatus::PENDING, Order::sole()->status);
    }

    public function test_unknown_status_stays_pending_and_blocks_a_second_debit_until_confirmed(): void
    {
        Http::fake([
            '*/auth/v2' => Http::response(['access_token' => 'token-abc', 'expires_in' => 3600]),
            '*/gate/v1/api/payment/otp' => Http::response(['status' => 'PROCESSING', 'referenceId' => 'REF-2']),
            '*/gate/v1/api/payment/enquiry' => Http::sequence()
                ->push(['status' => 'PROCESSING'])
                ->push(['status' => 'SUCCESS', 'referenceId' => 'REF-2']),
        ]);

        $component = $this->orderPlaced()
            ->set('otp', self::OTP)
            ->call('payOrder')
            ->assertSee('en attente de confirmation');

        $this->assertSame(PaymentStatus::PENDING, Payment::sole()->status);

        // A second attempt is not sent while the first one is unconfirmed.
        $component->set('otp', '111111')->call('payOrder');
        $this->assertSame(1, Payment::count());
        Http::assertSentCount(3); // token, payment, enquiry

        $component->call('checkPayment')->assertSee('Commande payée');
        $this->assertSame(PaymentStatus::SUCCESS, Payment::sole()->status);
        $this->assertSame(OrderStatus::PAID, Order::sole()->status);
    }

    public function test_timeout_keeps_the_payment_pending(): void
    {
        Http::fake([
            '*/auth/v2' => Http::response(['access_token' => 'token-abc', 'expires_in' => 3600]),
            '*/gate/v1/api/payment/otp' => fn () => throw new ConnectionException('Operation timed out'),
        ]);

        $this->orderPlaced()->set('otp', self::OTP)->call('payOrder');

        $payment = Payment::sole();
        $this->assertSame(PaymentStatus::PENDING, $payment->status);
        $this->assertSame('NO_RESPONSE', $payment->provider_code);
        $this->assertSame(OrderStatus::PENDING, Order::sole()->status);
    }

    public function test_server_error_keeps_the_payment_pending(): void
    {
        $this->fakeOrange(['message' => 'Internal error'], 503);

        $this->orderPlaced()->set('otp', self::OTP)->call('payOrder');

        $this->assertSame(PaymentStatus::PENDING, Payment::sole()->status);
    }

    public function test_invalid_credentials_fail_without_sending_the_debit(): void
    {
        Http::fake(['*/auth/v2' => Http::response(['error' => 'invalid_client'], 401)]);

        $this->orderPlaced()
            ->set('otp', self::OTP)
            ->call('payOrder')
            ->assertSet('payment_error', fn ($v) => str_contains($v, 'momentanément indisponible'));

        $this->assertSame(PaymentStatus::FAILED, Payment::sole()->status);
        Http::assertNotSent(fn (Request $r) => str_contains($r->url(), '/payment/otp'));
    }

    public function test_access_token_is_cached_and_renewed_on_401(): void
    {
        Http::fake([
            '*/auth/v2' => Http::sequence()
                ->push(['access_token' => 'token-1', 'expires_in' => 3600])
                ->push(['access_token' => 'token-2', 'expires_in' => 3600]),
            '*/gate/v1/api/payment/otp' => Http::sequence()
                ->push(['status' => 'FAILED', 'message' => 'Solde insuffisant'])
                ->push(['message' => 'Token expired'], 401)
                ->push(['status' => 'SUCCESS', 'referenceId' => 'REF-3']),
        ]);

        $component = $this->orderPlaced()->set('otp', self::OTP)->call('payOrder');
        $component->set('otp', '222222')->call('payOrder')->assertSee('Commande payée');

        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/payment/otp') && $r->hasHeader('Authorization', 'Bearer token-2'));
        $this->assertCount(2, Http::recorded(fn (Request $r) => str_ends_with($r->url(), '/auth/v2')));
    }

    public function test_pay_form_is_hidden_when_orange_money_is_not_configured(): void
    {
        config(['services.orange_money.client_id' => null]);
        Http::fake();

        $this->orderPlaced()
            ->assertSee("pas encore disponible")
            ->set('otp', self::OTP)
            ->call('payOrder');

        $this->assertSame(0, Payment::count());
        Http::assertNothingSent();
    }

    public function test_scheduled_command_confirms_pending_payments(): void
    {
        $this->fakeOrange([], 200, ['status' => 'SUCCESSFUL', 'referenceId' => 'REF-4']);

        $order = Order::factory()->create();
        $payment = $order->startPayment('+22670000000');
        $payment->forceFill(['created_at' => now()->subMinutes(10)])->save();

        $this->artisan('payments:check-pending')->assertSuccessful();

        $this->assertSame(PaymentStatus::SUCCESS, $payment->fresh()->status);
        $this->assertSame('REF-4', $payment->fresh()->provider_reference);
        $this->assertSame(OrderStatus::PAID, $order->fresh()->status);
        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/payment/enquiry')
            && $r['externalReferenceId'] === $payment->transaction_id);
    }
}
