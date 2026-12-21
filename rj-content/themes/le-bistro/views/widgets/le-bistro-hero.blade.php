@php
    $uid = 'lbhero_' . substr(md5(uniqid('', true)), 0, 8);

    $resolve = function ($url, $media) {
        if (!empty($url)) return $url;
        if (empty($media)) return '';
        if (\Illuminate\Support\Str::startsWith($media, ['http://', 'https://'])) return $media;
        if (\Illuminate\Support\Str::startsWith($media, ['media/', '/media/'])) return asset(ltrim($media, '/'));
        return \Illuminate\Support\Facades\Storage::url($media);
    };

    $overlayOpacity = max(0, min(100, (int) ($settings['overlay_opacity'] ?? 40)));

    $badgeText = trim((string) ($settings['badge_text'] ?? __('Est. 2026 · Paris')));
    $title = trim((string) ($settings['title'] ?? __('A Taste of France')));
    $subtitle = trim((string) ($settings['subtitle'] ?? __('Where every dish tells a story and every evening becomes a memory.')));
    $btnText = trim((string) ($settings['btn_text'] ?? __('Reserve a Table')));
    $btnUrl = trim((string) ($settings['btn_url'] ?? '#reservation'));

    $hudLeft = $settings['hud_left'] ?? '[ 01 / 03 ]';
    $hudRight = $settings['hud_right'] ?? '[ LE BISTRO ]';

    $images = [];
    for ($i = 1; $i <= 3; $i++) {
        $imgUrl = $resolve($settings["image_{$i}_url"] ?? '', '');
        $imgPos = $settings["image_{$i}_position"] ?? 'center';
        $imgCap = trim((string) ($settings["image_{$i}_caption"] ?? ''));
        if ($imgUrl) {
            $images[] = [
                'url' => $imgUrl,
                'position' => $imgPos,
                'caption' => $imgCap,
            ];
        }
    }

    if (empty($images)) {
        $images = [
            ['url' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797814168/01.webp', 'position' => 'left', 'caption' => __('Signature Dishes')],
            ['url' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797814168/03.webp', 'position' => 'center', 'caption' => __('Fine Wines')],
            ['url' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797814168/02.webp', 'position' => 'right', 'caption' => __('Elegant Ambiance')],
        ];
    }

    $splitTitle = preg_split('/\s+/u', $title);
    $slideCount = count($images);
@endphp

<section class="rj-lb-hero" id="{{ $uid }}">

    {{-- Background Slides --}}
    <div class="rj-lb-hero-bg">
        @foreach($images as $idx => $img)
            <div class="rj-lb-hero-slide {{ $idx === 0 ? 'is-active' : '' }}" data-slide="{{ $idx }}">
                <div class="rj-lb-hero-slide-img" style="background-image: url('{{ $img['url'] }}');"></div>
            </div>
        @endforeach
    </div>

    <div class="rj-lb-hero-overlay" style="opacity: {{ $overlayOpacity / 100 }};"></div>
    <div class="rj-lb-hero-vignette"></div>

    {{-- HUD --}}
    <div class="rj-lb-hero-hud rj-lb-hl"><b></b>{{ $hudLeft }}</div>
    <div class="rj-lb-hero-hud rj-lb-hr">{{ $hudRight }}<b></b></div>

    {{-- Badge --}}
    @if($badgeText)
        <div class="rj-lb-hero-badge">
            <span class="rj-lb-badge-line"></span>
            <span class="rj-lb-badge-text">{{ $badgeText }}</span>
            <span class="rj-lb-badge-line"></span>
        </div>
    @endif

    {{-- Main Content --}}
    <div class="rj-lb-hero-content">
        <h1 class="rj-lb-hero-title" id="{{ $uid }}_title">
            @foreach($splitTitle as $idx => $word)
                <span class="rj-lb-word" data-word data-index="{{ $idx }}">{{ $word }}</span>
            @endforeach
        </h1>

        @if($subtitle)
            <p class="rj-lb-hero-subtitle" id="{{ $uid }}_subtitle">{{ $subtitle }}</p>
        @endif

        @if($btnText && $btnUrl)
            <a href="{{ $btnUrl }}" class="rj-lb-hero-btn">
                <span class="rj-lb-btn-text">{{ $btnText }}</span>
                <svg class="rj-lb-btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
            </a>
        @endif
    </div>

    {{-- Slide Indicators --}}
    <div class="rj-lb-hero-indicators">
        @foreach($images as $idx => $img)
            <button class="rj-lb-indicator {{ $idx === 0 ? 'is-active' : '' }}" data-slide="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}">
                <span class="rj-lb-indicator-line"></span>
            </button>
        @endforeach
    </div>

    {{-- Scroll Hint --}}
    <div class="rj-lb-hero-scroll">
        <span class="rj-lb-scroll-text">{{ __('Scroll to explore') }}</span>
        <svg class="rj-lb-scroll-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
    </div>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var slides = root.querySelectorAll('.rj-lb-hero-slide');
        var indicators = root.querySelectorAll('.rj-lb-indicator');
        var words = root.querySelectorAll('.rj-lb-word');
        var subtitle = document.getElementById(@js($uid) + '_subtitle');
        var scrollHint = root.querySelector('.rj-lb-hero-scroll');
        var currentSlide = 0;
        var slideInterval = 5000;

        // Slide rotation
        function goToSlide(idx) {
            slides[currentSlide].classList.remove('is-active');
            if (indicators[currentSlide]) indicators[currentSlide].classList.remove('is-active');
            currentSlide = idx;
            slides[currentSlide].classList.add('is-active');
            if (indicators[currentSlide]) indicators[currentSlide].classList.add('is-active');
        }

        function nextSlide() {
            goToSlide((currentSlide + 1) % slides.length);
        }

        if (slides.length > 1) {
            var autoSlide = setInterval(nextSlide, slideInterval);
            indicators.forEach(function (ind) {
                ind.addEventListener('click', function () {
                    clearInterval(autoSlide);
                    goToSlide(parseInt(this.dataset.slide));
                    autoSlide = setInterval(nextSlide, slideInterval);
                });
            });
        }

        // Scroll fragmentation effect
        var ticking = false;

        function updateScrollEffect() {
            var scrollY = window.pageYOffset || document.documentElement.scrollTop;
            var heroHeight = root.offsetHeight;
            var progress = Math.min(1, Math.max(0, scrollY / (heroHeight * 0.5)));

            words.forEach(function (word, idx) {
                var delay = idx * 0.06;
                var wordProgress = Math.max(0, Math.min(1, (progress - delay * 0.2) / 0.8));

                var translateY = -wordProgress * 180;
                var rotate = wordProgress * (idx % 2 === 0 ? 25 : -25);
                var opacity = 1 - wordProgress;
                var blur = wordProgress * 12;
                var scale = 1 + wordProgress * 0.3;
                var skewX = wordProgress * (idx % 2 === 0 ? 15 : -15);

                word.style.transform = 'translateY(' + translateY + 'px) rotate(' + rotate + 'deg) scale(' + scale + ') skewX(' + skewX + 'deg)';
                word.style.opacity = opacity;
                word.style.filter = 'blur(' + blur + 'px)';
            });

            if (subtitle) {
                var subProgress = Math.min(1, progress * 1.3);
                subtitle.style.transform = 'translateY(-' + (subProgress * 100) + 'px)';
                subtitle.style.opacity = 1 - subProgress;
                subtitle.style.filter = 'blur(' + (subProgress * 8) + 'px)';
            }

            if (scrollHint) {
                scrollHint.style.opacity = Math.max(0, 0.7 - progress * 3);
            }

            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                requestAnimationFrame(updateScrollEffect);
                ticking = true;
            }
        }, { passive: true });

        updateScrollEffect();
    })();
    </script>

    <style>
        #{{ $uid }}.rj-lb-hero {
            position: relative;
            width: 100%;
            height: 100vh;
            min-height: 600px;
            overflow: hidden;
            isolation: isolate;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 0 24px;
            background: #0a0a0a;
            color: #faf6f0;
        }

        #{{ $uid }} .rj-lb-hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            transition: opacity 1.2s ease, visibility 1.2s ease;
        }

        #{{ $uid }} .rj-lb-hero-slide.is-active {
            opacity: 1;
            visibility: visible;
        }

        #{{ $uid }} .rj-lb-hero-slide-img {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transform: scale(1.05);
            transition: transform 8s ease;
        }

        #{{ $uid }} .rj-lb-hero-slide.is-active .rj-lb-hero-slide-img {
            transform: scale(1);
        }

        #{{ $uid }} .rj-lb-hero-overlay {
            position: absolute;
            inset: 0;
            background: #0a0a0a;
            z-index: 1;
        }

        #{{ $uid }} .rj-lb-hero-vignette {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at center, transparent 30%, rgba(10, 10, 10, 0.8) 100%);
            z-index: 2;
            pointer-events: none;
        }

        /* HUD */
        #{{ $uid }} .rj-lb-hero-hud {
            position: absolute;
            top: 24px;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 12px;
            font: 700 11px/1 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            letter-spacing: 0.1em;
            color: rgba(250, 246, 240, 0.8);
            text-transform: uppercase;
        }

        #{{ $uid }} .rj-lb-hl { left: 24px; }
        #{{ $uid }} .rj-lb-hr { right: 24px; }
        #{{ $uid }} .rj-lb-hero-hud b {
            display: block;
            width: 2px;
            height: 24px;
            background: var(--rj-primary, #c9a961);
        }

        /* Badge */
        #{{ $uid }} .rj-lb-hero-badge {
            position: absolute;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 16px;
            z-index: 10;
            white-space: nowrap;
        }

        #{{ $uid }} .rj-lb-badge-line {
            width: 80px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--rj-primary, #c9a961), transparent);
        }

        #{{ $uid }} .rj-lb-badge-text {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--rj-primary, #c9a961);
        }

        /* Content */
        #{{ $uid }} .rj-lb-hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            max-width: 1000px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-hero-title {
            margin: 0 0 24px;
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(48px, 7vw, 110px);
            font-weight: 700;
            line-height: 1;
            letter-spacing: -0.03em;
            color: #faf6f0;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.15em;
        }

        #{{ $uid }} .rj-lb-word {
            display: inline-block;
            transition: transform 0.08s ease-out, opacity 0.08s ease-out, filter 0.08s ease-out;
            will-change: transform, opacity, filter;
            text-shadow: 0 0 40px rgba(201, 169, 97, 0.3);
        }

        #{{ $uid }} .rj-lb-hero-subtitle {
            margin: 0 0 40px;
            font-size: clamp(16px, 1.4vw, 22px);
            line-height: 1.6;
            color: rgba(250, 246, 240, 0.7);
            max-width: 650px;
            margin-left: auto;
            margin-right: auto;
            transition: transform 0.1s ease-out, opacity 0.1s ease-out, filter 0.1s ease-out;
            will-change: transform, opacity, filter;
        }

        #{{ $uid }} .rj-lb-hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 36px;
            background: var(--rj-primary, #c9a961);
            color: #0a0a0a;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            border-radius: 2px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-hero-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        #{{ $uid }} .rj-lb-hero-btn:hover::before {
            transform: translateX(100%);
        }

        #{{ $uid }} .rj-lb-hero-btn:hover {
            background: var(--rj-secondary, #8b2635);
            color: #faf6f0;
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(201, 169, 97, 0.4);
        }

        #{{ $uid }} .rj-lb-btn-arrow {
            width: 16px;
            height: 16px;
            transition: transform 0.3s ease;
        }

        #{{ $uid }} .rj-lb-hero-btn:hover .rj-lb-btn-arrow {
            transform: translate(3px, -3px);
        }

        /* Indicators */
        #{{ $uid }} .rj-lb-hero-indicators {
            position: absolute;
            bottom: 80px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 10;
        }

        #{{ $uid }} .rj-lb-indicator {
            background: none;
            border: none;
            padding: 8px 4px;
            cursor: pointer;
            opacity: 0.4;
            transition: opacity 0.3s ease;
        }

        #{{ $uid }} .rj-lb-indicator.is-active {
            opacity: 1;
        }

        #{{ $uid }} .rj-lb-indicator-line {
            display: block;
            width: 40px;
            height: 2px;
            background: var(--rj-primary, #c9a961);
            transition: width 0.3s ease;
        }

        #{{ $uid }} .rj-lb-indicator:hover .rj-lb-indicator-line {
            width: 60px;
        }

        /* Scroll Hint */
        #{{ $uid }} .rj-lb-hero-scroll {
            position: absolute;
            bottom: 32px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            z-index: 10;
            opacity: 0.7;
            animation: rjLbScrollBounce 2s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lb-scroll-text {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(250, 246, 240, 0.6);
        }

        #{{ $uid }} .rj-lb-scroll-arrow {
            width: 18px;
            height: 18px;
            color: rgba(250, 246, 240, 0.6);
        }

        @keyframes rjLbScrollBounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(6px); }
        }

        @media (max-width: 768px) {
            #{{ $uid }}.rj-lb-hero {
                padding: 0 20px;
            }

            #{{ $uid }} .rj-lb-hero-title {
                font-size: clamp(36px, 10vw, 64px);
            }

            #{{ $uid }} .rj-lb-hero-subtitle {
                font-size: 15px;
            }

            #{{ $uid }} .rj-lb-hero-btn {
                padding: 14px 28px;
                font-size: 12px;
            }

            #{{ $uid }} .rj-lb-hero-badge {
                top: 70px;
            }

            #{{ $uid }} .rj-lb-badge-line {
                width: 40px;
            }

            #{{ $uid }} .rj-lb-hero-hud {
                font-size: 9px;
            }

            #{{ $uid }} .rj-lb-hl { left: 16px; }
            #{{ $uid }} .rj-lb-hr { right: 16px; }

            #{{ $uid }} .rj-lb-hero-indicators {
                bottom: 70px;
            }

            #{{ $uid }} .rj-lb-indicator-line {
                width: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-word,
            #{{ $uid }} .rj-lb-hero-subtitle {
                transition: none !important;
            }

            #{{ $uid }} .rj-lb-hero-scroll {
                animation: none;
            }

            #{{ $uid }} .rj-lb-hero-slide-img {
                transition: none;
            }
        }
    </style>
</section>