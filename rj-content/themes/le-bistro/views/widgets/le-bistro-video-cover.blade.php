@php
    $uid = 'lbvid_' . substr(md5(uniqid('', true)), 0, 8);

    $sourceType = (string) ($settings['source_type'] ?? 'youtube');
    $rawUrl     = trim((string) ($settings['video_url'] ?? ''));
    $videoFile  = trim((string) ($settings['video_file'] ?? ''));
    $posterRaw  = trim((string) ($settings['poster_image'] ?? ''));

    $height     = max(40, min(100, (int) ($settings['height'] ?? 100)));
    $autoplay   = filter_var($settings['autoplay'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $muted      = filter_var($settings['muted'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $loop       = filter_var($settings['loop'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $controls   = filter_var($settings['controls'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $showPlay   = filter_var($settings['show_play_btn'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $darkness   = max(0, min(80, (int) ($settings['overlay_darkness'] ?? 25)));
    $bgColor    = $settings['bg_color'] ?? '#0f0d0a';
    $accentColor = $settings['accent_color'] ?? '#c9a961';

    $resolveMedia = function (string $media) {
        if ($media === '') return '';
        if (str_starts_with($media, 'http://') || str_starts_with($media, 'https://')) return $media;
        if (str_starts_with($media, 'media/') || str_starts_with($media, '/media/')) return asset(ltrim($media, '/'));
        return asset(ltrim($media, '/'));
    };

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
                $autoThumb = 'https://i.ytimg.com/vi/' . $id . '/maxresdefault.jpg';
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
    $useImmediatePlay = $autoplay && $hasMedia;
@endphp

<section class="rj-lb-vid" id="{{ $uid }}" style="background-color: {{ $bgColor }}; --vid-accent: {{ $accentColor }}; --vid-h: {{ $height }}vh;">
    @if($hasMedia)
        <div class="rj-lb-vid-shell" data-vid-shell>
            @if($useImmediatePlay)
                @if($isDirectFile)
                    <video class="rj-lb-vid-el" src="{{ $directFileUrl }}" autoplay muted="{{ $muted ? 'muted' : '' }}" loop="{{ $loop ? 'loop' : '' }}" controls="{{ $controls ? 'controls' : '' }}" playsinline preload="metadata" @if($poster !== '') poster="{{ $poster }}" @endif></video>
                @else
                    <iframe class="rj-lb-vid-el" src="{{ $embedUrl }}" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen loading="eager" title="{{ __('Video') }}"></iframe>
                @endif
            @else
                @if($poster !== '')
                    <div class="rj-lb-vid-poster" data-vid-poster style="background-image: url('{{ $poster }}');">
                        <div class="rj-lb-vid-shade" style="opacity: {{ $darkness / 100 }};"></div>
                    </div>
                @else
                    <div class="rj-lb-vid-poster rj-lb-vid-poster-empty" data-vid-poster>
                        <div class="rj-lb-vid-shade" style="opacity: {{ $darkness / 100 }};"></div>
                    </div>
                @endif

                @if($showPlay)
                    <button type="button" class="rj-lb-vid-play" data-vid-play aria-label="{{ __('Play video') }}" title="{{ __('Play video') }}">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                    </button>
                @endif

                <div class="rj-lb-vid-mount" data-vid-mount
                     data-type="{{ $isDirectFile ? 'file' : 'iframe' }}"
                     data-src="{{ $isDirectFile ? $directFileUrl : $embedUrl }}"
                     data-muted="{{ $muted ? '1' : '0' }}"
                     data-loop="{{ $loop ? '1' : '0' }}"
                     data-controls="{{ $controls ? '1' : '0' }}"
                     data-poster="{{ $poster }}"></div>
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

        #{{ $uid }} .rj-lb-vid-poster {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 1;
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

        #{{ $uid }} .rj-lb-vid-play {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 3;
            width: clamp(70px, 8vw, 108px);
            height: clamp(70px, 8vw, 108px);
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.85);
            background: rgba(15, 13, 10, 0.55);
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            transition: transform 0.3s ease, background 0.3s ease, border-color 0.3s ease;
        }

        #{{ $uid }} .rj-lb-vid-play svg {
            width: 42%;
            height: 42%;
            margin-left: 6%;
        }

        #{{ $uid }} .rj-lb-vid-play:hover {
            transform: translate(-50%, -50%) scale(1.06);
            background: rgba(15, 13, 10, 0.75);
            border-color: var(--vid-accent);
        }

        #{{ $uid }} .rj-lb-vid-play:focus-visible {
            outline: 2px solid var(--vid-accent);
            outline-offset: 4px;
        }

        #{{ $uid }} .rj-lb-vid-full {
            position: absolute;
            top: 18px;
            right: 18px;
            z-index: 4;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(20, 20, 20, 0.7);
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        #{{ $uid }} .rj-lb-vid-full svg {
            width: 18px;
            height: 18px;
        }

        #{{ $uid }} .rj-lb-vid-full .ico-shrink {
            display: none;
        }

        #{{ $uid }} .rj-lb-vid-full:hover {
            background: rgba(20, 20, 20, 0.92);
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
            z-index: 3;
        }

        #{{ $uid }} .rj-lb-vid-mount .rj-lb-vid-el {
            width: 100%;
            height: 100%;
        }

        #{{ $uid }} .rj-lb-vid-shell.is-playing .rj-lb-vid-poster {
            opacity: 0;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-vid-shell.is-playing .rj-lb-vid-play {
            opacity: 0;
            pointer-events: none;
            transform: translate(-50%, -50%) scale(0.85);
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
            #{{ $uid }} .rj-lb-vid-full {
                transition: none !important;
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

            function activate() {
                if (!mount || mount.classList.contains('is-live')) {
                    shell.classList.add('is-playing');
                    return;
                }

                var type = mount.getAttribute('data-type');
                var src = mount.getAttribute('data-src') || '';
                var muted = mount.getAttribute('data-muted') === '1';
                var loop = mount.getAttribute('data-loop') === '1';
                var controls = mount.getAttribute('data-controls') === '1';
                var posterSrc = mount.getAttribute('data-poster') || '';

                if (!src) {
                    shell.classList.add('is-playing');
                    return;
                }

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
                shell.classList.add('is-playing');
            }

            if (playBtn) {
                playBtn.addEventListener('click', activate);
            }
            if (poster) {
                poster.addEventListener('click', activate);
            }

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