<?php

namespace App\Services\Auth\OAuth;

use App\Models\Auth\TemporaryToken;
use App\Models\Player\Player;
use App\Models\User;
use App\Services\Auth\OAuth\Exceptions\OAuthException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OAuthService implements OAuthServiceInterface
{
    private string $frontendReturnUrl;
    private string $mobileReturnUrl;

    public function __construct()
    {
        $this->frontendReturnUrl = config('app.frontend.url') . config('app.frontend.oauth_return_route');
        $this->mobileReturnUrl = config('app.mobile.url') . config('app.mobile.oauth_return_route');
    }

    public function getFrontendReturnUrl(): string
    {
        return $this->frontendReturnUrl;
    }

    public function getMobileReturnUrl(): string
    {
        return $this->mobileReturnUrl;
    }

    public function getTemporaryToken(Player $player): string
    {
        $user = User::where('player_id', $player->id)->first();
        if ($user === null) {
            $user = User::updateOrCreate(
                [
                    'player_id' => $player->id
                ],
                [
                    'name' => $player->nickname,
                    'password' => Hash::make(Str::random(32))
                ]
            );
        }

        $temporaryTokenString = $this->generateTemporaryToken();
        TemporaryToken::create([
            'user_id' => $user->id,
            'temporary_token' => $temporaryTokenString,
            'expires_at' => now()->addMinutes(10)
        ]);

        return $temporaryTokenString;
    }

    /** @throws OAuthException */
    public function exchangeTemporaryToken(string $temporaryTokenString): string
    {
        $temporaryToken = TemporaryToken::where('temporary_token', $temporaryTokenString)->first();
        if ($temporaryToken === null) {
            throw new OAuthException('Temporary token not found');
        }

        if ($temporaryToken->expires_at->isPast()) {
            $temporaryToken->delete();
            throw new OAuthException('Temporary token has expired');
        }

        $accessToken = $temporaryToken->user->createToken('frontend')->plainTextToken;
        $temporaryToken->delete();

        return $accessToken;
    }

    protected function generateTemporaryToken(): string
    {
        $token = Str::random(32);
        if (TemporaryToken::where('temporary_token', $token)->exists()) {
            return $this->generateTemporaryToken();
        }
        return $token;
    }
}
