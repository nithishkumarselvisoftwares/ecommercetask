@extends('layouts.master')

@section('content')
<main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div><p class="text-sm font-bold uppercase tracking-[0.2em] text-sky-700">Store</p><h1 class="mt-2 text-4xl font-bold">Browse products</h1></div>
    <form method="GET" action="{{ route('products.index') }}" class="mt-8 grid gap-4 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:grid-cols-6">
        <input name="search" value="{{ request('search') }}" placeholder="Search name, SKU, description..." class="rounded-xl border border-slate-300 px-4 py-3 md:col-span-2">
        <select name="category" class="rounded-xl border border-slate-300 px-3"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>@endforeach</select>
        <input name="min_price" type="number" min="0" step="0.01" value="{{ request('min_price') }}" placeholder="Min price" class="rounded-xl border border-slate-300 px-3">
        <input name="max_price" type="number" min="0" step="0.01" value="{{ request('max_price') }}" placeholder="Max price" class="rounded-xl border border-slate-300 px-3">
        <select name="sort" class="rounded-xl border border-slate-300 px-3"><option value="newest">Newest</option><option value="oldest" @selected(request('sort')==='oldest')>Oldest</option><option value="price_asc" @selected(request('sort')==='price_asc')>Price low-high</option><option value="price_desc" @selected(request('sort')==='price_desc')>Price high-low</option><option value="name_asc" @selected(request('sort')==='name_asc')>Name A-Z</option><option value="name_desc" @selected(request('sort')==='name_desc')>Name Z-A</option></select>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))> In stock only</label>
        <div class="flex gap-2 md:col-span-5"><button class="rounded-xl bg-sky-600 px-5 py-2 font-semibold text-white">Apply filters</button><a href="{{ route('products.index') }}" class="rounded-xl border border-slate-300 px-5 py-2 font-semibold">Clear</a></div>
    </form>
    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($products as $product)
            <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm"><a href="{{ route('products.show', $product) }}"><div class="aspect-[4/3] bg-slate-100">@if($product->images->first()?->image_url)<img src="{{ $product->images->first()->image_url }}" alt="{{ $product->product_name }}" class="h-full w-full object-cover">@endif</div><div class="p-6"><p class="text-xs font-bold uppercase text-sky-700">{{ $product->category?->name }}</p><h2 class="mt-2 text-xl font-bold">{{ $product->product_name }}</h2><p class="mt-1 text-xs text-slate-500">SKU: {{ $product->sku }}</p><p class="mt-4 text-2xl font-bold">₹{{ number_format((float)$product->price, 2) }}</p></div></a></article>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500 sm:col-span-2 lg:col-span-3">No products match your filters.</div>
        @endforelse
    </div>
    <div class="mt-8">{{ $products->links() }}</div>
</main>
@endsection
