<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Email preferences - {{ config('app.name') }}</title><script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script></head>
<body class="grid min-h-screen place-items-center bg-slate-100 px-4 text-slate-900">
    <main class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-xl">
        <x-brand-logo class="mx-auto h-24 w-24 object-contain" />
        <h1 class="mt-5 text-2xl font-bold">Promotional emails stopped</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">You will no longer receive promotional broadcasts from Bluriz Commerce. Essential account, security, and order emails will continue.</p>
        <a href="{{ route('products.index') }}" class="mt-6 inline-flex rounded-xl bg-sky-600 px-5 py-3 font-semibold text-white">Continue shopping</a>
    </main>
</body>
</html>
