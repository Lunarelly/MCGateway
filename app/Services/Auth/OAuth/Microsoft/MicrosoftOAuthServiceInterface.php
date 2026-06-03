<?php

namespace App\Services\Auth\OAuth\Microsoft;

use App\Models\Player\Player;

interface MicrosoftOAuthServiceInterface
{
    public function getPlayerByCode(string $code): Player;
}
