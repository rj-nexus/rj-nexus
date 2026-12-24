@php
    $uid = 'lbabt_' . substr(md5(uniqid('', true)), 0, 8);

    $title        = trim((string) ($settings['title'] ?? 'About'));
    $body         = trim((string) ($settings['body'] ?? ''));
    $bgColor      = $settings['bg_color'] ?? '#faf6f0';
    $textColor    = $settings['text_color'] ?? '#2d2418';
    $lineColor    = $settings['line_color'] ?? '#b05c3a';
    $drawDuration = max(1, min(12, (float) ($settings['draw_duration'] ?? 4)));
@endphp

<section class="rj-lb-abt" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --abt-line: {{ $lineColor }}; --abt-dur: {{ $drawDuration }}s;">
    <div class="rj-lb-abt-inner">
        <div class="rj-lb-abt-copy">
            @if($title !== '')
                <h2 class="rj-lb-abt-title">{{ $title }}</h2>
            @endif
            @if($body !== '')
                <p class="rj-lb-abt-body">{{ $body }}</p>
            @endif
        </div>

        <div class="rj-lb-abt-visual" aria-hidden="true">
            <svg class="rj-lb-abt-art" viewBox="0 0 620 650" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="abt-p abt-ribbon" d="M40 480 C160 540, 280 490, 360 390 C430 302, 510 230, 610 170" />
                <path class="abt-p abt-ribbon" d="M55 508 C175 568, 296 516, 376 414 C446 326, 526 254, 625 194" />
                <path class="abt-p abt-ribbon" d="M40 480 L55 508" />
                <path class="abt-p abt-ribbon" d="M610 170 L625 194" />

                <path class="abt-p abt-face" d="M332 175 C295 190, 268 222, 265 262 C264 282, 238 304, 234 320 C232 330, 246 334, 262 334 C254 342, 246 350, 252 358 C258 364, 270 364, 280 360 C270 372, 268 386, 280 398 C290 408, 310 412, 330 406 C362 396, 392 370, 412 342" />
                <path class="abt-p abt-face" d="M330 406 C320 438, 312 468, 296 498" />
                <path class="abt-p abt-face" d="M412 342 C424 382, 428 432, 442 475 C455 515, 488 542, 550 556" />
                <path class="abt-p abt-face" d="M296 498 C268 514, 248 540, 242 570" />

                <path class="abt-p abt-detail" d="M282 278 C298 268, 318 268, 334 278" />
                <path class="abt-p abt-detail" d="M284 296 C298 304, 316 304, 330 296" />
                <path class="abt-p abt-detail" d="M288 301 L282 308" />
                <path class="abt-p abt-detail" d="M298 304 L295 312" />
                <path class="abt-p abt-detail" d="M308 304 L308 312" />

                <path class="abt-p abt-face" d="M412 342 C416 315, 430 295, 444 282 C450 305, 444 330, 426 355" />

                <path class="abt-p abt-hair" d="M332 175 C372 142, 438 142, 482 178 C532 218, 558 282, 548 352 C538 420, 502 472, 468 518 C448 545, 442 572, 448 598" />
                <path class="abt-p abt-hair" d="M378 162 C438 176, 492 226, 506 298 C520 370, 494 440, 452 494" />
                <path class="abt-p abt-hair" d="M416 152 C478 180, 524 246, 528 322 C532 388, 506 450, 470 502" />
                <path class="abt-p abt-hair" d="M350 190 C392 200, 426 242, 434 300 C442 360, 422 422, 394 468" />

                <path class="abt-p abt-detail" d="M190 220 L210 220" />
                <path class="abt-p abt-detail" d="M200 210 L200 230" />
                <path class="abt-p abt-detail" d="M185 430 L205 430" />
                <path class="abt-p abt-detail" d="M195 420 L195 440" />
            </svg>
        </div>
    </div>

    <style>
        #{{ $uid }}.rj-lb-abt {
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

        #{{ $uid }} .rj-lb-abt-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: clamp(24px, 5vw, 80px);
            align-items: center;
        }

        #{{ $uid }} .rj-lb-abt-copy {
            max-width: 520px;
        }

        #{{ $uid }} .rj-lb-abt-title {
            margin: 0 0 clamp(18px, 2.4vw, 28px);
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-weight: 900;
            font-size: clamp(38px, 5vw, 76px);
            line-height: 1.04;
            letter-spacing: -0.02em;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-abt-body {
            margin: 0;
            font-size: clamp(15px, 1.25vw, 18px);
            line-height: 1.7;
            opacity: 0.86;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-abt-visual {
            position: relative;
            width: 100%;
            display: flex;
            justify-content: flex-end;
            margin-right: calc(clamp(20px, 5vw, 64px) * -1);
        }

        #{{ $uid }} .rj-lb-abt-art {
            width: 100%;
            max-width: 660px;
            height: auto;
            display: block;
            overflow: visible;
        }

        #{{ $uid }} .abt-p {
            stroke: var(--abt-line);
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
            opacity: 0.9;
        }

        #{{ $uid }} .abt-ribbon {
            stroke-width: 1.4;
            opacity: 0.65;
        }

        #{{ $uid }} .abt-face {
            stroke-width: 1.9;
        }

        #{{ $uid }} .abt-hair {
            stroke-width: 1.5;
            opacity: 0.8;
        }

        #{{ $uid }} .abt-detail {
            stroke-width: 1.3;
            opacity: 0.7;
        }

        @media (max-width: 900px) {
            #{{ $uid }} .rj-lb-abt-inner {
                grid-template-columns: 1fr;
                gap: 36px;
            }

            #{{ $uid }} .rj-lb-abt-copy {
                max-width: none;
                order: 1;
            }

            #{{ $uid }} .rj-lb-abt-visual {
                order: 2;
                margin-right: calc(clamp(20px, 5vw, 64px) * -1);
                margin-left: calc(clamp(20px, 5vw, 64px) * -1);
                justify-content: center;
            }

            #{{ $uid }} .rj-lb-abt-art {
                max-width: 520px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .abt-p {
                stroke-dasharray: none !important;
                stroke-dashoffset: 0 !important;
            }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var paths = root.querySelectorAll('.abt-p');
        if (!paths.length) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var duration = Math.max(1000, {{ (int) round($drawDuration * 1000) }});

        var items = [];
        paths.forEach(function (el, idx) {
            var len = 0;
            try {
                len = el.getTotalLength();
            } catch (e) {
                len = 1000;
            }
            if (!len) len = 1000;

            el.style.strokeDasharray = len;
            el.style.strokeDashoffset = reduce ? 0 : len;

            var groupDelay = 0;
            if (el.classList.contains('abt-ribbon')) groupDelay = 0;
            else if (el.classList.contains('abt-hair')) groupDelay = 0.25;
            else if (el.classList.contains('abt-face')) groupDelay = 0.45;
            else groupDelay = 0.7;

            items.push({
                el: el,
                len: len,
                delay: groupDelay * duration + (idx % 4) * 80
            });
        });

        if (reduce) return;

        var started = false;

        function draw() {
            if (started) return;
            started = true;

            var startTime = performance.now();

            function tick(now) {
                var elapsed = now - startTime;
                var done = true;

                items.forEach(function (item) {
                    var t = (elapsed - item.delay) / (duration * 0.55);
                    if (t < 0) {
                        done = false;
                        return;
                    }
                    if (t > 1) t = 1;
                    if (t < 1) done = false;

                    var eased = 1 - Math.pow(1 - t, 3);
                    item.el.style.strokeDashoffset = (item.len * (1 - eased)).toFixed(2);
                });

                if (!done) {
                    requestAnimationFrame(tick);
                }
            }

            requestAnimationFrame(tick);
        }

        if (!('IntersectionObserver' in window)) {
            draw();
            return;
        }

        var io = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) {
                draw();
                io.disconnect();
            }
        }, { threshold: 0.25 });

        io.observe(root);
    })();
    </script>
</section>