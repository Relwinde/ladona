<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPromoTest extends TestCase
{
    use RefreshDatabase;

    public function test_promo_applies_only_within_its_period_and_below_the_price(): void
    {
        $product = Product::factory()->create(['price' => 5000]);
        $this->assertFalse($product->isOnPromo());
        $this->assertSame(5000, $product->currentPrice());

        $product->update(['promo_price' => 3500]);
        $this->assertTrue($product->isOnPromo());
        $this->assertSame(3500, $product->currentPrice());
        $this->assertSame(30, $product->discountPercent());

        $product->update(['promo_starts_at' => now()->addDay()]);
        $this->assertFalse($product->isOnPromo());

        $product->update(['promo_starts_at' => now()->subDays(2), 'promo_ends_at' => now()->subDay()]);
        $this->assertFalse($product->isOnPromo());
        $this->assertSame(5000, $product->currentPrice());

        $product->update(['promo_ends_at' => now()->addDay()]);
        $this->assertTrue($product->isOnPromo());

        $product->update(['promo_price' => 6000]);
        $this->assertFalse($product->isOnPromo());
    }

    public function test_on_promo_scope_matches_is_on_promo(): void
    {
        $current = Product::factory()->onPromo(3000)->create(['price' => 4000]);
        Product::factory()->create(['price' => 4000]);
        Product::factory()->onPromo(3000)->create(['price' => 4000, 'promo_ends_at' => now()->subHour()]);
        Product::factory()->onPromo(3000)->create(['price' => 4000, 'promo_starts_at' => now()->addHour()]);
        Product::factory()->onPromo(5000)->create(['price' => 4000]);

        $this->assertSame([$current->id], Product::onPromo()->pluck('id')->all());
    }

    public function test_cart_and_order_use_the_promo_price(): void
    {
        $product = Product::factory()->onPromo(1500)->create(['price' => 2000]);
        $carts = app(CartService::class);
        $carts->add($product);
        $cart = $carts->add($product);

        $this->assertSame(3000, $cart->total());

        $order = $carts->checkout($cart, [
            'customer_name' => 'Awa',
            'customer_whatsapp' => '+22670000000',
            'fulfillment' => 'pickup',
        ]);

        $this->assertSame(3000, $order->total);
        $this->assertSame(1500, $order->items()->first()->unit_price);
    }

    public function test_expired_promo_is_charged_at_the_normal_price(): void
    {
        $product = Product::factory()->onPromo(1500)->create(['price' => 2000, 'promo_ends_at' => now()->subMinute()]);
        $carts = app(CartService::class);
        $cart = $carts->add($product);

        $order = $carts->checkout($cart, [
            'customer_name' => 'Awa',
            'customer_whatsapp' => '+22670000000',
            'fulfillment' => 'pickup',
        ]);

        $this->assertSame(2000, $order->total);
    }
}
