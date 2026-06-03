<?php

namespace App\Models\Practice;

use App\Models\Player\Player;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'player_id',
    'kills',
    'deaths',
    'wins',
    'losses',
    'kill_streak',
    'win_streak',
    'experience',
    'play_time'
])]
class PracticeStatistic extends Model
{
    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
