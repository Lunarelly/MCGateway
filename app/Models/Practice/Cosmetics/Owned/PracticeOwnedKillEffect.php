<?php

namespace App\Models\Practice\Cosmetics\Owned;

use App\Models\Player\Player;
use App\Models\Practice\Cosmetics\Types\PracticeKillEffect;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeOwnedKillEffect extends Model
{
    protected $fillable = [
        'player_id',
        'kill_effect_id'
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function killEffect(): BelongsTo
    {
        return $this->belongsTo(PracticeKillEffect::class);
    }
}
