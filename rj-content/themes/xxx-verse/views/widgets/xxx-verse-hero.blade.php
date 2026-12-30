@php
    $uid = 'xv_' . substr(md5(uniqid('', true)), 0, 6);

    $heading  = trim((string)($settings['heading'] ?? '')) ?: "Gecə susur, söz oyanır\nHər misrada bir nəfəs\nSən oxu, mən dinləyim\nSəsin qalsın sətirdə";
    $subtitle = trim((string)($settings['subtitle'] ?? '')) ?: 'Sözün ritmi, ruhun səsi. Lirik sətirlərlə musiqinin kəsişdiyi yer.';
    $ctaText  = trim((string)($settings['cta_text'] ?? '')) ?: 'Oxu və dinlə';
    $ctaUrl   = trim((string)($settings['cta_url'] ?? '')) ?: '/verse';
    $image    = trim((string)($settings['image'] ?? '')) ?: (trim((string)($settings['image_fallback'] ?? '')) ?: 'https://res.cloudinary.com/fzp3fiqr/image/upload/v1798601713/Ads%C4%B1z_Tasar%C4%B1m_1.png');
    $showWave = $settings['show_wave'] ?? true;

    // Reklam zolağı: boş olsa görünmür
    $promoText = trim((string)($settings['promo_text'] ?? ''));
    $promoUrl  = trim((string)($settings['promo_url'] ?? '')) ?: '#';

    $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', $heading))));
    $plain = implode(' ', $lines);
@endphp

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600;1,800&family=Manrope:wght@400;600;800&display=swap">

<section class="xv" id="{{ $uid }}" lang="az">
    <div class="xv-grid">
        <div class="xv-copy">
            <h1 class="xv-lyrics" aria-label="{{ $plain }}">
                @foreach($lines as $i => $line)
                    <button type="button" class="xv-line {{ $i === 0 ? 'is-on' : '' }}" aria-label="{{ $line }}">
                        @foreach(preg_split('/\s+/u', $line) as $w => $word)
                            <span class="xv-word" style="--w:{{ $w }}">{{ $word }}</span>
                        @endforeach
                    </button>
                @endforeach
            </h1>

            <p class="xv-sub">{{ $subtitle }}</p>

            <div class="xv-actions">
                <a class="xv-cta" href="{{ $ctaUrl }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                    {{ $ctaText }}
                </a>
                @if($promoText !== '')
                    <a class="xv-promo" href="{{ $promoUrl }}" rel="sponsored noopener">{{ $promoText }}</a>
                @endif
            </div>
        </div>

        <div class="xv-art">
            <img src="{{ $image }}" alt="" fetchpriority="high">
        </div>
    </div>

    @if($showWave)
        <div class="xv-eq" aria-hidden="true">
            @for($b = 0; $b < 64; $b++)
                <i style="--h:{{ 20 + (($b * 37) % 80) }}%;--t:-{{ ($b % 9) * 0.23 }}s"></i>
            @endfor
        </div>
    @endif
</section>

