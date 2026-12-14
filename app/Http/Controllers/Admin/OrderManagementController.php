<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderManagementController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->query('status', 'active');

        $ordersQuery = Order::with('items')->latest();

        if ($status === 'active') {
            $ordersQuery->whereIn('status', ['pending', 'paid', 'preparing', 'out_for_delivery']);
        } elseif ($status !== 'all') {
            $ordersQuery->where('status', $status);
        }

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $ordersQuery->limit(50)->get(),
            'currentFilter' => $status,
            'stats' => [
                'pending' => Order::where('status', 'pending')->count(),
                'preparing' => Order::where('status', 'preparing')->count(),
                'out_for_delivery' => Order::where('status', 'out_for_delivery')->count(),
                'today_revenue' => (float) Order::whereDate('created_at', today())
                    ->where('status', '!=', 'cancelled')
                    ->sum('total'),
            ],
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,preparing,out_for_delivery,delivered,cancelled'],
        ]);

        $updates = ['status' => $validated['status']];

        if ($validated['status'] === 'delivered' && $order->payment_method === 'cash') {
            $updates['payment_status'] = 'paid';
        }

        $order->update($updates);

        return back();
    }
}