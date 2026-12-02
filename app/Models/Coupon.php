<?php

namespace App\Models;

use App\Enums\CouponType;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Promo code typed by the customer at checkout. Rules are checked by App\Services\CouponService.
 * A use only counts once the order is paid.
 */
class Coupon extends Model
{
    use HasUlids, Searchable;

    protected $fillable = [
        'code',
        'type',
        'value',
        'starts_at',
        'ends_at',
        'max_uses',
        'once_per_customer',
        'is_active',
    ];

    protected $attributes = [
        'once_per_customer' => false,
        'is_active' => true,
    ];

    protected $casts = [
        'type' => CouponType::class,
        'value' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'max_uses' => 'integer',
        'once_per_customer' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Codes are case-insensitive for the customer: always stored uppercase.
     */
    protected function code(): Attribute
    {
        return Attribute::set(fn (string $value) => static::normalize($value));
    }

    public static function normalize(string $code): string
    {
        return mb_strtoupper(trim($code));
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function paidUsesCount(): int
    {
        return $this->orders()->whereNotNull('paid_at')->count();
    }

    /**
     * Active and within its period (an empty bound means no limit). Usage limits are not checked here.
     */
    public function isUsable(): bool
    {
        $now = now();

        return $this->is_active
            && ($this->starts_at === null || $this->starts_at->lte($now))
            && ($this->ends_at === null || $this->ends_at->gte($now));
    }

    public function label(): string
    {
        return $this->type === CouponType::PERCENTAGE
            ? '-' . $this->value . ' %'
            : __('Livraison offerte');
    }
}
