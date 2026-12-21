<?php

namespace LeBistro;

use Illuminate\Support\ServiceProvider;
use LeBistro\Services\LeBistroStarterContent;
use LeBistro\Widgets\LeBistroHeaderWidget;
use LeBistro\Widgets\LeBistroFooterWidget;
use LeBistro\Widgets\LeBistroHeroWidget;
use LeBistro\Widgets\LeBistroConceptWidget;
use LeBistro\Widgets\LeBistroStoryWidget;

class LeBistroServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../views', 'le-bistro');

        $this->registerWidgets();
        $this->maybeSetupStarterContent();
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
                ];
                return array_merge($existing, $widgets);
            });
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
}