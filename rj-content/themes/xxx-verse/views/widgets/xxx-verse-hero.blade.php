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
    <div class="rj-xv-hero-glow" aria-hidden="true"></div>

    <div class="rj-xv-hero-inner">
        <div class="rj-xv-hero-left">
            @if($badgeText !== '')
                <div class="rj-xv-hero-badge">
                    <span class="rj-xv-badge-dot"></span>
                    <span>{{ $badgeText }}</span>
                </div>
            @endif

            <div class="rj-xv-hero-quote" aria-hidden="true">“</div>

            <h1 class="rj-xv-hero-title" aria-label="{{ str_replace("\n", ' ', $heading) }}">
                @foreach($lines as $lineIdx => $line)
                    <span class="rj-xv-title-line {{ $lineIdx % 2 === 1 ? 'is-outline' : '' }}">
                        @foreach(preg_split('/\s+/u', $line) as $wIdx => $word)
                            <span class="rj-xv-title-word">
                                @foreach(mb_str_split($word) as $char)
                                    <span class="rj-xv-title-char" style="animation-delay:{{ 0.15 + ($charIndex++) * 0.03 }}s">{{ $char }}</span>
                                @endforeach
                            </span>
                        @endforeach
                    </span>
                @endforeach
            </h1>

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
                <div class="rj-xv-hero-ring" aria-hidden="true"></div>
                <img src="{{ $imageUrl }}" alt="{{ str_replace("\n", ' ', $heading) }}" class="rj-xv-hero-img" loading="eager">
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
                    <path d="M0,86 C180,34 360,128 540,78 C720,28 900,122 1080,74 C1260,26 1380,96 1440,72 L1440,160 L0,160 Z" fill="url(#{{ $uid }}_g1)" opacity="0.22"/>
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
                    <path d="M0,86 C180,34 360,128 540,78 C720,28 900,122 1080,74 C1260,26 1380,96 1440,72 L1440,160 L0,160 Z" fill="url(#{{ $uid }}_g2)" opacity="0.22"/>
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
                    <path d="M0,96 C200,136 400,36 600,84 C800,132 1000,32 1200,80 C1320,106 1400,62 1440,74" fill="none" stroke="url(#{{ $uid }}_g3)" stroke-width="3" opacity="0.85"/>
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
                    <path d="M0,96 C200,136 400,36 600,84 C800,132 1000,32 1200,80 C1320,106 1400,62 1440,74" fill="none" stroke="url(#{{ $uid }}_g4)" stroke-width="3" opacity="0.85"/>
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
        background: #0a0a0a;
        color: #ffffff;
        display: flex;
        align-items: center;
        overflow: hidden;
        padding: 132px 0 110px;
        font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif;
    }

    #{{ $uid }} .rj-xv-hero-bg {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: repeating-linear-gradient(
            90deg,
            rgba(255, 255, 255, 0) 0px,
            rgba(255, 255, 255, 0) 60px,
            rgba(255, 255, 255, 0.028) 60px,
            rgba(255, 255, 255, 0.028) 140px
        );
        z-index: 0;
    }

    #{{ $uid }} .rj-xv-hero-glow {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background:
            radial-gradient(600px circle at 78% 42%, rgba(255, 46, 99, 0.16), transparent 65%),
            radial-gradient(520px circle at 20% 25%, rgba(0, 240, 255, 0.1), transparent 65%);
        z-index: 0;
    }

    #{{ $uid }} .rj-xv-hero-inner {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: var(--rj-container, 1280px);
        margin: 0 auto;
        padding: 0 32px;
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        align-items: center;
        gap: 40px;
    }

    #{{ $uid }} .rj-xv-hero-left {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    #{{ $uid }} .rj-xv-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.14);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 26px;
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

    #{{ $uid }} .rj-xv-hero-quote {
        font-family: 'Playfair Display', 'Times New Roman', Georgia, serif;
        font-size: clamp(4.4rem, 9vw, 8rem);
        line-height: 0.7;
        color: rgba(255, 46, 99, 0.35);
        margin-bottom: 8px;
        opacity: 0;
        animation: xvHeroFadeUp 0.8s ease 0.2s forwards;
    }

    #{{ $uid }} .rj-xv-hero-title {
        margin: 0 0 26px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        font-family: 'Playfair Display', 'Times New Roman', Georgia, serif;
        font-size: clamp(1.7rem, 3.2vw, 2.9rem);
        font-style: italic;
        font-weight: 700;
        line-height: 1.18;
        letter-spacing: 0.01em;
        color: #ffffff;
    }

    #{{ $uid }} .rj-xv-title-line {
        display: flex;
        flex-wrap: wrap;
        gap: 0 0.28em;
    }

    #{{ $uid }} .rj-xv-title-line.is-outline {
        color: transparent;
        -webkit-text-stroke: 1px rgba(255, 255, 255, 0.78);
    }

    #{{ $uid }} .rj-xv-title-word {
        display: inline-flex;
        white-space: nowrap;
    }

    #{{ $uid }} .rj-xv-title-char {
        display: inline-block;
        opacity: 0;
        transform: translateY(40px) rotate(6deg);
        animation: xvCharRise 0.8s cubic-bezier(0.2, 1.1, 0.3, 1) forwards;
    }

    #{{ $uid }} .rj-xv-hero-sub {
        margin: 0 0 36px;
        max-width: 480px;
        font-size: 15px;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.62);
        opacity: 0;
        animation: xvHeroFadeUp 0.9s ease 0.9s forwards;
    }

    #{{ $uid }} .rj-xv-hero-actions {
        opacity: 0;
        animation: xvHeroFadeUp 0.9s ease 1.05s forwards;
    }

    #{{ $uid }} .rj-xv-hero-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 26px;
        border-radius: 999px;
        background: #ffffff;
        color: #0a0a0a;
        font-size: 14px;
        font-weight: 900;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        text-decoration: none;
        transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
    }

    #{{ $uid }} .rj-xv-hero-cta svg {
        width: 15px;
        height: 15px;
        transition: transform 0.25s ease;
    }

    #{{ $uid }} .rj-xv-hero-cta:hover {
        background: #ff2e63;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 12px 32px -10px rgba(255, 46, 99, 0.65);
    }

    #{{ $uid }} .rj-xv-hero-cta:hover svg {
        transform: translate(3px, -3px);
    }

    #{{ $uid }} .rj-xv-hero-right {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 420px;
    }

    #{{ $uid }} .rj-xv-hero-art {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 520px;
    }

    #{{ $uid }} .rj-xv-hero-ring {
        position: absolute;
        width: min(420px, 88%);
        aspect-ratio: 1 / 1;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: inset 0 0 60px rgba(255, 46, 99, 0.12);
        animation: xvSpinSlow 28s linear infinite;
    }

    #{{ $uid }} .rj-xv-hero-ring::before {
        content: '';
        position: absolute;
        inset: -12px;
        border-radius: 50%;
        border: 1px dashed rgba(255, 255, 255, 0.1);
    }

    #{{ $uid }} .rj-xv-hero-img {
        position: relative;
        z-index: 2;
        display: block;
        width: auto;
        max-width: 100%;
        max-height: 560px;
        object-fit: contain;
        filter: drop-shadow(0 30px 60px rgba(0, 0, 0, 0.7)) drop-shadow(0 0 30px rgba(255, 46, 99, 0.15));
        animation: xvHeroFloat 6s ease-in-out infinite;
        will-change: transform;
    }

    #{{ $uid }} .rj-xv-hero-wave {
        position: absolute;
        left: 0;
        right: 0;
        bottom: -2px;
        height: 160px;
        overflow: hidden;
        pointer-events: none;
        z-index: 3;
    }

    #{{ $uid }} .rj-xv-wave-glow {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 110px;
        background: linear-gradient(90deg, rgba(255, 46, 99, 0.18), rgba(255, 214, 10, 0.14), rgba(0, 240, 255, 0.18), rgba(124, 58, 237, 0.18));
        filter: blur(28px);
        opacity: 0.75;
    }

    #{{ $uid }} .rj-xv-wave-track {
        position: absolute;
        left: 0;
        bottom: 0;
        display: flex;
        width: 200%;
        height: 160px;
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

    @keyframes xvHeroFloat {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-16px);
        }
    }

    @keyframes xvSpinSlow {
        to {
            transform: rotate(360deg);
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
        #{{ $uid }}.rj-xv-hero {
            padding: 110px 0 96px;
            min-height: auto;
        }
        #{{ $uid }} .rj-xv-hero-inner {
            grid-template-columns: 1fr;
            gap: 48px;
            padding: 0 20px;
        }
        #{{ $uid }} .rj-xv-hero-right {
            min-height: 320px;
            order: -1;
        }
        #{{ $uid }} .rj-xv-hero-img {
            max-height: 360px;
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
        #{{ $uid }} .rj-xv-hero-ring,
        #{{ $uid }} .rj-xv-hero-img,
        #{{ $uid }} .rj-xv-wave-track-a,
        #{{ $uid }} .rj-xv-wave-track-b {
            animation: none !important;
        }
        #{{ $uid }} .rj-xv-hero-badge,
        #{{ $uid }} .rj-xv-hero-quote,
        #{{ $uid }} .rj-xv-hero-sub,
        #{{ $uid }} .rj-xv-hero-actions,
        #{{ $uid }} .rj-xv-title-char {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }
    }
</style>