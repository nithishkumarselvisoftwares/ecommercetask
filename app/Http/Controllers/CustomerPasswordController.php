<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CustomerInvitationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CustomerPasswordController extends Controller
{
    public function create(Request $request, User $user, CustomerInvitationService $service): View
    {
        abort_unless($service->valid($user, $request->string('token')->toString()), 403, 'This invitation is invalid or expired.');

        return view('auth.set-password', ['user' => $user, 'token' => $request->string('token')]);
    }

    public function store(Request $request, User $user, CustomerInvitationService $service): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user = DB::transaction(function () use ($request, $service, $user): User {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());

            if (! $service->consume($lockedUser, $request->string('token')->toString())) {
                abort(403, 'This invitation is invalid or expired.');
            }

            $lockedUser->update([
                'password' => $request->string('password'),
                'account_status' => User::STATUS_ACTIVE,
                'email_verified_at' => now(),
            ]);

            return $lockedUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('profile.complete')->with('success', 'Your account is active. Please complete the missing details.');
    }
}
