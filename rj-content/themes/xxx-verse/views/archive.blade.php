@extends('le-bistro::layout')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Noto+Serif+Display:wght@400;900&family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pe-ink: #1a1a1a;
            --pe-coral: #ff7b85;
            --pe-sand: #e7d5c3;
            --pe-font-display: 'Noto Serif Display', 'Noto Serif', serif;
            --pe-font-label: 'Roboto Condensed', 'Arial Narrow', sans-serif;
            --pe-font-title: 'Noto Serif Display', Georgia, serif;
            --pe-font-body: 'Inter', system-ui, sans-serif;
        }
        .pe-main {
            position: relative;
            overflow: hidden;
            color: var(--pe-ink);
            font-family: var(--pe-font-body);
            background: linear-gradient(120deg, #f3e4d3 0%, #f0e3d5 55%, #ebe2da 100%);
        }

        /* ---------- Hero ---------- */
        .pe-hero {
            position: relative;
            height: max(640px, 46vw);
            min-height: 70vh;
            --k: 1;
        }
        .pe-float { position: absolute; inset: 0; }
        .pe-fi {
            position: absolute;
            left: calc(var(--l) * 1%);
            top: calc(var(--t) * 1%);
            width: calc(var(--w) * 1vw * var(--k));
            z-index: var(--z);
            transform: translate3d(calc(var(--mx, 0) * var(--depth) * -90px), calc(var(--my, 0) * var(--depth) * -90px), 0);
            will-change: transform;
        }
        .pe-fi img {
            display: block;
            width: 100%;
            height: auto;
        }
        .pe-js .pe-hero:not(.pe-go) .pe-fi img,
        .pe-js .pe-hero:not(.pe-go) .pe-hero-title span,
        .pe-js .pe-hero:not(.pe-go) .pe-hero-sub { opacity: 0; }
        .pe-go .pe-fi img {
            opacity: 0;
            animation:
                pe-pop .9s cubic-bezier(.2, .8, .2, 1) var(--delay) forwards,
                pe-float var(--dur) ease-in-out calc(var(--delay) + .9s) infinite alternate;
        }
        @keyframes pe-pop {
            from { opacity: 0; transform: scale(.55) rotate(-8deg); }
            to   { opacity: 1; transform: scale(1) rotate(0); }
        }
        @keyframes pe-float {
            from { transform: translate3d(0, 0, 0) rotate(calc(var(--rot) * -1)); }
            to   { transform: translate3d(var(--dx), var(--dy), 0) rotate(var(--rot)); }
        }

        .pe-hero-text {
            position: absolute;
            left: 0;
            right: 0;
            top: 21%;
            z-index: 2;
            text-align: center;
            pointer-events: none;
        }
        .pe-hero-title {
            margin: 0;
            font-family: var(--pe-font-display);
            font-weight: 900;
            font-size: clamp(100px, 19vw, 380px);
            line-height: 1;
            letter-spacing: -0.02em;
            display: flex;
            justify-content: center;
        }
        .pe-hero-title span { display: inline-block; }
        .pe-go .pe-hero-title span {
            opacity: 0;
            transform: translateY(60%);
            animation: pe-rise .9s cubic-bezier(.2, .8, .2, 1) forwards;
            animation-delay: calc(.15s + var(--i) * .09s);
        }
        @keyframes pe-rise { to { opacity: 1; transform: none; } }
        .pe-hero-sub {
            position: relative;
            z-index: 3;
            margin: 0;
            font-family: var(--pe-font-label);
            font-weight: 700;
            font-size: clamp(36px, 5.2vw, 96px);
            line-height: 1;
            letter-spacing: -0.01em;
            text-transform: uppercase;
        }
        .pe-go .pe-hero-sub {
            opacity: 0;
            animation: pe-rise .9s cubic-bezier(.2, .8, .2, 1) .7s forwards;
        }

        /* ---------- List ---------- */
        .pe-wrap {
            position: relative;
            z-index: 1;
            max-width: 1720px;
            margin: 0 auto;
            padding: 0 clamp(20px, 3.2vw, 56px) clamp(72px, 9vw, 140px);
        }
        .pe-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: clamp(40px, 5vw, 72px);
        }
        .pe-cats { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 4px; }
        .pe-chip {
            display: inline-flex;
            align-items: center;
            padding: 8px 26px;
            border: 1.5px solid var(--pe-ink);
            border-radius: 999px;
            font-family: var(--pe-font-label);
            font-size: 20px;
            line-height: 1.1;
            text-transform: uppercase;
            color: var(--pe-ink);
            text-decoration: none;
            transition: background .25s, color .25s, border-color .25s;
        }
        .pe-chip:hover, .pe-chip:focus-visible, .pe-chip.is-active {
            background: var(--pe-ink);
            color: #f3e4d3;
            outline: none;
        }
        .pe-search { position: relative; width: 280px; max-width: 100%; }
        .pe-search input {
            width: 100%;
            padding: 11px 52px 11px 24px;
            border: 1.5px solid var(--pe-ink);
            border-radius: 999px;
            background: transparent;
            font: 400 15px var(--pe-font-body);
            color: var(--pe-ink);
            outline: none;
            transition: background .25s, border-color .25s;
        }
        .pe-search input::placeholder { color: #7a6d62; }
        .pe-search input:focus { background: #fbf4ee; border-color: var(--pe-coral); }
        .pe-search button {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 50%;
            background: var(--pe-coral);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .pe-empty { text-align: center; padding: 96px 24px; }
        .pe-empty h2 { margin: 0 0 12px; font-family: var(--pe-font-title); font-weight: 400; font-size: 56px; }
        .pe-empty p { margin: 0 0 20px; color: #5d5248; }

        .pe-pages { display: flex; justify-content: center; gap: 6px; flex-wrap: wrap; }
        .pe-pages a, .pe-pages span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 52px;
            height: 52px;
            padding: 0 14px;
            border: 1.5px solid var(--pe-ink);
            border-radius: 999px;
            font-family: var(--pe-font-label);
            font-size: 20px;
            color: var(--pe-ink);
            text-decoration: none;
            transition: background .25s, color .25s;
        }
        .pe-pages a:hover { background: var(--pe-ink); color: #f3e4d3; }
        .pe-pages .pe-current { background: var(--pe-coral); border-color: var(--pe-coral); color: #fff; }
        .pe-pages .pe-disabled { opacity: .3; }

        @media (max-width: 820px) {
            .pe-hero { --k: 2.3; height: 118vw; min-height: 520px; }
            .pe-hero-text { top: 16%; }
            .pe-toolbar { flex-direction: column; align-items: stretch; }
            .pe-search { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            .pe-go .pe-fi img { animation: pe-pop .9s cubic-bezier(.2, .8, .2, 1) var(--delay) forwards; }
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

    $cdn = 'https://cdn.prod.website-files.com/685193d6882b191cbbc36414/';
    $img = [
        'croissant' => $cdn . '68ccf9ccd5ab07094864a34c_croissant-1.avif',
        'macaron'   => $cdn . '68ccf69ecf2ac5c70e838f2f_macaron.avif',
        'cheese'    => $cdn . '68ccf6c9f2827ec42901b7c8_artisan-cheese.avif',
        'champagne' => $cdn . '68ccf6db0a9c50735a356314_glass-of-champagne.avif',
        'sailor'    => $cdn . '68ccf6b6bc9801f6cd97e165_sailor.avif',
        'wines'     => $cdn . '68ccf68ae1868711c60ed86f_bottle-of-wines.avif',
        'cocktail'  => $cdn . '68ccf648c9c954cb1b6b37d4_cocktail.avif',
    ];

    // l/t = position in %, w = width in vw, z = layer, depth = mouse parallax strength,
    // dx/dy/rot/dur = idle float movement, delay = entrance delay
    $floaters = [
        ['croissant', 10.5, 35, 9,   3, .9, '10px',  '-18px', '4deg', '6s',   '.30s'],
        ['sailor',    24.5, 25, 7.5, 1, .5, '-8px',  '14px',  '3deg', '7s',   '.45s'],
        ['wines',     46,    3, 14,  1, .6, '12px',  '16px',  '3deg', '8s',   '.20s'],
        ['macaron',    0,   57, 13,  2, 1.2,'14px',  '-16px', '3deg', '7.5s', '.55s'],
        ['cheese',    17.5, 65, 8,   2, 1,  '-10px', '12px',  '5deg', '6.5s', '.65s'],
        ['macaron',   25,   62, 13,  3, 1.3,'-12px', '-14px', '3deg', '8.5s', '.75s'],
        ['cheese',    30,   50, 12,  1, .5, '10px',  '10px',  '2deg', '9s',   '.40s'],
        ['croissant', 40,   53, 14,  4, 1.4,'-14px', '-12px', '3deg', '7s',   '.85s'],
        ['champagne', 53.5, 64, 9,   2, 1,  '10px',  '-16px', '4deg', '6.8s', '.95s'],
        ['wines',     79,   43, 15,  3, 1.1,'-12px', '14px',  '3deg', '8s',   '.60s'],
        ['wines',     73.5, 35, 13,  2, .6, '14px',  '-10px', '2deg', '9.5s', '.50s'],
        ['cocktail',  89.5, 62, 10,  2, 1.2,'-10px', '-14px', '4deg', '7.2s', '1.00s'],
        ['champagne', 80,   81, 4.5, 2, 1.5,'8px',   '-10px', '6deg', '5.5s', '1.10s'],
    ];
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
        <script>document.documentElement.classList.add('pe-js');</script>

        <section class="pe-hero" id="pe-hero">
            <div class="pe-float" aria-hidden="true">
                @foreach($floaters as $f)
                    <div class="pe-fi" style="--l:{{ $f[1] }};--t:{{ $f[2] }};--w:{{ $f[3] }};--z:{{ $f[4] }};--depth:{{ $f[5] }};">
                        <img src="{{ $img[$f[0]] }}" alt="" loading="eager" style="--dx:{{ $f[6] }};--dy:{{ $f[7] }};--rot:{{ $f[8] }};--dur:{{ $f[9] }};--delay:{{ $f[10] }};">
                    </div>
                @endforeach
            </div>

            <div class="pe-hero-text">
                <h1 class="pe-hero-title" aria-label="{{ __('Blog') }}">
                    @foreach(preg_match('/^[\p{Latin}\p{Cyrillic}\p{Greek}\s]+$/u', __('Blog')) ? mb_str_split(__('Blog')) : [__('Blog')] as $i => $ch)
                        <span style="--i:{{ $i }}" aria-hidden="true">{{ $ch }}</span>
                    @endforeach
                </h1>
                <p class="pe-hero-sub">{{ __('Articles') }}</p>
            </div>
        </section>

        <div class="pe-wrap">
            <div class="pe-toolbar">
                <ul class="pe-cats">
                    <li><a class="pe-chip {{ request()->route('term') ? '' : 'is-active' }}" href="{{ $blogUrl }}">{{ __('All') }}</a></li>
                    @foreach($sidebarCategories as $cat)
                        <li>
                            <a class="pe-chip {{ request()->route('term') === $cat->slug ? 'is-active' : '' }}"
                               href="{{ route('frontend.posts.index', ['locale' => $locale, 'term' => $cat->slug, 'taxonomy' => 'category']) }}">{{ $cat->name }}</a>
                        </li>
                    @endforeach
                </ul>

                <form method="GET" action="{{ $blogUrl }}" class="pe-search" role="search">
                    <input type="text" name="s" placeholder="{{ __('Search posts...') }}" value="{{ request('s') }}" aria-label="{{ __('Search') }}">
                    <button type="submit" aria-label="{{ __('Search') }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>
            </div>

            @if(isset($posts) && $posts->isNotEmpty())
                <div class="pe-list">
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
                    <a class="pe-chip" href="{{ $blogUrl }}">{{ __('Clear Search') }}</a>
                </div>
            @endif
        </div>
    </main>

    <script>
        (function () {
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var hero = document.getElementById('pe-hero');

            // 1) Start hero animations only after the site loader (wine glass) is gone,
            //    otherwise they finish hidden behind it.
            var started = false;
            function start() {
                if (started || !hero) return;
                started = true;
                hero.classList.add('pe-go');
            }
            var loader = document.getElementById('rj-loader');
            if (!loader || document.documentElement.classList.contains('rj-no-loader')) {
                start();
            } else {
                var check = function () {
                    if (!document.body.contains(loader) || loader.classList.contains('rj-hide')) {
                        mo.disconnect();
                        start();
                    }
                };
                var mo = new MutationObserver(check);
                mo.observe(loader, { attributes: true, attributeFilter: ['class'] });
                mo.observe(document.body, { childList: true });
                setTimeout(start, 7000); // safety net
            }

            // 2) Mouse parallax: listens on the whole window, works anywhere over the hero
            if (hero) {
                var tx = 0, ty = 0, cx = 0, cy = 0, raf = null;
                var loop = function () {
                    cx += (tx - cx) * 0.08;
                    cy += (ty - cy) * 0.08;
                    hero.style.setProperty('--mx', cx.toFixed(4));
                    hero.style.setProperty('--my', cy.toFixed(4));
                    raf = (Math.abs(tx - cx) > 0.001 || Math.abs(ty - cy) > 0.001) ? requestAnimationFrame(loop) : null;
                };
                var kick = function () { if (!raf) raf = requestAnimationFrame(loop); };
                window.addEventListener('pointermove', function (e) {
                    if (e.pointerType === 'touch') return;
                    var r = hero.getBoundingClientRect();
                    if (r.bottom < 0 || r.top > window.innerHeight) return;
                    tx = Math.max(-1, Math.min(1, (e.clientX - r.left) / r.width - 0.5));
                    ty = Math.max(-1, Math.min(1, (e.clientY - r.top) / r.height - 0.5));
                    kick();
                }, { passive: true });
                document.addEventListener('mouseleave', function () { tx = 0; ty = 0; kick(); });
            }

            // 3) rows: "Read more" label follows the mouse over the image
            document.querySelectorAll('.pe-row-media').forEach(function (m) {
                var t = m.querySelector('.pe-read');
                if (!t) return;
                m.addEventListener('pointermove', function (e) {
                    if (e.pointerType === 'touch') return;
                    var r = m.getBoundingClientRect();
                    t.style.setProperty('--x', (e.clientX - r.left) + 'px');
                    t.style.setProperty('--y', (e.clientY - r.top) + 'px');
                    m.classList.add('pe-hov');
                });
                m.addEventListener('pointerleave', function () { m.classList.remove('pe-hov'); });
            });

            // 4) rows: reveal on scroll
            var rows = document.querySelectorAll('.pe-row');
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
                    });
                }, { threshold: 0.12 });
                rows.forEach(function (r) { io.observe(r); });
            } else {
                rows.forEach(function (r) { r.classList.add('is-in'); });
            }
        })();
    </script>
@endsection

@section('footer')
    @if(isset($footer) && $footer)
        {!! rj_render_template($footer) !!}
    @else
        @include('le-bistro::partials.footer')
    @endif
@endsection