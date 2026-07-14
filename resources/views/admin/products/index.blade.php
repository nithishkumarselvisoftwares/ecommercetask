@extends('layouts.admin')
@section('content')
<main class="p-4 lg:p-8">
    <div class="flex justify-between">
        <h1 class="text-3xl font-bold">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="rounded-xl bg-sky-600 px-5 py-3 font-semibold text-white">Add product</a>
    </div>
    <form class="mt-6"><input name="search" value="{{ request('search') }}" placeholder="Search name or SKU" class="rounded-xl border px-4 py-2"><button class="ml-2 rounded-xl border px-4 py-2">Search</button></form>
    <div class="mt-6 overflow-x-auto rounded-2xl border bg-white">
        <table class="w-full text-left">
            <thead class="bg-slate-100"><tr><th class="p-4">Product</th><th>SKU</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($products as $product)
                    <tr class="border-t">
                        <td class="p-4 font-semibold">{{ $product->product_name }}</td>
                        <td>{{ $product->sku }}</td>
                        <td>{{ $product->category?->name }}</td>
                        <td>₹{{ number_format((float)$product->price,2) }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>{{ $product->status }}</td>
                        <td>
                            <div class="flex gap-2">
                                <x-icon-action type="edit" color="sky" :href="route('admin.products.edit',$product)" label="Edit product" />
                                <x-icon-action type="delete" color="rose" :method="route('admin.products.destroy',$product)" label="Delete product" />
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
</main>
@endsection
