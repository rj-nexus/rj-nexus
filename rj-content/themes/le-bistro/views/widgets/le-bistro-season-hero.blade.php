@php
    $uid = 'lbseason_' . substr(md5(uniqid('', true)), 0, 8);

    $eyebrow = trim((string) ($settings['eyebrow'] ?? ''));
    $line1   = trim((string) ($settings['headline_line1'] ?? 'Slow down,'));
    $line2   = trim((string) ($settings['headline_line2'] ?? 'savour the moment'));

    $lTitle  = trim((string) ($settings['left_title'] ?? ''));
    $lText   = trim((string) ($settings['left_text'] ?? ''));
    $lLinkT  = trim((string) ($settings['left_link_text'] ?? ''));
    $lLinkU  = trim((string) ($settings['left_link_url'] ?? '#'));

    $rTitle  = trim((string) ($settings['right_title'] ?? ''));
    $rText   = trim((string) ($settings['right_text'] ?? ''));
    $rLinkT  = trim((string) ($settings['right_link_text'] ?? ''));
    $rLinkU  = trim((string) ($settings['right_link_url'] ?? '#'));

    $decoration = in_array($settings['decoration'] ?? 'cup', ['none','cup','leaf','swirl'], true)
        ? ($settings['decoration'] ?? 'cup') : 'cup';

    $bg     = $settings['bg_color']     ?? '#b05c3a';
    $text   = $settings['text_color']   ?? '#f7f1e8';
    $accent = $settings['accent_color'] ?? '#f0e4c8';
    $full   = !empty($settings['full_height']);
@endphp

