<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, OrderService $orderService): RedirectResponse
    {
        $order = $orderService->createOrder($request->validated(), $request->user());

        if ($order->payment_method === 'card') {
            return redirect()->route('orders.pay', $order->order_number);
        }

        return redirect()
            ->route('orders.show', $order->order_number)
            ->with('order_placed', true);
    }

    public function show(string $orderNumber): Response
    {
        $order = Order::with(['items', 'payments'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return Inertia::render('Orders/Show', [
            'order' => $order,
        ]);
    }
}