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

class ProductPriceDroppedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly Product $product,
        private readonly int $previousPriceCents,
        private readonly int $currentPriceCents,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $images = ProductMail::galleryImages($this->product);
        $imageCids = $images->keys()->map(fn (int $index) => $index === 0
            ? 'price-drop-product-'.$this->product->getKey().'@bluriz.local'
            : 'price-drop-product-'.$this->product->getKey().'-gallery-'.($index + 1).'@bluriz.local')->all();
        $unsubscribeUrl = URL::signedRoute('marketing.unsubscribe', ['user' => $notifiable->getKey()]);
        $savingsCents = $this->previousPriceCents - $this->currentPriceCents;
        $discountPercentage = (int) round(($savingsCents / $this->previousPriceCents) * 100);
        $previousPrice = $this->previousPriceCents / 100;
        $currentPrice = $this->currentPriceCents / 100;
        $savings = $savingsCents / 100;

        $mail = MailSender::message('price_drops')
            ->subject('Price drop: Save '.$discountPercentage.'% on '.$this->product->product_name)
            ->view('notifications.product-published', [
                'customerName' => $notifiable->name,
                'product' => $this->product,
                'imageCids' => $imageCids,
                'productImageCount' => $this->product->images->count(),
                'productUrl' => route('products.show', $this->product),
                'appName' => config('app.name'),
                'unsubscribeUrl' => $unsubscribeUrl,
                'eyebrow' => 'Price drop',
                'lead' => 'Great news. The price dropped from ₹'.number_format($previousPrice, 2).' to ₹'.number_format($currentPrice, 2).'. Save ₹'.number_format($savings, 2).' ('.$discountPercentage.'%) when you order now.',
                'previousPrice' => $previousPrice,
                'currentPrice' => $currentPrice,
                'savings' => $savings,
                'discountPercentage' => $discountPercentage,
                'buttonText' => 'Shop at the new price',
                'footerMessage' => 'You received this email because a product price dropped at '.config('app.name').'.',
            ]);

        return ProductMail::attachHeadersAndImages($mail, $images, $imageCids, $unsubscribeUrl);
    }
}
