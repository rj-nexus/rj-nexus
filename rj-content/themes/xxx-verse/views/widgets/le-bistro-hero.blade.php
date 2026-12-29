@php
    $uid = 'lbhero_' . substr(md5(uniqid('', true)), 0, 8);

    $resolveMedia = function (string $media): string {
        $media = trim($media);
        if ($media === '' || preg_match('#^\s*(javascript|data|vbscript):#i', $media)) return '';
        if (preg_match('#^(https?:)?//#i', $media)) return $media;

        $path = ltrim($media, '/');

        if (\Illuminate\Support\Str::startsWith($path, ['media/', 'storage/', 'uploads/', 'assets/', 'rj-content/', 'images/'])) {
            return asset($path);
        }

        return \Illuminate\Support\Facades\Storage::url($path);
    };

    $overlayOpacity = max(0, min(100, (int) ($settings['overlay_opacity'] ?? 40)));
    $badgeText = trim((string) ($settings['badge_text'] ?? __('Est. 2026 · Paris')));
    $title = trim((string) ($settings['title'] ?? __('A Taste of France')));
    $subtitle = trim((string) ($settings['subtitle'] ?? __('Where every dish tells a story and every evening becomes a memory.')));
    $btnText = trim((string) ($settings['btn_text'] ?? __('Reserve a Table')));
    $btnUrl = trim((string) ($settings['btn_url'] ?? '#reservation'));

    $fallbacks = [
        1 => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797814168/01.webp',
        2 => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797814168/03.webp',
        3 => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797814168/02.webp',
    ];

    $images = [];
    for ($i = 1; $i <= 3; $i++) {
        $mediaUrl = $resolveMedia((string) ($settings["image_{$i}"] ?? ''));
        $url = $mediaUrl !== '' ? $mediaUrl : $fallbacks[$i];
        $images[] = [
            'url' => $url,
            'position' => $settings["image_{$i}_position"] ?? 'center',
        ];
    }

    $words = preg_split('/\s+/u', $title);
    $c = 0;
@endphp

<section class="rj-lb-hero" id="{{ $uid }}">
    <div class="lbh-stage">
        <div class="lbh-window">
            @foreach($images as $i => $img)
                <div class="lbh-slide {{ $i === 0 ? 'is-active' : '' }}" style="background-image:url('{{ $img['url'] }}');background-position:{{ $img['position'] }}"></div>
            @endforeach
            <div class="lbh-shade" style="opacity:{{ $overlayOpacity / 100 }}"></div>
        </div>

        <div class="lbh-content">
            @if($badgeText)<p class="lbh-badge">{{ $badgeText }}</p>@endif

            <h1 class="lbh-title" aria-label="{{ $title }}">
                @foreach($words as $word)
                    <span class="lbh-word" aria-hidden="true">@foreach(mb_str_split($word) as $char)<span class="lbh-char"><span style="animation-delay:{{ 0.2 + $c++ * 0.05 }}s">{{ $char }}</span></span>@endforeach</span>
                @endforeach
            </h1>

            <div class="lbh-fade">
                @if($subtitle)<p class="lbh-sub">{{ $subtitle }}</p>@endif
                @if($btnText && $btnUrl)
                    <a href="{{ $btnUrl }}" class="lbh-btn"><span>{{ $btnText }}</span><i aria-hidden="true">→</i></a>
                @endif
            </div>
        </div>

        <div class="lbh-leaves" aria-hidden="true"></div>

        <div class="lbh-dots">
            @foreach($images as $i => $img)
                <button type="button" class="{{ $i === 0 ? 'is-active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>
            @endforeach
        </div>
    </div>
</section>

