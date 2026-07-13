<?php
namespace App\Jobs;
use App\Models\Product;
use App\Models\User;
use App\Notifications\ProductPublishedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable as FoundationQueueable;
use Illuminate\Support\Facades\Cache;
class NotifyCustomersOfProduct implements ShouldQueue {
 use FoundationQueueable; public int $tries=3; public function __construct(public int $productId){}
 public function handle(): void { if(!Cache::add('product-notified:'.$this->productId,true,now()->addYear())) return; $product=Product::with('category')->find($this->productId); if(!$product?->isActive()) return; User::query()->where('role',User::ROLE_CUSTOMER)->where('account_status',User::STATUS_ACTIVE)->whereNotNull('email_verified_at')->chunkById(100,fn($users)=>$users->each->notify(new ProductPublishedNotification($product))); }
}
