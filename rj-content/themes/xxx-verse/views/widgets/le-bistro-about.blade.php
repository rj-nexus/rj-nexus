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
            <svg class="rj-lb-abt-art" viewBox="160 -70 720 900" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                <path class="abt-p abt-ribbon" style="--d:0.00s" d="M160 776 L200 800 C300 860 520 800 700 640 C860 490 900 280 840 130 C790 10 640 -45 480 -30"/>
                <path class="abt-p abt-ribbon" style="--d:0.18s" d="M160 770 L200 794 C300 854 518 794 696 635 C855 487 895 281 835 134 C786 15 638 -39 479 -25"/>
                <path class="abt-p abt-ribbon" style="--d:0.36s" d="M160 763 L200 787 C300 847 516 787 693 631 C849 485 889 282 831 137 C783 21 636 -33 478 -19"/>
                <path class="abt-p abt-ribbon" style="--d:0.54s" d="M160 757 L200 781 C300 841 515 781 689 626 C844 482 884 283 826 141 C779 26 635 -27 477 -14"/>
                <path class="abt-p abt-ribbon" style="--d:0.72s" d="M160 751 L200 775 C300 835 513 775 685 622 C838 479 878 284 822 145 C775 32 633 -21 476 -8"/>
                <path class="abt-p abt-ribbon" style="--d:0.90s" d="M160 744 L200 768 C300 828 511 768 682 617 C833 476 873 285 817 148 C772 37 631 -15 475 -3"/>
                <path class="abt-p abt-ribbon" style="--d:1.08s" d="M160 738 L200 762 C300 822 509 762 678 613 C827 474 867 285 813 152 C768 43 629 -10 475 3"/>
                <path class="abt-p abt-ribbon" style="--d:1.26s" d="M160 731 L200 755 C300 815 507 755 675 608 C822 471 862 286 808 155 C765 48 627 -4 474 8"/>
                <path class="abt-p abt-ribbon" style="--d:1.44s" d="M160 725 L200 749 C300 809 505 749 671 604 C816 468 856 287 804 159 C761 54 625 2 473 14"/>
                <path class="abt-p abt-ribbon" style="--d:1.62s" d="M160 719 L200 743 C300 803 504 743 667 599 C811 465 851 288 799 163 C757 59 624 8 472 19"/>
                <path class="abt-p abt-ribbon" style="--d:1.80s" d="M160 712 L200 736 C300 796 502 736 664 595 C805 463 845 289 795 166 C754 65 622 14 471 25"/>
                <path class="abt-p abt-ribbon" style="--d:1.98s" d="M160 706 L200 730 C300 790 500 730 660 590 C800 460 840 290 790 170 C750 70 620 20 470 30"/>

                <g transform="translate(340 335)">
                    <g class="abt-glass-g">
                        <g transform="translate(-340 -335)">
                            <clipPath id="clip-{{ $uid }}"><path d="M226 -12 C216.4 78 238 180 340 228 C442 180 463.6 78 454 -12 Z"/></clipPath>
                            <g clip-path="url(#clip-{{ $uid }})">
                                <g class="abt-liquid">
                                    <path class="abt-wine" d="M215 72 A125 12 0 0 0 465 72 L465 270 L215 270 Z"/>
                                    <path class="abt-p abt-detail" d="M215 72 A125 12 0 1 0 465 72 A125 12 0 1 0 215 72 Z"/>
                                    <circle class="abt-bub" style="--r:102px;--t:0s" cx="322" cy="204" r="6"/>
                                <circle class="abt-bub" style="--r:78px;--t:0.9s" cx="358" cy="180" r="4.8"/>
                                <circle class="abt-bub" style="--r:114px;--t:1.7s" cx="352" cy="216" r="6.6"/>
                                <circle class="abt-bub" style="--r:60px;--t:2.4s" cx="286" cy="162" r="4.3"/>
                                <circle class="abt-bub" style="--r:90px;--t:0.4s" cx="377.2" cy="195.6" r="5.3"/>
                                <circle class="abt-bub" style="--r:48px;--t:1.3s" cx="334" cy="150" r="3.8"/>
                                </g>
                            </g>
                            <path class="abt-p abt-glass" d="M226 -12 C216.4 78 238 180 340 228 C442 180 463.6 78 454 -12"/>
                            <path class="abt-p abt-glass" d="M226 -12 C226 -30 454 -30 454 -12 C454 6 226 6 226 -12"/>
                            <path class="abt-p abt-glass" d="M340 228 L340 524"/>
                            <path class="abt-p abt-glass" d="M263 533 C281 515 399 515 417 533 C399 551 281 551 263 533 Z"/>
                            <path class="abt-p abt-detail" d="M286 533 C312 525 368 525 394 533"/>
                            <path class="abt-p abt-detail abt-shine" d="M252.4 30 C247.6 90 257.2 138 288.4 174"/>
                        </g>
                    </g>
                </g>

                <path class="abt-fill" d="M258 426 C262 412 320 408 352 414 C400 410 440 410 476 412 L470 487 C430 488 390 486 340 484 C300 482 276 468 266 440 C256 431 256 430 258 426 Z"/>
                <path class="abt-p abt-hand" d="M258 426 C262 412 320 408 352 414 C336 430 300 438 270 437 C260 435 256 431 258 426 Z"/>
                <path class="abt-p abt-hand" d="M352 414 C400 410 440 410 476 412"/>
                <path class="abt-p abt-hand" d="M266 440 C276 468 300 482 340 484 C390 486 430 488 470 487"/>
                <path class="abt-p abt-detail" d="M362 486 C368 498 400 508 460 516"/>

                <path class="abt-fill" d="M296 238 C310 226 350 228 386 248 C430 258 480 270 516 286 L492 362 C470 355 442 346 402 332 C350 312 308 284 300 250 C292 246 292 242 296 238 Z"/>
                <path class="abt-p abt-hand" d="M296 238 C310 226 350 228 386 248 C360 256 320 258 302 250 C292 246 292 242 296 238 Z"/>
                <path class="abt-p abt-hand" d="M300 250 C308 284 350 312 402 332 C442 346 470 355 492 362"/>
                <path class="abt-p abt-hand" d="M386 250 C430 258 480 270 516 286"/>

                <path class="abt-fill" d="M505 46 C520 36 560 48 582 86 C640 122 702 170 736 226 C758 270 772 350 792 432 C800 458 806 480 803 494 C825 500 840 530 832 572 C820 624 792 690 770 742 C742 812 702 934 660 1046 L428 1046 L428 976 C430 965 433 950 434 930 C436 890 422 862 410 826 C398 780 398 720 408 660 C420 600 446 540 462 502 C474 472 472 432 486 382 C500 332 522 286 542 258 L640 300 C636 262 620 236 590 205 C538 150 503 100 508 62 Z"/>
                <path class="abt-p abt-hand" d="M505 46 C520 36 560 48 582 86"/>
                <path class="abt-p abt-hand" d="M508 62 C503 100 538 150 590 205 C620 236 636 262 640 300"/>
                <path class="abt-p abt-hand" d="M582 86 C640 122 702 170 736 226 C758 270 772 350 792 432 C800 458 806 480 803 494 C825 500 840 530 832 572 C820 624 792 690 770 742 C742 812 702 934 660 1046"/>
                <path class="abt-p abt-hand" d="M548 242 C575 232 600 234 615 244 C622 250 618 300 604 350 C598 362 570 364 545 358 C533 355 530 340 532 320 C534 290 538 262 548 242 Z"/>
                <path class="abt-p abt-hand" d="M542 258 C522 286 500 332 486 382 C472 432 474 472 462 502 C446 540 420 600 408 660 C398 720 398 780 410 826 C422 862 436 890 434 930 C433 950 430 965 428 976"/>
                <path class="abt-p abt-detail" d="M618 262 C628 300 630 340 626 400 C622 450 608 490 600 530 C592 560 580 575 584 600 C576 630 578 660 588 676"/>
                <path class="abt-p abt-detail" d="M640 296 C652 330 662 370 654 410 C648 440 638 470 630 500 C626 520 616 544 596 574 C584 568 586 556 592 540 C600 520 606 500 608 478"/>

                <g transform="translate(176 250) scale(.8)"><path class="abt-star" style="--t:0s" d="M0 -22 L5 -5 L22 0 L5 5 L0 22 L-5 5 L-22 0 L-5 -5Z"/></g>
                <g transform="translate(482 150) scale(.8)"><path class="abt-star" style="--t:1.1s" d="M0 -22 L5 -5 L22 0 L5 5 L0 22 L-5 5 L-22 0 L-5 -5Z"/></g>
                <g transform="translate(190 420) scale(.6)"><path class="abt-star" style="--t:2.2s" d="M0 -22 L5 -5 L22 0 L5 5 L0 22 L-5 5 L-22 0 L-5 -5Z"/></g>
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
            max-width: 530px;
            height: auto;
            display: block;
            overflow: hidden;
            -webkit-mask-image: linear-gradient(to bottom, #000 82%, transparent 100%);
            mask-image: linear-gradient(to bottom, #000 82%, transparent 100%);
        }

        #{{ $uid }} .abt-p {
            stroke: var(--abt-line);
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
        }
        #{{ $uid }} .abt-ribbon { --o: .6; stroke-width: 1.6; opacity: var(--o); }
        #{{ $uid }} .abt-glass,
        #{{ $uid }} .abt-hand { stroke-width: 3.2; }
        #{{ $uid }} .abt-detail { stroke-width: 2.2; opacity: .95; }
        #{{ $uid }} .abt-shine { opacity: .6; }

        #{{ $uid }} .abt-fill { fill: var(--abt-bg); stroke: none; }

        #{{ $uid }} .abt-liquid {
            transform-origin: 340px 84px;
        }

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
            stroke-width: 1.6;
            opacity: 0;
        }

        #{{ $uid }} .abt-star {
            fill: var(--abt-line);
            opacity: 0;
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
        #{{ $uid }}.is-done .abt-liquid {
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
        /* The glass tilts about the grip point between the fingers. */
        @keyframes abt-toast-{{ $uid }} {
            0%, 36%   { transform: rotate(0deg); }
            50%, 60%  { transform: rotate(-6deg); }
            76%       { transform: rotate(2deg); }
            90%, 100% { transform: rotate(0deg); }
        }
        /* The wine counter-rotates (with a little lag) so its surface stays level. */
        @keyframes abt-slosh-{{ $uid }} {
            0%, 38%   { transform: rotate(0deg); }
            54%       { transform: rotate(6.5deg); }
            66%       { transform: rotate(-2.5deg); }
            80%       { transform: rotate(1deg); }
            92%, 100% { transform: rotate(0deg); }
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
                max-width: 420px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .abt-p { stroke-dasharray: none !important; stroke-dashoffset: 0 !important; }
            #{{ $uid }} .abt-wine { opacity: 1; transform: none; transition: none; }
            #{{ $uid }} .abt-star { opacity: 1; }
            #{{ $uid }}.is-done .abt-ribbon,
            #{{ $uid }}.is-done .rj-lb-abt-art,
            #{{ $uid }}.is-done .abt-glass-g,
            #{{ $uid }}.is-done .abt-liquid,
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

                el.style.strokeDasharray = len + ' ' + (len * 2);
                el.style.strokeDashoffset = reduce ? 0 : (len + 4);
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