@php
    $uid = 'lbos_' . substr(md5(uniqid('', true)), 0, 8);

    // Əlyazma başlıq widget-in "Title" sahəsindən gəlir (boşdursa "Our Story")
    $scriptText = trim((string) ($settings['title'] ?? '')) ?: 'Our Story';
    $introText  = trim((string) ($settings['intro_text'] ?? ''));
    $revealText = trim((string) ($settings['reveal_text'] ?? ''));

    // Mətn doldurulmayıbsa, standart hekayə göstərilir
    if ($introText === '') {
        $introText = "For centuries, the ancient walled fortress of Baku's Old City was defined by its rugged, sand-colored limestone, historic minarets, and the echoes of the Silk Road. It was a beautiful, static monument to history — waiting for a modern heartbeat.";
    }
    if ($revealText === '') {
        $revealText = "On September 11, 2012,\nthat heartbeat arrived.\nA new concept bloomed amidst these medieval stones:\nMerci Baku.\nConceived as a living, breathing fusion of East and West, Merci Baku brought the lush, romantic floral elegance of a Parisian bistro directly into the ancient heart of Azerbaijan.";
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

    // Kitabın mətn xətləri
    $rows = [96, 116, 136, 156, 176, 196];
    $flipDelays = [0, 3, 6];
@endphp

<section class="rj-lb-os" id="{{ $uid }}" data-offset="{{ $headerOffset }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --os-accent: {{ $accentColor }}; --os-bg: {{ $bgColor }}; --os-text: {{ $textColor }};">

    {{-- 1-ci blok: əlyazma başlıq, solda kitab, sağda mətn --}}
    <div class="rj-lb-os-intro-block">
        @if($scriptText !== '')
            <h2 class="rj-lb-os-script">{{ $scriptText }}</h2>
        @endif

        <div class="rj-lb-os-grid">
            <div class="rj-lb-os-left">
                <div class="rj-lb-os-stage" aria-hidden="true">
                    <div class="rj-lb-os-arc"></div>

                    <svg class="rj-lb-os-book" viewBox="0 0 400 300" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 66 L22 246 C90 230 160 232 200 256 C240 232 310 230 378 246 L378 66" opacity=".55"/>
                        <path d="M38 240 C92 226 160 228 200 250 C240 228 308 226 362 240" opacity=".45"/>
                        <path d="M40 246 C94 232 160 234 200 256 C240 234 306 232 360 246" opacity=".3"/>
                        <path d="M200 74 C160 52 92 48 36 62 L36 232 C92 218 160 220 200 244 Z"/>
                        <path d="M200 74 C240 52 308 48 364 62 L364 232 C308 218 240 220 200 244 Z"/>
                        <g opacity=".5">
                            @foreach($rows as $k => $y)
                                <path d="M58 {{ $y }} C 96 {{ $y - 6 }}, 140 {{ $y - 4 }}, {{ $k === 5 ? 140 : 180 }} {{ $y + ($k === 5 ? 2 : 8) }}"/>
                            @endforeach
                        </g>
                        <g opacity=".5">
                            @foreach($rows as $k => $y)
                                <path d="M342 {{ $y }} C 304 {{ $y - 6 }}, 260 {{ $y - 4 }}, {{ $k === 4 ? 270 : 220 }} {{ $y + 8 }}"/>
                            @endforeach
                        </g>

                        {{-- Vərəqlər növbə ilə sağdan sola çevrilir və dayanmadan təkrarlanır --}}
                        @foreach($flipDelays as $d)
                            <g class="os-flip" style="animation-delay: {{ $d }}s">
                                <path d="M200 74 C240 52 308 48 364 62 L364 232 C308 218 240 220 200 244 Z" style="fill: var(--os-bg)"/>
                                @foreach($rows as $k => $y)
                                    <path opacity=".5" d="M342 {{ $y }} C 304 {{ $y - 6 }}, 260 {{ $y - 4 }}, 220 {{ $y + 8 }}"/>
                                @endforeach
                            </g>
                        @endforeach

                        <path d="M200 74 L200 244"/>
                        <path d="M214 247 L214 282 L222 274 L230 282 L230 244" opacity=".8"/>
                    </svg>

                    <svg class="rj-lb-os-spark" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C12.4 7.2 15.2 10 24 12C15.2 14 12.4 16.8 12 24C11.6 16.8 8.8 14 0 12C8.8 10 11.6 7.2 12 0Z"/></svg>
                </div>
            </div>

            <div class="rj-lb-os-right">
                <p class="rj-lb-os-intro">{{ $introText }}</p>
            </div>
        </div>
    </div>

    {{-- 2-ci blok: tam ekran, sözbəsöz rənglənən mətn --}}
    @if(!empty($lines))
        <div class="rj-lb-os-wrap" data-os-wrap>
            <div class="rj-lb-os-sticky">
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
            </div>
        </div>
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Sacramento&family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600&display=swap');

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

        /* ===== 1-ci blok ===== */
        #{{ $uid }} .rj-lb-os-intro-block {
            --os-s: clamp(60px, 12vw, 200px);
            position: relative;
            max-width: 1300px;
            margin: 0 auto;
            padding: clamp(56px, 9vw, 130px) clamp(20px, 5vw, 64px) clamp(48px, 7vw, 100px);
        }

        /* Başlıq həmişə ekran daxilində qalır: bir sətirdə sığmasa, skript şrifti kiçildir (aşağıdakı JS),
           minimum ölçüdə də sığmasa, sətirlərə bölünür. */
        #{{ $uid }} .rj-lb-os-script {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 100%;
            padding-left: 18%;
            padding-right: 0.12em;
            font-family: 'Sacramento', 'Dancing Script', cursive;
            font-weight: 400;
            margin: 0;
            font-size: var(--os-s);
            line-height: 1.05;
            color: var(--os-accent);
            white-space: nowrap;
            overflow-wrap: anywhere;
            pointer-events: none;
            user-select: none;
        }

        #{{ $uid }} .rj-lb-os-script.is-wrap {
            white-space: normal;
        }

        #{{ $uid }} .rj-lb-os-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: clamp(28px, 6vw, 96px);
            align-items: center;
            margin-top: calc(var(--os-s) * -0.3);
        }

        #{{ $uid }} .rj-lb-os-left {
            display: flex;
            flex-direction: column;
            gap: clamp(8px, 1.6vw, 20px);
            align-items: flex-start;
            min-width: 0;
        }

        /* Kitab: terrakota nazik xətlər, dayanmadan hərəkət edir */
        #{{ $uid }} .rj-lb-os-stage {
            position: relative;
            width: min(100%, 500px);
            aspect-ratio: 4 / 3;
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
            width: 6%;
            height: auto;
            margin-left: -3%;
            opacity: 0.9;
            animation: lbOsTwinkle 4s ease-in-out infinite;
        }

        /* Vərəq çevrilməsi: sağ səhifə qatın ətrafında soldan sağa çevrilir */
        #{{ $uid }} .os-flip {
            transform-origin: 200px 150px;
            animation: lbOsFlip 9s cubic-bezier(0.55, 0.05, 0.25, 1) infinite;
        }

        #{{ $uid }} .rj-lb-os-right {
            min-width: 0;
            padding-top: clamp(16px, 3vw, 48px);
        }

        #{{ $uid }} .rj-lb-os-intro {
            margin: 0;
            max-width: 560px;
            font-weight: 300;
            font-size: clamp(15px, 1.45vw, 23px);
            line-height: 1.75;
            color: var(--os-text);
        }

        /* ===== 2-ci blok: tam ekran ===== */
        #{{ $uid }} .rj-lb-os-wrap {
            position: relative;
            height: 280vh;
        }

        #{{ $uid }} .rj-lb-os-sticky {
            position: sticky;
            top: var(--lb-off, 0px);
            height: calc(100vh - var(--lb-off, 0px));
            height: calc(100svh - var(--lb-off, 0px));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 clamp(20px, 6vw, 96px);
        }

        #{{ $uid }} .rj-lb-os-reveal {
            width: 100%;
            max-width: 1180px;
            text-align: center;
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
            font-size: var(--os-fs, clamp(26px, min(3.8vw, 6.4vh), 62px));
            line-height: 1.22;
            letter-spacing: -0.01em;
            color: var(--os-text);
        }

        #{{ $uid }} .rj-lb-os-w {
            display: inline;
            opacity: 0.16;
            will-change: opacity;
        }

        @keyframes lbOsSpin { to { transform: rotate(360deg); } }
        @keyframes lbOsFloat { 50% { transform: translateY(-7px); } }
        @keyframes lbOsTwinkle { 50% { opacity: 0.35; transform: scale(0.8) rotate(45deg); } }
        @keyframes lbOsFlip {
            0%   { transform: scaleX(1); }
            28%  { transform: scaleX(-1); }
            100% { transform: scaleX(-1); }
        }

        @media (max-width: 860px) {
            #{{ $uid }} .rj-lb-os-script {
                padding-left: 0;
                padding-right: 0;
                text-align: center;
                font-size: clamp(48px, 15vw, 110px);
            }

            #{{ $uid }} .rj-lb-os-grid {
                grid-template-columns: 1fr;
                gap: 20px;
                margin-top: 0;
            }

            #{{ $uid }} .rj-lb-os-left {
                align-items: center;
                text-align: center;
            }

            #{{ $uid }} .rj-lb-os-stage { width: min(88%, 380px); }
            #{{ $uid }} .rj-lb-os-right { padding-top: 0; }
            #{{ $uid }} .rj-lb-os-intro { max-width: none; text-align: center; }
            #{{ $uid }} .rj-lb-os-wrap { height: 230vh; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} * {
                animation: none !important;
                transition: none !important;
            }

            #{{ $uid }} .os-flip { display: none; }
            #{{ $uid }} .rj-lb-os-wrap { height: auto; }

            #{{ $uid }} .rj-lb-os-sticky {
                position: relative;
                top: auto;
                height: auto;
                padding: clamp(48px, 8vw, 96px) clamp(20px, 5vw, 64px);
            }

            #{{ $uid }} .rj-lb-os-w,
            #{{ $uid }} .rj-lb-os-mark { opacity: 1 !important; }
        }
    </style>

    {{-- Başlıq ekrandan kənara çıxmasın: şrifti sığana qədər kiçildir --}}
    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var block = root.querySelector('.rj-lb-os-intro-block');
        var title = root.querySelector('.rj-lb-os-script');
        if (!block || !title) return;

        var MIN = 40; // bundan kiçik olmasın, lazım olsa sətirlərə bölünsün

        function fitTitle() {
            // təmiz vəziyyətdən başla: CSS-in verdiyi ölçü və bir sətir
            title.classList.remove('is-wrap');
            title.style.fontSize = '';
            block.style.removeProperty('--os-s');

            var size = parseFloat(window.getComputedStyle(title).fontSize);
            var guard = 0;

            // mətn eni (scrollWidth) mövcud enə (clientWidth) sığmırsa, şrifti 6% kiçilt
            while (title.scrollWidth > title.clientWidth + 1 && size > MIN && guard++ < 60) {
                size *= 0.94;
                title.style.fontSize = size.toFixed(2) + 'px';
                block.style.setProperty('--os-s', size.toFixed(2) + 'px'); // şəkilin başlığa yaxınlığı da uyğunlaşsın
            }

            // minimum ölçüdə də sığmayan çox uzun başlıq: sətirlərə böl
            if (title.scrollWidth > title.clientWidth + 1) {
                title.classList.add('is-wrap');
            }
        }

        var t = 0;
        function schedule() {
            clearTimeout(t);
            t = setTimeout(fitTitle, 80);
        }

        fitTitle();

        window.addEventListener('resize', schedule, { passive: true });
        window.addEventListener('load', fitTitle);

        // Sacramento şrifti gec yüklənir və ölçünü dəyişir, ona görə yenidən ölç
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(fitTitle);
        }
    })();
    </script>

    @if(!empty($lines))
        <script>
        (function () {
            var root = document.getElementById(@js($uid));
            if (!root) return;

            var wrap = root.querySelector('[data-os-wrap]');
            var text = root.querySelector('.rj-lb-os-text');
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

            // Mətn qalan sahəyə sığmırsa, şrift sığana qədər kiçildilir
            function fit() {
                off = findHeaderOffset();
                root.style.setProperty('--lb-off', off + 'px');
                root.style.removeProperty('--os-fs');

                var avail = window.innerHeight - off - 64;
                var size = parseFloat(window.getComputedStyle(text).fontSize);
                var guard = 0;

                while (text.offsetHeight > avail && size > 16 && guard++ < 40) {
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
    @endif
</section>