<?php
namespace App\Notifications;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class OrderStatusUpdatedNotification extends Notification implements ShouldQueue {
 use Queueable; public function __construct(private readonly Order $order,private readonly string $previous,private readonly string $current){} public function via(object $notifiable):array{return ['mail'];}
 public function toMail(object $notifiable):MailMessage{$mail=(new MailMessage)->subject('Order '.$this->order->order_number.' updated')->greeting('Hello '.$notifiable->name.',')->line('Previous status: '.$this->previous)->line('New status: '.$this->current)->line('Updated: '.now()->toDayDateTimeString())->action('View order',route('orders.show',$this->order)); if($this->order->cancellation_reason)$mail->line('Cancellation reason: '.$this->order->cancellation_reason); return $mail;}
}
