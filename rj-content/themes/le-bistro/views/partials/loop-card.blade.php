@php
    $cardImage = $post->featured_image ?? null;
    $cardUrl = $post->public_url ?? '#';
    $cardCategory = $post->categories->first() ?? null;
    $cardExcerpt = $post->excerpt ?? null;
    $showExcerpt = isset($showExcerpt) ? $showExcerpt : true;
@endphp

<article class="pe-row">
    <a href="{{ $cardUrl }}" class="pe-row-media" tabindex="-1" aria-hidden="true">
        @if($cardImage)
            <img src="{{ $cardImage }}" alt="" loading="lazy">
        @else
            <span class="pe-row-placeholder"></span>
        @endif
        <span class="pe-read">{{ __('Read more') }}</span>
    </a>

    <div class="pe-row-body">
        <div class="pe-pills">
            <span>{{ $cardCategory->name ?? __('Article') }}</span>
            @if($post->published_at)
                <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('F Y') }}</time>
            @endif
        </div>

        <h2 class="pe-row-title"><a href="{{ $cardUrl }}">{{ $post->title ?? '' }}</a></h2>

        @if($showExcerpt && $cardExcerpt)
            <p class="pe-row-excerpt">{{ $cardExcerpt }}</p>
        @endif

        <a href="{{ $cardUrl }}" class="pe-row-arrow" aria-label="{{ $post->title ?? __('Read more') }}">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M8 6h10v10"/></svg>
        </a>
    </div>
</article>

