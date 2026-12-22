@extends('le-bistro::layout')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Dancing+Script:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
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

        .lb-menu-main {
            background: var(--lb-bg);
            color: var(--lb-ink);
            font-family: var(--lb-font-body);
        }

        /* ---------- Hero ---------- */
        .lb-menu-hero {
            position: relative;
            padding: clamp(80px, 12vh, 140px) clamp(20px, 5vw, 80px) clamp(40px, 6vh, 80px);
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

        .lb-ghost-title {
            font-family: var(--lb-font-display);
            font-weight: 900;
            font-size: clamp(90px, 20vw, 280px);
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
            font-size: clamp(60px, 12vw, 160px);
            line-height: 1.1;
            color: var(--lb-accent);
            position: relative;
            z-index: 2;
            margin-bottom: clamp(40px, 6vh, 80px);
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

        /* ---------- Menu Sections ---------- */
        .lb-menu-section {
            padding: clamp(40px, 6vh, 80px) clamp(20px, 5vw, 80px);
            max-width: 1400px;
            margin: 0 auto;
        }

        .lb-category-title {
            font-family: var(--lb-font-display);
            font-weight: 900;
            font-size: clamp(40px, 6vw, 90px);
            color: var(--lb-ghost);
            text-transform: uppercase;
            letter-spacing: 0.02em;
            margin-bottom: clamp(24px, 4vh, 48px);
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

        /* ---------- Menu Item ---------- */
        .lb-menu-item {
            position: relative;
            padding: 24px 0;
            border-bottom: 1px solid var(--lb-ghost);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .lb-menu-item:hover {
            padding-left: 12px;
            border-bottom-color: var(--lb-gold);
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

        /* ---------- Hover Overlay ---------- */
        .lb-item-hover-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(250, 246, 240, 0.97);
            backdrop-filter: blur(8px);
            border: 1px solid var(--lb-gold);
            border-radius: 8px;
            padding: 20px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.35s ease;
            z-index: 10;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .lb-menu-item:hover .lb-item-hover-overlay {
            opacity: 1;
            visibility: visible;
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(139, 38, 53, 0.12);
        }

        .lb-overlay-image {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 6px;
            background: var(--lb-ghost);
        }

        .lb-overlay-title {
            font-family: var(--lb-font-display);
            font-style: italic;
            font-weight: 700;
            font-size: 20px;
            color: var(--lb-ink);
        }

        .lb-overlay-detail {
            font-size: 12px;
            line-height: 1.6;
            color: var(--lb-ink);
        }

        .lb-overlay-detail strong {
            display: block;
            font-size: 10px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--lb-accent);
            margin-top: 8px;
            margin-bottom: 2px;
        }

        .lb-overlay-detail strong:first-child {
            margin-top: 0;
        }

        .lb-overlay-price {
            font-family: var(--lb-font-display);
            font-weight: 700;
            font-size: 22px;
            color: var(--lb-accent);
            margin-top: auto;
        }

        .lb-overlay-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--lb-accent);
            text-decoration: none;
            margin-top: 4px;
            transition: gap 0.2s ease;
        }

        .lb-overlay-link:hover {
            gap: 10px;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 900px) {
            .lb-menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .lb-hero-intro {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .lb-menu-grid {
                grid-template-columns: 1fr;
            }
            .lb-item-main {
                flex-direction: column;
                align-items: flex-start;
            }
            .lb-item-price-group {
                align-items: flex-start;
            }
        }
    </style>
@endpush

@section('header')
    @if(isset($header) && $header)
        {!! rj_render_template($header) !!}
    @else
        @include('le-bistro::partials.header')
    @endif
@endsection

@section('content')
    <main class="lb-menu-main">

        {{-- HERO --}}
        <section class="lb-menu-hero">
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

        {{-- MENU SECTIONS --}}
        @forelse($categories as $category)
            <section class="lb-menu-section">
                <h2 class="lb-category-title">{{ $category->name() }}</h2>

                <div class="lb-menu-grid">
                    @foreach($category->items as $item)
                        <article class="lb-menu-item" data-item-id="{{ $item->id }}">
                            <span class="lb-item-source">{{ $category->name() }}</span>

                            <div class="lb-item-main">
                                <h3 class="lb-item-name">{{ $item->name() }}</h3>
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

                            @if($item->description())
                                <p class="lb-item-desc">{{ $item->description() }}</p>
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

                            {{-- HOVER OVERLAY --}}
                            <div class="lb-item-hover-overlay">
                                @if($item->image)
                                    <img src="{{ asset($item->image) }}" alt="{{ $item->name() }}" class="lb-overlay-image">
                                @endif

                                <h4 class="lb-overlay-title">{{ $item->name() }}</h4>

                                <div class="lb-overlay-detail">
                                    @if($item->description())
                                        <p>{{ $item->description() }}</p>
                                    @endif

                                    @if($item->ingredients)
                                        <strong>{{ __('Ingredients') }}</strong>
                                        <p>{{ $item->ingredients }}</p>
                                    @endif

                                    @if($item->allergens)
                                        <strong>{{ __('Allergens') }}</strong>
                                        <p>{{ $item->allergens }}</p>
                                    @endif

                                    @if($item->preparation)
                                        <strong>{{ __('Preparation') }}</strong>
                                        <p>{{ $item->preparation }}</p>
                                    @endif

                                    @if($item->calories)
                                        <strong>{{ __('Nutrition') }}</strong>
                                        <p>{{ $item->calories }} kcal</p>
                                    @endif
                                </div>

                                <div class="lb-overlay-price">{{ number_format($item->price, 2) }}€</div>

                                <a href="{{ route('le-bistro.menu.detail', ['locale' => app()->getLocale(), 'item' => $item]) }}" class="lb-overlay-link">
                                    {{ __('View details') }}
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </a>
                            </div>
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
@endsection

@section('footer')
    @if(isset($footer) && $footer)
        {!! rj_render_template($footer) !!}
    @else
        @include('le-bistro::partials.footer')
    @endif
@endsection