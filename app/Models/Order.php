<?php

namespace App\Models;

use App\Enums\Fulfillment;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Events\OrderPaid;
use App\Services\StockService;
use App\Traits\DashboardFilter;
use App\Traits\Searchable;
use DomainException;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory, HasUlids, Searchable, DashboardFilter;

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
        'coupon_id',
        'coupon_code',
        'discount',
        'total',
        'status',
        'notes',
        'paid_at',
    ];

    protected $attributes = [
        'status' => 'pending',
        'delivery_fee' => 0,
        'discount' => 0,
    ];

    protected $casts = [
        'fulfillment' => Fulfillment::class,
        'status' => OrderStatus::class,
        'subtotal' => 'integer',
        'delivery_fee' => 'integer',
        'discount' => 'integer',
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

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Drop the promo code of an unpaid order (e.g. it was used up meanwhile) and recompute the total.
     */
    public function removeCoupon(): void
    {
        $this->update([
            'coupon_id' => null,
            'coupon_code' => null,
            'discount' => 0,
            'total' => $this->subtotal + $this->delivery_fee,
        ]);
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

    /**
     * Still waiting for its payment (neither paid nor cancelled).
     */
    public function isPayable(): bool
    {
        return $this->status === OrderStatus::PENDING && ! $this->isPaid();
    }

    /**
     * A delivery slip is printed for orders to deliver, once packed (and reprinted afterwards).
     */
    public function hasDeliverySlip(): bool
    {
        return $this->fulfillment === Fulfillment::DELIVERY
            && in_array($this->status, [OrderStatus::READY, OrderStatus::COMPLETED], true);
    }

    /**
     * Page where the customer follows and pays the order, with or without an account.
     * No expiry: they may pay later. Anyone holding the link can open the page.
     */
    public function trackingUrl(): string
    {
        return URL::signedRoute('order.track', ['order' => $this]);
    }

    public function markAsPaid(): void
    {
        if ($this->isPaid()) {
            return;
        }

        DB::transaction(function () {
            $this->update([
                'status' => OrderStatus::PAID,
                'paid_at' => now(),
            ]);

            // The ordered units leave the stock as soon as the order is paid.
            app(StockService::class)->reserveForOrder($this);
        });

        // Only once the payment is committed (the early return above prevents a second one).
        OrderPaid::dispatch($this);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Move the order along the admin workflow (see OrderStatus::nextStatuses()).
     */
    public function transitionTo(OrderStatus $status): void
    {
        if (! $this->status->canTransitionTo($status)) {
            throw new DomainException(__('La commande :reference ne peut pas passer de « :from » à « :to ».', [
                'reference' => $this->reference,
                'from' => $this->status->render(),
                'to' => $status->render(),
            ]));
        }

        DB::transaction(function () use ($status) {
            $this->update(['status' => $status]);

            // Give back the units reserved at payment (does nothing for an unpaid order).
            if ($status === OrderStatus::CANCELLED) {
                app(StockService::class)->releaseForOrder($this);
            }
        });
    }

    /**
     * wa.me link to the customer's WhatsApp, with the message of the current status pre-filled.
     * The number is stored in international format (+226...), wa.me wants digits only.
     */
    public function whatsappUrl(): string
    {
        $number = preg_replace('/\D/', '', (string) $this->customer_whatsapp);

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($this->whatsappMessage());
    }

    /**
     * Message for the customer, according to the order status. Sent by hand by the shop.
     */
    public function whatsappMessage(): string
    {
        $data = [
            'name' => $this->customer_name,
            'reference' => $this->reference,
            'total' => number_format($this->total, 0, ',', ' '),
            'address' => (string) $this->delivery_address,
        ];

        $text = match ($this->status) {
            OrderStatus::PENDING   => __('Bonjour :name, votre commande La Dona :reference de :total FCFA est en attente de paiement. Vous pouvez la payer ici :', $data),
            OrderStatus::PAID      => __('Bonjour :name, nous avons bien reçu le paiement de votre commande La Dona :reference. Merci ! Suivez-la ici :', $data),
            OrderStatus::PREPARING => __('Bonjour :name, votre commande La Dona :reference est en cours de préparation. Suivez-la ici :', $data),
            OrderStatus::READY     => $this->fulfillment === Fulfillment::DELIVERY
                ? __('Bonjour :name, votre commande La Dona :reference est prête et va vous être livrée (:address). Suivez-la ici :', $data)
                : __('Bonjour :name, votre commande La Dona :reference est prête, vous pouvez venir la retirer. Détails ici :', $data),
            OrderStatus::COMPLETED => __('Bonjour :name, votre commande La Dona :reference est terminée. Merci pour votre confiance ! Détails ici :', $data),
            OrderStatus::CANCELLED => __('Bonjour :name, votre commande La Dona :reference a été annulée. Répondez à ce message pour toute question. Détails ici :', $data),
        };

        return $text . ' ' . $this->trackingUrl();
    }
}
