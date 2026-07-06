<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use Carbon\Carbon;

class CustomerOrdersController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        $orders = Order::with([
                'orderItems',
                'address',
                'coupon'
            ])
            ->where('customer_id', $customer->id)
            ->latest()
            ->get();

        // Determine if invoice should be available
        foreach ($orders as $order) {

            $order->invoice_available = false;

            if (
                $order->order_status === 'delivered' &&
                !empty($order->delivered_at)
            ) {

                $returnExpiry = Carbon::parse($order->delivered_at)->addDays(7);

                if (now()->greaterThan($returnExpiry)) {
                    $order->invoice_available = true;
                }
            }
        }

        return view('customer.orders.index', compact('orders'));
    }
}