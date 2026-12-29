<?php

namespace XxxVerse;

use Illuminate\Support\ServiceProvider;
use LeBistro\Services\LeBistroStarterContent;
use LeBistro\Widgets\LeBistroHeaderWidget;
use LeBistro\Widgets\LeBistroHeaderV2Widget;
use LeBistro\Widgets\LeBistroFooterWidget;
use LeBistro\Widgets\LeBistroFooterV2Widget;
use LeBistro\Widgets\LeBistroHeroWidget;
use LeBistro\Widgets\LeBistroConceptWidget;
use LeBistro\Widgets\LeBistroStoryWidget;
use LeBistro\Widgets\LeBistroFilledHeroWidget;
use LeBistro\Widgets\LeBistroSeasonHeroWidget;
use LeBistro\Widgets\LeBistroHoursWidget;
use LeBistro\Widgets\LeBistroGlassesWidget;
use LeBistro\Widgets\LeBistroStoryCardWidget;
use LeBistro\Widgets\LeBistroStoryCardV2Widget;
use LeBistro\Widgets\LeBistroVideoHeroWidget;
use LeBistro\Widgets\LeBistroVideoHeroV2Widget;
use LeBistro\Widgets\LeBistroGuestsWidget;
use LeBistro\Widgets\LeBistroGuestsListWidget;
use LeBistro\Widgets\LeBistroStatementWidget;
use LeBistro\Widgets\LeBistroHeroV3Widget;
use LeBistro\Widgets\LeBistroPartnershipsWidget;
use LeBistro\Widgets\LeBistroPrivateTripsWidget;
use LeBistro\Widgets\LeBistroCateringWidget;
use LeBistro\Widgets\LeBistroGetInTouchWidget;
use LeBistro\Widgets\LeBistroTour360Widget;
use LeBistro\Widgets\LeBistroAboutWidget;
use LeBistro\Widgets\LeBistroOurStoryWidget;
use LeBistro\Widgets\LeBistroAbout360Widget;
use LeBistro\Widgets\LeBistroVideoCoverWidget;
use LeBistro\Widgets\LeBistroOldTownStoryWidget;
use LeBistro\Widgets\LeBistroContactWidget;
use LeBistro\Widgets\LeBistroContactFormWidget;
use LeBistro\Widgets\LeBistroRateUsWidget;
use LeBistro\Widgets\LeBistroBookWidget;
use LeBistro\Widgets\LeBistroCustomHeroWidget;
use LeBistro\Widgets\LeBistroHeroLogoWidget;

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

        require_once __DIR__ . '/Widgets/LeBistroHeaderWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroHeaderV2Widget.php';
        require_once __DIR__ . '/Widgets/LeBistroFooterWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroFooterV2Widget.php';
        require_once __DIR__ . '/Widgets/LeBistroHeroWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroConceptWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroStoryWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroFilledHeroWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroSeasonHeroWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroHoursWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroGlassesWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroStoryCardWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroStoryCardV2Widget.php';
        require_once __DIR__ . '/Widgets/LeBistroVideoHeroWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroVideoHeroV2Widget.php';
        require_once __DIR__ . '/Widgets/LeBistroGuestsWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroGuestsListWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroStatementWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroHeroV3Widget.php';
        require_once __DIR__ . '/Widgets/LeBistroPartnershipsWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroPrivateTripsWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroCateringWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroGetInTouchWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroTour360Widget.php';
        require_once __DIR__ . '/Widgets/LeBistroAboutWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroOurStoryWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroAbout360Widget.php';
        require_once __DIR__ . '/Widgets/LeBistroVideoCoverWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroOldTownStoryWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroContactWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroContactFormWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroRateUsWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroBookWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroCustomHeroWidget.php';
        require_once __DIR__ . '/Widgets/LeBistroHeroLogoWidget.php';
    }

    public function boot(): void
    {
        $views = __DIR__ . '/../views';
        $this->loadViewsFrom($views, 'xxx-verse');
        $this->loadViewsFrom($views, 'le-bistro');
        $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        $this->registerAdminMenu();
        $this->registerAdminGuestsMenu();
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
                new LeBistroHeaderWidget(),
                new LeBistroHeaderV2Widget(),
                new LeBistroFooterWidget(),
                new LeBistroFooterV2Widget(),
                new LeBistroHeroWidget(),
                new LeBistroConceptWidget(),
                new LeBistroStoryWidget(),
                new LeBistroFilledHeroWidget(),
                new LeBistroSeasonHeroWidget(),
                new LeBistroHoursWidget(),
                new LeBistroGlassesWidget(),
                new LeBistroStoryCardWidget(),
                new LeBistroStoryCardV2Widget(),
                new LeBistroVideoHeroWidget(),
                new LeBistroVideoHeroV2Widget(),
                new LeBistroGuestsWidget(),
                new LeBistroGuestsListWidget(),
                new LeBistroStatementWidget(),
                new LeBistroHeroV3Widget(),
                new LeBistroPartnershipsWidget(),
                new LeBistroPrivateTripsWidget(),
                new LeBistroCateringWidget(),
                new LeBistroGetInTouchWidget(),
                new LeBistroTour360Widget(),
                new LeBistroAboutWidget(),
                new LeBistroOurStoryWidget(),
                new LeBistroAbout360Widget(),
                new LeBistroVideoCoverWidget(),
                new LeBistroOldTownStoryWidget(),
                new LeBistroContactWidget(),
                new LeBistroContactFormWidget(),
                new LeBistroRateUsWidget(),
                new LeBistroBookWidget(),
                new LeBistroCustomHeroWidget(),
                new LeBistroHeroLogoWidget(),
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

    protected function maybeSetupStarterContent(): void
    {
        if (!function_exists('rj_get_option') || !function_exists('rj_set_option')) {
            return;
        }

        try {
            $activeTheme = rj_get_option('frontend_theme', '') ?: rj_get_option('active_theme', '');

            if ($activeTheme === 'xxx-verse' && !rj_get_option('le_bistro_starter_content_imported')) {
                LeBistroStarterContent::run();
                rj_set_option('le_bistro_starter_content_imported', true);
            }
        } catch (\Throwable $e) {
            if (function_exists('logger')) {
                logger()->error('XXX Verse Starter Content Error: ' . $e->getMessage());
            }
        }
    }

    protected function iconSvg(string $name): string
    {
        $paths = [
            'utensils' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 002-2V2M7 2v20M21 15V2a5 5 0 015 5v6c0 1.1-.9 2-2 2h-2zm0 0v7"/>',
            'clipboard-list' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
            'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a3 3 0 11-3-3"/>',
            'cog' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
            'mic' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 10v2a7 7 0 01-14 0v-2M12 19v4M8 23h8"/>',
        ];

        $path = $paths[$name] ?? $paths['cog'];

        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">' . $path . '</svg>';
    }
}