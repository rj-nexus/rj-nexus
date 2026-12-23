@php
    $uid = 'lbgl_' . substr(md5(uniqid('', true)), 0, 8);

    // Only allow plain color values (hex / named / rgb(a) / hsl(a)) so nothing can break out of the style attribute.
    $safeColor = function ($v, $fallback) {
        $v = trim((string) $v);

        return preg_match('/^(#[0-9a-f]{3,8}|[a-z]+|(rgb|hsl)a?\([0-9\s.,%\/-]+\))$/i', $v) ? $v : $fallback;
    };

    // Empty value or the old light-theme default => use the new gold/dark default. Anything else the admin chose is kept.
    $pickColor = function ($key, $legacy, $new) use ($settings, $safeColor) {
        $v = trim((string) ($settings[$key] ?? ''));

        if ($v === '' || strcasecmp($v, $legacy) === 0) {
            return $new;
        }

        return $safeColor($v, $new);
    };

    $bg = $pickColor('bg_color', '#faf6f0', '#0f0d0a');
    $text = $pickColor('text_color', '#2d2418', '#f5efe3');
    $accent = $pickColor('accent_color', '#b05c3a', '#c9a961');
    $cardBg = $pickColor('card_bg', '#ffffff', '#1a1611');
    $ov = $pickColor('overlay_color', '#b05c3a', $accent);

    $cols = max(2, min(6, (int) ($settings['columns'] ?? 4)));
    $colsT = min($cols, 3);
    $colsM = min($cols, 2);
    $gap = max(0, min(12, (int) ($settings['gap'] ?? 2)));

    $aspects = ['story' => '9 / 16', 'portrait' => '4 / 5', 'square' => '1 / 1'];
    $aspectKey = $settings['aspect'] ?? 'story';
    $ar = $aspects[$aspectKey] ?? $aspects['story'];

    // Flag sits only in the top corners (bottom corners are used by the name / role).
    $posIn = $settings['flag_position'] ?? 'tr';
    $pos = in_array($posIn, ['tr', 'br'], true) ? 'tr' : 'tl';

    $fs = max(30, min(100, (int) ($settings['flag_size'] ?? 50)));
    $fp = (int) round(18 + $fs * 0.24);

    $unsafe = fn ($u) => (bool) preg_match('#^\s*(javascript|data|vbscript):#i', (string) $u);

    $flagUrl = function ($f) use ($unsafe) {
        $f = trim((string) $f);

        if ($f === '' || $unsafe($f) || !preg_match('#\.(png|webp|jpe?g|gif|svg|avif)(\?.*)?$#i', $f)) {
            return '';
        }

        return preg_match('#^(https?:)?//#i', $f) ? $f : asset(ltrim($f, '/'));
    };

    $vars = '--bg: ' . $bg . '; --tx: ' . $text . '; --ac: ' . $accent . '; --cb: ' . $cardBg . '; --ov: ' . $ov
        . '; --cols: ' . $cols . '; --cols-t: ' . $colsT . '; --cols-m: ' . $colsM . '; --gap: ' . $gap . 'px; --ar: ' . $ar
        . '; --fp: ' . $fp . 'px;';
@endphp

