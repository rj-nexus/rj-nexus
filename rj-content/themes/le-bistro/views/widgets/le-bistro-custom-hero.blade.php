@php
    $uid = 'lbch_' . substr(md5(uniqid('', true)), 0, 8);

    $logoImage     = trim((string) ($settings['logo_image'] ?? ''));
    $womanImage    = trim((string) ($settings['woman_image'] ?? ''));
    $brandTop      = trim((string) ($settings['brand_top'] ?? 'MERCI'));
    $brandCity     = trim((string) ($settings['brand_city'] ?? 'BAKU'));
    $brandBottom   = trim((string) ($settings['brand_bottom'] ?? 'RESTAURANT'));
    $eyebrow       = trim((string) ($settings['eyebrow'] ?? __('Authentic Flavours in Old Baku')));
    $titleLine1    = trim((string) ($settings['title_line_1'] ?? __('Where taste meets')));
    $titleLine2    = trim((string) ($settings['title_line_2'] ?? __('tradition')));
    $description   = trim((string) ($settings['description'] ?? __('Discover modern Azerbaijani cuisine and timeless hospitality in the heart of Icherisheher.')));

    $ctaPrimaryText   = trim((string) ($settings['cta_primary_text'] ?? __('Book a Table')));
    $ctaPrimaryUrl    = trim((string) ($settings['cta_primary_url'] ?? '#book'));
    $ctaSecondaryText = trim((string) ($settings['cta_secondary_text'] ?? __('Explore Menu')));
    $ctaSecondaryUrl  = trim((string) ($settings['cta_secondary_url'] ?? '#menu'));

    $badgeNumber = trim((string) ($settings['badge_number'] ?? '24'));
    $badgeLabel  = trim((string) ($settings['badge_label'] ?? __('Years of Hospitality')));
    $noteTitle   = trim((string) ($settings['note_title'] ?? __('Chef’s Signature')));
    $noteText    = trim((string) ($settings['note_text'] ?? __('Seasonal Tasting Menu · Old City')));

    $bgColor   = trim((string) ($settings['bg_color'] ?? '#f7f2e8'));
    $inkColor  = trim((string) ($settings['ink_color'] ?? '#29231a'));
    $goldColor = trim((string) ($settings['gold_color'] ?? '#9b7b28'));
    $wineColor = trim((string) ($settings['wine_color'] ?? '#7a1f2c'));

    $titleWords = preg_split('/\s+/', $titleLine1, -1, PREG_SPLIT_NO_EMPTY) ?: [];
@endphp

