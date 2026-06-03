<?php

namespace App\Models\Practice\Cosmetics\Owned;

use App\Models\Player\Player;
use App\Models\Practice\Cosmetics\Types\PracticeCape;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeOwnedCape extends Model
{
    protected $fillable = [
        'player_id',
        'cape_id'
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function cape(): BelongsTo
    {
        return $this->belongsTo(PracticeCape::class);
    }
}
