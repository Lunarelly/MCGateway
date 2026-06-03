<?php

namespace App\Services\Dto\Payments;

use App\Services\Dto\JsonDtoInterface;

readonly class PaymentInfoDto implements JsonDtoInterface
{
    public function __construct(
        private(set) int $orderId,
        private(set) string $redirectUrl
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'order_id' => $this->orderId,
            'redirect_url' => $this->redirectUrl
        ];
    }
}
