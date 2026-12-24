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

<section class="rj-lb-pt" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
    <div class="rj-lb-pt-container">
        @if($sectionTitle !== '')
            <h2 class="rj-lb-pt-header">{{ $sectionTitle }}</h2>
        @endif

        @if(!empty($cards))
            <div class="rj-lb-pt-stack">
                @foreach($cards as $idx => $card)
                    <article class="rj-lb-pt-card" style="--i: {{ $idx }};">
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
                                <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}" loading="lazy" decoding="async">
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&display=swap');

        #{{ $uid }}.rj-lb-pt {
            position: relative;
            width: 100%;
            box-sizing: border-box;
            padding: clamp(48px, 7vw, 110px) clamp(20px, 5vw, 64px);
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
            margin: 0 0 clamp(32px, 4vw, 56px);
            font-family: 'Instrument Serif', Georgia, serif;
            font-weight: 400;
            font-size: clamp(28px, 3vw, 44px);
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-pt-stack {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: clamp(24px, 4vw, 64px);
            padding-bottom: clamp(48px, 8vw, 120px);
        }

        #{{ $uid }} .rj-lb-pt-card {
            position: sticky;
            top: calc(80px + var(--i) * 24px);
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: clamp(16px, 2.5vw, 40px);
            align-items: stretch;
            border-radius: 20px;
            padding: 0;
            background: transparent;
            transform-origin: top center;
            will-change: transform, opacity;
        }

        #{{ $uid }} .rj-lb-pt-left {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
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
            font-family: 'Inter', sans-serif;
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
                position: relative;
                top: auto;
                grid-template-columns: 1fr;
                gap: 0;
            }

            #{{ $uid }} .rj-lb-pt-left {
                padding: clamp(16px, 4vw, 28px);
                gap: 16px;
            }

            #{{ $uid }} .rj-lb-pt-body {
                max-width: none;
            }

            #{{ $uid }} .rj-lb-pt-title {
                font-size: clamp(28px, 7vw, 44px);
            }

            #{{ $uid }} .rj-lb-pt-right {
                margin: 0 clamp(12px, 3vw, 20px) clamp(12px, 3vw, 20px);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-pt-card {
                position: relative;
                top: auto;
            }
        }
    </style>
</section>