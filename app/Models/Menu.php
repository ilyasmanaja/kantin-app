<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['canteen_id', 'category_id', 'name', 'price', 'image', 'description', 'is_available'];

    public function canteen()
    {
        return $this->belongsTo(Canteen::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}