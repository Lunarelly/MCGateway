<?php

namespace App\Models\Practice;

use App\Models\Player\Player;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'player_id',
    'mode_id',
    'amount'
])]
class PracticeElo extends Model
{
    protected function casts(): array
    {
        return [
            'amount' => 'integer'
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function mode(): BelongsTo
    {
        return $this->belongsTo(PracticeMode::class);
    }
}
