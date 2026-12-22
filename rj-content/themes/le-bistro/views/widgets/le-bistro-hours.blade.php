@php
    $uid = 'lbhours_' . substr(md5(uniqid('', true)), 0, 8);

    $ghost   = trim((string) ($settings['ghost_title'] ?? 'BRUNCH'));
    $format  = ($settings['display_format'] ?? '12') === '24' ? '24' : '12';
    $hours   = $format === '24'
        ? trim((string) ($settings['hours_24'] ?? '09:00 – 14:00'))
        : trim((string) ($settings['hours_12'] ?? '9am – 2pm'));

    $lHeading = trim((string) ($settings['left_heading'] ?? ''));
    $rText    = trim((string) ($settings['right_text'] ?? ''));
    $rHigh    = trim((string) ($settings['right_highlight'] ?? ''));
    $rSub     = trim((string) ($settings['right_sub'] ?? ''));
    $linkText = trim((string) ($settings['link_text'] ?? ''));
    $linkUrl  = trim((string) ($settings['link_url'] ?? '#')) ?: '#';

    $bg         = $settings['bg_color']     ?? '#faf6f0';
    $ghostColor = $settings['ghost_color']  ?? '#e8d5c4';
    $scriptColor= $settings['script_color'] ?? '#b05c3a';
    $textColor  = $settings['text_color']   ?? '#2d2418';
    $animate    = !empty($settings['animate']);
@endphp

