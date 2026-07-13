@extends('layouts.admin')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Super Admin</p>
    <h1 class="mt-2 text-4xl font-bold text-slate-900">Dashboard</h1>
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stats as $label => $value)
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-sm font-medium capitalize text-slate-500">{{ $label }}</p><p class="mt-3 text-4xl font-bold">{{ $value }}</p></article>
        @endforeach
    </div>
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-3xl border border-slate-200 bg-white p-6"><h2 class="text-xl font-bold">Low stock</h2><div class="mt-4 space-y-3">@forelse($lowStockProducts as $product)<div class="flex justify-between border-b border-slate-100 pb-3"><span>{{ $product->product_name }}</span><strong>{{ $product->quantity }}</strong></div>@empty<p class="text-sm text-slate-500">No low-stock products.</p>@endforelse</div></section>
        <section class="rounded-3xl border border-slate-200 bg-white p-6"><h2 class="text-xl font-bold">Recent orders</h2><div class="mt-4 space-y-3">@forelse($recentOrders as $order)<div class="flex justify-between border-b border-slate-100 pb-3"><span>{{ $order->order_number }}</span><strong class="capitalize">{{ $order->orderStatus?->status }}</strong></div>@empty<p class="text-sm text-slate-500">No orders yet.</p>@endforelse</div></section>
    </div>
</main>
@endsection
