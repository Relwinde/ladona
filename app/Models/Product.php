<?php

namespace App\Models;

use App\Models\Category;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory, HasUlids, Searchable;
    protected $fillable = [
        'name',
        'slug',
        'img',
        'category_id',
        'price',
        'stock',
    ];
    
    public function category(): BelongsTo {
        return $this->belongsTo(Category::class);
    }

}
