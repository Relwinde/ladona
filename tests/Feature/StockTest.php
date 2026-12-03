<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Livewire\Elements\Admin\StockMovementsTable;
use App\Livewire\Elements\ProductsList;
use App\Livewire\Pages\OrderPage;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\CartService;
use App\Services\StockService;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class StockTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PermissionSeeder::class);
    }

    private function stock(): StockService
    {
        return app(StockService::class);
    }

    private function admin(): User
    {
        return User::factory()->create()->assignRole('Super Admin');
    }

    private function orderFor(Product $product, int $quantity): Order
    {
        $order = Order::factory()->create(['status' => OrderStatus::PENDING]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $product->price,
            'quantity' => $quantity,
            'line_total' => $product->price * $quantity,
        ]);

        return $order;
    }

    public function test_supply_adds_to_the_stock_and_is_recorded(): void
    {
        $user = $this->admin();
        $product = Product::factory()->create(['stock' => 4]);

        $this->stock()->supply($product, 6, 'Livraison fournisseur', $user);

        $this->assertSame(10, $product->fresh()->stock);
        $movement = StockMovement::sole();
        $this->assertSame(StockMovementType::SUPPLY, $movement->type);
        $this->assertSame(6, $movement->quantity);
        $this->assertSame(10, $movement->stock_after);
        $this->assertSame($user->id, $movement->user_id);
    }

    public function test_withdrawal_above_the_stock_is_refused(): void
    {
        $product = Product::factory()->create(['stock' => 3]);

        try {
            $this->stock()->withdraw($product, 4, 'Casse');
            $this->fail('The withdrawal should have been refused.');
        } catch (InsufficientStockException $e) {
            $this->assertSame([$product->name => 3], $e->shortages);
        }

        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame(0, StockMovement::count());

        $this->stock()->withdraw($product, 3, 'Casse');
        $this->assertSame(0, $product->fresh()->stock);
    }

    public function test_paid_order_reserves_the_stock_once(): void
    {
        $product = Product::factory()->create(['stock' => 10]);
        $order = $this->orderFor($product, 3);

        $order->markAsPaid();
        $this->stock()->reserveForOrder($order->fresh());

        $this->assertSame(7, $product->fresh()->stock);
        $movement = StockMovement::sole();
        $this->assertSame(StockMovementType::ORDER, $movement->type);
        $this->assertSame(-3, $movement->quantity);
        $this->assertSame($order->id, $movement->order_id);
    }

    public function test_payment_confirmed_after_a_sell_out_still_reserves(): void
    {
        $product = Product::factory()->create(['stock' => 1]);
        $order = $this->orderFor($product, 2);

        $order->markAsPaid();

        $this->assertSame(-1, $product->fresh()->stock);
    }

    public function test_cancelling_a_paid_order_gives_the_stock_back(): void
    {
        $product = Product::factory()->create(['stock' => 10]);
        $order = $this->orderFor($product, 3);
        $order->markAsPaid();

        $order->fresh()->transitionTo(OrderStatus::CANCELLED);
        $this->stock()->releaseForOrder($order);

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame(1, StockMovement::where('type', StockMovementType::ORDER_CANCELLED)->count());
    }

    public function test_cancelling_an_unpaid_order_does_not_touch_the_stock(): void
    {
        $product = Product::factory()->create(['stock' => 10]);
        $order = $this->orderFor($product, 3);

        $order->transitionTo(OrderStatus::CANCELLED);

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame(0, StockMovement::count());
    }

    public function test_checkout_is_refused_when_the_stock_is_short(): void
    {
        $product = Product::factory()->create(['stock' => 2]);
        $carts = app(CartService::class);
        $carts->add($product);
        $carts->add($product);
        Product::whereKey($product->id)->update(['stock' => 1]);

        Livewire::test(ProductsList::class)
            ->call('set_step_number')
            ->set('customer_name', 'Awa')
            ->set('customer_whatsapp', '+22670000000')
            ->set('fulfillment', 'pickup')
            ->call('placeOrder')
            ->assertHasErrors('cart')
            ->assertSet('step_number', 2)
            ->assertSee('Stock insuffisant');

        $this->assertSame(0, Order::count());
    }

    public function test_cart_cannot_hold_more_than_the_stock(): void
    {
        $product = Product::factory()->create(['stock' => 1]);
        $carts = app(CartService::class);

        $carts->add($product);
        $cart = $carts->add($product);

        $this->assertSame(1, $cart->itemsCount());
    }

    public function test_payment_is_not_sent_when_the_stock_ran_out(): void
    {
        config(['services.orange_money' => array_merge(config('services.orange_money'), [
            'base_url' => 'https://api-connect.orange.test',
            'client_id' => 'client-id',
            'client_secret' => 'client-secret-value',
            'api_key' => 'api-key-value',
            'organization_id' => 'ORG-1',
            'merchant_msisdn' => '+22675000000',
            'api_username' => 'merchant_user',
            'api_password' => 'merchant-password-value',
        ])]);
        Http::fake();

        $product = Product::factory()->create(['stock' => 5]);
        $user = User::factory()->create();
        $this->actingAs($user);
        app(CartService::class)->add($product);

        Livewire::test(ProductsList::class)
            ->set('customer_name', 'Awa')
            ->set('customer_whatsapp', '+22670000000')
            ->set('fulfillment', 'pickup')
            ->call('placeOrder')
            ->assertRedirect(Order::sole()->trackingUrl());

        Product::whereKey($product->id)->update(['stock' => 0]);

        Livewire::test(OrderPage::class, ['order' => Order::sole()])
            ->set('otp', '482913')
            ->call('payOrder')
            ->assertSee('Stock insuffisant');

        Http::assertNothingSent();
        $this->assertSame(OrderStatus::PENDING, Order::sole()->status);
    }

    public function test_product_creation_records_the_initial_stock(): void
    {
        $this->actingAs($this->admin());
        $category = Category::factory()->create();

        // A real 1x1 PNG (square), so the test doesn't need the GD extension.
        $path = tempnam(sys_get_temp_dir(), 'img');
        file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=='));

        $this->post(route('products.store'), [
            'name' => 'Bissap',
            'price' => 500,
            'stock' => 12,
            'category_id' => $category->id,
            'img' => new UploadedFile($path, 'bissap.png', 'image/png', null, true),
        ])->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Bissap')->sole();
        $this->assertSame(12, $product->stock);
        $this->assertSame(StockMovementType::INITIAL, $product->stockMovements()->sole()->type);

        @unlink(public_path('assets/img/product/' . $product->img));
    }

    public function test_product_update_does_not_change_the_stock(): void
    {
        $this->actingAs($this->admin());
        $product = Product::factory()->create(['stock' => 8]);

        $this->put(route('products.update', $product), [
            'name' => $product->name,
            'price' => 900,
            'stock' => 999,
            'category_id' => $product->category_id,
        ])->assertRedirect(route('products.index'));

        $this->assertSame(8, $product->fresh()->stock);
        $this->assertSame(900, (int) $product->fresh()->price);
    }

    public function test_admin_supplies_and_withdraws_from_the_stock_page(): void
    {
        $this->actingAs($this->admin());
        $product = Product::factory()->create(['stock' => 5]);

        $this->get(route('products.stock', $product))->assertOk()->assertSee('Approvisionner');

        Livewire::test(StockMovementsTable::class, ['productId' => $product->id])
            ->call('openForm', 'supply')
            ->set('quantity', 10)
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('stock-saved')
            ->call('openForm', 'withdrawal')
            ->set('quantity', 2)
            ->call('save')
            ->assertHasErrors('reason')
            ->set('reason', 'Casse')
            ->call('save')
            ->assertHasNoErrors()
            ->call('openForm', 'withdrawal')
            ->set('quantity', 50)
            ->set('reason', 'Erreur')
            ->call('save')
            ->assertHasErrors('quantity')
            ->assertSee('Casse');

        $this->assertSame(13, $product->fresh()->stock);
    }

    public function test_stock_update_requires_the_permission(): void
    {
        $role = Role::findOrCreate('Lecteur', 'web');
        $role->givePermissionTo('products.view');
        $this->actingAs(User::factory()->create()->assignRole($role));
        $product = Product::factory()->create(['stock' => 5]);

        Livewire::test(StockMovementsTable::class, ['productId' => $product->id])
            ->set('quantity', 10)
            ->call('save')
            ->assertForbidden();

        $this->assertSame(5, $product->fresh()->stock);
    }
}
