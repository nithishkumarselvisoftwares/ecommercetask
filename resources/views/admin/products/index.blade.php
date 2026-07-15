@extends('layouts.admin')

@section('content')
<main class="p-4 lg:p-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-sky-700">Catalog hierarchy</p>
            <h1 class="mt-1 text-3xl font-bold">Products</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="rounded-xl bg-sky-600 px-5 py-3 text-center font-semibold text-white">Add product</a>
    </div>

    <form class="mt-6 flex max-w-xl gap-2">
        <input name="search" value="{{ $search }}" placeholder="Search product name or SKU" class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-4 py-3">
        <button class="rounded-xl border border-slate-300 bg-white px-5 py-3 font-semibold">Search</button>
        @if($search !== '')
            <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-3 font-semibold">Clear</a>
        @endif
    </form>

    <div class="mt-8 space-y-8">
        @forelse($productGroups as $group)
            @php
                $mainCategory = $group['main'];
                $subcategories = $group['subcategories'];
                $productCount = $subcategories->sum(fn ($subcategory) => $subcategory->products->count());
                $mainAnchor = $mainCategory ? 'product-category-'.$mainCategory->id : 'product-category-'.Str::slug($group['root_slug']);
            @endphp
            <section id="{{ $mainAnchor }}" class="scroll-mt-24 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 bg-slate-900 px-5 py-4 text-white">
                    <div class="flex items-center gap-3">
                        @if($mainCategory?->public_image_url)
                            <img src="{{ $mainCategory->public_image_url }}" alt="" class="h-12 w-12 rounded-xl object-cover">
                        @endif
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-sky-300">Main category</p>
                            <h2 class="text-xl font-bold">{{ $mainCategory?->name ?? Str::headline($group['root_slug']) }}</h2>
                        </div>
                    </div>
                    <div class="flex gap-2 text-xs font-bold">
                        <span class="rounded-full bg-slate-800 px-3 py-1.5">{{ $subcategories->count() }} subcategories</span>
                        <span class="rounded-full bg-sky-600 px-3 py-1.5">{{ $productCount }} products</span>
                    </div>
                </div>

                <div class="space-y-5 bg-slate-50 p-4 sm:p-5">
                    @foreach($subcategories as $subcategory)
                        <article id="product-subcategory-{{ $subcategory->id }}" class="scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-sky-50 text-sm font-bold text-sky-700">{{ substr_count($subcategory->slug, '/') }}</span>
                                        <h3 class="font-bold text-slate-900">{{ $subcategory->name }}</h3>
                                    </div>
                                    <p class="mt-1 text-xs text-slate-500">{{ $subcategory->slug }}</p>
                                </div>
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $subcategory->products->isNotEmpty() ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $subcategory->products->count() }} products</span>
                            </div>

                            @if($subcategory->products->isNotEmpty())
                                <div class="overflow-x-auto">
                                    <table class="w-full min-w-[860px] text-left">
                                        <thead class="bg-slate-100 text-xs uppercase tracking-wider text-slate-500">
                                            <tr><th class="p-4">Product</th><th>SKU</th><th>Price</th><th>Stock</th><th>Status</th><th class="pr-4">Actions</th></tr>
                                        </thead>
                                        <tbody>
                                            @foreach($subcategory->products as $product)
                                                <tr class="border-t border-slate-200">
                                                    <td class="p-4">
                                                        <div class="flex items-center gap-3">
                                                            <div class="h-11 w-11 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                                                @if($product->images->first()?->image_url)
                                                                    <img src="{{ $product->images->first()->image_url }}" alt="" class="h-full w-full object-cover">
                                                                @endif
                                                            </div>
                                                            <span class="font-semibold text-slate-900">{{ $product->product_name }}</span>
                                                        </div>
                                                    </td>
                                                    <td class="text-sm text-slate-600">{{ $product->sku }}</td>
                                                    <td class="font-semibold">₹{{ number_format((float) $product->price, 2) }}</td>
                                                    <td><span class="rounded-full px-3 py-1 text-xs font-bold {{ $product->quantity > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $product->quantity }}</span></td>
                                                    <td><span class="rounded-full px-3 py-1 text-xs font-bold capitalize {{ $product->isActive() ? 'bg-sky-50 text-sky-700' : 'bg-slate-100 text-slate-600' }}">{{ $product->status }}</span></td>
                                                    <td class="pr-4">
                                                        <div class="flex gap-2">
                                                            <x-icon-action type="edit" color="sky" :href="route('admin.products.edit', $product)" label="Edit product" />
                                                            <x-icon-action type="delete" color="rose" :method="route('admin.products.destroy', $product)" label="Delete product" />
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="p-6 text-center text-sm text-slate-500">No products in this subcategory.</div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="font-semibold text-slate-700">No products found.</p>
                <p class="mt-2 text-sm text-slate-500">{{ $search !== '' ? 'Try a different product name or SKU.' : 'Create subcategories and add products to build the catalog.' }}</p>
            </div>
        @endforelse
    </div>
</main>
@endsection
