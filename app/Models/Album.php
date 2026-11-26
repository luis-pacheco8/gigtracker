<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $fillable = [
        'artist_id',
        'title',
        'release_date',
        'cover_url',
        'deezer_id',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function ratings()
    {
        return $this->hasMany(AlbumRating::class);
    }
}