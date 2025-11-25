<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $table = 'coupons';
    protected $primaryKey = "id";

    protected $fillable = ['coupon_code', 'coupon_value', 'coupon_limit', 'coupon_valid'];
}
