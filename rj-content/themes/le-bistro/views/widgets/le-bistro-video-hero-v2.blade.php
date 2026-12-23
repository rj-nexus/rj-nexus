@php
    $uid = 'lbvh2_' . substr(md5(uniqid('', true)), 0, 8);

    $plain = function ($v) {
        $v = preg_replace('/<\/(p|h[1-6]|div|li)>|<br\s*\/?>/i', ' ', (string) $v);
        $v = html_entity_decode(strip_tags($v), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $v));
    };

    $unsafe = fn ($u) => (bool) preg_match('#^\s*(javascript|data|vbscript):#i', (string) $u);

    $badge = $plain($settings['badge_text'] ?? '');

    $titleRaw = preg_replace('/<\/(p|div|h[1-6]|li)>|<br\s*\/?>/i', "\n", (string) ($settings['title'] ?? ''));
    $titleRaw = html_entity_decode(strip_tags($titleRaw), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $titleLines = array_values(array_filter(array_map('trim', preg_split('/\R/u', $titleRaw)), fn ($l) => $l !== ''));
    $titleText = implode(' ', $titleLines);

    $videoFile = trim((string) ($settings['video_file'] ?? ''));
    $videoUrl = trim((string) ($settings['video_url'] ?? ''));
    $poster = trim((string) ($settings['poster_image'] ?? ''));
    if ($unsafe($videoFile)) { $videoFile = ''; }
    if ($unsafe($poster)) { $poster = ''; }
    if (!preg_match('#^https?://#i', $videoUrl)) { $videoUrl = ''; }

    $overlay = max(0, min(80, (float) ($settings['overlay_opacity'] ?? 35)));
    $textClr = $settings['text_color'] ?? '#ffffff';
    $badgeBg = $settings['badge_bg'] ?? '#f0e4c8';
    $badgeClr = $settings['badge_text_color'] ?? '#2d2418';
    $aspect = preg_match('#^\d+/\d+$#', (string) ($settings['aspect_ratio'] ?? '')) ? $settings['aspect_ratio'] : '21/9';
    $mAspect = preg_match('#^\d+/\d+$#', (string) ($settings['mobile_aspect_ratio'] ?? '')) ? $settings['mobile_aspect_ratio'] : '4/5';
    $radius = max(0, min(80, (int) ($settings['radius'] ?? 24)));
    $openDur = max(0.6, min(4, (float) ($settings['reveal_duration'] ?? 1.5)));
    $bg = $settings['bg_color'] ?? '#faf6f0';

    $linkUrl = trim((string) ($settings['link_url'] ?? ''));
    if ($linkUrl !== '' && !preg_match('/^(https?:\/\/|mailto:|tel:|\/|#)/i', $linkUrl)) {
        $linkUrl = '';
    }

    $video = null;
    if ($videoFile !== '') {
        $video = ['type' => 'video', 'src' => $videoFile];
    } elseif ($videoUrl !== '') {
        if (preg_match('#vimeo\.com/.*?(\d+)#i', $videoUrl, $m)) {
            $video = ['type' => 'iframe', 'src' => 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1&muted=1&loop=1&background=1&title=0&byline=0&portrait=0'];
        } elseif (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_\-]{11})#i', $videoUrl, $m)) {
            $id = $m[1];
            $video = ['type' => 'iframe', 'src' => 'https://www.youtube-nocookie.com/embed/' . $id . '?autoplay=1&mute=1&loop=1&playlist=' . $id . '&controls=0&modestbranding=1&rel=0&playsinline=1'];
        } elseif (preg_match('#\.(mp4|webm|ogg)(\?|$)#i', $videoUrl)) {
            $video = ['type' => 'video', 'src' => $videoUrl];
        } else {
            $video = ['type' => 'iframe', 'src' => $videoUrl];
        }
    }
@endphp

