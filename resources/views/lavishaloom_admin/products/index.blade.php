@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Product Management</h2>

        <a href="{{ route('lavishaloom_admin.products.create') }}" 
           class="btn btn-dark">
            + Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">ID</th>
                            <th width="90">Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th width="160">Price</th>
                            <th width="120">COD ₹</th>
                            <th width="120">Stock</th>
                            <th width="150" class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr>
                                <td>{{ $product->id }}</td>

                                {{-- PRODUCT IMAGE --}}
                                <td>
                                    @if($product->image1)
                                        <img src="{{ asset('storage/'.$product->image1) }}" 
                                             width="60"
                                             height="60"
                                             style="object-fit:cover;border-radius:8px;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>

                                {{-- NAME --}}
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                </td>

                                {{-- CATEGORY --}}
                                <td>
                                    {{ $product->category->name ?? 'N/A' }}
                                </td>

                                {{-- PRICE COLUMN (MRP + DISCOUNT + %) --}}
                                <td>

                                    @if($product->product_cost && $product->discount_price)

                                        @php
                                            $discountPercent = round(
                                                (($product->product_cost - $product->discount_price) 
                                                / $product->product_cost) * 100
                                            );
                                        @endphp

                                        {{-- MRP --}}
                                        <div style="text-decoration: line-through; color:#888; font-size:13px;">
                                            ₹{{ $product->product_cost }}
                                        </div>

                                        {{-- Discount Price --}}
                                        <div style="font-weight:600; font-size:15px;">
                                            ₹{{ $product->discount_price }}
                                        </div>

                                        {{-- Discount % --}}
                                        <div style="color:#dc3545; font-size:12px; font-weight:600;">
                                            {{ $discountPercent }}% OFF
                                        </div>

                                    @else

                                        {{-- Normal Price --}}
                                        <div style="font-weight:600;">
                                            ₹{{ $product->online_price }}
                                        </div>

                                    @endif

                                </td>

                                {{-- COD PRICE --}}
                                <td>
                                    ₹{{ $product->cod_price ?? '-' }}
                                </td>

                                {{-- STOCK --}}
                                <td>
                                    @if($product->stock_quantity > 10)
                                        <span class="badge bg-success">
                                            {{ $product->stock_quantity }} In Stock
                                        </span>
                                    @elseif($product->stock_quantity > 0)
                                        <span class="badge bg-warning text-dark">
                                            Low ({{ $product->stock_quantity }})
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Out of Stock
                                        </span>
                                    @endif
                                </td>

                                {{-- ACTIONS --}}
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('lavishaloom_admin.products.edit',$product->id) }}" 
                                           class="btn btn-sm btn-primary">
                                            Edit
                                        </a>

                                        <form action="{{ route('lavishaloom_admin.products.destroy',$product->id) }}" 
                                              method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Delete this product?')"
                                                    class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <span class="text-muted">
                                        No products found.
                                    </span>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection