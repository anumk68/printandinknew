<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'user_name',
        'email',
        'phone',
        'profile_picture',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    public function reviews(){
        return $this->hasMany(Review::class, 'user_id');
    }
    public function shipping()
{
    return $this->hasOne(ShippingAddressModel::class, 'user_id', 'id');
}

    public function billing()
{
    return $this->hasOne(BillingAddressModel::class, 'user_id', 'id');
}
public function carts()
{
    return $this->hasMany(Cart::class, 'user_id');
}
public function order(){
    return $this->hasMany(Order::class, 'user_id', 'id');
}



}
