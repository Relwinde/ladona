<?php
namespace App\Livewire\Elements\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Notifications\OrderPaidNotification;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;

class OrdersTable extends DataTable
{
    public string $model = Order::class;
    public string $path  = '/admin/orders';

    public array $columns = [
        'reference'     => ['name' => 'Référence', 'sortable' => true],
        'customer_name' => ['name' => 'Client', 'sortable' => true],
        'fulfillment'   => ['name' => 'Mode'],
        'total'         => ['name' => 'Total', 'sortable' => true],
        'status'        => ['name' => 'Statut'],
        'created_at'    => ['name' => 'Passée le', 'sortable' => true],
        'actions'       => ['name' => 'Actions'],
    ];

    public array $searchAttrs = ['reference', 'customer_name', 'customer_whatsapp'];

    /**
     * Most recent orders first. Redeclared with its attribute so the URL binding is kept.
     */
    #[Url( as : 'sort_order', keep: true)]
    public string $sortOrder = 'desc';

    #[Url]
    public ?string $status = null;

    public ?string $selectedOrderId = null;

    /**
     * Feedback of the last status change. Kept as state rather than flashed to the
     * session so the periodic refresh (wire:poll) does not wipe it out.
     * @var array{type: string, message: string, whatsapp_url?: string}|null
     */
    public ?array $alert = null;

    /**
     * ?order=<id> (link of a notification) opens the detail of that order.
     */
    public function mount(Collection $_): void
    {
        parent::mount($_);

        $orderId = request()->query('order');

        if (is_string($orderId) && Order::whereKey($orderId)->exists()) {
            $this->showOrder($orderId);
        }
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    protected function filter(Builder $query): Builder
    {
        $status = OrderStatus::tryFrom((string) $this->status);

        return $query->when($status, fn(Builder $q) => $q->where('status', $status));
    }

    #[Computed]
    public function selectedOrder(): ?Order
    {
        if (! $this->selectedOrderId) {
            return null;
        }

        return Order::with(['items', 'payments' => fn($q) => $q->latest()])->find($this->selectedOrderId);
    }

    public function showOrder(string $orderId): void
    {
        abort_unless(auth()->user()?->can('orders.view'), 403);

        $this->selectedOrderId = $orderId;
        unset($this->selectedOrder);

        // Seen: its "paid" notification no longer counts as unread.
        auth()->user()->unreadNotifications()
            ->where('type', OrderPaidNotification::class)
            ->where('data->order_id', $orderId)
            ->update(['read_at' => now()]);

        $this->dispatch('order-detail-open');
    }

    public function transition(string $orderId, string $status): void
    {
        abort_unless(auth()->user()?->can('orders.update'), 403);

        $this->alert = null;

        $order = Order::findOrFail($orderId);

        try {
            $order->transitionTo(OrderStatus::from($status));
        } catch (DomainException $e) {
            $this->alert = ['type' => 'error', 'message' => $e->getMessage()];
            return;
        }

        unset($this->selectedOrder, $this->items);

        $this->alert = [
            'type'         => 'success',
            'message'      => __('Commande :reference : :status.', [
                'reference' => $order->reference,
                'status'    => $order->status->render(),
            ]),
            'whatsapp_url' => $order->whatsappUrl(),
        ];
    }

    public function dismissAlert(): void
    {
        $this->alert = null;
    }

    public function render()
    {
        return view('livewire.elements.admin.orders-table');
    }
}
