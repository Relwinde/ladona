<?php

namespace App\Models;

use App\Enums\StockMovementType;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One change of a product's stock. `quantity` is signed (+ entry, − exit)
 * and `stock_after` is the product stock right after the change.
 */
class StockMovement extends Model
{
    use Searchable;

    protected $fillable = [
        'product_id',
        'type',
        'quantity',
        'stock_after',
        'reason',
        'order_id',
        'user_id',
    ];

    protected $casts = [
        'type' => StockMovementType::class,
        'quantity' => 'integer',
        'stock_after' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
