@php
    $uid = 'lbhours_' . substr(md5(uniqid('', true)), 0, 8);

    $ghost   = trim((string) ($settings['ghost_title'] ?? 'DÎNER'));
    $format  = ($settings['display_format'] ?? '24') === '12' ? '12' : '24';
    $hours   = $format === '24'
        ? trim((string) ($settings['hours_24'] ?? '18:00 – 23:00'))
        : trim((string) ($settings['hours_12'] ?? '6pm – 11pm'));

    $lHeading = trim((string) ($settings['left_heading'] ?? ''));
    $rText    = trim((string) ($settings['right_text'] ?? ''));
    $rHigh    = trim((string) ($settings['right_highlight'] ?? ''));
    $rSub     = trim((string) ($settings['right_sub'] ?? ''));
    $linkText = trim((string) ($settings['link_text'] ?? ''));
    $linkUrl  = trim((string) ($settings['link_url'] ?? '#')) ?: '#';

    $bg          = $settings['bg_color']     ?? '#f0c988';
    $ghostColor  = $settings['ghost_color']  ?? '#f8e3bd';
    $scriptColor = $settings['script_color'] ?? '#7a2e3a';
    $textColor   = $settings['text_color']   ?? '#3d2418';
    $animate     = !empty($settings['animate']);

    // Animasiya növbəsi: hər hərf/söz öz gecikməsini alır
    $k = 0;

    $chars = function (string $text, float $step = 0.07) use (&$k) {
        $out = '';
        $i = 0;
        foreach (preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $out .= '<span class="lbh-word">';
            foreach (preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY) as $ch) {
                $out .= '<span class="c" style="--d:' . round($k++ * $step, 2) . 's"><span class="cw" style="--i:' . $i++ . '">' . e($ch) . '</span></span>';
            }
            $out .= '</span> ';
        }
        return $out;
    };

    $words = function (string $text, float $step = 0.045) use (&$k) {
        $out = '';
        foreach (preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $out .= '<span class="w"><span style="--d:' . round($k++ * $step, 2) . 's">' . e($word) . '</span></span> ';
        }
        return $out;
    };
@endphp

