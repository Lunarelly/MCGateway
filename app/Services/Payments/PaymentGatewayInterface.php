<?php

namespace App\Services\Payments;

use App\Models\Payment\PaymentProvider;
use App\Services\Dto\Payments\Internal\MakeOrderDto;
use App\Services\Dto\Payments\PaymentInfoDto;

interface PaymentGatewayInterface
{
    public function makeOrder(MakeOrderDto $dto): PaymentInfoDto;

    public function processOrderCallback(PaymentProvider $provider, array $data): void;
}
