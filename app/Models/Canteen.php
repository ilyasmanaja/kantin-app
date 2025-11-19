<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Canteen extends Model
{
    protected $fillable = ['user_id', 'name', 'description', 'is_open', 'image'];

    // Kantin milik siapa?
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Kantin punya banyak menu
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
    
    // Kantin punya banyak pesanan masuk
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}