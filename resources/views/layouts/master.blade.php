<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{'Ecommerce' }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @auth
        <nav class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur" aria-label="Main navigation">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ config('app.name', 'Ecommerce') }} home">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky-600 text-lg font-bold text-white shadow-md shadow-sky-600/20"></span>
                    <span class="text-lg font-bold tracking-tight text-slate-900">{{'Ecommerce' }}</span>
                </a>

                <div class="hidden items-center gap-1 md:flex">
                    <a href="{{ route('home') }}" class="rounded-xl bg-sky-50 px-4 py-2 text-sm font-semibold text-sky-700">Home</a>
                    <a href="{{ route('products.index') }}" class="rounded-xl px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Products</a>
                    @unless(auth()->user()->isSuperAdmin())
                        <a href="{{ route('orders.index') }}" class="rounded-xl px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">My orders</a>
                        <a href="{{ route('cart.index') }}" class="rounded-xl px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Cart</a>
                    @endunless
                </div>

                <div class="hidden items-center gap-4 md:flex">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="max-w-48 truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">Logout</button>
                    </form>
                </div>

                <button id="mobileMenuButton" type="button" class="rounded-xl border border-slate-300 p-2 text-slate-700 md:hidden" aria-controls="mobileMenu" aria-expanded="false">
                    <span class="sr-only">Open navigation menu</span>
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div id="mobileMenu" class="hidden border-t border-slate-200 bg-white px-4 py-4 md:hidden">
                <div class="space-y-1">
                    <a href="{{ route('home') }}" class="block rounded-xl bg-sky-50 px-4 py-3 text-sm font-semibold text-sky-700">Home</a>
                    <a href="{{ route('products.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100">Products</a>
                    @unless(auth()->user()->isSuperAdmin())
                        <a href="{{ route('orders.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100">My orders</a>
                        <a href="{{ route('cart.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100">Cart</a>
                    @endunless
                </div>
                <div class="mt-4 border-t border-slate-200 pt-4">
                    <p class="px-4 text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                    <p class="px-4 text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700">Logout</button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    @if (session('success'))
        <div class="mx-auto mt-4 max-w-7xl rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif
    @if (session('warning'))
        <div class="mx-auto mt-4 max-w-7xl rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-700">{{ session('warning') }}</div>
    @endif
    @if (session('errors')?->has('authorization'))
        <div class="mx-auto mt-4 max-w-7xl rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">{{ session('errors')->first('authorization') }}</div>
    @endif

    @yield('content')

    @auth
        <script>
            $(function () {
                $('#mobileMenuButton').on('click', function () {
                    const menu = $('#mobileMenu');
                    const isOpen = !menu.hasClass('hidden');

                    menu.toggleClass('hidden');
                    $(this).attr('aria-expanded', String(!isOpen));
                });

                $('#mobileMenu a').on('click', function () {
                    $('#mobileMenu').addClass('hidden');
                    $('#mobileMenuButton').attr('aria-expanded', 'false');
                });
            });
        </script>
    @endauth
</body>
</html>
