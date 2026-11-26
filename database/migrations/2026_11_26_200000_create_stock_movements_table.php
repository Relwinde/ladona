<?php

use App\Enums\StockMovementType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('product_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            // Signed: positive for an entry, negative for an exit.
            $table->integer('quantity');
            $table->integer('stock_after');
            $table->string('reason')->nullable();
            $table->foreignUlid('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['product_id', 'created_at']);
        });

        // Start each existing product's history from its current stock.
        $now = now();
        DB::table('products')->where('stock', '>', 0)->orderBy('id')->select(['id', 'stock'])
            ->chunk(200, function ($products) use ($now) {
                DB::table('stock_movements')->insert($products->map(fn ($product) => [
                    'product_id' => $product->id,
                    'type' => StockMovementType::INITIAL->value,
                    'quantity' => $product->stock,
                    'stock_after' => $product->stock,
                    'reason' => 'Stock existant à la mise en place de l\'historique',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all());
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
