@php
    $uid = 'xv_' . substr(md5(uniqid('', true)), 0, 6);
    $base = 'https://genius.com/';

    $scenes = array_values($settings['scenes'] ?? [
        ['key' => 'wine',   'title' => 'Dəmlər sevməz şərab', 'url' => $base.'41739833/Xpert-dmlr/Dmlr-sevmz-srab', 'text' => ''],
        ['key' => 'poet',   'title' => 'Şair sərvət-fünun',   'url' => $base.'41722532/Xpert-dmlr/Sair-srvt-funun', 'text' => ''],
        ['key' => 'love',   'title' => 'Aşiqlik istedad',     'url' => $base.'41739770/Xpert-dmlr/Asiqlik-istedad-zl-mcnudan-fuzun', 'text' => ''],
        ['key' => 'desert', 'title' => 'Əzəl Məcnudan füzun', 'url' => $base.'41739770/Xpert-dmlr/Asiqlik-istedad-zl-mcnudan-fuzun', 'text' => ''],
    ]);
    $image = trim((string)($settings['image'] ?? '')) ?: (trim((string)($settings['image_fallback'] ?? '')) ?: 'https://res.cloudinary.com/fzp3fiqr/image/upload/v1798601713/Ads%C4%B1z_Tasar%C4%B1m_1.png');
@endphp

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;800&family=Noto+Serif+Display:ital,wght@1,400;1,900&display=swap">

<section class="xv" id="{{ $uid }}" lang="az" data-scene="{{ $scenes[0]['key'] ?? 'wine' }}">
    <div class="xv-bg xv-wine" aria-hidden="true"></div>
    <div class="xv-bg xv-poet" aria-hidden="true"></div>
    <div class="xv-bg xv-love" aria-hidden="true"></div>
    <div class="xv-bg xv-desert" aria-hidden="true"></div>

    <img class="xv-man" src="{{ $image }}" alt="Xpert" fetchpriority="high">

    <div class="xv-copy">
        <div class="xv-slides">
            @foreach($scenes as $i => $s)
                <article class="xv-slide {{ $i === 0 ? 'is-on' : '' }}" data-key="{{ $s['key'] }}">
                    <h2>{{ $s['title'] }}</h2>
                    @if(trim($s['text'] ?? '') !== '')
                        <p>{!! nl2br(e($s['text'])) !!}</p>
                    @endif
                    <a href="{{ $s['url'] }}" target="_blank" rel="noopener">Sözləri Genius-da oxu</a>
                </article>
            @endforeach
        </div>
        <div class="xv-dots">
            @foreach($scenes as $i => $s)
                <button type="button" class="{{ $i === 0 ? 'is-on' : '' }}" aria-label="{{ $s['title'] }}"></button>
            @endforeach
        </div>
    </div>

    <svg class="xv-wave" aria-hidden="true">
        <path class="xv-wave-back"></path>
        <path class="xv-wave-front"></path>
    </svg>
</section>

