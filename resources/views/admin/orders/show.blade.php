@extends('layouts.admin')
@section('content')
<main class="max-w-5xl p-4 lg:p-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-bold">{{ $order->order_number }}</h1>
        <span id="statusText" class="rounded-full bg-sky-50 px-4 py-2 text-sm font-semibold capitalize text-sky-700">{{ $order->orderStatus?->status }}</span>
    </div>

    <div id="statusBanner" class="mt-4 hidden rounded-2xl border px-4 py-3 text-sm"></div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-3xl border bg-white p-6">
            <h2 class="text-xl font-bold">Items</h2>
            @foreach($groupedItems as $rows)
                <div class="mt-3 border-b pb-3">{{ $rows->first()->product_name }} · {{ $rows->first()->product_sku }} × {{ $rows->count() }}</div>
            @endforeach
        </section>

        <section class="rounded-3xl border bg-white p-6">
            <h2 class="text-xl font-bold">Update status</h2>
            <form id="orderStatusForm" method="POST" action="{{ route('admin.orders.status.update',$order) }}" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')
                <select id="orderStatus" name="order_status_id" class="w-full rounded-xl border px-4 py-3">
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}" @selected($order->order_status_id===$status->id)>{{ ucfirst($status->status) }}</option>
                    @endforeach
                </select>
                <textarea id="cancelReason" name="cancellation_reason" placeholder="Cancellation reason" class="hidden w-full rounded-xl border px-4 py-3">{{ old('cancellation_reason',$order->cancellation_reason) }}</textarea>
                <button id="updateStatusBtn" class="rounded-xl bg-sky-600 px-5 py-3 font-semibold text-white">Update</button>
            </form>
            <div class="mt-6 border-t pt-4 text-sm text-slate-600">
                <p>{{ $order->user?->name }} · {{ $order->user?->email }}</p>
                <p class="mt-2">{{ $order->address?->full_address }}</p>
                <p class="mt-2 font-bold">Total ₹{{ number_format((float)$order->total_amount,2) }}</p>
            </div>
        </section>
    </div>
</main>

<script>
    function toggleReason() {
        $('#cancelReason').toggleClass('hidden', $('#orderStatus').val() !== '6');
    }

    function showBanner(message, success = true) {
        $('#statusBanner')
            .removeClass('hidden border-emerald-200 bg-emerald-50 text-emerald-700 border-rose-200 bg-rose-50 text-rose-700')
            .addClass(success ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700')
            .text(message);
    }

    $('#orderStatus').on('change', toggleReason);
    toggleReason();

    $('#orderStatusForm').on('submit', function (event) {
        event.preventDefault();

        const $form = $(this);
        const $button = $('#updateStatusBtn');

        $button.prop('disabled', true).text('Updating...');

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            success(response) {
                showBanner(response.message || 'Order status updated successfully.', true);
                if (response.order_status_label) $('#statusText').text(response.order_status_label);
            },
            error(xhr) {
                const message = xhr.responseJSON?.message
                    || xhr.responseJSON?.errors?.order_status_id?.[0]
                    || 'Unable to update order status.';
                showBanner(message, false);
            },
            complete() {
                $button.prop('disabled', false).text('Update');
            }
        });
    });
</script>
@endsection
