@extends('layouts.app')
@php
use Illuminate\Support\Str;
@endphp

@section('content')

<style>

/* ================= BACKGROUND ================= */

body{
    background:linear-gradient(135deg,#f4f6fb,#eef2f7);
    font-family:'Inter',sans-serif;
}

/* ===== MOBILE SIDEBAR ===== */

.mobile-toggle{
    display:none;
    margin-bottom:15px;
}

@media(max-width:992px){
    .account-wrapper{
        flex-direction:column;
    }
    .account-sidebar{
        display:none;
        width:100%;
    }
    .account-sidebar.active{
        display:block;
    }
    .mobile-toggle{
        display:block;
    }
}

/* ================= ACCOUNT SIDEBAR ================= */

.account-wrapper{
    display:flex;
    gap:30px;
}

.account-sidebar{
    width:250px;
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 12px 35px rgba(0,0,0,0.07);
    height:fit-content;
}

.sidebar-user{
    margin-bottom:25px;
    padding-bottom:15px;
    border-bottom:1px solid #eee;
}

.sidebar-user-name{
    font-weight:800;
    font-size:22px;
    color:#111;
    line-height:1.2;
}

.account-sidebar a{
    display:block;
    padding:12px 18px;
    border-radius:12px;
    margin-bottom:10px;
    text-decoration:none;
    font-weight:500;
    color:#333;
    transition:.3s;
    cursor:pointer;
}

.account-sidebar button{
    display:block;
    padding:12px 18px;
    border-radius:12px;
    margin-bottom:10px;
    font-weight:500;
    cursor:pointer;
    background:none;
    border:none;
    width:100%;
    text-align:left;
    transition:.3s;
}

.logout-btn{
    margin-top:20px;
    border:1px solid #dc2626;
    color:#dc2626;
}

.logout-btn:hover{
    background:#dc2626;
    color:#fff;
}

.account-sidebar a.active,
.account-sidebar a:hover,
.account-sidebar button:hover{
    background:#111 !important;
    color:#fff !important;
}

.account-sidebar a.active *,
.account-sidebar a:hover *{
    color:#fff !important;
}

.account-content{
    flex:1;
}

.tab-section{
    display:none;
}

.tab-section.active{
    display:block;
}

/* ================= ORDER CARD ================= */

.saas-card{
    background:#fff;
    border-radius:18px;
    padding:25px;
    margin-bottom:20px;
    box-shadow:0 12px 35px rgba(0,0,0,0.06);
    transition:.3s;
    cursor:pointer;
}

.saas-card:hover{
    transform:translateY(-5px);
    box-shadow:0 25px 65px rgba(0,0,0,0.12);
}

.order-id{font-weight:600;}
.order-meta{font-size:13px;color:#777;}
.order-total{font-weight:700;font-size:16px;}

/* ================= STATUS BADGE ================= */

.status-pill{
    padding:8px 18px;
    border-radius:50px;
    font-size:12px;
    font-weight:700;
    letter-spacing:.5px;
    text-transform:uppercase;
    display:inline-flex;
    align-items:center;
    color:#fff;
}

.status-delivered{ background:linear-gradient(135deg,#16a34a,#22c55e); }
.status-pending{ background:linear-gradient(135deg,#f97316,#fb923c); }
.status-processing{ background:linear-gradient(135deg,#2563eb,#3b82f6); }
.status-cancelled{ background:linear-gradient(135deg,#dc2626,#ef4444); }

/* ================= DRAWER ================= */

.drawer-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45);
    backdrop-filter:blur(5px);
    opacity:0;
    visibility:hidden;
    transition:.3s;
    z-index:999;
}

.drawer-overlay.active{
    opacity:1;
    visibility:visible;
}

.drawer{
    position:fixed;
    top:0;
    right:-760px;
    width:760px;
    height:100%;
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(35px);
    border-left:1px solid rgba(255,255,255,0.5);
    box-shadow:-25px 0 80px rgba(0,0,0,0.18);
    padding:50px;
    overflow-y:auto;
    transition:.45s cubic-bezier(.19,1,.22,1);
    z-index:1000;
}

.drawer.active{
    right:0;
}

.drawer-close{
    font-size:26px;
    cursor:pointer;
    float:right;
}

/* ================= DRAWER STATUS ================= */

.drawer-status-badge{
    padding:10px 22px;
    border-radius:50px;
    font-size:13px;
    font-weight:700;
    text-transform:uppercase;
    color:#fff;
    display:inline-block;
    margin:15px 0 25px;
}

.ds-delivered{ background:linear-gradient(135deg,#16a34a,#22c55e); }
.ds-pending{ background:linear-gradient(135deg,#f97316,#fb923c); }
.ds-processing{ background:linear-gradient(135deg,#2563eb,#3b82f6); }
.ds-cancelled{ background:linear-gradient(135deg,#dc2626,#ef4444); }

/* ================= TIMELINE (NEW 🔥) ================= */

.order-timeline{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin:30px 0 10px;
    position:relative;
}

.order-timeline::before{
    content:'';
    position:absolute;
    top:18px;
    left:0;
    width:100%;
    height:3px;
    background:#ddd;
    z-index:0;
}

.timeline-step{
    position:relative;
    text-align:center;
    flex:1;
    z-index:1;
}

.timeline-step .circle{
    width:14px;
    height:14px;
    background:#ccc;
    border-radius:50%;
    margin:0 auto 8px;
    transition:.3s;
}

.timeline-step.active .circle{
    background:#111;
    transform:scale(1.2);
}

.timeline-step.cancelled .circle{
    background:#dc2626;
}

.timeline-step .label{
    font-size:12px;
    color:#666;
}

.timeline-step.active .label{
    color:#000;
    font-weight:600;
}

/* ================= PRODUCT CARD ================= */

.product-row{
    display:flex;
    gap:25px;
    padding:25px;
    margin-top:20px;
    border-radius:18px;
    background:#fff;
    box-shadow:0 12px 35px rgba(0,0,0,0.08);
    transition:.25s;
}

.product-row:hover{
    transform:translateY(-2px);
    box-shadow:0 20px 55px rgba(0,0,0,0.12);
}

.product-img{
    width:140px;
    height:140px;
    border-radius:18px;
    object-fit:cover;
    box-shadow:0 18px 40px rgba(0,0,0,0.15);

    will-change: transform;
    backface-visibility: hidden;
}

.product-name{font-weight:600;font-size:18px;}
.product-meta{font-size:14px;color:#777;margin-top:6px;}
.product-description{font-size:14px;margin-top:12px;color:#555;line-height:1.8;}
.product-description p{margin:0 0 .85rem;}
.product-description strong{display:block;margin-bottom:.5rem;font-size:15px;color:#111;}
.product-description-list{margin:0.75rem 0 0 1.2rem;padding-left:0;}
.product-description-list li{margin-bottom:.4rem;}
.product-price{font-weight:700;margin-top:12px;font-size:16px;}

/* ================= ACTION BUTTONS ================= */

.action-group{
    margin-top:25px;
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

.btn-cancel,
.btn-return,
.btn-exchange{
    border-radius:30px;
    padding:8px 20px;
    background:#fff;
}

.btn-cancel{ border:1px solid #dc2626; color:#dc2626; }
.btn-return{ border:1px solid #f59e0b; color:#f59e0b; }
.btn-exchange{ border:1px solid #3b82f6; color:#3b82f6; }

/* ================= INVOICE BUTTON ================= */

.btn-invoice{
    background:linear-gradient(135deg,#111,#000);
    color:#fff;
    padding:12px 28px;
    border-radius:40px;
    text-decoration:none;
    font-weight:600;
    letter-spacing:.3px;
    box-shadow:0 8px 25px rgba(0,0,0,0.25);
    transition:.25s;
}

.btn-invoice:hover{
    transform:translateY(-1px);
    box-shadow:0 15px 40px rgba(0,0,0,0.35);
}

/* ================= PAGINATION ================= */

.pagination{
    display:flex;
    justify-content:center;
}

.coupon-popup{
    display:none;
    position:fixed;
    top:50%;
    left:50%;
    transform:translate(-50%, -50%);
    width:min(420px, 90%);
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:#fff;
    padding:24px 26px;
    border-radius:22px;
    box-shadow:0 30px 80px rgba(0,0,0,0.35);
    z-index:9999;
    border:1px solid rgba(255,255,255,0.12);
    backdrop-filter:blur(12px);
}

.saas-card:hover .coupon-popup{
    display:block !important;
}

.saas-card:hover .coupon-popup{
    transform:translate(-50%, -50%) scale(1.02);
    transition:all 0.25s ease;
}
.star-rating{
display:flex;
flex-direction:row-reverse;
justify-content:flex-end;
gap:4px;
}

.star-rating input{
display:none;
}

.star-rating label{
font-size:32px;
color:#d1d5db;
cursor:pointer;
transition:.2s;
}

.star-rating input:checked ~ label{
color:#facc15;
}

.star-rating label:hover,
.star-rating label:hover ~ label{
color:#facc15;
}
</style>

<div class="container mt-5 mb-5" id="dashboardContent">

<button class="btn btn-dark mobile-toggle" onclick="toggleSidebar()">
☰ Account Menu
</button>

<div class="account-wrapper">

<div class="account-sidebar" id="sidebar">
    

    <div class="sidebar-user">
        <div class="sidebar-user-name">
            Hi, {{ auth('customer')->user()->name }}
        </div>
    </div>

    <a onclick="switchTab('orders')" class="active" id="orders-link">My Orders</a>
    <a onclick="switchTab('tracking')" id="tracking-link">Order Tracking</a>
    <a onclick="switchTab('addresses')" id="addresses-link">Manage Addresses</a>
    <a onclick="switchTab('coupons')" id="coupons-link">My Coupons</a>

    <form method="POST" action="{{ route('customer.logout') }}">
        @csrf
        <button type="submit" class="logout-btn">
            Logout
        </button>
    </form>
</div>

<div class="account-content">

{{-- ================= ORDERS SECTION ================= --}}
<div id="orders-section" class="tab-section active">
<h4 class="mb-4 fw-semibold">My Orders</h4>

<div id="ordersLiveContainer">

@forelse($orders as $order)

@php 
$currentStatus = strtolower(trim($order->order_status));

$showInvoice = false;

if(in_array($currentStatus,['delivered','successful'])){
    $showInvoice = true;
}
@endphp

{{-- 🔥 CARD (UPDATED WITH POPUP SUPPORT) --}}
<div class="saas-card" style="position:relative; overflow:visible;" onclick="openDrawer({{ $order->id }})">

    {{-- 🔥 POPUP (NEW ADDITION - SAFE) --}}
    @if($currentStatus === 'return_approved' && isset($order->coupon) && $order->coupon->is_active && ($order->coupon->usage_limit === null || $order->coupon->used_count < $order->coupon->usage_limit))
    <div class="coupon-popup">

    <!-- 🔥 HEADER -->
    <div style="
        font-weight:700;
        font-size:15px;
        margin-bottom:8px;
        display:flex;
        align-items:center;
        gap:6px;
    ">
        🎉 Return Approved
    </div>

    <!-- 🔥 DESCRIPTION -->
    <div style="
        font-size:12.5px;
        line-height:1.6;
        opacity:0.9;
    ">
        Your refund has been successfully converted into a coupon.
        <br>
        Don’t forget to use it on your next purchase!
    </div>

    <!-- 🔥 CTA BUTTON -->
    <div style="
        margin-top:12px;
        padding:8px 14px;
        background:linear-gradient(135deg,#22c55e,#4ade80);
        color:#052e16;
        font-weight:700;
        font-size:12.5px;
        border-radius:8px;
        display:inline-block;
        box-shadow:0 6px 15px rgba(34,197,94,0.4);
        letter-spacing:.3px;
    ">
        Visit My Coupons Section →
    </div>

</div>
    @endif

<div class="d-flex justify-content-between align-items-center">

<div>
<div class="order-id">Order #{{ $order->order_number }}</div>
<div class="order-meta">{{ optional($order->created_at)->format('d M Y') }}</div>
</div>

<div class="d-flex align-items-center gap-3">
<div class="order-total">₹{{ number_format($order->total_amount,2) }}</div>

<span class="status-pill

@if($currentStatus == 'return_requested') status-pending
@elseif($currentStatus == 'return_approved') status-delivered
@elseif($currentStatus == 'return_declined') status-cancelled

@elseif(in_array($currentStatus,['delivered','successful'])) status-delivered
@elseif(in_array($currentStatus,['pending','order placed'])) status-pending
@elseif(in_array($currentStatus,['processing','confirmed','shipped'])) status-processing
@elseif($currentStatus=='cancelled') status-cancelled

@endif
">

@if($currentStatus == 'return_requested')
    Return Placed

@elseif($currentStatus == 'return_approved')
    Return Approved

@elseif($currentStatus == 'return_declined')
    Return Declined

@else
    @if($currentStatus == 'return_requested')
    Return Placed
@elseif($currentStatus == 'return_approved')
    Return Approved
@elseif($currentStatus == 'return_declined')
    Return Declined
@else
    {{ ucfirst($order->order_status) }}
@endif
@endif

</span>

</div>
</div>
</div>

<div class="drawer-overlay" id="overlay{{ $order->id }}" onclick="closeDrawer({{ $order->id }})"></div>

<div class="drawer" id="drawer{{ $order->id }}">
<div class="drawer-close" onclick="closeDrawer({{ $order->id }})">&times;</div>

<h4>Order #{{ $order->order_number }}</h4>
<p class="text-muted">{{ optional($order->created_at)->format('d M Y') }}</p>

<span class="drawer-status-badge
@if(in_array($currentStatus,['delivered','successful'])) ds-delivered
@elseif(in_array($currentStatus,['pending','order placed'])) ds-pending
@elseif(in_array($currentStatus,['processing','confirmed','shipped'])) ds-processing
@elseif($currentStatus=='cancelled') ds-cancelled
@endif">
@if($currentStatus == 'return_requested')
    Return Placed
@elseif($currentStatus == 'return_approved')
    Return Approved
@elseif($currentStatus == 'return_declined')
    Return Declined
@else
    {{ ucfirst($order->order_status) }}
@endif
</span>

@php
$reviewedProductIds = \App\Models\Review::where('customer_id', auth('customer')->id())
    ->where('order_id', $order->id)
    ->pluck('product_id')
    ->toArray();

$hasAnyReview = \App\Models\Review::where('customer_id', auth('customer')->id())
    ->where('order_id', $order->id)
    ->exists();

$reviewableItems = $order->orderItems->filter(function ($item) use ($currentStatus, $reviewedProductIds) {
    return in_array($currentStatus, ['delivered','successful'])
        && !in_array($item->product_id, $reviewedProductIds);
});

$returnExpiry = null;
$canRequestReturn = false;
if (in_array($currentStatus, ['delivered','successful']) && ! $hasAnyReview && !empty($order->delivered_at)) {
    $returnExpiry = \Carbon\Carbon::parse($order->delivered_at)->addDays(7);
    $canRequestReturn = now()->lessThanOrEqualTo($returnExpiry);
}
@endphp

@if($reviewableItems->isNotEmpty())
<form method="POST" action="{{ route('customer.review.submit', ['order' => $order->id]) }}">
    @csrf
@endif

@foreach($order->orderItems as $item)
<div class="product-row">
@php

$imagePath = null;

/**
 * Helper closure to check candidate path on disk/public and on filesystem public/storage
 */
$existsPublic = function ($candidate) {
    if (empty($candidate)) return false;
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($candidate)) {
        return true;
    }
    if (file_exists(public_path('storage/' . $candidate))) {
        return true;
    }
    if (file_exists(storage_path('app/public/' . $candidate))) {
        return true;
    }
    return false;
};

if (!empty($item->product_image) && $existsPublic($item->product_image)) {
    $imagePath = asset('storage/' . $item->product_image);
}

if (!$imagePath && !empty($item->product?->image1) && $existsPublic($item->product->image1)) {
    $imagePath = asset('storage/' . $item->product->image1);
}

if (!$imagePath && !empty($item->product?->featured_image) && $existsPublic($item->product->featured_image)) {
    $imagePath = asset('storage/' . $item->product->featured_image);
}

if (!$imagePath && !empty($item->product?->image) && $existsPublic($item->product->image)) {
    $imagePath = asset('storage/' . $item->product->image);
}

if (!$imagePath) {
    // As a last resort, try product_image even if Storage reported missing (handles edge cases)
    if (!empty($item->product_image)) {
        $imagePath = asset('storage/' . $item->product_image);
    } elseif (!empty($item->product?->image1)) {
        $imagePath = asset('storage/' . $item->product->image1);
    } else {
        $imagePath = asset('images/logo.png');
    }
}

// prepare a JS-safe fallback that prefers product->image1, then order's product_image, then logo
$fallbackImage = null;
if (!empty($item->product?->image1) && $existsPublic($item->product->image1)) {
    $fallbackImage = asset('storage/' . $item->product->image1);
} elseif (!empty($item->product_image) && $existsPublic($item->product_image)) {
    $fallbackImage = asset('storage/' . $item->product_image);
} else {
    $fallbackImage = asset('images/logo.png');
}

@endphp

<img 
src="{{ $imagePath }}"
class="product-img"
alt="{{ $item->product_name }}"
loading="eager"
decoding="async"
draggable="false"
onerror="this.onerror=null;this.src={{ json_encode($fallbackImage) }}"
>

<div style="flex:1;">
@if(config('app.debug'))
    
@endif
<div class="product-name">{{ $item->product_name }}</div>
<div class="product-meta">Qty: {{ $item->quantity }}</div>
@php
    $rawDescription = $item->product_description ?? 'No description available.';
    $safeDescription = e($rawDescription);

    $safeDescription = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $safeDescription);
    $lines = preg_split('/\r\n|\r|\n/', $safeDescription);
    $formattedDescription = '';
    $inList = false;

    foreach ($lines as $line) {
        $trimmed = trim($line);

        if (preg_match('/^[\*\-]\s+(.*)$/', $trimmed, $matches)) {
            if (! $inList) {
                $formattedDescription .= '<ul class="product-description-list">';
                $inList = true;
            }
            $formattedDescription .= '<li>' . $matches[1] . '</li>';
            continue;
        }

        if ($inList) {
            $formattedDescription .= '</ul>';
            $inList = false;
        }

        if ($trimmed !== '') {
            $formattedDescription .= '<p>' . $trimmed . '</p>';
        }
    }

    if ($inList) {
        $formattedDescription .= '</ul>';
    }
@endphp
<div class="product-description">{!! $formattedDescription !!}</div>
<div class="product-price">₹{{ number_format($item->price,2) }}</div>
{{-- ================= REVIEW BUTTON ================= --}}

@php
$alreadyReviewed = \App\Models\Review::where('customer_id', auth('customer')->id())
    ->where('product_id', $item->product_id)
    ->where('order_id', $order->id)
    ->exists();
@endphp

@if(
    in_array($currentStatus,['delivered','successful'])
    && !$alreadyReviewed
)

    <input type="hidden"
           name="product_ids[]"
           value="{{ $item->product_id }}">

    <div class="mb-3">

    <label class="fw-semibold mb-2 d-block">
        Rating
    </label>

    <div class="star-rating">

        <input type="radio" name="rating[{{ $item->product_id }}]" value="5" id="star5{{ $item->id }}" required>
        <label for="star5{{ $item->id }}">★</label>

        <input type="radio" name="rating[{{ $item->product_id }}]" value="4" id="star4{{ $item->id }}">
        <label for="star4{{ $item->id }}">★</label>

        <input type="radio" name="rating[{{ $item->product_id }}]" value="3" id="star3{{ $item->id }}">
        <label for="star3{{ $item->product_id }}">★</label>

        <input type="radio" name="rating[{{ $item->product_id }}]" value="2" id="star2{{ $item->id }}">
        <label for="star2{{ $item->product_id }}">★</label>

        <input type="radio" name="rating[{{ $item->product_id }}]" value="1" id="star1{{ $item->id }}">
        <label for="star1{{ $item->product_id }}">★</label>

    </div>

</div>

    <div class="mb-2">

        <textarea
            name="review[{{ $item->product_id }}]"
            class="form-control"
            rows="3"
            placeholder="Write your review..."
        ></textarea>

    </div>

@elseif($alreadyReviewed)

<div class="mt-3 d-flex align-items-center gap-2">

    <span class="badge bg-success">
        Review Submitted
    </span>

</div>

@endif
</div>
</div>
@endforeach

@if($reviewableItems->isNotEmpty())
    <div class="text-end mt-4">
        <button type="submit" class="btn btn-dark">
            Submit All Reviews
        </button>
    </div>
</form>
@endif

<div class="action-group">

@if(in_array($currentStatus,['pending','order placed']))
<form method="POST" action="{{ route('customer.orders.cancel',$order->id) }}">
@csrf
<button type="submit" class="btn-cancel">Cancel Order</button>
</form>
@endif

@if($canRequestReturn)
<a href="{{ route('customer.orders.return.form',$order->id) }}"
   class="btn-return">
   Return
</a>
@endif

@if($showInvoice)
<a href="{{ route('order.invoice',$order->id) }}" class="btn-invoice">
Download Invoice
</a>
@endif

</div>
</div>

@empty
<p>No orders yet.</p>
@endforelse

</div>

@if(method_exists($orders,'hasPages') && $orders->hasPages())
<div class="mt-4">
{{ $orders->links() }}
</div>
@endif

</div>

{{-- ================= TRACKING SECTION ================= --}}
<div id="tracking-section" class="tab-section">
    <h4 class="mb-4 fw-semibold">Order Tracking</h4>

    @if($orders->isEmpty())
        <p>No orders available yet.</p>
    @else
        @foreach($orders as $order)
            <div class="saas-card mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="order-id">Order #{{ $order->order_number }}</div>
                        <div class="order-meta">{{ optional($order->created_at)->format('d M Y') }}</div>
                    </div>
                    <span class="status-pill">
                        {{ ucfirst($order->order_status) }}
                    </span>
                </div>

                <div class="row gx-3 gy-2">
                    <div class="col-md-4">
                        <strong>Courier</strong>
                        <p>{{ $order->courier_name ?: 'Not available' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Tracking ID</strong>
                        <p>{{ $order->tracking_id ?: 'Not available' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Tracking Link</strong>
                        @if($order->tracking_url)
                            <p><a href="{{ $order->tracking_url }}" target="_blank">Open link</a></p>
                        @else
                            <p>Not available</p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @endif

</div>

{{-- ================= COUPONS SECTION (FINAL FIXED 🔥) ================= --}}
<div id="coupons-section" class="tab-section">

<h4 class="mb-4 fw-semibold">My Coupons</h4>

@if(isset($coupons) && $coupons->isNotEmpty())

<div class="row g-4">

@foreach($coupons as $coupon)

<div class="col-md-6">
<div class="saas-card" style="cursor:default;">

<div class="d-flex justify-content-between align-items-center">

<div>
<div style="font-weight:600;font-size:16px;">
{{ $coupon->title ?? 'Return Coupon' }}
</div>

<div style="font-size:13px;color:#777;margin-top:5px;">
Valid till: 
@if(!empty($coupon->end_date))
    {{ \Carbon\Carbon::parse($coupon->end_date)->format('d M Y') }}
@else
    No Expiry
@endif
</div>
</div>

<span class="status-pill status-delivered">
ACTIVE
</span>

</div>

<hr>

<div class="d-flex justify-content-between align-items-center">

<div>
<div style="font-size:14px;color:#555;">Coupon Code</div>
<div style="font-weight:700;font-size:18px;">
{{ $coupon->coupon_code }}
</div>
</div>

<button class="btn btn-dark btn-sm"
onclick="copyCoupon('{{ $coupon->coupon_code }}')">
Copy
</button>

</div>

{{-- 🔥 COUPON VALUE --}}
@php
    $couponAmount = $coupon->amount ?? $coupon->min_order_amount ?? 0;
@endphp
@if($couponAmount > 0)
<div style="margin-top:15px;padding:12px 15px;background:#f8fafc;border-radius:12px;">
    <div style="font-size:13px;color:#666;">Coupon Value</div>
    <div style="font-weight:700;font-size:18px;color:#16a34a;">
        ₹{{ number_format($couponAmount, 2) }}
    </div>
</div>
@endif

</div>
</div>

@endforeach

</div>

@else

<div class="saas-card text-center">
<p class="mb-0">No coupons available.</p>
</div>

@endif

</div>
{{-- ================= ADDRESSES SECTION ================= --}}
<div id="addresses-section" class="tab-section">

<div class="d-flex justify-content-between align-items-center mb-4">
<h4 class="fw-semibold mb-0">Manage Addresses</h4>

<a href="{{ route('customer.addresses.create') }}"
   class="btn btn-dark"
   style="border-radius:30px;padding:8px 20px;">
   + Add New Address
</a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="row g-4">

@forelse($addresses ?? [] as $address)

<div class="col-md-6">
<div class="saas-card" style="cursor:default; position:relative;">

@if($address->is_default)
<span style="position:absolute;top:15px;right:15px;background:#28a745;color:#fff;padding:6px 12px;border-radius:30px;font-size:12px;font-weight:600;">
Default
</span>
@endif

<strong>{{ $address->full_name }}</strong><br>
{{ $address->address_line1 }}<br>

@if($address->address_line2)
{{ $address->address_line2 }}<br>
@endif

{{ $address->city }},
{{ $address->state }} - {{ $address->pincode }}<br>
{{ $address->country }}<br>
Phone: {{ $address->phone }}

<div class="mt-3 d-flex gap-2">

<!-- ✅ EDIT PAGE BUTTON -->
<a href="{{ route('customer.addresses.edit',$address->id) }}"
   class="btn btn-outline-primary btn-sm">
   Edit
</a>

<form action="{{ route('customer.addresses.delete',$address->id) }}"
method="POST">
@csrf
@method('DELETE')
<button class="btn btn-outline-danger btn-sm">
Delete
</button>
</form>

</div>

</div>
</div>

@empty
<p>No addresses found.</p>
@endforelse

</div>
</div>
</div>
</div>
</div>

<script>

function toggleSidebar(){
document.getElementById('sidebar').classList.toggle('active');
}

function openDrawer(id){
document.getElementById('drawer'+id).classList.add('active');
document.getElementById('overlay'+id).classList.add('active');
}

function closeDrawer(id){
document.getElementById('drawer'+id).classList.remove('active');
document.getElementById('overlay'+id).classList.remove('active');
}

function switchTab(tab){

    // Hide all sections
    document.getElementById('orders-section').classList.remove('active');
    document.getElementById('tracking-section').classList.remove('active');
    document.getElementById('addresses-section').classList.remove('active');
    document.getElementById('coupons-section').classList.remove('active');

    // Remove active from all links
    document.getElementById('orders-link').classList.remove('active');
    document.getElementById('tracking-link').classList.remove('active');
    document.getElementById('addresses-link').classList.remove('active');
    document.getElementById('coupons-link').classList.remove('active');

    // Activate selected
    document.getElementById(tab+'-section').classList.add('active');
    document.getElementById(tab+'-link').classList.add('active');
}
function copyCoupon(code){
navigator.clipboard.writeText(code);
alert('Coupon copied: ' + code);
}


</script>
@endsection