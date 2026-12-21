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

<section class="rj-lb-concept" id="{{ $uid }}" style="--n: {{ count($blocks) }}">
    <div class="lbc-stage">
        <div class="lbc-sun"></div>

        {{-- Paris mənzərəsi --}}
        <svg class="lbc-city" viewBox="0 0 1200 300" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
            <g class="lbc-far" fill="#d9a766">
                <path d="M0 210Q200 130 420 200T820 185T1200 160V300H0Z"/>
                <path d="M905 200Q945 140 954 30H962Q971 140 1011 200H990Q958 150 926 200ZM934 135H982V142H934ZM945 92H971V97H945ZM957 8H959V30H957Z"/>
            </g>
            <path fill="#b97f52" d="M0 300V232H40L50 212H110L120 232H150V205L165 192H230L245 205V240H300V220Q330 180 360 220V240H430L445 215H520L535 240H600V225H640L655 205H720V245H790L805 222H880V245H960L975 218H1060L1075 240H1130V215H1200V300Z"/>
            <g stroke="#f8e3bd" stroke-width="5" stroke-dasharray="6 14" opacity=".7"><path d="M55 255H290M440 262H600M810 265H1050"/></g>
            <path fill="#7a2e3a" d="M0 300V276Q300 240 600 278T1200 262V300Z"/>
        </svg>

        <header class="lbc-head">
            @if($eyebrow)<p>{{ $eyebrow }}</p>@endif
            <h2>{{ $heading }}</h2>
        </header>

        <div class="lbc-grid">
            <div class="lbc-texts">
                @foreach($blocks as $i => $b)
                    <article class="lbc-block {{ $i === 0 ? 'is-active' : '' }}">
                        @if($b['title'])<h3>{{ $b['title'] }}</h3>@endif
                        @if($b['text'])<p>{{ $b['text'] }}</p>@endif
                    </article>
                @endforeach
                <div class="lbc-progress"><i></i></div>
            </div>

            <div class="lbc-media">
                <div class="lbc-frame">
                    @foreach($blocks as $i => $b)
                        <div class="lbc-img {{ $i === 0 ? 'is-active' : '' }}" @if($b['image']) style="background-image:url('{{ $b['image'] }}')" @endif></div>
                    @endforeach
                </div>

                {{-- Şəffaf futuristik qədəh --}}
                <svg class="lbc-glass" viewBox="0 0 160 260" aria-hidden="true">
                    <defs>
                        <clipPath id="{{ $uid }}_bowl"><path d="M38 40H122C134 100 116 150 80 154C44 150 26 100 38 40Z"/></clipPath>
                        <linearGradient id="{{ $uid }}_wine" x1="0" y1="0" x2="1" y2="1">
                            <stop stop-color="#ff9ab0" stop-opacity=".75"/><stop offset="1" stop-color="#8b1e4a" stop-opacity=".8"/>
                        </linearGradient>
                    </defs>
                    <path fill="#fff" fill-opacity=".18" d="M38 40H122C134 100 116 150 80 154C44 150 26 100 38 40Z"/>
                    <g clip-path="url(#{{ $uid }}_bowl)">
                        <g class="lbc-level"><path class="lbc-wave" fill="url(#{{ $uid }}_wine)" d="M-80 0q20-9 40 0t40 0t40 0t40 0t40 0t40 0t40 0V130H-80Z"/></g>
                        <g fill="#fff" class="lbc-bubbles"><circle cx="62" cy="140" r="2"/><circle cx="90" cy="148" r="1.5"/><circle cx="78" cy="132" r="2.5"/></g>
                    </g>
                    <path class="lbc-line" d="M38 40H122C134 100 116 150 80 154C44 150 26 100 38 40ZM80 154V232M46 236Q80 222 114 236Q80 246 46 236ZM48 55Q42 100 62 130"/>
                    <ellipse class="lbc-orbit" cx="80" cy="100" rx="76" ry="20"/>
                    <ellipse class="lbc-orbit lbc-orbit2" cx="80" cy="100" rx="70" ry="30"/>
                </svg>
            </div>
        </div>
    </div>
