<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class OrderManagementController extends Controller
{
    /* ================= SHOW ALL ORDERS ================= */

    public function index()
    {
        $orders = Order::with([
                'customer',
                'orderItems',
                'address'
            ])
            ->latest()
            ->paginate(20);

        return view('lavishaloom_admin.orders.manage', compact('orders'));
    }

    /* ================= UPDATE ORDER STATUS ================= */

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled,return_requested,return_approved,return_declined'
        ]);

        $order = Order::find($id);

        if (!$order) {
            return back()->with('error', 'Order not found');
        }

        $newStatus = strtolower(trim($request->order_status));

        /* ================= DELIVERED LOGIC ================= */

        if ($newStatus === 'delivered') {
            if (!$order->delivered_at) {
                $order->delivered_at = now();
            }
        } else {
            if ($order->order_status === 'delivered') {
                $order->delivered_at = null;
            }
        }

        /* ================= RETURN FLOW ================= */

        if ($newStatus === 'return_requested') {
            if (Schema::hasColumn('orders', 'return_requested_at') && !$order->return_requested_at) {
                $order->return_requested_at = now();
            }
        }

        if ($newStatus === 'return_approved') {

            if (Schema::hasColumn('orders', 'return_approved_at') && !$order->return_approved_at) {
                $order->return_approved_at = now();
            }

            // ✅ SAVE STATUS FIRST
            $order->order_status = $newStatus;
            $order->save();

            // 🔥 CREATE COUPON (FIXED ONLY HERE)
            $this->createReturnCoupon($order);

            if (Schema::hasColumn('orders', 'coupon_generated')) {
                DB::table('orders')
                    ->where('id', $order->id)
                    ->update(['coupon_generated' => 1]);
            }

            return back()->with('success', 'Order status updated successfully.');
        }

        if ($newStatus === 'return_declined') {
            if (Schema::hasColumn('orders', 'return_declined_at') && !$order->return_declined_at) {
                $order->return_declined_at = now();
            }
        }

        $order->order_status = $newStatus;
        $order->save();

        return back()->with('success', 'Order status updated successfully.');
    }

    /* ================= PAYMENT STATUS UPDATE ================= */

    public function updatePaymentStatus(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return back()->with('error', 'Order not found');
        }

        if (strtolower($order->payment_method) !== 'cod') {
            return back()->with('error', 'Cannot change online payment status');
        }

        $request->validate([
            'payment_status' => 'required|in:pending,paid'
        ]);

        $newStatus = strtolower(trim($request->payment_status));

        if ($newStatus === 'paid') {
            $newStatus = 'success';
        }

        if (!in_array($newStatus, ['pending', 'success', 'failed'])) {
            return back()->with('error', 'Invalid payment status');
        }

        $order->payment_status = $newStatus;

        if ($newStatus === 'success' && Schema::hasColumn('orders', 'paid_at')) {
            $order->paid_at = now();
        }

        if ($newStatus === 'pending' && !empty($order->coupon_id)) {
            DB::table('coupons')->where('id', $order->coupon_id)->delete();
            $order->coupon_id = null;

            if (Schema::hasColumn('orders', 'coupon_generated')) {
                DB::table('orders')
                    ->where('id', $order->id)
                    ->update(['coupon_generated' => 0]);
            }
        }

        $order->save();

        if (
            $newStatus === 'success' &&
            strtolower($order->order_status) === 'return_approved'
        ) {
            $this->createReturnCoupon($order);

            if (Schema::hasColumn('orders', 'coupon_generated')) {
                DB::table('orders')
                    ->where('id', $order->id)
                    ->update(['coupon_generated' => 1]);
            }
        }

        return back()->with('success', 'Payment status updated successfully.');
    }

    /* ================= CREATE RETURN COUPON ================= */

    private function createReturnCoupon($order)
    {
        $freshOrder = Order::with('customer')->find($order->id);

        if (!$freshOrder) {
            return;
        }

        if (strtolower($freshOrder->order_status) !== 'return_approved') {
            return;
        }

        if (!empty($freshOrder->coupon_id)) {
            return;
        }

        $userId = DB::table('orders')
            ->where('id', $freshOrder->id)
            ->value('customer_id');

        if (!$userId) {
            return;
        }

        // 🔥 FINAL FIX: refund amount use original subtotal so coupon covers paid + discount
        $refundAmount = DB::table('orders')
            ->where('id', $freshOrder->id)
            ->value('subtotal_amount');

        if (!$refundAmount) {
            $refundAmount = DB::table('orders')
                ->where('id', $freshOrder->id)
                ->value('total_amount') ?? 0;
        }

        if ($refundAmount <= 0) {
            return;
        }

        $code = 'RET-' . $freshOrder->id . '-' . strtoupper(substr(uniqid(), -5));

        // 🔥 ONLY CHANGE HERE (NO OTHER LOGIC TOUCHED)
        $couponId = DB::table('coupons')->insertGetId([
            'title' => 'Return Refund - Order #' . ($freshOrder->order_number ?? $freshOrder->id),
            'image' => 'default.png',
            'is_active' => 1,
            'show_on_home' => 0,
            'coupon_code' => $code,

            'category_id' => null,

            // ✅ FINAL FIX
            'discount_percent' => null,
            'amount' => $refundAmount,

            'min_order_amount' => $refundAmount,

            'user_id' => $userId,

            'start_date' => now(),
            'end_date' => now()->addYear(),

            'product_id' => null,
            'usage_limit' => 1,
            'used_count' => 0,
            'is_first_order' => 0,

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $freshOrder->coupon_id = $couponId;
        $freshOrder->save();
    }

    /* ================= DOWNLOAD SHIPPING LABEL ================= */

    public function downloadLabel($id)
    {
        $order = Order::with([
                'customer',
                'address',
                'orderItems'
            ])->find($id);

        if (!$order) {
            return back()->with('error', 'Order not found.');
        }

        $status = strtolower(trim($order->order_status));

        if (!in_array($status, ['pending', 'confirmed', 'shipped'])) {
            return back()->with('error', 'Shipping label not available for this order status.');
        }

        $pdf = Pdf::loadView(
            'lavishaloom_admin.orders.shipping_label',
            compact('order')
        )->setPaper('a4', 'portrait');

        return $pdf->download('Shipping-Label-' . ($order->order_number ?? $order->id) . '.pdf');
    }
}