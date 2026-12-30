<?php
namespace App\Livewire\Elements\Admin;

use App\Models\User;
use App\Notifications\OrderPaidNotification;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Carbon;
use Livewire\Component;

/**
 * Bell of the admin header listing the paid orders. Refreshed by polling (there is no broadcaster):
 * each poll announces the new ones to the browser (toast, sound, system notification).
 */
class PaidOrdersNotifications extends Component
{
    /**
     * Last notifications already announced in this session, so that moving from page to page
     * neither repeats nor loses one: ['until' => created_at of the last one, 'ids' => those created at that second,
     * 'checked_at' => time of the last check].
     */
    private const ANNOUNCED = 'admin_notifications.announced';

    /**
     * Back after a while (no admin page polling meanwhile): what came in the meantime
     * only shows in the bell, without a burst of toasts.
     */
    private const MAX_DELAY_MINUTES = 2;

    public function mount(): void
    {
        $this->ensureCanViewOrders();

        $checkedAt = session(self::ANNOUNCED . '.checked_at');

        if (! $checkedAt || Carbon::parse($checkedAt)->lt(now()->subMinutes(self::MAX_DELAY_MINUTES))) {
            $this->announceUpTo(now()->startOfSecond());
        }
    }

    public function poll(): void
    {
        $this->ensureCanViewOrders();

        $announced = session(self::ANNOUNCED);

        if (! $announced) {
            $this->announceUpTo(now()->startOfSecond());
            return;
        }

        $fresh = $this->paidNotifications()
            ->whereNull('read_at')
            ->where('created_at', '>=', $announced['until'])
            ->whereNotIn('id', $announced['ids'])
            ->reorder('created_at')
            ->get();

        if ($fresh->isEmpty()) {
            $this->remember($announced['until'], $announced['ids']);
            return;
        }

        $until = $fresh->last()->created_at->toDateTimeString();
        $ids = $fresh->filter(fn(DatabaseNotification $n) => $n->created_at->toDateTimeString() === $until)->pluck('id');

        if ($until === $announced['until']) {
            $ids = $ids->merge($announced['ids']);
        }

        $this->remember($until, $ids->values()->all());

        $this->dispatch('paid-orders-received', orders: $fresh->map(fn(DatabaseNotification $n) => [
            'id' => $n->data['order_id'],
            'reference' => $n->data['reference'],
            'customer_name' => $n->data['customer_name'],
            'total' => $this->formatTotal($n),
            'url' => $this->orderUrl($n),
        ])->all());
    }

    public function open(string $notificationId): void
    {
        $this->ensureCanViewOrders();

        // Only among the notifications of the signed-in admin.
        $notification = $this->user()->notifications()->findOrFail($notificationId);
        $notification->markAsRead();

        $this->redirect($this->orderUrl($notification));
    }

    public function markAllAsRead(): void
    {
        $this->ensureCanViewOrders();

        $this->paidNotifications()->whereNull('read_at')->update(['read_at' => now()]);
    }

    public function formatTotal(DatabaseNotification $notification): string
    {
        return number_format((int) $notification->data['total'], 0, ',', ' ') . ' FCFA';
    }

    public function orderUrl(DatabaseNotification $notification): string
    {
        return route('orders.index', ['order' => $notification->data['order_id']]);
    }

    /**
     * Everything up to $until counts as announced (shown in the bell, but no toast).
     */
    private function announceUpTo(Carbon $until): void
    {
        $this->remember(
            $until->toDateTimeString(),
            $this->paidNotifications()->where('created_at', '>=', $until)->pluck('id')->all(),
        );
    }

    /**
     * @param array<int, string> $ids
     */
    private function remember(string $until, array $ids): void
    {
        session()->put(self::ANNOUNCED, [
            'until' => $until,
            'ids' => $ids,
            'checked_at' => now()->toDateTimeString(),
        ]);
    }

    private function paidNotifications(): MorphMany
    {
        return $this->user()->notifications()->where('type', OrderPaidNotification::class);
    }

    private function user(): User
    {
        return auth()->user();
    }

    private function ensureCanViewOrders(): void
    {
        abort_unless(auth()->user()?->can('orders.view'), 403);
    }

    public function render()
    {
        return view('livewire.elements.admin.paid-orders-notifications', [
            'notifications' => $this->paidNotifications()->latest()->limit(10)->get(),
            'unreadCount' => $this->paidNotifications()->whereNull('read_at')->count(),
        ]);
    }
}
