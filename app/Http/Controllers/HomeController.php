<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\CategoryOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, CategoryOrderService $categoryOrder): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $products = Product::query()
            ->with([
                'category:id,name',
                'images' => fn ($query) => $query->select('id', 'product_id', 'image'),
            ])
            ->active()
            ->latest()
            ->limit(6)
            ->get();

        $categories = $categoryOrder->sort(Category::query()
            ->active()
            ->where('slug', 'not like', '%/%')
            ->orderBy('name')
            ->get());

        $stats = [
            'orders' => $user->orders()->count(),
            'cart_items' => (int) $user->cartItems()->sum('quantity'),
            'products' => Product::query()->active()->count(),
        ];

        $carouselDirectory = public_path('caressol_images');
        $carouselImages = collect(File::files($carouselDirectory))
            ->filter(fn ($file) => in_array(Str::lower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true))
            ->sortBy(fn ($file) => $file->getFilename())
            ->map(fn ($file) => [
                'type' => 'image',
                'url' => asset('caressol_images/'.rawurlencode($file->getFilename())),
                'alt' => Str::headline($file->getFilenameWithoutExtension()),
            ])
            ->values();

        $carouselMedia = collect([
            $this->carouselVideo($carouselDirectory, 'intro.mp4', 'Bluriz Commerce introduction'),
        ])->filter()->concat($carouselImages)->push(
            $this->carouselVideo($carouselDirectory, 'orderstatus.mp4', 'Order status guide')
        )->filter()->values();

        return view('home', [
            'products' => $products,
            'categories' => $categories,
            'carouselImages' => $carouselMedia,
            'stats' => $stats,
        ]);
    }

    private function carouselVideo(string $directory, string $filename, string $label): ?array
    {
        if (! File::isFile($directory.DIRECTORY_SEPARATOR.$filename)) {
            return null;
        }

        return [
            'type' => 'video',
            'url' => asset('caressol_images/'.rawurlencode($filename)),
            'alt' => $label,
        ];
    }
}
