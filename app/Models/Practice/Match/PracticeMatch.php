<?php

namespace App\Models\Practice\Match;

use App\Models\Player\Player;
use App\Models\Practice\PracticeMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PracticeMatch extends Model
{
    protected $fillable = [
        'mode_id',
        'winner_id',
        'loser_id',
        'ranked',
        'winner_elo',
        'loser_elo'
    ];

    protected function casts(): array
    {
        return [
            'ranked' => 'boolean'
        ];
    }

    public function mode(): BelongsTo
    {
        return $this->belongsTo(PracticeMode::class);
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'winner_id');
    }

    public function loser(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'loser_id');
    }

    public function replay(): HasOne
    {
        return $this->hasOne(PracticeMatchReplay::class);
    }
}
