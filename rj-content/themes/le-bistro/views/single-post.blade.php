@extends('le-bistro::layout')

@section('title', (isset($post) ? $post->title : __('Post')) . ' — ' . rj_get_option('site_name', config('app.name')))

@push('styles')
    <style>
        .rj-frontend-main { position: relative; isolation: isolate; }
        .rj-bg-video { position: absolute; top: 0; left: 0; width: 100%; height: 100vh; z-index: 0; pointer-events: none; }
        .rj-bg-video-inner { position: absolute; inset: 0; width: 100%; height: 100%; overflow: hidden; }
        .rj-bg-video-inner video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center center; filter: grayscale(0.2) brightness(0.9) blur(1px); }
        .rj-bg-video-tint { position: absolute; inset: 0; background: var(--rj-bg, #faf6f0); mix-blend-mode: normal; opacity: 0.8; }
        .rj-bg-video-fade { position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(250, 246, 240, 0.4) 0%, transparent 40%, var(--rj-bg, #faf6f0) 95%); z-index: 2; }

        .rj-single-container {
            position: relative; z-index: 1;
            max-width: var(--rj-container, 1200px);
            margin: 0 auto;
            padding: 64px 24px 96px;
        }

        .rj-single-header { text-align: center; margin-bottom: 48px; max-width: 900px; margin-left: auto; margin-right: auto; }
        .rj-single-breadcrumb { display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 14px; color: var(--rj-muted, #8b7355); margin-bottom: 24px; }
        .rj-single-breadcrumb a { color: var(--rj-muted, #8b7355); text-decoration: none; transition: color 0.2s; }
        .rj-single-breadcrumb a:hover { color: var(--rj-primary, #c9a961); }
        .rj-single-breadcrumb-sep { opacity: 0.5; }

        .rj-single-title { font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: clamp(32px, 5vw, 48px); line-height: 1.15; font-weight: 700; letter-spacing: -0.01em; margin: 0 0 24px; color: var(--rj-text, #2d2418); }

        .rj-single-meta { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 24px; font-size: 15px; color: var(--rj-muted, #8b7355); }
        .rj-single-meta-item { display: inline-flex; align-items: center; gap: 8px; }
        .rj-single-meta-item svg { width: 18px; height: 18px; opacity: 0.7; }
        .rj-single-meta-cat { display: inline-flex; padding: 4px 14px; border-radius: 999px; background: var(--rj-bg, #faf6f0); border: 1px solid var(--rj-border, #e8dcc4); color: var(--rj-text, #2d2418); font-size: 13px; font-weight: 500; text-decoration: none; transition: all 0.2s; }
        .rj-single-meta-cat:hover { background: var(--rj-primary, #c9a961); border-color: var(--rj-primary, #c9a961); color: #ffffff; }

        .rj-single-grid { display: grid; grid-template-columns: 1fr 360px; gap: 40px; align-items: start; }

        .rj-single-card { background: var(--rj-surface, #f5ede0); border: 1px solid var(--rj-border, #e8dcc4); border-radius: 24px; padding: 48px; box-shadow: 0 4px 20px rgba(45, 36, 24, 0.04); overflow: hidden; }

        .rj-single-hero { margin: 0 -48px 40px; border-radius: 0; overflow: hidden; }
        .rj-single-hero img { width: 100%; height: auto; display: block; max-height: 500px; object-fit: cover; }

        .rj-single-excerpt { font-size: 18px; line-height: 1.6; color: var(--rj-text, #2d2418); margin: 0 0 40px; padding-left: 20px; border-left: 3px solid var(--rj-primary, #c9a961); font-style: italic; }

        .rj-single-content { font-size: 17px; line-height: 1.75; color: var(--rj-text, #2d2418); }
        .rj-single-content > * { margin: 0 0 24px; }
        .rj-single-content > *:last-child { margin-bottom: 0; }
        .rj-single-content h2 { font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 28px; line-height: 1.25; margin: 48px 0 20px; letter-spacing: -0.01em; color: var(--rj-text, #2d2418); }
        .rj-single-content h3 { font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 22px; line-height: 1.3; margin: 36px 0 16px; letter-spacing: -0.01em; color: var(--rj-text, #2d2418); }
        .rj-single-content h4 { font-size: 18px; line-height: 1.4; margin: 28px 0 12px; color: var(--rj-text, #2d2418); }
        .rj-single-content p { color: var(--rj-text, #2d2418); }
        .rj-single-content a { color: var(--rj-primary, #c9a961); text-decoration: underline; text-decoration-color: rgba(201, 169, 97, 0.4); text-underline-offset: 3px; transition: text-decoration-color .15s; }
        .rj-single-content a:hover { text-decoration-color: var(--rj-primary, #c9a961); }
        .rj-single-content ul, .rj-single-content ol { padding-left: 28px; margin: 0 0 24px; }
        .rj-single-content li { margin: 0 0 8px; }
        .rj-single-content blockquote { margin: 32px 0; padding: 24px; background: var(--rj-bg, #faf6f0); border-left: 3px solid var(--rj-primary, #c9a961); border-radius: 0 16px 16px 0; color: var(--rj-text, #2d2418); font-style: italic; font-size: 18px; }
        .rj-single-content blockquote p:last-child { margin-bottom: 0; }
        .rj-single-content code { padding: 2px 8px; background: var(--rj-bg, #faf6f0); border: 1px solid var(--rj-border, #e8dcc4); border-radius: 6px; font-size: .9em; color: var(--rj-primary, #c9a961); font-family: ui-monospace, 'SF Mono', Menlo, monospace; }
        .rj-single-content pre { padding: 20px; background: var(--rj-bg, #faf6f0); border: 1px solid var(--rj-border, #e8dcc4); border-radius: 16px; overflow-x: auto; margin: 0 0 24px; }
        .rj-single-content pre code { padding: 0; background: none; border: 0; color: var(--rj-text, #2d2418); }
        .rj-single-content img { border-radius: 16px; margin: 8px 0; }
        .rj-single-content hr { border: 0; border-top: 1px solid var(--rj-border, #e8dcc4); margin: 48px 0; }

        .rj-single-tags { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 48px; padding-top: 32px; border-top: 1px solid var(--rj-border, #e8dcc4); }
        .rj-single-tag { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 999px; background: var(--rj-bg, #faf6f0); border: 1px solid var(--rj-border, #e8dcc4); color: var(--rj-muted, #8b7355); font-size: 14px; text-decoration: none; transition: all .15s; }
        .rj-single-tag:hover { border-color: var(--rj-primary, #c9a961); color: var(--rj-primary, #c9a961); background: rgba(201, 169, 97, 0.08); }

        .rj-single-nav { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 48px; padding-top: 32px; border-top: 1px solid var(--rj-border, #e8dcc4); }
        .rj-single-nav-item { display: flex; flex-direction: column; gap: 8px; padding: 24px; background: var(--rj-bg, #faf6f0); border: 1px solid var(--rj-border, #e8dcc4); border-radius: 16px; text-decoration: none; transition: all .18s; }
        .rj-single-nav-item:hover { border-color: var(--rj-primary, #c9a961); background: rgba(201, 169, 97, 0.08); }
        .rj-single-nav-item.rj-next { text-align: right; }
        .rj-single-nav-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--rj-muted, #8b7355); }
        .rj-single-nav-title { font-size: 16px; font-weight: 600; color: var(--rj-text, #2d2418); line-height: 1.4; }

        .rj-sidebar { display: flex; flex-direction: column; gap: 32px; }
        .rj-widget { background: var(--rj-surface, #f5ede0); border: 1px solid var(--rj-border, #e8dcc4); border-radius: 24px; padding: 32px; box-shadow: 0 4px 20px rgba(45, 36, 24, 0.04); }
        .rj-widget-title { position: relative; font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 22px; font-weight: 600; color: var(--rj-text, #2d2418); margin: 0 0 24px; padding-bottom: 16px; letter-spacing: -0.01em; }
        .rj-widget-title::after { content: ''; position: absolute; left: 0; bottom: 0; width: 40px; height: 2px; background: var(--rj-primary, #c9a961); }

        .rj-search-form { position: relative; display: flex; }
        .rj-search-input { width: 100%; padding: 14px 48px 14px 20px; background: var(--rj-bg, #faf6f0); border: 1px solid var(--rj-border, #e8dcc4); border-radius: 12px; color: var(--rj-text, #2d2418); font-size: 15px; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
        .rj-search-input::placeholder { color: var(--rj-muted, #8b7355); }
        .rj-search-input:focus { border-color: var(--rj-primary, #c9a961); box-shadow: 0 0 0 3px rgba(201, 169, 97, 0.15); }
        .rj-search-btn { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--rj-primary, #c9a961); cursor: pointer; padding: 8px; display: flex; }

        .rj-cat-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
        .rj-cat-list a { display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; background: var(--rj-bg, #faf6f0); border: 1px solid transparent; border-radius: 12px; color: var(--rj-text, #2d2418); text-decoration: none; font-size: 15px; font-weight: 500; transition: all 0.2s; }
        .rj-cat-list a:hover { border-color: var(--rj-primary, #c9a961); background: rgba(201, 169, 97, 0.08); color: var(--rj-primary, #c9a961); }
        .rj-cat-arrow { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.6; }

        .rj-recent-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 20px; }
        .rj-recent-item { display: flex; gap: 16px; align-items: center; }
        .rj-recent-thumb { width: 80px; height: 80px; border-radius: 12px; background: var(--rj-border, #e8dcc4); object-fit: cover; flex-shrink: 0; }
        .rj-recent-info { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
        .rj-recent-date { display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--rj-muted, #8b7355); }
        .rj-recent-date svg { width: 14px; height: 14px; }
        .rj-recent-title { font-size: 15px; font-weight: 600; color: var(--rj-text, #2d2418); text-decoration: none; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color 0.2s; }
        .rj-recent-title:hover { color: var(--rj-primary, #c9a961); }

        .rj-comments-wrap { margin-top: 64px; padding-top: 32px; border-top: 1px solid var(--rj-border, #e8dcc4); }
        .rj-comments-heading { font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 24px; font-weight: 600; color: var(--rj-text, #2d2418); margin: 0 0 32px; display: flex; align-items: center; gap: 12px; }
        .rj-comments-count { font-size: 14px; font-weight: 600; background: rgba(201, 169, 97, 0.15); color: var(--rj-primary, #c9a961); padding: 2px 12px; border-radius: 999px; }
        .rj-comment-item { display: flex; gap: 16px; margin-bottom: 24px; }
        .rj-comment-avatar { width: 48px; height: 48px; border-radius: 50%; overflow: hidden; flex-shrink: 0; border: 1px solid var(--rj-border, #e8dcc4); }
        .rj-comment-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .rj-comment-body { flex-grow: 1; background: var(--rj-bg, #faf6f0); border: 1px solid var(--rj-border, #e8dcc4); padding: 20px 24px; border-radius: 16px; border-top-left-radius: 4px; }
        .rj-comment-meta { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .rj-comment-author { font-weight: 600; color: var(--rj-text, #2d2418); font-size: 15px; }
        .rj-comment-date { font-size: 13px; color: var(--rj-muted, #8b7355); }
        .rj-comment-text { font-size: 15px; line-height: 1.6; color: var(--rj-text, #2d2418); margin: 0; }
        .rj-reply-toggle { cursor: pointer; color: var(--rj-primary, #c9a961); font-size: 13px; font-weight: 600; margin-top: 12px; display: inline-block; list-style: none; background: none; border: none; padding: 0; }
        .rj-reply-toggle::-webkit-details-marker { display: none; }
        .rj-reply-toggle:hover { text-decoration: underline; }
        .rj-comment-children { margin-top: 24px; margin-left: 48px; padding-left: 24px; border-left: 1px solid var(--rj-border, #e8dcc4); }
        .rj-comment-form-box { margin-top: 48px; background: var(--rj-bg, #faf6f0); border: 1px solid var(--rj-border, #e8dcc4); padding: 32px; border-radius: 24px; }
        .rj-comment-form-box h3 { font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 20px; font-weight: 600; color: var(--rj-text, #2d2418); margin: 0 0 24px; }
        .rj-form-group { margin-bottom: 20px; }
        .rj-form-label { display: block; font-size: 14px; color: var(--rj-text, #2d2418); margin-bottom: 8px; font-weight: 500; }
        .rj-form-input, .rj-form-textarea { width: 100%; padding: 14px 20px; background: #ffffff; border: 1px solid var(--rj-border, #e8dcc4); border-radius: 12px; color: var(--rj-text, #2d2418); font-size: 15px; font-family: inherit; outline: none; transition: border-color 0.2s, box-shadow 0.2s; box-sizing: border-box; }
        .rj-form-input:focus, .rj-form-textarea:focus { border-color: var(--rj-primary, #c9a961); box-shadow: 0 0 0 3px rgba(201, 169, 97, 0.15); }
        .rj-form-textarea { min-height: 120px; resize: vertical; }
        .rj-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .rj-submit-btn { background: var(--rj-primary, #c9a961); color: #ffffff; border: none; padding: 14px 32px; border-radius: 12px; font-size: 15px; font-weight: 600; cursor: pointer; transition: opacity 0.2s, transform 0.1s; }
        .rj-submit-btn:hover { opacity: 0.9; transform: translateY(-1px); }
        .rj-alert { padding: 16px 20px; border-radius: 12px; font-size: 14px; margin-bottom: 32px; border: 1px solid transparent; }
        .rj-alert-success { background: rgba(16, 185, 129, 0.1); color: #047857; border-color: rgba(16, 185, 129, 0.2); }
        .rj-alert-error { background: rgba(239, 68, 68, 0.1); color: #b91c1c; border-color: rgba(239, 68, 68, 0.2); }

        @media (max-width: 1200px) {
            .rj-single-grid { grid-template-columns: 1fr 320px; }
            .rj-single-card { padding: 32px; }
            .rj-single-hero { margin: 0 -32px 32px; }
            .rj-widget { padding: 28px; }
        }
        @media (max-width: 968px) {
            .rj-single-grid { grid-template-columns: 1fr; }
            .rj-single-header { margin-bottom: 32px; }
        }
        @media (max-width: 640px) {
            .rj-single-container { padding: 40px 20px 64px; }
            .rj-single-card { padding: 24px; border-radius: 20px; }
            .rj-single-hero { margin: 0 -24px 24px; }
            .rj-single-content { font-size: 16px; }
            .rj-single-content h2 { font-size: 24px; margin-top: 32px; }
            .rj-single-content h3 { font-size: 20px; margin-top: 24px; }
            .rj-single-nav { grid-template-columns: 1fr; }
            .rj-single-nav-item.rj-next { text-align: left; }
            .rj-widget-title { font-size: 20px; }
            .rj-comment-children { margin-left: 0; padding-left: 16px; }
            .rj-comment-form-box { padding: 24px; }
            .rj-form-row { grid-template-columns: 1fr; }
        }
    </style>
@endpush

@php
    $locale = app()->getLocale();
    $blogUrl = route('frontend.posts.index', ['locale' => $locale]);

    $showImage = filter_var(rj_theme_mod('show_featured_image', true, 'blog_single'), FILTER_VALIDATE_BOOLEAN);
    $showRelated = filter_var(rj_theme_mod('show_related_posts', true, 'blog_single'), FILTER_VALIDATE_BOOLEAN);

    $defaultBgVideo = 'https://raw.githubusercontent.com/rj-nexus/le-bistro/main/assets/video/background.mp4';
    $bgVideo = trim((string) rj_theme_mod('background_video', '', 'blog_single'));
    if ($bgVideo === '') {
        $bgVideo = $defaultBgVideo;
    }

    try {
        $sidebarCategories = \App\Models\Category::take(10)->get();
        $sidebarRecent = \App\Models\Post::where('type', 'post')->where('status', 'published')->where('id', '!=', $post->id)->orderByDesc('published_at')->take(5)->get();
        $sidebarTags = \App\Models\Tag::take(15)->get();
    } catch (\Throwable $e) {
        $sidebarCategories = collect();
        $sidebarRecent = collect();
        $sidebarTags = collect();
    }

    $catUrl = function ($cat) use ($locale) {
        $slug = $cat->slug ?? '';
        if ($slug === '') return $blogUrl;
        return route('frontend.posts.index', ['locale' => $locale, 'term' => $slug, 'taxonomy' => 'category']);
    };

    $tagUrl = function ($tag) use ($locale) {
        $slug = $tag->slug ?? '';
        if ($slug === '') return $blogUrl;
        return route('frontend.posts.index', ['locale' => $locale, 'term' => $slug, 'taxonomy' => 'tag']);
    };

    $prevUrl = isset($previousPost) && $previousPost ? ($previousPost->public_url ?? null) : null;
    $nextUrl = isset($nextPost) && $nextPost ? ($nextPost->public_url ?? null) : null;
    $commentAction = url()->current() . '/comment';
@endphp

@section('header')
    @if(isset($header) && $header)
        {!! rj_render_template($header) !!}
    @else
        @include('le-bistro::partials.header')
    @endif
@endsection

@section('content')
    <main class="rj-frontend-main">
        @if($bgVideo)
            <div class="rj-bg-video" aria-hidden="true">
                <div class="rj-bg-video-inner">
                    <video autoplay muted loop playsinline preload="auto" src="{{ $bgVideo }}"></video>
                    <div class="rj-bg-video-tint"></div>
                    <div class="rj-bg-video-fade"></div>
                </div>
            </div>
        @endif

        <div class="rj-single-container">
            <header class="rj-single-header">
                <nav class="rj-single-breadcrumb">
                    <a href="{{ url('/' . $locale) }}">{{ __('Home') }}</a>
                    <span class="rj-single-breadcrumb-sep">/</span>
                    <a href="{{ $blogUrl }}">{{ __('Blog') }}</a>
                    <span class="rj-single-breadcrumb-sep">/</span>
                    <span>{{ \Illuminate\Support\Str::limit($post->title ?? '', 40) }}</span>
                </nav>

                <h1 class="rj-single-title">{{ $post->title ?? '' }}</h1>

                <div class="rj-single-meta">
                    <div class="rj-single-meta-item">
                        <svg fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0116 0v1"/></svg>
                        <span>{{ optional($post->author)->name ?? __('Unknown') }}</span>
                    </div>

                    @if($post->published_at)
                        <div class="rj-single-meta-item">
                            <svg fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                            <time datetime="{{ $post->published_at->toIso8601String() }}">
                                {{ $post->published_at->format('M d, Y') }}
                            </time>
                        </div>
                    @endif

                    @if($post->categories && $post->categories->isNotEmpty())
                        <a href="{{ $catUrl($post->categories->first()) }}" class="rj-single-meta-cat">
                            {{ $post->categories->first()->name }}
                        </a>
                    @endif
                </div>
            </header>

            <div class="rj-single-grid">
                <article class="rj-single-card">
                    @if($showImage && $post->featured_image)
                        <figure class="rj-single-hero">
                            <img src="{{ $post->featured_image }}" alt="{{ $post->title ?? '' }}">
                        </figure>
                    @endif

                    @if($post->excerpt)
                        <div class="rj-single-excerpt">{{ $post->excerpt }}</div>
                    @endif

                    <div class="rj-single-content">
                        @if($post->isBuilderMode() && $post->hasBlocks())
                            {!! rj_render_blocks($post->blocks['blocks'] ?? []) !!}
                        @else
                            {!! $post->content ?? '' !!}
                        @endif
                    </div>

                    @if($post->tags && $post->tags->isNotEmpty())
                        <div class="rj-single-tags">
                            @foreach($post->tags as $tag)
                                <a href="{{ $tagUrl($tag) }}" class="rj-single-tag">
                                    #{{ $tag->name ?? '' }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if($prevUrl || $nextUrl)
                        <nav class="rj-single-nav">
                            @if($prevUrl)
                                <a href="{{ $prevUrl }}" class="rj-single-nav-item rj-prev">
                                    <span class="rj-single-nav-label">← {{ __('Previous') }}</span>
                                    <span class="rj-single-nav-title">{{ $previousPost->title ?? '' }}</span>
                                </a>
                            @else
                                <span></span>
                            @endif

                            @if($nextUrl)
                                <a href="{{ $nextUrl }}" class="rj-single-nav-item rj-next">
                                    <span class="rj-single-nav-label">{{ __('Next') }} →</span>
                                    <span class="rj-single-nav-title">{{ $nextPost->title ?? '' }}</span>
                                </a>
                            @endif
                        </nav>
                    @endif

                    @if(rj_get_option('comments_enabled', true) && $post->allow_comments)
                        <div class="rj-comments-wrap">
                            <h3 class="rj-comments-heading">
                                {{ __('Comments') }}
                                <span class="rj-comments-count">{{ $post->comments()->where('status', 'approved')->count() }}</span>
                            </h3>

                            @if(session('success'))
                                <div class="rj-alert rj-alert-success">{{ session('success') }}</div>
                            @endif

                            @if($errors->any())
                                <div class="rj-alert rj-alert-error">
                                    <ul style="margin: 0; padding-left: 20px;">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @php
                                $comments = $post->comments()->where('status', 'approved')->whereNull('parent_id')->with(['children' => function($q) { $q->where('status', 'approved')->orderBy('created_at'); }])->orderBy('created_at')->get();
                            @endphp

                            <div class="rj-comments-list">
                                @forelse($comments as $comment)
                                    <div class="rj-comment-item">
                                        <div class="rj-comment-avatar">
                                            <img src="{{ $comment->avatar_url }}" alt="{{ $comment->author_name }}">
                                        </div>
                                        <div class="rj-comment-body">
                                            <div class="rj-comment-meta">
                                                <span class="rj-comment-author">{{ $comment->author_name }}</span>
                                                <span class="rj-comment-date">{{ $comment->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="rj-comment-text">{{ $comment->content }}</p>

                                            <details>
                                                <summary class="rj-reply-toggle">{{ __('Reply') }}</summary>
                                                <form action="{{ $commentAction }}" method="POST" style="margin-top: 16px;">
                                                    @csrf
                                                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                                    <div class="rj-form-group">
                                                        <textarea name="content" class="rj-form-textarea" rows="2" placeholder="{{ __('Write a reply...') }}" required></textarea>
                                                    </div>
                                                    <div class="rj-form-row">
                                                        <input type="text" name="author_name" class="rj-form-input" placeholder="{{ __('Name') }}" required value="{{ old('author_name') }}">
                                                        <input type="email" name="author_email" class="rj-form-input" placeholder="{{ __('Email') }}" required value="{{ old('author_email') }}">
                                                    </div>
                                                    <button type="submit" class="rj-submit-btn" style="padding: 10px 20px; font-size: 13px;">{{ __('Submit Reply') }}</button>
                                                </form>
                                            </details>
                                        </div>
                                    </div>

                                    @if($comment->children->isNotEmpty())
                                        <div class="rj-comment-children">
                                            @foreach($comment->children as $child)
                                                <div class="rj-comment-item">
                                                    <div class="rj-comment-avatar">
                                                        <img src="{{ $child->avatar_url }}" alt="{{ $child->author_name }}">
                                                    </div>
                                                    <div class="rj-comment-body">
                                                        <div class="rj-comment-meta">
                                                            <span class="rj-comment-author">{{ $child->author_name }}</span>
                                                            <span class="rj-comment-date">{{ $child->created_at->diffForHumans() }}</span>
                                                        </div>
                                                        <p class="rj-comment-text">{{ $child->content }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @empty
                                    <p style="color: var(--rj-muted, #8b7355); font-size: 15px;">{{ __('No comments yet. Be the first to share your thoughts!') }}</p>
                                @endforelse
                            </div>

                            <div class="rj-comment-form-box">
                                <h3>{{ __('Leave a comment') }}</h3>
                                <form action="{{ $commentAction }}" method="POST">
                                    @csrf
                                    <div class="rj-form-row">
                                        <div class="rj-form-group" style="margin-bottom:0;">
                                            <label class="rj-form-label">{{ __('Name') }} *</label>
                                            <input type="text" name="author_name" class="rj-form-input" required value="{{ old('author_name', auth()->user()->name ?? '') }}">
                                        </div>
                                        <div class="rj-form-group" style="margin-bottom:0;">
                                            <label class="rj-form-label">{{ __('Email') }} *</label>
                                            <input type="email" name="author_email" class="rj-form-input" required value="{{ old('author_email', auth()->user()->email ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="rj-form-group">
                                        <label class="rj-form-label">{{ __('Website (Optional)') }}</label>
                                        <input type="url" name="author_url" class="rj-form-input" value="{{ old('author_url') }}">
                                    </div>
                                    <div class="rj-form-group">
                                        <label class="rj-form-label">{{ __('Comment') }} *</label>
                                        <textarea name="content" class="rj-form-textarea" required placeholder="{{ __('Share your thoughts...') }}">{{ old('content') }}</textarea>
                                    </div>
                                    <button type="submit" class="rj-submit-btn">{{ __('Post Comment') }}</button>
                                </form>
                            </div>
                        </div>
                    @endif
                </article>

                <aside class="rj-sidebar">
                    <div class="rj-widget">
                        <h3 class="rj-widget-title">{{ __('Search') }}</h3>
                        <form method="GET" action="{{ $blogUrl }}" class="rj-search-form">
                            <input type="text" name="s" class="rj-search-input" placeholder="{{ __('Search posts...') }}" value="{{ request('s') }}">
                            <button type="submit" class="rj-search-btn" aria-label="{{ __('Search') }}">
                                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </button>
                        </form>
                    </div>

                    @if($sidebarCategories->isNotEmpty())
                        <div class="rj-widget">
                            <h3 class="rj-widget-title">{{ __('Categories') }}</h3>
                            <ul class="rj-cat-list">
                                @foreach($sidebarCategories as $cat)
                                    <li>
                                        <a href="{{ $catUrl($cat) }}">
                                            <span>{{ $cat->name }}</span>
                                            <svg class="rj-cat-arrow" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($sidebarRecent->isNotEmpty())
                        <div class="rj-widget">
                            <h3 class="rj-widget-title">{{ __('Recent posts') }}</h3>
                            <ul class="rj-recent-list">
                                @foreach($sidebarRecent as $rPost)
                                    <li class="rj-recent-item">
                                        @if($rPost->featured_image)
                                            <img src="{{ $rPost->featured_image }}" alt="{{ $rPost->title }}" class="rj-recent-thumb">
                                        @else
                                            <div class="rj-recent-thumb" style="display:flex;align-items:center;justify-content:center;">
                                                <svg style="width:20px;height:20px;color:var(--rj-muted,#8b7355);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                        @endif
                                        <div class="rj-recent-info">
                                            @if($rPost->published_at)
                                                <span class="rj-recent-date">
                                                    <svg fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                                                    {{ $rPost->published_at->format('M d, Y') }}
                                                </span>
                                            @endif
                                            <a href="{{ $rPost->public_url }}" class="rj-recent-title">{{ $rPost->title }}</a>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>

            @if($showRelated && isset($related) && $related->isNotEmpty())
                <div style="margin-top: 64px;">
                    <h3 style="font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 28px; font-weight: 600; margin-bottom: 32px; color: var(--rj-text, #2d2418); text-align: center;">{{ __('Related Posts') }}</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px;">
                        @foreach($related as $rPost)
                            @include('le-bistro::partials.loop-card', ['post' => $rPost, 'showExcerpt' => false])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </main>
@endsection

@section('footer')
    @if(isset($footer) && $footer)
        {!! rj_render_template($footer) !!}
    @else
        @include('le-bistro::partials.footer')
    @endif
@endsection