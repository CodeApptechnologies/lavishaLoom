@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Edit Product</h4>
        <a href="{{ route('lavishaloom_admin.products.index') }}" 
           class="btn btn-secondary btn-sm">
            Back
        </a>
    </div>

    <form action="{{ route('lavishaloom_admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card shadow-sm p-4">

            <div class="row">

                <!-- Category -->
                <div class="col-md-6 mb-3">
                    <label>Category</label>
                    <select id="categorySelect" name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                data-slug="{{ $category->slug }}"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-12 mb-3" style="display:flex;align-items:center;gap:12px;">
                    <div style="flex:0 0 auto;">
                        <input type="checkbox" name="status" id="productStatus" value="1" {{ old('status', $product->status) ? 'checked' : '' }}>
                    </div>
                    <div style="flex:1 1 auto;">
                        <label for="productStatus" style="margin:0;font-weight:600;">Active (Show on frontend)</label>
                    </div>
                </div>

                <div class="col-md-12 mb-3" id="categorySpecificFields">
                    <!-- BEDSHEETS -->
                    <div class="category-fields-section" data-category="bedsheets" style="display:none; padding:18px; border:1px solid #e8e8e8; border-radius:12px; background:#fafafa; margin-bottom:20px;">
                        <h5 style="margin-bottom:16px;">Bedsheets Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6"><label>Fabric Type</label><input type="text" name="category_details[fabric_type]" class="form-control" value="{{ old('category_details.fabric_type', $product->category_details['fabric_type'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Size</label><input type="text" name="category_details[size]" class="form-control" value="{{ old('category_details.size', $product->category_details['size'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Set Includes</label><input type="text" name="category_details[set_includes]" class="form-control" value="{{ old('category_details.set_includes', $product->category_details['set_includes'] ?? '') }}" placeholder="e.g. 1 bedsheet + 2 pillow covers"></div>
                            <div class="col-md-6"><label>Thread Count</label><input type="text" name="category_details[thread_count]" class="form-control" value="{{ old('category_details.thread_count', $product->category_details['thread_count'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Wash Care</label><input type="text" name="category_details[wash_care]" class="form-control" value="{{ old('category_details.wash_care', $product->category_details['wash_care'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Dimensions</label><input type="text" name="category_details[dimensions]" class="form-control" value="{{ old('category_details.dimensions', $product->category_details['dimensions'] ?? '') }}"></div>
                        </div>
                    </div>

                    <!-- UNSTITCHED SUITS -->
                    <div class="category-fields-section" data-category="unstitched-suits" style="display:none; padding:18px; border:1px solid #e8e8e8; border-radius:12px; background:#fafafa; margin-bottom:20px;">
                        <h5 style="margin-bottom:16px;">Unstitched Suits Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6"><label>Fabric Type</label><input type="text" name="category_details[fabric_type]" class="form-control" value="{{ old('category_details.fabric_type', $product->category_details['fabric_type'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Suitable For</label><input type="text" name="category_details[suitable_for]" class="form-control" value="{{ old('category_details.suitable_for', $product->category_details['suitable_for'] ?? '') }}" placeholder="e.g. Women, Men"></div>
                            <div class="col-md-6"><label>Design Type</label><input type="text" name="category_details[design_type]" class="form-control" value="{{ old('category_details.design_type', $product->category_details['design_type'] ?? '') }}"></div>
                            <div class="col-12"><label>Includes</label><input type="text" name="category_details[includes]" class="form-control" value="{{ old('category_details.includes', $product->category_details['includes'] ?? '') }}" placeholder="e.g. Top + Bottom + Dupatta"></div>
                            <div class="col-12"><label>Care Instructions</label><input type="text" name="category_details[care_instructions]" class="form-control" value="{{ old('category_details.care_instructions', $product->category_details['care_instructions'] ?? '') }}"></div>
                        </div>
                    </div>

                    <!-- CURTAINS -->
                    <div class="category-fields-section" data-category="curtains" style="display:none; padding:18px; border:1px solid #e8e8e8; border-radius:12px; background:#fafafa; margin-bottom:20px;">
                        <h5 style="margin-bottom:16px;">Curtains Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6"><label>Fabric Type</label><input type="text" name="category_details[fabric_type]" class="form-control" value="{{ old('category_details.fabric_type', $product->category_details['fabric_type'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Length (inches)</label><input type="text" name="category_details[length]" class="form-control" value="{{ old('category_details.length', $product->category_details['length'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Width (inches)</label><input type="text" name="category_details[width]" class="form-control" value="{{ old('category_details.width', $product->category_details['width'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Design Pattern</label><input type="text" name="category_details[design_pattern]" class="form-control" value="{{ old('category_details.design_pattern', $product->category_details['design_pattern'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Light Blocking</label><input type="text" name="category_details[light_blocking]" class="form-control" value="{{ old('category_details.light_blocking', $product->category_details['light_blocking'] ?? '') }}" placeholder="e.g. Blackout, Semi-Sheer"></div>
                            <div class="col-md-6"><label>Rod Pocket Type</label><input type="text" name="category_details[rod_pocket_type]" class="form-control" value="{{ old('category_details.rod_pocket_type', $product->category_details['rod_pocket_type'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Pieces in Pack</label><select name="category_details[pieces_in_pack]" class="form-control"><option value="">Select Pack Size</option><option value="1 Pair" {{ old('category_details.pieces_in_pack', $product->category_details['pieces_in_pack'] ?? '') == '1 Pair' ? 'selected' : '' }}>1 Pair</option><option value="2 Panels" {{ old('category_details.pieces_in_pack', $product->category_details['pieces_in_pack'] ?? '') == '2 Panels' ? 'selected' : '' }}>2 Panels</option><option value="4 Panels" {{ old('category_details.pieces_in_pack', $product->category_details['pieces_in_pack'] ?? '') == '4 Panels' ? 'selected' : '' }}>4 Panels</option><option value="Single" {{ old('category_details.pieces_in_pack', $product->category_details['pieces_in_pack'] ?? '') == 'Single' ? 'selected' : '' }}>Single</option></select></div>
                        </div>
                    </div>

                    <!-- AC COMFORTERS -->
                    <div class="category-fields-section" data-category="ac-comforters" style="display:none; padding:18px; border:1px solid #e8e8e8; border-radius:12px; background:#fafafa; margin-bottom:20px;">
                        <h5 style="margin-bottom:16px;">AC Comforters Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6"><label>Fabric Type</label><input type="text" name="category_details[fabric_type]" class="form-control" value="{{ old('category_details.fabric_type', $product->category_details['fabric_type'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Weight (GSM)</label><input type="text" name="category_details[weight]" class="form-control" value="{{ old('category_details.weight', $product->category_details['weight'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Season</label><input type="text" name="category_details[season]" class="form-control" value="{{ old('category_details.season', $product->category_details['season'] ?? '') }}" placeholder="e.g. Summer"></div>
                            <div class="col-md-6"><label>Dimensions</label><input type="text" name="category_details[dimensions]" class="form-control" value="{{ old('category_details.dimensions', $product->category_details['dimensions'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Filling Material</label><input type="text" name="category_details[filling_material]" class="form-control" value="{{ old('category_details.filling_material', $product->category_details['filling_material'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Care Instructions</label><input type="text" name="category_details[care_instructions]" class="form-control" value="{{ old('category_details.care_instructions', $product->category_details['care_instructions'] ?? '') }}"></div>
                        </div>
                    </div>

                    <!-- TOWELS -->
                    <div class="category-fields-section" data-category="towels" style="display:none; padding:18px; border:1px solid #e8e8e8; border-radius:12px; background:#fafafa; margin-bottom:20px;">
                        <h5 style="margin-bottom:16px;">Towels Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6"><label>Towel Type *</label><select name="category_details[towel_type]" class="form-control" required><option value="">Select Type</option><option value="Hand Towel" {{ old('category_details.towel_type', $product->category_details['towel_type'] ?? '') == 'Hand Towel' ? 'selected' : '' }}>Hand Towel</option><option value="Bath Towel" {{ old('category_details.towel_type', $product->category_details['towel_type'] ?? '') == 'Bath Towel' ? 'selected' : '' }}>Bath Towel</option><option value="Face Towel" {{ old('category_details.towel_type', $product->category_details['towel_type'] ?? '') == 'Face Towel' ? 'selected' : '' }}>Face Towel</option><option value="Cotton Towel" {{ old('category_details.towel_type', $product->category_details['towel_type'] ?? '') == 'Cotton Towel' ? 'selected' : '' }}>Cotton Towel</option></select></div>
                            <div class="col-md-6"><label>Fabric Type</label><input type="text" name="category_details[fabric_type]" class="form-control" value="{{ old('category_details.fabric_type', $product->category_details['fabric_type'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Size</label><input type="text" name="category_details[size]" class="form-control" value="{{ old('category_details.size', $product->category_details['size'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Weight (GSM)</label><input type="text" name="category_details[weight]" class="form-control" value="{{ old('category_details.weight', $product->category_details['weight'] ?? '') }}"></div>
                            <div class="col-md-6"><label>Absorbency</label><input type="text" name="category_details[absorbency]" class="form-control" value="{{ old('category_details.absorbency', $product->category_details['absorbency'] ?? '') }}" placeholder="e.g. Highly Absorbent"></div>
                            <div class="col-md-6"><label>Care Instructions</label><input type="text" name="category_details[care_instructions]" class="form-control" value="{{ old('category_details.care_instructions', $product->category_details['care_instructions'] ?? '') }}"></div>
                        </div>
                    </div>
                </div>

                <!-- Name -->
                <div class="col-md-6 mb-3">
                    <label>Product Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ $product->name }}"
                           required>
                </div>

                <!-- Prices -->
                <div class="col-md-3 mb-3">
                    <label>Cost Price</label>
                    <input type="number"
                           step="0.01"
                           name="cost_price"
                           class="form-control"
                           value="{{ $product->cost_price }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Online Price</label>
                    <input type="number"
                           step="0.01"
                           name="online_price"
                           class="form-control"
                           value="{{ $product->online_price }}"
                           required>
                </div>

                <div class="col-md-3 mb-3">
                    <label>COD Price</label>
                    <input type="number"
                           step="0.01"
                           name="cod_price"
                           class="form-control"
                           value="{{ $product->cod_price }}">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Discount Price</label>
                    <input type="number"
                           step="0.01"
                           name="discount_price"
                           class="form-control"
                           value="{{ $product->discount_price }}">
                </div>

                <!-- Stock -->
                <div class="col-md-4 mb-3">
                    <label>Stock Quantity</label>
                    <input type="number"
                           name="stock_quantity"
                           class="form-control"
                           value="{{ $product->stock_quantity }}"
                           required>
                </div>

                <!-- Coupon Applicable -->
                <div class="col-md-4 mb-3 d-flex align-items-center">
                    <div class="form-check mt-4">
                        <input type="checkbox"
                               name="coupon_applicable"
                               value="1"
                               class="form-check-input"
                               id="couponApplicable"
                               {{ $product->coupon_applicable ? 'checked' : '' }}>
                        <label class="form-check-label" for="couponApplicable">
                            Coupon Applicable
                        </label>
                    </div>
                </div>

            </div>

            <!-- Description -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label>Description</label>
                    <textarea name="description"
                              rows="4"
                              class="form-control">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <hr>

            <div class="row">

                @foreach(['image1','image2','image3','image4'] as $image)

                <div class="col-md-3 mb-4 text-center">

                    <label class="fw-bold">{{ strtoupper($image) }}</label>

                    @if(!empty($product->$image))
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$product->$image) }}"
                                 class="img-fluid rounded"
                                 style="height:120px; object-fit:cover;">
                        </div>
                    @endif

                    <input type="file"
                           name="{{ $image }}"
                           class="form-control">
                </div>

                @endforeach

            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    Update Product
                </button>
            </div>

        </div>

    </form>

</div>

<script>
    function updateCategoryFields() {
        const select = document.getElementById('categorySelect');
        const option = select.selectedOptions[0];
        const slug = option?.dataset?.slug || '';
        const sections = document.querySelectorAll('.category-fields-section');
        sections.forEach(section => {
            const category = section.dataset.category;
            const isActive = category === slug;
            section.style.display = isActive ? 'block' : 'none';
            section.querySelectorAll('input, select, textarea').forEach(field => {
                field.disabled = !isActive;
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('categorySelect');
        categorySelect.addEventListener('change', updateCategoryFields);
        updateCategoryFields();
    });
</script>

@endsection