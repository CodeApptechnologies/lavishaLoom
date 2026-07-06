<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'hsn_code',
        'gst_percentage',
        'description',
        'image',
        'status',
        'parent_id'
    ];

    protected $casts = [
        'gst_percentage' => 'decimal:2',
        'status'         => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | BOOT METHOD (Slug Auto Generate + Unique Safe)
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = static::generateUniqueSlug($category->name);
            }
        });

        static::updating(function ($category) {
            if ($category->isDirty('name')) {
                $category->slug = static::generateUniqueSlug(
                    $category->name,
                    $category->id
                );
            }
        });
    }

    protected static function generateUniqueSlug($name, $ignoreId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    return $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // Parent Category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // All Children (existing logic safe)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')
                    ->whereNull('deleted_at');
    }

    // 🔥 Active Children Only (Header use)
    public function activeChildren()
    {
        return $this->hasMany(Category::class, 'parent_id')
                    ->where('status', 1)
                    ->whereNull('deleted_at');
    }

    // Recursive (future mega menu)
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    // Products
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeSearch($query, $term)
    {
        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('hsn_code', 'like', "%{$term}%");
            });
        }

        return $query;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    // Main Categories Only
    public function scopeMain($query)
    {
        return $query->whereNull('parent_id');
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS TOGGLE
    |--------------------------------------------------------------------------
    */
    public function toggleStatus()
    {
        $this->status = !$this->status;
        $this->save();

        return $this->status;
    }

    /*
    |--------------------------------------------------------------------------
    | ANALYTICS HELPERS
    |--------------------------------------------------------------------------
    */

    public function getProductsCountAttribute()
    {
        return $this->products()->count();
    }

    public function getTotalRevenueAttribute()
    {
        return $this->products()->sum('online_price');
    }

    /*
    |--------------------------------------------------------------------------
    | IMAGE ACCESSOR
    |--------------------------------------------------------------------------
    */
    public function getImageUrlAttribute()
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/default-category.png');
    }
}