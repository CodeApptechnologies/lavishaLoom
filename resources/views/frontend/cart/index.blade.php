@extends('layouts.app')

@section('content')

<div class="container py-5">

<h3 class="mb-4 fw-semibold">Your Shopping Cart</h3>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
{{ session('error') }}
</div>
@endif

@if($cart && count($cart) > 0)

<div class="card shadow-sm border-0">
<div class="card-body p-0">

<table class="table align-middle mb-0">

<thead class="table-light">
<tr>
<th>Product</th>
<th width="140">Price</th>
<th width="200">Qty</th>
<th width="150">Total</th>
<th width="100">Action</th>
</tr>
</thead>

<tbody>

@php $grandTotal = 0; @endphp

@foreach($cart as $id => $item)

@php
$product = \App\Models\Product::find($id);

$unitPrice = $item['unit_price'] ?? ($product->final_price ?? 0);
$total = $unitPrice * $item['quantity'];
$grandTotal += $total;

$mrp = $product->product_cost ?? 0;

/* 🔥 coupon validation */
$coupon = session('coupon');
$isValidCoupon = false;

if($coupon){
    $isValidCoupon = true;

    if(!empty($coupon['product_id']) && $coupon['product_id'] != $id){
        $isValidCoupon = false;
    }

    if(!empty($coupon['category_id']) && $product && $product->category_id != $coupon['category_id']){
        $isValidCoupon = false;
    }
}
@endphp

<tr>

<td>
<div class="d-flex align-items-center">

<img src="{{ asset('storage/' . $item['image']) }}"
width="70"
height="70"
class="rounded me-3"
style="object-fit:cover;">

<div>
<strong>{{ $item['name'] }}</strong><br>

@if($mrp > $unitPrice)
<small class="text-muted text-decoration-line-through">
₹ {{ number_format($mrp,2) }}
</small><br>

<small class="text-success">
You Save ₹ {{ number_format($mrp - $unitPrice,2) }}
</small>
@endif

<br>
<small class="text-muted">Inclusive of GST</small>

@if($coupon)

@php
$productDiscount = 0;

if($isValidCoupon && isset($coupon['amount'])){
    $productDiscount = $coupon['amount']; // show only once
}
@endphp

<div class="mt-1">
<span class="badge {{ $isValidCoupon ? 'bg-success' : 'bg-warning text-dark' }}">
{{ $coupon['code'] }}

@if($isValidCoupon)
 (Save ₹{{ number_format($productDiscount,2) }})
@else
 (Not applicable)
@endif

</span>
</div>

@endif

@if(!$coupon || !$isValidCoupon)

@if(!empty($coupons) && count($coupons) > 0)

<div class="mt-2">

@foreach($coupons as $c)

@php
$productId = is_array($c) ? ($c['product_id'] ?? null) : $c->product_id;
$categoryId = is_array($c) ? ($c['category_id'] ?? null) : $c->category_id;
$code = is_array($c) ? $c['code'] : $c->coupon_code;

$canApply = true;

if($productId && $productId != $id){
    $canApply = false;
}

if($categoryId && $product && $product->category_id != $categoryId){
    $canApply = false;
}
@endphp

@if($canApply)

<button type="button"
class="btn btn-sm btn-outline-success mt-1 apply-product-coupon"
data-code="{{ $code }}">
Apply {{ $code }}
</button>

@endif

@endforeach

</div>

@endif

@endif

</div>
</div>
</td>

<td>₹ {{ number_format($unitPrice,2) }}</td>

<td>
<form method="POST" action="{{ route('cart.update',$id) }}">
@csrf

<div class="d-flex align-items-center">

<button type="button" class="btn btn-outline-secondary btn-sm" onclick="decreaseQty(this)">-</button>

<input type="number"
name="quantity"
value="{{ $item['quantity'] }}"
min="1"
class="form-control text-center mx-2"
style="width:70px;"
onchange="this.form.submit()">

<button type="button" class="btn btn-outline-secondary btn-sm" onclick="increaseQty(this)">+</button>

</div>

</form>
</td>

<td>₹ {{ number_format($total,2) }}</td>

<td>
<form method="POST" action="{{ route('cart.remove',$id) }}">
@csrf
<button class="btn btn-sm btn-danger">Remove</button>
</form>
</td>

</tr>

@endforeach

</tbody>

</table>

</div>
</div>

{{-- COUPON SECTION --}}
<div class="card mt-4 shadow-sm border-0">
<div class="card-body">

<h5 class="mb-3">Apply Coupon</h5>

