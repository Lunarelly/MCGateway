<?php

namespace App\Models\Player;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerHead extends Model
{
    protected $fillable = [
        'player_id',
        'head_image'
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function b64HeadImage(): string
    {
        return base64_encode($this->head_image);
    }
}
