<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<title>{{ config('app.name','Lavishaloom') }}</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Google Font -->

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* ================= BODY ================= */

body{
background:#f4f6f9;
font-family:'Poppins',sans-serif;
color:#222;
min-height:100vh;
display:flex;
flex-direction:column;
}


/* ================= HEADER ================= */

.main-header{
background:#000;
padding:14px 0;
box-shadow:0 4px 15px rgba(0,0,0,0.15);
color:#fff;
}


/* LOGO */

.site-logo{
font-weight:700;
font-size:20px;
letter-spacing:1px;
color:#fff;
text-decoration:none;
}

.site-logo span{
color:#ff4b5c;
}


/* HEADER ICONS */

.header-icons{
display:flex;
align-items:center;
gap:14px;
}


/* CART */

.icon-wrapper{
position:relative;
font-size:18px;
color:#fff;
text-decoration:none;
}

.cart-badge{
position:absolute;
top:-8px;
right:-10px;
background:linear-gradient(45deg,#ff416c,#ff4b2b);
color:#fff;
font-size:10px;
padding:4px 7px;
border-radius:50%;
font-weight:600;
}


/* BUTTONS */

.header-btn{
border-radius:22px;
padding:6px 16px;
font-size:13px;
transition:.3s;
border:none;
}

.header-btn-light{
background:#fff;
color:#000;
}

.header-btn-light:hover{
background:#ff4b5c;
color:#fff;
}

.header-btn-outline{
border:1px solid #fff;
color:#fff;
}

.header-btn-outline:hover{
background:#fff;
color:#000;
}

.header-btn-danger{
background:#dc3545;
color:#fff;
}

.header-btn-danger:hover{
background:#c82333;
}


/* ================= PAGE CONTAINER ================= */

.container{
max-width:1200px;
margin-top:40px;
}


/* ================= CARDS ================= */

.card{
border:none;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
}


/* ================= FOOTER ================= */

.footer{
background:#000;
color:#ccc;
padding:28px 0;
text-align:center;
margin-top:auto;
font-size:14px;
letter-spacing:.5px;
}

.footer strong{
color:#fff;
}


/* ================= GLOBAL ================= */

a,button{
transition:all .3s ease;
}

</style>

@stack('styles')

</head>

<body>

@php

$cartCount = 0;

if(session('cart')){
foreach(session('cart') as $item){
$cartCount += $item['quantity'];
}
}

@endphp

<!-- ================= HEADER ================= -->

<header class="main-header">

<div class="container d-flex justify-content-between align-items-center">

<a class="site-logo" href="{{ route('home') }}">
Lavisha<span>Loom</span>
</a>

<div class="header-icons">

<!-- CART -->

<a href="{{ route('cart.index') }}"
class="icon-wrapper">

🛒

@if($cartCount > 0)

<span class="cart-badge">
{{ $cartCount }}
</span>

@endif

</a>

@auth('customer')

<a href="{{ route('wishlist.index') }}"
class="header-btn header-btn-outline">
Wishlist </a>

<a href="{{ route('customer.dashboard') }}"
class="header-btn header-btn-light">
Dashboard </a>

<form action="{{ route('customer.logout') }}"
method="POST"
class="d-inline">

@csrf

<button type="submit"
class="header-btn header-btn-danger">
Logout </button>

</form>

@else

<a href="{{ route('customer.login') }}"
class="header-btn header-btn-light">
Login </a>

<a href="{{ route('customer.register') }}"
class="header-btn header-btn-outline">
Register </a>

@endauth

</div>

</div>

</header>

<!-- ================= PAGE CONTENT ================= -->

<div class="container">

@yield('content')

</div>

<!-- ================= JS ================= -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>

</html>
