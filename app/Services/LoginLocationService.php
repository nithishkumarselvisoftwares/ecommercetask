<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class LoginLocationService
{
    public function locate(string $ip): string
    {
        if ($this->isLocalIp($ip)) {
            return 'Local development';
        }

        $endpoint = config('ecommerce.location_endpoint');
        if (! $endpoint) {
            return 'Unavailable';
        }

        return Cache::remember('login-location:'.hash('sha256', $ip), now()->addDay(), function () use ($endpoint, $ip): string {
            try {
                $response = Http::timeout(3)
                    ->acceptJson()
                    ->withToken((string) config('ecommerce.location_token'))
                    ->get(rtrim($endpoint, '/').'/'.$ip);

                if (! $response->successful()) {
                    return 'Unavailable';
                }

                return collect([
                    $response->json('city'),
                    $response->json('region'),
                    $response->json('country'),
                ])->filter()->implode(', ') ?: 'Unavailable';
            } catch (Throwable) {
                return 'Unavailable';
            }
        });
    }

    private function isLocalIp(string $ip): bool
    {
        return in_array($ip, ['127.0.0.1', '::1'], true)
            || str_starts_with($ip, '192.168.')
            || str_starts_with($ip, '10.');
    }
}
