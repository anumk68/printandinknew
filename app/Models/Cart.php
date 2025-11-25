<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'cookie_id', 'product_id', 'qty', 'status'];
    
    public function product(){
        return $this->hasOne(Product::class, 'id', 'product_id');
    }
     public function product_image(){
        // return $this->hasOne(ProductImage::class, 'id', 'product_id');
          return $this->hasOne(ProductImage::class, 'product_id', 'product_id');
    }
}
