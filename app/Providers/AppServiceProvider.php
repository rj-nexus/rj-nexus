<?php

namespace App\Providers;

use App\Hooks\HookRegistry;
use App\Services\PluginManager;
use App\Services\ThemeManager;
use App\Services\IconService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;

use App\Observers\ActivityLogObserver;
use App\Observers\ResponseCacheObserver;
use App\Observers\CommentObserver;
use App\Models\Post;
use App\Models\Media;
use App\Models\User;
use App\Models\Template;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Role;
use App\Models\Theme;
use App\Models\ThemeCustomization;
use App\Models\GlobalWidget;
use App\Models\Comment;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Failed;
use App\Models\ActivityLog;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ThemeManager::class, fn($app) => new ThemeManager());
        $this->app->singleton(PluginManager::class, fn($app) => new PluginManager());
        $this->app->singleton(IconService::class);
        $this->app->singleton(HookRegistry::class);

        require_once app_path('Helpers/plugins.php');

        if (file_exists(app_path('Helpers/icons.php'))) {
            require_once app_path('Helpers/icons.php');
        }
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                \App\Console\Commands\CheckUpdates::class,
                \App\Console\Commands\ExportDefaultContent::class,
                \App\Console\Commands\ExportThemeDemoCommand::class,
                \App\Console\Commands\ExtractTranslationsCommand::class,
                \App\Console\Commands\GenerateAiContext::class,
                \App\Console\Commands\RjExportDemoCommand::class,
                \App\Console\Commands\RunAutoBackupCommand::class,
                \App\Console\Commands\TestRoutesCommand::class,
            ]);
        }

        config(['app.base_locale' => config('app.locale', 'en')]);

        Gate::define('manage-translations', function (User $user): bool {
            if (method_exists($user, 'hasPermission')) {
                return (bool) $user->hasPermission('settings.manage');
            }
            if (method_exists($user, 'hasPermissionTo')) {
                return (bool) $user->hasPermissionTo('settings.manage');
            }
            if (array_key_exists('is_admin', $user->getAttributes())) {
                return (bool) $user->is_admin;
            }
            return false;
        });

        if (Schema::hasTable('rj_options')) {
            $dbUrl = rj_get_option('site_url');

            if (is_string($dbUrl)
                && $dbUrl !== ''
                && filter_var($dbUrl, FILTER_VALIDATE_URL)
                && !str_contains($dbUrl, 'localhost')
                && !str_contains($dbUrl, '127.0.0.1')
            ) {
                Config::set('app.url', rtrim($dbUrl, '/'));
            }
        }

        $appUrl = (string) config('app.url', '');

        if ($appUrl !== ''
            && !str_contains($appUrl, 'localhost')
            && !str_contains($appUrl, '127.0.0.1')
            && filter_var($appUrl, FILTER_VALIDATE_URL)
        ) {
            URL::forceRootUrl($appUrl);

            if (str_starts_with($appUrl, 'https://')) {
                URL::forceScheme('https');
            }
        }

        if (!file_exists(storage_path('installed.lock'))) {
            return;
        }

        $themeManager = $this->app->make(ThemeManager::class);
        $themeManager->registerViews();

        if (method_exists($themeManager, 'registerProviders')) {
            $themeManager->registerProviders();
        }

        $this->app->make(PluginManager::class)->boot();

        Post::observe(ActivityLogObserver::class);
        Media::observe(ActivityLogObserver::class);
        User::observe(ActivityLogObserver::class);
        Template::observe(ActivityLogObserver::class);
        Category::observe(ActivityLogObserver::class);
        Tag::observe(ActivityLogObserver::class);
        Menu::observe(ActivityLogObserver::class);
        Role::observe(ActivityLogObserver::class);

        Comment::observe(CommentObserver::class);

        if (class_exists(\Spatie\ResponseCache\Facades\ResponseCache::class)) {
            Post::observe(ResponseCacheObserver::class);
            Category::observe(ResponseCacheObserver::class);
            Tag::observe(ResponseCacheObserver::class);
            Menu::observe(ResponseCacheObserver::class);
            MenuItem::observe(ResponseCacheObserver::class);
            Template::observe(ResponseCacheObserver::class);
            Theme::observe(ResponseCacheObserver::class);
            ThemeCustomization::observe(ResponseCacheObserver::class);
            GlobalWidget::observe(ResponseCacheObserver::class);
            Comment::observe(ResponseCacheObserver::class);
        }

        Event::listen(Login::class, function ($event) {
            ActivityLog::record([
                'log_name' => 'auth',
                'description' => __('User logged in: :name', ['name' => $event->user->name]),
                'subject_type' => get_class($event->user),
                'subject_id' => $event->user->id,
                'event' => 'login',
            ]);
        });

        Event::listen(Logout::class, function ($event) {
            if ($event->user) {
                ActivityLog::record([
                    'log_name' => 'auth',
                    'description' => __('User logged out: :name', ['name' => $event->user->name]),
                    'subject_type' => get_class($event->user),
                    'subject_id' => $event->user->id,
                    'event' => 'logout',
                ]);
            }
        });

        Event::listen(Failed::class, function ($event) {
            ActivityLog::record([
                'log_name' => 'auth',
                'description' => __('Failed login attempt for: :email', ['email' => $event->credentials['email'] ?? 'Unknown']),
                'event' => 'login_failed',
            ]);
        });

        if (Schema::hasTable('rj_options')) {
            $mailDriver = rj_get_option('mail_driver', 'smtp');

            if ($mailDriver) {
                Config::set('mail.default', $mailDriver);

                if ($mailDriver === 'smtp') {
                    $mailHost = rj_get_option('mail_host');
                    if ($mailHost) {
                        Config::set('mail.mailers.smtp.host', $mailHost);
                        Config::set('mail.mailers.smtp.port', rj_get_option('mail_port', 587));
                        Config::set('mail.mailers.smtp.username', rj_get_option('mail_username'));
                        Config::set('mail.mailers.smtp.password', rj_get_option('mail_password'));

                        $encryption = rj_get_option('mail_encryption');
                        if ($encryption === 'null') $encryption = null;
                        Config::set('mail.mailers.smtp.encryption', $encryption);
                    }
                }

                $fromAddress = rj_get_option('mail_from_address');
                if ($fromAddress) {
                    Config::set('mail.from.address', $fromAddress);
                }

                $fromName = rj_get_option('mail_from_name');
                if ($fromName) {
                    Config::set('mail.from.name', $fromName);
                }
            }

            $forceHttps = rj_get_option('force_https') === '1';
            $isHttps = str_starts_with((string) config('app.url', ''), 'https://');

            if ($forceHttps || $isHttps) {
                Config::set('session.secure', true);
            }

            if (class_exists(\Spatie\ResponseCache\Facades\ResponseCache::class)) {
                $isEnabled = rj_get_option('response_cache_enabled', '0') === '1';
                Config::set('responsecache.enabled', $isEnabled);

                $lifetimeSeconds = (int) rj_get_option('response_cache_lifetime', 3600);
                Config::set('responsecache.cache.lifetime_in_seconds', $lifetimeSeconds);
            }
        }
    }
}