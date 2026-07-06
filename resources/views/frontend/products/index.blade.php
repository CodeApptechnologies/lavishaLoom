@extends('layouts.app')

@section('title','LavishaLoom | Premium Bedsheets')

@section('meta_description')
Luxury bedsheets and premium home decor collection at LavishaLoom.
@endsection

@section('content')

<style>

/* ================= CATEGORY SLIDER ================= */

.category-slider{
display:flex;
gap:25px;
overflow-x:auto;
padding-bottom:10px;
scrollbar-width:none;
scroll-snap-type:x mandatory;
justify-content:center; /* ⭐ center alignment */
}

.category-slider::-webkit-scrollbar{
display:none;
}

.category-card{
min-width:140px;
text-align:center;
transition:0.3s;
scroll-snap-align:start;
}

.category-img-wrapper{
width:130px;
height:130px;
margin:auto;
border-radius:50%;
overflow:hidden;
box-shadow:0 8px 20px rgba(0,0,0,0.1);
position:relative;
}

.category-img-wrapper img{
width:100%;
height:100%;
object-fit:cover;
transition:transform .4s ease;
}

.category-card:hover img{
transform:scale(1.15);
}

.category-overlay{
position:absolute;
inset:0;
background:rgba(0,0,0,0.4);
display:flex;
align-items:center;
justify-content:center;
opacity:0;
transition:0.3s;
}

.category-card:hover .category-overlay{
opacity:1;
}

.category-overlay span{
color:#fff;
font-weight:600;
font-size:14px;
}

.category-title{
margin-top:10px;
font-size:14px;
font-weight:600;
}

/* ================= PRODUCT GRID ================= */

.amazon-grid .product-card{
border-radius:14px;
transition:.35s;
background:#fff;
overflow:hidden;
}

.amazon-grid .product-card:hover{
transform:translateY(-8px);
box-shadow:0 18px 40px rgba(0,0,0,0.12);
}

.product-img-wrapper{
position:relative;
overflow:hidden;
}

.product-img-wrapper img{
transition:.4s;
width:100%;
}

.product-card:hover img{
transform:scale(1.08);
}

/* quick view */

.quick-view-btn{
position:absolute;
bottom:10px;
left:50%;
transform:translateX(-50%);
background:#000;
color:#fff;
padding:6px 12px;
border:none;
font-size:13px;
opacity:0;
transition:.3s;
border-radius:6px;
}

.product-card:hover .quick-view-btn{
opacity:1;
}

.section-title{
font-weight:700;
margin-bottom:20px;
text-align:center; /* ⭐ heading bhi center */
}

</style>

<div class="container py-4">
    {{-- ================= STORE RATING ================= --}}

@if(($totalStoreReviews ?? 0) > 0)

<div class="mb-5">

<div style="
background:linear-gradient(135deg,#111827,#1f2937);
border-radius:24px;
padding:32px;
color:#fff;
box-shadow:0 20px 50px rgba(0,0,0,0.12);
">

<div class="row align-items-center">

<div class="col-lg-8">

<h2 style="
font-weight:700;
font-size:32px;
margin-bottom:10px;
">
⭐ Customer Satisfaction
</h2>

<p style="
color:#d1d5db;
font-size:15px;
margin-bottom:0;
">
Trusted by customers across premium home furnishing collections.
</p>

</div>

<div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

<div style="
font-size:42px;
font-weight:700;
line-height:1;
">
{{ $storeAverageRating }}/5
</div>

<div style="
color:#facc15;
font-size:24px;
letter-spacing:2px;
margin:8px 0;
">

@for($i = 1; $i <= 5; $i++)

@if($i <= round($storeAverageRating))
★
@else
☆
@endif

@endfor

</div>

<div style="
color:#d1d5db;
font-size:14px;
">
Based on {{ $totalStoreReviews ?? 0 }} verified reviews
</div>

</div>

</div>

</div>

</div>

@endif

{{-- ================= COUPON ================= --}}

@php
$coupon = \App\Models\Coupon::where('is_active',true)
->where('show_on_home',true)
->latest()
->first();
@endphp

@if($coupon)

<div class="mb-5">

<div style="overflow:hidden;border-radius:14px">

<img src="{{ asset('storage/'.$coupon->image) }}"
style="width:100%;height:350px;object-fit:cover">

</div>

</div>

@endif

{{-- ================= DEAL OF THE DAY ================= --}}

@if(isset($deal) && $deal)

<div class="deal-section mb-5">

<div class="row align-items-center">

<div class="col-lg-6">

<h2 class="deal-title mb-3">
🔥 {{ $deal->title ?? 'Deal Of The Day' }}
</h2>

<h4 class="fw-bold">
{{ $deal->product->name ?? '' }}
</h4>

<p class="text-muted">
Premium comfort bedsheet collection.
</p>

<h3 class="text-danger fw-bold">

₹ {{ number_format($deal->product->final_price ?? 0,2) }}

@if(
isset($deal->product->online_price) &&
$deal->product->online_price >
$deal->product->final_price
)

<span class="text-muted text-decoration-line-through fs-6 ms-2">

₹ {{ number_format($deal->product->online_price,2) }}

</span>

@endif

</h3>

<a href="{{ route('product.show',$deal->product->slug) }}"
class="btn btn-dark mt-3">
View Deal
</a>

</div>

<div class="col-lg-6 text-center">

@if($deal->image)

<img
src="{{ asset('storage/'.$deal->image) }}"
style="
height:280px;
width:100%;
object-fit:cover;
border-radius:14px;
"
>

@endif

</div>

</div>

</div>

@endif


{{-- ================= CATEGORY SLIDER ================= --}}

<h3 class="section-title">
Shop By Category
</h3>

<div class="category-slider mb-5">

@php
$cats = \App\Models\Category::where('status',1)
->whereNull('parent_id')
->take(10)
->get();
@endphp

@foreach($cats as $cat)

<a href="{{ route('category.products',$cat->slug) }}"
style="text-decoration:none;color:#000">

<div class="category-card">

<div class="category-img-wrapper">

@if($cat->image)

<img src="{{ asset('storage/'.$cat->image) }}">

@endif

<div class="category-overlay">

<span>{{ $cat->name }}</span>

</div>

</div>

<div class="category-title">

{{ $cat->name }}

</div>

</div>

</a>

@endforeach

</div>

{{-- ================= ALL PRODUCTS ================= --}}

<h3 class="section-title">
All Products
</h3>

<div id="productGrid" class="row g-4 amazon-grid">

@foreach($products as $product)

@include('frontend.products.partials.product-card',['product'=>$product])

@endforeach

</div>

<div class="mt-4">

{{ $products->links() }}

</div>

@if(isset($recentlyViewed) && $recentlyViewed->isNotEmpty())

<h3 class="section-title">
Recently Viewed
</h3>

<div class="row g-4 amazon-grid mb-5">
    @foreach($recentlyViewed as $product)
        @include('frontend.products.partials.product-card', ['product' => $product])
    @endforeach
</div>

@endif

</div>

@endsection