@extends('layouts.master')

@section('content')
<main class="grid min-h-screen place-items-center bg-gradient-to-br from-sky-50 via-white to-emerald-50 px-4 py-12">
    <section class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Reset password</p>
        <h1 class="mt-3 text-3xl font-bold text-slate-900">Verify your email code</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">We sent a reset code to <strong class="text-slate-700">{{ $email }}</strong>.</p>

        <form method="POST" action="{{ route('password.reset.update') }}" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="otp" class="mb-2 block text-sm font-semibold text-slate-700">Verification code</label>
                <input id="otp" name="otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" value="{{ old('otp') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-center text-2xl tracking-[0.45em] outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                @error('otp')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">New password</label>
                <input id="password" name="password" type="password" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                @error('password')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
            </div>
            <button class="w-full rounded-2xl bg-sky-600 px-4 py-3 font-semibold text-white hover:bg-sky-700">Reset password</button>
        </form>
    </section>
</main>
@endsection
