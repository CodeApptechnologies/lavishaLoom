<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'coupon_code',
        'discount_percent',

        // existing
        'category_id',
        'start_date',
        'end_date',
        'is_active',
        'show_on_home',

        // 🔥 NEW (advanced system)
        'product_id',
        'min_order_amount',
        'usage_limit',
        'used_count',
        'is_first_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_on_home' => 'boolean',
        'is_first_order' => 'boolean',

        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION LOGIC (UPGRADED SAFE)
    |--------------------------------------------------------------------------
    */

    public function isValid()
    {
        $today = now()->toDateString();

        // active check
        if (!$this->is_active) {
            return false;
        }

        // start date check
        if ($this->start_date && $today < $this->start_date) {
            return false;
        }

        // end date check
        if ($this->end_date && $today > $this->end_date) {
            return false;
        }

        // 🔥 usage limit check
        if (!is_null($this->usage_limit) && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK IF APPLICABLE TO CART ITEM
    |--------------------------------------------------------------------------
    */

    public function isApplicableToProduct($product)
    {
        // product specific
        if ($this->product_id && $this->product_id != $product->id) {
            return false;
        }

        // category specific
        if ($this->category_id && $product->category_id != $this->category_id) {
            return false;
        }

        return true;
    }
}