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

    // Turns a raw path / URL into a story item: k = image|video|embed, u = url, e = embed url, t = thumbnail.
    $classify = function ($raw) use ($unsafe) {
        $raw = trim((string) $raw);

        if ($raw === '' || $unsafe($raw)) {
            return null;
        }

        $url = preg_match('#^(https?:)?//#i', $raw) ? $raw : asset(ltrim($raw, '/'));
        $it = ['k' => 'image', 'u' => $url, 'e' => '', 't' => ''];

        if (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_\-]{11})#i', $raw, $m)) {
            $it['k'] = 'embed';
            $it['e'] = 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
            $it['t'] = 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg';
        } elseif (preg_match('#vimeo\.com/(?:.*?/)?(\d+)#i', $raw, $m)) {
            $it['k'] = 'embed';
            $it['e'] = 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1&title=0&byline=0&portrait=0';
        } elseif (preg_match('#\.(mp4|webm|ogg|mov)(\?|$)#i', $raw)) {
            $it['k'] = 'video';
        }

        return $it;
    };

    // Reads the file path from a media record (model, array or plain string).
    $pickSrc = function ($m) {
        if (is_string($m)) {
            return $m;
        }

        if (is_array($m)) {
            $m = (object) $m;
        }

        foreach (['url', 'path', 'file_path', 'file', 'src', 'media', 'image', 'photo'] as $f) {
            $v = $m->{$f} ?? null;

            if (is_string($v) && trim($v) !== '') {
                return $v;
            }
        }

        return '';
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

                    // Story items = cover photo first, then every media record of the guest (real count, no fake bars).
                    $rawMedia = $guest->relationLoaded('media') ? collect($guest->media) : collect();
                    $rawMedia = $rawMedia
                        ->sortBy(fn ($m) => (int) (is_object($m) ? ($m->sort_order ?? $m->position ?? $m->order ?? 0) : 0))
                        ->values();

                    $items = [];
                    $seen = [];
                    $push = function ($src) use (&$items, &$seen, $classify) {
                        $it = $classify($src);

                        if ($it && !isset($seen[$it['u']])) {
                            $seen[$it['u']] = true;
                            $items[] = $it;
                        }
                    };

                    $push($guest->photo);

                    foreach ($rawMedia as $m) {
                        if (is_object($m) && isset($m->is_active) && !$m->is_active) {
                            continue;
                        }

                        $push($pickSrc($m));
                    }

                    $items = array_slice($items, 0, 12);
                    $total = count($items);
                    $firstKind = $total ? $items[0]['k'] : 'none';
                    $itemsJson = json_encode($items, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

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
                         data-items="{{ $itemsJson }}"
                         data-flag="{{ $flagImg }}"
                         data-emoji="{{ $flagEmoji }}"
                         data-country="{{ $countryName }}">

                    <div class="rj-lb-gl-media">
                        @forelse($items as $i => $it)
                            <div class="rj-lb-gl-slide {{ $i === 0 ? 'is-on' : '' }}">
                                @if($it['k'] === 'image')
                                    @if($i === 0)
                                        <img src="{{ $it['u'] }}" alt="" loading="lazy" decoding="async">
                                    @else
                                        <img data-src="{{ $it['u'] }}" alt="" decoding="async">
                                    @endif
                                @elseif($it['k'] === 'video')
                                    @if($i === 0)
                                        <video src="{{ $it['u'] }}#t=0.1" muted loop playsinline preload="metadata"></video>
                                    @else
                                        <video data-src="{{ $it['u'] }}#t=0.1" muted loop playsinline preload="metadata"></video>
                                    @endif
                                @elseif($it['t'] !== '')
                                    @if($i === 0)
                                        <img src="{{ $it['t'] }}" alt="" loading="lazy" decoding="async">
                                    @else
                                        <img data-src="{{ $it['t'] }}" alt="" decoding="async">
                                    @endif
                                @else
                                    <div class="rj-lb-gl-ph">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="rj-lb-gl-slide is-on">
                                <div class="rj-lb-gl-ph">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <span class="rj-lb-gl-scrim" aria-hidden="true"></span>
                    <span class="rj-lb-gl-tint" aria-hidden="true"></span>

                    {{-- Real story bars: exactly one segment per photo / video of this guest --}}
                    @if($total > 0)
                        <span class="rj-lb-gl-bars" aria-hidden="true">
                            @for($b = 0; $b < $total; $b++)<i></i>@endfor
                        </span>
                    @endif

                    @if($firstKind === 'video' || $firstKind === 'embed')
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
                <div class="rj-lb-gl-mshade"></div>
                <div class="rj-lb-gl-mbars"></div>

                <button type="button" class="rj-lb-gl-mnav is-prev" aria-label="{{ __('Previous') }}" hidden>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" class="rj-lb-gl-mnav is-next" aria-label="{{ __('Next') }}" hidden>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button" class="rj-lb-gl-mmute" aria-label="{{ __('Sound') }}" hidden>
                    <svg class="on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zM15.54 8.46a5 5 0 010 7.07M19.07 4.93a10 10 0 010 14.14"/></svg>
                    <svg class="off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zM23 9l-6 6M17 9l6 6"/></svg>
                </button>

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

        var IMG_MS = 5000;      // how long a photo stays in the story viewer
        var PREVIEW_MS = 2400;  // how long each item shows while hovering a card

        var mHead = modal.querySelector('.rj-lb-gl-mhead');
        var mMedia = modal.querySelector('.rj-lb-gl-mmedia');
        var mBars = modal.querySelector('.rj-lb-gl-mbars');
        var mFlag = modal.querySelector('.rj-lb-gl-mflag');
        var btnPrev = modal.querySelector('.rj-lb-gl-mnav.is-prev');
        var btnNext = modal.querySelector('.rj-lb-gl-mnav.is-next');
        var btnMute = modal.querySelector('.rj-lb-gl-mmute');
        var closeBtn = modal.querySelector('.rj-lb-gl-mclose');
        var cards = [].slice.call(root.querySelectorAll('.rj-lb-gl-card'));
        var hoverOK = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var lastFocus = null, prevOverflow = '';

        function node(tag) { return document.createElement(tag); }

        function setText(sel, v) {
            var n = modal.querySelector(sel);
            n.textContent = v || '';
            n.style.display = v ? '' : 'none';
        }

        function parseItems(card) {
            try {
                var a = JSON.parse(card.dataset.items || '[]');
                return Array.isArray(a) ? a : [];
            } catch (e) {
                return [];
            }
        }

        /* ================= Story viewer (modal) ================= */
        var items = [], idx = 0, raf = 0, startTs = 0, elapsed = 0, curDur = IMG_MS;
        var paused = false, vEl = null, muted = false, timed = false;
        var holdTimer = 0, holdOn = false, suppressClick = false;
        var barEls = [];

        function buildBars() {
            mBars.textContent = '';
            barEls = [];
            items.forEach(function () {
                var i = node('i'), b = node('b');
                i.appendChild(b);
                mBars.appendChild(i);
                barEls.push(b);
            });
        }

        function paintBars(cur) {
            barEls.forEach(function (b, k) {
                b.style.transform = 'scaleX(' + (k < idx ? 1 : (k === idx ? cur : 0)) + ')';
            });
        }

        function stopTimer() {
            if (raf) cancelAnimationFrame(raf);
            raf = 0;
            timed = false;
        }

        function tick(ts) {
            raf = requestAnimationFrame(tick);

            if (paused) {
                startTs = ts - elapsed;
                return;
            }

            var p;
            var it = items[idx];

            if (it && it.k === 'video' && vEl) {
                p = (isFinite(vEl.duration) && vEl.duration > 0) ? vEl.currentTime / vEl.duration : 0;
            } else {
                elapsed = ts - startTs;
                p = elapsed / curDur;
            }

            p = Math.max(0, Math.min(1, p));
            paintBars(p);

            if (p >= 1) {
                stopTimer();
                if (idx < items.length - 1) show(idx + 1);
            }
        }

        function startTimer() {
            stopTimer();
            if (reduceMotion) { paintBars(1); return; }
            elapsed = 0;
            startTs = performance.now();
            timed = true;
            raf = requestAnimationFrame(tick);
        }

        function syncNav() {
            var many = items.length > 1;
            btnPrev.hidden = !many || idx === 0;
            btnNext.hidden = !many || idx === items.length - 1;
            mHead.classList.toggle('is-single', !many);
            mBars.style.display = items.length ? '' : 'none';
        }

        function setMuteIcon() {
            btnMute.classList.toggle('is-muted', muted);
        }

        function show(i) {
            stopTimer();
            idx = Math.max(0, Math.min(items.length - 1, i));
            paused = false;
            vEl = null;
            mMedia.textContent = '';

            var it = items[idx];

            if (!it) {
                mMedia.innerHTML = PH;
                mHead.classList.remove('is-embed');
                btnMute.hidden = true;
                syncNav();
                return;
            }

            mHead.classList.toggle('is-embed', it.k === 'embed');
            btnMute.hidden = it.k !== 'video';
            paintBars(0);
            syncNav();

            var single = items.length === 1;

            if (it.k === 'image') {
                var im = node('img');
                im.alt = '';
                im.decoding = 'async';
                var go = function () {
                    if (single) paintBars(1); else { curDur = IMG_MS; startTimer(); }
                };
                im.onload = go;
                im.onerror = go;
                im.src = it.u;
                mMedia.appendChild(im);
            } else if (it.k === 'video') {
                var vd = node('video');
                vd.src = it.u;
                vd.playsInline = true;
                vd.loop = single;
                vd.muted = muted;
                vd.setAttribute('playsinline', '');
                mMedia.appendChild(vd);
                vEl = vd;
                setMuteIcon();

                var pr = vd.play();
                if (pr && pr.catch) {
                    pr.catch(function () {
                        vd.muted = true;
                        muted = true;
                        setMuteIcon();
                        vd.play().catch(function () {});
                    });
                }

                if (single) paintBars(1); else startTimer();
            } else if (it.k === 'embed' && it.e) {
                var fr = node('iframe');
                fr.src = it.e;
                fr.allow = 'autoplay; encrypted-media; fullscreen; picture-in-picture';
                fr.allowFullscreen = true;
                fr.setAttribute('title', (items.length ? (modal.getAttribute('aria-label') || '') : ''));
                mMedia.appendChild(fr);
                // Embedded players can't report progress, so the bar stays full and the viewer taps to continue.
                paintBars(1);
            } else {
                mMedia.innerHTML = PH;
                paintBars(1);
            }

            // Warm up the next photo so the story advances without a blank frame.
            var nx = items[idx + 1];
            if (nx && (nx.k === 'image' || nx.t)) {
                var pre = new Image();
                pre.src = nx.k === 'image' ? nx.u : nx.t;
            }
        }

        function next() { if (idx < items.length - 1) show(idx + 1); }
        function prev() { if (idx > 0) show(idx - 1); }

        function hold(on) {
            paused = on;
            if (vEl) {
                if (on) vEl.pause(); else vEl.play().catch(function () {});
            }
        }

        function bindZone(btn, action) {
            btn.addEventListener('pointerdown', function () {
                suppressClick = false;
                clearTimeout(holdTimer);
                holdTimer = setTimeout(function () {
                    holdOn = true;
                    suppressClick = true;
                    hold(true);
                }, 220);
            });

            var release = function () {
                clearTimeout(holdTimer);
                if (holdOn) {
                    holdOn = false;
                    hold(false);
                }
            };

            btn.addEventListener('pointerup', release);
            btn.addEventListener('pointerleave', release);
            btn.addEventListener('pointercancel', release);

            btn.addEventListener('click', function () {
                if (suppressClick) { suppressClick = false; return; }
                action();
            });
        }

        bindZone(btnPrev, prev);
        bindZone(btnNext, next);

        btnMute.addEventListener('click', function (e) {
            e.stopPropagation();
            muted = !muted;
            if (vEl) vEl.muted = muted;
            setMuteIcon();
        });

        var touchX = null;
        mHead.addEventListener('touchstart', function (e) {
            touchX = e.touches.length === 1 ? e.touches[0].clientX : null;
        }, { passive: true });
        mHead.addEventListener('touchend', function (e) {
            if (touchX === null) return;
            var dx = e.changedTouches[0].clientX - touchX;
            touchX = null;
            if (Math.abs(dx) < 50) return;
            if (dx < 0) next(); else prev();
        }, { passive: true });

        function openModal(card) {
            var d = card.dataset;

            items = parseItems(card);
            idx = 0;
            mFlag.textContent = '';
            mFlag.classList.remove('is-emoji');

            buildBars();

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

            show(0);
            closeBtn.focus({ preventScroll: true });
        }

        function closeModal() {
            if (!modal.classList.contains('is-open')) return;
            stopTimer();
            clearTimeout(holdTimer);
            holdOn = false;
            if (vEl) vEl.pause();
            vEl = null;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            mMedia.textContent = '';
            document.documentElement.style.overflow = prevOverflow;
            if (lastFocus) lastFocus.focus({ preventScroll: true });
        }

        /* ================= Card hover preview (real items) ================= */
        function loadLazy(slide) {
            var m = slide.querySelector('[data-src]');
            if (m) {
                m.src = m.getAttribute('data-src');
                m.removeAttribute('data-src');
            }
        }

        cards.forEach(function (card) {
            var slides = [].slice.call(card.querySelectorAll('.rj-lb-gl-slide'));
            var bars = [].slice.call(card.querySelectorAll('.rj-lb-gl-bars i'));
            var n = slides.length;
            var cur = 0, timer = 0, loaded = false;

            card.style.setProperty('--dur', PREVIEW_MS + 'ms');

            function setSlide(i, animate) {
                cur = i;

                slides.forEach(function (sl, k) {
                    var on = k === i;
                    sl.classList.toggle('is-on', on);

                    var v = sl.querySelector('video');
                    if (v) {
                        if (on) { v.play().catch(function () {}); }
                        else { v.pause(); }
                    }
                });

                bars.forEach(function (b, k) {
                    b.classList.toggle('is-done', animate && k < i);
                    b.classList.toggle('is-cur', animate && k === i);
                });
            }

            function advance() {
                setSlide((cur + 1) % n, true);
                timer = setTimeout(advance, PREVIEW_MS);
            }

            function startHover() {
                if (!hoverOK) return;

                if (n > 1 && !reduceMotion) {
                    if (!loaded) {
                        loaded = true;
                        slides.forEach(loadLazy);
                    }
                    clearTimeout(timer);
                    setSlide(0, true);
                    timer = setTimeout(advance, PREVIEW_MS);
                } else {
                    var v = card.querySelector('.rj-lb-gl-slide.is-on video');
                    if (v) v.play().catch(function () {});
                }
            }

            function endHover() {
                clearTimeout(timer);

                if (n > 1) {
                    setSlide(0, false);
                    slides.forEach(function (sl) {
                        var v = sl.querySelector('video');
                        if (v) {
                            v.pause();
                            try { v.currentTime = 0.1; } catch (e) {}
                        }
                    });
                } else {
                    var v = card.querySelector('video');
                    if (v) {
                        v.pause();
                        try { v.currentTime = 0.1; } catch (e) {}
                    }
                }
            }

            card.addEventListener('mouseenter', startHover);
            card.addEventListener('mouseleave', endHover);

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
            if (!modal.classList.contains('is-open')) return;

            if (e.key === 'Escape') closeModal();
            else if (e.key === 'ArrowRight') next();
            else if (e.key === 'ArrowLeft') prev();
        });

        var revealEls = [].slice.call(root.querySelectorAll('.rj-lb-gl-rv'));

        function finish(el) {
            el.classList.remove('rj-lb-gl-rv', 'is-in');
            el.style.removeProperty('--d');
        }

        function showEl(el, delay) {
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
                    showEl(en.target, Math.min(n, 6) * 70);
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

        #{{ $uid }} .rj-lb-gl-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        #{{ $uid }} .rj-lb-gl-slide.is-on {
            opacity: 1;
        }

        #{{ $uid }} .rj-lb-gl-slide img,
        #{{ $uid }} .rj-lb-gl-slide video {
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

        /* Story progress bars: one segment per real item */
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

        #{{ $uid }} .rj-lb-gl-bars i.is-done::after {
            transform: scaleX(1);
        }

        #{{ $uid }} .rj-lb-gl-bars i.is-cur::after {
            transform: scaleX(0);
            animation: {{ $uid }}-fill var(--dur, 2.4s) linear forwards;
        }

        @keyframes {{ $uid }}-fill { from { transform: scaleX(0); } to { transform: scaleX(1); } }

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
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-slide.is-on img,
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-slide.is-on video { transform: scale(1.06); }
            #{{ $uid }} .rj-lb-gl-card:hover .rj-lb-gl-play { opacity: 0; transform: scale(.7); }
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

        /* ===== Modal (story viewer) ===== */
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
            z-index: 8;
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
            user-select: none;
            -webkit-user-select: none;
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

        #{{ $uid }}-modal .rj-lb-gl-mshade {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 92px;
            z-index: 4;
            background: linear-gradient(to bottom, rgba(10, 8, 5, 0.6), rgba(10, 8, 5, 0));
            pointer-events: none;
        }

        /* Real progress bars (one per item) */
        #{{ $uid }}-modal .rj-lb-gl-mbars {
            position: absolute;
            top: 12px;
            left: 12px;
            right: 12px;
            z-index: 5;
            display: flex;
            gap: 4px;
            pointer-events: none;
        }

        #{{ $uid }}-modal .rj-lb-gl-mbars i {
            flex: 1;
            height: 3px;
            border-radius: 2px;
            background: rgba(255, 255, 255, 0.35);
            overflow: hidden;
        }

        #{{ $uid }}-modal .rj-lb-gl-mbars i b {
            display: block;
            width: 100%;
            height: 100%;
            background: var(--ac);
            transform: scaleX(0);
            transform-origin: 0 50%;
        }

        /* Tap zones: left = previous, right = next (also act as arrow buttons on desktop) */
        #{{ $uid }}-modal .rj-lb-gl-mnav {
            position: absolute;
            top: 30px;
            bottom: 0;
            z-index: 6;
            display: flex;
            align-items: center;
            margin: 0;
            padding: 0 12px;
            border: 0;
            background: transparent;
            color: #fff;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
        }

        #{{ $uid }}-modal .rj-lb-gl-mnav[hidden] { display: none; }

        #{{ $uid }}-modal .rj-lb-gl-mnav.is-prev { left: 0; width: 35%; justify-content: flex-start; }
        #{{ $uid }}-modal .rj-lb-gl-mnav.is-next { right: 0; width: 65%; justify-content: flex-end; }

        #{{ $uid }}-modal .rj-lb-gl-mhead.is-embed .rj-lb-gl-mnav { width: 18%; bottom: 76px; }

        #{{ $uid }}-modal .rj-lb-gl-mnav svg {
            width: 34px;
            height: 34px;
            padding: 7px;
            box-sizing: border-box;
            border-radius: 50%;
            background: rgba(10, 8, 5, 0.55);
            border: 1px solid color-mix(in srgb, var(--ac) 60%, transparent);
            opacity: 0;
            transition: opacity .2s ease;
        }

        @media (hover: hover) {
            #{{ $uid }}-modal .rj-lb-gl-mnav:hover svg { opacity: 1; }
        }

        #{{ $uid }}-modal .rj-lb-gl-mnav:focus-visible svg { opacity: 1; }

        #{{ $uid }}-modal .rj-lb-gl-mmute {
            position: absolute;
            left: 12px;
            bottom: 12px;
            z-index: 7;
            width: 38px;
            height: 38px;
            padding: 0;
            border: 1px solid color-mix(in srgb, var(--ac) 60%, transparent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(10, 8, 5, 0.6);
            color: #fff;
            cursor: pointer;
        }

        #{{ $uid }}-modal .rj-lb-gl-mmute[hidden] { display: none; }
        #{{ $uid }}-modal .rj-lb-gl-mmute svg { width: 18px; height: 18px; }
        #{{ $uid }}-modal .rj-lb-gl-mmute .off { display: none; }
        #{{ $uid }}-modal .rj-lb-gl-mmute.is-muted .on { display: none; }
        #{{ $uid }}-modal .rj-lb-gl-mmute.is-muted .off { display: block; }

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
            top: 28px;
            z-index: 5;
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

            /* keep the progress bars clear of the close button */
            #{{ $uid }}-modal .rj-lb-gl-mbars { right: 64px; }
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
            #{{ $uid }} .rj-lb-gl-slide,
            #{{ $uid }} .rj-lb-gl-slide img,
            #{{ $uid }} .rj-lb-gl-slide video,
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