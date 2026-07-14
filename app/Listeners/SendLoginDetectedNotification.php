<?php

namespace App\Listeners;

use App\Notifications\LoginDetectedNotification;
use App\Services\LoginLocationService;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;

class SendLoginDetectedNotification
{
    public function __construct(
        private readonly Request $request,
        private readonly LoginLocationService $locationService,
    ) {}

    public function handle(Login $event): void
    {
        $ip = $this->request->ip() ?? 'Unavailable';
        $userAgent = $this->request->userAgent() ?: 'Unknown device';
        $location = $this->locationService->locate($ip);

        $event->user->notify(new LoginDetectedNotification([
            'time' => now()->toDayDateTimeString(),
            'location' => $location['label'],
            'maps_url' => $location['maps_url'],
            'device' => mb_strimwidth($userAgent, 0, 180, '...'),
        ]));
    }
}
