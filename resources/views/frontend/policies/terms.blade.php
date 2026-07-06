@extends('frontend.policies.layout')

@section('policy_title', 'Terms & Conditions')

@section('policy_body')
<p>By using the Lavisha Loom website and placing an order, you agree to these Terms & Conditions.</p>

<h2 class="h5 text-dark mt-4">Products & pricing</h2>
<p>We sell premium home textiles including bedsheets and related products. Prices are listed in INR and may change without notice. Errors in pricing or product description may be corrected before order confirmation.</p>

<h2 class="h5 text-dark mt-4">Orders & payments</h2>
<p>Orders are confirmed after successful payment (online via Razorpay) or placement for Cash on Delivery where available. We reserve the right to cancel orders in case of stock issues, pricing errors, or suspected fraud.</p>

<h2 class="h5 text-dark mt-4">Shipping & delivery</h2>
<p>Delivery timelines depend on your location and courier availability. Risk of loss passes to you upon delivery to the address provided.</p>

<h2 class="h5 text-dark mt-4">Returns</h2>
<p>Returns are governed by our <a href="{{ route('policies.refund') }}">Refund & Cancellation Policy</a>.</p>

<h2 class="h5 text-dark mt-4">Contact</h2>
<p>Questions about these terms: <a href="mailto:support@lavishaloom.com">support@lavishaloom.com</a>.</p>
@endsection
