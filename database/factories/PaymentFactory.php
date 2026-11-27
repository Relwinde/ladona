<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'method' => PaymentMethod::ORANGE_MONEY,
            'payer_phone' => '+22670' . fake()->numerify('######'),
            'amount' => fake()->numberBetween(10, 500) * 100,
            'currency' => 'XOF',
            'status' => PaymentStatus::PENDING,
        ];
    }
}
