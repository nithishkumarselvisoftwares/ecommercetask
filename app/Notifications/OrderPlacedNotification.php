<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPlacedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Order $order) {}

    public function via(object $notifiable): array { return ['mail']; }

    public function toMail(object $notifiable): MailMessage
    {
        $products = $this->order->descriptions->groupBy('product_id')
            ->map(fn ($rows) => $rows->first()->product_name.' x '.$rows->count())
            ->implode(', ');

        return (new MailMessage)
            ->subject('Order '.$this->order->order_number.' placed')
            ->greeting('Thank you, '.$notifiable->name.'!')
            ->line('Products: '.$products)
            ->line('Subtotal: ₹'.number_format((float) $this->order->subtotal, 2))
            ->line('Shipping: ₹'.number_format((float) $this->order->shipping_charges, 2))
            ->line('Tax: ₹'.number_format((float) $this->order->tax_amount, 2))
            ->line('Total: ₹'.number_format((float) $this->order->total_amount, 2))
            ->line('Payment: COD / '.$this->order->payment_status)
            ->line('Delivery address: '.$this->order->address->full_address)
            ->action('View order', route('orders.show', $this->order));
    }
}
