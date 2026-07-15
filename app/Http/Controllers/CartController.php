<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $items = $request->user()->cartItems()
            ->with(['product.category:id,name', 'product.images:id,product_id,image'])
            ->latest()
            ->get();
        $subtotal = $items->sum(fn (CartItem $item) => $item->quantity * (float) ($item->product?->price ?? 0));

        return view('cart.index', ['items' => $items, 'subtotal' => $subtotal]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AddToCartRequest $request, CartService $cartService): RedirectResponse
    {
        $product = Product::query()->findOrFail($request->integer('product_id'));
        $cartService->add($request->user(), $product, $request->integer('quantity'));

        return redirect()->route('cart.index')->with('success', 'Product added to your cart.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCartItemRequest $request, CartItem $cartItem, CartService $cartService): RedirectResponse|JsonResponse
    {
        $cartService->update($request->user(), $cartItem, $request->integer('quantity'));

        if ($request->expectsJson()) {
            $cartItem->load('product:id,price');
            $subtotal = $request->user()->cartItems()
                ->with('product:id,price')
                ->get()
                ->sum(fn (CartItem $item) => $item->quantity * (float) ($item->product?->price ?? 0));

            return response()->json([
                'message' => 'Cart quantity updated.',
                'quantity' => $cartItem->quantity,
                'item_total' => $cartItem->quantity * (float) ($cartItem->product?->price ?? 0),
                'subtotal' => $subtotal,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart quantity updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, CartItem $cartItem, CartService $cartService): RedirectResponse
    {
        $cartService->ensureOwner($request->user(), $cartItem);
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from your cart.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->user()->cartItems()->delete();

        return redirect()->route('cart.index')->with('success', 'Your cart has been cleared.');
    }
}
