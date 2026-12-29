@php
    $uid = 'lbcat_' . substr(md5(uniqid('', true)), 0, 8);

    $resolveMedia = function ($media) {
        $media = trim((string) $media);
        if ($media === '' || preg_match('#^\s*(javascript|data|vbscript):#i', $media)) return '';
        if (str_starts_with($media, 'http://') || str_starts_with($media, 'https://') || str_starts_with($media, '//')) return $media;
        return asset(ltrim($media, '/'));
    };

    $hexToRgba = function (string $hex, float $alpha = 1.0, string $fallback = '45, 36, 24'): string {
        $hex = ltrim(trim($hex), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (strlen($hex) !== 6 || !ctype_xdigit($hex)) {
            return "rgba({$fallback}, {$alpha})";
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        return "rgba({$r}, {$g}, {$b}, {$alpha})";
    };

    // Plain colors only, so nothing can break out of the style attribute.
    $safeColor = function ($v, $fallback) {
        $v = trim((string) $v);
        return preg_match('/^(#[0-9a-f]{3,8}|[a-z]+|(rgb|hsl)a?\([0-9\s.,%\/-]+\))$/i', $v) ? $v : $fallback;
    };

    $sectionTitle = trim((string) ($settings['section_title'] ?? ''));
    $introText    = trim((string) ($settings['intro_text'] ?? ''));
    $wineNote     = trim((string) ($settings['wine_note'] ?? ''));
    $bgColor      = $safeColor($settings['bg_color'] ?? '', '#f5efe3');
    $textColor    = $safeColor($settings['text_color'] ?? '', '#1a1a1a');
    $overlayColor = $safeColor($settings['overlay_color'] ?? '', '#2d2418');
    $accentColor  = $safeColor($settings['accent_color'] ?? '', '#c9a961');

    $fallbacks = [
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1798092345/services2.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1798092345/services3.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1798092345/services1.webp',
    ];

    $cards = [];
    for ($i = 1; $i <= 3; $i++) {
        $title = trim((string) ($settings["card{$i}_title"] ?? ''));
        $desc  = trim((string) ($settings["card{$i}_desc"] ?? ''));
        $img   = $resolveMedia($settings["card{$i}_image"] ?? '') ?: $fallbacks[$i - 1];
        if ($title !== '' || $desc !== '') {
            $cards[] = ['title' => $title, 'desc' => $desc, 'image' => $img];
        }
    }

    $iconWine = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2h8l1 7a5 5 0 01-10 0l1-7z"/><path d="M7.4 7h9.2" opacity=".55"/><path d="M12 14v7M8 21h8"/></svg>';
    $iconCoffee = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9h13v5a5 5 0 01-5 5H9a5 5 0 01-5-5V9z"/><path d="M17 10h1.5a2.5 2.5 0 010 5H17"/><path d="M8 2.5c0 1.2 1 1.3 1 2.5M12 2.5c0 1.2 1 1.3 1 2.5"/><path d="M3 21.5h15"/></svg>';

    $coffeeRe = '/kofe|coffee|caf[eé]|espresso|cappuccino|latte|çay|\btea\b/iu';
    $wineRe   = '/wine|şərab|serab|sərab|vino|champagne|şampan|cocktail|kokteyl|gala/iu';

    foreach ($cards as $k => $c) {
        if (preg_match($coffeeRe, $c['title'])) {
            $cards[$k]['icon'] = $iconCoffee;
        } elseif (preg_match($wineRe, $c['title'])) {
            $cards[$k]['icon'] = $iconWine;
        } elseif (preg_match($coffeeRe, $c['desc'])) {
            $cards[$k]['icon'] = $iconCoffee;
        } else {
            $cards[$k]['icon'] = $iconWine;
        }
    }

    // Overlay is slightly see-through now (glass effect), so the photo shows through the dark moon.
    $ovSolid = $hexToRgba($overlayColor, 0.78);
    $acRim   = $hexToRgba($accentColor, 0.85, '201, 169, 97');

    $vars = '--ov: ' . $ovSolid . '; --ac: ' . $accentColor . '; --ac-rim: ' . $acRim . ';';
@endphp

<section class="rj-lb-cat" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; {{ $vars }}">
    <script>document.currentScript.parentNode.classList.add('anim');</script>

    <div class="rj-lb-cat-container">
        @if($sectionTitle !== '' || $introText !== '' || $wineNote !== '')
            <div class="rj-lb-cat-head">
                <span class="rj-lb-cat-moon" aria-hidden="true">{!! $iconWine !!}</span>
                @if($sectionTitle !== '')
                    <h2 class="rj-lb-cat-header">{{ $sectionTitle }}</h2>
                @endif
                @if($introText !== '')
                    <p class="rj-lb-cat-intro">{{ $introText }}</p>
                @endif
                @if($wineNote !== '')
                    <p class="rj-lb-cat-note">{{ $wineNote }}</p>
                @endif
            </div>
        @endif

        @if(!empty($cards))
            <div class="rj-lb-cat-grid">
                @foreach($cards as $n => $card)
                    <article class="rj-lb-cat-card" style="--i: {{ $n }};" tabindex="0" role="button" aria-expanded="false" aria-label="{{ $card['title'] }}">
                        <div class="rj-lb-cat-media">
                            <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}" loading="lazy" decoding="async">
                        </div>

                        <span class="rj-lb-cat-shade" aria-hidden="true"></span>
                        <span class="rj-lb-cat-num" aria-hidden="true">{{ str_pad((string) ($n + 1), 2, '0', STR_PAD_LEFT) }}</span>

                        {{-- Crescent: a smaller gold circle peeks out above the main dark circle --}}
                        <span class="rj-lb-cat-ring is-back" aria-hidden="true"></span>
                        <span class="rj-lb-cat-ring is-front" aria-hidden="true"></span>

                        <div class="rj-lb-cat-body">
                            <span class="rj-lb-cat-mini" aria-hidden="true">{!! $card['icon'] !!}</span>

                            @if($card['title'] !== '')
                                <h3 class="rj-lb-cat-title">{{ $card['title'] }}</h3>
                            @endif

                            @if($card['desc'] !== '')
                                <span class="rj-lb-cat-line" aria-hidden="true"></span>
                                <div class="rj-lb-cat-more">
                                    <div>
                                        <p class="rj-lb-cat-desc">{{ $card['desc'] }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-cat {
            position: relative;
            width: 100%;
            box-sizing: border-box;
            padding: clamp(48px, 7vw, 110px) clamp(16px, 4vw, 64px);
            font-family: 'Inter', var(--rj-font-body, sans-serif);
            overflow: hidden;
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-cat-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* ===== Heading ===== */
        #{{ $uid }} .rj-lb-cat-head {
            max-width: 820px;
            margin: 0 auto clamp(34px, 4.5vw, 64px);
            text-align: center;
        }

        #{{ $uid }} .rj-lb-cat-moon {
            display: inline-flex;
            width: 30px;
            height: 30px;
            margin-bottom: 14px;
            color: var(--ac);
        }

        #{{ $uid }} .rj-lb-cat-moon svg { width: 100%; height: 100%; }

        #{{ $uid }} .rj-lb-cat-header {
            margin: 0 0 clamp(14px, 1.8vw, 22px);
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            font-size: clamp(28px, 3.6vw, 52px);
            line-height: 1.15;
            letter-spacing: -0.01em;
        }

        #{{ $uid }} .rj-lb-cat-intro {
            margin: 0 auto 14px;
            max-width: 700px;
            font-size: clamp(15px, 1.15vw, 17px);
            line-height: 1.7;
            opacity: 0.88;
        }

        #{{ $uid }} .rj-lb-cat-note {
            margin: 0;
            font-size: clamp(13px, 1vw, 15px);
            font-style: italic;
            font-weight: 600;
            line-height: 1.5;
            color: var(--ac);
        }

        /* ===== Grid ===== */
        #{{ $uid }} .rj-lb-cat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: clamp(14px, 1.8vw, 26px);
        }

        /* ===== Card ===== */
        #{{ $uid }} .rj-lb-cat-card {
            --rest: 82%;          /* front circle: only the top arc peeks out (JS refines this to fit the text) */
            --rest-b: 74.7%;      /* gold back circle sits a little higher => crescent */
            --open: 56%;          /* front circle rises to ~2/3 of the card */
            --open-b: 42.2%;
            --ease: cubic-bezier(.22, 1, .36, 1);

            position: relative;
            isolation: isolate;
            aspect-ratio: 3 / 4;
            border-radius: 26px;
            overflow: hidden;
            cursor: pointer;
            outline: none;
            background: #d9cbb5;
            box-shadow: 0 22px 50px rgba(30, 22, 10, 0.18);
            -webkit-tap-highlight-color: transparent;
        }

        #{{ $uid }} .rj-lb-cat-card:focus-visible {
            box-shadow: 0 0 0 3px var(--ac), 0 22px 50px rgba(30, 22, 10, 0.18);
        }

        #{{ $uid }} .rj-lb-cat-media {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-cat-media img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1);
            transition: transform 1.4s var(--ease), filter 0.9s ease;
        }

        #{{ $uid }} .rj-lb-cat-shade {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: linear-gradient(to bottom, rgba(10, 8, 5, 0.45) 0%, rgba(10, 8, 5, 0) 28%);
        }

        #{{ $uid }} .rj-lb-cat-num {
            position: absolute;
            top: 20px;
            left: 24px;
            z-index: 6;
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.22em;
            color: #fff;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
            transition: color .5s ease;
        }

        #{{ $uid }} .rj-lb-cat-num::after {
            content: "";
            width: 30px;
            height: 1px;
            background: currentColor;
            opacity: .8;
            transition: width .7s var(--ease);
        }

        /* ----- Crescent circles ----- */
        #{{ $uid }} .rj-lb-cat-ring {
            position: absolute;
            left: 50%;
            bottom: 0;
            aspect-ratio: 1 / 1;
            border-radius: 50%;
            pointer-events: none;
            will-change: transform;
        }

        /* front: big dark moon (radius = card width) */
        #{{ $uid }} .rj-lb-cat-ring.is-front {
            z-index: 3;
            width: 200%;
            background-color: var(--ov);
            background-image: radial-gradient(ellipse 60% 22% at 50% 0%, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0) 100%);
            box-shadow: inset 0 2px 0 var(--ac-rim);
            -webkit-backdrop-filter: blur(7px) saturate(1.15);
            backdrop-filter: blur(7px) saturate(1.15);
            transform: translate(-50%, var(--rest));
            transition: transform 1.05s var(--ease) 0.07s;
        }

        /* back: smaller gold circle, lifted a bit => the visible sliver is a crescent that thins out toward the edges */
        #{{ $uid }} .rj-lb-cat-ring.is-back {
            z-index: 2;
            width: 160%;
            background: linear-gradient(to bottom, var(--ac) 0%, var(--ac) 40%, rgba(255, 255, 255, 0) 100%);
            transform: translate(-50%, var(--rest-b));
            transition: transform 0.9s var(--ease);
        }

        #{{ $uid }}.is-fitting .rj-lb-cat-ring { transition: none !important; }

        /* ----- Text ----- */
        #{{ $uid }} .rj-lb-cat-body {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 5;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 9% clamp(20px, 2.2vw, 32px);
            text-align: center;
            color: #fff;
        }

        #{{ $uid }} .rj-lb-cat-mini {
            width: 28px;
            height: 28px;
            margin-bottom: 8px;
            color: var(--ac);
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.35));
            transition: transform 1s var(--ease);
        }

        #{{ $uid }} .rj-lb-cat-mini svg { display: block; width: 100%; height: 100%; }

        #{{ $uid }} .rj-lb-cat-title {
            margin: 0;
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            font-size: clamp(20px, 1.9vw, 28px);
            line-height: 1.22;
            color: #fff;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.55);
        }

        #{{ $uid }} .rj-lb-cat-line {
            display: block;
            width: 0;
            height: 2px;
            margin: 0 auto;
            background: var(--ac);
            border-radius: 2px;
            opacity: 0;
            transition: width .8s var(--ease) .15s, margin .8s var(--ease) .15s, opacity .4s ease .15s;
        }

        #{{ $uid }} .rj-lb-cat-more {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.9s var(--ease);
        }

        #{{ $uid }} .rj-lb-cat-more > div {
            min-height: 0;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-cat-desc {
            margin: 0;
            font-size: clamp(13.5px, 1.05vw, 15.5px);
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.94);
            text-shadow: 0 1px 10px rgba(0, 0, 0, 0.5);
            display: -webkit-box;
            -webkit-line-clamp: 8;
            -webkit-box-orient: vertical;
            overflow: hidden;
            opacity: 0;
            transform: translateY(18px);
            transition: opacity .5s ease, transform .8s var(--ease);
        }

        /* ===== Open state: keyboard focus + tap (JS) ===== */
        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-ring.is-front,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-ring.is-front { transform: translate(-50%, var(--open)); }

        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-ring.is-back,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-ring.is-back { transform: translate(-50%, var(--open-b)); }

        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-media img,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-media img { transform: scale(1.08); filter: saturate(1.1); }

        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-line,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-line { width: 54px; margin: 14px auto 0; opacity: 1; }

        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-more,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-more { grid-template-rows: 1fr; }

        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-desc,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-desc { opacity: 1; transform: none; transition-delay: .3s; }

        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-mini,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-mini { transform: translateY(-3px) rotate(-10deg) scale(1.12); }

        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-num,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-num { color: var(--ac); }

        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-num::after,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-num::after { width: 54px; }

        /* ===== Open state: mouse hover (real hover devices only) ===== */
        @media (hover: hover) {
            #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-ring.is-front { transform: translate(-50%, var(--open)); }
            #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-ring.is-back { transform: translate(-50%, var(--open-b)); }
            #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-media img { transform: scale(1.08); filter: saturate(1.1); }
            #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-line { width: 54px; margin: 14px auto 0; opacity: 1; }
            #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-more { grid-template-rows: 1fr; }
            #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-desc { opacity: 1; transform: none; transition-delay: .3s; }
            #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-mini { transform: translateY(-3px) rotate(-10deg) scale(1.12); }
            #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-num { color: var(--ac); }
            #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-num::after { width: 54px; }
        }

        /* ===== Intro: the crescents rise into place when the section scrolls into view ===== */
        @keyframes {{ $uid }}-front { from { transform: translate(-50%, 104%); } }
        @keyframes {{ $uid }}-back  { from { transform: translate(-50%, 104%); } }
        @keyframes {{ $uid }}-body  { from { opacity: 0; transform: translateY(22px); } }
        @keyframes {{ $uid }}-img   { from { transform: scale(1.16); } }

        #{{ $uid }}.anim .rj-lb-cat-card:not(.is-in) .rj-lb-cat-ring { opacity: 0; }
        #{{ $uid }}.anim .rj-lb-cat-card:not(.is-in) .rj-lb-cat-body,
        #{{ $uid }}.anim .rj-lb-cat-card:not(.is-in) .rj-lb-cat-num { opacity: 0; }

        #{{ $uid }}.anim .rj-lb-cat-card.is-in .rj-lb-cat-ring.is-back { animation: {{ $uid }}-back 1.25s var(--ease) calc(var(--i) * .16s + .05s) backwards; }
        #{{ $uid }}.anim .rj-lb-cat-card.is-in .rj-lb-cat-ring.is-front { animation: {{ $uid }}-front 1.35s var(--ease) calc(var(--i) * .16s + .14s) backwards; }
        #{{ $uid }}.anim .rj-lb-cat-card.is-in .rj-lb-cat-body { animation: {{ $uid }}-body 1s var(--ease) calc(var(--i) * .16s + .55s) backwards; }
        #{{ $uid }}.anim .rj-lb-cat-card.is-in .rj-lb-cat-num { animation: {{ $uid }}-body 1s var(--ease) calc(var(--i) * .16s + .35s) backwards; }
        #{{ $uid }}.anim .rj-lb-cat-card.is-in .rj-lb-cat-media img { animation: {{ $uid }}-img 1.8s var(--ease) calc(var(--i) * .16s) backwards; }

        /* ===== Responsive ===== */
        @media (max-width: 1100px) {
            #{{ $uid }} .rj-lb-cat-title { font-size: clamp(18px, 2.2vw, 24px); }
        }

        @media (max-width: 860px) {
            #{{ $uid }} .rj-lb-cat-grid {
                grid-template-columns: minmax(0, 1fr);
                max-width: 560px;
                margin: 0 auto;
            }

            /* 4:5 card => adjust how high the circles rise */
            #{{ $uid }} .rj-lb-cat-card {
                aspect-ratio: 4 / 5;
                --rest: 80%;
                --rest-b: 72.2%;
                --open: 58.7%;
                --open-b: 45.6%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-cat-ring,
            #{{ $uid }} .rj-lb-cat-media img,
            #{{ $uid }} .rj-lb-cat-more,
            #{{ $uid }} .rj-lb-cat-desc,
            #{{ $uid }} .rj-lb-cat-line,
            #{{ $uid }} .rj-lb-cat-mini,
            #{{ $uid }} .rj-lb-cat-num::after {
                transition: none !important;
            }

            #{{ $uid }}.anim .rj-lb-cat-card .rj-lb-cat-ring,
            #{{ $uid }}.anim .rj-lb-cat-card .rj-lb-cat-body,
            #{{ $uid }}.anim .rj-lb-cat-card .rj-lb-cat-num,
            #{{ $uid }}.anim .rj-lb-cat-card .rj-lb-cat-media img {
                animation: none !important;
            }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var cards = [].slice.call(root.querySelectorAll('.rj-lb-cat-card'));

        function setOpen(card, on) {
            card.classList.toggle('is-open', on);
            card.setAttribute('aria-expanded', on ? 'true' : 'false');
        }

        // Tap / click / Enter toggles a card (this is how it works on touch screens; mouse users get hover too).
        cards.forEach(function (card) {
            card.addEventListener('click', function () {
                var willOpen = !card.classList.contains('is-open');

                cards.forEach(function (other) {
                    if (other !== card) setOpen(other, false);
                });

                setOpen(card, willOpen);
            });

            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    card.click();
                }
            });
        });

        document.addEventListener('click', function (e) {
            if (!root.contains(e.target)) {
                cards.forEach(function (c) { setOpen(c, false); });
            }
        });

        // Fit the resting dome to the real text: the icon and every title line stay inside the arc,
        // however long the titles are. All cards share the same height so the row looks even.
        function fit() {
            if (!cards.length) return;

            var W = cards[0].offsetWidth;
            var H = cards[0].offsetHeight;
            if (!W || !H) return;

            var need = 0;
            var halfText = 0;

            cards.forEach(function (card) {
                var body = card.querySelector('.rj-lb-cat-body');
                var mini = card.querySelector('.rj-lb-cat-mini');
                var title = card.querySelector('.rj-lb-cat-title');
                if (!body || !title) return;

                var padB = parseFloat(getComputedStyle(body).paddingBottom) || 0;
                var h = padB + title.offsetHeight + 2 + (mini ? mini.offsetHeight + 8 : 0);

                need = Math.max(need, h);
                halfText = Math.max(halfText, title.offsetWidth / 2);
            });

            // the arc drops toward the sides; text must still clear it at its left / right ends
            var R = W;
            var dx = Math.min(halfText, R * 0.98);
            var drop = R - Math.sqrt(R * R - dx * dx);

            var apex = need + drop + 18;
            apex = Math.min(apex, H * 0.6);
            apex = Math.max(apex, W * 0.22);

            var front = (1 - apex / (2 * W)) * 100;
            var back = (1 - (apex + W * 0.045) / (1.6 * W)) * 100;

            root.classList.add('is-fitting');

            cards.forEach(function (card) {
                card.style.setProperty('--rest', front.toFixed(2) + '%');
                card.style.setProperty('--rest-b', back.toFixed(2) + '%');
            });

            // flush styles, then re-enable transitions on the next frame
            void root.offsetWidth;
            requestAnimationFrame(function () { root.classList.remove('is-fitting'); });
        }

        fit();

        var fitTimer = 0;
        window.addEventListener('resize', function () {
            clearTimeout(fitTimer);
            fitTimer = setTimeout(fit, 120);
        });

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(fit);
        }

        window.addEventListener('load', fit);

        // Scroll-in: crescents rise when the grid becomes visible.
        function reveal(card) { card.classList.add('is-in'); }

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (!en.isIntersecting) return;
                    io.unobserve(en.target);
                    reveal(en.target);
                });
            }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

            cards.forEach(function (c) { io.observe(c); });
        } else {
            cards.forEach(reveal);
        }
    })();
    </script>
</section>