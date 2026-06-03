<?php

namespace App\Services\Payments;

use App\Enums\Store\Payment\PaymentProviderEnum;
use App\Enums\Store\StoreItemEnum;
use App\Models\Payment\Order;
use App\Models\Payment\PaymentProvider;
use App\Models\Player\Rank;
use App\Models\Store\StoreItem;
use App\Services\Dto\Payments\Internal\MakeOrderDto;
use App\Services\Dto\Payments\Internal\PaymentProviderInfoDto;
use App\Services\Dto\Payments\PaymentInfoDto;
use App\Services\Payments\Exceptions\PaymentException;
use App\Services\Payments\Providers\EasyDonateProvider;

class PaymentGateway implements PaymentGatewayInterface
{
    private EasyDonateProvider $easyDonate;

    public function __construct()
    {
        $this->easyDonate = new EasyDonateProvider();
    }

    /** @throws PaymentException */
    public function makeOrder(MakeOrderDto $dto): PaymentInfoDto
    {
        if (!$dto->provider->active) {
            throw new PaymentException('Payment provider is not active');
        }

        if ($dto->item instanceof Rank && $dto->item->priority <= $dto->player->getRank()->priority) {
            throw new PaymentException('Player already has a better rank');
        } elseif ($dto->item instanceof StoreItem) {
            if ($dto->item->getEnum() === StoreItemEnum::Unban && $dto->player->activeBan() === null) {
                throw new PaymentException('Player is not banned');
            }

            if ($dto->item->getEnum() === StoreItemEnum::Unmute && $dto->player->activeMute() === null) {
                throw new PaymentException('Player is not muted');
            }
        }

        $providerResponse = $this->createOrder($dto);

        $order = new Order();
        $order->player_id = $dto->player->id;
        $order->amount = $dto->amount;
        $order->total = $providerResponse->total;
        $order->provider_order_id = $providerResponse->providerOrderId;
        $order->payment_provider_id = $dto->provider->id;
        $order->expires_at = now()->addHour();

        if ($dto->item instanceof Rank) {
            $order->rank_id = $dto->item->id;
        } elseif ($dto->item instanceof StoreItem) {
            $order->store_item_id = $dto->item->id;
        } else {
            throw new PaymentException('Invalid order item type');
        }

        $order->save();
        return new PaymentInfoDto($order->id, $providerResponse->redirectUrl);
    }

    /** @throws PaymentException */
    public function processOrderCallback(PaymentProvider $provider, array $data): void
    {
        if (!$provider->active) {
            throw new PaymentException('Payment provider is not active');
        }

        $order = $this->verifyOrderPayment($provider->getEnum(), $data);
        if ($order->paid) {
            throw new PaymentException('Order is already paid');
        }

        if ($order->expires_at < now()) {
            throw new PaymentException('Order has expired');
        }

        $this->finalizeOrder($order);
    }

    /** @throws PaymentException */
    protected function createOrder(MakeOrderDto $dto): PaymentProviderInfoDto
    {
        return match ($dto->provider->getEnum()) {
            PaymentProviderEnum::EasyDonate => $this->easyDonate->createPayment($dto)
        };
    }

    /** @throws PaymentException */
    protected function verifyOrderPayment(PaymentProviderEnum $type, array $data): Order
    {
        return match ($type) {
            PaymentProviderEnum::EasyDonate => $this->easyDonate->verifyPayment($data)
        };
    }

    /** @throws PaymentException */
    protected function finalizeOrder(Order $order): void
    {
        $player = $order->player;
        $rank = $order->rank;
        $storeItem = $order->storeItem;

        if ($rank !== null) {
            if ($rank->priority <= $player->getRank()->priority) {
                throw new PaymentException('Player already has a better rank');
            }

            $player->rank_id = $rank->id;
            $player->save();
        } elseif ($storeItem !== null) {
            switch ($storeItem->getEnum()) {
                case StoreItemEnum::Unban:
                    $ban = $player->activeBan();
                    if ($ban === null) {
                        throw new PaymentException('Player is not banned');
                    }

                    $ban->active = false;
                    $ban->save();
                    break;
                case StoreItemEnum::Unmute:
                    $mute = $player->activeMute();
                    if ($mute === null) {
                        throw new PaymentException('Player is not muted');
                    }

                    $mute->active = false;
                    $mute->save();
                    break;
            }
        } else {
            throw new PaymentException('Invalid order item');
        }

        $order->paid = true;
        $order->save();
    }
}
