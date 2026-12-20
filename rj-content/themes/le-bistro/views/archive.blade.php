@extends('le-bistro::layout')

@push('styles')
    <style>
        .rj-frontend-main {
            position: relative;
            isolation: isolate;
        }
        .rj-bg-video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
        }
        .rj-bg-video-inner {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        .rj-bg-video-inner video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
            filter: grayscale(0.2) brightness(0.9) blur(1px);
        }
        .rj-bg-video-tint {
            position: absolute;
            inset: 0;
            background: #faf6f0;
            mix-blend-mode: normal;
            opacity: 0.7;
        }
        .rj-bg-video-fade {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(250, 246, 240, 0.3) 0%,
                transparent 40%,
                var(--rj-bg, #faf6f0) 95%
            );
            z-index: 2;
        }
        .rj-archive-wrapper {
            position: relative;
            z-index: 1;
            max-width: var(--rj-container, 1200px);
            margin: 0 auto;
            padding: 64px 24px 96px;
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 40px;
            align-items: start;
        }
        .rj-sidebar {
            display: flex;
            flex-direction: column;
            gap: 32px;
        }
        .rj-widget {
            background: var(--rj-surface, #f5ede0);
            border: 1px solid var(--rj-border, #e8dcc4);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(45, 36, 24, 0.04);
        }
        .rj-widget-title {
            position: relative;
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: 24px;
            font-weight: 600;
            color: var(--rj-text, #2d2418);
            margin: 0 0 24px;
            padding-bottom: 16px;
            letter-spacing: -0.01em;
        }
        .rj-widget-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 2px;
            background: var(--rj-primary, #c9a961);
        }
        .rj-search-form {
            position: relative;
            display: flex;
        }
        .rj-search-input {
            width: 100%;
            padding: 14px 48px 14px 20px;
            background: var(--rj-bg, #faf6f0);
            border: 1px solid var(--rj-border, #e8dcc4);
            border-radius: 12px;
            color: var(--rj-text, #2d2418);
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .rj-search-input::placeholder {
            color: var(--rj-muted, #8b7355);
        }
        .rj-search-input:focus {
            border-color: var(--rj-primary, #c9a961);
            box-shadow: 0 0 0 3px rgba(201, 169, 97, 0.15);
        }
        .rj-search-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--rj-primary, #c9a961);
            cursor: pointer;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .rj-cat-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .rj-cat-list a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 18px;
            background: var(--rj-bg, #faf6f0);
            border: 1px solid transparent;
            border-radius: 12px;
            color: var(--rj-text, #2d2418);
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .rj-cat-list a:hover {
            border-color: var(--rj-primary, #c9a961);
            background: rgba(201, 169, 97, 0.08);
            color: var(--rj-primary, #c9a961);
        }
        .rj-cat-arrow {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            opacity: 0.6;
        }
        .rj-recent-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .rj-recent-item {
            display: flex;
            gap: 16px;
            align-items: center;
        }
        .rj-recent-thumb {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            background: var(--rj-border, #e8dcc4);
            object-fit: cover;
            flex-shrink: 0;
        }
        .rj-recent-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }
        .rj-recent-date {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--rj-muted, #8b7355);
        }
        .rj-recent-date svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }
        .rj-recent-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--rj-text, #2d2418);
            text-decoration: none;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.2s;
        }
        .rj-recent-title:hover {
            color: var(--rj-primary, #c9a961);
        }
        .rj-tag-cloud {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .rj-tag-cloud a {
            display: inline-flex;
            padding: 8px 16px;
            background: var(--rj-bg, #faf6f0);
            border: 1px solid var(--rj-border, #e8dcc4);
            border-radius: 999px;
            color: var(--rj-muted, #8b7355);
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .rj-tag-cloud a:hover {
            border-color: var(--rj-primary, #c9a961);
            color: var(--rj-primary, #c9a961);
            background: rgba(201, 169, 97, 0.08);
        }
        .rj-archive-main {
            display: flex;
            flex-direction: column;
            gap: 32px;
        }
        .rj-archive-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }
        .rj-archive-grid[data-cols="1"] { grid-template-columns: 1fr; }
        .rj-archive-grid[data-cols="2"] { grid-template-columns: repeat(2, 1fr); }
        .rj-archive-grid[data-cols="3"] { grid-template-columns: repeat(3, 1fr); }
        .rj-archive-empty {
            text-align: center;
            padding: 80px 24px;
            background: var(--rj-surface, #f5ede0);
            border: 1px solid var(--rj-border, #e8dcc4);
            border-radius: 24px;
        }
        .rj-archive-empty h2 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: 24px;
            font-weight: 600;
            margin: 0 0 12px;
            color: var(--rj-text, #2d2418);
        }
        .rj-archive-empty p {
            font-size: 15px;
            color: var(--rj-muted, #8b7355);
            margin: 0 0 24px;
        }
        .rj-archive-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 32px;
            flex-wrap: wrap;
        }
        .rj-archive-pagination a,
        .rj-archive-pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            height: 44px;
            padding: 0 12px;
            border-radius: 12px;
            background: var(--rj-surface, #f5ede0);
            border: 1px solid var(--rj-border, #e8dcc4);
            color: var(--rj-text, #2d2418);
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }
        .rj-archive-pagination a:hover {
            border-color: var(--rj-primary, #c9a961);
            background: rgba(201, 169, 97, 0.08);
        }
        .rj-archive-pagination .rj-current {
            background: var(--rj-primary, #c9a961);
            border-color: var(--rj-primary, #c9a961);
            color: #ffffff;
            font-weight: 600;
        }
        .rj-archive-pagination .rj-disabled {
            opacity: 0.4;
            cursor: default;
        }
        @media (max-width: 1024px) {
            .rj-archive-wrapper {
                grid-template-columns: 1fr;
            }
            .rj-sidebar {
                order: 2;
            }
            .rj-archive-main {
                order: 1;
            }
        }
        @media (max-width: 640px) {
            .rj-archive-wrapper { padding: 40px 20px 64px; }
            .rj-archive-grid,
            .rj-archive-grid[data-cols="3"],
            .rj-archive-grid[data-cols="2"],
            .rj-archive-grid[data-cols="1"] { grid-template-columns: 1fr; gap: 20px; }
        }
    </style>
@endpush

@php
    $locale = app()->getLocale();
    $showExcerpt = filter_var(rj_theme_mod('show_excerpt', true, 'blog_list'), FILTER_VALIDATE_BOOLEAN);
    $gridColumns = rj_theme_mod('columns', '2', 'blog_list');
    $defaultBgVideo = 'https://raw.githubusercontent.com/rj-nexus/le-bistro/main/assets/video/background.mp4';
    $bgVideo = trim((string) rj_theme_mod('background_video', '', 'blog_list'));
    if ($bgVideo === '') {
        $bgVideo = $defaultBgVideo;
    }

    try {
        $sidebarCategories = \App\Models\Category::take(10)->get();
        $sidebarRecent = \App\Models\Post::where('type', 'post')->where('status', 'published')->orderByDesc('published_at')->take(5)->get();
        $sidebarTags = \App\Models\Tag::take(15)->get();
    } catch (\Throwable $e) {
        $sidebarCategories = collect();
        $sidebarRecent = collect();
        $sidebarTags = collect();
    }

    $blogUrl = route('frontend.posts.index', ['locale' => $locale]);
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

        <div class="rj-archive-wrapper">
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
                                    <a href="{{ route('frontend.posts.index', ['locale' => $locale, 'term' => $cat->slug, 'taxonomy' => 'category']) }}">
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
                                            <svg style="width:24px;height:24px;color:var(--rj-muted,#8b7355);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                    <div class="rj-recent-info">
                                        @if($rPost->published_at)
                                            <span class="rj-recent-date">
                                                <svg fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                                                {{ $rPost->published_at->format('M j, Y') }}
                                            </span>
                                        @endif
                                        <a href="{{ $rPost->public_url }}" class="rj-recent-title">{{ $rPost->title }}</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($sidebarTags->isNotEmpty())
                    <div class="rj-widget">
                        <h3 class="rj-widget-title">{{ __('Tags') }}</h3>
                        <div class="rj-tag-cloud">
                            @foreach($sidebarTags as $tag)
                                <a href="{{ route('frontend.posts.index', ['locale' => $locale, 'term' => $tag->slug, 'taxonomy' => 'tag']) }}">
                                    #{{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>

            <div class="rj-archive-main">
                @if(isset($posts) && $posts->isNotEmpty())
                    <div class="rj-archive-grid" data-cols="{{ $gridColumns }}">
                        @foreach($posts as $post)
                            @include('le-bistro::partials.loop-card', ['post' => $post, 'showExcerpt' => $showExcerpt])
                        @endforeach
                    </div>

                    @if(method_exists($posts, 'hasPages') && $posts->hasPages())
                        <nav class="rj-archive-pagination">
                            @if($posts->onFirstPage())
                                <span class="rj-disabled">←</span>
                            @else
                                <a href="{{ $posts->previousPageUrl() }}" rel="prev">←</a>
                            @endif

                            @foreach($posts->getUrlRange(max(1, $posts->currentPage() - 2), min($posts->lastPage(), $posts->currentPage() + 2)) as $page => $url)
                                @if($page == $posts->currentPage())
                                    <span class="rj-current">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if($posts->hasMorePages())
                                <a href="{{ $posts->nextPageUrl() }}" rel="next">→</a>
                            @else
                                <span class="rj-disabled">→</span>
                            @endif
                        </nav>
                    @endif
                @else
                    <div class="rj-archive-empty">
                        <h2>{{ __('Nothing here yet') }}</h2>
                        <p>{{ __('No posts found. Try searching for something else.') }}</p>
                        <a href="{{ $blogUrl }}" style="color:var(--rj-primary,#c9a961);text-decoration:underline;font-weight:500;">{{ __('Clear Search') }}</a>
                    </div>
                @endif
            </div>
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