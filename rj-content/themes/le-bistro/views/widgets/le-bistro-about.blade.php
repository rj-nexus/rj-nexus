@php
    $uid = 'lbabt_' . substr(md5(uniqid('', true)), 0, 8);

    $hex = function ($key, $default) use ($settings) {
        $v = trim((string) ($settings[$key] ?? ''));
        return preg_match('/^#[0-9a-fA-F]{3,8}$/', $v) ? $v : $default;
    };

    $title        = trim((string) ($settings['title'] ?? 'About'));
    $body         = trim((string) ($settings['body'] ?? ''));
    $bgColor      = $hex('bg_color', '#faf6f0');
    $textColor    = $hex('text_color', '#2d2418');
    $lineColor    = $hex('line_color', '#b05c3a');
    $drawDuration = max(1, min(12, (float) ($settings['draw_duration'] ?? 4)));
@endphp

<section class="rj-lb-abt" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --abt-line: {{ $lineColor }}; --abt-bg: {{ $bgColor }}; --abt-dur: {{ $drawDuration }}s;">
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
            <svg class="rj-lb-abt-art" viewBox="0 80 620 490" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                <path class="abt-p abt-ribbon" style="--d:0.00s" d="M0.0 610.0 C150.0 650.0 330.0 610.0 440.0 525.0 C540.0 455.0 565.0 330.0 525.0 222.0 C492.0 140.0 430.0 92.0 378.0 98.0"/>
                <path class="abt-p abt-ribbon" style="--d:0.16s" d="M0.0 605.8 C150.0 645.8 329.1 606.3 438.8 522.2 C538.5 452.3 563.1 329.1 523.4 222.8 C490.8 142.0 429.5 94.6 378.2 99.2"/>
                <path class="abt-p abt-ribbon" style="--d:0.32s" d="M0.0 601.7 C150.0 641.7 328.2 602.6 437.5 519.3 C536.9 449.6 561.2 328.2 521.8 223.5 C489.5 144.0 429.1 97.2 378.3 100.5"/>
                <path class="abt-p abt-ribbon" style="--d:0.48s" d="M0.0 597.5 C150.0 637.5 327.2 598.9 436.3 516.5 C535.4 446.9 559.2 327.2 520.2 224.3 C488.3 146.0 428.6 99.8 378.5 101.7"/>
                <path class="abt-p abt-ribbon" style="--d:0.64s" d="M0.0 593.4 C150.0 633.4 326.3 595.2 435.1 513.6 C533.8 444.2 557.3 326.3 518.5 225.1 C487.1 148.0 428.2 102.5 378.6 102.9"/>
                <path class="abt-p abt-ribbon" style="--d:0.80s" d="M0.0 589.2 C150.0 629.2 325.4 591.5 433.8 510.8 C532.3 441.5 555.4 325.4 516.9 225.8 C485.8 150.0 427.7 105.1 378.8 104.2"/>
                <path class="abt-p abt-ribbon" style="--d:0.96s" d="M0.0 585.1 C150.0 625.1 324.5 587.8 432.6 507.9 C530.8 438.8 553.5 324.5 515.3 226.6 C484.6 152.0 427.2 107.7 378.9 105.4"/>
                <path class="abt-p abt-ribbon" style="--d:1.12s" d="M0.0 580.9 C150.0 620.9 323.5 584.2 431.4 505.1 C529.2 436.2 551.5 323.5 513.7 227.4 C483.4 154.0 426.8 110.3 379.1 106.6"/>
                <path class="abt-p abt-ribbon" style="--d:1.28s" d="M0.0 576.8 C150.0 616.8 322.6 580.5 430.2 502.2 C527.7 433.5 549.6 322.6 512.1 228.2 C482.2 156.0 426.3 112.9 379.2 107.8"/>
                <path class="abt-p abt-ribbon" style="--d:1.44s" d="M0.0 572.6 C150.0 612.6 321.7 576.8 428.9 499.4 C526.2 430.8 547.7 321.7 510.5 228.9 C480.9 158.0 425.8 115.5 379.4 109.1"/>
                <path class="abt-p abt-ribbon" style="--d:1.60s" d="M0.0 568.5 C150.0 608.5 320.8 573.1 427.7 496.5 C524.6 428.1 545.8 320.8 508.8 229.7 C479.7 160.0 425.4 118.2 379.5 110.3"/>
                <path class="abt-p abt-ribbon" style="--d:1.76s" d="M0.0 564.3 C150.0 604.3 319.8 569.4 426.5 493.7 C523.1 425.4 543.8 319.8 507.2 230.5 C478.5 162.0 424.9 120.8 379.7 111.5"/>
                <path class="abt-p abt-ribbon" style="--d:1.92s" d="M0.0 560.2 C150.0 600.2 318.9 565.7 425.2 490.8 C521.5 422.7 541.9 318.9 505.6 231.2 C477.2 164.0 424.5 123.4 379.8 112.8"/>
                <path class="abt-p abt-ribbon" style="--d:2.08s" d="M0.0 556.0 C150.0 596.0 318.0 562.0 424.0 488.0 C520.0 420.0 540.0 318.0 504.0 232.0 C476.0 166.0 424.0 126.0 380.0 114.0"/>

                <g transform="translate(400 430)">
                    <g class="abt-glass-g">
                        <g transform="translate(-400 -430)">
                            <path class="abt-wine" d="M334 205 C336 268 356 306 400 324 C444 306 464 268 466 205 C436 217 364 217 334 205 Z"/>
                            <path class="abt-p abt-glass" d="M332 140 C326 210 334 292 400 326 C466 292 474 210 468 140"/>
                            <path class="abt-p abt-glass" d="M332 140 C332 126 468 126 468 140 C468 154 332 154 332 140"/>
                            <path class="abt-p abt-glass" d="M400 326 C401 380 399 430 400 474"/>
                            <path class="abt-p abt-glass" d="M340 488 C352 472 448 472 460 488 C448 502 352 502 340 488 Z"/>
                            <path class="abt-p abt-detail" d="M356 488 C380 481 420 481 444 488"/>
                            <path class="abt-p abt-detail abt-surface" d="M334 205 C364 193 436 193 466 205 C436 217 364 217 334 205"/>
                            <path class="abt-p abt-detail abt-shine" d="M348 168 C346 220 352 262 374 292"/>
                            <g class="abt-bubbles">
                                <circle class="abt-bub" style="--r:78px;--t:0s" cx="388" cy="300" r="2.4"/>
                                <circle class="abt-bub" style="--r:60px;--t:.9s" cx="414" cy="282" r="2"/>
                                <circle class="abt-bub" style="--r:88px;--t:1.7s" cx="408" cy="310" r="2.8"/>
                                <circle class="abt-bub" style="--r:48px;--t:2.4s" cx="372" cy="270" r="1.8"/>
                                <circle class="abt-bub" style="--r:68px;--t:.4s" cx="428" cy="292" r="2.2"/>
                                <circle class="abt-bub" style="--r:56px;--t:1.3s" cx="396" cy="278" r="1.6"/>
                            </g>
                        </g>
                    </g>
                </g>

                <g transform="translate(508 150)"><path class="abt-star" style="--t:0s" d="M0 -10 L2.4 -2.4 L10 0 L2.4 2.4 L0 10 L-2.4 2.4 L-10 0 L-2.4 -2.4Z"/></g>
                <g transform="translate(300 214) scale(.75)"><path class="abt-star" style="--t:1.1s" d="M0 -10 L2.4 -2.4 L10 0 L2.4 2.4 L0 10 L-2.4 2.4 L-10 0 L-2.4 -2.4Z"/></g>
                <g transform="translate(440 104) scale(.6)"><path class="abt-star" style="--t:2.2s" d="M0 -10 L2.4 -2.4 L10 0 L2.4 2.4 L0 10 L-2.4 2.4 L-10 0 L-2.4 -2.4Z"/></g>

                <path class="abt-hand-fill" d="M0 548 C80 520 170 490 246 452 C282 434 306 410 336 396 C356 387 380 384 394 392 C402 398 400 408 390 412 C374 418 358 428 346 440 L398 424 C404 430 400 438 390 442 C378 452 362 468 346 482 C330 496 312 508 292 516 C232 532 140 548 60 562 L0 562 Z"/>
                <path class="abt-p abt-hand" d="M0 548 C80 520 170 490 246 452 C282 434 306 410 336 396 C356 387 380 384 394 392"/>
                <path class="abt-p abt-hand" d="M394 392 C402 398 400 408 390 410 C376 412 362 420 350 430 C340 438 332 446 322 454"/>
                <path class="abt-p abt-hand" d="M398 424 C404 430 400 438 390 440 C378 450 362 466 346 480 C330 494 312 506 292 514"/>
                <path class="abt-p abt-hand" d="M300 498 C322 488 344 474 362 458 C376 446 390 434 398 424"/>
                <path class="abt-p abt-hand" d="M60 560 C140 548 232 530 292 514"/>
                <path class="abt-p abt-hand" d="M402 396 C422 392 436 404 433 418 C431 429 420 435 408 431"/>
                <path class="abt-p abt-hand" d="M404 436 C422 434 432 446 428 458 C425 467 414 471 406 467"/>
                <path class="abt-p abt-detail" d="M300 440 C308 432 318 428 328 428"/>
                <path class="abt-p abt-detail" d="M380 389 C386 389 391 392 392 397"/>
                <path class="abt-p abt-detail" d="M168 482 C176 500 176 520 164 536"/>
                <path class="abt-p abt-detail" d="M178 478 C186 496 186 516 174 532"/>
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
            max-width: 680px;
            height: auto;
            display: block;
            overflow: visible;
        }

        #{{ $uid }} .abt-p {
            stroke: var(--abt-line);
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
        }
        #{{ $uid }} .abt-ribbon { --o: .7; stroke-width: 1.1; opacity: var(--o); }
        #{{ $uid }} .abt-glass,
        #{{ $uid }} .abt-hand { stroke-width: 2.1; }
        #{{ $uid }} .abt-detail { stroke-width: 1.5; opacity: .95; }
        #{{ $uid }} .abt-shine { opacity: .6; }

        #{{ $uid }} .abt-hand-fill { fill: var(--abt-bg); stroke: none; }

        #{{ $uid }} .abt-wine {
            fill: var(--abt-line);
            fill-opacity: .3;
            stroke: none;
            opacity: 0;
            transform-box: fill-box;
            transform-origin: 50% 100%;
            transform: scaleY(.15);
            transition: opacity 1s ease, transform 1.5s cubic-bezier(.2, .8, .2, 1);
        }
        #{{ $uid }}.is-lips .abt-wine { opacity: 1; transform: none; }

        #{{ $uid }} .abt-bub {
            fill: none;
            stroke: var(--abt-line);
            stroke-width: 1.2;
            opacity: 0;
        }

        #{{ $uid }} .abt-star {
            fill: var(--abt-line);
            opacity: 0;
            transform-box: fill-box;
            transform-origin: 50% 50%;
        }

        #{{ $uid }} .abt-surface {
            transform-box: fill-box;
            transform-origin: 50% 50%;
        }

        #{{ $uid }}.is-done .abt-ribbon {
            animation: abt-silk-{{ $uid }} 5.2s ease-in-out infinite;
            animation-delay: var(--d, 0s);
        }
        #{{ $uid }}.is-done .rj-lb-abt-art {
            animation: abt-float-{{ $uid }} 8s ease-in-out infinite alternate;
        }
        #{{ $uid }}.is-done .abt-glass-g {
            animation: abt-toast-{{ $uid }} 7s ease-in-out infinite;
        }
        #{{ $uid }}.is-done .abt-surface {
            animation: abt-slosh-{{ $uid }} 7s ease-in-out infinite;
        }
        #{{ $uid }}.is-done .abt-bub {
            animation: abt-bub-{{ $uid }} 3s ease-in infinite;
            animation-delay: var(--t, 0s);
        }
        #{{ $uid }}.is-done .abt-star {
            animation: abt-twinkle-{{ $uid }} 3.6s ease-in-out infinite;
            animation-delay: var(--t, 0s);
        }

        @keyframes abt-silk-{{ $uid }} {
            0%, 100% { opacity: calc(var(--o) * .5); }
            50%      { opacity: var(--o); }
        }
        @keyframes abt-float-{{ $uid }} {
            from { transform: translateY(0); }
            to   { transform: translateY(-7px); }
        }
        @keyframes abt-toast-{{ $uid }} {
            0%, 36%   { transform: rotate(0deg); }
            50%, 60%  { transform: rotate(-9deg); }
            76%       { transform: rotate(3deg); }
            90%, 100% { transform: rotate(0deg); }
        }
        @keyframes abt-slosh-{{ $uid }} {
            0%, 36%   { transform: rotate(0deg) scaleX(1); }
            50%, 60%  { transform: rotate(9deg) scaleX(1.03); }
            76%       { transform: rotate(-4deg) scaleX(1); }
            90%, 100% { transform: rotate(0deg) scaleX(1); }
        }
        @keyframes abt-bub-{{ $uid }} {
            0%   { transform: translateY(0); opacity: 0; }
            20%  { opacity: .9; }
            100% { transform: translateY(calc(var(--r) * -1)); opacity: 0; }
        }
        @keyframes abt-twinkle-{{ $uid }} {
            0%, 100% { transform: scale(0) rotate(0deg); opacity: 0; }
            40%, 60% { transform: scale(1) rotate(45deg); opacity: 1; }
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
                max-width: 560px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .abt-p { stroke-dasharray: none !important; stroke-dashoffset: 0 !important; }
            #{{ $uid }} .abt-wine { opacity: 1; transform: none; transition: none; }
            #{{ $uid }} .abt-star { opacity: 1; }
            #{{ $uid }}.is-done .abt-ribbon,
            #{{ $uid }}.is-done .rj-lb-abt-art,
            #{{ $uid }}.is-done .abt-glass-g,
            #{{ $uid }}.is-done .abt-surface,
            #{{ $uid }}.is-done .abt-bub,
            #{{ $uid }}.is-done .abt-star { animation: none; }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var total = Math.max(1000, {{ (int) round($drawDuration * 1000) }});

        var plan = {
            ribbon: { from: 0.00, to: 0.60, span: 0.40, ease: 'sine' },
            glass:  { from: 0.20, to: 0.62, span: 0.34, ease: 'cubic' },
            hand:   { from: 0.42, to: 0.82, span: 0.30, ease: 'cubic' },
            detail: { from: 0.66, to: 0.98, span: 0.18, ease: 'cubic' }
        };
        var wineAt = 0.8;

        function easeSine(t)  { return 0.5 - Math.cos(Math.PI * t) / 2; }
        function easeCubic(t) { return 1 - Math.pow(1 - t, 3); }

        var groups = { ribbon: [], glass: [], hand: [], detail: [] };
        root.querySelectorAll('.abt-p').forEach(function (el) {
            var key = el.classList.contains('abt-ribbon') ? 'ribbon'
                    : el.classList.contains('abt-glass')  ? 'glass'
                    : el.classList.contains('abt-hand')   ? 'hand' : 'detail';
            groups[key].push(el);
        });

        var items = [];
        Object.keys(groups).forEach(function (key) {
            var list = groups[key], cfg = plan[key];
            list.forEach(function (el, i) {
                var len = 0;
                try { len = el.getTotalLength(); } catch (e) { len = 0; }
                if (!len) len = 1000;

                var k = list.length > 1 ? i / (list.length - 1) : 0;
                var start = cfg.from + (cfg.to - cfg.from - cfg.span) * k;
                items.push({
                    el: el,
                    len: len,
                    start: Math.max(0, start) * total,
                    dur: cfg.span * total,
                    ease: cfg.ease === 'sine' ? easeSine : easeCubic
                });

                el.style.strokeDasharray = len;
                el.style.strokeDashoffset = reduce ? 0 : len;
            });
        });

        function finish() {
            items.forEach(function (it) {
                it.el.style.strokeDasharray = 'none';
                it.el.style.strokeDashoffset = 0;
            });
            root.classList.add('is-lips', 'is-done');
        }

        if (reduce) { finish(); return; }

        var started = false;

        function run() {
            if (started) return;
            started = true;
            var t0 = performance.now();

            function tick(now) {
                var elapsed = now - t0;
                var allDone = true;

                for (var i = 0; i < items.length; i++) {
                    var it = items[i];
                    var t = (elapsed - it.start) / it.dur;
                    if (t < 1) allDone = false;
                    if (t <= 0) continue;
                    if (t > 1) t = 1;
                    it.el.style.strokeDashoffset = (it.len * (1 - it.ease(t))).toFixed(2);
                }

                if (elapsed >= wineAt * total) root.classList.add('is-lips');

                if (allDone) { finish(); return; }
                requestAnimationFrame(tick);
            }

            requestAnimationFrame(tick);
        }

        if (!('IntersectionObserver' in window)) { run(); return; }

        var io = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) { run(); io.disconnect(); }
        }, { threshold: 0.25 });

        io.observe(root);
    })();
    </script>
</section>