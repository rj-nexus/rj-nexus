@php
    $uid = 'lbvh_' . substr(md5(uniqid('', true)), 0, 8);

    $badge   = trim((string) ($settings['badge_text'] ?? ''));
    $title   = trim((string) ($settings['title'] ?? ''));
    $titleHtml = nl2br(e($title));

    $videoFile = trim((string) ($settings['video_file'] ?? ''));
    $videoUrl  = trim((string) ($settings['video_url'] ?? ''));
    $poster    = trim((string) ($settings['poster_image'] ?? ''));

    $overlay   = max(0, min(80, (float) ($settings['overlay_opacity'] ?? 35)));
    $textClr   = $settings['text_color']       ?? '#ffffff';
    $badgeBg   = $settings['badge_bg']         ?? '#f0e4c8';
    $badgeClr  = $settings['badge_text_color'] ?? '#2d2418';
    $aspect    = preg_match('#^\d+/\d+$#', (string) ($settings['aspect_ratio'] ?? '')) ? $settings['aspect_ratio'] : '21/9';
    $radius    = max(0, min(80, (int) ($settings['radius'] ?? 24)));
    $revealDur = max(0.4, min(4, (float) ($settings['reveal_duration'] ?? 1.4)));
    $linkUrl   = trim((string) ($settings['link_url'] ?? ''));
    $bg        = $settings['bg_color'] ?? '#faf6f0';

    // Aspect-i iki ədədə böl (iframe cover hesablaması üçün)
    [$arw, $arh] = array_map('intval', explode('/', $aspect));

    // ---- Video mənbəyi: yüklənən fayl > link > yox ----
    $video = null;
    if ($videoFile !== '') {
        $video = ['type' => 'video', 'src' => $videoFile];
    } elseif ($videoUrl !== '') {
        if (preg_match('#vimeo\.com/.*?(\d+)#i', $videoUrl, $m)) {
            $video = ['type' => 'iframe', 'src' => 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1&muted=1&loop=1&background=1&title=0&byline=0&portrait=0'];
        } elseif (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_\-]{11})#i', $videoUrl, $m)) {
            $id = $m[1];
            $video = ['type' => 'iframe', 'src' => 'https://www.youtube.com/embed/' . $id . '?autoplay=1&mute=1&loop=1&playlist=' . $id . '&controls=0&modestbranding=1&rel=0'];
        } elseif (preg_match('#\.(mp4|webm|ogg)(\?|$)#i', $videoUrl)) {
            $video = ['type' => 'video', 'src' => $videoUrl];
        } else {
            $video = ['type' => 'iframe', 'src' => $videoUrl];
        }
    }
@endphp

