@extends('layouts.app')

@section('content')

<div class="container py-4">

    <h3 class="mb-4 fw-bold">My Wishlist ❤️</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm p-4 text-center">

        <i class="bi bi-heart"
           style="font-size:50px; color:#e60023;"></i>

        <h5 class="mt-3">Your wishlist is empty</h5>

        <p class="text-muted">
            Add products you love and they will appear here.
        </p>

        <a href="{{ route('home') }}"
           class="btn btn-danger mt-2">
            Continue Shopping
        </a>

    </div>

</div>

@endsection