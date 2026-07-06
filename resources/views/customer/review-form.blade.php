@extends('layouts.app')

@section('content')

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow-sm border-0 rounded-4">

<div class="card-body p-4">

<h3 class="mb-4">
Write Review
</h3>

{{-- PRODUCT --}}

<div class="d-flex align-items-center mb-4">

@if($product->image1)

<img
src="{{ asset('storage/'.$product->image1) }}"
style="
width:80px;
height:80px;
object-fit:cover;
border-radius:12px;
margin-right:15px;
"
>

@endif

<div>

<h5 class="mb-1">
{{ $product->name }}
</h5>

<p class="text-muted mb-0">
Order #{{ $order->order_number }}
</p>

</div>

</div>

<form method="POST"
action="{{ route('customer.review.submit', [
    'order' => $order->id,
    'product' => $product->id
]) }}">

@csrf

{{-- RATING --}}

<div class="mb-3">

<label class="form-label fw-bold">
Rating
</label>

<select
name="rating"
class="form-control"
required
>

<option value="">Select Rating</option>

<option value="5">⭐⭐⭐⭐⭐ Excellent</option>
<option value="4">⭐⭐⭐⭐ Very Good</option>
<option value="3">⭐⭐⭐ Good</option>
<option value="2">⭐⭐ Average</option>
<option value="1">⭐ Poor</option>

</select>

</div>

{{-- REVIEW --}}

<div class="mb-4">

<label class="form-label fw-bold">
Review
</label>

<textarea
name="review"
rows="5"
class="form-control"
placeholder="Write your experience..."
></textarea>

</div>

<button type="submit"
class="btn btn-dark w-100">

Submit Review

</button>

</form>

</div>

</div>

</div>

</div>

</div>

@endsection