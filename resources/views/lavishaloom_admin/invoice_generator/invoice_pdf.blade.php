<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Tax Invoice</title>

<style>
body {
    font-family: DejaVu Sans;
    font-size: 11px;
    color: #000;
}

.logo { width: 120px; }

.company-section td {
    border: none;
    vertical-align: top;
}

.title {
    text-align: center;
    font-size: 16px;
    font-weight: bold;
    margin-top: 10px;
}

.subtitle {
    text-align: center;
    font-size: 11px;
    margin-bottom: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #000;
    padding: 6px;
}

th { font-weight: bold; }

.no-border td { border: none; }

.right { text-align: right; }

.bold { font-weight: bold; }

.terms {
    font-size: 10px;
    margin-top: 20px;
}
</style>
</head>

<body>

@php
$companyState = "punjab";

if(isset($order)) {
    $invoice = $order;
    $items = $order->orderItems;
    $stateFromInvoice = strtolower(trim($order->address->state ?? ''));
} else {
    $stateFromInvoice = strtolower(trim($invoice->customer_state ?? ''));
}

$isSameState = $stateFromInvoice === $companyState;
@endphp


{{-- HEADER --}}
<table class="company-section">
<tr>
<td width="20%">
<img src="{{ public_path('images/logo.png') }}" class="logo">
</td>
<td width="80%">
<strong>Lavisha & Loom</strong><br>
833, Lovely Ashiana Villas, Sunrise City,<br>
Sector 124, Kharar, Punjab - 140301<br>
GSTIN: 03DSAPM7423J1ZT
</td>
</tr>
</table>

<div class="title">TAX INVOICE</div>
<div class="subtitle">Original For Recipient</div>


{{-- INVOICE INFO --}}
<table class="no-border">
<tr>
<td width="50%">
<strong>Invoice No:</strong><br>
{{ $invoice->invoice_number }}
</td>

<td width="50%">
@if(isset($order))
<strong>Order No:</strong><br>
{{ $order->order_number ?? '' }}
@endif
</td>
</tr>

<tr>
<td>
<strong>Date:</strong><br>
{{ \Carbon\Carbon::parse($invoice->created_at)->format('d-m-Y H:i') }}
</td>
</tr>
</table>

<br>


{{-- BILL TO / SHIP TO --}}
<table>
<tr>
<th width="50%">Bill To:</th>
<th width="50%">Ship To:</th>
</tr>

<tr>
<td>
@if(isset($order))
{{ $order->address->full_name ?? '' }}<br>
{{ $order->address->address_line1 ?? '' }}<br>
{{ $order->address->city ?? '' }},
{{ $order->address->state ?? '' }} - {{ $order->address->pincode ?? '' }}
@else
{{ $invoice->customer_name }}<br>
{{ $invoice->customer_address }}
@endif
</td>

<td>
@if(isset($order))
{{ $order->address->full_name ?? '' }}<br>
{{ $order->address->address_line1 ?? '' }}<br>
{{ $order->address->city ?? '' }},
{{ $order->address->state ?? '' }} - {{ $order->address->pincode ?? '' }}
@else
{{ $invoice->customer_name }}<br>
{{ $invoice->customer_address }}
@endif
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
<th>Gross</th>
<th>Taxable</th>
<th>GST</th>
<th>Total</th>
</tr>
</thead>

<tbody>
@php 
$i = 1;
$totalGST = 0;
@endphp

@foreach($items as $item)

@if(isset($order))

@php
$lineTotal = $item->price * $item->quantity;
$gstPercent = $item->product->category->gst_percentage ?? 5;
$gstAmount = ($lineTotal * $gstPercent) / (100 + $gstPercent);
$taxable = $lineTotal - $gstAmount;
$totalGST += $gstAmount;
@endphp

<tr>
<td>{{ $i++ }}</td>
<td>{{ $item->product->name ?? '' }}</td>
<td>{{ $item->product->hsn_code ?? '6304' }}</td>
<td>{{ $item->quantity }}</td>
<td class="right">{{ number_format($item->price,2) }}</td>
<td class="right">{{ number_format($taxable,2) }}</td>
<td class="right">
@if($isSameState)
CGST+SGST {{ $gstPercent }}%<br>
{{ number_format($gstAmount,2) }}
@else
IGST {{ $gstPercent }}%<br>
{{ number_format($gstAmount,2) }}
@endif
</td>
<td class="right">{{ number_format($lineTotal,2) }}</td>
</tr>

@else

@php
$taxable = $item->price - $item->gst_amount;
$totalGST += $item->gst_amount;
@endphp

<tr>
<td>{{ $i++ }}</td>
<td>{{ $item->category_name }}</td>
<td>{{ $item->hsn_code }}</td>
<td>1</td>
<td class="right">{{ number_format($item->price,2) }}</td>
<td class="right">{{ number_format($taxable,2) }}</td>
<td class="right">
@if($isSameState)
CGST+SGST {{ $item->gst_percentage }}%<br>
{{ number_format($item->gst_amount,2) }}
@else
IGST {{ $item->gst_percentage }}%<br>
{{ number_format($item->gst_amount,2) }}
@endif
</td>
<td class="right">{{ number_format($item->total,2) }}</td>
</tr>

@endif

@endforeach
</tbody>
</table>

<br>


{{-- TOTALS --}}
<table>
<tr>
<td class="right bold">Total GST:</td>
<td width="150" class="right bold">
{{ number_format($totalGST,2) }}
</td>
</tr>

<tr>
<td class="right bold">Grand Total:</td>
<td class="right bold">
{{ number_format($invoice->total_amount,2) }}
</td>
</tr>
</table>

<br>

<div>
<strong>Amount in Words:</strong>
{{ number_format($invoice->total_amount,2) }} Rupees Only
</div>

<div class="terms">
<strong>Terms & Conditions</strong><br>
1. Invoice value is inclusive of applicable GST charged under forward charge mechanism.<br>
2. Taxable value shown is exclusive of GST; tax calculated as per place of supply.<br>
3. Any promotional or payment-based discounts are already adjusted in gross value.<br>
4. Returns/exchanges are subject to Lavisha & Loom’s return policy in effect at purchase.<br>
5. Minor variations in product color/packaging may occur.<br>
6. Tax is not payable under reverse charge.<br>
7. Computer-generated invoice.<br>
8. Jurisdiction: Punjab, India.
</div>

</body>
</html>