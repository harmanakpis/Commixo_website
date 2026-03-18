<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// class User extends Authenticatable implements MustVerifyEmail
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
   protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'status',
    'business_name',
    'phone',
    'show_phone',
    'whatsapp',
    'available_days',
    'working_hours',
    'city',
    'postal_code',
    'pricing_type',
    'short_description',
    'experience',
    'profile_photo'
];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
    public function galleries()
    {
        return $this->hasMany(ProviderGallery::class);
    }
    public function documents()
    {
        return $this->hasMany(ProviderDocument::class);
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class,'provider_id');
    }
}
