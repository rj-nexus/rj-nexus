<?php

use Illuminate\Support\Facades\Route;
use LeBistro\Controllers\Admin\LeBistroMenuController;

Route::group(['prefix' => '{locale?}', 'where' => ['locale' => '[a-z]{2}']], function () {
    Route::get('/menu', [LeBistroMenuController::class, 'publicMenu'])->name('le-bistro.menu.public');
    Route::get('/menu/{item}', [LeBistroMenuController::class, 'publicMenuDetail'])->name('le-bistro.menu.detail');
});