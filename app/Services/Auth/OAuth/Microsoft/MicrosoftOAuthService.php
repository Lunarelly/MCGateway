<?php

namespace App\Services\Auth\OAuth\Microsoft;

use App\Models\Player\Player;
use App\Services\Auth\OAuth\Exceptions\OAuthException;
use App\Services\Auth\OAuth\Microsoft\Xbox\XboxIdentityServiceInterface;

class MicrosoftOAuthService implements MicrosoftOAuthServiceInterface
{
    public function __construct(protected readonly XboxIdentityServiceInterface $xboxIdentityService)
    {
    }

    /** @throws OAuthException */
    public function getPlayerByCode(string $code): Player
    {
        $xboxIdentity = $this->xboxIdentityService->getXboxIdentity($code);
        $player = Player::where('xuid', $xboxIdentity->xuid)->first();

        if ($player === null) {
            throw new OAuthException('Player is not registered');
        }

        return $player;
    }
}
