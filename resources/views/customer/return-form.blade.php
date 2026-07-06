@extends('layouts.app')

@section('content')

<div class="container mt-5 mb-5">

    <div class="card shadow-sm" style="max-width:600px;margin:auto;border-radius:15px;">
        <div class="card-body">

            <h4 class="mb-4 text-center">
                Return Order #{{ $order->order_number }}
            </h4>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('customer.orders.return',$order->id) }}"
                  enctype="multipart/form-data">

                @csrf

                {{-- REASON --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Return Reason</label>
                    <textarea name="return_reason"
                              class="form-control"
                              rows="4"
                              placeholder="Enter reason..."
                              required></textarea>
                </div>

                {{-- IMAGE --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Upload Image (optional)</label>
                    <input type="file"
                           name="return_image"
                           class="form-control">
                </div>

                {{-- BUTTONS --}}
                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('customer.orders') }}"
                       class="btn btn-secondary">
                       Back
                    </a>

                    <button type="submit"
                            class="btn btn-danger">
                        Submit Return
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection