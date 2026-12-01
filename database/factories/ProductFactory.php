<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'img' => Str::slug($name) . '.jpg',
            'category_id' => Category::factory(),
            'price' => fake()->numberBetween(5, 200) * 100,
            'stock' => 100,
        ];
    }

    public function onPromo(int $promoPrice): static
    {
        return $this->state(fn () => ['promo_price' => $promoPrice]);
    }
}
