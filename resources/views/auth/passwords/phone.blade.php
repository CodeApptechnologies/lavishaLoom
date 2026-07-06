@extends('layouts.app')

@section('content')

<div class="container py-5">
    <div class="card shadow-lg border-0" style="max-width:500px;margin:auto;border-radius:12px;">
        <div class="card-body p-4">

            <h4 class="text-center mb-3 fw-bold">Verify Phone Number</h4>
            <p class="text-center text-muted mb-4">
                Enter the phone number registered with {{ $email }}
            </p>

            @if ($errors->any())
                <div class="alert alert-danger text-center">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('customer.password.phone.verify') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Registered Phone Number</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone') }}"
                           placeholder="Enter your registered phone number"
                           required>
                </div>

                <button type="submit" class="btn btn-dark w-100">
                    Verify Phone
                </button>
            </form>

        </div>
    </div>
</div>

@endsection
