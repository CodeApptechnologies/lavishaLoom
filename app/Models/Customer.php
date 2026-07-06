<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'status',
        'security_question',
        'security_answer',

        // Address Fields
        'address_line1',
        'address_line2',
        'city',
        'state',
        'pincode',
        'country',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Auto Hash Password
    |--------------------------------------------------------------------------
    */
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    public function setSecurityAnswerAttribute($value)
    {
        if (!empty($value)) {
            $normalized = mb_strtolower(trim($value), 'UTF-8');
            $this->attributes['security_answer'] = Hash::make($normalized);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Email Verification
    |--------------------------------------------------------------------------
    */

    public function isEmailVerified()
    {
        return !is_null($this->email_verified_at);
    }

    public function getVerificationLink()
    {
        return url('/customer/email/verify/' . $this->id . '/' . sha1($this->email));
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS (🔥 FIXED)
    |--------------------------------------------------------------------------
    */

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function cancelledOrders()
    {
        return $this->hasMany(Order::class, 'customer_id')
                    ->where('order_status', 'cancelled');
    }

    public function addresses()
    {
        return $this->hasMany(CustomerAddress::class, 'customer_id'); // ✅ FIX
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function getTotalOrdersAttribute()
    {
        return $this->orders()->count();
    }

    public function getTotalCancelledOrdersAttribute()
    {
        return $this->cancelledOrders()->count();
    }
}