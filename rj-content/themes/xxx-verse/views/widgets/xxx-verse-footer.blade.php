@php
    $uid = 'xvft_' . substr(md5(uniqid('', true)), 0, 6);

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
            ['label' => 'HOME', 'url' => '/'],
            ['label' => 'PARTNERS', 'url' => '/partners'],
            ['label' => 'CAREERS', 'url' => '/careers'],
            ['label' => 'CONTACT', 'url' => '/contact'],
        ];
    }

    $marqueeText   = trim((string)($settings['marquee_text'] ?? '')) ?: 'THE #1 RAP PLATFORM * XPERT VERSE *';
    $heading       = trim((string)($settings['heading'] ?? '')) ?: "JOIN THE\nMOVEMENT";
    $subtitle      = trim((string)($settings['subtitle'] ?? '')) ?: 'Do you want to collaborate with the platform for the new generation of music lovers?';
    $ctaText       = trim((string)($settings['cta_text'] ?? '')) ?: 'GET IN TOUCH';
    $ctaUrl        = trim((string)($settings['cta_url'] ?? '')) ?: '/contact';
    $copyrightText = trim((string)($settings['copyright_text'] ?? '')) ?: '© ' . date('Y') . ' XXX Verse all rights reserved';
    $craftedText   = trim((string)($settings['crafted_text'] ?? '')) ?: 'Crafted by XXX Verse';

    $socials = [
        'instagram' => [
            'url' => trim((string)($settings['instagram'] ?? '')) ?: '#',
            'svg' => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
        ],
        'tiktok' => [
            'url' => trim((string)($settings['tiktok'] ?? '')) ?: '#',
            'svg' => '<path d="M9 12a4 4 0 104 4V4a5 5 0 005 5"/>',
        ],
        'spotify' => [
            'url' => trim((string)($settings['spotify'] ?? '')) ?: '#',
            'svg' => '<circle cx="12" cy="12" r="10"/><path d="M8 15.5c2.5-1 5.5-1 8-2.5M7 12c3-1.5 7-1 10-3M9 8.5c2.5-.5 5.5 0 7.5 1.5" stroke-width="2"/>',
        ],
        'youtube' => [
            'url' => trim((string)($settings['youtube'] ?? '')) ?: '#',
            'svg' => '<path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>',
        ],
    ];
@endphp

<footer class="rj-xv-footer" id="{{ $uid }}">
    <div class="rj-xv-footer-stripes" aria-hidden="true"></div>

    <div class="rj-xv-footer-cta">
        <h2 class="rj-xv-cta-heading">{!! nl2br(e($heading)) !!}</h2>
        @if($subtitle !== '')
            <p class="rj-xv-cta-sub">{{ $subtitle }}</p>
        @endif
        @if($ctaText !== '')
            <a href="{{ $ctaUrl }}" class="rj-xv-cta-link">
                <span>{{ $ctaText }}</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
            </a>
        @endif
    </div>

    <div class="rj-xv-marquee" aria-hidden="true">
        <div class="rj-xv-marquee-track">
            <span>{{ $marqueeText }}</span>
            <span>{{ $marqueeText }}</span>
            <span>{{ $marqueeText }}</span>
            <span>{{ $marqueeText }}</span>
        </div>
    </div>

    <div class="rj-xv-footer-inner">
        <div class="rj-xv-footer-mid">
            <nav class="rj-xv-footer-nav">
                @foreach($menuItems as $item)
                    <a href="{{ $item['url'] ?? '#' }}" target="{{ $item['target'] ?? '_self' }}" class="rj-xv-footer-link">
                        <span>{{ $item['label'] ?? '' }}</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                    </a>
                @endforeach
            </nav>

            <div class="rj-xv-footer-socials">
                @foreach($socials as $name => $s)
                    @if($s['url'] !== '')
                        <a href="{{ $s['url'] }}" target="_blank" rel="noopener noreferrer" class="rj-xv-social-link" aria-label="{{ ucfirst($name) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $s['svg'] !!}</svg>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="rj-xv-footer-bottom">
            <div class="rj-xv-copyright">{{ $copyrightText }}</div>
            <div class="rj-xv-crafted">
                <span>{{ $craftedText }}</span>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4L12 2z"/></svg>
            </div>
        </div>
    </div>
</footer>

