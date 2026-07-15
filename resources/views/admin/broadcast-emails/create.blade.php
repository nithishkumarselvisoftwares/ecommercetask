@extends('layouts.admin')

@section('content')
<main class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Broadcast email</p>
        <h1 class="mt-2 text-4xl font-bold text-slate-900">Send a promotional email to all users</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">This queues a message for every user row with an email address. Current recipients: <strong class="text-slate-700">{{ $userCount }}</strong>.</p>

        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.broadcast-emails.store') }}" class="mt-8 grid gap-5">
            @csrf
            <div class="grid gap-5 lg:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-sm font-semibold text-slate-700">Email subject</span>
                    <input name="subject" value="{{ old('subject') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20" placeholder="Big summer sale just dropped">
                    @error('subject')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-semibold text-slate-700">Headline</span>
                    <input name="headline" value="{{ old('headline') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20" placeholder="Fresh offers for our community">
                    @error('headline')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
            </div>

            <div class="grid gap-5 lg:grid-cols-2">
                <label class="block rounded-2xl border border-dashed border-slate-300 p-4 transition hover:border-sky-400">
                    <span class="mb-2 block text-sm font-semibold text-slate-700">Header image</span>
                    <input name="header_image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input="header-preview" required class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-sky-50 file:px-4 file:py-2.5 file:font-semibold file:text-sky-700 hover:file:bg-sky-100">
                    <span class="mt-2 block text-xs text-slate-500">JPG, PNG, or WebP. Maximum 5 MB and 2400 × 2400 px.</span>
                    <img id="header-preview" class="mt-4 hidden max-h-48 w-full rounded-xl object-cover" alt="Header image preview">
                    @error('header_image')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
                <label class="block rounded-2xl border border-dashed border-slate-300 p-4 transition hover:border-sky-400">
                    <span class="mb-2 block text-sm font-semibold text-slate-700">Footer image</span>
                    <input name="footer_image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input="footer-preview" required class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-sky-50 file:px-4 file:py-2.5 file:font-semibold file:text-sky-700 hover:file:bg-sky-100">
                    <span class="mt-2 block text-xs text-slate-500">JPG, PNG, or WebP. Maximum 5 MB and 2400 × 2400 px.</span>
                    <img id="footer-preview" class="mt-4 hidden max-h-48 w-full rounded-xl object-cover" alt="Footer image preview">
                    @error('footer_image')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
            </div>

            <label class="block">
                <span class="mb-2 block text-sm font-semibold text-slate-700">Message</span>
                <textarea name="message" rows="8" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20" placeholder="Write your promotional message here...">{{ old('message') }}</textarea>
                @error('message')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </label>

            <div class="grid gap-5 lg:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-sm font-semibold text-slate-700">Button text <span class="font-normal text-slate-500">(optional)</span></span>
                    <input name="button_text" value="{{ old('button_text') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20" placeholder="Shop now">
                    @error('button_text')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-semibold text-slate-700">Button URL <span class="font-normal text-slate-500">(required with button text)</span></span>
                    <input name="button_url" value="{{ old('button_url') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20" placeholder="https://example.com/sale">
                    @error('button_url')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
            </div>

            <div class="flex items-center justify-between gap-4 rounded-2xl border border-sky-100 bg-sky-50 p-4">
                <p class="text-sm text-sky-900">This will be queued in the background and delivered to all users with an email address.</p>
                <button class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Queue broadcast</button>
            </div>
        </form>
    </div>
</main>
<script>
    document.querySelectorAll('[data-image-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = document.getElementById(input.dataset.imageInput);
            const file = input.files?.[0];

            if (!file) {
                preview.removeAttribute('src');
                preview.classList.add('hidden');
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        });
    });
</script>
@endsection
