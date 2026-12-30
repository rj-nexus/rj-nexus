@php
    $uid = 'xv_' . substr(md5(uniqid('', true)), 0, 6);

    $tracks = $settings['tracks'] ?? [
        ['title' => 'Dəmlər sevməz şərab', 'url' => 'https://genius.com/41739833/Xpert-dmlr/Dmlr-sevmz-srab'],
        ['title' => 'Şair sərvət-fünun',   'url' => 'https://genius.com/41722532/Xpert-dmlr/Sair-srvt-funun'],
        ['title' => 'Aşiqlik istedad',     'url' => 'https://genius.com/41739770/Xpert-dmlr/Asiqlik-istedad-zl-mcnudan-fuzun'],
        ['title' => 'Əzəl Məcnudan füzun', 'url' => 'https://genius.com/41739770/Xpert-dmlr/Asiqlik-istedad-zl-mcnudan-fuzun'],
    ];

    $subtitle = trim((string)($settings['subtitle'] ?? '')) ?: 'Sözün ritmi, ruhun səsi. Lirik sətirlərlə musiqinin kəsişdiyi yer.';
    $ctaText  = trim((string)($settings['cta_text'] ?? '')) ?: 'Oxu və dinlə';
    $ctaUrl   = trim((string)($settings['cta_url'] ?? '')) ?: '/verse';
    $image    = trim((string)($settings['image'] ?? '')) ?: (trim((string)($settings['image_fallback'] ?? '')) ?: 'https://res.cloudinary.com/fzp3fiqr/image/upload/v1798601713/Ads%C4%B1z_Tasar%C4%B1m_1.png');
    $showWave = $settings['show_wave'] ?? true;
    $promoText = trim((string)($settings['promo_text'] ?? ''));
    $promoUrl  = trim((string)($settings['promo_url'] ?? '')) ?: '#';
@endphp

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;600;800&family=Noto+Serif+Display:ital,wght@1,500;1,800&display=swap">

<section class="xv" id="{{ $uid }}" lang="az">
    <div class="xv-grid">
        <div class="xv-copy">
            <h1 class="xv-title">Xpert</h1>

            <ol class="xv-lyrics">
                @foreach($tracks as $i => $track)
                    <li>
                        <a class="xv-line {{ $i === 0 ? 'is-on' : '' }}" href="{{ $track['url'] }}" target="_blank" rel="noopener">{{ $track['title'] }}</a>
                    </li>
                @endforeach
            </ol>

            <p class="xv-sub">{{ $subtitle }}</p>

            <div class="xv-actions">
                <a class="xv-cta" href="{{ $ctaUrl }}">{{ $ctaText }}</a>
                @if($promoText !== '')
                    <a class="xv-promo" href="{{ $promoUrl }}" rel="sponsored noopener">{{ $promoText }}</a>
                @endif
            </div>
        </div>

        <div class="xv-art">
            <img src="{{ $image }}" alt="Xpert" fetchpriority="high">
        </div>
    </div>

    @if($showWave)
        <div class="xv-eq" aria-hidden="true">
            @for($b = 0; $b < 72; $b++)
                <i style="--h:{{ 15 + (($b * 37) % 85) }}%;--t:-{{ ($b % 11) * 0.21 }}s"></i>
            @endfor
        </div>
    @endif
</section>

