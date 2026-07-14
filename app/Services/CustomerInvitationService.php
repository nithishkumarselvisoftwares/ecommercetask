<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;

class CustomerInvitationService
{
    public function issue(User $user): string
    {
        $token = bin2hex(random_bytes(32));
        $expires = now()->addMinutes(config('ecommerce.customer_invitation.expires_minutes', 60));

        $user->forceFill([
            'invitation_token' => Hash::make($token),
            'invitation_expires_at' => $expires,
        ])->save();

        return URL::temporarySignedRoute('customer.password.create', $expires, [
            'user' => $user->getKey(),
            'token' => $token,
        ]);
    }

    public function valid(User $user, string $token): bool
    {
        return filled($user->invitation_token)
            && $user->invitation_expires_at?->isFuture()
            && Hash::check($token, $user->invitation_token);
    }

    public function consume(User $user, string $token): bool
    {
        if (! $this->valid($user, $token)) {
            return false;
        }

        $user->forceFill([
            'invitation_token' => null,
            'invitation_expires_at' => null,
        ])->save();

        return true;
    }
}
