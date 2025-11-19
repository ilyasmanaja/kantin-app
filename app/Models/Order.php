<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 
        'guest_name',
        'canteen_id', 
        'total_price', 
        'status', 
        'payment_status'
    ];

    // Relasi ke Item Pesanan
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    // Relasi ke Pembeli (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // --- INI YANG KETINGGALAN TADI ---
    // Relasi ke Kantin (Order ini milik kantin mana?)
    public function canteen()
    {
        return $this->belongsTo(Canteen::class);
    }
}