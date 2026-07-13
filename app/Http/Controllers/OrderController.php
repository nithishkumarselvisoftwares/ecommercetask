<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = $request->user()->orders()->with('orderStatus:id,status')->withCount('descriptions');
        if ($search = $request->string('search')->trim()->toString()) $query->where('order_number', 'like', "%{$search}%");
        if ($request->filled('status')) $query->where('order_status_id', $request->integer('status'));
        $request->string('sort')->toString() === 'oldest' ? $query->oldest() : $query->latest();

        return view('orders.index', ['orders' => $query->paginate(10)->withQueryString()]);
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
