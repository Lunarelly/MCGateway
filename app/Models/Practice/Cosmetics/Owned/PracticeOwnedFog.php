<?php

namespace App\Models\Practice\Cosmetics\Owned;

use App\Models\Player\Player;
use App\Models\Practice\Cosmetics\Types\PracticeFog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeOwnedFog extends Model
{
    protected $fillable = [
        'player_id',
        'fog_id'
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function fog(): BelongsTo
    {
        return $this->belongsTo(PracticeFog::class);
    }
}
