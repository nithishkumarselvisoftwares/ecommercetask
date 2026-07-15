<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\User;
use App\Notifications\ProductPublishedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class NotifyCustomersOfProduct implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $productId) {}

    public function handle(): void
    {
        $product = Product::with(['category', 'images'])->find($this->productId);

        if (! $product?->isActive()) {
            return;
        }

        if (! Cache::add('product-notified:'.$this->productId, true, now()->addYear())) {
            return;
        }

        User::query()
            ->where('role', User::ROLE_CUSTOMER)
            ->where('account_status', User::STATUS_ACTIVE)
            ->whereNotNull('email_verified_at')
            ->whereNull('marketing_unsubscribed_at')
            ->chunkById(100, fn ($users) => $users->each->notify(new ProductPublishedNotification($product)));
    }
}
