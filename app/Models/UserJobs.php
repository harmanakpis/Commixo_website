<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserJobs extends Model
{
    protected $table = 'userjobs';
   protected $fillable = [
        'user_id',
        'service_id',
        'location',
        'city',    
        'state', 
        'lat',     
        'lng',  
        'budget',
        'description',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}



