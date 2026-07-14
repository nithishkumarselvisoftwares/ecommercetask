<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use App\Notifications\AdminPasswordResetNotification;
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
        return view('admin.auth.forgot-password');
    }

    public function email(ForgotPasswordRequest $request, OtpService $otpService): RedirectResponse
    {
        $admin = User::query()
            ->where('email', $request->string('email'))
            ->where('role', User::ROLE_SUPER_ADMIN)
            ->where('account_status', User::STATUS_ACTIVE)
            ->first();

        if (! $admin) {
            return back()->with('status', 'If the admin email exists, a reset code has been sent.');
        }

        $request->session()->put('admin_password_reset_user_id', $admin->getKey());
        $request->session()->put('admin_password_reset_context', 'reset');

        $admin->notify(new AdminPasswordResetNotification($otpService->issue($admin)));

        return redirect()
            ->route('admin.password.reset.show')
            ->with('success', 'We sent a reset code to the Super Admin email address.');
    }

    public function show(Request $request): View|RedirectResponse
    {
        $admin = $this->pendingUser($request);

        if (! $admin) {
            return redirect()->route('admin.password.request');
        }

        return view('admin.auth.reset-password', ['email' => $admin->email]);
    }

    public function update(ResetPasswordRequest $request, OtpService $otpService): RedirectResponse
    {
        $admin = $this->pendingUser($request);

        if (! $admin || ! $otpService->verify($admin, $request->string('otp')->toString())) {
            return redirect()
                ->route('admin.password.reset.show')
                ->withErrors(['otp' => 'The code is invalid, expired, or has exceeded the attempt limit.']);
        }

        $admin->forceFill([
            'password' => Hash::make($request->string('password')),
            'last_login_at' => now(),
        ])->save();

        Auth::login($admin);
        $request->session()->regenerate();
        $request->session()->forget(['admin_password_reset_user_id', 'admin_password_reset_context']);

        return redirect()->route('admin.dashboard')->with('success', 'Your Super Admin password has been reset successfully.');
    }

    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('admin_password_reset_user_id');

        return $id ? User::query()->find($id) : null;
    }
}
