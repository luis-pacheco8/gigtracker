<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlbumRating extends Model
{
    protected $fillable = [
        'user_id',
        'album_id',
        'rating',
        'review',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function album()
    {
        return $this->belongsTo(Album::class);
    }
}