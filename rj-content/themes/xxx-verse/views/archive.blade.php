@extends('xxx-verse::layout')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --xv-ink: #F5F5F5;
            --xv-muted: #8A8A8A;
            --xv-neon: #FF2E63;
            --xv-neon-2: #00F0FF;
            --xv-bg: #151515;
            --xv-surface: #1E1E1E;
            --xv-border: #2A2A2A;
            --xv-font-display: 'Bebas Neue', 'Anton', sans-serif;
            --xv-font-label: 'Space Grotesk', 'Inter', sans-serif;
            --xv-font-body: 'Inter', system-ui, sans-serif;
        }

        .xv-partners {
            position: relative;
            overflow: hidden;
            background: var(--xv-bg);
            color: var(--xv-ink);
            font-family: var(--xv-font-body);
        }

        /* ---------- HERO ---------- */
        .xv-hero {
            position: relative;
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 120px 24px 80px;
            text-align: center;
            isolation: isolate;
        }
        .xv-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 50% 30%, rgba(255, 46, 99, .18), transparent 70%),
                radial-gradient(ellipse 40% 40% at 80% 70%, rgba(0, 240, 255, .12), transparent 70%);
            z-index: -1;
        }
        .xv-hero-ghost {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--xv-font-display);
            font-size: clamp(140px, 28vw, 520px);
            line-height: 1;
            color: transparent;
            -webkit-text-stroke: 1px rgba(255, 255, 255, .05);
            pointer-events: none;
            user-select: none;
            z-index: -1;
        }
        .xv-hero-title {
            margin: 0;
            font-family: var(--xv-font-display);
            font-weight: 700;
            font-size: clamp(64px, 12vw, 180px);
            line-height: .9;
            letter-spacing: .02em;
            text-transform: uppercase;
            color: var(--xv-ink);
        }
        .xv-hero-title em {
            font-style: normal;
            color: var(--xv-neon);
            text-shadow: 0 0 40px rgba(255, 46, 99, .5);
        }
        .xv-hero-sub {
            margin: 18px auto 0;
            max-width: 620px;
            font-family: var(--xv-font-label);
            font-size: clamp(14px, 1.6vw, 18px);
            line-height: 1.6;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--xv-muted);
        }
        .xv-hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 36px;
            padding: 14px 32px;
            border-radius: 999px;
            background: var(--xv-neon);
            color: var(--xv-bg);
            font-family: var(--xv-font-label);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            text-decoration: none;
            transition: transform .2s, box-shadow .2s;
        }
        .xv-hero-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 40px rgba(255, 46, 99, .55);
        }

        /* ---------- STATS ---------- */
        .xv-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1px;
            background: var(--xv-border);
            border-block: 1px solid var(--xv-border);
            max-width: 1280px;
            margin: 0 auto;
        }
        .xv-stat {
            background: var(--xv-bg);
            padding: 36px 24px;
            text-align: center;
        }
        .xv-stat strong {
            display: block;
            font-family: var(--xv-font-display);
            font-size: clamp(36px, 4vw, 56px);
            line-height: 1;
            color: var(--xv-neon-2);
            letter-spacing: .02em;
        }
        .xv-stat span {
            display: block;
            margin-top: 8px;
            font-family: var(--xv-font-label);
            font-size: 11px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--xv-muted);
        }

        /* ---------- PARTNERS GRID ---------- */
        .xv-wrap {
            max-width: 1280px;
            margin: 0 auto;
            padding: 100px 24px 80px;
        }
        .xv-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 56px;
            border-bottom: 1px solid var(--xv-border);
            padding-bottom: 24px;
            position: relative;
        }
        .xv-head::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -1px;
            width: 72px;
            height: 2px;
            background: var(--xv-neon);
            box-shadow: 0 0 16px var(--xv-neon);
        }
        .xv-head h2 {
            margin: 0;
            font-family: var(--xv-font-display);
            font-size: clamp(36px, 5vw, 64px);
            line-height: .95;
            letter-spacing: .02em;
            text-transform: uppercase;
            color: var(--xv-ink);
        }
        .xv-head p {
            margin: 0;
            max-width: 420px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--xv-muted);
        }

        .xv-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }
        .xv-card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 16px;
            min-height: 200px;
            padding: 32px 24px;
            background: var(--xv-surface);
            border: 1px solid var(--xv-border);
            border-radius: 6px;
            text-decoration: none;
            color: inherit;
            transition: border-color .25s, transform .25s, box-shadow .25s;
            overflow: hidden;
        }
        .xv-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 46, 99, .12), transparent 55%);
            opacity: 0;
            transition: opacity .25s;
        }
        .xv-card:hover {
            border-color: var(--xv-neon);
            transform: translateY(-4px);
            box-shadow: 0 0 32px rgba(255, 46, 99, .18);
        }
        .xv-card:hover::before { opacity: 1; }
        .xv-card-logo {
            width: 96px;
            height: 96px;
            object-fit: contain;
            filter: grayscale(1) brightness(1.4);
            opacity: .75;
            transition: filter .25s, opacity .25s;
            position: relative;
            z-index: 1;
        }
        .xv-card:hover .xv-card-logo {
            filter: grayscale(0) brightness(1);
            opacity: 1;
        }
        .xv-card-name {
            position: relative;
            z-index: 1;
            font-family: var(--xv-font-label);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--xv-muted);
            text-align: center;
            transition: color .25s;
        }
        .xv-card:hover .xv-card-name { color: var(--xv-ink); }
        .xv-card-tag {
            position: relative;
            z-index: 1;
            font-size: 11px;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--xv-neon-2);
            opacity: .8;
        }

        /* ---------- EMPTY ---------- */
        .xv-empty {
            text-align: center;
            padding: 120px 24px;
        }
        .xv-empty h2 {
            margin: 0 0 12px;
            font-family: var(--xv-font-display);
            font-size: clamp(32px, 4vw, 56px);
            text-transform: uppercase;
            letter-spacing: .02em;
        }
        .xv-empty p {
            margin: 0 0 24px;
            color: var(--xv-muted);
        }

        /* ---------- CTA ---------- */
        .xv-cta {
            max-width: 1280px;
            margin: 0 auto 100px;
            padding: 0 24px;
        }
        .xv-cta-box {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            flex-wrap: wrap;
            padding: 56px 48px;
            background: var(--xv-surface);
            border: 1px solid var(--xv-border);
            border-radius: 10px;
            overflow: hidden;
        }
        .xv-cta-box::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 50% 100% at 100% 50%, rgba(0, 240, 255, .12), transparent 70%);
            pointer-events: none;
        }
        .xv-cta-box h3 {
            margin: 0;
            font-family: var(--xv-font-display);
            font-size: clamp(32px, 4vw, 52px);
            line-height: .95;
            text-transform: uppercase;
            letter-spacing: .02em;
        }
        .xv-cta-box p {
            margin: 10px 0 0;
            max-width: 480px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--xv-muted);
        }
        .xv-cta-btn {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 30px;
            border-radius: 999px;
            background: var(--xv-neon-2);
            color: var(--xv-bg);
            font-family: var(--xv-font-label);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            text-decoration: none;
            transition: transform .2s, box-shadow .2s;
        }
        .xv-cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 36px rgba(0, 240, 255, .45);
        }

        @media (max-width: 820px) {
            .xv-hero { min-height: 60vh; padding-top: 100px; }
            .xv-cta-box { padding: 40px 28px; }
        }
    </style>
