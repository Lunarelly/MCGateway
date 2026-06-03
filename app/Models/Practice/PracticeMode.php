<?php

namespace App\Models\Practice;

use App\Enums\Practice\Mode\PracticeModeEnum;
use App\Models\Practice\Match\PracticeMatch;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[WithoutTimestamps]
#[Fillable([
    'name',
    'display_name',
    'ranked'
])]
/**
 * @method static Builder ranked()
 */
class PracticeMode extends Model
{
    protected function casts(): array
    {
        return [
            'ranked' => 'boolean'
        ];
    }

    public function elos(): HasMany
    {
        return $this->hasMany(PracticeElo::class);
    }

    public function kits(): HasMany
    {
        return $this->hasMany(PracticeKit::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(PracticeMatch::class);
    }

    public function scopeRanked(Builder $query): Builder
    {
        return $query->where('ranked', true);
    }

    public function getEnum(): PracticeModeEnum
    {
        return PracticeModeEnum::from($this->id);
    }
}
