@extends('layouts.app')

@section('content')

<style>
.success-container {
max-width:1100px;
margin:40px auto;
}

.success-card {
background:#fff;
padding:35px;
border-radius:15px;
box-shadow:0 10px 40px rgba(0,0,0,0.08);
}

.success-icon {
width:80px;
height:80px;
background:#28a745;
color:#fff;
font-size:40px;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
margin:auto;
}

.order-box {
background:#f8f9fa;
padding:20px;
border-radius:12px;
margin-top:15px;
}

.btn-premium {
padding:10px 25px;
border-radius:8px;
font-weight:600;
}
</style>

<div class="success-container">

<div class="success-card text-center">

<div class="success-icon mb-3">
✓
</div>

<h2 class="text-success">Order Placed Successfully!</h2>

<p class="text-muted">
Thank you for shopping with Lavishaloom.
</p>

<hr>

<div class="row text-start mt-4">

<div class="col-md-6">

<h5>Order Details</h5>

<div class="order-box">

<p><strong>Order Number:</strong> {{ $order->order_number }}</p>

<p>
<strong>Total Amount:</strong>
₹{{ number_format($order->total_amount,2) }}
</p>

<p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>

<p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>

<p><strong>Order Status:</strong> {{ ucfirst($order->order_status) }}</p>

</div>

</div>


<div class="col-md-6">

<h5>Delivery Address</h5>

<div class="order-box">

<p><strong>{{ $order->address->full_name }}</strong></p>

<p>{{ $order->address->address_line1 }}</p>

<p>{{ $order->address->address_line2 }}</p>

<p>{{ $order->address->city }}, {{ $order->address->state }}</p>

<p>{{ $order->address->pincode }}</p>

<p>{{ $order->address->country }}</p>

<p>Phone: {{ $order->address->phone }}</p>

</div>

</div>

</div>

<hr>

<h5 class="text-start">Ordered Items</h5>

<div class="table-responsive mt-3">

<table class="table table-bordered align-middle">

<thead class="table-light">

<tr>
<th>Product</th>
<th width="120">Price</th>
<th width="80">Qty</th>
<th width="120">Total</th>
</tr>

</thead>

<tbody>

@php
$subTotal = 0;
@endphp

@foreach($order->orderItems as $item)

@php
$subTotal += $item->total_price;
@endphp

<tr>

<td>{{ $item->product_name }}</td>

<td>₹{{ number_format($item->price,2) }}</td>

<td>{{ $item->quantity }}</td>

<td>₹{{ number_format($item->total_price,2) }}</td>

</tr>

@endforeach

</tbody>

</table>

</div>


{{-- TOTAL SUMMARY --}}

<div class="mt-4 text-end">

@php
$finalTotal = $order->total_amount;
@endphp

<p>
<strong>Items Total:</strong>
₹{{ number_format($subTotal,2) }}
</p>

@if($subTotal > $finalTotal)

<p class="text-success">

<strong>Coupon Discount:</strong>

- ₹{{ number_format($subTotal - $finalTotal,2) }}

</p>

@endif


<h4>

<strong>Final Amount Paid:</strong>

₹{{ number_format($finalTotal,2) }}

</h4>

</div>


<div class="mt-4 d-flex justify-content-center gap-3 flex-wrap">

<a href="{{ route('order.invoice',$order->id) }}"
class="btn btn-dark btn-premium">
Download Invoice
</a>

<a href="{{ route('home') }}"
class="btn btn-success btn-premium">
Continue Shopping
</a>

</div>

</div>

</div>

@endsection