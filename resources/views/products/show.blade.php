@extends('layouts.master')

@section('content')
@php
    $shareUrl = route('products.show', $product);
    $galleryImages = $product->images->filter(fn ($image) => filled($image->image_url))->values();
@endphp
<link rel="canonical" href="{{ $shareUrl }}">
<meta property="og:title" content="{{ $product->product_name }}">
<meta property="og:description" content="{{ Str::limit($product->description, 160) }}">
<meta property="og:image" content="{{ $product->images->first()?->image_url }}">
<meta property="og:url" content="{{ $shareUrl }}"><meta property="og:type" content="product">
<main class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:px-8">
    <section aria-label="Product image gallery">
        @if($galleryImages->isNotEmpty())
            <div id="productGallery" class="relative" tabindex="0" aria-roledescription="carousel" aria-label="{{ $product->product_name }} images">
                <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-sm">
                    <div id="productGalleryTrack" class="flex touch-pan-y transition-transform duration-500 ease-out">
                        @foreach($galleryImages as $image)
                            <figure class="w-full shrink-0" data-gallery-slide aria-label="Image {{ $loop->iteration }} of {{ $galleryImages->count() }}" @if(!$loop->first) aria-hidden="true" @endif>
                                <img src="{{ $image->image_url }}" alt="{{ $product->product_name }} - view {{ $loop->iteration }}" class="aspect-square w-full select-none object-contain" draggable="false" @if(!$loop->first) loading="lazy" @endif>
                            </figure>
                        @endforeach
                    </div>

                    @if($galleryImages->count() > 1)
                        <button type="button" data-gallery-previous class="absolute left-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-slate-900 shadow-lg ring-1 ring-slate-200 backdrop-blur transition hover:scale-105 hover:bg-white focus:outline-none focus:ring-4 focus:ring-sky-200" aria-label="Previous product image">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button" data-gallery-next class="absolute right-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-slate-900 shadow-lg ring-1 ring-slate-200 backdrop-blur transition hover:scale-105 hover:bg-white focus:outline-none focus:ring-4 focus:ring-sky-200" aria-label="Next product image">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                        </button>
                        <span id="productGalleryCounter" class="absolute bottom-3 right-3 rounded-full bg-slate-950/80 px-3 py-1.5 text-xs font-bold text-white backdrop-blur" aria-live="polite">1 / {{ $galleryImages->count() }}</span>
                    @endif
                </div>

                @if($galleryImages->count() > 1)
                    <div class="mt-4 flex gap-3 overflow-x-auto pb-2" aria-label="Choose a product image">
                        @foreach($galleryImages as $image)
                            <button type="button" data-gallery-thumbnail="{{ $loop->index }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl bg-slate-100 ring-2 ring-offset-2 transition {{ $loop->first ? 'ring-sky-500' : 'ring-transparent hover:ring-slate-300' }}" aria-label="Show image {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}">
                                <img src="{{ $image->image_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="grid aspect-square place-items-center rounded-3xl bg-slate-100 text-slate-400">No image available</div>
        @endif
    </section>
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
<script>
    $(function () {
        const url = $('#copyProductLink').data('url');
        $('#copyProductLink').on('click', function () {
            navigator.clipboard.writeText(url).then(() => $('#copyStatus').text('Link copied.'));
        });
        $('#shareProduct').on('click', function () {
            if (navigator.share) {
                navigator.share({ title: @json($product->product_name), url });
            } else {
                $('#copyProductLink').trigger('click');
            }
        });

        const gallery = document.getElementById('productGallery');
        if (!gallery) return;

        const track = document.getElementById('productGalleryTrack');
        const slides = [...gallery.querySelectorAll('[data-gallery-slide]')];
        const thumbnails = [...gallery.querySelectorAll('[data-gallery-thumbnail]')];
        const counter = document.getElementById('productGalleryCounter');
        let activeIndex = 0;
        let pointerStart = null;

        const showImage = index => {
            activeIndex = (index + slides.length) % slides.length;
            track.style.transform = `translateX(-${activeIndex * 100}%)`;
            slides.forEach((slide, slideIndex) => slide.setAttribute('aria-hidden', String(slideIndex !== activeIndex)));
            thumbnails.forEach((thumbnail, thumbnailIndex) => {
                const active = thumbnailIndex === activeIndex;
                thumbnail.setAttribute('aria-current', String(active));
                thumbnail.classList.toggle('ring-sky-500', active);
                thumbnail.classList.toggle('ring-transparent', !active);
            });
            thumbnails[activeIndex]?.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
            if (counter) counter.textContent = `${activeIndex + 1} / ${slides.length}`;
        };

        gallery.querySelector('[data-gallery-previous]')?.addEventListener('click', () => showImage(activeIndex - 1));
        gallery.querySelector('[data-gallery-next]')?.addEventListener('click', () => showImage(activeIndex + 1));
        thumbnails.forEach(thumbnail => thumbnail.addEventListener('click', () => showImage(Number(thumbnail.dataset.galleryThumbnail))));
        gallery.addEventListener('keydown', event => {
            if (event.key === 'ArrowLeft') showImage(activeIndex - 1);
            if (event.key === 'ArrowRight') showImage(activeIndex + 1);
        });
        track.addEventListener('pointerdown', event => {
            pointerStart = event.clientX;
            track.setPointerCapture?.(event.pointerId);
        });
        track.addEventListener('pointerup', event => {
            if (pointerStart === null) return;
            const distance = event.clientX - pointerStart;
            pointerStart = null;
            if (Math.abs(distance) < 45) return;
            showImage(activeIndex + (distance < 0 ? 1 : -1));
        });
        track.addEventListener('pointercancel', () => pointerStart = null);
    });
</script>
@endsection
