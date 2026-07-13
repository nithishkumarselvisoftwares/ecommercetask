<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $q = Order::with(['user:id,name,email,phone_number', 'orderStatus:id,status']);
        if ($request->filled('search')) {
            $s = $request->string('search')->trim();
            $q->where(fn($x) => $x->where('order_number', 'like', "%$s%")->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")));
        }
        if ($request->filled('status'))
            $q->where('order_status_id', $request->integer('status'));
        return view('admin.orders.index', ['orders' => $q->latest()->paginate(15)->withQueryString(), 'statuses' => OrderStatus::orderBy('id')->get()]);
    }
    public function show(Order $order): View
    {
        $order->load(['user', 'address', 'orderStatus', 'descriptions']);
        return view('admin.orders.show', ['order' => $order, 'statuses' => OrderStatus::orderBy('id')->get(), 'groupedItems' => $order->descriptions->groupBy('product_id')]);
    }
    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $previous = $order->orderStatus?->status;
        $nextId = $request->integer('order_status_id');
        $allowed = [OrderStatus::PENDING => [OrderStatus::CONFIRMED, OrderStatus::CANCELLED], OrderStatus::CONFIRMED => [OrderStatus::PROCESSING, OrderStatus::CANCELLED], OrderStatus::PROCESSING => [OrderStatus::SHIPPED, OrderStatus::CANCELLED], OrderStatus::SHIPPED => [OrderStatus::DELIVERED], OrderStatus::DELIVERED => [], OrderStatus::CANCELLED => []];
        if ($order->order_status_id === $nextId)
            return redirect()->route('admin.orders.show', $order)->with('success', 'Order status is unchanged.');
        if (!in_array($nextId, $allowed[$order->order_status_id] ?? [], true))
            return redirect()->route('admin.orders.show', $order)->withErrors(['order_status_id' => 'This order status transition is not allowed.']);
        $order->update(['order_status_id' => $nextId, 'cancellation_reason' => $nextId === OrderStatus::CANCELLED ? $request->string('cancellation_reason') : null, 'cancelled_at' => $nextId === OrderStatus::CANCELLED ? now() : null]);
        $order->load('orderStatus');
        $order->user->notify(new OrderStatusUpdatedNotification($order, $previous ?? 'unknown', $order->orderStatus->status));
        return redirect()->route('admin.orders.show', $order)->with('success', 'Order status updated successfully.');
    }
}
