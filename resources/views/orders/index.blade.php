@extends('layouts.master')
@section('content')
<main class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
    <h1 class="text-4xl font-bold">My orders</h1>
    <form class="mt-6 flex gap-3">
        <input name="search" value="{{ request('search') }}" placeholder="Order number" class="rounded-xl border border-slate-300 px-4 py-2">
        <select name="sort" class="rounded-xl border border-slate-300 px-3">
            <option value="newest">Newest</option>
            <option value="oldest" @selected(request('sort')==='oldest')>Oldest</option>
        </select>
        <button class="rounded-xl bg-sky-600 px-5 py-2 font-semibold text-white">Search</button>
    </form>
    <div class="mt-8 space-y-4">
        @forelse($orders as $order)
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid gap-4 sm:grid-cols-5 sm:items-center">
                    <strong>{{ $order->order_number }}</strong>
                    <span>{{ $order->created_at->format('d M Y') }}</span>
                    <span>₹{{ number_format((float)$order->total_amount,2) }}</span>
                    <span data-live-order-status-id="{{ $order->id }}" class="capitalize">{{ $order->orderStatus?->status }}</span>
                    <x-icon-action type="view" color="slate" :href="route('orders.show',$order)" label="View order" />
                </div>
                <div data-live-order-receipt-id="{{ $order->id }}" class="mt-4 flex flex-wrap gap-3 {{ $order->orderStatus?->status === 'delivered' ? '' : 'hidden' }}">
                    <x-icon-action type="view" color="sky" :href="route('orders.receipt.show', $order)" label="View receipt" />
                    <x-icon-action type="download" color="emerald" :href="route('orders.receipt.download', $order)" label="Download receipt" />
                </div>
                <div class="mt-4"><x-order-cancel-form :order="$order" /></div>
            </div>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 p-12 text-center">No orders found.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</main>
@endsection
