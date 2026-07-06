@extends('layouts.app')

@section('title', $blog->title . ' - Lavishaloom Blog')
@section('meta_description', $blog->excerpt)

@section('content')

<style>
/* ================= BLOG DETAIL ================= */

.blog-detail-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 40px 0;
}

.blog-header {
    margin-bottom: 40px;
}

.blog-header-meta {
    font-size: 14px;
    color: #999;
    margin-bottom: 15px;
    display: flex;
    gap: 20px;
    align-items: center;
}

.blog-header-title {
    font-size: 48px;
    font-weight: 800;
    color: #111;
    line-height: 1.2;
    margin-bottom: 25px;
}

.blog-header-image {
    width: 100%;
    height: 450px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
    margin-bottom: 40px;
}

.blog-header-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* ================= BLOG CONTENT ================= */

.blog-content {
    background: #fff;
    padding: 40px;
    border-radius: 18px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.06);
    line-height: 1.9;
    font-size: 16px;
    color: #555;
}

.blog-content h2 {
    font-size: 28px;
    font-weight: 700;
    color: #111;
    margin: 40px 0 20px;
}

.blog-content h3 {
    font-size: 22px;
    font-weight: 700;
    color: #111;
    margin: 30px 0 15px;
}

.blog-content p {
    margin-bottom: 18px;
}

.blog-content ul,
.blog-content ol {
    margin-bottom: 20px;
    margin-left: 25px;
}

.blog-content li {
    margin-bottom: 10px;
}

.blog-content strong {
    color: #111;
    font-weight: 700;
}

.blog-content em {
    color: #666;
}

.blog-content blockquote {
    border-left: 4px solid #c4001d;
    padding: 20px 25px;
    margin: 30px 0;
    background: #f9f9f9;
    border-radius: 8px;
    font-style: italic;
    color: #666;
}

/* ================= BLOG FOOTER ================= */

.blog-footer {
    margin-top: 50px;
    padding-top: 30px;
    border-top: 2px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.blog-footer-nav {
    display: flex;
    gap: 15px;
}

.blog-footer-nav a {
    background: linear-gradient(135deg, #111, #000);
    color: #fff;
    padding: 12px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.blog-footer-nav a:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
    color: #fff;
}

/* ================= RELATED BLOGS ================= */

.related-blogs-section {
    margin-top: 80px;
    padding-top: 60px;
    border-top: 2px solid #f0f0f0;
}

.related-blogs-title {
    font-size: 32px;
    font-weight: 800;
    color: #111;
    margin-bottom: 35px;
    text-align: center;
}

.related-blogs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

.related-blog-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    transition: all 0.35s ease;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.related-blog-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

.related-blog-image {
    width: 100%;
    height: 200px;
    overflow: hidden;
    background: #f0f0f0;
}

.related-blog-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.related-blog-card:hover .related-blog-image img {
    transform: scale(1.08);
}

.related-blog-body {
    padding: 20px;
}

.related-blog-title {
    font-size: 16px;
    font-weight: 700;
    color: #111;
    line-height: 1.4;
    margin-bottom: 10px;
    transition: color 0.3s ease;
}

.related-blog-card:hover .related-blog-title {
    color: #c4001d;
}

.related-blog-excerpt {
    font-size: 13px;
    color: #999;
    line-height: 1.6;
    margin-bottom: 15px;
}

.related-blog-link {
    color: #c4001d;
    text-decoration: none;
    font-weight: 700;
    font-size: 12px;
    letter-spacing: 0.3px;
}

.related-blog-link:hover {
    text-decoration: underline;
}

/* ================= BACK TO BLOGS ================= */

.back-to-blogs {
    margin-bottom: 30px;
}

.back-to-blogs a {
    color: #c4001d;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.back-to-blogs a:hover {
    gap: 12px;
    color: #111;
}

@media (max-width: 768px) {
    .blog-header-title {
        font-size: 32px;
    }

    .blog-header-image {
        height: 300px;
    }

    .blog-content {
        padding: 25px;
        font-size: 15px;
    }

    .blog-footer {
        flex-direction: column;
        gap: 20px;
    }

    .blog-footer-nav {
        flex-direction: column;
        width: 100%;
    }

    .blog-footer-nav a {
        width: 100%;
        justify-content: center;
    }
}

</style>

<div class="container blog-detail-container">

    {{-- Back to Blogs Link --}}
    <div class="back-to-blogs">
        <a href="{{ route('blogs.index') }}">
            <i class="bi bi-arrow-left"></i> Back to Blogs
        </a>
    </div>

    {{-- Blog Header --}}
    <div class="blog-header">
        <div class="blog-header-meta">
            <span>📅 {{ $blog->created_at->format('d M Y') }}</span>
            <span>👤 {{ $blog->admin->name ?? 'Lavishaloom' }}</span>
            <span>⏱️ {{ ceil(str_word_count($blog->content) / 200) }} min read</span>
        </div>
        <h1 class="blog-header-title">{{ $blog->title }}</h1>
        <div class="blog-header-image">
            <img src="{{ $blog->getImageUrl() }}" alt="{{ $blog->title }}" 
                loading="eager" decoding="async">
        </div>
    </div>

    {{-- Blog Content --}}
    <div class="blog-content">
        {!! nl2br(e($blog->content)) !!}
    </div>

    {{-- Blog Footer Navigation --}}
    <div class="blog-footer">
        <div class="blog-footer-nav">
            <a href="{{ route('blogs.index') }}" class="btn-outline">
                <i class="bi bi-arrow-left"></i> All Blogs
            </a>
            <a href="{{ route('home') }}" class="btn-outline">
                <i class="bi bi-house"></i> Home
            </a>
        </div>
    </div>

    {{-- Related Blogs --}}
    @if($relatedBlogs->count() > 0)
    <div class="related-blogs-section">
        <h2 class="related-blogs-title">Read More Articles</h2>
        <div class="related-blogs-grid">
            @foreach($relatedBlogs as $relatedBlog)
            <a href="{{ route('blogs.show', $relatedBlog->slug) }}" style="text-decoration: none; color: inherit;">
                <div class="related-blog-card">
                    <div class="related-blog-image">
                        <img src="{{ $relatedBlog->getImageUrl() }}" alt="{{ $relatedBlog->title }}" 
                            loading="lazy" decoding="async">
                    </div>
                    <div class="related-blog-body">
                        <h3 class="related-blog-title">{{ $relatedBlog->title }}</h3>
                        <p class="related-blog-excerpt">{{ Str::limit($relatedBlog->excerpt, 80) }}</p>
                        <span class="related-blog-link">Read More →</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>

@endsection
