<?php

namespace App\Helpers;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class AdminNotification
{
    public static function newOrder(Order $order)
    {
        // Log the notification
        Log::info('🆕 New Order Placed!', [
            'order_number' => $order->order_number,
            'customer' => $order->user->name ?? 'Guest',
            'total' => $order->total_amount,
            'time' => now()->format('Y-m-d H:i:s')
        ]);

        // Optional: Send email or database notification
        // For now, we'll store in session for admin to see
        session()->flash('admin_notification', '🆕 New order #' . $order->order_number . ' placed!');
    }
}