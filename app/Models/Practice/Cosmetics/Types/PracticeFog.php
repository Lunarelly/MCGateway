<?php

namespace App\Models\Practice\Cosmetics\Types;

use App\Models\Practice\Cosmetics\Owned\PracticeOwnedFog;
use App\Models\Practice\Cosmetics\PracticeCosmetic;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[WithoutTimestamps]
class PracticeFog extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'key'
    ];

    public function cosmetics(): HasMany
    {
        return $this->hasMany(PracticeCosmetic::class);
    }

    public function ownedFogs(): HasMany
    {
        return $this->hasMany(PracticeOwnedFog::class);
    }
}
