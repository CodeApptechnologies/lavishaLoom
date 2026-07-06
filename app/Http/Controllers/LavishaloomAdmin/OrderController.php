<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Coupon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX (Orders Listing)
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $orders = Order::with(['customer'])
            ->latest()
            ->paginate(15);

        return view('lavishaloom_admin.orders.index', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW (Order Detail Page)
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $order = Order::with([
                'orderItems.product',
                'address',
                'customer'
            ])
            ->findOrFail($id);

        return view('lavishaloom_admin.orders.show', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | ✅ APPROVE RETURN
    |--------------------------------------------------------------------------
    */
    public function approveReturn($id)
    {
        $order = Order::findOrFail($id);

        if ($order->order_status !== 'return_requested') {
            return back()->with('error', 'Invalid return request.');
        }

        $order->order_status = 'return_approved';
        $order->return_approved_at = now();
        $order->save();

        // Generate a one-time coupon for this order/customer
        try {
            $couponCode = 'RTN'.strtoupper(Str::random(6));

            $coupon = new Coupon();
            $coupon->title = 'Return Credit for Order '.$order->order_number;
            $coupon->image = '';
            $coupon->coupon_code = $couponCode;
            $coupon->amount = $order->subtotal_amount ?? $order->total_amount ?? 0;
            $coupon->is_active = 1;
            $coupon->usage_limit = 1;
            $coupon->used_count = 0;
            $coupon->min_order_amount = 0;
            $coupon->save();

            // attach coupon to order (coupon_id exists)
            $order->coupon_id = $coupon->id;

            // set a helper flag to show popup if column exists
            if (\Schema::hasColumn('orders','coupon_generated')) {
                $order->coupon_generated = 1;
            }

            $order->save();

        } catch (\Exception $e) {
            // don't break admin flow if coupon fails
            \Log::error('Coupon creation failed on return approve: '.$e->getMessage());
        }

        return back()->with('success', 'Return approved successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | ❌ DECLINE RETURN
    |--------------------------------------------------------------------------
    */
    public function declineReturn(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->order_status !== 'return_requested') {
            return back()->with('error', 'Invalid return request.');
        }

        $order->order_status = 'return_declined';
        $order->return_decline_reason = $request->reason ?? 'Declined by admin';
        $order->return_declined_at = now();
        $order->save();

        return back()->with('success', 'Return declined.');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN DOWNLOAD INVOICE
    |--------------------------------------------------------------------------
    */
    public function downloadInvoice($id)
    {
        $order = Order::with([
                'orderItems',
                'address',
                'customer'
            ])
            ->findOrFail($id);

        if (!$order->invoice_number) {
            return back()->with('error', 'Invoice not generated yet.');
        }

        $pdf = Pdf::loadView('frontend.orders.invoice', compact('order'))
            ->setPaper('a4', 'portrait');

        $safeFileName = str_replace(['/', '\\'], '-', $order->invoice_number);

        return $pdf->download('Invoice-' . $safeFileName . '.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN DOWNLOAD SHIPPING LABEL
    |--------------------------------------------------------------------------
    */
    public function downloadLabel($id)
    {
        $order = Order::with([
                'orderItems',
                'address',
                'customer'
            ])
            ->findOrFail($id);

        $pdf = Pdf::loadView('frontend.orders.shipping-label', compact('order'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Shipping-Label-' . $order->order_number . '.pdf');
    }

    /*
    |------------------------------------------------------------------
    | TRACKING DETAILS PAGE (ADMIN)
    |------------------------------------------------------------------
    */
    public function trackingIndex()
    {
        $orders = Order::with('customer')
            ->latest()
            ->paginate(20);

        return view('lavishaloom_admin.orders.tracking', compact('orders'));
    }

    public function saveTracking(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'tracking_id' => 'nullable|string|max:255',
            'courier_name' => 'nullable|string|max:255',
            'tracking_url' => 'nullable|url|max:1024',
        ]);

        $order = Order::findOrFail($request->input('order_id'));
        $order->tracking_id = $request->input('tracking_id');
        $order->courier_name = $request->input('courier_name');
        $order->tracking_url = $request->input('tracking_url');
        $order->save();

        return back()->with('success', 'Tracking details saved successfully.');
    }

    /*
    |------------------------------------------------------------------
    | UPDATE TRACKING DETAILS (ADMIN)
    |------------------------------------------------------------------
    */
    public function updateTracking(Request $request, $id)
    {
        $request->validate([
            'tracking_id' => 'nullable|string|max:255',
            'courier_name' => 'nullable|string|max:255',
            'tracking_url' => 'nullable|url|max:1024',
        ]);

        $order = Order::findOrFail($id);

        $order->tracking_id = $request->input('tracking_id');
        $order->courier_name = $request->input('courier_name');
        $order->tracking_url = $request->input('tracking_url');
        $order->save();

        return back()->with('success', 'Tracking details updated.');
    }
}