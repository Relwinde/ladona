<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Products to suggest to a visitor, never out of stock nor already in their cart.
 *
 * Filled in order of priority until the limit is reached:
 * products on promo, best sellers (paid orders), same categories as the cart, newest.
 */
class ProductSuggestions
{
    /**
     * @return Collection<int, Product>
     */
    public function for(?Cart $cart, int $limit = 4): Collection
    {
        $inCart = $cart?->items->pluck('product_id')->all() ?? [];
        $cartCategories = $cart?->items->map(fn ($item) => $item->product?->category_id)->filter()->unique()->all() ?? [];

        $picked = collect();

        $sources = [
            fn (Builder $q) => $q->onPromo()->orderBy('name'),
            fn (Builder $q) => $q->joinSub($this->bestSellers(), 'best_sellers', 'best_sellers.product_id', '=', 'products.id')
                ->orderByDesc('best_sellers.sold'),
            fn (Builder $q) => $cartCategories ? $q->whereIn('category_id', $cartCategories)->latest() : null,
            fn (Builder $q) => $q->latest(),
        ];

        foreach ($sources as $source) {
            $missing = $limit - $picked->count();
            if ($missing <= 0) {
                break;
            }

            $query = Product::query()
                ->select('products.*')
                ->with('category')
                ->where('stock', '>', 0)
                ->whereNotIn('products.id', [...$inCart, ...$picked->pluck('id')->all()]);

            if ($source($query) === null) {
                continue;
            }

            $picked = $picked->concat($query->take($missing)->get());
        }

        return $picked->values();
    }

    /**
     * Units sold per product, counting paid orders only.
     */
    private function bestSellers(): \Illuminate\Database\Query\Builder
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotNull('orders.paid_at')
            ->whereNotNull('order_items.product_id')
            ->groupBy('order_items.product_id')
            ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as sold'));
    }
}
