<?php
namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Tells the staff that an order was paid. Shown in the admin header (bell, toast, browser notification).
 */
class OrderPaidNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Order $order,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Snapshot of the order, so the list is shown without loading the orders.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'reference' => $this->order->reference,
            'customer_name' => $this->order->customer_name,
            'total' => $this->order->total,
            'fulfillment' => $this->order->fulfillment?->render(),
        ];
    }
}
