<?php
namespace App\Listeners;

use App\Events\OrderPaid;
use App\Models\User;
use App\Notifications\OrderPaidNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Notification;
use Throwable;

class NotifyAdminsOfPaidOrder
{
    public function handle(OrderPaid $event): void
    {
        // The payment is already recorded: a failing notification must never break it.
        try {
            Notification::send($this->recipients(), new OrderPaidNotification($event->order));
        } catch (Throwable $e) {
            report($e);
        }
    }

    /**
     * Staff allowed to see the orders: through a role or a direct permission, plus
     * the Super Admin, who is granted everything by Gate::before without holding it.
     */
    private function recipients(): Collection
    {
        $hasPermission = fn(Builder $q) => $q->where('name', 'orders.view');

        return User::query()
            ->where(fn(Builder $q) => $q
                ->whereHas('roles', fn(Builder $role) => $role->where(fn(Builder $r) => $r
                    ->where('name', 'Super Admin')
                    ->orWhereHas('permissions', $hasPermission)))
                ->orWhereHas('permissions', $hasPermission))
            ->get();
    }
}
