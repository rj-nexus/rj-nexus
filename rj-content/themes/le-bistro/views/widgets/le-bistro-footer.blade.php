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

    if (empty($menuItems) && !empty($allMenus)) {
        $firstMenu = reset($allMenus);
        $menuItems = $firstMenu['items'] ?? [];
    }

    $logoImage = trim((string) ($settings['logo_image'] ?? ''));
    $defaultLogo = 'https://raw.githubusercontent.com/rj-nexus/le-bistro/refs/heads/main/assets/logo.png';
    $logoText = trim((string) ($settings['logo_text'] ?? 'Le Bistro'));

    $contactTitle = $settings['contact_title'] ?? __('Contact');
    $contactAddress = $settings['contact_address'] ?? '';
    $contactPhone = $settings['contact_phone'] ?? '';
    $contactEmail = $settings['contact_email'] ?? '';

    $socialLinks = [
        'instagram' => trim((string) ($settings['instagram'] ?? '')),
        'youtube'   => trim((string) ($settings['youtube'] ?? '')),
        'facebook'  => trim((string) ($settings['facebook'] ?? '')),
        'twitter'   => trim((string) ($settings['twitter'] ?? '')),
        'email'     => trim((string) ($settings['email_link'] ?? '')),
    ];

    $reviewLinks = [
        'tripadvisor' => trim((string) ($settings['tripadvisor'] ?? '')),
        'google'      => trim((string) ($settings['google_reviews'] ?? '')),
        'yandex'      => trim((string) ($settings['yandex_reviews'] ?? '')),
    ];

    $footerText = trim((string) ($settings['footer_text'] ?? ''));
    if ($footerText === '') {
        $footerText = '© ' . date('Y') . ' ' . $logoText . '. ' . __('All rights reserved.');
    }

    $legalLinks = [
        ['label' => __('Cookies'), 'url' => url('/cookies')],
        ['label' => __('Privacy'), 'url' => url('/privacy')],
        ['label' => __('Terms of service'), 'url' => url('/terms')],
        ['label' => __('Sitemap'), 'url' => url('/sitemap.xml')],
    ];

    $socialIcons = [
        'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
        'youtube'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>',
        'facebook'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>',
        'twitter'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>',
        'email'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'tripadvisor' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/><line x1="21.17" y1="8" x2="12" y2="8"/><line x1="3.95" y1="6.06" x2="8.54" y2="14"/><line x1="10.88" y1="21.94" x2="15.46" y2="14"/></svg>',
        'google'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 11-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></svg>',
        'yandex'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h2"/><path d="M12 2v20"/><path d="M17 2c-3 0-5 2-5 5s2 5 5 5"/></svg>',
    ];
@endphp

<footer class="rj-lb-footer" id="{{ $uid }}">
    <div class="rj-lb-footer-inner">

        <div class="rj-lb-footer-grid">

            {{-- Sol: Menyu --}}
            <div class="rj-lb-footer-col">
                <ul class="rj-lb-footer-menu">
                    @foreach($menuItems as $item)
                        <li>
                            <a href="{{ $item['url'] ?? '#' }}" target="{{ $item['target'] ?? '_self' }}">
                                {{ $item['label'] ?? '' }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Orta: Logo + Sosial Media --}}
            <div class="rj-lb-footer-col rj-lb-footer-center">
                <a href="{{ url('/') }}" class="rj-lb-footer-logo">
                    @if($logoImage !== '')
                        <img src="{{ $logoImage }}" alt="{{ $logoText }}">
                    @else
                        <img src="{{ $defaultLogo }}" alt="{{ $logoText }}">
                    @endif
                </a>

                <div class="rj-lb-footer-social">
                    @foreach($socialLinks as $platform => $url)
                        @if($url !== '')
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="rj-lb-social-link" aria-label="{{ ucfirst($platform) }}">
                                {!! $socialIcons[$platform] ?? '' !!}
                            </a>
                        @endif
                    @endforeach

                    @foreach($reviewLinks as $platform => $url)
                        @if($url !== '')
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="rj-lb-social-link rj-lb-review-link" aria-label="{{ ucfirst($platform) }}">
                                {!! $socialIcons[$platform] ?? '' !!}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Sağ: Contact --}}
            <div class="rj-lb-footer-col rj-lb-footer-contact">
                <h3 class="rj-lb-footer-title">{{ $contactTitle }}</h3>
                <div class="rj-lb-footer-contact-info">
                    @if($contactAddress)
                        <p class="rj-lb-contact-item">{{ $contactAddress }}</p>
                    @endif
                    @if($contactPhone)
                        <p class="rj-lb-contact-item">
                            <a href="tel:{{ $contactPhone }}">{{ $contactPhone }}</a>
                        </p>
                    @endif
                    @if($contactEmail)
                        <p class="rj-lb-contact-item">
                            <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                        </p>
                    @endif
                </div>
            </div>

        </div>

        {{-- Alt Hissə: Copyright + Legal --}}
        <div class="rj-lb-footer-bottom">
            <div class="rj-lb-footer-copyright">
                {{ $footerText }}
            </div>
            <div class="rj-lb-footer-legal">
                @foreach($legalLinks as $link)
                    <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @endforeach
            </div>
        </div>

    </div>
