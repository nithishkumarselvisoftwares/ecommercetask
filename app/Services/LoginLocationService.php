<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class LoginLocationService
{
    public function locate(string $ip): array
    {
        if ($this->isLocalIp($ip)) {
            return [
                'label' => 'Local development',
                'maps_url' => null,
            ];
        }

        $endpoint = config('ecommerce.location_endpoint');
        if (! $endpoint) {
            return [
                'label' => 'Unavailable',
                'maps_url' => null,
            ];
        }

        return Cache::remember('login-location:'.hash('sha256', $ip), now()->addDay(), function () use ($endpoint, $ip): array {
            try {
                $response = Http::timeout(3)
                    ->acceptJson()
                    ->withToken((string) config('ecommerce.location_token'))
                    ->get(rtrim($endpoint, '/').'/'.$ip);

                if (! $response->successful()) {
                    return [
                        'label' => 'Unavailable',
                        'maps_url' => null,
                    ];
                }

                $label = collect([
                    $response->json('city'),
                    $response->json('region'),
                    $response->json('country'),
                ])->filter()->implode(', ') ?: 'Unavailable';

                $lat = $response->json('latitude') ?? $response->json('lat');
                $lng = $response->json('longitude') ?? $response->json('lng') ?? $response->json('lon');

                return [
                    'label' => $label,
                    'maps_url' => $this->mapsUrl(
                        is_numeric($lat) && is_numeric($lng) ? $lat.','.$lng : $label
                    ),
                ];
            } catch (Throwable) {
                return [
                    'label' => 'Unavailable',
                    'maps_url' => null,
                ];
            }
        });
    }

    private function isLocalIp(string $ip): bool
    {
        return in_array($ip, ['127.0.0.1', '::1'], true)
            || str_starts_with($ip, '192.168.')
            || str_starts_with($ip, '10.');
    }

    private function mapsUrl(string $query): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query);
    }
}
