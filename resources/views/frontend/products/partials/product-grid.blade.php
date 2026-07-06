<div class="row g-4 amazon-grid" id="productGridWrapper">

@forelse($products as $product)

@php
$isWishlisted = false;

if(auth('customer')->check()){
$isWishlisted = \App\Models\Wishlist::where('customer_id', auth('customer')->id())
->where('product_id', $product->id)
->exists();
}
@endphp

<div class="col-lg-4 col-md-6 col-6">

<div class="card h-100 border-0 shadow-sm product-card">

<div class="product-img-wrapper">

<a href="{{ route('product.show', $product->slug) }}">

<img
src="{{ asset('storage/' . $product->image1) }}"
class="card-img-top product-image"
data-image2="{{ $product->image2 ? asset('storage/'.$product->image2) : '' }}"
loading="lazy"
style="height:240px;object-fit:cover;">

</a>

{{-- wishlist icon --}}

@if(auth('customer')->check())

<div
class="wishlist-icon ajax-wishlist-btn"
data-url="{{ route('wishlist.add', $product->id) }}">

<i class="bi {{ $isWishlisted ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>

</div>

@endif

{{-- quick view button --}}

<button
class="quick-view-btn"
onclick="openQuickView(
'{{ $product->name }}',
'{{ asset('storage/'.$product->image1) }}',
'{{ number_format($product->final_price,2) }}',
'{{ route('product.show',$product->slug) }}'
)">
Quick View
</button>

</div>

<div class="card-body d-flex flex-column">

<h6 class="fw-bold mb-1">
{{ $product->name }}
</h6>

{{-- PRICE --}}

<div class="mb-2">

@if(
is_numeric($product->online_price) &&
is_numeric($product->final_price) &&
$product->online_price > $product->final_price
)

<span class="text-muted text-decoration-line-through me-2" style="font-size:14px;">
₹ {{ number_format($product->online_price, 2) }}
</span>

@endif

<span class="text-danger fw-bold" style="font-size:16px;">
₹ {{ number_format($product->final_price, 2) }}
</span>

</div>

<div class="mt-auto">

@auth('customer')

@if($product->isInStock())

<form method="POST"
action="{{ route('cart.add', $product->id) }}"
class="mb-2 ajax-cart-form">

@csrf

<input type="hidden" name="quantity" value="1">

<button class="btn btn-dark btn-sm w-100 add-to-cart-btn">
Add to Cart
</button>

</form>

@else

<button class="btn btn-secondary btn-sm w-100 mb-2" disabled>
Out of Stock
</button>

@endif

<button
type="button"
class="btn btn-sm w-100 ajax-wishlist-btn {{ $isWishlisted ? 'btn-danger' : 'btn-outline-danger' }}"
data-url="{{ route('wishlist.add', $product->id) }}">

<i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }}"></i>

Wishlist

</button>

@else

<a href="{{ route('customer.login') }}"
class="btn btn-dark btn-sm w-100">
Login to Buy
</a>

@endauth

</div>

</div>

</div>

</div>

@empty

<div class="col-12 text-center py-5">

<h5>No products available.</h5>

<a href="{{ route('home') }}"
class="btn btn-dark mt-3">
Continue Shopping
</a>

</div>

@endforelse

</div>

{{-- PAGINATION --}}

<div class="mt-4" id="paginationWrapper">

{{ $products->appends(request()->query())->links() }}

</div>