@php
    $uid = 'lbft_' . substr(md5(uniqid('', true)), 0, 8);
    $menuId = $settings['menu_id'] ?? '';
    $allMenus = function_exists('rj_menu_tree') ? rj_menu_tree() : [];
    $menuItems = [];
    if (!empty($menuId) && isset($allMenus[$menuId])) {
        $menuItems = $allMenus[$menuId]['items'] ?? [];
    }
    if (empty($menuItems)) {
        foreach ($allMenus as $menu) {
            if (in_array(strtolower($menu['location'] ?? ''), ['footer', 'bottom'])) {
                $menuItems = $menu['items'] ?? [];
                break;
            }
        }
    }
    if (empty($menuItems)) {
        $menuItems = [
            ['label' => __('Home'), 'url' => url('/')],
            ['label' => __('About'), 'url' => url('/about')],
            ['label' => __('Stay'), 'url' => url('/stay')],
            ['label' => __('Menu'), 'url' => url('/menu')],
            ['label' => __('Wine'), 'url' => url('/wine')],
            ['label' => __('Events'), 'url' => url('/events')],
            ['label' => __('Contact'), 'url' => url('/contact')],
        ];
    }

    $logoImage = trim((string) ($settings['logo_image'] ?? ''));
    $defaultLogo = 'https://raw.githubusercontent.com/rj-nexus/le-bistro/refs/heads/main/assets/logo.png';
    $logoText = trim((string) ($settings['logo_text'] ?? 'Le Bistro'));
    $tagline = trim((string) ($settings['tagline'] ?? __('Bon Appétit')));

    $contactTitle = $settings['contact_title'] ?? __('Contact');
    $contactAddress = trim((string) ($settings['contact_address'] ?? '')) ?: "Le Bistro\n12 Rue de la Gastronomie\n75008 Paris\nFrance";
    $contactPhone = trim((string) ($settings['contact_phone'] ?? '')) ?: '+33 1 42 65 89 00';
    $contactEmail = trim((string) ($settings['contact_email'] ?? '')) ?: 'hello@lebistro.com';
    $addressLines = array_filter(explode("\n", $contactAddress));

    $socialLinks = [
        'instagram' => trim((string) ($settings['instagram'] ?? 'https://instagram.com/lebistro')),
        'youtube'   => trim((string) ($settings['youtube'] ?? 'https://youtube.com/@lebistro')),
        'facebook'  => trim((string) ($settings['facebook'] ?? 'https://facebook.com/lebistro')),
        'twitter'   => trim((string) ($settings['twitter'] ?? 'https://twitter.com/lebistro')),
        'email'     => trim((string) ($settings['email_link'] ?? 'mailto:hello@lebistro.com')),
    ];

    $icons = 'https://cdn.jsdelivr.net/npm/simple-icons@15.22.0/icons/';
    $reviewLinks = [
        'tripadvisor' => ['Tripadvisor', trim((string) ($settings['tripadvisor'] ?? 'https://tripadvisor.com/lebistro')), $icons . 'tripadvisor.svg'],
        'google'      => ['Google Maps', trim((string) ($settings['google_reviews'] ?? 'https://google.com/maps/lebistro')), $icons . 'googlemaps.svg'],
        // Yandex: rəsmi loqo public/images/brands/ qovluğunda olarsa istifadə edilir
        'yandex'      => ['Yandex Maps', trim((string) ($settings['yandex_reviews'] ?? 'https://yandex.ru/maps/lebistro')), asset('images/brands/yandex-maps.svg')],
    ];

    $footerText = trim((string) ($settings['footer_text'] ?? '')) ?: '© ' . date('Y') . ' ' . $logoText . '. ' . __('All rights reserved.');

    $legalLinks = [
        ['label' => __('Cookies'), 'url' => url('/cookies')],
        ['label' => __('Privacy'), 'url' => url('/privacy')],
        ['label' => __('Terms of service'), 'url' => url('/terms')],
        ['label' => __('Sitemap'), 'url' => url('/sitemap.xml')],
    ];

    $socialIcons = [
        'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
        'youtube'   => '<path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>',
        'facebook'  => '<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>',
        'twitter'   => '<path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>',
        'email'     => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
    ];
