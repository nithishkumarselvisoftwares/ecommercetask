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

        $event->user->notify(new LoginDetectedNotification([
            'time' => now()->toDayDateTimeString(),
            'ip' => $ip,
            'location' => $this->locationService->locate($ip),
            'device' => mb_strimwidth($userAgent, 0, 180, '...'),
        ]));
    }
}
