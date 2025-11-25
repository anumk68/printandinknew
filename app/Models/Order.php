<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

      protected $fillable = [
        'user_id',
        'subtotal',
        'discount',
        'total',
        'coupon_code',
        'payment_intent_id',
        'status'
    ];
     public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function couponUsage()
    {
        return $this->hasOne(CouponUsage::class);
    }
    public function product(){
        return $this->hasOne(Product::class);
    }
}
