@php
    $uid = 'lbh3_' . substr(md5(uniqid('', true)), 0, 8);

    $title = trim((string) ($settings['title'] ?? 'Corporate'));
    $topLabel = trim((string) ($settings['top_label'] ?? 'PRIVATE'));
    $bottomLabel = trim((string) ($settings['bottom_label'] ?? 'IN PARIS & ROME'));
    $bgColor = $settings['bg_color'] ?? '#f5efe3';
    $textColor = $settings['text_color'] ?? '#1a1a1a';
    $accentColor = $settings['accent_color'] ?? '#c9a961';
    $animate = filter_var($settings['enable_animation'] ?? true, FILTER_VALIDATE_BOOLEAN);

    $icons = [];
    for ($i = 1; $i <= 8; $i++) {
        $url = $settings["icon_{$i}_url"] ?? '';
        if ($url) {
            $icons[] = $url;
        }
    }
@endphp

<section class="rj-lb-h3" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
    <div class="rj-lb-h3-inner">
        @if($topLabel !== '')
            <div class="rj-lb-h3-top">{{ $topLabel }}</div>
        @endif

        <h1 class="rj-lb-h3-title">{{ $title }}</h1>

        @if($bottomLabel !== '')
            <div class="rj-lb-h3-bottom">{{ $bottomLabel }}</div>
        @endif

        @if(!empty($icons))
            <div class="rj-lb-h3-icons {{ $animate ? 'is-animated' : '' }}">
                @foreach($icons as $idx => $url)
                    <img src="{{ $url }}" alt="" class="rj-lb-h3-icon rj-lb-h3-icon-{{ $idx + 1 }}" loading="lazy">
                @endforeach
            </div>
        @endif
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@400;500;600&display=swap');

        #{{ $uid }}.rj-lb-h3 {
            position: relative;
            width: 100%;
            overflow: hidden;
            padding: clamp(48px, 7vw, 100px) clamp(20px, 5vw, 64px);
            box-sizing: border-box;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
            background: {{ $bgColor }};
            color: {{ $textColor }};
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-h3-inner {
            position: relative;
            z-index: 1;
            max-width: 1400px;
            margin: 0 auto;
            text-align: center;
        }

        #{{ $uid }} .rj-lb-h3-top {
            position: absolute;
            top: 0;
            left: 8%;
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: clamp(18px, 2.5vw, 32px);
            letter-spacing: 0.05em;
            line-height: 1;
            z-index: 2;
        }

        #{{ $uid }} .rj-lb-h3-title {
            position: relative;
            z-index: 1;
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: clamp(72px, 18vw, 260px);
            line-height: 0.88;
            letter-spacing: -0.02em;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-h3-bottom {
            position: absolute;
            bottom: 0;
            right: 8%;
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: clamp(18px, 2.5vw, 32px);
            letter-spacing: 0.05em;
            line-height: 1;
            z-index: 2;
        }

        #{{ $uid }} .rj-lb-h3-icons {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-h3-icon {
            position: absolute;
            object-fit: contain;
            user-select: none;
            filter: drop-shadow(0 8px 16px rgba(0, 0, 0, 0.12));
        }

        #{{ $uid }} .rj-lb-h3-icon-1 { width: clamp(80px, 12vw, 180px); top: 12%; left: 4%; transform: rotate(-12deg); }
        #{{ $uid }} .rj-lb-h3-icon-2 { width: clamp(70px, 10vw, 150px); top: 8%; right: 6%; transform: rotate(8deg); }
        #{{ $uid }} .rj-lb-h3-icon-3 { width: clamp(60px, 9vw, 130px); top: 22%; right: 18%; transform: rotate(-5deg); }
        #{{ $uid }} .rj-lb-h3-icon-4 { width: clamp(60px, 9vw, 130px); bottom: 12%; left: 10%; transform: rotate(15deg); }
        #{{ $uid }} .rj-lb-h3-icon-5 { width: clamp(55px, 8vw, 120px); bottom: 8%; left: 30%; transform: rotate(-8deg); }
        #{{ $uid }} .rj-lb-h3-icon-6 { width: clamp(65px, 10vw, 140px); bottom: 6%; right: 12%; transform: rotate(10deg); }
        #{{ $uid }} .rj-lb-h3-icon-7 { width: clamp(50px, 7vw, 110px); top: 15%; left: 22%; transform: rotate(-18deg); }
        #{{ $uid }} .rj-lb-h3-icon-8 { width: clamp(50px, 7vw, 110px); top: 18%; right: 28%; transform: rotate(12deg); }

        #{{ $uid }} .rj-lb-h3-icons.is-animated .rj-lb-h3-icon {
            animation: rjLbH3Float 4s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lb-h3-icons.is-animated .rj-lb-h3-icon:nth-child(2n) {
            animation-duration: 5s;
            animation-direction: reverse;
        }

        @keyframes rjLbH3Float {
            0%, 100% { transform: translateY(0) rotate(var(--rot, 0deg)); }
            50% { transform: translateY(-12px) rotate(var(--rot, 0deg)); }
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-h3-top,
            #{{ $uid }} .rj-lb-h3-bottom {
                font-size: 14px;
            }
            #{{ $uid }} .rj-lb-h3-icon-1 { width: 60px; top: 6%; left: 2%; }
            #{{ $uid }} .rj-lb-h3-icon-2 { width: 50px; top: 4%; right: 4%; }
            #{{ $uid }} .rj-lb-h3-icon-3 { width: 45px; top: 18%; right: 12%; }
            #{{ $uid }} .rj-lb-h3-icon-4 { width: 45px; bottom: 8%; left: 6%; }
            #{{ $uid }} .rj-lb-h3-icon-5 { width: 40px; bottom: 5%; left: 25%; }
            #{{ $uid }} .rj-lb-h3-icon-6 { width: 50px; bottom: 4%; right: 8%; }
            #{{ $uid }} .rj-lb-h3-icon-7 { width: 38px; top: 10%; left: 15%; }
            #{{ $uid }} .rj-lb-h3-icon-8 { width: 38px; top: 12%; right: 20%; }
        }
    </style>
</section>