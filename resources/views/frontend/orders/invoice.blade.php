<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Tax Invoice</title>

<style>
@page { size: A4 portrait; margin: 10mm; }
html, body{margin:0;padding:0;}
body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#333;line-height:1.2;}
.container{padding:8px;}
.header-table td{border:none;vertical-align:top;}
.logo{height:55px;}
.company-name{font-size:16px;font-weight:bold;}
.invoice-title{font-size:14px;font-weight:bold;}
table{width:100%;border-collapse:collapse;page-break-inside:auto;}
tr, th, td{page-break-inside:avoid;page-break-after:auto;}
th{background:#f4f4f4;font-weight:bold;}
th,td{border:1px solid #ccc;padding:4px;}
.no-border td{border:none;}
.text-right{text-align:right;}
.bold{font-weight:bold;}
.small{font-size:9px;color:#555;}
.summary-table td{border:none;padding:3px;}
.summary-box{border:1px solid #ccc;background:#fbfbfb;padding:10px;margin-top:16px;page-break-inside:avoid;}
.summary-box h4{margin:0 0 8px;font-size:13px;text-transform:uppercase;letter-spacing:0.5px;}
.amount-box{background:#f9f9f9;padding:6px;border:1px solid #ddd;margin-top:10px;page-break-inside:avoid;}
</style>
</head>

<body>
<div class="container">

{{-- HEADER --}}
<table class="header-table">
<tr>
<td width="60%">
<img src="{{ public_path('images/logo.png') }}" class="logo"><br>
<div class="company-name">Lavisha & Loom</div>
833, Lovely Ashiana Villas, Sunrise City,<br>
Sector 124, Kharar, Punjab - 140301<br>
GSTIN: 03DSAPM7423J1ZT
</td>

<td width="40%" class="text-right">

<div class="invoice-title">TAX INVOICE</div>
Original For Recipient<br><br>

<strong>Invoice No:</strong><br>
{{ $order->invoice_number ?? ('LL-INV-' . str_pad($order->id,5,'0',STR_PAD_LEFT)) }}<br><br>

<strong>Order No:</strong><br>
{{ $order->order_number }}<br><br>

<strong>Date:</strong><br>
{{ $order->created_at->format('d-m-Y H:i') }}

@if(!empty($order->coupon_code))
<br><br>
<strong>Coupon Applied:</strong><br>
{{ $order->coupon_code }}
@endif

</td>
</tr>
</table>

<hr>

{{-- BILL TO --}}
<table class="no-border">
<tr>

<td width="50%">
<strong>Bill To:</strong><br>
{{ $order->address->full_name ?? '' }}<br>
{{ $order->address->address_line1 ?? '' }}<br>
{{ $order->address->city ?? '' }},
{{ $order->address->state ?? '' }} -
{{ $order->address->pincode ?? '' }}
</td>

<td width="50%">
<strong>Ship To:</strong><br>
{{ $order->address->full_name ?? '' }}<br>
{{ $order->address->address_line1 ?? '' }}<br>
{{ $order->address->city ?? '' }},
{{ $order->address->state ?? '' }} -
{{ $order->address->pincode ?? '' }}
</td>

</tr>
</table>

<br>

{{-- ITEMS --}}
<table>
<thead>
<tr>
<th>#</th>
<th>Description</th>
<th>HSN</th>
<th>Qty</th>
<th class="text-right">Gross</th>
<th class="text-right">Taxable</th>
<th class="text-right">GST</th>
<th class="text-right">Total</th>
</tr>
</thead>

<tbody>

@php
$totalTax = 0;
$itemsTotal = 0;
$sellerState="Punjab";
$buyerState=$order->address->state ?? '';
@endphp

@foreach($order->orderItems as $index => $item)

@php

/* COUPON ALREADY APPLIED IN ORDER ITEMS */

$gross = $item->total_price;

$gst = $item->gst_amount;

$taxable = $gross - $gst;

$total = $gross;

$totalTax += $gst;
$itemsTotal += $total;

$hsn=!empty($item->hsn_code) ? $item->hsn_code : 'N/A';

$taxLabel=($buyerState==$sellerState) ? "CGST+SGST":"IGST";

@endphp

<tr>

<td>{{ $index+1 }}</td>
<td>{{ $item->product_name }}</td>
<td>{{ $hsn }}</td>
<td>{{ $item->quantity }}</td>

<td class="text-right">{{ number_format($gross,2) }}</td>

<td class="text-right">{{ number_format($taxable,2) }}</td>

<td class="text-right">
{{ $taxLabel }} {{ $item->gst_percent }}%<br>
{{ number_format($gst,2) }}
</td>

<td class="text-right bold">
{{ number_format($total,2) }}
</td>

</tr>

@endforeach

</tbody>
</table>

<br>

{{-- SUMMARY --}}
@php

$finalPayable = $order->total_amount;
$itemsActualTotal = $order->orderItems->sum(function ($item) {
    return ($item->price ?? 0) * ($item->quantity ?? 0);
});
$couponDiscount = $order->discount_amount ?? max(0, $itemsActualTotal - $finalPayable);

@endphp

<div class="summary-box">
    <h4>Invoice Summary</h4>
    <table class="summary-table" width="100%">
    <tr>

<td width="70%"></td>

<td width="30%">
<table width="100%">

<tr>
<td class="bold">Items Total:</td>
<td class="text-right bold">
{{ number_format($itemsActualTotal,2) }}
</td>
</tr>

@if(!empty($order->coupon_code) || $couponDiscount > 0)
<tr>
<td class="bold">Coupon Code:</td>
<td class="text-right bold">
{{ $order->coupon_code ?? 'N/A' }}
</td>
</tr>
@endif

@if($couponDiscount>0)

<tr>
<td class="bold">Coupon Discount:</td>
<td class="text-right bold">
- {{ number_format($couponDiscount,2) }}
</td>
</tr>

@endif

<tr>
<td class="bold">Payable Amount:</td>
<td class="text-right bold">
{{ number_format($finalPayable,2) }}
</td>
</tr>

<tr>
<td class="bold">Total GST (Inclusive):</td>
<td class="text-right bold">
{{ number_format($totalTax,2) }}
</td>
</tr>

</table>
</td>

</tr>
</table>
</div>

<div class="amount-box bold">

Amount in Words:<br>

{{ number_format($finalPayable,2) }} Rupees Only

</div>

<table width="100%" style="margin-top:12px;border:1px solid #ddd;">
<tr>
<td style="background:#f4f4f4;padding:6px;" class="bold">
Terms & Conditions
</td>
</tr>

<tr>
<td style="padding:8px;font-size:10px;line-height:1.4;">

1. Invoice value inclusive of GST under forward charge.<br>
2. Tax calculated as per place of supply.<br>
3. Promotional discounts already adjusted in final invoice value.<br>
4. Returns governed by Lavisha & Loom policy.<br>
5. Minor variations may occur.<br>
6. Reverse charge not applicable.<br>
7. Computer generated invoice.<br>
8. Jurisdiction: Punjab, India.

</td>
</tr>
</table>

</div>
</body>
</html>