@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h3 class="mb-4">Your Wishlist</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($wishlistItems->count() > 0)

        <div class="row">

            @foreach($wishlistItems as $item)

                @php
                    $product = $item->product;
                @endphp

                @if($product)

                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">

                        <img src="{{ asset('storage/' . $product->image1) }}"
                             class="card-img-top"
                             style="height:220px; object-fit:cover;">

                        <div class="card-body">

                            <h6>{{ $product->name }}</h6>

                            <p class="mb-2">
                                ₹ {{ number_format($product->final_price, 2) }}
                            </p>

                        </div>

                        <div class="card-footer bg-white">

                            <!-- Move To Cart -->
                            <form method="POST"
                                  action="{{ route('cart.add', $product->id) }}"
                                  class="mb-2">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button class="btn btn-dark btn-sm w-100">
                                    Move to Cart
                                </button>
                            </form>

                            <!-- Remove -->
                            <form method="POST"
                                  action="{{ route('wishlist.remove', $product->id) }}">
                                @csrf
                                <button class="btn btn-outline-danger btn-sm w-100">
                                    Remove
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

                @endif

            @endforeach

        </div>

    @else

        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <h5>Your wishlist is empty.</h5>
                <a href="{{ route('home') }}" class="btn btn-dark mt-3">
                    Continue Shopping
                </a>
            </div>
        </div>

    @endif

</div>

@endsection