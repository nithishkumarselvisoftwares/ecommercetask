<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\WhatsAppOrderService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendOrderWhatsAppNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $orderId,
        public readonly string $status,
    ) {}

    public function backoff(): array
    {
        return [60, 300, 900];
    }

    public function handle(WhatsAppOrderService $whatsApp): void
    {
        if (! config('services.whatsapp.enabled')) {
            return;
        }

        $order = Order::query()
            ->with(['user', 'address', 'descriptions.product.images'])
            ->find($this->orderId);

        if ($order?->user?->phone_number) {
            $whatsApp->sendOrderUpdate($order, $this->status);
        }
    }
}
