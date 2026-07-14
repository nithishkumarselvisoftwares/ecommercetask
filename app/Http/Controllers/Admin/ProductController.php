<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Jobs\NotifyCustomersOfProduct;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('category:id,name');
        if ($request->filled('search')) {
            $s = $request->string('search')->trim();
            $query->where(fn($q) => $q->where('product_name', 'like', "%$s%")->orWhere('sku', 'like', "%$s%"));
        }
        return view('admin.products.index', ['products' => $query->latest()->paginate(15)->withQueryString()]);
    }
    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product, 'categories' => $this->subcategories()]);
    }
    public function store(StoreProductRequest $request, ProductImageService $images): RedirectResponse
    {
        $data = $request->safe()->except(['images']);
        $data['sku'] = Str::upper(trim($data['sku']));
        $data['slug'] = $data['slug'] ?: Str::slug($data['product_name']) . '-' . Str::lower(Str::random(5));
        $product = DB::transaction(function () use ($data, $request, $images) {
            $product = Product::create($data);
            $images->store($product, $request->file('images'));
            return $product; });
        if ($product->isActive())
            NotifyCustomersOfProduct::dispatch($product->id)->afterCommit();
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }
    public function edit(Product $product): View
    {
        $product->load('images');
        return view('admin.products.form', ['product' => $product, 'categories' => $this->subcategories()]);
    }
    public function update(UpdateProductRequest $request, Product $product, ProductImageService $images): RedirectResponse
    {
        $wasActive = $product->isActive();
        $data = $request->safe()->except(['images', 'remove_images']);
        $data['sku'] = Str::upper(trim($data['sku']));
        $data['slug'] = $data['slug'] ?: $product->slug;
        DB::transaction(function () use ($product, $data, $request, $images) {
            $product->update($data);
            $images->remove($product, $request->input('remove_images', []));
            if ($request->hasFile('images'))
                $images->store($product, $request->file('images')); });
        if (!$wasActive && $product->fresh()->isActive())
            NotifyCustomersOfProduct::dispatch($product->id)->afterCommit();
        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }
    public function destroy(Product $product, ProductImageService $images): RedirectResponse
    {
        if ($product->orderDescriptions()->exists()) {
            $product->update(['status' => Product::STATUS_INACTIVE]);
            return redirect()->route('admin.products.index')->withErrors(['product' => 'Product has order history and was deactivated instead.']);
        }
        $images->deleteAll($product);
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    private function subcategories()
    {
        return Category::query()
            ->where('slug', 'like', '%/%')
            ->orderBy('slug')
            ->get();
    }
}
