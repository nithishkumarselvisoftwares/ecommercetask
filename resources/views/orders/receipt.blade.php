@extends('layouts.master')
@section('content')
<main class="mx-auto max-w-4xl px-4 py-12 sm:px-6">
    <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-6">
            <div>
                <p class="text-sm font-bold uppercase text-sky-700">Receipt / Invoice</p>
                <h1 class="mt-2 text-3xl font-bold">{{ config('app.name') }}</h1>
                <p class="mt-1 text-sm text-slate-500">Order #{{ $order->order_number }}</p>
            </div>
            <div class="text-right">
                <p data-live-order-status-id="{{ $order->id }}" class="font-semibold capitalize text-sky-700">{{ $order->orderStatus?->status }}</p>
                <p class="text-sm text-slate-500">{{ $order->created_at?->format('d M Y, h:i A') }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <section class="rounded-3xl bg-slate-50 p-5">
                <h2 class="font-bold">Customer</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $order->user?->name }}</p>
                <p class="text-sm text-slate-600">{{ $order->user?->email }}</p>
                <p class="mt-3 text-sm text-slate-600">{{ $order->address?->full_address }}</p>
            </section>
            <section class="rounded-3xl bg-slate-50 p-5">
                <h2 class="font-bold">Payment Summary</h2>
                <div class="mt-3 space-y-2 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><span>₹{{ number_format((float)$order->subtotal, 2) }}</span></div>
                    <div class="flex justify-between"><span>Shipping</span><span>₹{{ number_format((float)$order->shipping_charges, 2) }}</span></div>
                    <div class="flex justify-between"><span>Tax</span><span>₹{{ number_format((float)$order->tax_amount, 2) }}</span></div>
                    <div class="flex justify-between border-t pt-2 text-base font-bold"><span>Total</span><span>₹{{ number_format((float)$order->total_amount, 2) }}</span></div>
                </div>
            </section>
        </div>

        <section class="mt-6">
            <h2 class="text-xl font-bold">Items</h2>
            <div class="mt-4 space-y-3">
                @foreach($groupedItems as $rows)
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-100 p-4">
                        <div>
                            <p class="font-semibold">{{ $rows->first()->product_name }}</p>
                            <p class="text-sm text-slate-500">SKU {{ $rows->first()->product_sku }}</p>
                        </div>
                        <span class="rounded-full bg-sky-50 px-3 py-1 text-sm font-semibold text-sky-700">Qty {{ $rows->count() }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-6">
            <a href="{{ route('orders.show', $order) }}" class="rounded-xl border border-slate-300 px-4 py-2 font-semibold text-slate-700">Back to order</a>
            <a href="{{ $downloadUrl }}" class="rounded-xl bg-sky-600 px-4 py-2 font-semibold text-white">Download receipt</a>
        </div>
    </div>
</main>
@endsection
