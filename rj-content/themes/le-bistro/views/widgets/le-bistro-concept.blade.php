@php
    $uid = 'lbcon_' . substr(md5(uniqid('', true)), 0, 8);
    $heading = trim((string) ($settings['heading'] ?? 'Concept'));
    $eyebrow = trim((string) ($settings['eyebrow'] ?? ''));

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

    $fallbacks = [
        1 => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797816603/concept01.webp',
        2 => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797816603/concept02.webp',
    ];

    $blocks = [];
    for ($i = 1; $i <= 3; $i++) {
        $mediaUrl = $resolveMedia((string) ($settings["block_{$i}_image"] ?? ''));
        $url = $mediaUrl !== '' ? $mediaUrl : ($fallbacks[$i] ?? '');
        $b = [
            'title' => trim((string) ($settings["block_{$i}_title"] ?? '')),
            'text'  => trim((string) ($settings["block_{$i}_text"] ?? '')),
            'image' => $url,
        ];
        if (implode('', $b) !== '') $blocks[] = $b;
    }

    if (empty($blocks)) {
        $blocks = [
            ['title' => __('Our Philosophy'), 'text' => __('A few steps from the Grand Boulevards, Le Bistro welcomes you into a warm corner of Paris, where good food and unhurried evenings come first.'), 'image' => $fallbacks[1]],
            ['title' => __('Our Ingredients'), 'text' => __('Every morning our chef selects the finest produce from local markets. Seasonal, organic and full of flavor, each ingredient is chosen with care.'), 'image' => $fallbacks[2]],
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
                <defs>
                    <clipPath id="{{ $uid }}_bowl"><path d="M34 20H86C100 70 96 128 60 134C24 128 20 70 34 20Z"/></clipPath>
                    <linearGradient id="{{ $uid }}_wine" x1="0" y1="0" x2="1" y2="1">
                        <stop stop-color="#a3324d" stop-opacity=".45"/><stop offset=".6" stop-color="#6d1028" stop-opacity=".75"/><stop offset="1" stop-color="#3d0716" stop-opacity=".85"/>
                    </linearGradient>
                    <linearGradient id="{{ $uid }}_glass" x1="0" x2="1">
                        <stop stop-color="#fff" stop-opacity=".55"/><stop offset=".3" stop-color="#fff" stop-opacity=".08"/><stop offset=".8" stop-color="#fff" stop-opacity=".05"/><stop offset="1" stop-color="#fff" stop-opacity=".4"/>
                    </linearGradient>
                </defs>
                <path fill="url(#{{ $uid }}_glass)" d="M34 20H86C100 70 96 128 60 134C24 128 20 70 34 20Z"/>
                <g clip-path="url(#{{ $uid }}_bowl)">
                    <g class="lbc-level">
                        <rect x="0" y="0" width="120" height="140" fill="url(#{{ $uid }}_wine)"/>
                        <ellipse cx="60" cy="0" rx="42" ry="4" fill="#c4627a" opacity=".6"/>
                    </g>
                </g>
                <g fill="none" stroke="#fff" stroke-linecap="round">
                    <path stroke-width="1" d="M34 20H86C100 70 96 128 60 134C24 128 20 70 34 20ZM60 134V232M32 236Q60 226 88 236Q60 244 32 236Z"/>
                    <ellipse stroke-width=".7" cx="60" cy="20" rx="26" ry="3.5"/>
                    <path stroke-width="3" opacity=".65" d="M38 34C31 62 32 92 43 112"/>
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

    #{{ $uid }} { --bg: var(--rj-concept-bg, #f0c988); position: relative; overflow: clip; background: var(--bg); color: #4a1f28; padding-top: 90px; }
    #{{ $uid }} .lbc-waves { position: absolute; inset: 0; width: 100%; height: 100%; fill: rgba(255,248,232,.38); }
    #{{ $uid }} .lbc-head { position: relative; text-align: center; padding: 0 20px 20px; }
    #{{ $uid }} .lbc-head p { margin: 0 0 8px; font-style: italic; }
    #{{ $uid }} h2, #{{ $uid }} h3 { font-family: 'Fraunces', var(--rj-font-heading, serif); font-weight: 900; color: #5b1f2a; line-height: 1; }
    #{{ $uid }} h2 { margin: 0; font-size: clamp(56px, 9vw, 130px); }
    #{{ $uid }} .lbc-grid { position: relative; display: grid; grid-template-columns: 1fr 1fr; column-gap: 70px; max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    #{{ $uid }} .lbc-media { grid-column: 2; grid-row: 1; align-self: start; position: sticky; top: var(--lbc-top, 90px); height: calc(100vh - var(--lbc-top, 90px)); display: grid; place-items: center; }
    #{{ $uid }} .lbc-frame { position: relative; width: 100%; max-width: 490px; height: min(620px, calc(100vh - var(--lbc-top, 90px) - 48px)); border-radius: 36px; overflow: hidden; background: #f8e3bd; box-shadow: 0 30px 60px rgba(91,31,42,.22); }
    #{{ $uid }} .lbc-img { position: absolute; inset: 0; background: center / cover; clip-path: circle(0 at 0 100%); transition: clip-path 1.1s cubic-bezier(.7,0,.2,1); }
    #{{ $uid }} .lbc-img.is-active { clip-path: circle(150% at 0 100%); }

    #{{ $uid }} .lbc-glass { position: absolute; z-index: 2; bottom: 6vh; left: -66px; width: 140px; filter: drop-shadow(0 14px 18px rgba(91,31,42,.3)); }
    #{{ $uid }} .lbc-level { transform: translateY(112px); transition: transform .6s ease-out; }

    #{{ $uid }} .lbc-texts { grid-column: 1; grid-row: 1; }
    #{{ $uid }} .lbc-block { min-height: 100vh; display: flex; flex-direction: column; justify-content: center; }
    #{{ $uid }} h3 { margin: 0 0 24px; font-size: clamp(36px, 4.6vw, 66px); }
    #{{ $uid }} h3 > span { display: inline-block; overflow: hidden; vertical-align: top; padding-bottom: .15em; }
    #{{ $uid }} h3 > span > span { display: inline-block; transform: translateY(120%); transition: transform .8s cubic-bezier(.2,.8,.2,1); }
    #{{ $uid }} .is-active h3 > span > span { transform: none; }
    #{{ $uid }} .lbc-block p { max-width: 480px; margin: 0; font-size: 19px; line-height: 1.75; opacity: 0; transform: translateY(24px); transition: .8s .25s; }
    #{{ $uid }} .lbc-block.is-active p { opacity: 1; transform: none; }

    @media (max-width: 900px) {
        #{{ $uid }} .lbc-grid { display: block; }
        #{{ $uid }} .lbc-media { top: var(--lbc-top, 70px); height: 52vh; background: var(--bg); z-index: 3; }
        #{{ $uid }} .lbc-frame { height: 46vh; border-radius: 24px; }
        #{{ $uid }} .lbc-glass { width: 80px; left: -16px; bottom: 0; }
        #{{ $uid }} .lbc-block { min-height: 70vh; justify-content: flex-start; padding-top: 40px; }
    }
    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} * { transition: none !important; }
    }
</style>

<script>
(() => {
    const root = document.getElementById(@js($uid));
    if (!root) return;
    const texts = root.querySelector('.lbc-texts');
    const blocks = root.querySelectorAll('.lbc-block'), images = root.querySelectorAll('.lbc-img');
    const level = root.querySelector('.lbc-level');
    let ticking = false;

    const update = () => {
        ticking = false;
        const box = texts.getBoundingClientRect();
        const line = window.innerHeight * (window.innerWidth <= 900 ? .75 : .5);
        const p = Math.min(1, Math.max(0, (line - box.top) / box.height));
        const active = Math.min(blocks.length - 1, Math.floor(p * blocks.length));
        blocks.forEach((b, i) => b.classList.toggle('is-active', i === active));
        images.forEach((img, i) => img.classList.toggle('is-active', i <= active));
        level.style.transform = `translateY(${112 - p * 58}px)`;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
    update();
})();
</script>