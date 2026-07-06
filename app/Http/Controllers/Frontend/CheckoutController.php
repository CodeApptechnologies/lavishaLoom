<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\Coupon;

use App\Http\Controllers\LavishaloomAdmin\InvoiceController;

class CheckoutController extends Controller
{

public function index()
{
$cart=session()->get('cart',[]);

if(empty($cart)){
return redirect()->route('cart.index')
->with('error','Your cart is empty.');
}

$customer=auth('customer')->user();

$addresses=CustomerAddress::where('customer_id',$customer->id)
->latest()
->get();

$defaultAddress=$addresses->where('is_default',true)->first();

if(!$defaultAddress && $addresses->count()>0){
$defaultAddress=$addresses->first();
}

return view('frontend.checkout.index',compact(
'cart',
'customer',
'addresses',
'defaultAddress'
));
}


public function store(Request $request)
{
$cart=session()->get('cart',[]);

if(empty($cart)){
return redirect()->route('cart.index')
->with('error','Cart is empty.');
}

$request->validate([
'payment_method'=>'required|in:cod,razorpay',
'address_id'=>'required_without_all:full_name,phone,address_line1,city,state,pincode'
]);

$customer=auth('customer')->user();

DB::beginTransaction();

try{

/* ================= ADDRESS ================= */

if($request->filled('address_id')){

$address=CustomerAddress::where('id',$request->address_id)
->where('customer_id',$customer->id)
->firstOrFail();

$addressId=$address->id;

}else{

$request->validate([
'full_name'=>'required',
'phone'=>'required',
'address_line1'=>'required',
'city'=>'required',
'state'=>'required',
'pincode'=>'required',
]);

$address=CustomerAddress::create([
'customer_id'=>$customer->id,
'full_name'=>$request->full_name,
'phone'=>$request->phone,
'address_line1'=>$request->address_line1,
'address_line2'=>$request->address_line2,
'city'=>$request->city,
'state'=>$request->state,
'pincode'=>$request->pincode,
'country'=>$request->country ?? 'India',
'is_default'=>true,
]);

CustomerAddress::where('customer_id',$customer->id)
->where('id','!=',$address->id)
->update(['is_default'=>false]);

$addressId=$address->id;
}


/* ================= TOTAL ================= */

$totalAmount=0;

foreach($cart as $id=>$item){

$product=Product::findOrFail($id);

// Use COD price for COD, online price for Razorpay
$price=$request->payment_method=='cod'
? $product->cod_price
: $product->online_price;

$totalAmount += $price * $item['quantity'];

}


/* ================= COUPON (FINAL CORRECT FIX) ================= */

$discount=0;
$couponData=session('coupon');
$coupon=null;

if($couponData){

// 🔥 ALWAYS FETCH FROM DB (FINAL FIX)
$coupon = Coupon::where(
    'coupon_code',
    $couponData['code']
)->first();

/* ❌ invalid */
if(!$coupon){
session()->forget('coupon');
return back()->with('error','Invalid coupon');
}

/* ❌ already used */
if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
    return back()->with('error','Coupon already used');
}

/* ❌ inactive */
if(!$coupon->is_active){
return back()->with('error','Coupon is inactive');
}

/* ❌ expiry */
if($coupon->valid_till && now()->gt($coupon->valid_till)){
return back()->with('error','Coupon expired');
}

/* ✅ RETURN COUPON SAFE VALIDATION */

$couponAmount = (float) $coupon->amount;
$totalAmount = (float) $totalAmount;

if(
    $couponAmount > 0 &&
    $totalAmount + 0.01 < $couponAmount
){
    return back()->with(
        'error',
        'Cart total is less than coupon value'
    );
}

/* ❌ min order */
if($coupon->min_order_amount > 0 && $totalAmount < $coupon->min_order_amount){
return back()->with('error','Min ₹'.$coupon->min_order_amount.' order required');
}

/* ✅ FINAL DISCOUNT (REAL VALUE) */
$couponAmount = (float) $coupon->amount;

$discount = min($couponAmount, $totalAmount);

}


/* ================= FINAL ================= */

$finalTotal=max(0, $totalAmount-$discount);


/* ================= CREATE ORDER ================= */

$order=Order::create([
'order_number'=>'LL'.date('Y').strtoupper(Str::random(6)),
'invoice_number'=>null,
'customer_id'=>$customer->id,

/* 🔥 TOTALS */
'subtotal_amount'=>$totalAmount,
'discount_amount'=>$discount,
'total_amount'=>$finalTotal,

/* 🔥 COUPON */
'coupon_code'=>$coupon ? $coupon->coupon_code : null,

'payment_method'=>$request->payment_method === 'razorpay' ? 'online' : $request->payment_method,
'payment_gateway'=>$request->payment_method === 'razorpay' ? 'razorpay' : null,
'payment_status'=>'pending',
'order_status'=>'pending',
'address_id'=>$addressId,
]);

/* ================= INVOICE ================= */

$invoiceController=app(InvoiceController::class);
$invoiceNumber=$invoiceController->generateInvoiceNumber();

$order->update([
'invoice_number'=>$invoiceNumber
]);


/* ================= ORDER ITEMS ================= */

foreach($cart as $id=>$item){

$product=Product::with('category')->findOrFail($id);

$quantity=$item['quantity'];

$unitPrice=$request->payment_method=='cod'
? $product->cod_price
: $product->online_price;

/* ================= ORIGINAL ================= */

$originalLineTotal = $unitPrice * $quantity;

$lineDiscount = 0;

/* ================= COUPON DISTRIBUTION ================= */

if($discount > 0 && $totalAmount > 0){

    // proportional discount
    $lineDiscount = round(
        ($originalLineTotal / $totalAmount) * $discount,
        2
    );
}

/* ================= AFTER COUPON ================= */

$lineTotal = max(
    0,
    $originalLineTotal - $lineDiscount
);

/* ================= GST ================= */

$gstPercent = $product->gst_percentage ?? 0;

$gstAmount = 0;

if($gstPercent > 0){

    $gstAmount = round(
        ($lineTotal * $gstPercent) / (100 + $gstPercent),
        2
    );
}
$hsnCode=optional($product->category)->hsn_code ?? null;

OrderItem::create([
'order_id'=>$order->id,
'product_id'=>$product->id,
'product_name'=>$product->name,
'product_image' => $product->image1 ?? $product->featured_image ?? $product->image,
'product_description'=>$product->description,
'hsn_code'=>$hsnCode,
'price'=>$unitPrice,
'quantity'=>$quantity,
'gst_percent'=>$gstPercent,
'gst_amount'=>$gstAmount,
'total_price'=>$lineTotal,
]);

$product->decrement('stock_quantity',$quantity);

}


/* ================= COUPON USED ================= */

if($coupon){
    $coupon->increment('used_count');
    $coupon->is_active = 0;
    $coupon->save();
}


/* ================= CLEAR ================= */

session()->forget('cart');
session()->forget('coupon');
session()->forget('coupons');

DB::commit();

// Handle payment based on method - check BEFORE conversion to 'online'
$isRazorpay = $request->payment_method === 'razorpay';

if ($request->ajax() || $request->expectsJson()) {
    return response()->json([
        'success' => true,
        'order_id' => $order->id,
        'is_razorpay' => $isRazorpay,
        'redirect_url' => $isRazorpay
            ? route('checkout.payment', $order->id)
            : route('order.success', $order->id),
    ]);
}

if ($isRazorpay) {
    return redirect()->route('checkout.payment', $order->id);
}

return redirect()->route('order.success',$order->id);

}catch(\Exception $e){

DB::rollBack();

\Log::error('Checkout Error: ' . $e->getMessage());
\Log::error('Trace: ' . $e->getTraceAsString());

return back()->with('error','Something went wrong. Please try again. Error: ' . $e->getMessage());

}

}


public function payment($id)
{
    $order = Order::with([
        'orderItems',
        'address',
        'customer'
    ])
    ->where('customer_id', auth('customer')->id())
    ->findOrFail($id);

    if ($order->payment_status === 'paid') {
        return redirect()->route('order.success', $order->id);
    }

    if ($order->payment_gateway !== 'razorpay') {
        return redirect()->route('order.success', $order->id);
    }

    return view('frontend.checkout.payment', compact('order'));
}


public function success($id)
{
$order=Order::with([
'orderItems',
'address',
'customer'
])
->where('customer_id',auth('customer')->id())
->findOrFail($id);

return view('frontend.orders.success',compact('order'));
}


public function downloadInvoice($id)
{
$order=Order::with([
'orderItems',
'address',
'customer'
])
->where('customer_id',auth('customer')->id())
->findOrFail($id);

$pdf=Pdf::loadView('frontend.orders.invoice',compact('order'))
->setPaper('a4','portrait');

$safeFileName=str_replace(['/','\\'],'-',$order->invoice_number);

return $pdf->download('Invoice-'.$safeFileName.'.pdf');
}

}