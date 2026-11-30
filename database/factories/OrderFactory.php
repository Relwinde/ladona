<?php

namespace Database\Factories;

use App\Enums\Fulfillment;
use App\Enums\OrderStatus;
use Carbon\Carbon;
use Carbon\CarbonInterface;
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

    /** Place the order at a random time during the given day. */
    public function onDay(CarbonInterface|string $day): static
    {
        $createdAt = $this->timestampOn($day);

        return $this->state([
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }

    public function withStatus(OrderStatus $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
            'paid_at' => $status === OrderStatus::PENDING || $status === OrderStatus::CANCELLED
                ? null
                : ($attributes['created_at'] ?? now()),
        ]);
    }

    public function paid(): static
    {
        return $this->withStatus(OrderStatus::PAID);
    }

    private function timestampOn(CarbonInterface|string $day): Carbon
    {
        $date = $day instanceof CarbonInterface ? $day->copy() : Carbon::parse($day);

        return $date->startOfDay()->addMinutes(fake()->numberBetween(0, 1439));
    }
}