@endphp

<footer class="rj-lb-footer" id="{{ $uid }}">
    <div class="rj-lb-footer-ornament" aria-hidden="true">
        <span class="rj-lb-ornament-line"></span>
        <span class="rj-lb-ornament-diamond">◆</span>
        <span class="rj-lb-ornament-line"></span>
    </div>

    <div class="rj-lb-footer-inner">
        <div class="rj-lb-footer-grid">
            {{-- Sol: Menyu --}}
            <div class="rj-lb-footer-col">
                <h4 class="rj-lb-footer-col-title">{{ __('Explore') }}</h4>
                <ul class="rj-lb-footer-menu">
                    @foreach($menuItems as $item)
                        <li>
                            <a href="{{ $item['url'] ?? '#' }}" target="{{ $item['target'] ?? '_self' }}">
                                <span class="rj-lb-menu-bullet"></span>{{ $item['label'] ?? '' }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Orta: Logo + Sosial Media --}}
            <div class="rj-lb-footer-col rj-lb-footer-center">
                <a href="{{ url('/') }}" class="rj-lb-footer-logo">
                    <img src="{{ $logoImage ?: $defaultLogo }}" alt="{{ $logoText }}">
                </a>
                @if($tagline)
                    <p class="rj-lb-footer-tagline">{{ $tagline }}</p>
                @endif

                <div class="rj-lb-footer-social">
                    @foreach($socialLinks as $platform => $url)
                        @if($url !== '')
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="rj-lb-social-link" aria-label="{{ ucfirst($platform) }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $socialIcons[$platform] !!}</svg>
                            </a>
                        @endif
                    @endforeach
                </div>

                <div class="rj-lb-footer-reviews">
                    @foreach($reviewLinks as $platform => [$name, $url, $icon])
                        @if($url !== '')
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="rj-lb-review rj-lb-review-{{ $platform }}">
                                @if($platform !== 'yandex')
                                    <i style="--logo: url('{{ $icon }}')" aria-hidden="true"></i>
                                @elseif(is_file(public_path('images/brands/yandex-maps.svg')))
                                    {{-- Rəsmi loqo faylı varsa, o göstərilir --}}
                                    <img src="{{ $icon }}" alt="" width="20" height="20">
                                @else
                                    {{-- Ümumi xəritə ikonu (Yandex loqosu deyil) --}}
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3zM9 3v15M15 6v15"/></svg>
                                @endif
                                {{ $name }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Sağ: Contact --}}
            <div class="rj-lb-footer-col rj-lb-footer-contact">
                <h4 class="rj-lb-footer-col-title">{{ $contactTitle }}</h4>
                <div class="rj-lb-footer-contact-info">
                    <div class="rj-lb-contact-item rj-lb-contact-address">
                        @foreach($addressLines as $line)
                            <span>{{ $line }}</span>
                        @endforeach
                    </div>
                    <p class="rj-lb-contact-item"><a href="tel:{{ preg_replace('/\s+/', '', $contactPhone) }}">{{ $contactPhone }}</a></p>
                    <p class="rj-lb-contact-item"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>
                </div>
                <div class="rj-lb-footer-hours">
                    <span class="rj-lb-hours-label">{{ __('Open Hours') }}</span>
                    <span class="rj-lb-hours-value">{{ __('Tue – Sun · 18:00 – 23:00') }}</span>
                </div>
            </div>
        </div>

        <div class="rj-lb-footer-bottom">
            <div class="rj-lb-footer-copyright">{{ $footerText }}</div>
            <div class="rj-lb-footer-legal">
                @foreach($legalLinks as $link)
                    <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @endforeach
            </div>
        </div>
    </div>
</footer>

