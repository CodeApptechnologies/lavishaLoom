<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Order;
use App\Models\CustomerAddress;
use Carbon\Carbon;
use App\Models\Review;

class CustomerDashboardController extends Controller
{
    /* ======================================================
       DASHBOARD LIST
    ====================================================== */

    public function index(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $products = Product::latest()->get();

        $ordersQuery = Order::with([
                'orderItems.product',
                'address',
                'coupon'
            ])
            ->where('customer_id', $customer->id)
            ->latest();

        $orders = $ordersQuery->paginate(10);

        /* ======================================================
           🔥 COUPONS (FINAL FIXED VERSION)
        ====================================================== */

        // ✅ USER BASED COUPONS (PRIMARY)
        $userCoupons = DB::table('coupons')
            ->where('user_id', $customer->id)
            ->where('is_active', 1)
            ->where('used_count', 0)
            ->where(function ($q) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', now());
            })
            ->get();

        // ✅ ORDER LINKED COUPONS (BACKUP SUPPORT)
        $orderCoupons = DB::table('orders')
            ->join('coupons', 'orders.coupon_id', '=', 'coupons.id')
            ->where('orders.customer_id', $customer->id)
            ->whereNotNull('orders.coupon_id')
            ->where('coupons.is_active', 1)
            ->where('coupons.used_count', 0)
            ->select('coupons.*')
            ->get();

        // 🔥 MERGE + FORCE UNIQUE + SAFE SORT
        $coupons = collect($userCoupons)
            ->merge($orderCoupons)
            ->filter(function ($c) {
                return !empty($c->coupon_code); // extra safety
            })
            ->unique('id')
            ->sortByDesc('id')
            ->values();

        if ($request->ajax()) {
            return view('customer.partials.orders', compact('orders'))->render();
        }

        $addresses = CustomerAddress::where('customer_id', $customer->id)
                                    ->latest()
                                    ->get();

