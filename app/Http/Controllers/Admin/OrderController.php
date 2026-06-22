<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product');
        return view('admin.orders.show', compact('order'));
    }

    // 🔥 FIX: Only 3 statuses - No 'pending'
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:placed,shipped,delivered,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        $statusMessages = [
            'placed' => 'Order has been placed ✅',
            'shipped' => 'Order has been shipped 🚚',
            'delivered' => 'Order has been delivered 📦',
            'cancelled' => 'Order has been cancelled ❌'
        ];

        return back()->with('success', $statusMessages[$request->status] ?? 'Order status updated!');
    }
}