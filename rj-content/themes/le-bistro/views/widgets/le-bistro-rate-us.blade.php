@php
    $uid = 'lbrtu_' . substr(md5(uniqid('', true)), 0, 8);

    $showHero    = filter_var($settings['show_hero'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $scriptTitle = trim((string) ($settings['script_title'] ?? 'Travel to australia'));
    $leftHeading = trim((string) ($settings['left_heading'] ?? "Brunch every day from 9am to\n2pm at the door of Annecy's Old\nTown"));
    $rightIntro  = trim((string) ($settings['right_intro'] ?? "Come in, put down your luggage: we'll take care of the rest. At Haven, brunch is a delightful interlude in the heart of old Annecy. But first, ladies and gentlemen, to enjoy the best possible brunch experience, we recommend making a reservation..."));
    $leftLines   = preg_split('/\r\n|\r|\n/', $leftHeading, -1, PREG_SPLIT_NO_EMPTY) ?: [];

    $title    = trim((string) ($settings['title'] ?? 'Rate Us'));
    $subtitle = trim((string) ($settings['subtitle'] ?? ''));
    $columns  = (int) ($settings['columns'] ?? 3);
    $columns  = max(2, min(4, $columns));

    $bgColor     = $settings['bg_color'] ?? '#faf6f0';
    $textColor   = $settings['text_color'] ?? '#2d2418';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';
    $cardBg      = $settings['card_bg'] ?? '#fffdf7';
    $cardBorder  = $settings['card_border'] ?? '#e8dcc4';
    $sketchColor = $settings['sketch_color'] ?? '#e8d5c4';

    $icons = [
        'google' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>',
        'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        'tripadvisor' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8zm0-12c-2.209 0-4 1.791-4 4s1.791 4 4 4 4-1.791 4-4-1.791-4-4-4zm0 6c-1.105 0-2-.895-2-2s.895-2 2-2 2 .895 2 2-.895 2-2 2z"/></svg>',
        'yelp' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.271 11.945l-2.88-2.88c-.5-.5-.5-1.31 0-1.81l2.88-2.88c.5-.5 1.31-.5 1.81 0l2.88 2.88c.5.5.5 1.31 0 1.81l-2.88 2.88c-.5.5-1.31.5-1.81 0zM20.485 12.515l-3.535-.707c-.686-.137-1.143-.79-1.006-1.476.137-.686.79-1.143 1.476-1.006l3.535.707c.686.137 1.143.79 1.006 1.476-.137.686-.79 1.143-1.476 1.006zM3.515 11.485l3.535.707c.686.137 1.143.79 1.006 1.476-.137.686-.79 1.143-1.476 1.006l-3.535-.707c-.686-.137-1.143-.79-1.006-1.476.137-.686.79-1.143 1.476-1.006zM11.945 12.271l-2.88 2.88c-.5.5-1.31.5-1.81 0l-2.88-2.88c-.5-.5-.5-1.31 0-1.81l2.88-2.88c.5-.5 1.31-.5 1.81 0l2.88 2.88c.5.5.5 1.31 0 1.81z"/></svg>',
        'trustpilot' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.939 5.955 6.57.955-4.754 4.637 1.122 6.545L12 17.045 6.123 20.092l1.122-6.545L2.491 8.91l6.57-.955L12 2z"/></svg>',
        'opentable' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8zm0-14c-3.314 0-6 2.686-6 6s2.686 6 6 6 6-2.686 6-6-2.686-6-6-6zm0 10c-2.209 0-4-1.791-4-4s1.791-4 4-4 4 1.791 4 4-1.791 4-4 4z"/></svg>',
        'yandex' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8zm-1-13h2v10h-2V7zm0 12h2v2h-2v-2z"/></svg>',
        'baidu' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8zm-1-9h2v6h-2v-6zm0 8h2v2h-2v-2z"/></svg>',
        'dianping' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8zm-1-13h2v6h-2V7zm0 8h2v2h-2v-2z"/></svg>',
        'star' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.939 5.955 6.57.955-4.754 4.637 1.122 6.545L12 17.045 6.123 20.092l1.122-6.545L2.491 8.91l6.57-.955L12 2z"/></svg>',
    ];
@endphp

<section class="rj-lb-rtu" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --rtu-accent: {{ $accentColor }}; --rtu-card: {{ $cardBg }}; --rtu-border: {{ $cardBorder }}; --rtu-sketch: {{ $sketchColor }};">
    @if($showHero)
        <div class="rj-lb-rtu-hero">
            <svg class="rj-lb-rtu-sketch" viewBox="0 0 1600 760" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <g stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M0 0 L520 160 L1080 160 L1600 0" />
                    <path d="M520 160 L520 760" />
                    <path d="M1080 160 L1080 760" />
                    <path d="M40 240 L520 240" />
                    <path d="M1080 240 L1560 240" />
                    <path d="M40 320 L520 320" />
                    <path d="M1080 320 L1560 320" />
                    <path d="M40 400 L520 400" />
                    <path d="M1080 400 L1560 400" />
                    <path d="M40 480 L520 480" />
                    <path d="M1080 480 L1560 480" />
                    <path d="M40 560 L520 560" />
                    <path d="M1080 560 L1560 560" />
                    <path d="M40 640 L520 640" />
                    <path d="M1080 640 L1560 640" />

                    <path d="M620 760 L620 320 L780 280 L780 760" />
                    <path d="M640 360 L640 760" />
                    <path d="M760 330 L760 760" />
                    <path d="M620 320 L780 280" />

                    <path d="M660 400 L660 760 L740 760 L740 380 Z" />

                    <path d="M640 240 L820 210 L840 270 L660 300 Z" />
                    <path d="M665 252 L800 232" />
                    <path d="M675 265 L810 245" />
                    <path d="M685 278 L820 258" />

                    <path d="M780 520 L1080 470 L1120 560 L820 610 Z" />
                    <path d="M790 525 L1085 476" />
                    <path d="M810 595 L1110 545" />
                    <path d="M820 610 L1120 560 L1140 620 L840 670 Z" />
                    <path d="M850 640 L1090 600" />

                    <path d="M950 535 L1020 523 L1030 555 L960 567 Z" />
                    <path d="M960 545 L1015 535" />
                    <path d="M970 555 L1020 546" />
                    <path d="M905 568 L1030 548" />
                    <path d="M1020 525 L1050 590 L1085 583 L1055 518 Z" />
                    <path d="M1030 535 L1060 600" />
                    <path d="M1045 530 L1075 595" />

                    <path d="M870 552 C878 542, 894 542, 902 552 C908 560, 904 568, 892 568 C880 568, 864 560, 870 552 Z" />
                    <path d="M888 552 C894 546, 906 548, 910 556 C912 562, 906 566, 898 566" />
                    <path d="M900 568 L918 568" />

                    <path d="M790 760 L820 610" />
                    <path d="M1090 760 L1120 560" />

                    <path d="M100 200 L100 760" />
                    <path d="M140 200 L140 760" />
                    <path d="M180 200 L180 760" />
                    <path d="M1420 200 L1420 760" />
                    <path d="M1460 200 L1460 760" />
                    <path d="M1500 200 L1500 760" />

                    <path d="M120 360 L126 380 L146 386 L126 392 L120 412 L114 392 L94 386 L114 380 Z" />
                    <path d="M1420 540 L1425 555 L1440 560 L1425 565 L1420 580 L1415 565 L1400 560 L1415 555 Z" />
                    <path d="M180 620 L184 632 L196 636 L184 640 L180 652 L176 640 L164 636 L176 632 Z" />
                </g>
            </svg>

            <div class="rj-lb-rtu-hero-inner">
                @if($scriptTitle !== '')
                    <div class="rj-lb-rtu-script" style="color: {{ $accentColor }};">{{ $scriptTitle }}</div>
                @endif

                <div class="rj-lb-rtu-hero-cols">
                    <div class="rj-lb-rtu-hero-left">
                        @if(!empty($leftLines))
                            <h2 class="rj-lb-rtu-hero-heading">
                                @foreach($leftLines as $line)
                                    <span>{{ $line }}</span>
                                @endforeach
                            </h2>
                        @endif
                    </div>

                    <div class="rj-lb-rtu-hero-right">
                        @if($rightIntro !== '')
                            <p class="rj-lb-rtu-hero-intro">{{ $rightIntro }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="rj-lb-rtu-container">
        @if($title !== '' || $subtitle !== '')
            <div class="rj-lb-rtu-head">
                @if($title !== '')
                    <h2 class="rj-lb-rtu-title">{{ $title }}</h2>
                @endif
                @if($subtitle !== '')
                    <p class="rj-lb-rtu-subtitle">{{ $subtitle }}</p>
                @endif
            </div>
        @endif

        @if(!empty($activePlatforms))
            <div class="rj-lb-rtu-grid rj-lb-rtu-cols-{{ $columns }}">
                @foreach($activePlatforms as $platform)
                    <article class="rj-lb-rtu-card">
                        <div class="rj-lb-rtu-icon">
                            {!! $icons[$platform['icon']] ?? $icons['star'] !!}
                        </div>
                        <h3 class="rj-lb-rtu-label">{{ $platform['label'] }}</h3>
                        <a href="{{ $platform['url'] }}" target="_blank" rel="noopener noreferrer" class="rj-lb-rtu-btn">
                            <span>{{ __('Rate Us') }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/>
                            </svg>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@1,700;1,900&family=Inter:wght@400;500;600&display=swap');

        #{{ $uid }}.rj-lb-rtu {
            position: relative;
            width: 100%;
            overflow: hidden;
            box-sizing: border-box;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-rtu-hero {
            position: relative;
            width: 100%;
            padding: clamp(64px, 9vw, 140px) clamp(20px, 5vw, 64px) clamp(48px, 6vw, 96px);
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-rtu-sketch {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            color: var(--rtu-sketch);
            opacity: 0.75;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-rtu-hero-inner {
            position: relative;
            z-index: 1;
            max-width: 1320px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-rtu-script {
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(64px, 11vw, 176px);
            line-height: 0.95;
            letter-spacing: 0.01em;
            text-align: center;
            margin: 0 0 clamp(16px, 2.4vw, 32px);
            position: relative;
            z-index: 2;
        }

        #{{ $uid }} .rj-lb-rtu-hero-cols {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: clamp(24px, 5vw, 72px);
            align-items: start;
            position: relative;
            z-index: 2;
            margin-top: clamp(-32px, -3vw, -16px);
        }

        #{{ $uid }} .rj-lb-rtu-hero-left {
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-rtu-hero-heading {
            margin: 0;
            font-family: 'Playfair Display', 'Inter', serif;
            font-style: italic;
            font-weight: 900;
            font-size: clamp(26px, 3.4vw, 50px);
            line-height: 1.16;
            letter-spacing: -0.015em;
            color: {{ $textColor }};
            display: flex;
            flex-direction: column;
            gap: 0.04em;
        }

        #{{ $uid }} .rj-lb-rtu-hero-heading span {
            display: block;
        }

        #{{ $uid }} .rj-lb-rtu-hero-right {
            padding-top: clamp(4px, 1.4vw, 16px);
            max-width: 560px;
        }

        #{{ $uid }} .rj-lb-rtu-hero-intro {
            margin: 0;
            font-size: clamp(14px, 1.15vw, 17px);
            line-height: 1.68;
            color: {{ $textColor }};
            opacity: 0.88;
        }

        #{{ $uid }} .rj-lb-rtu-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 clamp(20px, 5vw, 64px) clamp(56px, 8vw, 120px);
        }

        #{{ $uid }} .rj-lb-rtu-head {
            max-width: 720px;
            margin: 0 auto clamp(36px, 5vw, 64px);
            text-align: center;
        }

        #{{ $uid }} .rj-lb-rtu-title {
            margin: 0 0 clamp(14px, 1.8vw, 22px);
            font-family: 'Playfair Display', 'Instrument Serif', Georgia, serif;
            font-style: italic;
            font-weight: 400;
            font-size: clamp(34px, 4.4vw, 64px);
            line-height: 1.08;
            letter-spacing: -0.015em;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-rtu-subtitle {
            margin: 0;
            font-size: clamp(14.5px, 1.2vw, 17px);
            line-height: 1.68;
            color: {{ $textColor }};
            opacity: 0.82;
        }

        #{{ $uid }} .rj-lb-rtu-grid {
            display: grid;
            gap: clamp(18px, 2.4vw, 28px);
            align-items: stretch;
        }

        #{{ $uid }} .rj-lb-rtu-cols-2 { grid-template-columns: repeat(2, 1fr); }
        #{{ $uid }} .rj-lb-rtu-cols-3 { grid-template-columns: repeat(3, 1fr); }
        #{{ $uid }} .rj-lb-rtu-cols-4 { grid-template-columns: repeat(4, 1fr); }

        #{{ $uid }} .rj-lb-rtu-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 14px;
            padding: clamp(22px, 2.6vw, 32px);
            background: var(--rtu-card);
            border: 1px solid var(--rtu-border);
            border-radius: 16px;
            transition: transform 0.35s cubic-bezier(.2,.7,.2,1), box-shadow 0.35s ease, border-color 0.3s ease;
        }

        #{{ $uid }} .rj-lb-rtu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 40px rgba(45, 36, 24, 0.1);
            border-color: var(--rtu-accent);
        }

        #{{ $uid }} .rj-lb-rtu-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(176, 92, 58, 0.08);
            color: var(--rtu-accent);
            transition: background 0.3s ease, transform 0.3s ease;
        }

        #{{ $uid }} .rj-lb-rtu-card:hover .rj-lb-rtu-icon {
            background: var(--rtu-accent);
            color: #ffffff;
            transform: scale(1.08);
        }

        #{{ $uid }} .rj-lb-rtu-icon svg {
            width: 26px;
            height: 26px;
            display: block;
        }

        #{{ $uid }} .rj-lb-rtu-label {
            margin: 0;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.35;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-rtu-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: auto;
            padding: 10px 22px;
            border-radius: 999px;
            background: var(--rtu-accent);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(176, 92, 58, 0.22);
            transition: transform 0.25s ease, opacity 0.25s ease, box-shadow 0.25s ease;
        }

        #{{ $uid }} .rj-lb-rtu-btn svg {
            width: 14px;
            height: 14px;
            transition: transform 0.25s ease;
        }

        #{{ $uid }} .rj-lb-rtu-btn:hover {
            transform: translateY(-2px);
            opacity: 0.94;
            box-shadow: 0 12px 26px rgba(176, 92, 58, 0.3);
        }

        #{{ $uid }} .rj-lb-rtu-btn:hover svg {
            transform: translateX(3px);
        }

        #{{ $uid }} .rj-lb-rtu-btn:focus-visible {
            outline: 2px solid var(--rtu-accent);
            outline-offset: 2px;
        }

        @media (max-width: 960px) {
            #{{ $uid }} .rj-lb-rtu-hero-cols {
                grid-template-columns: 1fr;
                gap: 18px;
                margin-top: 0;
            }

            #{{ $uid }} .rj-lb-rtu-hero-right {
                max-width: none;
                padding-top: 0;
            }

            #{{ $uid }} .rj-lb-rtu-script {
                font-size: clamp(52px, 15vw, 110px);
            }

            #{{ $uid }} .rj-lb-rtu-cols-3,
            #{{ $uid }} .rj-lb-rtu-cols-4 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            #{{ $uid }} .rj-lb-rtu-grid {
                grid-template-columns: 1fr !important;
            }

            #{{ $uid }} .rj-lb-rtu-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-rtu-card,
            #{{ $uid }} .rj-lb-rtu-icon,
            #{{ $uid }} .rj-lb-rtu-btn,
            #{{ $uid }} .rj-lb-rtu-btn svg {
                transition: none !important;
            }
        }
    </style>
</section>