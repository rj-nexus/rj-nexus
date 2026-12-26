<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExtractTranslationsCommand extends Command
{
    protected $signature = 'rj:extract-translations {--locale=en}';
    protected $description = 'Scan all project files for __() and trans() strings and extract them to a JSON file';

    public function handle()
    {
        $locale = $this->option('locale');
        $langPath = lang_path("{$locale}.json");

        $this->info("Scanning project for translation strings...");

        $directories = array_filter([
            app_path(),
            resource_path('views'),
            base_path('routes'),
            base_path('rj-content'),
            base_path('installer'),
        ], fn ($dir) => File::isDirectory($dir));

        $strings = [];

        $patterns = [
            '/__\(\s*[\'"]([^\'"]+)[\'"]/',
            '/trans\(\s*[\'"]([^\'"]+)[\'"]/',
            '/@lang\(\s*[\'"]([^\'"]+)[\'"]/',
            '/Lang::get\(\s*[\'"]([^\'"]+)[\'"]/',
        ];

        foreach ($directories as $directory) {
            $files = File::allFiles($directory);

            foreach ($files as $file) {
                $name = $file->getFilename();

                if (!str_ends_with($name, '.php') && !str_ends_with($name, '.blade.php')) {
                    continue;
                }

                if (str_contains($file->getPathname(), DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR)) {
                    continue;
                }

                $content = File::get($file->getPathname());

                foreach ($patterns as $pattern) {
                    if (preg_match_all($pattern, $content, $matches)) {
                        foreach ($matches[1] as $string) {
                            $string = trim($string);
                            if ($string !== '') {
                                $strings[$string] = $string;
                            }
                        }
                    }
                }
            }
        }

        ksort($strings);

        $existing = [];
        if (File::exists($langPath)) {
            $existing = json_decode(File::get($langPath), true) ?? [];
        }

        $merged = array_merge($existing, $strings);
        ksort($merged);

        File::put($langPath, json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->info("Extracted " . count($strings) . " strings.");
        $this->info("Total " . count($merged) . " strings saved to {$locale}.json");
    }
}