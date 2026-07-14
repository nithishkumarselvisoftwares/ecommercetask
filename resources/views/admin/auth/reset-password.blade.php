<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Password Reset · {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('brand/favicon.svg') }}">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <x-splash-screen />
    <main class="grid min-h-screen place-items-center bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.14),_transparent_35%),linear-gradient(135deg,#f8fafc,#e0f2fe)] px-4 py-12">
        <section class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-2xl shadow-slate-300/50 sm:p-10">
            <x-brand-logo class="h-14 w-14 rounded-2xl bg-white object-contain shadow-sm" />
            <p class="mt-6 text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Admin reset</p>
            <h1 class="mt-2 text-3xl font-bold">Reset Super Admin password</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">We sent a reset code to <strong>{{ $email }}</strong>.</p>

            <form method="POST" action="{{ route('admin.password.reset.update') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="otp" class="mb-2 block text-sm font-semibold text-slate-700">Reset code</label>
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
                <button class="w-full rounded-2xl bg-slate-900 px-4 py-3 font-semibold text-white transition hover:bg-slate-800">Reset password</button>
            </form>
        </section>
    </main>
</body>
</html>
