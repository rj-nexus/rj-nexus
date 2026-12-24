@php
    $uid = 'lbos_' . substr(md5(uniqid('', true)), 0, 8);

    $title      = trim((string) ($settings['title'] ?? 'OUR STORY'));
    $introText  = trim((string) ($settings['intro_text'] ?? ''));
    $revealText = trim((string) ($settings['reveal_text'] ?? ''));

    $bgColor     = $settings['bg_color'] ?? '#faf6f0';
    $textColor   = $settings['text_color'] ?? '#2d2418';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';

    $lines = preg_split('/\r\n|\r|\n/', $revealText, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $wordIndex = 0;
@endphp

<section class="rj-lb-os" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --os-accent: {{ $accentColor }}; --os-bg: {{ $bgColor }}; --os-text: {{ $textColor }};">
    <div class="rj-lb-os-wrap" data-os-wrap>
        <div class="rj-lb-os-sticky">
            <div class="rj-lb-os-grid">
                <div class="rj-lb-os-left">
                    @if($title !== '')
                        <h2 class="rj-lb-os-title">{{ $title }}</h2>
                    @endif

                    <div class="rj-lb-os-book-stage" aria-hidden="true">
                        <svg class="rj-lb-os-botanical" viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M80 420 C140 360, 170 280, 160 190 C155 140, 130 95, 95 65" />
                            <path d="M160 190 C185 175, 210 172, 232 178 C212 198, 188 202, 160 190 Z" />
                            <path d="M152 260 C185 248, 214 250, 238 260 C212 276, 180 278, 152 260 Z" />
                            <path d="M126 130 C154 116, 182 116, 204 126 C180 142, 150 144, 126 130 Z" />
                            <path d="M420 390 C370 330, 350 250, 365 170 C375 115, 400 78, 435 55" />
                            <path d="M365 170 C340 154, 316 152, 294 158 C314 178, 338 182, 365 170 Z" />
                            <path d="M370 245 C338 230, 310 232, 286 242 C312 258, 342 260, 370 245 Z" />
                            <path d="M395 115 C368 100, 340 100, 318 110 C342 126, 370 128, 395 115 Z" />
                            <path d="M250 460 C250 420, 250 390, 250 360" />
                            <path d="M250 410 C225 395, 205 392, 188 396 C204 416, 226 422, 250 410 Z" />
                            <path d="M250 380 C275 365, 295 362, 312 366 C296 386, 274 392, 250 380 Z" />
                        </svg>

                        <div class="rj-lb-os-book">
                            <div class="rj-lb-os-spine"></div>
                            <div class="rj-lb-os-base rj-lb-os-base-l">
                                <span class="rj-lb-os-tline w80"></span>
                                <span class="rj-lb-os-tline w95"></span>
                                <span class="rj-lb-os-tline w90"></span>
                                <span class="rj-lb-os-tline w70"></span>
                                <span class="rj-lb-os-tline w85"></span>
                                <span class="rj-lb-os-tline w60"></span>
                            </div>
                            <div class="rj-lb-os-base rj-lb-os-base-r">
                                <span class="rj-lb-os-tline w90"></span>
                                <span class="rj-lb-os-tline w75"></span>
                                <span class="rj-lb-os-tline w95"></span>
                                <span class="rj-lb-os-tline w80"></span>
                                <span class="rj-lb-os-tline w65"></span>
                                <span class="rj-lb-os-tline w85"></span>
                            </div>

                            <div class="rj-lb-os-flip f1">
                                <div class="rj-lb-os-face rj-lb-os-front">
                                    <span class="rj-lb-os-tline w90"></span>
                                    <span class="rj-lb-os-tline w80"></span>
                                    <span class="rj-lb-os-tline w95"></span>
                                    <span class="rj-lb-os-tline w70"></span>
                                    <span class="rj-lb-os-tline w85"></span>
                                </div>
                                <div class="rj-lb-os-face rj-lb-os-back">
                                    <span class="rj-lb-os-tline w85"></span>
                                    <span class="rj-lb-os-tline w95"></span>
                                    <span class="rj-lb-os-tline w75"></span>
                                    <span class="rj-lb-os-tline w90"></span>
                                    <span class="rj-lb-os-tline w65"></span>
                                </div>
                            </div>

                            <div class="rj-lb-os-flip f2">
                                <div class="rj-lb-os-face rj-lb-os-front">
                                    <span class="rj-lb-os-tline w80"></span>
                                    <span class="rj-lb-os-tline w95"></span>
                                    <span class="rj-lb-os-tline w70"></span>
                                    <span class="rj-lb-os-tline w85"></span>
                                    <span class="rj-lb-os-tline w60"></span>
                                </div>
                                <div class="rj-lb-os-face rj-lb-os-back">
                                    <span class="rj-lb-os-tline w90"></span>
                                    <span class="rj-lb-os-tline w75"></span>
                                    <span class="rj-lb-os-tline w85"></span>
                                    <span class="rj-lb-os-tline w65"></span>
                                    <span class="rj-lb-os-tline w90"></span>
                                </div>
                            </div>

                            <div class="rj-lb-os-flip f3">
                                <div class="rj-lb-os-face rj-lb-os-front">
                                    <span class="rj-lb-os-tline w95"></span>
                                    <span class="rj-lb-os-tline w70"></span>
                                    <span class="rj-lb-os-tline w85"></span>
                                    <span class="rj-lb-os-tline w80"></span>
                                    <span class="rj-lb-os-tline w75"></span>
                                </div>
                                <div class="rj-lb-os-face rj-lb-os-back">
                                    <span class="rj-lb-os-tline w75"></span>
                                    <span class="rj-lb-os-tline w90"></span>
                                    <span class="rj-lb-os-tline w85"></span>
                                    <span class="rj-lb-os-tline w95"></span>
                                    <span class="rj-lb-os-tline w70"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rj-lb-os-right">
                    @if($introText !== '')
                        <p class="rj-lb-os-intro">{{ $introText }}</p>
                    @endif

                    @if(!empty($lines))
                        <div class="rj-lb-os-reveal">
                            <span class="rj-lb-os-mark" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C12.4 7.2 15.2 10 24 12C15.2 14 12.4 16.8 12 24C11.6 16.8 8.8 14 0 12C8.8 10 11.6 7.2 12 0Z"/></svg>
                            </span>
                            <p class="rj-lb-os-text">
                                @foreach($lines as $line)
                                    @php $words = preg_split('/\s+/u', trim($line), -1, PREG_SPLIT_NO_EMPTY) ?: []; @endphp
                                    @foreach($words as $word)
                                        <span class="rj-lb-os-w" data-w="{{ $wordIndex++ }}">{{ $word }}</span>
                                    @endforeach
                                    @if(!$loop->last)
                                        <br>
                                    @endif
                                @endforeach
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-os {
            position: relative;
            width: 100%;
            overflow-x: clip;
            box-sizing: border-box;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-os-wrap {
            position: relative;
            height: 280vh;
        }

        #{{ $uid }} .rj-lb-os-sticky {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 clamp(20px, 5vw, 64px);
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-os-grid {
            width: 100%;
            max-width: 1280px;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: clamp(28px, 6vw, 96px);
            align-items: center;
        }

        #{{ $uid }} .rj-lb-os-left {
            display: flex;
            flex-direction: column;
            gap: clamp(20px, 3vw, 36px);
            align-items: flex-start;
        }

        #{{ $uid }} .rj-lb-os-title {
            margin: 0;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            font-size: clamp(13px, 1.1vw, 16px);
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--os-accent);
            padding-bottom: 12px;
            border-bottom: 2px solid var(--os-accent);
        }

        #{{ $uid }} .rj-lb-os-book-stage {
            position: relative;
            width: 100%;
            max-width: 420px;
            aspect-ratio: 1 / 1;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1600px;
        }

        #{{ $uid }} .rj-lb-os-botanical {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-os-botanical path {
            stroke: var(--os-accent);
            stroke-width: 1.4;
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
            opacity: 0.38;
        }

        #{{ $uid }} .rj-lb-os-book {
            position: relative;
            width: 78%;
            height: 62%;
            transform-style: preserve-3d;
            transform: rotateX(18deg) rotateZ(-4deg);
            z-index: 1;
            filter: drop-shadow(0 24px 34px rgba(45, 36, 24, 0.16));
        }

        #{{ $uid }} .rj-lb-os-spine {
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 3px;
            margin-left: -1.5px;
            background: linear-gradient(to bottom, rgba(45, 36, 24, 0.25), rgba(45, 36, 24, 0.08));
            z-index: 5;
        }

        #{{ $uid }} .rj-lb-os-base,
        #{{ $uid }} .rj-lb-os-face {
            position: absolute;
            top: 0;
            height: 100%;
            width: 50%;
            padding: 18px 16px;
            display: flex;
            flex-direction: column;
            gap: 9px;
            background: #fffdf7;
            border: 1px solid rgba(45, 36, 24, 0.1);
        }

        #{{ $uid }} .rj-lb-os-base-l {
            left: 0;
            border-radius: 6px 0 0 6px;
            background: linear-gradient(to right, #f4ebd9 0%, #fffdf7 14%);
        }

        #{{ $uid }} .rj-lb-os-base-r {
            right: 0;
            border-radius: 0 6px 6px 0;
            background: linear-gradient(to left, #f4ebd9 0%, #fffdf7 14%);
        }

        #{{ $uid }} .rj-lb-os-tline {
            display: block;
            height: 4px;
            border-radius: 4px;
            background: rgba(45, 36, 24, 0.14);
        }

        #{{ $uid }} .w60 { width: 60%; }
        #{{ $uid }} .w65 { width: 65%; }
        #{{ $uid }} .w70 { width: 70%; }
        #{{ $uid }} .w75 { width: 75%; }
        #{{ $uid }} .w80 { width: 80%; }
        #{{ $uid }} .w85 { width: 85%; }
        #{{ $uid }} .w90 { width: 90%; }
        #{{ $uid }} .w95 { width: 95%; }

        #{{ $uid }} .rj-lb-os-flip {
            position: absolute;
            left: 50%;
            top: 0;
            width: 50%;
            height: 100%;
            transform-style: preserve-3d;
            transform-origin: left center;
            z-index: 3;
            animation: rjLbOsFlip 9s cubic-bezier(.45,.05,.25,1) infinite;
        }

        #{{ $uid }} .rj-lb-os-flip .rj-lb-os-face {
            left: 0;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            border-radius: 0 6px 6px 0;
        }

        #{{ $uid }} .rj-lb-os-front {
            background: linear-gradient(to left, #f4ebd9 0%, #fffdf7 14%);
            transform: rotateY(0deg);
        }

        #{{ $uid }} .rj-lb-os-back {
            background: linear-gradient(to right, #f4ebd9 0%, #fffdf7 14%);
            border-radius: 6px 0 0 6px;
            transform: rotateY(180deg);
        }

        #{{ $uid }} .rj-lb-os-flip.f1 { animation-delay: 0s; }
        #{{ $uid }} .rj-lb-os-flip.f2 { animation-delay: 3s; }
        #{{ $uid }} .rj-lb-os-flip.f3 { animation-delay: 6s; }

        @keyframes rjLbOsFlip {
            0% { transform: rotateY(0deg); }
            35% { transform: rotateY(-180deg); }
            100% { transform: rotateY(-180deg); }
        }

        #{{ $uid }} .rj-lb-os-right {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: clamp(18px, 2.4vw, 28px);
        }

        #{{ $uid }} .rj-lb-os-intro {
            margin: 0;
            font-size: clamp(14px, 1.1vw, 16px);
            line-height: 1.65;
            opacity: 0.72;
            max-width: 560px;
        }

        #{{ $uid }} .rj-lb-os-reveal {
            position: relative;
            max-width: 640px;
        }

        #{{ $uid }} .rj-lb-os-mark {
            display: inline-block;
            width: 0.68em;
            height: 0.68em;
            margin-right: 0.22em;
            vertical-align: 0.02em;
            color: var(--os-accent);
            opacity: 0.18;
            transition: opacity 0.4s ease;
        }

        #{{ $uid }} .rj-lb-os-mark.is-on {
            opacity: 1;
        }

        #{{ $uid }} .rj-lb-os-mark svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        #{{ $uid }} .rj-lb-os-text {
            margin: 0;
            font-family: 'Instrument Serif', 'Playfair Display', Georgia, serif;
            font-weight: 400;
            font-size: clamp(22px, 2.4vw, 38px);
            line-height: 1.28;
            letter-spacing: -0.01em;
            color: var(--os-text);
        }

        #{{ $uid }} .rj-lb-os-w {
            display: inline;
            opacity: 0.16;
            will-change: opacity;
        }

        @media (max-width: 960px) {
            #{{ $uid }} .rj-lb-os-wrap {
                height: 220vh;
            }

            #{{ $uid }} .rj-lb-os-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            #{{ $uid }} .rj-lb-os-left {
                align-items: center;
                text-align: center;
            }

            #{{ $uid }} .rj-lb-os-book-stage {
                max-width: 260px;
            }

            #{{ $uid }} .rj-lb-os-intro {
                max-width: none;
                text-align: center;
            }

            #{{ $uid }} .rj-lb-os-reveal {
                max-width: none;
                text-align: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-os-wrap {
                height: auto;
            }

            #{{ $uid }} .rj-lb-os-sticky {
                position: relative;
                height: auto;
                padding: clamp(48px, 8vw, 96px) clamp(20px, 5vw, 64px);
            }

            #{{ $uid }} .rj-lb-os-w,
            #{{ $uid }} .rj-lb-os-mark {
                opacity: 1 !important;
            }

            #{{ $uid }} .rj-lb-os-flip {
                animation: none !important;
            }
        }
    </style>

    @if(!empty($lines))
        <script>
        (function () {
            var root = document.getElementById(@js($uid));
            if (!root) return;

            var wrap = root.querySelector('[data-os-wrap]');
            var words = root.querySelectorAll('.rj-lb-os-w');
            var mark = root.querySelector('.rj-lb-os-mark');
            if (!wrap || !words.length) return;

            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduce) {
                words.forEach(function (w) { w.style.opacity = 1; });
                if (mark) mark.classList.add('is-on');
                return;
            }

            var total = words.length;
            var span = total + 8;
            var ticking = false;

            function update() {
                ticking = false;
                var rect = wrap.getBoundingClientRect();
                var vh = window.innerHeight;
                var scrollable = rect.height - vh;
                var raw = scrollable > 0 ? (-rect.top) / scrollable : 1;
                var progress = Math.max(0, Math.min(1, raw));
                var head = progress * span;

                for (var i = 0; i < total; i++) {
                    var d = (head - i) / 2.2;
                    var op = 0.16 + 0.84 * Math.max(0, Math.min(1, d));
                    words[i].style.opacity = op.toFixed(3);
                }

                if (mark) {
                    mark.classList.toggle('is-on', head > 0.4);
                }
            }

            window.addEventListener('scroll', function () {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(update);
                }
            }, { passive: true });

            window.addEventListener('resize', update, { passive: true });
            update();
        })();
        </script>
    @endif
</section>