        return view('customer.dashboard', compact(
            'customer',
            'products',
            'orders',
            'addresses',
            'coupons'
        ));
    }

    /* ======================================================
       REAL-TIME DASHBOARD
    ====================================================== */

    public function getDashboardData()
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return response()->json(['success' => false], 401);
        }

        $orders = Order::where('customer_id', $customer->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    /* ======================================================
       ORDER DETAIL
    ====================================================== */

    public function show($id)
    {
        $order = Order::with([
                'orderItems.product',
                'address'
            ])
            ->where('customer_id', Auth::guard('customer')->id())
            ->findOrFail($id);

        return view('customer.order-show', compact('order'));
    }

    /* ======================================================
       CANCEL ORDER
    ====================================================== */

    public function cancelOrder(Request $request, $id)
    {
        $order = Order::where('customer_id', Auth::guard('customer')->id())
            ->findOrFail($id);

        if (in_array(strtolower($order->order_status), ['pending','confirmed','processing'])) {

            $order->order_status = 'cancelled';
            $order->cancel_reason = $request->cancel_reason ?? 'Customer Cancelled';
            $order->cancelled_at = now();
            $order->save();

            return back()->with('success', 'Order cancelled successfully.');
        }

        return back()->with('error', 'Order cannot be cancelled.');
    }

    /* ======================================================
       RETURN FORM SHOW
    ====================================================== */

    public function showReturnForm($id)
    {
        $order = Order::where('customer_id', Auth::guard('customer')->id())
            ->findOrFail($id);

        if (strtolower($order->order_status) !== 'delivered') {
            return back()->with('error', 'Return only allowed for delivered orders.');
        }

        $hasAnyReview = Review::where('customer_id', Auth::guard('customer')->id())
            ->where('order_id', $order->id)
            ->exists();

        if ($hasAnyReview) {
            return back()->with('error', 'Return is not available after submitting a review.');
        }

        if (empty($order->delivered_at) || Carbon::parse($order->delivered_at)->addDays(7)->lt(now())) {
            return back()->with('error', 'The return window has expired.');
        }

        return view('customer.return-form', compact('order'));
    }

    /* ======================================================
       RETURN REQUEST
    ====================================================== */

    public function requestReturn(Request $request, $id)
    {
        $order = Order::where('customer_id', Auth::guard('customer')->id())
            ->findOrFail($id);

        if (strtolower($order->order_status) !== 'delivered') {
            return back()->with('error', 'Return only allowed for delivered orders.');
        }

        $hasAnyReview = Review::where('customer_id', Auth::guard('customer')->id())
            ->where('order_id', $order->id)
            ->exists();

        if ($hasAnyReview) {
            return back()->with('error', 'Return is not available after submitting a review.');
        }

        if (empty($order->delivered_at) || Carbon::parse($order->delivered_at)->addDays(7)->lt(now())) {
            return back()->with('error', 'The return window has expired.');
        }

        $request->validate([
            'return_reason' => 'required|string|max:500',
            'return_image' => 'nullable|image|max:2048'
        ]);

        $order->order_status = 'return_requested';
        $order->return_reason = $request->return_reason;

        if ($request->hasFile('return_image')) {
            $path = $request->file('return_image')->store('returns', 'public');
            $order->return_image = $path;
        }

        if (Schema::hasColumn('orders', 'return_requested_at')) {
            $order->return_requested_at = now();
        }

        $order->save();

        return redirect()->route('customer.dashboard')
            ->with('success', 'Return request submitted successfully.');
    }

    /* ======================================================
       EXCHANGE REQUEST
    ====================================================== */

    public function requestExchange(Request $request, $id)
    {
        $order = Order::where('customer_id', Auth::guard('customer')->id())
            ->findOrFail($id);

        if (strtolower($order->order_status) == 'delivered') {

            $request->validate([
                'exchange_reason' => 'required|string',
                'exchange_image' => 'nullable|image|max:2048'
            ]);

            $order->order_status = 'exchange_requested';
            $order->exchange_reason = $request->exchange_reason;

            if ($request->hasFile('exchange_image')) {
                $path = $request->file('exchange_image')->store('exchanges', 'public');
                $order->exchange_image = $path;
            }

            $order->save();

            return back()->with('success', 'Exchange request submitted.');
        }

        return back()->with('error', 'Exchange not allowed.');
    }

    /* ======================================================
   REVIEW FORM
====================================================== */

public function showReviewForm($orderId, $productId)
{
    $order = Order::with('orderItems.product')
        ->where('customer_id', Auth::guard('customer')->id())
        ->findOrFail($orderId);

    if (strtolower($order->order_status) !== 'delivered') {

        return back()->with('error', 'Review only allowed for delivered orders.');
    }

    $product = Product::findOrFail($productId);

    $alreadyReviewed = \App\Models\Review::where('customer_id', Auth::guard('customer')->id())
        ->where('product_id', $productId)
        ->where('order_id', $orderId)
        ->exists();

    if ($alreadyReviewed) {

        return back()->with('error', 'You already reviewed this product.');
    }

    return view('customer.review-form', compact(
        'order',
        'product'
    ));
}

/* ======================================================
   SUBMIT REVIEW
====================================================== */

public function submitReview(Request $request, $orderId, $productId = null)
{
    $order = Order::where('customer_id', Auth::guard('customer')->id())
        ->findOrFail($orderId);

    if (strtolower($order->order_status) !== 'delivered') {

        return back()->with('error', 'Review only allowed for delivered orders.');
    }

    if ($productId) {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000'
        ]);

        $alreadyReviewed = \App\Models\Review::where('customer_id', Auth::guard('customer')->id())
            ->where('product_id', $productId)
            ->where('order_id', $orderId)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'You already reviewed this product.');
        }

        \App\Models\Review::create([
            'customer_id' => Auth::guard('customer')->id(),
            'product_id' => $productId,
            'order_id' => $orderId,
            'rating' => $request->rating,
            'review' => $request->review,
            'status' => 1
        ]);

        return redirect()->route('customer.orders')
            ->with('success', 'Review submitted successfully.');
    }

    $request->validate([
        'rating' => 'required|array',
        'rating.*' => 'required|integer|min:1|max:5',
        'review' => 'nullable|array',
        'review.*' => 'nullable|string|max:1000'
    ]);

    $ratings = $request->input('rating', []);
    $reviews = $request->input('review', []);
    $productIds = $request->input('product_ids', []);
    $createdCount = 0;

    foreach ($productIds as $productIdItem) {
        if (empty($ratings[$productIdItem])) {
            continue;
        }

        $alreadyReviewed = \App\Models\Review::where('customer_id', Auth::guard('customer')->id())
            ->where('product_id', $productIdItem)
            ->where('order_id', $orderId)
            ->exists();

        if ($alreadyReviewed) {
            continue;
        }

        \App\Models\Review::create([
            'customer_id' => Auth::guard('customer')->id(),
            'product_id' => $productIdItem,
            'order_id' => $orderId,
            'rating' => $ratings[$productIdItem],
            'review' => $reviews[$productIdItem] ?? null,
            'status' => 1
        ]);

        $createdCount++;
    }

    if ($createdCount === 0) {
        return back()->with('error', 'No valid reviews were submitted.');
    }

    return redirect()->route('customer.orders')
        ->with('success', $createdCount . ' review' . ($createdCount > 1 ? 's' : '') . ' submitted successfully.');
}
}