<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DashboardStatsSeeder extends Seeder
{
    /**
     * Create sample client orders and payment attempts across the current and previous months.
     * Run with: php artisan db:seed --class=DashboardStatsSeeder
     */
    public function run(): void
    {
        $today = now()->startOfDay();
        $start = now()->startOfMonth()->subMonth()->startOfDay();

        for ($day = $start->copy(); $day->lte($today); $day->addDay()) {
            $daysAgo = $day->diffInDays($today);
            $ordersForDay = ($daysAgo % 5) + 1;

            for ($index = 0; $index < $ordersForDay; $index++) {
                [$status, $paymentState] = match ($index % 4) {
                    0 => [OrderStatus::PAID, 'successful'],
                    1 => [OrderStatus::COMPLETED, 'successful'],
                    2 => [OrderStatus::PENDING, 'pending'],
                    default => [OrderStatus::CANCELLED, 'failed'],
                };

                $client = User::factory()->client()->create();

                $this->createOrderWithPayment($day, $status, $paymentState, $client);
            }
        }
    }

    private function createOrderWithPayment(Carbon $day, OrderStatus $status, string $paymentState, User $client): void
    {
        $order = Order::factory()
            ->for($client, 'user')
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
