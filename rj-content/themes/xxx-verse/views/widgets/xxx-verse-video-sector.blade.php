@php
    $uid = 'xvvs_' . substr(md5(uniqid('', true)), 0, 6);

    $videoSource = $settings['video_source'] ?? 'vimeo';
    $vimeoUrl    = trim((string)($settings['video_vimeo_url'] ?? '')) ?: 'https://vimeo.com/1258685845';
    $videoFile   = trim((string)($settings['video_file'] ?? ''));

    $vimeoId = '';
    if (preg_match('#vimeo\.com/(?:video/)?(\d+)#i', $vimeoUrl, $m)) {
        $vimeoId = $m[1];
    }

    $lines = [];
    foreach ([1, 2, 3, 4] as $n) {
        $val = trim((string)($settings["line_{$n}"] ?? ''));
        if ($val !== '') {
            $lines[] = $val;
        }
    }
    if (empty($lines)) {
        $lines = [
            'Dedilər "Şəm tək əri"',
            'Dedim "Ol atəş-fəna"',
            'Axdım gözdən zərif',
            'Tellər daranan yana',
        ];
    }

    $ctaText = trim((string)($settings['cta_text'] ?? ''));
    $ctaUrl  = trim((string)($settings['cta_url'] ?? '')) ?: '/music';
    $showWave = $settings['show_wave'] ?? false;
    $lastIdx = count($lines) - 1;
@endphp

