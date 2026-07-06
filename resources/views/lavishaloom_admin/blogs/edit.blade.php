@extends('lavishaloom_admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold">
                <i class="bi bi-pencil-square"></i> Edit Blog
            </h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('lavishaloom_admin.blogs.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>⚠️ Validation Errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form id="blog-form" action="{{ route('lavishaloom_admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-4">

            {{-- Main Content Section --}}
            <div class="col-lg-8">

                {{-- Blog Title --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-type"></i> Blog Details</h5>
                    </div>
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Blog Title *</label>
                            <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                id="title" name="title" value="{{ old('title', $blog->title) }}" required
                                onkeyup="generateSlug()">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label fw-bold">Slug (Auto-generated)</label>
                            <div class="input-group">
                                <span class="input-group-text">/blogs/</span>
                                <input type="text" class="form-control" id="slug" name="slug" 
                                    value="{{ old('slug', $blog->slug) }}" readonly>
                            </div>
                            <small class="text-muted">This is generated automatically from the title</small>
                        </div>

                        <div class="mb-3">
                            <label for="excerpt" class="form-label fw-bold">Short Description *</label>
                            <textarea class="form-control @error('excerpt') is-invalid @enderror" 
                                id="excerpt" name="excerpt" rows="3" required>{{ old('excerpt', $blog->excerpt) }}</textarea>
                            <small class="text-muted d-block mt-1">This will be shown in the blog listing</small>
                            @error('excerpt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Blog Content --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-file-text"></i> Blog Content</h5>
                    </div>
                    <div class="card-body">
                        <label for="content" class="form-label fw-bold mb-2">Full Content *</label>
                        <textarea class="form-control @error('content') is-invalid @enderror" 
                            id="content" name="content" rows="12">{{ old('content', $blog->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>

            {{-- Sidebar (Images & SEO) --}}
            <div class="col-lg-4">

                {{-- Featured Image --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-image"></i> Featured Image</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div id="image-preview" style="
                                width: 100%;
                                height: 200px;
                                background: #f0f0f0;
                                border-radius: 8px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                margin-bottom: 15px;
                                cursor: pointer;
                                border: 2px dashed #ddd;
                                overflow: hidden;
                            " onclick="document.getElementById('featured_image').click()">
                                @if($blog->featured_image)
                                    <img src="{{ $blog->getImageUrl() }}" style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    <div style="text-align: center; color: #999;">
                                        <i class="bi bi-cloud-upload" style="font-size: 32px;"></i>
                                        <p class="mt-2 mb-0">Click to upload</p>
                                    </div>
                                @endif
                            </div>
                            <input type="file" class="form-control @error('featured_image') is-invalid @enderror" 
                                id="featured_image" name="featured_image" accept="image/*" style="display:none;"
                                onchange="previewImage(this)">
                            <small class="text-muted">Recommended: 800x600px, Max 2MB</small>
                        </div>
                    </div>
                </div>

                {{-- OG Image --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-share"></i> OG Image (Social Media)</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div id="og-image-preview" style="
                                width: 100%;
                                height: 150px;
                                background: #f0f0f0;
                                border-radius: 8px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                margin-bottom: 15px;
                                cursor: pointer;
                                border: 2px dashed #ddd;
                                overflow: hidden;
                            " onclick="document.getElementById('og_image').click()">
                                @if($blog->og_image)
                                    <img src="{{ asset('storage/' . $blog->og_image) }}" style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    <div style="text-align: center; color: #999;">
                                        <i class="bi bi-cloud-upload" style="font-size: 24px;"></i>
                                        <p class="mt-2 mb-0">Click to upload</p>
                                    </div>
                                @endif
                            </div>
                            <input type="file" class="form-control @error('og_image') is-invalid @enderror" 
                                id="og_image" name="og_image" accept="image/*" style="display:none;"
                                onchange="previewOGImage(this)">
                            <small class="text-muted">Recommended: 1200x630px</small>
                        </div>
                    </div>
                </div>

                {{-- Blog Status --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-toggle2-on"></i> Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_featured" 
                                name="is_featured" value="1" {{ old('is_featured', $blog->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">
                                <strong>Mark as Featured Blog</strong>
                            </label>
                            <small class="text-muted d-block mt-2">Featured blogs appear in the banner at the top of the blog page</small>
                        </div>
                    </div>
                </div>

                {{-- SEO Settings --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-search"></i> SEO Settings</h5>
                    </div>
                    <div class="card-body">

                        <div class="mb-3">
                            <label for="meta_title" class="form-label fw-bold">Meta Title</label>
                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" 
                                id="meta_title" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}"
                                maxlength="255">
                            <small class="text-muted">Appears in search results (recommended: 50-60 characters)</small>
                            @error('meta_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="meta_description" class="form-label fw-bold">Meta Description</label>
                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                id="meta_description" name="meta_description" rows="2" maxlength="500">{{ old('meta_description', $blog->meta_description) }}</textarea>
                            <small class="text-muted">Appears in search results (recommended: 150-160 characters)</small>
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="focus_keyword" class="form-label fw-bold">Focus Keyword</label>
                            <input type="text" class="form-control @error('focus_keyword') is-invalid @enderror" 
                                id="focus_keyword" name="focus_keyword" value="{{ old('focus_keyword', $blog->focus_keyword) }}">
                            <small class="text-muted">Main keyword for SEO optimization</small>
                            @error('focus_keyword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

            </div>

        </div>

        {{-- Form Actions --}}
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark btn-lg">
                        <i class="bi bi-check-lg"></i> Update Blog
                    </button>
                    <a href="{{ route('lavishaloom_admin.blogs.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-x-lg"></i> Cancel
                    </a>
                </div>
            </div>
        </div>

    </form>

</div>

<script>
    // Generate slug from title
    function generateSlug() {
        const title = document.getElementById('title').value;
        const slug = title.toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        document.getElementById('slug').value = slug;
    }

    // Preview featured image
    function previewImage(input) {
        const preview = document.getElementById('image-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover; border-radius:8px;">`;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Preview OG image
    function previewOGImage(input) {
        const preview = document.getElementById('og-image-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover; border-radius:8px;">`;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<style>
    .ck-editor__main > .ck-editor__editable {
        min-height: 400px;
    }
    
    .card-header {
        border-bottom: 2px solid #e9ecef;
    }
    
    .form-control:focus {
        border-color: #111;
        box-shadow: 0 0 0 0.2rem rgba(17, 17, 17, 0.1);
    }
</style>

@endsection
