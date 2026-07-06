<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
use App\Models\CustomerAddress;
use App\Models\Customer;

class Order extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'order_number',
        'invoice_number',
        'customer_id',
        'total_amount',
        'subtotal_amount',
        'discount_amount',
        'payment_method',
        'payment_gateway',
        'payment_status',
        'order_status',
        'address_id',
        'razorpay_payment_id',
        'razorpay_order_id',
        'razorpay_signature',
        'payment_gateway_response',
        'coupon_code',
        'tracking_id',
        'courier_name',
        'tracking_url',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // 🔥 Primary relation used by invoice & label
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    // Alias (keep for backward compatibility)
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function address()
    {
        return $this->belongsTo(CustomerAddress::class, 'address_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function coupon()
    {
        return $this->belongsTo(\App\Models\Coupon::class, 'coupon_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Safe Accessors
    |--------------------------------------------------------------------------
    */

    // Total items count (safe for old orders)
    public function getTotalItemsAttribute()
    {
        return $this->orderItems->sum('quantity');
    }

    // Safe subtotal calculation
    public function getSubTotalAttribute()
    {
        return $this->orderItems->sum(function ($item) {
            return ($item->price ?? 0) * ($item->quantity ?? 0);
        });
    }
}