<style>
    #{{ $uid }}.rj-xv-footer {
        position: relative;
        background: #111111;
        color: #ffffff;
        padding: 96px 0 32px;
        overflow: hidden;
        font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif;
    }

    #{{ $uid }} .rj-xv-footer-stripes {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: repeating-linear-gradient(
            90deg,
            rgba(255, 255, 255, 0) 0px,
            rgba(255, 255, 255, 0) 60px,
            rgba(255, 255, 255, 0.025) 60px,
            rgba(255, 255, 255, 0.025) 140px
        );
        z-index: 0;
    }

    #{{ $uid }} .rj-xv-footer-cta {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 0 24px;
        margin-bottom: 72px;
    }

    #{{ $uid }} .rj-xv-cta-heading {
        margin: 0 0 24px;
        font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif;
        font-size: clamp(2.8rem, 6.5vw, 5.6rem);
        font-weight: 900;
        line-height: 0.98;
        letter-spacing: -0.02em;
        text-transform: uppercase;
        color: #ffffff;
    }

    #{{ $uid }} .rj-xv-cta-sub {
        margin: 0 0 32px;
        max-width: 520px;
        font-size: 15px;
        line-height: 1.55;
        color: rgba(255, 255, 255, 0.65);
    }

    #{{ $uid }} .rj-xv-cta-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #ffffff;
        text-decoration: none;
        padding: 6px 0;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }
    #{{ $uid }} .rj-xv-cta-link svg {
        width: 16px;
        height: 16px;
        transition: transform 0.25s ease;
    }
    #{{ $uid }} .rj-xv-cta-link:hover svg {
        transform: translate(3px, -3px);
    }

    #{{ $uid }} .rj-xv-marquee {
        position: relative;
        z-index: 1;
        width: 100%;
        overflow: hidden;
        padding: 12px 0;
        margin-bottom: 64px;
        user-select: none;
    }

    #{{ $uid }} .rj-xv-marquee-track {
        display: flex;
        width: max-content;
        animation: xvMarqueeLTR 28s linear infinite;
    }

    #{{ $uid }} .rj-xv-marquee-track span {
        flex-shrink: 0;
        padding-right: 36px;
        font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif;
        font-size: clamp(2.2rem, 5.2vw, 4.4rem);
        font-weight: 900;
        line-height: 1;
        letter-spacing: -0.02em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.22);
        white-space: nowrap;
    }

    @keyframes xvMarqueeLTR {
        0% { transform: translateX(-50%); }
        100% { transform: translateX(0); }
    }

    #{{ $uid }} .rj-xv-footer-inner {
        position: relative;
        z-index: 1;
        max-width: var(--rj-container, 1280px);
        margin: 0 auto;
        padding: 0 32px;
    }

    #{{ $uid }} .rj-xv-footer-mid {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        margin-bottom: 72px;
    }

    #{{ $uid }} .rj-xv-footer-nav {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 28px;
    }

    #{{ $uid }} .rj-xv-footer-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'Inter', 'Space Grotesk', 'Helvetica Neue', Arial, sans-serif;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #ffffff;
        text-decoration: none;
        transition: opacity 0.2s ease;
    }
    #{{ $uid }} .rj-xv-footer-link svg {
        width: 12px;
        height: 12px;
        opacity: 0.55;
        transition: transform 0.2s ease, opacity 0.2s ease;
    }
    #{{ $uid }} .rj-xv-footer-link:hover svg {
        opacity: 1;
        transform: translate(2px, -2px);
    }

    #{{ $uid }} .rj-xv-footer-socials {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    #{{ $uid }} .rj-xv-social-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        color: #ffffff;
        text-decoration: none;
        opacity: 0.85;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }
    #{{ $uid }} .rj-xv-social-link svg {
        width: 20px;
        height: 20px;
        display: block;
    }
    #{{ $uid }} .rj-xv-social-link:hover {
        opacity: 1;
        transform: translateY(-2px);
    }

    #{{ $uid }} .rj-xv-footer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding-top: 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        font-size: 13px;
        color: rgba(255, 255, 255, 0.55);
    }

    #{{ $uid }} .rj-xv-crafted {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.55);
    }
    #{{ $uid }} .rj-xv-crafted svg {
        width: 14px;
        height: 14px;
        color: #ffffff;
    }

    @media (max-width: 768px) {
        #{{ $uid }}.rj-xv-footer { padding: 72px 0 24px; }
        #{{ $uid }} .rj-xv-footer-cta { margin-bottom: 48px; }
        #{{ $uid }} .rj-xv-marquee { margin-bottom: 48px; }
        #{{ $uid }} .rj-xv-footer-inner { padding: 0 20px; }
        #{{ $uid }} .rj-xv-footer-mid { flex-direction: column; align-items: flex-start; gap: 28px; margin-bottom: 48px; }
        #{{ $uid }} .rj-xv-footer-nav { gap: 18px; }
        #{{ $uid }} .rj-xv-footer-bottom { flex-direction: column; align-items: flex-start; gap: 10px; }
    }

    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} .rj-xv-marquee-track { animation: none; }
    }
</style>