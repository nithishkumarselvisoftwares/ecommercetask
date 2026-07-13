@extends('layouts.master')

@section('content')
<main class="grid min-h-screen place-items-center bg-sky-50 px-4">
    <form method="POST" action="{{ request()->fullUrl() }}" class="w-full max-w-md rounded-3xl border bg-white p-8 shadow-xl">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <h1 class="text-3xl font-bold">Create your password</h1>
        <p class="mt-2 text-sm text-slate-500">Account: {{ $user->email }}</p>
        <label class="mt-6 block">Password<input name="password" type="password" required class="mt-2 w-full rounded-xl border px-4 py-3"></label>
        <label class="mt-4 block">Confirm password<input name="password_confirmation" type="password" required class="mt-2 w-full rounded-xl border px-4 py-3"></label>
        @error('password')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        <button class="mt-6 w-full rounded-xl bg-sky-600 px-5 py-3 font-semibold text-white">Set password</button>
    </form>
</main>
@endsection
