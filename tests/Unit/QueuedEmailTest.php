<?php

namespace Tests\Unit;

use App\Jobs\NotifyCustomersOfProduct;
use App\Jobs\NotifyCustomersOfPriceDrop;
use App\Jobs\NotifyCustomersOfStockUpdate;
use App\Notifications\CustomerInvitationNotification;
use App\Notifications\LoginDetectedNotification;
use App\Notifications\OrderPlacedNotification;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Notifications\ProductPublishedNotification;
use App\Notifications\ProductPriceDroppedNotification;
use App\Notifications\ProductStockUpdatedNotification;
use App\Notifications\RegistrationOtpNotification;
use App\Notifications\RegistrationSuccessfulNotification;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use PHPUnit\Framework\TestCase;

class QueuedEmailTest extends TestCase
{
    public function test_all_email_notifications_are_queued(): void
    {
        $notifications = [
            CustomerInvitationNotification::class,
            LoginDetectedNotification::class,
            OrderPlacedNotification::class,
            OrderStatusUpdatedNotification::class,
            ProductPublishedNotification::class,
            ProductPriceDroppedNotification::class,
            ProductStockUpdatedNotification::class,
            RegistrationOtpNotification::class,
            RegistrationSuccessfulNotification::class,
        ];

        foreach ($notifications as $notification) {
            $this->assertTrue(is_subclass_of($notification, ShouldQueue::class));
        }

        $this->assertTrue(is_subclass_of(NotifyCustomersOfProduct::class, ShouldQueue::class));
        $this->assertTrue(is_subclass_of(NotifyCustomersOfPriceDrop::class, ShouldQueue::class));
        $this->assertTrue(is_subclass_of(NotifyCustomersOfStockUpdate::class, ShouldQueue::class));
        $this->assertTrue(is_subclass_of(RegistrationOtpNotification::class, ShouldBeEncrypted::class));
    }
}
