@extends('layouts.master')

@section('content')
<main>
    <section class="relative overflow-hidden border-b border-slate-200 bg-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(14,165,233,0.16),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(16,185,129,0.12),_transparent_35%)]"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-6 sm:px-6 md:py-8 lg:px-8">
            <div class="relative left-1/2 w-screen -translate-x-1/2 overflow-hidden shadow-2xl shadow-slate-900/15">
                <x-home-carousel :images="$carouselImages ?? collect()" />
            </div>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="#products" class="rounded-2xl bg-sky-600 px-6 py-3 font-semibold text-white shadow-lg shadow-sky-600/20 transition hover:bg-sky-700">Browse products</a>
                <a href="#account-overview" class="rounded-2xl border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 transition hover:bg-slate-100">View activity</a>
            </div>
            <div class="mt-6">
                <span class="inline-flex rounded-full border border-sky-200 bg-sky-50 px-3 py-1.5 text-[11px] font-bold uppercase tracking-[0.18em] text-sky-700">Welcome back</span>
                <h1 class="mt-3 max-w-3xl text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl lg:text-4xl">
                    Find something that feels made for you.
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">
                    Hello, {{ auth()->user()->name }}. Explore the latest products and keep track of your shopping activity from one place.
                </p>
            </div>
        </div>
    </section>

    <section id="account-overview" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-5 sm:grid-cols-3">
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total orders</p>
                <p class="mt-3 text-4xl font-bold text-slate-900">{{ $stats['orders'] }}</p>
                <p class="mt-2 text-sm text-slate-500">Orders placed from this account</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Cart quantity</p>
                <p class="mt-3 text-4xl font-bold text-slate-900">{{ $stats['cart_items'] }}</p>
                <p class="mt-2 text-sm text-slate-500">Items waiting in your cart</p>
            </article>
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Account status</p>
                <p data-live-account-status class="mt-3 text-2xl font-bold capitalize text-emerald-700">{{ auth()->user()->account_status }}</p>
                <p class="mt-2 text-sm text-slate-500">Member since {{ auth()->user()->created_at->format('M Y') }}</p>
            </article>
        </div>
    </section>

    @if(($categories ?? collect())->isNotEmpty())
        <section aria-labelledby="home-categories-title" class="border-y border-slate-200 bg-white py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-sky-700">Shop by department</p>
                        <h2 id="home-categories-title" class="mt-1 text-2xl font-bold text-slate-900">Categories</h2>
                    </div>
                    <span class="hidden text-xs font-medium text-slate-500 sm:block">Scroll sideways to explore</span>
                </div>
                <div class="mt-5 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-3 [scrollbar-width:thin] [scrollbar-color:#38bdf8_#e2e8f0]">
                    @foreach($categories as $category)
                        <a href="{{ route('categories.show', $category) }}" class="group w-32 shrink-0 snap-start text-center sm:w-40">
                            <span class="block aspect-square overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-br from-sky-100 to-emerald-50 shadow-sm transition group-hover:-translate-y-1 group-hover:shadow-lg">
                                @if($category->public_image_url)
                                    <img src="{{ $category->public_image_url }}" alt="{{ $category->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <span class="grid h-full place-items-center text-sky-600"><svg class="h-12 w-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h6l2 2h8v10H4V7Z" /></svg></span>
                                @endif
                            </span>
                            <span class="mt-3 block truncate text-sm font-bold text-slate-800 group-hover:text-sky-700">{{ $category->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="products" class="scroll-mt-24 bg-slate-100/70 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Fresh picks</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Latest products</h2>
                </div>
                <p class="max-w-xl text-sm leading-6 text-slate-500">Recently added products available in the store.</p>
            </div>

            @if ($products->isEmpty())
                <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-sky-50 text-sky-600">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="mt-5 text-xl font-bold text-slate-900">Products are coming soon</h3>
                    <p class="mt-2 text-sm text-slate-500">There are no active products to display yet.</p>
                </div>
            @else
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        <a href="{{ route('products.show', $product) }}" class="group block overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="aspect-[4/3] overflow-hidden bg-gradient-to-br from-sky-100 via-slate-50 to-emerald-100">
                                @if ($product->images->first()?->image_url)
                                    <img src="{{ $product->images->first()->image_url }}" alt="{{ $product->product_name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="grid h-full place-items-center text-slate-400">
                                        <svg class="h-14 w-14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <p class="text-xs font-bold uppercase tracking-wider text-sky-700">{{ $product->category?->name ?? 'Uncategorized' }}</p>
                                <h3 class="mt-2 text-xl font-bold text-slate-900">{{ $product->product_name }}</h3>
                                <p class="mt-3 line-clamp-2 text-sm leading-6 text-slate-500">{{ $product->description }}</p>
                                <div class="mt-5 flex items-center justify-between">
                                    <span class="text-2xl font-bold text-slate-900">₹{{ number_format((float) $product->price, 2) }}</span>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->isInStock() ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{  $product->isInStock() ? 'In stock' : 'Out of stock' }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</main>
@endsection
