<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function issue(User $user): string
    {
        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(config('ecommerce.otp.expires_minutes'));

        Cache::put($this->otpKey($user), [
            'hash' => Hash::make($otp),
            'attempts' => 0,
            'expires_at' => $expiresAt->timestamp,
        ], $expiresAt);

        Cache::put(
            $this->cooldownKey($user),
            true,
            now()->addSeconds(config('ecommerce.otp.resend_cooldown_seconds')),
        );

        return $otp;
    }

    public function verify(User $user, string $otp): bool
    {
        $payload = Cache::get($this->otpKey($user));

        if (! is_array($payload) || ($payload['expires_at'] ?? 0) < now()->timestamp) {
            Cache::forget($this->otpKey($user));

            return false;
        }

        if (($payload['attempts'] ?? 0) >= config('ecommerce.otp.max_attempts')) {
            return false;
        }

        if (! Hash::check($otp, $payload['hash'])) {
            $payload['attempts']++;
            Cache::put(
                $this->otpKey($user),
                $payload,
                now()->addSeconds(max(1, $payload['expires_at'] - now()->timestamp)),
            );

            return false;
        }

        $this->clear($user);

        return true;
    }

    public function canResend(User $user): bool
    {
        return ! Cache::has($this->cooldownKey($user));
    }

    public function clear(User $user): void
    {
        Cache::forget($this->otpKey($user));
        Cache::forget($this->cooldownKey($user));
    }

    private function otpKey(User $user): string
    {
        return 'registration-otp:'.$user->getKey();
    }

    private function cooldownKey(User $user): string
    {
        return 'registration-otp-cooldown:'.$user->getKey();
    }
}
