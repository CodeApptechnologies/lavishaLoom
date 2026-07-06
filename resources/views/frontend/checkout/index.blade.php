@extends('layouts.app')

@section('content')

<div class="container py-5">

<h3 class="mb-4 fw-semibold">Checkout</h3>

@if(session('error'))
<div class="alert alert-danger">
{{ session('error') }}
</div>
@endif

@php
$codGrandTotal = 0;
$onlineGrandTotal = 0;

$coupon = session('coupon');

$codDiscount = 0;
$onlineDiscount = 0;

/* ✅ FIX FLAG (NEW LINE ADDED) */
$returnCouponApplied = false;
@endphp

@foreach($cart as $id => $item)

@php
$product = \App\Models\Product::find($id);

$codTotal = $product->cod_price * $item['quantity'];
$onlineTotal = $product->online_price * $item['quantity'];

$codGrandTotal += $codTotal;
$onlineGrandTotal += $onlineTotal;

$isValid = true;

if($coupon){

    if(!empty($coupon['product_id']) && $coupon['product_id'] != $id){
        $isValid = false;
    }

    if(!empty($coupon['category_id']) && $product->category_id != $coupon['category_id']){
        $isValid = false;
    }

    if($isValid){

        // ✅ RETURN COUPON FIX (CHANGED LINE)
        if(isset($coupon['amount']) && !$returnCouponApplied){
            $codDiscount = $coupon['amount'];
            $onlineDiscount = $coupon['amount'];
            $returnCouponApplied = true;
        }

        // ✅ ADMIN COUPON SAME
        elseif(isset($coupon['discount_percent'])){
            $codDiscount += ($codTotal * ($coupon['discount_percent'] ?? 0)) / 100;
            $onlineDiscount += ($onlineTotal * ($coupon['discount_percent'] ?? 0)) / 100;
        }

    }

}
@endphp

@endforeach

@php
$codGrandTotalAfterCoupon = max(0, $codGrandTotal - $codDiscount);
$onlineGrandTotalAfterCoupon = max(0, $onlineGrandTotal - $onlineDiscount);
@endphp

<form method="POST" action="{{ route('checkout.store') }}" id="checkout-form">
@csrf

<div class="row g-4">

{{-- LEFT --}}
<div class="col-md-7">

<div class="card shadow-sm border-0 mb-4">
<div class="card-body">

<h5 class="mb-3">Select Shipping Address</h5>

@if(isset($addresses) && $addresses->count() > 0)

@foreach($addresses as $address)

<div class="form-check border rounded p-3 mb-3">

<input type="radio"
name="address_id"
value="{{ $address->id }}"
class="form-check-input"
id="address{{ $address->id }}"
{{ $defaultAddress && $defaultAddress->id == $address->id ? 'checked' : '' }}>

<label class="form-check-label w-100" for="address{{ $address->id }}">

<strong>{{ $address->full_name }}</strong><br>

{{ $address->address_line1 }}<br>

@if($address->address_line2)
{{ $address->address_line2 }}<br>
@endif

{{ $address->city }},
{{ $address->state }} -
{{ $address->pincode }}<br>

{{ $address->country }}<br>

Phone: {{ $address->phone }}

@if($address->is_default)
<span class="badge bg-success ms-2">Default</span>
@endif

</label>

</div>

@endforeach

@endif

<div class="form-check mt-3">
<input type="radio" name="address_id" value="" id="newAddressOption" class="form-check-input">
<label class="form-check-label" for="newAddressOption">
Add New Address
</label>
</div>

<div id="newAddressForm" style="display:none;" class="mt-3">

<input type="text" name="full_name" class="form-control mb-2" placeholder="Full Name">
<input type="text" name="phone" class="form-control mb-2" placeholder="Phone">
<input type="text" name="address_line1" class="form-control mb-2" placeholder="Address Line 1">
<input type="text" name="address_line2" class="form-control mb-2" placeholder="Address Line 2">
<input type="text" name="city" class="form-control mb-2" placeholder="City">
<input type="text" name="state" class="form-control mb-2" placeholder="State">
<input type="text" name="pincode" class="form-control mb-2" placeholder="Pincode">

</div>

<a href="{{ route('customer.addresses') }}" class="d-block mt-3">
Manage Addresses
</a>

</div>
</div>

<div class="card shadow-sm border-0">
<div class="card-body">

<h5 class="mb-3">Payment Method</h5>

<div class="form-check mb-2">
<input type="radio" name="payment_method" value="cod" class="form-check-input payment-method" checked>
<label class="form-check-label">
Cash on Delivery
<strong class="ms-2">(₹ {{ number_format($codGrandTotalAfterCoupon,2) }})</strong>
</label>
</div>

<div class="form-check">
<input type="radio" name="payment_method" value="razorpay" class="form-check-input payment-method">
<label class="form-check-label">
Pay with Razorpay
<strong class="ms-2">(₹ {{ number_format($onlineGrandTotalAfterCoupon,2) }})</strong>
</label>
</div>

