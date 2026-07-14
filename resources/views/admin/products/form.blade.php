@extends('layouts.admin')

@section('content')
<main class="max-w-4xl p-4 lg:p-8">
    <h1 class="text-3xl font-bold">{{ $product->exists ? 'Edit' : 'Create' }} product</h1>

    @if($categories->isEmpty())
        <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-amber-900">
            <p class="font-semibold">Create a subcategory before adding products.</p>
            <a href="{{ route('admin.categories.create') }}" class="mt-2 inline-block font-bold text-sky-700">Open categories</a>
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="mt-6 grid gap-5 rounded-3xl border bg-white p-6 md:grid-cols-2">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <label>
            Subcategory
            <select name="category_id" required @disabled($categories->isEmpty()) class="mt-2 w-full rounded-xl border px-4 py-3">
                <option value="">Select a subcategory</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                        {{ str_repeat('- ', max(0, substr_count($category->slug, '/') - 1)) }}{{ $category->name }} ({{ $category->slug }})
                    </option>
                @endforeach
            </select>
            @error('category_id')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror
        </label>

        <label>Product name<input name="product_name" value="{{ old('product_name', $product->product_name) }}" required class="mt-2 w-full rounded-xl border px-4 py-3">@error('product_name')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
        <label>SKU<input name="sku" value="{{ old('sku', $product->sku) }}" required class="mt-2 w-full rounded-xl border px-4 py-3 uppercase">@error('sku')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
        <label>Slug (optional)<input name="slug" value="{{ old('slug', $product->slug) }}" class="mt-2 w-full rounded-xl border px-4 py-3">@error('slug')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
        <label>Price<input name="price" type="number" step="0.01" min="0.01" value="{{ old('price', $product->price) }}" required class="mt-2 w-full rounded-xl border px-4 py-3">@error('price')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
        <label>Quantity<input name="quantity" type="number" min="0" value="{{ old('quantity', $product->quantity ?? 0) }}" required class="mt-2 w-full rounded-xl border px-4 py-3">@error('quantity')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
        <label class="md:col-span-2">Description<textarea name="description" rows="5" required class="mt-2 w-full rounded-xl border px-4 py-3">{{ old('description', $product->description) }}</textarea>@error('description')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
        <label>Images<input name="images[]" type="file" multiple accept="image/*" {{ $product->exists ? '' : 'required' }} class="mt-2 block">@error('images')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
        <label>Status<select name="status" class="mt-2 w-full rounded-xl border px-4 py-3"><option value="active" @selected(old('status', $product->status) === 'active')>Active</option><option value="inactive" @selected(old('status', $product->status) === 'inactive')>Inactive</option></select></label>

        @if($product->exists && $product->images->isNotEmpty())
            <div class="md:col-span-2 flex flex-wrap gap-3">
                @foreach($product->images as $image)
                    <label class="text-sm"><input type="checkbox" name="remove_images[]" value="{{ $image->id }}"> Remove image {{ $loop->iteration }}</label>
                @endforeach
            </div>
        @endif

        <div class="md:col-span-2">
            <button @disabled($categories->isEmpty()) class="rounded-xl bg-sky-600 px-6 py-3 font-semibold text-white disabled:cursor-not-allowed disabled:opacity-50">Save product</button>
        </div>
    </form>
</main>
@endsection
