<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderGallery extends Model
{
    protected $fillable = [
        'user_id',
        'image',
    ];
    public function provider()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
