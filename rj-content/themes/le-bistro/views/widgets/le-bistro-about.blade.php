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
            <svg class="rj-lb-abt-art" viewBox="0 90 620 560" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                {{-- Ribbon: enters from the bottom-left and rises into the hair --}}
                <path class="abt-p abt-ribbon" data-i="0" d="M0.0 604.0 C150.0 654.0 300.0 612.0 386.0 520.0 C434.0 466.0 442.0 418.0 450.0 360.0 C458.0 292.0 482.0 210.0 428.0 148.0 C392.0 106.0 324.0 118.0 338.0 186.0" style="--d:0.00s"/>
                <path class="abt-p abt-ribbon" data-i="1" d="M10.4 603.4 C155.9 648.3 300.6 606.9 384.4 518.0 C432.3 464.7 440.1 416.8 447.9 359.5 C455.7 292.5 478.7 211.1 426.4 150.5 C392.6 111.1 331.0 120.7 339.7 183.9" style="--d:0.16s"/>
                <path class="abt-p abt-ribbon" data-i="2" d="M20.6 602.5 C161.7 642.7 301.3 601.8 382.8 516.0 C430.5 463.3 438.3 415.6 445.7 358.9 C453.5 293.1 475.3 212.1 424.8 153.1 C393.2 116.1 337.6 123.5 341.8 181.9" style="--d:0.32s"/>
                <path class="abt-p abt-ribbon" data-i="3" d="M30.6 601.4 C167.4 637.0 301.9 596.7 381.2 514.0 C428.8 462.0 436.4 414.4 443.6 358.4 C451.2 293.6 472.0 213.2 423.2 155.6 C393.7 121.0 343.7 126.5 344.3 180.2" style="--d:0.48s"/>
                <path class="abt-p abt-ribbon" data-i="4" d="M40.5 600.0 C172.9 631.4 302.4 591.7 379.6 512.0 C427.1 460.7 434.5 413.2 441.5 357.9 C448.9 294.1 468.7 214.3 421.6 158.1 C394.1 125.9 349.3 129.6 347.1 178.8" style="--d:0.64s"/>
                <path class="abt-p abt-ribbon" data-i="5" d="M50.1 598.3 C178.3 625.8 303.0 586.8 378.0 510.0 C425.3 459.3 432.7 412.0 439.3 357.3 C446.7 294.7 465.3 215.3 420.0 160.7 C394.5 130.6 354.6 132.9 350.1 177.6" style="--d:0.80s"/>
                <path class="abt-p abt-ribbon" data-i="6" d="M59.6 596.5 C183.6 620.2 303.5 581.9 376.4 508.0 C423.6 458.0 430.8 410.8 437.2 356.8 C444.4 295.2 462.0 216.4 418.4 163.2 C394.8 135.3 359.3 136.2 353.3 176.7" style="--d:0.96s"/>
                <path class="abt-p abt-ribbon" data-i="7" d="M68.9 594.4 C188.7 614.7 304.1 577.1 374.8 506.0 C421.9 456.7 428.9 409.6 435.1 356.3 C442.1 295.7 458.7 217.5 416.8 165.7 C395.0 139.9 363.7 139.7 356.6 176.1" style="--d:1.12s"/>
                <path class="abt-p abt-ribbon" data-i="8" d="M78.1 592.0 C193.7 609.1 304.5 572.3 373.2 504.0 C420.1 455.3 427.1 408.4 432.9 355.7 C439.9 296.3 455.3 218.5 415.2 168.3 C395.1 144.5 367.7 143.2 359.9 175.7" style="--d:1.28s"/>
                <path class="abt-p abt-ribbon" data-i="9" d="M87.1 589.5 C198.6 603.6 305.0 567.6 371.6 502.0 C418.4 454.0 425.2 407.2 430.8 355.2 C437.6 296.8 452.0 219.6 413.6 170.8 C395.2 148.9 371.3 146.8 363.3 175.6" style="--d:1.44s"/>
                <path class="abt-p abt-ribbon" data-i="10" d="M95.8 586.8 C203.4 598.1 305.5 562.9 370.0 500.0 C416.7 452.7 423.3 406.0 428.7 354.7 C435.3 297.3 448.7 220.7 412.0 173.3 C395.2 153.3 374.5 150.5 366.5 175.8" style="--d:1.60s"/>
                <path class="abt-p abt-ribbon" data-i="11" d="M104.5 583.9 C208.0 592.7 305.9 558.3 368.4 498.0 C414.9 451.3 421.5 404.8 426.5 354.1 C433.1 297.9 445.3 221.7 410.4 175.9 C395.1 157.6 377.3 154.3 369.7 176.3" style="--d:1.76s"/>
                <path class="abt-p abt-ribbon" data-i="12" d="M112.9 580.9 C212.5 587.3 306.3 553.8 366.8 496.0 C413.2 450.0 419.6 403.6 424.4 353.6 C430.8 298.4 442.0 222.8 408.8 178.4 C395.0 161.8 379.8 158.1 372.7 177.1" style="--d:1.92s"/>
                <path class="abt-p abt-ribbon" data-i="13" d="M121.2 577.6 C216.9 581.9 306.7 549.3 365.2 494.0 C411.5 448.7 417.7 402.4 422.3 353.1 C428.5 298.9 438.7 223.9 407.2 180.9 C394.8 165.9 382.0 161.9 375.6 178.1" style="--d:2.08s"/>
                <path class="abt-p abt-ribbon" data-i="14" d="M129.2 574.3 C221.2 576.5 307.1 544.8 363.6 492.0 C409.7 447.3 415.9 401.2 420.1 352.5 C426.3 299.5 435.3 224.9 405.6 183.5 C394.5 169.9 383.9 165.8 378.2 179.4" style="--d:2.24s"/>
                <path class="abt-p abt-ribbon" data-i="15" d="M137.1 570.7 C225.4 571.2 307.4 540.4 362.0 490.0 C408.0 446.0 414.0 400.0 418.0 352.0 C424.0 300.0 432.0 226.0 404.0 186.0 C394.1 173.9 385.4 169.7 380.6 180.9" style="--d:2.40s"/>
                {{-- Wind-blown curl --}}
                <path class="abt-p abt-hair" data-i="0" d="M426.0 150.0 C502.0 128.0 590.0 186.0 596.0 272.0 C602.0 350.0 548.0 414.0 498.0 408.0 C484.0 406.0 475.0 397.5 472.5 388.5" style="--d:0.00s"/>
                <path class="abt-p abt-hair" data-i="1" d="M427.8 152.5 C503.0 131.5 588.5 188.2 594.2 272.5 C600.0 348.8 547.0 411.2 498.2 405.5 C483.3 403.4 474.4 393.6 473.5 384.2" style="--d:0.16s"/>
                <path class="abt-p abt-hair" data-i="2" d="M429.5 155.0 C504.0 135.0 587.0 190.5 592.5 273.0 C598.0 347.5 546.0 408.5 498.5 403.0 C482.9 400.8 474.3 389.8 475.2 380.4" style="--d:0.32s"/>
                <path class="abt-p abt-hair" data-i="3" d="M431.2 157.5 C505.0 138.5 585.5 192.8 590.8 273.5 C596.0 346.2 545.0 405.8 498.8 400.5 C482.6 398.3 474.5 386.2 477.3 377.3" style="--d:0.48s"/>
                <path class="abt-p abt-hair" data-i="4" d="M433.0 160.0 C506.0 142.0 584.0 195.0 589.0 274.0 C594.0 345.0 544.0 403.0 499.0 398.0 C482.5 395.8 475.0 382.8 479.9 374.8" style="--d:0.64s"/>
                <path class="abt-p abt-hair" data-i="5" d="M434.8 162.5 C507.0 145.5 582.5 197.2 587.2 274.5 C592.0 343.8 543.0 400.2 499.2 395.5 C482.6 393.3 475.8 379.6 482.7 373.0" style="--d:0.80s"/>
                <path class="abt-p abt-hair" data-i="6" d="M436.5 165.0 C508.0 149.0 581.0 199.5 585.5 275.0 C590.0 342.5 542.0 397.5 499.5 393.0 C482.9 390.8 477.0 376.8 485.8 371.9" style="--d:0.96s"/>
                <path class="abt-p abt-hair" data-i="7" d="M438.2 167.5 C509.0 152.5 579.5 201.8 583.8 275.5 C588.0 341.2 541.0 394.8 499.8 390.5 C483.3 388.4 478.4 374.2 488.9 371.6" style="--d:1.12s"/>
                <path class="abt-p abt-hair" data-i="8" d="M440.0 170.0 C510.0 156.0 578.0 204.0 582.0 276.0 C586.0 340.0 540.0 392.0 500.0 388.0 C484.0 386.0 480.0 372.0 492.0 372.0" style="--d:1.28s"/>
                {{-- Face --}}
                <path class="abt-p abt-face" data-i="0" d="M338 186 C328 198 319 214 318 232 C318 240 314 242 314 247 C312 262 300 276 288 288 C284 293 289 299 301 298 C300 302 299 306 300 310 C296 311 291 314 292 318 C293 321 296 322 299 322 C294 323 291 327 293 330 C295 333 298 334 299 337 C296 344 296 350 301 356 C305 366 314 374 326 376 C348 373 368 356 386 308"/>
                <path class="abt-p abt-face" data-i="1" d="M327 376 C333 410 335 446 333 513.2"/>
                <path class="abt-p abt-detail" data-i="0" d="M322 238 C334 229 350 228 364 234"/>
                <path class="abt-p abt-detail" data-i="1" d="M328 252 C334 259 344 260 352 253"/>
                <path class="abt-p abt-detail" data-i="2" d="M328 252 L321 257"/>
                <path class="abt-p abt-detail" data-i="3" d="M333 256 L328 263"/>
                <path class="abt-p abt-detail" data-i="4" d="M340 259 L337 267"/>
                <path class="abt-p abt-detail" data-i="5" d="M347 258 L347 266"/>
                <path class="abt-p abt-detail" data-i="6" d="M298 292 C296 289 292 290 292 293"/>
                <path class="abt-p abt-detail" data-i="7" d="M299 322 C306 324 313 323 318 319"/>
                <path class="abt-p abt-detail" data-i="8" d="M378 262 C388 256 396 266 394 280 C392 292 384 300 376 298"/>
                <path class="abt-p abt-detail" data-i="9" d="M373 303 a3.2 3.2 0 1 0 6.4 0 a3.2 3.2 0 1 0 -6.4 0"/>
                <path class="abt-p abt-detail" data-i="10" d="M374 238 C366 254 364 274 369 296"/>
                <path class="abt-lip" d="M300 310 C296 311 291 314 292 318 C293 321 296 322 299 322 C304 322 308 321 310 319 C308 315 304 311 300 310 Z"/>
                <path class="abt-lip" d="M299 322 C294 323 291 327 293 330 C295 333 298 334 299 337 C303 335 307 331 309 326 C306 324 302 323 299 322 Z"/>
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

        /* ---------- lines ---------- */
        #{{ $uid }} .abt-p {
            stroke: var(--abt-line);
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
        }
        #{{ $uid }} .abt-ribbon { --o: .85; stroke-width: 1.15; opacity: var(--o); }
        #{{ $uid }} .abt-hair   { --o: .72; stroke-width: 1;    opacity: var(--o); }
        #{{ $uid }} .abt-face   { stroke-width: 2.1; }
        #{{ $uid }} .abt-detail { stroke-width: 1.6; opacity: .95; }

        #{{ $uid }} .abt-lip {
            fill: var(--abt-line);
            fill-opacity: .3;
            stroke: none;
            opacity: 0;
            transition: opacity 1.1s ease;
        }
        #{{ $uid }}.is-lips .abt-lip { opacity: 1; }

        /* ---------- idle: ribbon strands breathe like silk, figure floats ---------- */
        #{{ $uid }}.is-done .abt-ribbon,
        #{{ $uid }}.is-done .abt-hair {
            animation: abt-silk-{{ $uid }} 5.2s ease-in-out infinite;
            animation-delay: var(--d, 0s);
        }
        #{{ $uid }}.is-done .rj-lb-abt-art {
            animation: abt-float-{{ $uid }} 8s ease-in-out infinite alternate;
        }
        @keyframes abt-silk-{{ $uid }} {
            0%, 100% { opacity: calc(var(--o) * .55); }
            50%      { opacity: var(--o); }
        }
        @keyframes abt-float-{{ $uid }} {
            from { transform: translateY(0); }
            to   { transform: translateY(-7px); }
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
            #{{ $uid }} .abt-lip { opacity: 1; transition: none; }
            #{{ $uid }}.is-done .abt-ribbon,
            #{{ $uid }}.is-done .abt-hair,
            #{{ $uid }}.is-done .rj-lb-abt-art { animation: none; }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var total = Math.max(1000, {{ (int) round($drawDuration * 1000) }});

        /* Timeline (fractions of the total duration).
           from/to = window in which the group's strokes start; span = how long one stroke takes to draw. */
        var plan = {
            ribbon: { from: 0.00, to: 0.62, span: 0.40, ease: 'sine' },   // the ribbon unrolls strand by strand
            hair:   { from: 0.34, to: 0.78, span: 0.34, ease: 'sine' },   // the curl leaves the crown
            face:   { from: 0.52, to: 0.84, span: 0.30, ease: 'cubic' },  // profile and neck
            detail: { from: 0.68, to: 0.98, span: 0.16, ease: 'cubic' }   // brow, eye, lashes, ear...
        };
        var lipsAt = 0.9;

        function easeSine(t)  { return 0.5 - Math.cos(Math.PI * t) / 2; }
        function easeCubic(t) { return 1 - Math.pow(1 - t, 3); }

        var groups = { ribbon: [], hair: [], face: [], detail: [] };
        root.querySelectorAll('.abt-p').forEach(function (el) {
            var key = el.classList.contains('abt-ribbon') ? 'ribbon'
                    : el.classList.contains('abt-hair')   ? 'hair'
                    : el.classList.contains('abt-face')   ? 'face' : 'detail';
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

                if (elapsed >= lipsAt * total) root.classList.add('is-lips');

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