<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Carbon\Carbon;
use Carbon\CarbonInterface;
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

    /** Place the payment attempt at a random time during the given day. */
    public function onDay(CarbonInterface|string $day): static
    {
        $createdAt = $this->timestampOn($day);

        return $this->state([
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }

    public function successful(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PaymentStatus::SUCCESS,
            'provider_reference' => 'DEMO-' . fake()->bothify('########'),
            'provider_code' => '0',
            'provider_message' => 'Paiement confirmé (simulation)',
            'paid_at' => $attributes['created_at'] ?? now(),
        ]);
    }

    public function failed(): static
    {
        return $this->state([
            'status' => PaymentStatus::FAILED,
            'provider_code' => 'DEMO_FAILED',
            'provider_message' => 'Paiement échoué (simulation)',
            'paid_at' => null,
        ]);
    }

    public function pending(): static
    {
        return $this->state([
            'status' => PaymentStatus::PENDING,
            'paid_at' => null,
        ]);
    }

    private function timestampOn(CarbonInterface|string $day): Carbon
    {
        $date = $day instanceof CarbonInterface ? $day->copy() : Carbon::parse($day);

        return $date->startOfDay()->addMinutes(fake()->numberBetween(0, 1439));
    }
}
