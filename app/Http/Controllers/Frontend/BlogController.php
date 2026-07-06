<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of all active blogs
     */
    public function index()
    {
        // Get featured blog
        $featuredBlog = Blog::active()->featured()->latest()->first();

        // Get all active blogs for the grid (excluding featured)
        $blogs = Blog::active()
            ->when($featuredBlog, function ($query) use ($featuredBlog) {
                return $query->where('id', '!=', $featuredBlog->id);
            })
            ->latest()
            ->paginate(9);

        return view('frontend.blogs.index', compact('featuredBlog', 'blogs'));
    }

    /**
     * Display a single blog post
     */
    public function show($slug)
    {
        $blog = Blog::active()->where('slug', $slug)->firstOrFail();

        // Get related blogs (same admin or latest blogs)
        $relatedBlogs = Blog::active()
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.blogs.show', compact('blog', 'relatedBlogs'));
    }
}
