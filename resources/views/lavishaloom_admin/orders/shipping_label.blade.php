<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<style>
@page {
    size: 4in 6in;
    margin: 10px;
}

body {
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 11px;
    margin: 0;
}

.header {
    text-align: center;
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 6px;
}

.section-title {
    font-weight: bold;
    font-size: 12px;
    margin-top: 6px;
    border-bottom: 1px solid #000;
}

.box {
    margin-bottom: 5px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 5px;
}

table, th, td {
    border: 1px solid #000;
}

th, td {
    padding: 4px;
    font-size: 10px;
}

.cod-box {
    border: 2px solid #000;
    padding: 6px;
    margin-top: 6px;
    text-align: center;
    font-weight: bold;
    font-size: 12px;
}

.return {
    margin-top: 8px;
    font-size: 9px;
    line-height: 1.3;
    border-top: 1px solid #000;
    padding-top: 5px;
}

.small-note {
    font-size: 9px;
}
</style>
</head>
<body>

<div class="header">
    Lavisha & Loom
</div>

{{-- ================= ORDER INFO ================= --}}

<div class="box">
    <strong>Order #:</strong> {{ $order->order_number ?? '-' }} <br>
    <strong>Invoice:</strong> {{ $order->invoice_number ?? '-' }} <br>
    <strong>Date:</strong> {{ optional($order->created_at)->format('d M Y') }}
</div>

{{-- ================= SHIP TO ================= --}}

@php
    $customer = $order->customer ?? null;
    $address  = $order->address ?? null;
@endphp

<div class="section-title">Ship To</div>
<div class="box">
    {{ $customer->name ?? 'Customer' }} <br>

    {{ $address->address_line1 ?? '' }} <br>
    {{ $address->address_line2 ?? '' }} <br>

    {{ $address->city ?? '' }}
    {{ $address->state ? ', '.$address->state : '' }}
    {{ $address->pincode ? ' - '.$address->pincode : '' }} <br>

    @if(!empty($address->phone))
        Phone: {{ $address->phone }}
    @endif
</div>

{{-- ================= PRODUCTS ================= --}}

<div class="section-title">Product Details (Inclusive of Taxes)</div>

<table>
<thead>
<tr>
    <th>Product</th>
    <th>HSN</th>
    <th>Qty</th>
    <th>Total ₹</th>
</tr>
</thead>
<tbody>

@php 
    $grandTotal = 0; 
    $items = $order->items ?? $order->orderItems ?? [];
@endphp

@foreach($items as $item)

@php
    $qty        = $item->quantity ?? 0;
    $price      = $item->price ?? 0;
    $lineTotal  = $item->total_price ?? ($price * $qty);
    $grandTotal += $lineTotal;
@endphp

<tr>
    <td>
        {{ $item->product_name ?? 'N/A' }}

        @if(isset($item->gst_percent))
            <div class="small-note">
                GST: {{ $item->gst_percent ?? 0 }}% 
                (₹{{ number_format($item->gst_amount ?? 0, 2) }})
            </div>
        @endif
    </td>

    <td>
        {{ !empty($item->hsn_code) ? $item->hsn_code : '-' }}
    </td>

    <td>{{ $qty }}</td>

    <td>₹{{ number_format($lineTotal, 2) }}</td>
</tr>

@endforeach

<tr>
    <td colspan="3"><strong>Total (Inclusive of Taxes)</strong></td>
    <td>
        <strong>
            ₹{{ number_format($order->total_amount ?? $grandTotal, 2) }}
        </strong>
    </td>
</tr>

</tbody>
</table>

{{-- ================= COD ================= --}}

@if(strtolower($order->payment_method ?? '') === 'cod')
<div class="cod-box">
    CASH ON DELIVERY <br>
    ₹{{ number_format($order->total_amount ?? $grandTotal, 2) }}
</div>
@endif

{{-- ================= RETURN ADDRESS ================= --}}

<div class="return">
    <strong>If undeliverable, return to:</strong><br><br>

    Lavisha & Loom <br>
    #833 Lovely Ashiana Villas,<br>
    Sunrise City, Sector 124,<br>
    Kharar (Mohali), Punjab - 140301<br>
    Phone: +91-XXXXXXXX
</div>

</body>
</html>