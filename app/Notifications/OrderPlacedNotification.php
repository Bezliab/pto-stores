<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OrderPlacedNotification extends Notification
{
    public function __construct(public Order $order) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Order Confirmed – {$this->order->order_number}")
            ->greeting("Hello {$notifiable->name}!")
            ->line("Your order {$this->order->order_number} has been placed successfully.")
            ->line("Total: ₦" . number_format($this->order->total, 2))
            ->action('Track Your Order', route('customer.orders.show', $this->order->order_number));
    }

    public function toArray($notifiable): array
    {
        return [
            'order_number' => $this->order->order_number,
            'total'        => $this->order->total,
            'status'       => $this->order->status,
        ];
    }
}
