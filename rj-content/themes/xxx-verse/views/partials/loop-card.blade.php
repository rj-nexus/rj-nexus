@php
    $cardImage = $post->featured_image ?? null;
    $cardUrl = $post->public_url ?? '#';
    $cardCategory = $post->categories->first() ?? null;
    $cardExcerpt = $post->excerpt ?? null;
    $showExcerpt = isset($showExcerpt) ? $showExcerpt : true;
@endphp

<article class="xv-row">
    <a href="{{ $cardUrl }}" class="xv-row-media" tabindex="-1" aria-hidden="true">
        @if($cardImage)
            <img src="{{ $cardImage }}" alt="" loading="lazy">
        @else
            <span class="xv-row-placeholder"></span>
        @endif
        <span class="xv-read">{{ __('Read more') }}</span>
    </a>

    <div class="xv-row-body">
        <div class="xv-pills">
            <span>{{ $cardCategory->name ?? __('Article') }}</span>
            @if($post->published_at)
                <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('F Y') }}</time>
            @endif
        </div>

        <h2 class="xv-row-title"><a href="{{ $cardUrl }}">{{ $post->title ?? '' }}</a></h2>

        @if($showExcerpt && $cardExcerpt)
            <p class="xv-row-excerpt">{{ $cardExcerpt }}</p>
        @endif

        <a href="{{ $cardUrl }}" class="xv-row-arrow" aria-label="{{ $post->title ?? __('Read more') }}">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M8 6h10v10"/></svg>
        </a>
    </div>
</article>

