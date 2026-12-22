@extends('le-bistro::layout')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Dancing+Script:wght@700&family=Inter:wght@400;500;600&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Dancing+Script:wght@700&family=Inter:wght@400;500;600&display=swap"></noscript>
    <style>
        :root {
            --lb-bg: #faf6f0;
            --lb-ink: #2d2418;
            --lb-ghost: #e8d5c4;
            --lb-accent: #b05c3a;
            --lb-gold: #c9a961;
            --lb-font-display: 'Playfair Display', serif;
            --lb-font-script: 'Dancing Script', cursive;
            --lb-font-body: 'Inter', sans-serif;
        }

        html.lb-lock { overflow: hidden; }

        .lb-menu-main {
            background: var(--lb-bg);
            color: var(--lb-ink);
            font-family: var(--lb-font-body);
        }

        .lb-menu-hero {
            position: relative;
            padding: clamp(44px, 8vh, 96px) clamp(20px, 5vw, 80px) clamp(12px, 2.5vh, 28px);
            text-align: center;
            overflow: hidden;
        }

        .lb-menu-hero::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--lb-gold), transparent);
        }

        .lb-cloche {
            position: relative;
            z-index: 3;
            width: clamp(110px, 22vw, 210px);
            margin: 0 auto clamp(4px, 1vh, 12px);
            pointer-events: none;
        }

        .lb-cloche svg { display: block; width: 100%; height: auto; overflow: visible; }

        .lb-cloche .lb-plate { fill: var(--lb-ghost); stroke: var(--lb-gold); stroke-width: 2.5; }
        .lb-cloche .lb-plate-in { fill: none; stroke: var(--lb-gold); stroke-width: 1.5; opacity: .7; }
        .lb-cloche .lb-food { fill: var(--lb-accent); opacity: .92; }
        .lb-cloche .lb-food-hl { fill: var(--lb-gold); opacity: .8; }
        .lb-cloche .lb-dome { fill: var(--lb-bg); stroke: var(--lb-gold); stroke-width: 3; }
        .lb-cloche .lb-dome-hl { fill: none; stroke: var(--lb-ghost); stroke-width: 4; stroke-linecap: round; }
        .lb-cloche .lb-rim { fill: var(--lb-bg); stroke: var(--lb-gold); stroke-width: 2.5; }
        .lb-cloche .lb-knob { fill: var(--lb-gold); }
        .lb-cloche .lb-steam-p { fill: none; stroke: var(--lb-accent); stroke-width: 3; stroke-linecap: round; opacity: 0; }
        .lb-cloche .lb-spark { fill: var(--lb-gold); opacity: 0; }

        .lb-cloche .lb-lid {
            transform-box: fill-box;
            transform-origin: 50% 100%;
            animation: lb-lid 8s cubic-bezier(.45, 0, .2, 1) infinite;
        }

        .lb-cloche .lb-steam { animation: lb-steam-int 8s ease-in-out infinite; }

        .lb-cloche .lb-steam-p { animation: lb-rise 3.2s ease-in infinite; }
        .lb-cloche .lb-steam-p.s2 { animation-delay: 1s; }
        .lb-cloche .lb-steam-p.s3 { animation-delay: 2s; }
        .lb-cloche .lb-steam-p.s4 { animation-delay: .5s; }
        .lb-cloche .lb-steam-p.s5 { animation-delay: 1.6s; }

        .lb-cloche .lb-spark { animation: lb-twinkle 8s ease-in-out infinite; }
        .lb-cloche .lb-spark.k2 { animation-delay: .35s; }
        .lb-cloche .lb-spark.k3 { animation-delay: .7s; }

        .lb-cloche .lb-food-g { animation: lb-food 8s ease-in-out infinite; transform-box: fill-box; transform-origin: 50% 100%; }

        .lb-cloche.lb-paused * { animation-play-state: paused !important; }

        @keyframes lb-lid {
            0%, 14% { transform: translate(0, 0) rotate(0); }
            30%, 68% { transform: translate(26px, -54px) rotate(14deg); }
            84%, 100% { transform: translate(0, 0) rotate(0); }
        }

        @keyframes lb-steam-int {
            0%, 14% { opacity: .3; }
            30%, 68% { opacity: 1; }
            84%, 100% { opacity: .3; }
        }

        @keyframes lb-rise {
            0% { transform: translateY(16px); opacity: 0; }
            30% { opacity: .85; }
            100% { transform: translateY(-26px); opacity: 0; }
        }

        @keyframes lb-twinkle {
            0%, 26% { opacity: 0; transform: scale(.4); }
            38%, 58% { opacity: 1; transform: scale(1); }
            72%, 100% { opacity: 0; transform: scale(.4); }
        }

        @keyframes lb-food {
            0%, 14% { transform: scale(1); }
            30%, 68% { transform: scale(1.04); }
            84%, 100% { transform: scale(1); }
        }

        .lb-ghost-title {
            font-family: var(--lb-font-display);
            font-weight: 900;
            font-size: clamp(80px, 20vw, 280px);
            line-height: 0.85;
            letter-spacing: 0.02em;
            color: var(--lb-ghost);
            text-transform: uppercase;
            margin-bottom: -30px;
            position: relative;
            z-index: 1;
            user-select: none;
        }

        .lb-script-subtitle {
            font-family: var(--lb-font-script);
            font-weight: 700;
            font-size: clamp(52px, 12vw, 160px);
            line-height: 1.1;
            color: var(--lb-accent);
            position: relative;
            z-index: 2;
            margin-bottom: clamp(18px, 3.5vh, 40px);
        }

        .lb-hero-intro {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: clamp(30px, 5vw, 80px);
            text-align: left;
            position: relative;
            z-index: 2;
        }

        .lb-hero-intro h3 {
            font-family: var(--lb-font-display);
            font-style: italic;
            font-weight: 700;
            font-size: clamp(18px, 1.6vw, 22px);
            color: var(--lb-ink);
            margin-bottom: 16px;
            line-height: 1.3;
        }

        .lb-hero-intro p {
            font-size: clamp(14px, 1vw, 15px);
            line-height: 1.7;
            color: var(--lb-ink);
            opacity: 0.85;
            margin-bottom: 16px;
        }

        .lb-menu-section {
            padding: clamp(28px, 4.5vh, 56px) clamp(20px, 5vw, 80px);
            max-width: 1400px;
            margin: 0 auto;
            content-visibility: auto;
            contain-intrinsic-size: auto 900px;
        }

        .lb-menu-hero + .lb-menu-section {
            padding-top: clamp(8px, 1.5vh, 20px);
        }

        @keyframes lb-up {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: none; }
        }

        .lb-ghost-title { animation: lb-up .6s cubic-bezier(.2, .7, .2, 1) both; }
        .lb-script-subtitle { animation: lb-up .6s cubic-bezier(.2, .7, .2, 1) .08s both; }
        .lb-hero-intro > * { animation: lb-up .6s cubic-bezier(.2, .7, .2, 1) both; }
        .lb-hero-intro > *:nth-child(1) { animation-delay: .16s; }
        .lb-hero-intro > *:nth-child(2) { animation-delay: .24s; }

        .lb-anim .lb-reveal {
            opacity: 0;
            transform: translateY(14px);
        }

        .lb-anim .lb-reveal.is-in {
            opacity: 1;
            transform: none;
            transition: opacity .5s ease var(--d, 0ms), transform .5s cubic-bezier(.2, .7, .2, 1) var(--d, 0ms);
        }

        .lb-category-title {
            font-family: var(--lb-font-display);
            font-weight: 900;
            font-size: clamp(36px, 6vw, 90px);
            color: var(--lb-ghost);
            text-transform: uppercase;
            letter-spacing: 0.02em;
            margin-bottom: clamp(18px, 3vh, 32px);
            position: relative;
        }

        .lb-category-title::after {
            content: "";
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 2px;
            background: var(--lb-gold);
        }

        .lb-menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: clamp(24px, 3vw, 48px);
        }

        .lb-menu-item {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 18px;
            padding: 24px 0;
            border-bottom: 1px solid var(--lb-ghost);
            cursor: pointer;
            transition: border-color 0.3s ease;
            outline: none;
            -webkit-tap-highlight-color: transparent;
        }

        .lb-menu-item:hover,
        .lb-menu-item.is-active {
            border-bottom-color: var(--lb-gold);
        }

        .lb-menu-item:focus-visible {
            outline: 2px solid var(--lb-gold);
            outline-offset: 4px;
            border-bottom-color: var(--lb-gold);
        }

        .lb-item-thumb {
            position: relative;
            flex: none;
            width: 84px;
            height: 84px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid var(--lb-gold);
            box-shadow: 0 0 0 4px var(--lb-bg), 0 8px 20px rgba(45, 36, 24, 0.16);
            background: var(--lb-ghost);
            transition: transform 0.4s cubic-bezier(.2, .8, .2, 1);
        }

        .lb-item-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s ease;
        }

        .lb-item-thumb .lb-thumb-ph {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--lb-font-display);
            font-style: italic;
            font-weight: 700;
            font-size: 34px;
            color: var(--lb-accent);
        }

        .lb-menu-item:hover .lb-item-thumb,
        .lb-menu-item.is-active .lb-item-thumb {
            transform: scale(1.07) rotate(-3deg);
        }

        .lb-menu-item:hover .lb-item-thumb img,
        .lb-menu-item.is-active .lb-item-thumb img {
            transform: scale(1.12);
        }

        .lb-item-body {
            flex: 1;
            min-width: 0;
        }

        .lb-item-source {
            display: block;
            font-size: 11px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #8b7355;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .lb-item-main {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 16px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .lb-item-name {
            font-family: var(--lb-font-display);
            font-style: italic;
            font-weight: 700;
            font-size: clamp(18px, 1.6vw, 24px);
            color: var(--lb-ink);
            flex: 1;
        }

        .lb-item-price-group {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
            flex-shrink: 0;
        }

        .lb-price-variant {
            display: flex;
            align-items: baseline;
            gap: 8px;
            font-size: 13px;
            color: #8b7355;
        }

        .lb-price-variant .amount {
            font-weight: 700;
            font-size: 16px;
            color: var(--lb-ink);
        }

        .lb-item-desc {
            font-size: 13px;
            line-height: 1.6;
            color: var(--lb-ink);
            opacity: 0.75;
            margin-top: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .lb-item-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 10px;
        }

        .lb-tag {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 3px 8px;
            border-radius: 12px;
        }

        .lb-item-more {
            display: block;
            margin-top: 10px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--lb-accent);
        }

        .lb-pop-bd {
            position: fixed;
            inset: 0;
            z-index: 9998;
            background: rgba(45, 36, 24, 0.45);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .lb-pop-bd.on { opacity: 1; visibility: visible; }

        .lb-pop {
            position: fixed;
            z-index: 9999;
            width: min(370px, calc(100vw - 24px));
            max-height: min(80vh, 660px);
            display: flex;
            flex-direction: column;
            background: var(--lb-bg);
            color: var(--lb-ink);
            font-family: var(--lb-font-body);
            border: 1px solid var(--lb-gold);
            border-radius: 16px;
            box-shadow: 0 28px 70px rgba(45, 36, 24, 0.28);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(10px) scale(0.97);
            transition: opacity 0.22s ease, transform 0.25s ease, visibility 0.22s ease;
        }

        .lb-pop.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: none;
        }

        .lb-pop-close {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 4;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--lb-gold);
            background: rgba(250, 246, 240, 0.94);
            color: var(--lb-ink);
            font-size: 24px;
            line-height: 1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .lb-pop-body {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            border-radius: inherit;
            scrollbar-width: thin;
            scrollbar-color: var(--lb-gold) transparent;
        }

        .lb-pop-body::-webkit-scrollbar { width: 6px; }
        .lb-pop-body::-webkit-scrollbar-thumb { background: var(--lb-gold); border-radius: 6px; }

        .lb-pop-hero {
            position: relative;
            height: 200px;
            background: var(--lb-ghost);
            border-radius: 15px 15px 0 0;
        }

        .lb-pop-img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }

        .lb-pop-hero::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 70px;
            background: linear-gradient(to top, var(--lb-bg), transparent);
        }

        .lb-pop-ph {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--lb-font-display);
            font-weight: 900;
            font-size: 110px;
            color: var(--lb-bg);
            border-radius: 15px 15px 0 0;
        }

        .lb-pop-price {
            position: absolute;
            right: 20px;
            bottom: -16px;
            z-index: 3;
            padding: 6px 16px;
            border-radius: 999px;
            background: var(--lb-accent);
            color: var(--lb-bg);
            font-family: var(--lb-font-display);
            font-weight: 700;
            font-size: 18px;
            box-shadow: 0 8px 20px rgba(176, 92, 58, 0.35);
        }

        .lb-pop-price s {
            opacity: 0.6;
            font-weight: 400;
            font-size: 13px;
            margin-right: 6px;
        }

        .lb-pop-main { padding: 30px 22px 24px; }

        .lb-pop-cat {
            font-size: 10px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--lb-accent);
            font-weight: 600;
        }

        .lb-pop-title {
            font-family: var(--lb-font-display);
            font-style: italic;
            font-weight: 700;
            font-size: 27px;
            line-height: 1.15;
            margin: 6px 0 12px;
            color: var(--lb-ink);
        }

        .lb-pop-desc {
            font-size: 13.5px;
            line-height: 1.7;
            opacity: 0.85;
            margin-top: 14px;
        }

        .lb-pop-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(92px, 1fr));
            gap: 10px;
            margin-top: 18px;
        }

        .lb-pop-stat {
            border: 1px solid var(--lb-ghost);
            border-radius: 12px;
            padding: 10px 8px;
            text-align: center;
        }

        .lb-pop-stat b {
            display: block;
            font-family: var(--lb-font-display);
            font-size: 20px;
            color: var(--lb-accent);
            line-height: 1.2;
        }

        .lb-pop-stat span {
            font-size: 10px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #8b7355;
        }

        .lb-pop-sec { margin-top: 18px; }

        .lb-pop-sec h5 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 9px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--lb-accent);
        }

        .lb-pop-sec h5::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--lb-ghost);
        }

        .lb-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .lb-chip {
            font-size: 12px;
            padding: 4px 11px;
            border-radius: 999px;
            background: var(--lb-ghost);
            color: var(--lb-ink);
        }

        .lb-chip.warn {
            background: rgba(176, 92, 58, 0.12);
            color: var(--lb-accent);
            border: 1px solid rgba(176, 92, 58, 0.35);
        }

        .lb-pop-note {
            font-size: 13px;
            line-height: 1.7;
            padding-left: 12px;
            border-left: 2px solid var(--lb-gold);
            opacity: 0.88;
        }

        .lb-pop.is-sheet {
            left: 0;
            right: 0;
            top: auto;
            bottom: 0;
            width: 100%;
            max-height: 86vh;
            max-height: 86dvh;
            border-radius: 22px 22px 0 0;
            border-bottom: 0;
            transform: translateY(105%);
        }

        .lb-pop.is-sheet.is-open { transform: translateY(0); }

        .lb-pop.is-sheet .lb-pop-body { padding-bottom: env(safe-area-inset-bottom); }
        .lb-pop.is-sheet .lb-pop-hero,
        .lb-pop.is-sheet .lb-pop-img,
        .lb-pop.is-sheet .lb-pop-ph { border-radius: 21px 21px 0 0; }

        @media (max-width: 900px) {
            .lb-menu-grid { grid-template-columns: repeat(2, 1fr); }
            .lb-hero-intro { grid-template-columns: 1fr; }
        }

        @media (max-width: 600px) {
            .lb-menu-grid { grid-template-columns: 1fr; }
            .lb-ghost-title { margin-bottom: -14px; }
            .lb-item-thumb { width: 68px; height: 68px; }
            .lb-item-thumb .lb-thumb-ph { font-size: 28px; }
            .lb-menu-item { gap: 14px; padding: 20px 0; }
            .lb-item-main {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
            .lb-item-price-group { align-items: flex-start; }
            .lb-item-desc { -webkit-line-clamp: 2; }
            .lb-pop-hero { height: 170px; }
            .lb-pop-main { padding: 28px 18px 22px; }
            .lb-pop-title { font-size: 24px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .lb-cloche *, .lb-item-thumb, .lb-item-thumb img, .lb-pop { animation: none !important; transition: none !important; }
            .lb-ghost-title, .lb-script-subtitle, .lb-hero-intro > * { animation: none !important; }
            .lb-anim .lb-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
            .lb-cloche .lb-steam-p { opacity: .6; }
        }
    </style>
@endpush

@section('content')
    <main class="lb-menu-main" data-close="{{ __('Close') }}">
        <script>document.currentScript.parentNode.classList.add('lb-anim');</script>

        <section class="lb-menu-hero">
            <div class="lb-cloche" aria-hidden="true">
                <svg viewBox="0 0 240 190" xmlns="http://www.w3.org/2000/svg">
                    <ellipse class="lb-plate" cx="120" cy="150" rx="104" ry="15"/>
                    <ellipse class="lb-plate-in" cx="120" cy="147" rx="76" ry="8"/>

                    <g class="lb-food-g">
                        <path class="lb-food" d="M72 144 C78 120 98 114 110 126 C118 112 140 110 148 128 C158 120 172 126 174 144 Z"/>
                        <circle class="lb-food-hl" cx="104" cy="130" r="3"/>
                        <circle class="lb-food-hl" cx="136" cy="126" r="2.5"/>
                        <circle class="lb-food-hl" cx="156" cy="134" r="2"/>
                    </g>

                    <g class="lb-lid">
                        <path class="lb-dome" d="M46 140 C46 86 80 64 120 64 C160 64 194 86 194 140 Z"/>
                        <path class="lb-dome-hl" d="M64 128 C66 100 84 84 106 78"/>
                        <circle class="lb-knob" cx="120" cy="55" r="8"/>
                        <rect class="lb-rim" x="38" y="137" width="164" height="7" rx="3.5"/>
                    </g>

                    <g class="lb-steam">
                        <path class="lb-steam-p s1" d="M96 118 C88 102 104 92 96 76 C90 64 100 56 96 44"/>
                        <path class="lb-steam-p s2" d="M120 114 C112 96 128 86 120 68 C114 54 126 46 120 32"/>
                        <path class="lb-steam-p s3" d="M144 118 C136 102 152 92 144 78 C138 66 148 58 144 46"/>
                        <path class="lb-steam-p s4" d="M82 112 C76 100 88 94 82 82"/>
                        <path class="lb-steam-p s5" d="M158 112 C152 100 164 94 158 82"/>
                    </g>

                    <circle class="lb-spark k1" cx="62" cy="96" r="3"/>
                    <circle class="lb-spark k2" cx="182" cy="88" r="2.5"/>
                    <circle class="lb-spark k3" cx="120" cy="22" r="3.5"/>
                </svg>
            </div>

            <div class="lb-ghost-title">Menu</div>
            <div class="lb-script-subtitle">Le Menu</div>

            <div class="lb-hero-intro">
                <div>
                    <h3>{{ __('Explore our carefully curated dishes') }}</h3>
                    <p>{{ __('Every plate tells a story — crafted with seasonal ingredients, rooted in French bistro tradition, and served with warmth.') }}</p>
                </div>
                <div>
                    <p>{{ __('We work with local producers and trusted roasters to bring you honest, flavourful food. From our signature blends to daily specials, each item is prepared with care by our kitchen team.') }}</p>
                    <p>{{ __('Coffee is not your cup of tea? Try our white drinks — chai, matcha — our teas, fresh drinks and selected juices.') }}</p>
                </div>
            </div>
        </section>

        @php
            $categories = \LeBistro\Models\LeBistroMenuCategory::with([
                'translations',
                'items' => function ($q) {
                    $q->where('is_available', true)
                      ->orderBy('sort_order')
                      ->orderByDesc('created_at')
                      ->with(['translations', 'tags.translations']);
                },
            ])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

            $splitList = function ($text) {
                return array_values(array_filter(array_map('trim', preg_split('/[,;·\n]+/u', (string) $text))));
            };
        @endphp

        @forelse($categories as $category)
            @if($category->items->isEmpty())
                @continue
            @endif

            @php $categoryName = $category->name(); @endphp

            <section class="lb-menu-section">
                <h2 class="lb-category-title lb-reveal">{{ $categoryName }}</h2>

                <div class="lb-menu-grid">
                    @foreach($category->items as $item)
                        @php
                            $itemName = $item->name();
                            $itemDesc = $item->description();
                            $initial = mb_strtoupper(mb_substr($itemName, 0, 1));
                            $ingredients = $splitList($item->ingredients);
                            $allergens = $splitList($item->allergens);
                        @endphp

                        <article class="lb-menu-item lb-reveal" data-item-id="{{ $item->id }}" tabindex="0" role="button" aria-haspopup="dialog">
                            <div class="lb-item-thumb">
                                @if($item->image)
                                    <img src="{{ asset($item->image) }}" alt="{{ $itemName }}" width="84" height="84" loading="lazy" decoding="async">
                                @else
                                    <div class="lb-thumb-ph">{{ $initial }}</div>
                                @endif
                            </div>

                            <div class="lb-item-body">
                                <span class="lb-item-source">{{ $categoryName }}</span>

                                <div class="lb-item-main">
                                    <h3 class="lb-item-name">{{ $itemName }}</h3>
                                    <div class="lb-item-price-group">
                                        @if($item->weight)
                                            <span class="lb-price-variant">
                                                <span>{{ $item->weight }}g</span>
                                            </span>
                                        @endif
                                        <span class="lb-price-variant">
                                            @if($item->old_price)
                                                <span style="text-decoration: line-through; opacity: 0.5; font-size: 12px;">{{ number_format($item->old_price, 2) }}€</span>
                                            @endif
                                            <span class="amount">{{ number_format($item->price, 2) }}€</span>
                                        </span>
                                    </div>
                                </div>

                                @if($itemDesc)
                                    <p class="lb-item-desc">{{ $itemDesc }}</p>
                                @endif

                                @if($item->tags->count())
                                    <div class="lb-item-tags">
                                        @foreach($item->tags as $tag)
                                            <span class="lb-tag" style="color: {{ $tag->color }}; background-color: {{ $tag->color }}20;">
                                                {{ $tag->name() }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <span class="lb-item-more">{{ __('Details') }} +</span>
                            </div>

                            <template class="lb-tpl">
                                <div class="lb-pop-hero">
                                    @if($item->image)
                                        <img class="lb-pop-img" src="{{ asset($item->image) }}" alt="{{ $itemName }}" decoding="async">
                                    @else
                                        <div class="lb-pop-ph">{{ $initial }}</div>
                                    @endif
                                    <div class="lb-pop-price">
                                        @if($item->old_price)<s>{{ number_format($item->old_price, 2) }}€</s>@endif{{ number_format($item->price, 2) }}€
                                    </div>
                                </div>

                                <div class="lb-pop-main">
                                    <span class="lb-pop-cat">{{ $categoryName }}</span>
                                    <h4 class="lb-pop-title">{{ $itemName }}</h4>

                                    @if($item->tags->count())
                                        <div class="lb-item-tags" style="margin-top: 0;">
                                            @foreach($item->tags as $tag)
                                                <span class="lb-tag" style="color: {{ $tag->color }}; background-color: {{ $tag->color }}20;">{{ $tag->name() }}</span>
                                            @endforeach
                                        </div>
                                    @endif

                                    @if($itemDesc)
                                        <p class="lb-pop-desc">{{ $itemDesc }}</p>
                                    @endif

                                    @if($item->calories || $item->weight)
                                        <div class="lb-pop-stats">
                                            @if($item->calories)
                                                <div class="lb-pop-stat"><b>{{ $item->calories }}</b><span>{{ __('Calories') }} · kcal</span></div>
                                            @endif
                                            @if($item->weight)
                                                <div class="lb-pop-stat"><b>{{ $item->weight }}</b><span>{{ __('Weight') }} · g</span></div>
                                            @endif
                                        </div>
                                    @endif

                                    @if(count($ingredients))
                                        <div class="lb-pop-sec">
                                            <h5>{{ __('Ingredients') }}</h5>
                                            <div class="lb-chips">
                                                @foreach($ingredients as $ing)
                                                    <span class="lb-chip">{{ $ing }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if(count($allergens))
                                        <div class="lb-pop-sec">
                                            <h5>{{ __('Allergens') }}</h5>
                                            <div class="lb-chips">
                                                @foreach($allergens as $alg)
                                                    <span class="lb-chip warn">{{ $alg }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if($item->preparation)
                                        <div class="lb-pop-sec">
                                            <h5>{{ __('Preparation') }}</h5>
                                            <p class="lb-pop-note">{{ $item->preparation }}</p>
                                        </div>
                                    @endif
                                </div>
                            </template>
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <section class="lb-menu-section" style="text-align: center; padding: 100px 20px;">
                <p style="font-family: var(--lb-font-display); font-style: italic; font-size: 22px; color: #8b7355;">
                    {{ __('Our menu is being prepared. Please check back soon.') }}
                </p>
            </section>
        @endforelse

    </main>

    <script>
    (function () {
        var main = document.querySelector('.lb-menu-main');
        if (!main) return;

        var pop = document.createElement('div');
        pop.className = 'lb-pop';
        pop.setAttribute('role', 'dialog');
        pop.setAttribute('aria-modal', 'false');
        pop.innerHTML = '<button type="button" class="lb-pop-close" aria-label="' + (main.getAttribute('data-close') || 'Close') + '">&times;</button><div class="lb-pop-body"></div>';

        var bd = document.createElement('div');
        bd.className = 'lb-pop-bd';

        document.body.appendChild(bd);
        document.body.appendChild(pop);

        var body = pop.querySelector('.lb-pop-body');
        var closeBtn = pop.querySelector('.lb-pop-close');
        var cur = null, sheet = false, lastW = window.innerWidth;

        function useSheet() {
            return !(window.matchMedia('(hover: hover) and (pointer: fine)').matches && window.innerWidth >= 800);
        }

        function place(item) {
            var r = item.getBoundingClientRect();
            var vw = window.innerWidth, vh = window.innerHeight, m = 12, g = 14;
            var pw = pop.offsetWidth, ph = pop.offsetHeight;
            var l = r.right + g, t;

            if (l + pw > vw - m) l = r.left - pw - g;

            if (l < m) {
                l = Math.min(Math.max(m, r.left + r.width / 2 - pw / 2), vw - pw - m);
                t = r.bottom + g;
                if (t + ph > vh - m) t = r.top - ph - g;
            } else {
                t = r.top + r.height / 2 - ph / 2;
            }

            t = Math.min(Math.max(m, t), Math.max(m, vh - ph - m));
            pop.style.left = l + 'px';
            pop.style.top = t + 'px';
        }

        function open(item) {
            var tpl = item.querySelector('template.lb-tpl');
            if (!tpl) return;

            if (cur) cur.classList.remove('is-active');
            cur = item;
            item.classList.add('is-active');

            body.innerHTML = '';
            body.appendChild(tpl.content.cloneNode(true));
            body.scrollTop = 0;

            sheet = useSheet();
            pop.classList.toggle('is-sheet', sheet);

            if (sheet) {
                pop.style.left = '';
                pop.style.top = '';
                bd.classList.add('on');
                document.documentElement.classList.add('lb-lock');
            } else {
                place(item);
            }

            pop.classList.add('is-open');
            closeBtn.focus({ preventScroll: true });
        }

        function close(restore) {
            pop.classList.remove('is-open');
            bd.classList.remove('on');
            document.documentElement.classList.remove('lb-lock');

            if (cur) {
                cur.classList.remove('is-active');
                if (restore) cur.focus({ preventScroll: true });
                cur = null;
            }
        }

        main.addEventListener('click', function (e) {
            var it = e.target.closest('.lb-menu-item');
            if (!it) return;

            if (cur === it && pop.classList.contains('is-open')) {
                close(true);
                return;
            }

            open(it);
        });

        main.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            var it = e.target.closest('.lb-menu-item');
            if (!it || e.target !== it) return;
            e.preventDefault();
            it.click();
        });

        document.addEventListener('click', function (e) {
            if (!cur) return;
            if (pop.contains(e.target) || e.target.closest('.lb-menu-item')) return;
            close(false);
        });

        closeBtn.addEventListener('click', function () { close(true); });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && cur) close(true);
        });

        var ticking = false;
        window.addEventListener('scroll', function () {
            if (!cur || sheet || ticking) return;
            ticking = true;
            requestAnimationFrame(function () {
                ticking = false;
                if (!cur) return;
                var r = cur.getBoundingClientRect();
                if (r.bottom < 0 || r.top > window.innerHeight) close(false);
                else place(cur);
            });
        }, { passive: true });

        window.addEventListener('resize', function () {
            if (window.innerWidth === lastW) return;
            lastW = window.innerWidth;
            if (cur) close(false);
        });

        var revealEls = [].slice.call(main.querySelectorAll('.lb-reveal'));

        function finish(el) {
            el.classList.remove('lb-reveal', 'is-in');
            el.style.removeProperty('--d');
        }

        function show(el, delay) {
            el.style.setProperty('--d', delay + 'ms');
            el.classList.add('is-in');

            el.addEventListener('transitionend', function te(e) {
                if (e.propertyName !== 'transform') return;
                el.removeEventListener('transitionend', te);
                finish(el);
            });

            setTimeout(function () { finish(el); }, delay + 900);
        }

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                var n = 0;
                entries.forEach(function (en) {
                    if (!en.isIntersecting) return;
                    io.unobserve(en.target);
                    show(en.target, Math.min(n, 5) * 60);
                    n++;
                });
            }, { rootMargin: '0px 0px -6% 0px', threshold: 0.05 });

            revealEls.forEach(function (el) { io.observe(el); });
        } else {
            revealEls.forEach(finish);
        }

        var cloche = document.querySelector('.lb-cloche');
        if (cloche && 'IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                cloche.classList.toggle('lb-paused', !entries[0].isIntersecting);
            }).observe(cloche);
        }
    })();
    </script>
@endsection