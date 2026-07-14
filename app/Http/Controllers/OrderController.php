<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelOrderRequest;
use App\Jobs\SendOrderWhatsAppNotification;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Services\OrderCancellationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = $request->user()->orders()->with('orderStatus:id,status')->withCount('descriptions');
        if ($search = $request->string('search')->trim()->toString()) {
            $query->where('order_number', 'like', "%{$search}%");
        }
        if ($request->filled('status')) {
            $query->where('order_status_id', $request->integer('status'));
        }
        $request->string('sort')->toString() === 'oldest' ? $query->oldest() : $query->latest();

        return view('orders.index', ['orders' => $query->paginate(10)->withQueryString()]);
    }

    public function syncState(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'account_status' => $user->account_status,
            'orders' => $user->orders()
                ->with('orderStatus:id,status')
                ->latest()
                ->limit(50)
                ->get()
                ->map(fn (Order $order) => [
                    'id' => $order->id,
                    'status' => $order->orderStatus?->status,
                    'status_label' => ucfirst((string) $order->orderStatus?->status),
                    'can_view_receipt' => $order->orderStatus?->status === OrderStatus::STATUS_DELIVERED,
                    'can_cancel' => $order->canBeCancelledByCustomer(),
                ]),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->getKey() || $request->user()->isSuperAdmin(), 403);
        $order->load(['address', 'orderStatus', 'descriptions']);

        return view('orders.show', [
            'order' => $order,
            'groupedItems' => $order->descriptions->groupBy('product_id'),
        ]);
    }

    public function cancel(
        CancelOrderRequest $request,
        Order $order,
        OrderCancellationService $cancellationService,
    ): RedirectResponse {
        $result = $cancellationService->cancel(
            $order,
            $request->string('cancellation_reason')->toString(),
            [OrderStatus::PENDING, OrderStatus::CONFIRMED],
        );
        $cancelledOrder = $result['order'];
        $cancelledOrder->user->notify(new OrderStatusUpdatedNotification(
            $cancelledOrder,
            $result['previous'],
            OrderStatus::STATUS_CANCELLED,
        ));
        SendOrderWhatsAppNotification::dispatch(
            $cancelledOrder->getKey(),
            OrderStatus::STATUS_CANCELLED,
        )->afterCommit();

        return redirect()
            ->route('orders.show', $cancelledOrder)
            ->with('success', 'Your order was cancelled and the reserved stock was restored.');
    }

    public function receipt(Request $request, Order $order): View
    {
        $this->authorizeOrderReceipt($request, $order);

        $order->load(['user', 'address', 'orderStatus', 'descriptions']);

        return view('orders.receipt', [
            'order' => $order,
            'groupedItems' => $order->descriptions->groupBy('product_id'),
            'downloadUrl' => route('orders.receipt.download', $order),
        ]);
    }

    public function downloadReceipt(Request $request, Order $order): Response
    {
        $this->authorizeOrderReceipt($request, $order);

        $order->load(['user', 'address', 'orderStatus', 'descriptions']);
        $filename = 'receipt-'.$order->order_number.'.html';

        $html = view('orders.receipt', [
            'order' => $order,
            'groupedItems' => $order->descriptions->groupBy('product_id'),
            'downloadUrl' => route('orders.receipt.download', $order),
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function authorizeOrderReceipt(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->getKey() || $request->user()->isSuperAdmin(), 403);
        abort_unless($order->orderStatus?->status === OrderStatus::STATUS_DELIVERED, 404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
