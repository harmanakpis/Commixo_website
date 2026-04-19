<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderProfile extends Model
{
    protected $fillable = [
        'user_id',
        'why_choose_us',
        'our_story',
        'price_list',
        'instagram',
        'facebook',
        'youtube',
    ];

    // Relation with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}