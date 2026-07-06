<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Review;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',

        // GST
        'hsn_code',

        // Pricing
        'product_cost',
        'online_price',
        'cod_price',
        'discount_price',
        'coupon_applicable',

        // Inventory
        'stock_quantity',

        // Description
        'description',

        // Category-specific details saved by admin
        'category_details',

        // Images (legacy admin fields)
        'image1',
        'image2',
        'image3',
        'image4',

        // Status
        'status'
    ];

    protected $casts = [
        'product_cost'       => 'decimal:2',
        'online_price'       => 'decimal:2',
        'cod_price'          => 'decimal:2',
        'discount_price'     => 'decimal:2',
        'coupon_applicable'  => 'boolean',
        'status'             => 'boolean',
        'stock_quantity'     => 'integer',
        'category_details'   => 'array',
    ];

    public function reviews()
{
    return $this->hasMany(\App\Models\Review::class);
}
public function averageRating()
{
    return round($this->reviews()->avg('rating'), 1);
}

public function totalReviews()
{
    return $this->reviews()->count();
}

    /*
    |--------------------------------------------------------------------------
    | BOOT METHOD (Slug Auto Generate - Safe & Unique)
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = static::generateUniqueSlug($product->name);
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = static::generateUniqueSlug($product->name, $product->id);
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

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // 🔥 NEW RELATION (product_images table)
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    /*
|--------------------------------------------------------------------------
| REVIEWS
|--------------------------------------------------------------------------
*/



/*
|--------------------------------------------------------------------------
| AVERAGE RATING
|--------------------------------------------------------------------------
*/

public function getAverageRatingAttribute()
{
    return round($this->reviews()->avg('rating'), 1);
}

/*
|--------------------------------------------------------------------------
| TOTAL REVIEWS
|--------------------------------------------------------------------------
*/

public function getTotalReviewsAttribute()
{
    return $this->reviews()->count();
}

    /*
    |--------------------------------------------------------------------------
    | GST HELPERS
    |--------------------------------------------------------------------------
    */

    public function getGstPercentageAttribute()
    {
        return $this->category->gst_percentage ?? 0;
    }

    /*
    |--------------------------------------------------------------------------
    | PRICING HELPERS
    |--------------------------------------------------------------------------
    */

    // 🔥 SAFE Discount Logic (Fix for Cart Issue)
    public function getOnlineNetPriceAttribute()
    {
        if (!empty($this->discount_price) && $this->discount_price > 0) {
            return $this->discount_price;
        }

        return $this->online_price;
    }

    public function getCodNetPriceAttribute()
    {
        return $this->cod_price;
    }

    // 🔥 UNIVERSAL FINAL PRICE (Cart & Order Safe)
    public function getFinalPriceAttribute()
    {
        return $this->online_net_price;
    }

    /*
    |--------------------------------------------------------------------------
    | GST INCLUSIVE CALCULATION (ONLINE)
    |--------------------------------------------------------------------------
    */

    public function getOnlineGstPercentageAttribute()
    {
        return $this->gst_percentage;
    }

    public function getOnlineGstAmountAttribute()
    {
        $net = $this->online_net_price;
        $gst = $this->online_gst_percentage;

        if ($gst == 0 || $net == 0) {
            return 0;
        }

        return round(($net * $gst) / (100 + $gst), 2);
    }

    public function getOnlineBasePriceAttribute()
    {
        return round($this->online_net_price - $this->online_gst_amount, 2);
    }

    /*
    |--------------------------------------------------------------------------
    | GST INCLUSIVE CALCULATION (COD)
    |--------------------------------------------------------------------------
    */

    public function getCodGstPercentageAttribute()
    {
        return $this->gst_percentage;
    }

    public function getCodGstAmountAttribute()
    {
        $net = $this->cod_net_price;
        $gst = $this->cod_gst_percentage;

        if ($gst == 0 || $net == 0) {
            return 0;
        }

        return round(($net * $gst) / (100 + $gst), 2);
    }

    public function getCodBasePriceAttribute()
    {
        return round($this->cod_net_price - $this->cod_gst_amount, 2);
    }

    /*
    |--------------------------------------------------------------------------
    | GENERIC ACCESSORS (Backward Compatible)
    |--------------------------------------------------------------------------
    */

    public function getNetPriceAttribute()
    {
        return $this->online_net_price;
    }

    public function getGstAmountAttribute()
    {
        return $this->online_gst_amount;
    }

    public function getBasePriceAttribute()
    {
        return $this->online_base_price;
    }

    // 🔥 HSN Safe Accessor (Invoice N/A Fix)
    public function getSafeHsnCodeAttribute()
    {
        return $this->hsn_code ?: 'N/A';
    }

    /*
    |--------------------------------------------------------------------------
    | STOCK HELPERS
    |--------------------------------------------------------------------------
    */

    public function isInStock()
    {
        return $this->stock_quantity > 0;
    }

    public function isLowStock()
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= 10;
    }
}
