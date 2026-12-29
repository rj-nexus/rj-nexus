<?php

namespace App\Console\Commands;

use App\Services\GitHubRegistry;
use App\Services\ThemeManager;
use Illuminate\Console\Command;

class RefreshRegistry extends Command
{
    protected $signature = 'registry:refresh';

    protected $description = 'Refresh themes and plugins registry cache and check theme updates';

    public function handle(GitHubRegistry $registry, ThemeManager $themes): int
    {
        $this->info('Refreshing registry cache...');

        $registry->clearCache();

        $themeList = $registry->enrichThemes();
        $pluginList = $registry->enrichPlugins();

        $this->info('Registry themes: ' . count($themeList));
        $this->info('Registry plugins: ' . count($pluginList));

        $this->info('Checking installed theme updates...');

        try {
            $updateResult = $themes->checkForUpdates();
            $this->info('Theme updates available: ' . ($updateResult['count'] ?? 0));
        } catch (\Throwable $e) {
            $this->warn('Theme update check failed: ' . $e->getMessage());
        }

        $this->info('Registry and theme updates refreshed.');

        return self::SUCCESS;
    }
}