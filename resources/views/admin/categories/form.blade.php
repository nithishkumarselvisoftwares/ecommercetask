@extends('layouts.admin')

@section('content')
<main class="max-w-3xl p-4 lg:p-8">
    <p class="text-sm font-bold uppercase tracking-wider text-sky-700">Catalog hierarchy</p>
    <h1 class="mt-2 text-3xl font-bold">{{ $category->exists ? 'Edit category' : ($parentId ? 'Create subcategory' : 'Create category') }}</h1>

    <form method="POST" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="mt-6 space-y-5 rounded-3xl border bg-white p-6">
        @csrf
        @if($category->exists) @method('PUT') @endif

        <label class="block font-medium">
            Parent category
            <select name="parent_category_id" class="mt-2 w-full rounded-xl border px-4 py-3">
                <option value="">None (top-level category)</option>
                @foreach($parentCategories as $parentCategory)
                    <option value="{{ $parentCategory->id }}" @selected((string) old('parent_category_id', $parentId) === (string) $parentCategory->id)>
                        {{ str_repeat('— ', substr_count($parentCategory->slug, '/')) }}{{ $parentCategory->name }}
                    </option>
                @endforeach
            </select>
            @error('parent_category_id')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror
        </label>

        <label class="block font-medium">Name<input name="name" value="{{ old('name', $category->name) }}" required class="mt-2 w-full rounded-xl border px-4 py-3">@error('name')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
        <label class="block font-medium">Slug segment (optional)<input name="slug" value="{{ old('slug', $category->exists ? Str::afterLast($category->slug, '/') : '') }}" class="mt-2 w-full rounded-xl border px-4 py-3" placeholder="Generated from the name">@error('slug')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
        <label class="block font-medium">Image<input name="image" type="file" accept="image/*" {{ $category->exists ? '' : 'required' }} class="mt-2 block w-full">@error('image')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>
        <label class="block font-medium">Status<select name="status" class="mt-2 w-full rounded-xl border px-4 py-3"><option value="active" @selected(old('status', $category->status) === 'active')>Active</option><option value="inactive" @selected(old('status', $category->status) === 'inactive')>Inactive</option></select>@error('status')<span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>@enderror</label>

        <div class="flex flex-wrap gap-3">
            <button class="rounded-xl bg-sky-600 px-6 py-3 font-semibold text-white">Save category</button>
            <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-slate-300 px-6 py-3 font-semibold text-slate-700">Cancel</a>
        </div>
    </form>
</main>
@endsection