<section class="rj-lb-vh2" id="{{ $uid }}" style="background-color: {{ $bg }}; --open: {{ $openDur }}s; --m-aspect: {{ $mAspect }};">
    <script>document.currentScript.parentNode.classList.add('anim');</script>

    <div class="rj-lb-vh2-card" style="aspect-ratio: {{ $aspect }}; border-radius: {{ $radius }}px;">

        <div class="rj-lb-vh2-poster">
            @if($poster !== '')
                <img src="{{ $poster }}" alt="" loading="lazy" decoding="async">
            @endif
        </div>

        @if($video)
            <div class="rj-lb-vh2-video">
                <div class="rj-lb-vh2-zoom">
                    @if($video['type'] === 'video')
                        <video class="rj-lb-vh2-video-el" src="{{ $video['src'] }}" muted loop playsinline disablepictureinpicture preload="metadata" @if($poster !== '')poster="{{ $poster }}" @endif></video>
                    @else
                        <iframe class="rj-lb-vh2-iframe" src="{{ $video['src'] }}" title="video" loading="lazy"
                                allow="autoplay; fullscreen; picture-in-picture" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                    @endif
                </div>
            </div>
        @endif

        <div class="rj-lb-vh2-overlay" style="opacity: {{ $overlay / 100 }};"></div>

        <div class="rj-lb-vh2-content">
            @if($badge !== '')
                <span class="rj-lb-vh2-badge" style="background-color: {{ $badgeBg }}; color: {{ $badgeClr }};">{{ $badge }}</span>
            @endif

            @if(count($titleLines))
                <h2 class="rj-lb-vh2-title" style="color: {{ $textClr }};" aria-label="{{ $titleText }}">
                    @foreach($titleLines as $i => $line)
                        <span class="ln" aria-hidden="true"><span style="--i: {{ $i }};">{{ $line }}</span></span>
                    @endforeach
                </h2>
            @endif

            @if($linkUrl !== '')
                <a href="{{ $linkUrl }}" class="rj-lb-vh2-explore" style="color: {{ $textClr }};">
                    {{ __('Explore') }}
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            @endif
        </div>

        @if($video)
            <div class="rj-lb-vh2-load" aria-hidden="true"></div>
        @endif
    </div>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var card = root.querySelector('.rj-lb-vh2-card');
        var vid = root.querySelector('video.rj-lb-vh2-video-el');
        var frame = root.querySelector('iframe.rj-lb-vh2-iframe');
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var hasIO = 'IntersectionObserver' in window;

        var entered = false, opened = false, ready = !(vid || frame), enterAt = 0;

        function watchPlayback() {
            if (!vid || !hasIO) return;
            new IntersectionObserver(function (e) {
                if (e[0].isIntersecting) vid.play().catch(function () {});
                else vid.pause();
            }, { threshold: 0.05 }).observe(card);
        }

        function open() {
            if (opened) return;
            opened = true;
            root.classList.add('is-open');
            if (vid) vid.play().catch(function () {});
            watchPlayback();
        }

        function tryOpen() {
            if (!entered || !ready || opened) return;
            setTimeout(open, Math.max(0, 900 - (Date.now() - enterAt)));
        }

        function markReady() {
            ready = true;
            tryOpen();
        }

        function enter() {
            if (entered) return;
            entered = true;
            enterAt = reduce ? 0 : Date.now();
            root.classList.add('is-in');
            setTimeout(markReady, 4000);
            tryOpen();
        }

        if (vid) {
            if (vid.readyState >= 3) {
                ready = true;
            } else {
                vid.addEventListener('canplay', markReady, { once: true });
                vid.addEventListener('error', markReady, { once: true });
            }
        }

        if (frame) {
            frame.addEventListener('load', markReady, { once: true });
        }

        if (reduce) ready = true;

        if (!hasIO) {
            enter();
            return;
        }

        if (vid) {
            var pre = new IntersectionObserver(function (e) {
                if (e[0].isIntersecting) {
                    vid.preload = 'auto';
                    pre.disconnect();
                }
            }, { rootMargin: '400px 0px' });
            pre.observe(root);
        }

        var io = new IntersectionObserver(function (e) {
            if (e[0].isIntersecting) {
                enter();
                io.disconnect();
            }
        }, { threshold: 0.25 });
        io.observe(root);
    })();
    </script>

    <style>
        #{{ $uid }}.rj-lb-vh2 {
            width: 100%;
            padding: clamp(16px, 3vw, 40px) clamp(12px, 3vw, 40px);
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-vh2-card {
            position: relative;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            overflow: hidden;
            background: #2d2418;
            isolation: isolate;
            container-type: size;
        }

        #{{ $uid }} .rj-lb-vh2-poster,
        #{{ $uid }} .rj-lb-vh2-video,
        #{{ $uid }} .rj-lb-vh2-zoom {
            position: absolute;
            inset: 0;
        }

        #{{ $uid }} .rj-lb-vh2-poster img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #{{ $uid }} .rj-lb-vh2-video-el {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: 0;
        }

        #{{ $uid }} .rj-lb-vh2-iframe {
            position: absolute;
            top: 50%;
            left: 50%;
            width: max(100cqw, 177.78cqh);
            height: max(100cqh, 56.25cqw);
            transform: translate(-50%, -50%);
            border: 0;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-vh2-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(20, 14, 8, .15) 0%, rgba(20, 14, 8, .25) 45%, rgba(20, 14, 8, .75) 100%);
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-vh2-content {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-start;
            padding: clamp(20px, 4vw, 48px);
            z-index: 2;
        }

        #{{ $uid }} .rj-lb-vh2-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 999px;
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: clamp(11px, 1vw, 13px);
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        #{{ $uid }} .rj-lb-vh2-title {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-weight: 900;
            font-size: clamp(40px, 7vw, 110px);
            line-height: 0.95;
            letter-spacing: -0.01em;
            margin: 0;
            max-width: 14ch;
            text-shadow: 0 2px 24px rgba(0, 0, 0, .25);
        }

        #{{ $uid }} .rj-lb-vh2-title .ln {
            display: block;
            overflow: hidden;
            padding-bottom: 0.12em;
            margin-bottom: -0.12em;
        }

        #{{ $uid }} .rj-lb-vh2-title .ln > span {
            display: block;
        }

        #{{ $uid }} .rj-lb-vh2-explore {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            text-decoration: none;
            opacity: 0.9;
            transition: gap 0.25s ease, opacity 0.2s ease;
        }

        #{{ $uid }} .rj-lb-vh2-explore:hover {
            gap: 14px;
            opacity: 1;
        }

        #{{ $uid }} .rj-lb-vh2-load {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 3px;
            overflow: hidden;
            z-index: 3;
            opacity: 0;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-vh2-load::after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 35%;
            background: rgba(255, 255, 255, .85);
            border-radius: 3px;
            transform: translateX(-100%);
            animation: lbvh2-load 1.2s cubic-bezier(.4, 0, .2, 1) infinite;
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-load {
            opacity: 1;
            transition: opacity .4s ease .3s;
        }

        #{{ $uid }}.anim.is-open .rj-lb-vh2-load {
            opacity: 0;
            transition: opacity .3s ease;
        }

        #{{ $uid }}.anim.is-open .rj-lb-vh2-load::after {
            animation: none;
        }

        #{{ $uid }}.anim .rj-lb-vh2-poster::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 30%, rgba(255, 255, 255, .14) 50%, transparent 70%);
            transform: translateX(-100%);
            opacity: 0;
        }

        #{{ $uid }}.anim.is-in:not(.is-open) .rj-lb-vh2-poster::after {
            opacity: 1;
            animation: lbvh2-shimmer 1.8s ease-in-out infinite;
        }

        #{{ $uid }}.anim .rj-lb-vh2-card {
            opacity: 0;
            transform: translateY(28px) scale(.985);
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-card {
            opacity: 1;
            transform: none;
            transition: opacity .7s ease, transform .9s cubic-bezier(.2, .7, .2, 1);
        }

        #{{ $uid }}.anim .rj-lb-vh2-poster img {
            transform: scale(1.1);
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-poster img {
            transform: none;
            transition: transform 6s cubic-bezier(.2, .6, .2, 1);
        }

        #{{ $uid }}.anim .rj-lb-vh2-video {
            opacity: 0;
            clip-path: inset(49% 46% 49% 46% round 20px);
        }

        #{{ $uid }}.anim.is-open .rj-lb-vh2-video {
            opacity: 1;
            clip-path: inset(0% 0% 0% 0% round 0px);
            animation: lbvh2-window var(--open) cubic-bezier(.65, 0, .2, 1) both;
        }

        #{{ $uid }}.anim .rj-lb-vh2-zoom {
            transform: scale(1.25);
        }

        #{{ $uid }}.anim.is-open .rj-lb-vh2-zoom {
            transform: none;
            transition: transform calc(var(--open) * 1.3) cubic-bezier(.2, .6, .2, 1);
        }

        #{{ $uid }}.anim .rj-lb-vh2-badge {
            opacity: 0;
            transform: translateY(10px) scale(.9);
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-badge {
            opacity: 1;
            transform: none;
            transition: opacity .6s ease .2s, transform .6s cubic-bezier(.2, .7, .2, 1) .2s;
        }

        #{{ $uid }}.anim .rj-lb-vh2-title .ln > span {
            transform: translateY(115%);
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-title .ln > span {
            transform: none;
            transition: transform .9s cubic-bezier(.2, .7, .2, 1) calc(.35s + var(--i) * .12s);
        }

        #{{ $uid }}.anim .rj-lb-vh2-explore {
            opacity: 0;
            transform: translateY(12px);
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-explore {
            opacity: .9;
            transform: none;
            transition: opacity .6s ease .8s, transform .6s cubic-bezier(.2, .7, .2, 1) .8s, gap .25s ease;
        }

        @keyframes lbvh2-window {
            0% { clip-path: inset(49% 46% 49% 46% round 20px); }
            45% { clip-path: inset(46% 0% 46% 0% round 0px); }
            100% { clip-path: inset(0% 0% 0% 0% round 0px); }
        }

        @keyframes lbvh2-shimmer {
            to { transform: translateX(100%); }
        }

        @keyframes lbvh2-load {
            to { transform: translateX(290%); }
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-vh2-card { aspect-ratio: var(--m-aspect) !important; }
            #{{ $uid }} .rj-lb-vh2-title { max-width: 100%; }
        }

        @container rj (max-width: 768px) {
            #{{ $uid }} .rj-lb-vh2-card { aspect-ratio: var(--m-aspect) !important; }
            #{{ $uid }} .rj-lb-vh2-title { max-width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }}.anim .rj-lb-vh2-card,
            #{{ $uid }}.anim .rj-lb-vh2-poster img,
            #{{ $uid }}.anim .rj-lb-vh2-video,
            #{{ $uid }}.anim .rj-lb-vh2-zoom,
            #{{ $uid }}.anim .rj-lb-vh2-badge,
            #{{ $uid }}.anim .rj-lb-vh2-title .ln > span,
            #{{ $uid }}.anim .rj-lb-vh2-explore {
                animation: none !important;
                clip-path: none !important;
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }

            #{{ $uid }} .rj-lb-vh2-load,
            #{{ $uid }}.anim .rj-lb-vh2-poster::after {
                display: none;
            }
        }
    </style>
</section>