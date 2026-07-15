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

    public function login(LoginRequest $request, OtpService $otpService): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $candidate = User::query()->where('email', $request->string('email'))->first();

        if (
            ! $candidate?->isActive()
            || $candidate->isSuperAdmin()
            || ! Auth::validate($credentials)
        ) {
            return redirect()
                ->route('login')
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'We could not find an account with these credentials.',
                ]);
        }

        $request->session()->forget(['pending_verification_user_id', 'pending_verification_context']);
        $request->session()->put('pending_login_user_id', $candidate->getKey());

        $candidate->notify(new RegistrationOtpNotification(
            $otpService->issue($candidate),
            RegistrationOtpNotification::CONTEXT_SIGN_IN,
        ));

        return redirect()
            ->route('verification.otp.show')
            ->with('success', 'We sent a login verification code to your email.');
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
        $request->session()->put('pending_verification_context', 'registration');
        $user->notify(new RegistrationOtpNotification(
            $otpService->issue($user),
            RegistrationOtpNotification::CONTEXT_REGISTRATION,
        ));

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
