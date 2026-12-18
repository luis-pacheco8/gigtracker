<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'artist_id',
        'location_id',
        'custom_location_name',
        'title',
        'event_date',
        'setlistfm_id',
        'setlist_tracks',
        'ticket_url',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'setlist_tracks' => 'array', // Converte JSON do MySQL <-> array PHP automaticamente!
        ];
    }

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function tickets()
    {
        return $this->hasMany(UserTicket::class);
    }

    public function isCustomFestival(): bool
    {
        return $this->location_id === null
            && str_starts_with((string) $this->custom_location_name, '[Festival] ');
    }

    public function displayLocationName(): string
    {
        if ($this->location) {
            return $this->location->name;
        }

        return trim((string) preg_replace('/^\[Festival\]\s*/i', '', (string) $this->custom_location_name));
    }
}