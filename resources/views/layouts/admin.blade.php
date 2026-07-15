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
<body class="h-dvh overflow-hidden bg-slate-50 text-slate-900">
<x-splash-screen />
<div class="h-dvh lg:grid lg:grid-cols-[260px_minmax(0,1fr)]">
    <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 hidden h-dvh w-[260px] overflow-hidden border-r border-slate-200 bg-slate-900 p-5 text-white lg:static lg:block lg:w-auto">
        <button id="adminSidebarClose" type="button" class="absolute right-3 top-3 inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-700 text-slate-300 lg:hidden" aria-label="Close admin menu">&times;</button>
        <a href="{{ route('admin.dashboard') }}" class="flex w-full flex-col items-center gap-3 text-center text-xl font-bold">
            <x-brand-logo src="brand/bluriz-logo-admin.svg" class="block aspect-square h-auto w-full object-fill" />
            <span class="text-base uppercase tracking-[0.3em] text-slate-200">Admin</span>
        </a>
        <nav class="mt-6 space-y-2">
            @foreach([
                ['admin.dashboard', 'Dashboard'],
                ['admin.broadcast-emails.create', 'Broadcast Email'],
                ['admin.categories.index', 'Categories'],
                ['admin.products.index', 'Products'],
                ['admin.customers.index', 'Customers'],
                ['admin.orders.index', 'Orders'],
            ] as [$route, $label])
                @if($route === 'admin.products.index')
                    @php
                        $productsMenuOpen = request()->routeIs('admin.products.*');
                    @endphp
                    <button id="adminProductsToggle" type="button" class="flex w-full items-center justify-between rounded-xl px-4 py-3 text-left text-sm font-semibold {{ $productsMenuOpen ? 'bg-sky-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}" aria-controls="adminProductsSubmenu" aria-expanded="{{ $productsMenuOpen ? 'true' : 'false' }}">
                        <span>Products</span>
                        <svg id="adminProductsChevron" class="h-4 w-4 transition-transform {{ $productsMenuOpen ? 'rotate-180' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" /></svg>
                    </button>
                    <div id="adminProductsSubmenu" class="{{ $productsMenuOpen ? '' : 'hidden' }} max-h-[30vh] space-y-2 overflow-y-auto rounded-xl bg-slate-950/40 p-2">
                        <a href="{{ route('admin.products.index') }}" class="block rounded-lg px-3 py-2 text-xs font-bold uppercase tracking-wider text-sky-300 hover:bg-slate-800">All products</a>
                        @if($adminProductNavigation->isEmpty())
                            <p class="px-3 py-2 text-xs text-slate-500">No categories available.</p>
                        @else
                            @foreach($adminProductNavigation as $group)
                                @php
                                    $mainCategory = $group['main'];
                                    $mainAnchor = $mainCategory ? 'product-category-'.$mainCategory->id : 'product-category-'.Str::slug($group['root_slug']);
                                @endphp
                                <div class="border-t border-slate-800 pt-2 first:border-0 first:pt-0">
                                    <a href="{{ route('admin.products.index').'#'.$mainAnchor }}" class="block rounded-lg px-3 py-2 text-sm font-bold text-white hover:bg-slate-800">{{ $mainCategory?->name ?? Str::headline($group['root_slug']) }}</a>
                                    @foreach($group['subcategories'] as $subcategory)
                                        <a href="{{ route('admin.products.index').'#product-subcategory-'.$subcategory->id }}" class="block rounded-lg py-1.5 pl-6 pr-2 text-xs text-slate-400 hover:bg-slate-800 hover:text-sky-200">{{ $subcategory->name }}</a>
                                    @endforeach
                                </div>
                            @endforeach
                        @endif
                    </div>
                @else
                    <a href="{{ route($route) }}" class="block rounded-xl px-4 py-3 text-sm font-semibold {{ request()->routeIs($route) ? 'bg-sky-600' : 'text-slate-300 hover:bg-slate-800' }}">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf
            <button class="w-full rounded-xl border border-slate-700 px-4 py-2 text-sm">Logout</button>
        </form>
    </aside>

    <div class="h-dvh min-w-0 scroll-smooth overflow-y-auto overscroll-contain">
        <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 lg:px-8">
            <button id="adminMenu" type="button" class="rounded-lg border p-2 lg:hidden" aria-controls="adminSidebar" aria-expanded="false">Menu</button>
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
    const adminSidebar = $('#adminSidebar');

    $('#adminMenu').on('click', function () {
        adminSidebar.removeClass('hidden');
        $(this).attr('aria-expanded', 'true');
    });

    $('#adminSidebarClose').on('click', function () {
        adminSidebar.addClass('hidden');
        $('#adminMenu').attr('aria-expanded', 'false').trigger('focus');
    });

    $('#adminProductsToggle').on('click', function () {
        const submenu = $('#adminProductsSubmenu');
        const isOpen = !submenu.hasClass('hidden');

        submenu.toggleClass('hidden');
        $('#adminProductsChevron').toggleClass('rotate-180', !isOpen);
        $(this).attr('aria-expanded', String(!isOpen));
    });

    $('#adminProductsSubmenu a[href*="#"]').on('click', function (event) {
        const destination = new URL(this.href, window.location.origin);

        if (destination.pathname !== window.location.pathname || destination.search !== window.location.search) {
            return;
        }

        const target = document.getElementById(decodeURIComponent(destination.hash.slice(1)));
        if (!target) return;

        event.preventDefault();
        window.history.replaceState(null, '', destination.hash);
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });

        if (window.innerWidth < 1024) {
            adminSidebar.addClass('hidden');
            $('#adminMenu').attr('aria-expanded', 'false');
        }
    });

    $(window).on('load', function () {
        if (!window.location.hash) return;

        const target = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
</script>
</body>
</html>
