<?php

namespace App\Support;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\File;

final class ProductMail
{
    /** @return Collection<int, ProductImage> */
    public static function galleryImages(Product $product): Collection
    {
        $product->loadMissing(['category', 'images']);
        $disk = Storage::disk('public');
        $totalBytes = 0;

        return $product->images
            ->filter(fn (ProductImage $image) => filled($image->image) && $disk->exists($image->image))
            ->filter(function (ProductImage $image) use ($disk, &$totalBytes): bool {
                $imageBytes = $disk->size($image->image);
                if ($totalBytes + $imageBytes > 10 * 1024 * 1024) {
                    return false;
                }

                $totalBytes += $imageBytes;

                return true;
            })
            ->take(4)
            ->values();
    }

    /** @param Collection<int, ProductImage> $images */
    public static function attachHeadersAndImages(
        MailMessage $mail,
        Collection $images,
        array $imageCids,
        string $unsubscribeUrl,
    ): MailMessage {
        $mail->withSymfonyMessage(function (Email $message) use ($images, $imageCids, $unsubscribeUrl): void {
            $message->getHeaders()->addTextHeader('List-Unsubscribe', '<'.$unsubscribeUrl.'>');
            $message->getHeaders()->addTextHeader('List-Unsubscribe-Post', 'List-Unsubscribe=One-Click');
            $disk = Storage::disk('public');

            foreach ($images as $index => $image) {
                $message->addPart(
                    (new DataPart(new File($disk->path($image->image)), basename($image->image), $disk->mimeType($image->image) ?: null))
                        ->asInline()
                        ->setContentId($imageCids[$index]),
                );
            }
        });

        return $mail;
    }
}
