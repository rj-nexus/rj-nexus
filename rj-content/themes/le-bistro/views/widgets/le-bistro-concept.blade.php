@php
    $uid = 'lbcon_' . substr(md5(uniqid('', true)), 0, 8);
    $heading = trim((string) ($settings['heading'] ?? 'Concept'));
    $eyebrow = trim((string) ($settings['eyebrow'] ?? ''));

    $blocks = [];
    for ($i = 1; $i <= 3; $i++) {
        $b = [
            'title' => trim((string) ($settings["block_{$i}_title"] ?? '')),
            'text'  => trim((string) ($settings["block_{$i}_text"] ?? '')),
            'image' => trim((string) ($settings["block_{$i}_image"] ?? '')),
        ];
        if (implode('', $b) !== '') $blocks[] = $b;
    }

    if (empty($blocks)) {
        $blocks = [
            ['title' => __('Our Philosophy'), 'text' => __('A few steps from the Grand Boulevards, Le Bistro welcomes you into a warm corner of Paris, where good food and unhurried evenings come first.'), 'image' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797816603/concept01.webp'],
            ['title' => __('Our Ingredients'), 'text' => __('Every morning our chef selects the finest produce from local markets. Seasonal, organic and full of flavor, each ingredient is chosen with care.'), 'image' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797816603/concept02.webp'],
        ];
    }
@endphp

<section class="rj-lb-concept" id="{{ $uid }}">
    <svg class="lbc-waves" viewBox="0 0 1200 800" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 260C150 40 380 210 520 90S900 0 1200 170V0H0Z"/>
        <path d="M0 640C220 520 330 760 620 650S980 430 1200 560V800H0Z"/>
    </svg>

    <header class="lbc-head">
        @if($eyebrow)<p>{{ $eyebrow }}</p>@endif
        <h2>{{ $heading }}</h2>
    </header>

    <div class="lbc-grid">
        <div class="lbc-media">
            <div class="lbc-frame">
                @foreach($blocks as $i => $b)
                    <div class="lbc-img {{ $i === 0 ? 'is-active' : '' }}" @if($b['image']) style="background-image:url('{{ $b['image'] }}')" @endif></div>
                @endforeach
            </div>

            <svg class="lbc-glass" viewBox="0 0 120 260" aria-hidden="true">
                <defs><clipPath id="{{ $uid }}_bowl"><path d="M28 105H92C98 150 86 188 60 190C34 188 22 150 28 105Z"/></clipPath></defs>
                <path class="lbc-stream" d="M60 58V186"/>
                <g clip-path="url(#{{ $uid }}_bowl)">
                    <g class="lbc-level"><path class="lbc-wave" d="M-40 0q20-7 40 0t40 0t40 0t40 0t40 0V100H-40Z"/></g>
                </g>
                <path class="lbc-line" d="M28 105H92C98 150 86 188 60 190C34 188 22 150 28 105ZM60 190V244M34 247Q60 238 86 247M36 118Q34 148 45 168"/>
                <g transform="translate(60 56) rotate(122)">
                    <path class="lbc-bottle" d="M-6 0H6V30C6 40 17 42 17 56V104Q17 110 11 110H-11Q-17 110-17 104V56C-17 42-6 40-6 30Z"/>
                    <path fill="#f5ede0" d="M-17 64H17V88H-17Z"/>
                </g>
            </svg>
        </div>

        <div class="lbc-texts">
            @foreach($blocks as $i => $b)
                <article class="lbc-block {{ $i === 0 ? 'is-active' : '' }}">
                    @if($b['title'])
                        <h3>@foreach(preg_split('/\s+/u', $b['title']) as $k => $word)<span><span style="transition-delay:{{ $k * 0.09 }}s">{{ $word }}</span></span> @endforeach</h3>
                    @endif
                    @if($b['text'])<p>{{ $b['text'] }}</p>@endif
                </article>
            @endforeach
        </div>
    </div>
</section>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,900&display=swap');

    /* overflow: clip istifadə olunur, çünki overflow: hidden sticky-ni pozur */
    #{{ $uid }} { --bg: var(--rj-concept-bg, #00956a); position: relative; overflow: clip; background: var(--bg); color: #fffaf0; padding-top: 90px; }
    #{{ $uid }} .lbc-waves { position: absolute; inset: 0; width: 100%; height: 100%; fill: rgba(255,255,255,.14); }
    #{{ $uid }} .lbc-head { position: relative; text-align: center; padding: 0 20px 20px; }
    #{{ $uid }} .lbc-head p { margin: 0 0 8px; font-style: italic; }
    #{{ $uid }} h2, #{{ $uid }} h3 { font-family: 'Fraunces', var(--rj-font-heading, serif); font-weight: 900; color: #fffaf0; line-height: 1; }
    #{{ $uid }} h2 { margin: 0; font-size: clamp(56px, 9vw, 130px); }
    #{{ $uid }} .lbc-grid { position: relative; display: grid; grid-template-columns: 1fr 1fr; column-gap: 70px; max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    #{{ $uid }} .lbc-media { grid-column: 2; grid-row: 1; align-self: start; position: sticky; top: 0; height: 100vh; display: grid; place-items: center; }
    #{{ $uid }} .lbc-frame { position: relative; width: 100%; max-width: 490px; height: min(76vh, 620px); border-radius: 36px; overflow: hidden; background: #f5ede0; box-shadow: 0 30px 60px rgba(0,0,0,.22); }
    #{{ $uid }} .lbc-img { position: absolute; inset: 0; background: center / cover; clip-path: circle(0 at 0 100%); transition: clip-path 1.1s cubic-bezier(.7,0,.2,1); }
    #{{ $uid }} .lbc-img.is-active { clip-path: circle(150% at 0 100%); }

    #{{ $uid }} .lbc-glass { position: absolute; z-index: 2; bottom: 6vh; left: -60px; width: 150px; overflow: visible; filter: drop-shadow(0 12px 10px rgba(0,0,0,.3)); }
    #{{ $uid }} .lbc-line { fill: none; stroke: #fffaf0; stroke-width: 2.5; stroke-linecap: round; }
    #{{ $uid }} .lbc-wave { fill: #8b2635; animation: lbcWave 1.6s linear infinite; }
    #{{ $uid }} .lbc-level { transform: translateY(176px); transition: transform .3s ease-out; }
    #{{ $uid }} .lbc-stream { stroke: #8b2635; stroke-width: 4; stroke-linecap: round; stroke-dasharray: 130; stroke-dashoffset: 130; transition: stroke-dashoffset .4s; }
    #{{ $uid }} .is-pouring .lbc-stream { stroke-dashoffset: 0; }
    #{{ $uid }} .lbc-bottle { fill: #24402f; stroke: #fffaf0; stroke-width: 1.5; }
    @keyframes lbcWave { to { transform: translateX(40px); } }

    #{{ $uid }} .lbc-texts { grid-column: 1; grid-row: 1; }
    #{{ $uid }} .lbc-block { min-height: 100vh; display: flex; flex-direction: column; justify-content: center; }
    #{{ $uid }} h3 { margin: 0 0 24px; font-size: clamp(36px, 4.6vw, 66px); }
    #{{ $uid }} h3 > span { display: inline-block; overflow: hidden; vertical-align: top; padding-bottom: .15em; }
    #{{ $uid }} h3 > span > span { display: inline-block; transform: translateY(120%) rotate(6deg); transition: transform .8s cubic-bezier(.2,1.2,.3,1); }
    #{{ $uid }} .is-active h3 > span > span { transform: none; }
    #{{ $uid }} .lbc-block p { max-width: 480px; margin: 0; font-size: 19px; line-height: 1.75; color: #fffaf0; opacity: 0; transform: translateY(24px); transition: .8s .25s; }
    #{{ $uid }} .lbc-block.is-active p { opacity: 1; transform: none; }

    @media (max-width: 900px) {
        #{{ $uid }} .lbc-grid { display: block; }
        #{{ $uid }} .lbc-media { height: 52vh; background: var(--bg); z-index: 3; }
        #{{ $uid }} .lbc-frame { height: 46vh; border-radius: 24px; }
        #{{ $uid }} .lbc-glass { width: 90px; left: -10px; bottom: 0; }
        #{{ $uid }} .lbc-block { min-height: 70vh; justify-content: flex-start; padding-top: 40px; }
    }
    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} * { animation: none !important; transition: none !important; }
    }
</style>

<script>
(() => {
    const root = document.getElementById(@js($uid));
    if (!root) return;
    const texts = root.querySelector('.lbc-texts'), media = root.querySelector('.lbc-media');
    const blocks = root.querySelectorAll('.lbc-block'), images = root.querySelectorAll('.lbc-img');
    const level = root.querySelector('.lbc-level');
    let stop, ticking = false;

    const update = () => {
        ticking = false;
        const box = texts.getBoundingClientRect();
        const line = window.innerHeight * (window.innerWidth <= 900 ? .75 : .5);
        const p = Math.min(1, Math.max(0, (line - box.top) / box.height));
        const active = Math.min(blocks.length - 1, Math.floor(p * blocks.length));
        blocks.forEach((b, i) => b.classList.toggle('is-active', i === active));
        images.forEach((img, i) => img.classList.toggle('is-active', i <= active));
        // boş qədəh 190px-də, dolu 122px-də
        level.style.transform = `translateY(${190 - p * 68}px)`;
        return p;
    };

    window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            const p = update();
            media.classList.toggle('is-pouring', p > 0 && p < 1);
            clearTimeout(stop);
            stop = setTimeout(() => media.classList.remove('is-pouring'), 250);
        });
    }, { passive: true });
    update();
})();
</script>