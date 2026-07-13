<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Notifications\RegistrationOtpNotification;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('login');
    }

    public function showRegister(): View
    {
        return view('register');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $candidate = User::query()->where('email', $request->string('email'))->first();

        if (
            ! $candidate?->isActive()
            || $candidate->isSuperAdmin()
            || ! Auth::attempt($credentials, $request->boolean('remember'))
        ) {
            return redirect()
                ->route('login')
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'We could not find an account with these credentials.',
                ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        if ($user) {
            $user->forceFill(['last_login_at' => now()])->save();
        }

        if (! $user->hasCompleteProfile()) {
            return redirect()->route('profile.complete');
        }

        return redirect()->intended(route('home'));
    }

    public function register(RegisterRequest $request, OtpService $otpService): RedirectResponse
    {
        $user = User::create([
            'name' => $request->string('name'),
            'email' => $request->string('email'),
            'phone_number' => $request->string('phone_number'),
            'password' => Hash::make($request->string('password')),
            'role' => User::ROLE_CUSTOMER,
            'account_status' => User::STATUS_ACTIVE,
            'email_verified_at' => null,
        ]);

        $request->session()->put('pending_verification_user_id', $user->getKey());
        $user->notify(new RegistrationOtpNotification($otpService->issue($user)));

        return redirect()->route('verification.otp.show');
    }

    public function logout(Request $request): RedirectResponse
    {
        $isSuperAdmin = $request->user()?->isSuperAdmin() === true;

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($isSuperAdmin ? 'admin.login' : 'login');
    }
}
