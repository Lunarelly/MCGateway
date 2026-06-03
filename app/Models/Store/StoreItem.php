<?php

namespace App\Models\Store;

use App\Enums\Store\StoreItemEnum;
use App\Models\Payment\Order;
use App\Models\Payment\Provider\EasyDonateData;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[WithoutTimestamps]
class StoreItem extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'price'
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float'
        ];
    }

    public function easyDonateData(): HasOne
    {
        return $this->hasOne(EasyDonateData::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getEnum(): StoreItemEnum
    {
        return StoreItemEnum::from($this->id);
    }
}
