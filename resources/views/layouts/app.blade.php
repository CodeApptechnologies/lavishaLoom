<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>
@yield('title', config('app.name','Lavishaloom').' | Premium Bedsheets & Home Decor')
</title>

<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="@yield('meta_description','Lavishaloom - Premium Bedsheets & Home Decor')">

<link rel="canonical" href="{{ url()->current() }}">

<meta property="og:title" content="@yield('title',config('app.name','Lavishaloom'))">
<meta property="og:description" content="@yield('meta_description','Premium Bedsheets & Home Decor')">

<!-- ✅ CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.0/nouislider.min.css" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
font-family:'Segoe UI',sans-serif;
background:#fafafa;
overflow-x:hidden;
}

/* HEADER */

.main-header{
background:rgba(255,255,255,0.96);
backdrop-filter:blur(10px);
position:sticky;
top:0;
z-index:1000;
box-shadow:0 8px 30px rgba(0,0,0,0.05);
}

.logo-link{
    display:block;
    width:220px;
    height:150px;

    background-image:url('{{ url("/images/main-logo.png") }}');
    background-repeat:no-repeat;
    background-position:center;
    background-size:contain;

    flex-shrink:0;
}

/* MOBILE */

@media(max-width:768px){

.logo-link{
    width:160px;
    height:62px;
}

}

/* CATEGORY NAV */

.main-category-nav{
display:flex;
gap:22px;
align-items:center;
white-space:nowrap;
}

.main-category-item{position:relative;}

.main-category-item>a{
text-decoration:none;
font-weight:600;
font-size:15px;
color:#111;
padding-bottom:6px;
transition:0.3s;
}

.main-category-item>a:hover,
.main-category-item>a.active{
color:#c4001d;
}

/* MEGA MENU */

.mega-menu{
position:absolute;
top:120%;
left:0;
background:#fff;
min-width:250px;
padding:18px;
box-shadow:0 20px 45px rgba(0,0,0,0.12);
opacity:0;
visibility:hidden;
transform:translateY(10px);
transition:0.25s;
border-radius:12px;
z-index:999;
}

.main-category-item:hover .mega-menu{
opacity:1;
visibility:visible;
transform:translateY(0);
}

.mega-menu a{
display:block;
font-size:14px;
color:#444;
text-decoration:none;
padding:6px 0;
}

.mega-menu a:hover{
color:#c4001d;
}

/* SEARCH */

.search-wrapper{
display:flex;
border-radius:50px;
overflow:hidden;
background:#f2f2f2;
max-width:260px;
margin-left:auto;
}

.search-input{
border:none;
flex:1;
padding:12px 16px;
background:transparent;
outline:none;
font-size:14px;
}

.search-btn{
background:#111;
border:none;
color:#fff;
padding:0 18px;
}

.search-btn:hover{
background:#c4001d;
}

/* HEADER ICONS */

.header-icons{
display:flex;
justify-content:flex-end;
align-items:center;
gap:18px;
flex-wrap:nowrap;
min-width:220px;
}

.header-icons a{
text-decoration:none;
color:#111;
font-weight:500;
display:flex;
align-items:center;
gap:6px;
transition:0.3s;
white-space:nowrap;
}

.header-icons a:hover{
color:#c4001d;
}

.icon-wrapper{position:relative;}

.badge-count{
position:absolute;
top:-6px;
right:-10px;
background:#c4001d;
color:#fff;
font-size:11px;
padding:3px 6px;
border-radius:50%;
}

/* CUSTOMER DROPDOWN */

.customer-dropdown{
position:relative;
}

.customer-dropdown-menu{
position:absolute;
top:120%;
right:0;
background:#fff;
min-width:200px;
padding:12px 0;
border-radius:12px;
box-shadow:0 15px 35px rgba(0,0,0,0.12);
opacity:0;
visibility:hidden;
transform:translateY(10px);
transition:0.25s;
z-index:9999;
}

.customer-dropdown:hover .customer-dropdown-menu{
opacity:1;
visibility:visible;
transform:translateY(0);
}

