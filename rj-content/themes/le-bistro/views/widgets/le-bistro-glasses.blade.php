@php
    $uid = 'lbglass_' . substr(md5(uniqid('', true)), 0, 8);

    $titleOn   = !empty($settings['title_enabled']);
    $titleText = trim((string) ($settings['title_text'] ?? ''));
    $isWine    = ($settings['glass_style'] ?? 'coffee') === 'wine';
    // Avtomatik slayd standart olaraq açıqdır; yalnız ayar açıq şəkildə söndürülübsə dayanır
    $autoplay  = !array_key_exists('autoplay', $settings) || !empty($settings['autoplay']);
    $speed     = max(1, min(10, (int) ($settings['speed'] ?? 3)));

    $bg     = $settings['bg_color']     ?? '#faf6f0';
    $line   = $settings['line_color']   ?? '#2d2418';
    $accent = $settings['accent_color'] ?? '#b05c3a';
    $text   = $settings['text_color']   ?? '#2d2418';

    $images = [];
    for ($i = 1; $i <= 5; $i++) {
        $u = trim((string) ($settings['image_' . $i] ?? ''));
        if ($u !== '') {
            $images[] = $u;
        }
    }
    $count = count($images);

    // Sonsuz sürüşmə üçün siyahı ən azı 10 kartı doldurur və iki dəfə təkrarlanır
    $list = [];
    if ($count > 0) {
        while (count($list) < ($autoplay ? 8 : $count)) {
            foreach ($images as $img) {
                $list[] = $img;
            }
        }
    }
    $copies   = $autoplay ? 2 : 1;
    $duration = max(12, round(count($list) * 640 / ($speed * 20)));
@endphp