@endpush

@php
    $locale = app()->getLocale();
    $partners = $partners ?? collect();
@endphp

@section('header')
    @if(isset($header) && $header)
        {!! rj_render_template($header) !!}
    @else
        @include('xxx-verse::partials.header')
    @endif
@endsection

@section('content')
    <main class="xv-partners">
        <section class="xv-hero">
            <div class="xv-hero-ghost" aria-hidden="true">PARTNERS</div>
            <div>
                <h1 class="xv-hero-title">{{ __('Our') }} <em>{{ __('Partners') }}</em></h1>
                <p class="xv-hero-sub">{{ __('The brands, labels and crews riding with us.') }}</p>
                <a href="#partner-grid" class="xv-hero-cta">
                    {{ __('See the roster') }}
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                </a>
            </div>
        </section>

        <section class="xv-stats" aria-label="{{ __('Partnership stats') }}">
            <div class="xv-stat"><strong>10M+</strong><span>{{ __('Monthly views') }}</span></div>
            <div class="xv-stat"><strong>30K+</strong><span>{{ __('Followers') }}</span></div>
            <div class="xv-stat"><strong>120+</strong><span>{{ __('Collaborations') }}</span></div>
            <div class="xv-stat"><strong>24/7</strong><span>{{ __('On the pulse') }}</span></div>
        </section>

        <div class="xv-wrap" id="partner-grid">
            <div class="xv-head">
                <h2>{{ __('The Roster') }}</h2>
                <p>{{ __('Every crew that has stepped into the booth with us. Tap a card to visit their world.') }}</p>
            </div>

            @if($partners->isNotEmpty())
                <div class="xv-grid">
                    @foreach($partners as $partner)
                        <a class="xv-card" href="{{ $partner->url ?? '#' }}" target="_blank" rel="noopener">
                            @if(!empty($partner->logo))
                                <img class="xv-card-logo" src="{{ $partner->logo }}" alt="{{ $partner->name ?? '' }}" loading="lazy">
                            @else
                                <div class="xv-card-logo" style="display:flex;align-items:center;justify-content:center;font-family:var(--xv-font-display);font-size:42px;color:var(--xv-neon);">
                                    {{ mb_substr($partner->name ?? 'P', 0, 1) }}
                                </div>
                            @endif
                            <span class="xv-card-name">{{ $partner->name ?? __('Partner') }}</span>
                            @if(!empty($partner->tag))
                                <span class="xv-card-tag">{{ $partner->tag }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @else
                <div class="xv-empty">
                    <h2>{{ __('Roster loading') }}</h2>
                    <p>{{ __('No partners have been added yet. Check back soon or add the first one from the admin.') }}</p>
                </div>
            @endif
        </div>

        <section class="xv-cta">
            <div class="xv-cta-box">
                <div>
                    <h3>{{ __('Want in?') }}</h3>
                    <p>{{ __('Brands, labels and creators — if you move the culture forward, we want to hear from you.') }}</p>
                </div>
                <a href="{{ url('/contact') }}" class="xv-cta-btn">
                    {{ __('Become a partner') }}
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6"/></svg>
                </a>
            </div>
        </section>
    </main>
@endsection

@section('footer')
    @if(isset($footer) && $footer)
        {!! rj_render_template($footer) !!}
    @else
        @include('xxx-verse::partials.footer')
    @endif
@endsection