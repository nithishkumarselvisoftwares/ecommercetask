<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\CategoryOrderService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category, CategoryOrderService $categoryOrder): View
    {
        abort_unless($category->isActive(), 404);

        $directDepth = substr_count($category->slug, '/') + 1;
        $subcategories = $categoryOrder->sort(Category::query()
            ->active()
            ->where('slug', 'like', $category->slug.'/%')
            ->get())
            ->filter(fn (Category $child) => substr_count($child->slug, '/') === $directDepth)
            ->values();

        $categoryIds = Category::query()
            ->active()
            ->where(fn ($query) => $query
                ->whereKey($category->getKey())
                ->orWhere('slug', 'like', $category->slug.'/%'))
            ->pluck('id');

        $products = Product::query()
            ->active()
            ->whereIn('category_id', $categoryIds)
            ->with(['category:id,name', 'images:id,product_id,image'])
            ->latest()
            ->paginate(12);

        return view('categories.show', compact('category', 'subcategories', 'products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
    }
}
