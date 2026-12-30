@php
    $uid = 'xvhero_' . substr(md5(uniqid('', true)), 0, 6);

    $badgeText  = trim((string)($settings['badge_text'] ?? '')) ?: 'SÖZLƏR · ŞEİR · MUSİQİ';
    $heading    = trim((string)($settings['heading'] ?? '')) ?: "Dəmlər sevməz şərab\nŞair sərvət-fünun\nAşiqlik istedad\nƏzəl Məcnudan füzun";
    $subtitle   = trim((string)($settings['subtitle'] ?? '')) ?: 'Sözün ritmi, ruhun səsi — lirik sətirlərlə musiqinin kəsişdiyi yer.';
    $ctaText    = trim((string)($settings['cta_text'] ?? '')) ?: 'OXU VƏ DİNLƏ';
    $ctaUrl     = trim((string)($settings['cta_url'] ?? '')) ?: '/verse';
    $image      = trim((string)($settings['image'] ?? ''));
    $imageFallback = trim((string)($settings['image_fallback'] ?? '')) ?: 'https://res.cloudinary.com/fzp3fiqr/image/upload/v1798601713/Ads%C4%B1z_Tasar%C4%B1m_1.png';
    $imageUrl   = $image !== '' ? $image : $imageFallback;
    $showWave   = $settings['show_wave'] ?? true;

    $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $heading))));
    if (empty($lines)) {
        $lines = ['Dəmlər sevməz şərab', 'Şair sərvət-fünun', 'Aşiqlik istedad', 'Əzəl Məcnudan füzun'];
    }
    $charIndex = 0;
@endphp

