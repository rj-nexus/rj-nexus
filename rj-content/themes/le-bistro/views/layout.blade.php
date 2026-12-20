@php
    $activeHeaderTemplate = app(\App\Services\ThemeResolver::class)->header();

    if ($activeHeaderTemplate) {
        $isSticky = ($activeHeaderTemplate->settings['sticky_header'] ?? '1') === '1';
    } else {
        $themeSticky = rj_theme_mod('sticky_header', null, 'layout');
        $isSticky = $themeSticky !== null ? (bool) $themeSticky : (rj_get_option('header_sticky', '1') === '1');
    }

    $sanitizeColor = function ($value, $default) {
        $value = is_string($value) ? trim($value) : '';
        return preg_match('/^#[0-9a-fA-F]{3,8}$/', $value) ? $value : $default;
    };

    $cPrimary = $sanitizeColor(rj_theme_mod('primary_color', null, 'colors'), '#c9a961');
    $cSecondary = $sanitizeColor(rj_theme_mod('secondary_color', null, 'colors'), '#8b2635');
    $cAccent = $sanitizeColor(rj_theme_mod('accent_color', null, 'colors'), '#f0e4c8');
    $cText = $sanitizeColor(rj_theme_mod('text_color', null, 'colors'), '#2d2418');
    $cMuted = $sanitizeColor(rj_theme_mod('muted_color', null, 'colors'), '#8b7355');
    $cBg = $sanitizeColor(rj_theme_mod('background_color', null, 'colors'), '#faf6f0');
    $cSurface = $sanitizeColor(rj_theme_mod('surface_color', null, 'colors'), '#f5ede0');
    $cBorder = $sanitizeColor(rj_theme_mod('border_color', null, 'colors'), '#e8dcc4');
    $cLink = $sanitizeColor(rj_theme_mod('link_color', null, 'colors'), '#c9a961');
    $cHeaderBg = $sanitizeColor(rj_theme_mod('header_bg', null, 'header'), '#faf6f0');
    $cHeaderText = $sanitizeColor(rj_theme_mod('header_text_color', null, 'header'), '#2d2418');
    $cFooterBg = $sanitizeColor(rj_theme_mod('footer_bg', null, 'footer'), '#2d2418');
    $cFooterText = $sanitizeColor(rj_theme_mod('footer_text_color', null, 'footer'), '#f5ede0');

    $allowedFonts = ['Inter', 'Lato', 'Open Sans', 'Roboto', 'system-ui', 'Playfair Display', 'Cormorant Garamond', 'Lora', 'Merriweather'];

    $fontBody = rj_theme_mod('font_body', 'Inter', 'typography');
    if (!in_array($fontBody, $allowedFonts, true)) $fontBody = 'Inter';

    $fontHeading = rj_theme_mod('font_heading', 'Playfair Display', 'typography');
    if (!in_array($fontHeading, $allowedFonts, true)) $fontHeading = 'Playfair Display';

    $fontSizeBase = (int) rj_theme_mod('font_size_base', 16, 'typography');
    $fontSizeBase = max(12, min(24, $fontSizeBase));

    $lineHeight = (float) rj_theme_mod('line_height', 1.65, 'typography');
    $lineHeight = max(1.2, min(2.2, $lineHeight));

    $containerWidth = (int) rj_theme_mod('container_width', 1200, 'layout');
    $containerWidth = max(960, min(1600, $containerWidth));

    $fontBodyFamily = $fontBody === 'system-ui'
        ? 'system-ui, -apple-system, sans-serif'
        : "'{$fontBody}', system-ui, -apple-system, sans-serif";

    $fontHeadingFamily = $fontHeading === 'system-ui'
        ? 'system-ui, -apple-system, sans-serif'
        : "'{$fontHeading}', system-ui, -apple-system, sans-serif";

    $googleFamilies = [];
    foreach ([$fontBody, $fontHeading] as $f) {
        if ($f !== 'system-ui' && !in_array($f, $googleFamilies, true)) {
            $googleFamilies[] = $f;
        }
    }

    $googleFontsUrl = '';
    if (!empty($googleFamilies)) {
        $families = array_map(fn($f) => 'family=' . urlencode($f) . ':wght@400;500;600;700;800', $googleFamilies);
        $googleFontsUrl = 'https://fonts.googleapis.com/css2?' . implode('&', $families) . '&display=swap';
    }

    $rj_favicon = function_exists('rj_site_option') ? rj_site_option('favicon') : null;
    if (empty($rj_favicon)) {
        $rj_favicon = rj_get_option('site_favicon');
    }

    $activeTheme = \App\Models\Theme::active();
    $themeAssets = $activeTheme ? ($activeTheme->metadata()['assets'] ?? []) : [];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ rj_dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ $cBg }}">

    {{-- Loader switch: decides BEFORE first paint whether the wine-glass loader is shown. --}}
    <script>
    (function () {
        var ONCE_PER_SESSION = true; // false = show on every full page load
        try {
            var force   = /[?&]loader(=1)?(&|$)/.test(location.search);          // ?loader=1 always shows it
            var nav     = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
            var reload  = nav && nav.type === 'reload';                            // F5 shows it again
            var seen    = ONCE_PER_SESSION && sessionStorage.getItem('rj_loader');
            var inFrame = window.self !== window.top;                              // builder preview
            if (!force && (inFrame || (seen && !reload))) {
                document.documentElement.classList.add('rj-no-loader');
            }
        } catch (e) {}
    })();
    </script>
    <noscript><style>.rj-loader { display: none !important; }</style></noscript>

    <title>{{ $title ?? rj_get_option('site_name', config('app.name')) }}</title>

    @if(!empty($rj_favicon))
        <link rel="icon" href="{{ $rj_favicon }}">
    @endif

    <style>{!! rj_global_color_css() !!}</style>

    @include('rjbuilder.partials.styles')

    <link rel="stylesheet" href="{{ route('frontend.fonts.css') }}">

    @if($googleFontsUrl)
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="{{ $googleFontsUrl }}">
    @endif

    <style>
        :root {
            --rj-primary: {{ $cPrimary }};
            --rj-secondary: {{ $cSecondary }};
            --rj-accent: {{ $cAccent }};
            --rj-text: {{ $cText }};
            --rj-muted: {{ $cMuted }};
            --rj-bg: {{ $cBg }};
            --rj-surface: {{ $cSurface }};
            --rj-border: {{ $cBorder }};
            --rj-link: {{ $cLink }};
            --rj-header-bg: {{ $cHeaderBg }};
            --rj-header-text: {{ $cHeaderText }};
            --rj-footer-bg: {{ $cFooterBg }};
            --rj-footer-text: {{ $cFooterText }};
            --rj-container: {{ $containerWidth }}px;
            --rj-font-body: {{ $fontBodyFamily }};
            --rj-font-heading: {{ $fontHeadingFamily }};
            --rj-font-size: {{ $fontSizeBase }}px;
            --rj-line-height: {{ $lineHeight }};
            --rj-radius: 12px;
            --rj-radius-sm: 8px;
            --rj-radius-lg: 20px;
            color-scheme: light;
        }

        *, *::before, *::after { box-sizing: border-box; }
        html {
            overflow-x: clip;
            max-width: 100%;
            margin: 0;
            padding: 0;
            background: var(--rj-bg);
            color: var(--rj-text);
        }
        @media (prefers-reduced-motion: no-preference) {
            html { scroll-behavior: smooth; }
        }
        body {
            overflow-x: clip;
            max-width: 100%;
            margin: 0;
            padding: 0;
            background: transparent;
            color: var(--rj-text);
            font-family: var(--rj-font-body);
            font-size: var(--rj-font-size);
            line-height: var(--rj-line-height);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--rj-font-heading);
            color: var(--rj-text);
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        a { color: var(--rj-link); text-decoration: none; }
        a:hover { color: var(--rj-secondary); }
        ::selection { background: var(--rj-primary); color: var(--rj-bg); }
        :focus-visible { outline: 2px solid var(--rj-primary); outline-offset: 3px; }

        .rj-frontend {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: clip;
            width: 100%;
            max-width: 100%;
            position: relative;
            z-index: 1;
        }
        .rj-frontend > main {
            flex: 1;
            width: 100%;
            max-width: 100%;
            overflow-x: clip;
        }
        .rj-frontend-wrapper {
            container-type: inline-size;
            container-name: rj;
            width: 100%;
        }

        .rj-frontend-header,
        .rj-frontend-footer {
            width: 100%;
            max-width: 100%;
        }

        .rj-frontend-header {
            background: var(--rj-header-bg);
            color: var(--rj-header-text);
            width: 100%;
            position: relative;
            z-index: 40;
            border-bottom: 1px solid var(--rj-border);
        }

        body.has-sticky-header .rj-frontend-header {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(16px);
            background: color-mix(in srgb, var(--rj-header-bg) 92%, transparent);
        }

        .rj-frontend-footer {
            overflow-x: clip;
            background-color: var(--rj-footer-bg) !important;
            color: var(--rj-footer-text);
            border-top: 1px solid var(--rj-border);
            position: relative;
            z-index: 20;
        }

        .rj-frontend-header > *,
        .rj-frontend-footer > *,
        .rj-frontend-main > * {
            max-width: 100%;
            box-sizing: border-box;
        }

        .rj-frontend img,
        .rj-frontend video,
        .rj-frontend iframe {
            max-width: 100%;
            height: auto;
        }

        .rj-container {
            max-width: var(--rj-container);
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ---------- Forms ---------- */
        .rj-form-wrap { width: 100%; }
        .rj-form { display: flex; flex-direction: column; gap: 16px; margin: 0; }
        .rj-form-stack .rj-form-field { width: 100%; }
        .rj-form-inline { flex-direction: row; flex-wrap: wrap; align-items: flex-end; }
        .rj-form-inline .rj-form-field { flex: 1 1 200px; }
        .rj-form-inline .rj-form-actions { flex: 0 0 auto; }
        .rj-form-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .rj-form-grid-2 .rj-form-field-full,
        .rj-form-grid-2 .rj-form-field-textarea,
        .rj-form-grid-2 .rj-form-actions { grid-column: 1 / -1; }

        .rj-form-field { display: flex; flex-direction: column; gap: 6px; }
        .rj-form-labels-inline .rj-form-field { flex-direction: row; align-items: center; gap: 12px; }
        .rj-form-labels-inline .rj-form-label { flex: 0 0 140px; margin: 0; }
        .rj-form-labels-inline .rj-form-input,
        .rj-form-labels-inline textarea,
        .rj-form-labels-inline select { flex: 1; }

        .rj-form-label { font-size: 13px; font-weight: 600; color: var(--rj-text); line-height: 1.4; }
        .rj-form-req { color: #ef4444; margin-left: 3px; }

        .rj-form-input,
        .rj-form textarea,
        .rj-form select {
            width: 100%;
            padding: 11px 14px;
            font-size: 14px;
            font-family: inherit;
            color: var(--rj-text);
            background: var(--rj-surface);
            border: 1px solid var(--rj-border);
            border-radius: var(--rj-radius-sm);
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        .rj-form-input:focus,
        .rj-form textarea:focus,
        .rj-form select:focus {
            border-color: var(--rj-primary);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--rj-primary) 25%, transparent);
        }
        .rj-form textarea { resize: vertical; min-height: 100px; line-height: 1.5; }
        .rj-form select { cursor: pointer; }

        .rj-form-help { font-size: 11px; color: var(--rj-muted); line-height: 1.4; }

        .rj-form-radio-group,
        .rj-form-checkbox-group { display: flex; flex-direction: column; gap: 8px; }
        .rj-form-radio,
        .rj-form-checkbox {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--rj-text);
            cursor: pointer;
            user-select: none;
        }
        .rj-form-radio input,
        .rj-form-checkbox input { accent-color: var(--rj-primary); cursor: pointer; }

        .rj-form-actions { display: flex; gap: 8px; }

        .rj-form-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 600;
            color: var(--rj-bg);
            background: var(--rj-primary);
            border: 0;
            border-radius: var(--rj-radius-sm);
            cursor: pointer;
            transition: opacity .15s, transform .12s;
            font-family: inherit;
        }
        .rj-form-submit:hover { opacity: .9; }
        .rj-form-submit:active { transform: scale(.98); }
        .rj-form-submit:disabled { opacity: .6; cursor: default; }

        .rj-form-message {
            padding: 12px 16px;
            border-radius: var(--rj-radius-sm);
            font-size: 13px;
            line-height: 1.5;
        }
        .rj-form-message.rj-ok {
            background: rgba(16, 185, 129, .1);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, .3);
        }
        .rj-form-message.rj-err {
            background: rgba(239, 68, 68, .1);
            color: #b91c1c;
            border: 1px solid rgba(239, 68, 68, .3);
        }

        .rj-form-input.rj-invalid,
        .rj-form textarea.rj-invalid,
        .rj-form select.rj-invalid { border-color: #ef4444; }

        @media (max-width: 640px) {
            .rj-container { padding: 0 20px; }
            .rj-form-grid-2 { grid-template-columns: 1fr; }
            .rj-form-inline { flex-direction: column; align-items: stretch; }
        }

        /* ---------- Back to top ---------- */
        .rj-btt {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--rj-primary);
            color: var(--rj-bg);
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: none;
        }
        .rj-btt.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .rj-btt:hover {
            background: var(--rj-secondary);
            color: #ffffff;
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }
        .rj-btt svg {
            width: 22px;
            height: 22px;
            transition: transform 0.2s;
        }
        .rj-btt:hover svg {
            transform: translateY(-2px);
        }
        @media (max-width: 768px) {
            .rj-btt {
                bottom: 20px;
                right: 20px;
                width: 46px;
                height: 46px;
            }
            .rj-btt svg {
                width: 18px;
                height: 18px;
            }
        }

        /* ---------- Loader (wine glass) ---------- */
        .rj-loader {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--rj-bg);
            transition: opacity .5s ease, visibility .5s ease;
        }
        .rj-loader.rj-hide {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .rj-no-loader .rj-loader { display: none; }

        .rj-glass-svg {
            width: 140px;
            height: auto;
            overflow: visible;
        }
        .rj-g-line {
            fill: none;
            stroke: var(--rj-text);
            stroke-width: 3.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .rj-g-rim { fill: var(--rj-bg); }
        .rj-g-wine { fill: var(--rj-secondary); }
        .rj-g-drop { fill: var(--rj-secondary); }

        .rj-glass {
            transform-origin: 50px 104px;
            animation: rj-glass-tilt 2.4s ease-in-out infinite;
        }
        .rj-wine {
            transform-origin: 50px 40px;
            animation: rj-wine-slosh 2.4s ease-in-out infinite;
        }
        .rj-drop {
            opacity: 0;
            animation: rj-drop-fly 2.4s ease-out infinite;
        }

        @keyframes rj-glass-tilt {
            0% { transform: rotate(-7deg); }
            22% { transform: rotate(7deg); }
            44% { transform: rotate(-7deg); }
            56% { transform: rotate(-7deg); }
            60% { transform: rotate(15deg); }
            65% { transform: rotate(-15deg); }
            70% { transform: rotate(15deg); }
            75% { transform: rotate(-13deg); }
            80% { transform: rotate(11deg); }
            88% { transform: rotate(-7deg); }
            100% { transform: rotate(-7deg); }
        }
        @keyframes rj-wine-slosh {
            0% { transform: rotate(8deg) translateX(-2px); }
            22% { transform: rotate(-8deg) translateX(2px); }
            44% { transform: rotate(8deg) translateX(-2px); }
            56% { transform: rotate(8deg) translateX(-2px); }
            60% { transform: rotate(-22deg) translateX(6px); }
            65% { transform: rotate(22deg) translateX(-6px); }
            70% { transform: rotate(-22deg) translateX(6px); }
            75% { transform: rotate(18deg) translateX(-5px); }
            80% { transform: rotate(-14deg) translateX(3px); }
            88% { transform: rotate(8deg) translateX(-2px); }
            100% { transform: rotate(8deg) translateX(-2px); }
        }
        @keyframes rj-drop-fly {
            0%, 58% { opacity: 0; transform: translate(0, 0); }
            62% { opacity: 1; transform: translate(0, 0); }
            80% { opacity: 1; transform: translate(calc(var(--dx) * .75), var(--up)); }
            100% { opacity: 0; transform: translate(var(--dx), var(--down)); }
        }

        @media (prefers-reduced-motion: reduce) {
            .rj-glass, .rj-wine, .rj-drop { animation: none; }
        }

        /* ---------- Cursor wine glass ---------- */
        .rj-cursor-glass {
            position: fixed;
            left: 0;
            top: 0;
            width: 40px;
            height: 48px;
            z-index: 99998;
            pointer-events: none;
            opacity: 0;
            transition: opacity .25s ease;
            will-change: transform;
            filter: drop-shadow(0 0 1.5px rgba(255, 255, 255, .9));
        }
        .rj-cursor-glass.rj-on { opacity: 1; }
        .rj-cursor-glass svg {
            display: block;
            width: 100%;
            height: 100%;
            overflow: visible;
        }
        .rj-cg-line {
            fill: none;
            stroke: #111;
            stroke-width: 5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .rj-cg-rim { fill: #fff; }
        .rj-cg-wine { fill: #111; }
        .rj-cursor-drop {
            position: fixed;
            left: 0;
            top: 0;
            border-radius: 50%;
            background: #111;
            box-shadow: 0 0 0 1px rgba(255, 255, 255, .7);
            pointer-events: none;
            z-index: 99998;
            will-change: transform, opacity;
        }
        @media (hover: none), (pointer: coarse) {
            .rj-cursor-glass, .rj-cursor-drop { display: none; }
        }
    </style>

    @if($activeTheme)
        @foreach(($themeAssets['css'] ?? []) as $css)
            <link rel="stylesheet" href="{{ $activeTheme->assetUrl($css) }}">
        @endforeach
    @endif

    @stack('styles')
</head>
<body class="{{ $isSticky ? 'has-sticky-header' : '' }}">

    <div class="rj-loader" id="rj-loader" role="status" aria-label="{{ __('Loading') }}">
        <svg class="rj-glass-svg" viewBox="0 0 100 120" aria-hidden="true">
            <defs>
                <clipPath id="rj-bowl-clip">
                    <path d="M30 14 Q30 52 50 56 Q70 52 70 14 Z"/>
                </clipPath>
            </defs>
            <g class="rj-glass">
                <g clip-path="url(#rj-bowl-clip)">
                    <g class="rj-wine">
                        <path class="rj-g-wine" d="M-30 34 Q20 30 50 34 T130 34 V90 H-30 Z"/>
                    </g>
                </g>
                <path class="rj-g-line" d="M30 14 Q30 52 50 56 Q70 52 70 14"/>
                <ellipse class="rj-g-line rj-g-rim" cx="50" cy="14" rx="20" ry="4.5"/>
                <line class="rj-g-line" x1="50" y1="56" x2="50" y2="100"/>
                <ellipse class="rj-g-line" cx="50" cy="104" rx="16" ry="4"/>
            </g>
            <circle class="rj-drop rj-g-drop" cx="30" cy="10" r="2.6" style="--dx:-38px;--up:-18px;--down:30px;"/>
            <circle class="rj-drop rj-g-drop" cx="34" cy="8" r="1.8" style="--dx:-26px;--up:-26px;--down:22px;animation-delay:.05s;"/>
            <circle class="rj-drop rj-g-drop" cx="24" cy="12" r="1.5" style="--dx:-46px;--up:-8px;--down:34px;animation-delay:.1s;"/>
            <circle class="rj-drop rj-g-drop" cx="70" cy="10" r="2.6" style="--dx:38px;--up:-18px;--down:30px;animation-delay:.03s;"/>
            <circle class="rj-drop rj-g-drop" cx="66" cy="8" r="1.8" style="--dx:26px;--up:-26px;--down:22px;animation-delay:.08s;"/>
            <circle class="rj-drop rj-g-drop" cx="76" cy="12" r="1.5" style="--dx:46px;--up:-8px;--down:34px;animation-delay:.12s;"/>
            <circle class="rj-drop rj-g-drop" cx="50" cy="6" r="2" style="--dx:6px;--up:-34px;--down:18px;animation-delay:.06s;"/>
        </svg>
    </div>

    <div class="rj-frontend rj-frontend-wrapper">
        @yield('content')
    </div>

    @if(view()->exists('le-bistro::partials.popup'))
        @include('le-bistro::partials.popup')
    @endif

    <button id="rj-back-to-top" class="rj-btt" aria-label="{{ __('Back to top') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-6 6m6-6l6 6"/></svg>
    </button>

    {{-- Loader: min 1.8s, then fades out and tells the page ("rj:loader-done") --}}
    <script>
    (function () {
        var el = document.getElementById('rj-loader');
        if (!el) return;

        if (document.documentElement.classList.contains('rj-no-loader')) {
            el.remove();
            return;
        }

        var start = Date.now();
        var done = false;

        function hide() {
            if (done) return;
            done = true;
            var wait = Math.max(0, 1800 - (Date.now() - start));
            setTimeout(function () {
                el.classList.add('rj-hide');
                document.documentElement.classList.add('rj-loaded');
                try { sessionStorage.setItem('rj_loader', '1'); } catch (e) {}
                try { document.dispatchEvent(new Event('rj:loader-done')); } catch (e) {}
                setTimeout(function () { el.remove(); }, 600);
            }, wait);
        }

        if (document.readyState === 'complete') {
            hide();
        } else {
            window.addEventListener('load', hide);
        }

        setTimeout(hide, 5000);
    })();
    </script>

    {{-- Back to top --}}
    <script>
    (function() {
        var btt = document.getElementById('rj-back-to-top');
        if (!btt) return;

        window.addEventListener('scroll', function() {
            if (window.scrollY > 400) {
                btt.classList.add('show');
            } else {
                btt.classList.remove('show');
            }
        }, { passive: true });

        btt.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    })();
    </script>

    {{-- Cursor wine glass: follows the mouse, leans into movement, wine sloshes, drops splash --}}
    <script>
    (function () {
        if (window.matchMedia('(hover: none), (pointer: coarse)').matches) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var glass = document.createElement('div');
        glass.className = 'rj-cursor-glass';
        glass.setAttribute('aria-hidden', 'true');
        glass.style.transformOrigin = '50% 92%';
        glass.innerHTML =
            '<svg viewBox="0 0 100 120" aria-hidden="true">' +
                '<defs><clipPath id="rj-cg-clip"><path d="M30 14 Q30 52 50 56 Q70 52 70 14 Z"/></clipPath></defs>' +
                '<g clip-path="url(#rj-cg-clip)">' +
                    '<g class="rj-cg-winebox" style="transform-origin:50px 40px">' +
                        '<path class="rj-cg-wine" d="M-30 34 Q20 30 50 34 T130 34 V90 H-30 Z"/>' +
                    '</g>' +
                '</g>' +
                '<path class="rj-cg-line" d="M30 14 Q30 52 50 56 Q70 52 70 14"/>' +
                '<ellipse class="rj-cg-line rj-cg-rim" cx="50" cy="14" rx="20" ry="4.5"/>' +
                '<line class="rj-cg-line" x1="50" y1="56" x2="50" y2="100"/>' +
                '<ellipse class="rj-cg-line" cx="50" cy="104" rx="16" ry="4"/>' +
            '</svg>';
        document.body.appendChild(glass);
        var wine = glass.querySelector('.rj-cg-winebox');

        var px = 0, py = 0;          // target (mouse + offset)
        var x = 0, y = 0;            // eased glass position
        var rot = 0, wr = 0, wv = 0; // glass tilt, wine tilt, wine velocity
        var shown = false, raf = null, tick = 0, moved = false;
        var drops = [];

        function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

        function spawn(vx) {
            if (drops.length > 22) return;
            var el = document.createElement('div');
            el.className = 'rj-cursor-drop';
            var s = 3 + Math.random() * 3;
            el.style.width = el.style.height = s + 'px';
            document.body.appendChild(el);
            drops.push({
                el: el,
                x: x + 20 + (Math.random() - 0.5) * 14,
                y: y + 4,
                vx: -vx * 0.35 + (Math.random() - 0.5) * 4,
                vy: -(2 + Math.random() * 3),
                life: 1
            });
        }

        function frame() {
            raf = null;
            var dx = px - x, dy = py - y;
            var vx = dx * 0.22, vy = dy * 0.22;
            x += vx; y += vy;
            var speed = Math.sqrt(vx * vx + vy * vy);

            rot += (clamp(vx * 2.2, -28, 28) - rot) * 0.18;

            if (!reduce) {
                wv += ((-rot * 1.6) - wr) * 0.18;
                wv *= 0.82;
                wr += wv;
                wine.style.transform = 'rotate(' + wr.toFixed(2) + 'deg)';

                tick++;
                if (shown && speed > 9 && tick % 2 === 0) spawn(vx);
            }

            glass.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,0) rotate(' + rot.toFixed(2) + 'deg)';

            for (var i = drops.length - 1; i >= 0; i--) {
                var d = drops[i];
                d.vy += 0.35;
                d.x += d.vx; d.y += d.vy;
                d.life -= 0.03;
                if (d.life <= 0 || d.y > window.innerHeight) {
                    d.el.remove();
                    drops.splice(i, 1);
                } else {
                    d.el.style.opacity = d.life.toFixed(2);
                    d.el.style.transform = 'translate3d(' + d.x.toFixed(1) + 'px,' + d.y.toFixed(1) + 'px,0)';
                }
            }

            var busy = Math.abs(dx) > 0.1 || Math.abs(dy) > 0.1 || Math.abs(rot) > 0.05 ||
                       Math.abs(wv) > 0.01 || Math.abs(wr) > 0.05 || drops.length > 0;
            if (busy) raf = requestAnimationFrame(frame);
        }
        function kick() { if (!raf) raf = requestAnimationFrame(frame); }

        function show() { shown = true; glass.classList.add('rj-on'); }
        function hide() { shown = false; glass.classList.remove('rj-on'); }

        window.addEventListener('pointermove', function (e) {
            if (e.pointerType === 'touch') return;
            moved = true;

            // text fields keep the normal I-beam, no glass there
            var t = e.target;
            if (t && t.closest && t.closest('input, textarea, select, [contenteditable="true"]')) {
                hide();
                return;
            }

            px = e.clientX + 14;
            py = e.clientY + 14;
            if (!shown) { x = px; y = py; show(); }
            kick();
        }, { passive: true });

        document.addEventListener('mouseleave', hide);
        document.addEventListener('mouseenter', function () { if (moved) show(); });
        window.addEventListener('blur', hide);
    })();
    </script>

    {{-- AJAX forms --}}
    <script>
    (function () {
        const ready = (fn) => {
            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
            else fn();
        };

        ready(() => {
            document.querySelectorAll('.rj-form').forEach(form => {
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const submitBtn = form.querySelector('.rj-form-submit');
                    const messageEl = form.querySelector('.rj-form-message');
                    form.querySelectorAll('.rj-invalid').forEach(el => el.classList.remove('rj-invalid'));
                    const originalLabel = submitBtn ? submitBtn.textContent : '';
                    if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = '...'; }
                    if (messageEl) { messageEl.style.display = 'none'; messageEl.className = 'rj-form-message'; }
                    try {
                        const fd = new FormData(form);
                        const res = await fetch(form.action, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: fd,
                        });
                        const data = await res.json().catch(() => ({}));
                        if (res.ok && data.success) {
                            form.reset();
                            if (messageEl) {
                                messageEl.className = 'rj-form-message rj-ok';
                                messageEl.textContent = data.message || 'OK';
                                messageEl.style.display = 'block';
                            }
                            if (data.redirect) setTimeout(() => { window.location.href = data.redirect; }, 800);
                            form.dispatchEvent(new CustomEvent('rj-form-success', { detail: data }));
                        } else {
                            const errors = data.errors || {};
                            let firstInvalid = null;
                            Object.keys(errors).forEach(name => {
                                const input = form.querySelector('[name="' + name + '"], [name="' + name + '[]"]');
                                if (input) {
                                    input.classList.add('rj-invalid');
                                    if (!firstInvalid) firstInvalid = input;
                                }
                            });
                            if (messageEl) {
                                messageEl.className = 'rj-form-message rj-err';
                                messageEl.textContent = data.message || 'Please check the form.';
                                messageEl.style.display = 'block';
                            }
                            if (firstInvalid) firstInvalid.focus();
                            form.dispatchEvent(new CustomEvent('rj-form-error', { detail: data }));
                        }
                    } catch (err) {
                        if (messageEl) {
                            messageEl.className = 'rj-form-message rj-err';
                            messageEl.textContent = 'Network error. Please try again.';
                            messageEl.style.display = 'block';
                        }
                    } finally {
                        if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = originalLabel; }
                    }
                });
            });
        });
    })();
    </script>

    {{-- Broken-image placeholder --}}
    <script>
    (function() {
        var placeholderUrl = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIiBzdHJva2U9IiM4YjczNTUiIHN0cm9rZS13aWR0aD0iMS41IiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiPjxyZWN0IHg9IjMiIHk9IjMiIHdpZHRoPSIxOCIgaGVpZ2h0PSIxOCIgcng9IjIiLz48Y2lyY2xlIGN4PSI4LjUiIGN5PSI4LjUiIHI9IjEuNSIvPjxwYXRoIGQ9Ik0yMSAxNWwtNS01TDUgMjEiLz48L3N2Zz4=';

        function applyPlaceholder(img) {
            if (img.dataset.placeholderApplied) return;
            img.dataset.placeholderApplied = 'true';
            img.src = placeholderUrl;
            img.style.background = '#f5ede0';
            img.style.objectFit = 'contain';
            img.style.padding = '2rem';
            img.style.opacity = '0.6';
        }

        function checkImages(container) {
            container.querySelectorAll('img').forEach(function(img) {
                if (!img.src || img.src.includes('undefined') || img.src === window.location.href || img.src === '') applyPlaceholder(img);
                img.addEventListener('error', function() { applyPlaceholder(this); });
            });
        }

        document.addEventListener('DOMContentLoaded', function() { checkImages(document); });

        var observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) {
                            if (node.tagName === 'IMG') {
                                if (!node.src || node.src === '') applyPlaceholder(node);
                                node.addEventListener('error', function() { applyPlaceholder(this); });
                            } else {
                                checkImages(node);
                            }
                        }
                    });
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            observer.observe(document.body, { childList: true, subtree: true });
        });
    })();
    </script>

    @if($activeTheme)
        @foreach(($themeAssets['js'] ?? []) as $js)
            <script src="{{ $activeTheme->assetUrl($js) }}" defer></script>
        @endforeach
    @endif

    @stack('scripts')
</body>
</html>