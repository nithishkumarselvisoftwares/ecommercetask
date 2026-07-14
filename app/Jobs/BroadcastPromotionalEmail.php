<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\PromotionalBroadcastNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable as FoundationQueueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

class BroadcastPromotionalEmail implements ShouldQueue
{
    use FoundationQueueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $adminId,
        public readonly array $payload,
    ) {}

    public function handle(): void
    {
        $cacheKey = 'broadcast-email:'.hash('sha256', $this->payload['subject'].'|'.$this->payload['headline'].'|'.$this->payload['message']);

        if (! Cache::add($cacheKey, true, now()->addMinutes(30))) {
            return;
        }

        User::query()
            ->whereNotNull('email')
            ->whereNull('marketing_unsubscribed_at')
            ->chunkById(200, function ($users) {
                Notification::send($users, new PromotionalBroadcastNotification(
                    $this->payload['subject'],
                    $this->payload['headline'],
                    $this->payload['message'],
                    $this->payload['header_image_path'] ?: null,
                    $this->payload['footer_image_path'] ?: null,
                    $this->payload['button_text'] ?: null,
                    $this->payload['button_url'] ?: null,
                ));
            });
    }
}
