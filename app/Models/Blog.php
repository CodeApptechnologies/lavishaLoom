<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'blogs';
    
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'is_featured',
        'is_active',
        'admin_id',
        'meta_title',
        'meta_description',
        'focus_keyword',
        'og_image'
    ];
    
    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the admin who created this blog
     */
    public function admin()
    {
        return $this->belongsTo(LavishaloomAdmin::class, 'admin_id');
    }

    /**
     * Scope to get only active blogs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get featured blogs
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Get the featured image URL
     */
    public function getImageUrl()
    {
        if (empty($this->featured_image)) {
            return asset('images/logo.png');
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->featured_image)) {
            return asset('storage/' . $this->featured_image);
        }

        if (file_exists(public_path('storage/' . $this->featured_image))) {
            return asset('storage/' . $this->featured_image);
        }

        if (file_exists(storage_path('app/public/' . $this->featured_image))) {
            return asset('storage/' . $this->featured_image);
        }

        return asset('images/logo.png');
    }
}
