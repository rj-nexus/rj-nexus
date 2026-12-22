{{--
    Cup & Glass carousel

    Usage:
    @include('partials.cup-carousel', [
        'title'     => null,                       // optional: if empty, NO title/space is rendered
        'linkUrl'   => route('menu'),              // optional: "Discover the menu" link
        'linkLabel' => __('Discover the menu'),
        'items'     => [
            ['image' => asset('img/pizza.jpg'), 'title' => 'Pizza',  'desc' => '12 €', 'type' => 'cup'],   // type: cup | glass (optional, alternates by default)
            ['image' => asset('img/tots.jpg'),  'title' => 'Tots',   'desc' => '8 €'],
        ],
    ])
--}}
@php
    $items     = $items ?? [];
    $title     = $title ?? null;
    $linkUrl   = $linkUrl ?? null;
    $linkLabel = $linkLabel ?? __('Discover the menu');
    $uid       = 'cc-' . substr(md5(uniqid('', true)), 0, 8);
@endphp

@if (count($items))
<section id="{{ $uid }}" class="cc" aria-label="{{ $title ?: __('Menu highlights') }}">

    {{-- Shared clip shapes for the vessels --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <defs>
            <clipPath id="{{ $uid }}-cup"><path d="M34 76 C36 134 58 156 96 156 C134 156 156 134 158 76 Z"/></clipPath>
            <clipPath id="{{ $uid }}-glass"><path d="M64 30 C60 84 72 116 100 118 C128 116 140 84 136 30 Z"/></clipPath>
        </defs>
    </svg>

    {{-- Toolbar is rendered ONLY when there is something to show (no reserved empty space) --}}
    @if ($title || $linkUrl)
        <div class="cc-bar">
            @if ($title)
                <h2 class="cc-title">{{ $title }}</h2>
            @endif
            @if ($linkUrl)
                <a href="{{ $linkUrl }}" class="cc-link">
                    <span>{{ $linkLabel }}</span>
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            @endif
        </div>
    @endif

    <div class="cc-viewport">
        <div class="cc-track">
            @foreach ($items as $i => $item)
                @php $type = $item['type'] ?? ($i % 2 ? 'glass' : 'cup'); @endphp
                <article class="cc-item" tabindex="0" role="button" aria-label="{{ $item['title'] ?? '' }}">
                    <div class="cc-stage">
                        {{-- Default state: square photo --}}
                        <img class="cc-photo" src="{{ $item['image'] }}" alt="{{ $item['title'] ?? '' }}" loading="lazy" draggable="false">

                        {{-- Hover state: the photo "pours" into the vessel --}}
                        <svg class="cc-vessel" viewBox="0 0 200 200" aria-hidden="true" focusable="false">
                            @if ($type === 'glass')
                                <g clip-path="url(#{{ $uid }}-glass)">
                                    <g class="cc-fill" style="--cc-drop:60px">
                                        <image href="{{ $item['image'] }}" x="60" y="62" width="80" height="58" preserveAspectRatio="xMidYMid slice"/>
                                    </g>
                                    <path d="M74 40 C72 70 78 92 88 104" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" opacity=".5"/>
                                </g>
                                <path class="cc-line" pathLength="1" d="M64 30 C60 84 72 116 100 118 C128 116 140 84 136 30"/>
                                <ellipse class="cc-line" pathLength="1" cx="100" cy="30" rx="36" ry="6"/>
                                <path class="cc-line" pathLength="1" d="M100 118 L100 166"/>
                                <ellipse class="cc-line" pathLength="1" cx="100" cy="172" rx="34" ry="6"/>
                            @else
                                <path class="cc-steam" d="M84 60 C78 50 90 44 84 34" fill="none"/>
                                <path class="cc-steam" d="M106 60 C100 50 112 44 106 34" fill="none"/>
                                <g clip-path="url(#{{ $uid }}-cup)">
                                    <g class="cc-fill" style="--cc-drop:64px">
                                        <image href="{{ $item['image'] }}" x="34" y="98" width="124" height="60" preserveAspectRatio="xMidYMid slice"/>
                                    </g>
                                    <path d="M48 96 C50 120 58 134 70 142" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" opacity=".5"/>
                                </g>
                                <path class="cc-line" pathLength="1" d="M34 76 C36 134 58 156 96 156 C134 156 156 134 158 76"/>
                                <ellipse class="cc-line" pathLength="1" cx="96" cy="76" rx="62" ry="8"/>
                                <path class="cc-line" pathLength="1" d="M156 90 C184 88 184 132 148 134"/>
                                <ellipse class="cc-line" pathLength="1" cx="96" cy="167" rx="76" ry="8"/>
                            @endif
                        </svg>
                    </div>

                    @if (!empty($item['title']) || !empty($item['desc']))
                        <div class="cc-cap">
                            @if (!empty($item['title'])) <div class="cc-name">{{ $item['title'] }}</div> @endif
                            @if (!empty($item['desc']))  <div class="cc-desc">{{ $item['desc'] }}</div> @endif
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>

<style>
    .cc {
        --cc-bg: #faf6ef;
        --cc-ink: #2a2218;
        --cc-muted: #7a6c58;
        --cc-tile: #f1e9db;
        --cc-gold: #c8a65a;
        --cc-w: clamp(170px, 22vw, 260px);
        --cc-gap: clamp(16px, 3vw, 40px);
        padding: 28px 0 40px;          /* compact: no reserved empty area */
        background: var(--cc-bg);
        color: var(--cc-ink);
    }

    /* Toolbar (only exists when title/link is given) */
    .cc-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 0 clamp(16px, 4vw, 64px);
        margin-bottom: 20px;
    }
    .cc-title { margin: 0; font: 700 clamp(22px, 3vw, 32px)/1.15 Georgia, 'Times New Roman', serif; }
    .cc-link {
        display: inline-flex; align-items: center; gap: 8px;
        margin-inline-start: auto;
        font: italic 700 15px/1 Georgia, 'Times New Roman', serif;
        color: var(--cc-ink); text-decoration: none;
    }
    .cc-link svg { transition: transform .25s; }
    .cc-link:hover svg { transform: translateX(4px); }

    /* Viewport + marquee */
    .cc-viewport {
        overflow-x: auto;
        scroll-snap-type: x proximity;
        scrollbar-width: none;
        padding: 10px 0 6px;
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 6%, #000 94%, transparent);
        mask-image: linear-gradient(90deg, transparent, #000 6%, #000 94%, transparent);
    }
    .cc-viewport::-webkit-scrollbar { display: none; }
    .cc-track { display: flex; width: max-content; direction: ltr; }
    .cc.is-marquee .cc-viewport { overflow: hidden; }
    .cc.is-marquee .cc-track { animation: cc-run var(--cc-dur, 60s) linear infinite; }
    .cc.is-marquee .cc-track:hover,
    .cc.is-marquee.is-paused .cc-track { animation-play-state: paused; }
    @keyframes cc-run { to { transform: translateX(-50%); } }

    /* Item: --on drives every transition (0 = photo, 1 = in the vessel) */
    .cc-item {
        --on: 0;
        --dl: 0;
        flex: 0 0 var(--cc-w);
        width: var(--cc-w);
        margin-inline-end: var(--cc-gap);
        scroll-snap-align: center;
        outline: 0;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
    }
    .cc-item.is-open,
    .cc-item:focus-visible { --on: 1; --dl: 1; }
    @media (hover: hover) {
        .cc-item:hover { --on: 1; --dl: 1; }
    }

    /* Square tile */
    .cc-stage {
        position: relative;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        border-radius: 20px;
        background: var(--cc-tile);
        box-shadow: 0 0 0 1px rgba(200, 166, 90, calc(var(--on) * .7)), 0 10px 24px -16px rgba(42, 34, 24, .45);
        transform: translateY(calc(var(--on) * -4px));
        transition: transform .35s ease, box-shadow .35s ease;
    }
    .cc-photo {
        position: absolute; inset: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        border-radius: 20px;
        opacity: calc(1 - var(--on));
        transform: scale(calc(1 - var(--on) * .45)) translateY(calc(var(--on) * 16%));
        transition: opacity .35s ease, transform .45s cubic-bezier(.4, 0, .2, 1);
        user-select: none;
    }

    /* Vessel */
    .cc-vessel {
        position: absolute; inset: 0;
        width: 100%; height: 100%;
        opacity: var(--on);
        transition: opacity .25s ease calc(var(--dl) * .12s);
    }
    .cc-line {
        fill: none;
        stroke: var(--cc-ink);
        stroke-width: 3.5;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-dasharray: 1.001;
        stroke-dashoffset: calc(1 - var(--on));
        transition: stroke-dashoffset .7s ease calc(var(--dl) * .15s);
    }
    .cc-steam {
        stroke: #b9a98f; stroke-width: 2.5; stroke-linecap: round;
        opacity: calc(var(--on) * .8);
        transition: opacity .5s ease calc(var(--dl) * .9s);
    }
    .cc-fill {
        transform: translateY(calc((1 - var(--on)) * var(--cc-drop, 60px)));
        transition: transform .9s cubic-bezier(.2, .8, .2, 1) calc(var(--dl) * .45s);
    }

    /* Caption */
    .cc-cap { margin-top: 12px; text-align: center; }
    .cc-name { font: 700 17px/1.25 Georgia, 'Times New Roman', serif; }
    .cc-desc { margin-top: 2px; font-size: 13px; color: var(--cc-muted); }

    @media (prefers-reduced-motion: reduce) {
        .cc * { transition-duration: .01ms !important; transition-delay: 0s !important; animation: none !important; }
    }
</style>

<script>
(function () {
    var root = document.getElementById(@json($uid));
    if (!root) return;

    var track = root.querySelector('.cc-track');
    var originals = Array.prototype.slice.call(track.children);
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var canHover = window.matchMedia('(hover: hover)').matches;

    function setOpen(item) {
        var wasOpen = item.classList.contains('is-open');
        track.querySelectorAll('.is-open').forEach(function (el) { el.classList.remove('is-open'); });
        root.classList.toggle('is-paused', !wasOpen);
        if (!wasOpen) item.classList.add('is-open');
    }

    // Touch devices have no hover: tap toggles the vessel
    track.addEventListener('click', function (e) {
        if (canHover) return;
        var item = e.target.closest('.cc-item');
        if (item) setOpen(item);
    });
    track.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter' && e.key !== ' ') return;
        var item = e.target.closest('.cc-item');
        if (item) { e.preventDefault(); setOpen(item); }
    });

    if (reduce) return;   // plain swipe/scroll row, no auto-run

    // Endless marquee: fill at least one viewport, then duplicate the whole set once
    function clone(el) {
        var c = el.cloneNode(true);
        c.setAttribute('aria-hidden', 'true');
        c.tabIndex = -1;
        return c;
    }
    var guard = 0;
    while (track.scrollWidth < root.clientWidth && guard++ < 20) {
        originals.forEach(function (el) { track.appendChild(clone(el)); });
    }
    Array.prototype.slice.call(track.children).forEach(function (el) { track.appendChild(clone(el)); });

    var speed = 40; // px per second
    track.style.setProperty('--cc-dur', Math.round(track.scrollWidth / 2 / speed) + 's');
    root.classList.add('is-marquee');
})();
</script>
@endif