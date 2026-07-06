@extends('layouts.app')

@section('content')

<div class="container py-4">

    <h4 class="mb-4">
        Search Results for
        <span style="color:#e60023;">
            "{{ $query }}"
        </span>
    </h4>

    @if($products->count())

        <div class="row">

            @foreach($products as $product)

                <div class="col-md-3 col-6 mb-4">

                    <div class="card h-100 shadow-sm border-0">

                        <a href="{{ route('product.show', $product->slug) }}">

                            <img src="{{ asset('storage/' . $product->image1) }}"
                                 class="card-img-top"
                                 style="height:220px; object-fit:cover;">

                        </a>

                        <div class="card-body text-center">

                            <h6 class="fw-bold mb-2">
                                {{ $product->name }}
                            </h6>

                            <p class="text-danger fw-bold mb-3">

                                ₹{{ number_format($product->cod_price, 2) }}

                            </p>

                            <a href="{{ route('product.show', $product->slug) }}"
                               class="btn btn-sm btn-outline-danger">

                                View Product

                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="text-center py-5">

            <i class="bi bi-search"
               style="font-size:50px; color:#ccc;"></i>

            <h5 class="mt-3">
                No products found
            </h5>

            <p class="text-muted">
                Try searching with different keywords.
            </p>

            <a href="{{ route('home') }}"
               class="btn btn-danger">

                Back to Home

            </a>

        </div>

    @endif

</div>

@endsection