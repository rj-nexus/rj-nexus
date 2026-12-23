@php
    $uid = 'lbgl_' . substr(md5(uniqid('', true)), 0, 8);

    $bg = $settings['bg_color'] ?? '#faf6f0';
    $text = $settings['text_color'] ?? '#2d2418';
    $accent = $settings['accent_color'] ?? '#b05c3a';
    $cardBg = $settings['card_bg'] ?? '#ffffff';
    $ov = trim((string) ($settings['overlay_color'] ?? '')) ?: $accent;

    $layout = ($settings['layout_style'] ?? 'card') === 'poster' ? 'poster' : 'card';
    $posIn = $settings['flag_position'] ?? 'tl';
    $pos = in_array($posIn, ['tl', 'tr', 'bl', 'br'], true) ? $posIn : 'tl';
    $fs = max(30, min(100, (int) ($settings['flag_size'] ?? 100)));
    $rot = ['tl' => 0, 'tr' => 90, 'br' => 180, 'bl' => 270][$pos];

    $unsafe = fn ($u) => (bool) preg_match('#^\s*(javascript|data|vbscript):#i', (string) $u);

    $flagUrl = function ($f) use ($unsafe) {
        $f = trim((string) $f);

        if ($f === '' || $unsafe($f) || !preg_match('#\.(png|webp|jpe?g|gif|svg|avif)(\?.*)?$#i', $f)) {
            return '';
        }

        return preg_match('#^(https?:)?//#i', $f) ? $f : asset(ltrim($f, '/'));
    };

    $vars = '--bg: ' . $bg . '; --tx: ' . $text . '; --ac: ' . $accent . '; --cb: ' . $cardBg . '; --ov: ' . $ov . '; --fs: ' . $fs . '%; --rot: ' . $rot . 'deg;';
@endphp

