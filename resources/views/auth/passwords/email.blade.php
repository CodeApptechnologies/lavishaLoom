@extends('layouts.app')

@section('content')

<div class="container py-5">
    <div class="card shadow-lg border-0" style="max-width:500px;margin:auto;border-radius:12px;">
        
        <div class="card-body p-4">

            <h4 class="text-center mb-3 fw-bold">Forgot Password</h4>
            <p class="text-center text-muted mb-4">
                Enter your email to receive a reset link
            </p>

            {{-- Success Message --}}
            @if (session('status'))
                <div class="alert alert-success text-center">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Error --}}
            @if ($errors->any())
                <div class="alert alert-danger text-center">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('customer.password.email') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="Enter your email"
                           required>
                </div>

                <button type="submit" class="btn btn-dark w-100">
                    Send Reset Link
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('customer.login') }}" class="text-decoration-none">
                    Back to Login
                </a>
            </div>

        </div>
    </div>
</div>

@endsection