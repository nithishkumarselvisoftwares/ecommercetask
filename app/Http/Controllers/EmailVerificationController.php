<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Models\User;
use App\Notifications\RegistrationOtpNotification;
use App\Notifications\RegistrationSuccessfulNotification;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login');
        }

        if ($this->context($request) === 'registration' && $user->hasVerifiedEmail()) {
            return redirect()->route('profile.complete');
        }

        return view('auth.verify-otp', [
            'email' => $user->email,
            'context' => $this->context($request),
        ]);
    }

    public function verify(VerifyOtpRequest $request, OtpService $otpService): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user || ! $otpService->verify($user, $request->string('otp')->toString())) {
            return redirect()
                ->route('verification.otp.show')
                ->withErrors(['otp' => 'The code is invalid, expired, or has exceeded the attempt limit.']);
        }

        $context = $this->context($request);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        if ($context === 'registration') {
            Auth::login($user);
            $request->session()->regenerate();
            $request->session()->forget(['pending_verification_user_id', 'pending_verification_context']);
            $user->notify(new RegistrationSuccessfulNotification());

            return redirect()
                ->route('profile.complete')
                ->with('success', 'Your email has been verified successfully.');
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget(['pending_login_user_id', 'pending_verification_user_id', 'pending_verification_context']);
        $user->forceFill(['last_login_at' => now()])->save();

        if (! $user->hasCompleteProfile()) {
            return redirect()->route('profile.complete')->with('success', 'Your login has been verified successfully.');
        }

        return redirect()->intended(route('home'))->with('success', 'Your login has been verified successfully.');
    }

    public function resend(Request $request, OtpService $otpService): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $otpService->canResend($user)) {
            return redirect()
                ->route('verification.otp.show')
                ->withErrors(['otp' => 'Please wait before requesting another code.']);
        }

        $context = $this->context($request) === 'registration'
            ? RegistrationOtpNotification::CONTEXT_REGISTRATION
            : RegistrationOtpNotification::CONTEXT_SIGN_IN;

        $user->notify(new RegistrationOtpNotification($otpService->issue($user), $context));

        return redirect()
            ->route('verification.otp.show')
            ->with('success', 'A new verification code has been sent.');
    }

    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('pending_verification_user_id')
            ?? $request->session()->get('pending_login_user_id')
            ?? $request->user()?->getKey();

        return $id ? User::query()->find($id) : null;
    }

    private function context(Request $request): string
    {
        return (string) $request->session()->get('pending_verification_context', 'login');
    }
}
