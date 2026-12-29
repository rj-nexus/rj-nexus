<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\SeoController;

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])
    ->middleware('throttle:100,1')
    ->name('sitemap');

Route::get('/sitemap-{locale}.xml', [SeoController::class, 'sitemapLocale'])
    ->where('locale', '[a-z]{2}(_[A-Z]{2})?')
    ->middleware('throttle:100,1')
    ->name('sitemap.locale');

Route::get('/robots.txt', [SeoController::class, 'robots'])
    ->middleware('throttle:100,1')
    ->name('robots');