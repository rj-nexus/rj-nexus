@extends('le-bistro::layout')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,400&family=Jost:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root {
            --pe-bg: #fffaf8;
            --pe-blush: #f8e4e6;
            --pe-line: #ecd3d7;
            --pe-rose: #b8325c;
            --pe-ink: #2b2540;
            --pe-muted: #7d7390;
            --pe-font-heading: 'Cormorant Garamond', Georgia, serif;
            --pe-font-body: 'Jost', system-ui, sans-serif;
        }
        .pe-main {
            position: relative;
            isolation: isolate;
            background: var(--pe-bg);
            color: var(--pe-ink);
            font-family: var(--pe-font-body);
        }
        .pe-bg-video {
            position: absolute;
            inset: 0 0 auto 0;
            height: 70vh;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .pe-bg-video video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: saturate(.8) blur(1px);
        }
        .pe-bg-video::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(255, 250, 248, .82), var(--pe-bg) 95%);
        }
        .pe-wrap {
            position: relative;
            z-index: 1;
            max-width: 1180px;
            margin: 0 auto;
            padding: 88px 24px 112px;
        }

        /* Heading */
        .pe-hero { text-align: center; margin-bottom: 56px; }
        .pe-hero h1 {
            margin: 0;
            font-family: var(--pe-font-heading);
            font-weight: 300;
            font-size: clamp(52px, 8vw, 96px);
            line-height: 1;
            letter-spacing: -0.02em;
        }
        .pe-hero p {
            margin: 18px auto 0;
            max-width: 46ch;
            font-size: 16px;
            font-weight: 300;
            line-height: 1.7;
            color: var(--pe-muted);
        }

        /* Toolbar */
        .pe-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 18px 0;
            margin-bottom: 56px;
            border-top: 1px solid var(--pe-line);
            border-bottom: 1px solid var(--pe-line);
        }
        .pe-cats {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .pe-cats a, .pe-tags a {
            display: inline-block;
            padding: 7px 18px;
            border: 1px solid var(--pe-line);
            border-radius: 999px;
            font-size: 14px;
            font-weight: 300;
            color: var(--pe-ink);
            text-decoration: none;
            transition: background .25s, border-color .25s, color .25s;
        }
        .pe-cats a:hover, .pe-tags a:hover,
        .pe-cats a:focus-visible, .pe-tags a:focus-visible {
            background: var(--pe-blush);
            border-color: var(--pe-rose);
            color: var(--pe-rose);
            outline: none;
        }
        .pe-search { position: relative; width: 260px; max-width: 100%; }
        .pe-search input {
            width: 100%;
            padding: 8px 32px 8px 0;
            border: 0;
            border-bottom: 1px solid var(--pe-line);
            background: transparent;
            font: 300 15px var(--pe-font-body);
            color: var(--pe-ink);
            outline: none;
            transition: border-color .25s;
        }
        .pe-search input::placeholder { color: var(--pe-muted); }
        .pe-search input:focus { border-bottom-color: var(--pe-rose); }
        .pe-search button {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: none;
            padding: 4px;
            color: var(--pe-rose);
            cursor: pointer;
            display: flex;
        }

        /* Grid */
        .pe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 64px 36px;
        }
        .pe-grid[data-cols="1"] { grid-template-columns: 1fr; max-width: 520px; margin: 0 auto; }
        .pe-grid[data-cols="2"] { grid-template-columns: repeat(2, 1fr); }
        .pe-grid[data-cols="3"] { grid-template-columns: repeat(3, 1fr); }

        .pe-empty { text-align: center; padding: 96px 24px; }
        .pe-empty h2 {
            margin: 0 0 12px;
            font-family: var(--pe-font-heading);
            font-weight: 300;
            font-size: 36px;
        }
        .pe-empty p { margin: 0 0 20px; color: var(--pe-muted); font-weight: 300; }
        .pe-empty a { color: var(--pe-rose); }

        /* Pagination */
        .pe-pages {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 72px;
            flex-wrap: wrap;
        }
        .pe-pages a, .pe-pages span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid transparent;
            font-size: 15px;
            font-weight: 300;
            color: var(--pe-ink);
            text-decoration: none;
            transition: border-color .25s, background .25s;
        }
        .pe-pages a:hover { border-color: var(--pe-line); background: var(--pe-blush); }
        .pe-pages .pe-current { border-color: var(--pe-rose); color: var(--pe-rose); }
        .pe-pages .pe-disabled { opacity: .3; }

        /* Footer strip: recent posts + tags */
        .pe-more {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 64px;
            margin-top: 112px;
            padding-top: 56px;
            border-top: 1px solid var(--pe-line);
        }
        .pe-more h3 {
            margin: 0 0 24px;
            font-family: var(--pe-font-heading);
            font-style: italic;
            font-weight: 400;
            font-size: 28px;
        }
        .pe-recent { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 18px; }
        .pe-recent li { display: flex; gap: 16px; align-items: center; }
        .pe-recent img, .pe-recent .pe-thumb {
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            border-radius: 50%;
            object-fit: cover;
            background: var(--pe-blush);
            border: 1px solid var(--pe-line);
        }
        .pe-recent time { display: block; font-size: 13px; font-weight: 300; color: var(--pe-muted); }
        .pe-recent a {
            font-family: var(--pe-font-heading);
            font-size: 20px;
            line-height: 1.25;
            color: var(--pe-ink);
            text-decoration: none;
        }
        .pe-recent a:hover { color: var(--pe-rose); }
        .pe-tags { display: flex; flex-wrap: wrap; gap: 8px; }

        @media (max-width: 900px) {
            .pe-grid[data-cols="3"], .pe-grid[data-cols="2"] { grid-template-columns: repeat(2, 1fr); }
            .pe-more { grid-template-columns: 1fr; gap: 48px; }
        }
        @media (max-width: 640px) {
            .pe-wrap { padding: 56px 20px 72px; }
            .pe-grid, .pe-grid[data-cols="3"], .pe-grid[data-cols="2"] { grid-template-columns: 1fr; gap: 48px; }
            .pe-toolbar { flex-direction: column; align-items: stretch; }
            .pe-search { width: 100%; }
        }
    </style>
