<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderDescription;
use App\Models\OrderStatus;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderCancellationService
{
    /**
     * @param  array<int>  $allowedStatusIds
     * @return array{order: Order, previous: string}
     */
    public function cancel(Order $order, string $reason, array $allowedStatusIds): array
    {
        return DB::transaction(function () use ($order, $reason, $allowedStatusIds): array {
            $lockedOrder = Order::query()
                ->with('orderStatus:id,status')
                ->lockForUpdate()
                ->findOrFail($order->getKey());

            if (! in_array($lockedOrder->order_status_id, $allowedStatusIds, true)) {
                throw ValidationException::withMessages([
                    'cancellation_reason' => 'This order can no longer be cancelled.',
                ]);
            }

            $previous = $lockedOrder->orderStatus?->status ?? 'unknown';
            $quantities = OrderDescription::query()
                ->where('order_id', $lockedOrder->getKey())
                ->selectRaw('product_id, COUNT(*) AS quantity')
                ->groupBy('product_id')
                ->get();

            foreach ($quantities as $row) {
                $product = Product::withTrashed()->lockForUpdate()->find($row->product_id);
                $product?->increment('quantity', (int) $row->quantity);
            }

            $lockedOrder->update([
                'order_status_id' => OrderStatus::CANCELLED,
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
            ]);

            return [
                'order' => $lockedOrder->fresh(['user', 'orderStatus']),
                'previous' => $previous,
            ];
        }, 3);
    }
}
