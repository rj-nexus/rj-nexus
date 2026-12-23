@php
    $uid = 'lbft2_' . substr(md5(uniqid('', true)), 0, 8);

    $scriptText  = trim((string) ($settings['script_text'] ?? 'À bientôt !'));
    $scriptColor = $settings['script_color'] ?? '#e8d5c4';

    $c1Title  = trim((string) ($settings['col1_title'] ?? ''));
    $c1Line1  = trim((string) ($settings['col1_line1'] ?? ''));
    $c1Line2  = trim((string) ($settings['col1_line2'] ?? ''));
    $c1Phone  = trim((string) ($settings['col1_phone'] ?? ''));
    $c1PhoneU = trim((string) ($settings['col1_phone_url'] ?? '')) ?: ('tel:' . preg_replace('/[^+\d]/', '', $c1Phone));

    $socials = [
        'instagram' => trim((string) ($settings['social_instagram'] ?? '')),
        'facebook'  => trim((string) ($settings['social_facebook'] ?? '')),
        'tiktok'    => trim((string) ($settings['social_tiktok'] ?? '')),
    ];

    $c2Title  = trim((string) ($settings['col2_title'] ?? ''));
    $c2Line1  = trim((string) ($settings['col2_line1'] ?? ''));
    $c2Value1 = trim((string) ($settings['col2_value1'] ?? ''));
    $c2Line2  = trim((string) ($settings['col2_line2'] ?? ''));
    $c2Value2 = trim((string) ($settings['col2_value2'] ?? ''));

    $c3Title  = trim((string) ($settings['col3_title'] ?? ''));
    $c3Line1  = trim((string) ($settings['col3_line1'] ?? ''));
    $c3Value1 = trim((string) ($settings['col3_value1'] ?? ''));

    $btn1Label = trim((string) ($settings['btn1_label'] ?? ''));
    $btn1Url   = trim((string) ($settings['btn1_url'] ?? '#')) ?: '#';
    $btn2Label = trim((string) ($settings['btn2_label'] ?? ''));
    $btn2Url   = trim((string) ($settings['btn2_url'] ?? '#')) ?: '#';

    $copyright = trim((string) ($settings['bottom_copyright'] ?? ''))
        ?: ('© ' . date('Y') . ' Le Bistro. ' . __('All rights reserved.'));

    $bLinks = array_values(array_filter([
        [trim((string) ($settings['bottom_link1_label'] ?? '')), trim((string) ($settings['bottom_link1_url'] ?? '#')) ?: '#'],
        [trim((string) ($settings['bottom_link2_label'] ?? '')), trim((string) ($settings['bottom_link2_url'] ?? '#')) ?: '#'],
        [trim((string) ($settings['bottom_link3_label'] ?? '')), trim((string) ($settings['bottom_link3_url'] ?? '#')) ?: '#'],
    ], fn ($l) => $l[0] !== ''));

    $credit = trim((string) ($settings['bottom_credit'] ?? ''));

    $bg      = $settings['bg_color']       ?? '#faf6f0';
    $text    = $settings['text_color']     ?? '#2d2418';
    $accent  = $settings['accent_color']   ?? '#b05c3a';
    $barBg   = $settings['bar_color']      ?? '#2d2418';
    $barText = $settings['bar_text_color'] ?? '#f5ede0';

    $socialIcons = [
        'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
        'facebook'  => '<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>',
        'tiktok'    => '<path d="M9 12a4 4 0 104 4V4a5 5 0 005 5"/>',
    ];
@endphp

