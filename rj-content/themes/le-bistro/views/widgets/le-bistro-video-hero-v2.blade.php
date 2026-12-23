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

<section class="rj-lb-vh2" id="{{ $uid }}" style="background-color: {{ $bg }}; --open: {{ $openDur }}s; --r: {{ $radius }}px; --m-aspect: {{ $mAspect }};">
    <script>document.currentScript.parentNode.classList.add('anim');</script>

    <div class="rj-lb-vh2-card" style="aspect-ratio: {{ $aspect }};">

        {{-- Video səhifə yüklənən kimi çağırılır və kartın içində öz yerində hazır dayanır --}}
        <div class="rj-lb-vh2-media">
            @if($poster !== '')
                <img class="rj-lb-vh2-poster" src="{{ $poster }}" alt="" decoding="async">
            @endif

            @if($video)
                @if($video['type'] === 'video')
                    <video class="rj-lb-vh2-video-el" src="{{ $video['src'] }}" muted loop playsinline autoplay disablepictureinpicture preload="auto" @if($poster !== '')poster="{{ $poster }}" @endif></video>
                @else
                    <iframe class="rj-lb-vh2-iframe" src="{{ $video['src'] }}" title="video"
                            allow="autoplay; fullscreen; picture-in-picture" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                @endif
            @endif
        </div>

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
    </div>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var card = root.querySelector('.rj-lb-vh2-card');
        var vid = root.querySelector('video.rj-lb-vh2-video-el');

        // Video ekrandan çıxanda dayanır, qayıdanda davam edir
        function watchPlayback() {
            if (!vid || !('IntersectionObserver' in window)) return;
            new IntersectionObserver(function (e) {
                if (e[0].isIntersecting) vid.play().catch(function () {});
                else vid.pause();
            }, { threshold: 0.05 }).observe(card);
        }

        // Animasiya başlayanda video artıq yüklənir və oynayır
        function enter() {
            root.classList.add('is-in');
            if (vid) vid.play().catch(function () {});
            watchPlayback();
        }

        if (!('IntersectionObserver' in window)) {
            enter();
            return;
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
            border-radius: var(--r);
            background: #2d2418;
            isolation: isolate;
            container-type: size;
        }

        #{{ $uid }} .rj-lb-vh2-media {
            position: absolute;
            inset: 0;
        }

        #{{ $uid }} .rj-lb-vh2-poster,
        #{{ $uid }} .rj-lb-vh2-video-el {
            position: absolute;
            inset: 0;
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

        /* Açılış: bütün banner (video daxil) mərkəzdən kənarlara doğru böyüyür */
        #{{ $uid }}.anim .rj-lb-vh2-card {
            clip-path: inset(43% 43% 43% 43% round 60px);
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-card {
            clip-path: inset(0% 0% 0% 0% round var(--r));
            transition: clip-path var(--open) cubic-bezier(.7, 0, .15, 1);
        }

        /* Video öz yerində durur, yalnız yüngülcə kiçilir */
        #{{ $uid }}.anim .rj-lb-vh2-media {
            transform: scale(1.18);
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-media {
            transform: none;
            transition: transform calc(var(--open) * 1.4) cubic-bezier(.2, .6, .2, 1);
        }

        /* Yazılar banner açılarkən növbə ilə gəlir */
        #{{ $uid }}.anim .rj-lb-vh2-badge {
            opacity: 0;
            transform: translateY(10px);
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-badge {
            opacity: 1;
            transform: none;
            transition: opacity .6s ease calc(var(--open) * .5), transform .6s cubic-bezier(.2, .7, .2, 1) calc(var(--open) * .5);
        }

        #{{ $uid }}.anim .rj-lb-vh2-title .ln > span {
            transform: translateY(115%);
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-title .ln > span {
            transform: none;
            transition: transform .9s cubic-bezier(.2, .7, .2, 1) calc(var(--open) * .5 + var(--i) * .12s);
        }

        #{{ $uid }}.anim .rj-lb-vh2-explore {
            opacity: 0;
            transform: translateY(12px);
        }

        #{{ $uid }}.anim.is-in .rj-lb-vh2-explore {
            opacity: .9;
            transform: none;
            transition: opacity .6s ease calc(var(--open) * .8), transform .6s cubic-bezier(.2, .7, .2, 1) calc(var(--open) * .8), gap .25s ease;
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-vh2-card { aspect-ratio: var(--m-aspect) !important; }
            #{{ $uid }} .rj-lb-vh2-title { max-width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }}.anim .rj-lb-vh2-card,
            #{{ $uid }}.anim .rj-lb-vh2-media,
            #{{ $uid }}.anim .rj-lb-vh2-badge,
            #{{ $uid }}.anim .rj-lb-vh2-title .ln > span,
            #{{ $uid }}.anim .rj-lb-vh2-explore {
                clip-path: none !important;
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
</section>