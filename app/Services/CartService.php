<?php

namespace App\Services;

use App\Enums\CartStatus;
use App\Enums\Fulfillment;
use App\Exceptions\InsufficientStockException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\DeliveryAddress;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Resolves the visitor's active cart and turns it into an order.
 *
 * Guests are tracked with session('cart_id'): the session data survives the
 * session id regeneration done at login, so the guest cart can be attached
 * to the user once they sign in.
 */
class CartService
{
    public const SESSION_KEY = 'cart_id';

    public function __construct(
        private readonly StockService $stock,
        private readonly CouponService $coupons,
    ) {}

    /**
     * The visitor's active cart, or null if they don't have one yet.
     */
    public function find(): ?Cart
    {
        return $this->resolve(create: false);
    }

    /**
     * The visitor's active cart, created if needed.
     */
    public function current(): Cart
    {
        return $this->resolve(create: true);
    }

    /**
     * Add one unit, unless the cart already holds all the units in stock.
     */
    public function add(Product $product): Cart
    {
        $cart = $this->current();

        $inCart = (int) $cart->items()->where('product_id', $product->id)->value('quantity');
        if ($inCart >= $product->stock) {
            return $cart->load('items.product');
        }

        $item = $cart->items()->firstOrCreate(['product_id' => $product->id], ['quantity' => 0]);
        $item->increment('quantity');

        return $cart->load('items.product');
    }

    public function decrement(Product $product): ?Cart
    {
        $cart = $this->find();
        $item = $cart?->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->quantity > 1 ? $item->decrement('quantity') : $item->delete();
        }

        return $cart?->load('items.product');
    }

    public function remove(Product $product): ?Cart
    {
        $cart = $this->find();
        $cart?->items()->where('product_id', $product->id)->delete();

        return $cart?->load('items.product');
    }

    /**
     * Turn the cart into a pending order. Prices are copied from the products
     * at this moment and the total is computed here, never taken from the client.
     *
     * For a delivery, the fee and zone name are read from the chosen DeliveryAddress
     * and copied onto the order, so later fee changes don't alter past orders.
     *
     * @param array{customer_name: string, customer_whatsapp: string, customer_phone?: ?string, fulfillment: string|Fulfillment, delivery_address_id?: ?string, coupon_code?: ?string, notes?: ?string} $customer
     *
     * @throws InsufficientStockException|\App\Exceptions\InvalidCouponException
     */
    public function checkout(Cart $cart, array $customer): Order
    {
        $fulfillment = $customer['fulfillment'] instanceof Fulfillment
            ? $customer['fulfillment']
            : Fulfillment::from($customer['fulfillment']);

        $zone = $fulfillment === Fulfillment::DELIVERY
            ? DeliveryAddress::findOrFail($customer['delivery_address_id'] ?? null)
            : null;

        // Throws InvalidCouponException with a message for the customer.
        $coupon = filled($customer['coupon_code'] ?? null)
            ? $this->coupons->resolve($customer['coupon_code'], $customer['customer_whatsapp'], Auth::user())
            : null;

        $cart->load('items.product');
        $items = $cart->items->filter(fn (CartItem $item) => $item->product !== null);

        if ($items->isEmpty()) {
            throw new RuntimeException('Cannot checkout an empty cart.');
        }

        $shortages = $this->stock->shortages($items->map(fn (CartItem $item) => [
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'name' => $item->product->name,
        ]));

        if ($shortages) {
            throw new InsufficientStockException($shortages);
        }

        $order = DB::transaction(function () use ($cart, $items, $customer, $fulfillment, $zone, $coupon) {
            $subtotal = $items->sum(fn (CartItem $item) => $item->lineTotal());
            $deliveryFee = $zone ? (int) round($zone->fee) : 0;
            $discount = $coupon ? $this->coupons->discountFor($coupon, $subtotal, $deliveryFee) : 0;

            $order = Order::create([
                'user_id' => $cart->user_id ?? Auth::id(),
                'cart_id' => $cart->id,
                'customer_name' => $customer['customer_name'],
                'customer_whatsapp' => $customer['customer_whatsapp'],
                'customer_phone' => $customer['customer_phone'] ?? null,
                'fulfillment' => $fulfillment,
                'delivery_address' => $zone?->name,
                'notes' => $customer['notes'] ?? null,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'discount' => $discount,
                'total' => $subtotal + $deliveryFee - $discount,
            ]);

            $order->items()->createMany($items->map(fn (CartItem $item) => [
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'unit_price' => $item->unitPrice(),
                'quantity' => $item->quantity,
                'line_total' => $item->lineTotal(),
            ])->values()->all());

            $cart->update(['status' => CartStatus::CONVERTED]);

            return $order;
        });

        session()->forget(self::SESSION_KEY);

        return $order;
    }

    private function resolve(bool $create): ?Cart
    {
        $user = Auth::user();
        $sessionCart = $this->sessionCart();

        if ($user) {
            $cart = Cart::where('user_id', $user->id)
                ->where('status', CartStatus::ACTIVE)
                ->latest()
                ->first();

            // A guest cart from before login: attach it, or merge it into the user's cart.
            if ($sessionCart && $sessionCart->user_id === null) {
                if ($cart) {
                    $this->merge($sessionCart, $cart);
                } else {
                    $sessionCart->update(['user_id' => $user->id]);
                    $cart = $sessionCart;
                }
            } elseif ($sessionCart && $sessionCart->user_id === $user->id) {
                $cart ??= $sessionCart;
            }

            if (! $cart && $create) {
                $cart = Cart::create(['user_id' => $user->id]);
            }
        } else {
            $cart = $sessionCart && $sessionCart->user_id === null ? $sessionCart : null;

            if (! $cart && $create) {
                $cart = Cart::create();
            }
        }

        if (! $cart) {
            session()->forget(self::SESSION_KEY);

            return null;
        }

        session([self::SESSION_KEY => $cart->id]);

        return $cart->load('items.product');
    }

    private function sessionCart(): ?Cart
    {
        $id = session(self::SESSION_KEY);

        return $id
            ? Cart::whereKey($id)->where('status', CartStatus::ACTIVE)->first()
            : null;
    }

    private function merge(Cart $from, Cart $into): void
    {
        DB::transaction(function () use ($from, $into) {
            foreach ($from->items as $item) {
                $target = $into->items()->firstOrCreate(['product_id' => $item->product_id], ['quantity' => 0]);
                $target->increment('quantity', $item->quantity);
            }

            $from->items()->delete();
            $from->update(['status' => CartStatus::ABANDONED]);
        });
    }
}
