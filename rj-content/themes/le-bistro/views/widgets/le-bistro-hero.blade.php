@php
    $uid = 'lbhero_' . substr(md5(uniqid('', true)), 0, 8);

    $resolve = function ($url, $media) {
        if (!empty($url)) return $url;
        if (empty($media)) return '';
        if (\Illuminate\Support\Str::startsWith($media, ['http://', 'https://'])) return $media;
        if (\Illuminate\Support\Str::startsWith($media, ['media/', '/media/'])) return asset(ltrim($media, '/'));
        return \Illuminate\Support\Facades\Storage::url($media);
    };

    $bgImage = $resolve($settings['bg_image_url'] ?? '', $settings['bg_image'] ?? '');
    $overlayOpacity = max(0, min(100, (int) ($settings['overlay_opacity'] ?? 45)));

    $badgeText = trim((string) ($settings['badge_text'] ?? __('Est. 2026 · Paris')));
    $title = trim((string) ($settings['title'] ?? __('A Taste of France')));
    $subtitle = trim((string) ($settings['subtitle'] ?? __('Where every dish tells a story and every evening becomes a memory.')));
    $btnText = trim((string) ($settings['btn_text'] ?? __('Reserve a Table')));
    $btnUrl = trim((string) ($settings['btn_url'] ?? '#reservation'));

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
@endphp

<section class="rj-lb-hero" id="{{ $uid }}">
    @if($bgImage)
        <div class="rj-lb-hero-bg" style="background-image: url('{{ $bgImage }}');"></div>
    @endif
    <div class="rj-lb-hero-overlay" style="opacity: {{ $overlayOpacity / 100 }};"></div>
    <div class="rj-lb-hero-vignette"></div>

    <div class="rj-lb-hero-content">
        @if($badgeText)
            <div class="rj-lb-hero-badge">
                <span class="rj-lb-badge-line"></span>
                <span class="rj-lb-badge-text">{{ $badgeText }}</span>
                <span class="rj-lb-badge-line"></span>
            </div>
        @endif

        <h1 class="rj-lb-hero-title" id="{{ $uid }}_title">
            @foreach($splitTitle as $word)
                <span class="rj-lb-word" data-word>{{ $word }}</span>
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

    <div class="rj-lb-hero-images">
        @foreach($images as $idx => $img)
            <div class="rj-lb-hero-img-wrap rj-lb-img-{{ $img['position'] }}" data-img-index="{{ $idx }}">
                <div class="rj-lb-hero-img" style="background-image: url('{{ $img['url'] }}');"></div>
                @if($img['caption'])
                    <div class="rj-lb-hero-caption">
                        <span class="rj-lb-caption-line"></span>
                        <span class="rj-lb-caption-text">{{ $img['caption'] }}</span>
                        <span class="rj-lb-caption-line"></span>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="rj-lb-hero-scroll-hint">
        <span class="rj-lb-scroll-text">{{ __('Scroll to explore') }}</span>
        <svg class="rj-lb-scroll-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
    </div>
</section>

