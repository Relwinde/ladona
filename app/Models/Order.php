<?php

namespace App\Models;

use App\Enums\Fulfillment;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'reference',
        'user_id',
        'cart_id',
        'customer_name',
        'customer_whatsapp',
        'customer_phone',
        'fulfillment',
        'delivery_address',
        'subtotal',
        'delivery_fee',
        'total',
        'status',
        'notes',
        'paid_at',
    ];

    protected $attributes = [
        'status' => 'pending',
        'delivery_fee' => 0,
    ];

    protected $casts = [
        'fulfillment' => Fulfillment::class,
        'status' => OrderStatus::class,
        'subtotal' => 'integer',
        'delivery_fee' => 'integer',
        'total' => 'integer',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->reference ??= static::generateReference();
        });
    }

    /**
     * Human readable reference shown to the customer, e.g. LD-261124-7F3K.
     */
    public static function generateReference(): string
    {
        do {
            $reference = 'LD-' . now()->format('ymd') . '-' . Str::upper(Str::random(4));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Open a new Orange Money attempt for the full order amount.
     * The OTP is sent straight to the provider and never stored.
     */
    public function startPayment(string $payerPhone): Payment
    {
        return $this->payments()->create([
            'method' => PaymentMethod::ORANGE_MONEY,
            'payer_phone' => $payerPhone,
            'amount' => $this->total,
            'currency' => 'XOF',
            'status' => PaymentStatus::PENDING,
        ]);
    }

    /**
     * The payment that settled the order, with the references shown to the customer.
     */
    public function successfulPayment(): ?Payment
    {
        return $this->payments
            ->where('status', PaymentStatus::SUCCESS)
            ->sortByDesc('paid_at')
            ->first();
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }

    public function markAsPaid(): void
    {
        if ($this->isPaid()) {
            return;
        }

        $this->update([
            'status' => OrderStatus::PAID,
            'paid_at' => now(),
        ]);
    }
}
