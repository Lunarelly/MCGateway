<?php

namespace App\Models\Player;

use App\Enums\Rank\RankEnum;
use App\Models\Payment\Order;
use App\Models\Payment\Provider\EasyDonateData;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[WithoutTimestamps]
/**
 * @method static Builder purchasable()
 */
class Rank extends Model
{
    protected $fillable = [
        'name',
        'priority',
        'color',
        'display_name',
        'colored_name',
        'purchasable',
        'price'
    ];

    protected function casts(): array
    {
        return [
            'purchasable' => 'boolean',
            'priority' => 'integer',
            'price' => 'float'
        ];
    }

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    public function easyDonateData(): HasOne
    {
        return $this->hasOne(EasyDonateData::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopePurchasable(Builder $query): Builder
    {
        return $query->where('purchasable', true);
    }

    public function getEnum(): RankEnum
    {
        return RankEnum::from($this->id);
    }
}
