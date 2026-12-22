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

    $decoration = in_array($settings['decoration'] ?? 'croissant', ['none', 'croissant', 'cup', 'leaf', 'swirl'], true)
        ? ($settings['decoration'] ?? 'croissant') : 'croissant';

    $bg     = $settings['bg_color']     ?? '#b05c3a';
    $text   = $settings['text_color']   ?? '#f7f1e8';
    $accent = $settings['accent_color'] ?? '#f0e4c8';
    $full   = !empty($settings['full_height']);

    // Başlıq sözlərə bölünür, hər söz öz gecikməsi ilə açılır
    $words = [];
    foreach ([$line1, $line2] as $ln => $line) {
        foreach (preg_split('/\s+/u', $line, -1, PREG_SPLIT_NO_EMPTY) as $w) {
            $words[$ln][] = $w;
        }
    }
    $n = 0;
@endphp

<section class="rj-lb-season" id="{{ $uid }}" style="background: {{ $bg }}; color: {{ $text }};">

    @if($decoration !== 'none')
        <div class="rj-lb-season-deco" aria-hidden="true">
            @if($decoration === 'croissant')
                <svg class="rj-lb-croissant" viewBox="0 0 320 140" overflow="visible">
                    <defs>
                        <linearGradient id="{{ $uid }}_g" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#f3c978"/><stop offset="1" stop-color="#c47a2e"/>
                        </linearGradient>
                        <filter id="{{ $uid }}_smoke" x="-60%" y="-30%" width="220%" height="160%">
                            <feGaussianBlur stdDeviation="2.4"/>
                        </filter>
                    </defs>

                    {{-- Kruasan --}}
                    <g transform="translate(0 22) scale(.84)">
                        <g class="rj-lb-croissant-body" fill="url(#{{ $uid }}_g)" stroke="#7a3f14" stroke-width="2.4" stroke-linejoin="round">
                            <path d="M6 96C0 80 10 66 26 66c10 0 16 8 14 20-8 14-22 16-34 10Z"/>
                            <path d="M174 96c6-16-4-30-20-30-10 0-16 8-14 20 8 14 22 16 34 10Z"/>
                            <ellipse cx="42" cy="78" rx="20" ry="32" transform="rotate(-32 42 78)"/>
                            <ellipse cx="138" cy="78" rx="20" ry="32" transform="rotate(32 138 78)"/>
                            <ellipse cx="66" cy="62" rx="22" ry="38" transform="rotate(-14 66 62)"/>
                            <ellipse cx="114" cy="62" rx="22" ry="38" transform="rotate(14 114 62)"/>
                            <ellipse cx="90" cy="58" rx="24" ry="42"/>
                            <g fill="none" stroke="#fff" stroke-opacity=".45" stroke-width="3" stroke-linecap="round">
                                <path d="M80 30c-4 14-4 30 0 46M64 40c-5 12-6 24-3 36M46 56c-6 8-9 18-8 28"/>
                            </g>
                        </g>
                    </g>

                    {{-- Qəhvə fincanı --}}
                    <g class="rj-lb-coffee">
                        <ellipse cx="255" cy="122" rx="54" ry="9" fill="#f7f1e8" stroke="#7a3f14" stroke-width="2"/>
                        <path d="M296 76h8a13 13 0 010 26h-12" fill="none" stroke="#f7f1e8" stroke-width="5" stroke-linecap="round"/>
                        <path d="M213 70h84c0 32-14 52-42 52s-42-20-42-52z" fill="#f7f1e8" stroke="#7a3f14" stroke-width="2.4" stroke-linejoin="round"/>
                        <ellipse cx="255" cy="70" rx="42" ry="7" fill="#3b1c0b" stroke="#7a3f14" stroke-width="2"/>
                        <ellipse cx="248" cy="69" rx="18" ry="2.4" fill="#8a5230" opacity=".7"/>
                    </g>

                    {{-- Qəhvənin buxarı --}}
                    <g class="rj-lb-smoke" filter="url(#{{ $uid }}_smoke)">
                        <path class="rj-lb-wisp" d="M236 62c-10-10 10-20 0-32s10-20 0-32"/>
                        <path class="rj-lb-wisp" style="animation-delay:-1.1s" d="M255 62c10-10-10-22 0-34s-10-22 0-34"/>
                        <path class="rj-lb-wisp" style="animation-delay:-2.2s" d="M274 62c-10-10 10-20 0-32s10-20 0-32"/>
                        <path class="rj-lb-wisp rj-lb-wisp-b" style="animation-delay:-3.3s" d="M246 62c8-12-8-22 0-34s-8-20 0-30"/>
                        <path class="rj-lb-wisp rj-lb-wisp-b" style="animation-delay:-4.1s" d="M266 62c-8-12 8-22 0-34s8-20 0-30"/>
                    </g>

                    <g class="rj-lb-crumbs" fill="#e9b35f">
                        <circle cx="60" cy="122" r="3"/><circle cx="92" cy="130" r="2.4" style="animation-delay:.7s"/>
                        <circle cx="124" cy="124" r="3.2" style="animation-delay:1.4s"/>
                    </g>
                </svg>
            @elseif($decoration === 'cup')
                <svg viewBox="0 0 120 120" fill="none" stroke="{{ $accent }}" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M30 55h50v25a25 25 0 01-25 25h0a25 25 0 01-25-25V55z"/><path d="M80 60h8a12 12 0 010 24h-8"/>
                    <path d="M45 40c0-6 6-6 6-12s-6-6-6-12"/><path d="M60 40c0-6 6-6 6-12s-6-6-6-12"/><path d="M75 40c0-6 6-6 6-12s-6-6-6-12"/>
                </svg>
            @elseif($decoration === 'leaf')
                <svg viewBox="0 0 120 120" fill="none" stroke="{{ $accent }}" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M60 100C30 80 25 40 60 20c35 20 30 60 0 80z"/><path d="M60 20v80"/><path d="M60 40l-18 10M60 40l18 10M60 60l-20 12M60 60l20 12"/>
                </svg>
            @elseif($decoration === 'swirl')
                <svg viewBox="0 0 120 120" fill="none" stroke="{{ $accent }}" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 70c10-30 40-40 60-20s10 50-20 40-30-40 0-40 35 20 25 40"/>
                </svg>
            @endif
        </div>
    @endif

    @if($eyebrow !== '')
        <div class="rj-lb-season-eyebrow">{{ $eyebrow }}</div>
    @endif

    <h2 class="rj-lb-season-headline" aria-label="{{ trim($line1 . ' ' . $line2) }}">
        @foreach($words as $lineWords)
            <span class="rj-lb-season-line" aria-hidden="true">
                @foreach($lineWords as $w)<span class="rj-lb-season-mask"><span style="--d: {{ $n++ * 0.16 }}s">{{ $w }}</span></span> @endforeach
            </span>
        @endforeach
    </h2>

    @if($lTitle || $lText || $rTitle || $rText)
        <div class="rj-lb-season-cols">
            <div class="rj-lb-season-col rj-lb-col-left">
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

            <div class="rj-lb-season-col rj-lb-col-right">
                @if($rTitle !== '')<h4>{{ $rTitle }}</h4>@endif
                @if($rText !== '')<p>{{ $rText }}</p>@endif
                @if($rLinkT !== '')
                    <a href="{{ $rLinkU ?: '#' }}" class="rj-lb-season-link">
                        <span>{{ $rLinkT }}</span>
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                @endif
            </div>
        </div>
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap');

        #{{ $uid }}.rj-lb-season {
            position: relative; width: 100%; min-height: {{ $full ? '100vh' : 'auto' }};
            display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;
            padding: clamp(48px, 8vh, 110px) clamp(20px, 5vw, 64px); overflow: hidden; box-sizing: border-box;
        }
        #{{ $uid }}.rj-lb-season::before {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background: radial-gradient(120% 90% at 50% 0%, rgba(255,255,255,.1), transparent 60%);
        }

        /* Dekorasiya */
        #{{ $uid }} .rj-lb-season-deco {
            position: absolute; z-index: 1; top: clamp(12px, 3vw, 36px); right: clamp(12px, 3vw, 40px);
            width: clamp(190px, 26vw, 360px); aspect-ratio: 320 / 140; display: grid; place-items: center;
        }
        #{{ $uid }} .rj-lb-season-deco svg { width: 100%; height: auto; overflow: visible; }
        #{{ $uid }} .rj-lb-croissant { filter: drop-shadow(0 14px 12px rgba(60,25,5,.35)); animation: lbsFloat 6s ease-in-out infinite; }
        #{{ $uid }}.is-ready .rj-lb-season-deco { opacity: 0; transform: translate(120px, -60px) rotate(40deg) scale(.5); }
        #{{ $uid }}.is-in .rj-lb-season-deco { opacity: 1; transform: none; transition: 1.4s cubic-bezier(.2,1.3,.35,1); }
        #{{ $uid }} .rj-lb-wisp { fill: none; stroke: #fff; stroke-opacity: .8; stroke-width: 6; stroke-linecap: round; opacity: 0;
            transform-box: fill-box; transform-origin: 50% 100%; animation: lbsRise 5s ease-out infinite; }
        #{{ $uid }} .rj-lb-wisp-b { stroke-width: 4; animation-name: lbsRiseB; animation-duration: 6s; }
        #{{ $uid }} .rj-lb-crumbs circle { opacity: 0; animation: lbsCrumb 3s ease-in infinite; }
        #{{ $uid }} .rj-lb-croissant-body { transform-origin: 90px 100px; animation: lbsBreath 4s ease-in-out infinite; }

        #{{ $uid }} .rj-lb-season-eyebrow {
            position: relative; z-index: 2; margin-bottom: clamp(16px, 3vh, 36px);
            font: 700 clamp(11px, 1vw, 14px)/1 var(--rj-font-body, 'Inter', sans-serif); letter-spacing: .22em; text-transform: uppercase; opacity: .9;
        }

        /* Başlıq: sözlər maskanın altından qalxır */
        #{{ $uid }} .rj-lb-season-headline {
            position: relative; z-index: 2; margin: 0 auto clamp(28px, 5vh, 64px); max-width: 14ch;
            font: 400 clamp(44px, 9vw, 130px)/1.1 'Great Vibes', 'Playfair Display', cursive; color: inherit;
        }
        #{{ $uid }} .rj-lb-season-line { display: block; }
        #{{ $uid }} .rj-lb-season-mask { display: inline-block; overflow: hidden; vertical-align: top; padding: .08em .12em .18em; margin: 0 -.06em; }
        #{{ $uid }} .rj-lb-season-mask > span { display: inline-block; }
        #{{ $uid }}.is-ready .rj-lb-season-mask > span { transform: translateY(115%) rotate(5deg); }
        #{{ $uid }}.is-in .rj-lb-season-mask > span { transform: none; transition: transform 1.1s cubic-bezier(.2,.9,.2,1) var(--d, 0s); }

        /* Sütunlar */
        #{{ $uid }} .rj-lb-season-cols {
            position: relative; z-index: 2; display: grid; grid-template-columns: 1fr auto 1fr; gap: clamp(20px, 4vw, 60px);
            align-items: stretch; text-align: start; max-width: 1100px; width: 100%; margin: 0 auto;
        }
        #{{ $uid }} .rj-lb-season-col { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
        #{{ $uid }} .rj-lb-season-col h4 { margin: 0; font: italic 700 clamp(16px, 1.5vw, 21px)/1.3 var(--rj-font-heading, 'Playfair Display', serif); color: {{ $text }}; }
        #{{ $uid }} .rj-lb-season-col p { margin: 0; font: 400 clamp(13px, 1vw, 15px)/1.7 var(--rj-font-body, 'Inter', sans-serif); opacity: .92; }
        #{{ $uid }} .rj-lb-season-divider { width: 1px; background: linear-gradient(to bottom, transparent, {{ $accent }}, transparent); opacity: .5; transform-origin: top; }

        #{{ $uid }}.is-ready :is(.rj-lb-col-left, .rj-lb-col-right) { opacity: 0; transform: translateY(34px); }
        #{{ $uid }}.is-ready .rj-lb-season-divider { transform: scaleY(0); }
        #{{ $uid }}.is-in :is(.rj-lb-col-left, .rj-lb-col-right) { opacity: 1; transform: none; transition: 1s cubic-bezier(.2,.8,.2,1) 1.1s; }
        #{{ $uid }}.is-in .rj-lb-col-right { transition-delay: 1.3s; }
        #{{ $uid }}.is-in .rj-lb-season-divider { transform: none; transition: transform 1.2s ease 1s; }

        /* Düymələr: sol sütunda solda, sağ sütunda sağda; ox sürüşür, alt xətt çəkilir */
        #{{ $uid }} .rj-lb-season-link {
            position: relative; display: inline-flex; align-items: center; gap: 8px; margin-top: auto; padding: 6px 0;
            width: fit-content; color: {{ $accent }}; text-decoration: none;
            font: italic 700 13px/1 var(--rj-font-body, 'Inter', sans-serif); letter-spacing: .04em;
        }
        #{{ $uid }} .rj-lb-col-left .rj-lb-season-link { align-self: flex-start; }
        #{{ $uid }} .rj-lb-col-right .rj-lb-season-link { align-self: flex-end; }
        #{{ $uid }} .rj-lb-season-link::after {
            content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 1.5px; background: currentColor;
            transform: scaleX(.25); transform-origin: left; transition: transform .45s cubic-bezier(.2,.8,.2,1);
        }
        #{{ $uid }} .rj-lb-season-link svg { transition: transform .4s cubic-bezier(.2,1.6,.4,1); }
        #{{ $uid }} .rj-lb-season-link:is(:hover, :focus-visible)::after { transform: scaleX(1); }
        #{{ $uid }} .rj-lb-season-link:is(:hover, :focus-visible) svg { transform: translateX(7px); animation: lbsNudge .9s ease-in-out infinite .4s; }

        @media (max-width: 768px) {
            #{{ $uid }}.rj-lb-season { justify-content: flex-start; }
            #{{ $uid }} .rj-lb-season-headline { max-width: 100%; }
            #{{ $uid }} .rj-lb-season-cols { grid-template-columns: 1fr; gap: 28px; }
            #{{ $uid }} .rj-lb-season-divider { width: 100%; height: 1px; background: linear-gradient(to right, transparent, {{ $accent }}, transparent); }
            #{{ $uid }} .rj-lb-col-right .rj-lb-season-link { align-self: flex-end; }
        }

        @keyframes lbsFloat { 50% { transform: translateY(-12px) rotate(4deg); } }
        @keyframes lbsBreath { 50% { transform: scale(1.03); } }
        @keyframes lbsRise {
            0%   { opacity: 0; transform: translateY(14px) scale(.7, .5); }
            20%  { opacity: .85; }
            60%  { opacity: .45; transform: translateY(-14px) translateX(6px) scale(1.1, 1) rotate(4deg); }
            100% { opacity: 0; transform: translateY(-42px) translateX(-8px) scale(1.7, 1.3) rotate(-8deg); }
        }
        @keyframes lbsRiseB {
            0%   { opacity: 0; transform: translateY(12px) scale(.6, .5); }
            25%  { opacity: .7; }
            100% { opacity: 0; transform: translateY(-46px) translateX(10px) scale(1.9, 1.4) rotate(10deg); }
        }
        @keyframes lbsCrumb { 0% { opacity: 0; transform: translateY(-8px); } 20% { opacity: 1; } 100% { opacity: 0; transform: translateY(34px) rotate(120deg); } }
        @keyframes lbsNudge { 50% { transform: translateX(11px); } }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} * { animation: none !important; transition: none !important; }
            #{{ $uid }}.is-ready :is(.rj-lb-season-deco, .rj-lb-col-left, .rj-lb-col-right, .rj-lb-season-divider, .rj-lb-season-mask > span) { opacity: 1; transform: none; }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;
        root.classList.add('is-ready');
        if (!('IntersectionObserver' in window)) { root.classList.add('is-in'); return; }
        var io = new IntersectionObserver(function (e) {
            if (e[0].isIntersecting) { root.classList.add('is-in'); io.disconnect(); }
        }, { threshold: 0.25 });
        io.observe(root);
    })();
    </script>
</section>