.customer-dropdown-menu a,
.customer-dropdown-menu button{
display:block;
width:100%;
padding:8px 18px;
font-size:14px;
text-align:left;
background:none;
border:none;
text-decoration:none;
color:#333;
transition:0.2s;
cursor:pointer;
}

.customer-dropdown-menu a:hover,
.customer-dropdown-menu button:hover{
background:#f5f5f5;
color:#c4001d;
}

/* PRODUCT CARD */

.product-card{
transition:.35s;
border-radius:14px;
overflow:hidden;
background:#fff;
}

.product-card:hover{
transform:translateY(-6px);
box-shadow:0 18px 40px rgba(0,0,0,0.12);
}

.product-card img{
transition:.4s;
}

.product-card:hover img{
transform:scale(1.05);
}

/* HERO */

.hero-slider{
width:100%;
height:420px;
border-radius:18px;
overflow:hidden;
}

.hero-slider img{
width:100%;
height:420px;
object-fit:cover;
}

/* DEAL */

.deal-section{
background:#fff3f3;
padding:40px;
border-radius:18px;
margin-bottom:40px;
}

.deal-title{
font-size:28px;
font-weight:700;
color:#c4001d;
}

/* FOOTER */

.footer{
width:100vw;
margin-left:calc(-50vw + 50%);
background:linear-gradient(135deg,#050505,#111);
color:#fff;
padding:70px 0 25px;
margin-top:80px;
overflow:hidden;
position:relative;
}

/* CHAT WIDGET */
.chat-widget {
    position:fixed;
    bottom:24px;
    right:24px;
    z-index:1100;
    max-width:380px;
    width:auto;
    font-family:'Segoe UI',sans-serif;
    transition:transform .25s ease;
}

.chat-toggle {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    width:auto;
    min-width:240px;
    max-width:100%;
    border:none;
    border-radius:999px;
    padding:14px 18px;
    background:linear-gradient(135deg,#c4001d,#ff416c);
    color:#fff;
    box-shadow:0 20px 45px rgba(0,0,0,0.2);
    cursor:pointer;
}

.chat-toggle span {
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:700;
}

.chat-toggle i {
    font-size:1.25rem;
}

.chat-unread-count {
    background:#fff;
    color:#c4001d;
    border-radius:50%;
    min-width:26px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    font-size:0.85rem;
    font-weight:700;
    box-shadow:0 4px 16px rgba(0,0,0,0.12);
}

/* compact toggle applied directly to the button */
.chat-toggle.compact > span:first-child {
    display:none !important;
    visibility:hidden !important;
}

.chat-panel {
    margin-top:14px;
    background:#fff;
    border-radius:24px;
    box-shadow:0 30px 70px rgba(0,0,0,0.18);
    overflow:hidden;
    display:none;
    flex-direction:column;
    max-height:540px;
    border:1px solid rgba(17,24,39,0.08);
}

.chat-panel.active {
    display:flex;
}


/* When the chat panel is opened, hide the full "Need help? Chat now" label
   leaving the compact icon/button visible so it can be used to close. */
.chat-widget.open .chat-toggle span:first-child {
    display:none;
}

.chat-widget.open .chat-toggle {
    padding:10px 12px;
}
.chat-header {
    padding:18px 20px;
    background:#111;
    color:#fff;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.chat-header .header-info {
    display:flex;
    flex-direction:column;
    gap:4px;
}
    .chat-widget.open .chat-toggle > span:first-child {
        display:none !important;
        visibility:hidden !important;
        width:0 !important;
        margin:0 !important;
        padding:0 !important;
    }

    align-items:center;
    gap:6px;
    color:#a5f3fc;
    font-size:0.85rem;
}

.chat-header button {
    border:none;
    background:rgba(255,255,255,0.12);
    color:#fff;
    width:40px;
    height:40px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
}

.chat-messages {
    padding:20px;
    overflow-y:auto;
    flex:1;
    min-height:260px;
    background:#f7f9fb;
    display:flex;
    flex-direction:column;
    gap:12px;
}

.chat-message {
    max-width:82%;
    padding:14px 18px;
    border-radius:24px;
    position:relative;
    line-height:1.6;
    font-size:0.95rem;
    box-shadow:0 12px 30px rgba(15,23,42,0.08);
}

.chat-message.customer {
    align-self:flex-end;
    background:linear-gradient(135deg,#111,#333);
    color:#fff;
    border-bottom-right-radius:6px;
}

.chat-message.admin {
    align-self:flex-start;
    background:#fff;
    color:#111;
    border-bottom-left-radius:6px;
}

.chat-message small {
    display:block;
    margin-top:10px;
    font-size:0.78rem;
    color:rgba(100,116,139,0.8);
}

.chat-input-bar {
    display:flex;
    flex-direction:column;
    gap:14px;
    padding:18px 20px;
    background:#fff;
    border-top:1px solid #eef2f5;
}

.chat-input-bar textarea {
    width:100%;
    min-height:120px;
    border-radius:24px;
    border:1px solid #d1d5db;
    padding:18px 20px;
    outline:none;
    resize:none;
    font-size:1rem;
    color:#111;
    box-shadow: inset 0 1px 4px rgba(15,23,42,0.08);
}

.chat-input-bar textarea:focus {
    border-color:#111;
    box-shadow:0 0 0 4px rgba(17,24,39,0.06);
}

.chat-actions {
    display:flex;
    gap:12px;
    align-items:center;
    justify-content:flex-end;
    flex-wrap:wrap;
}

.chat-actions button {
    border:none;
    border-radius:18px;
    padding:14px 20px;
    font-weight:700;
    cursor:pointer;
    transition:transform .2s ease, box-shadow .2s ease;
    min-width:110px;
    flex:0 1 auto;
}

.chat-send-btn {
    background:#111;
    color:#fff;
    box-shadow:0 12px 30px rgba(0,0,0,0.16);
}

.chat-send-btn:hover,
.chat-end-btn:hover {
    transform:translateY(-1px);
}

.chat-end-btn {
    background:linear-gradient(135deg,#dc2626,#f43f5e);
    color:#fff;
    box-shadow:0 12px 30px rgba(220,38,38,0.2);
}

@media(max-width:576px){
    .chat-widget{right:12px;bottom:12px;max-width:95vw;}
    .chat-actions { flex-direction:column; align-items:stretch; }
    .chat-actions button { width:100%; }
}

/* QUICK VIEW */

.quick-view-modal{
position:fixed;
inset:0;
background:rgba(0,0,0,0.6);
display:none;
opacity:0;
visibility:hidden;
align-items:center;
justify-content:center;
z-index:9999;
transition:opacity .2s ease, visibility .2s ease;
}

.quick-view-modal.show{
display:flex;
opacity:1;
visibility:visible;
}

.quick-view-box{
background:#fff;
padding:25px;
border-radius:14px;
width:420px;
text-align:center;
}

.quick-view-box img{
width:100%;
height:240px;
object-fit:cover;
margin-bottom:10px;
border-radius:10px;
}

@media(max-width:992px){
.main-category-nav{display:none;}
}

</style>

@stack('styles')
<!-- ❌ REMOVED duplicate font-awesome -->

</head>
<body>

@php

$mainCategories = \App\Models\Category::active()
->main()->with('activeChildren')->take(6)->get();

$cartCount = 0;

if(session('cart')){
foreach(session('cart') as $item){
$cartCount += $item['quantity'];
}
}

$wishlistCount = 0;

if(auth('customer')->check()){
$wishlistCount = \App\Models\Wishlist::where('customer_id', auth('customer')->id())->count();
}

@endphp

<header class="main-header">

<div class="container-fluid px-4">

<div class="row align-items-center py-3 g-0">

<div class="col-4 col-lg-2">
<a href="{{ route('home') }}" class="logo-link"></a>

</div>

<div class="col-lg-5 d-none d-lg-block">

<div class="main-category-nav">

@foreach($mainCategories ?? [] as $category)

<div class="main-category-item">

<a href="{{ route('category.products',$category->slug) }}">
{{ $category->name }}
</a>

@if($category->activeChildren && $category->activeChildren->count())

<div class="mega-menu">

@foreach($category->activeChildren as $child)

<a href="{{ route('category.products',$child->slug) }}">
{{ $child->name }}
</a>

@endforeach

</div>

@endif

</div>

@endforeach

<div class="main-category-item">
<a href="{{ route('blogs.index') }}">Blogs</a>
</div>

</div>

</div>

<div class="col-lg-3 d-none d-lg-flex align-items-center justify-content-end">

<form action="{{ route('search') }}" method="GET" class="w-100">

<div class="search-wrapper">

<input type="text" name="query"
placeholder="Search..."
class="search-input">

<button type="submit" class="search-btn">
<i class="bi bi-search"></i>
</button>

</div>

</form>

</div>

<div class="col-8 col-lg-2 header-icons">

@auth('customer')

<div class="customer-dropdown">

<a href="javascript:void(0);">
<i class="bi bi-person-circle fs-5"></i>

<span class="d-none d-md-inline">
{{ explode(' ', auth('customer')->user()->name ?? 'User')[0] }}
</span>

</a>

<div class="customer-dropdown-menu">

<a href="{{ route('customer.dashboard') }}">My Orders</a>

<a href="{{ route('customer.addresses') }}">Manage Addresses</a>

<form method="POST" action="{{ route('customer.logout') }}">
@csrf
<button type="submit">Logout</button>
</form>

</div>

</div>

@else

<a href="{{ route('customer.login') }}">
<i class="bi bi-person fs-5"></i>
<span class="d-none d-md-inline">Login</span>
</a>

@endauth

<a href="{{ route('wishlist.index') }}" class="icon-wrapper">

<i class="bi bi-heart fs-5"></i>

<span class="badge-count {{ $wishlistCount==0?'d-none':'' }}" id="wishlistCount">
{{ $wishlistCount }}
</span>

</a>

<a href="{{ route('cart.index') }}" class="icon-wrapper">

<i class="bi bi-cart fs-5"></i>

<span class="badge-count {{ $cartCount==0?'d-none':'' }}" id="cartCount">
{{ $cartCount }}
</span>

</a>

</div>

</div>

</div>

</header>

@yield('full_width_section')

<div class="container mt-4">
@yield('content')
</div>

@auth('customer')
<div class="chat-widget" id="customerChatWidget">
    <button type="button" class="chat-toggle" id="chatToggleButton">
        <span><i class="bi bi-chat-dots"></i> Need help? Chat now</span>
        <span class="chat-unread-count d-none" id="chatUnreadCount">0</span>
    </button>

    <div class="chat-panel" id="chatPanel">
        <div class="chat-header">
            <div class="header-info">
                <strong>Live Support</strong>
                <span class="status"><i class="bi bi-circle-fill"></i> Usually replies in a few minutes</span>
            </div>
            <button type="button" id="chatCloseButton"><i class="bi bi-x-lg"></i></button>
        </div>

        <div class="chat-messages" id="chatMessages"></div>

        <form class="chat-input-bar" id="chatForm">
            <textarea id="chatMessageInput" placeholder="Type your message..." required></textarea>
            <div class="chat-actions">
                <button type="button" class="btn btn-outline-danger chat-end-btn" id="chatEndButton">End Chat</button>
                <button type="submit" class="btn btn-dark chat-send-btn">Send</button>
            </div>
        </form>
    </div>
</div>
@endauth

<div class="quick-view-modal" id="quickViewModal" style="display:none;">

<div class="quick-view-box">

<button type="button"
class="btn btn-sm btn-danger mb-2"
onclick="closeQuickView()">Close</button>

<img id="quickViewImage">

<h5 id="quickViewName"></h5>

<h4 class="text-danger" id="quickViewPrice"></h4>

<a id="quickViewLink"
class="btn btn-dark mt-2">
View Product </a>

</div>

</div>

<!-- ================= SCRIPTS ================= -->

<!-- ✅ Bootstrap FIRST (FIX) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    if (typeof bootstrap === "undefined") {
        console.error("Bootstrap not loaded");
        return;
    }

    document.querySelectorAll('.modal').forEach(function(modalEl) {
        bootstrap.Modal.getOrCreateInstance(modalEl);
    });

});
</script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function(){

/* ================= QUICK VIEW ================= */

window.openQuickView = function(name,image,price,link){
    const modal = document.getElementById("quickViewModal");
    modal.classList.add('show');
    modal.style.display = "flex";

    document.getElementById("quickViewName").innerText=name;
    document.getElementById("quickViewImage").src=image;
    document.getElementById("quickViewPrice").innerText="₹ "+price;
    document.getElementById("quickViewLink").href=link;

}

window.closeQuickView = function(){
    const modal = document.getElementById("quickViewModal");
    modal.classList.remove('show');
    modal.style.display="none";
}

/* ================= SWIPER ================= */

if(document.querySelector('.hero-slider')){

new Swiper('.hero-slider', {
loop:true,
autoplay:{delay:3500},
pagination:{el:'.swiper-pagination'}
});

}

/* ================= IMAGE HOVER ================= */

document.querySelectorAll(".product-image").forEach(img=>{

let original = img.src;
let second = img.dataset.image2;

if(second){

img.addEventListener("mouseenter",()=> img.src=second);

img.addEventListener("mouseleave",()=> img.src=original);

}

});

/* ================= CART FLY ================= */

document.querySelectorAll(".add-to-cart-btn").forEach(btn=>{

btn.addEventListener("click",function(){

let cart = document.querySelector(".bi-cart");
if(!cart) return;

let img = this.closest(".product-card")?.querySelector("img");
if(!img) return;

let fly = img.cloneNode(true);

fly.style.position="fixed";
fly.style.zIndex="9999";
fly.style.width="80px";
fly.style.borderRadius="10px";

let rect = img.getBoundingClientRect();

fly.style.top = rect.top+"px";
fly.style.left = rect.left+"px";

document.body.appendChild(fly);

let cartRect = cart.getBoundingClientRect();

setTimeout(()=>{

fly.style.transition="all 1s ease";

fly.style.top = cartRect.top+"px";
fly.style.left = cartRect.left+"px";
fly.style.opacity="0.2";

},10);

setTimeout(()=> fly.remove(),1000);

});

});

/* ================= WISHLIST ================= */

document.addEventListener("click", function(e){

const btn = e.target.closest(".ajax-wishlist-btn");

if(!btn) return;

e.preventDefault();

const url = btn.dataset.url;

const token = document
.querySelector('meta[name="csrf-token"]')
.getAttribute('content');

fetch(url,{

method:"POST",

headers:{
"X-CSRF-TOKEN": token,
"X-Requested-With":"XMLHttpRequest",
"Accept":"application/json"
}

})
.then(res => res.json())

.then(data => {

if(data.redirect){

window.location.href = data.redirect;
return;

}

const icon = btn.querySelector("i");

if(icon){

if(data.status === "added"){

icon.classList.remove("bi-heart");

icon.classList.add("bi-heart-fill","text-danger");

btn.classList.remove("btn-outline-danger");

btn.classList.add("btn-danger");

}

if(data.status === "removed"){

icon.classList.remove("bi-heart-fill","text-danger");

icon.classList.add("bi-heart");

btn.classList.remove("btn-danger");

btn.classList.add("btn-outline-danger");

}

}

const countEl = document.getElementById("wishlistCount");

if(countEl && data.wishlistCount !== undefined){

countEl.innerText = data.wishlistCount;

countEl.classList.toggle(
"d-none",
data.wishlistCount == 0
);

}

})
.catch(err => console.log(err));

});

});

