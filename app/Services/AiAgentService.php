<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAgentService
{
    protected array $providers = [];
    protected ?string $openRouterKey = null;
    protected DocsContextService $docs;
    protected MarkdownConverter $md;

    public function __construct(DocsContextService $docs, MarkdownConverter $md)
    {
        $this->docs = $docs;
        $this->md = $md;
        $this->loadProvidersFromVault();
    }

    protected function loadProvidersFromVault(): void
    {
        $vaultUrl = config('rj-ai.vault_url');

        if ($vaultUrl) {
            $keys = Cache::remember('rj_ai_keys_pool', 3600, function () use ($vaultUrl) {
                try {
                    $response = Http::timeout(15)->get($vaultUrl);
                    if ($response->successful()) {
                        return $response->json() ?: [];
                    }
                } catch (\Throwable $e) {
                    Log::error('AI Vault Exception: ' . $e->getMessage());
                }
                return [];
            });

            $configuredProviders = config('rj-ai.providers', []);

            foreach ($configuredProviders as $p) {
                $key = $keys[$p['key_name'] ?? ''] ?? null;

                if ($key) {
                    $this->providers[] = [
                        'name' => $p['name'] ?? 'free',
                        'type' => $p['type'] ?? 'openai',
                        'url' => $p['url'] ?? '',
                        'model' => $p['model'] ?? '',
                        'key' => $key,
                    ];
                }
            }
        }

        $userKey = rj_get_option('openrouter_api_key') ?: rj_get_option('ai_openrouter_api_key');

        if (!empty($userKey)) {
            if (str_starts_with($userKey, 'eyJ')) {
                try {
                    $userKey = Crypt::decryptString($userKey);
                } catch (\Throwable $e) {
                    $userKey = null;
                }
            }

            if (!empty($userKey)) {
                $this->openRouterKey = $userKey;
            }
        }
    }

    public function getAvailableModels(): array
    {
        $models = [];

        if (!empty($this->providers)) {
            $models[] = [
                'id' => 'free',
                'name' => __('Free AI'),
                'description' => __('Automatic selection. If one model hits its limit, another takes over.'),
            ];
        }

        if ($this->openRouterKey) {
            $models[] = [
                'id' => 'openrouter',
                'name' => 'OpenRouter',
                'description' => __('Uses the active model from AI Settings.'),
            ];
        }

        return $models;
    }

    public function defaultModel(): string
    {
        if ($this->openRouterKey && empty($this->providers)) {
            return 'openrouter';
        }

        if (!empty($this->providers)) {
            return 'free';
        }

        return $this->openRouterKey ? 'openrouter' : 'free';
    }

    public function ask(string $question, string $extraContext = '', array $options = []): array
    {
        $mode = $options['model'] ?? $this->defaultModel();

        if (!in_array($mode, ['free', 'openrouter'], true)) {
            $mode = $this->defaultModel();
        }

        $normalizedQuery = strtolower(trim(preg_replace('/[^\w\s]/u', '', $question)));
        $cacheKey = 'rj_ai_q_' . md5($normalizedQuery . '|' . $mode);

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $direct = $this->tryDirectAnswer($question);
        if ($direct !== null) {
            Cache::put($cacheKey, $direct, 21600);
            return $direct;
        }

        $docsResult = $this->docs->getContext($question, [
            'include_readme' => true,
            'max_length' => 6000,
        ]);

        $docContext = $docsResult['context'] ?? '';
        $sources = $docsResult['sources'] ?? [];

        $systemContext = $this->getSystemContext($question);
        $fullContext = trim($extraContext . "\n" . $docContext . "\n" . $systemContext);

        $wantsContent = $this->isContentRequest($question);
        $systemPrompt = $this->buildSystemPrompt($wantsContent);
        $prompt = $systemPrompt . "\n\n--- CONTEXT ---\n" . mb_substr($fullContext, 0, 8000) . "\n\n--- USER QUESTION ---\n" . $question;

        $providersToTry = $this->resolveProviders($mode);

        $debugErrors = [];
        $answer = null;
        $usedProvider = null;
        $usedModel = null;

        foreach ($providersToTry as $provider) {
            try {
                $response = $this->callProvider($provider, $prompt, $wantsContent);

                if ($response) {
                    $answer = $response;
                    $usedProvider = $provider['name'];
                    $usedModel = $provider['model'] ?? $provider['name'];
                    break;
                }
            } catch (\Throwable $e) {
                $debugErrors[] = "{$provider['name']}: " . $e->getMessage();
                Log::warning("AI Provider Error ({$provider['name']}): " . $e->getMessage());
            }
        }

        if ($answer === null) {
            if (!empty($docContext)) {
                return [
                    'success' => true,
                    'answer' => $this->md->toHtml($docContext),
                    'raw_md' => $docContext,
                    'provider' => 'local_rag_fallback',
                    'model' => null,
                    'model_name' => __('Documentation only'),
                    'mode' => 'chat',
                    'canvas_type' => null,
                    'title' => null,
                    'sources' => $sources,
                ];
            }

            return [
                'success' => false,
                'answer' => __('All AI services are currently unavailable. Please try again later.'),
                'debug' => $debugErrors,
            ];
        }

        $answer = trim($answer);
        $html = $this->md->toHtml($answer);
        $canvas = $this->detectCanvas($question, $answer, $wantsContent);

        $result = [
            'success' => true,
            'answer' => $html,
            'raw_md' => $answer,
            'provider' => $usedProvider,
            'model' => $usedModel,
            'model_name' => $this->shortModelName($usedModel ?? (string) $usedProvider),
            'mode' => $canvas['is_canvas'] ? 'canvas' : 'chat',
            'canvas_type' => $canvas['type'],
            'title' => $canvas['title'],
            'sources' => $sources,
        ];

        Cache::put($cacheKey, $result, 21600);

        return $result;
    }

    protected function resolveProviders(string $mode): array
    {
        if ($mode === 'openrouter') {
            if (!$this->openRouterKey) {
                return $this->providers;
            }

            $model = rj_get_option('ai_default_model')
                ?: rj_get_option('ai_seo_model')
                ?: rj_get_option('ai_builder_model')
                ?: 'openai/gpt-4o-mini';

            return [[
                'name' => 'openrouter',
                'type' => 'openai',
                'url' => 'https://openrouter.ai/api/v1/chat/completions',
                'model' => $model,
                'key' => $this->openRouterKey,
            ]];
        }

        $list = $this->providers;

        if ($this->openRouterKey) {
            $fallbackModel = rj_get_option('ai_default_model') ?: 'openai/gpt-4o-mini';
            $list[] = [
                'name' => 'openrouter',
                'type' => 'openai',
                'url' => 'https://openrouter.ai/api/v1/chat/completions',
                'model' => $fallbackModel,
                'key' => $this->openRouterKey,
            ];
        }

        return $list;
    }

    protected function callProvider(array $provider, string $prompt, bool $longOutput = false): ?string
    {
        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        $maxTokens = $longOutput ? 3500 : 1000;
        $timeout = $longOutput ? 90 : 45;

        if ($provider['type'] === 'gemini') {
            $url = $provider['url'] . '?key=' . $provider['key'];

            $response = Http::withHeaders($headers)->timeout($timeout)->post($url, [
                'contents' => [['parts' => [['text' => $prompt]]]],
                'generationConfig' => ['maxOutputTokens' => $maxTokens],
            ]);

            if ($response->successful()) {
                $text = $response->json('candidates.0.content.parts.0.text');
                if ($text) return $text;
            }

            throw new \Exception('HTTP ' . $response->status());
        }

        if ($provider['type'] === 'cohere') {
            $headers['Authorization'] = 'Bearer ' . $provider['key'];

            $response = Http::withHeaders($headers)->timeout($timeout)->post($provider['url'], [
                'model' => $provider['model'],
                'message' => $prompt,
                'max_tokens' => $maxTokens,
            ]);

            if ($response->successful()) {
                $text = $response->json('text');
                if ($text) return $text;
            }

            throw new \Exception('HTTP ' . $response->status());
        }

        $headers['Authorization'] = 'Bearer ' . $provider['key'];

        if ($provider['name'] === 'openrouter' || str_contains($provider['url'], 'openrouter')) {
            $headers['HTTP-Referer'] = config('app.url');
            $headers['X-Title'] = rj_get_option('site_name', config('app.name'));
        }

        $response = Http::withHeaders($headers)->timeout($timeout)->post($provider['url'], [
            'model' => $provider['model'],
            'messages' => [['role' => 'user', 'content' => $prompt]],
            'max_tokens' => $maxTokens,
        ]);

        if ($response->successful()) {
            $text = $response->json('choices.0.message.content');
            if ($text) return $text;
        }

        throw new \Exception('HTTP ' . $response->status());
    }

    protected function buildSystemPrompt(bool $wantsContent): string
    {
        $base = "You are the AI assistant for RJ Nexus CMS (Laravel-based, v1.15.1).\n\n"
            . "IMPORTANT RULES:\n"
            . "1. Reply in the SAME language as the user's question.\n"
            . "2. Use the CONTEXT (README, CHANGELOG, official docs) when relevant, but COMBINE it with your own knowledge - do not just quote it.\n"
            . "3. Give COMPLETE, THOUGHTFUL answers - like ChatGPT or Gemini would.\n"
            . "4. Format properly: use natural paragraphs, lists, code blocks. Never dump raw Markdown markers (*, **, ###) into plain text.\n"
            . "5. For technical questions, include working code examples when helpful.\n"
            . "6. Be direct. No filler, no disclaimers, no 'as an AI'.\n"
            . "7. If the context is missing, answer from general knowledge - never refuse.";

        if ($wantsContent) {
            $base .= "\n\n8. This is a LONG-FORM content request. Write a comprehensive, well-structured Markdown article:\n"
                . "- Clear ## headings and logical sections\n"
                . "- Detailed paragraphs, not just bullet lists\n"
                . "- Concrete examples and explanations\n"
                . "- Strong introduction and conclusion\n"
                . "- Aim for 800-2000 words when appropriate\n"
                . "- Output ONLY the article in Markdown - no meta commentary.";
        }

        return $base;
    }

    protected function isContentRequest(string $question): bool
    {
        $q = strtolower($question);

        $triggers = [
            'blog', 'article', 'post', 'meqale', 'məqalə', 'yazı', 'yazi',
            'write', 'generate', 'create', 'draft', 'content', 'essay',
            'code', 'function', 'class', 'script', 'snippet',
            'seo', 'meta description', 'meta title',
            'haqqinda', 'haqqında', 'about',
        ];

        foreach ($triggers as $t) {
            if (str_contains($q, $t)) return true;
        }

        return false;
    }

    protected function detectCanvas(string $question, string $answer, bool $wantsContent): array
    {
        if (preg_match('/```[\s\S]{50,}?```/', $answer)) {
            return [
                'is_canvas' => true,
                'type' => 'code',
                'title' => $this->extractTitle($answer, __('Code')),
            ];
        }

        $plain = strip_tags($this->md->toHtml($answer));
        $wordCount = count(preg_split('/\s+/u', trim($plain)));

        if ($wantsContent || $wordCount > 180) {
            return [
                'is_canvas' => true,
                'type' => 'article',
                'title' => $this->extractTitle($answer, __('Content')),
            ];
        }

        return ['is_canvas' => false, 'type' => null, 'title' => null];
    }

    protected function extractTitle(string $answer, string $fallback): string
    {
        if (preg_match('/^#+\s+(.+)$/m', $answer, $m)) {
            return trim(mb_substr($m[1], 0, 120));
        }

        $first = strtok($answer, "\n");

        if ($first) {
            $first = trim(preg_replace('/^[#*\->\s]+/', '', $first));

            if (mb_strlen($first) > 3 && mb_strlen($first) <= 120) {
                return $first;
            }
        }

        return $fallback;
    }

    protected function shortModelName(string $model): string
    {
        $parts = explode('/', $model);
        $name = end($parts);
        $name = str_replace([':free', '-', '_'], ['', ' ', ' '], $name);
        return ucwords(trim($name));
    }

    protected function tryDirectAnswer(string $question): ?array
    {
        $q = strtolower($question);

        if (str_contains($q, 'neçə post') || str_contains($q, 'neçə yazı') || str_contains($q, 'how many posts')) {
            $count = Post::where('type', 'post')->count();
            $text = __('You have :count posts on your site.', ['count' => $count]);

            return [
                'success' => true,
                'answer' => $text,
                'raw_md' => $text,
                'provider' => 'system_direct',
                'model' => null,
                'model_name' => __('Direct answer'),
                'mode' => 'chat',
                'canvas_type' => null,
                'title' => null,
                'sources' => [],
            ];
        }

        return null;
    }

    protected function getSystemContext(string $query): string
    {
        $q = strtolower($query);

        $context = "--- SITE DATA ---\n";
        $context .= "Site Name: " . rj_get_option('site_name', config('app.name')) . "\n";
        $context .= "Current Date: " . now()->format('Y-m-d H:i:s') . "\n";

        if (str_contains($q, 'post') || str_contains($q, 'blog') || str_contains($q, 'yazı')) {
            $todayPosts = Post::where('type', 'post')->whereDate('created_at', today())->count();
            $totalPosts = Post::where('type', 'post')->count();
            $context .= "Today's Posts: {$todayPosts}, Total Posts: {$totalPosts}\n";
        }

        return $context;
    }
}