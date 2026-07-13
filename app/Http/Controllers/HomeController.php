<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View|RedirectResponse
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

        $stats = [
            'orders' => $user->orders()->count(),
            'cart_items' => (int) $user->cartItems()->sum('quantity'),
            'products' => Product::query()->active()->count(),
        ];

        return view('home', [
            'products' => $products,
            'stats' => $stats,
        ]);
    }
}
