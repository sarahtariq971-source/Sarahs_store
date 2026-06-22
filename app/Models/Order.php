<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'status',
        'shipping_address',
        'phone',
        'notes'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // 🔥 FIX: Only 3 statuses - No "pending"
    public function getStatusLabelAttribute()
    {
        $statuses = [
            'placed' => 'Placed ✅',
            'shipped' => 'Shipped 🚚',
            'delivered' => 'Delivered 📦',
            'cancelled' => 'Cancelled ❌'
        ];
        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'placed' => 'success',
            'shipped' => 'info',
            'delivered' => 'primary',
            'cancelled' => 'danger'
        ];
        return $colors[$this->status] ?? 'secondary';
    }
}