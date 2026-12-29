<?php

namespace App\Console\Commands;

use App\Services\GitHubRegistry;
use Illuminate\Console\Command;

class RefreshRegistry extends Command
{
    protected $signature = 'registry:refresh';

    protected $description = 'Refresh themes and plugins registry cache from GitHub';

    public function handle(GitHubRegistry $registry): int
    {
        $this->info('Refreshing registry cache...');

        $registry->clearCache();

        $themes = $registry->enrichThemes();
        $plugins = $registry->enrichPlugins();

        $this->info('Themes: ' . count($themes));
        $this->info('Plugins: ' . count($plugins));

        $this->info('Registry cache refreshed.');

        return self::SUCCESS;
    }
}