</section>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,800&display=swap');

    #{{ $uid }} { position: relative; height: calc(var(--n) * 100vh + 40vh); background: #f0c988; color: #4a2a24; }
    #{{ $uid }} .lbc-stage { position: sticky; top: 0; height: 100vh; height: 100svh; min-height: 620px; overflow: hidden; display: flex; flex-direction: column; background: linear-gradient(#fbebcb, #f0c988 75%); }
    #{{ $uid }} .lbc-sun { position: absolute; left: 44%; top: 12%; width: 190px; height: 190px; border-radius: 50%; background: radial-gradient(circle, #fff6df, #f7b96b 70%); box-shadow: 0 0 90px #ffd590; transform: translateY(calc(var(--p, 0) * 45vh)); }
    #{{ $uid }} .lbc-city { position: absolute; left: 0; bottom: 0; width: 100%; height: 36vh; }
    #{{ $uid }} .lbc-far { transform: translateX(calc(var(--p, 0) * -60px)); }

    #{{ $uid }} .lbc-head { position: relative; text-align: center; padding-top: 4vh; }
    #{{ $uid }} .lbc-head p { margin: 0; font-style: italic; }
    #{{ $uid }} h2, #{{ $uid }} h3 { font-family: 'Fraunces', var(--rj-font-heading, serif); font-weight: 800; color: #5b1f2a; line-height: 1.05; margin: 0; }
    #{{ $uid }} h2 { font-size: clamp(44px, 6vw, 92px); }
    #{{ $uid }} .lbc-grid { position: relative; flex: 1; min-height: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 90px; align-items: center; width: 100%; max-width: 1180px; margin: 0 auto; padding: 0 28px 4vh; box-sizing: border-box; }

    #{{ $uid }} .lbc-texts { display: grid; padding: 34px; border-radius: 28px; background: rgba(255,250,238,.6); border: 1px solid rgba(255,255,255,.8); backdrop-filter: blur(14px); }
    #{{ $uid }} .lbc-block { grid-area: 1 / 1; opacity: 0; visibility: hidden; transform: translateY(26px); filter: blur(8px); transition: .7s; }
    #{{ $uid }} .lbc-block.is-active { opacity: 1; visibility: visible; transform: none; filter: none; }
    #{{ $uid }} h3 { font-size: clamp(30px, 3.6vw, 52px); margin-bottom: 18px; }
    #{{ $uid }} .lbc-block p { margin: 0; font-size: 18px; line-height: 1.75; color: #4a2a24; }
    #{{ $uid }} .lbc-progress { height: 2px; margin-top: 28px; background: rgba(91,31,42,.18); }
    #{{ $uid }} .lbc-progress i { display: block; height: 100%; background: #5b1f2a; transform-origin: left; transform: scaleX(var(--p, 0)); }

    #{{ $uid }} .lbc-media { position: relative; justify-self: center; width: 100%; max-width: 430px; height: min(66vh, 580px); }
    #{{ $uid }} .lbc-frame { position: absolute; inset: 0; overflow: hidden; border-radius: 999px 999px 26px 26px; background: #f8e3bd; border: 10px solid #fff6e2; box-shadow: 0 0 0 1px #b97f52, 0 30px 60px rgba(91,31,42,.28); }
    #{{ $uid }} .lbc-img { position: absolute; inset: 0; background: center / cover; opacity: 0; transform: scale(1.12); transition: opacity 1s, transform 1.6s; }
    #{{ $uid }} .lbc-img.is-active { opacity: 1; transform: none; }

    #{{ $uid }} .lbc-glass { position: absolute; left: -105px; bottom: -10px; width: 180px; overflow: visible; filter: drop-shadow(0 0 14px rgba(255,255,255,.9)); animation: lbcFloat 5s ease-in-out infinite; }
    #{{ $uid }} .lbc-line { fill: none; stroke: #fff; stroke-width: 1.8; stroke-linecap: round; }
    #{{ $uid }} .lbc-level { transform: translateY(125px); transition: transform .5s ease-out; }
    #{{ $uid }} .lbc-wave { animation: lbcWave 2.4s linear infinite; }
    #{{ $uid }} .lbc-bubbles { animation: lbcBubble 2.6s ease-in infinite; }
    #{{ $uid }} .lbc-orbit { fill: none; stroke: #5b1f2a; stroke-width: .8; stroke-dasharray: 60 24 4 24; opacity: .55; animation: lbcDash 7s linear infinite; }
    #{{ $uid }} .lbc-orbit2 { stroke: #fff; animation-direction: reverse; }
    @keyframes lbcWave { to { transform: translateX(40px); } }
    @keyframes lbcBubble { from { transform: translateY(20px); opacity: 0; } 40% { opacity: .9; } to { transform: translateY(-55px); opacity: 0; } }
    @keyframes lbcDash { to { stroke-dashoffset: -224; } }
    @keyframes lbcFloat { 50% { transform: translateY(-12px); } }

    @media (max-width: 900px) {
        #{{ $uid }} .lbc-grid { display: flex; flex-direction: column-reverse; justify-content: center; gap: 16px; padding: 10px 18px 20px; }
        #{{ $uid }} .lbc-media { width: 68%; height: 38vh; flex-shrink: 0; }
        #{{ $uid }} .lbc-glass { width: 90px; left: -54px; }
        #{{ $uid }} .lbc-texts { padding: 18px; }
        #{{ $uid }} .lbc-block p { font-size: 14px; line-height: 1.55; }
        #{{ $uid }} .lbc-progress { margin-top: 14px; }
    }
    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} * { animation: none !important; transition: none !important; }
    }
</style>

<script>
(() => {
    const root = document.getElementById(@js($uid));
    if (!root) return;
    const blocks = root.querySelectorAll('.lbc-block'), images = root.querySelectorAll('.lbc-img');
    const level = root.querySelector('.lbc-level');
    let ticking = false;

    const update = () => {
        ticking = false;
        const box = root.getBoundingClientRect();
        const p = Math.min(1, Math.max(0, -box.top / Math.max(1, box.height - window.innerHeight)));
        const active = Math.min(blocks.length - 1, Math.floor(p * blocks.length));
        blocks.forEach((b, i) => b.classList.toggle('is-active', i === active));
        images.forEach((img, i) => img.classList.toggle('is-active', i === active));
        root.style.setProperty('--p', p);
        level.style.transform = `translateY(${125 - p * 65}px)`;
    };

    const request = () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } };
    window.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', request);
    update();
})();
</script>