<section class="rj-lbch" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $inkColor }}; --h-bg: {{ $bgColor }}; --h-ink: {{ $inkColor }}; --h-gold: {{ $goldColor }}; --h-accent: {{ $wineColor }};">
    <div class="rj-lbch-aura" aria-hidden="true">
        <span class="rj-lbch-orb rj-lbch-orb-1"></span>
        <span class="rj-lbch-orb rj-lbch-orb-2"></span>
        <span class="rj-lbch-grain"></span>
        <svg class="rj-lbch-arch-lines" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="xMidYMid slice">
            <path d="M180 900V350C180 180 360 60 720 60C1080 60 1260 180 1260 350V900" stroke="currentColor" stroke-opacity="0.09" stroke-width="1.5"/>
            <path d="M230 900V356C230 206 392 100 720 100C1048 100 1210 206 1210 356V900" stroke="currentColor" stroke-opacity="0.06" stroke-width="1.2" stroke-dasharray="6 8"/>
            <path d="M720 60V900" stroke="currentColor" stroke-opacity="0.05" stroke-width="1"/>
        </svg>
    </div>

    <div class="rj-lbch-inner">
        <div class="rj-lbch-grid">

            <div class="rj-lbch-copy">
                <div class="rj-lbch-brand rj-lbch-reveal" style="--i:0;">
                    @if($logoImage !== '')
                        <div class="rj-lbch-logo-media">
                            <img src="{{ $logoImage }}" alt="{{ $brandTop }} {{ $brandCity }}">
                        </div>
                    @else
                        <div class="rj-lbch-emblem" aria-label="{{ $brandTop }} {{ $brandCity }} {{ $brandBottom }}">
                            <svg class="rj-lbch-emblem-svg" viewBox="0 0 180 250" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="{{ $uid }}-gold" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="var(--h-gold)" stop-opacity="0.98"/>
                                        <stop offset="50%" stop-color="#c7a44b"/>
                                        <stop offset="100%" stop-color="var(--h-gold)" stop-opacity="0.85"/>
                                    </linearGradient>
                                    <linearGradient id="{{ $uid }}-shine" x1="0" y1="0" x2="1" y2="0">
                                        <stop offset="0%" stop-color="transparent"/>
                                        <stop offset="50%" stop-color="#ffffff" stop-opacity="0.6"/>
                                        <stop offset="100%" stop-color="transparent"/>
                                    </linearGradient>
                                </defs>
                                <rect x="36" y="6" width="108" height="196" rx="54" stroke="url(#{{ $uid }}-gold)" stroke-width="4.5"/>
                                <g class="rj-lbch-rays" stroke="url(#{{ $uid }}-gold)" stroke-width="2.4" stroke-linecap="round">
                                    <path d="M90 26V54"/>
                                    <path d="M72 34L79 59"/>
                                    <path d="M108 34L101 59"/>
                                    <path d="M55 49L72 69"/>
                                    <path d="M125 49L108 69"/>
                                    <path d="M44 72L66 84"/>
                                    <path d="M136 72L114 84"/>
                                </g>
                                <path class="rj-lbch-star" d="M90 70L93.5 76.5L100 80L93.5 83.5L90 90L86.5 83.5L80 80L86.5 76.5L90 70Z" fill="url(#{{ $uid }}-gold)"/>
                                <path class="rj-lbch-m" d="M56 148V104H67L90 135L113 104H124V148H111V122L90 151L69 122V148H56Z" fill="url(#{{ $uid }}-gold)"/>
                                <path d="M50 148H130" stroke="url(#{{ $uid }}-gold)" stroke-width="3" stroke-linecap="round"/>
                                <path d="M45 170C45 155 60 148 72 158C82 166 85 184 85 196" stroke="url(#{{ $uid }}-gold)" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M135 170C135 155 120 148 108 158C98 166 95 184 95 196" stroke="url(#{{ $uid }}-gold)" stroke-width="2.6" stroke-linecap="round"/>
                                <path d="M83 196V164M97 196V164" stroke="url(#{{ $uid }}-gold)" stroke-width="2.4" stroke-linecap="round"/>
                                <path class="rj-lbch-sheen" d="M36 6H144V202H36Z" fill="url(#{{ $uid }}-shine)"/>
                            </svg>

                            <div class="rj-lbch-brand-type">
                                <span class="rj-lbch-brand-top">{{ $brandTop }}</span>
                                <span class="rj-lbch-brand-city"><i></i>{{ $brandCity }}<i></i></span>
                                <span class="rj-lbch-brand-sub">{{ $brandBottom }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                @if($eyebrow !== '')
                    <div class="rj-lbch-eyebrow rj-lbch-reveal" style="--i:1;">
                        <span class="rj-lbch-eyebrow-line"></span>
                        <span class="rj-lbch-eyebrow-text">{{ $eyebrow }}</span>
                    </div>
                @endif

                <h1 class="rj-lbch-title rj-lbch-reveal" style="--i:2;">
                    @if(!empty($titleWords))
                        <span class="rj-lbch-title-line rj-lbch-title-line-1">
                            @foreach($titleWords as $wIndex => $word)
                                <span class="rj-lbch-word" style="--w:{{ $wIndex }};">{{ $word }}</span>
                            @endforeach
                        </span>
                    @endif
                    @if($titleLine2 !== '')
                        <span class="rj-lbch-title-line rj-lbch-title-line-2">
                            <span class="rj-lbch-accent-text">{{ $titleLine2 }}</span>
                        </span>
                    @endif
                </h1>

                @if($description !== '')
                    <p class="rj-lbch-desc rj-lbch-reveal" style="--i:3;">{{ $description }}</p>
                @endif

                <div class="rj-lbch-actions rj-lbch-reveal" style="--i:4;">
                    @if($ctaPrimaryText !== '')
                        <a href="{{ $ctaPrimaryUrl }}" class="rj-lbch-btn rj-lbch-btn-primary">
                            <span>{{ $ctaPrimaryText }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </a>
                    @endif

                    @if($ctaSecondaryText !== '')
                        <a href="{{ $ctaSecondaryUrl }}" class="rj-lbch-btn rj-lbch-btn-ghost">
                            <span class="rj-lbch-btn-dot"></span>
                            <span>{{ $ctaSecondaryText }}</span>
                        </a>
                    @endif
                </div>

                <div class="rj-lbch-stats rj-lbch-reveal" style="--i:5;">
                    <div class="rj-lbch-stat">
                        <span class="rj-lbch-stat-num">{{ $badgeNumber }}</span>
                        <span class="rj-lbch-stat-label">{{ $badgeLabel }}</span>
                    </div>
                    <div class="rj-lbch-stat-divider"></div>
                    <div class="rj-lbch-note">
                        <span class="rj-lbch-note-title">{{ $noteTitle }}</span>
                        <span class="rj-lbch-note-text">{{ $noteText }}</span>
                    </div>
                </div>
            </div>

            <div class="rj-lbch-stage rj-lbch-reveal" style="--i:2;">
                <div class="rj-lbch-arch" aria-hidden="true">
                    <svg viewBox="0 0 460 620" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="{{ $uid }}-archg" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.72"/>
                                <stop offset="55%" stop-color="var(--h-gold)" stop-opacity="0.14"/>
                                <stop offset="100%" stop-color="var(--h-accent)" stop-opacity="0.07"/>
                            </linearGradient>
                        </defs>
                        <path d="M40 600V220C40 120.59 120.59 40 220 40C319.41 40 400 120.59 400 220V600H40Z" fill="url(#{{ $uid }}-archg)" stroke="var(--h-gold)" stroke-opacity="0.45" stroke-width="2"/>
                        <path d="M72 600V222C72 140.25 140.25 72 222 72C303.75 72 372 140.25 372 222V600" stroke="var(--h-gold)" stroke-opacity="0.28" stroke-width="1.2" stroke-dasharray="4 6"/>
                    </svg>
                </div>

                <div class="rj-lbch-portrait" data-lbch-tilt>
                    @if($womanImage !== '')
                        <img src="{{ $womanImage }}" alt="{{ __('Restaurant illustration') }}" class="rj-lbch-portrait-img">
                    @else
                        <svg class="rj-lbch-portrait-svg" viewBox="0 0 620 760" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="{{ $uid }}-glass" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#ffffff" stop-opacity="0.78"/>
                                    <stop offset="100%" stop-color="#ffffff" stop-opacity="0.18"/>
                                </linearGradient>
                                <linearGradient id="{{ $uid }}-skin" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#fbf5ea"/>
                                    <stop offset="100%" stop-color="#efe2cd"/>
                                </linearGradient>
                            </defs>

                            <g class="rj-lbch-hair-back">
                                <path d="M148 270C136 180 190 102 292 98C396 94 458 164 452 272C448 344 476 430 438 520C420 562 390 590 358 606C346 558 368 510 372 450C376 380 348 332 312 300C268 262 196 266 148 270Z" fill="var(--h-ink)" fill-opacity="0.08"/>
                            </g>

                            <path d="M196 520C190 440 212 360 238 316C258 282 300 266 334 276C372 288 396 326 404 374C412 424 404 486 388 534C376 568 340 592 298 588C252 584 206 560 196 520Z" fill="url(#{{ $uid }}-skin)"/>

                            <path d="M192 352C182 300 206 246 254 220C302 194 364 206 392 254C416 296 414 356 406 404C398 456 386 514 352 558C332 584 292 600 256 586" stroke="var(--h-ink)" stroke-width="3.2" stroke-linecap="round"/>

                            <path d="M156 286C150 196 208 118 302 114C398 110 464 184 454 292C448 368 474 462 432 552C412 596 380 624 342 638" stroke="var(--h-ink)" stroke-width="3.4" stroke-linecap="round"/>
                            <path d="M188 268C208 228 250 204 296 202C348 200 392 228 414 276" stroke="var(--h-ink)" stroke-width="2.6" stroke-linecap="round"/>
                            <path d="M352 274C376 306 390 350 392 398C394 448 384 494 366 530" stroke="var(--h-ink)" stroke-width="2.4" stroke-linecap="round"/>

                            <path class="rj-lbch-eye" d="M276 360C292 348 318 348 334 360" stroke="var(--h-ink)" stroke-width="3" stroke-linecap="round"/>
                            <path class="rj-lbch-eye" d="M276 360C290 368 318 368 334 360" stroke="var(--h-ink)" stroke-width="2.4" stroke-linecap="round"/>
                            <circle cx="306" cy="359" r="5.5" fill="var(--h-ink)"/>
                            <circle cx="308" cy="357" r="1.8" fill="#fff"/>

                            <path class="rj-lbch-eye" d="M372 366C384 358 402 358 414 367" stroke="var(--h-ink)" stroke-width="2.8" stroke-linecap="round"/>
                            <path class="rj-lbch-eye" d="M372 366C384 373 402 373 414 367" stroke="var(--h-ink)" stroke-width="2.2" stroke-linecap="round"/>
                            <circle cx="393" cy="366" r="4.6" fill="var(--h-ink)"/>

                            <path d="M332 372C340 392 344 408 356 414C346 422 336 422 328 416" stroke="var(--h-ink)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M320 448C338 444 362 444 380 450C368 466 344 474 328 464C322 460 320 454 320 448Z" fill="var(--h-accent)" fill-opacity="0.8"/>
                            <path d="M318 448C340 442 364 442 384 450" stroke="var(--h-ink)" stroke-width="2.6" stroke-linecap="round"/>

                            <path d="M176 344C160 336 148 350 152 372C156 394 176 408 194 402" stroke="var(--h-ink)" stroke-width="3" stroke-linecap="round"/>
                            <path d="M178 370C172 374 170 382 176 388" stroke="var(--h-ink)" stroke-width="2.2" stroke-linecap="round"/>

                            <path d="M214 488C220 548 206 604 198 642C230 668 290 682 342 670C370 664 394 648 408 626C396 574 386 520 388 470" stroke="var(--h-ink)" stroke-width="3" stroke-linecap="round"/>
                            <path d="M224 574C260 606 322 614 380 592" stroke="var(--h-ink)" stroke-width="2.4" stroke-linecap="round"/>

                            <g class="rj-lbch-glass-group">
                                <path d="M426 372C426 330 452 308 498 308C544 308 570 330 570 372C570 420 544 462 498 470C452 462 426 420 426 372Z" fill="url(#{{ $uid }}-glass)" stroke="var(--h-ink)" stroke-width="3"/>
                                <ellipse cx="498" cy="308" rx="72" ry="16" fill="#ffffff" fill-opacity="0.45" stroke="var(--h-ink)" stroke-width="2.6"/>
                                <path d="M498 468V578" stroke="var(--h-ink)" stroke-width="3.2" stroke-linecap="round"/>
                                <path d="M444 588C444 576 466 570 498 570C530 570 552 576 552 588C552 598 530 604 498 604C466 604 444 598 444 588Z" fill="#ffffff" fill-opacity="0.5" stroke="var(--h-ink)" stroke-width="3"/>

                                <g class="rj-lbch-hand">
                                    <path d="M372 566C386 534 420 518 454 522C478 525 502 536 520 552C530 560 528 574 514 576C504 578 494 570 484 562C480 578 460 588 440 584C412 578 384 592 372 566Z" fill="url(#{{ $uid }}-skin)" stroke="var(--h-ink)" stroke-width="3" stroke-linejoin="round"/>
                                    <path d="M430 536C452 532 476 538 496 552" stroke="var(--h-ink)" stroke-width="2.2" stroke-linecap="round"/>
                                    <path d="M418 554C442 548 468 554 488 566" stroke="var(--h-ink)" stroke-width="2.2" stroke-linecap="round"/>
                                    <path d="M406 570C432 562 456 566 474 576" stroke="var(--h-ink)" stroke-width="2.2" stroke-linecap="round"/>
                                </g>

                                <g class="rj-lbch-glass-spark" fill="var(--h-gold)">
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

                <div class="rj-lbch-seal" aria-hidden="true">
                    <svg viewBox="0 0 120 120" class="rj-lbch-seal-svg">
                        <defs>
                            <path id="{{ $uid }}-circle" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/>
                        </defs>
                        <circle cx="60" cy="60" r="56" fill="none" stroke="var(--h-gold)" stroke-opacity="0.35" stroke-width="1"/>
                        <text fill="var(--h-gold)" font-size="9.5" font-weight="700" letter-spacing="2.6">
                            <textPath href="#{{ $uid }}-circle">{{ $brandTop }} · {{ $brandCity }} · {{ $brandBottom }} · </textPath>
                        </text>
                        <path d="M60 42L64.2 51.8L74 56L64.2 60.2L60 70L55.8 60.2L46 56L55.8 51.8Z" fill="var(--h-gold)"/>
                    </svg>
                </div>

                <div class="rj-lbch-badge-card">
                    <span class="rj-lbch-badge-num">{{ $badgeNumber }}</span>
                    <span class="rj-lbch-badge-lbl">{{ $badgeLabel }}</span>
                </div>
            </div>

        </div>
    </div>

    <div class="rj-lbch-scroll" aria-hidden="true">
        <span class="rj-lbch-scroll-line"></span>
        <span class="rj-lbch-scroll-text">{{ __('Scroll') }}</span>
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
            overflow: hidden;
            isolation: isolate;
            font-family: 'Manrope', var(--rj-font-body, sans-serif);
            padding: clamp(40px, 6vw, 72px) clamp(18px, 4vw, 56px);
            border-bottom: 1px solid color-mix(in srgb, var(--h-gold) 26%, transparent);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lbch-aura {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lbch-arch-lines {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            color: var(--h-ink);
        }

        #{{ $uid }} .rj-lbch-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(72px);
            opacity: 0.42;
        }

        #{{ $uid }} .rj-lbch-orb-1 {
            width: 480px;
            height: 480px;
            top: -140px;
            right: -100px;
            background: radial-gradient(circle, color-mix(in srgb, var(--h-gold) 42%, transparent), transparent 70%);
            animation: lbchFloatA 14s ease-in-out infinite alternate;
        }

        #{{ $uid }} .rj-lbch-orb-2 {
            width: 400px;
            height: 400px;
            bottom: -150px;
            left: -90px;
            background: radial-gradient(circle, color-mix(in srgb, var(--h-accent) 28%, transparent), transparent 72%);
            animation: lbchFloatB 17s ease-in-out infinite alternate;
        }

        #{{ $uid }} .rj-lbch-grain {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(color-mix(in srgb, var(--h-ink) 7%, transparent) 1px, transparent 0);
            background-size: 24px 24px;
            opacity: 0.32;
        }

        #{{ $uid }} .rj-lbch-inner {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1260px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lbch-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.06fr) minmax(0, 0.94fr);
            gap: clamp(28px, 5vw, 64px);
            align-items: center;
        }

        #{{ $uid }} .rj-lbch-reveal {
            opacity: 0;
            transform: translateY(22px);
            animation: lbchReveal 0.85s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            animation-delay: calc(var(--i, 0) * 90ms + 80ms);
        }

        #{{ $uid }} .rj-lbch-brand {
            margin-bottom: 20px;
        }

        #{{ $uid }} .rj-lbch-logo-media img {
            max-height: 112px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        #{{ $uid }} .rj-lbch-emblem {
            display: inline-flex;
            align-items: center;
            gap: 18px;
        }

        #{{ $uid }} .rj-lbch-emblem-svg {
            width: 80px;
            height: 112px;
            flex-shrink: 0;
            overflow: visible;
        }

        #{{ $uid }} .rj-lbch-rays {
            animation: lbchRays 6s ease-in-out infinite;
            transform-origin: 90px 80px;
        }

        #{{ $uid }} .rj-lbch-star {
            animation: lbchPulseStar 3.2s ease-in-out infinite;
            transform-origin: 90px 80px;
        }

        #{{ $uid }} .rj-lbch-sheen {
            opacity: 0;
            animation: lbchSheen 5.6s ease-in-out infinite;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lbch-brand-type {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        #{{ $uid }} .rj-lbch-brand-top {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(22px, 2.4vw, 30px);
            font-weight: 700;
            letter-spacing: 0.22em;
            line-height: 1;
            color: var(--h-ink);
        }

        #{{ $uid }} .rj-lbch-brand-city {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.34em;
            color: var(--h-ink);
            opacity: 0.85;
        }

        #{{ $uid }} .rj-lbch-brand-city i {
            display: inline-block;
            width: 26px;
            height: 1px;
            background: var(--h-gold);
        }

        #{{ $uid }} .rj-lbch-brand-sub {
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: 0.36em;
            color: var(--h-ink);
            opacity: 0.6;
        }

        #{{ $uid }} .rj-lbch-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        #{{ $uid }} .rj-lbch-eyebrow-line {
            width: 34px;
            height: 1.5px;
            background: var(--h-gold);
        }

        #{{ $uid }} .rj-lbch-eyebrow-text {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--h-gold);
        }

        #{{ $uid }} .rj-lbch-title {
            margin: 0 0 18px;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(42px, 5.6vw, 74px);
            font-weight: 600;
            line-height: 1.02;
            letter-spacing: -0.02em;
            color: var(--h-ink);
        }

        #{{ $uid }} .rj-lbch-title-line {
            display: block;
        }

        #{{ $uid }} .rj-lbch-word {
            display: inline-block;
            margin-right: 0.24em;
            animation: lbchWord 0.9s cubic-bezier(0.2, 0.9, 0.2, 1) both;
            animation-delay: calc(var(--w, 0) * 110ms + 260ms);
        }

        #{{ $uid }} .rj-lbch-accent-text {
            position: relative;
            display: inline-block;
            font-style: italic;
            color: var(--h-accent);
            background: linear-gradient(100deg, var(--h-accent) 0%, var(--h-gold) 45%, var(--h-accent) 75%, var(--h-gold) 100%);
            background-size: 220% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: lbchShimmer 6s linear infinite;
            padding-bottom: 6px;
        }

        #{{ $uid }} .rj-lbch-accent-text::after {
            content: '';
            position: absolute;
            left: 2px;
            right: 2px;
            bottom: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--h-gold), var(--h-accent), transparent);
            transform-origin: left center;
            animation: lbchUnderline 4.5s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-desc {
            margin: 0 0 28px;
            max-width: 520px;
            font-size: clamp(14.5px, 1.2vw, 16.5px);
            line-height: 1.7;
            color: var(--h-ink);
            opacity: 0.8;
        }

        #{{ $uid }} .rj-lbch-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 26px;
        }

        #{{ $uid }} .rj-lbch-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 26px;
            border-radius: 999px;
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-decoration: none;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, border-color 0.25s ease;
        }

        #{{ $uid }} .rj-lbch-btn svg {
            width: 16px;
            height: 16px;
            transition: transform 0.25s ease;
        }

        #{{ $uid }} .rj-lbch-btn-primary {
            background: linear-gradient(135deg, var(--h-accent) 0%, #962b3a 55%, var(--h-gold) 140%);
            color: #ffffff;
            box-shadow: 0 14px 28px -12px color-mix(in srgb, var(--h-accent) 65%, transparent);
            border: 1px solid color-mix(in srgb, var(--h-gold) 45%, transparent);
        }

        #{{ $uid }} .rj-lbch-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px -12px color-mix(in srgb, var(--h-accent) 78%, transparent);
        }

        #{{ $uid }} .rj-lbch-btn-primary:hover svg {
            transform: translateX(4px);
        }

        #{{ $uid }} .rj-lbch-btn-ghost {
            background: color-mix(in srgb, #ffffff 65%, transparent);
            border: 1px solid color-mix(in srgb, var(--h-gold) 42%, transparent);
            color: var(--h-ink);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        #{{ $uid }} .rj-lbch-btn-ghost:hover {
            border-color: var(--h-gold);
            color: var(--h-accent);
            transform: translateY(-2px);
        }

        #{{ $uid }} .rj-lbch-btn-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--h-gold);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--h-gold) 22%, transparent);
        }

        #{{ $uid }} .rj-lbch-stats {
            display: inline-flex;
            align-items: center;
            gap: 20px;
            padding: 14px 20px;
            border-radius: 16px;
            background: color-mix(in srgb, #ffffff 62%, transparent);
            border: 1px solid color-mix(in srgb, var(--h-gold) 28%, transparent);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        #{{ $uid }} .rj-lbch-stat {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        #{{ $uid }} .rj-lbch-stat-num {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 28px;
            font-weight: 700;
            line-height: 1;
            color: var(--h-accent);
        }

        #{{ $uid }} .rj-lbch-stat-label {
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--h-ink);
            opacity: 0.65;
        }

        #{{ $uid }} .rj-lbch-stat-divider {
            width: 1px;
            height: 36px;
            background: color-mix(in srgb, var(--h-gold) 38%, transparent);
        }

        #{{ $uid }} .rj-lbch-note {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        #{{ $uid }} .rj-lbch-note-title {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--h-gold);
        }

        #{{ $uid }} .rj-lbch-note-text {
            font-size: 12.5px;
            color: var(--h-ink);
            opacity: 0.78;
        }

        #{{ $uid }} .rj-lbch-stage {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 540px;
        }

        #{{ $uid }} .rj-lbch-arch {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lbch-arch svg {
            width: min(100%, 450px);
            height: auto;
            filter: drop-shadow(0 24px 40px color-mix(in srgb, var(--h-gold) 22%, transparent));
        }

        #{{ $uid }} .rj-lbch-portrait {
            position: relative;
            z-index: 2;
            width: min(100%, 450px);
            transition: transform 0.35s cubic-bezier(0.2, 0.8, 0.2, 1);
            will-change: transform;
        }

        #{{ $uid }} .rj-lbch-portrait-img,
        #{{ $uid }} .rj-lbch-portrait-svg {
            width: 100%;
            height: auto;
            display: block;
            filter: drop-shadow(0 22px 34px rgba(41, 35, 26, 0.14));
        }

        #{{ $uid }} .rj-lbch-glass-group {
            transform-origin: 498px 470px;
            animation: lbchGlassSway 5.2s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-aroma {
            animation: lbchAroma 4s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-glass-spark {
            animation: lbchSpark 2.8s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-seal {
            position: absolute;
            left: 2%;
            bottom: 6%;
            width: 104px;
            height: 104px;
            z-index: 4;
            opacity: 0.9;
            filter: drop-shadow(0 8px 18px rgba(41, 35, 26, 0.14));
        }

        #{{ $uid }} .rj-lbch-seal-svg {
            width: 100%;
            height: 100%;
            animation: lbchSpinSlow 22s linear infinite;
        }

        #{{ $uid }} .rj-lbch-badge-card {
            position: absolute;
            right: 0;
            bottom: 10%;
            z-index: 4;
            display: flex;
            flex-direction: column;
            padding: 12px 18px;
            border-radius: 14px;
            background: color-mix(in srgb, #ffffff 78%, transparent);
            border: 1px solid color-mix(in srgb, var(--h-gold) 42%, transparent);
            box-shadow: 0 16px 32px -16px rgba(41, 35, 26, 0.35);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            animation: lbchFloatCard 6s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-badge-num {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 26px;
            font-weight: 700;
            line-height: 1;
            color: var(--h-accent);
        }

        #{{ $uid }} .rj-lbch-badge-lbl {
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--h-ink);
            opacity: 0.7;
        }

        #{{ $uid }} .rj-lbch-scroll {
            position: absolute;
            left: 50%;
            bottom: 18px;
            transform: translateX(-50%);
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            z-index: 3;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lbch-scroll-line {
            width: 1.5px;
            height: 42px;
            background: linear-gradient(180deg, var(--h-gold), transparent);
            position: relative;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lbch-scroll-line::after {
            content: '';
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--h-accent);
            animation: lbchScrollDot 2.2s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lbch-scroll-text {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: var(--h-ink);
            opacity: 0.55;
        }

        @keyframes lbchReveal {
            to { opacity: 1; transform: none; }
        }

        @keyframes lbchWord {
            from { opacity: 0; transform: translateY(18px) rotate(2deg); }
            to { opacity: 1; transform: none; }
        }

        @keyframes lbchShimmer {
            0% { background-position: 0% center; }
            100% { background-position: 220% center; }
        }

        @keyframes lbchUnderline {
            0%, 100% { transform: scaleX(0.35); opacity: 0.5; }
            50% { transform: scaleX(1); opacity: 1; }
        }

        @keyframes lbchRays {
            0%, 100% { opacity: 0.85; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.03); }
        }

        @keyframes lbchPulseStar {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.18); }
        }

        @keyframes lbchSheen {
            0%, 55% { opacity: 0; transform: translateX(-40px); }
            75% { opacity: 1; }
            100% { opacity: 0; transform: translateX(40px); }
        }

        @keyframes lbchGlassSway {
            0%, 100% { transform: rotate(0deg) translateY(0); }
            50% { transform: rotate(-2deg) translateY(-4px); }
        }

        @keyframes lbchAroma {
            0%, 100% { transform: translateY(0); opacity: 0.75; }
            50% { transform: translateY(-8px); opacity: 1; }
        }

        @keyframes lbchSpark {
            0%, 100% { opacity: 0.45; transform: scale(0.92); }
            50% { opacity: 1; transform: scale(1.12); }
        }

        @keyframes lbchSpinSlow {
            to { transform: rotate(360deg); }
        }

        @keyframes lbchFloatCard {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes lbchFloatA {
            to { transform: translate(-24px, 28px) scale(1.08); }
        }

        @keyframes lbchFloatB {
            to { transform: translate(28px, -20px) scale(0.95); }
        }

        @keyframes lbchScrollDot {
            0% { top: -100%; }
            55% { top: 100%; }
            100% { top: 100%; }
        }

        @media (max-width: 1024px) {
            #{{ $uid }}.rj-lbch {
                min-height: 100vh;
                min-height: 100dvh;
            }

            #{{ $uid }} .rj-lbch-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            #{{ $uid }} .rj-lbch-stage {
                min-height: 420px;
                order: -1;
            }

            #{{ $uid }} .rj-lbch-portrait {
                width: min(100%, 340px);
            }

            #{{ $uid }} .rj-lbch-badge-card {
                right: 6%;
                bottom: 4%;
            }

            #{{ $uid }} .rj-lbch-seal {
                left: 6%;
                bottom: 4%;
                width: 86px;
                height: 86px;
            }
        }

        @media (max-width: 640px) {
            #{{ $uid }}.rj-lbch {
                padding: 36px 16px 56px;
            }

            #{{ $uid }} .rj-lbch-stats {
                width: 100%;
                flex-wrap: wrap;
                gap: 14px;
            }

            #{{ $uid }} .rj-lbch-stat-divider {
                display: none;
            }

            #{{ $uid }} .rj-lbch-btn {
                width: 100%;
            }

            #{{ $uid }} .rj-lbch-stage {
                min-height: 350px;
            }

            #{{ $uid }} .rj-lbch-portrait {
                width: min(100%, 290px);
            }

            #{{ $uid }} .rj-lbch-badge-card {
                right: 0;
                bottom: 2%;
                padding: 9px 13px;
            }

            #{{ $uid }} .rj-lbch-badge-num {
                font-size: 21px;
            }

            #{{ $uid }} .rj-lbch-seal {
                width: 70px;
                height: 70px;
                left: 0;
                bottom: 2%;
            }

            #{{ $uid }} .rj-lbch-scroll {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} *,
            #{{ $uid }} *::before,
            #{{ $uid }} *::after {
                animation: none !important;
                transition: none !important;
            }

            #{{ $uid }} .rj-lbch-reveal {
                opacity: 1;
                transform: none;
            }
        }
    </style>

    <script>
        (function () {
            var root = document.getElementById('{{ $uid }}');
            if (!root) return;

            var tiltTarget = root.querySelector('[data-lbch-tilt]');
            if (!tiltTarget || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            var stage = root.querySelector('.rj-lbch-stage');
            if (!stage) return;

            stage.addEventListener('pointermove', function (e) {
                var rect = stage.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;
                tiltTarget.style.transform = 'perspective(900px) rotateY(' + (x * 6).toFixed(2) + 'deg) rotateX(' + (-y * 5).toFixed(2) + 'deg) translateY(-3px)';
            });

            stage.addEventListener('pointerleave', function () {
                tiltTarget.style.transform = '';
            });
        })();
    </script>
</section>