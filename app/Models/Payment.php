<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Services\OrangeMoney\OrangeMoneyResult;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * One row per Orange Money OTP attempt. The OTP itself is never stored.
 */
class Payment extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'order_id',
        'method',
        'payer_phone',
        'amount',
        'currency',
        'status',
        'transaction_id',
        'provider_reference',
        'provider_code',
        'provider_message',
        'payload',
        'paid_at',
    ];

    protected $attributes = [
        'method' => 'orange_money',
        'currency' => 'XOF',
        'status' => 'pending',
    ];

    protected $casts = [
        'method' => PaymentMethod::class,
        'status' => PaymentStatus::class,
        'amount' => 'integer',
        'payload' => 'array',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Payment $payment) {
            $payment->transaction_id ??= 'PAY-' . Str::upper((string) Str::ulid());
        });
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Record a successful provider response and mark the order as paid.
     */
    public function markAsSuccessful(?string $providerReference, ?string $code = null, ?string $message = null, ?array $payload = null): void
    {
        $this->update([
            'status' => PaymentStatus::SUCCESS,
            'provider_reference' => $providerReference,
            'provider_code' => $code,
            'provider_message' => $message,
            'payload' => $payload,
            'paid_at' => now(),
        ]);

        $this->order->markAsPaid();
    }

    /**
     * Apply an Orange Money answer. A pending result only records what the
     * provider said; the payment stays pending until confirmed.
     */
    public function applyResult(OrangeMoneyResult $result): void
    {
        match ($result->status) {
            PaymentStatus::SUCCESS => $this->markAsSuccessful($result->reference ?? $this->provider_reference, $result->code, $result->message, $result->payload),
            PaymentStatus::FAILED => $this->markAsFailed($result->code, $result->message, $result->payload, $result->reference),
            PaymentStatus::PENDING => $this->update([
                'provider_reference' => $result->reference ?? $this->provider_reference,
                'provider_code' => $result->code,
                'provider_message' => $result->message,
                'payload' => $result->payload ?? $this->payload,
            ]),
        };
    }

    public function isPending(): bool
    {
        return $this->status === PaymentStatus::PENDING;
    }

    public function markAsFailed(?string $code = null, ?string $message = null, ?array $payload = null, ?string $providerReference = null): void
    {
        $this->update([
            'status' => PaymentStatus::FAILED,
            'provider_reference' => $providerReference ?? $this->provider_reference,
            'provider_code' => $code,
            'provider_message' => $message,
            'payload' => $payload,
        ]);
    }
}