<style>
    #{{ $uid }} {
        --bg: #19060d;
        --wine: #6d1730;
        --rose: #ff5c7a;
        --text: #fbf1ee;
        position: relative;
        isolation: isolate;
        overflow: hidden;
        min-height: 100vh;
        min-height: 100svh;
        display: flex;
        background: var(--bg);
        color: var(--text);
        font-family: 'Manrope', Arial, sans-serif;
    }
    #{{ $uid }} * { box-sizing: border-box; }

    #{{ $uid }} .xv-grid {
        width: min(1280px, 100%);
        margin: 0 auto;
        padding: 104px 32px 0;
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr);
        gap: 24px;
    }
    #{{ $uid }} .xv-copy { align-self: center; padding-bottom: 96px; position: relative; z-index: 2; }
    #{{ $uid }} .xv-lyrics { margin: 0 0 32px; display: grid; gap: 6px; }

    #{{ $uid }} .xv-line {
        display: flex;
        flex-wrap: wrap;
        column-gap: .28em;
        width: 100%;
        padding: 4px 0;
        border: 0;
        background: none;
        text-align: left;
        cursor: pointer;
        font: italic 800 clamp(2rem, 4.2vw, 3.8rem)/1.18 'Playfair Display', Georgia, serif;
        color: var(--text);
    }
    #{{ $uid }} .xv-word { opacity: .24; transition: opacity .4s, text-shadow .4s; }
    #{{ $uid }} .xv-line:hover .xv-word { opacity: .6; }
    #{{ $uid }} .xv-line.is-on .xv-word {
        opacity: 1;
        text-shadow: 0 0 28px rgba(255, 92, 122, .55);
        transition-delay: calc(var(--w) * .22s);
    }

    #{{ $uid }} .xv-sub { max-width: 440px; margin: 0 0 30px; line-height: 1.7; color: rgba(251, 241, 238, .72); }
    #{{ $uid }} .xv-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 14px 22px; }
    #{{ $uid }} .xv-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 16px 30px;
        border-radius: 999px;
        background: var(--rose);
        color: var(--bg);
        font-weight: 800;
        text-decoration: none;
        transition: transform .2s, box-shadow .2s;
    }
    #{{ $uid }} .xv-cta:hover { transform: translateY(-2px); box-shadow: 0 14px 34px rgba(255, 92, 122, .35); }
    #{{ $uid }} .xv-cta svg { width: 18px; height: 18px; fill: currentColor; }
    #{{ $uid }} .xv-promo { color: var(--text); font-weight: 600; text-underline-offset: 5px; }
    #{{ $uid }} a:focus-visible,
    #{{ $uid }} button:focus-visible { outline: 2px solid var(--rose); outline-offset: 4px; }

    /* Şəkil: üstündə heç bir qara qat yoxdur */
    #{{ $uid }} .xv-art { position: relative; display: flex; align-items: flex-end; justify-content: center; }
    #{{ $uid }} .xv-art::before {
        content: "";
        position: absolute;
        z-index: -1;
        inset: 0 -30% -10%;
        background: radial-gradient(closest-side, var(--wine), rgba(109, 23, 48, .45) 55%, transparent);
    }
    #{{ $uid }} .xv-art img {
        width: 100%;
        height: min(84vh, 800px);
        object-fit: contain;
        object-position: bottom;
        /* yalnız adamın öz pikselləri aşağıda əriyir */
        -webkit-mask-image: linear-gradient(#000 72%, transparent);
        mask-image: linear-gradient(#000 72%, transparent);
    }

    #{{ $uid }} .xv-eq {
        position: absolute;
        inset: auto 0 0;
        height: 64px;
        display: flex;
        align-items: flex-end;
        gap: 4px;
        padding: 0 8px;
        pointer-events: none;
        z-index: 1;
    }
    #{{ $uid }} .xv-eq i {
        flex: 1;
        height: var(--h);
        background: linear-gradient(var(--rose), transparent);
        opacity: .4;
        transform-origin: bottom;
        animation: xvEq 1.6s ease-in-out var(--t) infinite alternate;
    }
    @keyframes xvEq { from { transform: scaleY(.25); } to { transform: scaleY(1); } }

    @media (max-width: 900px) {
        #{{ $uid }} { min-height: 0; }
        #{{ $uid }} .xv-grid { grid-template-columns: 1fr; padding: 96px 20px 0; }
        #{{ $uid }} .xv-copy { padding-bottom: 0; }
        #{{ $uid }} .xv-art img { height: min(58vh, 480px); }
        #{{ $uid }} .xv-eq { gap: 2px; height: 40px; }
    }
    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} .xv-eq i { animation: none; }
        #{{ $uid }} .xv-word { transition: none; }
    }
</style>

<script>
(function () {
    const root = document.getElementById(@json($uid));
    const lines = root.querySelectorAll('.xv-line');
    const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let current = 0, timer;

    function show(i) {
        current = i;
        lines.forEach((line, n) => line.classList.toggle('is-on', n === i));
    }
    function play() {
        clearInterval(timer);
        if (!still && lines.length > 1) {
            timer = setInterval(() => show((current + 1) % lines.length), 2800);
        }
    }
    lines.forEach((line, i) => line.addEventListener('click', () => { show(i); play(); }));
    play();
})();
</script>