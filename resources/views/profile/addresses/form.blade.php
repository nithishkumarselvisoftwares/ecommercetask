@extends('layouts.master')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl sm:p-10">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Delivery details</p>
        <h1 class="mt-3 text-3xl font-bold text-slate-900">{{ $address->exists ? 'Edit address' : 'Complete your profile' }}</h1>
        <p class="mt-2 text-sm text-slate-500">Add a valid delivery address before proceeding to checkout.</p>

        <form method="POST" action="{{ $address->exists ? route('profile.addresses.update', $address) : (request()->routeIs('profile.complete') ? route('profile.complete.store') : route('profile.addresses.store')) }}" class="mt-8 grid gap-5 sm:grid-cols-2">
            @csrf
            @if ($address->exists) @method('PUT') @endif
            @php
                $fields = [
                    ['name', 'Full name', 'text', true],
                    ['phone_number', 'Phone number', 'tel', true],
                    ['secondary_phone_number', 'Secondary phone (optional)', 'tel', false],
                    ['address_line_1', 'Address line 1', 'text', true],
                    ['address_line_2', 'Address line 2 (optional)', 'text', false],
                    ['city', 'City', 'text', true],
                    ['state', 'State', 'text', true],
                    ['pincode', 'Pincode', 'text', true],
                ];
            @endphp
            @foreach ($fields as [$name, $label, $type, $required])
                <div class="{{ str_starts_with($name, 'address_line') ? 'sm:col-span-2' : '' }}">
                    <label for="{{ $name }}" class="mb-2 block text-sm font-semibold text-slate-700">{{ $label }}</label>
                    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $address->{$name} ?? (in_array($name, ['name', 'phone_number'], true) ? auth()->user()->{$name} : '')) }}" {{ $required ? 'required' : '' }} class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                    @error($name)<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <div class="sm:col-span-2 flex gap-3">
                <button class="rounded-2xl bg-sky-600 px-6 py-3 font-semibold text-white hover:bg-sky-700">Save address</button>
                <a href="{{ route('home') }}" class="rounded-2xl border border-slate-300 px-6 py-3 font-semibold text-slate-700">Cancel</a>
            </div>
        </form>
    </div>
</main>
@endsection
