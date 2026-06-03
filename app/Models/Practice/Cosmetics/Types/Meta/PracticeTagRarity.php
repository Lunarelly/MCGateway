<?php

namespace App\Models\Practice\Cosmetics\Types\Meta;

use App\Models\Practice\Cosmetics\Types\PracticeTag;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[WithoutTimestamps]
class PracticeTagRarity extends Model
{
    protected $fillable = [
        'name',
        'display_name'
    ];

    public function tags(): HasMany
    {
        return $this->hasMany(PracticeTag::class);
    }
}
