<?php

namespace App\Models\Practice\Quest;

use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[WithoutTimestamps]
class PracticeQuest extends Model
{
    protected $fillable = [
        'name',
        'display_name'
    ];

    public function playerQuests(): HasMany
    {
        return $this->hasMany(PracticePlayerQuest::class);
    }
}
