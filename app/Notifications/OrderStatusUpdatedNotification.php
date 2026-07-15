<?php

namespace App\Notifications;

use App\Models\Order;
use App\Services\OrderEmailPresenter;
use App\Support\MailSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly Order $order,
        private readonly string $previous,
        private readonly string $current,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->order->loadMissing(['address', 'orderStatus', 'descriptions.product.images']);

        $presenter = app(OrderEmailPresenter::class);
        $products = $presenter->products($this->order);
        $mail = MailSender::message('orders')
            ->subject('Order '.$this->order->order_number.' is now '.ucfirst($this->current))
            ->view('notifications.order-details', [
                'customer' => $notifiable,
                'order' => $this->order,
                'products' => $products,
                'headline' => 'Your order status has changed',
                'previousStatus' => $this->previous,
                'currentStatus' => $this->current,
                'updatedAt' => now(),
            ]);

        return $presenter->embedProductImages($mail, $products);
    }
}
