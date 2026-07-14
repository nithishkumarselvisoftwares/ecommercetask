<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Address;
use App\Models\CartItem;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $items = $request->user()->cartItems()->with(['product.images'])->get();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $subtotal = $items->sum(fn (CartItem $item) => $item->quantity * (float) ($item->product?->price ?? 0));
        $shipping = (float) config('ecommerce.shipping_charge');
        $tax = round($subtotal * ((float) config('ecommerce.tax_rate') / 100), 2);

        return view('checkout.index', [
            'items' => $items,
            'addresses' => $request->user()->addresses()->latest()->get(),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $subtotal + $shipping + $tax,
        ]);
    }

    public function store(CheckoutRequest $request, CheckoutService $checkoutService): RedirectResponse
    {
        $address = Address::query()->findOrFail($request->integer('address_id'));
        $order = $checkoutService->place($request->user(), $address);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Your order was placed successfully.')
            ->with('order_placed', ['number' => $order->order_number]);
    }
}
