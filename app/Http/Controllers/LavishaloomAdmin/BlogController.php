<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class BlogController extends Controller
{
    /**
     * Display a listing of all blogs
     */
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('lavishaloom_admin.blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new blog
     */
    public function create()
    {
        return view('lavishaloom_admin.blogs.create');
    }

    /**
     * Store a newly created blog
     */
    public function store(Request $request)
    {
        // Ensure blogs table exists (helps when migrations can't be run)
        if (!Schema::hasTable('blogs')) {
            try {
                Schema::create('blogs', function (Blueprint $table) {
                    $table->id();
                    $table->string('title');
                    $table->string('slug')->unique();
                    $table->text('excerpt');
                    $table->longText('content');
                    $table->string('featured_image')->nullable();
                    $table->boolean('is_featured')->default(false);
                    $table->boolean('is_active')->default(true);
                    $table->string('meta_title')->nullable();
                    $table->string('meta_description')->nullable();
                    $table->string('focus_keyword')->nullable();
                    $table->string('og_image')->nullable();
                    $table->unsignedBigInteger('admin_id');
                    $table->timestamps();
                    try {
                        $table->foreign('admin_id')->references('id')->on('lavishaloom_admins')->onDelete('cascade');
                    } catch (\Exception $e) {
                        // ignore foreign key creation errors at runtime
                    }
                });
            } catch (\Exception $e) {
                \Log::error('Runtime blogs table creation failed: ' . $e->getMessage());
            }
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:255',
        ]);

        $featuredImagePath = null;
        $ogImagePath = null;

        if ($request->hasFile('featured_image')) {
            $featuredImagePath = $request->file('featured_image')->store('blogs', 'public');
        }

        if ($request->hasFile('og_image')) {
            $ogImagePath = $request->file('og_image')->store('blogs/og', 'public');
        }

        try {
            $blog = Blog::create([
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']),
                'excerpt' => $validated['excerpt'],
                'content' => $validated['content'],
                'featured_image' => $featuredImagePath,
                'og_image' => $ogImagePath,
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => true,
                'admin_id' => auth()->guard('lavishaloom_admin')->id(),
                'meta_title' => $validated['meta_title'] ?? $validated['title'],
                'meta_description' => $validated['meta_description'] ?? $validated['excerpt'],
                'focus_keyword' => $validated['focus_keyword'] ?? '',
            ]);

            return redirect()->route('lavishaloom_admin.blogs.index')
                ->with('success', 'Blog created successfully!');
        } catch (\Exception $e) {
            \Log::error('Blog store failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all()
            ]);

            return back()->withInput()->with('error', 'Failed to create blog. Check logs for details.');
        }
    }

    /**
     * Create a dummy blog for testing if publish is not working.
     */
    public function dummyPublish()
    {
        $this->ensureBlogsTableExists();

        try {
            $blog = Blog::create([
                'title' => 'Dummy Blog Post',
                'slug' => 'dummy-blog-post-' . time(),
                'excerpt' => 'This is a dummy blog created for testing the blog publish workflow.',
                'content' => '<p>This blog was created automatically to verify blog publishing.</p><p>If you see this, the blog system is working.</p>',
                'featured_image' => null,
                'og_image' => null,
                'is_featured' => true,
                'is_active' => true,
                'admin_id' => auth()->guard('lavishaloom_admin')->id(),
                'meta_title' => 'Dummy Blog Publish Test',
                'meta_description' => 'A dummy blog created for debugging admin publish issues.',
                'focus_keyword' => 'dummy blog',
            ]);

            return redirect()->route('lavishaloom_admin.blogs.index')
                ->with('success', 'Dummy blog published successfully!');
        } catch (\Exception $e) {
            \Log::error('Dummy blog publish failed: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return redirect()->route('lavishaloom_admin.blogs.index')
                ->with('error', 'Dummy blog publish failed. Check logs for details.');
        }
    }

    protected function ensureBlogsTableExists()
    {
        if (!Schema::hasTable('blogs')) {
            try {
                Schema::create('blogs', function (Blueprint $table) {
                    $table->id();
                    $table->string('title');
                    $table->string('slug')->unique();
                    $table->text('excerpt');
                    $table->longText('content');
                    $table->string('featured_image')->nullable();
                    $table->boolean('is_featured')->default(false);
                    $table->boolean('is_active')->default(true);
                    $table->string('meta_title')->nullable();
                    $table->string('meta_description')->nullable();
                    $table->string('focus_keyword')->nullable();
                    $table->string('og_image')->nullable();
                    $table->unsignedBigInteger('admin_id');
                    $table->timestamps();
                    try {
                        $table->foreign('admin_id')->references('id')->on('lavishaloom_admins')->onDelete('cascade');
                    } catch (\Exception $e) {
                        // ignore foreign key creation errors at runtime
                    }
                });
            } catch (\Exception $e) {
                \Log::error('Runtime blogs table creation failed: ' . $e->getMessage());
            }
        }
    }

    /**
     * Show the form for editing the specified blog
     */
    public function edit(Blog $blog)
    {
        return view('lavishaloom_admin.blogs.edit', compact('blog'));
    }

    /**
     * Update the specified blog
     */
    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:255',
        ]);

        $data = [
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'is_featured' => $request->boolean('is_featured'),
            'meta_title' => $validated['meta_title'] ?? $validated['title'],
            'meta_description' => $validated['meta_description'] ?? $validated['excerpt'],
            'focus_keyword' => $validated['focus_keyword'] ?? '',
        ];

        if ($request->hasFile('featured_image')) {
            if ($blog->featured_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($blog->featured_image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($blog->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('blogs', 'public');
        }

        if ($request->hasFile('og_image')) {
            if ($blog->og_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($blog->og_image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($blog->og_image);
            }
            $data['og_image'] = $request->file('og_image')->store('blogs/og', 'public');
        }

        $blog->update($data);

        return redirect()->route('lavishaloom_admin.blogs.index')
            ->with('success', 'Blog updated successfully!');
    }

    /**
     * Delete the specified blog
     */
    public function destroy(Blog $blog)
    {
        if ($blog->featured_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($blog->featured_image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($blog->featured_image);
        }

        $blog->delete();

        return redirect()->route('lavishaloom_admin.blogs.index')
            ->with('success', 'Blog deleted successfully!');
    }

    /**
     * Toggle blog active status
     */
    public function toggle(Blog $blog)
    {
        $blog->update(['is_active' => !$blog->is_active]);

        return redirect()->back()
            ->with('success', 'Blog status updated successfully!');
    }
}
