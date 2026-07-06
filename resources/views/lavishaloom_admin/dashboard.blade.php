<!DOCTYPE html>
<html>
<head>
    <title>Lavishaloom Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8f9fa;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #111;
            color: white;
            position: fixed;
            padding-top: 20px;
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #333;
        }

        .sidebar a.active {
            background: #444;
        }

        .main-content {
            margin-left: 220px;
            padding: 20px;
        }

        .topbar {
            background: #f5f5f5;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
        }

        .logout-btn {
            background: red;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            text-align: center;
        }

        .stat-card h3 {
            margin: 0;
            font-size: 26px;
        }

        .stat-card p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #777;
        }

        .card-total { border-left: 5px solid #000; }
        .card-active { border-left: 5px solid #28a745; }
        .card-inactive { border-left: 5px solid #ffc107; }
        .card-deleted { border-left: 5px solid #dc3545; }
    </style>
</head>

<body>

<div class="sidebar">
    <h3>Lavishaloom</h3>

    <a href="{{ route('lavishaloom_admin.dashboard') }}"
       class="{{ request()->routeIs('lavishaloom_admin.dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    <a href="{{ route('lavishaloom_admin.categories.index') }}"
       class="{{ request()->routeIs('lavishaloom_admin.categories.*') ? 'active' : '' }}">
        Categories
    </a>

    <a href="{{ route('lavishaloom_admin.products.index') }}"
       class="{{ request()->routeIs('lavishaloom_admin.products.*') ? 'active' : '' }}">
        Products
    </a>

    <a href="{{ route('lavishaloom_admin.blogs.index') }}"
       class="{{ request()->routeIs('lavishaloom_admin.blogs.*') ? 'active' : '' }}">
        Blogs
    </a>
</div>

<div class="main-content">

    <div class="topbar">
        <div>Admin Panel</div>

        <form method="POST" action="{{ route('lavishaloom_admin.logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div style="margin-top:20px;">

        <h2>Dashboard Overview</h2>

        <div class="dashboard-cards">

            <!-- CATEGORY CARDS -->
            <div class="stat-card card-total">
                <h3 id="totalCategories">0</h3>
                <p>Total Categories</p>
            </div>

            <div class="stat-card card-active">
                <h3 id="activeCategories">0</h3>
                <p>Active Categories</p>
            </div>

            <div class="stat-card card-inactive">
                <h3 id="inactiveCategories">0</h3>
                <p>Inactive Categories</p>
            </div>

            <div class="stat-card card-deleted">
                <h3 id="deletedCategories">0</h3>
                <p>Deleted Categories</p>
            </div>

            <!-- NEW ANALYTICS CARDS -->
            <div class="stat-card card-total">
                <h3 id="totalUsers">0</h3>
                <p>Total Users</p>
            </div>

            <div class="stat-card card-active">
                <h3 id="totalOrders">0</h3>
                <p>Total Orders</p>
            </div>

            <div class="stat-card card-active">
                <h3 id="deliveredOrders">0</h3>
                <p>Delivered Orders</p>
            </div>

            <div class="stat-card card-inactive">
                <h3 id="pendingOrders">0</h3>
                <p>Pending Orders</p>
            </div>

            <div class="stat-card card-total">
                <h3 id="totalRevenue">₹ 0</h3>
                <p>Total Revenue</p>
            </div>

            <div class="stat-card card-total">
                <h3 id="totalGST">₹ 0</h3>
                <p>Total GST Collected</p>
            </div>

        </div>

        <script>
        document.addEventListener("DOMContentLoaded", function() {

            fetch("{{ route('lavishaloom_admin.categories.analytics') }}")
            .then(res => res.json())
            .then(data => {
                document.getElementById('totalCategories').innerText = data.total ?? 0;
                document.getElementById('activeCategories').innerText = data.active ?? 0;
                document.getElementById('inactiveCategories').innerText = data.inactive ?? 0;
                document.getElementById('deletedCategories').innerText = data.deleted ?? 0;
            });

            fetch("{{ route('lavishaloom_admin.dashboard.analytics') }}")
            .then(res => res.json())
            .then(data => {
                document.getElementById('totalUsers').innerText = data.users ?? 0;
                document.getElementById('totalOrders').innerText = data.orders ?? 0;
                document.getElementById('deliveredOrders').innerText = data.delivered ?? 0;
                document.getElementById('pendingOrders').innerText = data.pending ?? 0;
                document.getElementById('totalRevenue').innerText = '₹ ' + (data.revenue ?? 0);
                document.getElementById('totalGST').innerText = '₹ ' + (data.gst ?? 0);
            });

        });
        </script>

        {{-- Page Content --}}
        @yield('content')

    </div>

</div>

</body>
</html>