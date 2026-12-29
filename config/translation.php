<?php

return [
    'driver' => 'file',

    'source_locale' => null,

    'route_group_config' => [
        'middleware' => ['web', 'auth'],
    ],

    'authorization_gate' => 'manage-translations',

    'translation_methods' => ['trans', '__'],
    'scan_paths' => [app_path(), resource_path()],
    'scan_excluded_paths' => [storage_path(), base_path('vendor')],
    'scan_ignored_keys' => [],
    'scan_cache_path' => storage_path('framework/cache/translation-scan.json'),

    'protected_locales' => ['en'],
    'pagination' => 25,

    'ui_url' => 'languages',

    'database' => [
        'connection' => '',
        'languages_table' => 'languages',
        'translations_table' => 'translations',
    ],
];