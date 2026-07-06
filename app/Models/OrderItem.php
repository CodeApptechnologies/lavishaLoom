<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Fields
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_image',
        'product_description',   // ✅ ADDED (Very Important)
        'hsn_code',
        'price',
        'quantity',
        'gst_percent',
        'gst_amount',
        'total_price'
    ];

    /*
    |--------------------------------------------------------------------------
    | Type Casting (Safety)
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'price'       => 'float',
        'quantity'    => 'integer',
        'gst_percent' => 'float',
        'gst_amount'  => 'float',
        'total_price' => 'float',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Item belongs to Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Item belongs to Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Accessors (Safe Calculations)
    |--------------------------------------------------------------------------
    */

    // Subtotal without GST
    public function getSubTotalAttribute()
    {
        return ($this->price ?? 0) * ($this->quantity ?? 0);
    }

    // Total including GST
    public function getTotalWithGstAttribute()
    {
        return $this->sub_total + ($this->gst_amount ?? 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Fallback Helpers (For Old Orders Without GST)
    |--------------------------------------------------------------------------
    */

    public function getCalculatedGstAmountAttribute()
    {
        if (!empty($this->gst_amount)) {
            return $this->gst_amount;
        }

        if (!empty($this->gst_percent)) {
            return ($this->sub_total * $this->gst_percent) / 100;
        }

        return 0;
    }
}