<?php

namespace App\Models\Practice\Cosmetics;

use App\Models\Player\Player;
use App\Models\Practice\Cosmetics\Types\PracticeCape;
use App\Models\Practice\Cosmetics\Types\PracticeFog;
use App\Models\Practice\Cosmetics\Types\PracticeKillEffect;
use App\Models\Practice\Cosmetics\Types\PracticeKillMessage;
use App\Models\Practice\Cosmetics\Types\PracticePotionColor;
use App\Models\Practice\Cosmetics\Types\PracticeTag;
use App\Models\Practice\Cosmetics\Types\PracticeTrophy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'player_id',
    'fly',
    'cape_id',
    'tag_id',
    'potion_color_id',
    'kill_effect_id',
    'kill_message_id',
    'trophy_id',
    'fog_id'
])]
class PracticeCosmetic extends Model
{
    protected function casts(): array
    {
        return [
            'fly' => 'boolean'
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function cape(): BelongsTo
    {
        return $this->belongsTo(PracticeCape::class);
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(PracticeTag::class);
    }

    public function potionColor(): BelongsTo
    {
        return $this->belongsTo(PracticePotionColor::class);
    }

    public function killEffect(): BelongsTo
    {
        return $this->belongsTo(PracticeKillEffect::class);
    }

    public function killMessage(): BelongsTo
    {
        return $this->belongsTo(PracticeKillMessage::class);
    }

    public function trophy(): BelongsTo
    {
        return $this->belongsTo(PracticeTrophy::class);
    }

    public function fog(): BelongsTo
    {
        return $this->belongsTo(PracticeFog::class);
    }
}
