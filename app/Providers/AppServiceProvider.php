<?php

namespace App\Providers;

use App\Services\Auth\OAuth\Microsoft\MicrosoftOAuthService;
use App\Services\Auth\OAuth\Microsoft\MicrosoftOAuthServiceInterface;
use App\Services\Auth\OAuth\Microsoft\Xbox\XboxIdentityService;
use App\Services\Auth\OAuth\Microsoft\Xbox\XboxIdentityServiceInterface;
use App\Services\Auth\OAuth\OAuthService;
use App\Services\Auth\OAuth\OAuthServiceInterface;
use App\Services\Payments\PaymentGateway;
use App\Services\Payments\PaymentGatewayInterface;
use App\Services\Practice\Statistics\StatisticsService;
use App\Services\Practice\Statistics\StatisticsServiceInterface;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Microsoft\Provider as MicrosoftProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PaymentGatewayInterface::class, PaymentGateway::class);
        $this->app->singleton(StatisticsServiceInterface::class, StatisticsService::class);
        $this->app->singleton(OAuthServiceInterface::class, OAuthService::class);
        $this->app->singleton(MicrosoftOAuthServiceInterface::class, MicrosoftOAuthService::class);
        $this->app->singleton(XboxIdentityServiceInterface::class, XboxIdentityService::class);
    }

    public function boot(): void
    {
        Event::listen(function (SocialiteWasCalled $event): void {
            $event->extendSocialite('microsoft', MicrosoftProvider::class);
        });

        RateLimiter::for('api', function (Request $request): array {
            $key = (string)$request->ip();
            return [
                Limit::perSecond(5)->by($key),
                Limit::perMinute(60)->by($key)
            ];
        });

        RateLimiter::for('web', function (Request $request): array {
            $key = (string)$request->ip();
            return [
                Limit::perSecond(3)->by($key),
                Limit::perMinute(20)->by($key)
            ];
        });
    }
}
