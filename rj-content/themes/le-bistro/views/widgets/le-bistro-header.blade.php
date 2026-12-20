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
    $showLogin = $settings['show_login'] ?? true;
    $loginLabel = $settings['login_label'] ?? __('Login');

    $ctaText = $settings['cta_text'] ?? __('Book a Table');
    $ctaUrl = $settings['cta_url'] ?? '#';

    $authUser = auth()->user();
    $initialUser = null;
    if ($authUser) {
        $initialUser = [
            'name'    => $authUser->name,
            'account' => route('frontend.account.index', absolute: false),
        ];
    }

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
                <div class="rj-lb-nav-item" id="{{ $uid }}_lang">
                    <button type="button" class="rj-lb-lang-btn" data-toggle>
                        <span>{{ $langName($currentLocale) }}</span>
                        <svg class="rj-lb-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="rj-lb-dropdown rj-lb-dropdown-right" data-menu>
                        @foreach($locales as $loc)
                            <a href="{{ route('rj.widget.locale', ['locale' => $loc, 'redirect' => $getLocaleRedirect($loc)]) }}" class="rj-lb-dropdown-link {{ $loc === $currentLocale ? 'active' : '' }}">
                                <span>{{ $langName($loc) }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($showLogin)
                <div id="{{ $uid }}_login" class="rj-lb-login-wrap">
                    <div data-logged-out @if($initialUser) style="display:none;" @endif>
                        <button type="button" class="rj-lb-login-btn" data-login-btn>{{ $loginLabel }}</button>
                    </div>
                    <div data-logged-in @if(!$initialUser) style="display:none;" @endif>
                        <a href="{{ $initialUser['account'] ?? '#' }}" class="rj-lb-user-btn" data-user-link title="{{ $initialUser['name'] ?? '' }}">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0116 0v1"/></svg>
                        </a>
                    </div>

                    <div class="rj-lb-modal" data-login-modal>
                        <div class="rj-lb-modal-back" data-modal-close></div>
                        <div class="rj-lb-modal-box">
                            <button type="button" class="rj-lb-modal-close" data-modal-close>
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <h3 class="rj-lb-modal-title">{{ __('Welcome back') }}</h3>
                            <div class="rj-lb-modal-err" data-login-error style="display:none;"></div>
                            <form data-login-form>
                                <div class="rj-lb-field">
                                    <input type="email" name="email" class="rj-lb-input" placeholder="{{ __('Email') }}" required data-login-email>
                                </div>
                                <div class="rj-lb-field">
                                    <input type="password" name="password" class="rj-lb-input" placeholder="{{ __('Password') }}" required data-login-password>
                                </div>
                                <button type="submit" class="rj-lb-submit" data-login-submit>
                                    <span data-login-btn-text>{{ __('Sign In') }}</span>
                                </button>
                            </form>
                        </div>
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
    .rj-lb-header {
        position: sticky; top: 0; left: 0; width: 100%; z-index: 1000;
        background: var(--rj-header-bg, #faf6f0);
        border-bottom: 1px solid var(--rj-border, #e8dcc4);
        transition: background 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease, backdrop-filter 0.35s ease;
    }
    .rj-lb-header.is-stuck {
        background: color-mix(in srgb, var(--rj-header-bg, #faf6f0) 92%, transparent);
        backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 4px 20px rgba(45, 36, 24, 0.06);
    }
    .rj-lb-header-inner {
        max-width: var(--rj-container, 1200px); margin: 0 auto; padding: 20px 24px;
        display: flex; align-items: center; justify-content: space-between; gap: 24px;
        transition: padding 0.3s ease;
    }
    .rj-lb-header.is-stuck .rj-lb-header-inner { padding-top: 14px; padding-bottom: 14px; }

    .rj-lb-logo { display: flex; align-items: center; gap: 10px; font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 26px; font-weight: 700; color: var(--rj-text, #2d2418); text-decoration: none; letter-spacing: -0.01em; flex-shrink: 0; }
    .rj-lb-header .rj-lb-logo img { height: 48px; max-height: 48px; width: auto; max-width: 160px; object-fit: contain; display: block; transition: height 0.3s ease, max-height 0.3s ease; }
    .rj-lb-header.is-stuck .rj-lb-logo img { height: 40px; max-height: 40px; }

    .rj-lb-nav { display: flex; align-items: center; gap: 4px; }
    .rj-lb-nav-item { position: relative; }
    .rj-lb-nav-link {
        display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px;
        font-size: 15px; font-weight: 500; color: var(--rj-text, #2d2418); text-decoration: none;
        background: transparent; transition: color 0.2s, background 0.2s;
    }
    .rj-lb-nav-link:hover, .rj-lb-nav-item:hover > .rj-lb-nav-link { color: var(--rj-primary, #c9a961); background: rgba(201, 169, 97, 0.08); }
    .rj-lb-chevron { width: 14px; height: 14px; opacity: 0.6; transition: transform 0.2s; }
    .rj-lb-nav-item:hover .rj-lb-chevron { transform: rotate(180deg); }

    .rj-lb-dropdown {
        position: absolute; top: 100%; left: 0; min-width: 180px; padding: 8px; margin-top: 8px;
        background: var(--rj-bg, #faf6f0); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
        border: 1px solid var(--rj-border, #e8dcc4); border-radius: 12px;
        box-shadow: 0 12px 32px -8px rgba(45, 36, 24, 0.12);
        opacity: 0; visibility: hidden; transform: translateY(8px);
        transition: opacity 0.2s ease, transform 0.2s cubic-bezier(0.2, 0.9, 0.3, 1), visibility 0.2s; z-index: 10;
    }
    .rj-lb-dropdown::before { content: ""; position: absolute; left: 0; right: 0; top: -10px; height: 10px; }
    .rj-lb-nav-item:hover .rj-lb-dropdown, .rj-lb-dropdown.is-open { opacity: 1; visibility: visible; transform: translateY(0); }
    .rj-lb-dropdown-right { left: auto; right: 0; }
    .rj-lb-dropdown-link { display: flex; align-items: center; gap: 10px; padding: 10px 14px; font-size: 14px; color: var(--rj-text, #2d2418); text-decoration: none; border-radius: 8px; transition: color 0.15s, background 0.15s; }
    .rj-lb-dropdown-link:hover, .rj-lb-dropdown-link.active { color: var(--rj-primary, #c9a961); background: rgba(201, 169, 97, 0.08); }
    .rj-lb-dropdown-link.active { font-weight: 600; }

    .rj-lb-actions { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }

    .rj-lb-lang-btn {
        display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px;
        background: var(--rj-surface, #f5ede0); border: 1px solid var(--rj-border, #e8dcc4); border-radius: 8px;
        color: var(--rj-text, #2d2418); font-size: 13px; font-weight: 500; font-family: inherit; cursor: pointer;
        transition: background 0.2s, color 0.2s, border-color 0.2s;
    }
    .rj-lb-lang-btn:hover { background: var(--rj-bg, #faf6f0); border-color: var(--rj-primary, #c9a961); color: var(--rj-primary, #c9a961); }

    .rj-lb-login-btn {
        display: inline-flex; align-items: center; padding: 8px 18px;
        background: transparent; border: 1px solid var(--rj-border, #e8dcc4); border-radius: 8px;
        color: var(--rj-text, #2d2418); font-size: 14px; font-weight: 500; font-family: inherit; cursor: pointer;
        transition: background 0.2s, color 0.2s, border-color 0.2s;
    }
    .rj-lb-login-btn:hover { background: var(--rj-surface, #f5ede0); border-color: var(--rj-primary, #c9a961); color: var(--rj-primary, #c9a961); }

    .rj-lb-user-btn {
        width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;
        background: var(--rj-surface, #f5ede0); border: 1px solid var(--rj-border, #e8dcc4); border-radius: 50%;
        color: var(--rj-text, #2d2418); text-decoration: none;
        transition: background 0.2s, color 0.2s, border-color 0.2s;
    }
    .rj-lb-user-btn svg { width: 18px; height: 18px; }
    .rj-lb-user-btn:hover { background: var(--rj-primary, #c9a961); color: #ffffff; border-color: var(--rj-primary, #c9a961); }

    .rj-lb-cta {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 11px 24px;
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

    .rj-lb-modal { position: fixed; inset: 0; z-index: 9999; display: none; align-items: center; justify-content: center; padding: 20px; }
    .rj-lb-modal.is-open { display: flex; }
    .rj-lb-modal-back { position: absolute; inset: 0; background: rgba(45, 36, 24, 0.5); backdrop-filter: blur(6px); }
    .rj-lb-modal-box { position: relative; background: var(--rj-bg, #faf6f0); border: 1px solid var(--rj-border, #e8dcc4); border-radius: 16px; padding: 32px 28px 26px; max-width: 400px; width: 100%; box-shadow: 0 24px 48px -12px rgba(45, 36, 24, 0.15); animation: rjLbPop .35s cubic-bezier(.34,1.56,.64,1) both; }
    @keyframes rjLbPop { from { opacity: 0; transform: scale(.95) translateY(10px); } to { opacity: 1; transform: none; } }
    .rj-lb-modal-close { position: absolute; top: 14px; right: 14px; width: 30px; height: 30px; border-radius: 8px; border: 0; background: var(--rj-surface, #f5ede0); color: var(--rj-muted, #8b7355); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; transition: background .2s, color .2s; }
    .rj-lb-modal-close:hover { background: var(--rj-primary, #c9a961); color: #fff; }
    .rj-lb-modal-title { font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 22px; font-weight: 600; color: var(--rj-text, #2d2418); margin: 0 0 20px; text-align: center; }
    .rj-lb-modal-err { background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.2); color: #b91c1c; font-size: 13px; padding: 10px; border-radius: 8px; margin-bottom: 14px; }
    .rj-lb-field { margin-bottom: 14px; }
    .rj-lb-input { width: 100%; padding: 12px 14px; font-size: 14px; border-radius: 8px; border: 1px solid var(--rj-border, #e8dcc4); background: #ffffff; color: var(--rj-text, #2d2418); outline: 0; transition: border-color .2s, box-shadow .2s; font-family: inherit; box-sizing: border-box; }
    .rj-lb-input:focus { border-color: var(--rj-primary, #c9a961); box-shadow: 0 0 0 3px rgba(201, 169, 97, 0.15); }
    .rj-lb-submit { width: 100%; padding: 12px; border-radius: 8px; background: var(--rj-primary, #c9a961); color: #fff; border: 0; font-size: 14px; font-weight: 600; cursor: pointer; transition: opacity .2s, transform .1s; font-family: inherit; }
    .rj-lb-submit:hover { opacity: .9; transform: translateY(-1px); }

    @media (max-width: 968px) {
        .rj-lb-nav { display: none; }
        .rj-lb-nav-item { width: 100%; }
        .rj-lb-nav-link { width: 100%; justify-content: space-between; padding: 12px 16px; }
        .rj-lb-dropdown { position: static; opacity: 1; visibility: visible; transform: none; box-shadow: none; background: transparent; border: none; padding: 0 0 0 16px; margin-top: 0; display: none; backdrop-filter: none; -webkit-backdrop-filter: none; }
        .rj-lb-dropdown::before { display: none; }
        .rj-lb-dropdown.is-open { display: block; }
        .rj-lb-mobile-toggle { display: block; }
        .rj-lb-header .rj-lb-logo img { height: 38px; max-height: 38px; }
        .rj-lb-logo { font-size: 22px; }
        .rj-lb-header.rj-mobile-open { height: 100vh; overflow-y: auto; background: var(--rj-bg, #faf6f0); }
        .rj-lb-header.rj-mobile-open .rj-lb-header-inner { flex-wrap: wrap; align-items: flex-start; }
        .rj-lb-header.rj-mobile-open .rj-lb-nav { display: flex; flex-direction: column; width: 100%; order: 3; margin-top: 20px; border-top: 1px solid var(--rj-border, #e8dcc4); padding-top: 20px; }
        .rj-lb-header.rj-mobile-open .rj-lb-actions { margin-left: auto; }
        .rj-lb-header.rj-mobile-open .rj-icon-menu { display: none; }
        .rj-lb-header.rj-mobile-open .rj-icon-close { display: block; }

        .rj-lb-actions { gap: 8px; }
        .rj-lb-cta {
            width: 42px; height: 42px; min-width: 42px; min-height: 42px; padding: 0; border-radius: 50%; aspect-ratio: 1 / 1;
        }
        .rj-lb-cta-text { display: none; }
        .rj-lb-cta::after {
            content: ''; display: block; width: 20px; height: 20px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23ffffff' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'/%3E%3C/svg%3E");
            background-size: contain; background-repeat: no-repeat; background-position: center;
        }
    }
</style>

<script>
(function () {
    var header = document.getElementById('rj-lb-header');
    if (header) {
        var ticking = false;
        var update = function () {
            header.classList.toggle('is-stuck', (window.pageYOffset || document.documentElement.scrollTop) > 24);
            ticking = false;
        };
        window.addEventListener('scroll', function () {
            if (!ticking) { ticking = true; requestAnimationFrame(update); }
        }, { passive: true });
        update();
    }

    var root = document.getElementById(@js($uid) + '_lang');
    if (root) {
        var toggleBtn = root.querySelector('[data-toggle]');
        var menu = root.querySelector('[data-menu]');
        if (toggleBtn && menu) {
            toggleBtn.addEventListener('click', function (e) { e.stopPropagation(); menu.classList.toggle('is-open'); toggleBtn.classList.toggle('is-open'); });
            document.addEventListener('click', function (e) { if (!root.contains(e.target)) menu.classList.remove('is-open'); });
        }
    }

    var loginRoot = document.getElementById(@js($uid) + '_login');
    if (loginRoot) {
        var modal = loginRoot.querySelector('[data-login-modal]');
        var loginBtn = loginRoot.querySelector('[data-login-btn]');
        var closeBtns = loginRoot.querySelectorAll('[data-modal-close]');
        var form = loginRoot.querySelector('[data-login-form]');
        var errorEl = loginRoot.querySelector('[data-login-error]');
        var submitBtn = loginRoot.querySelector('[data-login-submit]');

        function openModal() { if (modal) { modal.classList.add('is-open'); var email = modal.querySelector('[data-login-email]'); if(email) setTimeout(() => email.focus(), 100); } }
        function closeModal() { if (modal) modal.classList.remove('is-open'); }

        if (loginBtn) loginBtn.addEventListener('click', function (e) { e.preventDefault(); openModal(); });
        closeBtns.forEach(function (btn) { btn.addEventListener('click', closeModal); });

        if (form) {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                var email = form.querySelector('[data-login-email]').value;
                var pass = form.querySelector('[data-login-password]').value;
                if (!email || !pass) return;
                if (errorEl) errorEl.style.display = 'none';
                if (submitBtn) submitBtn.disabled = true;

                try {
                    var res = await fetch(@js(route('rj.widget.login', absolute: false)), {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @js(csrf_token()) },
                        body: JSON.stringify({ email: email, password: pass, remember: 1 })
                    });
                    var data = await res.json();
                    if (res.ok && data.ok) {
                        if (data.user && data.user.account) window.location.href = data.user.account;
                        else window.location.reload();
                    } else {
                        if (errorEl) { errorEl.textContent = data.message || @js(__('Login failed.')); errorEl.style.display = 'block'; }
                    }
                } catch (err) {
                    if (errorEl) { errorEl.textContent = @js(__('Network error.')); errorEl.style.display = 'block'; }
                } finally {
                    if (submitBtn) submitBtn.disabled = false;
                }
            });
        }
    }
})();
</script>