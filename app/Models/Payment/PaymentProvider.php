<?php

namespace App\Models\Payment;

use App\Enums\Store\Payment\PaymentProviderEnum;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[WithoutTimestamps]
/**
 * @method static Builder active()
 */
class PaymentProvider extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'active'
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getEnum(): PaymentProviderEnum
    {
        return PaymentProviderEnum::from($this->id);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }
}
