@props(['order'])

<div data-live-order-cancel-id="{{ $order->id }}" class="{{ $order->canBeCancelledByCustomer() ? '' : 'hidden' }}">
    <details class="group rounded-2xl border border-rose-200 bg-rose-50/60 p-4">
        <summary class="cursor-pointer list-none font-semibold text-rose-700">Cancel order</summary>
        <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-4" data-cancel-order-form>
            @csrf
            @method('PATCH')
            <label for="cancellation-reason-{{ $order->id }}" class="block text-sm font-semibold text-slate-700">Reason for cancellation</label>
            <textarea id="cancellation-reason-{{ $order->id }}" name="cancellation_reason" rows="3" minlength="5" maxlength="1000" required class="mt-2 w-full rounded-xl border border-rose-200 bg-white px-4 py-3 text-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20" placeholder="Tell us why you need to cancel this order">{{ old('cancellation_reason') }}</textarea>
            @error('cancellation_reason')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            <button type="submit" class="mt-3 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700">Confirm cancellation</button>
        </form>
    </details>
</div>

@once
<script>
    document.addEventListener('submit', function (event) {
        if (event.target.matches('[data-cancel-order-form]') && !window.confirm('Cancel this order? This action cannot be undone.')) {
            event.preventDefault();
        }
    });
</script>
@endonce
