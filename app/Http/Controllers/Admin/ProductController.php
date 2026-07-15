<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Jobs\NotifyCustomersOfPriceDrop;
use App\Jobs\NotifyCustomersOfProduct;
use App\Jobs\NotifyCustomersOfStockUpdate;
use App\Models\Category;
use App\Models\Product;
use App\Services\CategoryOrderService;
use App\Services\ProductAttachmentService;
use App\Services\ProductImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request, CategoryOrderService $categoryOrder): View
    {
        $search = $request->string('search')->trim()->toString();
        $mainCategories = Category::query()
            ->where('slug', 'not like', '%/%')
            ->get()
            ->keyBy('slug');
        $subcategories = Category::query()
            ->where('slug', 'like', '%/%')
            ->with(['products' => fn ($query) => $query
                ->when($search !== '', fn ($query) => $query->where(
                    fn ($query) => $query
                        ->where('product_name', 'like', '%'.$search.'%')
                        ->orWhere('sku', 'like', '%'.$search.'%')
                ))
                ->with('images:id,product_id,image')
                ->latest()])
            ->get();

        $productGroups = $subcategories
            ->when($search !== '', fn ($categories) => $categories->filter(
                fn (Category $category) => $category->products->isNotEmpty()
            ))
            ->groupBy(fn (Category $category) => Str::before($category->slug, '/'))
            ->map(fn ($categories, string $rootSlug) => [
                'main' => $mainCategories->get($rootSlug),
                'root_slug' => $rootSlug,
                'subcategories' => $categoryOrder->sort($categories),
            ])
            ->sortBy(fn (array $group) => $group['main']
                ? $categoryOrder->position($group['main']->getKey())
                : PHP_INT_MAX)
            ->values();

        return view('admin.products.index', compact('productGroups', 'search'));
    }

    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product, 'categories' => $this->subcategories()]);
    }

    public function store(StoreProductRequest $request, ProductImageService $images, ProductAttachmentService $attachments): RedirectResponse
    {
        $data = $request->safe()->except(['images', 'attachment']);
        $data['sku'] = Str::upper(trim($data['sku']));
        $data['slug'] = $data['slug'] ?: Str::slug($data['product_name']).'-'.Str::lower(Str::random(5));
        $storedAttachment = $request->hasFile('attachment')
            ? $attachments->store($request->file('attachment'))
            : null;

        try {
            $product = DB::transaction(function () use ($data, $storedAttachment, $request, $images) {
                $product = Product::create($storedAttachment ? [...$data, ...$storedAttachment] : $data);
                $images->store($product, $request->file('images'));

                return $product;
            });
        } catch (Throwable $exception) {
            $attachments->delete($storedAttachment['attachment_path'] ?? null);
            throw $exception;
        }

        if ($product->isActive()) {
            NotifyCustomersOfProduct::dispatch($product->id)->afterCommit();
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load('images');

        return view('admin.products.form', ['product' => $product, 'categories' => $this->subcategories()]);
    }

    public function update(UpdateProductRequest $request, Product $product, ProductImageService $images, ProductAttachmentService $attachments): RedirectResponse
    {
        $wasActive = $product->isActive();
        $previousQuantity = (int) $product->quantity;
        $previousPriceCents = $this->priceInCents($product->price);
        $data = $request->safe()->except(['images', 'remove_images', 'attachment', 'remove_attachment']);
        $data['sku'] = Str::upper(trim($data['sku']));
        $data['slug'] = $data['slug'] ?: $product->slug;
        $previousAttachmentPath = $product->attachment_path;
        $attachmentChanged = false;
        $newAttachmentPath = null;

        if ($request->hasFile('attachment')) {
            $storedAttachment = $attachments->store($request->file('attachment'));
            $data = [...$data, ...$storedAttachment];
            $newAttachmentPath = $storedAttachment['attachment_path'];
            $attachmentChanged = true;
        } elseif ($request->boolean('remove_attachment')) {
            $data['attachment_path'] = null;
            $data['attachment_name'] = null;
            $attachmentChanged = true;
        }

        try {
            DB::transaction(function () use ($product, $data, $request, $images) {
                $product->update($data);
                $images->remove($product, $request->input('remove_images', []));
                if ($request->hasFile('images')) {
                    $images->store($product, $request->file('images'));
                }
            });
        } catch (Throwable $exception) {
            $attachments->delete($newAttachmentPath);
            throw $exception;
        }

        if ($attachmentChanged) {
            $attachments->delete($previousAttachmentPath);
        }
        $product->refresh();

        if (! $wasActive && $product->isActive()) {
            NotifyCustomersOfProduct::dispatch($product->id)->afterCommit();
        } elseif ($wasActive && $product->isActive() && $previousQuantity !== (int) $product->quantity) {
            NotifyCustomersOfStockUpdate::dispatch(
                $product->id,
                $previousQuantity,
                (int) $product->quantity,
                (string) Str::uuid(),
            )->afterCommit();
        }

        $currentPriceCents = $this->priceInCents($product->price);
        if ($wasActive && $product->isActive() && $currentPriceCents < $previousPriceCents) {
            NotifyCustomersOfPriceDrop::dispatch(
                $product->id,
                $previousPriceCents,
                $currentPriceCents,
                (string) Str::uuid(),
            )->afterCommit();
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product, ProductImageService $images, ProductAttachmentService $attachments): RedirectResponse
    {
        if ($product->orderDescriptions()->exists()) {
            $product->update(['status' => Product::STATUS_INACTIVE]);

            return redirect()->route('admin.products.index')->withErrors(['product' => 'Product has order history and was deactivated instead.']);
        }
        $images->deleteAll($product);
        $attachments->deleteFor($product);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    public function downloadAttachment(Product $product): StreamedResponse
    {
        abort_unless(
            $product->attachment_path && Storage::disk('local')->exists($product->attachment_path),
            404,
        );

        return Storage::disk('local')->download(
            $product->attachment_path,
            $product->attachment_name ?: basename($product->attachment_path),
        );
    }

    private function subcategories()
    {
        return Category::query()
            ->where('slug', 'like', '%/%')
            ->orderBy('slug')
            ->get();
    }

    private function priceInCents(mixed $price): int
    {
        return (int) round((float) $price * 100);
    }
}
