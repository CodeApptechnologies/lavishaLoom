@extends('layouts.app')

@section('content')

<div class="container py-5">

<div class="row justify-content-center">
<div class="col-md-8">

<div class="card shadow-sm border-0">
<div class="card-body">

<h3 class="mb-4 fw-semibold">Complete Payment</h3>

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
{{ session('error') }}
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div id="payment-alert" class="alert alert-danger d-none" role="alert"></div>

<div class="row mb-4">

<div class="col-md-6">
<h5 class="mb-3">Order Details</h5>
<div class="bg-light p-3 rounded">
<p><strong>Order Number:</strong> {{ $order->order_number }}</p>
<p><strong>Order Date:</strong> {{ $order->created_at->format('d M, Y') }}</p>
<p><strong>Status:</strong> <span class="badge bg-warning">{{ ucfirst($order->order_status) }}</span></p>
</div>
</div>

<div class="col-md-6">
<h5 class="mb-3">Shipping Address</h5>
<div class="bg-light p-3 rounded">
<p><strong>{{ $order->address->full_name }}</strong></p>
<p>{{ $order->address->address_line1 }}</p>
@if($order->address->address_line2)
<p>{{ $order->address->address_line2 }}</p>
@endif
<p>{{ $order->address->city }}, {{ $order->address->state }} - {{ $order->address->pincode }}</p>
<p>{{ $order->address->country }}</p>
<p><strong>Phone:</strong> {{ $order->address->phone }}</p>
</div>
</div>

</div>

<hr>

<h5 class="mb-3">Order Items</h5>
<table class="table table-sm">
<thead>
<tr>
<th>Product</th>
<th>Quantity</th>
<th>Price</th>
<th>Total</th>
</tr>
</thead>
<tbody>
@foreach($order->orderItems as $item)
<tr>
<td>{{ $item->product_name }}</td>
<td>{{ $item->quantity }}</td>
<td>₹ {{ number_format($item->price, 2) }}</td>
<td>₹ {{ number_format($item->total_price, 2) }}</td>
</tr>
@endforeach
</tbody>
</table>

<hr>

<div class="row mb-4">
<div class="col-md-6 ms-auto">
<div class="d-flex justify-content-between mb-2">
<span>Subtotal:</span>
<span>₹ {{ number_format($order->subtotal_amount, 2) }}</span>
</div>
@if($order->discount_amount > 0)
<div class="d-flex justify-content-between mb-2 text-success">
<span>Discount:</span>
<span>- ₹ {{ number_format($order->discount_amount, 2) }}</span>
</div>
@endif
<hr>
<div class="d-flex justify-content-between fw-bold fs-5">
<span>Total Amount:</span>
<span id="amount-display">₹ {{ number_format($order->total_amount, 2) }}</span>
</div>
</div>
</div>

<div id="razorpay-button-container" class="mb-4">
    <div class="alert alert-warning small mb-3">
        <strong>“International cards are not supported” = Razorpay account not ready for cards yet.</strong>
        Your integration is fine (test API keys work). In <strong>Test mode</strong> complete <strong>both</strong>:
        <ol class="mb-0 mt-2">
            <li><strong>Cards</strong> tab → enable Credit/Debit cards (domestic).</li>
            <li><strong>International payments</strong> tab → <strong>Update Website Details</strong> (public URL + policies), submit request, wait until <strong>Active</strong>.</li>
        </ol>
        Until step 2 is approved, card <code>4111…</code> will keep failing even in test mode.
    </div>

    <div class="alert alert-info small mb-3">
        <strong>When cards are enabled — test card details:</strong>
        <ul class="mb-0 mt-2">
            <li><strong>Domestic Visa:</strong> <code>4111 1111 1111 1111</code></li>
            <li><strong>Domestic Mastercard (try if Visa fails):</strong> <code>5267 3181 8797 5449</code></li>
            <li><strong>Name on card:</strong> <code>Test User</code> or <code>{{ $order->address->full_name }}</code></li>
            <li><strong>Expiry:</strong> <code>12/30</code> · <strong>CVV:</strong> <code>123</code></li>
            <li>If a test page shows <strong>Success / Failure</strong> buttons, click <strong>Success</strong> (no real OTP needed).</li>
        </ul>
    </div>

    <button id="razorpay-pay-button" type="button" class="btn btn-primary btn-lg w-100 mb-2">
        <i class="fas fa-lock me-2"></i>
        <span class="pay-btn-label">Pay ₹ {{ number_format($order->total_amount, 2) }} with Razorpay</span>
    </button>
</div>

<p class="text-center text-muted small">
<i class="fas fa-shield-alt me-1"></i> Your payment is secure and encrypted via Razorpay
</p>

</div>
</div>

</div>
</div>

</div>

