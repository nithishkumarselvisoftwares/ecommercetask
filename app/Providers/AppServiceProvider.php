<?php

namespace App\Providers;

use App\Listeners\SendLoginDetectedNotification;
use App\Models\Category;
use App\Services\CategoryOrderService;
use Illuminate\Auth\Events\Login;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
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
        View::composer('layouts.admin', function ($view): void {
            if (array_key_exists('adminProductNavigation', $view->getData())) {
                return;
            }

            $categoryOrder = app(CategoryOrderService::class);
            $categories = Category::query()->get(['id', 'name', 'slug']);
            $adminProductNavigation = $categories
                ->groupBy(fn (Category $category) => Str::before($category->slug, '/'))
                ->map(function ($group, string $rootSlug) use ($categoryOrder): array {
                    $mainCategory = $group->first(fn (Category $category) => ! Str::contains($category->slug, '/'));

                    return [
                        'main' => $mainCategory,
                        'root_slug' => $rootSlug,
                        'subcategories' => $categoryOrder->sort($group->filter(
                            fn (Category $category) => Str::contains($category->slug, '/')
                        )),
                    ];
                })
                ->sortBy(fn (array $group) => $group['main']
                    ? $categoryOrder->position($group['main']->getKey())
                    : PHP_INT_MAX)
                ->values();

            $view->with('adminProductNavigation', $adminProductNavigation);
        });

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
