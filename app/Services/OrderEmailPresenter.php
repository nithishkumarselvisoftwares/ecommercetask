<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\MimeTypes;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\File;

class OrderEmailPresenter
{
    /**
     * @return array<int, array{name: string, sku: string, quantity: int, unit_price: float, line_total: float, image_cid: ?string, image_path: ?string}>
     */
    public function products(Order $order): array
    {
        $order->loadMissing(['descriptions.product.images']);

        return $order->descriptions
            ->groupBy('product_id')
            ->map(function ($rows) use ($order): array {
                $row = $rows->first();
                $unitPrice = (float) ($row->unit_price ?? $row->product?->price ?? 0);
                $imagePath = $row->product_image ?? $row->product?->images?->first()?->image;
                $absoluteImagePath = $this->imagePath($imagePath);
                $imageCid = $absoluteImagePath
                    ? 'order-'.$order->getKey().'-product-'.$row->product_id.'@bluriz.local'
                    : null;

                return [
                    'name' => $row->product_name,
                    'sku' => $row->product_sku,
                    'quantity' => $rows->count(),
                    'unit_price' => $unitPrice,
                    'line_total' => $unitPrice * $rows->count(),
                    'image_cid' => $imageCid,
                    'image_path' => $absoluteImagePath,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array{image_cid: ?string, image_path: ?string}>  $products
     */
    public function embedProductImages(MailMessage $mail, array $products): MailMessage
    {
        $mail->withSymfonyMessage(function (Email $message) use ($products): void {
            foreach ($products as $product) {
                if (! $product['image_cid'] || ! $product['image_path']) {
                    continue;
                }

                $mimeType = MimeTypes::getDefault()->guessMimeType($product['image_path']) ?? 'application/octet-stream';
                $message->addPart(
                    (new DataPart(new File($product['image_path']), basename($product['image_path']), $mimeType))
                        ->asInline()
                        ->setContentId($product['image_cid']),
                );
            }
        });

        return $mail;
    }

    private function imagePath(?string $path): ?string
    {
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        return Storage::disk('public')->path($path);
    }
}
