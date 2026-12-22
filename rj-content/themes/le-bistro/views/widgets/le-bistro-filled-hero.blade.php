@php
    $uid = 'lbfilled_' . substr(md5(uniqid('', true)), 0, 8);

    $plain = function ($v) {
        $v = preg_replace('/<\/(p|h[1-6]|div|li)>|<br\s*\/?>/i', ' ', (string) $v);
        $v = html_entity_decode(strip_tags($v), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $v));
    };

    $rich = function ($v) {
        $v = trim((string) $v);

        if ($v === '') {
            return '';
        }

        if (!preg_match('/<(p|h[1-6]|strong|em|u|s|a|ul|ol|li|br|span|div|b|i)(\s|>|\/)/i', $v)) {
            return nl2br(e($v));
        }

        $v = strip_tags($v, '<strong><b><em><i><u><s><a><br><span><p><ul><ol><li>');
        $v = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $v);
        $v = preg_replace('/(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*\2/i', '$1="#"', $v);

        return trim($v);
    };

    $headline = $plain($settings['headline_text'] ?? 'LE BISTRO');
    if ($headline === '') {
        $headline = 'LE BISTRO';
    }

    $defaultImages = [
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897543/food6.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897543/food8.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897543/food7.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897544/food2.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897544/food4.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897544/food1.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897544/food3.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897544/food5.webp',
    ];

    $legacyImage = trim((string) ($settings['image'] ?? ''));

    $slotImages = [];
    foreach ($defaultImages as $k => $default) {
        $picked = trim((string) ($settings['letter_image_' . ($k + 1)] ?? ''));
        $slotImages[$k] = $picked !== '' ? $picked : ($legacyImage !== '' ? $legacyImage : $default);
    }

    $cssUrl = fn ($u) => e(str_replace(["'", '"', '(', ')', ' '], ['%27', '%22', '%28', '%29', '%20'], $u));

    $wordsHtml = [];
    $li = 0;
    foreach (preg_split('/ /u', $headline, -1, PREG_SPLIT_NO_EMPTY) as $word) {
        $wordHtml = '';

        foreach (preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY) as $ch) {
            $img = $slotImages[$li % count($slotImages)];
            $wordHtml .= '<span class="rj-lb-letter" aria-hidden="true" style="background-image:url(\'' . $cssUrl($img) . '\');--i:' . $li . ';">' . e($ch) . '</span>';
            $li++;
        }

        $wordsHtml[] = '<span class="rj-lb-word">' . $wordHtml . '</span>';
    }
    $lettersHtml = implode(' ', $wordsHtml);

    $align = in_array($settings['align'] ?? 'left', ['left', 'center'], true) ? ($settings['align'] ?? 'left') : 'left';
    $fontSize = max(4, min(40, (float) ($settings['font_size'] ?? 16)));

    // Söz nə qədər uzun olsa da sığdırılır: ayar açıq şəkildə söndürülməyibsə həmişə aktivdir
    $autoFit = !array_key_exists('auto_fit', $settings) || !empty($settings['auto_fit']);

    $step = round(min(0.09, 2 / max(1, $li)), 3);
    $guess = round(88 / max(1, $li * 0.72), 2);

    $bgColor = $settings['background_color'] ?? '#f7f4ef';
    $textColor = $settings['text_color'] ?? '#2d2418';
    $lineColor = $settings['line_color'] ?? '#d9c9b8';

    $subtitle = $rich($settings['subtitle'] ?? '');
    $description = $rich($settings['description'] ?? '');
    $welcome = $rich($settings['welcome_text'] ?? '');

    $headlineStyle = 'font-size:min(' . $fontSize . 'vw,' . $guess . 'vw);text-align:' . $align . ';';
@endphp

