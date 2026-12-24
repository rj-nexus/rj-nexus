@php
    $uid = 'lbstat_' . substr(md5(uniqid('', true)), 0, 8);

    $scriptTitle = trim((string) ($settings['script_title'] ?? 'Corporate'));
    $leftHeading = trim((string) ($settings['left_heading'] ?? "Deliver impactful solutions\nfor modern business needs\nworldwide"));
    $rightIntro  = trim((string) ($settings['right_intro'] ?? 'Our team of experienced specialists delivers each project with precision and creativity. Inspired by global business standards, we select high-quality strategies and execute them with care to reveal their full potential.'));
    $accentLines = trim((string) ($settings['accent_lines'] ?? "MONDAY TO FRIDAY 9AM - 6PM\nSUPPORT AVAILABLE 24/7"));

    $bgColor     = $settings['bg_color']     ?? '#faf6f0';
    $scriptColor = $settings['script_color'] ?? '#e8d5c4';
    $textColor   = $settings['text_color']   ?? '#2d2418';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';

    $leftLines   = preg_split('/\r\n|\r|\n/', $leftHeading, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $accentItems = preg_split('/\r\n|\r|\n/', $accentLines, -1, PREG_SPLIT_NO_EMPTY) ?: [];
@endphp

<section class="rj-lb-st" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
    @if($scriptTitle !== '')
        <div class="rj-lb-st-script" style="color: {{ $scriptColor }};" aria-hidden="true">{{ $scriptTitle }}</div>
    @endif

    <div class="rj-lb-st-inner">
        <div class="rj-lb-st-left">
            @if(!empty($leftLines))
                <h2 class="rj-lb-st-heading">
                    @foreach($leftLines as $line)
                        <span>{{ $line }}</span>
                    @endforeach
                </h2>
            @endif
        </div>

        <div class="rj-lb-st-right">
            @if($rightIntro !== '')
                <p class="rj-lb-st-intro">{{ $rightIntro }}</p>
            @endif

            @if(!empty($accentItems))
                <div class="rj-lb-st-accent" style="color: {{ $accentColor }};">
                    @foreach($accentItems as $item)
                        <span>{{ mb_strtoupper($item) }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@1,700;1,900&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-st {
            position: relative;
            width: 100%;
            overflow: hidden;
            padding: clamp(56px, 8vw, 120px) clamp(20px, 5vw, 64px);
            box-sizing: border-box;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-st-script {
            position: absolute;
            top: clamp(8px, 2.5vw, 30px);
            left: 50%;
            transform: translateX(-50%);
            width: max-content;
            max-width: 96%;
            text-align: center;
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(84px, 18vw, 260px);
            line-height: 0.86;
            letter-spacing: 0.01em;
            white-space: nowrap;
            pointer-events: none;
            user-select: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-st-inner {
            position: relative;
            z-index: 1;
            max-width: 1240px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: clamp(28px, 6vw, 96px);
            align-items: start;
            padding-top: clamp(36px, 6vw, 88px);
        }

        #{{ $uid }} .rj-lb-st-left {
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-st-heading {
            margin: 0;
            font-family: 'Playfair Display', 'Inter', serif;
            font-style: italic;
            font-weight: 900;
            font-size: clamp(30px, 4.2vw, 60px);
            line-height: 1.12;
            letter-spacing: -0.015em;
            display: flex;
            flex-direction: column;
            gap: 0.04em;
            text-wrap: balance;
        }

        #{{ $uid }} .rj-lb-st-heading span {
            display: block;
        }

        #{{ $uid }} .rj-lb-st-right {
            padding-top: clamp(4px, 1.8vw, 20px);
            max-width: 560px;
        }

        #{{ $uid }} .rj-lb-st-intro {
            margin: 0 0 clamp(26px, 3.5vw, 42px);
            font-size: clamp(15px, 1.25vw, 19px);
            line-height: 1.68;
            font-weight: 400;
        }

        #{{ $uid }} .rj-lb-st-accent {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: clamp(13px, 1.05vw, 16px);
            font-weight: 700;
            letter-spacing: 0.045em;
            line-height: 1.4;
        }

        #{{ $uid }} .rj-lb-st-accent span {
            display: block;
        }

        @media (max-width: 900px) {
            #{{ $uid }} .rj-lb-st-inner {
                grid-template-columns: 1fr;
                gap: 24px;
                padding-top: clamp(48px, 14vw, 96px);
            }

            #{{ $uid }} .rj-lb-st-script {
                font-size: clamp(64px, 22vw, 140px);
                top: 12px;
            }

            #{{ $uid }} .rj-lb-st-right {
                max-width: none;
                padding-top: 0;
            }

            #{{ $uid }} .rj-lb-st-intro {
                margin-bottom: 24px;
            }
        }
    </style>
</section>