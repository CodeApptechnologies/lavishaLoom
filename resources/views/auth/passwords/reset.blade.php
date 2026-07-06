@extends('layouts.app')

@section('content')

<div class="container py-5">
    <div class="card shadow-lg border-0" style="max-width:500px;margin:auto;border-radius:12px;">
        
        <div class="card-body p-4">

            <h4 class="text-center mb-3 fw-bold">Reset Password</h4>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger text-center">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('customer.password.update') }}">
                @csrf

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" 
                           name="email" 
                           value="{{ $email ?? old('email') }}"
                           class="form-control" 
                           required>
                </div>

                <div class="mb-3">
                    <label>New Password</label>
                    <input type="password" 
                           name="password" 
                           class="form-control" 
                           required>
                </div>

                <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password" 
                           name="password_confirmation" 
                           class="form-control" 
                           required>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Reset Password
                </button>
            </form>

        </div>
    </div>
</div>

@endsection