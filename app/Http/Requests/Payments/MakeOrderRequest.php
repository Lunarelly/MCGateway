<?php

namespace App\Http\Requests\Payments;

use App\Http\Requests\Request;
use App\Models\Payment\PaymentProvider;
use App\Models\Player\Player;
use App\Models\Player\Rank;
use App\Models\Store\StoreItem;
use Illuminate\Validation\Rule;

class MakeOrderRequest extends Request
{
    protected const string NICKNAME = 'nickname';
    protected const string RANK_ID = 'rank_id';
    protected const string STORE_ITEM_ID = 'store_item_id';
    protected const string PAYMENT_PROVIDER_ID = 'payment_provider_id';
    protected const string AMOUNT = 'amount';
    protected const string EMAIL = 'email';

    public function rules(): array
    {
        return [
            self::NICKNAME => [
                'required',
                'string',
                Rule::exists('players', 'nickname')
            ],
            self::RANK_ID => [
                'sometimes',
                'integer',
                Rule::exists('ranks', 'id')
            ],
            self::STORE_ITEM_ID => [
                'sometimes',
                'integer',
                Rule::exists('store_items', 'id')
            ],
            self::PAYMENT_PROVIDER_ID => [
                'required',
                'integer',
                Rule::exists('payment_providers', 'id')
            ],
            self::AMOUNT => [
                'nullable',
                'integer'
            ],
            self::EMAIL => [
                'required',
                'email'
            ]
        ];
    }

    public function getPlayer(): Player
    {
        return Player::where('nickname', strtolower($this->input(self::NICKNAME)))->firstOrFail();
    }

    public function getRank(): ?Rank
    {
        return Rank::find($this->input(self::RANK_ID));
    }

    public function getStoreItem(): ?StoreItem
    {
        return StoreItem::find($this->input(self::STORE_ITEM_ID));
    }

    public function getPaymentProvider(): PaymentProvider
    {
        return PaymentProvider::findOrFail($this->input(self::PAYMENT_PROVIDER_ID));
    }

    public function getAmount(): int
    {
        return $this->input(self::AMOUNT, 1);
    }

    public function getEmail(): string
    {
        return $this->input(self::EMAIL);
    }
}
