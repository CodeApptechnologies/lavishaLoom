@extends('layouts.app')

@section('content')

<style>
.product-page {
    margin-top: 40px;
    padding-bottom: 60px;
}

.product-gallery {
    background: #fff;
    padding: 24px;
    border-radius: 22px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.06);
    border: 1px solid #f1f1f1;
}

.image-box {
    position: relative;
    aspect-ratio: 4/5;
    max-width: 100%;
    margin: auto;
    overflow: hidden;
    border-radius: 20px;
    background: #f8f8f8;
    cursor: zoom-in;
}

.main-product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .35s ease;
}

.main-product-image:hover {
    transform: scale(1.02);
}

.gallery-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.95);
    border-radius: 50%;
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
    cursor: pointer;
    z-index: 5;
    border: none;
    font-size: 22px;
    transition: transform .2s;
}

.gallery-arrow:hover {
    transform: translateY(-50%) scale(1.05);
}

.arrow-left { left: 14px; }
.arrow-right { right: 14px; }

.thumb-gallery {
    display: flex;
    gap: 12px;
    margin-top: 18px;
    flex-wrap: wrap;
    justify-content: center;
}

.thumb-gallery img {
    width: 82px;
    height: 82px;
    object-fit: cover;
    border-radius: 16px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: transform .25s, border-color .25s;
    background: #fff;
}

.thumb-gallery img:hover,
.thumb-gallery img.active {
    border-color: #111;
    transform: translateY(-2px);
}

.fullscreen-viewer {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.95);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.fullscreen-viewer img {
    max-width: 92%;
    max-height: 92%;
    border-radius: 14px;
}

.fullscreen-close {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 34px;
    color: #fff;
    cursor: pointer;
}

.product-summary {
    background: linear-gradient(180deg, #ffffff 0%, #eef2ff 100%);
    padding: 34px;
    border-radius: 28px;
    box-shadow: 0 25px 70px rgba(12, 23, 79, 0.1);
    border: 1px solid rgba(50, 67, 140, 0.08);
}

.product-title {
    font-size: 34px;
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 18px;
    color: #111;
}

.product-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #0d1d4d, #111);
    color: #fff;
    padding: 10px 16px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    box-shadow: 0 10px 30px rgba(17, 24, 39, 0.14);
}

.product-price-row {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    align-items: center;
    margin-top: 22px;
}

.main-price {
    font-size: 46px;
    font-weight: 800;
    color: #171c4f;
}

.old-price {
    font-size: 18px;
    color: #717a98;
    text-decoration: line-through;
}

.discount-badge {
    display: inline-block;
    background: #f3f5ff;
    color: #2a3c8f;
    padding: 9px 16px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
}

.size-selector {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 28px;
}

.size-selector button {
    min-width: 100px;
    border-radius: 18px;
    border: 1px solid rgba(17, 24, 39, 0.1);
    background: #fff;
    padding: 14px 18px;
    font-weight: 700;
    transition: all .25s ease;
}

.size-selector button:hover,
.size-selector button.active {
    background: #171c4f;
    color: #fff;
    border-color: #171c4f;
}

.highlight-list {
    margin-top: 26px;
    padding-left: 18px;
    color: #4a4f66;
    line-height: 1.95;
}

.highlight-list li {
    margin-bottom: 12px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-top: 24px;
}

.info-card {
    background: rgba(17, 28, 64, 0.05);
    padding: 20px;
    border-radius: 22px;
    font-size: 14px;
    color: #262a46;
    border: 1px solid rgba(17, 28, 64, 0.08);
}

.info-card strong {
    display: block;
    margin-bottom: 10px;
    color: #111;
}

.action-row {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    margin-top: 30px;
}

.product-btn {
    min-width: 170px;
    border-radius: 18px;
    font-size: 15px;
    font-weight: 700;
    padding: 15px 24px;
}

