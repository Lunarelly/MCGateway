<?php

namespace App\Services\Dto\Microsoft;

readonly class XboxIdentityDto
{
    public function __construct(
        private(set) string $xuid,
        private(set) string $xstsToken,
        private(set) string $userHash
    ) {}
}
