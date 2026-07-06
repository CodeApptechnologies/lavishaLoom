@extends('layouts.app')

@section('content')

<style>

.address-wrapper{
    max-width:1200px;
    margin:40px auto;
}

.address-card{
    background:#fff;
    border-radius:14px;
    padding:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
    position:relative;
}

.default-badge{
    position:absolute;
    top:10px;
    right:10px;
    background:#28a745;
    color:#fff;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
}

.btn-premium{
    border-radius:30px;
    padding:8px 16px;
}

</style>

<div class="container address-wrapper">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Manage Addresses</h3>

        <!-- ✅ NEW PAGE BUTTON -->
        <a href="{{ route('customer.addresses.create') }}"
           class="btn btn-dark btn-premium">
           + Add New Address
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">

        @forelse($addresses as $address)
        <div class="col-md-6">
            <div class="address-card">

                @if($address->is_default)
                    <div class="default-badge">Default</div>
                @endif

                <h5 class="fw-bold">{{ $address->full_name }}</h5>

                <p class="mb-1">{{ $address->address_line1 }}</p>

                @if($address->address_line2)
                    <p class="mb-1">{{ $address->address_line2 }}</p>
                @endif

                <p class="mb-1">
                    {{ $address->city }}, {{ $address->state ?? '' }} - {{ $address->pincode }}
                </p>

                <p class="mb-3">📞 {{ $address->phone }}</p>

                <div class="d-flex gap-2">

                    <!-- EDIT -->
                    <button type="button"
                        class="btn btn-outline-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal{{ $address->id }}">
                        Edit
                    </button>

                    <!-- DELETE -->
                    <form action="{{ route('customer.addresses.delete',$address->id) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="btn btn-outline-danger btn-sm">
                            Delete
                        </button>
                    </form>

                </div>

            </div>
        </div>

        <!-- EDIT MODAL (UNCHANGED) -->
        <div class="modal fade" id="editModal{{ $address->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5>Edit Address</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <form method="POST"
                              action="{{ route('customer.addresses.update',$address->id) }}">
                            @csrf
                            @method('PUT')

                            <input type="text" name="full_name" class="form-control mb-2"
                                   value="{{ $address->full_name }}" required>

                            <input type="text" name="phone" class="form-control mb-2"
                                   value="{{ $address->phone }}" required>

                            <input type="text" name="address_line1" class="form-control mb-2"
                                   value="{{ $address->address_line1 }}" required>

                            <input type="text" name="address_line2" class="form-control mb-2"
                                   value="{{ $address->address_line2 }}">

                            <input type="text" name="city" class="form-control mb-2"
                                   value="{{ $address->city }}" required>

                            <input type="text" name="state" class="form-control mb-2"
                                   value="{{ $address->state }}" required>

                            <input type="text" name="pincode" class="form-control mb-2"
                                   value="{{ $address->pincode }}" required>

                            <div class="form-check mb-3">
                                <input type="checkbox" name="is_default" class="form-check-input"
                                    {{ $address->is_default ? 'checked' : '' }}>
                                <label class="form-check-label">Set as Default</label>
                            </div>

                            <button class="btn btn-dark w-100">
                                Update Address
                            </button>

                        </form>

                    </div>

                </div>
            </div>
        </div>

        @empty
            <div class="col-12 text-center">
                <p>No addresses found</p>
            </div>
        @endforelse

    </div>

</div>

@endsection