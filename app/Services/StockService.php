<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Every change of products.stock goes through here so it is written to
 * the stock_movements history in the same transaction.
 */
class StockService
{
    /**
     * Record the stock entered when the product is created.
     */
    public function initialize(Product $product, int $quantity, ?User $user = null): ?StockMovement
    {
        if ($quantity <= 0) {
            return null;
        }

        return $this->record($product, StockMovementType::INITIAL, $quantity, user: $user);
    }

    public function supply(Product $product, int $quantity, ?string $reason = null, ?User $user = null): StockMovement
    {
        $this->assertPositive($quantity);

        return $this->record($product, StockMovementType::SUPPLY, $quantity, $reason, user: $user);
    }

    /**
     * Take units out of the stock (loss, tasting, own use…). Never goes below zero.
     *
     * @throws InsufficientStockException
     */
    public function withdraw(Product $product, int $quantity, string $reason, ?User $user = null): StockMovement
    {
        $this->assertPositive($quantity);

        return $this->record($product, StockMovementType::WITHDRAWAL, -$quantity, $reason, user: $user, allowNegative: false);
    }

    /**
     * Products whose requested quantity is above the stock.
     *
     * @param iterable<array{product_id: ?string, quantity: int, name: string}> $lines
     * @return array<string, int> product name => quantity available
     */
    public function shortages(iterable $lines): array
    {
        $requested = [];
        $names = [];

        foreach ($lines as $line) {
            if (! $line['product_id']) {
                continue;
            }

            $requested[$line['product_id']] = ($requested[$line['product_id']] ?? 0) + $line['quantity'];
            $names[$line['product_id']] = $line['name'];
        }

        $stocks = Product::whereKey(array_keys($requested))->pluck('stock', 'id');

        $shortages = [];
        foreach ($requested as $productId => $quantity) {
            $available = (int) ($stocks[$productId] ?? 0);

            if ($quantity > $available) {
                $shortages[$names[$productId]] = $available;
            }
        }

        return $shortages;
    }

    /**
     * Shortages of an order's lines (checked before the customer is debited).
     *
     * @return array<string, int>
     */
    public function orderShortages(Order $order): array
    {
        return $this->shortages($order->items()->get()->map(fn ($item) => [
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'name' => $item->product_name,
        ]));
    }

    /**
     * Take the ordered units out of the stock once the order is paid.
     * The customer has already been debited, so this never refuses: the stock
     * can go below zero when two customers bought the last units at once.
     * Safe to call several times for the same order.
     */
    public function reserveForOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            Order::whereKey($order->getKey())->lockForUpdate()->first();

            if ($order->stockMovements()->where('type', StockMovementType::ORDER)->exists()) {
                return;
            }

            $items = $order->items()->whereNotNull('product_id')->with('product')->orderBy('product_id')->get();

            foreach ($items as $item) {
                if ($item->product) {
                    $this->record($item->product, StockMovementType::ORDER, -$item->quantity, order: $order);
                }
            }
        });
    }

    /**
     * Put back what reserveForOrder() took, when the order is cancelled.
     * Safe to call several times, and does nothing for an order that reserved nothing.
     */
    public function releaseForOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            Order::whereKey($order->getKey())->lockForUpdate()->first();

            if ($order->stockMovements()->where('type', StockMovementType::ORDER_CANCELLED)->exists()) {
                return;
            }

            $reserved = $order->stockMovements()
                ->where('type', StockMovementType::ORDER)
                ->with('product')
                ->orderBy('product_id')
                ->get();

            foreach ($reserved as $movement) {
                $this->record($movement->product, StockMovementType::ORDER_CANCELLED, abs($movement->quantity), order: $order);
            }
        });
    }

    private function record(
        Product $product,
        StockMovementType $type,
        int $quantity,
        ?string $reason = null,
        ?Order $order = null,
        ?User $user = null,
        bool $allowNegative = true,
    ): StockMovement {
        return DB::transaction(function () use ($product, $type, $quantity, $reason, $order, $user, $allowNegative) {
            $current = (int) Product::whereKey($product->getKey())->lockForUpdate()->value('stock');
            $stockAfter = $current + $quantity;

            if (! $allowNegative && $stockAfter < 0) {
                throw new InsufficientStockException([$product->name => $current]);
            }

            Product::whereKey($product->getKey())->update(['stock' => $stockAfter]);
            $product->stock = $stockAfter;
            $product->syncOriginalAttribute('stock');

            return $product->stockMovements()->create([
                'type' => $type,
                'quantity' => $quantity,
                'stock_after' => $stockAfter,
                'reason' => $reason,
                'order_id' => $order?->getKey(),
                'user_id' => $user?->getKey(),
            ]);
        });
    }

    private function assertPositive(int $quantity): void
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('The quantity must be at least 1.');
        }
    }
}
