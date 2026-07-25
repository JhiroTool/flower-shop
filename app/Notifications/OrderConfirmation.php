<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmation extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Order $order
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Order Confirmation - {$this->order->order_number}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Thank you for your order! Your order #{$this->order->order_number} has been received.")
            ->line("Order Total: $" . number_format($this->order->total, 2))
            ->line("Payment Method: " . ucfirst($this->order->payment_method))
            ->line("Status: " . ucfirst($this->order->status))
            ->action('View Order', url('/orders/' . $this->order->id))
            ->line('You will receive an update when your order ships.')
            ->line('Thank you for shopping with us!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'total' => $this->order->total,
            'status' => $this->order->status,
            'message' => "Order #{$this->order->order_number} has been placed successfully.",
        ];
    }
}
