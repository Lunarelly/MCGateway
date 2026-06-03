<?php

namespace App\Services\Auth\OAuth;

use App\Models\Player\Player;

interface OAuthServiceInterface
{
    public function getFrontendReturnUrl(): string;

    public function getMobileReturnUrl(): string;

    public function getTemporaryToken(Player $player): string;

    public function exchangeTemporaryToken(string $temporaryTokenString): string;
}
