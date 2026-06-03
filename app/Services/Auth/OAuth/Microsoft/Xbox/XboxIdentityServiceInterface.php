<?php

namespace App\Services\Auth\OAuth\Microsoft\Xbox;

use App\Services\Dto\Microsoft\XboxIdentityDto;

interface XboxIdentityServiceInterface
{
    public function getXboxIdentity(string $code): XboxIdentityDto;
}
