@extends('layouts.master')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl sm:p-10">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Delivery details</p>
        <h1 class="mt-3 text-3xl font-bold text-slate-900">{{ $address->exists ? 'Edit address' : 'Add delivery address' }}</h1>
        <p class="mt-2 text-sm text-slate-500">{{ $returnTo === 'checkout' ? 'Save this address and return to checkout.' : 'Add a valid delivery address for your orders.' }}</p>

        <form method="POST" action="{{ $address->exists ? route('profile.addresses.update', $address) : route('profile.addresses.store') }}" class="mt-8 grid gap-5 sm:grid-cols-2">
            @csrf
            @if ($address->exists) @method('PUT') @endif
            @if($returnTo)<input type="hidden" name="return_to" value="{{ $returnTo }}">@endif
            @php
                $countryCodes = ['+971' => 'UAE (+971)', '+234' => 'Nigeria (+234)', '+44' => 'UK (+44)', '+91' => 'India (+91)', '+1' => 'USA (+1)'];
                $splitPhone = function (?string $phone) use ($countryCodes): array {
                    foreach (array_keys($countryCodes) as $code) {
                        if (str_starts_with($phone ?? '', $code)) {
                            return [$code, substr($phone, strlen($code))];
                        }
                    }

                    return ['+91', $phone ?? ''];
                };
                [$selectedCountryCode, $primaryPhone] = $splitPhone($address->phone_number ?: auth()->user()->phone_number);
                [, $secondaryPhone] = $splitPhone($address->secondary_phone_number);
                $fields = [
                    ['name', 'Full name', 'text', true],
                    ['address_line_1', 'Address line 1', 'text', true],
                    ['address_line_2', 'Address line 2 (optional)', 'text', false],
                    ['city', 'City', 'text', true],
                    ['state', 'State', 'text', true],
                    ['pincode', 'Pincode', 'text', true],
                ];
            @endphp
            <div class="sm:col-span-2 grid gap-5 sm:grid-cols-[140px_1fr]">
                <div>
                    <label for="country_code" class="mb-2 block text-sm font-semibold text-slate-700">Country code</label>
                    <select id="country_code" name="country_code" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                        @foreach($countryCodes as $code => $label)
                            <option value="{{ $code }}" @selected(old('country_code', $selectedCountryCode) === $code)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('country_code')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone_number" class="mb-2 block text-sm font-semibold text-slate-700">Phone number</label>
                    <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number', $primaryPhone) }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                    @error('phone_number')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="sm:col-span-2">
                <label for="secondary_phone_number" class="mb-2 block text-sm font-semibold text-slate-700">Secondary phone (optional)</label>
                <input id="secondary_phone_number" name="secondary_phone_number" type="tel" value="{{ old('secondary_phone_number', $secondaryPhone) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                @error('secondary_phone_number')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            @foreach ($fields as [$name, $label, $type, $required])
                <div class="{{ str_starts_with($name, 'address_line') ? 'sm:col-span-2' : '' }}">
                    <label for="{{ $name }}" class="mb-2 block text-sm font-semibold text-slate-700">{{ $label }}</label>
                    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $address->{$name} ?? (in_array($name, ['name'], true) ? auth()->user()->{$name} : '')) }}" {{ $required ? 'required' : '' }} class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                    @error($name)<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <div class="sm:col-span-2 flex gap-3">
                <button class="rounded-2xl bg-sky-600 px-6 py-3 font-semibold text-white hover:bg-sky-700">Save address</button>
                <a href="{{ $returnTo === 'checkout' ? route('checkout.index') : route('profile.addresses.index') }}" class="rounded-2xl border border-slate-300 px-6 py-3 font-semibold text-slate-700">Cancel</a>
            </div>
        </form>
    </div>
</main>
@endsection
