<?php

namespace LeBistro;

use Illuminate\Support\ServiceProvider;
use LeBistro\Services\LeBistroStarterContent;
use LeBistro\Widgets\LeBistroHeaderWidget;
use LeBistro\Widgets\LeBistroFooterWidget;
use LeBistro\Widgets\LeBistroHeroWidget;
use LeBistro\Widgets\LeBistroConceptWidget;
use LeBistro\Widgets\LeBistroStoryWidget;
use LeBistro\Widgets\LeBistroFilledHeroWidget;


class LeBistroServiceProvider extends ServiceProvider
{
public function register(): void
{
    $this->loadMigrationsFrom(__DIR__ . '/Migrations');

    // DEBUG: Log yaz
    if (function_exists('logger')) {
        logger()->info('=== LeBistroServiceProvider register() START ===');
    }

    // Model fayllarını birbaşa yüklə
    $models = [
        'LeBistroMenuCategory.php',
        'LeBistroMenuCategoryTranslation.php',
        'LeBistroMenuTag.php',
        'LeBistroMenuTagTranslation.php',
        'LeBistroMenuItem.php',
        'LeBistroMenuItemTranslation.php',
    ];

    foreach ($models as $model) {
        $file = __DIR__ . '/Models/' . $model;
        if (file_exists($file)) {
            require_once $file;
            if (function_exists('logger')) {
                logger()->info('✓ Loaded model: ' . $model);
            }
        } else {
            if (function_exists('logger')) {
                logger()->error('✗ Model file NOT FOUND: ' . $file);
            }
        }
    }

    // Controller fayllarını birbaşa yüklə
    $controllers = [
        'Admin/LeBistroMenuController.php',
    ];

    foreach ($controllers as $controller) {
        $file = __DIR__ . '/Controllers/' . $controller;
        if (file_exists($file)) {
            require_once $file;
            if (function_exists('logger')) {
                logger()->info('✓ Loaded controller: ' . $controller);
            }
        } else {
            if (function_exists('logger')) {
                logger()->error('✗ Controller file NOT FOUND: ' . $file);
            }
        }
    }

    if (function_exists('logger')) {
        logger()->info('=== LeBistroServiceProvider register() END ===');
    }
}

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../views', 'le-bistro');
        $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');

        $this->registerAdminMenu();
        $this->registerWidgets();
        $this->maybeRunMigrations();
        $this->maybeSetupStarterContent();
    }

    protected function registerAdminMenu(): void
    {
        if (!function_exists('rj_add_filter')) {
            return;
        }

        rj_add_filter('admin.menu', function ($existing) {
            $existing[] = [
                'id' => 'le-bistro',
                'title' => 'Le Bistro',
                'icon' => 'utensils',
                'icon_svg' => $this->iconSvg('utensils'),
                'route' => 'admin.le-bistro.menu',
                'position' => 25,
                'plugin' => 'theme',
                'group' => 'theme',
            ];
            return $existing;
        });
    }

    protected function registerWidgets(): void
    {
        if (function_exists('rj_add_filter')) {
            rj_add_filter('builder.widgets', function ($existing) {
                $widgets = [
                    new LeBistroHeaderWidget(),
                    new LeBistroFooterWidget(),
                    new LeBistroHeroWidget(),
                    new LeBistroConceptWidget(),
                    new LeBistroStoryWidget(),
                    new LeBistroFilledHeroWidget(),

                ];
                return array_merge($existing, $widgets);
            });
        }
    }

    protected function maybeRunMigrations(): void
    {
        if (!function_exists('rj_get_option') || !function_exists('rj_set_option')) {
            return;
        }

        try {
            $activeTheme = rj_get_option('active_theme', '');

            if ($activeTheme !== 'le-bistro') {
                return;
            }

            if (rj_get_option('le_bistro_migrations_run')) {
                return;
            }

            $migrationPath = __DIR__ . '/Migrations';

            if (!is_dir($migrationPath)) {
                return;
            }

            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path' => 'rj-content/themes/le-bistro/src/Migrations',
                '--realpath' => false,
                '--force' => true,
            ]);

            rj_set_option('le_bistro_migrations_run', true);
        } catch (\Throwable $e) {
            if (function_exists('logger')) {
                logger()->error('Le Bistro Migration Error: ' . $e->getMessage());
            }
        }
    }

    protected function maybeSetupStarterContent(): void
    {
        if (!function_exists('rj_get_option') || !function_exists('rj_set_option')) {
            return;
        }

        try {
            $activeTheme = rj_get_option('active_theme', '');

            if ($activeTheme === 'le-bistro' && !rj_get_option('le_bistro_starter_content_imported')) {
                LeBistroStarterContent::run();
                rj_set_option('le_bistro_starter_content_imported', true);
            }
        } catch (\Throwable $e) {
            if (function_exists('logger')) {
                logger()->error('Le Bistro Starter Content Error: ' . $e->getMessage());
            }
        }
    }

    protected function iconSvg(string $name): string
    {
        $paths = [
            'utensils' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 002-2V2M7 2v20M21 15V2a5 5 0 015 5v6c0 1.1-.9 2-2 2h-2zm0 0v7"/>',
            'clipboard-list' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
            'cog' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
        ];

        $path = $paths[$name] ?? $paths['cog'];

        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">' . $path . '</svg>';
    }
}