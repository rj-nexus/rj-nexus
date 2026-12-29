@php
    $uid = 'lbh_' . substr(md5(uniqid('', true)), 0, 8);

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

    $showLang = $settings['show_language'] ?? true;
    $showFlag = $settings['show_flag'] ?? true;

    $ctaText = $settings['cta_text'] ?? __('Book a Table');
    $ctaUrl = $settings['cta_url'] ?? '#';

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
            return 'class="rj-lb-flag"';
        }
        $h  = crc32($code) % 360;
        $h2 = ($h + 50) % 360;
        return 'class="rj-lb-flag is-badge" style="background:linear-gradient(135deg,hsl(' . $h . ' 75% 62%),hsl(' . $h2 . ' 72% 48%));"';
    };

    $langName = function (string $code): string {
        return function_exists('rj_lang_name') ? rj_lang_name($code) : strtoupper($code);
    };
@endphp

<header class="rj-lb-header" id="rj-lb-header">
    <div class="rj-lb-header-inner">

        <a href="{{ url('/' . $currentLocale) }}" class="rj-lb-logo">
            @if($logoImage !== '')
                <img src="{{ $logoImage }}" alt="{{ $logoText }}">
            @else
                <img src="{{ $defaultLogo }}" alt="{{ $logoText }}">
            @endif
        </a>

        <nav class="rj-lb-nav">
            @foreach($menuItems as $item)
                <div class="rj-lb-nav-item">
                    <a href="{{ $item['url'] ?? '#' }}" target="{{ $item['target'] ?? '_self' }}" class="rj-lb-nav-link">
                        {{ $item['label'] ?? '' }}
                        @if(!empty($item['children']))
                            <svg class="rj-lb-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        @endif
                    </a>
                    @if(!empty($item['children']))
                        <div class="rj-lb-dropdown">
                            @foreach($item['children'] as $child)
                                <a href="{{ $child['url'] ?? '#' }}" target="{{ $child['target'] ?? '_self' }}" class="rj-lb-dropdown-link">
                                    {{ $child['label'] ?? '' }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </nav>

        <div class="rj-lb-actions">
            @if($showLang && count($locales) > 1)
                <div class="rj-lb-lang-wrap" id="{{ $uid }}_lang">
                    <button type="button" class="rj-lb-lang-btn" data-toggle aria-haspopup="true" aria-label="{{ $langName($currentLocale) }}">
                        @if($showFlag)
                            <span {!! $flagAttrs($currentLocale) !!}>{!! $getFlag($currentLocale) !!}</span>
                        @endif
                    </button>
                    <div class="rj-lb-lang-menu" data-menu>
                        @foreach($locales as $loc)
                            <a href="{{ route('rj.widget.locale', ['locale' => $loc, 'redirect' => $getLocaleRedirect($loc)]) }}"
                               class="rj-lb-lang-item {{ $loc === $currentLocale ? 'is-active' : '' }}">
                                @if($showFlag)
                                    <span {!! $flagAttrs($loc) !!}>{!! $getFlag($loc) !!}</span>
                                @endif
                                <span class="rj-lb-lang-name">{{ $langName($loc) }}</span>
                                <span class="rj-lb-lang-dot"></span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($ctaText)
                <a href="{{ $ctaUrl }}" class="rj-lb-cta" aria-label="{{ $ctaText }}">
                    <span class="rj-lb-cta-text">{{ $ctaText }}</span>
                </a>
            @endif

            <button class="rj-lb-mobile-toggle" onclick="document.getElementById('rj-lb-header').classList.toggle('rj-mobile-open')">
                <svg class="rj-icon-menu" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg class="rj-icon-close" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

    </div>
</header>

<style>
    /*
     * The header keeps a CONSTANT layout height (--lb-full). Only the visible bar
     * (::before + inner row) shrinks when stuck. Because the page flow never changes,
     * the scroll position can't jump and the stuck state can't flip back and forth.
     */
    .rj-lb-header {
        --lb-logo: 60px;
        --lb-pad: 24px;
        --lb-full: 108px;
        --lb-bar: calc(var(--lb-logo) + var(--lb-pad) * 2);

        position: sticky; top: 0; left: 0; width: 100%; z-index: 1000;
        height: var(--lb-full);
        pointer-events: none;
    }
    .rj-lb-header.is-stuck { --lb-logo: 50px; --lb-pad: 16px; }

    .rj-lb-header::before {
        content: ""; position: absolute; top: 0; left: 0; right: 0;
        height: var(--lb-bar);
        background: var(--rj-header-bg, #faf6f0);
        border-bottom: 1px solid var(--rj-border, #e8dcc4);
        pointer-events: auto;
        transition: height 0.3s ease, background 0.35s ease, box-shadow 0.35s ease;
    }
    .rj-lb-header.is-stuck::before {
        background: color-mix(in srgb, var(--rj-header-bg, #faf6f0) 92%, transparent);
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 4px 20px rgba(45, 36, 24, 0.06);
    }

    .rj-lb-header-inner {
        position: relative;
        box-sizing: border-box;
        max-width: var(--rj-container, 1200px); margin: 0 auto; padding: 0 24px;
        height: var(--lb-bar);
        display: flex; align-items: center; justify-content: space-between; gap: 24px;
        pointer-events: auto;
        transition: height 0.3s ease;
    }

    .rj-lb-logo { display: flex; align-items: center; gap: 10px; font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 26px; font-weight: 700; color: var(--rj-text, #2d2418); text-decoration: none; letter-spacing: -0.01em; flex-shrink: 0; }
    .rj-lb-header .rj-lb-logo img { height: var(--lb-logo); max-height: var(--lb-logo); width: auto; max-width: 180px; object-fit: contain; display: block; transition: height 0.3s ease, max-height 0.3s ease; }

    .rj-lb-nav { display: flex; align-items: center; gap: 4px; }
    .rj-lb-nav-item { position: relative; }
    .rj-lb-nav-link {
        display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px;
        font-size: 15px; font-weight: 500; color: var(--rj-text, #2d2418); text-decoration: none;
        background: transparent; transition: color 0.2s, background 0.2s;
        white-space: nowrap;
    }
    .rj-lb-nav-link:hover, .rj-lb-nav-item:hover > .rj-lb-nav-link { color: var(--rj-primary, #c9a961); background: rgba(201, 169, 97, 0.08); }
    .rj-lb-chevron { width: 14px; height: 14px; opacity: 0.6; transition: transform 0.2s; }
    .rj-lb-nav-item:hover .rj-lb-chevron { transform: rotate(180deg); }

    .rj-lb-dropdown {
        position: absolute; top: 100%; inset-inline-start: 0; min-width: 180px; padding: 8px; margin-top: 8px;
        background: var(--rj-bg, #faf6f0); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        border: 1px solid var(--rj-border, #e8dcc4); border-radius: 12px;
        box-shadow: 0 12px 32px -8px rgba(45, 36, 24, 0.12);
        opacity: 0; visibility: hidden; transform: translateY(8px);
        transition: opacity 0.2s ease, transform 0.2s cubic-bezier(0.2, 0.9, 0.3, 1), visibility 0.2s; z-index: 10;
    }
    .rj-lb-dropdown::before { content: ""; position: absolute; left: 0; right: 0; top: -10px; height: 10px; }
    .rj-lb-nav-item:hover .rj-lb-dropdown, .rj-lb-dropdown.is-open { opacity: 1; visibility: visible; transform: translateY(0); }
    .rj-lb-dropdown-link { display: flex; align-items: center; gap: 10px; padding: 10px 14px; font-size: 14px; color: var(--rj-text, #2d2418); text-decoration: none; border-radius: 8px; transition: color 0.15s, background 0.15s; }
    .rj-lb-dropdown-link:hover, .rj-lb-dropdown-link.active { color: var(--rj-primary, #c9a961); background: rgba(201, 169, 97, 0.08); }
    .rj-lb-dropdown-link.active { font-weight: 600; }

    .rj-lb-actions { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }

    .rj-lb-lang-wrap { position: relative; display: inline-flex; align-items: center; }

    .rj-lb-lang-btn {
        display: inline-flex; align-items: center; justify-content: center;
        width: 42px; height: 42px;
        background: var(--rj-surface, #f5ede0); border: 1px solid var(--rj-border, #e8dcc4); border-radius: 50%;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s, transform 0.2s;
        padding: 0;
        line-height: 1;
    }
    .rj-lb-lang-btn:hover { background: var(--rj-bg, #faf6f0); border-color: var(--rj-primary, #c9a961); transform: translateY(-1px); }
    .rj-lb-lang-btn.is-open { border-color: var(--rj-primary, #c9a961); box-shadow: 0 0 0 3px rgba(201, 169, 97, 0.15); }

    .rj-lb-flag {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        line-height: 1;
        background: var(--rj-surface, #f5ede0);
        box-shadow: 0 0 0 1px rgba(45, 36, 24, 0.08);
    }
    .rj-lb-flag img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .rj-lb-flag.is-badge b {
        color: #fff;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .02em;
        line-height: 1;
        text-shadow: 0 1px 2px rgba(0,0,0,.18);
    }

    .rj-lb-lang-menu {
        position: absolute;
        top: calc(100% + 8px);
        inset-inline-end: 0;
        min-width: 180px;
        width: max-content;
        max-width: calc(100vw - 24px);
        background: var(--rj-bg, #faf6f0);
        border: 1px solid var(--rj-border, #e8dcc4);
        border-radius: 14px;
        box-shadow: 0 16px 40px -12px rgba(45, 36, 24, 0.18);
        padding: 6px;
        opacity: 0;
        transform: translateY(-6px);
        pointer-events: none;
        transition: opacity .18s ease, transform .18s ease;
        z-index: 9999;
        max-height: 340px;
        overflow-y: auto;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }
    .rj-lb-lang-menu::-webkit-scrollbar { width: 5px; }
    .rj-lb-lang-menu::-webkit-scrollbar-thumb { background: var(--rj-border, #e8dcc4); border-radius: 3px; }
    .rj-lb-lang-menu.is-open {
        opacity: 1;
        transform: none;
        pointer-events: auto;
    }

    .rj-lb-lang-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 10px;
        color: var(--rj-text, #2d2418);
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        transition: background .14s ease, color .14s ease;
        width: 100%;
        font-family: inherit;
        -webkit-tap-highlight-color: transparent;
    }
    .rj-lb-lang-item:hover {
        background: rgba(201, 169, 97, 0.1);
        color: var(--rj-primary, #c9a961);
    }
    .rj-lb-lang-item.is-active {
        color: var(--rj-primary, #c9a961);
        font-weight: 700;
        background: rgba(201, 169, 97, 0.08);
    }
    .rj-lb-lang-item .rj-lb-lang-name {
        flex: 1;
        text-align: start;
    }
    .rj-lb-lang-item .rj-lb-lang-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--rj-primary, #c9a961);
        opacity: 0;
        flex-shrink: 0;
        transition: opacity .15s ease;
    }
    .rj-lb-lang-item.is-active .rj-lb-lang-dot {
        opacity: 1;
    }

    .rj-lb-cta {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 12px 26px;
        background: var(--rj-primary, #c9a961); 
        border: 1px solid var(--rj-primary, #c9a961); 
        border-radius: 8px;
        color: #ffffff; 
        font-size: 14px; font-weight: 600; text-decoration: none;
        transition: all 0.25s ease;
        flex-shrink: 0;
    }
    .rj-lb-cta:hover {
        background: var(--rj-secondary, #8b2635);
        border-color: var(--rj-secondary, #8b2635);
        color: #ffffff;
    }

    .rj-lb-mobile-toggle { display: none; background: transparent; border: none; color: var(--rj-text, #2d2418); cursor: pointer; padding: 8px; flex-shrink: 0; }
    .rj-lb-mobile-toggle svg { width: 24px; height: 24px; }
    .rj-icon-close { display: none; }

    /* Narrow desktops: tighten spacing so the menu never collides with the logo or buttons */
    @media (min-width: 969px) and (max-width: 1200px) {
        .rj-lb-header-inner { gap: 10px; padding: 0 14px; }
        .rj-lb-nav { gap: 0; }
        .rj-lb-nav-link { padding: 8px; font-size: 13px; gap: 4px; }
        .rj-lb-actions { gap: 8px; }
        .rj-lb-cta { padding: 10px 14px; font-size: 13px; }
        .rj-lb-header .rj-lb-logo img { max-width: 130px; }
    }

    @media (max-width: 968px) {
        .rj-lb-header { --lb-logo: 46px; --lb-full: 94px; }
        .rj-lb-header.is-stuck { --lb-logo: 40px; }

        .rj-lb-nav { display: none; }
        .rj-lb-nav-item { width: 100%; }
        .rj-lb-nav-link { width: 100%; justify-content: space-between; padding: 12px 16px; }
        .rj-lb-dropdown { position: static; opacity: 1; visibility: visible; transform: none; box-shadow: none; background: transparent; border: none; padding: 0; padding-inline-start: 16px; margin-top: 0; display: none; backdrop-filter: none; -webkit-backdrop-filter: none; }
        .rj-lb-dropdown::before { display: none; }
        .rj-lb-dropdown.is-open { display: block; }
        .rj-lb-mobile-toggle { display: block; }
        .rj-lb-logo { font-size: 22px; }

        .rj-lb-header.rj-mobile-open { height: 100vh; height: 100dvh; overflow-y: auto; background: var(--rj-bg, #faf6f0); pointer-events: auto; }
        .rj-lb-header.rj-mobile-open::before { display: none; }
        .rj-lb-header.rj-mobile-open .rj-lb-header-inner { height: auto; min-height: var(--lb-bar); padding-top: var(--lb-pad); padding-bottom: var(--lb-pad); flex-wrap: wrap; align-items: flex-start; }
        .rj-lb-header.rj-mobile-open .rj-lb-nav { display: flex; flex-direction: column; width: 100%; order: 3; margin-top: 20px; border-top: 1px solid var(--rj-border, #e8dcc4); padding-top: 20px; }
        .rj-lb-header.rj-mobile-open .rj-lb-actions { margin-inline-start: auto; }
        .rj-lb-header.rj-mobile-open .rj-icon-menu { display: none; }
        .rj-lb-header.rj-mobile-open .rj-icon-close { display: block; }

        .rj-lb-actions { gap: 8px; }
        .rj-lb-cta {
            width: 44px; height: 44px; min-width: 44px; min-height: 44px; padding: 0; border-radius: 50%; aspect-ratio: 1 / 1;
        }
        .rj-lb-cta-text { display: none; }
        .rj-lb-cta::after {
            content: ''; display: block; width: 20px; height: 20px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23ffffff' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'/%3E%3C/svg%3E");
            background-size: contain; background-repeat: no-repeat; background-position: center;
        }

        .rj-lb-lang-btn {
            width: 40px; height: 40px;
        }
        .rj-lb-lang-btn .rj-lb-flag {
            width: 28px; height: 28px;
        }
        .rj-lb-lang-menu {
            top: calc(100% + 12px);
            inset-inline-end: -4px;
            min-width: 180px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .rj-lb-header::before,
        .rj-lb-header-inner,
        .rj-lb-header .rj-lb-logo img,
        .rj-lb-lang-menu,
        .rj-lb-lang-btn {
            transition-duration: .01ms !important;
        }
    }
</style>

<script>
(function () {
    var header = document.getElementById('rj-lb-header');
    if (header) {
        var ticking = false;
        var stuck = false;

        // Two thresholds (hysteresis) so the state can never flicker around a single scroll value.
        var update = function () {
            var y = window.pageYOffset || document.documentElement.scrollTop || 0;
            if (!stuck && y > 32) stuck = true;
            else if (stuck && y < 8) stuck = false;
            header.classList.toggle('is-stuck', stuck);
            ticking = false;
        };
        window.addEventListener('scroll', function () {
            if (!ticking) { ticking = true; requestAnimationFrame(update); }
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
})();
</script>