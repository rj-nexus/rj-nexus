@php
    $uid = 'xv_' . substr(md5(uniqid('', true)), 0, 6);
    $base = 'https://genius.com/';

    // 'text' sahəsinə sözləri admin paneldən əlavə edin (hər misra yeni sətirdə)
    $scenes = $settings['scenes'] ?? [
        ['key' => 'wine',   'title' => 'Dəmlər sevməz şərab', 'url' => $base.'41739833/Xpert-dmlr/Dmlr-sevmz-srab', 'text' => ''],
        ['key' => 'poet',   'title' => 'Şair sərvət-fünun',   'url' => $base.'41722532/Xpert-dmlr/Sair-srvt-funun', 'text' => ''],
        ['key' => 'love',   'title' => 'Aşiqlik istedad',     'url' => $base.'41739770/Xpert-dmlr/Asiqlik-istedad-zl-mcnudan-fuzun', 'text' => ''],
        ['key' => 'desert', 'title' => 'Əzəl Məcnudan füzun', 'url' => $base.'41739770/Xpert-dmlr/Asiqlik-istedad-zl-mcnudan-fuzun', 'text' => ''],
    ];
    $image = trim((string)($settings['image'] ?? '')) ?: (trim((string)($settings['image_fallback'] ?? '')) ?: 'https://res.cloudinary.com/fzp3fiqr/image/upload/v1798601713/Ads%C4%B1z_Tasar%C4%B1m_1.png');
@endphp

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;800&family=Noto+Serif+Display:ital,wght@1,400;1,900&display=swap">

<section class="xv" id="{{ $uid }}" lang="az" data-scene="{{ $scenes[0]['key'] ?? 'wine' }}">
    <div class="xv-stage" aria-hidden="true">
        <div class="xv-fx xv-wine"></div>
        <div class="xv-fx xv-poet"></div>
        <div class="xv-fx xv-love"><i></i><i></i></div>
        <div class="xv-fx xv-desert"></div>
        <img src="{{ $image }}" alt="">
    </div>

    <div class="xv-story">
        @foreach($scenes as $s)
            <article class="xv-scene" data-key="{{ $s['key'] }}">
                <h2>
                    @foreach(preg_split('/\s+/u', $s['title']) as $w => $word)
                        <span style="--w:{{ $w }}">{{ $word }}</span>
                    @endforeach
                </h2>
                @if(trim($s['text'] ?? '') !== '')
                    <p class="xv-text">{!! nl2br(e($s['text'])) !!}</p>
                @endif
                <a href="{{ $s['url'] }}" target="_blank" rel="noopener">Sözləri Genius-da oxu</a>
            </article>
        @endforeach
    </div>
</section>

