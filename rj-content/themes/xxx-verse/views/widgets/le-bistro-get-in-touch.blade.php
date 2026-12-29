@php
    $uid = 'lbgit_' . substr(md5(uniqid('', true)), 0, 8);

    // Plain color values only (hex / named / rgb(a) / hsl(a)), so nothing can break out of the style attribute.
    $safeColor = function ($v, $fallback) {
        $v = trim((string) $v);

        return preg_match('/^(#[0-9a-f]{3,8}|[a-z]+|(rgb|hsl)a?\([0-9\s.,%\/-]+\))$/i', $v) ? $v : $fallback;
    };

    $title       = trim((string) ($settings['title'] ?? 'Get in Touch'));
    $body        = trim((string) ($settings['body'] ?? ''));
    $buttonText  = trim((string) ($settings['button_text'] ?? 'Contact Us'));
    $buttonUrl   = trim((string) ($settings['button_url'] ?? '/contact'));
    if ($buttonUrl === '' || preg_match('#^\s*(javascript|data|vbscript):#i', $buttonUrl)) {
        $buttonUrl = '#';
    }

    $bgColor     = $safeColor($settings['bg_color'] ?? '', '#f5efe3');
    $textColor   = $safeColor($settings['text_color'] ?? '', '#1a1a1a');
    $accentColor = $safeColor($settings['accent_color'] ?? '', '#b05c3a');
    $wineColor   = $safeColor($settings['wine_color'] ?? '', '#6b1024');

    // Wavy liquid surface used inside the button (colored with the wine color).
    $waveUri = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 14' preserveAspectRatio='none'%3E%3Cpath d='M0 7 Q12.5 0 25 7 T50 7 T75 7 T100 7 V14 H0 Z' fill='" . rawurlencode($wineColor) . "'/%3E%3C/svg%3E";

    $bottleOutline = 'M43 10 H57 V20 H54 V68 C54 82 76 88 76 112 V244 A8 8 0 0 1 68 252 H28 A8 8 0 0 1 20 244 V112 C20 88 46 82 46 68 V20 H43 Z';
@endphp

