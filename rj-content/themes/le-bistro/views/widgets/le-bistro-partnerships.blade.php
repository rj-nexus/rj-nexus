@php
    $uid = 'lbprt_' . substr(md5(uniqid('', true)), 0, 8);

    $introTitle    = trim((string) ($settings['intro_title'] ?? 'Corporate & Private Partnerships'));
    $introSubtitle = trim((string) ($settings['intro_subtitle'] ?? ''));
    $introBody     = trim((string) ($settings['intro_body'] ?? ''));

    $introParts = array_filter([$introTitle, $introSubtitle, $introBody]);
    $introFull  = preg_replace('/\s+/u', ' ', implode(' ', $introParts));
    $words      = preg_split('/\s+/u', trim($introFull), -1, PREG_SPLIT_NO_EMPTY) ?: [];

    $bgColor     = $settings['bg_color']     ?? '#f5efe3';
    $textColor   = $settings['text_color']   ?? '#1a1a1a';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';
    $cardBg      = $settings['card_bg']      ?? '#f5ede0';
    $cardBorder  = $settings['card_border']  ?? '#e8dcc4';

    $b2bTitle = trim((string) ($settings['b2b_title'] ?? 'B2B Cooperation & Tourism'));
    $b2bItems = [];
    for ($i = 1; $i <= 3; $i++) {
        $t = trim((string) ($settings["b2b_item{$i}_title"] ?? ''));
        $d = trim((string) ($settings["b2b_item{$i}_desc"] ?? ''));
        if ($t !== '' || $d !== '') {
            $b2bItems[] = ['title' => $t, 'desc' => $d];
        }
    }

    $catTitle = trim((string) ($settings['catering_title'] ?? 'Professional Catering Services'));
    $catBody  = trim((string) ($settings['catering_body'] ?? ''));
    $catWine  = trim((string) ($settings['catering_wine_note'] ?? ''));
    $catItems = [];
    for ($i = 1; $i <= 3; $i++) {
        $t = trim((string) ($settings["catering_item{$i}_title"] ?? ''));
        $d = trim((string) ($settings["catering_item{$i}_desc"] ?? ''));
        if ($t !== '' || $d !== '') {
            $catItems[] = ['title' => $t, 'desc' => $d];
        }
    }

    $ctaTitle = trim((string) ($settings['cta_title'] ?? 'Get in Touch'));
    $ctaBody  = trim((string) ($settings['cta_body'] ?? ''));
    $ctaBtn   = trim((string) ($settings['cta_button_text'] ?? 'Contact Us'));
    $ctaUrl   = trim((string) ($settings['cta_button_url'] ?? '/contact')) ?: '#';
@endphp

