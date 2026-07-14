@extends('layouts.master')
@section('content')
@if(session('order_placed'))
    <x-order-success-animation :order-number="session('order_placed.number')" />
@endif
<main class="mx-auto max-w-5xl px-4 py-12 sm:px-6">
    <div class="flex justify-between gap-4">
        <div>
            <p class="text-sm font-bold uppercase text-sky-700">Order</p>
            <h1 class="mt-2 text-3xl font-bold">{{ $order->order_number }}</h1>
        </div>
        <span data-live-order-status-id="{{ $order->id }}" class="h-fit rounded-full bg-sky-50 px-4 py-2 font-semibold capitalize text-sky-700">{{ $order->orderStatus?->status }}</span>
    </div>

    <div data-live-order-receipt-id="{{ $order->id }}" class="mt-6 flex flex-wrap gap-3 {{ $order->orderStatus?->status === 'delivered' ? '' : 'hidden' }}">
        <x-icon-action type="view" color="sky" :href="route('orders.receipt.show', $order)" label="View receipt" />
        <x-icon-action type="download" color="emerald" :href="route('orders.receipt.download', $order)" label="Download receipt" />
    </div>
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-3xl border border-slate-200 bg-white p-6">
            <h2 class="text-xl font-bold">Products</h2>
            @foreach($groupedItems as $rows)
                <div class="mt-4 border-b border-slate-100 pb-4">
                    <strong>{{ $rows->first()->product_name }}</strong>
                    <p class="text-sm text-slate-500">SKU {{ $rows->first()->product_sku }} · Quantity {{ $rows->count() }}</p>
                </div>
            @endforeach
            <div class="mt-6"><x-order-cancel-form :order="$order" /></div>
        </section>

        <section class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6">
                <h2 class="text-xl font-bold">Totals</h2>
                <div class="mt-4 space-y-2">
                    <div class="flex justify-between"><span>Subtotal</span><span>₹{{ number_format((float)$order->subtotal,2) }}</span></div>
                    <div class="flex justify-between"><span>Shipping</span><span>₹{{ number_format((float)$order->shipping_charges,2) }}</span></div>
                    <div class="flex justify-between"><span>Tax</span><span>₹{{ number_format((float)$order->tax_amount,2) }}</span></div>
                    <div class="flex justify-between font-bold"><span>Total</span><span>₹{{ number_format((float)$order->total_amount,2) }}</span></div>
                </div>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6">
                <h2 class="text-xl font-bold">Delivery</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $order->address?->full_address }}</p>
            </div>
        </section>
    </div>
</main>
@endsection
