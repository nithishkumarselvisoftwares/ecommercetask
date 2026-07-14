@extends('layouts.master')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.16),_transparent_34%),linear-gradient(135deg,#f8fafc_0%,#eff6ff_50%,#f0fdfa_100%)] px-4 py-12">
    <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-300/50 md:grid-cols-2">
        <div class="hidden flex-col justify-between border-r border-sky-100 bg-gradient-to-br from-sky-100 via-cyan-50 to-white p-10 md:flex">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-sky-700">Welcome back</p>
                <h1 class="mt-4 text-4xl font-semibold leading-tight text-slate-900">Sign in to manage your store faster.</h1>
                <p class="mt-4 max-w-md text-sm leading-6 text-slate-600">Access your orders, products, and customer data from one secure dashboard.</p>
            </div>
            <div class="rounded-2xl flex justify-center border-2 border-sky-200 bg-white/80 p-5 text-sm text-slate-600 shadow-sm">
                <a href="{{ route('register') }}" class="font-medium text-sky-700 hover:text-sky-600">Create account</a>
            </div>
        </div>

        <div class="p-8 sm:p-10">
            <div class="mb-8">
                <h2 class="text-3xl font-semibold text-slate-900">Login</h2>
                <p class="mt-2 text-sm text-slate-500">Use your registered email and password. We will send a one-time code before sign in completes.</p>
            </div>

            <form id="loginForm" method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                    @error('email')
                        <p class="error-text mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 pr-24 text-slate-900 outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                        <button type="button" id="toggleLoginPassword" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-sky-50 px-3 py-1 text-xs font-medium text-sky-700 hover:bg-sky-100">Show</button>
                    </div>
                    @error('password')
                        <p class="error-text mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-slate-600">
                        
                    </label>
                    <a href="{{ route('register') }}" class="font-medium text-sky-700 hover:text-sky-600">Create account</a>
                </div>

                @if ($errors->any())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                        Please fix the highlighted fields and try again.
                    </div>
                @endif

                <button type="submit" class="w-full rounded-2xl bg-sky-600 px-4 py-3 font-semibold text-white shadow-lg shadow-sky-600/20 transition hover:bg-sky-700 disabled:cursor-not-allowed disabled:opacity-60">Sign In</button>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-slate-600">
                        
                    </label>
                    <a href="{{ route('password.request') }}" class="font-medium text-sky-700 hover:text-sky-600">Forgot password?</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(function () {
    $('#toggleLoginPassword').on('click', function () {
        const input = $('#password');
        const currentType = input.attr('type');
        input.attr('type', currentType === 'password' ? 'text' : 'password');
        $(this).text(currentType === 'password' ? 'Hide' : 'Show');
    });

    $('#loginForm').on('submit', function () {
        $(this).find('button[type="submit"]').prop('disabled', true).text('Signing in...');
    });
});
</script>
@endsection
