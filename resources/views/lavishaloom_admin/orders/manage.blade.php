@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">All Orders</h3>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success auto-hide">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger auto-hide">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment Method</th>
                        <th>Payment Status</th>
                        <th>Order Status</th>
                        <th>Return Info</th>
                        <th>Date</th>
                        <th>Invoice</th>
                        <th>Tracking</th>
                        <th>Shipping Label</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($orders as $order)

                    @php
                        $status = strtolower(trim($order->order_status));
                        $paymentStatus = strtolower(trim($order->payment_status ?? 'pending'));
                        $isCOD = strtolower($order->payment_method ?? '') === 'cod';

                        // 🔥 FIX: normalize old + new values
                        if ($paymentStatus === 'paid') {
                            $paymentStatus = 'success';
                        }

                        if ($paymentStatus === 'completed') {
                            $paymentStatus = 'success';
                        }
                    @endphp

                    <tr>

                        <td>{{ $order->invoice_number ?? $order->id }}</td>

                        <td>{{ $order->customer->name ?? 'Guest' }}</td>

                        <td>₹ {{ number_format($order->total_amount, 2) }}</td>

                        <td>
                            @if($isCOD)
                                <span class="badge bg-warning text-dark">COD</span>
                            @else
                                <span class="badge bg-success">Online</span>
                            @endif
                        </td>

                        {{-- PAYMENT STATUS --}}
                        <td>

                            @if($isCOD)

                                <form method="POST"
                                      action="{{ route('lavishaloom_admin.orders.payment.update', $order->id) }}">
                                    @csrf

                                    <select name="payment_status"
                                            onchange="this.form.submit()"
                                            class="form-select form-select-sm">

                                        <option value="pending" {{ $paymentStatus=='pending'?'selected':'' }}>
                                            Pending
                                        </option>

                                        {{-- ✅ FIXED --}}
                                        <option value="paid" {{ $paymentStatus=='success'?'selected':'' }}>
                                            Paid
                                        </option>

                                    </select>
                                </form>

                            @else

                                <span class="badge bg-success">
                                    {{ ucfirst($paymentStatus) }}
                                </span>

                            @endif

                        </td>

                        {{-- ORDER STATUS --}}
                        <td>
                            <form method="POST"
                                  action="{{ route('lavishaloom_admin.orders.manage.update', $order->id) }}">
                                
                                @csrf

                                <select name="order_status"
                                        onchange="this.form.submit()"
                                        class="form-select form-select-sm order-status-dropdown">

                                    <option value="pending" {{ $status=='pending'?'selected':'' }}>Pending</option>
                                    <option value="confirmed" {{ $status=='confirmed'?'selected':'' }}>Confirmed</option>
                                    <option value="processing" {{ $status=='processing'?'selected':'' }}>Processing</option>
                                    <option value="shipped" {{ $status=='shipped'?'selected':'' }}>Shipped</option>
                                    <option value="delivered" {{ $status=='delivered'?'selected':'' }}>Delivered</option>
                                    <option value="cancelled" {{ $status=='cancelled'?'selected':'' }}>Cancelled</option>

                                    <option value="return_requested" {{ $status=='return_requested'?'selected':'' }}>
                                        Return Requested
                                    </option>

                                    <option value="return_approved" {{ $status=='return_approved'?'selected':'' }}>
                                        Return Approved
                                    </option>

                                    <option value="return_declined" {{ $status=='return_declined'?'selected':'' }}>
                                        Return Declined
                                    </option>

                                </select>
                            </form>
                        </td>

                        {{-- RETURN INFO --}}
                        <td>
                            @if($status === 'return_requested')
                                <span class="badge bg-warning text-dark">Requested</span>

                                @if($order->return_reason)
                                    <div style="font-size:12px;margin-top:5px;">
                                        <strong>Reason:</strong><br>
                                        {{ $order->return_reason }}
                                    </div>
                                @endif

                                @if($order->return_image)
                                    <div style="margin-top:5px;">
                                        <img src="{{ asset('storage/'.$order->return_image) }}" width="50">
                                    </div>
                                @endif

                            @elseif($status === 'return_approved')
                                <span class="badge bg-success">Approved</span>

                            @elseif($status === 'return_declined')
                                <span class="badge bg-danger">Declined</span>

                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        <td>{{ $order->created_at->format('d M Y') }}</td>

                        {{-- INVOICE --}}
                        <td>
                            @if($order->invoice_number)
                                <a href="{{ route('lavishaloom_admin.orders.invoice', $order->id) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-primary">
                                    Invoice
                                </a>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>

                        <td>
                            <div style="min-width:160px;">
                                <div><strong>ID:</strong> {{ $order->tracking_id ?: 'N/A' }}</div>
                                <div><strong>Courier:</strong> {{ $order->courier_name ?: 'N/A' }}</div>
                                @if($order->tracking_url)
                                    <div><a href="{{ $order->tracking_url }}" target="_blank">Open</a></div>
                                @else
                                    <div class="text-muted">No link</div>
                                @endif
                                <a href="{{ route('lavishaloom_admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary mt-2">Edit</a>
                            </div>
                        </td>

                        {{-- SHIPPING --}}
                        <td>
                            @if(in_array($status, ['pending','confirmed','shipped']))
                                <a href="{{ route('lavishaloom_admin.orders.shipping.label', $order->id) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-success">
                                   Download Label
                                </a>
                            @else
                                <span class="text-muted">Not Available</span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="10" class="text-center py-4">
                            No orders found.
                        </td>
                    </tr>

                @endforelse

                </tbody>
            </table>

        </div>
    </div>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>

</div>

@endsection

@section('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    let isUpdating = false;

    // ORDER STATUS AUTO SUBMIT
    document.querySelectorAll('.order-status-dropdown').forEach(function(select){

        select.addEventListener('change', function(){

            isUpdating = true;

            this.form.submit();
        });

    });

    // PAYMENT STATUS AUTO SUBMIT
    document.querySelectorAll('select[name="payment_status"]').forEach(function(select){

        select.addEventListener('change', function(){

            isUpdating = true;

            this.form.submit();
        });

    });

    // AUTO REFRESH EVERY 5 SECONDS
    setInterval(function () {

        // DON'T REFRESH WHILE USER IS WORKING
        if (isUpdating) {
            return;
        }

        let activeElement = document.activeElement;

        if (
            activeElement &&
            (
                activeElement.classList.contains('order-status-dropdown') ||
                activeElement.name === 'payment_status'
            )
        ) {
            return;
        }

        location.reload();

    }, 5000);

    // AUTO HIDE ALERTS
    setTimeout(function(){

        document.querySelectorAll('.auto-hide').forEach(function(el){

            el.style.transition = '0.4s';
            el.style.opacity = '0';

            setTimeout(function(){
                el.style.display = 'none';
            }, 400);

        });

    }, 3000);

});

</script>

@endsection