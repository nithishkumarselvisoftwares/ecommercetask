@extends('layouts.master')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top_right,_rgba(16,185,129,0.15),_transparent_34%),linear-gradient(135deg,#f8fafc_0%,#ecfdf5_50%,#f0fdfa_100%)] px-4 py-12">
    <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-300/50 md:grid-cols-2">
        <div class="hidden flex-col justify-between border-r border-emerald-100 bg-gradient-to-br from-emerald-100 via-teal-50 to-white p-10 md:flex">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-emerald-700">Create account</p>
                <h1 class="mt-4 text-4xl font-semibold leading-tight text-slate-900">Register once and start shopping immediately.</h1>
                <p class="mt-4 max-w-md text-sm leading-6 text-slate-600">Your account will be stored in the database with secure hashed passwords and custom validation messages.</p>
            </div>
            <div class="rounded-2xl border border-emerald-200 bg-white/80 p-5 text-sm text-slate-600 shadow-sm">
                Your Choice Fits Our Service
            </div>
        </div>

        <div class="p-8 sm:p-10">
            <div class="mb-8">
                <h2 class="text-3xl font-semibold text-slate-900">Register</h2>
                <p class="mt-2 text-sm text-slate-500">Create your customer account below.</p>
            </div>

            <form id="registerForm" method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Full name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    @error('name')
                        <p class="error-text mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    @error('email')
                        <p class="error-text mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone_number" class="mb-2 block text-sm font-medium text-slate-700">Phone number</label>
                    <div class="grid gap-3 sm:grid-cols-[140px_1fr]">
                        <select id="country_code" name="country_code" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            @foreach(['+1' => 'USA (+1)', '+44' => 'UK (+44)', '+91' => 'India (+91)', '+971' => 'UAE (+971)', '+234' => 'Nigeria (+234)'] as $code => $label)
                                <option value="{{ $code }}" @selected(old('country_code', '+91') === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('country_code')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                        <input id="phone_number" name="phone_number" type="text" value="{{ old('phone_number') }}" placeholder="Enter phone number" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    @error('phone_number')
                        <p class="error-text mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 pr-24 text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        <button type="button" id="toggleRegisterPassword" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 hover:bg-emerald-100">Show</button>
                    </div>
                    @error('password')
                        <p class="error-text mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                @if ($errors->any())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                        Please fix the highlighted fields and try again.
                    </div>
                @endif

                <button type="submit" class="w-full rounded-2xl bg-emerald-600 px-4 py-3 font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60">Create Account</button>

                <p class="text-sm text-slate-500">Already have an account? <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:text-emerald-600">Sign in</a></p>
            </form>
        </div>
    </div>
</div>

<script>
$(function () {
    $('#toggleRegisterPassword').on('click', function () {
        const input = $('#password');
        const currentType = input.attr('type');
        input.attr('type', currentType === 'password' ? 'text' : 'password');
        $(this).text(currentType === 'password' ? 'Hide' : 'Show');
    });

    $('#registerForm').on('submit', function () {
        $(this).find('button[type="submit"]').prop('disabled', true).text('Creating account...');
    });
});
</script>
@endsection
