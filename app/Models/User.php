<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'role',
        'avatar_url',
        'bio',
        'oauth_provider',
        'oauth_id',
        'preferred_platform',
        'featured_track_title',
        'featured_track_artist',
        'featured_track_preview_url',
        'featured_track_cover_url',
    ];

    protected $hidden = [
        'remember_token',
    ];

    public function tickets()
    {
        return $this->hasMany(UserTicket::class);
    }

    public function albumRatings()
    {
        return $this->hasMany(AlbumRating::class);
    }

    public function wrapped()
    {
        return $this->hasMany(UserWrapped::class);
    }

    public function appNotifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function sentInvitations()
    {
        return $this->hasMany(Invitation::class, 'sender_id');
    }

    public function friends()
    {
        return $this->belongsToMany(User::class, 'friendships', 'user_id', 'friend_id')
            ->withPivot('status')
            ->withTimestamps();
    }
}
