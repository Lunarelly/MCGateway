<?php

namespace App\Services\Payments\Providers;

use App\Models\Payment\Order;
use App\Services\Dto\Payments\Internal\MakeOrderDto;
use App\Services\Dto\Payments\Internal\PaymentProviderInfoDto;

interface PaymentProviderInterface
{
    public function createPayment(MakeOrderDto $dto): PaymentProviderInfoDto;

    public function verifyPayment(array $data): Order;
}
