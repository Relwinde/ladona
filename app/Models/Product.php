<?php

namespace App\Models;

use App\Models\Category;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory, HasUlids, Searchable;
    protected $fillable = [
        'name',
        'slug',
        'img',
        'category_id',
        'price',
        // No 'stock': it only changes through App\Services\StockService, which keeps the history.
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

}
