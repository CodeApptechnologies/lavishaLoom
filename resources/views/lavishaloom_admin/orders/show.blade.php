@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h3>Order #{{ $order->order_number }}</h3>
<p class="text-muted">{{ optional($order->created_at)->format('d M Y') }}</p>

<hr>

<h5>Status:
<span class="badge bg-dark">
{{ ucfirst($order->order_status) }}
</span>
</h5>

<hr>

<h5>Customer Details</h5>
<p>
<strong>Name:</strong> {{ $order->customer->name ?? '-' }} <br>
<strong>Email:</strong> {{ $order->customer->email ?? '-' }}
</p>

<hr>

<h5>Tracking Details</h5>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('lavishaloom_admin.orders.tracking.update', $order->id) }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Tracking ID</label>
        <input type="text" name="tracking_id" class="form-control" value="{{ old('tracking_id', $order->tracking_id) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Courier / Partner</label>
        <input type="text" name="courier_name" class="form-control" value="{{ old('courier_name', $order->courier_name) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Tracking URL</label>
        <input type="url" name="tracking_url" class="form-control" value="{{ old('tracking_url', $order->tracking_url) }}">
    </div>

    <div class="mb-3">
        <button class="btn btn-primary">Save Tracking Details</button>
    </div>

</form>

<hr>

<h5>Items</h5>

@foreach($order->orderItems as $item)
<div class="card p-3 mb-2">
    <strong>{{ $item->product_name }}</strong><br>
    Qty: {{ $item->quantity }}<br>
    Price: ₹{{ $item->price }}
</div>
@endforeach

<hr>

<h5>Total: ₹{{ number_format($order->total_amount,2) }}</h5>

<hr>

{{-- ================= RETURN SECTION ================= --}}
@if($order->order_status == 'return_requested')

<div class="card p-4 mt-4 border-warning">

<h5 class="text-warning">Return Request</h5>

<p><strong>Reason:</strong> {{ $order->return_reason }}</p>

@if($order->return_image)
    <p><strong>Image:</strong></p>
    <img src="{{ asset('storage/'.$order->return_image) }}" 
         style="max-width:200px;border-radius:10px;">
@endif

<div class="mt-3 d-flex gap-2">

<form method="POST" action="{{ route('lavishaloom_admin.orders.return.approve',$order->id) }}">
@csrf
<button class="btn btn-success">Approve Return</button>
</form>

<form method="POST" action="{{ route('lavishaloom_admin.orders.return.decline',$order->id) }}">
@csrf
<button class="btn btn-danger">Decline Return</button>
</form>

</div>

</div>

@endif

{{-- ================= APPROVED ================= --}}
@if($order->order_status == 'return_approved')

<div class="alert alert-success mt-4">
Return Approved
</div>

@endif

{{-- ================= DECLINED ================= --}}
@if($order->order_status == 'return_declined')

<div class="alert alert-danger mt-4">
Return Declined
</div>

@endif

</div>

@endsection