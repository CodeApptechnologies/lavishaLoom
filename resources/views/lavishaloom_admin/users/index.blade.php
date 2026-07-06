@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>All Users</h4>

        {{-- SEARCH --}}
        <form method="GET" action="{{ route('lavishaloom_admin.users.index') }}" class="d-flex">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control me-2"
                   placeholder="Search name / email / phone">
            <button class="btn btn-dark">Search</button>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-bordered mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Orders</th>
                        <th>Cancelled</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>
                <tbody>

                @forelse($users as $user)

                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? 'N/A' }}</td>
                        <td>{{ $user->orders_count }}</td>
                        <td>{{ $user->cancelled_orders_count }}</td>
                        <td>
                            <button class="btn btn-sm btn-dark view-user"
                                    data-id="{{ $user->id }}">
                                View
                            </button>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            No users found.
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>

        </div>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>

</div>


{{-- ================= PREMIUM DRAWER ================= --}}

<div id="userDrawer" style="
    position: fixed;
    top: 0;
    right: -700px;
    width: 700px;
    height: 100%;
    background: #ffffff;
    box-shadow: -4px 0 20px rgba(0,0,0,0.15);
    overflow-y: auto;
    transition: 0.3s ease-in-out;
    z-index: 9999;
    padding: 30px;
">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 id="drawerUserName">User Details</h5>
        <button onclick="closeDrawer()" class="btn btn-sm btn-danger">Close</button>
    </div>

    <div id="drawerContent">
        Loading...
    </div>

</div>


<script>
document.querySelectorAll('.view-user').forEach(button => {

    button.addEventListener('click', function () {

        let userId = this.dataset.id;

        fetch(`/lavishaloom-admin/users/${userId}`)
            .then(res => res.json())
            .then(response => {

                if (!response.success) return;

                let data = response.user;

                document.getElementById('drawerUserName').innerText = data.name;

                /* ADDRESS */
                let addressHtml = 'No address found';
                if (data.addresses && data.addresses.length > 0) {
                    let addr = data.addresses[0];
                    addressHtml = `
                        ${addr.address_line1 ?? ''}<br>
                        ${addr.city ?? ''}, ${addr.state ?? ''} - ${addr.pincode ?? ''}
                    `;
                }

                /* ORDERS */
                let ordersHtml = '';

                if (data.orders && data.orders.length > 0) {

                    data.orders.forEach(order => {

                        let statusOptions = `
                            <select onchange="updateStatus(${order.id}, this.value)"
                                    class="form-select form-select-sm">
                                <option value="pending" ${order.order_status==='pending'?'selected':''}>Pending</option>
                                <option value="processing" ${order.order_status==='processing'?'selected':''}>Processing</option>
                                <option value="shipped" ${order.order_status==='shipped'?'selected':''}>Shipped</option>
                                <option value="delivered" ${order.order_status==='delivered'?'selected':''}>Delivered</option>
                                <option value="cancelled" ${order.order_status==='cancelled'?'selected':''}>Cancelled</option>
                            </select>
                        `;

                        ordersHtml += `
                            <tr>
                                <td>${order.invoice_number ?? 'N/A'}</td>
                                <td>₹ ${order.total_amount}</td>
                                <td>${statusOptions}</td>
                                <td>
                                    <a href="/lavishaloom-admin/orders/invoice/${order.id}" 
                                       target="_blank"
                                       class="btn btn-sm btn-primary">
                                       PDF
                                    </a>
                                </td>
                            </tr>
                        `;
                    });

                } else {
                    ordersHtml = `<tr><td colspan="4">No orders</td></tr>`;
                }

                document.getElementById('drawerContent').innerHTML = `
                    <p><strong>Email:</strong> ${data.email}</p>
                    <p><strong>Phone:</strong> ${data.phone ?? 'N/A'}</p>

                    <hr>

                    <h6>Shipping Address</h6>
                    <p>${addressHtml}</p>

                    <hr>

                    <div class="row text-center mb-3">
                        <div class="col">
                            <strong>${data.orders_count}</strong><br>Total Orders
                        </div>
                        <div class="col">
                            <strong>${data.delivered_orders_count}</strong><br>Delivered
                        </div>
                        <div class="col">
                            <strong>${data.cancelled_orders_count}</strong><br>Cancelled
                        </div>
                        <div class="col">
                            <strong>₹ ${data.total_revenue}</strong><br>Revenue
                        </div>
                    </div>

                    <hr>

                    <h6>Orders</h6>

                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>PDF</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${ordersHtml}
                        </tbody>
                    </table>
                `;

                document.getElementById('userDrawer').style.right = '0px';
            });
    });

});

function closeDrawer() {
    document.getElementById('userDrawer').style.right = '-700px';
}

function updateStatus(orderId, status) {

    fetch(`/lavishaloom-admin/orders/${orderId}/update-status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: status })
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
    });
}
</script>

@endsection