<section class="rj-lb-git" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --wine: {{ $wineColor }}; --accent: {{ $accentColor }};">
    <script>document.currentScript.parentNode.classList.add('anim');</script>

    <div class="rj-lb-git-container">
        @if($title !== '')
            <h2 class="rj-lb-git-title">{{ $title }}</h2>
        @endif

        @if($body !== '')
            <p class="rj-lb-git-body">{{ $body }}</p>
        @endif

        @if($buttonText !== '')
            <div class="rj-lb-git-stage">

                {{-- Pouring layer: bottle + stream + splash (appears when the cursor gets close to the button) --}}
                <div class="rj-lb-git-pour" aria-hidden="true">
                    <div class="rj-lb-git-bottle">
                        <svg viewBox="0 0 100 280" width="100" height="280" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <path class="b-fill" d="{{ $bottleOutline }}" stroke="none"/>
                            <path class="b-line" pathLength="1" d="{{ $bottleOutline }}"/>
                            <path class="b-line" pathLength="1" d="M20 150 H76"/>
                            <path class="b-line" pathLength="1" d="M20 206 H76"/>
                            <circle class="b-line" pathLength="1" cx="48" cy="178" r="9"/>
                        </svg>
                    </div>
                    <div class="rj-lb-git-stream"></div>
                    <div class="rj-lb-git-splash"><i></i><i></i><i></i><i></i><i></i><i></i></div>
                </div>

                <div class="rj-lb-git-row">
                    {{-- Thin line wine glass --}}
                    <svg class="rj-lb-git-glass" viewBox="0 -14 80 122" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path class="draw" pathLength="1" style="--dl: .2s" d="M8 14 H72 C72 44 58 58 40 58 C22 58 8 44 8 14 Z"/>
                        <path class="draw" pathLength="1" style="--dl: .9s" d="M40 58 V104"/>
                        <path class="draw" pathLength="1" style="--dl: 1.2s" d="M22 104 H58"/>
                        <circle class="draw bub b1" pathLength="1" style="--dl: 1.5s" cx="56" cy="3" r="2.6"/>
                        <circle class="draw bub b2" pathLength="1" style="--dl: 1.7s" cx="65" cy="-6" r="2"/>
                        <circle class="draw bub b3" pathLength="1" style="--dl: 1.9s" cx="49" cy="-8" r="1.6"/>
                    </svg>

                    <a href="{{ $buttonUrl }}" class="rj-lb-git-btn" style="background-color: {{ $accentColor }};">
                        <span class="liquid" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
                        <span class="label">{{ $buttonText }}</span>
                        <svg class="arrow" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </a>

                    {{-- Thin line grape bunch with a vine leaf, hanging from the counter line --}}
                    <svg class="rj-lb-git-grapes" viewBox="0 0 110 150" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path class="draw" pathLength="1" style="--dl: .6s" d="M60 44 C54 36 54 24 60 16 L67 23 L72 10 L80 21 L90 14 C92 28 86 40 76 44"/>
                        <path class="draw" pathLength="1" style="--dl: .9s" d="M52 44 V50"/>
                        <circle class="draw" pathLength="1" style="--dl: 1.0s" cx="22" cy="59" r="9"/>
                        <circle class="draw" pathLength="1" style="--dl: 1.1s" cx="42" cy="59" r="9"/>
                        <circle class="draw" pathLength="1" style="--dl: 1.2s" cx="62" cy="59" r="9"/>
                        <circle class="draw" pathLength="1" style="--dl: 1.3s" cx="82" cy="59" r="9"/>
                        <circle class="draw" pathLength="1" style="--dl: 1.4s" cx="32" cy="78" r="9"/>
                        <circle class="draw" pathLength="1" style="--dl: 1.5s" cx="52" cy="78" r="9"/>
                        <circle class="draw" pathLength="1" style="--dl: 1.6s" cx="72" cy="78" r="9"/>
                        <circle class="draw" pathLength="1" style="--dl: 1.7s" cx="42" cy="97" r="9"/>
                        <circle class="draw" pathLength="1" style="--dl: 1.8s" cx="62" cy="97" r="9"/>
                        <circle class="draw" pathLength="1" style="--dl: 1.9s" cx="52" cy="116" r="9"/>
                    </svg>
                </div>
            </div>
        @endif
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-git {
            position: relative;
            width: 100%;
            box-sizing: border-box;
            padding: clamp(56px, 8vw, 120px) clamp(20px, 5vw, 64px) clamp(40px, 5vw, 72px);
            font-family: 'Inter', var(--rj-font-body, sans-serif);
            overflow: hidden;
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
            margin: 0;
            font-size: clamp(15px, 1.2vw, 18px);
            line-height: 1.7;
            opacity: 0.85;
            max-width: 680px;
        }

        /* ===== Stage: room above the button for the bottle, room below the line for the grapes ===== */
        #{{ $uid }} .rj-lb-git-stage {
            --bs: .62;                       /* bottle scale */
            position: relative;
            width: 100%;
            display: flex;
            justify-content: center;
            padding-top: 214px;
            padding-bottom: 112px;
        }

        #{{ $uid }} .rj-lb-git-row {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: clamp(18px, 3vw, 38px);
        }

        /* the "bar counter" line the button, glass and grapes stand on */
        #{{ $uid }} .rj-lb-git-row::after {
            --lw: min(820px, calc(100vw - 40px));
            content: "";
            position: absolute;
            left: 50%;
            bottom: -9px;
            width: var(--lw);
            margin-left: calc(var(--lw) / -2);
            height: 1.6px;
            background: linear-gradient(90deg, transparent 0%, var(--wine) 14%, var(--wine) 86%, transparent 100%);
            opacity: .85;
            transform-origin: 0 50%;
            pointer-events: none;
        }

        /* ===== Thin line decorations ===== */
        #{{ $uid }} .rj-lb-git-glass,
        #{{ $uid }} .rj-lb-git-grapes {
            flex: 0 0 auto;
            color: var(--wine);
            opacity: .9;
            overflow: visible;
        }

        #{{ $uid }} .rj-lb-git-glass {
            width: 71px;
            height: 108px;
            margin-bottom: -12px;
        }

        #{{ $uid }} .rj-lb-git-grapes {
            width: 88px;
            height: 120px;
            margin-bottom: -94px;
        }

        #{{ $uid }}.anim .draw {
            stroke-dasharray: 1;
            stroke-dashoffset: 1;
            transition: stroke-dashoffset 1.6s ease var(--dl, 0s);
        }

        #{{ $uid }}.anim .rj-lb-git-stage.is-in .draw { stroke-dashoffset: 0; }

        #{{ $uid }}.anim .rj-lb-git-row::after {
            transform: scaleX(0);
            transition: transform 2s cubic-bezier(.22, 1, .36, 1) .1s;
        }

        #{{ $uid }}.anim .rj-lb-git-stage.is-in .rj-lb-git-row::after { transform: scaleX(1); }

        @keyframes {{ $uid }}-bub {
            0%, 100% { transform: translateY(0); opacity: 1; }
            50% { transform: translateY(-4px); opacity: .6; }
        }

        #{{ $uid }} .bub { animation: {{ $uid }}-bub 3.2s ease-in-out infinite; }
        #{{ $uid }} .bub.b2 { animation-delay: -1.1s; }
        #{{ $uid }} .bub.b3 { animation-delay: -2.2s; }

        /* ===== Button ===== */
        #{{ $uid }} .rj-lb-git-btn {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            border-radius: 999px;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            transition: transform 0.25s ease, box-shadow 0.4s ease;
            -webkit-tap-highlight-color: transparent;
        }

        #{{ $uid }} .rj-lb-git-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
        }

        #{{ $uid }} .rj-lb-git-btn:focus-visible {
            outline: 2px solid var(--wine);
            outline-offset: 4px;
        }

        #{{ $uid }} .rj-lb-git-btn .label,
        #{{ $uid }} .rj-lb-git-btn .arrow {
            position: relative;
            z-index: 2;
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.25);
        }

        #{{ $uid }} .rj-lb-git-btn .arrow {
            transition: transform 0.25s ease;
        }

        #{{ $uid }} .rj-lb-git-btn:hover .arrow {
            transform: translateX(4px);
        }

        /* Wine inside the button */
        #{{ $uid }} .rj-lb-git-btn .liquid {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: var(--wine);
            transform: translateY(calc(100% + 16px));
            transition: transform 2.4s cubic-bezier(.45, .05, .35, 1);
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-git-btn .liquid::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: -13px;
            height: 14px;
            background: url("{!! $waveUri !!}") repeat-x;
            background-size: 100px 14px;
            animation: {{ $uid }}-wave 1.3s linear infinite;
        }

        @keyframes {{ $uid }}-wave { to { background-position-x: 100px; } }

        #{{ $uid }} .rj-lb-git-btn .liquid i {
            position: absolute;
            bottom: -8px;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.55);
            opacity: 0;
        }

        #{{ $uid }} .rj-lb-git-btn .liquid i:nth-child(1) { left: 9%;  --s: 1;   --t: 2.4s; --o: .0s; }
        #{{ $uid }} .rj-lb-git-btn .liquid i:nth-child(2) { left: 22%; --s: .7;  --t: 2.9s; --o: .7s; }
        #{{ $uid }} .rj-lb-git-btn .liquid i:nth-child(3) { left: 36%; --s: 1.2; --t: 2.2s; --o: 1.3s; }
        #{{ $uid }} .rj-lb-git-btn .liquid i:nth-child(4) { left: 51%; --s: .8;  --t: 3.1s; --o: .3s; }
        #{{ $uid }} .rj-lb-git-btn .liquid i:nth-child(5) { left: 65%; --s: 1;   --t: 2.6s; --o: 1.0s; }
        #{{ $uid }} .rj-lb-git-btn .liquid i:nth-child(6) { left: 78%; --s: .7;  --t: 2.8s; --o: 1.7s; }
        #{{ $uid }} .rj-lb-git-btn .liquid i:nth-child(7) { left: 90%; --s: 1.1; --t: 2.3s; --o: .5s; }

        @keyframes {{ $uid }}-rise {
            0% { transform: translateY(0) scale(var(--s, 1)); opacity: 0; }
            15% { opacity: .9; }
            100% { transform: translateY(-62px) scale(var(--s, 1)); opacity: 0; }
        }

        /* ===== Pouring layer ===== */
        #{{ $uid }} .rj-lb-git-pour {
            display: none;
            position: absolute;
            inset: 0;
            z-index: 2;
            pointer-events: none;
        }

        #{{ $uid }}.anim .rj-lb-git-pour { display: block; }

        #{{ $uid }} .rj-lb-git-bottle {
            position: absolute;
            left: calc(var(--cx, 50%) - 50px);
            top: calc(var(--mouth, 0px) - 10px);
            width: 100px;
            height: 280px;
            color: var(--wine);
            opacity: 0;
            transform-origin: 50px 10px;       /* the bottle pivots around its mouth */
            transform: translate(130px, -26px) rotate(-26deg) scale(var(--bs));
            transition: transform .9s cubic-bezier(.5, 0, .3, 1), opacity .45s ease .25s;
        }

        #{{ $uid }} .rj-lb-git-bottle svg { display: block; overflow: visible; }

        #{{ $uid }} .rj-lb-git-bottle .b-line {
            stroke-dasharray: 1;
            stroke-dashoffset: 1;
            transition: stroke-dashoffset .7s ease;
        }

        #{{ $uid }} .rj-lb-git-bottle .b-fill {
            fill: var(--wine);
            fill-opacity: .13;
            opacity: 0;
            transition: opacity .5s ease;
        }

        #{{ $uid }} .rj-lb-git-stream {
            position: absolute;
            left: calc(var(--cx, 50%) - 1.75px);
            top: calc(var(--mouth, 0px) + 8px);
            width: 3.5px;
            height: var(--sl, 88px);
            border-radius: 0 0 3px 3px;
            background: var(--wine);
            transform: scaleY(0);
            transform-origin: 50% 0;
            transition: transform .3s ease-in;
        }

        #{{ $uid }} .rj-lb-git-stream::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: repeating-linear-gradient(to bottom, rgba(255, 255, 255, 0.4) 0 6px, rgba(255, 255, 255, 0) 6px 15px);
            background-size: 100% 15px;
            animation: {{ $uid }}-flow .55s linear infinite;
        }

        @keyframes {{ $uid }}-flow { to { background-position-y: 15px; } }

        #{{ $uid }} .rj-lb-git-splash {
            position: absolute;
            left: var(--cx, 50%);
            top: var(--bt, 0px);
            width: 0;
            height: 0;
        }

        #{{ $uid }} .rj-lb-git-splash i {
            position: absolute;
            left: -2.5px;
            top: -3px;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--wine);
            opacity: 0;
        }

        #{{ $uid }} .rj-lb-git-splash i:nth-child(1) { --dx: -26px; --up: -16px; --k: 0; }
        #{{ $uid }} .rj-lb-git-splash i:nth-child(2) { --dx: 24px;  --up: -20px; --k: 1; }
        #{{ $uid }} .rj-lb-git-splash i:nth-child(3) { --dx: -14px; --up: -26px; --k: 2; }
        #{{ $uid }} .rj-lb-git-splash i:nth-child(4) { --dx: 12px;  --up: -24px; --k: 3; }
        #{{ $uid }} .rj-lb-git-splash i:nth-child(5) { --dx: -36px; --up: -9px;  --k: 4; }
        #{{ $uid }} .rj-lb-git-splash i:nth-child(6) { --dx: 34px;  --up: -11px; --k: 5; }

        @keyframes {{ $uid }}-splash {
            0%   { opacity: 0; transform: translate(0, 0); }
            12%  { opacity: 1; }
            45%  { transform: translate(calc(var(--dx) * .6), var(--up)); }
            100% { opacity: 0; transform: translate(var(--dx), 6px); }
        }

        @keyframes {{ $uid }}-rock {
            0%, 100% { transform: rotate(-118deg) scale(var(--bs)); }
            50% { transform: rotate(-121deg) scale(var(--bs)); }
        }

        @keyframes {{ $uid }}-glug {
            0% { transform: none; }
            40% { transform: scale(1.03, .95); }
            100% { transform: none; }
        }

        /* ===== Pouring state (cursor is near / button focused / scrolled into view on touch) ===== */
        #{{ $uid }} .rj-lb-git-stage.is-pouring .rj-lb-git-bottle {
            opacity: 1;
            transform: rotate(-118deg) scale(var(--bs));
            transition: transform 1.25s cubic-bezier(.34, 1.25, .5, 1) .4s, opacity .4s ease;
            animation: {{ $uid }}-rock 3.2s ease-in-out 1.8s infinite;
        }

        #{{ $uid }} .rj-lb-git-stage.is-pouring .rj-lb-git-bottle .b-line {
            stroke-dashoffset: 0;
            transition: stroke-dashoffset 1s ease .05s;
        }

        #{{ $uid }} .rj-lb-git-stage.is-pouring .rj-lb-git-bottle .b-fill {
            opacity: 1;
            transition: opacity .6s ease .6s;
        }

        #{{ $uid }} .rj-lb-git-stage.is-pouring .rj-lb-git-stream {
            transform: scaleY(1);
            transition: transform .55s cubic-bezier(.4, 0, .6, 1) 1.6s;
        }

        #{{ $uid }} .rj-lb-git-stage.is-pouring .rj-lb-git-splash i {
            animation: {{ $uid }}-splash .85s ease-out infinite;
            animation-delay: calc(2.15s + var(--k) * .12s);
        }

        #{{ $uid }} .rj-lb-git-stage.is-pouring .rj-lb-git-btn .liquid {
            transform: translateY(0);
            transition: transform 3.2s cubic-bezier(.4, .1, .3, 1) 1.75s;
        }

        #{{ $uid }} .rj-lb-git-stage.is-pouring .rj-lb-git-btn .liquid i {
            animation: {{ $uid }}-rise var(--t, 2.5s) linear infinite;
            animation-delay: calc(2.6s + var(--o, 0s));
        }

        #{{ $uid }} .rj-lb-git-stage.is-pouring .rj-lb-git-btn {
            animation: {{ $uid }}-glug .5s ease 1.95s;
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.22);
        }

        /* ===== Responsive ===== */
        @media (max-width: 560px) {
            #{{ $uid }} .rj-lb-git-stage {
                --bs: .5;
                padding-top: 176px;
                padding-bottom: 36px;
            }

            #{{ $uid }} .rj-lb-git-glass,
            #{{ $uid }} .rj-lb-git-grapes { display: none; }

            #{{ $uid }} .rj-lb-git-btn { padding: 14px 26px; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-git-pour { display: none !important; }

            #{{ $uid }} .rj-lb-git-btn,
            #{{ $uid }} .rj-lb-git-btn .arrow { transition: none !important; }

            #{{ $uid }}.anim .draw { stroke-dashoffset: 0 !important; transition: none !important; }
            #{{ $uid }}.anim .rj-lb-git-row::after { transform: none !important; transition: none !important; }
            #{{ $uid }} .bub { animation: none !important; }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var stage = root.querySelector('.rj-lb-git-stage');
        var row = root.querySelector('.rj-lb-git-row');
        var btn = root.querySelector('.rj-lb-git-btn');
        if (!stage || !row || !btn) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        var NEAR = 170;   // px from the button where the bottle shows up
        var FAR = 250;    // px where it leaves again (a bigger number avoids flicker)

        var pouring = false, visible = false, raf = 0, px = -9999, py = -9999;

        // Place the bottle mouth, the stream and the splash right above the button.
        function layout() {
            var stream = window.innerWidth < 560 ? 78 : 96;
            var cx = row.offsetLeft + btn.offsetLeft + btn.offsetWidth / 2;
            var top = row.offsetTop + btn.offsetTop;

            stage.style.setProperty('--cx', cx + 'px');
            stage.style.setProperty('--bt', top + 'px');
            stage.style.setProperty('--mouth', (top - stream) + 'px');
            stage.style.setProperty('--sl', (stream - 8) + 'px');
        }

        function setPouring(v) {
            if (reduce || v === pouring) return;
            pouring = v;
            stage.classList.toggle('is-pouring', v);
        }

        function distance(x, y) {
            var r = btn.getBoundingClientRect();
            var dx = Math.max(r.left - x, 0, x - r.right);
            var dy = Math.max(r.top - y, 0, y - r.bottom);
            return Math.sqrt(dx * dx + dy * dy);
        }

        function check() {
            raf = 0;
            if (!visible) return;

            var d = distance(px, py);

            if (!pouring && d < NEAR) setPouring(true);
            else if (pouring && d > FAR) setPouring(false);
        }

        if (canHover) {
            window.addEventListener('pointermove', function (e) {
                if (e.pointerType === 'touch') return;
                px = e.clientX;
                py = e.clientY;
                if (!raf) raf = requestAnimationFrame(check);
            }, { passive: true });

            document.addEventListener('mouseleave', function () { setPouring(false); });
            window.addEventListener('blur', function () { setPouring(false); });
        }

        // Keyboard users get the pour on focus.
        btn.addEventListener('focus', function () {
            try {
                if (btn.matches(':focus-visible')) setPouring(true);
            } catch (e) {}
        });
        btn.addEventListener('blur', function () { setPouring(false); });

        // Scroll-in: lines draw themselves. On touch screens (no hover) the bottle pours once the section is in view.
        var autoTimer = 0;

        function onVisible(on) {
            visible = on;

            if (on) {
                stage.classList.add('is-in');

                if (!canHover) {
                    clearTimeout(autoTimer);
                    autoTimer = setTimeout(function () { if (visible) setPouring(true); }, 700);
                }
            } else {
                clearTimeout(autoTimer);
                setPouring(false);
            }
        }

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                entries.forEach(function (en) { onVisible(en.isIntersecting); });
            }, { threshold: 0.3 }).observe(stage);
        } else {
            onVisible(true);
        }

        layout();

        var rt = 0;
        window.addEventListener('resize', function () {
            clearTimeout(rt);
            rt = setTimeout(layout, 100);
        });
        window.addEventListener('load', layout);

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(layout);
        }
    })();
    </script>
</section>