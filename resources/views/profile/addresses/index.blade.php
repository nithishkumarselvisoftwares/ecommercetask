@extends('layouts.master')

@section('content')
<main class="mx-auto max-w-5xl px-4 py-12 sm:px-6">
    <div class="flex items-center justify-between">
        <div><p class="text-sm font-bold uppercase tracking-wider text-sky-700">Profile</p><h1 class="mt-2 text-3xl font-bold">My addresses</h1></div>
        <a href="{{ route('profile.addresses.create') }}" class="rounded-2xl bg-sky-600 px-5 py-3 font-semibold text-white">Add address</a>
    </div>
    <div class="mt-8 grid gap-5 md:grid-cols-2">
        @forelse ($addresses as $address)
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-bold text-slate-900">{{ $address->name }}</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $address->full_address }}</p>
                <p class="mt-2 text-sm text-slate-500">{{ $address->phone_number }}</p>
                <div class="mt-5 flex gap-3">
                    <a href="{{ route('profile.addresses.edit', $address) }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold">Edit</a>
                    <form method="POST" action="{{ route('profile.addresses.destroy', $address) }}">@csrf @method('DELETE')<button class="rounded-xl border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700">Delete</button></form>
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500 md:col-span-2">No addresses saved yet.</div>
        @endforelse
    </div>
</main>
@endsection
