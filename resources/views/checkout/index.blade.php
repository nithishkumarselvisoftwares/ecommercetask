@extends('layouts.master')

@section('content')
<main class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Secure checkout</p>
            <h1 class="mt-2 text-4xl font-bold text-slate-900">Choose your delivery address</h1>
        </div>
        <a href="{{ route('profile.addresses.create', ['return_to' => 'checkout']) }}" class="inline-flex w-fit items-center rounded-2xl bg-sky-600 px-5 py-3 font-semibold text-white transition hover:bg-sky-700">+ Add another address</a>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,1fr)_360px]">
        @csrf
        <section class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Delivery address</h2>
                        <p class="mt-1 text-sm text-slate-500">Select one address for this order.</p>
                    </div>
                    <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-bold text-sky-700">{{ $addresses->count() }} saved</span>
                </div>

                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    @foreach($addresses as $address)
                        @php($selected = (int) old('address_id', $addresses->first()?->id) === $address->id)
                        <div class="relative">
                            <input id="address-{{ $address->id }}" type="radio" name="address_id" value="{{ $address->id }}" class="peer absolute right-5 top-5 z-10 h-5 w-5 accent-sky-600" @checked($selected) required>
                            <label for="address-{{ $address->id }}" class="block h-full cursor-pointer rounded-2xl border-2 border-slate-200 p-5 pr-14 transition hover:border-sky-300 hover:bg-sky-50/40 peer-checked:border-sky-600 peer-checked:bg-sky-50 peer-focus-visible:ring-2 peer-focus-visible:ring-sky-500 peer-focus-visible:ring-offset-2">
                                <span class="block font-bold text-slate-900">{{ $address->name }}</span>
                                <span class="mt-2 block text-sm leading-6 text-slate-600">{{ $address->address_line_1 }}</span>
                                @if($address->address_line_2)<span class="block text-sm leading-6 text-slate-600">{{ $address->address_line_2 }}</span>@endif
                                <span class="block text-sm leading-6 text-slate-600">{{ $address->city }}, {{ $address->state }} - {{ $address->pincode }}</span>
                                <span class="mt-3 block border-t border-slate-200 pt-3 text-sm font-semibold text-slate-700">Phone: {{ $address->phone_number }}</span>
                                @if($address->secondary_phone_number)<span class="mt-1 block text-sm text-slate-500">Secondary: {{ $address->secondary_phone_number }}</span>@endif
                            </label>
                            <a href="{{ route('profile.addresses.edit', ['address' => $address, 'return_to' => 'checkout']) }}" class="absolute bottom-4 right-4 rounded-lg px-2 py-1 text-sm font-bold text-sky-700 hover:bg-white hover:text-sky-800">Edit</a>
                        </div>
                    @endforeach
                </div>
                @error('address_id')<p class="mt-3 text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-xl font-bold text-slate-900">Payment</h2>
                <label class="mt-4 flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 p-4">
                    <input type="radio" name="payment_method" value="cod" checked class="h-4 w-4 accent-sky-600">
                    <span><strong class="block text-slate-900">Cash on delivery</strong><span class="text-sm text-slate-500">Pay when your order arrives.</span></span>
                </label>
            </div>
        </section>

        <aside class="h-fit rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:sticky lg:top-24">
            <h2 class="text-xl font-bold text-slate-900">Order summary</h2>
            @foreach($items as $item)
                <div class="mt-4 flex justify-between gap-4 text-sm"><span class="text-slate-600">{{ $item->product->product_name }} × {{ $item->quantity }}</span><strong class="whitespace-nowrap">₹{{ number_format((float) $item->product->price * $item->quantity, 2) }}</strong></div>
            @endforeach
            <div class="mt-5 space-y-2 border-t border-slate-200 pt-4 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>₹{{ number_format($subtotal, 2) }}</span></div>
                <div class="flex justify-between"><span>Shipping</span><span>₹{{ number_format($shipping, 2) }}</span></div>
                <div class="flex justify-between"><span>Tax</span><span>₹{{ number_format($tax, 2) }}</span></div>
                <div class="flex justify-between pt-2 text-lg font-bold"><span>Total</span><span>₹{{ number_format($total, 2) }}</span></div>
            </div>
            <button class="mt-6 w-full rounded-xl bg-sky-600 px-5 py-3 font-semibold text-white transition hover:bg-sky-700">Place order</button>
            <p class="mt-3 text-center text-xs text-slate-500">The selected address will be attached to this order.</p>
        </aside>
    </form>
</main>
@endsection
