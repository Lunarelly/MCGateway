<?php

namespace App\Models\Practice\Cosmetics\Owned;

use App\Models\Player\Player;
use App\Models\Practice\Cosmetics\Types\PracticeTag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeOwnedTag extends Model
{
    protected $fillable = [
        'player_id',
        'tag_id'
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(PracticeTag::class);
    }
}
