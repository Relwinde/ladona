<?php
namespace App\Livewire\Pages;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\Payment;
use App\Services\CouponService;
use App\Services\OrangeMoney\OrangeMoneyPayments;
use App\Services\StockService;
use App\Support\Phone;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Follow-up and Orange Money payment of one order. Open to the customer who owns it,
 * and to anyone holding its signed link (guests), see Order::trackingUrl().
 */
#[Layout('layouts.shop', ['robots' => 'NOINDEX,NOFOLLOW', 'referrer' => 'no-referrer'])]
#[Title('Ma commande')]
class OrderPage extends Component
{
    #[Locked]
    public string $order_id = '';

    public string $payer_phone = '';
    public string $otp = '';
    public ?string $payment_error = null;

    public function mount(Order $order): void
    {
        $isOwner = $order->user_id !== null && $order->user_id === Auth::id();
        abort_unless($isOwner || request()->hasValidSignature(), 403);

        $this->order_id = $order->id;

        // Pre-fill only when the WhatsApp number is from Burkina Faso.
        $this->payer_phone = str_starts_with($order->customer_whatsapp, Phone::BURKINA_COUNTRY_CODE)
            ? Phone::toBurkinaLocal($order->customer_whatsapp)
            : '';
    }

    public function render()
    {
        return view('livewire.pages.order-page', [
            'payments_available' => app(OrangeMoneyPayments::class)->isAvailable(),
            'steps' => [OrderStatus::PAID, OrderStatus::PREPARING, OrderStatus::READY, OrderStatus::COMPLETED],
        ]);
    }

    #[Computed]
    public function order(): Order
    {
        return Order::with('items', 'payments')->findOrFail($this->order_id);
    }

    /**
     * Latest unconfirmed attempt that still blocks a new payment.
     */
    #[Computed]
    public function pendingPayment(): ?Payment
    {
        return $this->order->payments
            ->where('status', PaymentStatus::PENDING)
            ->where('created_at', '>=', now()->subMinutes(OrangeMoneyPayments::BLOCKING_MINUTES))
            ->sortByDesc('created_at')
            ->first();
    }

    public function payOrder(OrangeMoneyPayments $payments, StockService $stock, CouponService $coupons): void
    {
        $this->payer_phone = Phone::toBurkinaLocal($this->payer_phone);

        $this->validate([
            'payer_phone' => ['required', Phone::BURKINA_RULE],
            'otp' => ['required', 'digits_between:4,8'],
        ], [
            'payer_phone.regex' => __('Le numéro Orange Money doit être un numéro burkinabè à 8 chiffres, par exemple 70 00 00 00.'),
        ], [
            'payer_phone' => 'numéro Orange Money',
            'otp' => 'code OTP',
        ]);

        $otp = $this->otp;
        // The OTP must not stay in the component state sent back to the browser.
        $this->reset('otp', 'payment_error');

        $order = $this->order;
        // Paid meanwhile, or cancelled by the shop: the page shows the new status instead of the form.
        if (! $order->isPayable() || ! $payments->isAvailable()) {
            return;
        }

        // Coupon uses only count once paid: it may have been used up since the order was placed.
        // Checked before the debit, since the OTP was generated for the discounted amount.
        if ($order->coupon && $coupons->errorFor($order->coupon, $order->customer_whatsapp, $order->user)) {
            $code = $order->coupon_code;
            $order->removeCoupon();
            unset($this->order);
            $this->payment_error = __('Le code :code n’est plus disponible : le montant de votre commande passe à :total FCFA. Générez un nouveau code OTP pour ce montant.', [
                'code' => $code,
                'total' => number_format($order->total, 0, ',', ' '),
            ]);
            return;
        }

        // Checked before the debit: once Orange has charged the customer, the order can't be refused.
        if ($shortages = $stock->orderShortages($order)) {
            $this->payment_error = (new InsufficientStockException($shortages))->getMessage()
                . ' ' . __('Aucun montant n\'a été débité. Contactez-nous sur WhatsApp pour modifier votre commande.');
            return;
        }

        $payment = $payments->pay($order, Phone::BURKINA_COUNTRY_CODE . $this->payer_phone, $otp);
        unset($otp, $this->order, $this->pendingPayment);

        if ($payment?->status === PaymentStatus::FAILED) {
            $this->payment_error = $payment->provider_message
                ? __('Le paiement a échoué : :message', ['message' => $payment->provider_message])
                : __('Le paiement a échoué. Vérifiez votre code OTP et votre solde, puis réessayez avec un nouveau code.');
        }
    }

    public function checkPayment(OrangeMoneyPayments $payments): void
    {
        $payments->hasUnconfirmedPayment($this->order);

        unset($this->order, $this->pendingPayment);
    }
}
