<div class="col-lg-4 col-md-6 col-6 mb-4">

@php

$isWishlisted = false;

if(auth('customer')->check()){

    $isWishlisted = \App\Models\Wishlist::where('customer_id', auth('customer')->id())
    ->where('product_id', $product->id)
    ->exists();

}

@endphp

<style>

.product-card-ui{
border-radius:14px;
overflow:hidden;
background:#fff;
border:1px solid #ececec;
transition:.25s ease;
height:100%;
}

.product-card-ui:hover{
transform:translateY(-4px);
box-shadow:0 10px 24px rgba(0,0,0,0.08);
}

.product-img-wrapper{
position:relative;
overflow:hidden;
background:#f7f7f7;
}

.product-img-wrapper img{
transition:.4s ease;
width:100%;
}

.product-card-ui:hover img{
transform:scale(1.05);
}

/* wishlist */

.wishlist-icon{
position:absolute;
top:10px;
right:10px;
background:#fff;
width:40px;
height:40px;
display:flex;
align-items:center;
justify-content:center;
border-radius:50%;
box-shadow:0 4px 12px rgba(0,0,0,0.12);
cursor:pointer;
z-index:5;
font-size:18px;
}

/* quick view */

.quick-view-btn{
position:absolute;
bottom:12px;
left:50%;
transform:translateX(-50%);
background:#111;
color:#fff;
padding:8px 16px;
font-size:13px;
border:none;
border-radius:8px;
opacity:0;
transition:.3s;
z-index:4;
white-space:nowrap;
font-weight:600;
}

.product-card-ui:hover .quick-view-btn{
opacity:1;
}

/* buttons */

.card-btn{
border-radius:10px;
padding:11px;
font-size:14px;
font-weight:600;
}

/* mobile */

@media(max-width:768px){

.product-img-wrapper img{
height:220px !important;
}

.quick-view-btn{
display:none;
}

}

</style>

<div class="card border-0 product-card-ui">

    <!-- IMAGE -->

    <div class="product-img-wrapper">

        <a href="{{ route('product.show', $product->slug) }}">

            <img
            src="{{ asset('storage/' . $product->image1) }}"
            class="card-img-top product-image"
            data-image2="{{ $product->image2 ? asset('storage/'.$product->image2) : '' }}"
            loading="lazy"
            style="height:300px; object-fit:cover;">

        </a>

        <!-- WISHLIST -->

        @if(auth('customer')->check())

        <div
        class="wishlist-icon ajax-wishlist-btn"
        data-product="{{ $product->id }}"
        data-url="{{ route('wishlist.add', $product->id) }}">

            <i class="bi {{ $isWishlisted ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>

        </div>

        @endif

        <!-- QUICK VIEW -->

        <button
        class="quick-view-btn"
        onclick="openQuickView(
        '{{ $product->name }}',
        '{{ asset('storage/'.$product->image1) }}',
        '{{ number_format($product->cod_price,2) }}',
        '{{ route('product.show',$product->slug) }}'
        )">

            Quick View

        </button>

    </div>

    <!-- BODY -->

    <div class="card-body p-3 d-flex flex-column">

        <!-- PRODUCT NAME -->

        <h6 style="
        font-size:15px;
        font-weight:500;
        color:#4a4a4a;
        line-height:1.5;
        min-height:48px;
        max-height:48px;
        overflow:hidden;
        margin-bottom:10px;
        ">

            {{ $product->name }}

        </h6>

        <!-- PRICE -->

        <div style="min-height:48px;" class="mb-2">

            <div class="d-flex align-items-center gap-2 flex-wrap">

                <!-- FINAL PRICE -->

                <span style="
                font-size:30px;
                font-weight:700;
                color:#000;
                line-height:1;
                ">

                    ₹{{ number_format($product->cod_price, 0) }}

                </span>

                <!-- MRP -->

                <span style="
                color:#8b8b8b;
                text-decoration:line-through;
                font-size:14px;
                font-weight:500;
                ">

                    ₹{{ number_format($product->product_cost, 0) }}

                </span>

                <!-- DISCOUNT -->

                @php

                $discount = 0;

                if($product->product_cost > 0){

                    $discount = round(
                    (($product->product_cost - $product->cod_price)
                    / $product->product_cost) * 100
                    );

                }

                @endphp

                @if($discount > 0)

                <span style="
                color:#038d63;
                font-size:14px;
                font-weight:700;
                ">

                    {{ $discount }}% off

                </span>

                @endif

            </div>

        </div>

        <div class="mb-2">
            @if($product->isInStock())
                <span style="font-size:13px; color:#008000; font-weight:600;">
                    ✔ In Stock ({{ $product->stock_quantity }} available)
                </span>
            @else
                <span style="font-size:13px; color:#dc3545; font-weight:600;">
                    ✖ Out of Stock
                </span>
            @endif
        </div>

        <!-- RATING -->

        <div style="min-height:44px;" class="mb-3">

            @if($product->totalReviews() > 0)

            <div class="d-flex align-items-center gap-2 flex-wrap">

                <!-- RATING CHIP -->

                <div style="
                background:#038d63;
                color:#fff;
                padding:6px 12px;
                border-radius:22px;
                font-size:15px;
                font-weight:700;
                display:flex;
                align-items:center;
                gap:5px;
                line-height:1;
                min-width:58px;
                justify-content:center;
                ">

                    {{ number_format($product->averageRating(), 1) }}

                    <span style="
                    font-size:13px;
                    ">

                        ★

                    </span>

                </div>

                <!-- REVIEW COUNT -->

                <span style="
                font-size:13px;
                color:#777;
                font-weight:500;
                ">

                    {{ $product->totalReviews() }} Reviews

                </span>

            </div>

            @endif

        </div>

        <!-- BUTTON AREA -->

        <div class="mt-auto">

            @auth('customer')

                @if($product->isInStock())

                <form method="POST"
                action="{{ route('cart.add', $product->id) }}"
                class="mb-2 ajax-cart-form">

                    @csrf

                    <input type="hidden" name="quantity" value="1">

                    <button
                    class="btn btn-dark btn-sm w-100 add-to-cart-btn card-btn">

                        Add to Cart

                    </button>

                </form>

                @else

                <button
                class="btn btn-secondary btn-sm w-100 mb-2 card-btn"
                disabled>

                    Out of Stock

                </button>

                @endif

                <!-- WISHLIST -->

                <button
                type="button"
                class="btn btn-sm w-100 ajax-wishlist-btn card-btn {{ $isWishlisted ? 'btn-danger' : 'btn-outline-danger' }}"
                data-product="{{ $product->id }}"
                data-url="{{ route('wishlist.add', $product->id) }}">

                    <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }}"></i>

                    Wishlist

                </button>

            @else

            <!-- VIEW PRODUCT -->

            <a href="{{ route('product.show', $product->slug) }}"
            class="btn btn-dark btn-sm w-100 card-btn">

                View Product

            </a>

            @endauth

        </div>

    </div>

</div>

</div>