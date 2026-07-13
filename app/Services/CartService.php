<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function add(User $user, Product $product, int $quantity): CartItem
    {
        if (! $product->isActive() || ! $product->hasStock($quantity)) {
            throw ValidationException::withMessages(['quantity' => 'The requested product quantity is unavailable.']);
        }

        return DB::transaction(function () use ($user, $product, $quantity): CartItem {
            $cart = Cart::query()->firstOrCreate(['user_id' => $user->getKey()]);
            $item = CartItem::query()
                ->where('cart_id', $cart->getKey())
                ->where('product_id', $product->getKey())
                ->lockForUpdate()
                ->first();

            $newQuantity = ($item?->quantity ?? 0) + $quantity;
            $freshProduct = Product::query()->findOrFail($product->getKey());

            if (! $freshProduct->isActive() || ! $freshProduct->hasStock($newQuantity)) {
                throw ValidationException::withMessages(['quantity' => 'The requested quantity exceeds available stock.']);
            }

            if ($item) {
                $item->update(['quantity' => $newQuantity]);
                return $item;
            }

            return CartItem::query()->create([
                'user_id' => $user->getKey(),
                'cart_id' => $cart->getKey(),
                'product_id' => $product->getKey(),
                'quantity' => $quantity,
            ]);
        });
    }

    public function update(User $user, CartItem $item, int $quantity): void
    {
        $this->ensureOwner($user, $item);
        $product = $item->product()->firstOrFail();

        if (! $product->isActive() || ! $product->hasStock($quantity)) {
            throw ValidationException::withMessages(['quantity' => 'The requested quantity exceeds available stock.']);
        }

        $item->update(['quantity' => $quantity]);
    }

    public function ensureOwner(User $user, CartItem $item): void
    {
        abort_unless($item->user_id === $user->getKey(), 403);
    }
}
