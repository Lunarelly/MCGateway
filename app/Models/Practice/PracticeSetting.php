<?php

namespace App\Models\Practice;

use App\Models\Player\Player;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'player_id',
    'scoreboard',
    'cps',
    'auto_sprint',
    'lightning_kill',
    'no_hurt_cam',
    'reach',
    'direct_messages',
    'arena_respawn',
    'hide_non_opponents'
])]
class PracticeSetting extends Model
{
    protected function casts(): array
    {
        return [
            'scoreboard' => 'boolean',
            'cps' => 'boolean',
            'auto_sprint' => 'boolean',
            'lightning_kill' => 'boolean',
            'no_hurt_cam' => 'boolean',
            'reach' => 'boolean',
            'direct_messages' => 'boolean',
            'arena_respawn' => 'boolean',
            'hide_non_opponents' => 'boolean'
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
