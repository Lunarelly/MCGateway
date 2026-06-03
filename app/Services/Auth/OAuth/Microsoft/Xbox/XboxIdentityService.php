<?php

namespace App\Services\Auth\OAuth\Microsoft\Xbox;

use App\Services\Auth\OAuth\Exceptions\OAuthException;
use App\Services\Dto\Microsoft\XboxIdentityDto;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class XboxIdentityService implements XboxIdentityServiceInterface
{
    private string $microsoftClientId;
    private string $microsoftClientSecret;
    private string $microsoftRedirectUri;

    public function __construct()
    {
        $this->microsoftClientId = config('services.microsoft.client_id');
        $this->microsoftClientSecret = config('services.microsoft.client_secret');
        $this->microsoftRedirectUri = config('services.microsoft.redirect');
    }

    /**
     * @throws OAuthException
     * @throws ConnectionException
     */
    protected function makeMicrosoftTokenRequest(string $url, array $params = []): Response
    {
        $response = Http::asForm()->acceptJson()->post($url, $params);
        if ($response->failed()) {
            throw new OAuthException("Microsoft API error [$url]: HTTP {$response->status()} - " . $response->body());
        }

        return $response;
    }

    /**
     * @throws OAuthException
     * @throws ConnectionException
     */
    protected function makeXboxRequest(string $url, array $params = []): Response
    {
        $response = Http::acceptJson()
            ->withHeaders([
                'Content-Type' => 'application/json',
                'x-xbl-contract-version' => '1'
            ])
            ->post($url, $params);

        if ($response->failed()) {
            throw new OAuthException("Xbox API error [$url]: HTTP {$response->status()} - " . $response->body());
        }

        return $response;
    }

    /**
     * @throws OAuthException
     * @throws ConnectionException
     */
    public function getXboxIdentity(string $code): XboxIdentityDto
    {
        $accessTokenResponse = $this->makeMicrosoftTokenRequest('https://login.microsoftonline.com/consumers/oauth2/v2.0/token', [
            'client_id' => $this->microsoftClientId,
            'client_secret' => $this->microsoftClientSecret,
            'redirect_uri' => $this->microsoftRedirectUri,
            'grant_type' => 'authorization_code',
            'code' => $code,
            'scope' => 'XboxLive.signin XboxLive.offline_access',
        ]);

        $accessToken = $accessTokenResponse->json('access_token');
        if (!$accessToken) {
            throw new OAuthException('Failed to get Microsoft access token');
        }

        $xblResponse = $this->makeXboxRequest('https://user.auth.xboxlive.com/user/authenticate', [
            'RelyingParty' => 'http://auth.xboxlive.com',
            'TokenType' => 'JWT',
            'Properties' => [
                'AuthMethod' => 'RPS',
                'SiteName' => 'user.auth.xboxlive.com',
                'RpsTicket' => 'd=' . $accessToken
            ]
        ]);

        $xblToken = $xblResponse->json('Token');
        $userHash = $xblResponse->json('DisplayClaims.xui.0.uhs');
        if (!$xblToken || !$userHash) {
            throw new OAuthException('Xbox User Token or User Hash not found in response');
        }

        $xstsResponse = $this->makeXboxRequest('https://xsts.auth.xboxlive.com/xsts/authorize', [
            'RelyingParty' => 'http://xboxlive.com',
            'TokenType' => 'JWT',
            'Properties' => [
                'SandboxId' => 'RETAIL',
                'UserTokens' => [$xblToken]
            ]
        ]);

        $xuid = $xstsResponse->json('DisplayClaims.xui.0.xid');
        $xstsToken = $xstsResponse->json('Token');

        if (!$xuid || !$xstsToken) {
            throw new OAuthException('XUID or XSTS token not found');
        }

        return new XboxIdentityDto(
            $xuid,
            $xstsToken,
            $userHash
        );
    }
}
