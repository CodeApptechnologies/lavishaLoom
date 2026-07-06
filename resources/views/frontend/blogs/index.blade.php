@extends('layouts.app')

@section('title', 'Blog - Lavishaloom')
@section('meta_description', 'Read our latest blog posts about premium bedsheets and home decor.')

@section('content')

<style>
/* ================= FEATURED BLOG BANNER ================= */

.featured-blog-section {
    margin-bottom: 60px;
}

.featured-blog-banner {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease;
}

.featured-blog-banner:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.3);
}

.featured-blog-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
    padding: 50px;
}

.featured-blog-text h2 {
    font-size: 42px;
    font-weight: 800;
    color: #fff;
    line-height: 1.2;
    margin-bottom: 20px;
}

.featured-blog-text p {
    font-size: 16px;
    color: rgba(255, 255, 255, 0.85);
    line-height: 1.8;
    margin-bottom: 25px;
}

.featured-blog-text .meta {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 20px;
}

.featured-blog-image {
    position: relative;
    height: 320px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
}

.featured-blog-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.featured-blog-banner:hover .featured-blog-image img {
    transform: scale(1.08);
}

.featured-read-btn {
    display: inline-block;
    background: linear-gradient(135deg, #22c55e, #4ade80);
    color: #052e16;
    padding: 14px 32px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 15px;
    letter-spacing: 0.3px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(34, 197, 94, 0.3);
}

.featured-read-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(34, 197, 94, 0.5);
    color: #052e16;
}

@media (max-width: 768px) {
    .featured-blog-content {
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 30px;
    }

    .featured-blog-text h2 {
        font-size: 28px;
    }

    .featured-blog-image {
        height: 250px;
    }
}

/* ================= BLOG GRID ================= */

.blogs-section {
    margin-bottom: 60px;
}

.section-title {
    font-size: 36px;
    font-weight: 800;
    color: #111;
    margin-bottom: 40px;
    text-align: center;
}

.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

/* ================= PREMIUM BLOG CARD ================= */

.blog-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    height: 100%;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.blog-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 65px rgba(0, 0, 0, 0.15);
    border-color: rgba(0, 0, 0, 0.1);
}

.blog-card-image {
    position: relative;
    width: 100%;
    height: 240px;
    overflow: hidden;
    background: linear-gradient(135deg, #f0f0f0, #e8e8e8);
}

.blog-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.blog-card:hover .blog-card-image img {
    transform: scale(1.1) rotate(1deg);
}

.blog-card-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(135deg, #c4001d, #dc2626);
    color: #fff;
    padding: 8px 14px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.3px;
    box-shadow: 0 6px 15px rgba(196, 0, 29, 0.4);
}

.blog-card-content {
    padding: 25px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.blog-card-meta {
    font-size: 12px;
    color: #999;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.blog-card-title {
    font-size: 20px;
    font-weight: 700;
    color: #111;
    line-height: 1.4;
    margin-bottom: 12px;
    transition: color 0.3s ease;
}

.blog-card:hover .blog-card-title {
    color: #c4001d;
}

.blog-card-excerpt {
    font-size: 14px;
    color: #666;
    line-height: 1.7;
    margin-bottom: 20px;
    flex: 1;
}

.blog-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 15px;
    border-top: 1px solid #f0f0f0;
}

.blog-card-read-time {
    font-size: 12px;
    color: #999;
}

.blog-card-link {
    color: #c4001d;
    text-decoration: none;
    font-weight: 700;
    font-size: 13px;
    letter-spacing: 0.3px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.blog-card-link:hover {
    color: #111;
    transform: translateX(4px);
}

/* ================= NO BLOGS ================= */

.no-blogs {
    text-align: center;
    padding: 80px 30px;
}

.no-blogs-icon {
    font-size: 64px;
    color: #ddd;
    margin-bottom: 20px;
}

.no-blogs-text {
    font-size: 18px;
    color: #999;
}

/* ================= PAGINATION ================= */

.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-bottom: 40px;
}

.pagination {
    display: flex;
    gap: 8px;
    align-items: center;
}

.pagination a,
.pagination span {
    padding: 10px 14px;
    border-radius: 8px;
    text-decoration: none;
    color: #111;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 1px solid #ddd;
}

.pagination a:hover {
    background: #111;
    color: #fff;
    border-color: #111;
}

.pagination .active span {
    background: #111;
    color: #fff;
    border-color: #111;
}

</style>

<div class="container my-5">

    <h2 class="section-title">Latest Articles</h2>

    {{-- Featured Blog Section --}}
    @if($featuredBlog)
    <div class="featured-blog-section">
        <div class="featured-blog-banner">
            <div class="featured-blog-content">
                <div class="featured-blog-text">
                    <div class="meta">
                        📅 {{ $featuredBlog->created_at->format('d M Y') }}
                    </div>
                    <h2>{{ $featuredBlog->title }}</h2>
                    <p>{{ $featuredBlog->excerpt }}</p>
                    <a href="{{ route('blogs.show', $featuredBlog->slug) }}" class="featured-read-btn">
                        Read Full Story →
                    </a>
                </div>
                <div class="featured-blog-image">
                    <img src="{{ $featuredBlog->getImageUrl() }}" alt="{{ $featuredBlog->title }}" 
                        loading="lazy" decoding="async">
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- All Blogs Grid --}}
    <div class="blogs-section">

        @if($blogs->count() > 0)
            <div class="blog-grid">
                @foreach($blogs as $blog)
                <div class="blog-card">
                    <div class="blog-card-image">
                        <img src="{{ $blog->getImageUrl() }}" alt="{{ $blog->title }}" 
                            loading="lazy" decoding="async">
                        <div class="blog-card-badge">NEW</div>
                    </div>
                    
                    <div class="blog-card-content">
                        <div class="blog-card-meta">
                            {{ $blog->created_at->format('d M Y') }}
                        </div>
                        <h3 class="blog-card-title">{{ $blog->title }}</h3>
                        <p class="blog-card-excerpt">{{ $blog->excerpt }}</p>
                        
                        <div class="blog-card-footer">
                            <span class="blog-card-read-time">
                                {{ ceil(str_word_count($blog->content) / 200) }} min read
                            </span>
                            <a href="{{ route('blogs.show', $blog->slug) }}" class="blog-card-link">
                                Read More <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($blogs->hasPages())
            <div class="pagination-wrapper">
                {{ $blogs->links() }}
            </div>
            @endif
        @elseif(!$featuredBlog)
            <div class="no-blogs">
                <div class="no-blogs-icon">
                    <i class="bi bi-newspaper"></i>
                </div>
                <p class="no-blogs-text">No blog posts available yet. Check back soon!</p>
            </div>
        @endif
    </div>

</div>

@endsection
