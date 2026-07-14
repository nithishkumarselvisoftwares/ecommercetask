@extends('layouts.master')

@section('content')
<main class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl sm:p-10">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">One last step</p>
        <h1 class="mt-3 text-3xl font-bold text-slate-900">Complete your profile</h1>
        <p class="mt-2 text-sm text-slate-500">We only ask for details that are still missing from your account.</p>

        @if(!$needsName && !$needsPhone && !$needsAddress)
            <div class="mt-8 rounded-2xl bg-emerald-50 p-5 text-emerald-800">Your profile is complete.</div>
            <a href="{{ route('home') }}" class="mt-5 inline-flex rounded-2xl bg-sky-600 px-6 py-3 font-semibold text-white">Continue shopping</a>
        @else
            <form method="POST" action="{{ route('profile.complete.store') }}" class="mt-8 grid gap-5 sm:grid-cols-2">
                @csrf

                @if($needsName)
                    <label class="sm:col-span-2 block text-sm font-semibold text-slate-700">Full name<input name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3">@error('name')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
                @endif

                @if($needsPhone)
                    <label class="block text-sm font-semibold text-slate-700">Country code<select name="country_code" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3">@foreach(['+1'=>'USA (+1)','+44'=>'UK (+44)','+91'=>'India (+91)','+971'=>'UAE (+971)','+234'=>'Nigeria (+234)'] as $code=>$label)<option value="{{ $code }}" @selected(old('country_code', '+91') === $code)>{{ $label }}</option>@endforeach</select></label>
                    <label class="block text-sm font-semibold text-slate-700">Phone number<input name="phone_number" type="tel" value="{{ old('phone_number') }}" required class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3">@error('phone_number')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
                @endif

                @if($needsAddress)
                    <h2 class="sm:col-span-2 mt-3 text-xl font-bold text-slate-900">Delivery address</h2>
                    <label class="sm:col-span-2 block text-sm font-semibold text-slate-700">Recipient name<input name="address_name" value="{{ old('address_name', auth()->user()->name) }}" required class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3"></label>
                    <label class="block text-sm font-semibold text-slate-700">Country code<select name="address_country_code" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3">@foreach(['+1'=>'USA (+1)','+44'=>'UK (+44)','+91'=>'India (+91)','+971'=>'UAE (+971)','+234'=>'Nigeria (+234)'] as $code=>$label)<option value="{{ $code }}" @selected(old('address_country_code', '+91') === $code)>{{ $label }}</option>@endforeach</select></label>
                    <label class="block text-sm font-semibold text-slate-700">Delivery phone<input name="address_phone_number" type="tel" value="{{ old('address_phone_number') }}" required class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3"></label>
                    <label class="sm:col-span-2 block text-sm font-semibold text-slate-700">Secondary phone <span class="text-slate-400">(optional)</span><input name="secondary_phone_number" type="tel" value="{{ old('secondary_phone_number') }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3"></label>
                    <label class="sm:col-span-2 block text-sm font-semibold text-slate-700">Address line 1<input name="address_line_1" value="{{ old('address_line_1') }}" required class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3"></label>
                    <label class="sm:col-span-2 block text-sm font-semibold text-slate-700">Address line 2 <span class="text-slate-400">(optional)</span><input name="address_line_2" value="{{ old('address_line_2') }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3"></label>
                    <label class="block text-sm font-semibold text-slate-700">City<input name="city" value="{{ old('city') }}" required class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3"></label>
                    <label class="block text-sm font-semibold text-slate-700">State<input name="state" value="{{ old('state') }}" required class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3"></label>
                    <label class="block text-sm font-semibold text-slate-700">Pincode<input name="pincode" value="{{ old('pincode') }}" required class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3"></label>
                @endif

                <div class="sm:col-span-2"><button class="rounded-2xl bg-sky-600 px-6 py-3 font-semibold text-white hover:bg-sky-700">Save and continue</button></div>
            </form>
        @endif
    </div>
</main>
@endsection
