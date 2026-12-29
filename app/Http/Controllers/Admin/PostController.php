<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostType;
use App\Models\Tag;
use App\Models\Template;
use App\Services\AiSeoService;
use App\Services\AiAgentService;
use App\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class PostController extends Controller
{
    protected PostService $service;

    public function __construct(PostService $service)
    {
        $this->service = $service;
    }

    protected function editRedirect(Post $post)
    {
        $route = $post->type === 'page' ? 'admin.pages.edit' : 'admin.posts.edit';
        if (!Route::has($route)) {
            $route = 'admin.posts.edit';
        }
        return redirect()->route($route, $post);
    }

    protected function indexRedirect(Post $post)
    {
        $route = $post->type === 'page' ? 'admin.pages.index' : 'admin.posts.index';
        if (!Route::has($route)) {
            return redirect()->route('admin.posts.index', ['type' => $post->type]);
        }
        return redirect()->route($route);
    }

    protected function editRouteUrl(Post $post, array $extra = []): string
    {
        $route = $post->type === 'page' ? 'admin.pages.edit' : 'admin.posts.edit';
        if (!Route::has($route)) {
            $route = 'admin.posts.edit';
        }
        return route($route, array_merge([$post], $extra));
    }

    protected function isUnsupportedBuilderDevice(Request $request): bool
    {
        $ua = (string) $request->userAgent();

        return (bool) preg_match('/Android|iPhone|iPad|iPod|Mobi|Tablet|Silk|Kindle|PlayBook/i', $ua);
    }

    protected function builderBlockedMessage(): string
    {
        return __('RJ Builder is not supported on this device. Please use a PC or laptop to open the builder.');
    }

    protected function shouldBlockBuilder(Request $request): bool
    {
        if ($request->boolean('builder_blocked')) {
            return true;
        }

        return $request->input('open_builder') === '1' && $this->isUnsupportedBuilderDevice($request);
    }

    public function index(Request $request)
    {
        $type = $request->input('type') ?? $request->route()->defaults['type'] ?? 'post';

        $query = Post::with(['author', 'categories', 'tags', 'translations'])
            ->where('type', $type)
            ->orderByDesc('created_at');

        $status = $request->input('status', 'all');

        if ($status !== 'all') {
            $query->where('status', $status);
        } else {
            $query->where('status', '!=', 'trash');
        }

        if ($categoryId = $request->input('category')) {
            $query->whereHas('categories', fn($q) => $q->where('rj_categories.id', (int) $categoryId));
        }

        if ($tagId = $request->input('tag')) {
            $query->whereHas('tags', fn($q) => $q->where('rj_tags.id', (int) $tagId));
        }

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        $posts = $query->paginate(20)->withQueryString();

        $counts = [
            'all' => Post::where('type', $type)->count(),
            'published' => Post::where('type', $type)->where('status', 'published')->count(),
            'draft' => Post::where('type', $type)->where('status', 'draft')->count(),
            'scheduled' => Post::where('type', $type)->where('status', 'scheduled')->count(),
            'trash' => Post::where('type', $type)->where('status', 'trash')->count(),
        ];

        $categories = Category::with('translations')->ordered()->get()->sortBy('name')->values();
        $tags = Tag::with('translations')->ordered()->get()->sortBy('name')->values();
        $postTypes = PostType::active()->ordered()->get();

        $locales = rj_frontend_locales();
        $baseLocale = config('app.base_locale');

        return view('admin.posts.index', compact('posts', 'counts', 'categories', 'tags', 'type', 'status', 'postTypes', 'locales', 'baseLocale'));
    }

    public function create(Request $request)
    {
        $type = $request->input('type') ?? $request->route()->defaults['type'] ?? 'post';

        $post = new Post([
            'type' => $type,
            'allow_comments' => true,
            'edit_mode' => $type === 'page' ? 'builder' : 'classic',
        ]);

        $post->status = 'draft';

        $categories = Category::with('translations')->ordered()->get()->sortBy('name')->values();
        $tags = Tag::with('translations')->ordered()->get()->sortBy('name')->values();
        $templates = Template::where('type', 'page')->published()->orderBy('name')->get();

        $locales = rj_frontend_locales();
        $baseLocale = config('app.base_locale');
        $themeTemplates = $this->resolveThemeTemplates();

        return view('admin.posts.create', compact('post', 'type', 'categories', 'tags', 'templates', 'locales', 'baseLocale', 'themeTemplates'));
    }

    public function store(Request $request)
    {
        if (empty($request->title) && $request->has('translations')) {
            $translations = $request->input('translations');
            if (is_array($translations)) {
                foreach ($translations as $loc => $data) {
                    if (!empty($data['title'])) {
                        $request->merge(['title' => $data['title']]);
                        break;
                    }
                }
            }
        }

        $blocked = $this->shouldBlockBuilder($request);

        if ($blocked) {
            $request->merge(['status' => 'draft', 'open_builder' => '0']);
        }

        $validated = $request->validate($this->rules());

        if ($blocked) {
            $validated['status'] = 'draft';
        }

        $post = $this->service->create($validated, $request);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'post' => $post]);
        }

        if ($blocked) {
            return $this->editRedirect($post)
                ->with('success', __('Post created.'))
                ->with('warning', $this->builderBlockedMessage());
        }

        if ($request->input('open_builder') === '1') {
            $buildRoute = $post->type === 'page' && Route::has('admin.pages.build')
                ? 'admin.pages.build'
                : 'admin.posts.build';

            return redirect()
                ->route($buildRoute, $post)
                ->with('success', __('Post created. Start building!'));
        }

        return $this->editRedirect($post)->with('success', __('Post created.'));
    }

    public function show(Post $post)
    {
        $post->load(['author', 'categories', 'tags', 'translations', 'template']);

        return view('admin.posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $post->load(['categories', 'tags', 'translations']);

        $categories = Category::with('translations')->ordered()->get()->sortBy('name')->values();
        $tags = Tag::with('translations')->ordered()->get()->sortBy('name')->values();
        $templates = Template::where('type', 'page')->published()->orderBy('name')->get();

        $locales = rj_frontend_locales();
        $baseLocale = config('app.base_locale');
        $themeTemplates = $this->resolveThemeTemplates();

        return view('admin.posts.edit', compact('post', 'categories', 'tags', 'templates', 'locales', 'baseLocale', 'themeTemplates'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate($this->rules($post));

        $post = $this->service->update($post, $validated, $request);

        $post->refresh();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'post' => $post]);
        }

        if ($request->input('open_builder') === '1') {
            if ($this->isUnsupportedBuilderDevice($request)) {
                return $this->editRedirect($post)
                    ->with('success', __('Post saved.'))
                    ->with('warning', $this->builderBlockedMessage());
            }

            $buildRoute = $post->type === 'page' && Route::has('admin.pages.build')
                ? 'admin.pages.build'
                : 'admin.posts.build';

            return redirect()
                ->route($buildRoute, $post)
                ->with('success', __('Post saved. Start building!'));
        }

        return $this->editRedirect($post)->with('success', __('Post saved.'));
    }

    public function quickEdit(Request $request, Post $post)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,published,scheduled',
            'title' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255',
            'translations' => 'nullable|array',
            'translations.*.title' => 'nullable|string|max:255',
            'translations.*.slug' => 'nullable|string|max:255',
        ]);

        $baseLocale = config('app.base_locale', 'en');

        if (isset($validated['title'])) {
            $post->title = $validated['title'];
        }
        if (!empty($validated['slug'])) {
            $post->slug = Str::slug($validated['slug']);
        }
        $post->status = $validated['status'];
        $post->save();

        foreach ($validated['translations'] ?? [] as $locale => $trans) {
            if ($locale === $baseLocale) {
                continue;
            }

            $post->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'title' => $trans['title'] ?? null,
                    'slug' => !empty($trans['slug']) ? Str::slug($trans['slug']) : null,
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => __('Post updated.'),
        ]);
    }

    public function destroy(Post $post)
    {
        $this->service->delete($post);

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return $this->indexRedirect($post)->with('success', __('Post deleted.'));
    }

    public function duplicate(Post $post)
    {
        $copy = $this->service->duplicate($post);

        return $this->editRedirect($copy)->with('success', __('Post duplicated.'));
    }

    public function publish(Post $post)
    {
        $this->service->publish($post);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'status' => 'published']);
        }

        return back()->with('success', __('Post published.'));
    }

    public function unpublish(Post $post)
    {
        $this->service->unpublish($post);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'status' => 'draft']);
        }

        return back()->with('success', __('Post unpublished.'));
    }

    public function trash(Post $post)
    {
        $this->service->trash($post);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'status' => 'trash']);
        }

        return back()->with('success', __('Post moved to trash.'));
    }

    public function restore(Post $post)
    {
        $this->service->restore($post);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'status' => 'draft']);
        }

        return back()->with('success', __('Post restored.'));
    }

    public function bulk(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:rj_posts,id',
            'action' => 'required|in:publish,draft,trash,delete,sticky,unsticky',
        ]);

        $count = $this->service->bulkAction($validated['ids'], $validated['action']);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'count' => $count,
                'message' => __(':n item(s) updated.', ['n' => $count]),
            ]);
        }

        return back()->with('success', __(':n item(s) updated.', ['n' => $count]));
    }

    public function build(Request $request, Post $post)
    {
        if ($this->isUnsupportedBuilderDevice($request)) {
            return $this->editRedirect($post)->with('warning', $this->builderBlockedMessage());
        }

        $baseLocale = config('app.base_locale');
        $activeLocale = $request->input('locale', $baseLocale);

        $rawBlocks = $post->getRawOriginal('blocks');
        $baseBlocksData = is_string($rawBlocks) ? json_decode($rawBlocks, true) : ($rawBlocks ?? []);
        $baseBlocks = is_array($baseBlocksData) ? ($baseBlocksData['blocks'] ?? []) : [];

        $activeBlocks = $baseBlocks;

        if ($activeLocale !== $baseLocale) {
            $translation = $post->translations()->where('locale', $activeLocale)->first();
            $transBlocks = $translation ? $translation->blocks : null;
            if (is_array($transBlocks) && !empty($transBlocks['blocks'])) {
                $activeBlocks = $transBlocks['blocks'];
            }
        }

        $viewUrl = null;
        if ($post->status === 'published' && $post->slug) {
            $viewUrl = $post->type === 'page'
                ? url('/' . $activeLocale . '/' . $post->slug)
                : url('/' . $activeLocale . '/blog/' . $post->slug);
        }

        $locales = rj_frontend_locales();
        $defaultLocale = in_array($baseLocale, $locales) ? $baseLocale : ($locales[0] ?? $baseLocale);

        $updateRoute = $post->type === 'page' && Route::has('admin.pages.blocks')
            ? 'admin.pages.blocks'
            : 'admin.posts.blocks';

        $backUrl = $this->editRouteUrl($post);

        $builder = [
            'entityType' => 'post',
            'entityId' => $post->id,
            'id' => $post->id,
            'slug' => $post->slug,
            'name' => $post->title ?: __('Untitled'),
            'subtitle' => $post->typeLabel(),
            'templateType' => 'page',
            'baseBlocks' => $baseBlocks,
            'activeBlocks' => $activeBlocks,
            'updateUrl' => route($updateRoute, $post),
            'backUrl' => $backUrl,
            'viewUrl' => $viewUrl,
            'previewUrl' => route('frontend.preview.post', $post),
            'status' => $post->status,
            'locales' => $locales,
            'baseLocale' => $baseLocale,
            'activeLocale' => $activeLocale,
            'defaultLocale' => $defaultLocale,
        ];

        return view('rjbuilder.edit', compact('builder'));
    }

    public function updateBlocks(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|array',
            'content.blocks' => 'present|array',
            'locale' => 'nullable|string'
        ]);

        $locale = $request->input('locale', config('app.base_locale'));
        $content = $validated['content'];

        if ($locale === config('app.base_locale')) {
            $post->update([
                'blocks' => $content,
                'edit_mode' => 'builder',
            ]);
        } else {
            $translation = $post->translations()->firstOrNew(['locale' => $locale]);
            $translation->blocks = $content;
            $translation->save();

            $post->update(['edit_mode' => 'builder']);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('Post blocks saved.'),
                'blocks_count' => count($validated['content']['blocks'] ?? []),
            ]);
        }

        return back()->with('success', __('Post blocks saved.'));
    }

    public function aiGenerateSeo(Request $request, AiSeoService $seo)
    {
        $title = (string) $request->input('title', '');
        $content = (string) $request->input('content', '');
        $locale = (string) $request->input('locale', config('app.locale'));
        $postId = $request->input('post_id');

        if ($postId) {
            $post = Post::find($postId);
            if ($post && empty(trim(strip_tags($content)))) {
                $content = $this->resolvePostContent($post, $locale);
            }
        }

        if ($title === '') {
            return response()->json(['success' => false, 'message' => __('Title is required.')]);
        }

        $result = $seo->generateMeta($title, $content, $locale);

        if (!($result['success'] ?? false)) {
            return response()->json([
                'success' => false,
                'message' => $result['error'] ?? __('AI failed to generate SEO data. Please try again.'),
            ]);
        }

        $data = $result['data'] ?? [];

        return response()->json([
            'success' => true,
            'seo_title' => $data['seo_title'] ?? '',
            'seo_description' => $data['seo_description'] ?? '',
            'focus_keyword' => $data['focus_keyword'] ?? '',
        ]);
    }

    public function analyzeSeo(Request $request, Post $post)
    {
        $locale = $request->input('locale', app()->getLocale());
        $baseLocale = config('app.base_locale');
        $translation = $post->translations->firstWhere('locale', $locale);

        $title = $locale === $baseLocale
            ? (string) $post->getRawOriginal('title')
            : (string) ($translation?->title ?? '');

        $seoTitle = (string) ($translation?->seo_title ?? ($locale === $baseLocale ? (string) $post->getRawOriginal('title') : ''));
        $seoDescription = (string) ($translation?->seo_description ?? ($locale === $baseLocale ? (string) $post->getRawOriginal('excerpt') : ''));
        $focusKeyword = (string) ($translation?->focus_keyword ?? '');
        $content = $this->resolvePostContent($post, $locale);

        $service = app(AiSeoService::class);

        $aiResult = $service->analyzeSeo($title, $content, [
            'seo_title' => $seoTitle,
            'seo_description' => $seoDescription,
            'focus_keyword' => $focusKeyword,
            'slug' => (string) $post->slug,
        ], $locale);

        if ($aiResult['success'] ?? false) {
            return response()->json([
                'success' => true,
                'score' => $aiResult['score'],
                'level' => $aiResult['level'],
                'issues' => $aiResult['issues'],
                'suggestions' => $aiResult['suggestions'],
                'source' => 'ai',
            ]);
        }

        $score = 0;
        $issues = [];

        if (empty($seoTitle)) {
            $issues[] = __('SEO title is missing.');
        } else {
            $len = mb_strlen($seoTitle);
            if ($len >= 40 && $len <= 65) {
                $score += 20;
            } elseif ($len < 40) {
                $score += 10;
                $issues[] = __('SEO title is too short (:n chars, aim for 50-60).', ['n' => $len]);
            } else {
                $score += 10;
                $issues[] = __('SEO title is too long (:n chars, aim for 50-60).', ['n' => $len]);
            }
        }

        if (empty($seoDescription)) {
            $issues[] = __('SEO description is missing.');
        } else {
            $len = mb_strlen($seoDescription);
            if ($len >= 140 && $len <= 165) {
                $score += 20;
            } elseif ($len < 140) {
                $score += 10;
                $issues[] = __('SEO description is too short (:n chars, aim for 150-160).', ['n' => $len]);
            } else {
                $score += 10;
                $issues[] = __('SEO description is too long (:n chars, aim for 150-160).', ['n' => $len]);
            }
        }

        if (empty($focusKeyword)) {
            $issues[] = __('Focus keyword is not set.');
        } else {
            $score += 15;

            $inTitle = !empty($seoTitle) && stripos($seoTitle, $focusKeyword) !== false;
            $inContent = !empty($content) && stripos($content, $focusKeyword) !== false;

            if ($inTitle) {
                $score += 10;
            } else {
                $issues[] = __('Focus keyword is not in the SEO title.');
            }

            if ($inContent) {
                $score += 15;
            } else {
                $issues[] = __('Focus keyword is not in the content.');
            }
        }

        if (!empty($content)) {
            $wordCount = str_word_count(strip_tags($content));

            if ($wordCount >= 300) {
                $score += 10;
            } elseif ($wordCount >= 150) {
                $score += 5;
                $issues[] = __('Content is short (:n words, aim for 300+).', ['n' => $wordCount]);
            } else {
                $issues[] = __('Content is very short (:n words, aim for 300+).', ['n' => $wordCount]);
            }

            if (preg_match('/<h[1-3]/i', $content)) {
                $score += 10;
            } else {
                $issues[] = __('No subheadings (H2/H3) found in content.');
            }
        }

        $score = min(100, $score);

        $level = 'bad';
        if ($score >= 80) {
            $level = 'good';
        } elseif ($score >= 50) {
            $level = 'warn';
        }

        if (empty($issues)) {
            $issues[] = __('Great job! No issues found.');
        }

        return response()->json([
            'success' => true,
            'score' => $score,
            'level' => $level,
            'issues' => $issues,
            'suggestions' => [],
            'source' => 'heuristic',
        ]);
    }

    public function aiGenerateMeta(Request $request, Post $post)
    {
        $locale = $request->input('locale', app()->getLocale());
        $translation = $post->translations->firstWhere('locale', $locale);

        $title = $locale === config('app.base_locale')
            ? $post->getRawOriginal('title')
            : ($translation?->title ?? '');

        $content = $this->resolvePostContent($post, $locale);

        $service = app(AiSeoService::class);

        $result = $service->generateMeta($title ?: '', $content, $locale, [
            'tone' => $request->input('tone', 'professional'),
        ]);

        return response()->json($result);
    }

    public function aiGenerateTitle(Request $request, Post $post)
    {
        $locale = $request->input('locale', app()->getLocale());
        $content = $this->resolvePostContent($post, $locale);

        $service = app(AiSeoService::class);

        return response()->json($service->generateTitle($content, $locale));
    }

    public function aiGenerateDescription(Request $request, Post $post)
    {
        $locale = $request->input('locale', app()->getLocale());
        $content = $this->resolvePostContent($post, $locale);

        $translation = $post->translations->firstWhere('locale', $locale);
        $title = $locale === config('app.base_locale')
            ? $post->getRawOriginal('title')
            : ($translation?->title ?? '');

        $service = app(AiSeoService::class);

        return response()->json($service->generateDescription($title ?: '', $content, $locale));
    }

    public function aiSuggestKeyword(Request $request, Post $post)
    {
        $locale = $request->input('locale', app()->getLocale());
        $content = $this->resolvePostContent($post, $locale);

        $translation = $post->translations->firstWhere('locale', $locale);
        $title = $locale === config('app.base_locale')
            ? $post->getRawOriginal('title')
            : ($translation?->title ?? '');

        $service = app(AiSeoService::class);

        return response()->json($service->suggestKeyword($title ?: '', $content, $locale));
    }

    public function aiSuggestKeywords(Request $request, Post $post)
    {
        $locale = $request->input('locale', app()->getLocale());
        $baseLocale = config('app.base_locale');
        $translation = $post->translations->firstWhere('locale', $locale);

        $title = $locale === $baseLocale
            ? (string) $post->getRawOriginal('title')
            : (string) ($translation?->title ?? '');

        $content = $this->resolvePostContent($post, $locale);

        $service = app(AiSeoService::class);

        return response()->json($service->suggestKeywords($title, $content, $locale));
    }

    public function aiSuggestInternalLinks(Request $request, Post $post)
    {
        $locale = $request->input('locale', app()->getLocale());
        $baseLocale = config('app.base_locale');
        $translation = $post->translations->firstWhere('locale', $locale);

        $title = $locale === $baseLocale
            ? (string) $post->getRawOriginal('title')
            : (string) ($translation?->title ?? '');

        $content = $this->resolvePostContent($post, $locale);

        $availablePosts = Post::query()
            ->where('status', 'published')
            ->where('id', '!=', $post->id)
            ->whereIn('type', ['post', 'page'])
            ->with('translations')
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get()
            ->map(function (Post $p) use ($locale, $baseLocale) {
                $t = $p->translations->firstWhere('locale', $locale);
                $pTitle = $locale === $baseLocale ? $p->title : ($t?->title ?? $p->title);
                $pSlug = $locale === $baseLocale ? $p->slug : ($t?->slug ?? $p->slug);
                $url = $p->type === 'page'
                    ? url('/' . $locale . '/' . $pSlug)
                    : url('/' . $locale . '/blog/' . $pSlug);
                return ['title' => (string) $pTitle, 'url' => $url];
            })
            ->values()
            ->toArray();

        $service = app(AiSeoService::class);

        return response()->json($service->suggestInternalLinks($title, $content, $availablePosts, $locale));
    }

    public function aiRewriteDescription(Request $request, Post $post)
    {
        $locale = $request->input('locale', app()->getLocale());
        $baseLocale = config('app.base_locale');
        $translation = $post->translations->firstWhere('locale', $locale);

        $title = $locale === $baseLocale
            ? (string) $post->getRawOriginal('title')
            : (string) ($translation?->title ?? '');

        $content = $this->resolvePostContent($post, $locale);

        $service = app(AiSeoService::class);

        return response()->json($service->rewriteDescription($title, $content, $locale));
    }

    public function aiSuggestSchema(Request $request, Post $post)
    {
        $locale = $request->input('locale', app()->getLocale());
        $baseLocale = config('app.base_locale');
        $translation = $post->translations->firstWhere('locale', $locale);

        $title = $locale === $baseLocale
            ? (string) $post->getRawOriginal('title')
            : (string) ($translation?->title ?? '');

        $content = $this->resolvePostContent($post, $locale);

        $service = app(AiSeoService::class);

        return response()->json($service->suggestSchema($title, $content, $locale));
    }

    public function aiGenerateAltText(Request $request, Post $post)
    {
        $locale = $request->input('locale', app()->getLocale());
        $baseLocale = config('app.base_locale');
        $translation = $post->translations->firstWhere('locale', $locale);

        $title = $locale === $baseLocale
            ? (string) $post->getRawOriginal('title')
            : (string) ($translation?->title ?? '');

        $excerpt = $locale === $baseLocale
            ? (string) $post->getRawOriginal('excerpt')
            : (string) ($translation?->excerpt ?? '');

        $context = trim($excerpt);
        if ($context === '') {
            $context = trim(strip_tags($this->resolvePostContent($post, $locale)));
        }

        if (!empty($post->featured_image)) {
            $context = trim($context . ' ' . basename((string) $post->featured_image));
        }

        $service = app(AiSeoService::class);

        return response()->json($service->generateAltText($context, $title, $locale));
    }

    protected function resolvePostContent(Post $post, string $locale): string
    {
        $translation = $post->translations->firstWhere('locale', $locale);

        $content = $locale === config('app.base_locale')
            ? (string) $post->getRawOriginal('content')
            : (string) ($translation?->content ?? '');

        if (empty($content) && $post->hasBlocks()) {
            $content = $this->extractTextFromBlocks($post->blocks['blocks'] ?? []);
        }

        return $content;
    }

    protected function extractTextFromBlocks(array $blocks): string
    {
        $out = [];

        foreach ($blocks as $block) {
            if (!is_array($block)) {
                continue;
            }

            $settings = $block['settings'] ?? [];

            foreach (['text', 'title', 'subtitle', 'description', 'content', 'label'] as $key) {
                if (!empty($settings[$key]) && is_string($settings[$key])) {
                    $out[] = $settings[$key];
                }
            }

            if (!empty($block['children']) && is_array($block['children'])) {
                $childText = $this->extractTextFromBlocks($block['children']);
                if ($childText !== '') {
                    $out[] = $childText;
                }
            }
        }

        return implode(' ', $out);
    }

    protected function rules(?Post $post = null): array
    {
        $slugPattern = '/^[\p{L}\p{N}\-_]+$/u';

        $rules = [
            'title' => 'nullable|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', 'regex:' . $slugPattern],
            'content' => 'nullable|string',
            'excerpt' => 'nullable|string',
            'featured_image' => 'nullable|string|max:500',
            'type' => 'nullable|string|max:50',
            'status' => 'nullable|in:draft,published,scheduled,trash',
            'is_sticky' => 'nullable|boolean',
            'allow_comments' => 'nullable|boolean',
            'template_id' => 'nullable|integer|exists:rj_templates,id',
            'categories' => 'nullable|array',
            'tags' => 'nullable|array',
            'translations' => 'nullable|array',
            'published_at' => 'nullable|date',
            'edit_mode' => 'nullable|in:builder,classic,theme',
            'theme_template' => 'nullable|string|max:100',
            'settings' => 'nullable|array',
        ];

        $locales = rj_frontend_locales();
        $baseLocale = config('app.base_locale');

        foreach ($locales as $locale) {
            if ($locale !== $baseLocale) {
                $rules["translations.{$locale}.title"] = 'nullable|string|max:255';
                $rules["translations.{$locale}.excerpt"] = 'nullable|string';
                $rules["translations.{$locale}.content"] = 'nullable|string';
                $rules["translations.{$locale}.slug"] = ['nullable', 'string', 'max:255', 'regex:' . $slugPattern];
            }

            $prefix = $locale === $baseLocale ? '' : "translations.{$locale}.";

            $rules["{$prefix}seo_title"] = 'nullable|string|max:255';
            $rules["{$prefix}seo_description"] = 'nullable|string|max:500';
            $rules["{$prefix}seo_image"] = 'nullable|string|max:500';
            $rules["{$prefix}focus_keyword"] = 'nullable|string|max:100';
            $rules["{$prefix}canonical_url"] = 'nullable|string|max:500';
            $rules["{$prefix}og_title"] = 'nullable|string|max:255';
            $rules["{$prefix}og_description"] = 'nullable|string|max:500';
            $rules["{$prefix}og_image"] = 'nullable|string|max:500';
            $rules["{$prefix}twitter_card"] = 'nullable|in:summary,summary_large_image,app,player';
            $rules["{$prefix}twitter_title"] = 'nullable|string|max:255';
            $rules["{$prefix}twitter_description"] = 'nullable|string|max:500';
            $rules["{$prefix}twitter_image"] = 'nullable|string|max:500';
            $rules["{$prefix}robots"] = 'nullable|string|max:50';
            $rules["{$prefix}schema_type"] = 'nullable|string|max:50';
        }

        return $rules;
    }

    protected function resolveThemeTemplates(): array
    {
        $theme = \App\Models\Theme::active();

        if (!$theme) {
            return [];
        }

        $metadata = $theme->metadata();

        return $metadata['custom_templates'] ?? [];
    }
}