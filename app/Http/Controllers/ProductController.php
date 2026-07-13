<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductFilterRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ProductFilterRequest $request): View
    {
        $filters = $request->validated();
        $query = Product::query()->active()->with(['category:id,name', 'images:id,product_id,image']);

        if ($search = $filters['search'] ?? null) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('product_name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($category) => $category->where('name', 'like', "%{$search}%"));
            });
        }

        if ($category = $filters['category'] ?? null) $query->where('category_id', $category);
        if (isset($filters['min_price'])) $query->where('price', '>=', $filters['min_price']);
        if (isset($filters['max_price'])) $query->where('price', '<=', $filters['max_price']);
        if ($request->boolean('in_stock')) $query->inStock();

        match ($filters['sort'] ?? 'newest') {
            'oldest' => $query->oldest(),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_asc' => $query->orderBy('product_name'),
            'name_desc' => $query->orderByDesc('product_name'),
            default => $query->latest(),
        };

        return view('products.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::query()->active()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        abort_unless($product->isActive(), 404);
        $product->load(['category:id,name,slug', 'images:id,product_id,image']);

        return view('products.show', ['product' => $product]);
    }

}