@if($count > 0)
<section class="rj-lb-glasses{{ $autoplay ? ' is-slide' : '' }}" id="{{ $uid }}" style="background: {{ $bg }};">

    {{-- Kəsmə formaları bir dəfə təyin olunur --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <defs>
            <clipPath id="{{ $uid }}_clip">
                @if($isWine)
                    <path d="M62 20H138C146 70 140 120 100 128C60 120 54 70 62 20Z"/>
                @else
                    <path d="M40 72H170C170 130 150 164 105 164C60 164 40 130 40 72Z"/>
                @endif
            </clipPath>
        </defs>
    </svg>

    @if($titleOn && $titleText !== '')
        <div class="lbg-title" style="color: {{ $text }};">{{ $titleText }}</div>
    @endif

    <div class="lbg-viewport">
        <div class="lbg-track" style="--dur: {{ $duration }}s;">
            @for($copy = 0; $copy < $copies; $copy++)
                @foreach($list as $img)
                    <figure class="lbg-card" @if($copy > 0) aria-hidden="true" @endif>
                        @if($isWine)
                            <svg class="lbg-svg" viewBox="0 0 200 250" fill="none">
                                <path class="lbg-tint" d="M62 20H138C146 70 140 120 100 128C60 120 54 70 62 20Z"/>
                                <g clip-path="url(#{{ $uid }}_clip)">
                                    <image class="lbg-img" href="{{ $img }}" x="40" y="14" width="120" height="118" preserveAspectRatio="xMidYMid slice"/>
                                </g>
                                <g class="lbg-line">
                                    <path d="M62 20H138C146 70 140 120 100 128C60 120 54 70 62 20Z"/>
                                    <ellipse cx="100" cy="20" rx="38" ry="5"/>
                                    <path d="M100 128V212"/>
                                    <ellipse cx="100" cy="222" rx="36" ry="8"/>
                                </g>
                                <path class="lbg-glare" d="M71 34C69 64 73 92 87 110"/>
                                <g class="lbg-bubbles" fill="{{ $accent }}">
                                    <circle cx="86" cy="104" r="2.6"/><circle cx="104" cy="112" r="2"/><circle cx="116" cy="98" r="2.8"/>
                                </g>
                            </svg>
                        @else
                            <svg class="lbg-svg" viewBox="0 0 220 200" fill="none">
                                <g class="lbg-steam" stroke="{{ $accent }}" stroke-width="2.4" stroke-linecap="round">
                                    <path d="M84 52c-8-9 8-15 0-26"/><path d="M106 52c-8-9 8-15 0-26" style="animation-delay:.5s"/><path d="M128 52c-8-9 8-15 0-26" style="animation-delay:1s"/>
                                </g>
                                <path class="lbg-tint" d="M40 72H170C170 130 150 164 105 164C60 164 40 130 40 72Z"/>
                                <g clip-path="url(#{{ $uid }}_clip)">
                                    <image class="lbg-img" href="{{ $img }}" x="36" y="70" width="138" height="98" preserveAspectRatio="xMidYMid slice"/>
                                </g>
                                <g class="lbg-line">
                                    <path d="M40 72H170C170 130 150 164 105 164C60 164 40 130 40 72Z"/>
                                    <ellipse cx="105" cy="72" rx="65" ry="8"/>
                                    <path d="M170 86H182C204 86 204 130 178 130H165"/>
                                    <ellipse cx="105" cy="176" rx="76" ry="10"/>
                                </g>
                                <path class="lbg-glare" d="M54 88C54 112 62 134 76 148"/>
                            </svg>
                        @endif
                    </figure>
                @endforeach
            @endfor
        </div>
    </div>

    <style>
        #{{ $uid }}.rj-lb-glasses { width: 100%; padding: clamp(48px, 8vh, 96px) 0; text-align: center; box-sizing: border-box; overflow: hidden; }

        #{{ $uid }} .lbg-title { margin: 0 0 clamp(28px, 5vh, 52px); padding: 0 20px; font-family: var(--rj-font-heading, 'Playfair Display', serif); font-style: italic; font-weight: 700; font-size: clamp(20px, 2.4vw, 32px); }

        #{{ $uid }} .lbg-viewport { overflow: hidden; padding: 28px 0 12px; }
        #{{ $uid }}.is-slide .lbg-viewport { -webkit-mask-image: linear-gradient(90deg, transparent, #000 4%, #000 96%, transparent); mask-image: linear-gradient(90deg, transparent, #000 4%, #000 96%, transparent); }

        #{{ $uid }} .lbg-track { display: flex; align-items: flex-end; justify-content: center; flex-wrap: wrap; width: 100%; }
        #{{ $uid }}.is-slide .lbg-track { flex-wrap: nowrap; justify-content: flex-start; width: max-content; animation: lbgSlide var(--dur) linear infinite; }
        /* Üzərinə gələndə slayd dayanır ki, bardağı seçmək asan olsun */
        #{{ $uid }}.is-slide .lbg-track:hover { animation-play-state: paused; }

        #{{ $uid }} .lbg-card { flex: 0 0 auto; margin: 0 clamp(8px, 0.75vw, 14px); width: clamp(260px, 31vw, 620px); cursor: pointer; transition: transform .5s cubic-bezier(.3,1.4,.5,1); }
        #{{ $uid }} .lbg-card:hover { transform: translateY(-14px); }
        #{{ $uid }} .lbg-svg { display: block; width: 100%; height: auto; overflow: visible; }

        /* Boş şüşə: ilkin vəziyyətdə şəkil bardağın dibində görünür, hover-də içinə dolur */
        #{{ $uid }} .lbg-tint { fill: rgba(255,255,255,.55); }
        #{{ $uid }} .lbg-img { transform: translateY({{ $isWine ? '52' : '44' }}px) scale(1.04); transition: transform 1s cubic-bezier(.3,1.1,.4,1); filter: saturate(.75); }
        #{{ $uid }} .lbg-card:hover .lbg-img { transform: translateY(0) scale(1); filter: none; }

        #{{ $uid }} .lbg-line { stroke: {{ $line }}; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; transition: stroke .4s; }
        #{{ $uid }} .lbg-line ellipse { fill: none; }
        #{{ $uid }} .lbg-card:hover .lbg-line { stroke: {{ $accent }}; }
        #{{ $uid }} .lbg-glare { stroke: #fff; stroke-width: 4; stroke-linecap: round; opacity: .6; }

        /* Buxar və qabarcıqlar yalnız hover zamanı */
        #{{ $uid }} .lbg-steam path { opacity: 0; }
        #{{ $uid }} .lbg-card:hover .lbg-steam path { animation: lbgSteam 2.2s ease-in-out infinite; }
        #{{ $uid }} .lbg-bubbles circle { opacity: 0; }
        #{{ $uid }} .lbg-card:hover .lbg-bubbles circle { animation: lbgBubble 2s ease-in infinite; }
        #{{ $uid }} .lbg-card:hover .lbg-bubbles circle:nth-child(2) { animation-delay: .6s; }
        #{{ $uid }} .lbg-card:hover .lbg-bubbles circle:nth-child(3) { animation-delay: 1.2s; }

        @keyframes lbgSlide { to { transform: translateX(-50%); } }
        @keyframes lbgSteam { 0% { opacity: 0; transform: translateY(8px); } 35% { opacity: .9; } 100% { opacity: 0; transform: translateY(-12px); } }
        @keyframes lbgBubble { 0% { opacity: 0; transform: translateY(8px); } 30% { opacity: .9; } 100% { opacity: 0; transform: translateY(-34px); } }

        /* Telefonda hover yoxdur: şəkil bardağın içində tam görünür */
        @media (hover: none) {
            #{{ $uid }} .lbg-img { transform: none; filter: none; }
        }

        @media (max-width: 640px) {
            #{{ $uid }} .lbg-card { width: 74vw; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }}.is-slide .lbg-track { animation: none; }
            #{{ $uid }}.is-slide .lbg-viewport { overflow-x: auto; }
            #{{ $uid }} * { transition: none !important; }
        }
    </style>
</section>
@endif