@if(isset($availableCoupons) && $availableCoupons->isNotEmpty())
<div class="mb-3">
    <div class="text-muted mb-2">Your active coupons</div>
    <div class="d-flex flex-wrap gap-2">
        @foreach($availableCoupons as $couponItem)
            <form method="POST" action="{{ route('cart.applyCoupon') }}" class="d-inline">
                @csrf
                <input type="hidden" name="coupon_code" value="{{ $couponItem->coupon_code }}">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    {{ $couponItem->coupon_code }}
                    @if($couponItem->amount)
                        - ₹{{ number_format($couponItem->amount, 2) }}
                    @elseif($couponItem->discount_percent)
                        - {{ $couponItem->discount_percent }}%
                    @endif
                </button>
            </form>
        @endforeach
    </div>
</div>
@endif

@if(session()->has('coupon'))

<div class="alert alert-success d-flex justify-content-between align-items-center">

<div>
Coupon Applied: <strong>{{ session('coupon.code') }}</strong>
</div>

<form action="{{ route('cart.removeCoupon') }}" method="POST">
@csrf
<button class="btn btn-sm btn-danger">Remove</button>
</form>

</div>

@else

<form method="POST" action="{{ route('cart.applyCoupon') }}" id="coupon-form">
@csrf

<div class="input-group">
<input type="text" name="coupon_code" class="form-control" placeholder="Enter Coupon Code">
<button class="btn btn-dark">Apply</button>
</div>

</form>

@endif

</div>
</div>

{{-- TOTAL --}}
@php
$discount = 0;

$singleCoupon = session('coupon');
$multiCoupons = session('coupons', []);

$products = \App\Models\Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

/* ================= MULTI COUPON ================= */
if(!$singleCoupon){

    foreach($multiCoupons as $c){

        foreach($cart as $id => $item){

            $product = $products[$id] ?? null;
            $unitPrice = $item['unit_price'] ?? ($product->final_price ?? 0);
            $itemTotal = $unitPrice * $item['quantity'];

            $isValid = true;

            if(!empty($c['product_id']) && $c['product_id'] != $id){
                $isValid = false;
            }

            if(!empty($c['category_id']) && $product && $product->category_id != $c['category_id']){
                $isValid = false;
            }

            if($isValid){
                $discount += ($itemTotal * ($c['discount_percent'] ?? 0)) / 100;
            }
        }
    }
}

/* ================= SINGLE COUPON ================= */
if($singleCoupon){

    $flatDiscount = $singleCoupon['amount'] ?? 0;

    $discount += min($flatDiscount, $grandTotal);
}
$finalTotal = max(0, $grandTotal - $discount);
@endphp

<div class="mt-4 text-end">

<p>Subtotal: <strong>₹ {{ number_format($grandTotal,2) }}</strong></p>

@if($discount > 0)
<p class="text-success">Coupon Discount: - ₹ {{ number_format($discount,2) }}</p>
@endif

<h4>Final Total: <strong>₹ {{ number_format($finalTotal,2) }}</strong></h4>

<a href="{{ route('checkout.index') }}" class="btn btn-dark mt-3">
Proceed to Checkout
</a>

</div>

@if(isset($similarProducts) && $similarProducts->isNotEmpty())

<h3 class="section-title mt-5">
Similar Products
</h3>

<div class="row g-4 amazon-grid mb-5">
    @foreach($similarProducts as $product)
        @include('frontend.products.partials.product-card', ['product' => $product])
    @endforeach
</div>

@endif

@else

<div class="card shadow-sm border-0">
<div class="card-body text-center py-5">
<h5>Your cart is empty.</h5>
<a href="{{ route('home') }}" class="btn btn-dark mt-3">Continue Shopping</a>
</div>
</div>

@endif

</div>

<script>
document.querySelectorAll('.apply-product-coupon').forEach(btn => {
btn.addEventListener('click', function () {

let code = this.dataset.code;

let form = document.createElement('form');
form.method = 'POST';
form.action = "{{ route('cart.applyCoupon') }}";

let csrf = document.createElement('input');
csrf.type = 'hidden';
csrf.name = '_token';
csrf.value = "{{ csrf_token() }}";

let couponInput = document.createElement('input');
couponInput.type = 'hidden';
couponInput.name = 'coupon_code';
couponInput.value = code;

form.appendChild(csrf);
form.appendChild(couponInput);

document.body.appendChild(form);
form.submit();

});
});

function increaseQty(btn){
let input = btn.parentElement.querySelector('input');
input.value = parseInt(input.value) + 1;
input.form.submit();
}

function decreaseQty(btn){
let input = btn.parentElement.querySelector('input');
if(parseInt(input.value) > 1){
input.value = parseInt(input.value) - 1;
input.form.submit();
}
}
</script>

@endsection