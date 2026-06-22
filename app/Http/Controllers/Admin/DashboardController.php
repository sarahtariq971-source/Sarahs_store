<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Count statistics
        $totalOrders = Order::count();
        $placedOrders = Order::where('status', 'placed')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $totalProducts = Product::count();
        $totalUsers = User::count();
        
        // Calculate revenue
        $revenue = Order::where('status', 'delivered')->sum('total_amount');
        
        // Recent orders
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        
        // New orders (placed but not yet processed)
        $newOrders = Order::where('status', 'placed')->count();
        
        return view('admin.dashboard', compact(
            'totalOrders',
            'placedOrders',
            'shippedOrders',
            'deliveredOrders',
            'cancelledOrders',
            'totalProducts',
            'totalUsers',
            'revenue',
            'recentOrders',
            'newOrders'
        ));
    }
}