<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;

class OrderUpdated extends Notification
{
    public function __construct(public Order $order, public string $title, public string $message)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'code' => $this->order->code,
            'title' => $this->title,
            'message' => $this->message,
            'url' => route('orders.show', $this->order),
        ];
    }
}
