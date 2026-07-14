<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function issue(User $user): string
    {
        $otp = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(config('ecommerce.otp.expires_minutes'));

        DB::table(config('auth.passwords.users.table'))->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ],
        );

        Cache::put(
            $this->cooldownKey($user),
            true,
            now()->addSeconds(config('ecommerce.otp.resend_cooldown_seconds')),
        );

        return $otp;
    }

    public function verify(User $user, string $otp): bool
    {
        $row = DB::table(config('auth.passwords.users.table'))
            ->where('email', $user->email)
            ->first();

        if (! $row || ! $row->created_at) {
            return false;
        }

        if (now()->diffInMinutes($row->created_at) > config('auth.passwords.users.expire')) {
            DB::table(config('auth.passwords.users.table'))->where('email', $user->email)->delete();

            return false;
        }

        if (! Hash::check($otp, $row->token)) {
            return false;
        }

        DB::table(config('auth.passwords.users.table'))->where('email', $user->email)->delete();
        $this->clear($user);

        return true;
    }

    public function canResend(User $user): bool
    {
        return ! Cache::has($this->cooldownKey($user));
    }

    public function clear(User $user): void
    {
        DB::table(config('auth.passwords.users.table'))->where('email', $user->email)->delete();
        Cache::forget($this->cooldownKey($user));
    }

    private function cooldownKey(User $user): string
    {
        return 'auth-otp-cooldown:'.$user->getKey();
    }
}
