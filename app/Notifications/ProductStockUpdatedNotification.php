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

class ProductStockUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly Product $product,
        private readonly int $previousQuantity,
        private readonly int $currentQuantity,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $images = ProductMail::galleryImages($this->product);
        $imageCids = $images->keys()->map(fn (int $index) => $index === 0
            ? 'stock-product-'.$this->product->getKey().'@bluriz.local'
            : 'stock-product-'.$this->product->getKey().'-gallery-'.($index + 1).'@bluriz.local')->all();
        $unsubscribeUrl = URL::signedRoute('marketing.unsubscribe', ['user' => $notifiable->getKey()]);
        $increased = $this->currentQuantity > $this->previousQuantity;
        $difference = abs($this->currentQuantity - $this->previousQuantity);

        if ($increased) {
            $subject = $this->product->product_name.' stock replenished - '.$difference.' added';
            $eyebrow = 'Stock replenished';
            $lead = $difference.' new '.str('unit')->plural($difference).' just arrived. Stock increased from '.$this->previousQuantity.' to '.$this->currentQuantity.'. Order while it is available.';
            $buttonText = 'Shop now';
        } elseif ($this->currentQuantity > 0) {
            $subject = $this->product->product_name.' is selling fast - only '.$this->currentQuantity.' left';
            $eyebrow = 'Selling fast';
            $lead = 'Demand is moving quickly. Stock dropped from '.$this->previousQuantity.' to '.$this->currentQuantity.'. Only '.$this->currentQuantity.' '.str('unit')->plural($this->currentQuantity).' remain, so purchase soon.';
            $buttonText = 'Purchase before it sells out';
        } else {
            $subject = $this->product->product_name.' sold out quickly';
            $eyebrow = 'Sold out';
            $lead = 'This product sold out faster than expected. View the product page and check back for the next restock.';
            $buttonText = 'View product';
        }

        $mail = MailSender::message('stock_updates')
            ->subject($subject)
            ->view('notifications.product-published', [
                'customerName' => $notifiable->name,
                'product' => $this->product,
                'imageCids' => $imageCids,
                'productImageCount' => $this->product->images->count(),
                'productUrl' => route('products.show', $this->product),
                'appName' => config('app.name'),
                'unsubscribeUrl' => $unsubscribeUrl,
                'eyebrow' => $eyebrow,
                'lead' => $lead,
                'previousQuantity' => $this->previousQuantity,
                'currentQuantity' => $this->currentQuantity,
                'stockDifference' => ($increased ? '+' : '-').$difference,
                'buttonText' => $buttonText,
                'footerMessage' => 'You received this email because product availability changed at '.config('app.name').'.',
            ]);

        return ProductMail::attachHeadersAndImages($mail, $images, $imageCids, $unsubscribeUrl);
    }
}
