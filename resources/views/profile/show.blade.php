@extends('layouts.master')
@section('content')
<main class="mx-auto max-w-5xl px-4 py-12 sm:px-6">
    <h1 class="text-4xl font-bold">My profile</h1>
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <form method="POST" enctype="multipart/form-data" action="{{ route('profile.update') }}" class="space-y-5 rounded-3xl border bg-white p-6">
            @csrf
            @method('PUT')
            <h2 class="text-xl font-bold">Personal details</h2>
            @if(auth()->user()->profile_image_url)
                <img src="{{ auth()->user()->profile_image_url }}" class="h-20 w-20 rounded-full object-cover" alt="Profile">
            @endif
            <label class="block">Name<input name="name" value="{{ old('name',auth()->user()->name) }}" class="mt-2 w-full rounded-xl border px-4 py-3"></label>
            <div class="grid gap-3 sm:grid-cols-[140px_1fr]">
                <label class="block">
                    Country code
                    <select name="country_code" class="mt-2 w-full rounded-xl border px-4 py-3">
                        @foreach(['+1' => 'USA (+1)', '+44' => 'UK (+44)', '+91' => 'India (+91)', '+971' => 'UAE (+971)', '+234' => 'Nigeria (+234)'] as $code => $label)
                            <option value="{{ $code }}" @selected(str_starts_with(auth()->user()->phone_number ?? '', $code))>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('country_code')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
                <label class="block">Phone<input name="phone_number" value="{{ old('phone_number', preg_replace('/^\+\d+/', '', auth()->user()->phone_number ?? '')) }}" class="mt-2 w-full rounded-xl border px-4 py-3"></label>
            </div>
            <label class="block">Profile image<input name="profile_image" type="file" accept="image/*" class="mt-2 block"></label>
            <p class="text-sm">Email: {{ auth()->user()->email }} · {{ auth()->user()->hasVerifiedEmail()?'Verified':'Unverified' }}</p>
            <p class="text-sm capitalize">Status: <span data-live-account-status>{{ auth()->user()->account_status }}</span></p>
            <button class="rounded-xl bg-sky-600 px-5 py-3 font-semibold text-white">Update profile</button>
        </form>
        <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-5 rounded-3xl border bg-white p-6">
            @csrf
            @method('PUT')
            <h2 class="text-xl font-bold">Change password</h2>
            <label class="block">Current password<input name="current_password" type="password" class="mt-2 w-full rounded-xl border px-4 py-3"></label>
            <label class="block">New password<input name="password" type="password" class="mt-2 w-full rounded-xl border px-4 py-3"></label>
            <label class="block">Confirm password<input name="password_confirmation" type="password" class="mt-2 w-full rounded-xl border px-4 py-3"></label>
            <button class="rounded-xl bg-slate-900 px-5 py-3 font-semibold text-white">Change password</button>
            <div><a href="{{ route('profile.addresses.index') }}" class="font-semibold text-sky-700">Manage addresses</a> · <a href="{{ route('orders.index') }}" class="font-semibold text-sky-700">Order history</a></div>
        </form>
    </div>
</main>
@endsection
