<?php

namespace App\Models\Payment;

use App\Models\Player\Player;
use App\Models\Player\Rank;
use App\Models\Store\StoreItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'player_id',
        'amount',
        'total',
        'provider_order_id',
        'paid',
        'expires_at',
        'rank_id',
        'store_item_id',
        'payment_provider_id'
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'provider_order_id' => 'integer',
            'paid' => 'boolean',
            'expires_at' => 'datetime'
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    public function storeItem(): BelongsTo
    {
        return $this->belongsTo(StoreItem::class);
    }

    public function paymentProvider(): BelongsTo
    {
        return $this->belongsTo(PaymentProvider::class);
    }
}