<style>
    #{{ $uid }} { position: relative; height: 240vh; background: var(--rj-footer-bg, #2d2418); color: #faf6f0; }
    #{{ $uid }} .lbh-stage { position: sticky; top: 0; height: 100vh; height: 100svh; min-height: 560px; overflow: hidden; display: grid; place-items: center; }
    #{{ $uid }} .lbh-window { position: absolute; inset: 0; background: #14100b; }
    #{{ $uid }} .lbh-slide { position: absolute; inset: 0; background-size: cover; opacity: 0; transform: scale(1.12); transition: opacity 1.4s, transform 7s; }
    #{{ $uid }} .lbh-slide.is-active { opacity: 1; transform: scale(1); }
    #{{ $uid }} .lbh-shade { position: absolute; inset: 0; background: #0a0705; }
    #{{ $uid }} .lbh-content { position: relative; z-index: 2; text-align: center; padding: 0 20px; max-width: 1100px; }
    #{{ $uid }} .lbh-badge { margin: 0 0 20px; font-style: italic; font-size: 18px; color: var(--rj-primary, #e2c27a); font-family: var(--rj-font-heading, 'Playfair Display', serif); }
    #{{ $uid }} .lbh-title { display: flex; flex-wrap: wrap; justify-content: center; column-gap: .25em; margin: 0 0 24px; font: 700 clamp(48px, 9vw, 130px)/1.05 var(--rj-font-heading, 'Playfair Display', serif); color: #faf6f0; text-shadow: 0 6px 30px rgba(0,0,0,.6); }
    #{{ $uid }} .lbh-word { display: inline-flex; white-space: nowrap; }
    #{{ $uid }} .lbh-char { display: inline-block; will-change: transform; }
    #{{ $uid }} .lbh-char > span { display: inline-block; animation: lbhRise .9s cubic-bezier(.2,1.5,.4,1) both; }
    #{{ $uid }} .lbh-sub { max-width: 620px; margin: 0 auto 36px; font-size: clamp(16px, 1.5vw, 21px); line-height: 1.6; }

    #{{ $uid }} .lbh-btn { position: relative; isolation: isolate; overflow: hidden; display: inline-flex; align-items: center; gap: 18px; padding: 9px 9px 9px 30px; border-radius: 60px; background: #faf6f0; color: #2d2418; text-decoration: none; font: italic 600 19px var(--rj-font-heading, 'Playfair Display', serif); box-shadow: 0 0 0 4px rgba(20,16,11,.5), 0 0 0 5px var(--rj-primary, #c9a961); transition: color .4s, transform .3s; }
    #{{ $uid }} .lbh-btn::before { content: ''; position: absolute; z-index: -1; left: -10%; top: 100%; width: 120%; height: 260%; border-radius: 42%; background: var(--rj-secondary, #8b2635); transition: top .6s, transform 1.2s; }
    #{{ $uid }} .lbh-btn:is(:hover, :focus-visible) { color: #faf6f0; transform: translateY(-3px); }
    #{{ $uid }} .lbh-btn:is(:hover, :focus-visible)::before { top: -60%; transform: rotate(180deg); }
    #{{ $uid }} .lbh-btn i { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; background: var(--rj-secondary, #8b2635); color: #faf6f0; font-style: normal; transition: .4s; }
    #{{ $uid }} .lbh-btn:hover i { background: #faf6f0; color: #8b2635; transform: rotate(-45deg); }

    #{{ $uid }} .lbh-leaves { position: absolute; inset: 0; z-index: 3; pointer-events: none; overflow: hidden; }
    #{{ $uid }} .lbh-leaf { position: absolute; left: 0; top: 0; will-change: transform; filter: drop-shadow(0 8px 6px rgba(0,0,0,.35)); }
    #{{ $uid }} .lbh-dots { position: absolute; z-index: 4; bottom: 28px; display: flex; gap: 10px; }
    #{{ $uid }} .lbh-dots button { width: 12px; height: 12px; padding: 0; border: 1px solid #faf6f0; border-radius: 50%; background: transparent; cursor: pointer; transition: .3s; }
    #{{ $uid }} .lbh-dots button.is-active { width: 36px; border-radius: 8px; background: #faf6f0; }
    @keyframes lbhRise { from { opacity: 0; transform: translateY(80px) rotate(14deg); } }

    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} { height: auto; }
        #{{ $uid }} .lbh-stage { position: relative; }
        #{{ $uid }} .lbh-leaves { display: none; }
        #{{ $uid }} * { animation: none !important; transition: none !important; }
    }
</style>

