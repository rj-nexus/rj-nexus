<?php

use App\Providers\AppServiceProvider;
use App\Providers\SecurityServiceProvider;
use Spatie\ResponseCache\ResponseCacheServiceProvider;

return [
    AppServiceProvider::class,
    SecurityServiceProvider::class,
    ResponseCacheServiceProvider::class,
];