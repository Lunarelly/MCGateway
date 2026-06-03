<?php

use App\Http\Controllers\Auth\OAuth\Microsoft\MicrosoftOAuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::prefix('oauth')->group(function (): void {
        Route::controller(MicrosoftOAuthController::class)->prefix('microsoft')->group(function (): void {
            Route::get('/redirect', 'redirect')->name('web.auth.oauth.microsoft.redirect');
            Route::get('/callback', 'callback')->name('web.auth.oauth.microsoft.callback');
        });
    });
});
