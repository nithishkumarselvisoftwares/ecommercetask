@extends('layouts.master')

@section('content')
@php($shareUrl = route('products.show', $product))
<link rel="canonical" href="{{ $shareUrl }}">
<meta property="og:title" content="{{ $product->product_name }}">
<meta property="og:description" content="{{ Str::limit($product->description, 160) }}">
<meta property="og:image" content="{{ $product->images->first()?->image_url }}">
<meta property="og:url" content="{{ $shareUrl }}"><meta property="og:type" content="product">
<main class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:px-8">
    <div class="overflow-hidden rounded-3xl bg-slate-100">@if($product->images->first()?->image_url)<img src="{{ $product->images->first()->image_url }}" alt="{{ $product->product_name }}" class="aspect-square h-full w-full object-cover">@else<div class="grid aspect-square place-items-center text-slate-400">No image available</div>@endif</div>
    <section><p class="text-sm font-bold uppercase tracking-wider text-sky-700">{{ $product->category?->name }}</p><h1 class="mt-3 text-4xl font-bold">{{ $product->product_name }}</h1><p class="mt-3 text-sm text-slate-500">SKU: {{ $product->sku }}</p><p class="mt-6 text-4xl font-bold">₹{{ number_format((float)$product->price, 2) }}</p><p class="mt-6 leading-8 text-slate-600">{{ $product->description }}</p><p class="mt-5 font-semibold {{ $product->isInStock() ? 'text-emerald-700' : 'text-rose-700' }}">{{$product->isInStock() ? $product->quantity.' in stock' : 'Out of stock' }}</p>
        @auth
            <form method="POST" action="{{ route('cart.store') }}" class="mt-7 flex flex-wrap items-stretch gap-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <label class="sr-only" for="product-quantity">Quantity</label>
                <input id="product-quantity" name="quantity" type="number" min="1" max="{{ $product->quantity }}" value="1" class="w-24 rounded-xl border border-slate-300 px-3">
                <button @disabled(!$product->isInStock()) class="rounded-xl bg-sky-600 px-6 py-3 font-semibold text-white transition hover:bg-sky-700 disabled:cursor-not-allowed disabled:opacity-50">
                    Add to cart
                </button>
                <button @disabled(!$product->isInStock()) class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-700 disabled:cursor-not-allowed disabled:opacity-50">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.2 10.1a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 1.9-1.4L21 7H6.1M10 20a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm9 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z" />
                        <path stroke-linecap="round" d="M12 10h4m-2-2v4" />
                    </svg>
                    Buy now
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="mt-7 inline-block rounded-xl bg-sky-600 px-6 py-3 font-semibold text-white">Login to add to cart</a>
        @endauth
        <div class="mt-6 flex gap-3"><button id="shareProduct" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold">Share</button><button id="copyProductLink" data-url="{{ $shareUrl }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold">Copy link</button></div><p id="copyStatus" class="mt-2 text-sm text-emerald-700"></p>
    </section>
</main>
<script>$(function(){const url=$('#copyProductLink').data('url');$('#copyProductLink').on('click',function(){navigator.clipboard.writeText(url).then(()=>$('#copyStatus').text('Link copied.'));});$('#shareProduct').on('click',function(){if(navigator.share){navigator.share({title:@json($product->product_name),url:url});}else{$('#copyProductLink').trigger('click');}});});</script>
@endsection