@endpush

@php
    $locale = app()->getLocale();
    $showExcerpt = filter_var(rj_theme_mod('show_excerpt', true, 'blog_list'), FILTER_VALIDATE_BOOLEAN);
    $gridColumns = rj_theme_mod('columns', '3', 'blog_list');
    $bgVideo = trim((string) rj_theme_mod('background_video', '', 'blog_list'));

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
    <main class="pe-main">
        @if($bgVideo)
            <div class="pe-bg-video" aria-hidden="true">
                <video autoplay muted loop playsinline preload="auto" src="{{ $bgVideo }}"></video>
            </div>
        @endif

        <div class="pe-wrap">
            <header class="pe-hero">
                <h1>{{ __('Blog') }}</h1>
                <p>{{ __('Travel tips, hidden corners and stories from the city.') }}</p>
            </header>

            <div class="pe-toolbar">
                <ul class="pe-cats">
                    <li><a href="{{ $blogUrl }}">{{ __('All') }}</a></li>
                    @foreach($sidebarCategories as $cat)
                        <li>
                            <a href="{{ route('frontend.posts.index', ['locale' => $locale, 'term' => $cat->slug, 'taxonomy' => 'category']) }}">{{ $cat->name }}</a>
                        </li>
                    @endforeach
                </ul>

                <form method="GET" action="{{ $blogUrl }}" class="pe-search" role="search">
                    <input type="text" name="s" placeholder="{{ __('Search posts...') }}" value="{{ request('s') }}" aria-label="{{ __('Search') }}">
                    <button type="submit" aria-label="{{ __('Search') }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>
            </div>

            @if(isset($posts) && $posts->isNotEmpty())
                <div class="pe-grid" data-cols="{{ $gridColumns }}">
                    @foreach($posts as $post)
                        @include('le-bistro::partials.loop-card', ['post' => $post, 'showExcerpt' => $showExcerpt])
                    @endforeach
                </div>

                @if(method_exists($posts, 'hasPages') && $posts->hasPages())
                    <nav class="pe-pages" aria-label="{{ __('Pagination') }}">
                        @if($posts->onFirstPage())
                            <span class="pe-disabled">←</span>
                        @else
                            <a href="{{ $posts->previousPageUrl() }}" rel="prev">←</a>
                        @endif

                        @foreach($posts->getUrlRange(max(1, $posts->currentPage() - 2), min($posts->lastPage(), $posts->currentPage() + 2)) as $page => $url)
                            @if($page == $posts->currentPage())
                                <span class="pe-current" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($posts->hasMorePages())
                            <a href="{{ $posts->nextPageUrl() }}" rel="next">→</a>
                        @else
                            <span class="pe-disabled">→</span>
                        @endif
                    </nav>
                @endif
            @else
                <div class="pe-empty">
                    <h2>{{ __('Nothing here yet') }}</h2>
                    <p>{{ __('No posts found. Try searching for something else.') }}</p>
                    <a href="{{ $blogUrl }}">{{ __('Clear Search') }}</a>
                </div>
            @endif

            @if($sidebarRecent->isNotEmpty() || $sidebarTags->isNotEmpty())
                <section class="pe-more">
                    @if($sidebarRecent->isNotEmpty())
                        <div>
                            <h3>{{ __('Recent posts') }}</h3>
                            <ul class="pe-recent">
                                @foreach($sidebarRecent as $rPost)
                                    <li>
                                        @if($rPost->featured_image)
                                            <img src="{{ $rPost->featured_image }}" alt="" loading="lazy">
                                        @else
                                            <span class="pe-thumb"></span>
                                        @endif
                                        <div>
                                            @if($rPost->published_at)
                                                <time datetime="{{ $rPost->published_at->toIso8601String() }}">{{ $rPost->published_at->format('F Y') }}</time>
                                            @endif
                                            <a href="{{ $rPost->public_url }}">{{ $rPost->title }}</a>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($sidebarTags->isNotEmpty())
                        <div>
                            <h3>{{ __('Tags') }}</h3>
                            <div class="pe-tags">
                                @foreach($sidebarTags as $tag)
                                    <a href="{{ route('frontend.posts.index', ['locale' => $locale, 'term' => $tag->slug, 'taxonomy' => 'tag']) }}">#{{ $tag->name }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>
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