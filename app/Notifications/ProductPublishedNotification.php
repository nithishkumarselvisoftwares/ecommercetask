<?php
namespace App\Notifications;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class ProductPublishedNotification extends Notification implements ShouldQueue {
 use Queueable; public function __construct(private readonly Product $product){} public function via(object $notifiable): array{return ['mail'];}
 public function toMail(object $notifiable): MailMessage{return (new MailMessage)->subject('New product: '.$this->product->product_name)->greeting('Hello '.$notifiable->name.',')->line($this->product->product_name.' is now available.')->line('SKU: '.$this->product->sku)->line('Category: '.$this->product->category?->name)->line('Price: ₹'.number_format((float)$this->product->price,2))->line(mb_strimwidth($this->product->description,0,180,'...'))->action('View product',route('products.show',$this->product));}
}
