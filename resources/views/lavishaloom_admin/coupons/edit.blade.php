@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container-fluid py-4">

    <h4 class="mb-3">Edit Coupon</h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('lavishaloom_admin.coupons.update',$coupon->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label">Coupon Title</label>
                    <input type="text" name="title" class="form-control"
                           value="{{ $coupon->title }}" required>
                </div>

                {{-- Coupon Code --}}
                <div class="mb-3">
                    <label class="form-label">Coupon Code</label>

                    <div class="input-group">
                        <input type="text" name="coupon_code" id="coupon_code"
                               class="form-control"
                               value="{{ $coupon->coupon_code }}"
                               required>

                        <button type="button" class="btn btn-outline-primary" onclick="generateCoupon()">
                            Generate
                        </button>
                    </div>
                </div>

                {{-- Discount --}}
                <div class="mb-3">
                    <label class="form-label">Discount (%)</label>
                    <input type="number" name="discount_percent"
                           class="form-control"
                           value="{{ $coupon->discount_percent }}"
                           min="1" max="100" required>
                </div>

                {{-- Product --}}
                <div class="mb-3">
                    <label class="form-label">Apply on Product</label>

                    <select name="product_id" class="form-control">
                        <option value="">All Products</option>

                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                {{ $coupon->product_id == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Category --}}
                <div class="mb-3">
                    <label class="form-label">Apply on Category</label>

                    <select name="category_id" class="form-control">
                        <option value="">All Categories</option>

                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ $coupon->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Min Order --}}
                <div class="mb-3">
                    <label class="form-label">Minimum Order Amount (₹)</label>
                    <input type="number" name="min_order_amount"
                           class="form-control"
                           value="{{ $coupon->min_order_amount }}"
                           min="0">
                </div>

                {{-- Usage Limit --}}
                <div class="mb-3">
                    <label class="form-label">Usage Limit</label>
                    <input type="number" name="usage_limit"
                           class="form-control"
                           value="{{ $coupon->usage_limit }}"
                           min="1">
                </div>

                {{-- First Order --}}
                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="is_first_order"
                           value="1"
                           class="form-check-input"
                           {{ $coupon->is_first_order ? 'checked' : '' }}>

                    <label class="form-check-label">
                        Only for First Order
                    </label>
                </div>

                {{-- Start Date --}}
                <div class="mb-3">
                    <label class="form-label">Start Date</label>
                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="{{ $coupon->start_date }}">
                </div>

                {{-- End Date --}}
                <div class="mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="{{ $coupon->end_date }}">
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Coupon Image</label>
                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/*">

                    @if($coupon->image)
                        <img src="{{ asset('storage/'.$coupon->image) }}"
                             class="mt-2"
                             style="height:80px;">
                    @endif
                </div>

                {{-- Active --}}
                <div class="form-check mb-2">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           class="form-check-input"
                           {{ $coupon->is_active ? 'checked' : '' }}>

                    <label class="form-check-label">Active</label>
                </div>

                {{-- Show on Home --}}
                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="show_on_home"
                           value="1"
                           class="form-check-input"
                           {{ $coupon->show_on_home ? 'checked' : '' }}>

                    <label class="form-check-label">
                        Show on Home Page
                    </label>
                </div>

                <button type="submit" class="btn btn-success">
                    Update Coupon
                </button>

                <a href="{{ route('lavishaloom_admin.coupons.index') }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

<script>
function generateCoupon(){

    let chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    let code = "LL";

    for(let i=0;i<6;i++){
        code += chars.charAt(Math.floor(Math.random()*chars.length));
    }

    document.getElementById("coupon_code").value = code;
}
</script>

@endsection