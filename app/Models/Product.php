<?php

namespace App\Models;

use App\Models\Category;
use App\Traits\DashboardFilter;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory, HasUlids, Searchable, DashboardFilter;
    protected $fillable = [
        'name',
        'slug',
        'img',
        'category_id',
        'price',
        'promo_price',
        'promo_starts_at',
        'promo_ends_at',
    ];

    protected $casts = [
        'promo_price' => 'integer',
        'promo_starts_at' => 'datetime',
        'promo_ends_at' => 'datetime',
    ];

    public function category(): BelongsTo {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany {
        return $this->hasMany(CartItem::class);
    }

    /**
     * History of the stock. Change the stock through App\Services\StockService only.
     */
    public function stockMovements(): HasMany {
        return $this->hasMany(StockMovement::class);
    }

    public function isOutOfStock(): bool {
        return $this->stock <= 0;
    }

    /**
     * A promo price lower than the price, within its period (an empty bound means no limit).
     */
    public function isOnPromo(): bool {
        $now = now();

        return $this->promo_price !== null
            && $this->promo_price < (int) round((float) $this->price)
            && ($this->promo_starts_at === null || $this->promo_starts_at->lte($now))
            && ($this->promo_ends_at === null || $this->promo_ends_at->gte($now));
    }

    /**
     * The price the customer pays now. Carts and orders must use this, not `price`.
     */
    public function currentPrice(): int {
        return $this->isOnPromo() ? $this->promo_price : (int) round((float) $this->price);
    }

    public function discountPercent(): int {
        $price = (float) $this->price;

        return $this->isOnPromo() && $price > 0
            ? (int) round(100 * ($price - $this->promo_price) / $price)
            : 0;
    }

    /**
     * Same rule as isOnPromo(), in SQL.
     */
    public function scopeOnPromo(Builder $query): Builder {
        $now = now();

        return $query->whereNotNull('promo_price')
            ->whereColumn('promo_price', '<', 'price')
            ->where(fn (Builder $q) => $q->whereNull('promo_starts_at')->orWhere('promo_starts_at', '<=', $now))
            ->where(fn (Builder $q) => $q->whereNull('promo_ends_at')->orWhere('promo_ends_at', '>=', $now));
    }

}
