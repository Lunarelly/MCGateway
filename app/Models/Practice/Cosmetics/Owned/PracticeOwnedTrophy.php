<?php

namespace App\Models\Practice\Cosmetics\Owned;

use App\Models\Player\Player;
use App\Models\Practice\Cosmetics\Types\PracticeTrophy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeOwnedTrophy extends Model
{
    protected $fillable = [
        'player_id',
        'trophy_id'
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function trophy(): BelongsTo
    {
        return $this->belongsTo(PracticeTrophy::class);
    }
}
