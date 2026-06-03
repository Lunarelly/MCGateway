<?php

namespace App\Models\Player\Records;

use App\Models\Player\Player;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerIpRecord extends Model
{
    protected $fillable = [
        'player_id',
        'ip'
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