<style>
    #{{ $uid }} {
        color-scheme: dark;
        position: relative;
        isolation: isolate;
        overflow: hidden;
        height: 100vh;
        height: 100svh;
        min-height: 620px;
        background: #0a0507;
        color: #f8edea;
        font-family: 'Noto Sans', Arial, sans-serif;
    }
    #{{ $uid }} .xv-bg { position: absolute; inset: 0; z-index: -2; opacity: 0; transition: opacity 1s; }
    #{{ $uid }}[data-scene="wine"] .xv-wine,
    #{{ $uid }}[data-scene="poet"] .xv-poet,
    #{{ $uid }}[data-scene="love"] .xv-love,
    #{{ $uid }}[data-scene="desert"] .xv-desert { opacity: 1; }
    #{{ $uid }} .xv-wine { background: radial-gradient(70% 90% at 74% 85%, #741330, rgba(92, 13, 34, .45) 50%, transparent 100%); }
    #{{ $uid }} .xv-poet { background: radial-gradient(70% 90% at 74% 75%, rgba(176, 124, 46, .55), transparent); }
    #{{ $uid }} .xv-love { background: radial-gradient(45% 70% at 62% 65%, rgba(255, 61, 110, .45), transparent), radial-gradient(45% 70% at 86% 65%, rgba(150, 40, 160, .45), transparent); }
    #{{ $uid }} .xv-desert { background: radial-gradient(circle at 86% 24%, #f4dcae 0 42px, rgba(244, 220, 174, .15) 44px, transparent 160px), radial-gradient(90% 75% at 70% 108%, #7a3f1c, transparent); }

    #{{ $uid }} .xv-man {
        --fade-start: 70%;
        --fade-end: 89%;
        position: absolute;
        z-index: -1;
        right: 6%;
        bottom: 0;
        height: 86%;
        width: auto;
        max-width: none;
        transform: translateY(calc(var(--p, 0) * -90px));
        -webkit-mask-image: linear-gradient(90deg, #000 var(--fade-start), transparent var(--fade-end)), linear-gradient(#000 68%, transparent 98%);
        -webkit-mask-composite: source-in;
        mask-image: linear-gradient(90deg, #000 var(--fade-start), transparent var(--fade-end)), linear-gradient(#000 68%, transparent 98%);
        mask-composite: intersect;
    }

    #{{ $uid }} .xv-copy {
        height: 100%;
        width: min(1280px, 100%);
        margin: 0 auto;
        padding: 80px 32px 32px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 36px;
        opacity: calc(1 - var(--p, 0) * .6);
        transform: translateY(calc(var(--p, 0) * -160px));
    }
    #{{ $uid }} .xv-slides { display: grid; max-width: 620px; }
    #{{ $uid }} .xv-slide {
        grid-area: 1 / 1;
        align-self: center;
        visibility: hidden;
        opacity: 0;
        transform: translateY(-90px) scale(1.08);
        transition: opacity .6s, transform .7s cubic-bezier(.2, .9, .3, 1), visibility .7s;
    }
    #{{ $uid }} .xv-slide.is-on { visibility: visible; opacity: 1; transform: none; }
    #{{ $uid }} .xv-slide.is-out { transform: translateY(50px) scale(.92); }
    #{{ $uid }} h2 { margin: 0 0 24px; color: inherit; font: italic 900 clamp(2.8rem, 6.5vw, 6rem)/1.1 'Noto Serif Display', Georgia, serif; }
    #{{ $uid }} p { margin: 0 0 20px; font: italic 400 1.2rem/1.7 'Noto Serif Display', Georgia, serif; }
    #{{ $uid }} a { color: inherit; font-weight: 800; text-underline-offset: 6px; }

    #{{ $uid }} .xv-dots { display: flex; gap: 10px; }
    #{{ $uid }} .xv-dots button { width: 34px; height: 4px; padding: 0; border: 0; border-radius: 4px; background: rgba(248, 237, 234, .25); cursor: pointer; }
    #{{ $uid }} .xv-dots button.is-on { background: #ff4d70; }

    #{{ $uid }} .xv-wave { position: absolute; inset: 0; width: 100%; height: 100%; z-index: 2; pointer-events: none; opacity: 0; }
    #{{ $uid }} .xv-wave-back { fill: rgba(116, 19, 48, .55); }
    #{{ $uid }} .xv-wave-front { fill: none; stroke: #ff4d70; stroke-width: 6; }

    @media (max-width: 900px) {
        #{{ $uid }} .xv-man { right: -12%; height: 60%; opacity: .7; }
        #{{ $uid }} .xv-copy { justify-content: flex-start; padding: 104px 20px 24px; gap: 24px; }
    }
    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} * { transition: none !important; }
    }
</style>

<script>
(function () {
    const root = document.getElementById(@json($uid));
    const slides = root.querySelectorAll('.xv-slide');
    const dots = root.querySelectorAll('.xv-dots button');
    const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let current = 0, timer;

    function show(next) {
        if (next === current) return;
        slides.forEach((s, i) => {
            s.classList.toggle('is-on', i === next);
            s.classList.toggle('is-out', i === current);
        });
        dots.forEach((d, i) => d.classList.toggle('is-on', i === next));
        root.dataset.scene = slides[next].dataset.key;
        current = next;
    }
    function play() {
        clearInterval(timer);
        if (!still && slides.length > 1) timer = setInterval(() => show((current + 1) % slides.length), 3500);
    }
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); play(); }));
    play();

    if (still) return;

    const svg = root.querySelector('.xv-wave');
    const back = root.querySelector('.xv-wave-back');
    const front = root.querySelector('.xv-wave-front');
    let target = 0, progress = 0, running = false;

    function points(w, base, amp, phase) {
        const list = [];
        for (let i = 0; i <= 60; i++) {
            const y = base + Math.sin(i / 60 * Math.PI * 3 + phase) * amp;
            list.push([+(w * i / 60).toFixed(1), +y.toFixed(1)]);
        }
        return list;
    }
    function line(list) {
        return list.map(([x, y]) => x + ' ' + y).join(' L ');
    }
    function draw(p) {
        root.style.setProperty('--p', p.toFixed(3));
        if (p <= 0) {
            root.style.clipPath = '';
            svg.style.opacity = 0;
            return;
        }
        const w = root.offsetWidth;
        const h = root.offsetHeight;
        const swell = Math.sin(p * Math.PI);
        const base = h * (1 - p);
        const edge = points(w, base, swell * 60, p * 10);
        const crest = points(w, base - swell * 50, swell * 45, p * 10 + 1.8);
        const clip = edge.slice().reverse().map(([x, y]) => x + 'px ' + y + 'px').join(',');

        root.style.clipPath = 'polygon(0px 0px,' + w + 'px 0px,' + clip + ')';
        back.setAttribute('d', 'M ' + line(crest) + ' L ' + line(edge.slice().reverse()) + ' Z');
        front.setAttribute('d', 'M ' + line(edge));
        svg.style.opacity = Math.min(swell * 3, 1);
    }
    function tick() {
        progress += (target - progress) * .12;
        if (Math.abs(target - progress) < .001) progress = target;
        draw(progress);
        running = progress !== target;
        if (running) requestAnimationFrame(tick);
    }
    function update() {
        target = Math.min(Math.max(-root.getBoundingClientRect().top / (root.offsetHeight * .8), 0), 1);
        if (!running) { running = true; requestAnimationFrame(tick); }
    }
    window.addEventListener('scroll', update, { passive: true, capture: true });
    window.addEventListener('resize', update, { passive: true });
    update();
})();
</script>