<script>
(() => {
    const root = document.getElementById(@js($uid));
    if (!root) return;
    const $ = s => root.querySelectorAll('.' + s);
    const slides = $('lbh-slide'), dots = root.querySelectorAll('.lbh-dots button'), chars = $('lbh-char');
    const win = $('lbh-window')[0], fade = $('lbh-fade')[0], content = $('lbh-content')[0], layer = $('lbh-leaves')[0];

    let current = 0, timer;
    const go = n => {
        slides[current].classList.remove('is-active'); dots[current].classList.remove('is-active');
        current = n % slides.length;
        slides[current].classList.add('is-active'); dots[current].classList.add('is-active');
    };
    const play = () => { clearInterval(timer); timer = setInterval(() => go(current + 1), 5000); };
    dots.forEach((d, i) => d.addEventListener('click', () => { go(i); play(); }));
    play();

    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const rand = (a, b) => a + Math.random() * (b - a);
    const colors = ['#8b2635', '#b5472f', '#c9842f', '#c9a961', '#6d7a36'];
    const count = innerWidth < 700 ? 34 : 70;
    const leaves = Array.from({ length: count }, (_, i) => {
        const el = document.createElement('div'), size = rand(34, 100);
        el.className = 'lbh-leaf';
        el.innerHTML = `<svg width="${size}" height="${size}" viewBox="0 0 100 100"><path fill="${colors[i % colors.length]}" d="M50 4C80 22 92 52 50 84C8 52 20 22 50 4Z"/><path stroke="#3a2416" stroke-width="2" fill="none" d="M50 14V98M50 40L68 30M50 56L30 44M50 68L66 56"/></svg>`;
        layer.appendChild(el);
        return { el, x: rand(-.05, 1), y: rand(-.1, 1), delay: rand(0, .4), spin: rand(-400, 400), phase: rand(0, 6), idle: i < 8 };
    });
    const scatter = Array.from(chars, () => ({ x: rand(-45, 45), y: rand(-45, 30), r: rand(-200, 200) }));
    const clamp = v => Math.min(1, Math.max(0, v));

    let visible = true;
    new IntersectionObserver(e => visible = e[0].isIntersecting).observe(root);

    let smooth = 0;
    const frame = time => {
        requestAnimationFrame(frame);
        if (!visible) return;
        const box = root.getBoundingClientRect(), w = innerWidth, h = innerHeight;
        const target = clamp(-box.top / Math.max(1, box.height - h));
        smooth += (target - smooth) * .09;

        const s = clamp((smooth - .05) / .55);
        chars.forEach((ch, i) => {
            const k = scatter[i];
            ch.style.transform = `translate(${k.x * s}vw, ${k.y * s}vh) rotate(${k.r * s}deg) scale(${1 + s * .5})`;
        });
        content.style.opacity = 1 - clamp((smooth - .45) / .3);
        fade.style.opacity = 1 - clamp(smooth / .3);
        fade.style.transform = `translateY(${smooth * 160}px)`;
        fade.style.visibility = smooth > .3 ? 'hidden' : 'visible';

        leaves.forEach(l => {
            const t = clamp((smooth - .1 - l.delay) / .45);
            let x, y;
            if (l.idle && t === 0) {
                x = l.x * w + Math.sin(time / 900 + l.phase) * 40;
                y = ((time / 14000 + l.phase / 6) % 1) * (h + 200) - 100;
            } else {
                x = -200 + t * (w + 400) + (l.x - .5) * w * .5;
                y = l.y * h + Math.sin(t * 7 + l.phase) * 90 - t * 120;
            }
            l.el.style.opacity = l.idle || (t > 0 && t < 1) ? 1 : 0;
            l.el.style.transform = `translate(${x}px, ${y}px) rotate(${l.spin * t + time / 40 * (l.spin > 0 ? 1 : -1)}deg) rotateX(${time / 12 + l.phase * 60}deg)`;
        });

        const a = clamp((smooth - .5) / .5);
        win.style.clipPath = `inset(${a * 30}% ${a * 38}% ${a * 12}% ${a * 38}% round ${a * 50}vw ${a * 50}vw 0 0)`;
        win.style.opacity = 1 - clamp((smooth - .85) / .15);
    };
    requestAnimationFrame(frame);
})();
</script>