</script>

@auth('customer')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleButton = document.getElementById('chatToggleButton');
        const closeButton = document.getElementById('chatCloseButton');
        const endButton = document.getElementById('chatEndButton');
        const chatPanel = document.getElementById('chatPanel');
        const chatWidget = document.getElementById('customerChatWidget');
        const messagesContainer = document.getElementById('chatMessages');
        const chatForm = document.getElementById('chatForm');
        const messageInput = document.getElementById('chatMessageInput');
        const unreadCountEl = document.getElementById('chatUnreadCount');

        let lastMessageId = 0;
        let sessionLoaded = false;
        let currentSessionId = null;

        // debug helper
        if (window.location.hostname === '127.0.0.1' || window.location.hostname === 'localhost') {
            console.info('Chat widget: scripts initialized');
        }

        function formatTimestamp(timestamp) {
            const date = new Date(timestamp);
            return date.toLocaleString('en-IN', { hour: '2-digit', minute: '2-digit', day: 'numeric', month: 'short' });
        }

        function appendMessage(message) {
            if (!message || !message.id) {
                return;
            }

            if (document.getElementById('chatMessage_' + message.id)) {
                return;
            }

            const el = document.createElement('div');
            el.className = 'chat-message ' + (message.sender === 'customer' ? 'customer' : 'admin');
            el.id = 'chatMessage_' + message.id;
            el.innerHTML = '<div>' + message.message.replace(/\n/g, '<br>') + '</div>' +
                '<small>' + formatTimestamp(message.created_at) + '</small>';

            messagesContainer.appendChild(el);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
            lastMessageId = Math.max(lastMessageId, message.id);
        }

        function renderMessages(messages) {
            messages.forEach(appendMessage);
        }

        function fetchSession() {
            fetch("{{ route('customer.chat.session') }}", {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) return;
                sessionLoaded = true;
                currentSessionId = data.session?.id || null;
                messagesContainer.innerHTML = '';
                if (Array.isArray(data.messages)) {
                    renderMessages(data.messages);
                }
                if (data.messages && data.messages.length) {
                    lastMessageId = data.messages[data.messages.length - 1].id || 0;
                } else {
                    lastMessageId = 0;
                }
            })
            .catch(() => {});
        }

        function pollMessages() {
            if (!chatPanel.classList.contains('active')) {
                return;
            }

            if (!sessionLoaded) {
                fetchSession();
                return;
            }

            fetch("{{ route('customer.chat.messages.fetch') }}?last_id=" + lastMessageId, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) return;
                if (Array.isArray(data.messages)) {
                    renderMessages(data.messages);
                }
            })
            .catch(() => {});
        }

        function sendMessage(event) {
            event.preventDefault();
            const value = messageInput.value.trim();
            if (!value) {
                return;
            }

            const formData = new FormData();
            formData.append('message', value);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

            fetch("{{ route('customer.chat.messages.send') }}", {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) return;
                messageInput.value = '';
                appendMessage(data.message);
            })
            .catch(() => {});
        }

        function endChat() {
            fetch("{{ route('customer.chat.end') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) return;
                messagesContainer.innerHTML = '';
                lastMessageId = 0;
                currentSessionId = null;
                sessionLoaded = false;
                chatPanel.classList.remove('active');
                if (chatWidget) chatWidget.classList.remove('open');
                if (toggleButton) toggleButton.classList.remove('compact');
            })
            .catch(() => {});
        }

        toggleButton.addEventListener('click', function() {
            // toggle panel
            chatPanel.classList.toggle('active');

            // ensure widget 'open' state follows panel visibility
            if (chatPanel.classList.contains('active')) {
                if (chatWidget) chatWidget.classList.add('open');
                if (toggleButton) toggleButton.classList.add('compact');
                console.debug('Chat widget opened');
            } else {
                if (chatWidget) chatWidget.classList.remove('open');
                if (toggleButton) toggleButton.classList.remove('compact');
                console.debug('Chat widget closed');
            }

            if (!sessionLoaded) {
                fetchSession();
            }
        });

        closeButton.addEventListener('click', function() {
            chatPanel.classList.remove('active');
            if (chatWidget) chatWidget.classList.remove('open');
            if (toggleButton) toggleButton.classList.remove('compact');
        });

        endButton.addEventListener('click', function() {
            endChat();
        });

        chatForm.addEventListener('submit', sendMessage);

        setInterval(pollMessages, 5000);
        fetchSession();
    });
</script>
@endauth

@include('components.footer')

@yield('scripts')
@stack('scripts')
</body>
</html>