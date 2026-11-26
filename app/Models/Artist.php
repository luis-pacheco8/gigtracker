<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $fillable = [
        'name',
        'genre',
        'image_url',
        'deezer_id',
        'musicbrainz_id',
    ];

    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}