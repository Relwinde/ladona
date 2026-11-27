<?php

namespace Database\Factories;

use App\Enums\Fulfillment;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(10, 500) * 100;

        return [
            'customer_name' => fake()->name(),
            'customer_whatsapp' => '+22670' . fake()->numerify('######'),
            'fulfillment' => Fulfillment::PICKUP,
            'subtotal' => $subtotal,
            'delivery_fee' => 0,
            'total' => $subtotal,
            'status' => OrderStatus::PENDING,
        ];
    }
}
