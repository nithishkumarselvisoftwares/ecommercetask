@extends('layouts.master')

@section('content')
<main class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
    <div class="flex items-end justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-sky-700">Shopping</p>
            <h1 class="mt-2 text-4xl font-bold">Your cart</h1>
        </div>
        @if($items->isNotEmpty())
            <form method="POST" action="{{ route('cart.clear') }}">
                @csrf
                @method('DELETE')
                <button class="text-sm font-semibold text-rose-700">Clear cart</button>
            </form>
        @endif
    </div>

    <div id="cart-status" class="mt-4 hidden rounded-xl px-4 py-3 text-sm" role="status" aria-live="polite"></div>

    <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_340px]">
        <section class="space-y-4">
            @forelse($items as $item)
                @php
                    $productName = $item->product?->product_name ?? 'Unavailable product';
                    $unitPrice = (float) ($item->product?->price ?? 0);
                    $maxQuantity = max(1, min(100, (int) ($item->product?->quantity ?? $item->quantity)));
                @endphp
                <article class="flex gap-5 rounded-3xl border border-slate-200 bg-white p-5">
                    <div class="h-24 w-24 shrink-0 overflow-hidden rounded-2xl bg-slate-100">
                        @if($item->product?->images->first()?->image_url)
                            <img src="{{ $item->product->images->first()->image_url }}" class="h-full w-full object-cover" alt="{{ $productName }}">
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-bold">{{ $productName }}</h2>
                        <p class="text-sm text-slate-500">₹{{ number_format($unitPrice, 2) }} each</p>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="cart-quantity-form" data-max-quantity="{{ $maxQuantity }}">
                                @csrf
                                @method('PUT')
                                <div class="inline-flex items-center rounded-xl border border-slate-300 bg-slate-50 p-1 shadow-sm">
                                    <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}" data-quantity-decrease aria-label="Decrease quantity for {{ $productName }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-xl font-semibold text-slate-700 transition hover:bg-white hover:text-sky-700 disabled:cursor-not-allowed disabled:opacity-35" @disabled($item->quantity <= 1)>−</button>
                                    <output class="w-12 text-center text-sm font-bold text-slate-900" data-quantity aria-label="Quantity for {{ $productName }}">{{ $item->quantity }}</output>
                                    <button type="submit" name="quantity" value="{{ min($maxQuantity, $item->quantity + 1) }}" data-quantity-increase aria-label="Increase quantity for {{ $productName }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-xl font-semibold text-slate-700 transition hover:bg-white hover:text-sky-700 disabled:cursor-not-allowed disabled:opacity-35" @disabled($item->quantity >= $maxQuantity)>+</button>
                                </div>
                            </form>

                            <div class="text-right">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Item total</p>
                                <strong data-item-total>₹{{ number_format($unitPrice * $item->quantity, 2) }}</strong>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                    <p class="text-slate-500">Your cart is empty.</p>
                    <a href="{{ route('products.index') }}" class="mt-4 inline-block font-semibold text-sky-700">Browse products</a>
                </div>
            @endforelse
        </section>

        <aside class="h-fit rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold">Summary</h2>
            <div class="mt-5 flex justify-between">
                <span class="text-slate-500">Subtotal</span>
                <strong id="cart-subtotal">₹{{ number_format($subtotal, 2) }}</strong>
            </div>
            <p class="mt-3 text-xs text-slate-500">Shipping and tax are calculated at checkout.</p>
            @if($items->isNotEmpty())
                <a href="{{ route('checkout.index') }}" class="mt-6 block rounded-xl bg-sky-600 px-5 py-3 text-center font-semibold text-white">Proceed to checkout</a>
            @endif
        </aside>
    </div>
</main>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.cart-quantity-form').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const submitter = event.submitter;
            if (!submitter || submitter.disabled || form.dataset.updating === 'true') return;

            const quantity = Number(submitter.value);
            const maxQuantity = Number(form.dataset.maxQuantity);
            const quantityOutput = form.querySelector('[data-quantity]');
            const decreaseButton = form.querySelector('[data-quantity-decrease]');
            const increaseButton = form.querySelector('[data-quantity-increase]');
            const itemTotal = form.closest('article').querySelector('[data-item-total]');
            const status = document.getElementById('cart-status');

            form.dataset.updating = 'true';
            decreaseButton.disabled = true;
            increaseButton.disabled = true;

            try {
                const formData = new FormData(form);
                formData.set('quantity', String(quantity));
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });
                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(payload.errors?.quantity?.[0] || payload.message || 'Unable to update the cart.');
                }

                quantityOutput.textContent = payload.quantity;
                itemTotal.textContent = formatCurrency(payload.item_total);
                document.getElementById('cart-subtotal').textContent = formatCurrency(payload.subtotal);
                decreaseButton.value = Math.max(1, payload.quantity - 1);
                increaseButton.value = Math.min(maxQuantity, payload.quantity + 1);
                showStatus(payload.message, false);
            } catch (error) {
                showStatus(error.message || 'Unable to update the cart.', true);
            } finally {
                const currentQuantity = Number(quantityOutput.textContent);
                decreaseButton.disabled = currentQuantity <= 1;
                increaseButton.disabled = currentQuantity >= maxQuantity;
                delete form.dataset.updating;
            }

            function showStatus(message, isError) {
                status.textContent = message;
                status.className = `mt-4 rounded-xl border px-4 py-3 text-sm ${isError ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700'}`;
            }
        });
    });

    function formatCurrency(value) {
        return new Intl.NumberFormat('en-IN', {
            style: 'currency',
            currency: 'INR',
            minimumFractionDigits: 2,
        }).format(Number(value));
    }
</script>
@endpush
