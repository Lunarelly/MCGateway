<?php

namespace App\Models\Payment\Provider;

use App\Models\Player\Rank;
use App\Models\Store\StoreItem;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[WithoutTimestamps]
class EasyDonateData extends Model
{
    protected $fillable = [
        'product_id',
        'rank_id',
        'store_item_id'
    ];

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    public function storeItem(): BelongsTo
    {
        return $this->belongsTo(StoreItem::class);
    }
}
