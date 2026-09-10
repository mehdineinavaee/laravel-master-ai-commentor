<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;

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
    Route::post('/switch-role', [AuthController::class, 'switchRole'])->middleware('auth:api');

    // Users
    Route::post('/users/list', [UserController::class, 'listUsers'])->middleware(['auth:api', 'permission:users.read']);
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::post('/profile/image', [UserController::class, 'updateProfileImage'])->middleware('auth:api');
    Route::post('/users/update', [UserController::class, 'update'])->middleware('auth:api');
    Route::put('/users/{user}/roles', [UserController::class, 'updateUserRoles'])->middleware(['auth:api', 'permission:users.update']);
    Route::patch('/users/{user}/suspend', [UserController::class, 'suspend'])->middleware(['auth:api', 'permission:users.update']);
    Route::patch('/users/{user}/block', [UserController::class, 'block'])->middleware(['auth:api', 'permission:users.update']);
    Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->middleware(['auth:api', 'permission:users.update']);

    // Settings
    Route::get('/settings', [SettingController::class, 'index']);

    // Frequently Asked Questions
    Route::get('/faqs', [FaqController::class, 'index']);
    Route::post('/faqs', [FaqController::class, 'store']);
    Route::put('/faqs/{faq}', [FaqController::class, 'update']);
    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy']);

    // Privacies
    Route::get('/privacies', [PrivacyController::class, 'index']);

    // Provinces
    Route::get('/provinces', [ProvinceController::class, 'index'])->middleware(['auth:api']);
    Route::get('/provinces/{province}/cities', [ProvinceController::class, 'cityList']);

    // Notifications
    Route::post('/notifications/list', [NotificationController::class, 'listNotifications'])->middleware('auth:api');
    Route::put('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->middleware('auth:api');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->middleware('auth:api');
    Route::put('/notifications/{id}/mark-read', [NotificationController::class, 'markRead'])->middleware('auth:api');
});
