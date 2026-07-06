@extends('lavishaloom_admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Tracking Details</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('lavishaloom_admin.orders.tracking.save') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Select Order</label>
                        <select name="order_id" class="form-select" required>
                            <option value="">Choose order</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
                                    {{ $order->order_number }} — {{ $order->customer->name ?? 'Guest' }} — ₹{{ number_format($order->total_amount, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tracking ID</label>
                        <input type="text" name="tracking_id" value="{{ old('tracking_id') }}" class="form-control" placeholder="Enter tracking number">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Courier Name</label>
                        <input type="text" name="courier_name" value="{{ old('courier_name') }}" class="form-control" placeholder="Enter courier name">
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Tracking URL</label>
                        <input type="url" name="tracking_url" value="{{ old('tracking_url') }}" class="form-control" placeholder="https://">
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Save Tracking Details</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <strong>Recent Orders</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Tracking ID</th>
                            <th>Courier</th>
                            <th>Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->customer->name ?? 'Guest' }}</td>
                                <td>{{ ucfirst($order->order_status) }}</td>
                                <td>{{ $order->tracking_id ?: '-' }}</td>
                                <td>{{ $order->courier_name ?: '-' }}</td>
                                <td>
                                    @if($order->tracking_url)
                                        <a href="{{ $order->tracking_url }}" target="_blank">Open</a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No orders found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
</div>
@endsection
