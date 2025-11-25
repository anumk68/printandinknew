<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = "products";

    protected $fillable = [
        'title',
        'slug',
        'desc',
        'qty',
        'price',
        'size',
        'size_slug',
        'addtional_info'
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product', 'product_id', 'category_id');
    }
  

    public function reviews(){
        return $this->hasMany(Review::class, 'product_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function wishlist(){
        return $this->hasMany(Wishlist::class);
    }
    public function isWishlistedByUser($userId)
{
    return $this->wishlist()->where('user_id', $userId)->exists();
}
    
public function cart()
{
    return $this->hasOne(Cart::class, 'product_id')
                ->where('user_id', auth()->id());
}

public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}

}
