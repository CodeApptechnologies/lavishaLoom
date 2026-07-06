@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container">
    <h2 style="margin-bottom:20px;">Add New Product</h2>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div style="background:#ffe6e6; padding:10px; margin-bottom:15px; border:1px solid red;">
            <ul style="margin:0;">
                @foreach ($errors->all() as $error)
                    <li style="color:red;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('lavishaloom_admin.products.store') }}" 
          method="POST" 
          enctype="multipart/form-data">

        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

            <!-- Product Name -->
            <div>
                <label>Product Name</label>
                <input type="text" 
                       name="name" 
                       class="form-control" 
                       value="{{ old('name') }}" 
                       required>
            </div>

            <!-- Category -->
            <div>
                <label>Category</label>
                <select id="categorySelect" name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            data-slug="{{ $category->slug }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }} (GST: {{ $category->gst_percentage }}%)
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div style="display:flex;align-items:center;gap:12px;">
                <input type="checkbox" name="status" id="productStatus" value="1" {{ old('status', 1) ? 'checked' : '' }}>
                <label for="productStatus" style="margin:0;font-weight:600;">Active (Show on frontend)</label>
            </div>

            <div style="grid-column:1 / -1;" id="categorySpecificFields">
                <!-- BEDSHEETS -->
                <div class="category-fields-section" data-category="bedsheets" style="display:none; padding:18px; border:1px solid #e8e8e8; border-radius:12px; background:#fafafa; margin-bottom:20px;">
                    <h5 style="margin-bottom:16px;">Bedsheets Details</h5>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                        <div><label>Fabric Type</label><input type="text" name="category_details[fabric_type]" class="form-control" value="{{ old('category_details.fabric_type') }}"></div>
                        <div><label>Size</label><input type="text" name="category_details[size]" class="form-control" value="{{ old('category_details.size') }}"></div>
                        <div><label>Set Includes</label><input type="text" name="category_details[set_includes]" class="form-control" value="{{ old('category_details.set_includes') }}" placeholder="e.g. 1 bedsheet + 2 pillow covers"></div>
                        <div><label>Thread Count</label><input type="text" name="category_details[thread_count]" class="form-control" value="{{ old('category_details.thread_count') }}"></div>
                        <div><label>Wash Care</label><input type="text" name="category_details[wash_care]" class="form-control" value="{{ old('category_details.wash_care') }}"></div>
                        <div><label>Dimensions</label><input type="text" name="category_details[dimensions]" class="form-control" value="{{ old('category_details.dimensions') }}"></div>
                    </div>
                </div>

                <!-- UNSTITCHED SUITS -->
                <div class="category-fields-section" data-category="unstitched-suits" style="display:none; padding:18px; border:1px solid #e8e8e8; border-radius:12px; background:#fafafa; margin-bottom:20px;">
                    <h5 style="margin-bottom:16px;">Unstitched Suits Details</h5>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                        <div><label>Fabric Type</label><input type="text" name="category_details[fabric_type]" class="form-control" value="{{ old('category_details.fabric_type') }}"></div>
                        <div><label>Suitable For</label><input type="text" name="category_details[suitable_for]" class="form-control" value="{{ old('category_details.suitable_for') }}" placeholder="e.g. Women, Men"></div>
                        <div><label>Design Type</label><input type="text" name="category_details[design_type]" class="form-control" value="{{ old('category_details.design_type') }}"></div>
                        <div style="grid-column:1 / -1;"><label>Includes</label><input type="text" name="category_details[includes]" class="form-control" value="{{ old('category_details.includes') }}" placeholder="e.g. Top + Bottom + Dupatta"></div>
                        <div style="grid-column:1 / -1;"><label>Care Instructions</label><input type="text" name="category_details[care_instructions]" class="form-control" value="{{ old('category_details.care_instructions') }}"></div>
                    </div>
                </div>

                <!-- CURTAINS -->
                <div class="category-fields-section" data-category="curtains" style="display:none; padding:18px; border:1px solid #e8e8e8; border-radius:12px; background:#fafafa; margin-bottom:20px;">
                    <h5 style="margin-bottom:16px;">Curtains Details</h5>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                        <div><label>Fabric Type</label><input type="text" name="category_details[fabric_type]" class="form-control" value="{{ old('category_details.fabric_type') }}"></div>
                        <div><label>Length (inches)</label><input type="text" name="category_details[length]" class="form-control" value="{{ old('category_details.length') }}"></div>
                        <div><label>Width (inches)</label><input type="text" name="category_details[width]" class="form-control" value="{{ old('category_details.width') }}"></div>
                        <div><label>Design Pattern</label><input type="text" name="category_details[design_pattern]" class="form-control" value="{{ old('category_details.design_pattern') }}"></div>
                        <div><label>Light Blocking</label><input type="text" name="category_details[light_blocking]" class="form-control" value="{{ old('category_details.light_blocking') }}" placeholder="e.g. Blackout, Semi-Sheer"></div>
                        <div><label>Rod Pocket Type</label><input type="text" name="category_details[rod_pocket_type]" class="form-control" value="{{ old('category_details.rod_pocket_type') }}"></div>
                        <div><label>Pieces in Pack</label><select name="category_details[pieces_in_pack]" class="form-control"><option value="">Select Pack Size</option><option value="1 Pair" {{ old('category_details.pieces_in_pack') == '1 Pair' ? 'selected' : '' }}>1 Pair</option><option value="2 Panels" {{ old('category_details.pieces_in_pack') == '2 Panels' ? 'selected' : '' }}>2 Panels</option><option value="4 Panels" {{ old('category_details.pieces_in_pack') == '4 Panels' ? 'selected' : '' }}>4 Panels</option><option value="Single" {{ old('category_details.pieces_in_pack') == 'Single' ? 'selected' : '' }}>Single</option></select></div>
                    </div>
                </div>

                <!-- AC COMFORTERS -->
                <div class="category-fields-section" data-category="ac-comforters" style="display:none; padding:18px; border:1px solid #e8e8e8; border-radius:12px; background:#fafafa; margin-bottom:20px;">
                    <h5 style="margin-bottom:16px;">AC Comforters Details</h5>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                        <div><label>Fabric Type</label><input type="text" name="category_details[fabric_type]" class="form-control" value="{{ old('category_details.fabric_type') }}"></div>
                        <div><label>Weight (GSM)</label><input type="text" name="category_details[weight]" class="form-control" value="{{ old('category_details.weight') }}"></div>
                        <div><label>Season</label><input type="text" name="category_details[season]" class="form-control" value="{{ old('category_details.season') }}" placeholder="e.g. Summer"></div>
                        <div><label>Dimensions</label><input type="text" name="category_details[dimensions]" class="form-control" value="{{ old('category_details.dimensions') }}"></div>
                        <div><label>Filling Material</label><input type="text" name="category_details[filling_material]" class="form-control" value="{{ old('category_details.filling_material') }}"></div>
                        <div><label>Care Instructions</label><input type="text" name="category_details[care_instructions]" class="form-control" value="{{ old('category_details.care_instructions') }}"></div>
                    </div>
                </div>

                <!-- TOWELS -->
                <div class="category-fields-section" data-category="towels" style="display:none; padding:18px; border:1px solid #e8e8e8; border-radius:12px; background:#fafafa; margin-bottom:20px;">
                    <h5 style="margin-bottom:16px;">Towels Details</h5>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                        <div><label>Towel Type *</label><select name="category_details[towel_type]" class="form-control" required><option value="">Select Type</option><option value="Hand Towel" {{ old('category_details.towel_type') == 'Hand Towel' ? 'selected' : '' }}>Hand Towel</option><option value="Bath Towel" {{ old('category_details.towel_type') == 'Bath Towel' ? 'selected' : '' }}>Bath Towel</option><option value="Face Towel" {{ old('category_details.towel_type') == 'Face Towel' ? 'selected' : '' }}>Face Towel</option><option value="Cotton Towel" {{ old('category_details.towel_type') == 'Cotton Towel' ? 'selected' : '' }}>Cotton Towel</option></select></div>
                        <div><label>Fabric Type</label><input type="text" name="category_details[fabric_type]" class="form-control" value="{{ old('category_details.fabric_type') }}"></div>
                        <div><label>Size</label><input type="text" name="category_details[size]" class="form-control" value="{{ old('category_details.size') }}"></div>
                        <div><label>Weight (GSM)</label><input type="text" name="category_details[weight]" class="form-control" value="{{ old('category_details.weight') }}"></div>
                        <div><label>Absorbency</label><input type="text" name="category_details[absorbency]" class="form-control" value="{{ old('category_details.absorbency') }}" placeholder="e.g. Highly Absorbent"></div>
                        <div><label>Care Instructions</label><input type="text" name="category_details[care_instructions]" class="form-control" value="{{ old('category_details.care_instructions') }}"></div>
                    </div>
                </div>
            </div>

            <!-- 🔥 Product Cost (MRP - Strike Price) -->
            <div>
                <label>Product Cost (MRP)</label>
                <input type="number" 
                       step="0.01"
                       name="product_cost" 
                       class="form-control"
                       value="{{ old('product_cost') }}">
            </div>

            <!-- COD Price -->
            <div>
                <label>COD Price</label>
                <input type="number" 
                       step="0.01"
                       name="cod_price" 
                       class="form-control" 
                       value="{{ old('cod_price') }}"
                       required>
            </div>

            <!-- Online Price -->
            <div>
                <label>Online Price</label>
                <input type="number" 
                       step="0.01"
                       name="online_price" 
                       class="form-control"
                       value="{{ old('online_price') }}"
                       required>
            </div>

            <!-- Discount Price -->
            <div>
                <label>Discount Price</label>
                <input type="number" 
                       step="0.01"
                       name="discount_price" 
                       class="form-control"
                       value="{{ old('discount_price') }}">
            </div>

            <!-- Stock -->
            <div>
                <label>Stock Quantity</label>
                <input type="number" 
                       name="stock_quantity" 
                       class="form-control"
                       value="{{ old('stock_quantity') }}"
                       required>
            </div>

            <!-- Coupon Applicable -->
<div style="display:flex; align-items:center; gap:10px; margin-top:10px;">
    <input type="checkbox" 
           name="coupon_applicable" 
           value="1"
           id="couponApplicable"
           {{ old('coupon_applicable') ? 'checked' : '' }}>
           
    <label for="couponApplicable" style="margin:0;">
        Coupon Applicable
    </label>
</div>

            <!-- Image 1 -->
            <div>
                <label>Image 1</label>
                <input type="file" name="image1" class="form-control">
            </div>

            <!-- Image 2 -->
            <div>
                <label>Image 2</label>
                <input type="file" name="image2" class="form-control">
            </div>

            <!-- Image 3 -->
            <div>
                <label>Image 3</label>
                <input type="file" name="image3" class="form-control">
            </div>

            <!-- Image 4 -->
            <div>
                <label>Image 4</label>
                <input type="file" name="image4" class="form-control">
            </div>

        </div>

        <!-- Description -->
        <div style="margin-top:20px;">
            <label>Description</label>
            <textarea name="description" 
                      rows="4" 
                      class="form-control">{{ old('description') }}</textarea>
        </div>

        <div style="margin-top:20px;">
            <button type="submit" class="btn btn-dark">Save Product</button>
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
