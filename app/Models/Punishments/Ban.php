<?php

namespace App\Models\Punishments;

use App\Models\Player\Player;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ban extends Model
{
    protected $fillable = [
        'player_id',
        'device_id',
        'executor_nickname',
        'executor_id',
        'reason',
        'expires_at',
        'active'
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'active' => 'boolean'
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function executor(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'executor_id');
    }
}