<section class="rj-lb-season" id="{{ $uid }}" style="background: {{ $bg }}; color: {{ $text }};">

    {{-- Corner decoration --}}
    @if($decoration !== 'none')
        <div class="rj-lb-season-deco" aria-hidden="true">
            @if($decoration === 'cup')
                <svg viewBox="0 0 120 120" fill="none" stroke="{{ $accent }}" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M30 55h50v25a25 25 0 01-25 25h0a25 25 0 01-25-25V55z"/>
                    <path d="M80 60h8a12 12 0 010 24h-8"/>
                    <path d="M45 40c0-6 6-6 6-12s-6-6-6-12"/>
                    <path d="M60 40c0-6 6-6 6-12s-6-6-6-12"/>
                    <path d="M75 40c0-6 6-6 6-12s-6-6-6-12"/>
                </svg>
            @elseif($decoration === 'leaf')
                <svg viewBox="0 0 120 120" fill="none" stroke="{{ $accent }}" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M60 100C30 80 25 40 60 20c35 20 30 60 0 80z"/>
                    <path d="M60 20v80"/>
                    <path d="M60 40l-18 10M60 40l18 10M60 60l-20 12M60 60l20 12"/>
                </svg>
            @elseif($decoration === 'swirl')
                <svg viewBox="0 0 120 120" fill="none" stroke="{{ $accent }}" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 70c10-30 40-40 60-20s10 50-20 40-30-40 0-40 35 20 25 40"/>
                </svg>
            @endif
        </div>
    @endif

    {{-- Eyebrow --}}
    @if($eyebrow !== '')
        <div class="rj-lb-season-eyebrow">{{ $eyebrow }}</div>
    @endif

    {{-- Big script headline --}}
    <div class="rj-lb-season-headline">
        @if($line1 !== '')<span>{{ $line1 }}</span>@endif
        @if($line2 !== '')<span>{{ $line2 }}</span>@endif
    </div>

    {{-- Two column story --}}
    @if($lTitle || $lText || $rTitle || $rText)
        <div class="rj-lb-season-cols">
            <div class="rj-lb-season-col">
                @if($lTitle !== '')<h4>{{ $lTitle }}</h4>@endif
                @if($lText !== '')<p>{{ $lText }}</p>@endif
                @if($lLinkT !== '')
                    <a href="{{ $lLinkU ?: '#' }}" class="rj-lb-season-link">
                        <span>{{ $lLinkT }}</span>
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                @endif
            </div>

            <div class="rj-lb-season-divider" aria-hidden="true"></div>

            <div class="rj-lb-season-col">
                @if($rTitle !== '')<h4>{{ $rTitle }}</h4>@endif
                @if($rText !== '')<p>{{ $rText }}</p>@endif
                @if($rLinkT !== '')
                    <a href="{{ $rLinkU ?: '#' }}" class="rj-lb-season-link">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 6l-6 6 6 6"/></svg>
                        <span>{{ $rLinkT }}</span>
                    </a>
                @endif
            </div>
        </div>
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap');

        #{{ $uid }}.rj-lb-season {
            position: relative;
            width: 100%;
            min-height: {{ $full ? '100vh' : 'auto' }};
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: clamp(48px, 8vh, 110px) clamp(20px, 5vw, 64px);
            overflow: hidden;
            box-sizing: border-box;
        }

        /* faint inner vignette for depth */
        #{{ $uid }}.rj-lb-season::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(120% 90% at 50% 0%, rgba(255,255,255,.08), transparent 60%);
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-season-deco {
            position: absolute;
            top: clamp(16px, 3vw, 40px);
            right: clamp(16px, 3vw, 40px);
            width: clamp(70px, 9vw, 130px);
            height: clamp(70px, 9vw, 130px);
            opacity: .85;
            z-index: 1;
            animation: rj-lb-float 7s ease-in-out infinite;
        }
        #{{ $uid }} .rj-lb-season-deco svg { width: 100%; height: 100%; }

        #{{ $uid }} .rj-lb-season-eyebrow {
            position: relative;
            z-index: 2;
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: clamp(11px, 1vw, 14px);
            font-weight: 700;
            letter-spacing: .22em;
            text-transform: uppercase;
            opacity: .9;
            margin-bottom: clamp(16px, 3vh, 36px);
        }

        #{{ $uid }} .rj-lb-season-headline {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: clamp(2px, 0.6vh, 10px);
            font-family: 'Great Vibes', 'Playfair Display', cursive;
            font-weight: 400;
            line-height: 1.05;
            font-size: clamp(44px, 9vw, 130px);
            max-width: 14ch;
            margin: 0 auto clamp(28px, 5vh, 64px);
        }

        #{{ $uid }} .rj-lb-season-cols {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: clamp(20px, 4vw, 60px);
            align-items: start;
            justify-items: start;
            text-align: start;
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-season-col {
            display: flex;
            flex-direction: column;
            gap: 12px;
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-season-col h4 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(16px, 1.5vw, 21px);
            font-weight: 700;
            font-style: italic;
            margin: 0;
            color: {{ $text }};
        }

        #{{ $uid }} .rj-lb-season-col p {
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: clamp(13px, 1vw, 15px);
            line-height: 1.7;
            margin: 0;
            opacity: .92;
        }

        #{{ $uid }} .rj-lb-season-divider {
            width: 1px;
            align-self: stretch;
            background: linear-gradient(to bottom, transparent, {{ $accent }}, transparent);
            opacity: .5;
        }

        #{{ $uid }} .rj-lb-season-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 6px;
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: 13px;
            font-weight: 700;
            font-style: italic;
            letter-spacing: .04em;
            color: {{ $accent }};
            text-decoration: none;
            width: fit-content;
            transition: gap .25s ease, opacity .2s ease;
        }
        #{{ $uid }} .rj-lb-season-link:hover { gap: 14px; opacity: .85; }

        @media (max-width: 768px) {
            #{{ $uid }}.rj-lb-season { justify-content: flex-start; }
            #{{ $uid }} .rj-lb-season-headline { max-width: 100%; }
            #{{ $uid }} .rj-lb-season-cols {
                grid-template-columns: 1fr;
                gap: 28px;
                justify-items: stretch;
            }
            #{{ $uid }} .rj-lb-season-divider {
                width: 100%;
                height: 1px;
                background: linear-gradient(to right, transparent, {{ $accent }}, transparent);
            }
        }

        @keyframes rj-lb-float {
            0%, 100% { transform: translateY(0) rotate(0); }
            50%      { transform: translateY(-10px) rotate(3deg); }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-season-deco { animation: none; }
        }
    </style>
</section>