<footer class="rj-lb-ft2" id="{{ $uid }}" style="background-color: {{ $bg }}; color: {{ $text }};">

    {{-- Böyük əlyazma salamlaşma (typewriter) --}}
    <div class="rj-lb-ft2-sign">
        <span class="rj-lb-ft2-sign-text" data-full="{{ $scriptText }}" style="color: {{ $scriptColor }};">{{ $scriptText }}</span>
    </div>

    {{-- Üfüqi xətt (soldan sağa çəkilir) --}}
    <div class="rj-lb-ft2-rule" style="background-color: {{ $accent }};"></div>

    {{-- Üç sütun --}}
    <div class="rj-lb-ft2-cols">

        {{-- Col 1: Adres + sosial --}}
        <div class="rj-lb-ft2-col rj-lb-ft2-col1" data-reveal="1">
            @if($c1Title !== '')
                <h4 class="rj-lb-ft2-col-title">{{ $c1Title }}</h4>
            @endif
            <div class="rj-lb-ft2-addr">
                @if($c1Line1 !== '')<p>{{ $c1Line1 }}</p>@endif
                @if($c1Line2 !== '')<p>{{ $c1Line2 }}</p>@endif
                @if($c1Phone !== '')<p><a href="{{ $c1PhoneU }}">{{ $c1Phone }}</a></p>@endif
            </div>
            <div class="rj-lb-ft2-social">
                @foreach($socials as $platform => $url)
                    @if($url !== '')
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="rj-lb-ft2-social-link" aria-label="{{ ucfirst($platform) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $socialIcons[$platform] !!}</svg>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Col 2: İş saatları --}}
        <div class="rj-lb-ft2-col rj-lb-ft2-col2" data-reveal="2">
            @if($c2Title !== '')
                <h4 class="rj-lb-ft2-col-title">{{ $c2Title }}</h4>
            @endif
            @if($c2Line1 !== '' || $c2Value1 !== '')
                <div class="rj-lb-ft2-hours-row">
                    @if($c2Line1 !== '')<p class="rj-lb-ft2-hours-label">{{ $c2Line1 }}</p>@endif
                    @if($c2Value1 !== '')<p class="rj-lb-ft2-hours-value">{{ $c2Value1 }}</p>@endif
                </div>
            @endif
            @if($c2Line2 !== '' || $c2Value2 !== '')
                <div class="rj-lb-ft2-hours-row">
                    @if($c2Line2 !== '')<p class="rj-lb-ft2-hours-label">{{ $c2Line2 }}</p>@endif
                    @if($c2Value2 !== '')<p class="rj-lb-ft2-hours-value">{{ $c2Value2 }}</p>@endif
                </div>
            @endif
        </div>

        {{-- Col 3: Brunch + düymələr --}}
        <div class="rj-lb-ft2-col rj-lb-ft2-col3" data-reveal="3">
            @if($c3Title !== '')
                <h4 class="rj-lb-ft2-col-title">{{ $c3Title }}</h4>
            @endif
            @if($c3Line1 !== '')
                <p class="rj-lb-ft2-hours-label">{{ $c3Line1 }}</p>
            @endif
            @if($c3Value1 !== '')
                <p class="rj-lb-ft2-hours-value">{{ $c3Value1 }}</p>
            @endif
            @if($btn1Label !== '' || $btn2Label !== '')
                <div class="rj-lb-ft2-btns">
                    @if($btn1Label !== '')
                        <a href="{{ $btn1Url }}" class="rj-lb-ft2-btn rj-lb-ft2-btn-solid" style="background-color: {{ $accent }};">{{ $btn1Label }}</a>
                    @endif
                    @if($btn2Label !== '')
                        <a href="{{ $btn2Url }}" class="rj-lb-ft2-btn rj-lb-ft2-btn-outline" style="border-color: {{ $accent }}; color: {{ $accent }};">{{ $btn2Label }}</a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Qara alt zolaq --}}
    <div class="rj-lb-ft2-bar" style="background-color: {{ $barBg }}; color: {{ $barText }};" data-reveal="4">
        <div class="rj-lb-ft2-bar-inner">
            <span class="rj-lb-ft2-copy">{{ $copyright }}</span>
            @if(!empty($bLinks))
                <nav class="rj-lb-ft2-bar-links">
                    @foreach($bLinks as $l)
                        <a href="{{ $l[1] }}">{{ $l[0] }}</a>
                    @endforeach
                </nav>
            @endif
            @if($credit !== '')
                <span class="rj-lb-ft2-credit">{{ $credit }}</span>
            @endif
        </div>
    </div>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var sign = root.querySelector('.rj-lb-ft2-sign-text');

        // Typewriter
        function typeSign() {
            if (!sign) return;
            var full = sign.getAttribute('data-full') || '';
            if (reduce) { sign.textContent = full; return; }
            sign.textContent = '';
            var i = 0;
            var speed = full.length > 16 ? 55 : 85;
            function step() {
                sign.textContent = full.slice(0, ++i);
                if (i < full.length) setTimeout(step, speed);
            }
            step();
        }

        if (reduce) {
            root.classList.add('is-in');
            typeSign();
            return;
        }

        // Başda gizlət
        if (sign) sign.textContent = '';

        function run() {
            root.classList.add('is-in');
            setTimeout(typeSign, 600);
        }

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (e) {
                if (e[0].isIntersecting) { run(); io.disconnect(); }
            }, { threshold: 0.15 });
            io.observe(root);
        } else {
            run();
        }
    })();
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@400;500;600&display=swap');

        #{{ $uid }}.rj-lb-ft2 {
            width: 100%;
            padding: clamp(40px, 6vw, 80px) 0 0;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
            position: relative;
            overflow: hidden;
        }

        /* ---- Script sign-off ---- */
        #{{ $uid }} .rj-lb-ft2-sign {
            text-align: center;
            padding: 0 clamp(16px, 4vw, 40px);
            min-height: clamp(80px, 12vw, 160px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #{{ $uid }} .rj-lb-ft2-sign-text {
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(64px, 12vw, 180px);
            line-height: 1;
            letter-spacing: 0.01em;
            display: inline-block;
            min-height: 1em;
            white-space: nowrap;
        }

        #{{ $uid }}.anim .rj-lb-ft2-sign-text::after {
            content: "";
            display: inline-block;
            width: 3px;
            height: 0.7em;
            background: {{ $scriptColor }};
            margin-left: 6px;
            vertical-align: baseline;
            animation: lb2Caret 1s steps(2) infinite;
        }

        #{{ $uid }}.anim.is-typed .rj-lb-ft2-sign-text::after {
            animation: lb2Caret 1s steps(2) 3, lb2CaretHide 0.3s ease 3s forwards;
        }

        @keyframes lb2Caret { 50% { opacity: 0; } }
        @keyframes lb2CaretHide { to { opacity: 0; width: 0; margin: 0; } }

        /* ---- Rule ---- */
        #{{ $uid }} .rj-lb-ft2-rule {
            height: 1px;
            width: 92%;
            margin: 0 auto clamp(32px, 5vw, 60px);
            transform-origin: left center;
        }

        #{{ $uid }}.anim .rj-lb-ft2-rule { transform: scaleX(0); }
        #{{ $uid }}.anim.is-in .rj-lb-ft2-rule {
            transform: scaleX(1);
            transition: transform 1.1s cubic-bezier(.2, .7, .2, 1) 0.2s;
        }

        /* ---- Columns ---- */
        #{{ $uid }} .rj-lb-ft2-cols {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 clamp(20px, 4vw, 40px);
            display: grid;
            grid-template-columns: 1.1fr 1.2fr 1.1fr;
            gap: clamp(24px, 4vw, 64px);
            align-items: start;
        }

        #{{ $uid }} .rj-lb-ft2-col {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        #{{ $uid }} .rj-lb-ft2-col2,
        #{{ $uid }} .rj-lb-ft2-col3 {
            border-left: 1px solid {{ $accent }}33;
            padding-left: clamp(16px, 2.5vw, 32px);
        }

        #{{ $uid }} .rj-lb-ft2-col-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: clamp(14px, 1.1vw, 16px);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin: 0 0 6px;
            color: {{ $text }};
        }

        #{{ $uid }} .rj-lb-ft2-addr p,
        #{{ $uid }} .rj-lb-ft2-hours-label,
        #{{ $uid }} .rj-lb-ft2-hours-value {
            margin: 0;
            font-size: clamp(13px, 0.95vw, 15px);
            line-height: 1.6;
            color: {{ $text }};
        }

        #{{ $uid }} .rj-lb-ft2-addr a {
            color: {{ $text }};
            text-decoration: underline;
            text-underline-offset: 3px;
            transition: color 0.2s ease;
        }
        #{{ $uid }} .rj-lb-ft2-addr a:hover { color: {{ $accent }}; }

        #{{ $uid }} .rj-lb-ft2-hours-row {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        #{{ $uid }} .rj-lb-ft2-hours-value {
            font-weight: 600;
        }

        #{{ $uid }} .rj-lb-ft2-social {
            display: flex;
            gap: 10px;
            margin-top: 6px;
        }

        #{{ $uid }} .rj-lb-ft2-social-link {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: {{ $accent }};
            background: {{ $accent }}15;
            transition: all 0.25s ease;
        }
        #{{ $uid }} .rj-lb-ft2-social-link svg { width: 18px; height: 18px; }
        #{{ $uid }} .rj-lb-ft2-social-link:hover {
            background: {{ $accent }};
            color: {{ $bg }};
            transform: translateY(-3px);
        }

        #{{ $uid }} .rj-lb-ft2-btns {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        #{{ $uid }} .rj-lb-ft2-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 22px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.25s ease;
            border: 1.5px solid transparent;
        }

        #{{ $uid }} .rj-lb-ft2-btn-solid { color: {{ $bg }}; }
        #{{ $uid }} .rj-lb-ft2-btn-solid:hover { transform: translateY(-2px); box-shadow: 0 6px 18px {{ $accent }}55; }

        #{{ $uid }} .rj-lb-ft2-btn-outline { background: transparent; }
        #{{ $uid }} .rj-lb-ft2-btn-outline:hover { background: {{ $accent }}; color: {{ $bg }}; transform: translateY(-2px); }

        /* ---- Bottom bar ---- */
        #{{ $uid }} .rj-lb-ft2-bar {
            margin-top: clamp(40px, 6vw, 72px);
            padding: 18px clamp(20px, 4vw, 40px);
        }

        #{{ $uid }} .rj-lb-ft2-bar-inner {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            font-size: 12px;
            letter-spacing: 0.04em;
        }

        #{{ $uid }} .rj-lb-ft2-bar-links {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }

        #{{ $uid }} .rj-lb-ft2-bar-links a {
            color: inherit;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-weight: 600;
            opacity: 0.8;
            transition: opacity 0.2s ease;
        }
        #{{ $uid }} .rj-lb-ft2-bar-links a:hover { opacity: 1; }

        #{{ $uid }} .rj-lb-ft2-credit { opacity: 0.7; }

        /* ---- Reveal animation ---- */
        #{{ $uid }}.anim [data-reveal] {
            opacity: 0;
            transform: translateY(16px);
        }
        #{{ $uid }}.anim.is-in [data-reveal] {
            opacity: 1;
            transform: none;
            transition: opacity 0.7s ease, transform 0.7s cubic-bezier(.2, .7, .2, 1);
        }
        #{{ $uid }}.anim.is-in [data-reveal="1"] { transition-delay: 0.4s; }
        #{{ $uid }}.anim.is-in [data-reveal="2"] { transition-delay: 0.55s; }
        #{{ $uid }}.anim.is-in [data-reveal="3"] { transition-delay: 0.7s; }
        #{{ $uid }}.anim.is-in [data-reveal="4"] { transition-delay: 0.85s; }

        /* ---- Responsive ---- */
        @media (max-width: 900px) {
            #{{ $uid }} .rj-lb-ft2-cols {
                grid-template-columns: 1fr;
                gap: 32px;
            }
            #{{ $uid }} .rj-lb-ft2-col2,
            #{{ $uid }} .rj-lb-ft2-col3 {
                border-left: 0;
                padding-left: 0;
                border-top: 1px solid {{ $accent }}33;
                padding-top: 24px;
            }
            #{{ $uid }} .rj-lb-ft2-bar-inner {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }}.anim [data-reveal],
            #{{ $uid }}.anim .rj-lb-ft2-rule {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
            #{{ $uid }}.anim .rj-lb-ft2-sign-text::after { display: none; }
        }
    </style>

    <script>document.getElementById(@js($uid)).classList.add('anim');</script>
</footer>