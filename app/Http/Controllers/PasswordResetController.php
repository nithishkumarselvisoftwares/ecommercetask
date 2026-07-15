<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use App\Notifications\RegistrationOtpNotification;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function email(ForgotPasswordRequest $request, OtpService $otpService): RedirectResponse
    {
        $user = User::query()->where('email', $request->string('email'))->first();

        if (! $user || ! $user->isActive()) {
            return back()->with('status', 'If the email exists, a verification code has been sent.');
        }

        $request->session()->put('password_reset_user_id', $user->getKey());
        $request->session()->put('password_reset_email', $user->email);
        $request->session()->put('password_reset_context', 'reset');

        $user->notify(new RegistrationOtpNotification(
            $otpService->issue($user),
            RegistrationOtpNotification::CONTEXT_PASSWORD_RESET,
        ));

        return redirect()
            ->route('password.reset.show')
            ->with('success', 'We sent a password reset code to your email.');
    }

    public function show(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password', ['email' => $user->email]);
    }

    public function update(ResetPasswordRequest $request, OtpService $otpService): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user || ! $otpService->verify($user, $request->string('otp')->toString())) {
            return redirect()
                ->route('password.reset.show')
                ->withErrors(['otp' => 'The code is invalid, expired, or has exceeded the attempt limit.']);
        }

        $user->forceFill([
            'password' => Hash::make($request->string('password')),
            'last_login_at' => now(),
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget(['password_reset_user_id', 'password_reset_email', 'password_reset_context']);

        return redirect()->route('home')->with('success', 'Your password has been reset successfully.');
    }

    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('password_reset_user_id');

        return $id ? User::query()->find($id) : null;
    }
}
