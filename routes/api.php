<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Instagram\InstagramAccountController;
use App\Http\Controllers\Instagram\ConversationController;
use App\Http\Controllers\Instagram\MessageController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Api\InstagramWebhookController;

Route::group(['prefix'  =>  'v1'], function () {
    // Auth
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:api');
    Route::post('/access-token/refresh', [AuthController::class, 'refreshAccessToken']);
    Route::post('/account/active', [AuthController::class, 'activeAccount']);
    Route::post('/new/active/code', [AuthController::class, 'generateActivationCode']);
    Route::post('/new/temporary/code', [AuthController::class, 'generateTemporaryCode']);
    Route::post('/password/recovery/request', [AuthController::class, 'recoveryPasswordRequest']);
    Route::post('/password/recovery', [AuthController::class, 'recoveryPassword']);
    Route::post('/password/reset', [AuthController::class, 'resetPassword'])->middleware('auth:api');

    // Users
    Route::post('/profile/image', [UserController::class, 'updateProfileImage'])->middleware('auth:api');
    Route::post('/users/update', [UserController::class, 'update'])->middleware('auth:api');

    // Settings
    Route::get('/settings', [SettingController::class, 'index']);

    // Frequently Asked Questions
    Route::get('/faqs', [FaqController::class, 'index']);

    // Privacies
    Route::get('/privacies', [PrivacyController::class, 'index']);

    // Provinces
    Route::get('/provinces', [ProvinceController::class, 'index'])->middleware(['auth:api']);
    Route::get('/provinces/{province}/cities', [ProvinceController::class, 'cityList']);

    // Instagram
    Route::prefix('instagram')
        ->middleware('auth:api')
        ->group(function () {

            Route::get(
                '/accounts',
                [InstagramAccountController::class, 'index']
            );

            Route::get(
                '/accounts/connect',
                [InstagramAccountController::class, 'connect']
            );

            Route::get(
                '/accounts/callback',
                [InstagramAccountController::class, 'callback']
            );

            Route::get(
                '/accounts/{account}',
                [InstagramAccountController::class, 'show']
            );

            Route::post(
                '/accounts/{account}/disconnect',
                [InstagramAccountController::class, 'disconnect']
            );
        });

    Route::prefix('instagram')
        ->middleware('auth:api')
        ->group(function () {

            // ...

            Route::get(
                '/conversations',
                [ConversationController::class, 'index']
            );

            Route::get(
                '/conversations/{conversation}',
                [ConversationController::class, 'show']
            );

            Route::get(
                '/conversations/{conversation}/messages',
                [MessageController::class, 'index']
            );

            Route::post(
                '/conversations/{conversation}/messages',
                [MessageController::class, 'store']
            );
        });

    Route::get('/subscription', [SubscriptionController::class, 'show'])
        ->middleware('auth:api');

    Route::prefix('webhooks')->group(function () {
        Route::post('/instagram', [InstagramWebhookController::class, 'store']);
    });
});