<section class="rj-lb-hours{{ $animate ? ' is-animated' : '' }}" id="{{ $uid }}" style="background: {{ $bg }}; color: {{ $textColor }}; --sc: {{ $scriptColor }};">

    {{-- Hərəkət edən xətt naxışları --}}
    <svg class="lbh-lines" viewBox="0 0 1200 700" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 120 C 200 80, 400 160, 600 120 S 1000 80, 1200 140" fill="none" stroke="{{ $scriptColor }}" stroke-width="1.5" opacity="0.28"/>
        <path d="M0 580 C 250 620, 500 540, 750 600 S 1050 640, 1200 580" fill="none" stroke="{{ $scriptColor }}" stroke-width="1.5" opacity="0.22"/>
        <circle cx="90" cy="610" r="22" fill="none" stroke="{{ $scriptColor }}" stroke-width="1.5" opacity="0.3"/>
    </svg>

    {{-- Fırlanan möhür --}}
    <div class="lbh-seal" aria-hidden="true">
        <svg viewBox="0 0 120 120">
            <defs><path id="{{ $uid }}_ring" d="M60 60m-41 0a41 41 0 1 1 82 0a41 41 0 1 1-82 0"/></defs>
            <circle cx="60" cy="60" r="55" fill="none" stroke="{{ $scriptColor }}" stroke-width="1.2" stroke-dasharray="2 5"/>
            <text font-size="9.5" font-weight="700" fill="{{ $scriptColor }}" font-family="Archivo, sans-serif">
                <textPath href="#{{ $uid }}_ring" textLength="252" lengthAdjust="spacing">BON APPÉTIT · PARIS · BON APPÉTIT · PARIS ·</textPath>
            </text>
        </svg>
        <i></i>
    </div>

    @if($ghost !== '')
        <div class="lbh-ghost" aria-label="{{ $ghost }}"><span aria-hidden="true">{!! $chars($ghost, 0.09) !!}</span></div>
    @endif

    @if($hours !== '')
        <div class="lbh-script" aria-label="{{ $hours }}"><span aria-hidden="true">{!! $chars($hours, 0.07) !!}</span></div>
    @endif

    @if($lHeading || $rText || $rHigh || $rSub || $linkText)
        <div class="lbh-cols">
            @if($lHeading !== '')
                <div class="lbh-col lbh-left"><h4>{!! $words($lHeading) !!}</h4></div>
            @endif

            <div class="lbh-col lbh-right">
                @if($rText !== '')<p class="lbh-lead">{!! $words($rText, 0.03) !!}</p>@endif
                @if($rHigh !== '')<p class="lbh-high">{!! $words($rHigh, 0.05) !!}</p>@endif
                @if($rSub !== '')<p class="lbh-sub">{!! $words($rSub, 0.03) !!}</p>@endif
                @if($linkText !== '')
                    <a href="{{ $linkUrl }}" class="lbh-link fade" style="--d: {{ round($k * 0.04, 2) }}s">
                        <span>{{ $linkText }}</span>
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                @endif
            </div>
        </div>
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Archivo:wght@600;800;900&display=swap');

        #{{ $uid }}.rj-lb-hours { position: relative; width: 100%; padding: clamp(56px, 9vh, 120px) clamp(20px, 5vw, 64px); overflow: hidden; box-sizing: border-box; text-align: center; }
        #{{ $uid }} .lbh-lines { position: absolute; inset: 0; width: 100%; height: 100%; pointer-events: none; }
        #{{ $uid }} .lbh-lines :is(path, circle) { stroke-dasharray: 6 12; animation: lbhMarch 14s linear infinite; }

        #{{ $uid }} .lbh-seal { position: absolute; z-index: 3; top: clamp(14px, 3vw, 40px); right: clamp(14px, 4vw, 56px); width: clamp(84px, 10vw, 140px); aspect-ratio: 1; display: grid; place-items: center; }
        #{{ $uid }} .lbh-seal svg { position: absolute; inset: 0; width: 100%; height: 100%; animation: lbhSpin 24s linear infinite; }
        #{{ $uid }} .lbh-seal i { width: 24%; aspect-ratio: 1; background: var(--sc); clip-path: polygon(50% 0, 62% 38%, 100% 50%, 62% 62%, 50% 100%, 38% 62%, 0 50%, 38% 38%); animation: lbhPulse 2.6s ease-in-out infinite; }

        #{{ $uid }} .lbh-word { display: inline-block; white-space: nowrap; }
        #{{ $uid }} .c { display: inline-block; }
        #{{ $uid }} .cw { display: inline-block; }

        /* Kölgə söz: hərflər dalğa kimi dayanmadan yırğalanır */
        #{{ $uid }} .lbh-ghost { position: relative; z-index: 1; font: 900 clamp(64px, 13vw, 200px)/.95 'Archivo', sans-serif; letter-spacing: .02em; text-transform: uppercase; color: {{ $ghostColor }}; }
        #{{ $uid }} .lbh-ghost .cw { animation: lbhWave 5s ease-in-out infinite; animation-delay: calc(var(--i) * -.45s); }

        /* Əlyazma saatlar: işıq zolağı hərflərin üstündən dayanmadan keçir */
        #{{ $uid }} .lbh-script { position: relative; z-index: 2; margin: clamp(-30px, -2vw, 0px) auto clamp(36px, 6vh, 72px); font: 700 clamp(48px, 10vw, 150px)/1.15 'Dancing Script', cursive; }
        #{{ $uid }} .lbh-script .cw {
            color: var(--sc);
            background-image: linear-gradient(100deg, var(--sc) 38%, #ffe3a3 50%, var(--sc) 62%);
            background-size: 300% 100%;
            -webkit-background-clip: text; background-clip: text;
            animation: lbhShine 4.5s linear infinite; animation-delay: calc(var(--i) * -.18s);
        }
        @supports (-webkit-background-clip: text) { #{{ $uid }} .lbh-script .cw { -webkit-text-fill-color: transparent; } }

        #{{ $uid }} .lbh-cols { position: relative; z-index: 1; display: grid; grid-template-columns: 1fr 1.4fr; gap: clamp(24px, 6vw, 90px); max-width: 1000px; margin: 0 auto; text-align: start; align-items: start; }
        #{{ $uid }} .lbh-left h4 { margin: 0; font: italic 700 clamp(16px, 1.5vw, 20px)/1.5 var(--rj-font-heading, 'Playfair Display', serif); }
        #{{ $uid }} .lbh-right { display: flex; flex-direction: column; gap: 10px; }
        #{{ $uid }} .lbh-right p { margin: 0; font: 400 clamp(13px, 1.05vw, 15px)/1.7 var(--rj-font-body, 'Inter', sans-serif); opacity: .9; }
        #{{ $uid }} .lbh-right .lbh-high { margin-top: 6px; font: italic 700 clamp(14px, 1.15vw, 16px)/1.5 var(--rj-font-heading, 'Playfair Display', serif); color: var(--sc); opacity: 1; }
        #{{ $uid }} .w { display: inline-block; overflow: hidden; vertical-align: top; padding-bottom: .14em; margin-bottom: -.14em; }
        #{{ $uid }} .w > span { display: inline-block; }

        #{{ $uid }} .lbh-link { position: relative; align-self: flex-end; display: inline-flex; align-items: center; gap: 8px; margin-top: 14px; padding: 6px 0; color: {{ $textColor }}; text-decoration: none; font: italic 700 13px/1 var(--rj-font-body, 'Inter', sans-serif); letter-spacing: .04em; }
        #{{ $uid }} .lbh-link::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 1.5px; background: currentColor; transform: scaleX(.25); transform-origin: left; transition: transform .45s cubic-bezier(.2,.8,.2,1); }
        #{{ $uid }} .lbh-link svg { transition: transform .4s cubic-bezier(.2,1.6,.4,1); }
        #{{ $uid }} .lbh-link:is(:hover, :focus-visible) { color: var(--sc); }
        #{{ $uid }} .lbh-link:is(:hover, :focus-visible)::after { transform: scaleX(1); }
        #{{ $uid }} .lbh-link:is(:hover, :focus-visible) svg { animation: lbhNudge .9s ease-in-out infinite; }

        /* Açılış animasiyaları (yalnız JS aktivdirsə) */
        #{{ $uid }}.is-ready .c { opacity: 0; transform: translateY(.55em) rotate(7deg) scale(.6); filter: blur(8px); }
        #{{ $uid }}.is-ready .w > span { transform: translateY(115%) rotate(4deg); filter: blur(4px); }
        #{{ $uid }}.is-ready .fade { opacity: 0; transform: translateY(18px); }
        #{{ $uid }}.is-ready .lbh-seal { opacity: 0; transform: scale(.3) rotate(-120deg); }
        #{{ $uid }}.is-in .c { opacity: 1; transform: none; filter: none; transition: 1s cubic-bezier(.2,1.3,.3,1) var(--d); }
        #{{ $uid }}.is-in .w > span { transform: none; filter: none; transition: 1s cubic-bezier(.2,.9,.2,1) var(--d); }
        #{{ $uid }}.is-in .fade { opacity: 1; transform: none; transition: opacity .8s var(--d), transform .8s var(--d); }
        #{{ $uid }}.is-in .lbh-seal { opacity: 1; transform: none; transition: 1.6s cubic-bezier(.2,1.2,.3,1) .4s; }

        @media (max-width: 768px) {
            #{{ $uid }} .lbh-cols { grid-template-columns: 1fr; gap: 24px; }
            #{{ $uid }} .lbh-seal { width: 76px; top: 10px; right: 10px; }
        }

        @keyframes lbhMarch { to { stroke-dashoffset: -180; } }
        @keyframes lbhSpin { to { transform: rotate(360deg); } }
        @keyframes lbhPulse { 50% { transform: scale(1.35) rotate(45deg); } }
        @keyframes lbhWave { 50% { transform: translateY(-.045em); } }
        @keyframes lbhShine { from { background-position: 100% 0; } to { background-position: -100% 0; } }
        @keyframes lbhNudge { 50% { transform: translateX(9px); } }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} * { animation: none !important; transition: none !important; }
            #{{ $uid }}.is-ready :is(.c, .w > span, .fade, .lbh-seal) { opacity: 1; transform: none; filter: none; }
        }
    </style>

    @if($animate)
    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;
        root.classList.add('is-ready');
        if (!('IntersectionObserver' in window)) { root.classList.add('is-in'); return; }
        var io = new IntersectionObserver(function (e) {
            if (e[0].isIntersecting) { root.classList.add('is-in'); io.disconnect(); }
        }, { threshold: 0.25 });
        io.observe(root);
    })();
    </script>
    @endif
</section>