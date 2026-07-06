@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container">

    <div style="background:#fff; padding:25px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.05);">

        <h3 style="margin-bottom:20px;">Edit Category</h3>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin-bottom:0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('lavishaloom_admin.categories.update', $category->id) }}" 
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- Name --}}
                <div class="col-md-6 mb-3">
                    <label>Category Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $category->name) }}"
                           required>
                </div>

                {{-- Parent Category (NEW) --}}
                <div class="col-md-6 mb-3">
                    <label>Parent Category (Optional)</label>
                    <select name="parent_id" class="form-control">
                        <option value="">-- Main Category --</option>

                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}"
                                {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Leave empty to make it a Main Category
                    </small>
                </div>

                {{-- HSN Code --}}
                <div class="col-md-6 mb-3">
                    <label>HSN Code</label>
                    <input type="text"
                           name="hsn_code"
                           class="form-control"
                           placeholder="Enter HSN Code"
                           value="{{ old('hsn_code', $category->hsn_code) }}">
                </div>

                {{-- GST --}}
                <div class="col-md-6 mb-3">
                    <label>GST %</label>
                    <input type="number"
                           name="gst_percentage"
                           class="form-control"
                           min="0"
                           max="100"
                           step="0.01"
                           value="{{ old('gst_percentage', $category->gst_percentage) }}"
                           required>
                </div>

                {{-- Image --}}
                <div class="col-md-6 mb-3">
                    <label>Category Image</label>
                    <input type="file"
                           name="image"
                           class="form-control">

                    @if($category->image)
                        <div class="mt-2">
                            <img src="{{ $category->image_url }}"
                                 width="80"
                                 style="border-radius:8px;">
                        </div>
                    @endif
                </div>

                {{-- Status --}}
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ old('status', $category->status) == 1 ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ old('status', $category->status) == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                {{-- Description --}}
                <div class="col-md-12 mb-3">
                    <label>Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description', $category->description) }}</textarea>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Update Category
            </button>

        </form>

    </div>

</div>

@endsection