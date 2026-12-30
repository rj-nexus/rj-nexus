<?php

namespace XxxVerse;

use Illuminate\Support\ServiceProvider;
use XxxVerse\Widgets\XxxVerseHeaderWidget;
use XxxVerse\Widgets\XxxVerseHeroWidget;
use XxxVerse\Widgets\XxxVerseFooterWidget;
use XxxVerse\Widgets\XxxVerseVideoSectorWidget;


class XxxVerseServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/Migrations');

        require_once __DIR__ . '/Models/LeBistroMenuCategory.php';
        require_once __DIR__ . '/Models/LeBistroMenuCategoryTranslation.php';
        require_once __DIR__ . '/Models/LeBistroMenuTag.php';
        require_once __DIR__ . '/Models/LeBistroMenuTagTranslation.php';
        require_once __DIR__ . '/Models/LeBistroMenuItem.php';
        require_once __DIR__ . '/Models/LeBistroMenuItemTranslation.php';
        require_once __DIR__ . '/Models/LeBistroGuest.php';
        require_once __DIR__ . '/Models/LeBistroGuestTranslation.php';
        require_once __DIR__ . '/Models/LeBistroCountry.php';
        require_once __DIR__ . '/Models/LeBistroGuestMedia.php';

        require_once __DIR__ . '/Controllers/Admin/LeBistroMenuController.php';
        require_once __DIR__ . '/Controllers/Admin/LeBistroGuestsController.php';

        require_once __DIR__ . '/Widgets/XxxVerseHeaderWidget.php';
        require_once __DIR__ . '/Widgets/XxxVerseHeroWidget.php';
        require_once __DIR__ . '/Widgets/XxxVerseFooterWidget.php';
        require_once __DIR__ . '/Widgets/XxxVerseVideoSectorWidget.php';

    }

    public function boot(): void
    {
        $views = __DIR__ . '/../views';
        $this->loadViewsFrom($views, 'xxx-verse');
        $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        $this->registerAdminMenu();
        $this->registerAdminGuestsMenu();
        $this->registerWidgets();
        $this->maybeRunMigrations();
    }

    protected function registerAdminMenu(): void
    {
        if (!function_exists('rj_add_filter')) {
            return;
        }

        rj_add_filter('admin.menu', function ($existing) {
            $existing[] = [
                'id' => 'xxx-verse',
                'title' => 'XXX Verse',
                'icon' => 'mic',
                'icon_svg' => $this->iconSvg('mic'),
                'route' => 'admin.le-bistro.menu',
                'position' => 25,
                'plugin' => 'theme',
                'group' => 'theme',
            ];
            return $existing;
        });
    }

    protected function registerAdminGuestsMenu(): void
    {
        if (!function_exists('rj_add_filter')) {
            return;
        }

        rj_add_filter('admin.menu', function ($existing) {
            $existing[] = [
                'id' => 'xxx-verse-guests',
                'title' => 'Guests',
                'icon' => 'users',
                'icon_svg' => $this->iconSvg('users'),
                'route' => 'admin.le-bistro.guests.index',
                'position' => 30,
                'plugin' => 'theme',
                'group' => 'theme',
            ];
            return $existing;
        });
    }

    protected function registerWidgets(): void
    {
        if (!function_exists('rj_add_filter')) {
            return;
        }

        rj_add_filter('builder.widgets', function ($existing) {
            $widgets = [
                new XxxVerseHeaderWidget(),
                new XxxVerseHeroWidget(),
                new XxxVerseFooterWidget(),
                new XxxVerseVideoSectorWidget(),

            ];
            return array_merge($existing, $widgets);
        });
    }

    protected function maybeRunMigrations(): void
    {
        if (!function_exists('rj_get_option')) {
            return;
        }

        try {
            $activeTheme = rj_get_option('frontend_theme', '') ?: rj_get_option('active_theme', '');

            if ($activeTheme !== 'xxx-verse') {
                return;
            }

            $migrationPath = realpath(__DIR__ . '/Migrations');

            if (!$migrationPath || !is_dir($migrationPath)) {
                return;
            }

            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path' => $migrationPath,
                '--realpath' => true,
                '--force' => true,
            ]);
        } catch (\Throwable $e) {
            if (function_exists('logger')) {
                logger()->error('XXX Verse Migration Error: ' . $e->getMessage());
            }
        }
    }

    protected function iconSvg(string $name): string
    {
        $paths = [
            'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a3 3 0 11-3-3"/>',
            'cog' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
            'mic' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 10v2a7 7 0 01-14 0v-2M12 19v4M8 23h8"/>',
        ];

        $path = $paths[$name] ?? $paths['cog'];

        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">' . $path . '</svg>';
    }
}