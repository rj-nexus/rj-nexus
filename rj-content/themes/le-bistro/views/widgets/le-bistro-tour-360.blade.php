@php
    $uid = 'lb360_' . substr(md5(uniqid('', true)), 0, 8);

    $showHeader = filter_var($settings['show_header'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $showArt    = filter_var($settings['show_art'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $scriptTitle = trim((string) ($settings['script_title'] ?? 'Explore'));
    $leftHeading = trim((string) ($settings['left_heading'] ?? "Step inside\nour world\nin 360°"));
    $rightIntro  = trim((string) ($settings['right_intro'] ?? 'Take a virtual walk through Le Bistro — from the historic Old Town hall to the terrace. Drag to look around, tap the scenes below to move between spaces, or go fullscreen for the full experience.'));
    $accentLines = trim((string) ($settings['accent_lines'] ?? "DRAG TO EXPLORE\nTAP SCENES BELOW"));

    $leftLines   = preg_split('/\r\n|\r|\n/', $leftHeading, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $accentItems = preg_split('/\r\n|\r|\n/', $accentLines, -1, PREG_SPLIT_NO_EMPTY) ?: [];

    $extractSrc = function (string $raw): string {
        $raw = trim($raw);
        if ($raw === '') return '';
        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $raw, $m)) {
            return html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5);
        }
        if (preg_match('#^https?://#i', $raw)) {
            return $raw;
        }
        return '';
    };

    // Rəngləri təhlükəsiz saxlayırıq (style atributundan çıxmasın)
    $safe = fn ($v, $d) => preg_match('/^(#[0-9a-f]{3,8}|[a-z]+|(rgb|hsl)a?\([0-9\s.,%\/-]+\))$/i', trim((string) $v)) ? trim((string) $v) : $d;

    $label = trim((string) ($settings['label'] ?? '360 Tour'));
    $height = max(300, min(1200, (int) ($settings['height'] ?? 560)));
    $overlap = max(0, min(120, (int) ($settings['overlap'] ?? 48)));
    $bgColor     = $safe($settings['bg_color'] ?? '#faf6f0', '#faf6f0');
    $scriptColor = $safe($settings['script_color'] ?? '#e8d5c4', '#e8d5c4');
    $textColor   = $safe($settings['text_color'] ?? '#2d2418', '#2d2418');
    $accentColor = $safe($settings['accent_color'] ?? '#b05c3a', '#b05c3a');

    $scenes = [];
    for ($i = 1; $i <= 3; $i++) {
        $url = $extractSrc((string) ($settings["scene{$i}_url"] ?? ''));
        $title = trim((string) ($settings["scene{$i}_title"] ?? ''));
        if ($url !== '') {
            $scenes[] = ['url' => $url, 'title' => $title];
        }
    }
@endphp

<section class="rj-lb-t360" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --t360-h: {{ $height }}px; --t360-accent: {{ $accentColor }}; --t360-bg: {{ $bgColor }}; --t360-text: {{ $textColor }}; --t360-overlap: {{ $overlap }}px;">
    <script>document.currentScript.parentNode.classList.add('is-ready');</script>

    @if($showHeader)
        <div class="rj-lb-t360-head">
            {{-- Nazik xətlərlə 360 dərəcə: dərəcə halqası, fırlanan qlobus və orbit --}}
            @if($showArt)
                <svg class="rj-lb-t360-art" viewBox="0 0 800 800" aria-hidden="true" focusable="false">
                    <g class="ring-slow" fill="none" stroke="{{ $accentColor }}">
                        <circle cx="400" cy="400" r="372" stroke-width="14" stroke-dasharray="1.1 31.19" stroke-opacity=".55"/>
                        <circle cx="400" cy="400" r="366" stroke-width="26" stroke-dasharray="1.8 191.93" stroke-opacity=".8"/>
                    </g>
                    <circle cx="400" cy="400" r="348" fill="none" stroke="{{ $accentColor }}" stroke-opacity=".35" vector-effect="non-scaling-stroke"/>

                    <g fill="{{ $accentColor }}" fill-opacity=".8" font-family="Inter, sans-serif" font-size="15" font-weight="600" text-anchor="middle" letter-spacing="2">
                        <text x="400" y="58">0°</text>
                        <text x="752" y="406">90°</text>
                        <text x="400" y="756">180°</text>
                        <text x="48" y="406">270°</text>
                    </g>

                    <g transform="rotate(-18 400 400)" fill="none" stroke="{{ $accentColor }}" stroke-opacity=".38">
                        <circle cx="400" cy="400" r="300" vector-effect="non-scaling-stroke"/>
                        <ellipse cx="400" cy="400" rx="300" ry="62" vector-effect="non-scaling-stroke"/>
                        <ellipse cx="400" cy="300" rx="283" ry="57" vector-effect="non-scaling-stroke"/>
                        <ellipse cx="400" cy="500" rx="283" ry="57" vector-effect="non-scaling-stroke"/>
                        <ellipse cx="400" cy="200" rx="224" ry="45" vector-effect="non-scaling-stroke"/>
                        <ellipse cx="400" cy="600" rx="224" ry="45" vector-effect="non-scaling-stroke"/>
                        <ellipse cx="400" cy="130" rx="131" ry="26" vector-effect="non-scaling-stroke"/>
                        <ellipse cx="400" cy="670" rx="131" ry="26" vector-effect="non-scaling-stroke"/>
                        <path d="M400 90V710" vector-effect="non-scaling-stroke"/>
                        @for($m = 0; $m < 6; $m++)
                            <ellipse class="mer" cx="400" cy="400" rx="300" ry="300" style="animation-delay: -{{ round($m * 0.625, 3) }}s" vector-effect="non-scaling-stroke"/>
                        @endfor
                    </g>

                    <ellipse id="{{ $uid }}_orbit" cx="400" cy="400" rx="385" ry="96" transform="rotate(24 400 400)" fill="none" stroke="{{ $accentColor }}" stroke-opacity=".5" stroke-dasharray="3 9" vector-effect="non-scaling-stroke"/>
                    <circle r="5" fill="{{ $accentColor }}">
                        <animateMotion dur="11s" repeatCount="indefinite" rotate="auto"><mpath href="#{{ $uid }}_orbit"/></animateMotion>
                    </circle>
                </svg>
            @endif

            @if($scriptTitle !== '')
                <div class="rj-lb-t360-script" style="color: {{ $scriptColor }};" aria-hidden="true">{{ $scriptTitle }}</div>
            @endif

            <div class="rj-lb-t360-head-inner">
                <div class="rj-lb-t360-head-left">
                    @if(!empty($leftLines))
                        <h2 class="rj-lb-t360-heading">
                            @foreach($leftLines as $line)
                                <span>{{ $line }}</span>
                            @endforeach
                        </h2>
                    @endif
                </div>

                <div class="rj-lb-t360-head-right">
                    @if($rightIntro !== '')
                        <p class="rj-lb-t360-intro">{{ $rightIntro }}</p>
                    @endif

                    @if(!empty($accentItems))
                        <div class="rj-lb-t360-accent" style="color: {{ $accentColor }};">
                            @foreach($accentItems as $item)
                                <span>{{ mb_strtoupper($item) }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if(!empty($scenes))
        <div class="rj-lb-t360-shell" data-t360>
            <div class="rj-lb-t360-stage">
                @foreach($scenes as $i => $scene)
                    <iframe
                        src="{{ $scene['url'] }}"
                        class="rj-lb-t360-frame {{ $i === 0 ? 'is-active' : '' }}"
                        data-index="{{ $i }}"
                        loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        title="{{ $scene['title'] ?: $label }}"
                    ></iframe>
                @endforeach
            </div>

            {{-- İncə HUD: künc xətləri, hərəkət edən dərəcə xətkeşi və açılış halqası --}}
            <div class="rj-lb-t360-hud" aria-hidden="true">
                <i class="c tl"></i><i class="c tr"></i><i class="c bl"></i><i class="c br"></i>
                <div class="ruler"><span></span></div>
            </div>
            <div class="rj-lb-t360-pulse" aria-hidden="true"></div>

            @if($label !== '')
                <div class="rj-lb-t360-badge" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 109 9M12 3v2m0 14v2m9-9h-2M5 12H3m1.6-5.4l1.4 1.4m12 8l1.4 1.4M19.4 6.6L18 8m-12 8l-1.4 1.4M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                    <span>{{ __($label) }}</span>
                </div>
            @endif

            <button type="button" class="rj-lb-t360-full" data-t360-full aria-label="{{ __('Fullscreen') }}" title="{{ __('Fullscreen') }}">
                <svg class="ico-expand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>
                </svg>
                <svg class="ico-shrink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/>
                </svg>
            </button>

            @if(count($scenes) > 1)
                <div class="rj-lb-t360-nav">
                    <button type="button" class="rj-lb-t360-arrow" data-t360-prev aria-label="{{ __('Previous scene') }}" title="{{ __('Previous scene') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <div class="rj-lb-t360-label" data-t360-label>
                        @if($scenes[0]['title'] !== '')
                            {{ $scenes[0]['title'] }}
                        @else
                            {{ __('360 Tour') }}
                        @endif
                    </div>
                    <button type="button" class="rj-lb-t360-arrow" data-t360-next aria-label="{{ __('Next scene') }}" title="{{ __('Next scene') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@1,700;1,900&family=Inter:wght@400;500;600;700&display=swap');

        /* Hero-dan keçid: bölmə yuxarı küncləri yumrulanmış vərəq kimi heronun üstünə çıxır */
        #{{ $uid }}.rj-lb-t360 {
            position: relative;
            z-index: 2;
            width: 100%;
            margin-top: calc(var(--t360-overlap, 0px) * -1);
            border-radius: var(--t360-overlap, 0px) var(--t360-overlap, 0px) 0 0;
            box-shadow: 0 -18px 50px rgba(20, 12, 4, 0.14);
            overflow: hidden;
            box-sizing: border-box;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-t360-head {
            position: relative;
            padding: clamp(56px, 8vw, 110px) clamp(20px, 5vw, 64px) clamp(28px, 4vw, 56px);
            overflow: hidden;
        }

        /* Nazik xətlərlə 360 dərəcə */
        #{{ $uid }} .rj-lb-t360-art {
            position: absolute;
            left: 50%;
            top: 50%;
            width: min(1000px, 130vw);
            height: auto;
            aspect-ratio: 1;
            transform: translate(-50%, -50%);
            overflow: visible;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-t360-art .ring-slow {
            transform-origin: 400px 400px;
            animation: lb360Spin 140s linear infinite;
        }

        /* Meridianlar enini azalıb-artaraq qlobusun fırlandığı təəssüratı yaradır */
        #{{ $uid }} .rj-lb-t360-art .mer {
            transform-box: fill-box;
            transform-origin: center;
            animation: lb360Meridian 7.5s infinite;
        }

        #{{ $uid }} .rj-lb-t360-script {
            position: absolute;
            top: clamp(8px, 2vw, 24px);
            left: 50%;
            transform: translateX(-50%);
            width: max-content;
            max-width: 96%;
            text-align: center;
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(84px, 18vw, 260px);
            line-height: 0.86;
            letter-spacing: 0.01em;
            white-space: nowrap;
            pointer-events: none;
            user-select: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-t360-head-inner {
            position: relative;
            z-index: 1;
            max-width: 1240px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: clamp(28px, 6vw, 96px);
            align-items: start;
            padding-top: clamp(36px, 6vw, 88px);
        }

        #{{ $uid }} .rj-lb-t360-head-left {
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-t360-heading {
            margin: 0;
            font-family: 'Playfair Display', 'Inter', serif;
            font-style: italic;
            font-weight: 900;
            font-size: clamp(30px, 4.2vw, 60px);
            line-height: 1.12;
            letter-spacing: -0.015em;
            display: flex;
            flex-direction: column;
            gap: 0.04em;
            text-wrap: balance;
        }

        #{{ $uid }} .rj-lb-t360-heading span {
            display: block;
        }

        #{{ $uid }} .rj-lb-t360-head-right {
            padding-top: clamp(4px, 1.8vw, 20px);
            max-width: 560px;
        }

        #{{ $uid }} .rj-lb-t360-intro {
            margin: 0 0 clamp(26px, 3.5vw, 42px);
            font-size: clamp(15px, 1.25vw, 19px);
            line-height: 1.68;
            font-weight: 400;
        }

        #{{ $uid }} .rj-lb-t360-accent {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: clamp(13px, 1.05vw, 16px);
            font-weight: 700;
            letter-spacing: 0.045em;
            line-height: 1.4;
        }

        #{{ $uid }} .rj-lb-t360-accent span {
            display: block;
        }

        /* Görüntüləyici */
        #{{ $uid }} .rj-lb-t360-shell {
            position: relative;
            width: 100%;
            height: var(--t360-h, 560px);
            overflow: hidden;
            background: #0a0705;
        }

        #{{ $uid }} .rj-lb-t360-stage {
            position: absolute;
            inset: 0;
        }

        #{{ $uid }} .rj-lb-t360-frame {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s ease;
        }

        #{{ $uid }} .rj-lb-t360-frame.is-active {
            opacity: 1;
            pointer-events: auto;
        }

        /* İncə HUD xətləri */
        #{{ $uid }} .rj-lb-t360-hud {
            position: absolute;
            inset: 0;
            z-index: 2;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-t360-hud .c {
            position: absolute;
            width: 34px;
            height: 34px;
            border: 0 solid rgba(255, 255, 255, 0.6);
        }
        #{{ $uid }} .rj-lb-t360-hud .tl { top: 12px; left: 12px; border-top-width: 1px; border-left-width: 1px; }
        #{{ $uid }} .rj-lb-t360-hud .tr { top: 12px; right: 12px; border-top-width: 1px; border-right-width: 1px; }
        #{{ $uid }} .rj-lb-t360-hud .bl { bottom: 12px; left: 12px; border-bottom-width: 1px; border-left-width: 1px; }
        #{{ $uid }} .rj-lb-t360-hud .br { bottom: 12px; right: 12px; border-bottom-width: 1px; border-right-width: 1px; }

        #{{ $uid }} .rj-lb-t360-hud .ruler {
            position: absolute;
            top: 22px;
            left: 50%;
            width: min(40%, 420px);
            height: 12px;
            transform: translateX(-50%);
            background: repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.7) 0 1px, transparent 1px 12px);
            -webkit-mask-image: linear-gradient(90deg, transparent, #000 25%, #000 75%, transparent);
            mask-image: linear-gradient(90deg, transparent, #000 25%, #000 75%, transparent);
            animation: lb360Ruler 9s linear infinite;
        }

        #{{ $uid }} .rj-lb-t360-hud .ruler span {
            position: absolute;
            left: 50%;
            top: 14px;
            width: 0;
            height: 0;
            transform: translateX(-50%);
            border-left: 4px solid transparent;
            border-right: 4px solid transparent;
            border-bottom: 6px solid var(--t360-accent);
        }

        /* Açılış halqası (linza açılanda kənardan yayılır) */
        #{{ $uid }} .rj-lb-t360-pulse {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 0;
            height: 0;
            aspect-ratio: 1;
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            opacity: 0;
            pointer-events: none;
            z-index: 2;
        }

        #{{ $uid }} .rj-lb-t360-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(10, 7, 5, 0.72);
            color: #f5efe3;
            font: 600 12px/1 'Inter', sans-serif;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-t360-badge svg {
            width: 16px;
            height: 16px;
            color: var(--t360-accent);
        }

        #{{ $uid }} .rj-lb-t360-full {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 3;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(10, 7, 5, 0.72);
            color: #f5efe3;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        #{{ $uid }} .rj-lb-t360-full svg {
            width: 18px;
            height: 18px;
        }

        #{{ $uid }} .rj-lb-t360-full .ico-shrink {
            display: none;
        }

        #{{ $uid }} .rj-lb-t360-full:hover {
            background: rgba(10, 7, 5, 0.9);
            border-color: var(--t360-accent);
            transform: scale(1.05);
        }

        #{{ $uid }} .rj-lb-t360-full:focus-visible {
            outline: 2px solid var(--t360-accent);
            outline-offset: 2px;
        }

        #{{ $uid }} .rj-lb-t360-nav {
            position: absolute;
            left: 50%;
            bottom: 18px;
            transform: translateX(-50%);
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px;
            border-radius: 999px;
            background: rgba(10, 7, 5, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #f5efe3;
        }

        #{{ $uid }} .rj-lb-t360-arrow {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            background: transparent;
            color: #f5efe3;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.25s ease, color 0.25s ease;
        }

        #{{ $uid }} .rj-lb-t360-arrow svg {
            width: 16px;
            height: 16px;
        }

        #{{ $uid }} .rj-lb-t360-arrow:hover {
            background: var(--t360-accent);
            color: #0a0705;
        }

        #{{ $uid }} .rj-lb-t360-arrow:focus-visible {
            outline: 2px solid var(--t360-accent);
            outline-offset: 2px;
        }

        #{{ $uid }} .rj-lb-t360-label {
            min-width: 120px;
            max-width: 260px;
            text-align: center;
            font: 600 12px/1.2 'Inter', sans-serif;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #f5efe3;
            padding: 0 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        #{{ $uid }} .rj-lb-t360-shell:fullscreen {
            height: 100vh !important;
            clip-path: none !important;
        }

        #{{ $uid }} .rj-lb-t360-shell:fullscreen .rj-lb-t360-frame {
            width: 100%;
            height: 100%;
        }

        /* Açılış animasiyası: 360 görüntüləyici mərkəzdən linza kimi açılır */
        #{{ $uid }}.is-ready .rj-lb-t360-shell {
            clip-path: circle(0% at 50% 50%);
        }

        #{{ $uid }}.is-ready .rj-lb-t360-stage {
            transform: scale(1.4) rotate(-8deg);
        }

        #{{ $uid }}.is-ready .rj-lb-t360-badge,
        #{{ $uid }}.is-ready .rj-lb-t360-full,
        #{{ $uid }}.is-ready .rj-lb-t360-nav,
        #{{ $uid }}.is-ready .rj-lb-t360-hud {
            opacity: 0;
        }

        #{{ $uid }}.is-ready .rj-lb-t360-art {
            opacity: 0;
            transform: translate(-50%, -50%) scale(0.8) rotate(-30deg);
        }

        #{{ $uid }}.is-ready .rj-lb-t360-head-inner {
            opacity: 0;
            transform: translateY(24px);
        }

        #{{ $uid }}.is-in .rj-lb-t360-art {
            opacity: 1;
            transform: translate(-50%, -50%);
            transition: opacity 1.6s ease, transform 2.2s cubic-bezier(0.2, 0.7, 0.2, 1);
        }

        #{{ $uid }}.is-in .rj-lb-t360-head-inner {
            opacity: 1;
            transform: none;
            transition: opacity 1s ease 0.3s, transform 1s cubic-bezier(0.2, 0.7, 0.2, 1) 0.3s;
        }

        #{{ $uid }}.is-open .rj-lb-t360-shell {
            clip-path: circle(80% at 50% 50%);
            transition: clip-path 1.8s cubic-bezier(0.65, 0, 0.2, 1);
        }

        #{{ $uid }}.is-open .rj-lb-t360-stage {
            transform: none;
            transition: transform 2.4s cubic-bezier(0.2, 0.7, 0.2, 1);
        }

        #{{ $uid }}.is-open .rj-lb-t360-badge,
        #{{ $uid }}.is-open .rj-lb-t360-full,
        #{{ $uid }}.is-open .rj-lb-t360-nav,
        #{{ $uid }}.is-open .rj-lb-t360-hud {
            opacity: 1;
            transition: opacity 0.8s ease 1.4s;
        }

        #{{ $uid }}.is-open .rj-lb-t360-pulse {
            animation: lb360Pulse 1.8s cubic-bezier(0.65, 0, 0.2, 1) both;
        }

        @keyframes lb360Spin { to { transform: rotate(360deg); } }
        @keyframes lb360Ruler { to { background-position-x: -240px; } }
        @keyframes lb360Meridian {
            0%   { transform: scaleX(1); }
            25%  { transform: scaleX(0); }
            50%  { transform: scaleX(-1); }
            75%  { transform: scaleX(0); }
            100% { transform: scaleX(1); }
        }
        @keyframes lb360Pulse {
            0%   { width: 0; height: 0; opacity: 0.9; }
            100% { width: 220vmax; height: 220vmax; opacity: 0; }
        }

        @media (max-width: 900px) {
            #{{ $uid }} .rj-lb-t360-head-inner {
                grid-template-columns: 1fr;
                gap: 24px;
                padding-top: clamp(48px, 14vw, 96px);
            }

            #{{ $uid }} .rj-lb-t360-script {
                font-size: clamp(64px, 22vw, 140px);
                top: 12px;
            }

            #{{ $uid }} .rj-lb-t360-head-right {
                max-width: none;
                padding-top: 0;
            }

            #{{ $uid }} .rj-lb-t360-intro {
                margin-bottom: 24px;
            }
        }

        @media (max-width: 640px) {
            #{{ $uid }} .rj-lb-t360-shell {
                height: calc(var(--t360-h, 560px) * 0.7);
                min-height: 280px;
            }

            #{{ $uid }} .rj-lb-t360-label {
                display: none;
            }

            #{{ $uid }} .rj-lb-t360-hud .ruler {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} * {
                animation: none !important;
                transition: none !important;
            }

            #{{ $uid }}.is-ready .rj-lb-t360-shell,
            #{{ $uid }}.is-ready .rj-lb-t360-stage,
            #{{ $uid }}.is-ready .rj-lb-t360-art,
            #{{ $uid }}.is-ready .rj-lb-t360-head-inner,
            #{{ $uid }}.is-ready :is(.rj-lb-t360-badge, .rj-lb-t360-full, .rj-lb-t360-nav, .rj-lb-t360-hud) {
                clip-path: none;
                opacity: 1;
                transform: none;
            }

            #{{ $uid }}.is-ready .rj-lb-t360-art {
                transform: translate(-50%, -50%);
            }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        // Açılış animasiyası: əvvəl başlıq və xətlər, sonra 360 görüntüləyici linza kimi açılır
        function revealOn(el, cls, threshold) {
            if (!el) return;
            if (!('IntersectionObserver' in window)) { root.classList.add(cls); return; }
            var io = new IntersectionObserver(function (e) {
                if (e[0].isIntersecting) { root.classList.add(cls); io.disconnect(); }
            }, { threshold: threshold });
            io.observe(el);
        }

        revealOn(root.querySelector('.rj-lb-t360-head') || root, 'is-in', 0.15);
        revealOn(root.querySelector('[data-t360]'), 'is-open', 0.3);

        var shell = root.querySelector('[data-t360]');
        if (!shell) return;

        @if(!empty($scenes))
        var frames = shell.querySelectorAll('.rj-lb-t360-frame');
        var fullBtn = shell.querySelector('[data-t360-full]');
        var prevBtn = shell.querySelector('[data-t360-prev]');
        var nextBtn = shell.querySelector('[data-t360-next]');
        var labelEl = shell.querySelector('[data-t360-label]');
        var titles = @json(collect($scenes)->pluck('title')->all());

        var current = 0;
        var total = frames.length;

        function setActive(idx) {
            if (idx < 0) idx = total - 1;
            if (idx >= total) idx = 0;
            if (idx === current) return;

            frames[current].classList.remove('is-active');
            current = idx;
            frames[current].classList.add('is-active');

            if (labelEl && titles[current]) {
                labelEl.textContent = titles[current];
            } else if (labelEl) {
                labelEl.textContent = @json(__('360 Tour'));
            }
        }

        if (prevBtn) prevBtn.addEventListener('click', function () { setActive(current - 1); });
        if (nextBtn) nextBtn.addEventListener('click', function () { setActive(current + 1); });

        if (fullBtn) {
            fullBtn.addEventListener('click', function () {
                if (document.fullscreenElement) {
                    document.exitFullscreen();
                } else if (shell.requestFullscreen) {
                    shell.requestFullscreen();
                } else if (shell.webkitRequestFullscreen) {
                    shell.webkitRequestFullscreen();
                }
            });
        }

        document.addEventListener('fullscreenchange', function () {
            var isFs = document.fullscreenElement === shell;
            if (fullBtn) {
                fullBtn.classList.toggle('is-fs', isFs);
                var expand = fullBtn.querySelector('.ico-expand');
                var shrink = fullBtn.querySelector('.ico-shrink');
                if (expand && shrink) {
                    expand.style.display = isFs ? 'none' : '';
                    shrink.style.display = isFs ? '' : 'none';
                }
            }
        });

        var startX = null;
        var startY = null;

        shell.addEventListener('touchstart', function (e) {
            if (!e.touches || e.touches.length !== 1) return;
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
        }, { passive: true });

        shell.addEventListener('touchend', function (e) {
            if (startX === null) return;
            var endX = (e.changedTouches && e.changedTouches[0]) ? e.changedTouches[0].clientX : startX;
            var endY = (e.changedTouches && e.changedTouches[0]) ? e.changedTouches[0].clientY : startY;
            var dx = endX - startX;
            var dy = endY - startY;
            startX = null;
            startY = null;
            if (Math.abs(dx) > 60 && Math.abs(dx) > Math.abs(dy)) {
                if (dx > 0) setActive(current - 1);
                else setActive(current + 1);
            }
        }, { passive: true });
        @endif
    })();
    </script>
</section>