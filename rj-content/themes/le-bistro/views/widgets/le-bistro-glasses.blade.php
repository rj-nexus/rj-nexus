{{-- le-bistro::widgets.le-bistro-glasses  (receives only $settings from LeBistroGlassesWidget) --}}
@php
    $fallback = [
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797908503/gallery4.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797908504/gallery3.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797908505/gallery2.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797908506/gallery1.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797908507/gallery5.webp',
    ];

    // Collect image_1..image_5 (skip empty ones); fall back to demo images if none are set
    $images = [];
    foreach (range(1, 5) as $n) {
        $url = trim((string) ($settings['image_' . $n] ?? ''));
        if ($url !== '') {
            $images[] = $url;
        }
    }
    if (!$images) {
        $images = $fallback;
    }

    $bool = function ($key, $default) use ($settings) {
        return array_key_exists($key, $settings)
            ? filter_var($settings[$key], FILTER_VALIDATE_BOOLEAN)
            : $default;
    };
    $color = function ($key, $default) use ($settings) {
        $v = trim((string) ($settings[$key] ?? ''));
        return preg_match('/^#[0-9a-fA-F]{3,8}$/', $v) ? $v : $default;
    };

    $style      = ($settings['glass_style'] ?? 'coffee') === 'wine' ? 'wine' : 'coffee';
    $title      = trim((string) ($settings['title_text'] ?? ''));
    $showTitle  = $bool('title_enabled', false) && $title !== '';
    $autoplay   = $bool('autoplay', true);
    $speed      = max(1, min(10, (float) ($settings['speed'] ?? 3)));
    $bg         = $color('bg_color', '#faf6f0');
    $line       = $color('line_color', '#2d2418');
    $accent     = $color('accent_color', '#b05c3a');
    $textColor  = $color('text_color', '#2d2418');
    $uid        = 'lbg-' . substr(md5(uniqid('', true)), 0, 8);
@endphp

