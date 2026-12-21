<?php

use Illuminate\Support\Facades\Route;
use LeBistro\Controllers\Admin\LeBistroMenuController;

Route::middleware(['web', 'auth', 'admin'])
    ->prefix('admin/le-bistro')
    ->name('admin.le-bistro.')
    ->group(function () {
        
        // Dashboard (Əsas səhifə)
        Route::get('/', [LeBistroMenuController::class, 'menu'])->name('menu');

        // Menu Items (Məhsullar)
        Route::get('/items', [LeBistroMenuController::class, 'indexItems'])->name('menu.index');
        Route::get('/items/create', [LeBistroMenuController::class, 'createItem'])->name('menu.create');
        Route::post('/items', [LeBistroMenuController::class, 'storeItem'])->name('menu.store');
        Route::get('/items/{item}/edit', [LeBistroMenuController::class, 'editItem'])->name('menu.edit');
        Route::put('/items/{item}', [LeBistroMenuController::class, 'updateItem'])->name('menu.update');
        Route::delete('/items/{item}', [LeBistroMenuController::class, 'destroyItem'])->name('menu.destroy');

        // Categories (Kateqoriyalar)
        Route::get('/categories', [LeBistroMenuController::class, 'indexCategories'])->name('categories.index');
        Route::get('/categories/create', [LeBistroMenuController::class, 'createCategory'])->name('categories.create');
        Route::post('/categories', [LeBistroMenuController::class, 'storeCategory'])->name('categories.store');
        Route::get('/categories/{category}/edit', [LeBistroMenuController::class, 'editCategory'])->name('categories.edit');
        Route::put('/categories/{category}', [LeBistroMenuController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [LeBistroMenuController::class, 'destroyCategory'])->name('categories.destroy');

        // Tags (Etiketlər)
        Route::get('/tags', [LeBistroMenuController::class, 'indexTags'])->name('tags.index');
        Route::get('/tags/create', [LeBistroMenuController::class, 'createTag'])->name('tags.create');
        Route::post('/tags', [LeBistroMenuController::class, 'storeTag'])->name('tags.store');
        Route::get('/tags/{tag}/edit', [LeBistroMenuController::class, 'editTag'])->name('tags.edit');
        Route::put('/tags/{tag}', [LeBistroMenuController::class, 'updateTag'])->name('tags.update');
        Route::delete('/tags/{tag}', [LeBistroMenuController::class, 'destroyTag'])->name('tags.destroy');
    });