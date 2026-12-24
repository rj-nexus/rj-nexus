@php
    $uid = 'lbpt_' . substr(md5(uniqid('', true)), 0, 8);

    $resolveMedia = function ($media) {
        if (empty($media)) return '';
        if (str_starts_with($media, 'http://') || str_starts_with($media, 'https://')) return $media;
        return asset(ltrim($media, '/'));
    };

    $sectionTitle = trim((string) ($settings['section_title'] ?? ''));
    $bgColor      = $settings['bg_color'] ?? '#f5efe3';
    $textColor    = $settings['text_color'] ?? '#1a1a1a';

    // Rəngləri təhlükəsiz saxlayırıq (style atributundan çıxmasın)
    $safe = fn ($v, $d) => preg_match('/^(#[0-9a-f]{3,8}|[a-z]+|(rgb|hsl)a?\([0-9\s.,%\/-]+\))$/i', trim((string) $v)) ? trim((string) $v) : $d;
    $bgColor   = $safe($bgColor, '#f5efe3');
    $textColor = $safe($textColor, '#1a1a1a');

    // İstəyə bağlı: menyunun hündürlüyünü əl ilə vermək (px). 0 olarsa avtomatik tapılır.
    $headerOffset = max(0, min(300, (int) ($settings['header_offset'] ?? 0)));

    $fallbacks = [
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1798089419/corporate1.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1798089419/corporate2.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1798089419/corporate3.webp',
    ];

    $cards = [];
    for ($i = 1; $i <= 3; $i++) {
        $title = trim((string) ($settings["card{$i}_title"] ?? ''));
        $body  = trim((string) ($settings["card{$i}_body"] ?? ''));
        $img   = $resolveMedia($settings["card{$i}_image"] ?? '') ?: $fallbacks[$i - 1];
        if ($title !== '' || $body !== '') {
            $cards[] = ['title' => $title, 'body' => $body, 'image' => $img];
        }
    }
@endphp

<section class="rj-lb-pt" id="{{ $uid }}" data-offset="{{ $headerOffset }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --bg: {{ $bgColor }};">
    <div class="rj-lb-pt-container">
        @if($sectionTitle !== '')
            <h2 class="rj-lb-pt-header">{{ $sectionTitle }}</h2>
        @endif

        @if(!empty($cards))
            <div class="rj-lb-pt-stack">
                @foreach($cards as $idx => $card)
                    <article class="rj-lb-pt-card" style="z-index: {{ $idx + 1 }};">
                        <div class="rj-lb-pt-left">
                            @if($card['title'] !== '')
                                <h3 class="rj-lb-pt-title">{{ $card['title'] }}</h3>
                            @endif
                            @if($card['body'] !== '')
                                <p class="rj-lb-pt-body">{{ $card['body'] }}</p>
                            @endif
                        </div>
                        @if($card['image'] !== '')
                            <div class="rj-lb-pt-right">
                                <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}" loading="{{ $idx === 0 ? 'eager' : 'lazy' }}" decoding="async">
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&display=swap');

        /* Diqqət: sticky işləməsi üçün bu bölməni əhatə edən elementlərdə overflow: hidden olmamalıdır */
        #{{ $uid }}.rj-lb-pt {
            position: relative;
            width: 100%;
            box-sizing: border-box;
            padding: clamp(48px, 7vw, 110px) clamp(20px, 5vw, 64px) 0;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-pt-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-pt-header {
            margin: 0 0 clamp(24px, 3vw, 48px);
            font-family: 'Instrument Serif', Georgia, serif;
            font-weight: 400;
            font-size: clamp(28px, 3vw, 44px);
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-pt-stack {
            position: relative;
        }

        /* Bütün kartlar eyni yerdə sabitlənir; növbəti kart əvvəlkinin üstünə gəlib onu örtür.
           Kartın fonu bölmənin fonu ilə eynidir, ona görə ayrıca "kart" görünmür. */
        #{{ $uid }} .rj-lb-pt-card {
            position: sticky;
            top: var(--lb-off, 90px);
            min-height: calc(100vh - var(--lb-off, 90px));
            min-height: calc(100svh - var(--lb-off, 90px));
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: clamp(16px, 2.5vw, 40px);
            align-items: center;
            padding: clamp(12px, 3vh, 32px) 0;
            background: var(--bg);
            transform-origin: top center;
            transform: scale(calc(1 - var(--p, 0) * 0.05));
            opacity: calc(1 - var(--p, 0) * 0.55);
            will-change: transform, opacity;
        }

        #{{ $uid }} .rj-lb-pt-left {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-self: stretch;
            gap: 32px;
            padding: clamp(8px, 1.5vw, 24px) clamp(8px, 1.5vw, 20px);
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-pt-title {
            margin: 0;
            font-family: 'Instrument Serif', Georgia, serif;
            font-weight: 400;
            font-size: clamp(40px, 4.8vw, 76px);
            line-height: 1.02;
            letter-spacing: -0.02em;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-pt-body {
            margin: 0;
            font-size: clamp(14px, 1.15vw, 16px);
            line-height: 1.65;
            opacity: 0.85;
            max-width: 440px;
        }

        #{{ $uid }} .rj-lb-pt-right {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            aspect-ratio: 16 / 11;
            max-height: calc(100vh - var(--lb-off, 90px) - 80px);
            width: 100%;
            background: #e8dcc4;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        }

        #{{ $uid }} .rj-lb-pt-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        @media (max-width: 860px) {
            #{{ $uid }} .rj-lb-pt-card {
                grid-template-columns: 1fr;
                align-content: center;
                gap: 14px;
            }

            #{{ $uid }} .rj-lb-pt-left {
                padding: 4px 4px 0;
                gap: 12px;
            }

            #{{ $uid }} .rj-lb-pt-body {
                max-width: none;
            }

            #{{ $uid }} .rj-lb-pt-title {
                font-size: clamp(28px, 7vw, 44px);
            }

            #{{ $uid }} .rj-lb-pt-right {
                aspect-ratio: 16 / 10;
                max-height: 38vh;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-pt-card {
                position: relative;
                top: auto;
                min-height: 0;
                transform: none;
                opacity: 1;
            }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var cards = [].slice.call(root.querySelectorAll('.rj-lb-pt-card'));
        if (!cards.length) return;

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var manual = parseInt(root.dataset.offset, 10) || 0;
        var off = 90;

        // Yuxarıda sabit menyu varsa, onun hündürlüyünü tapır; kartlar menyunun altında sabitlənir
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

        function setOffset() {
            off = findHeaderOffset();
            root.style.setProperty('--lb-off', (off + 8) + 'px');
        }

        var ticking = false;

        // Növbəti kart yaxınlaşdıqca əvvəlki kart yüngülcə kiçilir və solur
        function update() {
            ticking = false;
            var top = off + 8;

            for (var i = 0; i < cards.length - 1; i++) {
                var next = cards[i + 1].getBoundingClientRect();
                var h = Math.max(1, next.height);
                var p = (top + h - next.top) / h;
                cards[i].style.setProperty('--p', Math.max(0, Math.min(1, p)).toFixed(3));
            }
        }

        function refresh() {
            setOffset();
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
        refresh();
    })();
    </script>
</section>