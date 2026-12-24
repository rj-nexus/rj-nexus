@php
    $uid = 'lbgit_' . substr(md5(uniqid('', true)), 0, 8);

    $title       = trim((string) ($settings['title'] ?? 'Get in Touch'));
    $body        = trim((string) ($settings['body'] ?? ''));
    $buttonText  = trim((string) ($settings['button_text'] ?? 'Contact Us'));
    $buttonUrl   = trim((string) ($settings['button_url'] ?? '/contact')) ?: '#';
    $bgColor     = $settings['bg_color'] ?? '#f5efe3';
    $textColor   = $settings['text_color'] ?? '#1a1a1a';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';
@endphp

<section class="rj-lb-git" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
    <div class="rj-lb-git-container">
        @if($title !== '')
            <h2 class="rj-lb-git-title">{{ $title }}</h2>
        @endif

        @if($body !== '')
            <p class="rj-lb-git-body">{{ $body }}</p>
        @endif

        @if($buttonText !== '')
            <a href="{{ $buttonUrl }}" class="rj-lb-git-btn" style="background-color: {{ $accentColor }};">
                <span>{{ $buttonText }}</span>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
            </a>
        @endif
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-git {
            position: relative;
            width: 100%;
            box-sizing: border-box;
            padding: clamp(64px, 9vw, 140px) clamp(20px, 5vw, 64px);
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-git-container {
            max-width: 820px;
            margin: 0 auto;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        #{{ $uid }} .rj-lb-git-title {
            margin: 0 0 clamp(18px, 2.2vw, 28px);
            font-family: 'Instrument Serif', Georgia, serif;
            font-weight: 400;
            font-size: clamp(32px, 4vw, 56px);
            line-height: 1.1;
            letter-spacing: -0.015em;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-git-body {
            margin: 0 0 clamp(28px, 3.5vw, 44px);
            font-size: clamp(15px, 1.2vw, 18px);
            line-height: 1.7;
            opacity: 0.85;
            max-width: 680px;
        }

        #{{ $uid }} .rj-lb-git-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            border-radius: 999px;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.25s ease, opacity 0.25s ease, box-shadow 0.25s ease;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        #{{ $uid }} .rj-lb-git-btn:hover {
            transform: translateY(-2px);
            opacity: 0.94;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
        }

        #{{ $uid }} .rj-lb-git-btn svg {
            transition: transform 0.25s ease;
        }

        #{{ $uid }} .rj-lb-git-btn:hover svg {
            transform: translateX(4px);
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-git-btn,
            #{{ $uid }} .rj-lb-git-btn svg {
                transition: none !important;
            }
        }
    </style>
</section>