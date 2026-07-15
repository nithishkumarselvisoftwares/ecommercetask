@extends('layouts.admin')

@section('content')
@php
    $isEditing = $product->exists;
    $fieldClass = 'mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-100';
@endphp

<main class="mx-auto max-w-7xl p-4 pb-12 lg:p-8">
    <div class="overflow-hidden rounded-[2rem] bg-slate-950 text-white shadow-xl shadow-slate-200">
        <div class="relative px-6 py-8 sm:px-9">
            <div class="absolute inset-0 opacity-40" style="background: radial-gradient(circle at 85% 10%, #0ea5e9 0, transparent 30%), radial-gradient(circle at 65% 100%, #14b8a6 0, transparent 34%);"></div>
            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-300 hover:text-white">
                        <span aria-hidden="true">&larr;</span> Product catalogue
                    </a>
                    <p class="mt-5 text-xs font-bold uppercase tracking-[0.28em] text-slate-400">Catalogue studio</p>
                    <h1 class="mt-2 text-3xl font-black tracking-tight sm:text-4xl">{{ $isEditing ? 'Refine product' : 'Create a new product' }}</h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-300">Build a polished listing with clear inventory, rich product media, and an optional private document.</p>
                </div>
                <div class="flex gap-2 text-xs font-bold uppercase tracking-wider">
                    <span class="rounded-full border border-white/15 bg-white/10 px-3 py-2">Up to 8 images</span>
                    <span class="rounded-full border border-white/15 bg-white/10 px-3 py-2">10 MB document</span>
                </div>
            </div>
        </div>
    </div>

    @if($categories->isEmpty())
        <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-amber-950 sm:flex-row sm:items-center sm:justify-between">
            <div><p class="font-bold">A subcategory is required first.</p><p class="mt-1 text-sm text-amber-800">Products must belong to a subcategory in your catalogue hierarchy.</p></div>
            <a href="{{ route('admin.categories.create') }}" class="rounded-xl bg-amber-900 px-4 py-2.5 text-center text-sm font-bold text-white">Create subcategory</a>
        </div>
    @endif

    <form id="productForm" method="POST" enctype="multipart/form-data" action="{{ $isEditing ? route('admin.products.update', $product) : route('admin.products.store') }}" class="mt-6 grid items-start gap-6 xl:grid-cols-[minmax(0,1.55fr)_minmax(330px,.75fr)]">
        @csrf
        @if($isEditing) @method('PUT') @endif

        <div class="space-y-6">
            <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="flex items-start gap-4">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-sky-100 font-black text-sky-700">01</span>
                    <div><h2 class="text-xl font-black">Product identity</h2><p class="mt-1 text-sm text-slate-500">The essential information customers use to recognise this item.</p></div>
                </div>

                <div class="mt-7 grid gap-5 md:grid-cols-2">
                    <label class="block text-sm font-bold text-slate-700 md:col-span-2">
                        Subcategory <span class="text-rose-500">*</span>
                        <select name="category_id" required @disabled($categories->isEmpty()) class="{{ $fieldClass }} disabled:cursor-not-allowed disabled:bg-slate-100">
                            <option value="">Select a subcategory</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ str_repeat('- ', max(0, substr_count($category->slug, '/') - 1)) }}{{ $category->name }} ({{ $category->slug }})</option>
                            @endforeach
                        </select>
                        @error('category_id')<span class="mt-1.5 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror
                    </label>

                    <label class="block text-sm font-bold text-slate-700">
                        Product name <span class="text-rose-500">*</span>
                        <input name="product_name" value="{{ old('product_name', $product->product_name) }}" maxlength="100" required placeholder="e.g. Minister White Shirt" class="{{ $fieldClass }}">
                        @error('product_name')<span class="mt-1.5 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror
                    </label>

                    <label class="block text-sm font-bold text-slate-700">
                        SKU <span class="text-rose-500">*</span>
                        <input name="sku" value="{{ old('sku', $product->sku) }}" maxlength="100" required placeholder="e.g. SHIRT-WHT-001" class="{{ $fieldClass }} uppercase">
                        @error('sku')<span class="mt-1.5 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror
                    </label>

                    <label class="block text-sm font-bold text-slate-700 md:col-span-2">
                        Slug <span class="font-normal text-slate-400">(optional)</span>
                        <input name="slug" value="{{ old('slug', $product->slug) }}" maxlength="100" placeholder="Generated automatically when left empty" class="{{ $fieldClass }}">
                        @error('slug')<span class="mt-1.5 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror
                    </label>

                    <label class="block text-sm font-bold text-slate-700 md:col-span-2">
                        Description <span class="text-rose-500">*</span>
                        <textarea id="productDescription" name="description" rows="7" maxlength="5000" required placeholder="Describe the material, fit, features, and care instructions..." class="{{ $fieldClass }} resize-y leading-6">{{ old('description', $product->description) }}</textarea>
                        <span class="mt-2 flex items-center justify-between gap-3 text-xs text-slate-400"><span>Help customers understand what makes this product useful.</span><span id="descriptionCount" class="shrink-0 tabular-nums">0 / 5000</span></span>
                        @error('description')<span class="mt-1.5 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror
                    </label>
                </div>
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="flex items-start gap-4">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-teal-100 font-black text-teal-700">02</span>
                    <div><h2 class="text-xl font-black">Product gallery</h2><p class="mt-1 text-sm text-slate-500">Use sharp, well-lit JPG, PNG, or WebP images. Maximum 4 MB each.</p></div>
                </div>

                <label id="imageDropzone" class="group relative mt-7 flex min-h-52 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-6 py-10 text-center transition hover:border-sky-400 hover:bg-sky-50/60">
                    <input id="productImages" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp" {{ $isEditing ? '' : 'required' }} class="sr-only">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-white text-sky-600 shadow-sm ring-1 ring-slate-200 transition group-hover:-translate-y-1">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V19a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-2.5M8 8l4-4 4 4m-4-4v12"/></svg>
                    </span>
                    <strong class="mt-4 text-base text-slate-900">Drop product images here</strong>
                    <span class="mt-1 text-sm text-slate-500">or click to browse from your device</span>
                    <span class="mt-4 rounded-full bg-white px-3 py-1 text-xs font-bold text-slate-500 ring-1 ring-slate-200">1-8 images</span>
                </label>
                @error('images')<span class="mt-2 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror
                @error('images.*')<span class="mt-2 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror

                <div id="newImagePreviews" class="mt-4 hidden grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4"></div>

                @if($isEditing && $product->images->isNotEmpty())
                    <div class="mt-6 border-t border-slate-100 pt-6">
                        <p class="text-sm font-bold text-slate-700">Current gallery</p>
                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                            @foreach($product->images as $image)
                                <label class="group relative aspect-square cursor-pointer overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200">
                                    @if($image->image_url)<img src="{{ $image->image_url }}" alt="Product image {{ $loop->iteration }}" class="h-full w-full object-cover">@endif
                                    <span class="absolute inset-x-2 bottom-2 flex items-center gap-2 rounded-xl bg-slate-950/80 px-2.5 py-2 text-xs font-bold text-white backdrop-blur-sm">
                                        <input type="checkbox" name="remove_images[]" value="{{ $image->id }}" class="h-4 w-4 rounded border-white/50 text-rose-600 focus:ring-rose-500"> Remove
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>
        </div>

        <aside class="space-y-6 xl:sticky xl:top-24">
            <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between"><div><h2 class="text-lg font-black">Inventory & pricing</h2><p class="mt-1 text-xs text-slate-500">Control availability and selling price.</p></div><span class="h-2.5 w-2.5 rounded-full bg-emerald-500 ring-4 ring-emerald-100"></span></div>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                    <label class="block text-sm font-bold text-slate-700">Price <span class="text-rose-500">*</span><div class="relative"><span class="pointer-events-none absolute left-4 top-1/2 mt-1 -translate-y-1/2 font-bold text-slate-400">&#8377;</span><input name="price" type="number" step="0.01" min="0.01" value="{{ old('price', $product->price) }}" required placeholder="0.00" class="{{ $fieldClass }} pl-9"></div>@error('price')<span class="mt-1.5 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror</label>
                    <label class="block text-sm font-bold text-slate-700">Stock quantity <span class="text-rose-500">*</span><input name="quantity" type="number" min="0" value="{{ old('quantity', $product->quantity ?? 0) }}" required class="{{ $fieldClass }}">@error('quantity')<span class="mt-1.5 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror</label>
                    <label class="block text-sm font-bold text-slate-700 sm:col-span-2 xl:col-span-1">Visibility<select name="status" class="{{ $fieldClass }}"><option value="active" @selected(old('status', $product->status ?: 'active') === 'active')>Active - visible to customers</option><option value="inactive" @selected(old('status', $product->status) === 'inactive')>Inactive - hidden from store</option></select>@error('status')<span class="mt-1.5 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror</label>
                </div>
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4"><div><h2 class="text-lg font-black">Product attachment</h2><p class="mt-1 text-xs leading-5 text-slate-500">Optional manual, size chart, catalogue, or specification file.</p></div><span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider text-slate-500">Optional</span></div>

                @if($isEditing && $product->attachment_path)
                    <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                        <div class="flex items-center gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white text-emerald-700 shadow-sm"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></span><div class="min-w-0"><p class="truncate text-sm font-bold text-emerald-950">{{ $product->attachment_name }}</p><a href="{{ route('admin.products.attachment.download', $product) }}" class="text-xs font-bold text-emerald-700 hover:underline">Download current file</a></div></div>
                        <label class="mt-3 flex cursor-pointer items-center gap-2 text-xs font-semibold text-rose-700"><input type="checkbox" name="remove_attachment" value="1" class="h-4 w-4 rounded border-rose-300 text-rose-600 focus:ring-rose-500"> Remove current attachment</label>
                    </div>
                @endif

                <label id="attachmentDropzone" class="group mt-4 flex min-h-36 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-center transition hover:border-teal-400 hover:bg-teal-50/50">
                    <input id="productAttachment" name="attachment" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip" class="sr-only">
                    <svg class="h-7 w-7 text-teal-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.2 7.4 8.8 13.8a2.1 2.1 0 1 0 3 3l7.1-7.1a4 4 0 0 0-5.7-5.7L5.4 11.8a6 6 0 1 0 8.5 8.5l6.3-6.3"/></svg>
                    <strong class="mt-2 text-sm">Drop one file here</strong><span class="mt-1 text-xs text-slate-500">PDF, Word, Excel, CSV, TXT or ZIP</span><span class="mt-2 text-[11px] font-bold text-slate-400">MAX 10 MB</span>
                </label>
                <div id="attachmentPreview" class="mt-3 hidden items-center gap-3 rounded-2xl bg-slate-950 p-3 text-white"><span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white/10 text-xs font-black">DOC</span><div class="min-w-0 flex-1"><p id="attachmentName" class="truncate text-xs font-bold"></p><p id="attachmentSize" class="mt-0.5 text-[11px] text-slate-400"></p></div><button id="removeAttachment" type="button" class="grid h-8 w-8 place-items-center rounded-lg text-slate-300 hover:bg-white/10 hover:text-white" aria-label="Remove selected attachment">&times;</button></div>
                @error('attachment')<span class="mt-2 block text-xs font-semibold text-rose-600">{{ $message }}</span>@enderror
            </section>

            <div class="rounded-3xl bg-sky-50 p-5 ring-1 ring-sky-100">
                <p class="text-sm font-black text-sky-950">Ready to publish?</p><p class="mt-1 text-xs leading-5 text-sky-800">Review pricing, stock, and images before saving. Active new products notify subscribed customers.</p>
                <button id="saveProduct" @disabled($categories->isEmpty()) class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-3.5 text-sm font-black text-white shadow-lg shadow-sky-200 transition hover:bg-sky-700 disabled:cursor-not-allowed disabled:opacity-50">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12l4 4L19 6"/></svg>
                    {{ $isEditing ? 'Update product' : 'Create product' }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="mt-2 block rounded-xl px-5 py-3 text-center text-sm font-bold text-slate-500 hover:bg-white hover:text-slate-900">Cancel</a>
            </div>
        </aside>
    </form>
</main>

<script>
    (() => {
        const imageInput = document.getElementById('productImages');
        const imageDropzone = document.getElementById('imageDropzone');
        const imagePreviews = document.getElementById('newImagePreviews');
        const attachmentInput = document.getElementById('productAttachment');
        const attachmentDropzone = document.getElementById('attachmentDropzone');
        const attachmentPreview = document.getElementById('attachmentPreview');
        const description = document.getElementById('productDescription');
        const descriptionCount = document.getElementById('descriptionCount');
        let previewUrls = [];

        const setDragState = (element, active) => {
            element.classList.toggle('border-sky-500', active);
            element.classList.toggle('bg-sky-50', active);
        };

        const bindDropzone = (element, input, multiple) => {
            ['dragenter', 'dragover'].forEach(eventName => element.addEventListener(eventName, event => {
                event.preventDefault();
                setDragState(element, true);
            }));
            ['dragleave', 'drop'].forEach(eventName => element.addEventListener(eventName, event => {
                event.preventDefault();
                setDragState(element, false);
            }));
            element.addEventListener('drop', event => {
                const transfer = new DataTransfer();
                const files = multiple ? [...input.files, ...event.dataTransfer.files].slice(0, 8) : [...event.dataTransfer.files].slice(0, 1);
                files.forEach(file => transfer.items.add(file));
                input.files = transfer.files;
                input.dispatchEvent(new Event('change'));
            });
        };

        const renderImages = () => {
            previewUrls.forEach(url => URL.revokeObjectURL(url));
            previewUrls = [];
            imagePreviews.replaceChildren();
            imagePreviews.classList.toggle('hidden', imageInput.files.length === 0);
            imagePreviews.classList.toggle('grid', imageInput.files.length > 0);

            [...imageInput.files].forEach((file, index) => {
                const url = URL.createObjectURL(file);
                previewUrls.push(url);
                const card = document.createElement('div');
                card.className = 'group relative aspect-square overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200';
                const image = document.createElement('img');
                image.src = url;
                image.alt = file.name;
                image.className = 'h-full w-full object-cover';
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'absolute right-2 top-2 grid h-8 w-8 place-items-center rounded-full bg-slate-950/80 font-bold text-white backdrop-blur hover:bg-rose-600';
                button.setAttribute('aria-label', `Remove ${file.name}`);
                button.textContent = '\u00d7';
                button.addEventListener('click', () => {
                    const transfer = new DataTransfer();
                    [...imageInput.files].forEach((selectedFile, selectedIndex) => {
                        if (selectedIndex !== index) transfer.items.add(selectedFile);
                    });
                    imageInput.files = transfer.files;
                    renderImages();
                });
                card.append(image, button);
                imagePreviews.append(card);
            });
        };

        const renderAttachment = () => {
            const file = attachmentInput.files[0];
            attachmentPreview.classList.toggle('hidden', !file);
            attachmentPreview.classList.toggle('flex', Boolean(file));
            if (!file) return;
            document.getElementById('attachmentName').textContent = file.name;
            document.getElementById('attachmentSize').textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB selected`;
        };

        imageInput.addEventListener('change', renderImages);
        attachmentInput.addEventListener('change', renderAttachment);
        document.getElementById('removeAttachment').addEventListener('click', () => {
            attachmentInput.value = '';
            renderAttachment();
        });
        description.addEventListener('input', () => descriptionCount.textContent = `${description.value.length} / 5000`);
        description.dispatchEvent(new Event('input'));
        bindDropzone(imageDropzone, imageInput, true);
        bindDropzone(attachmentDropzone, attachmentInput, false);

        document.getElementById('productForm').addEventListener('submit', () => {
            const button = document.getElementById('saveProduct');
            button.disabled = true;
            button.lastChild.textContent = ' Saving...';
        });
    })();
</script>
@endsection
