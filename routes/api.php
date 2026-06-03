<?php

use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Auth\OAuth\OAuthController;
use App\Http\Controllers\DoNotTouch\DoNotTouchController;
use App\Http\Controllers\Payments\PaymentController;
use App\Http\Controllers\Payments\PaymentWebhookController;
use App\Http\Controllers\Player\PlayerController;
use App\Http\Controllers\Practice\Mode\ModeController;
use App\Http\Controllers\Practice\Statistics\LeaderboardController;
use App\Http\Controllers\Practice\Statistics\StatisticsController;
use App\Http\Controllers\Store\StoreController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('payment')->group(function (): void {
    Route::controller(PaymentController::class)->group(function (): void {
        Route::get('/providers', 'allProviders')->name('payments.all-providers');
        Route::post('/make-order', 'makeOrder')->name('payments.make-order');
    });

    Route::controller(PaymentWebhookController::class)->prefix('webhook')->group(function (): void {
        Route::post('/{provider}', 'process')->name('payments.webhook');
    });
});

Route::controller(StoreController::class)->prefix('store')->group(function (): void {
    Route::get('/verify-player/{nickname}', 'verifyPlayerNickname')->name('store.verify-player');
    Route::get('/ranks', 'allRanks')->name('store.all-ranks');
    Route::get('/ranks/{nickname}', 'allRanksForPlayer')->name('store.all-ranks-for-player');
    Route::get('/items', 'allStoreItems')->name('store.all-items');
    Route::get('/items/{nickname}', 'allStoreItemsForPlayer')->name('store.all-items-for-player');
});

Route::controller(PlayerController::class)->prefix('player')->group(function (): void {
    Route::get('/{player}', 'show')->name('player.show');
    Route::get('/search/{nickname}', 'search')->name('player.search');
});

Route::prefix('practice')->group(function (): void {
    Route::controller(ModeController::class)->prefix('mode')->group(function (): void {
        Route::get('/', 'all')->name('mode.all');
        Route::get('/ranked', 'allRanked')->name('mode.all-ranked');
    });

    Route::prefix('statistics')->group(function (): void {
        Route::controller(LeaderboardController::class)->prefix('leaderboard')->group(function (): void {
            Route::get('/elo/{mode}', 'elo')->name('statistics.leaderboard.elo');
        });

        Route::controller(StatisticsController::class)->group(function (): void {
            Route::get('/elo/{player}', 'elo')->name('statistics.elo');
        });
    });
});

Route::prefix('auth')->group(function (): void {
    Route::controller(OAuthController::class)->prefix('oauth')->group(function (): void {
        Route::post('/exchange', 'exchange')->name('auth.oauth.exchange');
    });
});

Route::middleware('auth:sanctum')->group(function (): void {
    Route::controller(UserController::class)->prefix('user')->group(function (): void {
        Route::get('/', 'index')->name('user.index');
        Route::post('/logout', 'logout')->name('user.logout');
        Route::post('/logout-all', 'logoutAll')->name('user.logout-all');
    });

    Route::controller(AccountController::class)->prefix('account')->group(function (): void {
        Route::get('/player', 'player')->name('account.player');
        Route::get('/rank', 'rank')->name('account.rank');
        Route::get('/elo', 'elo')->name('account.elo');
        Route::get('/statistics', 'statistics')->name('account.statistics');
        Route::get('/matches', 'matches')->name('account.matches');
        Route::get('/head', 'head')->name('account.head');
    });
});

Route::controller(DoNotTouchController::class)->prefix('dnt')->group(function (): void {
    Route::any('/eclipse', 'eclipse')->name('dnt.eclipse');
});
