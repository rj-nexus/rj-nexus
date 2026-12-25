@php
    $uid = 'lbh2_' . substr(md5(uniqid('', true)), 0, 8);

    $menuId = $settings['menu_id'] ?? '';
    $allMenus = function_exists('rj_menu_tree') ? rj_menu_tree() : [];
    $menuItems = [];

    if (!empty($menuId) && isset($allMenus[$menuId])) {
        $menuItems = $allMenus[$menuId]['items'] ?? [];
    }

    if (empty($menuItems)) {
        foreach ($allMenus as $menu) {
            if (in_array(strtolower($menu['location'] ?? ''), ['header', 'main', 'primary'])) {
                $menuItems = $menu['items'] ?? [];
                break;
            }
        }
    }

    if (empty($menuItems) && !empty($allMenus)) {
        $firstMenu = reset($allMenus);
        $menuItems = $firstMenu['items'] ?? [];
    }

    $currentLocale = app()->getLocale();
    $locales = function_exists('rj_frontend_locales') ? rj_frontend_locales() : ['en'];

    $logoImage = trim((string) ($settings['logo_image'] ?? ''));
    $defaultLogo = 'https://raw.githubusercontent.com/rj-nexus/le-bistro/refs/heads/main/assets/logo.png';
    $logoText = trim((string) ($settings['logo_text'] ?? 'Le Bistro'));

    $showLang = filter_var($settings['show_language'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $showFlag = filter_var($settings['show_flag'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $showTour = filter_var($settings['show_tour'] ?? true, FILTER_VALIDATE_BOOLEAN);

    $tourText = trim((string) ($settings['tour_text'] ?? __('360 Tour')));
    $tourUrl  = trim((string) ($settings['tour_url'] ?? '#'));

    $ctaText = trim((string) ($settings['cta_text'] ?? __('Book a Table')));
    $ctaUrl  = trim((string) ($settings['cta_url'] ?? '#'));

    $getLocaleRedirect = function (string $targetLoc) {
        if (isset($post) && $post instanceof \App\Models\Post) {
            $slug = $post->localizedSlug($targetLoc);
            if ($slug) {
                return $post->type === 'page' ? '/' . $targetLoc . '/' . $slug : '/' . $targetLoc . '/blog/' . $slug;
            }
        }
        $currentPath = request()->path();
        $currentLoc = app()->getLocale();
        if ($currentPath === $currentLoc || $currentPath === $currentLoc . '/') return '/' . $targetLoc;
        if (str_starts_with($currentPath, $currentLoc . '/')) $currentPath = substr($currentPath, strlen($currentLoc) + 1);
        return '/' . $targetLoc . '/' . ltrim($currentPath, '/');
    };

    $getFlag = function (string $code): string {
        if (function_exists('rj_lang_flag_url')) {
            $url = rj_lang_flag_url($code);
            if ($url) {
                return '<img src="' . e($url) . '" alt="">';
            }
        }
        $label = $code === 'en' ? 'GB' : strtoupper(mb_substr($code, 0, 2));
        return '<b>' . e($label) . '</b>';
    };

    $flagAttrs = function (string $code): string {
        $hasImg = function_exists('rj_lang_flag_url') && rj_lang_flag_url($code);
        if ($hasImg) {
            return 'class="rj-lb2-flag"';
        }
        $h  = crc32($code) % 360;
        $h2 = ($h + 50) % 360;
        return 'class="rj-lb2-flag is-badge" style="background:linear-gradient(135deg,hsl(' . $h . ' 75% 62%),hsl(' . $h2 . ' 72% 48%));"';
    };

    $langName = function (string $code): string {
        return function_exists('rj_lang_name') ? rj_lang_name($code) : strtoupper($code);
    };
@endphp

<header class="rj-lb2" id="rj-lb-header-v2">
    <div class="rj-lb2-inner">

        <a href="{{ url('/' . $currentLocale) }}" class="rj-lb2-logo">
            <img src="{{ $logoImage !== '' ? $logoImage : $defaultLogo }}" alt="{{ $logoText }}">
        </a>

        <nav class="rj-lb2-nav">
            @foreach($menuItems as $item)
                <div class="rj-lb2-nav-item">
                    <a href="{{ $item['url'] ?? '#' }}" target="{{ $item['target'] ?? '_self' }}" class="rj-lb2-nav-link">
                        <span>{{ $item['label'] ?? '' }}</span>
                        @if(!empty($item['children']))
                            <svg class="rj-lb2-chev" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        @endif
                    </a>
                    @if(!empty($item['children']))
                        <div class="rj-lb2-drop">
                            @foreach($item['children'] as $child)
                                <a href="{{ $child['url'] ?? '#' }}" target="{{ $child['target'] ?? '_self' }}" class="rj-lb2-drop-link">
                                    {{ $child['label'] ?? '' }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </nav>

        <div class="rj-lb2-actions">

            @if($showTour || ($showLang && count($locales) > 1))
                <div class="rj-lb2-dock">
                    @if($showTour && $tourText !== '')
                        <a href="{{ $tourUrl }}" class="rj-lb2-tour" aria-label="{{ $tourText }}" title="{{ $tourText }}">
                            <span class="rj-lb2-tour-ico" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20.5 12a8.5 8.5 0 1 1-2.6-6.1"/>
                                    <path d="M20.5 4.5V9H16"/>
                                    <text x="12" y="15.4" text-anchor="middle" font-size="7" font-weight="700" fill="currentColor" stroke="none" font-family="Inter, sans-serif">360</text>
                                </svg>
                            </span>
                            <span class="rj-lb2-tour-text">{{ $tourText }}</span>
                        </a>
                    @endif

                    @if($showTour && ($showLang && count($locales) > 1))
                        <span class="rj-lb2-sep" aria-hidden="true"></span>
                    @endif

                    @if($showLang && count($locales) > 1)
                        <div class="rj-lb2-lang" id="{{ $uid }}_lang">
                            <button type="button" class="rj-lb2-lang-btn" data-toggle aria-haspopup="true" aria-label="{{ $langName($currentLocale) }}">
                                @if($showFlag)
                                    <span {!! $flagAttrs($currentLocale) !!}>{!! $getFlag($currentLocale) !!}</span>
                                @endif
                                <svg class="rj-lb2-lang-chev" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="rj-lb2-lang-menu" data-menu>
                                @foreach($locales as $loc)
                                    <a href="{{ route('rj.widget.locale', ['locale' => $loc, 'redirect' => $getLocaleRedirect($loc)]) }}"
                                       class="rj-lb2-lang-item {{ $loc === $currentLocale ? 'is-active' : '' }}">
                                        @if($showFlag)
                                            <span {!! $flagAttrs($loc) !!}>{!! $getFlag($loc) !!}</span>
                                        @endif
                                        <span class="rj-lb2-lang-name">{{ $langName($loc) }}</span>
                                        <span class="rj-lb2-lang-dot"></span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            @if($ctaText !== '')
                <a href="{{ $ctaUrl }}" class="rj-lb2-cta" aria-label="{{ $ctaText }}">
                    <span class="rj-lb2-cta-text">{{ $ctaText }}</span>
                    <span class="rj-lb2-cta-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M8 3v4M16 3v4M3 11h18"/>
                        </svg>
                    </span>
                </a>
            @endif

            <button type="button" class="rj-lb2-burger" aria-label="{{ __('Menu') }}" onclick="document.getElementById('rj-lb-header-v2').classList.toggle('rj-h2-open')">
                <svg class="rj-lb2-ico-menu" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                <svg class="rj-lb2-ico-close" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

        </div>
    </div>
</header>

<style>
    .rj-lb2 {
        --lb2-logo: 42px;
        --lb2-pad: 14px;
        --lb2-full: 78px;
        --lb2-bar: calc(var(--lb2-logo) + var(--lb2-pad) * 2);

        position: sticky;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        height: var(--lb2-full);
        pointer-events: none;
    }
    .rj-lb2.is-stuck { --lb2-logo: 34px; --lb2-pad: 10px; }

    .rj-lb2::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: var(--lb2-bar);
        background: color-mix(in srgb, var(--rj-header-bg, #faf6f0) 88%, transparent);
        backdrop-filter: blur(18px) saturate(150%);
        -webkit-backdrop-filter: blur(18px) saturate(150%);
        border-bottom: 1px solid color-mix(in srgb, var(--rj-border, #e8dcc4) 85%, transparent);
        pointer-events: auto;
        transition: height .3s ease, box-shadow .35s ease, border-color .35s ease;
    }
    .rj-lb2.is-stuck::before {
        box-shadow: 0 10px 30px -18px rgba(45, 36, 24, .35);
    }

    .rj-lb2::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--rj-primary, #c9a961), var(--rj-secondary, #8b2635), var(--rj-primary, #c9a961), transparent);
        background-size: 220% 100%;
        opacity: 0;
        pointer-events: none;
        animation: rjLb2Hairline 9s linear infinite;
        transition: opacity .4s ease;
    }
    .rj-lb2.is-stuck::after { opacity: .85; }

    .rj-lb2-inner {
        position: relative;
        box-sizing: border-box;
        max-width: var(--rj-container, 1200px);
        margin: 0 auto;
        padding: 0 24px;
        height: var(--lb2-bar);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        pointer-events: auto;
        transition: height .3s ease;
    }

    .rj-lb2-logo {
        display: flex;
        align-items: center;
        flex-shrink: 0;
        text-decoration: none;
    }
    .rj-lb2-logo img {
        height: var(--lb2-logo);
        max-height: var(--lb2-logo);
        width: auto;
        max-width: 160px;
        object-fit: contain;
        display: block;
        transition: height .3s ease, max-height .3s ease;
    }

    .rj-lb2-nav {
        display: flex;
        align-items: center;
        gap: 2px;
        margin-left: 12px;
        margin-right: auto;
    }
    .rj-lb2-nav-item { position: relative; }
    .rj-lb2-nav-link {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 13px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: .07em;
        text-transform: uppercase;
        color: var(--rj-text, #2d2418);
        text-decoration: none;
        transition: color .2s ease, background .2s ease;
    }
    .rj-lb2-nav-link::after {
        content: "";
        position: absolute;
        left: 13px;
        right: 13px;
        bottom: 5px;
        height: 1.5px;
        background: linear-gradient(90deg, var(--rj-primary, #c9a961), var(--rj-secondary, #8b2635));
        transform: scaleX(0);
        transform-origin: left center;
        transition: transform .32s cubic-bezier(.2, .8, .2, 1);
    }
    .rj-lb2-nav-link:hover { color: var(--rj-secondary, #8b2635); background: rgba(201, 169, 97, .07); }
    .rj-lb2-nav-link:hover::after,
    .rj-lb2-nav-item:hover > .rj-lb2-nav-link::after { transform: scaleX(1); }

    .rj-lb2-chev { width: 12px; height: 12px; opacity: .55; transition: transform .25s ease; }
    .rj-lb2-nav-item:hover .rj-lb2-chev { transform: rotate(180deg); }

    .rj-lb2-drop {
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 190px;
        padding: 8px;
        margin-top: 6px;
        background: var(--rj-bg, #faf6f0);
        border: 1px solid var(--rj-border, #e8dcc4);
        border-radius: 14px;
        box-shadow: 0 18px 40px -18px rgba(45, 36, 24, .35);
        opacity: 0;
        visibility: hidden;
        transform: translateY(8px);
        transition: opacity .2s ease, transform .22s cubic-bezier(.2, .9, .3, 1), visibility .2s;
        z-index: 10;
    }
    .rj-lb2-drop::before { content: ""; position: absolute; left: 0; right: 0; top: -10px; height: 10px; }
    .rj-lb2-nav-item:hover .rj-lb2-drop,
    .rj-lb2-drop.is-open { opacity: 1; visibility: visible; transform: translateY(0); }
    .rj-lb2-drop-link {
        display: flex;
        align-items: center;
        padding: 10px 14px;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--rj-text, #2d2418);
        text-decoration: none;
        transition: color .15s ease, background .15s ease;
    }
    .rj-lb2-drop-link:hover,
    .rj-lb2-drop-link.active { color: var(--rj-secondary, #8b2635); background: rgba(201, 169, 97, .09); }

    .rj-lb2-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .rj-lb2-dock {
        display: inline-flex;
        align-items: center;
        gap: 0;
        height: 40px;
        border-radius: 999px;
        border: 1px solid color-mix(in srgb, var(--rj-primary, #c9a961) 40%, var(--rj-border, #e8dcc4));
        background: color-mix(in srgb, var(--rj-bg, #faf6f0) 70%, transparent);
        box-shadow: 0 6px 18px -12px rgba(45, 36, 24, .4), inset 0 1px 0 rgba(255, 255, 255, .5);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        overflow: visible;
    }

    .rj-lb2-tour {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 100%;
        padding: 0 16px 0 10px;
        border-radius: 999px 0 0 999px;
        background: linear-gradient(135deg, var(--rj-secondary, #8b2635) 0%, #a83244 55%, var(--rj-primary, #c9a961) 140%);
        color: #fff;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
        text-decoration: none;
        white-space: nowrap;
        overflow: hidden;
        transition: filter .22s ease, transform .22s ease;
    }
    .rj-lb2-tour::after {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: -60%;
        width: 40%;
        background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .38), transparent);
        transform: skewX(-18deg);
        animation: rjLb2Shine 5.2s ease-in-out infinite;
        pointer-events: none;
    }
    .rj-lb2-tour:hover { filter: brightness(1.08); }
    .rj-lb2-tour:active { transform: scale(.98); }

    .rj-lb2-tour-ico {
        display: inline-flex;
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }
    .rj-lb2-tour-ico svg { width: 100%; height: 100%; display: block; }
    .rj-lb2-tour-ico svg path:first-child { animation: rjLb2Spin 7s linear infinite; transform-origin: 12px 12px; }

    .rj-lb2-sep {
        width: 1px;
        height: 22px;
        background: color-mix(in srgb, var(--rj-primary, #c9a961) 35%, var(--rj-border, #e8dcc4));
        flex-shrink: 0;
    }

    .rj-lb2-lang { position: relative; display: inline-flex; align-items: center; height: 100%; }

    .rj-lb2-lang-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 100%;
        padding: 0 12px 0 10px;
        border: 0;
        border-radius: 0 999px 999px 0;
        background: transparent;
        color: var(--rj-text, #2d2418);
        cursor: pointer;
        transition: background .2s ease;
    }
    .rj-lb2-lang-btn:hover { background: rgba(201, 169, 97, .12); }
    .rj-lb2-lang-btn.is-open { background: rgba(201, 169, 97, .16); }

    .rj-lb2-lang-chev { width: 11px; height: 11px; opacity: .55; transition: transform .25s ease; }
    .rj-lb2-lang-btn.is-open .rj-lb2-lang-chev { transform: rotate(180deg); }

    .rj-lb2-flag {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        line-height: 1;
        background: var(--rj-surface, #f5ede0);
        box-shadow: 0 0 0 1px rgba(45, 36, 24, .1);
    }
    .rj-lb2-flag img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .rj-lb2-flag.is-badge b {
        color: #fff;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .02em;
        line-height: 1;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .2);
    }

    .rj-lb2-lang-menu {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        min-width: 184px;
        width: max-content;
        max-width: calc(100vw - 24px);
        max-height: 340px;
        overflow-y: auto;
        padding: 6px;
        border-radius: 14px;
        background: var(--rj-bg, #faf6f0);
        border: 1px solid var(--rj-border, #e8dcc4);
        box-shadow: 0 18px 44px -16px rgba(45, 36, 24, .35);
        opacity: 0;
        transform: translateY(-6px);
        pointer-events: none;
        transition: opacity .18s ease, transform .18s ease;
        z-index: 9999;
    }
    .rj-lb2-lang-menu::-webkit-scrollbar { width: 5px; }
    .rj-lb2-lang-menu::-webkit-scrollbar-thumb { background: var(--rj-border, #e8dcc4); border-radius: 3px; }
    .rj-lb2-lang-menu.is-open { opacity: 1; transform: none; pointer-events: auto; }

    .rj-lb2-lang-item {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 9px 12px;
        border-radius: 10px;
        color: var(--rj-text, #2d2418);
        font-size: 13.5px;
        font-weight: 500;
        text-decoration: none;
        transition: background .14s ease, color .14s ease;
    }
    .rj-lb2-lang-item:hover { background: rgba(201, 169, 97, .1); color: var(--rj-secondary, #8b2635); }
    .rj-lb2-lang-item.is-active {
        background: rgba(201, 169, 97, .1);
        color: var(--rj-secondary, #8b2635);
        font-weight: 700;
    }
    .rj-lb2-lang-name { flex: 1; text-align: left; }
    .rj-lb2-lang-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--rj-secondary, #8b2635);
        opacity: 0;
        flex-shrink: 0;
        transition: opacity .15s ease;
    }
    .rj-lb2-lang-item.is-active .rj-lb2-lang-dot { opacity: 1; }

    .rj-lb2-cta {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 20px;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--rj-primary, #c9a961) 0%, #dcbf7a 50%, var(--rj-primary, #c9a961) 100%);
        background-size: 180% 100%;
        border: 1px solid color-mix(in srgb, var(--rj-secondary, #8b2635) 35%, transparent);
        color: #fff;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 10px 22px -12px rgba(139, 38, 53, .55), inset 0 1px 0 rgba(255, 255, 255, .35);
        transition: background-position .5s ease, transform .22s ease, box-shadow .22s ease;
    }
    .rj-lb2-cta:hover {
        background-position: 100% 0;
        transform: translateY(-1px);
        box-shadow: 0 14px 26px -12px rgba(139, 38, 53, .65), inset 0 1px 0 rgba(255, 255, 255, .4);
    }
    .rj-lb2-cta:active { transform: translateY(0); }
    .rj-lb2-cta-ico { display: none; }
    .rj-lb2-cta-ico svg { width: 18px; height: 18px; display: block; }

    .rj-lb2-burger {
        display: none;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid var(--rj-border, #e8dcc4);
        border-radius: 12px;
        background: var(--rj-surface, #f5ede0);
        color: var(--rj-text, #2d2418);
        cursor: pointer;
        flex-shrink: 0;
    }
    .rj-lb2-burger svg { width: 20px; height: 20px; }
    .rj-lb2-ico-close { display: none; }

    @keyframes rjLb2Hairline {
        0% { background-position: 0% 50%; }
        100% { background-position: 220% 50%; }
    }
    @keyframes rjLb2Shine {
        0%, 62% { left: -60%; }
        100% { left: 140%; }
    }
    @keyframes rjLb2Spin {
        to { transform: rotate(360deg); }
    }

    @media (max-width: 1024px) {
        .rj-lb2-nav { display: none; }
        .rj-lb2-actions { margin-left: auto; }
        .rj-lb2-burger { display: inline-flex; }
        .rj-lb2-drop {
            position: static;
            opacity: 1;
            visibility: visible;
            transform: none;
            box-shadow: none;
            background: transparent;
            border: 0;
            padding: 0 0 0 14px;
            margin-top: 0;
            display: none;
        }
        .rj-lb2-drop::before { display: none; }
        .rj-lb2-drop.is-open { display: block; }
    }

    @media (max-width: 720px) {
        .rj-lb2 { --lb2-logo: 38px; --lb2-pad: 12px; --lb2-full: 62px; }
        .rj-lb2.is-stuck { --lb2-logo: 32px; }

        .rj-lb2-inner { padding: 0 16px; gap: 12px; }

        .rj-lb2-dock { height: 38px; }
        .rj-lb2-tour-text { display: none; }
        .rj-lb2-tour { padding: 0 10px; gap: 0; }

        .rj-lb2-cta {
            width: 38px;
            height: 38px;
            min-width: 38px;
            padding: 0;
            border-radius: 999px;
        }
        .rj-lb2-cta-text { display: none; }
        .rj-lb2-cta-ico { display: inline-flex; }

        .rj-lb2-burger { width: 38px; height: 38px; }
    }

    @media (max-width: 440px) {
        .rj-lb2-lang-chev { display: none; }
        .rj-lb2-lang-btn { padding: 0 10px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .rj-lb2::before,
        .rj-lb2::after,
        .rj-lb2-inner,
        .rj-lb2-logo img,
        .rj-lb2-tour::after,
        .rj-lb2-tour-ico svg path:first-child,
        .rj-lb2-lang-menu,
        .rj-lb2-cta {
            animation: none !important;
            transition-duration: .01ms !important;
        }
    }

    .rj-lb2.rj-h2-open {
        height: 100vh;
        height: 100dvh;
        overflow-y: auto;
        background: var(--rj-bg, #faf6f0);
        pointer-events: auto;
    }
    .rj-lb2.rj-h2-open::before { display: none; }
    .rj-lb2.rj-h2-open .rj-lb2-inner {
        height: auto;
        min-height: var(--lb2-bar);
        padding-top: 16px;
        padding-bottom: 20px;
        flex-wrap: wrap;
        align-items: center;
    }
    .rj-lb2.rj-h2-open .rj-lb2-nav {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 2px;
        width: 100%;
        margin: 18px 0 0;
        padding-top: 16px;
        border-top: 1px solid var(--rj-border, #e8dcc4);
        order: 3;
    }
    .rj-lb2.rj-h2-open .rj-lb2-nav-link {
        justify-content: space-between;
        padding: 13px 6px;
        font-size: 13.5px;
        border-radius: 0;
    }
    .rj-lb2.rj-h2-open .rj-lb2-nav-link::after { display: none; }
    .rj-lb2.rj-h2-open .rj-lb2-drop {
        position: static;
        display: block;
        padding-left: 14px;
        margin: 0;
    }
    .rj-lb2.rj-h2-open .rj-lb2-ico-menu { display: none; }
    .rj-lb2.rj-h2-open .rj-lb2-ico-close { display: block; }
</style>

<script>
(function () {
    var header = document.getElementById('rj-lb-header-v2');
    if (header) {
        var ticking = false;
        var stuck = false;

        var update = function () {
            var y = window.pageYOffset || document.documentElement.scrollTop || 0;
            if (!stuck && y > 32) stuck = true;
            else if (stuck && y < 8) stuck = false;
            header.classList.toggle('is-stuck', stuck);
            ticking = false;
        };
        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        }, { passive: true });
        update();
    }

    var langRoot = document.getElementById(@js($uid) + '_lang');
    if (langRoot) {
        var toggleBtn = langRoot.querySelector('[data-toggle]');
        var menu = langRoot.querySelector('[data-menu]');
        if (toggleBtn && menu) {
            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                menu.classList.toggle('is-open');
                toggleBtn.classList.toggle('is-open');
            });
            document.addEventListener('click', function (e) {
                if (!langRoot.contains(e.target)) {
                    menu.classList.remove('is-open');
                    toggleBtn.classList.remove('is-open');
                }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    menu.classList.remove('is-open');
                    toggleBtn.classList.remove('is-open');
                }
            });
        }
    }

    document.querySelectorAll('.rj-lb2-nav-link').forEach(function (link) {
        var item = link.closest('.rj-lb2-nav-item');
        if (!item) return;
        var drop = item.querySelector('.rj-lb2-drop');
        if (!drop) return;
        link.addEventListener('click', function (e) {
            if (window.matchMedia('(max-width: 1024px)').matches) {
                e.preventDefault();
                drop.classList.toggle('is-open');
            }
        });
    });
})();
</script>