@php
    $uid = 'xv' . substr(md5(uniqid('', true)), 0, 6);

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

    $imageMap = [];
    foreach (($settings['menu_images'] ?? []) as $row) {
        if (!is_array($row)) continue;
        $t = trim((string)($row['title'] ?? ''));
        if ($t !== '' && !empty($row['image'])) {
            $imageMap[mb_strtolower($t)] = (string)$row['image'];
        }
    }

    $logoText    = trim((string)($settings['logo_text'] ?? 'XPERT')) ?: 'XPERT';
    $logoImage   = trim((string)($settings['logo_image'] ?? ''));
    $logoDefault = 'https://cdn.jsdelivr.net/gh/rj-nexus/xxx-verse@main/assets/xxxverse-white-logo.png';
    $logoUrl     = trim((string)($settings['logo_url'] ?? '/')) ?: '/';
    $officeTitle = $settings['office_title'] ?? 'OFFICE';
    $officeText  = $settings['office_text'] ?? '';
    $contactTitle = $settings['contact_title'] ?? 'CONTACT';
    $contactText  = $settings['contact_text'] ?? '';

    $showLang = $settings['show_language'] ?? true;
    $currentLocale = app()->getLocale();
    $locales = function_exists('rj_frontend_locales') ? rj_frontend_locales() : ['en'];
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

    $langName = function (string $code): string {
        return function_exists('rj_lang_name') ? rj_lang_name($code) : strtoupper($code);
    };
@endphp

<header class="rj-xv-header" id="rj-xv-{{ $uid }}">
    <div class="rj-xv-bar">
        <a href="{{ $logoUrl }}" class="rj-xv-logo" aria-label="{{ $logoText }}">
            @if($logoImage !== '')
                <img src="{{ $logoImage }}" alt="{{ $logoText }}">
            @else
                <img src="{{ $logoDefault }}" alt="{{ $logoText }}">
            @endif
        </a>
        <button type="button" class="rj-xv-burger" aria-label="Menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>

    <div class="rj-xv-overlay" data-xv-overlay aria-hidden="true">
        <div class="rj-xv-scrim"></div>
        <aside class="rj-xv-panel">
            <div class="rj-xv-panel-head">
                <a href="{{ $logoUrl }}" class="rj-xv-logo" aria-label="{{ $logoText }}">
                    @if($logoImage !== '')
                        <img src="{{ $logoImage }}" alt="{{ $logoText }}">
                    @else
                        <img src="{{ $logoDefault }}" alt="{{ $logoText }}">
                    @endif
                </a>
                <button type="button" class="rj-xv-close" aria-label="Close">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    <span>CLOSE</span>
                </button>
            </div>

            @if($showLang && count($locales) > 1)
                <div class="rj-xv-lang-window">
                    <span class="rj-xv-lang-title">{{ __('Language') }}</span>
                    <div class="rj-xv-lang-items">
                        @foreach($locales as $loc)
                            <a href="{{ route('rj.widget.locale', ['locale' => $loc, 'redirect' => $getLocaleRedirect($loc)]) }}"
                               class="rj-xv-lang-item {{ $loc === $currentLocale ? 'is-active' : '' }}">{{ $langName($loc) }}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            <nav class="rj-xv-nav">
                @foreach($menuItems as $i => $item)
                    @php
                        $label  = (string)($item['label'] ?? '');
                        $url    = (string)($item['url'] ?? '#');
                        $target = (string)($item['target'] ?? '_self');
                        $img    = $imageMap[mb_strtolower($label)] ?? '';
                    @endphp
                    <a href="{{ $url }}" target="{{ $target }}" class="rj-xv-nav-item" @if($img) data-image="{{ $img }}" @endif>
                        <span class="rj-xv-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="rj-xv-label">{{ $label }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="rj-xv-preview"><img alt="" src=""></div>

            <div class="rj-xv-panel-foot">
                @if($officeText !== '' || $officeTitle !== '')
                    <div class="rj-xv-foot-col">
                        <div class="rj-xv-foot-title">{{ $officeTitle }}</div>
                        <div class="rj-xv-foot-text">{!! nl2br(e($officeText)) !!}</div>
                    </div>
                @endif
                @if($contactText !== '' || $contactTitle !== '')
                    <div class="rj-xv-foot-col">
                        <div class="rj-xv-foot-title">{{ $contactTitle }}</div>
                        <div class="rj-xv-foot-text">{!! nl2br(e($contactText)) !!}</div>
                    </div>
                @endif
            </div>
        </aside>
    </div>
