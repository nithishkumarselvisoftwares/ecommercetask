<?php

namespace Tests\Unit;

use App\Services\ProductAttachmentService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductAttachmentServiceTest extends TestCase
{
    public function test_it_stores_and_deletes_a_private_product_attachment(): void
    {
        Storage::fake('local');
        $service = app(ProductAttachmentService::class);
        $file = UploadedFile::fake()->create('size-chart.pdf', 200, 'application/pdf');

        $attachment = $service->store($file);

        $this->assertSame('size-chart.pdf', $attachment['attachment_name']);
        $this->assertStringStartsWith('product-attachments/', $attachment['attachment_path']);
        Storage::disk('local')->assertExists($attachment['attachment_path']);

        $service->delete($attachment['attachment_path']);

        Storage::disk('local')->assertMissing($attachment['attachment_path']);
    }
}
