@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">All Invoices</h3>

    <!-- ================= FILTERS ================= -->

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('lavishaloom_admin.invoices.index') }}" class="row g-3">

                <div class="col-md-3">
                    <select name="year" class="form-select">
                        <option value="">Select Year</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="month" class="form-select">
                        <option value="">Select Month</option>
                        @for($m=1; $m<=12; $m++)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ date('F', mktime(0,0,0,$m,1)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-dark">Filter</button>
                    <a href="{{ route('lavishaloom_admin.invoices.index') }}"
                       class="btn btn-secondary">Reset</a>
                </div>

            </form>

        </div>
    </div>

    <!-- ================= TABLE ================= -->

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment Mode</th>
                        <th>Date</th>
                        <th>Download</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($invoices as $invoice)

                    <tr>
                        <td>{{ $invoice->invoice_number ?? 'N/A' }}</td>

                        <td>{{ $invoice->customer->name ?? 'Guest' }}</td>

                        <td>₹ {{ number_format($invoice->total_amount,2) }}</td>

                        <!-- 🔥 AUTO FETCH PAYMENT METHOD -->
                        <td>
                            @php
                                $method = strtolower($invoice->payment_method ?? '');
                            @endphp

                            @if($method === 'cod')
                                <span class="badge bg-warning text-dark">
                                    COD
                                </span>

                            @elseif($method === 'online' || $method === 'razorpay')
                                <span class="badge bg-success">
                                    Online Payment
                                </span>

                            @else
                                <span class="badge bg-secondary">
                                    {{ strtoupper($invoice->payment_method ?? 'N/A') }}
                                </span>
                            @endif
                        </td>

                        <td>{{ $invoice->created_at->format('d M Y') }}</td>

                        <td>
                            @if(($invoice->source ?? 'manual') === 'online')
                                <a href="{{ route('lavishaloom_admin.orders.invoice', $invoice->id) }}"
                                   class="btn btn-sm btn-primary"
                                   target="_blank">
                                    PDF
                                </a>
                            @else
                                <a href="{{ route('lavishaloom_admin.invoice.pdf', [$invoice->id, 'manual']) }}"
                                   class="btn btn-sm btn-primary"
                                   target="_blank">
                                    PDF
                                </a>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-4">
                            No invoices found.
                        </td>
                    </tr>

                @endforelse

                </tbody>
            </table>

        </div>
    </div>

    <div class="mt-3">
        {{ $invoices->links() }}
    </div>

</div>

@endsection