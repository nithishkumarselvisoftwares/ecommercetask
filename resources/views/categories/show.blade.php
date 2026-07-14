@extends('layouts.master')

@section('content')
<main>
    <section class="border-b border-slate-200 bg-white py-7">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-sky-700">Home</a>
                <span class="mx-2">/</span>
                <span class="font-semibold text-slate-800">{{ $category->name }}</span>
            </nav>
            <div class="mt-4 flex items-center gap-4">
                @if($category->public_image_url)
                    <img src="{{ $category->public_image_url }}" alt="" class="h-20 w-20 rounded-2xl object-cover shadow-sm">
                @endif
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-sky-700">Category</p>
                    <h1 class="mt-1 text-3xl font-bold text-slate-900 sm:text-4xl">{{ $category->name }}</h1>
                </div>
            </div>

            @if($subcategories->isNotEmpty())
                <div class="mt-7 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-3 [scrollbar-width:thin] [scrollbar-color:#38bdf8_#e2e8f0]" aria-label="Subcategories">
                    @foreach($subcategories as $subcategory)
                        <a href="{{ route('categories.show', $subcategory) }}" class="group w-32 shrink-0 snap-start sm:w-40">
                            <span class="block aspect-[4/3] overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                                @if($subcategory->public_image_url)
                                    <img src="{{ $subcategory->public_image_url }}" alt="{{ $subcategory->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <span class="grid h-full place-items-center text-slate-400"><svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h6l2 2h8v10H4V7Z" /></svg></span>
                                @endif
                            </span>
                            <span class="mt-2 block truncate text-center text-sm font-bold text-slate-800 group-hover:text-sky-700">{{ $subcategory->name }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="mt-6 text-sm text-slate-500">This category has no further subcategories.</p>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div><p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Catalog</p><h2 class="mt-2 text-3xl font-bold">Products in {{ $category->name }}</h2></div>
            <span class="text-sm text-slate-500">{{ $products->total() }} products</span>
        </div>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($products as $product)
                <a href="{{ route('products.show', $product) }}" class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                    <div class="aspect-[4/3] overflow-hidden bg-slate-100">@if($product->images->first()?->image_url)<img src="{{ $product->images->first()->image_url }}" alt="{{ $product->product_name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">@endif</div>
                    <div class="p-5"><p class="text-xs font-bold uppercase tracking-wider text-sky-700">{{ $product->category?->name }}</p><h3 class="mt-2 text-xl font-bold">{{ $product->product_name }}</h3><p class="mt-4 text-2xl font-bold">₹{{ number_format((float) $product->price, 2) }}</p></div>
                </a>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500 sm:col-span-2 lg:col-span-3">No active products are available in this category yet.</div>
            @endforelse
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    </section>
</main>
@endsection
