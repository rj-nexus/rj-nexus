@php
    $uid = 'lbglist_' . substr(md5(uniqid('', true)), 0, 8);
    $bg = $settings['bg_color'] ?? '#faf6f0';
    $text = $settings['text_color'] ?? '#2d2418';
    $accent = $settings['accent_color'] ?? '#b05c3a';
    $cardBg = $settings['card_bg'] ?? '#ffffff';
@endphp

<section class="rj-lb-guests-list" id="{{ $uid }}" style="background-color: {{ $bg }}; color: {{ $text }};">

    <div class="rj-lb-guests-list-grid">
        @foreach($guests as $guest)
            @php
                $isVideo = $guest->photo && (str_ends_with($guest->photo, '.mp4') || str_contains($guest->photo, 'youtube') || str_contains($guest->photo, 'vimeo'));
                $mediaUrl = $guest->photo ? (str_starts_with($guest->photo, 'http') ? $guest->photo : asset($guest->photo)) : '';
                $countryFlag = $guest->country ? ($guest->country->flag ?: '🌍') : '🌍';
                $countryName = $guest->country ? $guest->country->name : '';
            @endphp

            <div class="rj-lb-guests-list-card"
                 data-name="{{ $guest->name() }}"
                 data-role="{{ $guest->role() }}"
                 data-quote="{{ $guest->quote() }}"
                 data-meta="{{ $guest->meta() }}"
                 data-media="{{ $mediaUrl }}"
                 data-is-video="{{ $isVideo ? '1' : '0' }}"
                 data-country-flag="{{ $countryFlag }}"
                 data-country-name="{{ $countryName }}">

                <div class="rj-lb-guests-list-media">
                    @if($isVideo && $mediaUrl)
                        @if(str_contains($mediaUrl, 'youtube'))
                            @php $ytId = preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_\-]{11})#', $mediaUrl, $m) ? $m[1] : ''; @endphp
                            @if($ytId)
                                <iframe src="https://www.youtube-nocookie.com/embed/{{ $ytId }}?autoplay=0&mute=1&loop=1&playlist={{ $ytId }}&controls=0&modestbranding=1&rel=0"
                                        frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                            @endif
                        @elseif(str_contains($mediaUrl, 'vimeo'))
                            @php $vimeoId = preg_match('#vimeo\.com/.*?(\d+)#', $mediaUrl, $m) ? $m[1] : ''; @endphp
                            @if($vimeoId)
                                <iframe src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&muted=1&loop=1&background=1&title=0&byline=0&portrait=0"
                                        frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
                            @endif
                        @else
                            <video src="{{ $mediaUrl }}" muted loop playsinline preload="metadata"></video>
                        @endif
                    @elseif($mediaUrl)
                        <img src="{{ $mediaUrl }}" alt="{{ $guest->name() }}" loading="lazy">
                    @else
                        <div class="rj-lb-guests-list-placeholder">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        </div>
                    @endif
                </div>

                <div class="rj-lb-guests-list-overlay">
                    @if($guest->quote())
                        <p class="rj-lb-guests-list-quote">"{{ $guest->quote() }}"</p>
                    @endif
                    @if($guest->meta())
                        <p class="rj-lb-guests-list-meta">{{ $guest->meta() }}</p>
                    @endif
                </div>

                <div class="rj-lb-guests-list-info">
                    <div class="rj-lb-guests-list-country">
                        <span class="rj-lb-guests-list-flag">{{ $countryFlag }}</span>
                        <span class="rj-lb-guests-list-country-name">{{ $countryName }}</span>
                    </div>
                    <h4 class="rj-lb-guests-list-name">{{ $guest->name() }}</h4>
                    @if($guest->role())
                        <p class="rj-lb-guests-list-role">{{ $guest->role() }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="rj-lb-guests-list-modal" id="{{ $uid }}-modal">
        <div class="rj-lb-guests-list-modal-content">
            <button class="rj-lb-guests-list-modal-close" aria-label="Close">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="rj-lb-guests-list-modal-media"></div>
            <div class="rj-lb-guests-list-modal-details">
                <div class="rj-lb-guests-list-modal-country">
                    <span class="rj-lb-guests-list-modal-flag"></span>
                    <span class="rj-lb-guests-list-modal-country-name"></span>
                </div>
                <h3 class="rj-lb-guests-list-modal-name"></h3>
                <p class="rj-lb-guests-list-modal-role"></p>
                <p class="rj-lb-guests-list-modal-quote"></p>
                <p class="rj-lb-guests-list-modal-meta"></p>
            </div>
        </div>
    </div>

    <script>
    (function () {
        const uid = @js($uid);
        const section = document.getElementById(uid);
        if (!section) return;

        const modal = document.getElementById(uid + '-modal');
        const modalMedia = modal.querySelector('.rj-lb-guests-list-modal-media');
        const modalDetails = modal.querySelector('.rj-lb-guests-list-modal-details');

        section.querySelectorAll('video').forEach(video => {
            video.addEventListener('mouseenter', () => { video.muted = false; });
            video.addEventListener('mouseleave', () => { video.muted = true; });
        });

        section.querySelectorAll('.rj-lb-guests-list-card').forEach(card => {
            card.addEventListener('click', () => {
                const name = card.dataset.name;
                const role = card.dataset.role;
                const quote = card.dataset.quote;
                const meta = card.dataset.meta;
                const media = card.dataset.media;
                const isVideo = card.dataset.isVideo === '1';
                const flag = card.dataset.countryFlag;
                const countryName = card.dataset.countryName;

                if (isVideo && media) {
                    if (media.includes('youtube')) {
                        const ytId = media.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_\-]{11})/)?.[1];
                        if (ytId) {
                            modalMedia.innerHTML = `<iframe src="https://www.youtube-nocookie.com/embed/${ytId}?autoplay=1&mute=0&loop=1&playlist=${ytId}&controls=1&modestbranding=1&rel=0" frameborder="0" allow="autoplay; encrypted-media; fullscreen" allowfullscreen></iframe>`;
                        }
                    } else if (media.includes('vimeo')) {
                        const vimeoId = media.match(/vimeo\.com\/.*?(\d+)/)?.[1];
                        if (vimeoId) {
                            modalMedia.innerHTML = `<iframe src="https://player.vimeo.com/video/${vimeoId}?autoplay=1&muted=0&loop=1&title=1&byline=1&portrait=1" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>`;
                        }
                    } else {
                        modalMedia.innerHTML = `<video src="${media}" autoplay controls loop></video>`;
                    }
                } else if (media) {
                    modalMedia.innerHTML = `<img src="${media}" alt="${name}">`;
                } else {
                    modalMedia.innerHTML = '<div class="rj-lb-guests-list-placeholder"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg></div>';
                }

                modalDetails.querySelector('.rj-lb-guests-list-modal-flag').textContent = flag;
                modalDetails.querySelector('.rj-lb-guests-list-modal-country-name').textContent = countryName;
                modalDetails.querySelector('.rj-lb-guests-list-modal-name').textContent = name;
                modalDetails.querySelector('.rj-lb-guests-list-modal-role').textContent = role;
                modalDetails.querySelector('.rj-lb-guests-list-modal-quote').textContent = quote ? `"${quote}"` : '';
                modalDetails.querySelector('.rj-lb-guests-list-modal-meta').textContent = meta || '';

                modal.classList.add('rj-lb-guests-list-modal-active');
                document.body.style.overflow = 'hidden';
            });
        });

        modal.querySelector('.rj-lb-guests-list-modal-close').addEventListener('click', () => {
            modal.classList.remove('rj-lb-guests-list-modal-active');
            modalMedia.innerHTML = '';
            document.body.style.overflow = '';
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('rj-lb-guests-list-modal-active');
                modalMedia.innerHTML = '';
                document.body.style.overflow = '';
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('rj-lb-guests-list-modal-active')) {
                modal.classList.remove('rj-lb-guests-list-modal-active');
                modalMedia.innerHTML = '';
                document.body.style.overflow = '';
            }
        });
    })();
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@400;500;600&display=swap');

        #{{ $uid }}.rj-lb-guests-list {
            width: 100%;
            padding: clamp(40px, 6vw, 80px) clamp(16px, 4vw, 48px);
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        #{{ $uid }} .rj-lb-guests-list-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: clamp(16px, 2vw, 24px);
            max-width: 1400px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-guests-list-card {
            position: relative;
            background: {{ $cardBg }};
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        #{{ $uid }} .rj-lb-guests-list-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
        }

        #{{ $uid }} .rj-lb-guests-list-media {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            background: #f3f4f6;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-guests-list-media img,
        #{{ $uid }} .rj-lb-guests-list-media video,
        #{{ $uid }} .rj-lb-guests-list-media iframe {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        #{{ $uid }} .rj-lb-guests-list-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
        }

        #{{ $uid }} .rj-lb-guests-list-placeholder svg {
            width: 48px;
            height: 48px;
        }

        #{{ $uid }} .rj-lb-guests-list-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.6) 60%, transparent 100%);
            padding: 60px 16px 16px;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.3s ease, transform 0.3s ease;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-guests-list-card:hover .rj-lb-guests-list-overlay {
            opacity: 1;
            transform: translateY(0);
        }

        #{{ $uid }} .rj-lb-guests-list-quote {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 14px;
            line-height: 1.5;
            color: #fff;
            margin: 0 0 8px;
        }

        #{{ $uid }} .rj-lb-guests-list-meta {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            margin: 0;
        }

        #{{ $uid }} .rj-lb-guests-list-info {
            padding: 12px 16px 16px;
        }

        #{{ $uid }} .rj-lb-guests-list-country {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
        }

        #{{ $uid }} .rj-lb-guests-list-flag {
            font-size: 16px;
        }

        #{{ $uid }} .rj-lb-guests-list-country-name {
            font-size: 11px;
            color: #6b7280;
            font-weight: 500;
        }

        #{{ $uid }} .rj-lb-guests-list-name {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 700;
            color: {{ $text }};
            margin: 0 0 4px;
        }

        #{{ $uid }} .rj-lb-guests-list-role {
            font-size: 12px;
            color: #6b7280;
            margin: 0;
        }

        #{{ $uid }}-modal.rj-lb-guests-list-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.9);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        #{{ $uid }}-modal.rj-lb-guests-list-modal-active {
            opacity: 1;
            visibility: visible;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-content {
            background: #fff;
            border-radius: 16px;
            max-width: 900px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }

        #{{ $uid }}-modal.rj-lb-guests-list-modal-active .rj-lb-guests-list-modal-content {
            transform: scale(1);
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 36px;
            height: 36px;
            border: none;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            transition: background 0.2s ease;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-close:hover {
            background: rgba(0, 0, 0, 0.9);
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-close svg {
            width: 20px;
            height: 20px;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-media {
            width: 100%;
            aspect-ratio: 16 / 9;
            background: #000;
            border-radius: 16px 16px 0 0;
            overflow: hidden;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-media img,
        #{{ $uid }}-modal .rj-lb-guests-list-modal-media video,
        #{{ $uid }}-modal .rj-lb-guests-list-modal-media iframe {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-details {
            padding: 24px 32px 32px;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-country {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-flag {
            font-size: 24px;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-country-name {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-name {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 8px;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-role {
            font-size: 14px;
            color: #6b7280;
            margin: 0 0 16px;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-quote {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 18px;
            line-height: 1.6;
            color: #374151;
            margin: 0 0 12px;
        }

        #{{ $uid }}-modal .rj-lb-guests-list-modal-meta {
            font-size: 14px;
            color: #6b7280;
            margin: 0;
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-guests-list-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            }
            #{{ $uid }}-modal .rj-lb-guests-list-modal-content {
                max-height: 95vh;
            }
            #{{ $uid }}-modal .rj-lb-guests-list-modal-details {
                padding: 20px 24px 24px;
            }
            #{{ $uid }}-modal .rj-lb-guests-list-modal-name {
                font-size: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-guests-list-card,
            #{{ $uid }} .rj-lb-guests-list-overlay,
            #{{ $uid }}-modal .rj-lb-guests-list-modal-content {
                transition: none !important;
            }
        }
    </style>
</section>