<section class="rj-lb-vh" id="{{ $uid }}" style="background-color: {{ $bg }}; --reveal: {{ $revealDur }}s;">
    <script>document.currentScript.parentNode.classList.add('anim');</script>

    <div class="rj-lb-vh-card" style="aspect-ratio: {{ $aspect }}; border-radius: {{ $radius }}px; --arw: {{ $arw }}; --arh: {{ $arh }};">

        {{-- Poster (arxa plan + yüklənmə müddətində görünür) --}}
        <div class="rj-lb-vh-poster">
            @if($poster !== '')
                <img src="{{ $poster }}" alt="" loading="lazy" decoding="async">
            @endif
        </div>

        {{-- Video (ortadan açılan reveal) --}}
        @if($video)
            <div class="rj-lb-vh-video">
                @if($video['type'] === 'video')
                    <video class="rj-lb-vh-media rj-lb-vh-video-el" src="{{ $video['src'] }}" muted loop playsinline preload="auto" @if($poster !== '')poster="{{ $poster }}" @endif></video>
                @else
                    <iframe class="rj-lb-vh-media rj-lb-vh-iframe" src="{{ $video['src'] }}" title="video" loading="lazy"
                            allow="autoplay; fullscreen; picture-in-picture" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                @endif
            </div>
        @endif

        {{-- Qaranlıq overlay --}}
        <div class="rj-lb-vh-overlay" style="opacity: {{ $overlay / 100 }};"></div>

        {{-- Məzmun --}}
        <div class="rj-lb-vh-content">
            @if($badge !== '')
                <span class="rj-lb-vh-badge" style="background-color: {{ $badgeBg }}; color: {{ $badgeClr }};">{{ $badge }}</span>
            @endif

            @if($titleHtml !== '')
                <h2 class="rj-lb-vh-title" style="color: {{ $textClr }};">{!! $titleHtml !!}</h2>
            @endif

            @if($linkUrl !== '')
                <a href="{{ $linkUrl }}" class="rj-lb-vh-explore" style="color: {{ $textClr }};">
                    {{ __('Explore') }}
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            @endif
        </div>
    </div>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var vid = root.querySelector('video.rj-lb-vh-video-el');

        function reveal() {
            root.classList.add('is-revealed');
            if (vid) { vid.play().catch(function () {}); }
        }

        if (reduce || !('IntersectionObserver' in window)) {
            reveal();
            return;
        }

        var io = new IntersectionObserver(function (e) {
            if (e[0].isIntersecting) {
                reveal();
                io.disconnect();
            }
        }, { threshold: 0.3 });

        io.observe(root);
        setTimeout(reveal, 5000); // təhlükəsizlik: heç görünməsə belə açılsın
    })();
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@500;600&display=swap');

        #{{ $uid }}.rj-lb-vh {
            width: 100%;
            padding: clamp(16px, 3vw, 40px) clamp(12px, 3vw, 40px);
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-vh-card {
            position: relative;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            overflow: hidden;
            background: #2d2418;
            isolation: isolate;
        }

        #{{ $uid }} .rj-lb-vh-poster,
        #{{ $uid }} .rj-lb-vh-video {
            position: absolute;
            inset: 0;
        }

        #{{ $uid }} .rj-lb-vh-poster img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ---- <video> tam örtür (object-fit cover) ---- */
        #{{ $uid }} .rj-lb-vh-video-el {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: 0;
        }

        /* ---- iframe cover: kartın nisbətindən asılı olaraq ölçülür ---- */
        /* Video 16:9 fərz edilir; iframe-in öz nisbəti 16:9 saxlanılır,
           ölçüsü elə hesablanır ki kartı tam örtün (kəsilməyə yol verilir). */
        #{{ $uid }} .rj-lb-vh-iframe {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            aspect-ratio: 16 / 9;
            width: max(100%, calc(100% * (var(--arh) * 16) / (var(--arw) * 9)));
            height: auto;
            border: 0;
            pointer-events: none;
        }

        /* ---- Ortadan açılan reveal ---- */
        #{{ $uid }}.anim .rj-lb-vh-video {
            clip-path: circle(0% at 50% 50%);
        }
        #{{ $uid }}.anim.is-revealed .rj-lb-vh-video {
            clip-path: circle(150% at 50% 50%);
            transition: clip-path var(--reveal) cubic-bezier(.45, 0, .2, 1);
        }

        #{{ $uid }} .rj-lb-vh-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(20, 14, 8, .15) 0%, rgba(20, 14, 8, .25) 45%, rgba(20, 14, 8, .75) 100%);
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-vh-content {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-start;
            padding: clamp(20px, 4vw, 48px);
            z-index: 2;
        }

        #{{ $uid }} .rj-lb-vh-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 999px;
            font-family: 'Inter', sans-serif;
            font-size: clamp(11px, 1vw, 13px);
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        #{{ $uid }} .rj-lb-vh-title {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: clamp(40px, 7vw, 110px);
            line-height: 0.95;
            letter-spacing: -0.01em;
            margin: 0;
            max-width: 14ch;
            text-shadow: 0 2px 24px rgba(0, 0, 0, .25);
        }

        #{{ $uid }} .rj-lb-vh-explore {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            text-decoration: none;
            opacity: 0.9;
            transition: gap 0.25s ease, opacity 0.2s ease;
        }
        #{{ $uid }} .rj-lb-vh-explore:hover { gap: 14px; opacity: 1; }

        /* Məzmunun yavaş gəlişi */
        #{{ $uid }}.anim .rj-lb-vh-badge,
        #{{ $uid }}.anim .rj-lb-vh-title,
        #{{ $uid }}.anim .rj-lb-vh-explore {
            opacity: 0;
            transform: translateY(14px);
        }
        #{{ $uid }}.anim.is-revealed .rj-lb-vh-badge {
            opacity: 1; transform: none;
            transition: opacity .6s ease .3s, transform .6s cubic-bezier(.2,.7,.2,1) .3s;
        }
        #{{ $uid }}.anim.is-revealed .rj-lb-vh-title {
            opacity: 1; transform: none;
            transition: opacity .7s ease .45s, transform .7s cubic-bezier(.2,.7,.2,1) .45s;
        }
        #{{ $uid }}.anim.is-revealed .rj-lb-vh-explore {
            opacity: .9; transform: none;
            transition: opacity .6s ease .6s, transform .6s cubic-bezier(.2,.7,.2,1) .6s, gap .25s ease;
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-vh-title { max-width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }}.anim .rj-lb-vh-video,
            #{{ $uid }}.anim .rj-lb-vh-badge,
            #{{ $uid }}.anim .rj-lb-vh-title,
            #{{ $uid }}.anim .rj-lb-vh-explore {
                clip-path: none !important;
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }zzz
    </style>
</section>