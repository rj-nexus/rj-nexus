<?php

use App\Http\Controllers\Admin\AiChatController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::prefix('ai-chat')->name('ai-chat.')->middleware('throttle:30,1')->group(function () {
        Route::post('/save-draft', [AiChatController::class, 'saveDraft'])->name('save-draft');
        Route::post('/generate-seo', [AiChatController::class, 'generateSeo'])->name('generate-seo');
    });
});