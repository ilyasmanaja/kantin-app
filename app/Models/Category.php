<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['canteen_id', 'name'];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}