<style>
    /* Saytın mövzusundan asılı olmayaraq həmişə tünd */
    #{{ $uid }} {
        color-scheme: dark;
        --bg: #0c0508;
        --wine: #5a1228;
        --rose: #ff4d70;
        --text: #f8edea;
        position: relative;
        isolation: isolate;
        overflow: hidden;
        min-height: 100vh;
        min-height: 100svh;
        display: flex;
        background: var(--bg);
        color: var(--text);
        font-family: 'Noto Sans', Arial, sans-serif;
    }
    #{{ $uid }} * { box-sizing: border-box; }
    #{{ $uid }} .xv-grid {
        width: min(1280px, 100%);
        margin: 0 auto;
        padding: 104px 32px 0;
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
        gap: 24px;
    }
    #{{ $uid }} .xv-copy { align-self: center; padding-bottom: 96px; position: relative; z-index: 2; }
    #{{ $uid }} .xv-title {
        margin: 0 0 18px;
        font: 800 1.1rem/1.2 'Noto Sans', Arial, sans-serif;
        color: var(--rose);
    }
    #{{ $uid }} .xv-lyrics { list-style: none; margin: 0 0 32px; padding: 0; }
    #{{ $uid }} .xv-line {
        display: block;
        position: relative;
        padding: 10px 0 12px;
        font: italic 500 clamp(1.8rem, 4vw, 3.6rem)/1.25 'Noto Serif Display', Georgia, serif;
        color: rgba(248, 237, 234, .3);
        text-decoration: none;
        transition: color .4s, transform .4s, text-shadow .4s;
    }
    #{{ $uid }} .xv-line::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 2px;
        background: var(--rose);
        transform: scaleX(0);
        transform-origin: left;
    }
    #{{ $uid }} .xv-line.is-on {
        color: var(--text);
        font-weight: 800;
        transform: translateX(14px);
        text-shadow: 0 0 32px rgba(255, 77, 112, .5);
    }
    #{{ $uid }} .xv-line.is-on::after { animation: xvProgress 3.2s linear forwards; }
    #{{ $uid }}:hover .xv-line.is-on::after { animation-play-state: paused; }

    #{{ $uid }} .xv-sub { max-width: 440px; margin: 0 0 28px; line-height: 1.7; color: rgba(248, 237, 234, .7); }
    #{{ $uid }} .xv-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 14px 22px; }
    #{{ $uid }} .xv-cta {
        padding: 15px 32px;
        border-radius: 999px;
        background: var(--rose);
        color: var(--bg);
        font-weight: 800;
        text-decoration: none;
        transition: box-shadow .25s;
    }
    #{{ $uid }} .xv-cta:hover { box-shadow: 0 0 36px rgba(255, 77, 112, .55); }
    #{{ $uid }} .xv-promo { color: var(--text); font-weight: 600; text-underline-offset: 5px; }
    #{{ $uid }} a:focus-visible { outline: 2px solid var(--rose); outline-offset: 4px; }

    #{{ $uid }} .xv-art { position: relative; display: flex; align-items: flex-end; justify-content: center; }
    #{{ $uid }} .xv-art::before {
        content: "";
        position: absolute;
        z-index: -1;
        inset: 0 -35% -10%;
        background: radial-gradient(closest-side, var(--wine), rgba(90, 18, 40, .4) 55%, transparent);
    }
    #{{ $uid }} .xv-art img {
        width: 100%;
        height: min(86vh, 820px);
        object-fit: contain;
        object-position: bottom;
        -webkit-mask-image: linear-gradient(#000 72%, transparent);
        mask-image: linear-gradient(#000 72%, transparent);
    }
    #{{ $uid }} .xv-eq {
        position: absolute;
        inset: auto 0 0;
        height: 56px;
        display: flex;
        align-items: flex-end;
        gap: 3px;
        pointer-events: none;
    }
    #{{ $uid }} .xv-eq i {
        flex: 1;
        height: var(--h);
        background: linear-gradient(var(--rose), transparent);
        opacity: .3;
        transform-origin: bottom;
        animation: xvEq 1.5s ease-in-out var(--t) infinite alternate;
    }
    @keyframes xvEq { from { transform: scaleY(.2); } to { transform: scaleY(1); } }
    @keyframes xvProgress { to { transform: scaleX(1); } }

    @media (max-width: 900px) {
        #{{ $uid }} { min-height: 0; }
        #{{ $uid }} .xv-grid { grid-template-columns: 1fr; padding: 96px 20px 0; }
        #{{ $uid }} .xv-copy { padding-bottom: 0; }
        #{{ $uid }} .xv-line.is-on { transform: translateX(8px); }
        #{{ $uid }} .xv-art img { height: min(56vh, 460px); }
        #{{ $uid }} .xv-eq { gap: 1px; height: 36px; }
    }
    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} .xv-eq i,
        #{{ $uid }} .xv-line.is-on::after { animation: none; }
        #{{ $uid }} .xv-line { transition: none; }
    }
</style>

<script>
(function () {
    const root = document.getElementById(@json($uid));
    const lines = [...root.querySelectorAll('.xv-line')];
    const show = (el) => lines.forEach((l) => l.classList.toggle('is-on', l === el));

    lines.forEach((line, i) => {
        line.addEventListener('mouseenter', () => show(line));
        line.addEventListener('focus', () => show(line));
        // Xətt dolanda növbəti sətrə keçir
        line.addEventListener('animationend', () => show(lines[(i + 1) % lines.length]));
    });
})();
</script>