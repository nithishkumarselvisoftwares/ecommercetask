<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $candidate = User::query()
            ->where('email', $request->string('email'))
            ->first();

        if (
            ! $candidate?->isSuperAdmin()
            || ! $candidate->isActive()
            || ! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))
        ) {
            return redirect()
                ->route('admin.login')
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'The provided Super Admin credentials are invalid.',
                ]);
        }

        $request->session()->regenerate();
        $candidate->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('admin.dashboard'));
    }
}
