<?php

namespace App\Services\Dto\Payments\Internal;

use App\Http\Requests\Payments\MakeOrderRequest;
use App\Models\Payment\PaymentProvider;
use App\Models\Player\Player;
use App\Models\Player\Rank;
use App\Models\Store\StoreItem;
use App\Services\Payments\Exceptions\PaymentException;

readonly class MakeOrderDto
{
    private(set) float $total;

    /** @throws PaymentException */
    public function __construct(
        private(set) Player $player,
        private(set) Rank|StoreItem $item,
        private(set) PaymentProvider $provider,
        private(set) int $amount = 1,
        private(set) ?string $email = null
    ) {
        if ($item instanceof Rank) {
            if (!$item->purchasable) {
                throw new PaymentException('Rank is not available for purchase');
            }

            if ($this->amount > 1) {
                throw new PaymentException('Rank can only be sold by one');
            }
        }

        if ($this->amount < 1) {
            throw new PaymentException('Amount should be greater than 1');
        }

        $this->total = $item->price * $this->amount;
    }

    /** @throws PaymentException */
    public static function fromRequest(MakeOrderRequest $request): self
    {
        if (($rank = $request->getRank()) !== null) {
            $item = $rank;
        } elseif (($storeItem = $request->getStoreItem()) !== null) {
            $item = $storeItem;
        } else {
            throw new PaymentException('No item provided');
        }

        return new self(
            $request->getPlayer(),
            $item,
            $request->getPaymentProvider(),
            $request->getAmount(),
            $request->getEmail()
        );
    }
}
