<?php

namespace App\Services\OrangeMoney;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Runs Orange Money payments for orders and keeps payments/orders in sync.
 */
class OrangeMoneyPayments
{
    public const BLOCKING_MINUTES = 30;

    public function __construct(private readonly OrangeMoneyClient $client) {}

    public function isAvailable(): bool
    {
        return $this->client->isConfigured();
    }

    /**
     * Try to debit the customer for the whole order.
     *
     * Returns null when nothing was sent: another attempt is still unconfirmed
     * (sending a new OTP could charge the customer twice), or the order was cancelled.
     */
    public function pay(Order $order, string $payerPhone, string $otp): ?Payment
    {
        // One attempt at a time per order (double click, two tabs…).
        $lock = Cache::lock("orange_money.order.{$order->id}", 120);
        if (! $lock->get()) {
            return null;
        }

        try {
            if ($this->hasUnconfirmedPayment($order)) {
                return null;
            }

            $current = $order->fresh();
            if ($current->isPaid()) {
                return $order->payments()->latest()->first();
            }

            // Cancelled meanwhile: never debit the customer.
            if (! $current->isPayable()) {
                return null;
            }

            $payment = $order->startPayment($payerPhone);

            try {
                $result = $this->client->pay($payment, $otp, "Commande {$order->reference}");
            } catch (Throwable $e) {
                // Raised before the debit request (e.g. no access token): nothing was charged.
                Log::error('Orange Money payment not sent', ['payment' => $payment->id, 'error' => $e->getMessage()]);
                $payment->markAsFailed('NOT_SENT', __('Le service de paiement est momentanément indisponible. Veuillez réessayer plus tard.'));

                return $payment->fresh();
            }

            $payment->applyResult($result);

            return $payment->fresh();
        } finally {
            $lock->release();
        }
    }

    /**
     * Ask Orange for the outcome of a pending payment.
     */
    public function refresh(Payment $payment): Payment
    {
        if (! $payment->isPending()) {
            return $payment;
        }

        try {
            $payment->applyResult($this->client->enquire($payment));
        } catch (Throwable $e) {
            Log::warning('Orange Money enquiry failed', ['payment' => $payment->id, 'error' => $e->getMessage()]);
        }

        return $payment->fresh();
    }

    /**
     * Refresh the order's recent pending payments; true if one is still unconfirmed.
     * Attempts older than BLOCKING_MINUTES no longer block a new attempt (they keep
     * being checked by the scheduled command and stay visible for review).
     */
    public function hasUnconfirmedPayment(Order $order): bool
    {
        $stillPending = false;

        $recentPending = $order->payments()
            ->where('status', 'pending')
            ->where('created_at', '>=', now()->subMinutes(self::BLOCKING_MINUTES))
            ->get();

        foreach ($recentPending as $payment) {
            $stillPending = $this->refresh($payment)->isPending() || $stillPending;
        }

        return $stillPending;
    }
}
