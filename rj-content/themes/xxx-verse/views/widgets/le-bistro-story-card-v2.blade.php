@php
    $uid = 'lbstory_' . substr(md5(uniqid('', true)), 0, 8);

    $plain = function ($v) {
        $v = preg_replace('/<\/(p|h[1-6]|div|li)>|<br\s*\/?>/i', ' ', (string) $v);
        $v = html_entity_decode(strip_tags($v), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $v));
    };

    $rich = function ($v) {
        $v = trim((string) $v);

        if ($v === '') {
            return '';
        }

        if (!preg_match('/<(p|h[1-6]|strong|em|u|s|a|ul|ol|li|br|span|div|b|i)(\s|>|\/)/i', $v)) {
            return nl2br(e($v));
        }

        $v = strip_tags($v, '<strong><b><em><i><u><s><a><br><span><p><ul><ol><li>');
        $v = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $v);
        $v = preg_replace('/(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*\2/i', '$1="#"', $v);

        return trim($v);
    };

    $inline = function ($v) use ($rich) {
        $v = preg_replace('/<\/p>\s*<p[^>]*>/i', '<br>', (string) $v);
        $v = preg_replace('/<\/?(p|div|h[1-6]|ul|ol|li)[^>]*>/i', '', $v);

        return $rich($v);
    };

    $sketch = trim((string) ($settings['background_sketch'] ?? ''));
    $logo = trim((string) ($settings['logo_image'] ?? ''));
    $logoSize = max(10, min(60, (float) ($settings['logo_size'] ?? 28)));
    $logoY = max(20, min(70, (float) ($settings['logo_y'] ?? 44)));

    $ratio = max(1.0, min(3.0, (float) ($settings['scene_ratio'] ?? 1.75)));
    $start = max(88, min(94, (float) ($settings['card_start'] ?? 90))) / 100;
    $cardW = max(70, min(100, (float) ($settings['card_width'] ?? 92)));
    $cardFull = filter_var($settings['card_full_width'] ?? true, FILTER_VALIDATE_BOOLEAN);

    $bgTop = $settings['bg_color_top'] ?? '#faf6f0';
    $bgBottom = $settings['bg_color_bottom'] ?? '#7c2a22';
    $textColor = $settings['text_color'] ?? '#faf6f0';
    $sketchClr = $settings['sketch_color'] ?? '#c6a466';

    $leftH = $inline($settings['left_heading'] ?? '');
    $rightT = $rich($settings['right_text'] ?? '');
    $linkT = $plain($settings['link_text'] ?? '');
    $linkU = trim((string) ($settings['link_url'] ?? '#'));
    if (!preg_match('/^(https?:\/\/|mailto:|tel:|\/|#)/i', $linkU)) {
        $linkU = '#';
    }

    $svg = $sketch === '' ? '<path d="M290 500 V225 C290 120 400 70 500 12 C600 70 710 120 710 225 V500"/><path d="M314 500 V230 C314 138 410 92 500 40 C590 92 686 138 686 230 V500"/><path d="M290 260 H314 M686 260 H710"/><path d="M290 305 H314 M686 305 H710"/><path d="M290 350 H314 M686 350 H710"/><path d="M290 395 H314 M686 395 H710"/><path d="M290 440 H314 M686 440 H710"/><path d="M70 430 V120 Q125 100 180 120 V430 M180 170 L222 188 V430"/><path d="M70 145 Q125 133 180 145"/><path d="M70 170 Q125 158 180 170"/><path d="M70 195 Q125 183 180 195"/><path d="M70 220 Q125 208 180 220"/><path d="M70 245 Q125 233 180 245"/><path d="M70 270 Q125 258 180 270"/><path d="M70 295 Q125 283 180 295"/><path d="M70 320 Q125 308 180 320"/><path d="M70 345 Q125 333 180 345"/><path d="M70 370 Q125 358 180 370"/><path d="M70 395 Q125 383 180 395"/><path d="M70 420 Q125 408 180 420"/><path d="M66 120 V102 H84 V112 H102 V98 H122 V108 H142 V100 H162 V114 H184 V122"/><path d="M740 430 V270 H870 V430 M752 270 V250 H858 V270"/><path d="M752 250 C740 185 790 170 805 130 C820 170 870 185 858 250 M805 130 V108"/><path d="M775 430 V345 Q775 315 805 298 Q835 315 835 345 V430"/><path d="M900 430 V150 H930 V430 M890 150 H940 M896 150 V128 H934 V150 M900 128 Q900 105 915 92 Q930 105 930 128 M915 92 V72"/><path d="M900 200 H930"/><path d="M900 250 H930"/><path d="M900 300 H930"/><path d="M900 350 H930"/><path style="fill:var(--sc-bg)" d="M18 500 V430 V414 H28.2 L28.9 404 L39.1 414 V430 H52.0 V414 H62.2 L62.9 404 L73.1 414 V430 H86.0 V414 H96.2 L96.9 404 L107.1 414 V430 H120.0 V414 H130.2 L130.9 404 L141.1 414 V430 H154.0 V414 H164.2 L164.9 404 L175.1 414 V430 H188.0 V414 H198.2 L198.9 404 L209.1 414 V430 H222.0 V414 H232.2 L232.9 404 L243.1 414 V430 H256.0 V414 H266.2 L266.9 404 L277.1 414 V430 H290.0 V500"/><path d="M18 465 H290"/><path d="M52.0 430 v35"/><path d="M86.0 465 v35"/><path d="M120.0 430 v35"/><path d="M154.0 465 v35"/><path d="M188.0 430 v35"/><path d="M222.0 465 v35"/><path d="M256.0 430 v35"/><path style="fill:var(--sc-bg)" d="M710 500 V430 V414 H720.2 L720.9 404 L731.1 414 V430 H744.0 V414 H754.2 L754.9 404 L765.1 414 V430 H778.0 V414 H788.2 L788.9 404 L799.1 414 V430 H812.0 V414 H822.2 L822.9 404 L833.1 414 V430 H846.0 V414 H856.2 L856.9 404 L867.1 414 V430 H880.0 V414 H890.2 L890.9 404 L901.1 414 V430 H914.0 V414 H924.2 L924.9 404 L935.1 414 V430 H948.0 V414 H958.2 L958.9 404 L969.1 414 V430 H982.0 V500"/><path d="M710 465 H982"/><path d="M744.0 430 v35"/><path d="M778.0 465 v35"/><path d="M812.0 430 v35"/><path d="M846.0 465 v35"/><path d="M880.0 430 v35"/><path d="M914.0 465 v35"/><path d="M948.0 430 v35"/><path d="M18 500 H982"/>' : '';
