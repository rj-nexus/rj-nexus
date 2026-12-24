@php
    $uid = 'lbcat_' . substr(md5(uniqid('', true)), 0, 8);

    $resolveMedia = function ($media) {
        if (empty($media)) return '';
        if (str_starts_with($media, 'http://') || str_starts_with($media, 'https://')) return $media;
        return asset(ltrim($media, '/'));
    };

    $hexToRgba = function (string $hex, float $alpha = 1.0): string {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (strlen($hex) !== 6) {
            return "rgba(45, 36, 24, {$alpha})";
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        return "rgba({$r}, {$g}, {$b}, {$alpha})";
    };

    $sectionTitle = trim((string) ($settings['section_title'] ?? ''));
    $introText    = trim((string) ($settings['intro_text'] ?? ''));
    $wineNote     = trim((string) ($settings['wine_note'] ?? ''));
    $bgColor      = $settings['bg_color'] ?? '#f5efe3';
    $textColor    = $settings['text_color'] ?? '#1a1a1a';
    $overlayColor = $settings['overlay_color'] ?? '#2d2418';

    $fallbacks = [
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1798092345/services2.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1798092345/services3.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1798092345/services1.webp',
    ];

    $cards = [];
    for ($i = 1; $i <= 3; $i++) {
        $title = trim((string) ($settings["card{$i}_title"] ?? ''));
        $desc  = trim((string) ($settings["card{$i}_desc"] ?? ''));
        $img   = $resolveMedia($settings["card{$i}_image"] ?? '') ?: $fallbacks[$i - 1];
        if ($title !== '' || $desc !== '') {
            $cards[] = ['title' => $title, 'desc' => $desc, 'image' => $img];
        }
    }

    $overlaySolid = $hexToRgba($overlayColor, 0.92);
    $overlayFade  = $hexToRgba($overlayColor, 0.0);
@endphp

<section class="rj-lb-cat" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --ov-solid: {{ $overlaySolid }}; --ov-fade: {{ $overlayFade }};">
    <div class="rj-lb-cat-container">
        <div class="rj-lb-cat-head">
            @if($sectionTitle !== '')
                <h2 class="rj-lb-cat-header">{{ $sectionTitle }}</h2>
            @endif
            @if($introText !== '')
                <p class="rj-lb-cat-intro">{{ $introText }}</p>
            @endif
            @if($wineNote !== '')
                <p class="rj-lb-cat-note">{{ $wineNote }}</p>
            @endif
        </div>

        @if(!empty($cards))
            <div class="rj-lb-cat-grid">
                @foreach($cards as $card)
                    <article class="rj-lb-cat-card" tabindex="0" role="button" aria-expanded="false">
                        <div class="rj-lb-cat-media">
                            <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}" loading="lazy" decoding="async">
                        </div>
                        <div class="rj-lb-cat-overlay">
                            <div class="rj-lb-cat-overlay-inner">
                                @if($card['desc'] !== '')
                                    <p class="rj-lb-cat-desc">{{ $card['desc'] }}</p>
                                @endif
                                @if($card['title'] !== '')
                                    <h3 class="rj-lb-cat-title">{{ $card['title'] }}</h3>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-cat {
            position: relative;
            width: 100%;
            box-sizing: border-box;
            padding: clamp(48px, 7vw, 110px) clamp(20px, 5vw, 64px);
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-cat-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-cat-head {
            max-width: 860px;
            margin-bottom: clamp(32px, 4vw, 56px);
        }

        #{{ $uid }} .rj-lb-cat-header {
            margin: 0 0 clamp(16px, 2vw, 24px);
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            font-size: clamp(28px, 3.4vw, 48px);
            line-height: 1.15;
            letter-spacing: -0.01em;
        }

        #{{ $uid }} .rj-lb-cat-intro {
            margin: 0 0 16px;
            font-size: clamp(15px, 1.15vw, 17px);
            line-height: 1.68;
            opacity: 0.88;
            max-width: 760px;
        }

        #{{ $uid }} .rj-lb-cat-note {
            margin: 0;
            font-size: clamp(13px, 1vw, 15px);
            font-style: italic;
            font-weight: 600;
            line-height: 1.5;
            color: {{ $overlayColor }};
            opacity: 0.85;
        }

        #{{ $uid }} .rj-lb-cat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.1);
        }

        #{{ $uid }} .rj-lb-cat-card {
            position: relative;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            cursor: pointer;
            outline: none;
            background: #d9cbb5;
        }

        #{{ $uid }} .rj-lb-cat-media {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-cat-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.8s cubic-bezier(.2,.7,.2,1);
        }

        #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-media img,
        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-media img,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-media img {
            transform: scale(1.05);
        }

        #{{ $uid }} .rj-lb-cat-overlay {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 104px;
            z-index: 1;
            overflow: hidden;
            background: linear-gradient(to top, var(--ov-solid) 0%, var(--ov-solid) 68%, var(--ov-fade) 100%);
            color: #f7f3eb;
            padding: 0 clamp(18px, 2vw, 28px) clamp(18px, 2vw, 26px);
            transition: height 0.55s cubic-bezier(.2,.7,.2,1);
        }

        #{{ $uid }} .rj-lb-cat-overlay-inner {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            height: 100%;
            min-height: 100%;
            gap: 10px;
        }

        #{{ $uid }} .rj-lb-cat-title {
            margin: 0;
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 700;
            font-size: clamp(16px, 1.5vw, 21px);
            line-height: 1.25;
            color: #fff;
        }

        #{{ $uid }} .rj-lb-cat-desc {
            margin: 0;
            font-size: clamp(13px, 1vw, 14.5px);
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.9);
            opacity: 0;
            transform: translateY(8px);
            transition: opacity 0.35s ease 0.15s, transform 0.35s ease 0.15s;
        }

        #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-overlay,
        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-overlay,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-overlay {
            height: 100%;
        }

        #{{ $uid }} .rj-lb-cat-card:hover .rj-lb-cat-desc,
        #{{ $uid }} .rj-lb-cat-card.is-open .rj-lb-cat-desc,
        #{{ $uid }} .rj-lb-cat-card:focus-visible .rj-lb-cat-desc {
            opacity: 1;
            transform: none;
        }

        @media (max-width: 860px) {
            #{{ $uid }} .rj-lb-cat-grid {
                grid-template-columns: 1fr;
                border-radius: 16px;
            }

            #{{ $uid }} .rj-lb-cat-overlay {
                height: 96px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-cat-media img,
            #{{ $uid }} .rj-lb-cat-overlay,
            #{{ $uid }} .rj-lb-cat-desc {
                transition: none !important;
            }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var cards = root.querySelectorAll('.rj-lb-cat-card');

        cards.forEach(function (card) {
            card.addEventListener('click', function (e) {
                var isOpen = card.classList.toggle('is-open');
                card.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

                cards.forEach(function (other) {
                    if (other !== card) {
                        other.classList.remove('is-open');
                        other.setAttribute('aria-expanded', 'false');
                    }
                });
            });

            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    card.click();
                }
            });
        });
    })();
    </script>
</section>