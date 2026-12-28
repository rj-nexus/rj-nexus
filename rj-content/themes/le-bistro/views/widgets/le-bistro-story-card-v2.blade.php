@php
    $uid = 'lbstory2_' . substr(md5(uniqid('', true)), 0, 8);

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
    $logoSize = max(10, min(70, (float) ($settings['logo_size'] ?? 34)));
    $logoY = max(20, min(70, (float) ($settings['logo_y'] ?? 38)));

    $ratio = max(1.0, min(3.0, (float) ($settings['scene_ratio'] ?? 1.55)));
    $start = max(30, min(90, (float) ($settings['card_start'] ?? 62))) / 100;
    $cardW = max(70, min(100, (float) ($settings['card_width'] ?? 92)));
    $cardFull = filter_var($settings['card_full_width'] ?? true, FILTER_VALIDATE_BOOLEAN);

    $bgTop = $settings['bg_color_top'] ?? '#faf6f0';
    $bgBottom = $settings['bg_color_bottom'] ?? '#b05c3a';
    $textColor = $settings['text_color'] ?? '#faf6f0';
    $sketchClr = $settings['sketch_color'] ?? '#e8d5c4';

    $leftH = $inline($settings['left_heading'] ?? '');
    $rightT = $rich($settings['right_text'] ?? '');
    $linkT = $plain($settings['link_text'] ?? '');
    $linkU = trim((string) ($settings['link_url'] ?? '#'));
    if (!preg_match('/^(https?:\/\/|mailto:|tel:|\/|#)/i', $linkU)) {
        $linkU = '#';
    }

    $svg = '';
    if ($sketch === '') {
        $rnd = fn ($i) => fmod(abs(sin($i * 12.9898 + 3.1) * 43758.5453), 1) - 0.5;
        $n = fn ($v) => number_format($v, 1, '.', '');
        $p = [];

        $block = function ($x, $y, $w, $h, $i) use ($rnd, $n, &$p) {
            $p[] = '<rect x="' . $n($x + $rnd($i + 1) * 3) . '" y="' . $n($y + $rnd($i + 2) * 3)
                . '" width="' . $n($w + $rnd($i + 3) * 4) . '" height="' . $n($h + $rnd($i + 4) * 4)
                . '" rx="9" transform="rotate(' . $n($rnd($i) * 2.4) . ' ' . $n($x + $w / 2) . ' ' . $n($y + $h / 2) . ')"/>';
        };

        $pillar = function ($x0, $x1, $y0, $seed) use ($rnd, $block) {
            $y = $y0;
            $i = $seed;
            while ($y < 540) {
                $h = 58 + 28 * ($rnd($i) + 0.5);
                $w = $x1 - $x0;
                if ($rnd($i + 7) > -0.1) {
                    $cut = $x0 + $w * (0.36 + 0.3 * ($rnd($i + 9) + 0.5));
                    $block($x0, $y, $cut - $x0 - 3, $h - 6, $i * 3);
                    $block($cut + 3, $y, $x1 - $cut - 3, $h - 6, $i * 3 + 1);
                } else {
                    $block($x0, $y, $w, $h - 6, $i * 3);
                }
                $y += $h;
                $i += 2;
            }
        };

        $pillar(18, 168, 125, 1);
        $pillar(832, 982, 22, 40);

        $cx = 500;
        $cy = 300;
        $arc = fn ($rx, $ry, $yb) => 'M' . ($cx - $rx) . ' ' . $yb . ' V' . $cy . ' A' . $rx . ' ' . $ry . ' 0 0 1 ' . ($cx + $rx) . ' ' . $cy . ' V' . $yb;
        $p[] = '<path d="' . $arc(295, 240, 400) . '"/>';
        $p[] = '<path d="' . $arc(335, 280, 540) . '"/>';

        for ($k = 1; $k < 17; $k++) {
            $t = M_PI * $k / 17 + $rnd($k + 20) * 0.03;
            $p[] = '<path d="M' . $n($cx - 295 * cos($t)) . ' ' . $n($cy - 240 * sin($t))
                . ' L' . $n($cx - 335 * cos($t)) . ' ' . $n($cy - 280 * sin($t)) . '"/>';
        }

        foreach ([325, 355, 385] as $yy) {
            $p[] = '<path d="M205 ' . $yy . ' H165 M795 ' . $yy . ' H835"/>';
        }

        $p[] = '<rect x="258" y="140" width="150" height="170" rx="4"/>';
        $p[] = '<path d="M258 195 H408 M258 250 H408"/>';
        $p[] = '<circle cx="288" cy="178" r="9"/><rect x="330" y="170" width="22" height="25" rx="3"/><path d="M382 195 V172 M382 182 Q372 176 370 166 M382 182 Q392 176 394 166"/>';
        $p[] = '<rect x="285" y="226" width="24" height="24" rx="3"/><circle cx="352" cy="236" r="12"/><rect x="376" y="222" width="20" height="28" rx="3"/>';
        $p[] = '<circle cx="290" cy="283" r="10"/><rect x="334" y="270" width="26" height="25" rx="3"/>';

        $p[] = '<rect x="630" y="140" width="76" height="262" rx="3"/>';
        $p[] = '<rect x="642" y="152" width="52" height="120" rx="2"/>';
        for ($k = 0; $k < 8; $k++) {
            $p[] = '<path d="M' . (640 + $k * 9) . ' 400 L' . (672 + $k * 9) . ' 340"/>';
        }

        $p[] = '<rect x="726" y="160" width="52" height="60" rx="3"/><path d="M734 176 H770 M734 188 H764 M734 200 H768"/>';
        $p[] = '<rect x="726" y="240" width="52" height="56" rx="3"/><path d="M734 256 H770 M734 268 H762 M734 280 H768"/>';

        $p[] = '<path d="M205 400 H795 M205 414 H795"/>';
        for ($x = 380; $x <= 690; $x += 13) {
            $p[] = '<path d="M' . $x . ' 398 V420"/>';
        }

        foreach ([340, 400, 505, 575, 655] as $k => $sx) {
            $p[] = '<ellipse cx="' . $sx . '" cy="362" rx="16" ry="6"/>';
            $p[] = '<path d="M' . ($sx - 11) . ' 367 L' . ($sx - 14) . ' 400 M' . ($sx + 11) . ' 367 L' . ($sx + 14) . ' 400"/>';
            if ($k % 2 === 0) {
                $p[] = '<path d="M' . ($sx - 14) . ' 360 Q' . $sx . ' 338 ' . ($sx + 14) . ' 360"/>';
            }
        }

        $p[] = '<ellipse cx="450" cy="372" rx="34" ry="8"/><path d="M450 380 V400 M446 364 L448 346 H452 L454 364 M450 346 V332 M450 332 Q444 328 442 322 M450 332 Q456 328 458 322"/>';
        $p[] = '<ellipse cx="598" cy="350" rx="30" ry="7"/><path d="M598 357 V400 M598 343 V326 M598 330 Q592 326 590 320 M598 330 Q604 326 606 320"/>';

        $p[] = '<path d="M432 452 L610 452 L630 500 L412 500 Z"/><path d="M444 462 L598 462 L612 492 L428 492 Z"/>';
        $p[] = '<text x="521" y="483" text-anchor="middle" font-size="15" letter-spacing="3" stroke="none" fill="' . e($sketchClr) . '" style="font-family: var(--rj-font-heading, \'Playfair Display\', serif); font-style: italic;">BIENVENUE</text>';

        $cube = function ($x, $y, $i) use ($rnd, $n, &$p) {
            $p[] = '<rect x="' . $n($x) . '" y="' . $n($y) . '" width="14" height="14" rx="2" transform="rotate(' . $n($rnd($i) * 50) . ' ' . $n($x + 7) . ' ' . $n($y + 7) . ')"/>';
        };
        foreach ([[330, 468], [352, 428], [702, 470]] as $g => $pos) {
            foreach ([[0, 0], [17, 5], [7, 17], [-11, 13]] as $m => $off) {
                $cube($pos[0] + $off[0], $pos[1] + $off[1], $g * 10 + $m + 60);
            }
        }

        $svg = implode('', $p);
    }
