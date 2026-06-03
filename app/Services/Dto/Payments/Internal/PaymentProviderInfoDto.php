<?php

namespace App\Services\Dto\Payments\Internal;

readonly class PaymentProviderInfoDto
{
    public function __construct(
        private(set) int $providerOrderId,
        private(set) string $redirectUrl,
        private(set) float $total
    ) {}
}
