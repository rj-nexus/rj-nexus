@php
    $uid = 'lbstory_' . substr(md5(uniqid('', true)), 0, 8);

    $sketch    = trim((string) ($settings['background_sketch'] ?? ''));
    $logo      = trim((string) ($settings['logo_image'] ?? ''));
    $logoSize  = max(10, min(60, (float) ($settings['logo_size'] ?? 28)));

    $bgTop     = $settings['bg_color_top']    ?? '#faf6f0';
    $bgBottom  = $settings['bg_color_bottom'] ?? '#b05c3a';
    $textColor = $settings['text_color']      ?? '#faf6f0';
    $sketchClr = $settings['sketch_color']    ?? '#e8d5c4';

    $leftH  = trim((string) ($settings['left_heading'] ?? ''));
    $rightT = trim((string) ($settings['right_text'] ?? ''));
    $linkT  = trim((string) ($settings['link_text'] ?? ''));
    $linkU  = trim((string) ($settings['link_url'] ?? '#')) ?: '#';
@endphp

<section class="rj-lb-storycard" id="{{ $uid }}">

    {{-- ÜST HİSSƏ: Şəhər çertyoj + mərkəzdə logo --}}
    <div class="rj-lb-storycard-top" style="background-color: {{ $bgTop }};">

        {{-- Arxa plandakı çertyoj --}}
        @if($sketch !== '')
            <img src="{{ $sketch }}" alt="" class="rj-lb-storycard-sketch" aria-hidden="true">
        @else
            {{-- Şəkil yoxdursa, sadə SVG çertyoj fallback --}}
            <svg class="rj-lb-storycard-sketch-svg" viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <path d="M100 500 L100 200 Q100 100 200 100 L300 100 Q400 100 400 200 L400 500" fill="none" stroke="{{ $sketchClr }}" stroke-width="2"/>
                <path d="M300 500 L300 250 Q300 180 380 180 L460 180 Q540 180 540 250 L540 500" fill="none" stroke="{{ $sketchClr }}" stroke-width="2"/>
                <path d="M500 500 L500 150 Q500 60 600 60 Q700 60 700 150 L700 500" fill="none" stroke="{{ $sketchClr }}" stroke-width="2"/>
                <path d="M700 500 L700 220 Q700 140 800 140 L900 140 Q1000 140 1000 220 L1000 500" fill="none" stroke="{{ $sketchClr }}" stroke-width="2"/>
                <path d="M900 500 L900 180 Q900 100 1000 100 L1100 100 Q1180 100 1180 180 L1180 500" fill="none" stroke="{{ $sketchClr }}" stroke-width="2"/>
                <path d="M60 500 L1140 500" fill="none" stroke="{{ $sketchClr }}" stroke-width="2"/>
                <circle cx="600" cy="300" r="120" fill="none" stroke="{{ $sketchClr }}" stroke-width="1.5" stroke-dasharray="4 6"/>
            </svg>
        @endif

        {{-- Mərkəzdə logo --}}
        @if($logo !== '')
            <div class="rj-lb-storycard-logo" style="width: {{ $logoSize }}vw; max-width: 420px;">
                <img src="{{ $logo }}" alt="Logo">
            </div>
        @endif
    </div>

    {{-- ALT HİSSƏ: Terracotta kart --}}
    <div class="rj-lb-storycard-bottom" style="background-color: {{ $bgBottom }}; color: {{ $textColor }};">
        <div class="rj-lb-storycard-body">
            @if($leftH !== '')
                <div class="rj-lb-storycard-left">
                    <h3>{{ $leftH }}</h3>
                </div>
            @endif

            @if($rightT !== '' || $linkT !== '')
                <div class="rj-lb-storycard-right">
                    @if($rightT !== '')
                        <p>{{ $rightT }}</p>
                    @endif
                    @if($linkT !== '')
                        <a href="{{ $linkU }}" class="rj-lb-storycard-link">
                            <span>{{ $linkT }}</span>
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@400;500;600&display=swap');

        #{{ $uid }}.rj-lb-storycard {
            width: 100%;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(45, 36, 24, 0.08);
            border-radius: 4px;
        }

        #{{ $uid }} .rj-lb-storycard-top {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            min-height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-storycard-sketch,
        #{{ $uid }} .rj-lb-storycard-sketch-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.9;
        }

        #{{ $uid }} .rj-lb-storycard-logo {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(250, 246, 240, 0.6);
            border-radius: 8px;
            backdrop-filter: blur(4px);
            transition: transform 0.4s ease;
        }

        #{{ $uid }} .rj-lb-storycard-logo:hover {
            transform: scale(1.03);
        }

        #{{ $uid }} .rj-lb-storycard-logo img {
            width: 100%;
            height: auto;
            display: block;
        }

        #{{ $uid }} .rj-lb-storycard-bottom {
            padding: clamp(32px, 5vw, 64px) clamp(20px, 5vw, 80px);
        }

        #{{ $uid }} .rj-lb-storycard-body {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: clamp(24px, 5vw, 80px);
            align-items: start;
        }

        #{{ $uid }} .rj-lb-storycard-left h3 {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 700;
            font-size: clamp(18px, 2vw, 26px);
            line-height: 1.4;
            margin: 0;
        }

        #{{ $uid }} .rj-lb-storycard-right {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        #{{ $uid }} .rj-lb-storycard-right p {
            font-family: 'Inter', sans-serif;
            font-size: clamp(13px, 1vw, 15px);
            line-height: 1.7;
            margin: 0;
            opacity: 0.92;
        }

        #{{ $uid }} .rj-lb-storycard-link {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 600;
            font-style: italic;
            letter-spacing: 0.04em;
            color: {{ $textColor }};
            text-decoration: none;
            width: fit-content;
            margin-left: auto;
            transition: gap 0.25s ease, opacity 0.2s ease;
        }

        #{{ $uid }} .rj-lb-storycard-link:hover {
            gap: 14px;
            opacity: 0.85;
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-storycard-body {
                grid-template-columns: 1fr;
                gap: 24px;
            }
            #{{ $uid }} .rj-lb-storycard-link {
                justify-content: flex-start;
                margin-left: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-storycard-logo { transition: none; }
            #{{ $uid }} .rj-lb-storycard-link { transition: none; }
        }
    </style>
</section>