<section class="rj-lb-gl is-{{ $layout }}" id="{{ $uid }}" data-pos="{{ $pos }}" style="{{ $vars }} background-color: {{ $bg }}; color: {{ $text }};">
    <script>document.currentScript.parentNode.classList.add('anim');</script>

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

                    @if($kind === 'video' || $kind === 'embed')
                        <span class="rj-lb-gl-play" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13a1 1 0 001.5.86l10.5-6.5a1 1 0 000-1.72L9.5 4.64A1 1 0 008 5.5z"/></svg>
                        </span>
                    @endif

                    @if($flagImg !== '')
                        <span class="rj-lb-gl-flag" aria-hidden="true"><img src="{{ $flagImg }}" alt="" loading="lazy" decoding="async"></span>
                    @elseif($flagEmoji !== '')
                        <span class="rj-lb-gl-emoji" aria-hidden="true">{{ $flagEmoji }}</span>
                    @endif

                    @if($quote !== '' || $meta !== '' || $countryName !== '')
                        <div class="rj-lb-gl-overlay">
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
                    @endif
                </div>

                <div class="rj-lb-gl-info">
                    <h4 class="rj-lb-gl-name"><span>{{ $name }}</span></h4>
                    @if($role !== '')
                        <p class="rj-lb-gl-role">{{ $role }}</p>
                    @endif
                </div>
            </article>
        @endforeach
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
            padding: clamp(32px, 5vw, 72px) clamp(14px, 4vw, 48px);
            box-sizing: border-box;
            font-family: var(--rj-font-body, 'Inter', sans-serif);
        }

        #{{ $uid }} .rj-lb-gl-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 320px));
            justify-content: center;
            gap: clamp(14px, 2vw, 26px);
            max-width: 1400px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-gl-card {
            position: relative;
            background: var(--cb);
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            outline: none;
            box-shadow: 0 6px 18px rgba(45, 36, 24, 0.10);
            transition: transform 0.35s cubic-bezier(.2, .7, .2, 1), box-shadow 0.35s ease;
            -webkit-tap-highlight-color: transparent;
        }

        #{{ $uid }} .rj-lb-gl-card:focus-visible {
            box-shadow: 0 0 0 3px var(--bg), 0 0 0 5px var(--ac);
        }

        #{{ $uid }} .rj-lb-gl-media {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            background: color-mix(in srgb, var(--ac) 12%, var(--cb));
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-gl-media img,
        #{{ $uid }} .rj-lb-gl-media video {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(.2, .7, .2, 1);
        }

        #{{ $uid }} .rj-lb-gl-ph {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ac);
            opacity: .55;
        }

        #{{ $uid }} .rj-lb-gl-ph svg {
            width: 52px;
            height: 52px;
        }

        #{{ $uid }} .rj-lb-gl-play {
            position: absolute;
            top: 50%;
            left: 50%;
            z-index: 3;
            width: 54px;
            height: 54px;
            margin: -27px 0 0 -27px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(250, 246, 240, 0.92);
            color: var(--ac);
            transition: opacity .3s ease, transform .3s ease;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-gl-play svg {
            width: 22px;
            height: 22px;
            margin-left: 3px;
        }

        #{{ $uid }} .rj-lb-gl-flag {
            position: absolute;
            z-index: 3;
            width: var(--fs);
            aspect-ratio: 1 / 1;
            pointer-events: none;
            transition: transform 0.5s cubic-bezier(.2, .7, .2, 1);
        }

        #{{ $uid }} .rj-lb-gl-flag img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            transform: rotate(var(--rot));
            transition: none;
        }

        #{{ $uid }}[data-pos="tl"] .rj-lb-gl-flag { top: 0; left: 0; transform-origin: 0 0; }
        #{{ $uid }}[data-pos="tr"] .rj-lb-gl-flag { top: 0; right: 0; transform-origin: 100% 0; }
        #{{ $uid }}[data-pos="bl"] .rj-lb-gl-flag { bottom: 0; left: 0; transform-origin: 0 100%; }
        #{{ $uid }}[data-pos="br"] .rj-lb-gl-flag { bottom: 0; right: 0; transform-origin: 100% 100%; }

        #{{ $uid }} .rj-lb-gl-emoji {
            position: absolute;
            z-index: 3;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 4px 10px rgba(45, 36, 24, 0.18);
            pointer-events: none;
        }

        #{{ $uid }}[data-pos="tl"] .rj-lb-gl-emoji { top: 10px; left: 10px; }
        #{{ $uid }}[data-pos="tr"] .rj-lb-gl-emoji { top: 10px; right: 10px; }
        #{{ $uid }}[data-pos="bl"] .rj-lb-gl-emoji { bottom: 10px; left: 10px; }
        #{{ $uid }}[data-pos="br"] .rj-lb-gl-emoji { bottom: 10px; right: 10px; }

        #{{ $uid }} .rj-lb-gl-overlay {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 2;
            padding: 72px 16px 16px;
            color: #fff;
            background: linear-gradient(to top, var(--ov), transparent);
            background: linear-gradient(to top, var(--ov) 0%, color-mix(in srgb, var(--ov) 80%, transparent) 55%, transparent 100%);
            opacity: 0;
            transform: translateY(14px);
            transition: opacity 0.35s ease, transform 0.4s cubic-bezier(.2, .7, .2, 1);
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-gl-ovc {
            display: block;
            margin-bottom: 6px;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            opacity: 0.85;
        }

        #{{ $uid }} .rj-lb-gl-quote {
            margin: 0 0 6px;
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-style: italic;
            font-size: 14.5px;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-gl-meta {
            margin: 0;
            font-size: 12px;
            opacity: 0.85;
        }

        #{{ $uid }} .rj-lb-gl-info {
            padding: 14px 16px 18px;
        }

        #{{ $uid }} .rj-lb-gl-name {
            margin: 0 0 4px;
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: 17px;
            font-weight: 700;
            line-height: 1.3;
            color: var(--tx);
        }

        #{{ $uid }} .rj-lb-gl-name span {
            background-image: linear-gradient(var(--ac), var(--ac));
            background-repeat: no-repeat;
            background-position: 0 100%;
            background-size: 0 2px;
            padding-bottom: 2px;
            transition: background-size 0.4s ease;
        }

        #{{ $uid }} .rj-lb-gl-role {
            margin: 0;
            font-size: 12.5px;
            opacity: 0.65;
        }

        #{{ $uid }}.is-poster .rj-lb-gl-media {
            aspect-ratio: 4 / 5;
        }

        #{{ $uid }}.is-poster .rj-lb-gl-info {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 4;
            padding: 56px 16px 16px;
            color: #fff;
            background: linear-gradient(to top, var(--ac), transparent);
            background: linear-gradient(to top, color-mix(in srgb, var(--ac) 92%, transparent), transparent);
            pointer-events: none;
        }

        #{{ $uid }}.is-poster .rj-lb-gl-name { color: #fff; }

        #{{ $uid }}.is-poster .rj-lb-gl-name span {
            background-image: linear-gradient(#fff, #fff);
        }

        #{{ $uid }}.is-poster .rj-lb-gl-overlay {
            top: 0;
            padding: 24px 20px 96px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: var(--ov);
            background: color-mix(in srgb, var(--ov) 88%, transparent);
        }

        #{{ $uid }}.is-poster .rj-lb-gl-quote { -webkit-line-clamp: 5; }

        #{{ $uid }} .rj-lb-gl-card:focus-visible .rj-lb-gl-overlay {
            opacity: 1;
            transform: none;
        }

        @media (hover: hover) {
            #{{ $uid }} .rj-lb-gl-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 16px 34px rgba(45, 36, 24, 0.18);
            }

            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-overlay {
                opacity: 1;
                transform: none;
            }

            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-media img,
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-media video {
                transform: scale(1.06);
            }

            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-flag {
                transform: scale(1.1);
            }

            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-play {
                opacity: 0;
                transform: scale(.7);
            }

            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-name span {
                background-size: 100% 2px;
            }
        }

        #{{ $uid }}.anim .rj-lb-gl-rv {
            opacity: 0;
            transform: translateY(16px) scale(.98);
        }

        #{{ $uid }}.anim .rj-lb-gl-rv.is-in {
            opacity: 1;
            transform: none;
            transition: opacity .5s ease var(--d, 0ms), transform .55s cubic-bezier(.2, .7, .2, 1) var(--d, 0ms);
        }

        #{{ $uid }}-modal.rj-lb-gl-modal {
            position: fixed;
            inset: 0;
            z-index: 99990;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            box-sizing: border-box;
            background: rgba(45, 36, 24, 0.78);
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
            width: 100%;
            max-width: 880px;
            max-height: 92vh;
            max-height: 92dvh;
            overflow-y: auto;
            overscroll-behavior: contain;
            background: var(--cb);
            color: var(--tx);
            border-radius: 18px;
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
            border: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(250, 246, 240, 0.94);
            color: var(--tx);
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        #{{ $uid }}-modal .rj-lb-gl-mclose:hover {
            background: #fff;
            transform: rotate(90deg);
        }

        #{{ $uid }}-modal .rj-lb-gl-mclose svg {
            width: 20px;
            height: 20px;
        }

        #{{ $uid }}-modal .rj-lb-gl-mhead {
            position: relative;
            border-radius: 18px 18px 0 0;
            overflow: hidden;
        }

        #{{ $uid }}-modal .rj-lb-gl-mmedia {
            aspect-ratio: 16 / 9;
            background: #2d2418;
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
            color: #faf6f0;
            opacity: .5;
        }

        #{{ $uid }}-modal .rj-lb-gl-ph svg {
            width: 56px;
            height: 56px;
        }

        #{{ $uid }}-modal .rj-lb-gl-mflag {
            position: absolute;
            z-index: 3;
            height: calc(var(--fs) * .7);
            aspect-ratio: 1 / 1;
            pointer-events: none;
        }

        #{{ $uid }}-modal .rj-lb-gl-mflag img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            transform: rotate(var(--rot));
        }

        #{{ $uid }}-modal[data-pos="tl"] .rj-lb-gl-mflag { top: 0; left: 0; }
        #{{ $uid }}-modal[data-pos="tr"] .rj-lb-gl-mflag { top: 0; right: 0; }
        #{{ $uid }}-modal[data-pos="bl"] .rj-lb-gl-mflag { bottom: 0; left: 0; }
        #{{ $uid }}-modal[data-pos="br"] .rj-lb-gl-mflag { bottom: 0; right: 0; }

        #{{ $uid }}-modal .rj-lb-gl-mdetails {
            padding: 22px 30px 30px;
        }

        #{{ $uid }}-modal .rj-lb-gl-mcountry {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.14em;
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
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 700;
            line-height: 1.2;
            color: var(--tx);
        }

        #{{ $uid }}-modal .rj-lb-gl-mrole {
            margin: 0 0 16px;
            font-size: 14px;
            opacity: 0.65;
        }

        #{{ $uid }}-modal .rj-lb-gl-mquote {
            margin: 0 0 12px;
            padding-left: 14px;
            border-left: 3px solid var(--ac);
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-style: italic;
            font-size: 18px;
            line-height: 1.6;
        }

        #{{ $uid }}-modal .rj-lb-gl-mmeta {
            margin: 0;
            font-size: 14px;
            opacity: 0.7;
        }

        @media (max-width: 560px) {
            #{{ $uid }} .rj-lb-gl-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            #{{ $uid }} .rj-lb-gl-info { padding: 10px 12px 14px; }
            #{{ $uid }} .rj-lb-gl-name { font-size: 15px; }
            #{{ $uid }} .rj-lb-gl-role { font-size: 11.5px; }
            #{{ $uid }}.is-poster .rj-lb-gl-info { padding: 40px 12px 12px; }
            #{{ $uid }} .rj-lb-gl-play { width: 44px; height: 44px; margin: -22px 0 0 -22px; }
            #{{ $uid }}-modal { align-items: flex-end; padding: 0; }
            #{{ $uid }}-modal .rj-lb-gl-mbox { max-width: 100%; border-radius: 20px 20px 0 0; }
            #{{ $uid }}-modal .rj-lb-gl-mhead { border-radius: 20px 20px 0 0; }
            #{{ $uid }}-modal .rj-lb-gl-mdetails { padding: 18px 20px 26px; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-gl-card,
            #{{ $uid }} .rj-lb-gl-media img,
            #{{ $uid }} .rj-lb-gl-media video,
            #{{ $uid }} .rj-lb-gl-flag,
            #{{ $uid }} .rj-lb-gl-overlay,
            #{{ $uid }} .rj-lb-gl-name span,
            #{{ $uid }}-modal,
            #{{ $uid }}-modal .rj-lb-gl-mbox {
                transition: none !important;
            }

            #{{ $uid }}.anim .rj-lb-gl-rv {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</section>