@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    const ORDER_ID = {{ $order->id }};
    const SUCCESS_URL = @json(route('order.success', $order->id));
    const CREATE_ORDER_URL = @json(route('payment.createOrder'));
    const VERIFY_URL = @json(route('payment.verify'));
    const FAILED_URL = @json(route('payment.failed'));
    const CSRF_TOKEN = @json(csrf_token());
    const PAY_AMOUNT_LABEL = @json(number_format($order->total_amount, 2));

    const payButton = document.getElementById('razorpay-pay-button');
    const paymentAlert = document.getElementById('payment-alert');

    function showError(message) {
        if (!paymentAlert) {
            alert(message);
            return;
        }
        paymentAlert.textContent = message;
        paymentAlert.classList.remove('d-none');
    }

    function clearError() {
        if (paymentAlert) {
            paymentAlert.classList.add('d-none');
            paymentAlert.textContent = '';
        }
    }

    function setButtonLoading(button, loading) {
        if (!button) return;
        if (loading) {
            button.disabled = true;
            button.dataset.originalHtml = button.innerHTML;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Opening card payment...';
        } else {
            button.disabled = false;
            if (button.dataset.originalHtml) {
                button.innerHTML = button.dataset.originalHtml;
                delete button.dataset.originalHtml;
            }
        }
    }

    function resetPayButton() {
        if (!payButton) return;
        payButton.disabled = false;
        payButton.innerHTML = '<i class="fas fa-lock me-2"></i><span class="pay-btn-label">Pay ₹ ' + PAY_AMOUNT_LABEL + ' with Razorpay</span>';
    }

    function loadRazorpayScript() {
        return new Promise(function (resolve, reject) {
            if (typeof Razorpay !== 'undefined') {
                return resolve();
            }

            const existingScript = document.querySelector('script[data-razorpay-library]');
            if (existingScript) {
                existingScript.addEventListener('load', resolve);
                existingScript.addEventListener('error', function () {
                    reject(new Error('Unable to load Razorpay checkout library. Refresh and try again.'));
                });
                return;
            }

            const script = document.createElement('script');
            script.src = 'https://checkout.razorpay.com/v1/checkout.js';
            script.async = true;
            script.dataset.razorpayLibrary = 'true';
            script.onload = function () {
                if (typeof Razorpay === 'undefined') {
                    return reject(new Error('Razorpay library loaded, but Razorpay object is unavailable.'));
                }
                resolve();
            };
            script.onerror = function () {
                reject(new Error('Unable to load Razorpay checkout library. Check your network or browser extensions.'));
            };
            document.head.appendChild(script);
        });
    }

    function createRazorpayOrder() {
        return fetch(CREATE_ORDER_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ order_id: ORDER_ID }),
        }).then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Could not start payment. Please try again.');
                }
                return data;
            });
        });
    }

    function openRazorpayCheckout(data) {
        if (typeof Razorpay === 'undefined') {
            throw new Error('Razorpay checkout could not load. Check your internet connection and refresh.');
        }

        const options = {
            key: data.razorpay_key_id,
            currency: 'INR',
            name: 'Lavisha Loom',
            description: 'Order #' + data.order_number,
            order_id: data.razorpay_order_id,
            handler: function (response) {
                verifyPayment(response);
            },
            prefill: {
                name: data.customer_name || 'Test User',
                email: data.customer_email || '',
                contact: data.customer_phone || '',
            },
            notes: { order_id: String(ORDER_ID) },
            theme: { color: '#000000' },
            modal: {
                ondismiss: function () {
                    resetPayButton();
                },
            },
        };

        const rzp = new Razorpay(options);
        rzp.on('payment.failed', function (response) {
            handlePaymentError(response.error);
        });
        rzp.open();
    }

    function verifyPayment(response) {
        clearError();
        setButtonLoading(payButton, true);

        fetch(VERIFY_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                razorpay_payment_id: response.razorpay_payment_id,
                razorpay_order_id: response.razorpay_order_id,
                razorpay_signature: response.razorpay_signature,
            }),
        })
            .then(function (res) {
                return res.json().then(function (data) {
                    if (!res.ok || !data.success) {
                        throw new Error(data.message || 'Payment verification failed');
                    }
                    window.location.href = SUCCESS_URL;
                });
            })
            .catch(function (err) {
                showError(err.message || 'Payment verification failed');
                resetPayButton();
            });
    }

    function handlePaymentError(error) {
        let message = (error && (error.description || error.reason || error.code)) || 'Unknown error';
        if (/international/i.test(message)) {
            message += ' Complete Razorpay Dashboard → Cards (enable) + International payments (Update Website Details & get Active).';
        }
        showError('Payment failed: ' + message);

        fetch(FAILED_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ order_id: ORDER_ID, error: error }),
        }).catch(function () {});

        resetPayButton();
    }

    function startPayment() {
        clearError();
        setButtonLoading(payButton, true);

        createRazorpayOrder()
            .then(function (data) {
                return loadRazorpayScript().then(function () {
                    return data;
                });
            })
            .then(function (data) {
                setButtonLoading(payButton, false);
                openRazorpayCheckout(data);
            })
            .catch(function (err) {
                showError(err.message || 'Unable to start Razorpay payment.');
                resetPayButton();
            });
    }

    if (payButton) {
        payButton.addEventListener('click', startPayment);
    }
})();
</script>
@endpush
