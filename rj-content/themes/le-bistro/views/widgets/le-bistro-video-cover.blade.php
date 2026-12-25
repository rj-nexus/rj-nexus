@php
    $uid = 'lbvid_' . substr(md5(uniqid('', true)), 0, 8);

    $sourceType = (string) ($settings['source_type'] ?? 'youtube');
    $rawUrl     = trim((string) ($settings['video_url'] ?? ''));
    $videoFile  = trim((string) ($settings['video_file'] ?? ''));
    $posterRaw  = trim((string) ($settings['poster_image'] ?? ''));
    $playLabel  = trim((string) ($settings['play_label'] ?? 'Play'));

    $height     = max(40, min(100, (int) ($settings['height'] ?? 100)));
    $autoplay   = filter_var($settings['autoplay'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $muted      = filter_var($settings['muted'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $loop       = filter_var($settings['loop'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $controls   = filter_var($settings['controls'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $showPlay   = filter_var($settings['show_play_btn'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $darkness   = max(0, min(80, (int) ($settings['overlay_darkness'] ?? 25)));

    // Rəngləri təhlükəsiz saxlayırıq (style atributundan çıxmasın)
    $safe = fn ($v, $d) => preg_match('/^(#[0-9a-f]{3,8}|[a-z]+|(rgb|hsl)a?\([0-9\s.,%\/-]+\))$/i', trim((string) $v)) ? trim((string) $v) : $d;
    $bgColor     = $safe($settings['bg_color'] ?? '#0f0d0a', '#0f0d0a');
    $accentColor = $safe($settings['accent_color'] ?? '#c9a961', '#c9a961');

    // Fayl ünvanı: tam URL olduğu kimi qalır, "media/", "storage/" və s. asset() ilə,
    // qalan yollar (məs. covers/photo.jpg) Storage disk vasitəsilə /storage/... kimi açılır.
    $resolveMedia = function (string $media) {
        $media = trim($media);
        if ($media === '' || preg_match('#^\s*(javascript|data|vbscript):#i', $media)) return '';
        if (preg_match('#^(https?:)?//#i', $media)) return $media;

        $path = ltrim($media, '/');

        if (\Illuminate\Support\Str::startsWith($path, ['media/', 'storage/', 'uploads/', 'assets/', 'rj-content/'])) {
            return asset($path);
        }

        return \Illuminate\Support\Facades\Storage::url($path);
    };

    // CSS url('...') daxilində ünvanın sınmaması üçün
    $cssUrl = fn ($u) => e(str_replace(["'", '"', '(', ')', ' ', "\n", "\r"], ['%27', '%22', '%28', '%29', '%20', '', ''], $u));

    $poster = $resolveMedia($posterRaw);
    $fileUrl = $resolveMedia($videoFile);

    $extractIframeSrc = function (string $raw): string {
        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $raw, $m)) {
            return html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5);
        }
        return $raw;
    };

    $cleanUrl = $extractIframeSrc($rawUrl);
    $embedUrl = '';
    $autoThumb = '';
    $autoThumbHi = '';
    $isDirectFile = false;
    $directFileUrl = '';

    if ($sourceType === 'file') {
        $isDirectFile = true;
        $directFileUrl = $fileUrl;
    } elseif ($sourceType === 'youtube') {
        $id = '';
        if (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_\-]{6,})#i', $cleanUrl, $m)) {
            $id = $m[1];
        }
        if ($id !== '') {
            $params = ['autoplay' => $autoplay ? 1 : 0, 'mute' => $muted ? 1 : 0, 'controls' => $controls ? 1 : 0, 'rel' => 0, 'modestbranding' => 1, 'playsinline' => 1];
            if ($loop) { $params['loop'] = 1; $params['playlist'] = $id; }
            $embedUrl = 'https://www.youtube.com/embed/' . $id . '?' . http_build_query($params);
            if ($poster === '') {
                // hqdefault həmişə mövcuddur; maxresdefault varsa JS ilə yüksək keyfiyyətə keçirilir
                $autoThumb = 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg';
                $autoThumbHi = 'https://i.ytimg.com/vi/' . $id . '/maxresdefault.jpg';
            }
        }
    } elseif ($sourceType === 'vimeo') {
        $id = '';
        if (preg_match('#(?:vimeo\.com/(?:video/)?|player\.vimeo\.com/video/)([0-9]{4,})#i', $cleanUrl, $m)) {
            $id = $m[1];
        }
        if ($id !== '') {
            $params = ['autoplay' => $autoplay ? 1 : 0, 'muted' => $muted ? 1 : 0, 'controls' => $controls ? 1 : 0, 'playsinline' => 1, 'dnt' => 1];
            if ($loop) $params['loop'] = 1;
            $embedUrl = 'https://player.vimeo.com/video/' . $id . '?' . http_build_query($params);
            if ($poster === '') {
                $autoThumb = 'https://vumbnail.com/' . $id . '.jpg';
            }
        }
    } elseif ($sourceType === 'dailymotion') {
        $id = '';
        if (preg_match('#dailymotion\.com/video/([A-Za-z0-9]+)#i', $cleanUrl, $m) || preg_match('#dai\.ly/([A-Za-z0-9]+)#i', $cleanUrl, $m)) {
            $id = $m[1];
        }
        if ($id !== '') {
            $params = ['autoplay' => $autoplay ? 1 : 0, 'mute' => $muted ? 1 : 0, 'controls' => $controls ? 1 : 0, 'playsinline' => 1];
            if ($loop) $params['loop'] = 1;
            $embedUrl = 'https://www.dailymotion.com/embed/video/' . $id . '?' . http_build_query($params);
            if ($poster === '') {
                $autoThumb = 'https://www.dailymotion.com/thumbnail/video/' . $id;
            }
        }
    } elseif ($sourceType === 'wistia') {
        $id = '';
        if (preg_match('#wistia\.(?:com|net)/(?:medias|embed/iframe)/([A-Za-z0-9]+)#i', $cleanUrl, $m)) {
            $id = $m[1];
        }
        if ($id !== '') {
            $params = ['autoPlay' => $autoplay ? 1 : 0, 'muted' => $muted ? 1 : 0, 'controlsVisibleOnLoad' => $controls ? 1 : 0, 'playsinline' => 1];
            if ($loop) $params['endVideoBehavior'] = 'loop';
            $embedUrl = 'https://fast.wistia.net/embed/iframe/' . $id . '?' . http_build_query($params);
        }
    } elseif ($sourceType === 'embed') {
        if ($cleanUrl !== '' && preg_match('#^https?://#i', $cleanUrl)) {
            $embedUrl = $cleanUrl;
        }
    }

    if ($poster === '' && $autoThumb !== '') {
        $poster = $autoThumb;
    }

    $hasMedia = ($isDirectFile && $directFileUrl !== '') || (!$isDirectFile && $embedUrl !== '');

    // Avtomatik oynatma açıq olsa belə, seçilmiş örtük şəkil (cover) varsa, əvvəl o göstərilir
    // və video örtüyün arxasında dərhal başlayır.
    $useImmediatePlay = $autoplay && $hasMedia && $poster === '';
    $autoStartBehind  = $autoplay && $hasMedia && $poster !== '';
@endphp

<section class="rj-lb-vid" id="{{ $uid }}" style="background-color: {{ $bgColor }}; --vid-accent: {{ $accentColor }}; --vid-h: {{ $height }}vh;">
    @if($hasMedia)
        <div class="rj-lb-vid-shell" data-vid-shell>
            @if($useImmediatePlay)
                @if($isDirectFile)
                    <video class="rj-lb-vid-el" src="{{ $directFileUrl }}" autoplay playsinline preload="metadata" @if($muted) muted @endif @if($loop) loop @endif @if($controls) controls @endif></video>
                @else
                    <iframe class="rj-lb-vid-el" src="{{ $embedUrl }}" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen loading="eager" title="{{ __('Video') }}"></iframe>
                @endif
            @else
                @if($poster !== '')
                    <div class="rj-lb-vid-poster" data-vid-poster data-hi="{{ $autoThumbHi }}" style="background-image: url('{{ $cssUrl($poster) }}');">
                        <div class="rj-lb-vid-shade" style="opacity: {{ $darkness / 100 }};"></div>
                    </div>
                @else
                    <div class="rj-lb-vid-poster rj-lb-vid-poster-empty" data-vid-poster>
                        <div class="rj-lb-vid-shade" style="opacity: {{ $darkness / 100 }};"></div>
                    </div>
                @endif

                @if($showPlay)
                    <button type="button" class="rj-lb-vid-play" data-vid-play aria-label="{{ __('Play video') }}" title="{{ __('Play video') }}">
                        {{-- Kofe fincanı: ortasında play, üstündə buxar --}}
                        <svg class="cup" viewBox="0 0 160 150" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <g class="steam" stroke-width="2.4">
                                <path pathLength="100" d="M62 44c-8-9 8-15 0-26"/>
                                <path pathLength="100" style="animation-delay: -1.2s" d="M80 44c-8-9 8-15 0-26"/>
                                <path pathLength="100" style="animation-delay: -2.4s" d="M98 44c-8-9 8-15 0-26"/>
                            </g>
                            <path class="cup-body" d="M34 58H122C122 100 106 124 78 124C50 124 34 100 34 58Z"/>
                            <ellipse cx="78" cy="58" rx="44" ry="7"/>
                            <path d="M122 68H132C152 68 152 102 128 102H116"/>
                            <ellipse cx="78" cy="132" rx="56" ry="8"/>
                            <path class="tri" d="M68 76L68 108L94 92Z" fill="var(--vid-accent)" stroke="var(--vid-accent)" stroke-width="1.5"/>
                        </svg>
                        @if($playLabel !== '')
                            <span class="lbl">{{ $playLabel }}</span>
                        @endif
                    </button>
                @endif

                <div class="rj-lb-vid-mount" data-vid-mount
                     data-type="{{ $isDirectFile ? 'file' : 'iframe' }}"
                     data-src="{{ $isDirectFile ? $directFileUrl : $embedUrl }}"
                     data-muted="{{ $muted ? '1' : '0' }}"
                     data-loop="{{ $loop ? '1' : '0' }}"
                     data-controls="{{ $controls ? '1' : '0' }}"
                     data-poster="{{ $poster }}"
                     data-autostart="{{ $autoStartBehind ? '1' : '0' }}"></div>
            @endif

            <button type="button" class="rj-lb-vid-full" data-vid-full aria-label="{{ __('Fullscreen') }}" title="{{ __('Fullscreen') }}">
                <svg class="ico-expand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>
                </svg>
                <svg class="ico-shrink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/>
                </svg>
            </button>
        </div>
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap');

        #{{ $uid }}.rj-lb-vid {
            position: relative;
            width: 100%;
            height: var(--vid-h, 100vh);
            min-height: 300px;
            overflow: hidden;
            box-sizing: border-box;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-vid-shell {
            position: relative;
            width: 100%;
            height: 100%;
            background: #000;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-vid-el {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
            object-fit: cover;
            background: #000;
        }

        #{{ $uid }} iframe.rj-lb-vid-el {
            object-fit: initial;
        }

        /* Örtük (cover) şəkil videonun üstünü tam örtür */
        #{{ $uid }} .rj-lb-vid-poster {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 3;
            cursor: pointer;
            transition: opacity 0.6s ease;
        }

        #{{ $uid }} .rj-lb-vid-poster-empty {
            background: radial-gradient(circle at center, rgba(201,169,97,0.18) 0%, rgba(15,13,10,0.95) 70%), #0f0d0a;
        }

        #{{ $uid }} .rj-lb-vid-shade {
            position: absolute;
            inset: 0;
            background: #000;
            pointer-events: none;
        }

        /* Play düyməsi: ortasında play olan kofe fincanı */
        #{{ $uid }} .rj-lb-vid-play {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 5;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            padding: clamp(14px, 2vw, 26px) clamp(20px, 2.6vw, 36px);
            border: 0;
            background: radial-gradient(closest-side, rgba(15, 13, 10, 0.62), rgba(15, 13, 10, 0));
            color: #f5efe3;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            transition: transform 0.45s cubic-bezier(0.3, 1.5, 0.5, 1);
        }

        #{{ $uid }} .rj-lb-vid-play .cup {
            width: clamp(120px, 13vw, 190px);
            height: auto;
            overflow: visible;
            filter: drop-shadow(0 6px 18px rgba(0, 0, 0, 0.45));
            transform-origin: 50% 90%;
            transition: transform 0.5s cubic-bezier(0.3, 1.5, 0.5, 1);
        }

        #{{ $uid }} .rj-lb-vid-play .cup-body {
            fill: rgba(15, 13, 10, 0.5);
        }

        #{{ $uid }} .rj-lb-vid-play .lbl {
            font-family: 'Instrument Serif', Georgia, serif;
            font-style: italic;
            font-size: clamp(22px, 2.2vw, 32px);
            line-height: 1;
            letter-spacing: 0.04em;
            color: #f5efe3;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.5);
        }

        #{{ $uid }} .rj-lb-vid-play .lbl::after {
            content: '';
            display: block;
            width: 36px;
            height: 1px;
            margin: 6px auto 0;
            background: var(--vid-accent);
            transition: width 0.4s ease;
        }

        /* Buxar: işıqlı zolaq dayanmadan fincandan yuxarı qalxır */
        #{{ $uid }} .rj-lb-vid-play .steam path {
            stroke-dasharray: 55 100;
            animation: lbVidSteam 3.6s linear infinite;
        }

        #{{ $uid }} .rj-lb-vid-play .tri {
            transform-box: fill-box;
            transform-origin: center;
            animation: lbVidBeat 2.4s ease-in-out infinite;
        }

        #{{ $uid }} .rj-lb-vid-play:hover {
            transform: translate(-50%, -50%) scale(1.06);
        }

        #{{ $uid }} .rj-lb-vid-play:hover .cup {
            transform: rotate(-4deg);
        }

        #{{ $uid }} .rj-lb-vid-play:hover .lbl::after {
            width: 72px;
        }

        #{{ $uid }} .rj-lb-vid-play:focus-visible {
            outline: 2px solid var(--vid-accent);
            outline-offset: 6px;
            border-radius: 24px;
        }

        @keyframes lbVidSteam {
            0%   { stroke-dashoffset: 55; opacity: 0; transform: translateY(4px); }
            15%  { opacity: 1; }
            70%  { opacity: 0.8; }
            100% { stroke-dashoffset: -100; opacity: 0; transform: translateY(-10px); }
        }

        @keyframes lbVidBeat {
            50% { transform: scale(1.18); }
        }

        #{{ $uid }} .rj-lb-vid-full {
            position: absolute;
            top: 18px;
            right: 18px;
            z-index: 6;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(20, 20, 20, 0.75);
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
        }

        #{{ $uid }} .rj-lb-vid-full svg {
            width: 18px;
            height: 18px;
        }

        #{{ $uid }} .rj-lb-vid-full .ico-shrink {
            display: none;
        }

        #{{ $uid }} .rj-lb-vid-full:hover {
            background: rgba(20, 20, 20, 0.95);
            border-color: var(--vid-accent);
        }

        #{{ $uid }} .rj-lb-vid-full:focus-visible {
            outline: 2px solid var(--vid-accent);
            outline-offset: 2px;
        }

        #{{ $uid }} .rj-lb-vid-mount {
            position: absolute;
            inset: 0;
            z-index: 2;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-vid-mount.is-live {
            pointer-events: auto;
        }

        #{{ $uid }} .rj-lb-vid-mount .rj-lb-vid-el {
            width: 100%;
            height: 100%;
        }

        /* Oynayanda örtük və düymə solur, video üzə çıxır */
        #{{ $uid }} .rj-lb-vid-shell.is-playing .rj-lb-vid-poster {
            opacity: 0;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-vid-shell.is-playing .rj-lb-vid-play {
            opacity: 0;
            pointer-events: none;
            transform: translate(-50%, -50%) scale(0.85);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        #{{ $uid }} .rj-lb-vid-shell.is-playing .rj-lb-vid-mount {
            z-index: 4;
            pointer-events: auto;
        }

        #{{ $uid }} .rj-lb-vid-shell:fullscreen {
            width: 100vw;
            height: 100vh;
        }

        #{{ $uid }} .rj-lb-vid-shell:fullscreen .rj-lb-vid-el {
            object-fit: cover;
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-vid-poster,
            #{{ $uid }} .rj-lb-vid-play,
            #{{ $uid }} .rj-lb-vid-play .cup,
            #{{ $uid }} .rj-lb-vid-full {
                transition: none !important;
            }

            #{{ $uid }} .rj-lb-vid-play .steam path,
            #{{ $uid }} .rj-lb-vid-play .tri {
                animation: none !important;
            }
        }
    </style>

    @if($hasMedia)
        <script>
        (function () {
            var root = document.getElementById(@js($uid));
            if (!root) return;

            var shell = root.querySelector('[data-vid-shell]');
            if (!shell) return;

            var playBtn = shell.querySelector('[data-vid-play]');
            var poster = shell.querySelector('[data-vid-poster]');
            var mount = shell.querySelector('[data-vid-mount]');
            var fullBtn = shell.querySelector('[data-vid-full]');

            // YouTube üçün yüksək keyfiyyətli örtük varsa, ona keçilir (yoxdursa hqdefault qalır)
            if (poster && poster.dataset.hi) {
                var img = new Image();
                img.onload = function () {
                    if (img.naturalWidth > 200) {
                        poster.style.backgroundImage = "url('" + poster.dataset.hi + "')";
                    }
                };
                img.src = poster.dataset.hi;
            }

            function build() {
                if (!mount || mount.classList.contains('is-live')) return true;

                var type = mount.getAttribute('data-type');
                var src = mount.getAttribute('data-src') || '';
                var muted = mount.getAttribute('data-muted') === '1';
                var loop = mount.getAttribute('data-loop') === '1';
                var controls = mount.getAttribute('data-controls') === '1';
                var posterSrc = mount.getAttribute('data-poster') || '';

                if (!src) return false;

                if (type === 'file') {
                    var v = document.createElement('video');
                    v.className = 'rj-lb-vid-el';
                    v.src = src;
                    v.autoplay = true;
                    v.playsInline = true;
                    v.muted = muted;
                    v.loop = loop;
                    v.controls = controls;
                    if (posterSrc) v.poster = posterSrc;
                    mount.appendChild(v);
                    var p = v.play();
                    if (p && typeof p.catch === 'function') {
                        p.catch(function () {});
                    }
                } else {
                    var f = document.createElement('iframe');
                    f.className = 'rj-lb-vid-el';
                    f.src = src;
                    f.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture');
                    f.setAttribute('allowfullscreen', '');
                    f.setAttribute('loading', 'eager');
                    f.title = @json(__('Video'));
                    mount.appendChild(f);
                }

                mount.classList.add('is-live');
                return true;
            }

            // Kofe fincanına basanda örtük solur və video başlayır
            function activate() {
                build();
                shell.classList.add('is-playing');
            }

            // Avtomatik oynatma + örtük: video örtüyün arxasında dərhal başlayır, örtük isə qalır
            if (mount && mount.getAttribute('data-autostart') === '1') {
                build();
            }

            if (playBtn) playBtn.addEventListener('click', activate);
            if (poster) poster.addEventListener('click', activate);

            if (fullBtn) {
                fullBtn.addEventListener('click', function () {
                    if (document.fullscreenElement) {
                        document.exitFullscreen();
                    } else if (shell.requestFullscreen) {
                        shell.requestFullscreen();
                    } else if (shell.webkitRequestFullscreen) {
                        shell.webkitRequestFullscreen();
                    }
                });
            }

            document.addEventListener('fullscreenchange', function () {
                var isFs = document.fullscreenElement === shell;
                if (fullBtn) {
                    var expand = fullBtn.querySelector('.ico-expand');
                    var shrink = fullBtn.querySelector('.ico-shrink');
                    if (expand && shrink) {
                        expand.style.display = isFs ? 'none' : '';
                        shrink.style.display = isFs ? '' : 'none';
                    }
                }
            });
        })();
        </script>
    @endif
</section>