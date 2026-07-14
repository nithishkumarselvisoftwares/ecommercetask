<?php

namespace App\Services;

use App\Jobs\SendOrderWhatsAppNotification;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderPlacedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function place(User $user, Address $address): Order
    {
        abort_unless($address->user_id === $user->getKey(), 403);

        $order = DB::transaction(function () use ($user, $address): Order {
            $items = $user->cartItems()->with('product')->orderBy('product_id')->lockForUpdate()->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $subtotal = 0.0;
            foreach ($items as $item) {
                $product = Product::query()->lockForUpdate()->find($item->product_id);
                if (! $product?->isActive() || ! $product->hasStock($item->quantity)) {
                    throw ValidationException::withMessages(['cart' => ($product?->product_name ?? 'A product').' is unavailable or out of stock.']);
                }
                $subtotal += (float) $product->price * $item->quantity;
                $product->load('images');
                $item->setRelation('product', $product);
            }

            $shipping = (float) config('ecommerce.shipping_charge');
            $tax = round($subtotal * ((float) config('ecommerce.tax_rate') / 100), 2);
            $order = Order::query()->create([
                'order_number' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(4))),
                'user_id' => $user->getKey(),
                'address_id' => $address->getKey(),
                'subtotal' => $subtotal,
                'shipping_charges' => $shipping,
                'tax_amount' => $tax,
                'total_amount' => $subtotal + $shipping + $tax,
                'payment_method' => Order::PAYMENT_METHOD_COD,
                'payment_status' => Order::PAYMENT_STATUS_UNPAID,
                'order_status_id' => OrderStatus::PENDING,
            ]);

            foreach ($items as $item) {
                for ($unit = 0; $unit < $item->quantity; $unit++) {
                    $order->descriptions()->create([
                        'product_id' => $item->product->getKey(),
                        'product_name' => $item->product->product_name,
                        'product_sku' => $item->product->sku,
                        'unit_price' => $item->product->price,
                        'product_image' => $item->product->images->first()?->image,
                    ]);
                }
                $item->product->decrement('quantity', $item->quantity);
                $item->delete();
            }

            return $order->load(['user', 'address', 'orderStatus', 'descriptions']);
        }, 3);

        $user->notify(new OrderPlacedNotification($order));
        SendOrderWhatsAppNotification::dispatch($order->getKey(), OrderStatus::STATUS_PENDING)->afterCommit();

        return $order;
    }
}
