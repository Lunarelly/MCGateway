<?php

namespace App\Http\Controllers\Auth\OAuth\Microsoft;

use App\Enums\Auth\PlatformEnum;
use App\Http\Controllers\Controller;
use App\Services\Auth\OAuth\Exceptions\OAuthException;
use App\Services\Auth\OAuth\Microsoft\MicrosoftOAuthServiceInterface;
use App\Services\Auth\OAuth\OAuthServiceInterface;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class MicrosoftOAuthController extends Controller
{
    public function __construct(
        private readonly OAuthServiceInterface $oauthService,
        private readonly MicrosoftOAuthServiceInterface $microsoftService
    ) {}

    public function redirect(Request $request): RedirectResponse
    {
        $platform = $request->input('platform', PlatformEnum::Web->value);

        $state = base64_encode(json_encode([
            'platform' => $platform
        ]));

        return Socialite::driver('microsoft')
            ->stateless()
            ->scopes(['XboxLive.signin', 'XboxLive.offline_access'])
            ->with(['state' => $state])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $returnUrl = $this->oauthService->getFrontendReturnUrl();
        try {
            $code = $request->input('code');
            if (!$code) {
                throw new OAuthException('No code provided');
            }

            $statePayload = json_decode(base64_decode((string)$request->input('state')), true);
            $platform = $statePayload['platform'] ?? PlatformEnum::Web->value;
            if ($platform === PlatformEnum::Mobile->value) {
                $returnUrl = $this->oauthService->getMobileReturnUrl();
            }

            $player = $this->microsoftService->getPlayerByCode($code);
            $temporaryToken = $this->oauthService->getTemporaryToken($player);
            return redirect()->away(
                $returnUrl . '?temporary_token=' . urlencode($temporaryToken)
            );
        } catch (Exception $e) {
            Log::error('Microsoft OAuth callback failed', [
                $e->getMessage(),
                $e->getTraceAsString()
            ]);
            return redirect()->away(
                $returnUrl . '?error=' . urlencode('Authentication failed')
            );
        }
    }
}
