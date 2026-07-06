<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /* ===================================================
       LIST USERS (Search + Filter Ready)
    =================================================== */
    public function index(Request $request)
    {
        $query = Customer::query();

        /* ---------------- SEARCH ---------------- */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        /* ---------------- ORDER COUNT ---------------- */
        $users = $query->withCount([
                'orders',
                'cancelledOrders'
            ])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('lavishaloom_admin.users.index', compact('users'));
    }


    /* ===================================================
       FETCH USER DETAILS (AJAX Drawer)
    =================================================== */
    public function show($id)
    {
        $user = Customer::with([
                'addresses',
                'orders.orderItems'
            ])
            ->withCount([
                'orders',
                'orders as delivered_orders_count' => function ($q) {
                    $q->where('order_status', 'delivered');
                },
                'orders as cancelled_orders_count' => function ($q) {
                    $q->where('order_status', 'cancelled');
                }
            ])
            ->findOrFail($id);

        /* ---------------- REVENUE CALCULATION (Optimized) ---------------- */
        $totalRevenue = Order::where('customer_id', $user->id)
                             ->where('order_status', '!=', 'cancelled')
                             ->sum('total_amount');

        $user->total_revenue = $totalRevenue;

        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }


    /* ===================================================
       UPDATE ORDER STATUS (Drawer Action)
    =================================================== */
    public function updateOrderStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        $order = Order::findOrFail($orderId);

        $order->order_status = $request->status;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully.'
        ]);
    }
}