</footer>

<style>
    #{{ $uid }}.rj-lb-footer {
        background: var(--rj-footer-bg, #2d2418);
        color: var(--rj-footer-text, #f5ede0);
        padding: 80px 0 40px;
        position: relative;
        overflow: hidden;
    }

    #{{ $uid }} .rj-lb-footer-inner {
        max-width: var(--rj-container, 1200px);
        margin: 0 auto;
        padding: 0 24px;
    }

    #{{ $uid }} .rj-lb-footer-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 60px;
        align-items: start;
    }

    #{{ $uid }} .rj-lb-footer-col {
        display: flex;
        flex-direction: column;
    }

    #{{ $uid }} .rj-lb-footer-center {
        align-items: center;
        text-align: center;
    }

    #{{ $uid }} .rj-lb-footer-contact {
        text-align: right;
    }

    #{{ $uid }} .rj-lb-footer-menu {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    #{{ $uid }} .rj-lb-footer-menu a {
        color: var(--rj-footer-text, #f5ede0);
        text-decoration: none;
        font-size: 16px;
        font-weight: 500;
        transition: color 0.2s ease;
    }

    #{{ $uid }} .rj-lb-footer-menu a:hover {
        color: var(--rj-primary, #c9a961);
    }

    #{{ $uid }} .rj-lb-footer-logo {
        display: inline-block;
        margin-bottom: 32px;
    }

    #{{ $uid }} .rj-lb-footer-logo img {
        height: 80px;
        width: auto;
        max-width: 200px;
        object-fit: contain;
    }

    #{{ $uid }} .rj-lb-footer-social {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    #{{ $uid }} .rj-lb-social-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        color: var(--rj-footer-text, #f5ede0);
        transition: color 0.2s ease, transform 0.2s ease;
    }

    #{{ $uid }} .rj-lb-social-link svg {
        width: 24px;
        height: 24px;
    }

    #{{ $uid }} .rj-lb-social-link:hover {
        color: var(--rj-primary, #c9a961);
        transform: translateY(-2px);
    }

    #{{ $uid }} .rj-lb-review-link {
        opacity: 0.7;
    }

    #{{ $uid }} .rj-lb-review-link:hover {
        opacity: 1;
    }

    #{{ $uid }} .rj-lb-footer-title {
        font-family: var(--rj-font-heading, 'Playfair Display', serif);
        font-size: 28px;
        font-weight: 600;
        color: var(--rj-footer-text, #f5ede0);
        margin: 0 0 24px;
    }

    #{{ $uid }} .rj-lb-footer-contact-info {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    #{{ $uid }} .rj-lb-contact-item {
        margin: 0;
        font-size: 15px;
        line-height: 1.6;
        color: var(--rj-footer-text, #f5ede0);
    }

    #{{ $uid }} .rj-lb-contact-item a {
        color: var(--rj-footer-text, #f5ede0);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    #{{ $uid }} .rj-lb-contact-item a:hover {
        color: var(--rj-primary, #c9a961);
    }

    #{{ $uid }} .rj-lb-footer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-top: 80px;
        padding-top: 32px;
        border-top: 1px solid rgba(245, 237, 224, 0.1);
        flex-wrap: wrap;
    }

    #{{ $uid }} .rj-lb-footer-copyright {
        font-size: 14px;
        color: var(--rj-muted, #8b7355);
    }

    #{{ $uid }} .rj-lb-footer-legal {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    #{{ $uid }} .rj-lb-footer-legal a {
        font-size: 14px;
        color: var(--rj-muted, #8b7355);
        text-decoration: underline;
        text-underline-offset: 3px;
        transition: color 0.2s ease;
    }

    #{{ $uid }} .rj-lb-footer-legal a:hover {
        color: var(--rj-footer-text, #f5ede0);
    }

    @media (max-width: 968px) {
        #{{ $uid }} .rj-lb-footer-grid {
            grid-template-columns: 1fr;
            gap: 48px;
        }

        #{{ $uid }} .rj-lb-footer-contact {
            text-align: left;
        }

        #{{ $uid }} .rj-lb-footer-bottom {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }
    }

    @media (max-width: 640px) {
        #{{ $uid }}.rj-lb-footer {
            padding: 60px 0 32px;
        }

        #{{ $uid }} .rj-lb-footer-inner {
            padding: 0 20px;
        }

        #{{ $uid }} .rj-lb-footer-logo img {
            height: 60px;
        }

        #{{ $uid }} .rj-lb-footer-title {
            font-size: 24px;
        }

        #{{ $uid }} .rj-lb-footer-bottom {
            margin-top: 48px;
        }
    }
</style>