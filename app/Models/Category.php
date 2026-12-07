<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'sort_order', 'is_active'];
 
    public function menuItems()
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort_order');
    }
 
    public function activeMenuItems()
    {
        return $this->hasMany(MenuItem::class)->where('is_available', true)->orderBy('sort_order');
    }
}