<section class="rj-lb-prt" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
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

    <div class="rj-lb-prt-cards">
        <article class="rj-lb-prt-card" style="background-color: {{ $cardBg }}; border-color: {{ $cardBorder }};">
            @if($b2bTitle !== '')
                <h3 class="rj-lb-prt-card-title" style="color: {{ $accentColor }};">{{ $b2bTitle }}</h3>
            @endif
            @if(!empty($b2bItems))
                <div class="rj-lb-prt-items">
                    @foreach($b2bItems as $item)
                        <div class="rj-lb-prt-item">
                            @if($item['title'] !== '')
                                <h4 class="rj-lb-prt-item-title">{{ $item['title'] }}</h4>
                            @endif
                            @if($item['desc'] !== '')
                                <p class="rj-lb-prt-item-desc">{{ $item['desc'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </article>

        <article class="rj-lb-prt-card" style="background-color: {{ $cardBg }}; border-color: {{ $cardBorder }};">
            @if($catTitle !== '')
                <h3 class="rj-lb-prt-card-title" style="color: {{ $accentColor }};">{{ $catTitle }}</h3>
            @endif
            @if($catBody !== '')
                <p class="rj-lb-prt-body">{{ $catBody }}</p>
            @endif
            @if($catWine !== '')
                <p class="rj-lb-prt-note" style="color: {{ $accentColor }};">{{ $catWine }}</p>
            @endif
            @if(!empty($catItems))
                <div class="rj-lb-prt-items">
                    @foreach($catItems as $item)
                        <div class="rj-lb-prt-item">
                            @if($item['title'] !== '')
                                <h4 class="rj-lb-prt-item-title">{{ $item['title'] }}</h4>
                            @endif
                            @if($item['desc'] !== '')
                                <p class="rj-lb-prt-item-desc">{{ $item['desc'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </article>

        <article class="rj-lb-prt-card rj-lb-prt-card-cta" style="background-color: {{ $cardBg }}; border-color: {{ $cardBorder }};">
            @if($ctaTitle !== '')
                <h3 class="rj-lb-prt-card-title" style="color: {{ $accentColor }};">{{ $ctaTitle }}</h3>
            @endif
            @if($ctaBody !== '')
                <p class="rj-lb-prt-body">{{ $ctaBody }}</p>
            @endif
            @if($ctaBtn !== '')
                <a href="{{ $ctaUrl }}" class="rj-lb-prt-btn" style="background-color: {{ $accentColor }};">
                    {{ $ctaBtn }}
                </a>
            @endif
        </article>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@400;500;600;700&display=swap');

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
            height: 280vh;
        }

        #{{ $uid }} .rj-lb-prt-reveal-sticky {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 clamp(20px, 5vw, 48px);
        }

        #{{ $uid }} .rj-lb-prt-reveal-box {
            width: 100%;
            max-width: 820px;
        }

        #{{ $uid }} .rj-lb-prt-reveal-text {
            margin: 0;
            font-family: 'Instrument Serif', 'Playfair Display', Georgia, serif;
            font-weight: 400;
            font-size: clamp(28px, 3.3vw, 48px);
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
            opacity: 0.2;
            transition: opacity 0.35s ease;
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

        #{{ $uid }} .rj-lb-prt-cards {
            max-width: 1240px;
            margin: 0 auto;
            padding: clamp(32px, 6vw, 96px) clamp(20px, 4vw, 48px) clamp(56px, 8vw, 120px);
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: clamp(20px, 2.5vw, 32px);
            align-items: start;
        }

        #{{ $uid }} .rj-lb-prt-card {
            border: 1px solid;
            border-radius: 16px;
            padding: clamp(22px, 2.5vw, 34px);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        #{{ $uid }} .rj-lb-prt-card-title {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 700;
            font-size: clamp(20px, 1.8vw, 26px);
            line-height: 1.25;
        }

        #{{ $uid }} .rj-lb-prt-body {
            margin: 0;
            font-size: 14px;
            line-height: 1.65;
            opacity: 0.88;
        }

        #{{ $uid }} .rj-lb-prt-note {
            margin: 0;
            font-size: 13px;
            font-weight: 600;
            font-style: italic;
            line-height: 1.5;
        }

        #{{ $uid }} .rj-lb-prt-items {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding-top: 4px;
        }

        #{{ $uid }} .rj-lb-prt-item {
            padding-top: 14px;
            border-top: 1px solid {{ $cardBorder }};
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        #{{ $uid }} .rj-lb-prt-item-title {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.35;
        }

        #{{ $uid }} .rj-lb-prt-item-desc {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            opacity: 0.8;
        }

        #{{ $uid }} .rj-lb-prt-card-cta {
            justify-content: space-between;
        }

        #{{ $uid }} .rj-lb-prt-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            align-self: flex-start;
            padding: 12px 26px;
            border-radius: 999px;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.25s ease, opacity 0.25s ease;
        }

        #{{ $uid }} .rj-lb-prt-btn:hover {
            transform: translateY(-2px);
            opacity: 0.92;
        }

        @media (max-width: 980px) {
            #{{ $uid }} .rj-lb-prt-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-prt-reveal-wrap {
                height: auto;
            }
            #{{ $uid }} .rj-lb-prt-reveal-sticky {
                position: relative;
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
        var words = root.querySelectorAll('.rj-lb-prt-w');
        var star = root.querySelector('.rj-lb-prt-star');
        if (!wrap || !words.length) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce) {
            words.forEach(function (w) { w.style.opacity = 1; });
            if (star) star.classList.add('is-on');
            return;
        }

        var total = words.length;
        var span = total + 10;
        var ticking = false;

        function update() {
            ticking = false;
            var rect = wrap.getBoundingClientRect();
            var vh = window.innerHeight;
            var scrollable = rect.height - vh;
            var raw = scrollable > 0 ? (-rect.top) / scrollable : 1;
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

        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }, { passive: true });

        window.addEventListener('resize', update, { passive: true });
        update();
    })();
    </script>
</section>