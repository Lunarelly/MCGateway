<?php

namespace App\Http\Controllers\Auth\OAuth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\OAuth\ExchangeTokenRequest;
use App\Services\Auth\OAuth\OAuthServiceInterface;
use Illuminate\Http\JsonResponse;

class OAuthController extends Controller
{
    public function __construct(private readonly OAuthServiceInterface $oauthService)
    {
    }

    public function exchange(ExchangeTokenRequest $request): JsonResponse
    {
        $token = $this->oauthService->exchangeTemporaryToken($request->getTemporaryToken());
        return $this->success([
            'token' => $token
        ]);
    }
}
