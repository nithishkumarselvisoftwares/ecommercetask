@extends('layouts.master')

@section('content')
<main class="grid min-h-screen place-items-center bg-gradient-to-br from-sky-50 via-white to-emerald-50 px-4 py-12">
    <section class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">
            {{ $context === 'registration' ? 'Email verification' : 'Sign in verification' }}
        </p>
        <h1 class="mt-3 text-3xl font-bold text-slate-900">Enter your 6-digit code</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">
            We sent a verification code to <strong class="text-slate-700">{{ $email }}</strong>.
        </p>

        @if (session('success'))
            <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('verification.otp.verify') }}" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="otp" class="mb-2 block text-sm font-semibold text-slate-700">Verification code</label>
                <input id="otp" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" value="{{ old('otp') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-center text-2xl tracking-[0.45em] outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                @error('otp')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <button class="w-full rounded-2xl bg-sky-600 px-4 py-3 font-semibold text-white hover:bg-sky-700">
                {{ $context === 'registration' ? 'Verify email' : 'Verify sign in' }}
            </button>
        </form>

        <form method="POST" action="{{ route('verification.otp.resend') }}" class="mt-4 text-center">
            @csrf
            <button class="text-sm font-semibold text-sky-700 hover:text-sky-600">Resend code</button>
        </form>
    </section>
</main>
@endsection