<div id="razorpay-checkout-action" class="mt-3 d-none">
    <button type="button" id="checkout-razorpay-button" class="btn btn-primary w-100">
        Pay ₹ <span id="checkout-razorpay-amount">{{ number_format($onlineGrandTotalAfterCoupon,2) }}</span> with Razorpay
    </button>
</div>

</div>
</div>

</div>

{{-- RIGHT --}}
<div class="col-md-5">

<div class="card shadow-sm border-0">
<div class="card-body">

<h5 class="mb-3">Order Summary</h5>

@foreach($cart as $id => $item)

@php
$product = \App\Models\Product::find($id);
$total = $product->cod_price * $item['quantity'];
@endphp

<div class="d-flex justify-content-between mb-2 item-row"
data-id="{{ $id }}"
data-cod="{{ $product->cod_price }}"
data-online="{{ $product->online_price }}"
data-qty="{{ $item['quantity'] }}"
data-category="{{ $product->category_id }}">

<span>{{ $item['name'] }} (x{{ $item['quantity'] }})</span>
<span class="item-total">₹ {{ number_format($total,2) }}</span>

</div>

@endforeach

<hr>

<div class="d-flex justify-content-between">
<span>Subtotal</span>
<span id="subtotal">₹ {{ number_format($codGrandTotal,2) }}</span>
</div>

@if($coupon)
<div class="d-flex justify-content-between text-success">
<span>Coupon ({{ $coupon['code'] }})</span>
<span id="discount">- ₹ {{ number_format($codDiscount,2) }}</span>
</div>
@endif

<hr>

<div class="d-flex justify-content-between">
<strong>Total:</strong>
<strong id="grand-total">₹ {{ number_format($codGrandTotalAfterCoupon,2) }}</strong>
</div>

<div id="payment-alert" class="alert alert-danger d-none mt-3" role="alert"></div>

<button type="submit" id="checkout-submit-button" class="btn btn-dark w-100 mt-4">
Place Order
</button>

</div>
</div>

</div>

</div>

</form>

</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>

document.querySelectorAll('input[name="address_id"]').forEach(radio=>{
radio.addEventListener('change',function(){

if(this.id === 'newAddressOption'){
document.getElementById('newAddressForm').style.display = 'block';
}else{
document.getElementById('newAddressForm').style.display = 'none';
}

});
});

let coupon = @json(session('coupon'));

function updateTotal(method){

let subtotal = 0;
let discount = 0;

/* ✅ FLAG ADDED */
let returnApplied = false;

document.querySelectorAll('.item-row').forEach(row=>{

let qty = parseInt(row.dataset.qty);
let id = row.dataset.id;
let category = row.dataset.category;

let price = method === 'cod'
? parseFloat(row.dataset.cod)
: parseFloat(row.dataset.online);

let total = price * qty;

subtotal += total;

let isValid = true;

if(coupon){

if(coupon.product_id && coupon.product_id != id){
isValid = false;
}

if(coupon.category_id && coupon.category_id != category){
isValid = false;
}

if(isValid){

// ✅ FIXED RETURN COUPON
if(coupon.amount && !returnApplied){
discount = coupon.amount;
returnApplied = true;
}

// ✅ ADMIN SAME
else if(coupon.discount_percent){
discount += (total * coupon.discount_percent)/100;
}

}

}

row.querySelector('.item-total').innerText =
"₹ " + total.toFixed(2);

});

let finalTotal = subtotal - discount;

document.getElementById('subtotal').innerText =
"₹ " + subtotal.toFixed(2);

if(document.getElementById('discount')){
document.getElementById('discount').innerText =
"- ₹ " + discount.toFixed(2);
}

document.getElementById('grand-total').innerText =
"₹ " + finalTotal.toFixed(2);

}

document.querySelectorAll('.payment-method').forEach(radio=>{
radio.addEventListener('change',function(){
updateTotal(this.value);
updateCheckoutButtonVisibility(this.value);
});
});

updateTotal('cod');
updateCheckoutButtonVisibility('cod');

// Show new address form if "Add New Address" is pre-selected on load
let newAddrRadio = document.getElementById('newAddressOption');
if(newAddrRadio && newAddrRadio.checked){
    document.getElementById('newAddressForm').style.display = 'block';
}

const checkoutForm = document.getElementById('checkout-form');
const checkoutRazorpayAction = document.getElementById('razorpay-checkout-action');
const checkoutRazorpayButton = document.getElementById('checkout-razorpay-button');
const checkoutSubmitButton = document.getElementById('checkout-submit-button');
const orderTotalElement = document.getElementById('grand-total');
const CHECKOUT_STORE_URL = @json(route('checkout.store'));
const CREATE_ORDER_URL = @json(route('payment.createOrder'));
const VERIFY_URL = @json(route('payment.verify'));
const FAILED_URL = @json(route('payment.failed'));
const SUCCESS_URL_TEMPLATE = @json(route('order.success', '__order_id__'));

