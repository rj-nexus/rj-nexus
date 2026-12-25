<?php

use Illuminate\Support\Facades\Route;
use RjPlugins\FormBuilder\Controllers\Frontend\FormSubmitController;

Route::middleware(['web'])->group(function () {
    Route::post('/form/{slug}', [FormSubmitController::class, 'submit'])
        ->middleware('throttle:10,1')
        ->name('plugin.form.submit');
});