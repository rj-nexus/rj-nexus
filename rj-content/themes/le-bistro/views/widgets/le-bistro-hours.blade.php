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

    $bg          = $settings['bg_color']     ?? '#faf6f0';
    $ghostColor  = $settings['ghost_color']  ?? '#e8d5c4';
    $scriptColor = $settings['script_color'] ?? '#b05c3a';
    $textColor   = $settings['text_color']   ?? '#2d2418';
    $animate     = !empty($settings['animate']);

    // Animasiya növbəsi
    $k = 0;

    $chars = function (string $text, float $step) use (&$k) {
        $out = '';
        foreach (preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $out .= '<span class="lbh-word">';
            foreach (preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY) as $ch) {
                $out .= '<span class="c" style="--d:' . round($k++ * $step, 2) . 's">' . e($ch) . '</span>';
            }
            $out .= '</span> ';
        }
        return $out;
    };

    $words = function (string $text, float $step) use (&$k) {
        $out = '';
        foreach (preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $out .= '<span class="wd" style="--d:' . round($k++ * $step, 2) . 's">' . e($word) . '</span> ';
        }
        return $out;
    };
@endphp

<section class="rj-lb-hours" id="{{ $uid }}" style="background: {{ $bg }}; color: {{ $textColor }};">

    <svg class="lbh-lines" viewBox="0 0 1200 700" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 120 C 200 80, 400 160, 600 120 S 1000 80, 1200 140" fill="none" stroke="{{ $ghostColor }}" stroke-width="1.5" opacity="0.5"/>
        <path d="M0 580 C 250 620, 500 540, 750 600 S 1050 640, 1200 580" fill="none" stroke="{{ $ghostColor }}" stroke-width="1.5" opacity="0.4"/>
        <circle cx="1140" cy="90" r="34" fill="none" stroke="{{ $ghostColor }}" stroke-width="1.5" opacity="0.5"/>
        <circle cx="60" cy="640" r="18" fill="none" stroke="{{ $scriptColor }}" stroke-width="1.5" opacity="0.35"/>
    </svg>

    {{-- İncə, yavaş fırlanan möhür --}}
    <div class="lbh-seal" aria-hidden="true">
        <svg viewBox="0 0 120 120">
            <defs><path id="{{ $uid }}_ring" d="M60 60m-41 0a41 41 0 1 1 82 0a41 41 0 1 1-82 0"/></defs>
            <text font-size="9.5" font-weight="600" fill="{{ $scriptColor }}" font-family="Archivo, sans-serif">
                <textPath href="#{{ $uid }}_ring" textLength="252" lengthAdjust="spacing">BON APPÉTIT · PARIS · BON APPÉTIT · PARIS ·</textPath>
            </text>
        </svg>
        <i></i>
    </div>

    @if($ghost !== '')
        <div class="lbh-ghost" data-fit aria-label="{{ $ghost }}"><span class="lbh-in" aria-hidden="true">{!! $chars($ghost, 0.07) !!}</span></div>
    @endif

    {{-- Saatlar həmişə tək sətirdə qalır, uzun olsa şrift kiçilir --}}
    @if($hours !== '')
        <div class="lbh-script" data-fit aria-label="{{ $hours }}"><span class="lbh-in" aria-hidden="true">{!! $chars($hours, 0.06) !!}</span></div>
    @endif

    @if($lHeading || $rText || $rHigh || $rSub || $linkText)
        <div class="lbh-cols">
            @if($lHeading !== '')
                <div class="lbh-col lbh-left"><h4>{!! $words($lHeading, 0.04) !!}</h4></div>
            @endif

            <div class="lbh-col lbh-right">
                @if($rText !== '')<p class="lbh-lead">{!! $words($rText, 0.025) !!}</p>@endif
                @if($rHigh !== '')<p class="lbh-high">{!! $words($rHigh, 0.04) !!}</p>@endif
                @if($rSub !== '')<p class="lbh-sub">{!! $words($rSub, 0.025) !!}</p>@endif
                @if($linkText !== '')
                    <a href="{{ $linkUrl }}" class="lbh-link wd" style="--d: {{ round($k * 0.03, 2) }}s">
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
        #{{ $uid }} .lbh-lines { position: absolute; inset: 0; width: 100%; height: 100%; pointer-events: none; z-index: 0; }
        #{{ $uid }} .lbh-lines :is(path, circle) { stroke-dasharray: 5 14; animation: lbhMarch 40s linear infinite; }

        #{{ $uid }} .lbh-seal { position: absolute; z-index: 3; top: clamp(14px, 3vw, 36px); right: clamp(14px, 4vw, 52px); width: clamp(76px, 8vw, 112px); aspect-ratio: 1; display: grid; place-items: center; opacity: .75; }
        #{{ $uid }} .lbh-seal svg { position: absolute; inset: 0; width: 100%; height: 100%; animation: lbhSpin 40s linear infinite; }
        #{{ $uid }} .lbh-seal i { width: 16%; aspect-ratio: 1; background: {{ $scriptColor }}; clip-path: polygon(50% 0, 62% 38%, 100% 50%, 62% 62%, 50% 100%, 38% 62%, 0 50%, 38% 38%); }

        #{{ $uid }} .lbh-word { display: inline-block; white-space: nowrap; }
        #{{ $uid }} .c { display: inline-block; }
        #{{ $uid }} .lbh-in { display: inline-block; white-space: nowrap; }

        /* Böyük solğun söz */
        #{{ $uid }} .lbh-ghost { position: relative; z-index: 1; font-family: 'Archivo', sans-serif; font-weight: 900; font-size: var(--fs, clamp(64px, 13vw, 200px)); line-height: .95; letter-spacing: .02em; text-transform: uppercase; color: {{ $ghostColor }}; margin-bottom: clamp(-10px, -1vw, 0px); white-space: nowrap; }

        /* Əlyazma saatlar */
        #{{ $uid }} .lbh-script { position: relative; z-index: 2; font-family: 'Dancing Script', cursive; font-weight: 700; font-size: var(--fs, clamp(48px, 10vw, 150px)); line-height: 1.1; color: {{ $scriptColor }}; margin: clamp(8px, 2vh, 28px) auto clamp(36px, 6vh, 72px); white-space: nowrap; }

        #{{ $uid }} .lbh-cols { position: relative; z-index: 1; display: grid; grid-template-columns: 1fr 1.4fr; gap: clamp(24px, 6vw, 90px); max-width: 1000px; margin: 0 auto; text-align: start; align-items: start; }
        #{{ $uid }} .lbh-left h4 { margin: 0; font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: clamp(15px, 1.4vw, 19px); font-weight: 700; font-style: italic; line-height: 1.5; color: {{ $textColor }}; }
        #{{ $uid }} .lbh-right { display: flex; flex-direction: column; gap: 10px; }
        #{{ $uid }} .lbh-lead, #{{ $uid }} .lbh-sub { margin: 0; font-family: var(--rj-font-body, 'Inter', sans-serif); font-size: clamp(12px, 1vw, 14px); line-height: 1.7; opacity: .85; }
        #{{ $uid }} .lbh-high { margin: 6px 0 0; font-family: var(--rj-font-heading, 'Playfair Display', serif); font-size: clamp(12px, 1vw, 14px); font-weight: 700; font-style: italic; }

        #{{ $uid }} .lbh-link { position: relative; align-self: flex-end; display: inline-flex; align-items: center; gap: 8px; margin-top: 14px; padding: 4px 0; font-family: var(--rj-font-body, 'Inter', sans-serif); font-size: 12px; font-weight: 700; font-style: italic; letter-spacing: .04em; color: {{ $textColor }}; text-decoration: none; transition: color .2s; }
        #{{ $uid }} .lbh-link::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 1px; background: currentColor; transform: scaleX(0); transform-origin: left; transition: transform .45s cubic-bezier(.2,.8,.2,1); }
        #{{ $uid }} .lbh-link svg { transition: transform .35s ease; }
        #{{ $uid }} .lbh-link:is(:hover, :focus-visible) { color: {{ $scriptColor }}; }
        #{{ $uid }} .lbh-link:is(:hover, :focus-visible)::after { transform: scaleX(1); }
        #{{ $uid }} .lbh-link:is(:hover, :focus-visible) svg { transform: translateX(5px); }

        /* Sakit açılış: hərflər və sözlər yumşaq şəkildə görünür */
        #{{ $uid }} .wd { display: inline-block; }
        #{{ $uid }}.is-ready .c { opacity: 0; transform: translateY(.25em); }
        #{{ $uid }}.is-ready .wd { opacity: 0; transform: translateY(10px); }
        #{{ $uid }}.is-ready .lbh-seal { opacity: 0; }
        #{{ $uid }}.is-in .c { opacity: 1; transform: none; transition: opacity .9s ease var(--d), transform .9s ease var(--d); }
        #{{ $uid }}.is-in .wd { opacity: 1; transform: none; transition: opacity .8s ease var(--d), transform .8s ease var(--d); }
        #{{ $uid }}.is-in .lbh-seal { opacity: .75; transition: opacity 1.6s ease .6s; }

        @media (max-width: 768px) {
            #{{ $uid }} .lbh-cols { grid-template-columns: 1fr; gap: 24px; }
            #{{ $uid }} .lbh-link { align-self: flex-start; }
            #{{ $uid }} .lbh-seal { width: 64px; top: 8px; right: 8px; }
        }

        @keyframes lbhMarch { to { stroke-dashoffset: -190; } }
        @keyframes lbhSpin { to { transform: rotate(360deg); } }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} * { animation: none !important; transition: none !important; }
            #{{ $uid }}.is-ready :is(.c, .wd) { opacity: 1; transform: none; }
            #{{ $uid }}.is-ready .lbh-seal { opacity: .75; }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        // Tək sətir: mətn konteynerdən enlidirsə, şrift kiçilir
        var fitEls = root.querySelectorAll('[data-fit]');
        function fit() {
            fitEls.forEach(function (el) {
                var inner = el.querySelector('.lbh-in');
                if (!inner) return;
                el.style.removeProperty('--fs');
                var size = parseFloat(getComputedStyle(el).fontSize);
                var avail = el.clientWidth;
                var natural = inner.offsetWidth;
                if (avail && natural > avail) {
                    el.style.setProperty('--fs', (Math.floor(size * avail / natural * 100) / 100) + 'px');
                }
            });
        }
        fit();
        window.addEventListener('load', fit);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(fit);
        if (window.ResizeObserver) {
            var last = root.clientWidth;
            new ResizeObserver(function () {
                if (root.clientWidth !== last) { last = root.clientWidth; fit(); }
            }).observe(root);
        } else {
            window.addEventListener('resize', fit);
        }

        @if($animate)
        root.classList.add('is-ready');
        if (!('IntersectionObserver' in window)) { root.classList.add('is-in'); return; }
        var io = new IntersectionObserver(function (e) {
            if (e[0].isIntersecting) { root.classList.add('is-in'); io.disconnect(); }
        }, { threshold: 0.25 });
        io.observe(root);
        @endif
    })();
    </script>
</section>