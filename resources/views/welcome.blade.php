@extends('layouts.app')
@section('title','LavishaLoom | Premium Bedsheets')

@section('full_width_section')

<style>

/* HERO */

.hero-section{
background:linear-gradient(120deg,#fff,#f7f7f7);
padding:80px 20px;
text-align:center;
border-bottom:1px solid #eee;
}

.hero-title{
font-size:44px;
font-weight:700;
margin-bottom:15px;
}

.hero-subtitle{
font-size:18px;
color:#666;
margin-bottom:30px;
}

.hero-btn{
background:#111;
color:#fff;
padding:14px 32px;
border-radius:40px;
text-decoration:none;
font-weight:600;
transition:0.3s;
}

.hero-btn:hover{
background:#c4001d;
color:#fff;
}

/* FEATURED TITLE */

.section-title{
font-weight:700;
margin-bottom:25px;
}

/* PRODUCT GRID UPGRADE */

.products-grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:22px;
}

.product-card{
border:none;
border-radius:14px;
overflow:hidden;
background:#fff;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
transition:0.35s;
position:relative;
}

.product-card:hover{
transform:translateY(-6px);
box-shadow:0 18px 40px rgba(0,0,0,0.15);
}

.product-image-wrapper{
position:relative;
overflow:hidden;
}

.product-image-wrapper img{
width:100%;
height:260px;
object-fit:cover;
transition:0.4s;
}

.product-card:hover img{
transform:scale(1.05);
}

/* HOVER ICONS */

.product-hover-icons{
position:absolute;
top:12px;
right:12px;
display:flex;
flex-direction:column;
gap:8px;
opacity:0;
transition:0.3s;
}

.product-card:hover .product-hover-icons{
opacity:1;
}

.product-hover-icons i{
background:#fff;
padding:8px;
border-radius:50%;
box-shadow:0 3px 10px rgba(0,0,0,0.15);
cursor:pointer;
font-size:14px;
}

/* CARD BODY */

.product-info{
padding:14px;
}

.product-name{
font-weight:600;
font-size:15px;
margin-bottom:6px;
}

.product-price{
color:#c4001d;
font-weight:700;
margin-bottom:10px;
}

/* BUTTON */

.product-btn{
background:#111;
border:none;
font-size:13px;
padding:8px 14px;
border-radius:20px;
}

.product-btn:hover{
background:#c4001d;
}

/* RESPONSIVE */

@media(max-width:992px){
.products-grid{
grid-template-columns:repeat(2,1fr);
}
}

@media(max-width:576px){
.products-grid{
grid-template-columns:1fr;
}
}

</style>

<section class="hero-section">

<div class="container text-center">

<h1 class="hero-title">
Premium Cotton Bedsheets
</h1>

<p class="hero-subtitle">
Luxury comfort for your bedroom
</p>

<a href="{{ route('category.products','bedsheets') }}"
class="hero-btn">
Shop Now </a>

</div>

</section>

@endsection

@section('content')

<div class="container">

<h2 class="section-title">
Featured Bedsheets
</h2>

<div class="products-grid">

@foreach(\App\Models\Product::latest()->take(8)->get() as $product)

<div class="product-card">

<div class="product-image-wrapper">

<img src="{{ asset('storage/'.$product->image) }}">

<div class="product-hover-icons">

<i class="bi bi-heart"></i>

<i class="bi bi-share"></i>

</div>

</div>

<div class="product-info">

<div class="product-name">
{{ $product->name }}
</div>

<div class="product-price">
₹{{ $product->price }}
</div>

<a href="{{ route('product.show',$product->slug) }}"
class="btn btn-dark product-btn">
View Product </a>

</div>

</div>

@endforeach

</div>

</div>

@endsection
@extends('layouts.app')

@section('title','LavishaLoom | Premium Bedsheets')

@section('full_width_section')

<style>

.hero-section{
background:linear-gradient(120deg,#ffffff,#f5f5f5);
padding:80px 20px;
text-align:center;
}

.hero-title{
font-size:42px;
font-weight:700;
margin-bottom:10px;
}

.hero-subtitle{
font-size:18px;
color:#666;
margin-bottom:25px;
}

.hero-btn{
background:#111;
color:#fff;
padding:14px 30px;
border-radius:40px;
text-decoration:none;
font-weight:600;
transition:0.3s;
}

.hero-btn:hover{
background:#c4001d;
}

/* PRODUCT GRID */

.products-grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:22px;
padding:50px 40px;
}

.product-card{
background:#fff;
border-radius:14px;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
transition:0.35s;
}

.product-card:hover{
transform:translateY(-6px);
box-shadow:0 18px 40px rgba(0,0,0,0.15);
}

.product-card img{
width:100%;
height:260px;
object-fit:cover;
}

.product-body{
padding:14px;
}

.product-name{
font-weight:600;
font-size:15px;
}

.product-price{
color:#c4001d;
font-weight:700;
margin:6px 0;
}

@media(max-width:992px){
.products-grid{
grid-template-columns:repeat(2,1fr);
}
}

@media(max-width:576px){
.products-grid{
grid-template-columns:1fr;
}
}

</style>

<section class="hero-section">

<div class="container">

<h1 class="hero-title">
Premium Cotton Bedsheets
</h1>

<p class="hero-subtitle">
Luxury comfort for your bedroom
</p>

<a href="{{ route('category.products','bedsheets') }}"
class="hero-btn">
Shop Now </a>

</div>

</section>

<div class="products-grid">

@foreach(\App\Models\Product::latest()->take(8)->get() as $product)

<div class="product-card">

<img src="{{ asset('storage/'.$product->image) }}">

<div class="product-body">

<div class="product-name">
{{ $product->name }}
</div>

<div class="product-price">
₹{{ $product->price }}
</div>

<a href="{{ route('product.show',$product->slug) }}"
class="btn btn-dark btn-sm">
View Product </a>

</div>

</div>

@endforeach

</div>

@endsection

@section('content')
@endsection
