<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class ProviderView extends Model
{
    protected $fillable = [
        'provider_id',
        'ip',
        'source',
        'device',
       'country',
       'city',
        'user_agent',
        'user_id'
    ];
}