<section class="rj-lb-gl" id="{{ $uid }}" data-pos="{{ $pos }}" style="{{ $vars }} background-color: {{ $bg }}; color: {{ $text }};">
    <script>document.currentScript.parentNode.classList.add('anim');</script>

    <div class="rj-lb-gl-wrap">
        @if($guests->isEmpty())
            <p class="rj-lb-gl-empty">{{ __('No guests yet.') }}</p>
        @endif

        <div class="rj-lb-gl-grid">
            @foreach($guests as $guest)
                @php
                    $name = (string) $guest->name();
                    $role = (string) $guest->role();
                    $quote = (string) $guest->quote();
                    $meta = (string) $guest->meta();

                    $photo = trim((string) $guest->photo);
                    $kind = 'none';
                    $mediaUrl = '';
                    $embed = '';
                    $thumb = '';

                    if ($photo !== '' && !$unsafe($photo)) {
                        $mediaUrl = preg_match('#^(https?:)?//#i', $photo) ? $photo : asset(ltrim($photo, '/'));

                        if (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_\-]{11})#i', $photo, $m)) {
                            $kind = 'embed';
                            $embed = 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
                            $thumb = 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg';
                        } elseif (preg_match('#vimeo\.com/(?:.*?/)?(\d+)#i', $photo, $m)) {
                            $kind = 'embed';
                            $embed = 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1&title=0&byline=0&portrait=0';
                        } elseif (preg_match('#\.(mp4|webm|ogg|mov)(\?|$)#i', $photo)) {
                            $kind = 'video';
                        } else {
                            $kind = 'image';
                        }
                    }

                    $country = $guest->country;
                    $countryName = $country ? trim((string) $country->name) : '';
                    $flagRaw = $country ? trim((string) $country->flag) : '';
                    $flagImg = $flagUrl($flagRaw);
                    $flagEmoji = ($flagImg === '' && $flagRaw !== '' && mb_strlen($flagRaw) <= 8) ? $flagRaw : '';

                    $label = trim($name . ($countryName !== '' ? ' — ' . $countryName : ''));
                    $hasMore = $quote !== '' || $meta !== '' || $countryName !== '';
                @endphp

                <article class="rj-lb-gl-card rj-lb-gl-rv" tabindex="0" role="button" aria-haspopup="dialog" aria-label="{{ $label }}"
                         data-name="{{ $name }}"
                         data-role="{{ $role }}"
                         data-quote="{{ $quote }}"
                         data-meta="{{ $meta }}"
                         data-kind="{{ $kind }}"
                         data-media="{{ $mediaUrl }}"
                         data-embed="{{ $embed }}"
                         data-flag="{{ $flagImg }}"
                         data-emoji="{{ $flagEmoji }}"
                         data-country="{{ $countryName }}">

                    <div class="rj-lb-gl-media">
                        @if($kind === 'image')
                            <img src="{{ $mediaUrl }}" alt="" loading="lazy" decoding="async">
                        @elseif($kind === 'video')
                            <video src="{{ $mediaUrl }}#t=0.1" muted loop playsinline preload="metadata"></video>
                        @elseif($kind === 'embed' && $thumb !== '')
                            <img src="{{ $thumb }}" alt="" loading="lazy" decoding="async">
                        @else
                            <div class="rj-lb-gl-ph">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            </div>
                        @endif
                    </div>

                    <span class="rj-lb-gl-scrim" aria-hidden="true"></span>
                    <span class="rj-lb-gl-tint" aria-hidden="true"></span>

                    <span class="rj-lb-gl-bars" aria-hidden="true"><i></i><i></i><i></i></span>

                    @if($kind === 'video' || $kind === 'embed')
                        <span class="rj-lb-gl-play" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13a1 1 0 001.5.86l10.5-6.5a1 1 0 000-1.72L9.5 4.64A1 1 0 008 5.5z"/></svg>
                        </span>
                    @endif

                    @if($flagImg !== '')
                        <span class="rj-lb-gl-flag" aria-hidden="true"><img src="{{ $flagImg }}" alt="" loading="lazy" decoding="async"></span>
                    @elseif($flagEmoji !== '')
                        <span class="rj-lb-gl-flag rj-lb-gl-emoji" aria-hidden="true">{{ $flagEmoji }}</span>
                    @endif

                    <div class="rj-lb-gl-info">
                        <h4 class="rj-lb-gl-name"><span>{{ $name }}</span></h4>
                        @if($role !== '')
                            <p class="rj-lb-gl-role">{{ $role }}</p>
                        @endif

                        @if($hasMore)
                            <div class="rj-lb-gl-more">
                                <div>
                                    @if($countryName !== '')
                                        <span class="rj-lb-gl-ovc">{{ $countryName }}</span>
                                    @endif
                                    @if($quote !== '')
                                        <p class="rj-lb-gl-quote">“{{ $quote }}”</p>
                                    @endif
                                    @if($meta !== '')
                                        <p class="rj-lb-gl-meta">{{ $meta }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    <div class="rj-lb-gl-modal" id="{{ $uid }}-modal" data-for="{{ $uid }}" data-pos="{{ $pos }}" style="{{ $vars }}" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="rj-lb-gl-mbox">
            <button type="button" class="rj-lb-gl-mclose" aria-label="{{ __('Close') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="rj-lb-gl-mhead">
                <div class="rj-lb-gl-mmedia"></div>
                <div class="rj-lb-gl-mflag"></div>
            </div>

            <div class="rj-lb-gl-mdetails">
                <div class="rj-lb-gl-mcountry"><span class="e"></span><span class="n"></span></div>
                <h3 class="rj-lb-gl-mname"></h3>
                <p class="rj-lb-gl-mrole"></p>
                <p class="rj-lb-gl-mquote"></p>
                <p class="rj-lb-gl-mmeta"></p>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var uid = @js($uid);
        var root = document.getElementById(uid);
        if (!root) return;

        var modal = document.getElementById(uid + '-modal');
        if (!modal) return;

        [].slice.call(document.querySelectorAll('body > .rj-lb-gl-modal')).forEach(function (m) {
            if (m !== modal && !document.getElementById(m.getAttribute('data-for'))) m.remove();
        });
        document.body.appendChild(modal);

        var PH = '<div class="rj-lb-gl-ph"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg></div>';

        var mMedia = modal.querySelector('.rj-lb-gl-mmedia');
        var mFlag = modal.querySelector('.rj-lb-gl-mflag');
        var closeBtn = modal.querySelector('.rj-lb-gl-mclose');
        var cards = [].slice.call(root.querySelectorAll('.rj-lb-gl-card'));
        var hoverOK = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        var lastFocus = null, prevOverflow = '';

        function node(tag) { return document.createElement(tag); }

        function setText(sel, v) {
            var n = modal.querySelector(sel);
            n.textContent = v || '';
            n.style.display = v ? '' : 'none';
        }

        function openModal(card) {
            var d = card.dataset;

            mMedia.textContent = '';
            mFlag.textContent = '';
            mFlag.classList.remove('is-emoji');

            if (d.kind === 'image') {
                var im = node('img');
                im.src = d.media;
                im.alt = d.name || '';
                mMedia.appendChild(im);
            } else if (d.kind === 'video') {
                var vd = node('video');
                vd.src = d.media;
                vd.controls = true;
                vd.autoplay = true;
                vd.loop = true;
                vd.playsInline = true;
                mMedia.appendChild(vd);
            } else if (d.kind === 'embed' && d.embed) {
                var fr = node('iframe');
                fr.src = d.embed;
                fr.allow = 'autoplay; encrypted-media; fullscreen; picture-in-picture';
                fr.allowFullscreen = true;
                fr.setAttribute('title', d.name || '');
                mMedia.appendChild(fr);
            } else {
                mMedia.innerHTML = PH;
            }

            if (d.flag) {
                var fi = node('img');
                fi.src = d.flag;
                fi.alt = '';
                mFlag.appendChild(fi);
            } else if (d.emoji) {
                mFlag.textContent = d.emoji;
                mFlag.classList.add('is-emoji');
            }

            modal.querySelector('.rj-lb-gl-mcountry .e').textContent = d.emoji || '';
            modal.querySelector('.rj-lb-gl-mcountry .n').textContent = d.country || '';
            modal.querySelector('.rj-lb-gl-mcountry').style.display = (d.emoji || d.country) ? '' : 'none';
            setText('.rj-lb-gl-mname', d.name);
            setText('.rj-lb-gl-mrole', d.role);
            setText('.rj-lb-gl-mquote', d.quote ? '“' + d.quote + '”' : '');
            setText('.rj-lb-gl-mmeta', d.meta);
            modal.setAttribute('aria-label', d.name || '');

            lastFocus = card;
            prevOverflow = document.documentElement.style.overflow;
            document.documentElement.style.overflow = 'hidden';
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            closeBtn.focus({ preventScroll: true });
        }

        function closeModal() {
            if (!modal.classList.contains('is-open')) return;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            mMedia.textContent = '';
            document.documentElement.style.overflow = prevOverflow;
            if (lastFocus) lastFocus.focus({ preventScroll: true });
        }

        cards.forEach(function (card) {
            var v = card.querySelector('video');

            if (v && hoverOK) {
                card.addEventListener('mouseenter', function () { v.play().catch(function () {}); });
                card.addEventListener('mouseleave', function () {
                    v.pause();
                    v.currentTime = 0.1;
                });
            }

            card.addEventListener('click', function () { openModal(card); });
            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openModal(card);
                }
            });
        });

        closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModal();
        });

        var revealEls = [].slice.call(root.querySelectorAll('.rj-lb-gl-rv'));

        function finish(el) {
            el.classList.remove('rj-lb-gl-rv', 'is-in');
            el.style.removeProperty('--d');
        }

        function show(el, delay) {
            el.style.setProperty('--d', delay + 'ms');
            el.classList.add('is-in');

            el.addEventListener('transitionend', function te(e) {
                if (e.propertyName !== 'transform') return;
                el.removeEventListener('transitionend', te);
                finish(el);
            });

            setTimeout(function () { finish(el); }, delay + 1000);
        }

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                var n = 0;
                entries.forEach(function (en) {
                    if (!en.isIntersecting) return;
                    io.unobserve(en.target);
                    show(en.target, Math.min(n, 6) * 70);
                    n++;
                });
            }, { rootMargin: '0px 0px -6% 0px', threshold: 0.05 });

            revealEls.forEach(function (el) { io.observe(el); });
        } else {
            revealEls.forEach(finish);
        }
    })();
    </script>

    <style>
        #{{ $uid }}.rj-lb-gl {
            width: 100%;
            padding: clamp(28px, 5vw, 64px) clamp(10px, 3vw, 40px);
            box-sizing: border-box;
            font-family: var(--rj-font-body, 'Inter', sans-serif);
        }

        #{{ $uid }} .rj-lb-gl-wrap {
            max-width: 1200px;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            background: var(--bg);
            box-shadow: 0 0 0 1px color-mix(in srgb, var(--ac) 22%, transparent), 0 24px 60px rgba(0, 0, 0, 0.35);
        }

        #{{ $uid }} .rj-lb-gl-empty {
            margin: 0;
            padding: 48px 16px;
            text-align: center;
            opacity: .6;
        }

        #{{ $uid }} .rj-lb-gl-grid {
            display: grid;
            grid-template-columns: repeat(var(--cols), minmax(0, 1fr));
            gap: var(--gap);
            background: var(--bg);
        }

        /* ===== Card (story) ===== */
        #{{ $uid }} .rj-lb-gl-card {
            position: relative;
            isolation: isolate;
            aspect-ratio: var(--ar);
            background: var(--cb);
            overflow: hidden;
            cursor: pointer;
            outline: none;
            -webkit-tap-highlight-color: transparent;
        }

        #{{ $uid }} .rj-lb-gl-card:focus-visible {
            outline: 2px solid var(--ac);
            outline-offset: -4px;
        }

        #{{ $uid }} .rj-lb-gl-media {
            position: absolute;
            inset: 0;
            z-index: 0;
            background: color-mix(in srgb, var(--ac) 10%, var(--cb));
        }

        #{{ $uid }} .rj-lb-gl-media img,
        #{{ $uid }} .rj-lb-gl-media video {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.9s cubic-bezier(.2, .7, .2, 1);
        }

        #{{ $uid }} .rj-lb-gl-ph {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ac);
            opacity: .5;
        }

        #{{ $uid }} .rj-lb-gl-ph svg {
            width: 56px;
            height: 56px;
        }

        #{{ $uid }} .rj-lb-gl-scrim {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background:
                linear-gradient(to top, rgba(10, 8, 5, 0.9) 0%, rgba(10, 8, 5, 0.45) 32%, rgba(10, 8, 5, 0) 58%),
                linear-gradient(to bottom, rgba(10, 8, 5, 0.5) 0%, rgba(10, 8, 5, 0) 20%);
        }

        #{{ $uid }} .rj-lb-gl-tint {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            opacity: 0;
            background: linear-gradient(to top, rgba(40, 28, 8, 0.92) 0%, rgba(40, 28, 8, 0.4) 70%, transparent 100%);
            background: linear-gradient(to top,
                color-mix(in srgb, var(--ov) 62%, #000) 0%,
                color-mix(in srgb, var(--ov) 34%, transparent) 55%,
                transparent 100%);
            transition: opacity 0.45s ease;
        }

        /* Story progress bars */
        #{{ $uid }} .rj-lb-gl-bars {
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            z-index: 3;
            display: flex;
            gap: 4px;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-gl-bars i {
            position: relative;
            flex: 1;
            height: 2.5px;
            border-radius: 2px;
            background: rgba(255, 255, 255, 0.35);
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-gl-bars i::after {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--ac);
            transform: scaleX(0);
            transform-origin: 0 50%;
        }

        #{{ $uid }} .rj-lb-gl-bars i:first-child::after {
            transform: scaleX(1);
        }

        @keyframes {{ $uid }}-b1 { 0% { transform: scaleX(0); } 33% { transform: scaleX(1); } 100% { transform: scaleX(1); } }
        @keyframes {{ $uid }}-b2 { 0%, 33% { transform: scaleX(0); } 66% { transform: scaleX(1); } 100% { transform: scaleX(1); } }
        @keyframes {{ $uid }}-b3 { 0%, 66% { transform: scaleX(0); } 100% { transform: scaleX(1); } }

        /* Play badge for video / embed */
        #{{ $uid }} .rj-lb-gl-play {
            position: absolute;
            top: 50%;
            left: 50%;
            z-index: 3;
            width: 48px;
            height: 48px;
            margin: -24px 0 0 -24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ac);
            background: rgba(10, 8, 5, 0.55);
            border: 1px solid var(--ac);
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
            pointer-events: none;
            transition: opacity .3s ease, transform .3s ease;
        }

        #{{ $uid }} .rj-lb-gl-play svg {
            width: 18px;
            height: 18px;
            margin-left: 2px;
        }

        /* Small country flag: only visible on hover */
        #{{ $uid }} .rj-lb-gl-flag {
            position: absolute;
            top: 26px;
            z-index: 4;
            width: var(--fp);
            height: var(--fp);
            border-radius: 50%;
            overflow: hidden;
            background: #fff;
            border: 2px solid var(--ac);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4);
            pointer-events: none;
            opacity: 0;
            transform: scale(.4) rotate(-24deg);
            transition: opacity .3s ease, transform .5s cubic-bezier(.34, 1.56, .64, 1);
        }

        #{{ $uid }}[data-pos="tl"] .rj-lb-gl-flag { left: 12px; }
        #{{ $uid }}[data-pos="tr"] .rj-lb-gl-flag { right: 12px; }

        #{{ $uid }} .rj-lb-gl-flag img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #{{ $uid }} .rj-lb-gl-emoji {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: calc(var(--fp) * .55);
            line-height: 1;
        }

        /* Name / role / hover details */
        #{{ $uid }} .rj-lb-gl-info {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 4;
            padding: 0 16px 16px;
            color: #fff;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-gl-name {
            margin: 0;
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(17px, 1.7vw, 22px);
            font-weight: 700;
            line-height: 1.2;
            color: #fff;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
        }

        #{{ $uid }} .rj-lb-gl-name span {
            background-image: linear-gradient(var(--ac), var(--ac));
            background-repeat: no-repeat;
            background-position: 0 100%;
            background-size: 0 2px;
            padding-bottom: 3px;
            transition: background-size 0.45s ease;
        }

        #{{ $uid }} .rj-lb-gl-role {
            margin: 6px 0 0;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ac);
            transition: color .3s ease;
        }

        #{{ $uid }} .rj-lb-gl-more {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.45s cubic-bezier(.2, .7, .2, 1);
        }

        #{{ $uid }} .rj-lb-gl-more > div {
            min-height: 0;
            overflow: hidden;
            opacity: 0;
            transform: translateY(8px);
            transition: opacity .35s ease, transform .45s cubic-bezier(.2, .7, .2, 1);
        }

        #{{ $uid }} .rj-lb-gl-ovc {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        #{{ $uid }} .rj-lb-gl-ovc::before {
            content: "";
            width: 18px;
            height: 1px;
            background: currentColor;
            opacity: .8;
        }

        #{{ $uid }} .rj-lb-gl-quote {
            margin: 8px 0 0;
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-style: italic;
            font-size: 14px;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-gl-meta {
            margin: 8px 0 0;
            font-size: 12px;
            opacity: 0.85;
        }

        /* Active state: keyboard focus (all devices) */
        #{{ $uid }} .rj-lb-gl-card:focus-visible .rj-lb-gl-tint { opacity: 1; }
        #{{ $uid }} .rj-lb-gl-card:focus-visible .rj-lb-gl-flag { opacity: 1; transform: none; }
        #{{ $uid }} .rj-lb-gl-card:focus-visible .rj-lb-gl-more { grid-template-rows: 1fr; }
        #{{ $uid }} .rj-lb-gl-card:focus-visible .rj-lb-gl-more > div { opacity: 1; transform: none; }
        #{{ $uid }} .rj-lb-gl-card:focus-visible .rj-lb-gl-role { color: rgba(255, 255, 255, .85); }

        /* Active state: mouse hover (only on devices that really hover) */
        @media (hover: hover) {
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-tint { opacity: 1; }
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-flag { opacity: 1; transform: none; }
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-more { grid-template-rows: 1fr; }
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-more > div { opacity: 1; transform: none; }
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-role { color: rgba(255, 255, 255, .85); }
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-name span { background-size: 100% 2px; }
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-media img,
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-media video { transform: scale(1.06); }
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-play { opacity: 0; transform: scale(.7); }

            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-bars i:nth-child(1)::after { animation: {{ $uid }}-b1 7s linear infinite; }
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-bars i:nth-child(2)::after { animation: {{ $uid }}-b2 7s linear infinite; }
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-bars i:nth-child(3)::after { animation: {{ $uid }}-b3 7s linear infinite; }
        }

        /* Scroll reveal */
        #{{ $uid }}.anim .rj-lb-gl-rv {
            opacity: 0;
            transform: translateY(16px) scale(.98);
        }

        #{{ $uid }}.anim .rj-lb-gl-rv.is-in {
            opacity: 1;
            transform: none;
            transition: opacity .5s ease var(--d, 0ms), transform .55s cubic-bezier(.2, .7, .2, 1) var(--d, 0ms);
        }

        /* ===== Modal ===== */
        #{{ $uid }}-modal.rj-lb-gl-modal {
            position: fixed;
            inset: 0;
            z-index: 99990;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            box-sizing: border-box;
            background: rgba(10, 8, 5, 0.86);
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        #{{ $uid }}-modal.is-open {
            opacity: 1;
            visibility: visible;
        }

        #{{ $uid }}-modal .rj-lb-gl-mbox {
            position: relative;
            display: grid;
            grid-template-columns: minmax(0, 360px) minmax(0, 1fr);
            width: 100%;
            max-width: 880px;
            max-height: 92vh;
            max-height: 92dvh;
            overflow-y: auto;
            overscroll-behavior: contain;
            background: var(--cb);
            color: var(--tx);
            border-radius: 20px;
            box-shadow: 0 0 0 1px color-mix(in srgb, var(--ac) 35%, transparent), 0 30px 80px rgba(0, 0, 0, 0.6);
            font-family: var(--rj-font-body, 'Inter', sans-serif);
            transform: translateY(18px) scale(.97);
            transition: transform 0.35s cubic-bezier(.2, .7, .2, 1);
        }

        #{{ $uid }}-modal.is-open .rj-lb-gl-mbox {
            transform: none;
        }

        #{{ $uid }}-modal .rj-lb-gl-mclose {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 6;
            width: 40px;
            height: 40px;
            padding: 0;
            border: 1px solid color-mix(in srgb, var(--ac) 60%, transparent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(10, 8, 5, 0.6);
            color: #fff;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }

        #{{ $uid }}-modal .rj-lb-gl-mclose:hover {
            background: var(--ac);
            color: #1a1611;
            transform: rotate(90deg);
        }

        #{{ $uid }}-modal .rj-lb-gl-mclose svg {
            width: 20px;
            height: 20px;
        }

        #{{ $uid }}-modal .rj-lb-gl-mhead {
            position: relative;
            overflow: hidden;
            background: #0a0805;
        }

        #{{ $uid }}-modal .rj-lb-gl-mmedia {
            width: 100%;
            aspect-ratio: 9 / 16;
            max-height: 92vh;
            max-height: 92dvh;
        }

        #{{ $uid }}-modal .rj-lb-gl-mmedia img,
        #{{ $uid }}-modal .rj-lb-gl-mmedia video,
        #{{ $uid }}-modal .rj-lb-gl-mmedia iframe {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: 0;
        }

        #{{ $uid }}-modal .rj-lb-gl-ph {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ac);
            opacity: .5;
        }

        #{{ $uid }}-modal .rj-lb-gl-ph svg {
            width: 56px;
            height: 56px;
        }

        #{{ $uid }}-modal .rj-lb-gl-mflag {
            position: absolute;
            top: 16px;
            z-index: 3;
            width: calc(var(--fp) * 1.2);
            height: calc(var(--fp) * 1.2);
            border-radius: 50%;
            overflow: hidden;
            background: #fff;
            border: 2px solid var(--ac);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.45);
            pointer-events: none;
        }

        #{{ $uid }}-modal .rj-lb-gl-mflag:empty { display: none; }

        #{{ $uid }}-modal .rj-lb-gl-mflag.is-emoji {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: calc(var(--fp) * .65);
        }

        #{{ $uid }}-modal .rj-lb-gl-mflag img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #{{ $uid }}-modal[data-pos="tl"] .rj-lb-gl-mflag { left: 16px; }
        #{{ $uid }}-modal[data-pos="tr"] .rj-lb-gl-mflag { right: 16px; }

        #{{ $uid }}-modal .rj-lb-gl-mdetails {
            align-self: center;
            padding: 32px 34px;
        }

        #{{ $uid }}-modal .rj-lb-gl-mdetails::before {
            content: "";
            display: block;
            width: 44px;
            height: 3px;
            margin-bottom: 18px;
            border-radius: 3px;
            background: var(--ac);
        }

        #{{ $uid }}-modal .rj-lb-gl-mcountry {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--ac);
        }

        #{{ $uid }}-modal .rj-lb-gl-mcountry .e {
            font-size: 20px;
            letter-spacing: 0;
        }

        #{{ $uid }}-modal .rj-lb-gl-mname {
            margin: 0 0 6px;
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(26px, 3vw, 36px);
            font-weight: 700;
            line-height: 1.15;
            color: var(--tx);
        }

        #{{ $uid }}-modal .rj-lb-gl-mrole {
            margin: 0 0 20px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--ac);
        }

        #{{ $uid }}-modal .rj-lb-gl-mquote {
            margin: 0 0 16px;
            padding-left: 16px;
            border-left: 3px solid var(--ac);
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-style: italic;
            font-size: 19px;
            line-height: 1.6;
        }

        #{{ $uid }}-modal .rj-lb-gl-mmeta {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
            opacity: 0.7;
        }

        /* ===== Responsive ===== */
        @media (max-width: 900px) {
            #{{ $uid }} .rj-lb-gl-grid {
                grid-template-columns: repeat(var(--cols-t), minmax(0, 1fr));
            }
        }

        @media (max-width: 767px) {
            #{{ $uid }}-modal { align-items: flex-end; padding: 0; }

            #{{ $uid }}-modal .rj-lb-gl-mbox {
                display: block;
                max-width: 100%;
                border-radius: 22px 22px 0 0;
            }

            #{{ $uid }}-modal .rj-lb-gl-mmedia {
                aspect-ratio: 4 / 5;
                max-height: 58vh;
                max-height: 58dvh;
            }

            #{{ $uid }}-modal[data-pos="tr"] .rj-lb-gl-mflag { right: 64px; }

            #{{ $uid }}-modal .rj-lb-gl-mdetails { padding: 22px 22px 30px; }
            #{{ $uid }}-modal .rj-lb-gl-mquote { font-size: 17px; }
        }

        @media (max-width: 560px) {
            #{{ $uid }}.rj-lb-gl { padding-left: 8px; padding-right: 8px; }

            #{{ $uid }} .rj-lb-gl-wrap { border-radius: 14px; }

            #{{ $uid }} .rj-lb-gl-grid {
                grid-template-columns: repeat(var(--cols-m), minmax(0, 1fr));
            }

            #{{ $uid }} .rj-lb-gl-bars { top: 8px; left: 8px; right: 8px; gap: 3px; }
            #{{ $uid }} .rj-lb-gl-info { padding: 0 11px 12px; }
            #{{ $uid }} .rj-lb-gl-name { font-size: 15px; }
            #{{ $uid }} .rj-lb-gl-role { font-size: 9.5px; margin-top: 4px; }
            #{{ $uid }} .rj-lb-gl-play { width: 40px; height: 40px; margin: -20px 0 0 -20px; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-gl-media img,
            #{{ $uid }} .rj-lb-gl-media video,
            #{{ $uid }} .rj-lb-gl-flag,
            #{{ $uid }} .rj-lb-gl-tint,
            #{{ $uid }} .rj-lb-gl-more,
            #{{ $uid }} .rj-lb-gl-more > div,
            #{{ $uid }} .rj-lb-gl-name span,
            #{{ $uid }}-modal,
            #{{ $uid }}-modal .rj-lb-gl-mbox {
                transition: none !important;
            }

            #{{ $uid }} .rj-lb-gl-bars i::after { animation: none !important; }

            #{{ $uid }}.anim .rj-lb-gl-rv {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</section>