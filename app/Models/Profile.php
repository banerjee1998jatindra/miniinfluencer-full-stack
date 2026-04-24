<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Profile extends Model
{
    use HasFactory;

    protected $guarded = [];
    
    protected $fillable = [
        'username',
        'normalized_username',
        'status',
        'followers_count',
        'following_count',
        'posts_count',
        'bio',
        'profile_picture',
        'last_refreshed_at',
    ];

    protected $casts = [
        'last_refreshed_at' => 'datetime',
    ];

    public function snapshots(): HasMany
    {
        return $this->hasMany(ProfileSnapshot::class);
    }
}
