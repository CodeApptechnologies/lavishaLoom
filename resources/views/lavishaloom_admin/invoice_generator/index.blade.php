@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>All Invoices</h3>

        <a href="{{ route('lavishaloom_admin.invoice.generator.create') }}"
           class="btn btn-primary">
            + Create Invoice
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Invoice No</th>
                            <th>Type</th>
                            <th>Customer</th>
                            <th>Total Amount</th>
                            <th>Date</th>
                            <th width="220">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($invoices as $invoice)

                            <tr>

                                <td>
                                    <strong>{{ $invoice->invoice_number }}</strong>
                                </td>

                                <td>
                                    @if($invoice->source === 'manual')
                                        <span class="badge bg-primary">Manual</span>
                                    @else
                                        <span class="badge bg-success">Online</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $invoice->customer_name ?? '-' }}
                                </td>

                                <td>
                                    ₹ {{ number_format($invoice->total_amount, 2) }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($invoice->created_at)->format('d-m-Y') }}
                                </td>

                                <td class="d-flex gap-2">

                                    {{-- VIEW --}}
                                    @if($invoice->source === 'manual')
                                        <a href="{{ route('lavishaloom_admin.invoice.generator.show', $invoice->id) }}"
                                           class="btn btn-sm btn-info">
                                            View
                                        </a>
                                    @else
                                        <a href="{{ route('lavishaloom_admin.orders.invoice', $invoice->id) }}"
                                           class="btn btn-sm btn-warning"
                                           target="_blank">
                                            View
                                        </a>
                                    @endif

                                    {{-- PDF --}}
                                    @if($invoice->source === 'online')
                                        <a href="{{ route('lavishaloom_admin.orders.invoice', $invoice->id) }}"
                                           class="btn btn-sm btn-dark"
                                           target="_blank">
                                            PDF
                                        </a>
                                    @else
                                        <a href="{{ url('lavishaloom-admin/invoice-generator/'.$invoice->id.'/pdf/'.$invoice->source) }}"
                                           class="btn btn-sm btn-dark"
                                           target="_blank">
                                            PDF
                                        </a>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    No invoices found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- PAGINATION SAFE --}}
            @if(method_exists($invoices, 'links'))
                <div class="mt-3">
                    {{ $invoices->links() }}
                </div>
            @endif

        </div>
    </div>

</div>

@endsection