<?php

namespace App\Providers;

use App\Listeners\SendLoginDetectedNotification;
use Illuminate\Auth\Events\Login;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\File;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(Login::class, SendLoginDetectedNotification::class);
        Event::listen(MessageSending::class, function (MessageSending $event): void {
            $headers = $event->message->getHeaders();

            if (! $headers->has('Auto-Submitted')) {
                $headers->addTextHeader('Auto-Submitted', 'auto-generated');
            }

            if (! $headers->has('X-Auto-Response-Suppress')) {
                $headers->addTextHeader('X-Auto-Response-Suppress', 'All');
            }

            $logoPath = public_path('brand/bluriz-logo-email.png');
            if (is_file($logoPath)) {
                $event->message->addPart(
                    (new DataPart(new File($logoPath), 'bluriz-commerce-logo.png', 'image/png'))
                        ->asInline()
                        ->setContentId('bluriz-commerce-logo@bluriz.local'),
                );
            }
        });
    }
}