</header>

<style>
    .rj-xv-header { position: sticky; top: 0; height: 0; z-index: 1500; pointer-events: none; }
    .rj-xv-bar { display: flex; align-items: center; justify-content: space-between; padding: 24px 32px; pointer-events: auto; }

    .rj-xv-logo { display: inline-flex; align-items: center; text-decoration: none; line-height: 1; flex-shrink: 0; }
    .rj-xv-logo img { display: block; height: 32px; width: auto; max-width: 200px; object-fit: contain; }

    .rj-xv-burger { display: inline-flex; align-items: center; justify-content: center; background: transparent; border: 0; color: #fff; cursor: pointer; padding: 6px; }
    .rj-xv-burger svg { width: 26px; height: 26px; display: block; }

    .rj-xv-overlay { position: fixed; inset: 0; width: 100vw; height: 100vh; height: 100dvh; z-index: 999999; opacity: 0; visibility: hidden; pointer-events: none; transition: opacity .35s ease, visibility .35s ease; font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif; }
    .rj-xv-overlay.is-open { opacity: 1; visibility: visible; pointer-events: auto; }

    .rj-xv-scrim { position: absolute; inset: 0; background: rgba(0,0,0,.55); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px); }

    .rj-xv-panel { position: absolute; top: 0; right: 0; bottom: 0; width: 50%; min-width: 380px; max-width: 760px; height: 100%; box-sizing: border-box; background: #0a0a0a; color: #fff; padding: 24px 48px 36px; overflow-y: auto; display: flex; flex-direction: column; gap: 20px; transform: translateX(40px); transition: transform .45s cubic-bezier(.2,.9,.3,1); font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif; }
    .rj-xv-overlay.is-open .rj-xv-panel { transform: none; }

    .rj-xv-panel-head { display: flex; align-items: center; justify-content: space-between; flex-shrink: 0; }
    .rj-xv-close { display: inline-flex; align-items: center; gap: 10px; background: transparent; border: 0; color: #fff; cursor: pointer; font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif; font-size: 16px; font-weight: 800; letter-spacing: .01em; text-transform: uppercase; padding: 6px 0; }
    .rj-xv-close svg { width: 22px; height: 22px; }
    .rj-xv-close span { line-height: 1; }

    .rj-xv-lang-window {
        display: inline-flex;
        flex-direction: column;
        gap: 8px;
        padding: 12px 14px;
        background: #141414;
        border: 1px solid #262626;
        border-radius: 12px;
        box-shadow: 0 16px 40px -20px rgba(0,0,0,.8);
        align-self: flex-start;
        flex-shrink: 0;
    }
    .rj-xv-lang-title { font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif; font-size: 11px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: #6f6f6f; }
    .rj-xv-lang-items { display: flex; flex-wrap: wrap; gap: 6px; }
    .rj-xv-lang-item { padding: 6px 12px; border-radius: 6px; font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif; font-size: 12px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #8a8a8a; text-decoration: none; transition: color .2s ease, background .2s ease; }
    .rj-xv-lang-item:hover { color: #fff; background: #1f1f1f; }
    .rj-xv-lang-item.is-active { color: #fff; background: #262626; }

    .rj-xv-nav { display: flex; flex-direction: column; gap: 0; position: relative; flex: 1; justify-content: center; }
    .rj-xv-nav-item { position: relative; display: block; padding: 6px 0; text-decoration: none; color: #6f6f6f; transition: color .25s ease; }
    .rj-xv-nav-item:hover { color: #fff; }

    .rj-xv-num { position: absolute; top: 10px; right: 0; font-size: 11px; font-weight: 600; letter-spacing: .1em; color: #555; opacity: .8; z-index: 20; transition: color .25s ease; }
    .rj-xv-nav-item:hover .rj-xv-num { color: #fff; }

    .rj-xv-label { font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif; display: block; font-size: clamp(2.4rem, 5.4vw, 4.6rem); font-weight: 900; line-height: 1.02; letter-spacing: -.02em; text-transform: uppercase; }

    .rj-xv-preview { position: absolute; top: 88px; right: 48px; width: 260px; height: 320px; border-radius: 4px; overflow: hidden; pointer-events: none; z-index: 10; opacity: 0; transform: translateY(10px) scale(.98); transition: opacity .35s ease, transform .35s ease; box-shadow: 0 40px 80px -30px rgba(0,0,0,.75); background: #1a1a1a; }
    .rj-xv-preview.is-active { opacity: 1; transform: none; }
    .rj-xv-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }

    .rj-xv-panel-foot { margin-top: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 32px; padding-top: 24px; flex-shrink: 0; }
    .rj-xv-foot-title { font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif; font-size: 13px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 10px; color: #fff; }
    .rj-xv-foot-text { font-size: 14px; line-height: 1.55; color: #b8b8b8; }

    @media (max-width: 768px) {
        .rj-xv-bar { padding: 16px 20px; }
        .rj-xv-logo img { height: 26px; max-width: 150px; }
        .rj-xv-burger svg { width: 22px; height: 22px; }
        .rj-xv-close { font-size: 14px; }
        .rj-xv-close svg { width: 20px; height: 20px; }
        .rj-xv-panel { width: 100%; max-width: none; min-width: 0; padding: 18px 24px 28px; }
        .rj-xv-preview { width: 160px; height: 200px; top: 78px; right: 24px; }
        .rj-xv-label { font-size: clamp(2rem, 11vw, 3.4rem); }
        .rj-xv-panel-foot { grid-template-columns: 1fr; gap: 20px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .rj-xv-overlay, .rj-xv-panel, .rj-xv-preview, .rj-xv-nav-item, .rj-xv-num { transition-duration: .01ms !important; }
    }
</style>

<script>
(function () {
    var root = document.getElementById(@js('rj-xv-' . $uid));
    if (!root) return;

    var overlay = root.querySelector('[data-xv-overlay]');
    if (overlay && overlay.parentNode !== document.body) {
        document.body.appendChild(overlay);
    }

    var burger     = root.querySelector('.rj-xv-burger');
    var closeBtn   = overlay ? overlay.querySelector('.rj-xv-close') : null;
    var scrim      = overlay ? overlay.querySelector('.rj-xv-scrim') : null;
    var preview    = overlay ? overlay.querySelector('.rj-xv-preview') : null;
    var previewImg = preview ? preview.querySelector('img') : null;
    var items      = overlay ? overlay.querySelectorAll('.rj-xv-nav-item') : [];

    function open() {
        if (!overlay) return;
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function close() {
        if (!overlay) return;
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (preview) preview.classList.remove('is-active');
    }

    if (burger)   burger.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);
    if (scrim)    scrim.addEventListener('click', close);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && overlay && overlay.classList.contains('is-open')) close();
    });

    items.forEach(function (item) {
        item.addEventListener('mouseenter', function () {
            var img = item.getAttribute('data-image');
            if (img && previewImg && preview) {
                previewImg.src = img;
                preview.classList.add('is-active');
            } else if (preview) {
                preview.classList.remove('is-active');
            }
        });
    });
})();
</script>