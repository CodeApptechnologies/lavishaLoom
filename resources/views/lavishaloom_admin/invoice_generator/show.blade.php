@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container mt-4">

    <h3>Invoice #{{ $invoice->invoice_number }}</h3>

    <div class="card p-3 mb-3">
        <strong>Customer:</strong> {{ $invoice->customer_name }} <br>
        {{ $invoice->customer_address }} <br>
        {{ $invoice->customer_phone }}
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Category</th>
                <th>HSN</th>
                <th>Price</th>
                <th>GST</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
        @foreach($invoice->items as $item)
            <tr>
                <td>{{ $item->category_name }}</td>
                <td>{{ $item->hsn_code }}</td>
                <td>₹ {{ number_format($item->price,2) }}</td>
                <td>₹ {{ number_format($item->gst_amount,2) }}</td>
                <td>₹ {{ number_format($item->total,2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="text-end">
        <p><strong>Taxable Amount:</strong> ₹ {{ number_format($invoice->subtotal,2) }}</p>
        <p><strong>Total GST:</strong> ₹ {{ number_format($invoice->gst_amount,2) }}</p>
        <h4><strong>Grand Total:</strong> ₹ {{ number_format($invoice->total_amount,2) }}</h4>
    </div>

</div>

@endsection