function updateCheckoutButtonVisibility(method) {
    if (!checkoutRazorpayAction || !checkoutSubmitButton) return;

    if (method === 'razorpay') {
        checkoutRazorpayAction.classList.remove('d-none');
        checkoutSubmitButton.classList.add('d-none');
        const amount = parseAmountFromText(orderTotalElement.textContent);
        document.getElementById('checkout-razorpay-amount').textContent = amount;
    } else {
        checkoutRazorpayAction.classList.add('d-none');
        checkoutSubmitButton.classList.remove('d-none');
    }
}

function parseAmountFromText(text) {
    return text.replace(/[^0-9.]/g, '').trim();
}

function getSelectedPaymentMethod() {
    const selected = document.querySelector('input[name="payment_method"]:checked');
    return selected ? selected.value : 'cod';
}

function setButtonLoading(button, loading) {
    if (!button) return;
    if (loading) {
        button.disabled = true;
        button.dataset.originalHtml = button.innerHTML;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
    } else {
        button.disabled = false;
        if (button.dataset.originalHtml) {
            button.innerHTML = button.dataset.originalHtml;
            delete button.dataset.originalHtml;
        }
    }
}

function showError(message) {
    const paymentAlert = document.getElementById('payment-alert');
    if (!paymentAlert) {
        alert(message);
        return;
    }
    paymentAlert.textContent = message;
    paymentAlert.classList.remove('d-none');
}

function clearError() {
    const paymentAlert = document.getElementById('payment-alert');
    if (paymentAlert) {
        paymentAlert.textContent = '';
        paymentAlert.classList.add('d-none');
    }
}

async function createRazorpayOrder(orderId) {
    const response = await fetch(CREATE_ORDER_URL, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': @json(csrf_token()),
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
        body: JSON.stringify({ order_id: orderId }),
    });

    const data = await response.json();
    if (!response.ok || !data.success) {
        throw new Error(data.message || 'Failed to create Razorpay order.');
    }
    return data;
}

async function verifyPayment(response, successUrl) {
    const result = await fetch(VERIFY_URL, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': @json(csrf_token()),
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
        body: JSON.stringify({
            razorpay_payment_id: response.razorpay_payment_id,
            razorpay_order_id: response.razorpay_order_id,
            razorpay_signature: response.razorpay_signature,
        }),
    });

    const data = await result.json();
    if (!result.ok || !data.success) {
        throw new Error(data.message || 'Payment verification failed.');
    }
    window.location.href = successUrl;
}

function openRazorpayCheckout(data, successUrl) {
    if (typeof Razorpay === 'undefined') {
        throw new Error('Razorpay checkout could not load. Refresh and try again.');
    }

    const options = {
        key: data.razorpay_key_id,
        currency: 'INR',
        name: 'Lavisha Loom',
        description: 'Order #' + data.order_number,
        order_id: data.razorpay_order_id,
        handler: function (response) {
            verifyPayment(response, successUrl).catch(function (error) {
                showError(error.message || 'Payment verification failed.');
                setButtonLoading(checkoutRazorpayButton, false);
            });
        },
        prefill: {
            name: data.customer_name || '',
            email: data.customer_email || '',
            contact: data.customer_phone || '',
        },
        notes: { order_id: String(data.order_id) },
        theme: { color: '#000000' },
        modal: {
            ondismiss: function () {
                setButtonLoading(checkoutRazorpayButton, false);
            },
        },
    };

    const rzp = new Razorpay(options);
    rzp.on('payment.failed', function (response) {
        const error = response.error || {};
        let message = error.description || error.reason || error.code || 'Unknown payment error.';
        if (/international/i.test(message)) {
            message += ' Complete Razorpay Dashboard → Cards + International payments.';
        }
        showError('Payment failed: ' + message);

        fetch(FAILED_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token()),
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ order_id: data.order_id, error: error }),
        }).catch(function () {});

        setButtonLoading(checkoutRazorpayButton, false);
    });

    rzp.open();
}

async function handleCheckoutSubmit(event) {
    const method = getSelectedPaymentMethod();
    if (method !== 'razorpay') {
        return;
    }

    event.preventDefault();
    clearError();
    setButtonLoading(checkoutRazorpayButton, true);

    try {
        const formData = new FormData(checkoutForm);
        const response = await fetch(CHECKOUT_STORE_URL, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        });

        const json = await response.json();
        if (!response.ok || !json.success) {
            throw new Error(json.message || 'Unable to create order.');
        }

        const data = await createRazorpayOrder(json.order_id);
        const successUrl = SUCCESS_URL_TEMPLATE.replace('__order_id__', json.order_id);
        openRazorpayCheckout(data, successUrl);
    } catch (error) {
        showError(error.message || 'Unable to start Razorpay payment.');
        setButtonLoading(checkoutRazorpayButton, false);
    }
}

if (checkoutForm) {
    checkoutForm.addEventListener('submit', handleCheckoutSubmit);
}

</script>

@endsection