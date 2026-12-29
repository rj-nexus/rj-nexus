<?php

namespace App\Services;

class AiSeoService
{
    protected OpenRouterService $ai;

    public function __construct(OpenRouterService $ai)
    {
        $this->ai = $ai;
    }

    public function enabled(): bool
    {
        return $this->ai->isConfigured();
    }

    public function generateMeta(string $title, string $content, string $locale = 'en', array $options = []): array
    {
        if (!$this->enabled()) {
            return ['success' => false, 'error' => __('AI is not configured.')];
        }

        $content = $this->cleanContent($content);

        if (empty($content) || empty($title)) {
            return ['success' => false, 'error' => __('Title or content is empty.')];
        }

        $language = $this->languageName($locale);
        $tone = $options['tone'] ?? 'professional';

        $prompt = <<<PROMPT
You are an SEO expert. Analyze the following content and generate SEO metadata.

Language: {$language}
Tone: {$tone}

Title: {$title}

Content:
{$content}

Return ONLY a valid JSON object with these exact keys (no markdown, no code fences, no explanation):
{
    "seo_title": "SEO optimized title, 50-60 characters, includes main keyword",
    "seo_description": "Meta description, 150-160 characters, compelling and clickable",
    "focus_keyword": "single most relevant keyword or short phrase (2-4 words)",
    "og_title": "Open Graph title for social sharing, max 60 characters",
    "og_description": "Open Graph description, 100-200 characters",
    "twitter_title": "Twitter title, max 70 characters",
    "twitter_description": "Twitter description, max 200 characters",
    "suggested_tags": ["tag1", "tag2", "tag3", "tag4", "tag5"]
}

Rules:
- All text must be in {$language}
- Do NOT include the JSON keys inside the string values
- Escape quotes properly
- seo_title must be under 60 chars
- seo_description must be under 160 chars
PROMPT;

        $messages = [
            ['role' => 'system', 'content' => 'You are a professional SEO copywriter. Always respond with valid JSON only.'],
            ['role' => 'user', 'content' => $prompt],
        ];

        $chatOptions = [
            'temperature' => 0.7,
            'max_tokens' => 2000,
            'response_format' => ['type' => 'json_object'],
        ];

        $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);

