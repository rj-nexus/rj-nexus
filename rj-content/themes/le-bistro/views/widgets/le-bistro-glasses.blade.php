@php
    $uid = 'lbglass_' . substr(md5(uniqid('', true)), 0, 8);

    $titleOn   = !empty($settings['title_enabled']);
    $titleText = trim((string) ($settings['title_text'] ?? ''));
    $style     = ($settings['glass_style'] ?? 'coffee') === 'wine' ? 'wine' : 'coffee';
    $autoplay  = !empty($settings['autoplay']);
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
@endphp

@if($count > 0)
<section class="rj-lb-glasses" id="{{ $uid }}" style="background: {{ $bg }};">

    @if($titleOn && $titleText !== '')
        <div class="rj-lb-glasses-title" style="color: {{ $text }};">{{ $titleText }}</div>
    @endif

    <div class="rj-lb-glasses-row">
        @foreach($images as $i => $img)
            @php
                $clipId = 'clip-' . $uid . '-' . $i;
                $isWine = $style === 'wine';
            @endphp

            <figure class="rj-lb-glass-card" data-index="{{ $i }}" :class="active === {{ $i }} ? 'is-active' : ''">
                <svg class="rj-lb-glass-svg" viewBox="0 0 200 210" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        @if($isWine)
                            <clipPath id="{{ $clipId }}">
                                <path d="M62 28 C62 96 138 96 138 28 Z"/>
                            </clipPath>
                        @else
                            <clipPath id="{{ $clipId }}">
                                <path d="M52 56 h96 l-8 62 a40 40 0 0 1 -80 0 z"/>
                            </clipPath>
                        @endif
                    </defs>

                    {{-- Image inside the glass --}}
                    <g clip-path="url(#{{ $clipId }})">
                        <image href="{{ $img }}" x="0" y="0" width="200" height="210"
                               preserveAspectRatio="xMidYMid slice" class="rj-lb-glass-img"/>
                    </g>

                    {{-- Glass outline --}}
                    @if($isWine)
                        <path d="M62 28 C62 96 138 96 138 28 Z" class="rj-lb-glass-outline"/>
                        <path d="M62 28 h76" class="rj-lb-glass-outline"/>
                        <path d="M100 92 v58" class="rj-lb-glass-outline"/>
                        <path d="M72 158 a28 7 0 0 0 56 0" class="rj-lb-glass-outline"/>
                        <path d="M72 158 h56" class="rj-lb-glass-outline"/>
                    @else
                        <path d="M52 56 h96 l-8 62 a40 40 0 0 1 -80 0 z" class="rj-lb-glass-outline"/>
                        <path d="M52 56 h96" class="rj-lb-glass-outline"/>
                        <path d="M148 72 a22 22 0 0 1 0 44" class="rj-lb-glass-outline"/>
                        <path d="M66 152 a34 8 0 0 0 68 0" class="rj-lb-glass-outline"/>
                    @endif

                    {{-- Steam / sparkle on active --}}
                    @if($isWine)
                        <circle cx="86" cy="52" r="3" class="rj-lb-glass-spark"/>
                        <circle cx="112" cy="66" r="2" class="rj-lb-glass-spark"/>
                    @else
                        <path d="M84 44 c0-8 6-8 6-16" class="rj-lb-glass-steam"/>
                        <path d="M100 44 c0-8 6-8 6-16" class="rj-lb-glass-steam"/>
                        <path d="M116 44 c0-8 6-8 6-16" class="rj-lb-glass-steam"/>
                    @endif
                </svg>
            </figure>
        @endforeach
    </div>

    {{-- Dots --}}
    @if($count > 1)
        <div class="rj-lb-glasses-dots">
            @for($i = 0; $i < $count; $i++)
                <button type="button" class="rj-lb-dot" :class="active === {{ $i }} ? 'is-on' : ''" @click="setActive({{ $i }})" aria-label="{{ __('Image') }} {{ $i + 1 }}"></button>
            @endfor
        </div>
    @endif

    @if($autoplay && $count > 1)
    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var total = {{ $count }};
        var step = {{ $speed * 1000 }};
        var idx = 0;
        var timer = null;

        function paint() {
            root.querySelectorAll('.rj-lb-glass-card').forEach(function (c) {
                c.classList.toggle('is-active', parseInt(c.dataset.index) === idx);
            });
            root.querySelectorAll('.rj-lb-dot').forEach(function (d, i) {
                d.classList.toggle('is-on', i === idx);
            });
        }

        function start() {
            stop();
            timer = setInterval(function () {
                idx = (idx + 1) % total;
                paint();
            }, step);
        }

        function stop() {
            if (timer) { clearInterval(timer); timer = null; }
        }

        paint();
        start();

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);

        root.querySelectorAll('.rj-lb-dot').forEach(function (d, i) {
            d.addEventListener('click', function () {
                idx = i;
                paint();
                start();
            });
        });

        root.querySelectorAll('.rj-lb-glass-card').forEach(function (c) {
            c.addEventListener('mouseenter', function () {
                idx = parseInt(c.dataset.index);
                paint();
            });
        });
    })();
    </script>
    @endif

    <style>
        #{{ $uid }}.rj-lb-glasses {
            width: 100%;
            padding: clamp(48px, 8vh, 96px) clamp(16px, 4vw, 48px);
            text-align: center;
            box-sizing: border-box;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-glasses-title {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-style: italic;
            font-weight: 700;
            font-size: clamp(20px, 2.4vw, 32px);
            margin: 0 0 clamp(28px, 5vh, 52px);
        }

        #{{ $uid }} .rj-lb-glasses-row {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: clamp(10px, 3vw, 44px);
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-glass-card {
            margin: 0;
            width: clamp(110px, 16vw, 200px);
            cursor: pointer;
            transition: transform .45s cubic-bezier(.34, 1.56, .64, 1), opacity .4s ease;
            opacity: .55;
        }

        #{{ $uid }} .rj-lb-glass-card.is-active {
            opacity: 1;
            transform: translateY(-10px) scale(1.06);
        }

        #{{ $uid }} .rj-lb-glass-card:hover {
            opacity: 1;
            transform: translateY(-14px) scale(1.1);
        }

        #{{ $uid }} .rj-lb-glass-svg {
            width: 100%;
            height: auto;
            display: block;
            overflow: visible;
        }

        /* the photo inside the glass */
        #{{ $uid }} .rj-lb-glass-img {
            transition: transform .6s ease;
            transform-origin: center;
        }
        #{{ $uid }} .rj-lb-glass-card:hover .rj-lb-glass-img,
        #{{ $uid }} .rj-lb-glass-card.is-active .rj-lb-glass-img {
            transform: scale(1.08);
        }

        /* glass outline */
        #{{ $uid }} .rj-lb-glass-outline {
            stroke: {{ $line }};
            stroke-width: 2.4;
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
            transition: stroke .4s ease;
        }
        #{{ $uid }} .rj-lb-glass-card.is-active .rj-lb-glass-outline,
        #{{ $uid }} .rj-lb-glass-card:hover .rj-lb-glass-outline {
            stroke: {{ $accent }};
        }

        /* steam / sparkle appear only when active */
        #{{ $uid }} .rj-lb-glass-steam,
        #{{ $uid }} .rj-lb-glass-spark {
            stroke: {{ $accent }};
            stroke-width: 2;
            stroke-linecap: round;
            fill: none;
            opacity: 0;
            transition: opacity .5s ease;
        }
        #{{ $uid }} .rj-lb-glass-spark { fill: {{ $accent }}; stroke: none; }
        #{{ $uid }} .rj-lb-glass-card.is-active .rj-lb-glass-steam,
        #{{ $uid }} .rj-lb-glass-card:hover .rj-lb-glass-steam,
        #{{ $uid }} .rj-lb-glass-card.is-active .rj-lb-glass-spark,
        #{{ $uid }} .rj-lb-glass-card:hover .rj-lb-glass-spark {
            opacity: .9;
        }
        #{{ $uid }} .rj-lb-glass-card.is-active .rj-lb-glass-steam,
        #{{ $uid }} .rj-lb-glass-card:hover .rj-lb-glass-steam {
            animation: rj-lb-steam 2.2s ease-in-out infinite;
        }
        #{{ $uid }} .rj-lb-glass-card.is-active .rj-lb-glass-steam:nth-child(2) { animation-delay: .4s; }
        #{{ $uid }} .rj-lb-glass-card.is-active .rj-lb-glass-steam:nth-child(3) { animation-delay: .8s; }

        @keyframes rj-lb-steam {
            0%   { transform: translateY(0);   opacity: 0; }
            30%  { opacity: .9; }
            100% { transform: translateY(-10px); opacity: 0; }
        }

        /* dots */
        #{{ $uid }} .rj-lb-glasses-dots {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: clamp(24px, 4vh, 40px);
        }
        #{{ $uid }} .rj-lb-dot {
            width: 8px;
            height: 8px;
            padding: 0;
            border-radius: 50%;
            border: 1px solid {{ $line }};
            background: transparent;
            cursor: pointer;
            transition: all .3s ease;
        }
        #{{ $uid }} .rj-lb-dot.is-on {
            background: {{ $accent }};
            border-color: {{ $accent }};
            transform: scale(1.3);
        }

        @media (max-width: 640px) {
            #{{ $uid }} .rj-lb-glasses-row { gap: 8px; }
            #{{ $uid }} .rj-lb-glass-card { width: 28vw; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-glass-card,
            #{{ $uid }} .rj-lb-glass-img { transition: none; }
            #{{ $uid }} .rj-lb-glass-card.is-active .rj-lb-glass-steam,
            #{{ $uid }} .rj-lb-glass-card:hover .rj-lb-glass-steam { animation: none; opacity: .9; }
        }
    </style>
</section>
@endif