<section class="rj-xv-vs" id="{{ $uid }}">
    <div class="rj-xv-vs-sticky">
        <div class="rj-xv-vs-media" aria-hidden="true">
            @if($videoSource === 'upload' && $videoFile !== '')
                <video class="rj-xv-vs-video" autoplay loop muted playsinline preload="metadata">
                    <source src="{{ $videoFile }}" type="video/mp4">
                </video>
            @elseif($vimeoId !== '')
                <div class="rj-xv-vs-frame">
                    <iframe
                        src="https://player.vimeo.com/video/{{ $vimeoId }}?background=1&autoplay=1&loop=1&muted=1&dnt=1&controls=0&title=0&byline=0&portrait=0"
                        allow="autoplay; fullscreen; picture-in-picture"
                        loading="lazy"
                        tabindex="-1"
                        title="Video"></iframe>
                </div>
            @endif
            <div class="rj-xv-vs-dim"></div>
            <div class="rj-xv-vs-vignette"></div>
        </div>

        <div class="rj-xv-vs-lines">
            @foreach($lines as $i => $line)
                <div class="rj-xv-vs-line {{ $i === 0 ? 'is-active' : '' }} {{ $i % 2 === 1 ? 'is-outline' : '' }}" data-line="{{ $i }}">
                    <span class="rj-xv-vs-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad(count($lines), 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="rj-xv-vs-text">{{ $line }}</span>
                    @if($i === $lastIdx && $ctaText !== '')
                        <a href="{{ $ctaUrl }}" class="rj-xv-vs-cta">
                            <span>{{ $ctaText }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        @if($showWave)
            <div class="rj-xv-vs-wave" aria-hidden="true">
                <div class="rj-xv-vs-wave-track rj-xv-vs-wave-track-a">
                    <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="{{ $uid }}_g1" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#2a0a10"/>
                                <stop offset="35%" stop-color="#5e1220"/>
                                <stop offset="65%" stop-color="#3a0d18"/>
                                <stop offset="100%" stop-color="#1a0508"/>
                            </linearGradient>
                        </defs>
                        <path d="M0,90 C180,40 360,130 540,84 C720,36 900,124 1080,78 C1260,34 1380,100 1440,74 L1440,160 L0,160 Z" fill="url(#{{ $uid }}_g1)" opacity="0.55"/>
                    </svg>
                    <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="{{ $uid }}_g2" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#2a0a10"/>
                                <stop offset="35%" stop-color="#5e1220"/>
                                <stop offset="65%" stop-color="#3a0d18"/>
                                <stop offset="100%" stop-color="#1a0508"/>
                            </linearGradient>
                        </defs>
                        <path d="M0,90 C180,40 360,130 540,84 C720,36 900,124 1080,78 C1260,34 1380,100 1440,74 L1440,160 L0,160 Z" fill="url(#{{ $uid }}_g2)" opacity="0.55"/>
                    </svg>
                </div>
                <div class="rj-xv-vs-wave-track rj-xv-vs-wave-track-b">
                    <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="{{ $uid }}_g3" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#1a0508"/>
                                <stop offset="50%" stop-color="#3a0d18"/>
                                <stop offset="100%" stop-color="#1a0508"/>
                            </linearGradient>
                        </defs>
                        <path d="M0,100 C200,140 400,40 600,86 C800,132 1000,34 1200,82 C1320,106 1400,66 1440,76" fill="none" stroke="url(#{{ $uid }}_g3)" stroke-width="2" opacity="0.6"/>
                    </svg>
                    <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="{{ $uid }}_g4" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#1a0508"/>
                                <stop offset="50%" stop-color="#3a0d18"/>
                                <stop offset="100%" stop-color="#1a0508"/>
                            </linearGradient>
                        </defs>
                        <path d="M0,100 C200,140 400,40 600,86 C800,132 1000,34 1200,82 C1320,106 1400,66 1440,76" fill="none" stroke="url(#{{ $uid }}_g4)" stroke-width="2" opacity="0.6"/>
                    </svg>
                </div>
            </div>
        @endif
    </div>
</section>

<style>
    #{{ $uid }}.rj-xv-vs {
        position: relative;
        height: 420vh;
        background: #070707;
        color: #ffffff;
        font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif;
    }

    #{{ $uid }} .rj-xv-vs-sticky {
        position: sticky;
        top: 0;
        height: 100vh;
        height: 100svh;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #{{ $uid }} .rj-xv-vs-media {
        position: absolute;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        background: #0a0a0a;
    }

    #{{ $uid }} .rj-xv-vs-video {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    #{{ $uid }} .rj-xv-vs-frame {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100vw;
        height: 56.25vw;
        min-width: 177.78vh;
        min-height: 100vh;
        transform: translate(-50%, -50%);
        pointer-events: none;
    }

    #{{ $uid }} .rj-xv-vs-frame iframe {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
    }

    #{{ $uid }} .rj-xv-vs-dim {
        position: absolute;
        inset: 0;
        background: rgba(5, 5, 5, 0.52);
    }

    #{{ $uid }} .rj-xv-vs-vignette {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 22%, transparent 74%, rgba(0, 0, 0, 0.72) 100%),
            radial-gradient(120% 100% at 50% 50%, transparent 48%, rgba(0, 0, 0, 0.6) 100%);
    }

    #{{ $uid }} .rj-xv-vs-lines {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1100px;
        padding: 0 28px;
        text-align: center;
    }

    #{{ $uid }} .rj-xv-vs-line {
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.55s ease, transform 0.65s cubic-bezier(0.2, 0.9, 0.3, 1), visibility 0.55s;
        padding: 0 28px;
        pointer-events: none;
    }

    #{{ $uid }} .rj-xv-vs-line.is-active {
        opacity: 1;
        visibility: visible;
        transform: translateY(-50%);
        pointer-events: auto;
    }

    #{{ $uid }} .rj-xv-vs-line:not(.is-active) {
        transform: translateY(calc(-50% + 34px));
    }

    #{{ $uid }} .rj-xv-vs-num {
        font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        letter-spacing: 0.22em;
        color: rgba(255, 255, 255, 0.55);
        text-transform: uppercase;
    }

    #{{ $uid }} .rj-xv-vs-text {
        font-family: 'Playfair Display', 'Times New Roman', Georgia, serif;
        font-style: italic;
        font-weight: 600;
        font-size: clamp(2rem, 4.6vw, 4.4rem);
        line-height: 1.14;
        letter-spacing: 0.005em;
        color: #ffffff;
        text-shadow: 0 6px 40px rgba(0, 0, 0, 0.75);
    }

    #{{ $uid }} .rj-xv-vs-line.is-outline .rj-xv-vs-text {
        color: transparent;
        -webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.85);
        text-shadow: none;
    }

    #{{ $uid }} .rj-xv-vs-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 8px;
        padding: 13px 24px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.04);
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        text-decoration: none;
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
    }

    #{{ $uid }} .rj-xv-vs-cta svg {
        width: 13px;
        height: 13px;
        transition: transform 0.25s ease;
    }

    #{{ $uid }} .rj-xv-vs-cta:hover {
        background: #ffffff;
        color: #0a0a0a;
        border-color: #ffffff;
        transform: translateY(-2px);
    }

    #{{ $uid }} .rj-xv-vs-cta:hover svg {
        transform: translate(3px, -3px);
    }

    #{{ $uid }} .rj-xv-vs-wave {
        position: absolute;
        left: 0;
        right: 0;
        bottom: -2px;
        height: 150px;
        overflow: hidden;
        pointer-events: none;
        z-index: 3;
    }

    #{{ $uid }} .rj-xv-vs-wave-track {
        position: absolute;
        left: 0;
        bottom: 0;
        display: flex;
        width: 200%;
        height: 150px;
        will-change: transform;
    }

    #{{ $uid }} .rj-xv-vs-wave-track svg {
        width: 50%;
        height: 100%;
        flex-shrink: 0;
        display: block;
    }

    #{{ $uid }} .rj-xv-vs-wave-track-a {
        animation: xvvsWaveLeft 14s linear infinite;
    }

    #{{ $uid }} .rj-xv-vs-wave-track-b {
        animation: xvvsWaveRight 18s linear infinite;
    }

    @keyframes xvvsWaveLeft {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }

    @keyframes xvvsWaveRight {
        from { transform: translateX(-50%); }
        to { transform: translateX(0); }
    }

    @media (max-width: 768px) {
        #{{ $uid }} .rj-xv-vs-text {
            font-size: clamp(1.7rem, 8.4vw, 2.6rem);
        }
        #{{ $uid }} .rj-xv-vs-wave {
            height: 110px;
        }
        #{{ $uid }} .rj-xv-vs-wave-track {
            height: 110px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }}.rj-xv-vs {
            height: auto;
        }
        #{{ $uid }} .rj-xv-vs-sticky {
            position: relative;
            min-height: 100svh;
            height: auto;
            padding: 120px 0;
        }
        #{{ $uid }} .rj-xv-vs-lines {
            display: flex;
            flex-direction: column;
            gap: 36px;
        }
        #{{ $uid }} .rj-xv-vs-line {
            position: static;
            transform: none !important;
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
        #{{ $uid }} .rj-xv-vs-wave-track-a,
        #{{ $uid }} .rj-xv-vs-wave-track-b {
            animation: none !important;
        }
    }
</style>

<script>
(function () {
    var root = document.getElementById(@js($uid));
    if (!root) return;

    var lines = root.querySelectorAll('[data-line]');
    if (!lines.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var total = lines.length;
    var current = 0;
    var visible = true;
    var ticking = false;

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            visible = entries[0].isIntersecting;
            if (visible) schedule();
        }, { rootMargin: '10% 0px' }).observe(root);
    }

    function setActive(idx) {
        if (idx === current) return;
        current = idx;
        lines.forEach(function (el, i) {
            el.classList.toggle('is-active', i === idx);
        });
    }

    function update() {
        ticking = false;
        if (!visible) return;
        var rect = root.getBoundingClientRect();
        var range = root.offsetHeight - window.innerHeight;
        if (range <= 0) return;
        var progress = Math.min(1, Math.max(0, -rect.top / range));
        var idx = Math.min(total - 1, Math.floor(progress * total));
        setActive(idx);
    }

    function schedule() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(update);
    }

    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule);
    update();
})();
</script>