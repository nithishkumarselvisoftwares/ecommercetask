<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'customers' => User::query()->where('role', User::ROLE_CUSTOMER)->count(),
                'products' => Product::query()->count(),
                'categories' => Category::query()->count(),
                'orders' => Order::query()->count(),
            ],
            'lowStockProducts' => Product::query()->where('quantity', '<=', 5)->orderBy('quantity')->limit(8)->get(),
            'recentOrders' => Order::query()->with(['user:id,name,email', 'orderStatus:id,status'])->latest()->limit(8)->get(),
        ]);
    }
}
