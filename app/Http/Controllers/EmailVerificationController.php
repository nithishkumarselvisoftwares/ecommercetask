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

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('profile.complete');
        }

        return view('auth.verify-otp', ['email' => $user->email]);
    }

    public function verify(VerifyOtpRequest $request, OtpService $otpService): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user || ! $otpService->verify($user, $request->string('otp')->toString())) {
            return redirect()
                ->route('verification.otp.show')
                ->withErrors(['otp' => 'The code is invalid, expired, or has exceeded the attempt limit.']);
        }

        $user->markEmailAsVerified();
        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('pending_verification_user_id');
        $user->notify(new RegistrationSuccessfulNotification());

        return redirect()
            ->route('profile.complete')
            ->with('success', 'Your email has been verified successfully.');
    }

    public function resend(Request $request, OtpService $otpService): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user || $user->hasVerifiedEmail()) {
            return redirect()->route('login');
        }

        if (! $otpService->canResend($user)) {
            return redirect()
                ->route('verification.otp.show')
                ->withErrors(['otp' => 'Please wait before requesting another code.']);
        }

        $user->notify(new RegistrationOtpNotification($otpService->issue($user)));

        return redirect()
            ->route('verification.otp.show')
            ->with('success', 'A new verification code has been sent.');
    }

    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('pending_verification_user_id') ?? $request->user()?->getKey();

        return $id ? User::query()->find($id) : null;
    }
}
