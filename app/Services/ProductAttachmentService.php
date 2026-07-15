<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ProductAttachmentService
{
    /** @return array{attachment_path: string, attachment_name: string} */
    public function store(UploadedFile $file): array
    {
        $originalName = basename(str_replace('\\', '/', $file->getClientOriginalName()));
        $path = $file->storeAs(
            'product-attachments',
            Str::uuid().'.'.$file->extension(),
            'local',
        );

        if (! $path) {
            throw new RuntimeException('The product attachment could not be stored.');
        }

        return [
            'attachment_path' => $path,
            'attachment_name' => Str::limit($originalName, 240, ''),
        ];
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('local')->delete($path);
        }
    }

    public function deleteFor(Product $product): void
    {
        $this->delete($product->attachment_path);
    }
}