<section class="rj-lb-filled" id="{{ $uid }}" style="background: {{ $bgColor }}; --step: {{ $step }}s;">

    <svg class="rj-lb-filled-deco" viewBox="0 0 1200 600" preserveAspectRatio="none" aria-hidden="true">
        <path d="M60 40 C 180 20, 260 80, 380 60 S 560 20, 680 70 S 880 110, 1000 50 S 1140 30, 1180 80"
              fill="none" stroke="{{ $lineColor }}" stroke-width="2" stroke-linecap="round" opacity="0.7"/>
        <path d="M40 380 C 140 420, 220 360, 340 400 S 520 440, 640 390 S 820 350, 940 410 S 1120 440, 1180 380"
              fill="none" stroke="{{ $lineColor }}" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
        <path d="M80 520 C 200 560, 320 500, 440 540 S 640 580, 760 530 S 960 490, 1100 550"
              fill="none" stroke="{{ $lineColor }}" stroke-width="2" stroke-linecap="round" opacity="0.4"/>
    </svg>

    <div class="rj-lb-filled-headline{{ $autoFit ? '' : ' is-wrap' }}" style="{{ $headlineStyle }}" aria-label="{{ $headline }}"
         data-max-size="{{ $fontSize }}" data-auto-fit="{{ $autoFit ? '1' : '0' }}"><span class="rj-lb-line">{!! $lettersHtml !!}</span></div>

    @if($subtitle || $description || $welcome)
        <div class="rj-lb-filled-body">
            @if($subtitle)
                <div class="rj-lb-filled-subtitle">{!! $subtitle !!}</div>
            @endif

            @if($description || $welcome)
                <div class="rj-lb-filled-text">
                    @if($description)
                        <div class="rj-lb-filled-p">{!! $description !!}</div>
                    @endif
                    @if($welcome)
                        <div class="rj-lb-filled-p rj-lb-filled-welcome">{!! $welcome !!}</div>
                    @endif
                </div>
            @endif
        </div>
    @endif

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;
        var el = root.querySelector('.rj-lb-filled-headline');
        var line = root.querySelector('.rj-lb-line');
        if (!el || !line) return;

        // Ekrana girəndə hərflərin animasiyası başlayır
        root.classList.add('is-ready');
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting) {
                    root.classList.add('is-in');
                    io.disconnect();
                }
            }, { threshold: 0.3 });
            io.observe(root);
        } else {
            root.classList.add('is-in');
        }

        var max = parseFloat(el.dataset.maxSize) || 16;
        var autoFit = el.dataset.autoFit === '1';
        var lastWidth = 0;

        // Verilən ölçüdə mətn eni və hündürlüyü ilə sığırmı?
        function fits(size, maxH) {
            el.style.fontSize = size + 'px';
            return el.scrollWidth <= el.clientWidth + 1 && el.scrollHeight <= maxH;
        }

        // Ən böyük sığan ölçünü ikili axtarışla tapır
        function largest(maxPx, maxH) {
            var lo = 6, hi = maxPx;
            if (fits(hi, maxH)) return hi;
            for (var i = 0; i < 14; i++) {
                var mid = (lo + hi) / 2;
                if (fits(mid, maxH)) lo = mid; else hi = mid;
            }
            return lo;
        }

        function fit() {
            var maxPx = max * window.innerWidth / 100;

            if (!autoFit) {
                el.style.fontSize = maxPx + 'px';
                return;
            }
            if (!el.clientWidth) return;

            var maxH = window.innerHeight * 0.7;

            // 1) Əvvəlcə tək sətirdə sığdırmağa cəhd olunur
            el.classList.remove('is-wrap');
            var single = largest(maxPx, 1e9);

            // 2) Tək sətirdə hərflər çox kiçilirsə, sözlər sətirlərə bölünür
            if (single < maxPx * 0.55) {
                el.classList.add('is-wrap');
                var wrapped = largest(maxPx, maxH);
                if (wrapped > single) {
                    single = wrapped;
                } else {
                    el.classList.remove('is-wrap');
                }
            }

            el.style.fontSize = (Math.floor(single * 100) / 100) + 'px';
            lastWidth = el.clientWidth;
        }

        fit();

        if (window.ResizeObserver) {
            new ResizeObserver(function () {
                if (el.clientWidth !== lastWidth) fit();
            }).observe(el);
        } else {
            window.addEventListener('resize', fit);
        }

        window.addEventListener('load', fit);

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(fit);
        }
    })();
    </script>

    <style>
        #{{ $uid }}.rj-lb-filled {
            position: relative;
            width: 100%;
            padding: clamp(40px, 6vw, 80px) clamp(16px, 4vw, 60px) clamp(40px, 6vw, 80px);
            overflow: hidden;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-filled-deco {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-filled-headline {
            position: relative;
            z-index: 1;
            display: block;
            width: 100%;
            max-width: 1200px;
            margin-inline: auto;
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: -0.01em;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: visible;
            user-select: none;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-line {
            display: inline-block;
            white-space: nowrap;
        }

        #{{ $uid }} .rj-lb-filled-headline.is-wrap {
            white-space: normal;
        }

        #{{ $uid }} .rj-lb-filled-headline.is-wrap .rj-lb-line {
            display: inline;
            white-space: normal;
        }

        #{{ $uid }} .rj-lb-word {
            display: inline-block;
            white-space: nowrap;
        }

        #{{ $uid }} .rj-lb-letter {
            display: inline-block;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
        }

        /* Hərflər yavaş-yavaş gəlir (JS işləyəndə aktivləşir) */
        #{{ $uid }}.is-ready .rj-lb-letter {
            opacity: 0;
            transform: translateY(-0.4em) scale(0.6);
            filter: blur(6px);
        }

        #{{ $uid }}.is-in .rj-lb-letter {
            animation: rjLbLetterIn 1s cubic-bezier(0.2, 1.3, 0.35, 1) both;
            animation-delay: calc(var(--i) * var(--step) + 0.15s);
        }

        @keyframes rjLbLetterIn {
            to { opacity: 1; transform: none; filter: blur(0); }
        }

        #{{ $uid }} .rj-lb-filled-body {
            position: relative;
            z-index: 1;
            margin-top: clamp(24px, 4vw, 48px);
            max-width: 1200px;
            margin-inline: auto;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: clamp(24px, 5vw, 80px);
            align-items: start;
            padding-inline: clamp(0px, 6vw, 80px);
        }

        #{{ $uid }} .rj-lb-filled-subtitle {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(22px, 2.6vw, 38px);
            font-weight: 700;
            font-style: italic;
            line-height: 1.25;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-filled-text {
            font-size: clamp(14px, 1.1vw, 17px);
            line-height: 1.7;
            color: {{ $textColor }};
            opacity: 0.85;
        }

        #{{ $uid }} .rj-lb-filled-p {
            margin: 0 0 12px;
        }

        #{{ $uid }} .rj-lb-filled-p p {
            margin: 0 0 8px;
        }

        #{{ $uid }} .rj-lb-filled-welcome {
            font-style: italic;
            font-weight: 600;
            color: {{ $textColor }};
            opacity: 1;
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-filled-body {
                grid-template-columns: 1fr;
                gap: 20px;
                padding-inline: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }}.is-ready .rj-lb-letter {
                opacity: 1;
                transform: none;
                filter: none;
            }
        }
    </style>
</section>