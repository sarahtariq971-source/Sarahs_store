<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'sale_price',      // 🔥 NEW
        'is_on_sale',      // 🔥 NEW
        'stock',
        'image',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_on_sale' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            if (filter_var($this->image, FILTER_VALIDATE_URL)) {
                return $this->image;
            }
            return asset('storage/products/' . $this->image);
        }
        return 'https://via.placeholder.com/400x300/7B9E8F/FFFFFF?text=No+Image';
    }

    // 🔥 PRICE ACCESSORS WITH SALE
    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price, 2);
    }

    public function getFormattedSalePriceAttribute()
    {
        if ($this->is_on_sale && $this->sale_price) {
            return '$' . number_format($this->sale_price, 2);
        }
        return null;
    }

    public function getCurrentPriceAttribute()
    {
        if ($this->is_on_sale && $this->sale_price) {
            return $this->sale_price;
        }
        return $this->price;
    }

    public function getFormattedCurrentPriceAttribute()
    {
        return '$' . number_format($this->current_price, 2);
    }

    public function getDiscountPercentageAttribute()
    {
        if ($this->is_on_sale && $this->sale_price && $this->price > 0) {
            $discount = (($this->price - $this->sale_price) / $this->price) * 100;
            return round($discount);
        }
        return 0;
    }

    public function getIsDiscountedAttribute()
    {
        return $this->is_on_sale && $this->sale_price && $this->sale_price < $this->price;
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function getRatingCountAttribute()
    {
        return $this->reviews()->count();
    }
}