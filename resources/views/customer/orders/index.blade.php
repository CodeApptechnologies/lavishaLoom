@extends('layouts.app')

@section('content')

<style>
.order-card {
    position: relative;
    transition: 0.3s;
}

.order-card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.return-popup {
    display: none;
    position: absolute;
    top: 1rem;
    right: 1rem;
    width: min(320px, 90%);
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 18px 20px;
    box-shadow: 0 20px 50px rgba(15, 23, 42, 0.14);
    color: #0f172a;
    z-index: 5;
}

.order-card[data-show-modal="true"]:hover .return-popup {
    display: block;
}

.return-popup__title {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.return-popup__text {
    line-height: 1.6;
    color: #475569;
}
</style>

<div class="container mt-4">

<h3 class="mb-4">My Orders</h3>

@forelse($orders as $order)

@php
    $showPopup = strtolower($order->order_status) === 'return_approved'
        && isset($order->coupon)
        && $order->coupon->is_active
        && (
            $order->coupon->usage_limit === null
            || $order->coupon->used_count < $order->coupon->usage_limit
        );
@endphp

<div class="card p-3 mb-4 shadow-sm order-card" @if($showPopup) data-show-modal="true" @endif>

    <div class="d-flex justify-content-between">
        <div>
            <strong>Order #{{ $order->order_number }}</strong><br>
            Date: {{ optional($order->created_at)->format('d M Y') }}
        </div>

        <div>
            Status:
            <span class="badge bg-dark">
                {{ ucfirst($order->order_status) }}
            </span>
            @if($showPopup)
                <span class="badge bg-info text-dark ms-2">Hover to see return popup</span>
            @endif
        </div>
    </div>

    @if($showPopup)
        <div class="return-popup">
            <div class="return-popup__title">Return Approved</div>
            <div class="return-popup__text">
                Your return has been approved. Visit My Coupons to redeem your one-time coupon.
            </div>
        </div>
    @endif

    <hr>

    <div class="mb-2">
        <strong>Items:</strong>
        <ul class="mb-2">

        @foreach($order->orderItems as $item)

            <li>
                {{ $item->product_name }}
                (Qty: {{ $item->quantity }})
            </li>

        @endforeach

        </ul>
    </div>

    <div class="mb-2">
        <strong>Total:</strong>
        ₹{{ number_format($order->total_amount,2) }}
    </div>

    <div class="mt-2 d-flex gap-2 flex-wrap">

    @if($order->invoice_available === true)

    <a href="{{ route('order.invoice',$order->id) }}"
    class="btn btn-sm btn-outline-dark">
    Download Invoice
    </a>

    @endif
    
        {{-- TRACKING BUTTON --}}
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#trackModal-{{ $order->id }}">
                Track Order
        </button>

        <!-- Tracking Modal -->
        <div class="modal fade" id="trackModal-{{ $order->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tracking for Order #{{ $order->order_number }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if($order->tracking_id || $order->courier_name || $order->tracking_url)
                                <p><strong>Courier:</strong> {{ $order->courier_name ?? 'N/A' }}</p>
                                <p><strong>Tracking ID:</strong> {{ $order->tracking_id ?? 'N/A' }}</p>
                                @if($order->tracking_url)
                                        <p><a href="{{ $order->tracking_url }}" target="_blank" class="btn btn-sm btn-primary">Open Tracking Link</a></p>
                                @endif
                        @else
                                <p class="text-muted">Tracking information not available yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    {{-- REVIEW BUTTON --}}
    @if(strtolower($order->order_status) === 'delivered')

        @foreach($order->orderItems as $item)

            @php

            $alreadyReviewed = \App\Models\Review::where('customer_id', auth('customer')->id())
                ->where('product_id', $item->product_id)
                ->where('order_id', $order->id)
                ->exists();

            @endphp

            @if(!$alreadyReviewed)

            <a href="{{ route('customer.review.form', [
                'order' => $order->id,
                'product' => $item->product_id
            ]) }}"
            class="btn btn-sm btn-dark">

            Write Review
            </a>

            @endif

        @endforeach

    @endif

</div>

</div>

@empty

<div class="card p-4">
<p>No orders found.</p>
</div>

@endforelse

</div>

@endsection