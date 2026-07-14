<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin · {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('brand/favicon.svg') }}">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-900">
<x-splash-screen />
<div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
    <aside id="adminSidebar" class="hidden border-r border-slate-200 bg-slate-900 p-5 text-white lg:block">
        <a href="{{ route('admin.dashboard') }}" class="flex w-full flex-col items-center gap-3 text-center text-xl font-bold">
            <x-brand-logo src="brand/bluriz-logo-admin.svg" class="block aspect-square h-auto w-full object-fill" />
            <span class="text-base uppercase tracking-[0.3em] text-slate-200">Admin</span>
        </a>
        <nav class="mt-10 space-y-2">
            @foreach([
                ['admin.dashboard', 'Dashboard'],
                ['admin.broadcast-emails.create', 'Broadcast Email'],
                ['admin.categories.index', 'Categories'],
                ['admin.products.index', 'Products'],
                ['admin.customers.index', 'Customers'],
                ['admin.orders.index', 'Orders'],
            ] as [$route, $label])
                <a href="{{ route($route) }}" class="block rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs($route) ? 'bg-sky-600' : 'text-slate-300 hover:bg-slate-800' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf
            <button class="w-full rounded-xl border border-slate-700 px-4 py-2 text-sm">Logout</button>
        </form>
    </aside>

    <div>
        <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 lg:px-8">
            <button id="adminMenu" class="rounded-lg border p-2 lg:hidden">Menu</button>
            <p class="font-semibold">{{ auth()->user()->name }}</p>
        </header>

        @if(session('success'))
            <div class="mx-4 mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mx-4 mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-700">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </div>
</div>

<script>
    $('#adminMenu').on('click', () => $('#adminSidebar').toggleClass('hidden'));
</script>
</body>
</html>
