<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryOrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request, CategoryOrderService $categoryOrder): View
    {
        $search = $request->string('search')->trim()->lower()->toString();
        $categories = Category::query()->withCount('products')->orderBy('slug')->get();
        $categoryGroups = $categories
            ->groupBy(fn (Category $category) => Str::before($category->slug, '/'))
            ->map(fn ($group) => $categoryOrder->sort($group))
            ->filter(fn ($group) => $search === '' || $group->contains(
                fn (Category $category) => Str::contains(Str::lower($category->name.' '.$category->slug), $search)
            ))
            ->sortBy(function ($group) use ($categoryOrder): int {
                $mainCategory = $group->first(fn (Category $category) => ! Str::contains($category->slug, '/'));

                return $mainCategory ? $categoryOrder->position($mainCategory->getKey()) : PHP_INT_MAX;
            });

        return view('admin.categories.index', compact('categoryGroups'));
    }

    public function reorder(Request $request, CategoryOrderService $categoryOrder): JsonResponse
    {
        $validated = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['required', 'integer', 'distinct', 'exists:categories,id'],
        ]);

        $categoryOrder->save($validated['ordered_ids']);

        return response()->json(['message' => 'Category placement saved.']);
    }

    public function create(Request $request): View
    {
        $category = new Category;
        $parentId = $request->integer('parent') ?: null;

        return view('admin.categories.form', [
            'category' => $category,
            'parentId' => $parentId,
            'parentCategories' => $this->parentOptions(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'parent_category_id']);
        $parent = $this->selectedParent($request->integer('parent_category_id'));
        $segment = $this->slugSegment($data['slug'] ?? null, $data['name']);
        $data['slug'] = $this->hierarchicalSlug($parent, $segment);
        $this->ensureUniqueSlug($data['slug']);
        $data['image'] = $request->file('image')->store('categories', 'public');
        $data['image_url'] = $data['image'];

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', $parent ? 'Subcategory created successfully.' : 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'parentId' => $this->parentCategory($category)?->id,
            'parentCategories' => $this->parentOptions($category),
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'parent_category_id']);
        $parent = $this->selectedParent($request->integer('parent_category_id'));

        if ($parent && ($parent->is($category) || Str::startsWith($parent->slug, $category->slug.'/'))) {
            throw ValidationException::withMessages(['parent_category_id' => 'A category cannot be moved inside itself or one of its subcategories.']);
        }

        $oldSlug = $category->slug;
        $segment = $this->slugSegment($data['slug'] ?? null, $data['name']);
        $data['slug'] = $this->hierarchicalSlug($parent, $segment);
        $this->ensureUniqueSlug($data['slug'], $category);
        $destinationHasCategories = Category::query()
            ->where('slug', 'like', $data['slug'].'/%')
            ->where('slug', 'not like', $oldSlug.'/%')
            ->exists();

        if ($destinationHasCategories) {
            throw ValidationException::withMessages(['slug' => 'Another category tree already uses this destination path.']);
        }

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($category->image);
            $data['image'] = $request->file('image')->store('categories', 'public');
            $data['image_url'] = $data['image'];
        }

        DB::transaction(function () use ($category, $data, $oldSlug): void {
            $category->update($data);

            if ($oldSlug !== $data['slug']) {
                Category::query()
                    ->where('slug', 'like', $oldSlug.'/%')
                    ->get()
                    ->each(function (Category $descendant) use ($oldSlug, $data): void {
                        $descendant->update(['slug' => $data['slug'].Str::after($descendant->slug, $oldSlug)]);
                    });
            }
        });

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if (Category::query()->where('slug', 'like', $category->slug.'/%')->exists()) {
            return redirect()->route('admin.categories.index')->withErrors(['category' => 'Delete or move this category’s subcategories first.']);
        }

        if ($category->products()->exists()) {
            return redirect()->route('admin.categories.index')->withErrors(['category' => 'Cannot delete a category containing products.']);
        }

        Storage::disk('public')->delete($category->image);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }

    private function parentOptions(?Category $excluded = null)
    {
        return Category::query()
            ->when($excluded, fn ($query) => $query
                ->whereKeyNot($excluded->getKey())
                ->where('slug', 'not like', $excluded->slug.'/%'))
            ->orderBy('slug')
            ->get(['id', 'name', 'slug']);
    }

    private function selectedParent(int $parentId): ?Category
    {
        return $parentId > 0 ? Category::query()->findOrFail($parentId) : null;
    }

    private function parentCategory(Category $category): ?Category
    {
        if (! Str::contains($category->slug, '/')) {
            return null;
        }

        return Category::query()->where('slug', Str::beforeLast($category->slug, '/'))->first();
    }

    private function slugSegment(?string $slug, string $name): string
    {
        $segment = Str::slug(Str::afterLast($slug ?: $name, '/'));

        if ($segment === '') {
            throw ValidationException::withMessages(['slug' => 'Enter a name or slug containing letters or numbers.']);
        }

        return $segment;
    }

    private function hierarchicalSlug(?Category $parent, string $segment): string
    {
        $slug = $parent ? $parent->slug.'/'.$segment : $segment;

        if (strlen($slug) > 255) {
            throw ValidationException::withMessages(['slug' => 'The complete category path must not exceed 255 characters.']);
        }

        return $slug;
    }

    private function ensureUniqueSlug(string $slug, ?Category $category = null): void
    {
        $exists = Category::query()->where('slug', $slug)
            ->when($category, fn ($query) => $query->whereKeyNot($category->getKey()))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages(['slug' => 'This category path is already in use.']);
        }
    }
}