<style>
    #{{ $uid }}.rj-lb-hero {
        position: relative;
        width: 100%;
        min-height: 100vh;
        overflow: hidden;
        isolation: isolate;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 80px 24px 60px;
        background: #1a1410;
        color: #faf6f0;
    }

    #{{ $uid }} .rj-lb-hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        z-index: 0;
    }

    #{{ $uid }} .rj-lb-hero-overlay {
        position: absolute;
        inset: 0;
        background: #1a1410;
        z-index: 1;
    }

    #{{ $uid }} .rj-lb-hero-vignette {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at center, transparent 40%, rgba(26, 20, 16, 0.7) 100%);
        z-index: 2;
        pointer-events: none;
    }

    #{{ $uid }} .rj-lb-hero-content {
        position: relative;
        z-index: 10;
        text-align: center;
        max-width: 900px;
        margin: 0 auto 60px;
    }

    #{{ $uid }} .rj-lb-hero-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-bottom: 32px;
    }

    #{{ $uid }} .rj-lb-badge-line {
        width: 60px;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--rj-primary, #c9a961), transparent);
    }

    #{{ $uid }} .rj-lb-badge-text {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--rj-primary, #c9a961);
    }

    #{{ $uid }} .rj-lb-hero-title {
        margin: 0 0 24px;
        font-family: var(--rj-font-heading, 'Playfair Display', serif);
        font-size: clamp(42px, 6vw, 96px);
        font-weight: 700;
        line-height: 1.05;
        letter-spacing: -0.02em;
        color: #faf6f0;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.2em;
    }

    #{{ $uid }} .rj-lb-word {
        display: inline-block;
        transition: transform 0.1s ease-out, opacity 0.1s ease-out, filter 0.1s ease-out;
        will-change: transform, opacity, filter;
    }

    #{{ $uid }} .rj-lb-hero-subtitle {
        margin: 0 0 40px;
        font-size: clamp(16px, 1.5vw, 22px);
        line-height: 1.6;
        color: rgba(250, 246, 240, 0.75);
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    #{{ $uid }} .rj-lb-hero-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 16px 36px;
        background: var(--rj-primary, #c9a961);
        color: #1a1410;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border-radius: 4px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    #{{ $uid }} .rj-lb-hero-btn::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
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
        box-shadow: 0 8px 24px rgba(201, 169, 97, 0.3);
    }

    #{{ $uid }} .rj-lb-btn-arrow {
        width: 18px;
        height: 18px;
        transition: transform 0.3s ease;
    }

    #{{ $uid }} .rj-lb-hero-btn:hover .rj-lb-btn-arrow {
        transform: translate(3px, -3px);
    }

    #{{ $uid }} .rj-lb-hero-images {
        position: relative;
        z-index: 5;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
    }

    #{{ $uid }} .rj-lb-hero-img-wrap {
        position: relative;
        aspect-ratio: 3 / 4;
        overflow: hidden;
        border-radius: 8px;
    }

    #{{ $uid }} .rj-lb-hero-img {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        transition: transform 0.6s ease;
    }

    #{{ $uid }} .rj-lb-hero-img-wrap:hover .rj-lb-hero-img {
        transform: scale(1.05);
    }

    #{{ $uid }} .rj-lb-hero-img-wrap::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(26, 20, 16, 0.6) 0%, transparent 50%);
        pointer-events: none;
    }

    #{{ $uid }} .rj-lb-hero-caption {
        position: absolute;
        bottom: 24px;
        left: 24px;
        right: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 2;
    }

    #{{ $uid }} .rj-lb-caption-line {
        flex: 1;
        height: 1px;
        background: rgba(250, 246, 240, 0.4);
    }

    #{{ $uid }} .rj-lb-caption-text {
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #faf6f0;
        white-space: nowrap;
    }

    #{{ $uid }} .rj-lb-hero-scroll-hint {
        position: absolute;
        bottom: 32px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        z-index: 10;
        opacity: 0.6;
        animation: rjLbScrollBounce 2s ease-in-out infinite;
    }

    #{{ $uid }} .rj-lb-scroll-text {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: rgba(250, 246, 240, 0.7);
    }

    #{{ $uid }} .rj-lb-scroll-arrow {
        width: 20px;
        height: 20px;
        color: rgba(250, 246, 240, 0.7);
    }

    @keyframes rjLbScrollBounce {
        0%, 100% { transform: translateX(-50%) translateY(0); }
        50% { transform: translateX(-50%) translateY(8px); }
    }

    @media (max-width: 968px) {
        #{{ $uid }}.rj-lb-hero {
            padding: 60px 20px 40px;
        }

        #{{ $uid }} .rj-lb-hero-images {
            grid-template-columns: 1fr;
            gap: 16px;
            max-width: 400px;
        }

        #{{ $uid }} .rj-lb-hero-img-wrap {
            aspect-ratio: 4 / 3;
        }

        #{{ $uid }} .rj-lb-hero-content {
            margin-bottom: 40px;
        }

        #{{ $uid }} .rj-lb-badge-line {
            width: 40px;
        }
    }

    @media (max-width: 640px) {
        #{{ $uid }} .rj-lb-hero-title {
            font-size: clamp(32px, 8vw, 56px);
        }

        #{{ $uid }} .rj-lb-hero-subtitle {
            font-size: 15px;
        }

        #{{ $uid }} .rj-lb-hero-btn {
            padding: 14px 28px;
            font-size: 13px;
        }

        #{{ $uid }} .rj-lb-hero-scroll-hint {
            bottom: 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} .rj-lb-word {
            transition: none !important;
        }

        #{{ $uid }} .rj-lb-hero-scroll-hint {
            animation: none;
        }
    }
</style>

<script>
(function () {
    var root = document.getElementById(@js($uid));
    if (!root) return;

    var words = root.querySelectorAll('.rj-lb-word');
    var subtitle = document.getElementById(@js($uid) + '_subtitle');
    var scrollHint = root.querySelector('.rj-lb-hero-scroll-hint');

    if (!words.length) return;

    var ticking = false;

    function updateScrollEffect() {
        var scrollY = window.pageYOffset || document.documentElement.scrollTop;
        var heroHeight = root.offsetHeight;
        var progress = Math.min(1, Math.max(0, scrollY / (heroHeight * 0.6)));

        words.forEach(function (word, idx) {
            var delay = idx * 0.08;
            var wordProgress = Math.max(0, Math.min(1, (progress - delay * 0.3) / 0.7));

            var translateY = -wordProgress * 120;
            var rotate = (wordProgress * (idx % 2 === 0 ? 15 : -15));
            var opacity = 1 - wordProgress;
            var blur = wordProgress * 8;
            var scale = 1 - wordProgress * 0.2;

            word.style.transform = 'translateY(' + translateY + 'px) rotate(' + rotate + 'deg) scale(' + scale + ')';
            word.style.opacity = opacity;
            word.style.filter = 'blur(' + blur + 'px)';
        });

        if (subtitle) {
            var subProgress = Math.min(1, progress * 1.5);
            subtitle.style.transform = 'translateY(-' + (subProgress * 80) + 'px)';
            subtitle.style.opacity = 1 - subProgress;
            subtitle.style.filter = 'blur(' + (subProgress * 6) + 'px)';
        }

        if (scrollHint) {
            scrollHint.style.opacity = Math.max(0, 0.6 - progress * 2);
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