@php
    $uid = 'lbh3_' . substr(md5(uniqid('', true)), 0, 8);

    $title = trim((string) ($settings['title'] ?? 'Experiences'));
    $topLabel = trim((string) ($settings['top_label'] ?? 'PRIVATE'));
    $bottomLabel = trim((string) ($settings['bottom_label'] ?? 'IN PARIS & ROME'));
    $bgColor = $settings['bg_color'] ?? '#f5efe3';
    $textColor = $settings['text_color'] ?? '#1a1a1a';
    $animate = filter_var($settings['enable_animation'] ?? true, FILTER_VALIDATE_BOOLEAN);

    // Rəngləri təhlükəsiz saxlayırıq (style atributundan çıxmasın)
    $safe = fn ($v, $d) => preg_match('/^(#[0-9a-f]{3,8}|[a-z]+|(rgb|hsl)a?\([0-9\s.,%\/-]+\))$/i', trim((string) $v)) ? trim((string) $v) : $d;
    $bgColor = $safe($bgColor, '#f5efe3');
    $textColor = $safe($textColor, '#1a1a1a');

    $iconUrl = function ($u) {
        $u = trim((string) $u);

        if ($u === '' || preg_match('#^\s*(javascript|data|vbscript):#i', $u)) {
            return '';
        }

        return \Illuminate\Support\Str::startsWith($u, ['http://', 'https://', '//', '/']) ? $u : asset($u);
    };

    // Şəkillər icon_1 ... icon_14 ayarlarından oxunur
    $icons = [];
    for ($i = 1; $i <= 14; $i++) {
        $u = $iconUrl($settings["icon_{$i}_url"] ?? '');
        if ($u !== '') {
            $icons[$i] = $u;
        }
    }

    // Yerləşmə: [sol%, yuxarı%, ölçü(cqw), bucaq, dərinlik, öndə?, mobil sol, mobil yuxarı, mobil ölçü]
    // Sıra elə seçilib ki, az şəkil olsa da ətrafa bərabər paylansın.
    $slots = [
        [9.2, 1.5, 6.2, -8, .7, 0, 4, 6, 15],
        [75.5, 13, 7.2, 10, 1.0, 0, 72, 5, 16],
        [7.5, 37.5, 12, 0, .9, 0, 2, 54, 26],
        [52.8, 60, 10.4, 0, 1.1, 0, 62, 54, 26],
        [3.5, 66.5, 11.2, -4, .8, 0, 6, 76, 26],
        [78.5, 65.5, 6.2, 0, 1.2, 1, 74, 78, 16],
        [31.5, 70.5, 8.7, 6, .6, 0, 36, 82, 20],
        [59.8, 35.5, 9, 0, .5, 0, 62, 28, 18],
        [4.3, 33, 5.6, -6, 1.1, 0, 20, 3, 13],
        [18.6, 72, 4.9, 0, 1.3, 0, 38, 62, 14],
        [26.6, 71, 4.5, 0, .9, 0, 40, 49, 12],
        [47, 66.5, 3.6, 15, 1.2, 0, 47, 74, 10],
        [68.8, 62.5, 3.3, -8, 1.4, 1, 52, 40, 9],
        [64.5, 81, 3.1, 12, 1.3, 0, 88, 66, 9],
    ];

    $desktopCss = '';
    $mobileCss = '';
    foreach ($icons as $n => $u) {
        [$l, $t, $s, $r, $z, $f, $ml, $mt, $ms] = $slots[$n - 1];
        $desktopCss .= '#' . $uid . ' .st-' . $n . '{--l:' . $l . '%;--t:' . $t . '%;--s:' . $s . ';--r:' . $r . 'deg;--z:' . $z . ';z-index:' . ($f ? 3 : 1) . ';--dur:' . (4 + ($n % 5) * 0.9) . 's;--dl:' . (-0.7 * $n) . 's;--i:' . $n . ';}' . "\n";
        $mobileCss .= '#' . $uid . ' .st-' . $n . '{--l:' . $ml . '%;--t:' . $mt . '%;--s:' . $ms . ';}' . "\n";
    }
@endphp

