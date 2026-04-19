<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name',
        'phone',
        'address',
        'category_id',
        'provider_id',
        'booking_date',
        'notes',
        'service_name',
        'status'
    ];

      public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Provider relation
    public function provider()
    {
        return $this->belongsTo(User::class,'provider_id');
    }

    // Service relation (category)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}