@endphp

<section class="rj-lb-storycard{{ $cardFull ? ' is-full' : '' }}" id="{{ $uid }}" style="background-color: {{ $bgTop }}; --sc-bg: {{ $bgTop }}; --ratio: {{ $ratio }}; --start: {{ $start }}; --cardw: {{ $cardW }}%;">
    <script>document.currentScript.parentNode.classList.add('anim');</script>

    <div class="rj-lb-sc-stage">
        <div class="rj-lb-sc-scene">
            <div class="rj-lb-sc-sketch" aria-hidden="true">
                @if($sketch !== '')
                    <img src="{{ $sketch }}" alt="" loading="lazy" decoding="async">
                @else
                    <svg viewBox="0 0 1000 570" preserveAspectRatio="xMidYMid meet" focusable="false">
                        <g fill="none" stroke="{{ $sketchClr }}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">{!! $svg !!}</g>
                    </svg>
                @endif
            </div>

            @if($logo !== '')
                <div class="rj-lb-sc-logo" style="width: {{ $logoSize }}%; top: {{ $logoY }}%;">
                    <img src="{{ $logo }}" alt="Logo" decoding="async">
                </div>
            @endif
        </div>

        <div class="rj-lb-sc-card" style="background-color: {{ $bgBottom }}; color: {{ $textColor }};">
            <div class="rj-lb-sc-body">
                @if($leftH !== '')
                    <div class="rj-lb-sc-left">
                        <h3>{!! $leftH !!}</h3>
                    </div>
                @endif

                @if($rightT !== '' || $linkT !== '')
                    <div class="rj-lb-sc-right">
                        @if($rightT !== '')
                            <div class="rj-lb-sc-text">{!! $rightT !!}</div>
                        @endif
                        @if($linkT !== '')
                            <a href="{{ $linkU }}" class="rj-lb-sc-link">
                                <span>{{ $linkT }}</span>
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
    (function () {
        var r = document.getElementById(@js($uid));
        if (!r) return;

        function go() { r.classList.add('is-in'); }

        if (!('IntersectionObserver' in window)) {
            go();
            return;
        }

        var io = new IntersectionObserver(function (e) {
            if (e[0].isIntersecting) {
                go();
                io.disconnect();
            }
        }, { threshold: 0.2 });

        io.observe(r);
        setTimeout(go, 4000);
    })();
    </script>

    <style>
        #{{ $uid }}.rj-lb-storycard {
            width: 100%;
            overflow: hidden;
            padding: clamp(24px, 5vw, 64px) clamp(12px, 3vw, 40px);
        }

        #{{ $uid }} .rj-lb-sc-stage {
            position: relative;
            max-width: 1100px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-sc-scene {
            position: relative;
            z-index: 2;
            width: 100%;
            aspect-ratio: var(--ratio);
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-sc-sketch {
            position: absolute;
            inset: 0;
        }

        #{{ $uid }} .rj-lb-sc-sketch img,
        #{{ $uid }} .rj-lb-sc-sketch svg {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center top;
        }

        #{{ $uid }} .rj-lb-sc-logo {
            position: absolute;
            left: 50%;
            max-width: 420px;
            transform: translate(-50%, -50%);
        }

        #{{ $uid }} .rj-lb-sc-logo img {
            display: block;
            width: 100%;
            height: auto;
        }

        #{{ $uid }} .rj-lb-sc-card {
            position: relative;
            z-index: 1;
            width: var(--cardw);
            margin: calc(-100% * (1 - var(--start)) / var(--ratio)) auto 0;
            padding: calc(100% * (1 - var(--start)) / var(--ratio) + clamp(18px, 3vw, 44px)) clamp(20px, 5vw, 70px) clamp(28px, 4vw, 52px);
            border-radius: 4px;
        }

        #{{ $uid }}.rj-lb-storycard.is-full {
            padding-bottom: 0;
        }

        #{{ $uid }}.is-full .rj-lb-sc-card {
            width: 100%;
            border-radius: 0;
        }

        #{{ $uid }}.is-full .rj-lb-sc-card::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: -100vw;
            right: -100vw;
            background: inherit;
            z-index: -1;
        }

        #{{ $uid }} .rj-lb-sc-body {
            max-width: 900px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: clamp(20px, 5vw, 72px);
            align-items: start;
        }

        #{{ $uid }} .rj-lb-sc-left h3 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-style: italic;
            font-weight: 700;
            font-size: clamp(16px, 1.8vw, 24px);
            line-height: 1.4;
            margin: 0;
            color: inherit;
        }

        #{{ $uid }} .rj-lb-sc-right {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        #{{ $uid }} .rj-lb-sc-text {
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: clamp(13px, 1vw, 15px);
            line-height: 1.7;
            opacity: 0.92;
        }

        #{{ $uid }} .rj-lb-sc-text p {
            margin: 0 0 8px;
        }

        #{{ $uid }} .rj-lb-sc-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: 13px;
            font-weight: 600;
            font-style: italic;
            letter-spacing: 0.04em;
            color: inherit;
            text-decoration: none;
            width: fit-content;
            margin-left: auto;
            transition: gap 0.25s ease, opacity 0.2s ease;
        }

        #{{ $uid }} .rj-lb-sc-link:hover {
            gap: 14px;
            opacity: 0.85;
            color: inherit;
        }

        #{{ $uid }}.anim .rj-lb-sc-sketch {
            clip-path: inset(0 0 100% 0);
        }

        #{{ $uid }}.anim.is-in .rj-lb-sc-sketch {
            clip-path: inset(0);
            transition: clip-path 1.6s cubic-bezier(.45, 0, .2, 1);
        }

        #{{ $uid }}.anim .rj-lb-sc-card {
            opacity: 0;
            transform: translateY(18px);
        }

        #{{ $uid }}.anim.is-in .rj-lb-sc-card {
            opacity: 1;
            transform: none;
            transition: opacity .6s ease .5s, transform .6s cubic-bezier(.2, .7, .2, 1) .5s;
        }

        #{{ $uid }}.anim .rj-lb-sc-logo img {
            opacity: 0;
        }

        #{{ $uid }}.anim.is-in .rj-lb-sc-logo img {
            opacity: 1;
            transition: opacity .8s ease .9s;
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-sc-body {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            #{{ $uid }} .rj-lb-sc-link {
                margin-left: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }}.anim .rj-lb-sc-sketch,
            #{{ $uid }}.anim .rj-lb-sc-card,
            #{{ $uid }}.anim .rj-lb-sc-logo img {
                clip-path: none !important;
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }

            #{{ $uid }} .rj-lb-sc-link {
                transition: none;
            }
        }
    </style>
</section>