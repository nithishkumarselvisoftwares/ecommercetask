<?php

namespace App\Notifications;

use App\Models\Order;
use App\Services\OrderEmailPresenter;
use App\Support\MailSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPlacedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Order $order) {}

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
            ->subject('Order '.$this->order->order_number.' placed successfully')
            ->view('notifications.order-details', [
                'customer' => $notifiable,
                'order' => $this->order,
                'products' => $products,
                'headline' => 'Thank you for your order',
                'previousStatus' => null,
                'currentStatus' => $this->order->orderStatus?->status ?? 'pending',
                'updatedAt' => $this->order->created_at ?? now(),
            ]);

        return $presenter->embedProductImages($mail, $products);
    }
}
