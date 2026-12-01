<?php

namespace Tests\Feature;

use App\Livewire\Elements\ProductsList;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use App\Services\ProductSuggestions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductSuggestionsTest extends TestCase
{
    use RefreshDatabase;

    private function sell(Product $product, int $quantity, bool $paid = true): void
    {
        $order = Order::factory()->create(['paid_at' => $paid ? now() : null]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => 1000,
            'quantity' => $quantity,
            'line_total' => 1000 * $quantity,
        ]);
    }

    public function test_promo_first_then_best_sellers_then_cart_category_then_newest(): void
    {
        $category = Category::factory()->create();
        $inCart = Product::factory()->create(['category_id' => $category->id]);
        $sameCategory = Product::factory()->create(['category_id' => $category->id, 'created_at' => now()->subDays(10)]);
        $promo = Product::factory()->onPromo(100)->create(['price' => 1000, 'created_at' => now()->subDays(10)]);
        $bestSeller = Product::factory()->create(['created_at' => now()->subDays(10)]);
        $smallSeller = Product::factory()->create(['created_at' => now()->subDays(10)]);
        $unpaidSeller = Product::factory()->create(['created_at' => now()->subDays(10)]);
        $newest = Product::factory()->create(['created_at' => now()]);

        $this->sell($bestSeller, 10);
        $this->sell($smallSeller, 2);
        $this->sell($unpaidSeller, 50, paid: false);

        $cart = app(CartService::class)->add($inCart);

        $ids = app(ProductSuggestions::class)->for($cart, 5)->pluck('id')->all();

        $this->assertSame([$promo->id, $bestSeller->id, $smallSeller->id, $sameCategory->id, $newest->id], $ids);
    }

    public function test_excludes_cart_products_and_out_of_stock_and_respects_the_limit(): void
    {
        $inCart = Product::factory()->onPromo(100)->create(['price' => 1000]);
        $outOfStock = Product::factory()->onPromo(100)->create(['price' => 1000, 'stock' => 0]);
        Product::factory()->count(6)->create();

        $cart = app(CartService::class)->add($inCart);

        $suggestions = app(ProductSuggestions::class)->for($cart);

        $this->assertCount(4, $suggestions);
        $this->assertNotContains($inCart->id, $suggestions->pluck('id'));
        $this->assertNotContains($outOfStock->id, $suggestions->pluck('id'));
    }

    public function test_shop_shows_six_suggestions_and_hides_the_last_two_below_xxl(): void
    {
        Product::factory()->count(8)->create();

        $component = Livewire::test(ProductsList::class);

        $this->assertCount(6, $component->get('suggestions'));
        $this->assertSame(6, substr_count($component->html(), 'wire:key="suggestion-'));
        $this->assertSame(2, substr_count($component->html(), 'd-none d-xxl-block'));
    }

    public function test_adding_a_suggested_product_removes_it_from_the_suggestions(): void
    {
        $promo = Product::factory()->onPromo(100)->create(['price' => 1000]);
        Product::factory()->count(4)->create();

        $component = Livewire::test(ProductsList::class)
            ->assertSee('Nos suggestions');

        $this->assertContains($promo->id, $component->get('suggestions')->pluck('id'));

        $component->call('addProduct', $promo->id);

        $this->assertNotContains($promo->id, $component->get('suggestions')->pluck('id'));
    }
}
