<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\SettingController;

Route::group(['prefix'  =>  'v1'], function () {
    // Settings
    Route::get('/settings', [SettingController::class, 'index']);

    // Frequently Asked Questions
    Route::get('/faqs', [FaqController::class, 'index']);
    Route::post('/faqs', [FaqController::class, 'store']);
    Route::put('/faqs/{faq}', [FaqController::class, 'update']);
    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy']);

    // Privacies
    Route::get('/privacies', [PrivacyController::class, 'index']);
});
