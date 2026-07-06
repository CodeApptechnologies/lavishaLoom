@extends('layouts.app')

@section('content')

<div class="container py-5">
    <div class="card shadow-lg border-0" style="max-width:500px;margin:auto;border-radius:12px;">
        <div class="card-body p-4">

            <h4 class="text-center mb-3 fw-bold">Security Question</h4>
            <p class="text-center text-muted mb-4">
                Answer the security question for {{ $email }}
            </p>

            @if ($errors->any())
                <div class="alert alert-danger text-center">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('customer.password.question.verify') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Security Question</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $question }}"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Your Answer</label>
                    <input type="text"
                           name="security_answer"
                           class="form-control"
                           value="{{ old('security_answer') }}"
                           placeholder="Enter your answer"
                           required>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Verify Answer
                </button>
            </form>

        </div>
    </div>
</div>

@endsection
