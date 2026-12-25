@php
    $uid = 'lbrtu_' . substr(md5(uniqid('', true)), 0, 8);

    $title    = trim((string) ($settings['title'] ?? 'Rate Us'));
    $subtitle = trim((string) ($settings['subtitle'] ?? ''));
    $columns  = (int) ($settings['columns'] ?? 3);
    $columns  = max(2, min(4, $columns));

    $bgColor     = $settings['bg_color'] ?? '#faf6f0';
    $textColor   = $settings['text_color'] ?? '#2d2418';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';
    $cardBg      = $settings['card_bg'] ?? '#fffdf7';
    $cardBorder  = $settings['card_border'] ?? '#e8dcc4';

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

<section class="rj-lb-rtu" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --rtu-accent: {{ $accentColor }}; --rtu-card: {{ $cardBg }}; --rtu-border: {{ $cardBorder }};">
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
        #{{ $uid }}.rj-lb-rtu {
            position: relative;
            width: 100%;
            overflow: hidden;
            box-sizing: border-box;
            padding: clamp(56px, 8vw, 120px) clamp(20px, 5vw, 64px);
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-rtu-container {
            max-width: 1280px;
            margin: 0 auto;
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