<section id="{{ $uid }}" class="cc" data-autoplay="{{ $autoplay ? 1 : 0 }}" data-speed="{{ $speed }}"
         style="--cc-bg: {{ $bg }}; --cc-ink: {{ $line }}; --cc-accent: {{ $accent }}; --cc-text: {{ $textColor }};"
         aria-label="{{ $showTitle ? $title : __('Gallery') }}">

    {{-- Clip shapes = the inside of the vessel (bowl + liquid surface), so the photo fills it edge to edge --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <defs>
            <clipPath id="{{ $uid }}-cup">
                <path d="M22 58 C24 118 52 150 92 150 C132 150 160 118 162 58 C162 51.92 130.66 47 92 47 C53.34 47 22 51.92 22 58 Z"/>
            </clipPath>
            <clipPath id="{{ $uid }}-glass">
                <path d="M56 24 C50 86 68 122 100 124 C132 122 150 86 144 24 C144 20.13 124.3 17 100 17 C75.7 17 56 20.13 56 24 Z"/>
            </clipPath>
        </defs>
    </svg>

    {{-- Title is rendered only when enabled: no reserved empty space --}}
    @if ($showTitle)
        <h2 class="cc-title">{{ $title }}</h2>
    @endif

    <div class="cc-viewport">
        <div class="cc-track">
            @foreach ($images as $img)
                <article class="cc-item" tabindex="0" role="button" aria-label="{{ __('Image') }} {{ $loop->iteration }}">
                    <div class="cc-stage">
                        {{-- Default: plain square photo --}}
                        <img class="cc-photo" src="{{ $img }}" alt="" loading="lazy" draggable="false">

                        {{-- Hover: vessel is drawn, steams, then the photo settles in and fills it completely --}}
                        <svg class="cc-vessel" viewBox="0 0 200 200" aria-hidden="true" focusable="false">
                            @if ($style === 'wine')
                                <circle class="cc-spark" cx="28" cy="42" r="3.2"/>
                                <circle class="cc-spark" cx="174" cy="62" r="2.6" style="--cc-s:.15s"/>
                                <circle class="cc-spark" cx="168" cy="22" r="2" style="--cc-s:.3s"/>

                                <g clip-path="url(#{{ $uid }}-glass)">
                                    <g class="cc-fill" style="--cc-drop:112px">
                                        <image href="{{ $img }}" x="50" y="17" width="100" height="108" preserveAspectRatio="xMidYMid slice"/>
                                        <path d="M68 36 C66 70 74 100 88 114" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" opacity=".45"/>
                                    </g>
                                </g>
                                <path class="cc-line" pathLength="1" d="M56 24 C50 86 68 122 100 124 C132 122 150 86 144 24"/>
                                <ellipse class="cc-line" pathLength="1" cx="100" cy="24" rx="44" ry="7"/>
                                <path class="cc-line" pathLength="1" d="M100 124 L100 168"/>
                                <ellipse class="cc-line" pathLength="1" cx="100" cy="174" rx="40" ry="7"/>
                            @else
                                <path class="cc-steam" d="M72 36 C64 26 80 20 72 8" fill="none"/>
                                <path class="cc-steam" d="M92 34 C84 24 100 18 92 6" fill="none" style="--cc-s:.15s"/>
                                <path class="cc-steam" d="M112 36 C104 26 120 20 112 8" fill="none" style="--cc-s:.3s"/>

                                <g clip-path="url(#{{ $uid }}-cup)">
                                    <g class="cc-fill" style="--cc-drop:110px">
                                        <image href="{{ $img }}" x="22" y="47" width="140" height="104" preserveAspectRatio="xMidYMid slice"/>
                                        <path d="M36 72 C38 106 52 128 72 138" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" opacity=".45"/>
                                    </g>
                                </g>
                                <path class="cc-line" pathLength="1" d="M22 58 C24 118 52 150 92 150 C132 150 160 118 162 58"/>
                                <ellipse class="cc-line" pathLength="1" cx="92" cy="58" rx="70" ry="11"/>
                                <path class="cc-line" pathLength="1" d="M159 76 C192 70 192 124 146 126"/>
                                <ellipse class="cc-line" pathLength="1" cx="92" cy="160" rx="80" ry="9"/>
                                <path class="cc-line" pathLength="1" d="M30 166 C50 176 134 176 154 166"/>
                            @endif
                        </svg>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<style>
    #{{ $uid }}.cc {
        --cc-n: 3;                              /* images visible in one row */
        --cc-gap: clamp(12px, 2vw, 32px);       /* total space between two images */
        padding: 28px 0 36px;
        background: var(--cc-bg);
        color: var(--cc-text);
    }
    #{{ $uid }} .cc-title {
        margin: 0 0 20px;
        padding: 0 clamp(16px, 4vw, 64px);
        text-align: center;
        font: 700 clamp(22px, 3vw, 32px)/1.15 Georgia, 'Times New Roman', serif;
        color: var(--cc-text);
    }

    #{{ $uid }} .cc-viewport {
        overflow-x: auto;
        scroll-snap-type: x proximity;
        scrollbar-width: none;
        padding: 12px 0 8px;
        container-type: inline-size;
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 2.5%, #000 97.5%, transparent);
        mask-image: linear-gradient(90deg, transparent, #000 2.5%, #000 97.5%, transparent);
    }
    #{{ $uid }} .cc-viewport::-webkit-scrollbar { display: none; }
    #{{ $uid }} .cc-track { display: flex; width: max-content; margin-inline: auto; direction: ltr; }
    #{{ $uid }}.is-marquee .cc-viewport { overflow: hidden; }
    #{{ $uid }}.is-marquee .cc-track { margin-inline: 0; animation: cc-run-{{ $uid }} var(--cc-dur, 60s) linear infinite; }
    #{{ $uid }}.is-marquee .cc-track:hover,
    #{{ $uid }}.is-marquee.is-paused .cc-track { animation-play-state: paused; }
    @keyframes cc-run-{{ $uid }} { to { transform: translateX(-50%); } }

    @media (max-width: 899px) { #{{ $uid }}.cc { --cc-n: 2; } }
    @media (max-width: 599px) { #{{ $uid }}.cc { --cc-n: 1.4; } }

    /* --on drives every transition: 0 = square photo, 1 = full vessel */
    #{{ $uid }} .cc-item {
        --on: 0;
        --dl: 0;
        /* n images exactly fill the row (vw first, container width where supported) */
        width: min(calc((100vw - var(--cc-n) * var(--cc-gap)) / var(--cc-n)), 560px);
        width: min(calc((100cqw - var(--cc-n) * var(--cc-gap)) / var(--cc-n)), 560px);
        flex: 0 0 auto;
        margin-inline: calc(var(--cc-gap) / 2);
        scroll-snap-align: center;
        outline: 0;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
    }
    #{{ $uid }} .cc-item.is-open,
    #{{ $uid }} .cc-item:focus-visible { --on: 1; --dl: 1; }
    @media (hover: hover) {
        #{{ $uid }} .cc-item:hover { --on: 1; --dl: 1; }
    }

    /* No tile, no border, no ring: the vessel itself is the frame */
    #{{ $uid }} .cc-stage {
        position: relative;
        aspect-ratio: 1 / 1;
        transform: translateY(calc(var(--on) * -4px));
        transition: transform .35s ease;
    }
    #{{ $uid }} .cc-photo {
        position: absolute; inset: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        border-radius: 18px;
        opacity: calc(1 - var(--on));
        transform: scale(calc(1 - var(--on) * .4)) translateY(calc(var(--on) * 14%));
        transition: opacity .3s ease, transform .4s cubic-bezier(.4, 0, .2, 1);
        user-select: none;
    }

    #{{ $uid }} .cc-vessel {
        position: absolute; inset: 0;
        width: 100%; height: 100%;
        overflow: visible;
        opacity: var(--on);
        transition: opacity .2s ease calc(var(--dl) * .1s);
    }
    #{{ $uid }} .cc-line {
        fill: none;
        stroke: var(--cc-ink);
        stroke-width: 4;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-dasharray: 1.001;
        stroke-dashoffset: calc(1 - var(--on));
        transition: stroke-dashoffset .7s ease calc(var(--dl) * .1s);
    }
    /* Photo "settles" into the vessel from below and fills it up to the rim */
    #{{ $uid }} .cc-fill {
        transform: translateY(calc((1 - var(--on)) * var(--cc-drop, 110px)));
        transition: transform 1s cubic-bezier(.2, .8, .2, 1) calc(var(--dl) * .5s);
    }
    #{{ $uid }} .cc-steam {
        stroke: color-mix(in srgb, var(--cc-accent) 70%, var(--cc-bg));
        stroke-width: 3;
        stroke-linecap: round;
        opacity: calc(var(--on) * .85);
        transform: translateY(calc((1 - var(--on)) * 10px));
        transition: opacity .6s ease calc(var(--dl) * (.35s + var(--cc-s, 0s))), transform .8s ease calc(var(--dl) * (.35s + var(--cc-s, 0s)));
    }
    #{{ $uid }} .cc-spark {
        fill: var(--cc-accent);
        opacity: calc(var(--on) * .8);
        transform: translateY(calc((1 - var(--on)) * 8px));
        transition: opacity .5s ease calc(var(--dl) * (.5s + var(--cc-s, 0s))), transform .7s ease calc(var(--dl) * (.5s + var(--cc-s, 0s)));
    }

    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} * { transition-duration: .01ms !important; transition-delay: 0s !important; animation: none !important; }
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
    var autoplay = root.getAttribute('data-autoplay') === '1';
    var speed = parseFloat(root.getAttribute('data-speed')) || 3;   // seconds per image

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

    if (!autoplay || reduce) return;

    function clone(el) {
        var c = el.cloneNode(true);
        c.setAttribute('aria-hidden', 'true');
        c.tabIndex = -1;
        return c;
    }

    // Fill at least one viewport, then duplicate the whole set once for a seamless loop
    var guard = 0;
    while (track.scrollWidth < root.clientWidth && guard++ < 20) {
        originals.forEach(function (el) { track.appendChild(clone(el)); });
    }
    Array.prototype.slice.call(track.children).forEach(function (el) { track.appendChild(clone(el)); });

    var step = track.children[1].offsetLeft - track.children[0].offsetLeft;   // one image + gap
    var pxPerSec = step / speed;
    track.style.setProperty('--cc-dur', Math.round(track.scrollWidth / 2 / pxPerSec) + 's');
    root.classList.add('is-marquee');
})();
</script>