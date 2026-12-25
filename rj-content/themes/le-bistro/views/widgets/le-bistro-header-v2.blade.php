@php
    $uid = 'lbh3_' . substr(md5(uniqid('', true)), 0, 8);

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

    $showLang     = filter_var($settings['show_language'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $showFlag     = filter_var($settings['show_flag'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $showLangName = filter_var($settings['show_lang_name'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $showTour     = filter_var($settings['show_tour'] ?? true, FILTER_VALIDATE_BOOLEAN);

    $tourText = trim((string) ($settings['tour_text'] ?? __('360 Tour')));
    $tourUrl  = trim((string) ($settings['tour_url'] ?? '#'));

    $ctaText = trim((string) ($settings['cta_text'] ?? __('Book a Table')));
    $ctaUrl  = trim((string) ($settings['cta_url'] ?? '#'));

    $hasLang = $showLang && count($locales) > 1;
    $hasTour = $showTour && $tourText !== '';

    $currentPost = $post ?? null;

    $getLocaleRedirect = function (string $targetLoc) use ($currentPost) {
        if ($currentPost instanceof \App\Models\Post) {
            $slug = $currentPost->localizedSlug($targetLoc);
            if ($slug) {
                return $currentPost->type === 'page' ? '/' . $targetLoc . '/' . $slug : '/' . $targetLoc . '/blog/' . $slug;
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
            return 'class="rj-lb3-flag"';
        }
        $h  = crc32($code) % 360;
        $h2 = ($h + 50) % 360;
        return 'class="rj-lb3-flag is-badge" style="background:linear-gradient(135deg,hsl(' . $h . ' 75% 62%),hsl(' . $h2 . ' 72% 48%));"';
    };

    $langName = function (string $code): string {
        return function_exists('rj_lang_name') ? rj_lang_name($code) : strtoupper($code);
    };

    // Short label for the language button (EN, AZ, DE ...). The full name is in the dropdown.
    $langCode = function (string $code): string {
        return strtoupper(preg_split('/[_-]/', $code)[0]);
    };

    $isCurrent = function (?string $url): bool {
        if (!$url || $url === '#') return false;
        $path = '/' . trim((string) parse_url($url, PHP_URL_PATH), '/');
        $cur  = '/' . trim(request()->path(), '/');
        return $path === $cur;
    };
@endphp

<header class="rj-lb3" id="{{ $uid }}">
    <div class="rj-lb3-inner">

        <a href="{{ url('/' . $currentLocale) }}" class="rj-lb3-logo" aria-label="{{ $logoText }}">
            <img src="{{ $logoImage !== '' ? $logoImage : $defaultLogo }}" alt="{{ $logoText }}">
        </a>

        <nav class="rj-lb3-nav" aria-label="{{ __('Main menu') }}">
            @foreach($menuItems as $item)
                <div class="rj-lb3-item {{ $isCurrent($item['url'] ?? null) ? 'is-current' : '' }}">
                    <a href="{{ $item['url'] ?? '#' }}" target="{{ $item['target'] ?? '_self' }}" class="rj-lb3-link">
                        <span>{{ $item['label'] ?? '' }}</span>
                        @if(!empty($item['children']))
                            <svg class="rj-lb3-chev" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        @endif
                    </a>
                    @if(!empty($item['children']))
                        <div class="rj-lb3-drop">
                            @foreach($item['children'] as $child)
                                <a href="{{ $child['url'] ?? '#' }}" target="{{ $child['target'] ?? '_self' }}" class="rj-lb3-drop-link {{ $isCurrent($child['url'] ?? null) ? 'is-current' : '' }}">
                                    {{ $child['label'] ?? '' }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </nav>

        <div class="rj-lb3-actions">

            @if($hasLang)
                <div class="rj-lb3-lang" id="{{ $uid }}_lang">
                    <button type="button" class="rj-lb3-lang-btn" data-toggle aria-haspopup="true" aria-expanded="false" aria-label="{{ $langName($currentLocale) }}" title="{{ $langName($currentLocale) }}">
                        @if($showFlag)
                            <span {!! $flagAttrs($currentLocale) !!}>{!! $getFlag($currentLocale) !!}</span>
                        @endif
                        @if($showLangName || !$showFlag)
                            <span class="rj-lb3-lang-code">{{ $langCode($currentLocale) }}</span>
                        @endif
                        <svg class="rj-lb3-lang-chev" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="rj-lb3-lang-menu" data-menu>
                        @foreach($locales as $loc)
                            <a href="{{ route('rj.widget.locale', ['locale' => $loc, 'redirect' => $getLocaleRedirect($loc)]) }}"
                               class="rj-lb3-lang-item {{ $loc === $currentLocale ? 'is-active' : '' }}">
                                @if($showFlag)
                                    <span {!! $flagAttrs($loc) !!}>{!! $getFlag($loc) !!}</span>
                                @endif
                                <span class="rj-lb3-lang-name">{{ $langName($loc) }}</span>
                                <span class="rj-lb3-lang-dot"></span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($hasTour)
                <a href="{{ $tourUrl }}" class="rj-lb3-btn rj-lb3-tour" aria-label="{{ $tourText }}" title="{{ $tourText }}">
                    <svg class="rj-lb3-btn-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20.5 12a8.5 8.5 0 1 1-2.6-6.1"/>
                        <path d="M20.5 4.5V9H16"/>
                        <text x="12" y="15.2" text-anchor="middle" font-size="7.2" font-weight="700" fill="currentColor" stroke="none" font-family="Inter, sans-serif">360</text>
                    </svg>
                    <span class="rj-lb3-btn-text">{{ $tourText }}</span>
                </a>
            @endif

            @if($ctaText !== '')
                <a href="{{ $ctaUrl }}" class="rj-lb3-btn rj-lb3-cta" aria-label="{{ $ctaText }}" title="{{ $ctaText }}">
                    <svg class="rj-lb3-btn-ico rj-lb3-cta-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M8 3v4M16 3v4M3 11h18"/>
                    </svg>
                    <span class="rj-lb3-btn-text">{{ $ctaText }}</span>
                </a>
            @endif

            <button type="button" class="rj-lb3-burger" data-burger aria-label="{{ __('Menu') }}" aria-expanded="false">
                <svg class="rj-lb3-ico-menu" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h16M4 12h16M4 16h16"/></svg>
                <svg class="rj-lb3-ico-close" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

        </div>
    </div>
</header>

<style>
    /*
     * Layout: [ menu ]  [ logo ]  [ language · 360 · book ]
     * The header keeps a CONSTANT layout height (--lb3-full). Only the visible bar shrinks
     * when the page is scrolled, so the content below never jumps.
     */
    .rj-lb3 {
        --lb3-logo: 48px;
        --lb3-pad: 20px;
        --lb3-full: 88px;
        --lb3-bar: calc(var(--lb3-logo) + var(--lb3-pad) * 2);
        --lb3-ease: cubic-bezier(.2, .7, .2, 1);
        --lb3-radius: 3px;

        position: sticky;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        height: var(--lb3-full);
        pointer-events: none;
        font-family: var(--rj-font-body, 'Inter', sans-serif);
    }
    .rj-lb3.is-stuck { --lb3-logo: 40px; --lb3-pad: 14px; }

    .rj-lb3 *,
    .rj-lb3 *::before,
    .rj-lb3 *::after { box-sizing: border-box; }

    .rj-lb3::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: var(--lb3-bar);
        background: var(--rj-header-bg, #faf6f0);
        border-bottom: 1px solid var(--rj-border, #e8dcc4);
        pointer-events: auto;
        transition: height .3s var(--lb3-ease), background .3s ease, box-shadow .3s ease;
    }
    .rj-lb3.is-stuck::before {
        background: color-mix(in srgb, var(--rj-header-bg, #faf6f0) 94%, transparent);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        box-shadow: 0 14px 30px -24px rgba(45, 36, 24, .45);
    }

    .rj-lb3-inner {
        position: relative;
        max-width: calc(var(--rj-container, 1200px) + 120px);
        height: var(--lb3-bar);
        margin: 0 auto;
        padding: 0 28px;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        column-gap: 32px;
        pointer-events: auto;
        transition: height .3s var(--lb3-ease);
    }

    /* ---- Logo (center) ---- */
    .rj-lb3-logo {
        grid-column: 2;
        grid-row: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }
    .rj-lb3-logo img {
        display: block;
        height: var(--lb3-logo);
        max-height: var(--lb3-logo);
        width: auto;
        max-width: 180px;
        object-fit: contain;
        transition: height .3s var(--lb3-ease), max-height .3s var(--lb3-ease);
    }

    /* ---- Menu (left) ---- */
    .rj-lb3-nav {
        grid-column: 1;
        grid-row: 1;
        align-self: stretch;
        justify-self: start;
        display: flex;
        align-items: stretch;
        gap: 2px;
        min-width: 0;
    }
    .rj-lb3-item {
        position: relative;
        display: flex;
        align-items: center;
    }
    .rj-lb3-link {
        --lb3-link-x: clamp(8px, .9vw, 14px);
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px var(--lb3-link-x);
        font-size: 12px;
        font-weight: 500;
        letter-spacing: .16em;
        text-transform: uppercase;
        white-space: nowrap;
        color: var(--rj-text, #2d2418);
        text-decoration: none;
        transition: color .2s ease;
    }
    .rj-lb3-link::after {
        content: "";
        position: absolute;
        left: var(--lb3-link-x);
        right: var(--lb3-link-x);
        bottom: 4px;
        height: 1px;
        background: var(--rj-primary, #c9a961);
        transform: scaleX(0);
        transform-origin: center;
        transition: transform .3s var(--lb3-ease);
    }
    .rj-lb3-item:hover > .rj-lb3-link,
    .rj-lb3-link:focus-visible { color: var(--rj-secondary, #8b2635); }
    .rj-lb3-item:hover > .rj-lb3-link::after,
    .rj-lb3-link:focus-visible::after,
    .rj-lb3-item.is-current > .rj-lb3-link::after { transform: scaleX(1); }

    .rj-lb3-chev {
        width: 11px;
        height: 11px;
        opacity: .5;
        transition: transform .25s ease;
    }
    .rj-lb3-item:hover .rj-lb3-chev,
    .rj-lb3-item.is-expanded .rj-lb3-chev { transform: rotate(180deg); }

    .rj-lb3-drop {
        position: absolute;
        top: calc(100% - 1px);
        left: 0;
        min-width: 210px;
        padding: 8px 0;
        background: var(--rj-bg, #faf6f0);
        border: 1px solid var(--rj-border, #e8dcc4);
        border-top: 2px solid var(--rj-primary, #c9a961);
        border-radius: 0 0 var(--lb3-radius) var(--lb3-radius);
        box-shadow: 0 22px 40px -26px rgba(45, 36, 24, .45);
        opacity: 0;
        visibility: hidden;
        transform: translateY(6px);
        transition: opacity .2s ease, transform .22s var(--lb3-ease), visibility .2s;
        z-index: 10;
    }
    .rj-lb3-item:hover .rj-lb3-drop,
    .rj-lb3-item:focus-within .rj-lb3-drop {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .rj-lb3-drop-link {
        display: block;
        padding: 10px 22px;
        font-size: 13px;
        font-weight: 500;
        letter-spacing: .02em;
        color: var(--rj-text, #2d2418);
        text-decoration: none;
        transition: color .15s ease, background .15s ease, padding-left .2s var(--lb3-ease);
    }
    .rj-lb3-drop-link:hover,
    .rj-lb3-drop-link:focus-visible,
    .rj-lb3-drop-link.is-current {
        color: var(--rj-secondary, #8b2635);
        background: color-mix(in srgb, var(--rj-primary, #c9a961) 10%, transparent);
        padding-left: 28px;
    }

    /* ---- Actions (right) ---- */
    .rj-lb3-actions {
        grid-column: 3;
        grid-row: 1;
        justify-self: end;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .rj-lb3-btn,
    .rj-lb3-lang-btn,
    .rj-lb3-burger {
        height: 40px;
        border-radius: var(--lb3-radius);
        font-family: inherit;
    }

    .rj-lb3-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 18px;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        white-space: nowrap;
        text-decoration: none;
        transition: background .2s ease, color .2s ease, border-color .2s ease;
    }
    .rj-lb3-btn-ico { width: 18px; height: 18px; flex-shrink: 0; display: block; }

    .rj-lb3-tour {
        color: var(--rj-text, #2d2418);
        background: transparent;
        border: 1px solid var(--rj-primary, #c9a961);
    }
    .rj-lb3-tour .rj-lb3-btn-ico { color: var(--rj-primary, #c9a961); transition: color .2s ease; }
    .rj-lb3-tour:hover {
        background: color-mix(in srgb, var(--rj-primary, #c9a961) 12%, transparent);
        color: var(--rj-secondary, #8b2635);
    }

    .rj-lb3-cta {
        color: #fff;
        background: var(--rj-primary, #c9a961);
        border: 1px solid var(--rj-primary, #c9a961);
    }
    .rj-lb3-cta:hover {
        background: var(--rj-secondary, #8b2635);
        border-color: var(--rj-secondary, #8b2635);
    }
    .rj-lb3-cta .rj-lb3-cta-ico { display: none; }

    /* ---- Language ---- */
    .rj-lb3-lang { position: relative; display: inline-flex; }

    .rj-lb3-lang-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0 12px;
        color: var(--rj-text, #2d2418);
        background: transparent;
        border: 1px solid var(--rj-border, #e8dcc4);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .12em;
        line-height: 1;
        cursor: pointer;
        transition: border-color .2s ease, background .2s ease;
    }
    .rj-lb3-lang-btn:hover,
    .rj-lb3-lang-btn.is-open {
        border-color: var(--rj-primary, #c9a961);
        background: color-mix(in srgb, var(--rj-primary, #c9a961) 8%, transparent);
    }
    .rj-lb3-lang-chev { width: 10px; height: 10px; opacity: .5; transition: transform .25s ease; }
    .rj-lb3-lang-btn.is-open .rj-lb3-lang-chev { transform: rotate(180deg); }

    .rj-lb3-flag {
        width: 20px;
        height: 20px;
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
    .rj-lb3-flag img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .rj-lb3-flag.is-badge b {
        color: #fff;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .02em;
        line-height: 1;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .2);
    }

    .rj-lb3-lang-menu {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        min-width: 200px;
        width: max-content;
        max-width: calc(100vw - 24px);
        max-height: 340px;
        overflow-y: auto;
        padding: 6px;
        background: var(--rj-bg, #faf6f0);
        border: 1px solid var(--rj-border, #e8dcc4);
        border-radius: var(--lb3-radius);
        box-shadow: 0 22px 44px -22px rgba(45, 36, 24, .45);
        opacity: 0;
        transform: translateY(-6px);
        pointer-events: none;
        transition: opacity .18s ease, transform .18s ease;
        z-index: 9999;
    }
    .rj-lb3-lang-menu::-webkit-scrollbar { width: 5px; }
    .rj-lb3-lang-menu::-webkit-scrollbar-thumb { background: var(--rj-border, #e8dcc4); border-radius: 3px; }
    .rj-lb3-lang-menu.is-open { opacity: 1; transform: none; pointer-events: auto; }

    .rj-lb3-lang-item {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 9px 12px;
        border-radius: 2px;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--rj-text, #2d2418);
        text-decoration: none;
        transition: background .14s ease, color .14s ease;
    }
    .rj-lb3-lang-item:hover,
    .rj-lb3-lang-item:focus-visible {
        background: color-mix(in srgb, var(--rj-primary, #c9a961) 10%, transparent);
        color: var(--rj-secondary, #8b2635);
    }
    .rj-lb3-lang-item.is-active { color: var(--rj-secondary, #8b2635); font-weight: 700; }
    .rj-lb3-lang-name { flex: 1; text-align: left; }
    .rj-lb3-lang-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--rj-primary, #c9a961);
        opacity: 0;
        flex-shrink: 0;
    }
    .rj-lb3-lang-item.is-active .rj-lb3-lang-dot { opacity: 1; }

    /* ---- Burger ---- */
    .rj-lb3-burger {
        display: none;
        width: 40px;
        align-items: center;
        justify-content: center;
        padding: 0;
        color: var(--rj-text, #2d2418);
        background: transparent;
        border: 1px solid var(--rj-border, #e8dcc4);
        cursor: pointer;
        flex-shrink: 0;
        transition: border-color .2s ease;
    }
    .rj-lb3-burger:hover { border-color: var(--rj-primary, #c9a961); }
    .rj-lb3-burger svg { width: 20px; height: 20px; }
    .rj-lb3-ico-close { display: none; }
    .rj-lb3.is-open .rj-lb3-ico-menu { display: none; }
    .rj-lb3.is-open .rj-lb3-ico-close { display: block; }

    /* ---- Focus ---- */
    .rj-lb3 a:focus-visible,
    .rj-lb3 button:focus-visible {
        outline: 2px solid var(--rj-primary, #c9a961);
        outline-offset: 2px;
    }

    /* ---- Tablet and mobile: logo left, controls right, menu in a panel ---- */
    @media (max-width: 1100px) {
        .rj-lb3 { --lb3-logo: 40px; --lb3-pad: 14px; --lb3-full: 68px; }
        .rj-lb3.is-stuck { --lb3-logo: 34px; --lb3-pad: 12px; }

        .rj-lb3-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 0 20px;
        }
        .rj-lb3-logo { justify-content: flex-start; }
        .rj-lb3-actions { gap: 10px; }
        .rj-lb3-burger { display: inline-flex; }

        .rj-lb3-nav {
            position: absolute;
            top: var(--lb3-bar);
            left: 0;
            right: 0;
            display: none;
            flex-direction: column;
            align-items: stretch;
            gap: 0;
            max-height: calc(100vh - var(--lb3-bar));
            max-height: calc(100dvh - var(--lb3-bar));
            overflow-y: auto;
            padding: 6px 24px 24px;
            background: var(--rj-bg, #faf6f0);
            border-bottom: 1px solid var(--rj-border, #e8dcc4);
            box-shadow: 0 28px 40px -30px rgba(45, 36, 24, .5);
            pointer-events: auto;
        }
        .rj-lb3.is-open .rj-lb3-nav { display: flex; }

        .rj-lb3-item {
            display: block;
            border-bottom: 1px solid var(--rj-border, #e8dcc4);
        }
        .rj-lb3-link {
            width: 100%;
            justify-content: space-between;
            padding: 16px 0;
            font-size: 13px;
        }
        .rj-lb3-link::after { display: none; }
        .rj-lb3-item.is-current > .rj-lb3-link { color: var(--rj-secondary, #8b2635); }

        .rj-lb3-drop {
            position: static;
            display: none;
            min-width: 0;
            padding: 0 0 10px 14px;
            background: transparent;
            border: 0;
            border-radius: 0;
            box-shadow: none;
            opacity: 1;
            visibility: visible;
            transform: none;
        }
        .rj-lb3-drop.is-open { display: block; }
        .rj-lb3-drop-link { padding: 10px 0; }
        .rj-lb3-drop-link:hover,
        .rj-lb3-drop-link:focus-visible,
        .rj-lb3-drop-link.is-current { padding-left: 6px; background: transparent; }
    }

    /* Labels collapse into icons only when the row gets tight */
    @media (max-width: 760px) {
        .rj-lb3-inner { padding: 0 16px; gap: 12px; }
        .rj-lb3-actions { gap: 8px; }

        .rj-lb3-btn { width: 40px; padding: 0; }
        .rj-lb3-btn-text { display: none; }
        .rj-lb3-cta .rj-lb3-cta-ico { display: block; }
        .rj-lb3-lang-btn { padding: 0 10px; }
    }

    @media (max-width: 400px) {
        .rj-lb3-lang-code { display: none; }
        .rj-lb3-lang-chev { display: none; }
        .rj-lb3-lang-btn { padding: 0 9px; }
        .rj-lb3-logo img { max-width: 120px; }
    }

    html.rj-lb3-lock { overflow: hidden; }

    @media (prefers-reduced-motion: reduce) {
        .rj-lb3 *,
        .rj-lb3 *::before,
        .rj-lb3 *::after { transition-duration: .01ms !important; }
    }
</style>

<script>
(function () {
    var header = document.getElementById(@js($uid));
    if (!header) return;

    var root = document.documentElement;
    var mq = window.matchMedia('(max-width: 1100px)');

    /* Compact bar on scroll. Two thresholds, so the state can't flicker around one value. */
    var ticking = false;
    var stuck = false;
    var update = function () {
        var y = window.pageYOffset || root.scrollTop || 0;
        if (!stuck && y > 32) stuck = true;
        else if (stuck && y < 8) stuck = false;
        header.classList.toggle('is-stuck', stuck);
        ticking = false;
    };
    window.addEventListener('scroll', function () {
        if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
    update();

    /* Language menu */
    var langRoot = document.getElementById(@js($uid) + '_lang');
    var langBtn = langRoot ? langRoot.querySelector('[data-toggle]') : null;
    var langMenu = langRoot ? langRoot.querySelector('[data-menu]') : null;

    var closeLang = function () {
        if (!langBtn || !langMenu) return;
        langMenu.classList.remove('is-open');
        langBtn.classList.remove('is-open');
        langBtn.setAttribute('aria-expanded', 'false');
    };

    if (langBtn && langMenu) {
        langBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = langMenu.classList.toggle('is-open');
            langBtn.classList.toggle('is-open', open);
            langBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
            if (!langRoot.contains(e.target)) closeLang();
        });
    }

    /* Mobile panel */
    var burger = header.querySelector('[data-burger]');
    var setOpen = function (open) {
        header.classList.toggle('is-open', open);
        root.classList.toggle('rj-lb3-lock', open);
        if (burger) burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) closeLang();
    };

    if (burger) {
        burger.addEventListener('click', function () {
            setOpen(!header.classList.contains('is-open'));
        });
    }

    /* Sub-menus open on tap in the mobile panel */
    header.querySelectorAll('.rj-lb3-item').forEach(function (item) {
        var drop = item.querySelector('.rj-lb3-drop');
        var link = item.querySelector('.rj-lb3-link');
        if (!drop || !link) return;
        link.addEventListener('click', function (e) {
            if (!mq.matches) return;
            e.preventDefault();
            var open = drop.classList.toggle('is-open');
            item.classList.toggle('is-expanded', open);
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        closeLang();
        if (header.classList.contains('is-open')) setOpen(false);
    });

    var onBreakpoint = function () { if (!mq.matches) setOpen(false); };
    if (mq.addEventListener) mq.addEventListener('change', onBreakpoint);
    else if (mq.addListener) mq.addListener(onBreakpoint);
})();
</script>