@once
    <style>
        .pe-row {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
            gap: clamp(28px, 4vw, 70px);
            margin-bottom: clamp(48px, 6vw, 88px);
            color: var(--pe-ink, #1a1a1a);
        }
        .pe-row-media {
            position: relative;
            display: block;
            aspect-ratio: 818 / 520;
            overflow: hidden;
            border-radius: clamp(22px, 2.2vw, 40px);
            background: var(--pe-sand, #e7d5c3);
            cursor: pointer;
        }
        .pe-row-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 1s cubic-bezier(.2, .6, .2, 1);
        }
        .pe-row:hover .pe-row-media img { transform: scale(1.04); }
        .pe-row-placeholder { display: block; width: 100%; height: 100%; }

        /* label that follows the cursor */
        .pe-read {
            position: absolute;
            left: 0;
            top: 0;
            padding: 10px 26px;
            border-radius: 12px;
            background: #e4defc;
            color: var(--pe-ink, #1a1a1a);
            font-family: var(--pe-font-label, 'Antonio', sans-serif);
            font-size: 26px;
            text-transform: uppercase;
            white-space: nowrap;
            pointer-events: none;
            transform: translate(calc(var(--x, 0px) - 50%), calc(var(--y, 0px) - 50%)) rotate(-5deg) scale(0);
            transition: transform .18s ease-out;
        }
        @media (hover: hover) {
            .pe-row-media:hover .pe-read {
                transform: translate(calc(var(--x, 0px) - 50%), calc(var(--y, 0px) - 50%)) rotate(-5deg) scale(1);
            }
        }

        .pe-row-body { display: flex; flex-direction: column; min-width: 0; }
        .pe-pills { display: flex; flex-wrap: wrap; gap: 4px; }
        .pe-pills > * {
            display: inline-flex;
            align-items: center;
            padding: 8px 32px;
            border: 1.5px solid var(--pe-ink, #1a1a1a);
            border-radius: 999px;
            font-family: var(--pe-font-label, 'Antonio', sans-serif);
            font-size: clamp(18px, 1.7vw, 28px);
            line-height: 1.1;
            text-transform: uppercase;
        }
        .pe-row-title {
            margin: clamp(22px, 2.2vw, 32px) 0 0;
            padding-top: clamp(20px, 2vw, 30px);
            border-top: 2px solid var(--pe-ink, #1a1a1a);
            font-family: var(--pe-font-title, 'Instrument Serif', Georgia, serif);
            font-weight: 400;
            font-size: clamp(32px, 3.6vw, 60px);
            line-height: 1.22;
            letter-spacing: -0.025em;
        }
        .pe-row-title a { color: inherit; text-decoration: none; }
        .pe-row-title a:focus-visible { outline: 2px solid var(--pe-coral, #ff7b85); outline-offset: 6px; }
        .pe-row-excerpt {
            margin: 18px 0 0;
            max-width: 52ch;
            font-family: var(--pe-font-body, 'Inter', system-ui, sans-serif);
            font-size: 16px;
            line-height: 1.65;
            color: #5d5248;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .pe-row-arrow {
            margin-top: auto;
            align-self: flex-end;
            display: flex;
            align-items: center;
            justify-content: center;
            width: clamp(60px, 5.6vw, 104px);
            height: clamp(60px, 5.6vw, 104px);
            border-radius: 50%;
            background: #fbf4ee;
            border: 1px solid #ddd0c3;
            color: var(--pe-ink, #1a1a1a);
            transition: background .3s, border-color .3s, transform .4s cubic-bezier(.2, .6, .2, 1);
        }
        .pe-row-arrow svg { transition: transform .4s cubic-bezier(.2, .6, .2, 1); }
        .pe-row:hover .pe-row-arrow, .pe-row-arrow:focus-visible {
            background: var(--pe-coral, #ff7b85);
            border-color: var(--pe-coral, #ff7b85);
            outline: none;
        }
        .pe-row:hover .pe-row-arrow svg { transform: rotate(45deg); }

        /* scroll reveal (only when JS is on) */
        .pe-js .pe-row { opacity: 0; transform: translateY(48px); transition: opacity .8s ease, transform .8s cubic-bezier(.2, .6, .2, 1); }
        .pe-js .pe-row.is-in { opacity: 1; transform: none; }

        @media (max-width: 820px) {
            .pe-row { grid-template-columns: 1fr; gap: 24px; }
            .pe-row-arrow { margin-top: 24px; }
            .pe-pills > * { padding: 6px 22px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .pe-js .pe-row { opacity: 1; transform: none; transition: none; }
            .pe-row-media img, .pe-row-arrow, .pe-row-arrow svg, .pe-read { transition: none; }
        }
    </style>
@endonce@php
    $cardImage = $post->featured_image ?? null;
    $cardUrl = $post->public_url ?? '#';
    $cardCategory = $post->categories->first() ?? null;
    $cardExcerpt = $post->excerpt ?? null;
    $showExcerpt = isset($showExcerpt) ? $showExcerpt : true;
@endphp

<article class="pe-row">
    <a href="{{ $cardUrl }}" class="pe-row-media" tabindex="-1" aria-hidden="true">
        @if($cardImage)
            <img src="{{ $cardImage }}" alt="" loading="lazy">
        @else
            <span class="pe-row-placeholder"></span>
        @endif
        <span class="pe-read">{{ __('Read more') }}</span>
    </a>

    <div class="pe-row-body">
        <div class="pe-pills">
            <span>{{ $cardCategory->name ?? __('Article') }}</span>
            @if($post->published_at)
                <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('F Y') }}</time>
            @endif
        </div>

        <h2 class="pe-row-title"><a href="{{ $cardUrl }}">{{ $post->title ?? '' }}</a></h2>

        @if($showExcerpt && $cardExcerpt)
            <p class="pe-row-excerpt">{{ $cardExcerpt }}</p>
        @endif

        <a href="{{ $cardUrl }}" class="pe-row-arrow" aria-label="{{ $post->title ?? __('Read more') }}">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M8 6h10v10"/></svg>
        </a>
    </div>
</article>

@once
    <style>
        .pe-row {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
            gap: clamp(28px, 4vw, 70px);
            margin-bottom: clamp(48px, 6vw, 88px);
            color: var(--pe-ink, #1a1a1a);
        }
        .pe-row-media {
            position: relative;
            display: block;
            aspect-ratio: 818 / 520;
            overflow: hidden;
            border-radius: clamp(22px, 2.2vw, 40px);
            background: var(--pe-sand, #e7d5c3);
            cursor: pointer;
        }
        .pe-row-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 1s cubic-bezier(.2, .6, .2, 1);
        }
        .pe-row:hover .pe-row-media img { transform: scale(1.04); }
        .pe-row-placeholder { display: block; width: 100%; height: 100%; }

        /* label that follows the cursor */
        .pe-read {
            position: absolute;
            left: 0;
            top: 0;
            padding: 10px 26px;
            border-radius: 12px;
            background: #e4defc;
            color: var(--pe-ink, #1a1a1a);
            font-family: var(--pe-font-label, 'Antonio', sans-serif);
            font-size: 26px;
            text-transform: uppercase;
            white-space: nowrap;
            pointer-events: none;
            transform: translate(calc(var(--x, 0px) - 50%), calc(var(--y, 0px) - 50%)) rotate(-5deg) scale(0);
            transition: transform .18s ease-out;
        }
        .pe-row-media.pe-hov .pe-read {
            transform: translate(calc(var(--x, 0px) - 50%), calc(var(--y, 0px) - 50%)) rotate(-5deg) scale(1);
        }

        .pe-row-body { display: flex; flex-direction: column; min-width: 0; }
        .pe-pills { display: flex; flex-wrap: wrap; gap: 4px; }
        .pe-pills > * {
            display: inline-flex;
            align-items: center;
            padding: 8px 32px;
            border: 1.5px solid var(--pe-ink, #1a1a1a);
            border-radius: 999px;
            font-family: var(--pe-font-label, 'Antonio', sans-serif);
            font-size: clamp(18px, 1.7vw, 28px);
            line-height: 1.1;
            text-transform: uppercase;
        }
        .pe-row-title {
            margin: clamp(22px, 2.2vw, 32px) 0 0;
            padding-top: clamp(20px, 2vw, 30px);
            border-top: 2px solid var(--pe-ink, #1a1a1a);
            font-family: var(--pe-font-title, 'Instrument Serif', Georgia, serif);
            font-weight: 400;
            font-size: clamp(32px, 3.6vw, 60px);
            line-height: 1.22;
            letter-spacing: -0.025em;
        }
        .pe-row-title a { color: inherit; text-decoration: none; }
        .pe-row-title a:focus-visible { outline: 2px solid var(--pe-coral, #ff7b85); outline-offset: 6px; }
        .pe-row-excerpt {
            margin: 18px 0 0;
            max-width: 52ch;
            font-family: var(--pe-font-body, 'Inter', system-ui, sans-serif);
            font-size: 16px;
            line-height: 1.65;
            color: #5d5248;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .pe-row-arrow {
            margin-top: auto;
            align-self: flex-end;
            display: flex;
            align-items: center;
            justify-content: center;
            width: clamp(60px, 5.6vw, 104px);
            height: clamp(60px, 5.6vw, 104px);
            border-radius: 50%;
            background: #fbf4ee;
            border: 1px solid #ddd0c3;
            color: var(--pe-ink, #1a1a1a);
            transition: background .3s, border-color .3s, transform .4s cubic-bezier(.2, .6, .2, 1);
        }
        .pe-row-arrow svg { transition: transform .4s cubic-bezier(.2, .6, .2, 1); }
        .pe-row:hover .pe-row-arrow, .pe-row-arrow:focus-visible {
            background: var(--pe-coral, #ff7b85);
            border-color: var(--pe-coral, #ff7b85);
            outline: none;
        }
        .pe-row:hover .pe-row-arrow svg { transform: rotate(45deg); }

        /* scroll reveal (only when JS is on) */
        .pe-js .pe-row { opacity: 0; transform: translateY(48px); transition: opacity .8s ease, transform .8s cubic-bezier(.2, .6, .2, 1); }
        .pe-js .pe-row.is-in { opacity: 1; transform: none; }

        @media (max-width: 820px) {
            .pe-row { grid-template-columns: 1fr; gap: 24px; }
            .pe-row-arrow { margin-top: 24px; }
            .pe-pills > * { padding: 6px 22px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .pe-js .pe-row { opacity: 1; transform: none; transition: none; }
        }
    </style>
@endonce