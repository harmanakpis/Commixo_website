<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'status',
        'class',
        'default_price'
    ];

    // 🔥 Parent Category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
      public function services()
    {
        return $this->hasMany(Service::class);
    }

    // 🔥 Child Categories
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
    
    public function users()
    {
        return $this->belongsToMany(User::class, 'category_user', 'category_id', 'user_id');
    }
}