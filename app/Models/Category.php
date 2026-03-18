<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'icon',
        'status'
    ];

    // 🔥 Parent Category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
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
}