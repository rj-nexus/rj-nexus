@extends('xxx-verse::layout')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --xv-ink: var(--rj-text, #F5F5F5);
            --xv-muted: var(--rj-muted, #8A8A8A);
            --xv-neon: var(--rj-primary, #FF2E63);
            --xv-neon-2: var(--rj-secondary, #00F0FF);
            --xv-bg: var(--rj-bg, #151515);
            --xv-surface: var(--rj-surface, #1E1E1E);
            --xv-border: var(--rj-border, #2A2A2A);
            --xv-display: var(--rj-font-heading, 'Bebas Neue', sans-serif);
            --xv-label: 'Space Grotesk', 'Inter', sans-serif;
            --xv-body: var(--rj-font-body, 'Inter', system-ui, sans-serif);
        }

        .xv-archive {
            position: relative;
            overflow: hidden;
            color: var(--xv-ink);
            font-family: var(--xv-body);
            background: var(--xv-bg);
            isolation: isolate;
        }
        .xv-archive::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 40% at 50% 0%, rgba(255, 46, 99, .12), transparent 70%),
                radial-gradient(ellipse 40% 30% at 90% 30%, rgba(0, 240, 255, .06), transparent 70%);
            pointer-events: none;
            z-index: -1;
        }

        /* ---------- Hero ---------- */
        .xv-hero {
            position: relative;
            min-height: 52vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 120px 24px 72px;
            text-align: center;
        }
        .xv-hero-ghost {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--xv-display);
            font-size: clamp(140px, 28vw, 520px);
            line-height: 1;
            color: transparent;
            -webkit-text-stroke: 1px rgba(255, 255, 255, .05);
            pointer-events: none;
            user-select: none;
            z-index: -1;
            letter-spacing: .02em;
        }
        .xv-hero-title {
            margin: 0;
            font-family: var(--xv-display);
            font-weight: 700;
            font-size: clamp(72px, 13vw, 200px);
            line-height: .9;
            letter-spacing: .02em;
            text-transform: uppercase;
            color: var(--xv-ink);
        }
        .xv-hero-title em {
            font-style: normal;
            color: var(--xv-neon);
            text-shadow: 0 0 48px rgba(255, 46, 99, .5);
        }
        .xv-hero-sub {
            margin: 20px auto 0;
            max-width: 620px;
            font-family: var(--xv-label);
            font-size: clamp(13px, 1.4vw, 16px);
            line-height: 1.6;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--xv-muted);
        }

        /* ---------- Wrap ---------- */
        .xv-wrap {
            position: relative;
            z-index: 1;
            max-width: 1720px;
            margin: 0 auto;
            padding: 0 clamp(20px, 3.2vw, 56px) clamp(72px, 9vw, 140px);
        }

        /* ---------- Toolbar ---------- */
        .xv-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: clamp(40px, 5vw, 72px);
            padding-bottom: 24px;
            border-bottom: 1px solid var(--xv-border);
            position: relative;
        }
        .xv-toolbar::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -1px;
            width: 72px;
            height: 2px;
            background: var(--xv-neon);
            box-shadow: 0 0 16px var(--xv-neon);
        }

        .xv-cats {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .xv-chip {
            display: inline-flex;
            align-items: center;
            padding: 8px 20px;
            border: 1px solid var(--xv-border);
            border-radius: 999px;
            font-family: var(--xv-label);
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--xv-muted);
            text-decoration: none;
            background: transparent;
            transition: background .25s, color .25s, border-color .25s, box-shadow .25s;
        }
        .xv-chip:hover,
        .xv-chip:focus-visible,
        .xv-chip.is-active {
            background: var(--xv-neon);
            color: var(--xv-bg);
            border-color: var(--xv-neon);
            box-shadow: 0 0 20px rgba(255, 46, 99, .45);
            outline: none;
        }

        .xv-search {
            position: relative;
            width: 320px;
            max-width: 100%;
        }
        .xv-search input {
            width: 100%;
            padding: 12px 52px 12px 20px;
            border: 1px solid var(--xv-border);
            border-radius: 999px;
            background: var(--xv-surface);
            font: 400 14px var(--xv-body);
            color: var(--xv-ink);
            outline: none;
            transition: border-color .25s, box-shadow .25s;
        }
        .xv-search input::placeholder { color: var(--xv-muted); }
        .xv-search input:focus {
            border-color: var(--xv-neon);
            box-shadow: 0 0 0 3px rgba(255, 46, 99, .15);
        }
        .xv-search button {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 50%;
            background: var(--xv-neon);
            color: var(--xv-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform .25s, box-shadow .25s;
        }
        .xv-search button:hover {
            transform: translateY(-50%) scale(1.06);
            box-shadow: 0 0 20px rgba(255, 46, 99, .5);
        }

        /* ---------- Empty ---------- */
        .xv-empty { text-align: center; padding: 96px 24px; }
        .xv-empty h2 {
            margin: 0 0 12px;
            font-family: var(--xv-display);
            font-weight: 700;
            font-size: clamp(32px, 4vw, 56px);
            line-height: 1;
            letter-spacing: .02em;
            text-transform: uppercase;
        }
        .xv-empty p {
            margin: 0 0 24px;
            color: var(--xv-muted);
            font-size: 15px;
        }

        /* ---------- Pagination ---------- */
        .xv-pages {
            display: flex;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 24px;
        }
        .xv-pages a,
        .xv-pages span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 48px;
            height: 48px;
            padding: 0 14px;
            border: 1px solid var(--xv-border);
            border-radius: 999px;
            font-family: var(--xv-label);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .04em;
            color: var(--xv-ink);
            text-decoration: none;
            transition: background .25s, color .25s, border-color .25s, box-shadow .25s;
        }
        .xv-pages a:hover {
            background: var(--xv-neon);
            color: var(--xv-bg);
            border-color: var(--xv-neon);
            box-shadow: 0 0 18px rgba(255, 46, 99, .4);
        }
        .xv-pages .xv-current {
            background: var(--xv-neon);
            border-color: var(--xv-neon);
            color: var(--xv-bg);
            box-shadow: 0 0 22px rgba(255, 46, 99, .55);
        }
        .xv-pages .xv-disabled { opacity: .3; }

        @media (max-width: 820px) {
            .xv-hero { min-height: 44vh; padding: 96px 20px 56px; }
            .xv-toolbar { flex-direction: column; align-items: stretch; }
            .xv-search { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            .xv-archive * { transition: none !important; }
        }
    </style>
@endpush

@php
    $locale = app()->getLocale();
    $showExcerpt = filter_var(rj_theme_mod('show_excerpt', false, 'blog_list'), FILTER_VALIDATE_BOOLEAN);

    try {
        $sidebarCategories = \App\Models\Category::take(10)->get();
    } catch (\Throwable $e) {
        $sidebarCategories = collect();
    }

    $blogUrl = route('frontend.posts.index', ['locale' => $locale]);

    $archiveHeading = __('Blog');
    $archiveSubheading = __('Articles');

    if (request()->route('term')) {
        $activeTerm = request()->route('term');
        $taxonomy = request()->route('taxonomy') ?? 'category';
        $archiveHeading = ucfirst((string) $activeTerm);
        $archiveSubheading = $taxonomy === 'tag' ? __('Tagged') : __('Category');
    }

    if (request('s')) {
        $archiveHeading = __('Search');
        $archiveSubheading = request('s');
    }
@endphp

@section('header')
    @if(isset($header) && $header)
        {!! rj_render_template($header) !!}
    @else
        @include('xxx-verse::partials.header')
    @endif
@endsection

@section('content')
    <main class="xv-archive">
        <script>document.documentElement.classList.add('xv-js');</script>

        <section class="xv-hero">
            <div class="xv-hero-ghost" aria-hidden="true">{{ strtoupper($archiveHeading) }}</div>
            <div>
                <h1 class="xv-hero-title">{{ $archiveHeading }}</h1>
                <p class="xv-hero-sub">{{ $archiveSubheading }}</p>
            </div>
        </section>

        <div class="xv-wrap">
            <div class="xv-toolbar">
                <ul class="xv-cats">
                    <li>
                        <a class="xv-chip {{ request()->route('term') || request('s') ? '' : 'is-active' }}" href="{{ $blogUrl }}">{{ __('All') }}</a>
                    </li>
                    @foreach($sidebarCategories as $cat)
                        <li>
                            <a class="xv-chip {{ request()->route('term') === $cat->slug ? 'is-active' : '' }}"
                               href="{{ route('frontend.posts.index', ['locale' => $locale, 'term' => $cat->slug, 'taxonomy' => 'category']) }}">{{ $cat->name }}</a>
                        </li>
                    @endforeach
                </ul>

                <form method="GET" action="{{ $blogUrl }}" class="xv-search" role="search">
                    <input type="text" name="s" placeholder="{{ __('Search posts...') }}" value="{{ request('s') }}" aria-label="{{ __('Search') }}">
                    <button type="submit" aria-label="{{ __('Search') }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>
            </div>

            @if(isset($posts) && $posts->isNotEmpty())
                <div class="xv-list">
                    @foreach($posts as $post)
                        @include('xxx-verse::partials.loop-card', ['post' => $post, 'showExcerpt' => $showExcerpt])
                    @endforeach
                </div>

                @if(method_exists($posts, 'hasPages') && $posts->hasPages())
                    <nav class="xv-pages" aria-label="{{ __('Pagination') }}">
                        @if($posts->onFirstPage())
                            <span class="xv-disabled">←</span>
                        @else
                            <a href="{{ $posts->previousPageUrl() }}" rel="prev">←</a>
                        @endif

                        @foreach($posts->getUrlRange(max(1, $posts->currentPage() - 2), min($posts->lastPage(), $posts->currentPage() + 2)) as $page => $url)
                            @if($page == $posts->currentPage())
                                <span class="xv-current" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($posts->hasMorePages())
                            <a href="{{ $posts->nextPageUrl() }}" rel="next">→</a>
                        @else
                            <span class="xv-disabled">→</span>
                        @endif
                    </nav>
                @endif
            @else
                <div class="xv-empty">
                    <h2>{{ __('Nothing here yet') }}</h2>
                    <p>{{ __('No posts found. Try searching for something else.') }}</p>
                    <a class="xv-chip" href="{{ $blogUrl }}">{{ __('Clear Search') }}</a>
                </div>
            @endif
        </div>
    </main>

    <script>
        (function () {
            var rows = document.querySelectorAll('.xv-row');
            if (!rows.length) return;

            if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        if (en.isIntersecting) {
                            en.target.classList.add('is-in');
                            io.unobserve(en.target);
                        }
                    });
                }, { threshold: 0.12 });
                rows.forEach(function (r) { io.observe(r); });
            } else {
                rows.forEach(function (r) { r.classList.add('is-in'); });
            }

            document.querySelectorAll('.xv-row-media').forEach(function (m) {
                var t = m.querySelector('.xv-read');
                if (!t) return;
                m.addEventListener('pointermove', function (e) {
                    if (e.pointerType === 'touch') return;
                    var r = m.getBoundingClientRect();
                    t.style.setProperty('--x', (e.clientX - r.left) + 'px');
                    t.style.setProperty('--y', (e.clientY - r.top) + 'px');
                    m.classList.add('xv-hov');
                });
                m.addEventListener('pointerleave', function () { m.classList.remove('xv-hov'); });
            });
        })();
    </script>
@endsection

@section('footer')
    @if(isset($footer) && $footer)
        {!! rj_render_template($footer) !!}
    @else
        @include('xxx-verse::partials.footer')
    @endif
@endsection