<style>
    #{{ $uid }} {
        color-scheme: dark;
        position: relative;
        display: grid;
        grid-template-columns: 1fr 1fr;
        overflow: clip;
        background: #0a0507;
        color: #f8edea;
        font-family: 'Noto Sans', Arial, sans-serif;
    }
    #{{ $uid }} .xv-stage {
        grid-area: 1 / 2;
        position: sticky;
        top: 0;
        align-self: start;
        height: 100vh;
        height: 100svh;
        isolation: isolate;
    }
    #{{ $uid }} .xv-stage img {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 88%;
        object-fit: contain;
        object-position: bottom;
        -webkit-mask-image: linear-gradient(#000 74%, transparent);
        mask-image: linear-gradient(#000 74%, transparent);
    }
    #{{ $uid }} .xv-fx { position: absolute; inset: 0; z-index: -1; opacity: 0; transition: opacity .9s; }
    #{{ $uid }}[data-scene="wine"] .xv-wine,
    #{{ $uid }}[data-scene="poet"] .xv-poet,
    #{{ $uid }}[data-scene="love"] .xv-love,
    #{{ $uid }}[data-scene="desert"] .xv-desert { opacity: 1; }

    /* Şərab: dalğalanaraq dolan qırmızı */
    #{{ $uid }} .xv-wine { overflow: hidden; }
    #{{ $uid }} .xv-wine::before {
        content: "";
        position: absolute;
        width: 220%;
        aspect-ratio: 1;
        left: -60%;
        top: 42%;
        border-radius: 43%;
        background: #5c0d22;
        animation: xvSpin 14s linear infinite;
    }
    /* Şair: mürəkkəb sətirləri və qızılı işıq */
    #{{ $uid }} .xv-poet {
        background:
            radial-gradient(closest-side, rgba(214, 163, 80, .4), transparent),
            repeating-linear-gradient(transparent 0 46px, rgba(214, 163, 80, .16) 46px 47px);
        -webkit-mask-image: radial-gradient(closest-side, #000 50%, transparent);
        mask-image: radial-gradient(closest-side, #000 50%, transparent);
    }
    /* Aşiqlik: qovuşan iki işıq */
    #{{ $uid }} .xv-love i {
        position: absolute;
        width: 65%;
        aspect-ratio: 1;
        top: 20%;
        left: 0;
        background: radial-gradient(closest-side, rgba(255, 61, 110, .65), transparent);
        animation: xvMeet 4s ease-in-out infinite alternate;
    }
    #{{ $uid }} .xv-love i + i { left: auto; right: 0; animation-name: xvMeetBack; }
    /* Məcnun: səhra və ay */
    #{{ $uid }} .xv-desert {
        background:
            radial-gradient(circle at 68% 24%, #f4dcae 0 46px, rgba(244, 220, 174, .18) 48px, transparent 150px),
            radial-gradient(120% 45% at 15% 100%, #4a2413 0 60%, transparent 61%),
            radial-gradient(130% 60% at 95% 100%, #6b371b 0 60%, transparent 61%);
    }

    #{{ $uid }} .xv-story { grid-area: 1 / 1; padding-left: max(24px, calc((100vw - 1280px) / 2 + 32px)); }
    #{{ $uid }} .xv-scene {
        min-height: 100vh;
        min-height: 100svh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 24px;
    }
    #{{ $uid }} h2 {
        margin: 0;
        font: italic 900 clamp(2.8rem, 7vw, 6.5rem)/1.08 'Noto Serif Display', Georgia, serif;
        color: inherit;
    }
    #{{ $uid }} h2 span { display: block; transition: opacity .7s, transform .7s; transition-delay: calc(var(--w) * .18s); }
    #{{ $uid }}.js .xv-scene:not(.is-on) h2 span { opacity: .1; transform: translateX(-28px); }
    #{{ $uid }} .xv-text { margin: 0; max-width: 480px; font: italic 400 1.35rem/1.8 'Noto Serif Display', Georgia, serif; }
    #{{ $uid }} .xv-scene a { color: inherit; font-weight: 800; text-underline-offset: 6px; }

    @keyframes xvSpin { to { transform: rotate(360deg); } }
    @keyframes xvMeet { to { transform: translateX(34%); } }
    @keyframes xvMeetBack { to { transform: translateX(-34%); } }

    @media (max-width: 900px) {
        #{{ $uid }} { grid-template-columns: 1fr; }
        #{{ $uid }} .xv-stage,
        #{{ $uid }} .xv-story { grid-area: 1 / 1; }
        #{{ $uid }} .xv-stage img { opacity: .4; }
        #{{ $uid }} .xv-story { position: relative; padding: 0 20px; }
    }
    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} * , #{{ $uid }} *::before { animation: none !important; transition: none !important; }
    }
</style>

<script>
(function () {
    const root = document.getElementById(@json($uid));
    root.classList.add('js');
    const watcher = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            entry.target.classList.toggle('is-on', entry.isIntersecting);
            if (entry.isIntersecting) root.dataset.scene = entry.target.dataset.key;
        });
    }, { rootMargin: '-45% 0px -45% 0px' });
    root.querySelectorAll('.xv-scene').forEach((scene) => watcher.observe(scene));
})();
</script>