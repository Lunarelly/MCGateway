<?php

namespace App\Models\Practice\Cosmetics\Types;

use App\Models\Practice\Cosmetics\Owned\PracticeOwnedPotionColor;
use App\Models\Practice\Cosmetics\PracticeCosmetic;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[WithoutTimestamps]
class PracticePotionColor extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'color_r',
        'color_g',
        'color_b'
    ];

    protected function casts(): array
    {
        return [
            'color_r' => 'integer',
            'color_g' => 'integer',
            'color_b' => 'integer'
        ];
    }

    public function cosmetics(): HasMany
    {
        return $this->hasMany(PracticeCosmetic::class);
    }

    public function ownedPotionColors(): HasMany
    {
        return $this->hasMany(PracticeOwnedPotionColor::class);
    }
}