@once
    <style>
        .xv-row {
            --xv-ink: var(--rj-text, #F5F5F5);
            --xv-muted: var(--rj-muted, #8A8A8A);
            --xv-neon: var(--rj-primary, #FF2E63);
            --xv-neon-2: var(--rj-secondary, #00F0FF);
            --xv-surface: var(--rj-surface, #1E1E1E);
            --xv-border: var(--rj-border, #2A2A2A);
            --xv-bg: var(--rj-bg, #151515);
            --xv-display: var(--rj-font-heading, 'Bebas Neue', sans-serif);
            --xv-label: 'Space Grotesk', 'Inter', sans-serif;
            --xv-body: var(--rj-font-body, 'Inter', system-ui, sans-serif);

            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
            gap: clamp(28px, 4vw, 70px);
            margin-bottom: clamp(48px, 6vw, 88px);
            color: var(--xv-ink);
        }
        .xv-row-media {
            position: relative;
            display: block;
            aspect-ratio: 818 / 520;
            overflow: hidden;
            border-radius: clamp(12px, 1.4vw, 20px);
            background: var(--xv-surface);
            border: 1px solid var(--xv-border);
            cursor: pointer;
            transition: border-color .3s, box-shadow .3s;
        }
        .xv-row:hover .xv-row-media {
            border-color: var(--xv-neon);
            box-shadow: 0 0 32px rgba(255, 46, 99, .2);
        }
        .xv-row-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 1s cubic-bezier(.2, .6, .2, 1), filter .4s;
            filter: grayscale(.2) contrast(1.05);
        }
        .xv-row:hover .xv-row-media img {
            transform: scale(1.05);
            filter: grayscale(0) contrast(1.1);
        }
        .xv-row-placeholder {
            display: block;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(ellipse 60% 50% at 50% 50%, rgba(255, 46, 99, .12), transparent 70%),
                var(--xv-surface);
        }

        .xv-read {
            position: absolute;
            left: 0;
            top: 0;
            padding: 10px 26px;
            border-radius: 999px;
            background: var(--xv-neon);
            color: var(--xv-bg);
            font-family: var(--xv-label);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            white-space: nowrap;
            pointer-events: none;
            box-shadow: 0 0 24px rgba(255, 46, 99, .55);
            transform: translate(calc(var(--x, 0px) - 50%), calc(var(--y, 0px) - 50%)) rotate(-5deg) scale(0);
            transition: transform .18s ease-out;
            z-index: 2;
        }
        .xv-row-media.xv-hov .xv-read {
            transform: translate(calc(var(--x, 0px) - 50%), calc(var(--y, 0px) - 50%)) rotate(-5deg) scale(1);
        }

        .xv-row-body { display: flex; flex-direction: column; min-width: 0; }
        .xv-pills { display: flex; flex-wrap: wrap; gap: 6px; }
        .xv-pills > * {
            display: inline-flex;
            align-items: center;
            padding: 6px 16px;
            border: 1px solid var(--xv-border);
            border-radius: 999px;
            font-family: var(--xv-label);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .1em;
            line-height: 1.2;
            text-transform: uppercase;
            color: var(--xv-muted);
            background: transparent;
            transition: border-color .25s, color .25s;
        }
        .xv-row:hover .xv-pills > *:first-child {
            border-color: var(--xv-neon);
            color: var(--xv-neon);
        }

        .xv-row-title {
            margin: clamp(22px, 2.2vw, 32px) 0 0;
            padding-top: clamp(20px, 2vw, 30px);
            border-top: 1px solid var(--xv-border);
            font-family: var(--xv-display);
            font-weight: 700;
            font-size: clamp(32px, 3.6vw, 60px);
            line-height: .95;
            letter-spacing: .02em;
            text-transform: uppercase;
            color: var(--xv-ink);
            position: relative;
        }
        .xv-row-title::before {
            content: "";
            position: absolute;
            left: 0;
            top: -1px;
            width: 48px;
            height: 2px;
            background: var(--xv-neon);
            box-shadow: 0 0 12px var(--xv-neon);
            transition: width .35s cubic-bezier(.2, .6, .2, 1);
        }
        .xv-row:hover .xv-row-title::before {
            width: 96px;
        }
        .xv-row-title a {
            color: inherit;
            text-decoration: none;
            transition: color .25s;
        }
        .xv-row-title a:hover { color: var(--xv-neon); }
        .xv-row-title a:focus-visible {
            outline: 2px solid var(--xv-neon);
            outline-offset: 6px;
        }

        .xv-row-excerpt {
            margin: 18px 0 0;
            max-width: 52ch;
            font-family: var(--xv-body);
            font-size: 15px;
            line-height: 1.65;
            color: var(--xv-muted);
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .xv-row-arrow {
            margin-top: auto;
            align-self: flex-end;
            display: flex;
            align-items: center;
            justify-content: center;
            width: clamp(56px, 5vw, 88px);
            height: clamp(56px, 5vw, 88px);
            border-radius: 50%;
            background: var(--xv-surface);
            border: 1px solid var(--xv-border);
            color: var(--xv-ink);
            transition: background .3s, border-color .3s, color .3s, transform .4s cubic-bezier(.2, .6, .2, 1), box-shadow .3s;
        }
        .xv-row-arrow svg { transition: transform .4s cubic-bezier(.2, .6, .2, 1); }
        .xv-row:hover .xv-row-arrow,
        .xv-row-arrow:focus-visible {
            background: var(--xv-neon);
            border-color: var(--xv-neon);
            color: var(--xv-bg);
            outline: none;
            box-shadow: 0 0 28px rgba(255, 46, 99, .5);
        }
        .xv-row:hover .xv-row-arrow svg { transform: rotate(45deg); }

        .xv-js .xv-row {
            opacity: 0;
            transform: translateY(48px);
            transition: opacity .8s ease, transform .8s cubic-bezier(.2, .6, .2, 1);
        }
        .xv-js .xv-row.is-in { opacity: 1; transform: none; }

        @media (max-width: 820px) {
            .xv-row { grid-template-columns: 1fr; gap: 24px; }
            .xv-row-arrow { margin-top: 24px; }
            .xv-pills > * { padding: 5px 12px; font-size: 10px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .xv-js .xv-row { opacity: 1; transform: none; transition: none; }
            .xv-row-media img, .xv-row-arrow, .xv-row-arrow svg, .xv-read { transition: none; }
        }
    </style>
@endonce