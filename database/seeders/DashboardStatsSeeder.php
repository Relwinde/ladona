<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DashboardStatsSeeder extends Seeder
{
    /**
     * Create sample orders and payment attempts across the last 14 calendar days.
     * Run with: php artisan db:seed --class=DashboardStatsSeeder
     */
    public function run(): void
    {
        $today = now()->startOfDay();

        foreach (range(13, 0) as $daysAgo) {
            $day = $today->copy()->subDays($daysAgo);
            $ordersForDay = ($daysAgo % 5) + 1;

            for ($index = 0; $index < $ordersForDay; $index++) {
                [$status, $paymentState] = match ($index % 4) {
                    0 => [OrderStatus::PAID, 'successful'],
                    1 => [OrderStatus::COMPLETED, 'successful'],
                    2 => [OrderStatus::PENDING, 'pending'],
                    default => [OrderStatus::CANCELLED, 'failed'],
                };

                $this->createOrderWithPayment($day, $status, $paymentState);
            }
        }
    }

    private function createOrderWithPayment(Carbon $day, OrderStatus $status, string $paymentState): void
    {
        $order = Order::factory()
            ->onDay($day)
            ->withStatus($status)
            ->create();

        Payment::factory()
            ->for($order)
            ->state(['amount' => $order->total])
            ->onDay($day)
            ->{$paymentState}()
            ->create();
    }
}
