<!DOCTYPE html>

<html>
<head>
    <title>Lavishaloom Admin</title>


<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: #f4f6f9;
    }

    .sidebar {
        width: 250px;
        height: 100vh;
        background: linear-gradient(180deg, #0f0f0f, #1c1c1c);
        color: #fff;
        position: fixed;
        padding-top: 30px;
        box-shadow: 4px 0 20px rgba(0,0,0,0.3);
    }

    .sidebar h4 {
        text-align: center;
        margin-bottom: 50px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #ccc;
        padding: 14px 25px;
        text-decoration: none;
        font-size: 15px;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .sidebar a:hover {
        background: rgba(255,255,255,0.05);
        color: #fff;
        padding-left: 30px;
    }

    .sidebar a.active {
        background: rgba(255,255,255,0.08);
        color: #fff;
        border-left: 3px solid #0d6efd;
    }

    .main-content {
        margin-left: 250px;
        padding: 25px;
    }

    .topbar {
        background: #fff;
        padding: 15px 25px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
</style>


</head>

<body>

<div class="sidebar">
    <h4>Lavishaloom</h4>

<!-- Customers -->
<a href="{{ route('lavishaloom_admin.dashboard') }}"
   class="{{ request()->routeIs('lavishaloom_admin.dashboard') ? 'active' : '' }}">
    <i class="bi bi-people-fill"></i> Customers
</a>

<!-- Chats -->
<a href="{{ route('lavishaloom_admin.chats.index') }}"
   class="{{ request()->routeIs('lavishaloom_admin.chats.*') ? 'active' : '' }}">
    <i class="bi bi-chat-left-text-fill"></i> Customer Chats
    <span class="badge bg-danger ms-auto d-none" id="adminChatBadge">0</span>
</a>

<!-- Categories -->
<a href="{{ route('lavishaloom_admin.categories.index') }}"
   class="{{ request()->routeIs('lavishaloom_admin.categories.*') ? 'active' : '' }}">
    <i class="bi bi-tags-fill"></i> Categories
</a>

<!-- Products -->
<a href="{{ route('lavishaloom_admin.products.index') }}"
   class="{{ request()->routeIs('lavishaloom_admin.products.*') ? 'active' : '' }}">
    <i class="bi bi-box-seam-fill"></i> Products
</a>

<!-- All Invoices -->
<a href="{{ route('lavishaloom_admin.invoices.index') }}"
   class="{{ request()->routeIs('lavishaloom_admin.invoices.*') ? 'active' : '' }}">
    <i class="bi bi-receipt-cutoff"></i> All Invoices
</a>

<!-- All Orders -->
<a href="{{ route('lavishaloom_admin.orders.manage') }}"
   class="{{ request()->routeIs('lavishaloom_admin.orders.manage') ? 'active' : '' }}">
    <i class="bi bi-bag-check-fill"></i> All Orders
</a>

<!-- Coupons -->
<a href="{{ route('lavishaloom_admin.coupons.index') }}"
   class="{{ request()->routeIs('lavishaloom_admin.coupons.*') ? 'active' : '' }}">
    <i class="bi bi-ticket-perforated-fill"></i> Coupons
</a>

<!-- Blogs -->
<a href="{{ route('lavishaloom_admin.blogs.index') }}"
   class="{{ request()->routeIs('lavishaloom_admin.blogs.*') ? 'active' : '' }}">
    <i class="bi bi-newspaper"></i> Blogs
</a>

<!-- Tracking Details -->
<a href="{{ route('lavishaloom_admin.orders.tracking.index') }}"
   class="{{ request()->routeIs('lavishaloom_admin.orders.tracking.*') ? 'active' : '' }}">
    <i class="bi bi-truck"></i> Tracking Details
</a>

</div>

<div class="main-content">


<div class="topbar">
    <strong>Admin Panel</strong>

    <form action="{{ route('lavishaloom_admin.logout') }}" method="POST">
        @csrf
        <button class="btn btn-danger btn-sm">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>

@yield('content')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        function refreshAdminChatNotifications() {
            fetch("{{ route('lavishaloom_admin.chats.notifications') }}", {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('adminChatBadge');
                if (!badge) return;
                if (data.success && data.unreadCount > 0) {
                    badge.innerText = data.unreadCount;
                    badge.classList.remove('d-none');
                } else {
                    badge.classList.add('d-none');
                }
            })
            .catch(() => {});
        }

        refreshAdminChatNotifications();
        setInterval(refreshAdminChatNotifications, 10000);
    });
</script>

</div>

</body>
</html>
