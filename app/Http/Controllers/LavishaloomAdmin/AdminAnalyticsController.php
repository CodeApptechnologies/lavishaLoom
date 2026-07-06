<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class AdminAnalyticsController extends Controller
{
    public function dashboard()
    {
        $totalUsers = Customer::count();

        $totalOrders = Order::count();

        $totalRevenue = Order::where('order_status', '!=', 'cancelled')
                             ->sum('total_amount');

        $deliveredOrders = Order::where('order_status', 'delivered')->count();

        $pendingOrders = Order::where('order_status', 'pending')->count();

        $totalGST = Order::where('order_status', '!=', 'cancelled')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->sum('order_items.gst_amount');

        return response()->json([
            'users' => $totalUsers,
            'orders' => $totalOrders,
            'revenue' => $totalRevenue,
            'delivered' => $deliveredOrders,
            'pending' => $pendingOrders,
            'gst' => $totalGST
        ]);
    }
}