.add-cart-btn {
    background: linear-gradient(135deg, #1a1f44, #333aea);
    color: #fff;
    border: none;
    box-shadow: 0 18px 40px rgba(26, 31, 92, 0.22);
    transition: transform .25s ease, box-shadow .25s ease;
}

.add-cart-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 24px 50px rgba(26, 31, 92, 0.28);
}

.review-summary-panel {
    width: 100%;
    max-width: 100%;
    margin-top: 24px;
    background: #fff;
    padding: 30px;
    border-radius: 24px;
    box-shadow: 0 18px 50px rgba(17, 28, 64, 0.08);
    border: 1px solid rgba(17, 28, 64, 0.08);
}

.review-card {
    background: #fff;
    border-radius: 24px;
    padding: 24px;
    margin-bottom: 18px;
    border: 1px solid rgba(17, 28, 64, 0.08);
    box-shadow: 0 20px 45px rgba(17, 28, 64, 0.06);
}

.rating-bar {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
    font-size: 13px;
    color: #575c7d;
}

.rating-bar-track {
    flex: 1;
    height: 10px;
    background: #e8ecff;
    border-radius: 999px;
    overflow: hidden;
}

.rating-bar-fill {
    height: 100%;
    background: linear-gradient(135deg, #ff8a00, #ff3d6d);
    border-radius: 999px;
}

.rating-label {
    font-size:12px;
    font-weight:700;
    line-height:1.3;
}

.rating-label.green {
    color:#16a34a;
}

.rating-label.orange {
    color:#f97316;
}

.rating-label.red {
    color:#dc2626;
}

.rating-summary-title {
    font-size:15px;
    font-weight:800;
    color: #0f172a;
    letter-spacing: 0.2px;
}

.rating-summary-score {
    font-size:26px;
    font-weight:900;
    background: linear-gradient(90deg,#ff8a00,#ff3d6d);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
}

.rating-summary-meta {
    font-size:13px;
    color:#6b7280;
}

.review-meta {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.review-author {
    font-weight: 700;
    color: #111;
}

.review-date {
    color: #7a7f9a;
    font-size: 13px;
}

.review-text {
    color: #4a4f66;
    line-height: 1.85;
}

@media (max-width: 991px) {
    .product-title {
        font-size: 28px;
    }

    .main-price {
        font-size: 34px;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>

@php
$isWishlisted = false;

if (auth('customer')->check()) {
    $isWishlisted = \App\Models\Wishlist::where('customer_id', auth('customer')->id())
        ->where('product_id', $product->id)
        ->exists();
}
@endphp

<div class="product-page container">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="product-gallery">
                <div class="image-box" onmousemove="moveLens(event)" onmouseenter="showZoom()" onmouseleave="hideZoom()" onclick="openFullscreen()">
                    <button class="gallery-arrow arrow-left" onclick="prevImage(event)">‹</button>
                    <img id="mainProductImage" src="{{ asset('storage/'.$product->image1) }}" class="main-product-image" alt="{{ $product->name }}">
                    <div id="zoomLens" class="zoom-lens"></div>
                    <div id="zoomResult" class="zoom-result"></div>
                    <button class="gallery-arrow arrow-right" onclick="nextImage(event)">›</button>
                </div>
                <div class="thumb-gallery">
                    @if($product->image1) <img src="{{ asset('storage/'.$product->image1) }}" onclick="changeImage(this)" class="active" alt="Thumb"> @endif
                    @if($product->image2) <img src="{{ asset('storage/'.$product->image2) }}" onclick="changeImage(this)" alt="Thumb"> @endif
                    @if($product->image3) <img src="{{ asset('storage/'.$product->image3) }}" onclick="changeImage(this)" alt="Thumb"> @endif
                    @if($product->image4) <img src="{{ asset('storage/'.$product->image4) }}" onclick="changeImage(this)" alt="Thumb"> @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="product-summary">
                <h1 class="product-title">{{ $product->name }}</h1>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                    <span class="product-badge">{{ number_format($product->averageRating() ?? 0, 1) }} ★</span>
                    <span style="color:#555;font-size:14px;">{{ $product->totalReviews() }} Reviews</span>
                </div>

                <div class="product-price-row">
                    <div class="main-price">₹{{ number_format($product->final_price, 0) }}</div>
                    @if($product->product_cost > $product->final_price)
                        <div class="old-price">₹{{ number_format($product->product_cost, 0) }}</div>
                    @endif
                    @if($product->product_cost > 0)
                        <div class="discount-badge">{{ round((($product->product_cost - $product->final_price) / max($product->product_cost, 1)) * 100) }}% OFF</div>
                    @endif
                </div>

                @php
                    $categorySlug = optional($product->category)->slug;
                    $showSizeOptions = in_array($categorySlug, ['bedsheets', 'ac-comforters']);
                    $selectedSize = strtolower($product->category_details['size'] ?? '');
                @endphp

                @if($showSizeOptions)
                    <div class="size-selector">
                        <button type="button" class="{{ $selectedSize === '' ? 'active' : ($selectedSize === 'single' ? 'active' : '') }}">Single</button>
                        <button type="button" class="{{ $selectedSize === 'double' ? 'active' : '' }}">Double</button>
                        <button type="button" class="{{ $selectedSize === 'queen' ? 'active' : '' }}">Queen</button>
                        <button type="button" class="{{ $selectedSize === 'king' ? 'active' : '' }}">King</button>
                    </div>
                @endif

                <div style="margin-top:24px;">
                    <div style="font-size:16px;font-weight:700;color:#111;margin-bottom:12px;">Product Details</div>
                    @if(!empty($product->category_details) && is_array($product->category_details))
                        <ul class="highlight-list">
                            @foreach($product->category_details as $key => $value)
                                @php
                                    $displayValue = is_array($value) ? implode(', ', array_filter($value)) : $value;
                                @endphp
                                @if($displayValue !== null && $displayValue !== '')
                                    <li>
                                        <strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong>
                                        {{ $displayValue }}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <ul class="highlight-list">
                            <li>Comfortable cotton finish with soft touch.</li>
                            <li>Two matching pillow covers included.</li>
                            <li>Fade-resistant print with easy wash care.</li>
                            <li>Lightweight, breathable and durable fabric.</li>
                        </ul>
                    @endif
                </div>

                <div class="info-grid">
                    <div class="info-card">
                        <div style="font-weight:700;margin-bottom:6px;">Sold By</div>
                        <div style="color:#555;">Verified Store</div>
                    </div>
                    <div class="info-card">
                        <div style="font-weight:700;margin-bottom:6px;">Stock Status</div>
                        <div style="color:#555;">{{ $product->stock_quantity > 0 ? 'In stock' : 'Out of stock' }}</div>
                    </div>
                    <div class="info-card">
                        <div style="font-weight:700;margin-bottom:6px;">GST Included</div>
                        <div style="color:#555;">Yes</div>
                    </div>
                    <div class="info-card">
                        <div style="font-weight:700;margin-bottom:6px;">Delivery</div>
                        <div style="color:#555;">Fast dispatch available</div>
                    </div>
                </div>

                <div class="action-row">
                    @auth('customer')
                        @if($product->stock_quantity > 0)
                            <form method="POST" action="{{ route('cart.add', $product->id) }}" class="d-flex gap-2 flex-wrap">
                                @csrf
                                <div class="qty-box">
                                    <button type="button" onclick="decreaseQty()">−</button>
                                    <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="{{ $product->stock_quantity }}">
                                    <button type="button" onclick="increaseQty({{ $product->stock_quantity }})">+</button>
                                </div>
                                <button type="submit" class="btn add-cart-btn product-btn">Add to Cart</button>
                            </form>
                        @endif
                        <button type="button" class="btn btn-outline-secondary product-btn" onclick="window.location='{{ route('checkout.index') }}'">Buy Now</button>
                    @else
                        <a href="{{ route('customer.login') }}" class="btn btn-dark product-btn">Login to Buy</a>
                    @endauth
                </div>

                <div style="margin-top:22px;display:flex;gap:16px;flex-wrap:wrap;color:#555;font-size:14px;">
                    <div>🔒 Secure checkout</div>
                    <div>🚚 Fast dispatch</div>
                    <div>👍 Quality assured</div>
                </div>
            </div>

        </div>
    </div>

    @php
        $approvedReviews = $product->reviews->where('status', 1);
        $reviewCount = $approvedReviews->count();
        $ratingBreakdown = collect([5, 4, 3, 2, 1])->mapWithKeys(function ($star) use ($approvedReviews) {
            return [$star => $approvedReviews->where('rating', $star)->count()];
        });
        $latestReviews = $approvedReviews->sortByDesc('created_at')->take(3);
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="review-summary-panel">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
                    <div>
                        <div class="rating-summary-title">Rating Summary</div>
                        <div class="rating-summary-score">{{ number_format($product->averageRating() ?? 0, 1) }}/5</div>
                    </div>
                    <div class="rating-summary-meta" style="text-align:right;">{{ $reviewCount }} Verified Reviews</div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:12px;">
                    @foreach($ratingBreakdown as $star => $count)
                        @php
                            $percentage = $reviewCount > 0 ? round(($count / $reviewCount) * 100) : 0;
                            $labelClass = 'orange';
                            $labelText = 'Good';
                            $fillColor = '#f97316';

                            if ($star === 5) {
                                $labelClass = 'green';
                                $labelText = 'Excellent';
                                $fillColor = '#16a34a';
                            } elseif ($star === 4) {
                                $labelClass = 'green';
                                $labelText = 'Very Good';
                                $fillColor = '#16a34a';
                            } elseif ($star === 3) {
                                $labelClass = 'orange';
                                $labelText = 'Good';
                                $fillColor = '#f97316';
                            } elseif ($star === 2) {
                                $labelClass = 'orange';
                                $labelText = 'Average';
                                $fillColor = '#f97316';
                            } else {
                                $labelClass = 'red';
                                $labelText = 'Poor';
                                $fillColor = '#dc2626';
                            }
                        @endphp
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            <div style="display:flex;justify-content:space-between;font-size:13px;color:#555;">
                                <span>{{ $star }}★</span>
                                <span>{{ $count }}</span>
                            </div>
                            <div class="rating-bar">
                                <div class="rating-bar-track"><div class="rating-bar-fill" style="width:{{ $percentage }}%;background: {{ $fillColor }};"></div></div>
                            </div>
                            <div class="rating-label {{ $labelClass }}">{{ $labelText }}</div>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top:26px;">
                    <div style="font-size:16px;font-weight:700;color:#111;margin-bottom:14px;">Customer Reviews</div>
                    @forelse($latestReviews as $review)
                        <div class="review-card">
                            <div class="review-meta">
                                <div class="review-author">{{ $review->customer->name ?? 'Anonymous' }}</div>
                                <div class="review-date">{{ $review->created_at->format('d M Y') }}</div>
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                                <div style="font-size:14px;font-weight:700;color:#111;">{{ number_format($review->rating, 1) }}</div>
                                <div style="color:#f1c40f;font-size:14px;">{{ str_repeat('★', intval($review->rating)) }}</div>
                            </div>
                            <div class="review-text">{{ $review->review ?? 'No review text provided.' }}</div>
                        </div>
                    @empty
                        <div class="review-card" style="text-align:center;color:#555;">No reviews yet for this product.</div>
                    @endforelse

                    <div style="text-align:right;">
                        <a href="{{ route('product.show', $product->slug) }}" style="color:#111;font-weight:700;text-decoration:none;">View all reviews →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="fullscreen-viewer" id="fullscreenViewer">
    <span class="fullscreen-close" onclick="closeFullscreen()">×</span>
    <button type="button" onclick="prevFullscreenImage()" style="position:absolute;left:30px;top:50%;transform:translateY(-50%);width:54px;height:54px;border:none;border-radius:50%;background:rgba(255,255,255,0.15);backdrop-filter:blur(10px);color:#fff;font-size:28px;z-index:99999;">‹</button>
    <img id="fullscreenImage" alt="Fullscreen product image">
    <button type="button" onclick="nextFullscreenImage()" style="position:absolute;right:30px;top:50%;transform:translateY(-50%);width:54px;height:54px;border:none;border-radius:50%;background:rgba(255,255,255,0.15);backdrop-filter:blur(10px);color:#fff;font-size:28px;z-index:99999;">›</button>
</div>

<script>
let images = [
    @if($product->image1) "{{ asset('storage/'.$product->image1) }}", @endif
    @if($product->image2) "{{ asset('storage/'.$product->image2) }}", @endif
    @if($product->image3) "{{ asset('storage/'.$product->image3) }}", @endif
    @if($product->image4) "{{ asset('storage/'.$product->image4) }}", @endif
];
let currentIndex = 0;

function changeImage(el) {
    document.getElementById('mainProductImage').src = el.src;
    document.querySelectorAll('.thumb-gallery img').forEach(img => img.classList.remove('active'));
    el.classList.add('active');
    currentIndex = images.indexOf(el.src);
    document.getElementById('zoomResult').style.backgroundImage = "url(" + el.src + ")";
}

function nextImage(e) {
    e.stopPropagation();
    currentIndex = (currentIndex + 1) % images.length;
    document.getElementById('mainProductImage').src = images[currentIndex];
    document.getElementById('zoomResult').style.backgroundImage = "url(" + images[currentIndex] + ")";
}

function prevImage(e) {
    e.stopPropagation();
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    document.getElementById('mainProductImage').src = images[currentIndex];
    document.getElementById('zoomResult').style.backgroundImage = "url(" + images[currentIndex] + ")";
}

function openFullscreen() {
    document.getElementById('fullscreenImage').src = document.getElementById('mainProductImage').src;
    document.getElementById('fullscreenViewer').style.display = 'flex';
}

function closeFullscreen() {
    document.getElementById('fullscreenViewer').style.display = 'none';
}

function nextFullscreenImage() {
    currentIndex = (currentIndex + 1) % images.length;
    document.getElementById('fullscreenImage').src = images[currentIndex];
}

function prevFullscreenImage() {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    document.getElementById('fullscreenImage').src = images[currentIndex];
}

function increaseQty(maxStock) {
    let input = document.getElementById('qtyInput');
    let current = parseInt(input.value);
    if (current < maxStock) { input.value = current + 1; }
}

function decreaseQty() {
    let input = document.getElementById('qtyInput');
    let current = parseInt(input.value);
    if (current > 1) { input.value = current - 1; }
}

let lens = document.getElementById('zoomLens');
let result = document.getElementById('zoomResult');
let img = document.getElementById('mainProductImage');
result.style.backgroundImage = "url(" + img.src + ")";

function showZoom() {
    lens.style.display = 'block';
    result.style.display = 'block';
}

function hideZoom() {
    lens.style.display = 'none';
    result.style.display = 'none';
}

function moveLens(e) {
    let rect = img.getBoundingClientRect();
    let x = e.clientX - rect.left;
    let y = e.clientY - rect.top;
    let lensX = x - lens.offsetWidth / 2;
    let lensY = y - lens.offsetHeight / 2;
    lens.style.left = lensX + 'px';
    lens.style.top = lensY + 'px';
    let cx = result.offsetWidth / lens.offsetWidth;
    let cy = result.offsetHeight / lens.offsetHeight;
    result.style.backgroundPosition = "-" + (lensX * cx) + "px -" + (lensY * cy) + "px";
}

let startX = 0;
document.querySelector('.image-box').addEventListener('touchstart', e => { startX = e.touches[0].clientX; });
document.querySelector('.image-box').addEventListener('touchend', e => {
    let endX = e.changedTouches[0].clientX;
    if (startX - endX > 50) nextImage(e);
    if (endX - startX > 50) prevImage(e);
});
</script>

@endsection
