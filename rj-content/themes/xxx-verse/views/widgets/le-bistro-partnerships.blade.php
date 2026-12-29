@php
    $uid = 'lbprt_' . substr(md5(uniqid('', true)), 0, 8);

    $introTitle    = trim((string) ($settings['intro_title'] ?? ''));
    $introSubtitle = trim((string) ($settings['intro_subtitle'] ?? ''));
    $introBody     = trim((string) ($settings['intro_body'] ?? ''));

    $introParts = array_filter([$introTitle, $introSubtitle, $introBody]);
    $introFull  = preg_replace('/\s+/u', ' ', implode(' ', $introParts));
    $words      = preg_split('/\s+/u', trim($introFull), -1, PREG_SPLIT_NO_EMPTY) ?: [];

    $bgColor     = $settings['bg_color']     ?? '#f5efe3';
    $textColor   = $settings['text_color']   ?? '#1a1a1a';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';
    $scrollLength = max(150, min(500, (int) ($settings['scroll_length'] ?? 280)));

    // İstəyə bağlı: menyunun hündürlüyünü əl ilə vermək (px). 0 olarsa avtomatik tapılır.
    $headerOffset = max(0, min(300, (int) ($settings['header_offset'] ?? 0)));
@endphp

<section class="rj-lb-prt" id="{{ $uid }}" data-offset="{{ $headerOffset }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --scroll-len: {{ $scrollLength }}vh;">
    <div class="rj-lb-prt-reveal-wrap" data-reveal-wrap>
        <div class="rj-lb-prt-reveal-sticky">
            <div class="rj-lb-prt-reveal-box">
                @if(!empty($words))
                    <p class="rj-lb-prt-reveal-text">
                        <span class="rj-lb-prt-star" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C12.4 7.2 15.2 10 24 12C15.2 14 12.4 16.8 12 24C11.6 16.8 8.8 14 0 12C8.8 10 11.6 7.2 12 0Z"/></svg>
                        </span>
                        @foreach($words as $i => $word)
                            <span class="rj-lb-prt-w" data-w="{{ $i }}">{{ $word }}</span>
                        @endforeach
                    </p>
                @endif
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&display=swap');

        #{{ $uid }}.rj-lb-prt {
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

        #{{ $uid }} .rj-lb-prt-reveal-wrap {
            position: relative;
            height: var(--scroll-len, 280vh);
        }

        /* Mətn bloku menyunun ALTINDA sabitlənir və qalan sahənin ortasında dayanır */
        #{{ $uid }} .rj-lb-prt-reveal-sticky {
            position: sticky;
            top: var(--lb-off, 0px);
            height: calc(100vh - var(--lb-off, 0px));
            height: calc(100svh - var(--lb-off, 0px));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 clamp(20px, 5vw, 48px);
        }

        #{{ $uid }} .rj-lb-prt-reveal-box {
            width: 100%;
            max-width: 900px;
        }

        #{{ $uid }} .rj-lb-prt-reveal-text {
            margin: 0;
            font-family: 'Instrument Serif', Georgia, serif;
            font-weight: 400;
            font-size: var(--prt-fs, clamp(28px, 3.3vw, 48px));
            line-height: 1.18;
            letter-spacing: -0.01em;
            color: {{ $textColor }};
            text-align: left;
        }

        #{{ $uid }} .rj-lb-prt-star {
            display: inline-block;
            width: 0.82em;
            height: 0.82em;
            margin-right: 0.24em;
            vertical-align: -0.04em;
            color: {{ $textColor }};
            opacity: 0.16;
            transition: opacity 0.4s ease;
        }

        #{{ $uid }} .rj-lb-prt-star.is-on {
            opacity: 1;
        }

        #{{ $uid }} .rj-lb-prt-star svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        #{{ $uid }} .rj-lb-prt-w {
            display: inline;
            opacity: 0.16;
            will-change: opacity;
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-prt-reveal-wrap {
                height: auto;
            }
            #{{ $uid }} .rj-lb-prt-reveal-sticky {
                position: relative;
                top: auto;
                height: auto;
                padding: clamp(56px, 10vw, 110px) clamp(20px, 5vw, 48px);
            }
            #{{ $uid }} .rj-lb-prt-w,
            #{{ $uid }} .rj-lb-prt-star {
                opacity: 1 !important;
            }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var wrap = root.querySelector('[data-reveal-wrap]');
        var text = root.querySelector('.rj-lb-prt-reveal-text');
        var words = root.querySelectorAll('.rj-lb-prt-w');
        var star = root.querySelector('.rj-lb-prt-star');
        if (!wrap || !text || !words.length) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce) {
            words.forEach(function (w) { w.style.opacity = 1; });
            if (star) star.classList.add('is-on');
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

        // Mətn qalan sahəyə sığmırsa, şrift sığana qədər kiçildilir
        function fit() {
            off = findHeaderOffset();
            root.style.setProperty('--lb-off', off + 'px');
            text.style.removeProperty('--prt-fs');

            var avail = window.innerHeight - off - 56;
            var size = parseFloat(window.getComputedStyle(text).fontSize);
            var guard = 0;

            while (text.offsetHeight > avail && size > 18 && guard++ < 40) {
                size *= 0.94;
                text.style.setProperty('--prt-fs', size.toFixed(2) + 'px');
            }
        }

        var total = words.length;
        var span = total + 10;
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

            if (star) {
                star.classList.toggle('is-on', head > 0.5);
            }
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