<section class="rj-lb-hours" id="{{ $uid }}" style="background: {{ $bg }}; color: {{ $textColor }};">

    {{-- Faint decorative line art --}}
    <svg class="rj-lb-hours-lines" viewBox="0 0 1200 700" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 120 C 200 80, 400 160, 600 120 S 1000 80, 1200 140"
              fill="none" stroke="{{ $ghostColor }}" stroke-width="1.5" opacity="0.5"/>
        <path d="M0 580 C 250 620, 500 540, 750 600 S 1050 640, 1200 580"
              fill="none" stroke="{{ $ghostColor }}" stroke-width="1.5" opacity="0.4"/>
        <circle cx="1140" cy="90" r="34" fill="none" stroke="{{ $ghostColor }}" stroke-width="1.5" opacity="0.5"/>
        <circle cx="60" cy="640" r="18" fill="none" stroke="{{ $scriptColor }}" stroke-width="1.5" opacity="0.35"/>
    </svg>

    {{-- Ghost headline --}}
    @if($ghost !== '')
        <div class="rj-lb-hours-ghost" data-type>{{ $ghost }}</div>
    @endif

    {{-- Big script hours --}}
    @if($hours !== '')
        <div class="rj-lb-hours-script" data-type>{{ $hours }}</div>
    @endif

    {{-- Two column story --}}
    @if($lHeading || $rText || $rHigh || $rSub || $linkText)
        <div class="rj-lb-hours-cols">
            @if($lHeading !== '')
                <div class="rj-lb-hours-col rj-lb-hours-left">
                    <h4 data-type>{{ $lHeading }}</h4>
                </div>
            @endif

            <div class="rj-lb-hours-col rj-lb-hours-right">
                @if($rText !== '')
                    <p class="rj-lb-hours-lead" data-type>{{ $rText }}</p>
                @endif
                @if($rHigh !== '')
                    <p class="rj-lb-hours-high" data-type>{{ $rHigh }}</p>
                @endif
                @if($rSub !== '')
                    <p class="rj-lb-hours-sub" data-type>{{ $rSub }}</p>
                @endif
                @if($linkText !== '')
                    <a href="{{ $linkUrl }}" class="rj-lb-hours-link" data-fade>
                        <span>{{ $linkText }}</span>
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                @endif
            </div>
        </div>
    @endif

    @if($animate)
    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var targets = Array.prototype.slice.call(root.querySelectorAll('[data-type], [data-fade]'));

        if (reduce) {
            targets.forEach(function (el) { el.style.opacity = 1; });
            return;
        }

        targets.forEach(function (el) {
            if (el.hasAttribute('data-type')) {
                el.dataset.full = el.textContent;
                el.textContent = '';
            }
            el.style.opacity = el.hasAttribute('data-fade') ? 0 : el.style.opacity;
        });

        function typeEl(el, done) {
            var full = el.dataset.full || '';
            var i = 0;
            var speed = full.length > 40 ? 22 : 45; // longer text types faster per char
            function step() {
                el.textContent = full.slice(0, ++i);
                if (i < full.length) {
                    setTimeout(step, speed);
                } else {
                    done();
                }
            }
            step();
        }

        function fadeEl(el, done) {
            el.style.transition = 'opacity .8s ease';
            el.style.opacity = 1;
            setTimeout(done, 500);
        }

        function runAll() {
            var idx = 0;
            function next() {
                if (idx >= targets.length) return;
                var el = targets[idx++];
                if (el.hasAttribute('data-type')) {
                    typeEl(el, next);
                } else {
                    fadeEl(el, next);
                }
            }
            next();
        }

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) {
                        io.unobserve(e.target);
                        runAll();
                    }
                });
            }, { threshold: 0.25 });
            io.observe(root);
        } else {
            runAll();
        }
    })();
    </script>
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Archivo:wght@600;800;900&display=swap');

        #{{ $uid }}.rj-lb-hours {
            position: relative;
            width: 100%;
            padding: clamp(56px, 9vh, 120px) clamp(20px, 5vw, 64px) clamp(56px, 9vh, 120px);
            overflow: hidden;
            box-sizing: border-box;
            text-align: center;
        }

        #{{ $uid }} .rj-lb-hours-lines {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        /* Ghost headline — huge, faded, arxa planda */
        #{{ $uid }} .rj-lb-hours-ghost {
            position: relative;
            z-index: 1;
            font-family: 'Archivo', sans-serif;
            font-weight: 900;
            font-size: clamp(64px, 13vw, 200px);
            line-height: 0.95;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            color: {{ $ghostColor }};
            margin-bottom: clamp(-10px, -1vw, 0px);
            min-height: 1em;
        }

        /* Script hours — böyük əlyazma */
        #{{ $uid }} .rj-lb-hours-script {
            position: relative;
            z-index: 2;
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(48px, 10vw, 150px);
            line-height: 1.1;
            color: {{ $scriptColor }};
            margin: clamp(8px, 2vh, 28px) auto clamp(36px, 6vh, 72px);
            min-height: 1.1em;
        }

        /* Two columns */
        #{{ $uid }} .rj-lb-hours-cols {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: clamp(24px, 6vw, 90px);
            max-width: 1000px;
            margin: 0 auto;
            text-align: start;
            align-items: start;
        }

        #{{ $uid }} .rj-lb-hours-left h4 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(15px, 1.4vw, 19px);
            font-weight: 700;
            font-style: italic;
            line-height: 1.5;
            margin: 0;
            color: {{ $textColor }};
            min-height: 1.5em;
        }

        #{{ $uid }} .rj-lb-hours-right {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        #{{ $uid }} .rj-lb-hours-lead {
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: clamp(12px, 1vw, 14px);
            line-height: 1.7;
            margin: 0;
            opacity: .85;
            min-height: 1.7em;
        }

        #{{ $uid }} .rj-lb-hours-high {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(12px, 1vw, 14px);
            font-weight: 700;
            font-style: italic;
            margin: 6px 0 0;
            min-height: 1.4em;
        }

        #{{ $uid }} .rj-lb-hours-sub {
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: clamp(12px, 1vw, 14px);
            line-height: 1.7;
            margin: 0;
            opacity: .85;
            min-height: 1.7em;
        }

        #{{ $uid }} .rj-lb-hours-link {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 14px;
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: 12px;
            font-weight: 700;
            font-style: italic;
            letter-spacing: .04em;
            color: {{ $textColor }};
            text-decoration: none;
            width: 100%;
            transition: gap .25s ease, color .2s ease;
        }
        #{{ $uid }} .rj-lb-hours-link:hover { gap: 14px; color: {{ $scriptColor }}; }

        /* Blinking caret while typing */
        #{{ $uid }} .rj-lb-hours-ghost:empty::after,
        #{{ $uid }} .rj-lb-hours-script:empty::after {
            content: "";
            display: inline-block;
            width: 3px;
            height: .8em;
            background: {{ $scriptColor }};
            vertical-align: baseline;
            animation: rj-lb-caret 1s steps(2) infinite;
        }

        @keyframes rj-lb-caret {
            50% { opacity: 0; }
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-hours-cols {
                grid-template-columns: 1fr;
                gap: 28px;
            }
            #{{ $uid }} .rj-lb-hours-link { justify-content: flex-start; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-hours-ghost:empty::after,
            #{{ $uid }} .rj-lb-hours-script:empty::after { animation: none; }
        }
    </style>
</section>