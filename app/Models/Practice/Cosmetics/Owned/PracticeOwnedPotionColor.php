<?php

namespace App\Models\Practice\Cosmetics\Owned;

use App\Models\Player\Player;
use App\Models\Practice\Cosmetics\Types\PracticePotionColor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeOwnedPotionColor extends Model
{
    protected $fillable = [
        'player_id',
        'potion_color_id'
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function potionColor(): BelongsTo
    {
        return $this->belongsTo(PracticePotionColor::class);
    }
}
