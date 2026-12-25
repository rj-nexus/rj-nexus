@php
    $uid = 'lbos_' . substr(md5(uniqid('', true)), 0, 8);

    $title      = trim((string) ($settings['title'] ?? 'Our Story'));
    $introText  = trim((string) ($settings['intro_text'] ?? ''));
    $revealText = trim((string) ($settings['reveal_text'] ?? ''));

    // Mətn doldurulmayıbsa, fransız bistrosu üçün standart hekayə göstərilir
    if ($introText === '') {
        $introText = 'Born in the heart of the city, Le Bistro began with a simple idea: a table where good food, good wine and good company meet.';
    }
    if ($revealText === '') {
        $revealText = "Every dish we serve carries a little piece of Paris. Our chef cooks slowly and with patience, using produce from local markets and recipes passed from one kitchen to the next.\nCome as a guest, leave as a friend. Bon appétit.";
    }

    // Rəngləri təhlükəsiz saxlayırıq (style atributundan çıxmasın)
    $safe = fn ($v, $d) => preg_match('/^(#[0-9a-f]{3,8}|[a-z]+|(rgb|hsl)a?\([0-9\s.,%\/-]+\))$/i', trim((string) $v)) ? trim((string) $v) : $d;

    $bgColor     = $safe($settings['bg_color'] ?? '#faf6f0', '#faf6f0');
    $textColor   = $safe($settings['text_color'] ?? '#2d2418', '#2d2418');
    $accentColor = $safe($settings['accent_color'] ?? '#b05c3a', '#b05c3a');

    // İstəyə bağlı: menyunun hündürlüyünü əl ilə vermək (px). 0 olarsa avtomatik tapılır.
    $headerOffset = max(0, min(300, (int) ($settings['header_offset'] ?? 0)));

    $lines = preg_split('/\r\n|\r|\n/', $revealText, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $wordIndex = 0;

    // Kitabın mətn xətləri: [y] — sol səhifə üçün əyri xətlər, sağ üçün güzgü
    $rows = [96, 116, 136, 156, 176, 196];
@endphp

<section class="rj-lb-os" id="{{ $uid }}" data-offset="{{ $headerOffset }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --os-accent: {{ $accentColor }}; --os-bg: {{ $bgColor }}; --os-text: {{ $textColor }};">
    <div class="rj-lb-os-wrap" data-os-wrap>
        <div class="rj-lb-os-sticky">
            <div class="rj-lb-os-grid">
                <div class="rj-lb-os-left">
                    @if($title !== '')
                        <h2 class="rj-lb-os-title">{{ $title }}</h2>
                    @endif

                    <div class="rj-lb-os-stage" aria-hidden="true">
                        <div class="rj-lb-os-arc"></div>

                        {{-- Nazik xətlərlə açıq kitab --}}
                        <svg class="rj-lb-os-book" viewBox="0 0 400 300" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                            {{-- Qapaq --}}
                            <path d="M22 66 L22 246 C90 230 160 232 200 256 C240 232 310 230 378 246 L378 66" opacity=".55"/>
                            {{-- Səhifə qalınlığı --}}
                            <path d="M38 240 C92 226 160 228 200 250 C240 228 308 226 362 240" opacity=".45"/>
                            <path d="M40 246 C94 232 160 234 200 256 C240 234 306 232 360 246" opacity=".3"/>
                            {{-- Sol və sağ səhifə --}}
                            <path d="M200 74 C160 52 92 48 36 62 L36 232 C92 218 160 220 200 244 Z"/>
                            <path d="M200 74 C240 52 308 48 364 62 L364 232 C308 218 240 220 200 244 Z"/>
                            {{-- Sol səhifənin yazı xətləri --}}
                            <g opacity=".5">
                                @foreach($rows as $k => $y)
                                    <path d="M58 {{ $y }} C 96 {{ $y - 6 }}, 140 {{ $y - 4 }}, {{ $k === 5 ? 140 : 180 }} {{ $y + ($k === 5 ? 2 : 8) }}"/>
                                @endforeach
                            </g>
                            {{-- Sağ səhifənin yazı xətləri --}}
                            <g opacity=".5">
                                @foreach($rows as $k => $y)
                                    <path d="M342 {{ $y }} C 304 {{ $y - 6 }}, 260 {{ $y - 4 }}, {{ $k === 4 ? 270 : 220 }} {{ $y + 8 }}"/>
                                @endforeach
                            </g>
                            {{-- Vərəq çevrilir (sağdan sola) --}}
                            <g class="os-flip">
                                <path d="M200 74 C240 52 308 48 364 62 L364 232 C308 218 240 220 200 244 Z" style="fill: var(--os-bg)"/>
                                @foreach($rows as $k => $y)
                                    <path opacity=".5" d="M342 {{ $y }} C 304 {{ $y - 6 }}, 260 {{ $y - 4 }}, 220 {{ $y + 8 }}"/>
                                @endforeach
                            </g>
                            <g class="os-flip os-flip-b">
                                <path d="M200 74 C240 52 308 48 364 62 L364 232 C308 218 240 220 200 244 Z" style="fill: var(--os-bg)"/>
                                @foreach($rows as $k => $y)
                                    <path opacity=".5" d="M342 {{ $y }} C 304 {{ $y - 6 }}, 260 {{ $y - 4 }}, 220 {{ $y + 8 }}"/>
                                @endforeach
                            </g>
                            {{-- Əyilmə xətti və əlfəcin --}}
                            <path d="M200 74 L200 244"/>
                            <path d="M214 247 L214 282 L222 274 L230 282 L230 244" opacity=".8"/>
                        </svg>

                        {{-- Üstdə süzən kiçik ulduz --}}
                        <svg class="rj-lb-os-spark" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C12.4 7.2 15.2 10 24 12C15.2 14 12.4 16.8 12 24C11.6 16.8 8.8 14 0 12C8.8 10 11.6 7.2 12 0Z"/></svg>
                    </div>
                </div>

                <div class="rj-lb-os-right">
                    @if($introText !== '')
                        <p class="rj-lb-os-intro">{{ $introText }}</p>
                    @endif

                    @if(!empty($lines))
                        <div class="rj-lb-os-reveal">
                            <p class="rj-lb-os-text">
                                <span class="rj-lb-os-mark" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C12.4 7.2 15.2 10 24 12C15.2 14 12.4 16.8 12 24C11.6 16.8 8.8 14 0 12C8.8 10 11.6 7.2 12 0Z"/></svg>
                                </span>
                                @foreach($lines as $line)
                                    @php $words = preg_split('/\s+/u', trim($line), -1, PREG_SPLIT_NO_EMPTY) ?: []; @endphp
                                    @foreach($words as $word)
                                        <span class="rj-lb-os-w" data-w="{{ $wordIndex++ }}">{{ $word }}</span>
                                    @endforeach
                                    @if(!$loop->last)
                                        <br>
                                    @endif
                                @endforeach
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&display=swap');

        #{{ $uid }}.rj-lb-os {
            position: relative;
            width: 100%;
            overflow-x: clip;
            box-sizing: border-box;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-os-wrap {
            position: relative;
            height: 280vh;
        }

        /* Bölmə menyunun ALTINDA sabitlənir və qalan sahənin ortasında dayanır */
        #{{ $uid }} .rj-lb-os-sticky {
            position: sticky;
            top: var(--lb-off, 0px);
            height: calc(100vh - var(--lb-off, 0px));
            height: calc(100svh - var(--lb-off, 0px));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 clamp(20px, 5vw, 64px);
        }

        #{{ $uid }} .rj-lb-os-grid {
            width: 100%;
            max-width: 1240px;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: clamp(28px, 6vw, 96px);
            align-items: center;
        }

        #{{ $uid }} .rj-lb-os-left {
            display: flex;
            flex-direction: column;
            gap: clamp(14px, 2.4vh, 28px);
            align-items: flex-start;
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-os-title {
            position: relative;
            margin: 0;
            padding-bottom: 14px;
            font-family: 'Instrument Serif', Georgia, serif;
            font-weight: 400;
            font-size: clamp(44px, min(7vw, 11vh), 112px);
            line-height: 0.95;
            letter-spacing: -0.02em;
            color: var(--os-text);
        }

        #{{ $uid }} .rj-lb-os-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 56px;
            height: 1px;
            background: var(--os-accent);
        }

        /* Kitab: terrakota nazik xətlər */
        #{{ $uid }} .rj-lb-os-stage {
            position: relative;
            width: min(100%, 440px);
            aspect-ratio: 4 / 3;
            max-height: calc(100vh - var(--lb-off, 0px) - 300px);
            max-height: calc(100svh - var(--lb-off, 0px) - 300px);
            min-height: 120px;
            color: var(--os-accent);
        }

        #{{ $uid }} .rj-lb-os-arc {
            position: absolute;
            inset: -6% -2% -10%;
            border: 1px dashed currentColor;
            border-radius: 50%;
            opacity: 0.3;
            animation: lbOsSpin 90s linear infinite;
        }

        #{{ $uid }} .rj-lb-os-book {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: visible;
            animation: lbOsFloat 7s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lb-os-spark {
            position: absolute;
            left: 50%;
            top: -4%;
            width: 7%;
            height: auto;
            margin-left: -3.5%;
            opacity: 0.9;
            animation: lbOsTwinkle 4s ease-in-out infinite;
        }

        /* Vərəq çevrilməsi: sağ səhifə spine ətrafında soldan sağa çevrilir (kiçik SVG, yüngüldür) */
        #{{ $uid }} .os-flip {
            transform-origin: 200px 150px;
            animation: lbOsFlip 8s cubic-bezier(0.55, 0.05, 0.25, 1) infinite;
        }

        #{{ $uid }} .os-flip-b {
            animation-delay: 4s;
        }

        #{{ $uid }} .rj-lb-os-right {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: clamp(14px, 2.2vh, 26px);
        }

        #{{ $uid }} .rj-lb-os-intro {
            margin: 0;
            font-size: clamp(14px, 1.1vw, 16px);
            line-height: 1.65;
            opacity: 0.75;
            max-width: 560px;
        }

        #{{ $uid }} .rj-lb-os-reveal {
            position: relative;
            max-width: 660px;
        }

        #{{ $uid }} .rj-lb-os-mark {
            display: inline-block;
            width: 0.68em;
            height: 0.68em;
            margin-right: 0.22em;
            vertical-align: 0.02em;
            color: var(--os-accent);
            opacity: 0.18;
            transition: opacity 0.4s ease;
        }

        #{{ $uid }} .rj-lb-os-mark.is-on { opacity: 1; }

        #{{ $uid }} .rj-lb-os-mark svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        #{{ $uid }} .rj-lb-os-text {
            margin: 0;
            font-family: 'Instrument Serif', Georgia, serif;
            font-weight: 400;
            font-size: var(--os-fs, clamp(22px, 2.4vw, 38px));
            line-height: 1.25;
            letter-spacing: -0.01em;
            color: var(--os-text);
        }

        #{{ $uid }} .rj-lb-os-w {
            display: inline;
            opacity: 0.16;
            will-change: opacity;
        }

        @keyframes lbOsSpin { to { transform: rotate(360deg); } }
        @keyframes lbOsFloat { 50% { transform: translateY(-6px); } }
        @keyframes lbOsTwinkle { 50% { opacity: 0.35; transform: scale(0.8) rotate(45deg); } }
        @keyframes lbOsFlip {
            0%   { transform: scaleX(1); }
            30%  { transform: scaleX(-1); }
            100% { transform: scaleX(-1); }
        }

        @media (max-width: 960px) {
            #{{ $uid }} .rj-lb-os-wrap { height: 230vh; }

            #{{ $uid }} .rj-lb-os-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            #{{ $uid }} .rj-lb-os-left {
                align-items: center;
                text-align: center;
                gap: 10px;
            }

            #{{ $uid }} .rj-lb-os-title::after {
                left: 50%;
                margin-left: -28px;
            }

            #{{ $uid }} .rj-lb-os-stage {
                width: min(60%, 260px);
                max-height: 20vh;
            }

            #{{ $uid }} .rj-lb-os-intro {
                max-width: none;
                text-align: center;
                font-size: 13px;
            }

            #{{ $uid }} .rj-lb-os-reveal {
                max-width: none;
                text-align: center;
            }
        }

        @media (max-height: 640px) {
            #{{ $uid }} .rj-lb-os-stage { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} * {
                animation: none !important;
                transition: none !important;
            }

            #{{ $uid }} .rj-lb-os-wrap { height: auto; }

            #{{ $uid }} .rj-lb-os-sticky {
                position: relative;
                top: auto;
                height: auto;
                padding: clamp(48px, 8vw, 96px) clamp(20px, 5vw, 64px);
            }

            #{{ $uid }} .os-flip { display: none; }

            #{{ $uid }} .rj-lb-os-w,
            #{{ $uid }} .rj-lb-os-mark { opacity: 1 !important; }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var wrap = root.querySelector('[data-os-wrap]');
        var text = root.querySelector('.rj-lb-os-text');
        var grid = root.querySelector('.rj-lb-os-grid');
        var sticky = root.querySelector('.rj-lb-os-sticky');
        var words = root.querySelectorAll('.rj-lb-os-w');
        var mark = root.querySelector('.rj-lb-os-mark');
        if (!wrap || !words.length || !text) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce) {
            words.forEach(function (w) { w.style.opacity = 1; });
            if (mark) mark.classList.add('is-on');
            return;
        }

        var manual = parseInt(root.dataset.offset, 10) || 0;
        var off = 0;

        // Yuxarıda sabit (fixed/sticky) menyu varsa, onun hündürlüyünü tapır
        function findHeaderOffset() {
            if (manual > 0) return manual;

            var list = document.querySelectorAll('header, [class*="lb-header"], [class*="site-header"], [class*="rj-header"], [data-header]');

            for (var i = 0; i < list.length; i++) {
                var el = list[i];
                if (root.contains(el)) continue;

                var cs = window.getComputedStyle(el);
                if (cs.position !== 'fixed' && cs.position !== 'sticky') continue;

                var r = el.getBoundingClientRect();
                if (r.height > 0 && r.height < 260 && r.top <= 1 && r.bottom > 0) {
                    return Math.round(r.bottom);
                }
            }

            return 0;
        }

        // Bütün blok qalan sahəyə sığmırsa, mətnin şrifti sığana qədər kiçildilir
        function fit() {
            off = findHeaderOffset();
            root.style.setProperty('--lb-off', off + 'px');
            root.style.removeProperty('--os-fs');

            var avail = window.innerHeight - off - 48;
            var size = parseFloat(window.getComputedStyle(text).fontSize);
            var guard = 0;

            while (grid.offsetHeight > avail && size > 16 && guard++ < 40) {
                size *= 0.94;
                root.style.setProperty('--os-fs', size.toFixed(2) + 'px');
            }
        }

        var total = words.length;
        var span = total + 8;
        var ticking = false;

        function update() {
            ticking = false;
            var rect = wrap.getBoundingClientRect();
            var vh = window.innerHeight;

            // Blok rect.top = off olanda sabitlənir və rect.bottom = vh olanda sərbəst buraxılır
            var scrollable = rect.height - vh + off;
            var raw = scrollable > 0 ? (off - rect.top) / scrollable : 1;
            var progress = Math.max(0, Math.min(1, raw));
            var head = progress * span;

            for (var i = 0; i < total; i++) {
                var d = (head - i) / 2.2;
                var op = 0.16 + 0.84 * Math.max(0, Math.min(1, d));
                words[i].style.opacity = op.toFixed(3);
            }

            if (mark) mark.classList.toggle('is-on', head > 0.4);
        }

        function refresh() {
            fit();
            update();
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }, { passive: true });

        window.addEventListener('resize', refresh, { passive: true });
        window.addEventListener('load', refresh);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(refresh);

        refresh();
    })();
    </script>
</section>