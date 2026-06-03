<?php

namespace App\Models\Practice\Cosmetics\Types;

use App\Models\Practice\Cosmetics\Owned\PracticeOwnedCape;
use App\Models\Practice\Cosmetics\PracticeCosmetic;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[WithoutTimestamps]
class PracticeCape extends Model
{
    protected $fillable = [
        'name',
        'display_name'
    ];

    public function cosmetics(): HasMany
    {
        return $this->hasMany(PracticeCosmetic::class);
    }

    public function ownedCapes(): HasMany
    {
        return $this->hasMany(PracticeOwnedCape::class);
    }
}
