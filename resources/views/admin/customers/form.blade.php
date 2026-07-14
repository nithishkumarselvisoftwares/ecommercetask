@extends('layouts.admin')
@section('content')
<main class="max-w-3xl p-4 lg:p-8">
    <h1 class="text-3xl font-bold">{{ $customer->exists ? 'Edit' : 'Invite' }} customer</h1>
    @unless($customer->exists)<p class="mt-2 text-slate-500">Only email is required. The customer will complete missing details after activation.</p>@endunless
    <form method="POST" action="{{ $customer->exists ? route('admin.customers.update', $customer) : route('admin.customers.store') }}" class="mt-6 space-y-5 rounded-3xl border bg-white p-6">
        @csrf
        @if($customer->exists) @method('PUT') @endif
        <label class="block">Name <span class="text-slate-400">(optional)</span><input name="name" value="{{ old('name', $customer->name) }}" class="mt-2 w-full rounded-xl border px-4 py-3"></label>
        <label class="block">Email <span class="text-rose-600">*</span><input name="email" type="email" value="{{ old('email', $customer->email) }}" required class="mt-2 w-full rounded-xl border px-4 py-3">@error('email')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror</label>
        <label class="block">Phone <span class="text-slate-400">(optional)</span><input name="phone_number" value="{{ old('phone_number', $customer->phone_number) }}" class="mt-2 w-full rounded-xl border px-4 py-3"></label>
        @if($customer->exists)
            <label class="block">Status<select name="account_status" class="mt-2 w-full rounded-xl border px-4 py-3"><option value="active" @selected(old('account_status', $customer->account_status) === 'active')>Active</option><option value="inactive" @selected(old('account_status', $customer->account_status) === 'inactive')>Inactive</option></select></label>
        @else
            <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">The account stays inactive until the customer creates a password from the invitation email.</p>
        @endif
        <button class="rounded-xl bg-sky-600 px-6 py-3 font-semibold text-white">{{ $customer->exists ? 'Save customer' : 'Send activation email' }}</button>
    </form>
</main>
@endsection
