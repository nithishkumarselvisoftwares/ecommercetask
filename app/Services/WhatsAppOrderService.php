<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WhatsAppOrderService
{
    public function sendOrderUpdate(Order $order, string $status): void
    {
        $this->ensureConfigured();
        $products = app(OrderEmailPresenter::class)->products($order);
        $components = [];

        if (config('services.whatsapp.template_has_image_header') && ($mediaId = $this->uploadFirstImage($products))) {
            $components[] = [
                'type' => 'header',
                'parameters' => [[
                    'type' => 'image',
                    'image' => ['id' => $mediaId],
                ]],
            ];
        }

        $components[] = [
            'type' => 'body',
            'parameters' => collect($this->templateValues($order, $status, $products))
                ->map(fn (string $value): array => ['type' => 'text', 'text' => $value])
                ->values()
                ->all(),
        ];

        $this->client()
            ->post($this->messagesEndpoint(), [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $this->normalizePhone($order->user->phone_number),
                'type' => 'template',
                'template' => [
                    'name' => config('services.whatsapp.order_template'),
                    'language' => ['code' => config('services.whatsapp.template_language')],
                    'components' => $components,
                ],
            ])
            ->throw();
    }

    private function client(): PendingRequest
    {
        return Http::withToken(config('services.whatsapp.access_token'))
            ->acceptJson()
            ->timeout(20)
            ->retry(2, 500, throw: false);
    }

    /**
     * Template body variables, in order:
     * customer, order number, status, products, totals, payment, delivery, note.
     *
     * @param  array<int, array<string, mixed>>  $products
     * @return array<int, string>
     */
    private function templateValues(Order $order, string $status, array $products): array
    {
        $productSummary = collect($products)
            ->map(fn (array $product): string => sprintf(
                '%s (SKU %s) x%d @ INR %s',
                $product['name'],
                $product['sku'],
                $product['quantity'],
                number_format($product['unit_price'], 2, '.', ''),
            ))
            ->implode('; ');
        $totals = sprintf(
            'Subtotal INR %s, shipping INR %s, tax INR %s, total INR %s',
            number_format((float) $order->subtotal, 2, '.', ''),
            number_format((float) $order->shipping_charges, 2, '.', ''),
            number_format((float) $order->tax_amount, 2, '.', ''),
            number_format((float) $order->total_amount, 2, '.', ''),
        );
        $delivery = collect([
            $order->address?->name,
            $order->address?->full_address,
            'Phone '.$order->address?->phone_number,
            $order->address?->secondary_phone_number ? 'Secondary '.$order->address->secondary_phone_number : null,
        ])->filter()->implode(', ');

        return [
            Str::limit($order->user->name ?: 'Customer', 60, ''),
            $order->order_number,
            ucfirst($status),
            Str::limit($productSummary, 900, '...'),
            $totals,
            strtoupper($order->payment_method).' / '.ucfirst($order->payment_status),
            Str::limit($delivery, 700, '...'),
            Str::limit($order->cancellation_reason ?: 'Track your order in Bluriz Commerce.', 500, '...'),
        ];
    }

    /** @param array<int, array<string, mixed>> $products */
    private function uploadFirstImage(array $products): ?string
    {
        $imagePath = collect($products)->first(fn (array $product): bool => filled($product['image_path'] ?? null))['image_path'] ?? null;
        if (! $imagePath || ! is_file($imagePath)) {
            return null;
        }

        $response = $this->client()
            ->attach('file', fopen($imagePath, 'r'), basename($imagePath))
            ->post($this->mediaEndpoint(), [
                'messaging_product' => 'whatsapp',
                'type' => mime_content_type($imagePath) ?: 'image/jpeg',
            ])
            ->throw();

        return $response->json('id');
    }

    private function normalizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?: '';
    }

    private function messagesEndpoint(): string
    {
        return $this->graphEndpoint().'/'.config('services.whatsapp.phone_number_id').'/messages';
    }

    private function mediaEndpoint(): string
    {
        return $this->graphEndpoint().'/'.config('services.whatsapp.phone_number_id').'/media';
    }

    private function graphEndpoint(): string
    {
        return 'https://graph.facebook.com/'.config('services.whatsapp.graph_version');
    }

    private function ensureConfigured(): void
    {
        if (! config('services.whatsapp.phone_number_id') || ! config('services.whatsapp.access_token')) {
            throw ValidationException::withMessages([
                'whatsapp' => 'WhatsApp Cloud API credentials are not configured.',
            ]);
        }
    }
}