@endphp

<section class="rj-lb-storycard2{{ $cardFull ? ' is-full' : '' }}" id="{{ $uid }}" style="background-color: {{ $bgTop }}; --ratio: {{ $ratio }}; --start: {{ $start }}; --cardw: {{ $cardW }}%; --logo-h: {{ $logoSize }}%; --logo-y: {{ $logoY }}%;">
    <script>document.currentScript.parentNode.classList.add('anim');</script>

    <div class="rj-lb-sc2-stage">
        <div class="rj-lb-sc2-scene">
            <div class="rj-lb-sc2-sketch" aria-hidden="true">
                @if($sketch !== '')
                    <img src="{{ $sketch }}" alt="" loading="lazy" decoding="async">
                @else
                    <svg viewBox="0 0 1000 570" preserveAspectRatio="xMidYMid meet" focusable="false">
                        <g fill="none" stroke="{{ $sketchClr }}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">{!! $svg !!}</g>
                    </svg>
                @endif
            </div>

            @if($logo !== '')
                <div class="rj-lb-sc2-logo">
                    <img src="{{ $logo }}" alt="Logo" decoding="async">
                </div>
            @endif
        </div>

        <div class="rj-lb-sc2-card" style="background-color: {{ $bgBottom }}; color: {{ $textColor }};">
            <div class="rj-lb-sc2-body">
                @if($leftH !== '')
                    <div class="rj-lb-sc2-left">
                        <h3>{!! $leftH !!}</h3>
                    </div>
                @endif

                @if($rightT !== '' || $linkT !== '')
                    <div class="rj-lb-sc2-right">
                        @if($rightT !== '')
                            <div class="rj-lb-sc2-text">{!! $rightT !!}</div>
                        @endif
                        @if($linkT !== '')
                            <a href="{{ $linkU }}" class="rj-lb-sc2-link">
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
        #{{ $uid }}.rj-lb-storycard2 {
            width: 100%;
            overflow: hidden;
            padding: clamp(24px, 5vw, 64px) clamp(12px, 3vw, 40px);
        }

        #{{ $uid }} .rj-lb-sc2-stage {
            position: relative;
            max-width: 1100px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-sc2-scene {
            position: relative;
            z-index: 2;
            width: 100%;
            aspect-ratio: var(--ratio);
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-sc2-sketch {
            position: absolute;
            inset: 0;
        }

        #{{ $uid }} .rj-lb-sc2-sketch img,
        #{{ $uid }} .rj-lb-sc2-sketch svg {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center top;
        }

        #{{ $uid }} .rj-lb-sc2-logo {
            position: absolute;
            left: 50%;
            top: var(--logo-y);
            height: var(--logo-h);
            max-width: 60%;
            transform: translate(-50%, -50%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #{{ $uid }} .rj-lb-sc2-logo img {
            display: block;
            max-height: 100%;
            max-width: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        #{{ $uid }} .rj-lb-sc2-card {
            position: relative;
            z-index: 1;
            width: var(--cardw);
            margin: calc(-100% * (1 - var(--start)) / var(--ratio)) auto 0;
            padding: calc(100% * (1 - var(--start)) / var(--ratio) + clamp(18px, 3vw, 44px)) clamp(20px, 5vw, 70px) clamp(28px, 4vw, 52px);
            border-radius: 4px;
        }

        #{{ $uid }}.rj-lb-storycard2.is-full {
            padding-bottom: 0;
        }

        #{{ $uid }}.is-full .rj-lb-sc2-card {
            width: 100%;
            border-radius: 0;
        }

        #{{ $uid }}.is-full .rj-lb-sc2-card::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: -100vw;
            right: -100vw;
            background: inherit;
            z-index: -1;
        }

        #{{ $uid }} .rj-lb-sc2-body {
            max-width: 900px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: clamp(20px, 5vw, 72px);
            align-items: start;
        }

        #{{ $uid }} .rj-lb-sc2-left h3 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-style: italic;
            font-weight: 700;
            font-size: clamp(16px, 1.8vw, 24px);
            line-height: 1.4;
            margin: 0;
            color: inherit;
        }

        #{{ $uid }} .rj-lb-sc2-right {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        #{{ $uid }} .rj-lb-sc2-text {
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: clamp(13px, 1vw, 15px);
            line-height: 1.7;
            opacity: 0.92;
        }

        #{{ $uid }} .rj-lb-sc2-text p {
            margin: 0 0 8px;
        }

        #{{ $uid }} .rj-lb-sc2-link {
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

        #{{ $uid }} .rj-lb-sc2-link:hover {
            gap: 14px;
            opacity: 0.85;
            color: inherit;
        }

        #{{ $uid }}.anim .rj-lb-sc2-sketch {
            clip-path: inset(0 0 100% 0);
        }

        #{{ $uid }}.anim.is-in .rj-lb-sc2-sketch {
            clip-path: inset(0);
            transition: clip-path 1.6s cubic-bezier(.45, 0, .2, 1);
        }

        #{{ $uid }}.anim .rj-lb-sc2-card {
            opacity: 0;
            transform: translateY(18px);
        }

        #{{ $uid }}.anim.is-in .rj-lb-sc2-card {
            opacity: 1;
            transform: none;
            transition: opacity .6s ease .5s, transform .6s cubic-bezier(.2, .7, .2, 1) .5s;
        }

        #{{ $uid }}.anim .rj-lb-sc2-logo img {
            opacity: 0;
        }

        #{{ $uid }}.anim.is-in .rj-lb-sc2-logo img {
            opacity: 1;
            transition: opacity .8s ease .9s;
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-sc2-body {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            #{{ $uid }} .rj-lb-sc2-link {
                margin-left: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }}.anim .rj-lb-sc2-sketch,
            #{{ $uid }}.anim .rj-lb-sc2-card,
            #{{ $uid }}.anim .rj-lb-sc2-logo img {
                clip-path: none !important;
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }

            #{{ $uid }} .rj-lb-sc2-link {
                transition: none;
            }
        }
    </style>
</section>