<section class="rj-xv-hero" id="{{ $uid }}">
    <div class="rj-xv-hero-bg" aria-hidden="true"></div>
    <div class="rj-xv-hero-glow-a" aria-hidden="true"></div>
    <div class="rj-xv-hero-glow-b" aria-hidden="true"></div>
    <div class="rj-xv-hero-vignette" aria-hidden="true"></div>
    <div class="rj-xv-hero-watermark" aria-hidden="true">VERSE</div>

    <div class="rj-xv-hero-inner">
        <div class="rj-xv-hero-left">
            @if($badgeText !== '')
                <div class="rj-xv-hero-badge">
                    <span class="rj-xv-badge-dot"></span>
                    <span>{{ $badgeText }}</span>
                </div>
            @endif

            <div class="rj-xv-poem" aria-label="{{ str_replace("\n", ' ', $heading) }}">
                @foreach($lines as $lineIdx => $line)
                    <div class="rj-xv-poem-line {{ $lineIdx % 2 === 1 ? 'is-outline' : '' }}" style="--d:{{ $lineIdx * 0.12 }}s">
                        <span class="rj-xv-poem-num">{{ str_pad($lineIdx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="rj-xv-poem-text">
                            @foreach(preg_split('/\s+/u', $line) as $wIdx => $word)
                                <span class="rj-xv-poem-word">
                                    @foreach(mb_str_split($word) as $char)
                                        <span class="rj-xv-poem-char" style="animation-delay:{{ 0.15 + ($charIndex++) * 0.028 }}s">{{ $char }}</span>
                                    @endforeach
                                </span>
                            @endforeach
                        </span>
                    </div>
                @endforeach
            </div>

            @if($subtitle !== '')
                <p class="rj-xv-hero-sub">{{ $subtitle }}</p>
            @endif

            @if($ctaText !== '')
                <div class="rj-xv-hero-actions">
                    <a href="{{ $ctaUrl }}" class="rj-xv-hero-cta">
                        <span>{{ $ctaText }}</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                    </a>
                </div>
            @endif
        </div>

        <div class="rj-xv-hero-right">
            <div class="rj-xv-hero-art">
                <div class="rj-xv-art-glow" aria-hidden="true"></div>
                <div class="rj-xv-art-horizon" aria-hidden="true"></div>
                <img src="{{ $imageUrl }}" alt="{{ str_replace("\n", ' ', $heading) }}" class="rj-xv-hero-img" loading="eager">
                <div class="rj-xv-art-fade" aria-hidden="true"></div>
            </div>
        </div>
    </div>

    @if($showWave)
        <div class="rj-xv-hero-wave" aria-hidden="true">
            <div class="rj-xv-wave-glow"></div>
            <div class="rj-xv-wave-track rj-xv-wave-track-a">
                <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="{{ $uid }}_g1" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#ff2e63"/>
                            <stop offset="22%" stop-color="#ff9f1c"/>
                            <stop offset="45%" stop-color="#ffd60a"/>
                            <stop offset="68%" stop-color="#00f0ff"/>
                            <stop offset="88%" stop-color="#7c3aed"/>
                            <stop offset="100%" stop-color="#ff2e63"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,86 C180,34 360,128 540,78 C720,28 900,122 1080,74 C1260,26 1380,96 1440,72 L1440,160 L0,160 Z" fill="url(#{{ $uid }}_g1)" opacity="0.16"/>
                </svg>
                <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="{{ $uid }}_g2" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#ff2e63"/>
                            <stop offset="22%" stop-color="#ff9f1c"/>
                            <stop offset="45%" stop-color="#ffd60a"/>
                            <stop offset="68%" stop-color="#00f0ff"/>
                            <stop offset="88%" stop-color="#7c3aed"/>
                            <stop offset="100%" stop-color="#ff2e63"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,86 C180,34 360,128 540,78 C720,28 900,122 1080,74 C1260,26 1380,96 1440,72 L1440,160 L0,160 Z" fill="url(#{{ $uid }}_g2)" opacity="0.16"/>
                </svg>
            </div>

            <div class="rj-xv-wave-track rj-xv-wave-track-b">
                <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="{{ $uid }}_g3" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#00f0ff"/>
                            <stop offset="30%" stop-color="#7c3aed"/>
                            <stop offset="55%" stop-color="#ff2e63"/>
                            <stop offset="80%" stop-color="#ffd60a"/>
                            <stop offset="100%" stop-color="#00f0ff"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,96 C200,136 400,36 600,84 C800,132 1000,32 1200,80 C1320,106 1400,62 1440,74" fill="none" stroke="url(#{{ $uid }}_g3)" stroke-width="2.5" opacity="0.55"/>
                </svg>
                <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="{{ $uid }}_g4" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#00f0ff"/>
                            <stop offset="30%" stop-color="#7c3aed"/>
                            <stop offset="55%" stop-color="#ff2e63"/>
                            <stop offset="80%" stop-color="#ffd60a"/>
                            <stop offset="100%" stop-color="#00f0ff"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,96 C200,136 400,36 600,84 C800,132 1000,32 1200,80 C1320,106 1400,62 1440,74" fill="none" stroke="url(#{{ $uid }}_g4)" stroke-width="2.5" opacity="0.55"/>
                </svg>
            </div>
        </div>
    @endif
</section>

<style>
    #{{ $uid }}.rj-xv-hero {
        position: relative;
        min-height: 100vh;
        min-height: 100svh;
        background: #070707;
        color: #ffffff;
        overflow: hidden;
        display: flex;
        font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif;
    }

    #{{ $uid }} .rj-xv-hero-bg {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: repeating-linear-gradient(
            90deg,
            rgba(255, 255, 255, 0) 0px,
            rgba(255, 255, 255, 0) 62px,
            rgba(255, 255, 255, 0.022) 62px,
            rgba(255, 255, 255, 0.022) 140px
        );
        z-index: 0;
    }

    #{{ $uid }} .rj-xv-hero-glow-a {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(720px circle at 82% 46%, rgba(255, 46, 99, 0.18), transparent 65%);
        z-index: 0;
    }

    #{{ $uid }} .rj-xv-hero-glow-b {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background:
            radial-gradient(560px circle at 10% 24%, rgba(0, 240, 255, 0.08), transparent 65%),
            radial-gradient(900px circle at 50% 118%, rgba(124, 58, 237, 0.14), transparent 70%);
        z-index: 0;
    }

    #{{ $uid }} .rj-xv-hero-vignette {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: radial-gradient(120% 100% at 50% 42%, transparent 55%, rgba(0, 0, 0, 0.7) 100%);
        z-index: 1;
    }

    #{{ $uid }} .rj-xv-hero-watermark {
        position: absolute;
        right: -1.5%;
        bottom: 3%;
        z-index: 1;
        pointer-events: none;
        user-select: none;
        font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif;
        font-size: clamp(7rem, 19vw, 17rem);
        font-weight: 900;
        line-height: 0.8;
        letter-spacing: -0.05em;
        color: transparent;
        -webkit-text-stroke: 1px rgba(255, 255, 255, 0.07);
        white-space: nowrap;
    }

    #{{ $uid }} .rj-xv-hero-inner {
        position: relative;
        z-index: 2;
        width: 100%;
        display: grid;
        grid-template-columns: minmax(0, 1.02fr) minmax(0, 1fr);
        align-items: center;
        gap: 24px;
        min-height: 100svh;
        padding: 120px 0 96px max(28px, calc((100vw - 1280px) / 2 + 32px));
    }

    #{{ $uid }} .rj-xv-hero-left {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding-right: 24px;
    }

    #{{ $uid }} .rj-xv-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.12);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.82);
        margin-bottom: 28px;
        opacity: 0;
        animation: xvHeroFadeUp 0.8s ease 0.1s forwards;
    }

    #{{ $uid }} .rj-xv-badge-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ff2e63;
        box-shadow: 0 0 12px #ff2e63;
        animation: xvPulseDot 2s ease-in-out infinite;
    }

    #{{ $uid }} .rj-xv-poem {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin: 0 0 30px;
        padding-left: 20px;
        border-left: 1px solid rgba(255, 255, 255, 0.12);
    }

    #{{ $uid }} .rj-xv-poem-line {
        display: flex;
        align-items: baseline;
        gap: 16px;
        opacity: 0;
        animation: xvHeroFadeUp 0.7s ease calc(var(--d) + 0.15s) forwards;
    }

    #{{ $uid }} .rj-xv-poem-num {
        flex-shrink: 0;
        font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        letter-spacing: 0.12em;
        color: rgba(255, 255, 255, 0.32);
    }

    #{{ $uid }} .rj-xv-poem-text {
        font-family: 'Playfair Display', 'Times New Roman', Georgia, serif;
        font-style: italic;
        font-weight: 600;
        font-size: clamp(1.4rem, 2.5vw, 2.35rem);
        line-height: 1.22;
        letter-spacing: 0.005em;
        color: #ffffff;
    }

    #{{ $uid }} .rj-xv-poem-line.is-outline .rj-xv-poem-text {
        color: transparent;
        -webkit-text-stroke: 1px rgba(255, 255, 255, 0.72);
    }

    #{{ $uid }} .rj-xv-poem-word {
        display: inline-flex;
        white-space: nowrap;
    }

    #{{ $uid }} .rj-xv-poem-char {
        display: inline-block;
        opacity: 0;
        transform: translateY(30px) rotate(5deg);
        animation: xvCharRise 0.75s cubic-bezier(0.2, 1.1, 0.3, 1) forwards;
    }

    #{{ $uid }} .rj-xv-hero-sub {
        margin: 0 0 34px;
        max-width: 440px;
        font-size: 15px;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.6);
        opacity: 0;
        animation: xvHeroFadeUp 0.9s ease 0.95s forwards;
    }

    #{{ $uid }} .rj-xv-hero-actions {
        opacity: 0;
        animation: xvHeroFadeUp 0.9s ease 1.1s forwards;
    }

    #{{ $uid }} .rj-xv-hero-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 26px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        background: rgba(255, 255, 255, 0.04);
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        text-decoration: none;
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
    }

    #{{ $uid }} .rj-xv-hero-cta svg {
        width: 14px;
        height: 14px;
        transition: transform 0.25s ease;
    }

    #{{ $uid }} .rj-xv-hero-cta:hover {
        background: #ffffff;
        color: #070707;
        border-color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 16px 44px -16px rgba(255, 255, 255, 0.4);
    }

    #{{ $uid }} .rj-xv-hero-cta:hover svg {
        transform: translate(3px, -3px);
    }

    #{{ $uid }} .rj-xv-hero-right {
        position: relative;
        align-self: stretch;
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
        min-height: 100%;
    }

    #{{ $uid }} .rj-xv-hero-art {
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
        width: 100%;
        height: 100%;
        opacity: 0;
        animation: xvArtIn 1.1s cubic-bezier(0.2, 0.9, 0.3, 1) 0.2s forwards;
    }

    #{{ $uid }} .rj-xv-art-glow {
        position: absolute;
        right: -12%;
        bottom: 8%;
        width: 78%;
        height: 72%;
        background: radial-gradient(circle at 60% 50%, rgba(255, 46, 99, 0.3), rgba(124, 58, 237, 0.14) 45%, transparent 72%);
        filter: blur(70px);
        pointer-events: none;
        z-index: 0;
    }

    #{{ $uid }} .rj-xv-art-horizon {
        position: absolute;
        left: 4%;
        right: 0;
        bottom: 13%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255, 46, 99, 0.55), rgba(0, 240, 255, 0.55), transparent);
        opacity: 0.5;
        pointer-events: none;
        z-index: 1;
    }

    #{{ $uid }} .rj-xv-hero-img {
        position: relative;
        z-index: 2;
        display: block;
        height: min(86vh, 820px);
        width: auto;
        max-width: none;
        object-fit: contain;
        object-position: bottom right;
        margin-right: -5%;
        filter: drop-shadow(0 40px 70px rgba(0, 0, 0, 0.75)) drop-shadow(0 0 34px rgba(255, 46, 99, 0.16));
        -webkit-mask-image: linear-gradient(to bottom, #000 56%, rgba(0, 0, 0, 0.55) 78%, transparent 97%);
        mask-image: linear-gradient(to bottom, #000 56%, rgba(0, 0, 0, 0.55) 78%, transparent 97%);
        animation: xvFloat 7s ease-in-out 1.4s infinite;
        will-change: transform;
    }

    #{{ $uid }} .rj-xv-art-fade {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 36%;
        background: linear-gradient(to top, #070707 6%, rgba(7, 7, 7, 0.8) 42%, transparent 100%);
        pointer-events: none;
        z-index: 3;
    }

    #{{ $uid }} .rj-xv-hero-wave {
        position: absolute;
        left: 0;
        right: 0;
        bottom: -2px;
        height: 150px;
        overflow: hidden;
        pointer-events: none;
        z-index: 4;
    }

    #{{ $uid }} .rj-xv-wave-glow {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 100px;
        background: linear-gradient(90deg, rgba(255, 46, 99, 0.14), rgba(255, 214, 10, 0.1), rgba(0, 240, 255, 0.14), rgba(124, 58, 237, 0.14));
        filter: blur(30px);
        opacity: 0.7;
    }

    #{{ $uid }} .rj-xv-wave-track {
        position: absolute;
        left: 0;
        bottom: 0;
        display: flex;
        width: 200%;
        height: 150px;
        will-change: transform;
    }

    #{{ $uid }} .rj-xv-wave-track svg {
        width: 50%;
        height: 100%;
        flex-shrink: 0;
        display: block;
    }

    #{{ $uid }} .rj-xv-wave-track-a {
        animation: xvWaveLeft 14s linear infinite;
    }

    #{{ $uid }} .rj-xv-wave-track-b {
        animation: xvWaveRight 18s linear infinite;
    }

    @keyframes xvCharRise {
        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes xvHeroFadeUp {
        from {
            opacity: 0;
            transform: translateY(24px);
        }
        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes xvArtIn {
        from {
            opacity: 0;
            transform: translateX(60px);
        }
        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes xvFloat {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-14px);
        }
    }

    @keyframes xvPulseDot {
        0%, 100% {
            opacity: 1;
            transform: scale(1);
        }
        50% {
            opacity: 0.45;
            transform: scale(0.75);
        }
    }

    @keyframes xvWaveLeft {
        from {
            transform: translateX(0);
        }
        to {
            transform: translateX(-50%);
        }
    }

    @keyframes xvWaveRight {
        from {
            transform: translateX(-50%);
        }
        to {
            transform: translateX(0);
        }
    }

    @media (max-width: 968px) {
        #{{ $uid }} .rj-xv-hero-inner {
            grid-template-columns: 1fr;
            gap: 40px;
            padding: 108px 20px 110px;
            min-height: auto;
        }
        #{{ $uid }} .rj-xv-hero-left {
            padding-right: 0;
        }
        #{{ $uid }} .rj-xv-hero-right {
            min-height: 46vh;
        }
        #{{ $uid }} .rj-xv-hero-img {
            height: min(52vh, 440px);
            margin-right: -9%;
        }
        #{{ $uid }} .rj-xv-hero-watermark {
            bottom: 1%;
            font-size: clamp(5rem, 24vw, 10rem);
        }
        #{{ $uid }} .rj-xv-hero-wave {
            height: 110px;
        }
        #{{ $uid }} .rj-xv-wave-track {
            height: 110px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} .rj-xv-badge-dot,
        #{{ $uid }} .rj-xv-hero-img,
        #{{ $uid }} .rj-xv-wave-track-a,
        #{{ $uid }} .rj-xv-wave-track-b {
            animation: none !important;
        }
        #{{ $uid }} .rj-xv-hero-badge,
        #{{ $uid }} .rj-xv-hero-sub,
        #{{ $uid }} .rj-xv-hero-actions,
        #{{ $uid }} .rj-xv-hero-art,
        #{{ $uid }} .rj-xv-poem-line,
        #{{ $uid }} .rj-xv-poem-char {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }
    }
</style>