<style>
    #{{ $uid }}.rj-lb-footer { background: var(--rj-footer-bg, #2d2418); color: var(--rj-footer-text, #f5ede0); padding: 104px 0 40px; position: relative; overflow: hidden; font-family: var(--rj-font-body, 'Inter', sans-serif); }
    /* Kursoru izləyən şam işığı */
    #{{ $uid }}.rj-lb-footer::before { content: ''; position: absolute; inset: 0; pointer-events: none;
        background-image: radial-gradient(420px circle at var(--mx, 50%) var(--my, 30%), rgba(255,184,92,.13), transparent 70%),
            radial-gradient(circle at 20% 30%, rgba(201,169,97,.04), transparent 40%),
            radial-gradient(circle at 80% 70%, rgba(139,38,53,.05), transparent 40%); }
    /* Fransız markizi */
    #{{ $uid }}.rj-lb-footer::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 40px;
        background: repeating-linear-gradient(90deg, #f5ede0 0 40px, var(--rj-secondary, #8b2635) 40px 80px);
        -webkit-mask: linear-gradient(#000 0 0) top / 100% 20px no-repeat, radial-gradient(circle at 20px 0, #000 19.5px, transparent 20px) 0 20px / 40px 20px repeat-x;
        mask: linear-gradient(#000 0 0) top / 100% 20px no-repeat, radial-gradient(circle at 20px 0, #000 19.5px, transparent 20px) 0 20px / 40px 20px repeat-x; }

    #{{ $uid }} .rj-lb-footer-ornament { display: flex; align-items: center; justify-content: center; gap: 16px; margin-bottom: 56px; position: relative; z-index: 1; }
    #{{ $uid }} .rj-lb-ornament-line { height: 1px; width: 120px; background: linear-gradient(90deg, transparent, rgba(201,169,97,.4), transparent); }
    #{{ $uid }} .rj-lb-ornament-diamond { color: var(--rj-primary, #c9a961); font-size: 10px; opacity: .7; animation: lbSpin 8s linear infinite; }
    #{{ $uid }} .rj-lb-footer-inner { max-width: var(--rj-container, 1200px); margin: 0 auto; padding: 0 24px; position: relative; z-index: 1; }
    #{{ $uid }} .rj-lb-footer-grid { display: grid; grid-template-columns: 1fr 1.2fr 1fr; gap: 60px; align-items: start; }
    #{{ $uid }} .rj-lb-footer-col { display: flex; flex-direction: column; }
    #{{ $uid }} .rj-lb-footer-center { align-items: center; text-align: center; }
    #{{ $uid }} .rj-lb-footer-contact { text-align: right; }
    #{{ $uid }} .rj-lb-footer-col-title { font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 13px; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; color: var(--rj-primary, #c9a961); margin: 0 0 28px; opacity: .9; }
    #{{ $uid }} .rj-lb-footer-contact .rj-lb-footer-col-title { font-size: 28px; letter-spacing: -.01em; text-transform: none; color: var(--rj-footer-text, #f5ede0); opacity: 1; margin-bottom: 24px; }

    #{{ $uid }} .rj-lb-footer-menu { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 14px; }
    #{{ $uid }} .rj-lb-footer-menu a { display: flex; align-items: center; gap: 12px; color: rgba(245,237,224,.75); text-decoration: none; font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 16px; font-weight: 500; transition: color .25s, transform .25s; }
    #{{ $uid }} .rj-lb-footer-menu a::after { content: ''; flex: 1; max-width: 0; border-bottom: 2px dotted var(--rj-primary, #c9a961); transition: max-width .45s; }
    #{{ $uid }} .rj-lb-footer-menu a:is(:hover, :focus-visible) { color: var(--rj-primary, #c9a961); transform: translateX(4px); }
    #{{ $uid }} .rj-lb-footer-menu a:is(:hover, :focus-visible)::after { max-width: 120px; }
    #{{ $uid }} .rj-lb-menu-bullet { width: 5px; height: 5px; border-radius: 50%; background: rgba(201,169,97,.3); flex-shrink: 0; transition: .25s; }
    #{{ $uid }} .rj-lb-footer-menu a:hover .rj-lb-menu-bullet { background: var(--rj-primary, #c9a961); transform: scale(1.4); }

    #{{ $uid }} .rj-lb-footer-logo { display: inline-block; position: relative; padding: 34px; margin-bottom: 20px; transition: transform .3s; }
    #{{ $uid }} .rj-lb-footer-logo:hover { transform: scale(1.03); }
    #{{ $uid }} .rj-lb-footer-logo::before { content: ''; position: absolute; top: 50%; left: 50%; width: 180px; height: 180px; margin: -90px; border: 2px dotted rgba(201,169,97,.45); border-radius: 50%; animation: lbSpin 60s linear infinite; }
    #{{ $uid }} .rj-lb-footer-logo:hover::before { border-color: var(--rj-primary, #c9a961); animation-duration: 12s; }
    #{{ $uid }} .rj-lb-footer-logo img { position: relative; height: 110px; width: auto; max-width: 260px; object-fit: contain; filter: brightness(0) invert(1); }
    #{{ $uid }} .rj-lb-footer-tagline { font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: 16px; font-style: italic; color: rgba(245,237,224,.6); margin: 0 0 32px; letter-spacing: .02em; }

    #{{ $uid }} :is(.rj-lb-footer-social, .rj-lb-footer-reviews) { display: flex; justify-content: center; flex-wrap: wrap; gap: 8px; }
    #{{ $uid }} .rj-lb-footer-reviews { margin-top: 12px; }
    #{{ $uid }} :is(.rj-lb-social-link, .rj-lb-review) { display: inline-flex; align-items: center; justify-content: center; height: 44px; color: rgba(245,237,224,.75); background: rgba(245,237,224,.05); border: 1px solid rgba(245,237,224,.1); transition: .25s; }
    #{{ $uid }} .rj-lb-social-link { width: 44px; border-radius: 50%; }
    #{{ $uid }} .rj-lb-social-link svg { width: 20px; height: 20px; }
    #{{ $uid }} .rj-lb-social-link:hover { color: var(--rj-footer-bg, #2d2418); background: var(--rj-primary, #c9a961); border-color: var(--rj-primary, #c9a961); transform: translateY(-3px); }
    #{{ $uid }} .rj-lb-review { gap: 9px; padding: 0 16px; border-radius: 22px; font-size: 13px; font-weight: 600; text-decoration: none; }
    #{{ $uid }} .rj-lb-review i { width: 20px; height: 20px; background: currentColor; -webkit-mask: var(--logo) center / contain no-repeat; mask: var(--logo) center / contain no-repeat; }
    #{{ $uid }} .rj-lb-review:hover { transform: translateY(-3px); }
    #{{ $uid }} .rj-lb-review-tripadvisor:hover { background: #34e0a1; color: #000; }
    #{{ $uid }} .rj-lb-review-google:hover { background: #1a73e8; color: #fff; }
    #{{ $uid }} .rj-lb-review-yandex:hover { background: #fff; color: #000; }

    #{{ $uid }} .rj-lb-footer-contact-info { display: flex; flex-direction: column; gap: 14px; margin-bottom: 28px; }
    #{{ $uid }} .rj-lb-contact-item { margin: 0; font-size: 15px; line-height: 1.7; color: rgba(245,237,224,.8); }
    #{{ $uid }} .rj-lb-contact-address { display: flex; flex-direction: column; }
    #{{ $uid }} .rj-lb-contact-item a { color: rgba(245,237,224,.8); text-decoration: none; transition: color .2s; }
    #{{ $uid }} .rj-lb-contact-item a:hover { color: var(--rj-primary, #c9a961); }
    #{{ $uid }} .rj-lb-footer-hours { display: flex; flex-direction: column; gap: 6px; padding-top: 20px; border-top: 1px solid rgba(245,237,224,.1); }
    #{{ $uid }} .rj-lb-hours-label { font-size: 11px; font-weight: 600; letter-spacing: .15em; text-transform: uppercase; color: var(--rj-primary, #c9a961); opacity: .8; }
    #{{ $uid }} .rj-lb-hours-value { font-size: 14px; color: rgba(245,237,224,.7); }
    /* Neon lövhə */
    #{{ $uid }} .rj-lb-footer-hours[data-status]::after { content: attr(data-status); align-self: flex-end; margin-top: 8px; padding: 6px 16px; border: 1px solid currentColor; border-radius: 4px; font-style: italic; font-family: var(--rj-font-heading, 'Playfair Display', serif); color: #a8998a; }
    #{{ $uid }} .rj-lb-footer-hours[data-open="1"]::after { color: #ffd58a; text-shadow: 0 0 8px #ffae34; box-shadow: 0 0 14px rgba(255,174,52,.45); animation: lbNeon 5s infinite; }

    #{{ $uid }} .rj-lb-footer-bottom { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px; margin-top: 72px; padding-top: 28px; border-top: 1px solid rgba(245,237,224,.08); }
    #{{ $uid }} .rj-lb-footer-copyright { font-size: 13px; color: rgba(245,237,224,.5); letter-spacing: .02em; }
    #{{ $uid }} .rj-lb-footer-legal { display: flex; align-items: center; flex-wrap: wrap; gap: 24px; }
    #{{ $uid }} .rj-lb-footer-legal a { position: relative; font-size: 13px; color: rgba(245,237,224,.5); text-decoration: none; transition: color .2s; }
    #{{ $uid }} .rj-lb-footer-legal a::after { content: ''; position: absolute; bottom: -3px; left: 0; width: 0; height: 1px; background: var(--rj-primary, #c9a961); transition: width .25s; }
    #{{ $uid }} .rj-lb-footer-legal a:hover { color: var(--rj-footer-text, #f5ede0); }
    #{{ $uid }} .rj-lb-footer-legal a:hover::after { width: 100%; }

    @keyframes lbSpin { to { transform: rotate(360deg); } }
    @keyframes lbNeon { 0%, 92%, 96%, 100% { opacity: 1; } 94%, 98% { opacity: .45; } }

    @media (max-width: 968px) {
        #{{ $uid }} .rj-lb-footer-grid { grid-template-columns: 1fr; gap: 48px; }
        #{{ $uid }} .rj-lb-footer-contact { text-align: left; }
        #{{ $uid }} .rj-lb-footer-hours[data-status]::after { align-self: flex-start; }
        #{{ $uid }} .rj-lb-footer-bottom { flex-direction: column; align-items: flex-start; gap: 16px; }
        #{{ $uid }} .rj-lb-ornament-line { width: 80px; }
    }
    @media (max-width: 640px) {
        #{{ $uid }}.rj-lb-footer { padding: 84px 0 32px; }
        #{{ $uid }} .rj-lb-footer-inner { padding: 0 20px; }
        #{{ $uid }} .rj-lb-footer-logo img { height: 80px; }
        #{{ $uid }} .rj-lb-footer-contact .rj-lb-footer-col-title { font-size: 24px; }
        #{{ $uid }} .rj-lb-footer-bottom { margin-top: 48px; }
        #{{ $uid }} .rj-lb-footer-legal { gap: 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} *, #{{ $uid }} *::before, #{{ $uid }} *::after { animation: none !important; transition: none !important; }
    }
</style>

<script>
(() => {
    const footer = document.getElementById(@json($uid));
    if (!footer) return;
    footer.addEventListener('pointermove', e => {
        const r = footer.getBoundingClientRect();
        footer.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        footer.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
    // İş saatları: Çərşənbə axşamı – Bazar, 18:00–23:00
    const TIME_ZONE = 'Europe/Paris'; // Bakı üçün: 'Asia/Baku'
    const hours = footer.querySelector('.rj-lb-footer-hours');
    const update = () => {
        const p = Object.fromEntries(new Intl.DateTimeFormat('en-GB', { timeZone: TIME_ZONE, weekday: 'short', hour: '2-digit', hourCycle: 'h23' })
            .formatToParts(new Date()).map(x => [x.type, x.value]));
        const open = p.weekday !== 'Mon' && +p.hour >= 18 && +p.hour < 23;
        hours.dataset.open = open ? '1' : '0';
        hours.dataset.status = open ? @json(__('Open now')) : @json(__('Closed now'));
    };
    update();
    setInterval(update, 60000);
})();
</script>