<section class="rj-lb-h3{{ $animate ? ' has-motion' : '' }}" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
    <script>document.currentScript.parentNode.classList.add('is-ready');</script>

    <div class="lbh3-stickers" aria-hidden="true">
        @foreach($icons as $n => $url)
            <div class="st st-{{ $n }}">
                <div class="st-in"><img src="{{ $url }}" alt="" loading="lazy" decoding="async" draggable="false"></div>
            </div>
        @endforeach
    </div>

    <div class="lbh3-inner">
        <div class="lbh3-block">
            @if($topLabel !== '')<div class="lbh3-top">{{ $topLabel }}</div>@endif
            <h1 class="lbh3-title">{{ $title }}</h1>
            @if($bottomLabel !== '')<div class="lbh3-bottom">{{ $bottomLabel }}</div>@endif
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@900&display=swap');

        #{{ $uid }}.rj-lb-h3 {
            /* Yazıları incə tənzimləmək üçün: mənfi rəqəm yazını başlığa yaxınlaşdırır */
            --lab-top-gap: -.04em;
            --lab-bottom-gap: -.2em;

            position: relative;
            width: 100%;
            overflow: hidden;
            container-type: inline-size;
            aspect-ratio: 1890 / 714;
            min-height: 380px;
            box-sizing: border-box;
            background-image: linear-gradient(115deg, rgba(255,255,255,.35), rgba(255,255,255,0) 60%);
        }

        #{{ $uid }} .lbh3-inner { position: absolute; inset: 0; z-index: 2; display: flex; justify-content: center; align-items: flex-start; padding-top: 14%; pointer-events: none; }
        #{{ $uid }} .lbh3-block { position: relative; display: inline-block; }

        #{{ $uid }} .lbh3-title {
            margin: 0; display: inline-block; white-space: nowrap;
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-weight: 900;
            font-size: var(--ts, clamp(40px, 13.4cqw, 300px));
            line-height: .86;
            letter-spacing: -.045em; color: inherit;
        }

        #{{ $uid }} :is(.lbh3-top, .lbh3-bottom) {
            position: absolute; white-space: nowrap; text-transform: uppercase;
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-weight: 900;
            font-size: clamp(16px, 2.7cqw, 52px);
            line-height: 1; letter-spacing: -.02em;
        }
        #{{ $uid }} .lbh3-top { left: 0; bottom: 100%; margin-bottom: var(--lab-top-gap); }
        #{{ $uid }} .lbh3-bottom { right: 0; top: 100%; margin-top: var(--lab-bottom-gap); }

        /* Stikerlər */
        #{{ $uid }} .lbh3-stickers { position: absolute; inset: 0; }
        #{{ $uid }} .st {
            position: absolute; left: var(--l); top: var(--t); width: calc(var(--s) * 1vw);
            transform: translate3d(calc(var(--px, 0) * var(--z, 1) * -1.6cqw), calc(var(--py, 0) * var(--z, 1) * -1.2cqw + var(--sy, 0) * var(--z, 1) * 4cqw), 0);
        }
        @supports (width: 1cqw) { #{{ $uid }} .st { width: calc(var(--s) * 1cqw); } }

        #{{ $uid }} .st-in { transform: rotate(var(--r, 0deg)); pointer-events: auto; transition: transform .6s cubic-bezier(.3,1.6,.5,1); }
        #{{ $uid }} .st-in:hover { transform: rotate(calc(var(--r, 0deg) + 10deg)) scale(1.14); }
        #{{ $uid }} .st img { display: block; width: 100%; height: auto; user-select: none; filter: drop-shadow(0 .8cqw 1.2cqw rgba(60,35,10,.16)); }
        #{{ $uid }}.has-motion .st img { animation: lbh3Float var(--dur, 5s) ease-in-out infinite alternate; animation-delay: var(--dl, 0s); }

        /* Açılış */
        #{{ $uid }}.is-ready .st-in { transform: scale(0) rotate(calc(var(--r, 0deg) - 50deg)); opacity: 0; }
        #{{ $uid }}.is-ready.is-in .st-in { transform: rotate(var(--r, 0deg)); opacity: 1; transition: transform .9s cubic-bezier(.3,1.6,.5,1) calc(var(--i, 0) * 70ms + 250ms), opacity .4s ease calc(var(--i, 0) * 70ms + 250ms); }
        #{{ $uid }}.is-ready.is-in .st-in:hover { transform: rotate(calc(var(--r, 0deg) + 10deg)) scale(1.14); transition-delay: 0s; }
        #{{ $uid }}.is-ready .lbh3-block { opacity: 0; transform: translateY(22px); }
        #{{ $uid }}.is-ready.is-in .lbh3-block { opacity: 1; transform: none; transition: opacity .9s ease, transform 1s cubic-bezier(.2,.8,.2,1); }

        @keyframes lbh3Float {
            from { transform: translate(-.5cqw, .9cqw) rotate(-3deg); }
            to   { transform: translate(.6cqw, -1.2cqw) rotate(3.5deg); }
        }

        {!! $desktopCss !!}

        @media (max-width: 768px) {
            #{{ $uid }}.rj-lb-h3 { aspect-ratio: 4 / 5; min-height: 0; }
            #{{ $uid }} .lbh3-inner { padding-top: 26%; }
            #{{ $uid }} .lbh3-title { font-size: var(--ts, 14cqw); }
            #{{ $uid }} :is(.lbh3-top, .lbh3-bottom) { font-size: 3.6cqw; }
            {!! $mobileCss !!}
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} * { animation: none !important; transition: none !important; }
            #{{ $uid }}.is-ready :is(.st-in, .lbh3-block) { opacity: 1; transform: rotate(var(--r, 0deg)); }
            #{{ $uid }}.is-ready .lbh3-block { transform: none; }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var title = root.querySelector('.lbh3-title');

        // Başlıq konteynerin ~80%-nə (telefonda 90%) sığacaq ölçüdə qurulur: qısa və uzun sözlər üçün eyni
        function fit() {
            if (!title) return;
            root.style.removeProperty('--ts');
            var size = parseFloat(getComputedStyle(title).fontSize);
            var w = title.offsetWidth;
            if (!w) return;
            var target = root.clientWidth * (root.clientWidth <= 768 ? 0.9 : 0.8);
            var next = Math.max(28, Math.min(size * target / w, root.clientWidth * 0.19));
            root.style.setProperty('--ts', next + 'px');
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

        // Açılış: bölmə görünəndə stikerlər sıçrayışla gəlir
        if ('IntersectionObserver' in window) {
            var seen = new IntersectionObserver(function (e) {
                if (e[0].isIntersecting) { root.classList.add('is-in'); seen.disconnect(); }
            }, { threshold: 0.2 });
            seen.observe(root);
        } else {
            root.classList.add('is-in');
        }

        // Kursor və scroll parallaksı: stikerlər dərinliyə görə fərqli sürətlə hərəkət edir
        if (!root.classList.contains('has-motion') || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var tx = 0, ty = 0, cx = 0, cy = 0, visible = false;
        var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        if (fine) {
            root.addEventListener('pointermove', function (e) {
                var r = root.getBoundingClientRect();
                tx = ((e.clientX - r.left) / r.width - 0.5) * 2;
                ty = ((e.clientY - r.top) / r.height - 0.5) * 2;
            });
            root.addEventListener('pointerleave', function () { tx = 0; ty = 0; });
        }

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (e) { visible = e[0].isIntersecting; }).observe(root);
        } else {
            visible = true;
        }

        function loop() {
            requestAnimationFrame(loop);
            if (!visible) return;

            cx += (tx - cx) * 0.07;
            cy += (ty - cy) * 0.07;

            var r = root.getBoundingClientRect();
            var vh = window.innerHeight;
            var sy = Math.max(-1, Math.min(1, ((r.top + r.height / 2) - vh / 2) / vh));

            root.style.setProperty('--px', cx.toFixed(3));
            root.style.setProperty('--py', cy.toFixed(3));
            root.style.setProperty('--sy', sy.toFixed(3));
        }
        requestAnimationFrame(loop);
    })();
    </script>
</section>