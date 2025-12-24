<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_image',
        'phone',
        'address',
        'city',
        'postal_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relationships
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function defaultAddress()
    {
        return $this->hasOne(Address::class)->where('is_default', true);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    // Accessors & Mutators
    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image) {
            return Storage::url('profiles/' . $this->profile_image);
        }
        return asset('images/default-avatar.png');
    }

    // Helper Methods
    public function hasItemInCart($productId)
    {
        return $this->carts()->where('product_id', $productId)->exists();
    }

    public function hasItemInWishlist($productId)
    {
        return $this->wishlists()->where('product_id', $productId)->exists();
    }

    public function getCartTotal()
    {
        return $this->carts()->sum('price');
    }

    public function getCartItemsCount()
    {
        return $this->carts()->sum('quantity');
    }
}