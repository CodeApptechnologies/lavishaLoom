@extends('layouts.app')

@section('content')

@php
$isEdit = isset($address);
@endphp

<div class="container mt-5" style="max-width:600px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">
            {{ $isEdit ? 'Edit Address' : 'Add New Address' }}
        </h3>

        <a href="{{ route('customer.addresses') }}" class="btn btn-outline-dark">
            ← Back
        </a>
    </div>

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm p-4">

        <form method="POST"
              action="{{ $isEdit ? route('customer.addresses.update',$address->id) : route('customer.addresses.store') }}">
            @csrf

            {{-- FULL NAME --}}
            <input type="text" name="full_name" class="form-control mb-3"
                   placeholder="Full Name"
                   value="{{ old('full_name', $address->full_name ?? '') }}" required>

            {{-- PHONE --}}
            <input type="text" name="phone" class="form-control mb-3"
                   placeholder="Phone Number"
                   value="{{ old('phone', $address->phone ?? '') }}" required>

            {{-- ADDRESS 1 --}}
            <input type="text" name="address_line1" class="form-control mb-3"
                   placeholder="Address Line 1"
                   value="{{ old('address_line1', $address->address_line1 ?? '') }}" required>

            {{-- ADDRESS 2 --}}
            <input type="text" name="address_line2" class="form-control mb-3"
                   placeholder="Address Line 2"
                   value="{{ old('address_line2', $address->address_line2 ?? '') }}">

            {{-- CITY --}}
            <input type="text" name="city" class="form-control mb-3"
                   placeholder="City"
                   value="{{ old('city', $address->city ?? '') }}" required>

            {{-- STATE --}}
            <input type="text" name="state" class="form-control mb-3"
                   placeholder="State"
                   value="{{ old('state', $address->state ?? '') }}" required>

            {{-- PINCODE --}}
            <input type="text" name="pincode" class="form-control mb-3"
                   placeholder="Pincode"
                   value="{{ old('pincode', $address->pincode ?? '') }}" required>

            {{-- DEFAULT --}}
            <div class="form-check mb-3">
                <input type="checkbox" name="is_default" class="form-check-input"
                       id="defaultCheck"
                       {{ old('is_default', $address->is_default ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="defaultCheck">
                    Set as Default Address
                </label>
            </div>

            <button type="submit" class="btn btn-dark w-100">
                {{ $isEdit ? 'Update Address' : 'Save Address' }}
            </button>

        </form>

    </div>

</div>

@endsection