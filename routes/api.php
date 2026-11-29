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
use App\Http\Controllers\PlanController;
use App\Http\Controllers\AI\AIController;
use App\Http\Controllers\AI\AISettingsController;
use App\Http\Controllers\AI\AIPersonalityController;
use App\Http\Controllers\AI\AIKnowledgeController;
use App\Http\Controllers\AI\AITestController;
use App\Http\Controllers\AutomationController;
use App\Http\Controllers\AutomationRuleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Api\InstagramCommentWebhookController;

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

            Route::patch(
                '/accounts/{account}/auto-reply',
                [InstagramAccountController::class, 'updateAutoReply']
            );

            Route::delete(
                '/accounts/{account}',
                [InstagramAccountController::class, 'destroy']
            );

            Route::get(
                '/conversations',
                [ConversationController::class, 'index']
            );

            Route::get(
                '/conversations/stats',
                [ConversationController::class, 'stats']
            );

            Route::get(
                '/conversations/{conversation}',
                [ConversationController::class, 'show']
            );

            Route::post(
                '/conversations/{conversation}/read',
                [ConversationController::class, 'markAsRead']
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
        Route::post('/instagram/comment', [InstagramCommentWebhookController::class, 'store']);
    });

    Route::get('/plans', [PlanController::class, 'index'])->middleware('auth:api');

    Route::prefix('ai')->middleware('auth:api')->group(function () {
        Route::get('/', [AIController::class, 'index']);
        Route::get('/settings', [AISettingsController::class, 'show']);
        Route::put('/settings', [AISettingsController::class, 'update']);
        Route::get('/personality', [AIPersonalityController::class, 'show']);
        Route::put('/personality', [AIPersonalityController::class, 'update']);
        Route::get('/knowledge', [AIKnowledgeController::class, 'index']);
        Route::post('/knowledge', [AIKnowledgeController::class, 'store']);
        Route::delete('/knowledge/{source}', [AIKnowledgeController::class, 'destroy']);
        Route::post('/test', [AITestController::class, 'store']);
    });

    Route::prefix('automations')
        ->middleware('auth:api')
        ->group(function () {
            Route::get(
                '/',
                [AutomationController::class, 'index']
            );

            Route::post(
                '/',
                [AutomationController::class, 'store']
            );

            Route::get(
                '/{automation}',
                [AutomationController::class, 'show']
            );

            Route::put(
                '/{automation}',
                [AutomationController::class, 'update']
            );

            Route::patch(
                '/{automation}/toggle',
                [AutomationController::class, 'toggle']
            );

            Route::delete(
                '/{automation}',
                [AutomationController::class, 'destroy']
            );
        });

    // Automation Rules
    Route::prefix('automation-rules')
        ->middleware('auth:api')
        ->group(function () {
            Route::get(
                '/',
                [AutomationRuleController::class, 'index']
            );

            Route::post(
                '/',
                [AutomationRuleController::class, 'store']
            );

            Route::put(
                '/{rule}',
                [AutomationRuleController::class, 'update']
            );

            Route::patch(
                '/{rule}/toggle',
                [AutomationRuleController::class, 'toggle']
            );

            Route::delete(
                '/{rule}',
                [AutomationRuleController::class, 'destroy']
            );
        });

    // Comments
    Route::prefix('comments')
        ->middleware('auth:api')
        ->group(function () {
            Route::get(
                '/',
                [CommentController::class, 'index']
            );

            Route::get(
                '/stats',
                [CommentController::class, 'stats']
            );

            Route::post(
                '/{comment}/reply',
                [CommentController::class, 'reply']
            );

            Route::post(
                '/{comment}/ai-reply',
                [CommentController::class, 'aiReply']
            );

            Route::patch(
                '/{comment}/status',
                [CommentController::class, 'updateStatus']
            );

            Route::delete(
                '/{comment}',
                [CommentController::class, 'destroy']
            );
        });
});
