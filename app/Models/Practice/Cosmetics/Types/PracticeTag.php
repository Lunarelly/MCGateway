<?php

namespace App\Models\Practice\Cosmetics\Types;

use App\Models\Practice\Cosmetics\Owned\PracticeOwnedTag;
use App\Models\Practice\Cosmetics\PracticeCosmetic;
use App\Models\Practice\Cosmetics\Types\Meta\PracticeTagRarity;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[WithoutTimestamps]
class PracticeTag extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'colored_name',
        'rarity_id'
    ];

    public function rarity(): BelongsTo
    {
        return $this->belongsTo(PracticeTagRarity::class);
    }

    public function cosmetics(): HasMany
    {
        return $this->hasMany(PracticeCosmetic::class);
    }

    public function ownedTags(): HasMany
    {
        return $this->hasMany(PracticeOwnedTag::class);
    }
}
