<?php

use Illuminate\Support\Facades\Route;
use LeBistro\Controllers\Admin\LeBistroMenuController;
use LeBistro\Controllers\Admin\LeBistroGuestsController;

Route::middleware(['web', 'auth', 'admin'])
    ->prefix('admin/le-bistro')
    ->name('admin.le-bistro.')
    ->group(function () {

        // ==========================================
        // DASHBOARD
        // ==========================================
        Route::get('/', [LeBistroMenuController::class, 'menu'])->name('menu');

        // ==========================================
        // MENU ITEMS
        // ==========================================
        Route::get('/items/create', [LeBistroMenuController::class, 'createItem'])->name('menu.create');
        Route::post('/items', [LeBistroMenuController::class, 'storeItem'])->name('menu.store');
        Route::get('/items/{item}/edit', [LeBistroMenuController::class, 'editItem'])->name('menu.edit');
        Route::put('/items/{item}', [LeBistroMenuController::class, 'updateItem'])->name('menu.update');
        Route::delete('/items/{item}', [LeBistroMenuController::class, 'destroyItem'])->name('menu.destroy');

        // ==========================================
        // CATEGORIES
        // ==========================================
        Route::get('/categories/create', [LeBistroMenuController::class, 'createCategory'])->name('categories.create');
        Route::post('/categories', [LeBistroMenuController::class, 'storeCategory'])->name('categories.store');
        Route::get('/categories/{category}/edit', [LeBistroMenuController::class, 'editCategory'])->name('categories.edit');
        Route::put('/categories/{category}', [LeBistroMenuController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [LeBistroMenuController::class, 'destroyCategory'])->name('categories.destroy');

        // ==========================================
        // TAGS (inline modal)
        // ==========================================
        Route::get('/tags', [LeBistroMenuController::class, 'indexTags'])->name('tags.index');
        Route::post('/tags', [LeBistroMenuController::class, 'storeTag'])->name('tags.store');
        Route::put('/tags/{tag}', [LeBistroMenuController::class, 'updateTag'])->name('tags.update');
        Route::delete('/tags/{tag}', [LeBistroMenuController::class, 'destroyTag'])->name('tags.destroy');

        // ==========================================
        // GUESTS (two-column admin)
        // ==========================================
        Route::get('/guests', [LeBistroGuestsController::class, 'index'])->name('guests.index');
        Route::post('/guests', [LeBistroGuestsController::class, 'store'])->name('guests.store');
        Route::put('/guests/{guest}', [LeBistroGuestsController::class, 'update'])->name('guests.update');
        Route::delete('/guests/{guest}', [LeBistroGuestsController::class, 'destroy'])->name('guests.destroy');
    });