        if (empty($result['success']) && stripos((string) ($result['error'] ?? ''), 'response_format') !== false) {
            unset($chatOptions['response_format']);
            $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);
        }

        if (empty($result['success'])) {
            return $result;
        }

        $parsed = $this->parseJson($result['content']);

        if (!$parsed) {
            return [
                'success' => false,
                'error' => __('AI returned invalid JSON. Please try again.'),
                'raw' => $result['content'],
            ];
        }

        return [
            'success' => true,
            'data' => [
                'seo_title' => $this->limit($parsed['seo_title'] ?? '', 70),
                'seo_description' => $this->limit($parsed['seo_description'] ?? '', 180),
                'focus_keyword' => $this->limit($parsed['focus_keyword'] ?? '', 100),
                'og_title' => $this->limit($parsed['og_title'] ?? '', 70),
                'og_description' => $this->limit($parsed['og_description'] ?? '', 200),
                'twitter_title' => $this->limit($parsed['twitter_title'] ?? '', 70),
                'twitter_description' => $this->limit($parsed['twitter_description'] ?? '', 200),
                'suggested_tags' => is_array($parsed['suggested_tags'] ?? null)
                    ? array_slice(array_filter($parsed['suggested_tags']), 0, 5)
                    : [],
            ],
            'usage' => $result['usage'] ?? [],
            'model' => $result['model'] ?? null,
        ];
    }

    public function analyzeSeo(string $title, string $content, array $meta = [], string $locale = 'en'): array
    {
        if (!$this->enabled()) {
            return ['success' => false, 'error' => __('AI is not configured.')];
        }

        $content = $this->cleanContent($content);
        $language = $this->languageName($locale);

        if (empty($content) && empty($title)) {
            return ['success' => false, 'error' => __('Title or content is empty.')];
        }

        $seoTitle = trim((string) ($meta['seo_title'] ?? ''));
        $seoDescription = trim((string) ($meta['seo_description'] ?? ''));
        $focusKeyword = trim((string) ($meta['focus_keyword'] ?? ''));
        $slug = trim((string) ($meta['slug'] ?? ''));

        $prompt = <<<PROMPT
You are an SEO expert. Analyze the following page's SEO quality and return a JSON report.

Language: {$language}

Title: {$title}
Slug: {$slug}
Focus keyword: {$focusKeyword}
SEO title: {$seoTitle}
SEO description: {$seoDescription}

Content:
{$content}

Return ONLY a valid JSON object with this exact structure (no markdown, no code fences, no explanation):
{
    "score": 75,
    "issues": ["issue 1", "issue 2"],
    "suggestions": ["suggestion 1", "suggestion 2"]
}

Scoring guide (0-100 total):
- SEO title quality (length 50-60, includes keyword, compelling): 20 points
- SEO description quality (length 150-160, includes keyword, action-oriented): 20 points
- Focus keyword presence in title and content: 20 points
- Content length and depth (300+ words): 15 points
- Content structure (H2/H3 subheadings, paragraphs): 15 points
- Overall readability and keyword usage: 10 points

Rules:
- issues: array of specific problems found (max 8), each a short sentence in {$language}
- suggestions: array of actionable improvements (max 5), each a short sentence in {$language}
- If no issues, return empty array []
- Be strict but fair in scoring
- Return integer score 0-100
PROMPT;

        $messages = [
            ['role' => 'system', 'content' => 'You are an SEO auditor. Always respond with valid JSON only.'],
            ['role' => 'user', 'content' => $prompt],
        ];

        $chatOptions = [
            'temperature' => 0.3,
            'max_tokens' => 1500,
            'response_format' => ['type' => 'json_object'],
        ];

        $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);

        if (empty($result['success']) && stripos((string) ($result['error'] ?? ''), 'response_format') !== false) {
            unset($chatOptions['response_format']);
            $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);
        }

        if (empty($result['success'])) {
            return $result;
        }

        $parsed = $this->parseJson($result['content']);

        if (!$parsed || !isset($parsed['score'])) {
            return [
                'success' => false,
                'error' => __('AI returned invalid JSON. Please try again.'),
                'raw' => $result['content'],
            ];
        }

        $score = max(0, min(100, (int) $parsed['score']));

        $issues = [];
        if (is_array($parsed['issues'] ?? null)) {
            foreach ($parsed['issues'] as $item) {
                $text = trim((string) $item);
                if ($text !== '') {
                    $issues[] = $this->limit($text, 200);
                }
            }
        }

        $suggestions = [];
        if (is_array($parsed['suggestions'] ?? null)) {
            foreach ($parsed['suggestions'] as $item) {
                $text = trim((string) $item);
                if ($text !== '') {
                    $suggestions[] = $this->limit($text, 200);
                }
            }
        }

        $level = 'bad';
        if ($score >= 80) {
            $level = 'good';
        } elseif ($score >= 50) {
            $level = 'warn';
        }

        return [
            'success' => true,
            'score' => $score,
            'level' => $level,
            'issues' => array_slice($issues, 0, 8),
            'suggestions' => array_slice($suggestions, 0, 5),
            'usage' => $result['usage'] ?? [],
            'model' => $result['model'] ?? null,
        ];
    }

    public function generateTitle(string $content, string $locale = 'en'): array
    {
        if (!$this->enabled()) {
            return ['success' => false, 'error' => __('AI is not configured.')];
        }

        $content = $this->cleanContent($content);
        $language = $this->languageName($locale);

        if (empty($content)) {
            return ['success' => false, 'error' => __('Content is empty.')];
        }

        $prompt = <<<PROMPT
Generate ONE SEO-friendly title in {$language} for the following content.

Content:
{$content}

Rules:
- 50-60 characters
- Include the most relevant keyword
- Compelling and clickable
- Return ONLY the title text, nothing else
PROMPT;

        $result = $this->ai->chat([
            ['role' => 'user', 'content' => $prompt],
        ], $this->getModel(), [
            'temperature' => 0.7,
            'max_tokens' => 100,
        ]);

        if (!$result['success']) {
            return $result;
        }

        return [
            'success' => true,
            'title' => $this->limit(trim($result['content']), 80),
        ];
    }

    public function generateDescription(string $title, string $content, string $locale = 'en'): array
    {
        if (!$this->enabled()) {
            return ['success' => false, 'error' => __('AI is not configured.')];
        }

        $content = $this->cleanContent($content);
        $language = $this->languageName($locale);

        if (empty($title) && empty($content)) {
            return ['success' => false, 'error' => __('Title or content is empty.')];
        }

        $prompt = <<<PROMPT
Write a compelling meta description in {$language} for the following content.

Title: {$title}

Content:
{$content}

Rules:
- 150-160 characters
- Include the most relevant keyword
- Action-oriented, clickable
- Return ONLY the description text, nothing else
PROMPT;

        $result = $this->ai->chat([
            ['role' => 'user', 'content' => $prompt],
        ], $this->getModel(), [
            'temperature' => 0.7,
            'max_tokens' => 150,
        ]);

        if (!$result['success']) {
            return $result;
        }

        return [
            'success' => true,
            'description' => $this->limit(trim($result['content']), 180),
        ];
    }

    public function suggestKeyword(string $title, string $content, string $locale = 'en'): array
    {
        if (!$this->enabled()) {
            return ['success' => false, 'error' => __('AI is not configured.')];
        }

        $content = $this->cleanContent($content);
        $language = $this->languageName($locale);

        $prompt = <<<PROMPT
Identify the single most important SEO focus keyword (2-4 words) for this content.

Language: {$language}

Title: {$title}

Content:
{$content}

Rules:
- Return ONLY the keyword phrase
- 2-4 words
- Lowercase
- No quotes, no punctuation
PROMPT;

        $result = $this->ai->chat([
            ['role' => 'user', 'content' => $prompt],
        ], $this->getModel(), [
            'temperature' => 0.5,
            'max_tokens' => 30,
        ]);

        if (!$result['success']) {
            return $result;
        }

        return [
            'success' => true,
            'keyword' => $this->limit(trim(str_replace(['"', "'", '.'], '', $result['content'])), 50),
        ];
    }

    public function suggestKeywords(string $title, string $content, string $locale = 'en'): array
    {
        if (!$this->enabled()) {
            return ['success' => false, 'error' => __('AI is not configured.')];
        }

        $content = $this->cleanContent($content);
        $language = $this->languageName($locale);

        if (empty($title) && empty($content)) {
            return ['success' => false, 'error' => __('Title or content is empty.')];
        }

        $prompt = <<<PROMPT
Analyze the following content and suggest 8-10 SEO keywords / key phrases that best represent it.

Language: {$language}

Title: {$title}

Content:
{$content}

Return ONLY a valid JSON object with this exact structure (no markdown, no code fences, no explanation):
{
    "keywords": [
        {
            "keyword": "example keyword phrase",
            "intent": "informational|commercial|transactional|navigational",
            "relevance": 95
        }
    ]
}

Rules:
- All keywords must be in {$language}
- 2-4 words per keyword
- Sort by relevance (highest first)
- relevance is 0-100
- No duplicates
- First keyword is the primary suggestion
PROMPT;

        $messages = [
            ['role' => 'system', 'content' => 'You are an SEO keyword research expert. Always respond with valid JSON only.'],
            ['role' => 'user', 'content' => $prompt],
        ];

        $chatOptions = [
            'temperature' => 0.6,
            'max_tokens' => 1500,
            'response_format' => ['type' => 'json_object'],
        ];

        $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);

        if (empty($result['success']) && stripos((string) ($result['error'] ?? ''), 'response_format') !== false) {
            unset($chatOptions['response_format']);
            $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);
        }

        if (empty($result['success'])) {
            return $result;
        }

        $parsed = $this->parseJson($result['content']);

        if (!$parsed || !isset($parsed['keywords']) || !is_array($parsed['keywords'])) {
            return [
                'success' => false,
                'error' => __('AI returned invalid JSON. Please try again.'),
                'raw' => $result['content'],
            ];
        }

        $keywords = [];
        $seen = [];

        foreach ($parsed['keywords'] as $kw) {
            if (!is_array($kw)) {
                continue;
            }

            $kwText = trim((string) ($kw['keyword'] ?? ''));

            if ($kwText === '') {
                continue;
            }

            $lower = mb_strtolower($kwText);

            if (isset($seen[$lower])) {
                continue;
            }
            $seen[$lower] = true;

            $intent = $kw['intent'] ?? 'informational';
            if (!in_array($intent, ['informational', 'commercial', 'transactional', 'navigational'], true)) {
                $intent = 'informational';
            }

            $keywords[] = [
                'keyword' => $this->limit($kwText, 100),
                'intent' => $intent,
                'relevance' => max(0, min(100, (int) ($kw['relevance'] ?? 50))),
            ];
        }

        usort($keywords, fn($a, $b) => $b['relevance'] <=> $a['relevance']);

        return [
            'success' => true,
            'keywords' => array_slice($keywords, 0, 10),
            'usage' => $result['usage'] ?? [],
            'model' => $result['model'] ?? null,
        ];
    }

    public function suggestInternalLinks(string $title, string $content, array $availablePosts, string $locale = 'en'): array
    {
        if (!$this->enabled()) {
            return ['success' => false, 'error' => __('AI is not configured.')];
        }

        $content = $this->cleanContent($content);
        $language = $this->languageName($locale);

        if (empty($title) && empty($content)) {
            return ['success' => false, 'error' => __('Title or content is empty.')];
        }

        if (empty($availablePosts)) {
            return ['success' => false, 'error' => __('No posts/pages available to link to.')];
        }

        $candidates = [];
        foreach (array_slice($availablePosts, 0, 100) as $p) {
            $candidates[] = '- ' . ($p['title'] ?? 'Untitled') . ' (' . ($p['url'] ?? '') . ')';
        }
        $candidatesBlock = implode("\n", $candidates);

        $prompt = <<<PROMPT
Analyze the following content and suggest 3-5 INTERNAL LINKS from the available site pages that would be relevant and useful to add as hyperlinks within the content.

Language: {$language}

Title: {$title}

Content:
{$content}

Available pages on the site:
{$candidatesBlock}

Return ONLY a valid JSON object with this exact structure (no markdown, no code fences, no explanation):
{
    "links": [
        {
            "url": "https://example.com/blog/post-slug",
            "anchor_text": "short phrase to use as link text",
            "reason": "why this link is relevant",
            "position_hint": "where in the content it fits best (short phrase)"
        }
    ]
}

Rules:
- Only use URLs from the available list above (do not invent URLs)
- anchor_text must be 2-6 words and natural in {$language}
- reason is one short sentence in English
- position_hint is a short phrase in English describing where it fits (e.g. "after first paragraph", "in conclusion section")
- Sort by relevance (best first)
- 3-5 links max
PROMPT;

        $messages = [
            ['role' => 'system', 'content' => 'You are an SEO internal linking expert. Always respond with valid JSON only.'],
            ['role' => 'user', 'content' => $prompt],
        ];

        $chatOptions = [
            'temperature' => 0.5,
            'max_tokens' => 1500,
            'response_format' => ['type' => 'json_object'],
        ];

        $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);

        if (empty($result['success']) && stripos((string) ($result['error'] ?? ''), 'response_format') !== false) {
            unset($chatOptions['response_format']);
            $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);
        }

        if (empty($result['success'])) {
            return $result;
        }

        $parsed = $this->parseJson($result['content']);

        if (!$parsed || !isset($parsed['links']) || !is_array($parsed['links'])) {
            return [
                'success' => false,
                'error' => __('AI returned invalid JSON. Please try again.'),
                'raw' => $result['content'],
            ];
        }

        $validUrls = [];
        foreach ($availablePosts as $p) {
            if (!empty($p['url'])) {
                $validUrls[] = rtrim((string) $p['url'], '/');
            }
        }

        $links = [];

        foreach ($parsed['links'] as $link) {
            if (!is_array($link)) {
                continue;
            }

            $url = trim((string) ($link['url'] ?? ''));
            $anchor = trim((string) ($link['anchor_text'] ?? ''));

            if ($url === '' || $anchor === '') {
                continue;
            }

            $normalizedUrl = rtrim($url, '/');
            if (!in_array($normalizedUrl, $validUrls, true)) {
                continue;
            }

            $links[] = [
                'url' => $url,
                'anchor_text' => $this->limit($anchor, 100),
                'reason' => $this->limit(trim((string) ($link['reason'] ?? '')), 200),
                'position_hint' => $this->limit(trim((string) ($link['position_hint'] ?? '')), 100),
            ];
        }

        return [
            'success' => true,
            'links' => array_slice($links, 0, 5),
            'usage' => $result['usage'] ?? [],
            'model' => $result['model'] ?? null,
        ];
    }

    public function rewriteDescription(string $title, string $content, string $locale = 'en'): array
    {
        if (!$this->enabled()) {
            return ['success' => false, 'error' => __('AI is not configured.')];
        }

        $content = $this->cleanContent($content);
        $language = $this->languageName($locale);

        if (empty($title) && empty($content)) {
            return ['success' => false, 'error' => __('Title or content is empty.')];
        }

        $prompt = <<<PROMPT
Write THREE meta descriptions in {$language} for the following content, each in a different tone.

Title: {$title}

Content:
{$content}

Return ONLY a valid JSON object with this exact structure (no markdown, no code fences, no explanation):
{
    "descriptions": [
        {
            "tone": "professional",
            "text": "150-160 characters, formal and trustworthy"
        },
        {
            "tone": "friendly",
            "text": "150-160 characters, warm and conversational"
        },
        {
            "tone": "urgent",
            "text": "150-160 characters, action-driven and FOMO"
        }
    ]
}

Rules:
- All text in {$language}
- Each description 150-160 characters
- Include the main keyword naturally
- No quotes around the text
- Escape any internal quotes properly
PROMPT;

        $messages = [
            ['role' => 'system', 'content' => 'You are an SEO copywriter. Always respond with valid JSON only.'],
            ['role' => 'user', 'content' => $prompt],
        ];

        $chatOptions = [
            'temperature' => 0.8,
            'max_tokens' => 1500,
            'response_format' => ['type' => 'json_object'],
        ];

        $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);

        if (empty($result['success']) && stripos((string) ($result['error'] ?? ''), 'response_format') !== false) {
            unset($chatOptions['response_format']);
            $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);
        }

        if (empty($result['success'])) {
            return $result;
        }

        $parsed = $this->parseJson($result['content']);

        if (!$parsed || !isset($parsed['descriptions']) || !is_array($parsed['descriptions'])) {
            return [
                'success' => false,
                'error' => __('AI returned invalid JSON. Please try again.'),
                'raw' => $result['content'],
            ];
        }

        $descriptions = [];

        foreach ($parsed['descriptions'] as $item) {
            if (!is_array($item)) {
                continue;
            }

            $text = trim((string) ($item['text'] ?? ''));
            $tone = (string) ($item['tone'] ?? '');

            if ($text === '') {
                continue;
            }

            if (!in_array($tone, ['professional', 'friendly', 'urgent'], true)) {
                $tone = 'professional';
            }

            $descriptions[] = [
                'tone' => $tone,
                'text' => $this->limit($text, 180),
            ];
        }

        return [
            'success' => true,
            'descriptions' => $descriptions,
            'usage' => $result['usage'] ?? [],
            'model' => $result['model'] ?? null,
        ];
    }

    public function suggestSchema(string $title, string $content, string $locale = 'en'): array
    {
        if (!$this->enabled()) {
            return ['success' => false, 'error' => __('AI is not configured.')];
        }

        $content = $this->cleanContent($content);

        if (empty($title) && empty($content)) {
            return ['success' => false, 'error' => __('Title or content is empty.')];
        }

        $allowed = ['Article', 'BlogPosting', 'WebPage', 'AboutPage', 'ContactPage', 'FAQPage', 'Product', 'NewsArticle'];
        $allowedList = implode(', ', $allowed);

        $prompt = <<<PROMPT
Analyze the following content and determine the most appropriate Schema.org type for structured data markup.

Title: {$title}

Content:
{$content}

Return ONLY a valid JSON object with this exact structure (no markdown, no code fences, no explanation):
{
    "schema_type": "Article",
    "reason": "short explanation why this type fits best",
    "confidence": 85
}

Rules:
- schema_type MUST be one of: {$allowedList}
- reason is one short sentence in English
- confidence is 0-100
- Choose the SINGLE best matching type
PROMPT;

        $messages = [
            ['role' => 'system', 'content' => 'You are an SEO structured data expert. Always respond with valid JSON only.'],
            ['role' => 'user', 'content' => $prompt],
        ];

        $chatOptions = [
            'temperature' => 0.3,
            'max_tokens' => 500,
            'response_format' => ['type' => 'json_object'],
        ];

        $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);

        if (empty($result['success']) && stripos((string) ($result['error'] ?? ''), 'response_format') !== false) {
            unset($chatOptions['response_format']);
            $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);
        }

        if (empty($result['success'])) {
            return $result;
        }

        $parsed = $this->parseJson($result['content']);

        if (!$parsed || !isset($parsed['schema_type'])) {
            return [
                'success' => false,
                'error' => __('AI returned invalid JSON. Please try again.'),
                'raw' => $result['content'],
            ];
        }

        $schemaType = (string) $parsed['schema_type'];

        if (!in_array($schemaType, $allowed, true)) {
            $schemaType = 'Article';
        }

        return [
            'success' => true,
            'schema_type' => $schemaType,
            'reason' => $this->limit(trim((string) ($parsed['reason'] ?? '')), 200),
            'confidence' => max(0, min(100, (int) ($parsed['confidence'] ?? 70))),
            'usage' => $result['usage'] ?? [],
            'model' => $result['model'] ?? null,
        ];
    }

    public function generateAltText(string $imageContext, string $title = '', string $locale = 'en'): array
    {
        if (!$this->enabled()) {
            return ['success' => false, 'error' => __('AI is not configured.')];
        }

        $imageContext = trim($imageContext);
        $language = $this->languageName($locale);

        if (empty($imageContext) && empty($title)) {
            return ['success' => false, 'error' => __('Image context and title are empty.')];
        }

        $prompt = <<<PROMPT
Generate a concise, descriptive alt text for an image based on the following context.

Language: {$language}

Page title: {$title}

Image context / description:
{$imageContext}

Return ONLY a valid JSON object with this exact structure (no markdown, no code fences, no explanation):
{
    "alt_text": "descriptive alt text, 60-125 characters",
    "decorative": false
}

Rules:
- alt_text in {$language}
- 60-125 characters, concise but descriptive
- Describe what the image visually shows (based on the context)
- Do NOT start with "Image of" or "Picture of" or "Photo of"
- Set "decorative" to true ONLY if the image is purely decorative (background pattern, shape, icon without meaning) — then alt_text should be empty string
PROMPT;

        $messages = [
            ['role' => 'system', 'content' => 'You are a web accessibility and SEO expert. Always respond with valid JSON only.'],
            ['role' => 'user', 'content' => $prompt],
        ];

        $chatOptions = [
            'temperature' => 0.5,
            'max_tokens' => 300,
            'response_format' => ['type' => 'json_object'],
        ];

        $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);

        if (empty($result['success']) && stripos((string) ($result['error'] ?? ''), 'response_format') !== false) {
            unset($chatOptions['response_format']);
            $result = $this->ai->chat($messages, $this->getModel(), $chatOptions);
        }

        if (empty($result['success'])) {
            return $result;
        }

        $parsed = $this->parseJson($result['content']);

        if (!$parsed) {
            return [
                'success' => false,
                'error' => __('AI returned invalid JSON. Please try again.'),
                'raw' => $result['content'],
            ];
        }

        $decorative = (bool) ($parsed['decorative'] ?? false);
        $altText = $decorative ? '' : $this->limit(trim((string) ($parsed['alt_text'] ?? '')), 150);

        return [
            'success' => true,
            'alt_text' => $altText,
            'decorative' => $decorative,
            'usage' => $result['usage'] ?? [],
            'model' => $result['model'] ?? null,
        ];
    }

    protected function getModel(): string
    {
        return rj_get_option('ai_seo_model')
            ?: rj_get_option('ai_default_model', 'google/gemini-2.0-flash-exp:free');
    }

    protected function cleanContent(string $content): string
    {
        $content = strip_tags($content);
        $content = preg_replace('/\s+/', ' ', $content);
        $content = trim($content);

        if (mb_strlen($content) > 3000) {
            $content = mb_substr($content, 0, 3000) . '...';
        }

        return $content;
    }

    protected function languageName(string $locale): string
    {
        $map = [
            'az' => 'Azerbaijani',
            'en' => 'English',
            'ru' => 'Russian',
            'tr' => 'Turkish',
            'fr' => 'French',
            'de' => 'German',
            'es' => 'Spanish',
            'it' => 'Italian',
            'ar' => 'Arabic',
            'zh' => 'Chinese',
            'ja' => 'Japanese',
        ];

        return $map[$locale] ?? 'English';
    }

    protected function parseJson(string $raw): ?array
    {
        $raw = trim($raw);

        if (preg_match('/```(?:json)?\s*(.+?)\s*```/s', $raw, $m)) {
            $raw = trim($m[1]);
        }

        $start = strpos($raw, '{');
        $end = strrpos($raw, '}');

        if ($start !== false && $end !== false && $end > $start) {
            $json = substr($raw, $start, $end - $start + 1);
            $decoded = json_decode($json, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        $decoded = json_decode($raw, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        return null;
    }

    protected function limit(string $value, int $max): string
    {
        $value = trim($value);

        if (mb_strlen($value) <= $max) {
            return $value;
        }

        return mb_substr($value, 0, $max);
    }
}