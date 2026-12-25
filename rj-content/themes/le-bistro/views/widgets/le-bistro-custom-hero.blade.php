@php
    $uid = 'lbch_' . substr(md5(uniqid('', true)), 0, 8);

    $logoImage   = trim((string) ($settings['logo_image'] ?? ''));
    $womanImage  = trim((string) ($settings['woman_image'] ?? ''));
    $brandTop    = trim((string) ($settings['brand_top'] ?? 'MERCI'));
    $brandCity   = trim((string) ($settings['brand_city'] ?? 'BAKU'));
    $brandBottom = trim((string) ($settings['brand_bottom'] ?? 'RESTAURANT'));
    $subtitle    = trim((string) ($settings['subtitle'] ?? ($settings['eyebrow'] ?? __('Authentic Flavours in Old Baku'))));

    $bgColor     = trim((string) ($settings['bg_color'] ?? '#f7f2e8'));
    $inkColor    = trim((string) ($settings['ink_color'] ?? '#29231a'));
    $goldColor   = trim((string) ($settings['gold_color'] ?? '#9b7b28'));
    $wineColor   = trim((string) ($settings['wine_color'] ?? ($settings['accent_color'] ?? '#7a1f2c')));
@endphp

<section class="rj-lbch" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $inkColor }}; --h-bg: {{ $bgColor }}; --h-ink: {{ $inkColor }}; --h-gold: {{ $goldColor }}; --h-wine: {{ $wineColor }};">
    <div class="rj-lbch-backdrop" aria-hidden="true">
        <span class="rj-lbch-glow rj-lbch-glow-gold"></span>
        <span class="rj-lbch-glow rj-lbch-glow-wine"></span>
    </div>

    <div class="rj-lbch-stage" data-lbch-tilt>
        <div class="rj-lbch-composition">

            <div class="rj-lbch-logo-block rj-lbch-in">
                @if($logoImage !== '')
                    <div class="rj-lbch-logo-img">
                        <img src="{{ $logoImage }}" alt="{{ $brandTop }} {{ $brandCity }}">
                    </div>
                @else
                    <div class="rj-lbch-emblem">
                        <svg class="rj-lbch-emblem-svg" viewBox="0 0 200 270" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="{{ $uid }}-gold" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="var(--h-gold)"/>
                                    <stop offset="50%" stop-color="#c9a54a"/>
                                    <stop offset="100%" stop-color="var(--h-gold)"/>
                                </linearGradient>
                                <linearGradient id="{{ $uid }}-sheen" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0"/>
                                    <stop offset="50%" stop-color="#ffffff" stop-opacity="0.55"/>
                                    <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
                                </linearGradient>
                            </defs>

                            <rect x="40" y="8" width="120" height="214" rx="60" stroke="url(#{{ $uid }}-gold)" stroke-width="5"/>

                            <g class="rj-lbch-rays" stroke="url(#{{ $uid }}-gold)" stroke-width="2.6" stroke-linecap="round">
                                <path d="M100 30V60"/>
                                <path d="M80 38L88 65"/>
                                <path d="M120 38L112 65"/>
                                <path d="M61 54L80 76"/>
                                <path d="M139 54L120 76"/>
                                <path d="M49 79L73 92"/>
                                <path d="M151 79L127 92"/>
                            </g>

                            <path class="rj-lbch-star" d="M100 76L103.8 83.2L111 87L103.8 90.8L100 98L96.2 90.8L89 87L96.2 83.2L100 76Z" fill="url(#{{ $uid }}-gold)"/>

                            <path d="M62 162V112H74L100 146L126 112H138V162H123V133L100 165L77 133V162H62Z" fill="url(#{{ $uid }}-gold)"/>

                            <path d="M55 162H145" stroke="url(#{{ $uid }}-gold)" stroke-width="3.2" stroke-linecap="round"/>

                            <path d="M50 186C50 169 66 162 79 173C89 181 93 200 93 214" stroke="url(#{{ $uid }}-gold)" stroke-width="2.8" stroke-linecap="round"/>
                            <path d="M150 186C150 169 134 162 121 173C111 181 107 200 107 214" stroke="url(#{{ $uid }}-gold)" stroke-width="2.8" stroke-linecap="round"/>
                            <path d="M91 214V179M109 214V179" stroke="url(#{{ $uid }}-gold)" stroke-width="2.6" stroke-linecap="round"/>

                            <path class="rj-lbch-sheen" d="M40 8H160V222H40Z" fill="url(#{{ $uid }}-sheen)"/>
                        </svg>
                    </div>
                @endif

                <div class="rj-lbch-logo-type">
                    <span class="rj-lbch-brand-top">{{ $brandTop }}</span>
                    <span class="rj-lbch-brand-city"><i></i>{{ $brandCity }}<i></i></span>
                    <span class="rj-lbch-brand-sub">{{ $brandBottom }}</span>
                </div>

                @if($subtitle !== '')
                    <p class="rj-lbch-sub">{{ $subtitle }}</p>
                @endif
            </div>

            <div class="rj-lbch-woman-block rj-lbch-in">
                @if($womanImage !== '')
                    <img src="{{ $womanImage }}" alt="{{ __('Woman holding a glass') }}" class="rj-lbch-woman-img">
                @else
                    <svg class="rj-lbch-woman-svg" viewBox="0 0 620 760" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="{{ $uid }}-wine" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#b8293d"/>
                                <stop offset="100%" stop-color="var(--h-wine)"/>
                            </linearGradient>
                            <linearGradient id="{{ $uid }}-glass" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.72"/>
                                <stop offset="100%" stop-color="#ffffff" stop-opacity="0.15"/>
                            </linearGradient>
                            <linearGradient id="{{ $uid }}-skin" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#fbf5ea"/>
                                <stop offset="100%" stop-color="#efe2cd"/>
                            </linearGradient>
                        </defs>

                        <path d="M148 270C136 180 190 102 292 98C396 94 458 164 452 272C448 344 476 430 438 520C420 562 390 590 358 606C346 558 368 510 372 450C376 380 348 332 312 300C268 262 196 266 148 270Z" fill="var(--h-ink)" fill-opacity="0.07"/>

                        <path d="M196 520C190 440 212 360 238 316C258 282 300 266 334 276C372 288 396 326 404 374C412 424 404 486 388 534C376 568 340 592 298 588C252 584 206 560 196 520Z" fill="url(#{{ $uid }}-skin)"/>

                        <path d="M156 286C150 196 208 118 302 114C398 110 464 184 454 292C448 368 474 462 432 552C412 596 380 624 342 638" stroke="var(--h-ink)" stroke-width="3.4" stroke-linecap="round"/>
                        <path d="M188 268C208 228 250 204 296 202C348 200 392 228 414 276" stroke="var(--h-ink)" stroke-width="2.6" stroke-linecap="round"/>
                        <path d="M352 274C376 306 390 350 392 398C394 448 384 494 366 530" stroke="var(--h-ink)" stroke-width="2.4" stroke-linecap="round"/>
                        <path d="M192 352C182 300 206 246 254 220C302 194 364 206 392 254C416 296 414 356 406 404C398 456 386 514 352 558C332 584 292 600 256 586" stroke="var(--h-ink)" stroke-width="3.2" stroke-linecap="round"/>

                        <path d="M276 360C292 348 318 348 334 360" stroke="var(--h-ink)" stroke-width="3" stroke-linecap="round"/>
                        <path d="M276 360C290 368 318 368 334 360" stroke="var(--h-ink)" stroke-width="2.4" stroke-linecap="round"/>
                        <circle cx="306" cy="359" r="5.5" fill="var(--h-ink)"/>
                        <circle cx="308" cy="357" r="1.8" fill="#fff"/>

                        <path d="M372 366C384 358 402 358 414 367" stroke="var(--h-ink)" stroke-width="2.8" stroke-linecap="round"/>
                        <path d="M372 366C384 373 402 373 414 367" stroke="var(--h-ink)" stroke-width="2.2" stroke-linecap="round"/>
                        <circle cx="393" cy="366" r="4.6" fill="var(--h-ink)"/>

                        <path d="M332 372C340 392 344 408 356 414C346 422 336 422 328 416" stroke="var(--h-ink)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M320 448C338 444 362 444 380 450C368 466 344 474 328 464C322 460 320 454 320 448Z" fill="var(--h-wine)" fill-opacity="0.82"/>
                        <path d="M318 448C340 442 364 442 384 450" stroke="var(--h-ink)" stroke-width="2.6" stroke-linecap="round"/>

                        <path d="M176 344C160 336 148 350 152 372C156 394 176 408 194 402" stroke="var(--h-ink)" stroke-width="3" stroke-linecap="round"/>
                        <path d="M178 370C172 374 170 382 176 388" stroke="var(--h-ink)" stroke-width="2.2" stroke-linecap="round"/>

                        <path d="M214 488C220 548 206 604 198 642C230 668 290 682 342 670C370 664 394 648 408 626C396 574 386 520 388 470" stroke="var(--h-ink)" stroke-width="3" stroke-linecap="round"/>
                        <path d="M224 574C260 606 322 614 380 592" stroke="var(--h-ink)" stroke-width="2.4" stroke-linecap="round"/>

                        <g class="rj-lbch-glass-group">
                            <path d="M426 372C426 330 452 308 498 308C544 308 570 330 570 372C570 420 544 462 498 470C452 462 426 420 426 372Z" fill="url(#{{ $uid }}-glass)" stroke="var(--h-ink)" stroke-width="3"/>
                            <ellipse cx="498" cy="308" rx="72" ry="16" fill="#ffffff" fill-opacity="0.45" stroke="var(--h-ink)" stroke-width="2.6"/>
                            <path class="rj-lbch-wine-liquid" d="M436 386C460 398 536 398 560 386C556 426 534 458 498 466C462 458 440 426 436 386Z" fill="url(#{{ $uid }}-wine)"/>
                            <ellipse class="rj-lbch-wine-top" cx="498" cy="386" rx="62" ry="11" fill="#c9384c"/>
                            <path d="M498 468V578" stroke="var(--h-ink)" stroke-width="3.2" stroke-linecap="round"/>
                            <path d="M444 588C444 576 466 570 498 570C530 570 552 576 552 588C552 598 530 604 498 604C466 604 444 598 444 588Z" fill="#ffffff" fill-opacity="0.5" stroke="var(--h-ink)" stroke-width="3"/>

                            <g class="rj-lbch-hand">
                                <path d="M372 566C386 534 420 518 454 522C478 525 502 536 520 552C530 560 528 574 514 576C504 578 494 570 484 562C480 578 460 588 440 584C412 578 384 592 372 566Z" fill="url(#{{ $uid }}-skin)" stroke="var(--h-ink)" stroke-width="3" stroke-linejoin="round"/>
                                <path d="M430 536C452 532 476 538 496 552" stroke="var(--h-ink)" stroke-width="2.2" stroke-linecap="round"/>
                                <path d="M418 554C442 548 468 554 488 566" stroke="var(--h-ink)" stroke-width="2.2" stroke-linecap="round"/>
                                <path d="M406 570C432 562 456 566 474 576" stroke="var(--h-ink)" stroke-width="2.2" stroke-linecap="round"/>
                            </g>

                            <g class="rj-lbch-spark" fill="var(--h-gold)">
                                <path d="M588 290L592 302L604 306L592 310L588 322L584 310L572 306L584 302Z"/>
                                <path d="M394 286L397 295L406 298L397 301L394 310L391 301L382 298L391 295Z" opacity="0.75"/>
                            </g>
                        </g>

                        <g class="rj-lbch-aroma" stroke="var(--h-gold)" stroke-width="2.2" stroke-linecap="round" fill="none">
                            <path d="M468 280C460 262 476 250 468 232C460 214 476 202 470 184"/>
                            <path d="M498 272C492 256 506 244 498 228C490 212 506 200 500 184"/>
                            <path d="M528 280C522 264 538 252 530 236C522 220 538 208 532 192"/>
                        </g>
                    </svg>
                @endif
            </div>

        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Manrope:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lbch {
            position: relative;
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            isolation: isolate;
            font-family: 'Manrope', var(--rj-font-body, sans-serif);
            padding: clamp(24px, 4vw, 56px);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lbch-backdrop {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lbch-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.4;
        }

        #{{ $uid }} .rj-lbch-glow-gold {
            width: min(60vw, 560px);
            height: min(60vw, 560px);
            top: 8%;
            left: 12%;
            background: radial-gradient(circle, color-mix(in srgb, var(--h-gold) 42%, transparent), transparent 70%);
            animation: lbchGlowA 14s ease-in-out infinite alternate;
        }

        #{{ $uid }} .rj-lbch-glow-wine {
            width: min(50vw, 480px);
            height: min(50vw, 480px);
            bottom: 6%;
            right: 10%;
            background: radial-gradient(circle, color-mix(in srgb, var(--h-wine) 28%, transparent), transparent 72%);
            animation: lbchGlowB 17s ease-in-out infinite alternate;
        }

        #{{ $uid }} .rj-lbch-stage {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #{{ $uid }} .rj-lbch-composition {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 960px;
            gap: clamp(-60px, -4vw, -20px);
        }

        #{{ $uid }} .rj-lbch-in {
            opacity: 0;
            transform: translateY(26px);
            animation: lbchReveal 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        #{{ $uid }} .rj-lbch-logo-block {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            flex: 0 1 420px;
            animation-delay: 0.15s;
        }

        #{{ $uid }} .rj-lbch-logo-img img {
            max-height: clamp(220px, 34vh, 360px);
            width: auto;
            display: block;
            object-fit: contain;
        }

        #{{ $uid }} .rj-lbch-emblem-svg {
            width: clamp(150px, 22vw, 230px);
            height: auto;
            display: block;
            overflow: visible;
            filter: drop-shadow(0 16px 28px color-mix(in srgb, var(--h-gold) 24%, transparent));
        }

        #{{ $uid }} .rj-lbch-rays {
            transform-origin: 100px 87px;
            animation: lbchRays 6s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-star {
            transform-origin: 100px 87px;
            animation: lbchStar 3.2s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-sheen {
            opacity: 0;
            animation: lbchSheen 5.5s ease-in-out infinite;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lbch-logo-type {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            margin-top: 18px;
        }

        #{{ $uid }} .rj-lbch-brand-top {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(32px, 4.4vw, 56px);
            font-weight: 700;
            letter-spacing: 0.2em;
            line-height: 1;
            color: var(--h-ink);
            padding-left: 0.2em;
        }

        #{{ $uid }} .rj-lbch-brand-city {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            font-size: clamp(13px, 1.4vw, 17px);
            font-weight: 700;
            letter-spacing: 0.38em;
            color: var(--h-ink);
            opacity: 0.86;
            padding-left: 0.38em;
        }

        #{{ $uid }} .rj-lbch-brand-city i {
            display: inline-block;
            width: clamp(28px, 4vw, 48px);
            height: 1.5px;
            background: var(--h-gold);
        }

        #{{ $uid }} .rj-lbch-brand-sub {
            font-size: clamp(10px, 1vw, 12px);
            font-weight: 600;
            letter-spacing: 0.42em;
            color: var(--h-ink);
            opacity: 0.62;
            padding-left: 0.42em;
        }

        #{{ $uid }} .rj-lbch-sub {
            margin: 16px 0 0;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-style: italic;
            font-size: clamp(16px, 1.7vw, 21px);
            font-weight: 600;
            color: var(--h-wine);
            opacity: 0.9;
        }

        #{{ $uid }} .rj-lbch-woman-block {
            position: relative;
            z-index: 1;
            flex: 0 1 520px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin-left: clamp(-70px, -5vw, -24px);
            animation-delay: 0.3s;
        }

        #{{ $uid }} .rj-lbch-woman-img,
        #{{ $uid }} .rj-lbch-woman-svg {
            width: 100%;
            height: auto;
            max-height: 78vh;
            display: block;
            filter: drop-shadow(0 24px 40px rgba(41, 35, 26, 0.14));
        }

        #{{ $uid }} .rj-lbch-glass-group {
            transform-origin: 498px 470px;
            animation: lbchGlassSway 5.2s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-wine-liquid {
            transform-origin: 498px 426px;
            animation: lbchWineWave 3.6s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-wine-top {
            animation: lbchWineRipple 3.6s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-aroma {
            animation: lbchAroma 4s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-spark {
            animation: lbchSpark 2.8s ease-in-out infinite;
        }

        @keyframes lbchReveal {
            to { opacity: 1; transform: none; }
        }

        @keyframes lbchRays {
            0%, 100% { opacity: 0.85; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.03); }
        }

        @keyframes lbchStar {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.18); }
        }

        @keyframes lbchSheen {
            0%, 55% { opacity: 0; transform: translateX(-36px); }
            75% { opacity: 1; }
            100% { opacity: 0; transform: translateX(36px); }
        }

        @keyframes lbchGlassSway {
            0%, 100% { transform: rotate(0deg) translateY(0); }
            50% { transform: rotate(-2deg) translateY(-4px); }
        }

        @keyframes lbchWineWave {
            0%, 100% { transform: translateY(0) scaleY(1); }
            50% { transform: translateY(-2px) scaleY(1.03); }
        }

        @keyframes lbchWineRipple {
            0%, 100% { transform: scaleX(1); }
            50% { transform: scaleX(1.04); }
        }

        @keyframes lbchAroma {
            0%, 100% { transform: translateY(0); opacity: 0.75; }
            50% { transform: translateY(-8px); opacity: 1; }
        }

        @keyframes lbchSpark {
            0%, 100% { opacity: 0.45; transform: scale(0.92); }
            50% { opacity: 1; transform: scale(1.12); }
        }

        @keyframes lbchGlowA {
            to { transform: translate(-24px, 28px) scale(1.08); }
        }

        @keyframes lbchGlowB {
            to { transform: translate(28px, -20px) scale(0.95); }
        }

        @media (max-width: 860px) {
            #{{ $uid }} .rj-lbch-composition {
                flex-direction: column;
                gap: 12px;
            }

            #{{ $uid }} .rj-lbch-logo-block {
                order: 2;
                flex: 0 0 auto;
            }

            #{{ $uid }} .rj-lbch-woman-block {
                order: 1;
                flex: 0 0 auto;
                margin-left: 0;
                margin-top: -16px;
                max-width: 320px;
            }

            #{{ $uid }} .rj-lbch-woman-svg,
            #{{ $uid }} .rj-lbch-woman-img {
                max-height: 44vh;
            }

            #{{ $uid }} .rj-lbch-emblem-svg {
                width: 140px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} *,
            #{{ $uid }} *::before,
            #{{ $uid }} *::after {
                animation: none !important;
                transition: none !important;
            }

            #{{ $uid }} .rj-lbch-in {
                opacity: 1;
                transform: none;
            }
        }
    </style>

    <script>
        (function () {
            var root = document.getElementById('{{ $uid }}');
            if (!root) return;

            var target = root.querySelector('[data-lbch-tilt]');
            if (!target || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            root.addEventListener('pointermove', function (e) {
                var r = root.getBoundingClientRect();
                var x = (e.clientX - r.left) / r.width - 0.5;
                var y = (e.clientY - r.top) / r.height - 0.5;
                target.style.transform = 'perspective(1100px) rotateY(' + (x * 4).toFixed(2) + 'deg) rotateX(' + (-y * 3.5).toFixed(2) + 'deg)';
            });

            root.addEventListener('pointerleave', function () {
                target.style.transform = '';
            });
        })();
    </script>
</section>