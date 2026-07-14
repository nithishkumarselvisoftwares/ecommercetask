@extends('layouts.master')

@section('content')
<main class="grid min-h-screen place-items-center bg-gradient-to-br from-sky-50 via-white to-emerald-50 px-4 py-12">
    <section class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Forgot password</p>
        <h1 class="mt-3 text-3xl font-bold text-slate-900">Request a reset code</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">Enter your email address and we will send a one-time code to reset your password.</p>

        @if (session('status'))
            <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
            @csrf
            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                @error('email')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <button class="w-full rounded-2xl bg-sky-600 px-4 py-3 font-semibold text-white hover:bg-sky-700">Send reset code</button>
        </form>

        <a href="{{ route('login') }}" class="mt-5 block text-center text-sm font-semibold text-sky-700 hover:text-sky-600">Back to sign in</a>
    </section>
</main>
@endsection
