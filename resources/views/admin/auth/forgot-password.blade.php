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
            <h1 class="mt-2 text-3xl font-bold">Forgot Super Admin password</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Enter the Super Admin email and we’ll send a reset code only to that email address.</p>

            @if (session('status'))
                <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.password.email') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Admin email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                    @error('email')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <button class="w-full rounded-2xl bg-slate-900 px-4 py-3 font-semibold text-white transition hover:bg-slate-800">Send reset code</button>
            </form>

            <a href="{{ route('admin.login') }}" class="mt-6 block text-center text-sm font-semibold text-sky-700">Back to admin login</a>
        </section>
    </main>
</body>
</html>
