@php
    $cardImage = $post->featured_image ?? null;
    $cardUrl = $post->public_url ?? '#';
    $cardCategory = $post->categories->first() ?? null;
    $cardExcerpt = $post->excerpt ?? null;
    $showExcerpt = isset($showExcerpt) ? $showExcerpt : true;
@endphp

<article class="pe-card">
    <a href="{{ $cardUrl }}" class="pe-card-media" tabindex="-1" aria-hidden="true">
        @if($cardImage)
            <img src="{{ $cardImage }}" alt="" loading="lazy">
        @else
            <span class="pe-card-placeholder">
                <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </span>
        @endif
    </a>

    <div class="pe-card-body">
        <p class="pe-card-meta">
            @if($cardCategory)
                <span class="pe-card-cat">{{ $cardCategory->name }}</span>
            @endif
            @if($post->published_at)
                <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('F Y') }}</time>
            @endif
        </p>

        <h2 class="pe-card-title"><a href="{{ $cardUrl }}">{{ $post->title ?? '' }}</a></h2>

        @if($showExcerpt && $cardExcerpt)
            <p class="pe-card-excerpt">{{ $cardExcerpt }}</p>
        @endif

        @if(optional($post->author)->name)
            <p class="pe-card-author">{{ $post->author->name }}</p>
        @endif
    </div>
</article>

@once
    <style>
        .pe-card {
            display: flex;
            flex-direction: column;
            gap: 20px;
            color: var(--pe-ink, #2b2540);
        }
        .pe-card-media {
            display: block;
            aspect-ratio: 4 / 5;
            overflow: hidden;
            border-radius: 200px 200px 6px 6px; /* soft Parisian window arch */
            background: var(--pe-blush, #f8e4e6);
            border: 1px solid var(--pe-line, #ecd3d7);
        }
        .pe-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .8s cubic-bezier(.2, .6, .2, 1);
        }
        .pe-card:hover .pe-card-media img { transform: scale(1.04); }
        .pe-card-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pe-rose, #b8325c);
            opacity: .5;
        }
        .pe-card-body {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 0 4px;
            text-align: center;
        }
        .pe-card-meta {
            margin: 0;
            display: flex;
            justify-content: center;
            gap: 14px;
            font-family: var(--pe-font-body, 'Jost', system-ui, sans-serif);
            font-size: 13px;
            font-weight: 300;
            color: var(--pe-muted, #7d7390);
        }
        .pe-card-cat {
            color: var(--pe-rose, #b8325c);
            font-style: italic;
            font-family: var(--pe-font-heading, 'Cormorant Garamond', Georgia, serif);
            font-size: 16px;
        }
        .pe-card-title {
            margin: 0;
            font-family: var(--pe-font-heading, 'Cormorant Garamond', Georgia, serif);
            font-size: 26px;
            font-weight: 400;
            line-height: 1.2;
            letter-spacing: -0.005em;
        }
        .pe-card-title a {
            color: inherit;
            text-decoration: none;
            background: linear-gradient(var(--pe-rose, #b8325c), var(--pe-rose, #b8325c)) 50% 100% / 0 1px no-repeat;
            transition: background-size .4s ease;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .pe-card:hover .pe-card-title a,
        .pe-card-title a:focus-visible { background-size: 60% 1px; }
        .pe-card-title a:focus-visible { outline: 2px solid var(--pe-rose, #b8325c); outline-offset: 4px; }
        .pe-card-excerpt {
            margin: 0;
            font-family: var(--pe-font-body, 'Jost', system-ui, sans-serif);
            font-size: 14.5px;
            font-weight: 300;
            line-height: 1.7;
            color: var(--pe-muted, #7d7390);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .pe-card-author {
            margin: 4px 0 0;
            font-family: var(--pe-font-body, 'Jost', system-ui, sans-serif);
            font-size: 12.5px;
            font-weight: 300;
            color: var(--pe-muted, #7d7390);
        }
        @media (prefers-reduced-motion: reduce) {
            .pe-card-media img, .pe-card-title a { transition: none; }
            .pe-card:hover .pe-card-media img { transform: none; }
        }
    </style>
@endonce