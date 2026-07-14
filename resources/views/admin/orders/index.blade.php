@extends('layouts.admin')
@section('content')
<main class="p-4 lg:p-8">
    <h1 class="text-3xl font-bold">Orders</h1>
    <form class="mt-6 flex gap-3"><input name="search" value="{{ request('search') }}" placeholder="Order or customer" class="rounded-xl border px-4 py-2"><select name="status" class="rounded-xl border px-3"><option value="">All statuses</option>@foreach($statuses as $status)<option value="{{ $status->id }}" @selected(request('status')==$status->id)>{{ ucfirst($status->status) }}</option>@endforeach</select><button class="rounded-xl bg-sky-600 px-5 py-2 text-white">Filter</button></form>
    <div class="mt-6 overflow-x-auto rounded-2xl border bg-white">
        <table class="w-full text-left">
            <thead class="bg-slate-100"><tr><th class="p-4">Order</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach($orders as $order)
                    <tr class="border-t">
                        <td class="p-4">{{ $order->order_number }}</td>
                        <td>{{ $order->user?->name }}</td>
                        <td>₹{{ number_format((float)$order->total_amount,2) }}</td>
                        <td>{{ $order->payment_status }}</td>
                        <td>{{ $order->orderStatus?->status }}</td>
                        <td><x-icon-action type="view" color="slate" :href="route('admin.orders.show',$order)" label="View order" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</main>
@endsection
