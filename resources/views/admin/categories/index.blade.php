@extends('layouts.admin')

@section('content')
<main class="p-4 lg:p-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div><p class="text-sm font-bold uppercase tracking-wider text-sky-700">Catalog hierarchy</p><h1 class="mt-1 text-3xl font-bold">Categories</h1></div>
        <a href="{{ route('admin.categories.create') }}" class="rounded-xl bg-sky-600 px-5 py-3 text-center font-semibold text-white">Add main category</a>
    </div>

    @if($errors->has('category'))
        <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">{{ $errors->first('category') }}</div>
    @endif

    <form class="mt-6 flex max-w-xl gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Search category name or path" class="min-w-0 flex-1 rounded-xl border px-4 py-3">
        <button class="rounded-xl border border-slate-300 bg-white px-5 py-3 font-semibold">Search</button>
        @if(request()->filled('search'))<a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-3 font-semibold">Clear</a>@endif
    </form>

    <div id="categoryOrderStatus" class="mt-4 hidden rounded-xl border px-4 py-3 text-sm font-semibold" role="status" aria-live="polite"></div>

    <div id="categoryGroupsContainer" class="mt-8 space-y-8">
        @forelse($categoryGroups as $rootSlug => $categories)
            @php($mainCategory = $categories->firstWhere('slug', $rootSlug))
            <section data-category-id="{{ $mainCategory?->id }}" class="category-group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition">
                <div class="flex flex-wrap items-center justify-between gap-4 bg-slate-900 px-5 py-4 text-white">
                    <div class="flex items-center gap-3">
                        @if($mainCategory)<button type="button" class="category-group-handle cursor-grab rounded-lg p-2 text-slate-300 hover:bg-slate-800 hover:text-white active:cursor-grabbing" aria-label="Drag {{ $mainCategory->name }} section" title="Drag main category"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="8" cy="7" r="1.5"/><circle cx="16" cy="7" r="1.5"/><circle cx="8" cy="12" r="1.5"/><circle cx="16" cy="12" r="1.5"/><circle cx="8" cy="17" r="1.5"/><circle cx="16" cy="17" r="1.5"/></svg></button>@endif
                        @if($mainCategory?->public_image_url)<img src="{{ $mainCategory->public_image_url }}" alt="" class="h-12 w-12 rounded-xl object-cover">@endif
                        <div><p class="text-xs font-bold uppercase tracking-[0.2em] text-sky-300">Main category</p><h2 class="text-xl font-bold">{{ $mainCategory?->name ?? Str::headline($rootSlug) }}</h2></div>
                    </div>
                    @if($mainCategory)<a href="{{ route('admin.categories.create', ['parent' => $mainCategory->id]) }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2 text-sm font-bold text-white"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>Add subcategory</a>@endif
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-slate-100 text-sm text-slate-600"><tr><th class="p-4">Category</th><th>Level</th><th>Path</th><th>Products</th><th>Status</th><th class="pr-4">Actions</th></tr></thead>
                        <tbody class="category-rows" data-root="{{ $rootSlug }}">
                            @foreach($categories as $category)
                                <tr data-category-id="{{ $category->id }}" class="category-row border-t border-slate-200 bg-white transition">
                                    <td class="p-4"><div class="flex items-center gap-3"><button type="button" class="category-row-handle cursor-grab rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-sky-700 active:cursor-grabbing" aria-label="Drag {{ $category->name }}" title="Drag category"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="8" cy="7" r="1.5"/><circle cx="16" cy="7" r="1.5"/><circle cx="8" cy="12" r="1.5"/><circle cx="16" cy="12" r="1.5"/><circle cx="8" cy="17" r="1.5"/><circle cx="16" cy="17" r="1.5"/></svg></button>@if($category->public_image_url)<img src="{{ $category->public_image_url }}" alt="" class="h-10 w-10 rounded-lg object-cover">@endif<span class="font-semibold">{{ str_repeat('- ', substr_count($category->slug, '/')) }}{{ $category->name }}</span></div></td>
                                    <td class="text-sm text-slate-600">{{ substr_count($category->slug, '/') === 0 ? 'Main' : 'Subcategory '.substr_count($category->slug, '/') }}</td>
                                    <td class="max-w-64 break-all text-sm text-slate-500">{{ $category->slug }}</td>
                                    <td>{{ $category->products_count }}</td>
                                    <td><span class="rounded-full px-3 py-1 text-xs font-bold capitalize {{ $category->isActive() ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $category->status }}</span></td>
                                    <td class="pr-4"><div class="flex gap-2"><a href="{{ route('admin.categories.create', ['parent' => $category->id]) }}" class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100" aria-label="Add subcategory" title="Add subcategory"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg></a><x-icon-action type="edit" color="sky" :href="route('admin.categories.edit', $category)" label="Edit category" /><x-icon-action type="delete" color="rose" :method="route('admin.categories.destroy', $category)" label="Delete category" /></div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">No category groups found.</div>
        @endforelse
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script>
    $(function () {
        const endpoint = @json(route('admin.categories.reorder'));
        const token = $('meta[name="csrf-token"]').attr('content');
        const status = $('#categoryOrderStatus');

        function showStatus(message, isError = false) {
            status
                .removeClass('hidden border-emerald-200 bg-emerald-50 text-emerald-700 border-rose-200 bg-rose-50 text-rose-700')
                .addClass(isError ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700')
                .text(message);
        }

        function saveOrder(container, selector) {
            const orderedIds = $(container).children(selector).map(function () {
                return Number($(this).data('category-id'));
            }).get().filter(Boolean);

            showStatus('Saving category placement...');
            return $.ajax({
                url: endpoint,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                contentType: 'application/json',
                data: JSON.stringify({ ordered_ids: orderedIds }),
            }).done(function (response) {
                showStatus(response.message || 'Category placement saved.');
            }).fail(function () {
                showStatus('Could not save category placement. Refresh and try again.', true);
            });
        }

        const groupsContainer = document.getElementById('categoryGroupsContainer');
        if (groupsContainer) {
            Sortable.create(groupsContainer, {
                animation: 220,
                handle: '.category-group-handle',
                draggable: '.category-group',
                ghostClass: 'opacity-40',
                chosenClass: 'ring-4',
                onEnd: () => saveOrder(groupsContainer, '.category-group'),
            });
        }

        document.querySelectorAll('.category-rows').forEach(function (tbody) {
            Sortable.create(tbody, {
                animation: 180,
                handle: '.category-row-handle',
                draggable: '.category-row',
                ghostClass: 'opacity-40',
                chosenClass: 'bg-sky-50',
                onEnd: () => saveOrder(tbody, '.category-row'),
            });
        });
    });
</script>
@endsection
