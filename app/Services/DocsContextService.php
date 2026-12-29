<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DocsContextService
{
    protected string $rawBase;
    protected string $mainRepo;
    protected string $docsRepo;
    protected string $docsPath;
    protected int $cacheMinutes;
    protected int $timeout;
    protected int $maxDocLength;

    public function __construct()
    {
        $this->rawBase = 'https://raw.githubusercontent.com/rj-nexus';
        $this->mainRepo = 'rj-nexus';
        $this->docsRepo = 'rj-nexus.github.io';
        $this->docsPath = 'documents/documentation/content';
        $this->cacheMinutes = (int) rj_get_option('docs_cache_minutes', 60);
        $this->timeout = (int) rj_get_option('docs_timeout', 15);
        $this->maxDocLength = (int) rj_get_option('docs_max_length', 3000);
    }

    public function getContext(string $query, array $options = []): array
    {
        $includeReadme = $options['include_readme'] ?? true;
        $includeChangelog = $options['include_changelog'] ?? null;
        $maxLength = $options['max_length'] ?? 8000;
        $searchLimit = $options['limit'] ?? 3;

        $sources = [];

        if ($includeReadme) {
            $readme = $this->readme();
            if ($readme) {
                $sources['README.md'] = $this->truncate($readme, 2500);
            }
        }

        if ($includeChangelog === null) {
            $includeChangelog = $this->shouldFetchChangelog($query);
        }

        if ($includeChangelog) {
            $changelog = $this->changelog();
            if ($changelog) {
                $sources['CHANGELOG.md'] = $this->truncate($changelog, 2500);
            }
        }

        $relevantDocs = $this->searchDocs($query, $searchLimit);
        foreach ($relevantDocs as $slug => $content) {
            $sources["doc:{$slug}"] = $this->truncate($content, $this->maxDocLength);
        }

        $context = '';
        foreach ($sources as $name => $content) {
            $context .= "\n\n### SOURCE: {$name}\n\n" . $content;
        }

        $context = trim($context);

        if ($maxLength > 0 && mb_strlen($context) > $maxLength) {
            $context = mb_substr($context, 0, $maxLength) . "\n...[truncated]";
        }

        return [
            'context' => $context,
            'sources' => array_keys($sources),
            'has_content' => !empty($context),
        ];
    }

    public function readme(): ?string
    {
        return Cache::remember('rj_docs_readme', $this->cacheMinutes * 60, function () {
            return $this->fetchText("{$this->rawBase}/{$this->mainRepo}/main/README.md");
        });
    }

    public function changelog(): ?string
    {
        return Cache::remember('rj_docs_changelog', $this->cacheMinutes * 60, function () {
            return $this->fetchText("{$this->rawBase}/{$this->mainRepo}/main/CHANGELOG.md");
        });
    }

    public function menu(): array
    {
        return Cache::remember('rj_docs_menu', $this->cacheMinutes * 60, function () {
            $raw = $this->fetchText("{$this->rawBase}/{$this->docsRepo}/main/documents/menu.json");

            if (!$raw) {
                return [];
            }

            $decoded = json_decode($raw, true);

            if (!is_array($decoded)) {
                return [];
            }

            return $this->extractMenuItems($decoded);
        });
    }

    public function searchDocs(string $query, int $limit = 3): array
    {
        $menu = $this->menu();
        $keywords = $this->keywords($query);

        if (empty($keywords)) {
            return [];
        }

        $scored = [];

        foreach ($menu as $item) {
            $score = $this->scoreItem($item, $keywords);

            if ($score > 0) {
                $scored[$item['slug']] = [
                    'slug' => $item['slug'],
                    'score' => $score,
                ];
            }
        }

        uasort($scored, fn($a, $b) => $b['score'] <=> $a['score']);

        $results = [];

        foreach (array_slice($scored, 0, $limit) as $entry) {
            $content = $this->page($entry['slug']);

            if ($content) {
                $results[$entry['slug']] = $content;
            }
        }

        return $results;
    }

    public function page(string $slug): ?string
    {
        $slug = trim($slug, '/');

        if ($slug === '') {
            return null;
        }

        $cacheKey = 'rj_docs_page_' . md5($slug);

        return Cache::remember($cacheKey, $this->cacheMinutes * 60, function () use ($slug) {
            $paths = [
                "{$this->docsPath}/{$slug}.md",
                "{$this->docsPath}/{$slug}/index.md",
                "documents/content/{$slug}.md",
                "documents/{$slug}.md",
            ];

            foreach ($paths as $path) {
                $content = $this->fetchText("{$this->rawBase}/{$this->docsRepo}/main/{$path}");

                if ($content) {
                    return $content;
                }
            }

            return null;
        });
    }

    protected function extractMenuItems(array $data): array
    {
        $items = [];
        $seen = [];

        $walk = function ($node) use (&$walk, &$items, &$seen) {
            if (!is_array($node)) {
                return;
            }

            if (isset($node['slug']) && is_string($node['slug'])) {
                $slug = trim($node['slug'], '/');

                if ($slug !== '' && !isset($seen[$slug])) {
                    $seen[$slug] = true;

                    $items[] = [
                        'slug' => $slug,
                        'title' => (string) ($node['title'] ?? $node['name'] ?? $node['label'] ?? $slug),
                        'description' => (string) ($node['description'] ?? ''),
                        'category' => (string) ($node['category'] ?? ''),
                    ];
                }
            }

            foreach ($node as $key => $value) {
                if (is_array($value)) {
                    $walk($value);
                }
            }
        };

        $walk($data);

        return $items;
    }

    protected function scoreItem(array $item, array $keywords): int
    {
        $haystack = strtolower($item['slug'] . ' ' . $item['title'] . ' ' . $item['description'] . ' ' . $item['category']);
        $score = 0;

        foreach ($keywords as $kw) {
            if (str_contains($haystack, $kw)) {
                $score += 2;
            }
        }

        return $score;
    }

    protected function keywords(string $query): array
    {
        $query = strtolower($query);
        $query = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $query);

        $stopwords = [
            'the', 'and', 'for', 'how', 'what', 'why', 'when', 'where', 'with',
            'from', 'this', 'that', 'you', 'your', 'can', 'are', 'about', 'have',
            'neden', 'nasil', 'nasıl', 'neler', 'nelerdir', 'hakkinda', 'hakkında',
        ];

        $words = preg_split('/\s+/', trim($query));
        $result = [];

        foreach ($words as $w) {
            if (mb_strlen($w) > 2 && !in_array($w, $stopwords, true)) {
                $result[] = $w;
            }
        }

        return array_values(array_unique($result));
    }

    protected function shouldFetchChangelog(string $query): bool
    {
        $q = strtolower($query);

        $triggers = [
            'version', 'latest', 'new', 'whats new', "what's new", 'changes',
            'changelog', 'update', 'release', 'versiyon', 'yenilik', 'güncelleme',
            'guncelleme', 'son versiya',
        ];

        foreach ($triggers as $trigger) {
            if (str_contains($q, $trigger)) {
                return true;
            }
        }

        return false;
    }

    protected function fetchText(string $url): ?string
    {
        try {
            $res = Http::timeout($this->timeout)
                ->withHeaders(['User-Agent' => 'RJ-Nexus/1.0'])
                ->get($url);

            if (!$res->successful()) {
                return null;
            }

            return $res->body() ?: null;
        } catch (\Throwable $e) {
            Log::warning("DocsContextService fetch failed: {$url} - " . $e->getMessage());
            return null;
        }
    }

    protected function truncate(string $content, int $max): string
    {
        if ($max <= 0 || mb_strlen($content) <= $max) {
            return $content;
        }

        return mb_substr($content, 0, $max) . "\n...[truncated]";
    }

    public function clearCache(): void
    {
        Cache::forget('rj_docs_readme');
        Cache::forget('rj_docs_changelog');
        Cache::forget('rj_docs_menu');

        foreach ($this->menu() as $item) {
            Cache::forget('rj_docs_page_' . md5($item['slug']));
        }
    }
}