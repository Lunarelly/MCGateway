<?php

namespace App\Models\Practice\Quest;

use App\Models\Player\Player;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticePlayerQuest extends Model
{
    protected $fillable = [
        'player_id',
        'quest_id',
        'progress_data',
        'is_completed'
    ];

    protected function casts(): array
    {
        return [
            'progress_data' => 'array',
            'is_completed' => 'boolean'
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function quest(): BelongsTo
    {
        return $this->belongsTo(PracticeQuest::class);
    }
}
