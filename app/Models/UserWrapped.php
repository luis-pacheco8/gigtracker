<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserWrapped extends Model
{
    // Obrigatório! Senão o Laravel procuraria a tabela no plural "user_wrappeds"
    protected $table = 'user_wrapped';

    protected $fillable = [
        'user_id',
        'period_type',
        'period_label',
        'unlocks_at',
        'is_unlocked',
        'opened_at',
        'top_artists',
        'top_tracks',
        'stats_summary',
    ];

    protected function casts(): array
    {
        return [
            'unlocks_at' => 'datetime',
            'is_unlocked' => 'boolean',
            'opened_at' => 'datetime',
            'top_artists' => 'array',
            'top_tracks' => 'array',
            'stats_summary' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}