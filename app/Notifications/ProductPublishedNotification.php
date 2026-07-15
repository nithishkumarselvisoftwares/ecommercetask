<?php

namespace App\Notifications;

use App\Models\Product;
use App\Support\MailSender;
use App\Support\ProductMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class ProductPublishedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Product $product) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $images = ProductMail::galleryImages($this->product);
        $imageCids = $images->keys()->map(fn (int $index) => $index === 0
            ? 'product-'.$this->product->getKey().'-primary@bluriz.local'
            : 'product-'.$this->product->getKey().'-gallery-'.($index + 1).'@bluriz.local')->all();
        $unsubscribeUrl = URL::signedRoute('marketing.unsubscribe', ['user' => $notifiable->getKey()]);

        $mail = MailSender::message('product_updates')
            ->subject('New product: '.$this->product->product_name)
            ->view('notifications.product-published', [
                'customerName' => $notifiable->name,
                'product' => $this->product,
                'imageCids' => $imageCids,
                'productImageCount' => $this->product->images->count(),
                'productUrl' => route('products.show', $this->product),
                'appName' => config('app.name'),
                'unsubscribeUrl' => $unsubscribeUrl,
            ]);

        return ProductMail::attachHeadersAndImages($mail, $images, $imageCids, $unsubscribeUrl);
    }
}
