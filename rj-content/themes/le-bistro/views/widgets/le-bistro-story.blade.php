@php
    $uid = 'lbstory_' . substr(md5(uniqid('', true)), 0, 8);

    $locationText = trim((string) ($settings['location_text'] ?? '[ 12 RUE DE LA GASTRONOMIE · PARIS ]'));
    $quoteOpen = $settings['quote_open'] ?? '"';
    $quoteClose = $settings['quote_close'] ?? '"';
    $attribution = trim((string) ($settings['attribution'] ?? 'THE OWNER, LE BISTRO'));
    $ctaText = trim((string) ($settings['cta_text'] ?? ''));
    $ctaUrl = trim((string) ($settings['cta_url'] ?? '#'));

    $phrases = [];
    for ($i = 1; $i <= 6; $i++) {
        $text = trim((string) ($settings["phrase_{$i}_text"] ?? ''));
        $image = trim((string) ($settings["phrase_{$i}_image"] ?? ''));
        $alt = trim((string) ($settings["phrase_{$i}_image_alt"] ?? ''));
        if ($text) {
            $phrases[] = [
                'text' => $text,
                'image' => $image,
                'alt' => $alt,
            ];
        }
    }

    if (empty($phrases)) {
        $phrases = [
            ['text' => 'We wanted a room that hums with life', 'image' => '', 'alt' => ''],
            ['text' => 'where strangers end up sharing', 'image' => '', 'alt' => ''],
            ['text' => 'a table', 'image' => '', 'alt' => ''],
            ['text' => 'and every night ends with', 'image' => '', 'alt' => ''],
            ['text' => 'a toast', 'image' => '', 'alt' => ''],
            ['text' => 'to whoever\'s still here.', 'image' => '', 'alt' => ''],
        ];
    }
@endphp

<section class="rj-lb-story" id="{{ $uid }}">

    @if($locationText)
        <div class="rj-lb-story-location">{{ $locationText }}</div>
    @endif

    <div class="rj-lb-story-quote">
        <span class="rj-lb-quote-mark rj-lb-quote-open">{{ $quoteOpen }}</span>

        <div class="rj-lb-story-lines">
            @foreach($phrases as $idx => $phrase)
                <div class="rj-lb-story-line" data-line="{{ $idx }}">
                    <span class="rj-lb-story-text">{{ $phrase['text'] }}</span>
                    @if($phrase['image'])
                        <span class="rj-lb-story-inline-img">
                            <img src="{{ $phrase['image'] }}" alt="{{ $phrase['alt'] ?: $phrase['text'] }}">
                        </span>
                    @endif
                    @if($idx < count($phrases) - 1)
                        <span class="rj-lb-story-comma">,</span>
                    @else
                        <span class="rj-lb-story-dot">.</span>
                    @endif
                </div>
            @endforeach
        </div>

        <span class="rj-lb-quote-mark rj-lb-quote-close">{{ $quoteClose }}</span>
    </div>

    @if($attribution)
        <div class="rj-lb-story-attribution">{{ $attribution }}</div>
    @endif

    @if($ctaText && $ctaUrl)
        <a href="{{ $ctaUrl }}" class="rj-lb-story-cta">
            <span class="rj-lb-cta-dots">···</span>
            <span class="rj-lb-cta-text">{{ $ctaText }}</span>
        </a>
    @endif

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var lines = root.querySelectorAll('.rj-lb-story-line');
        if (!lines.length) return;

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                } else {
                    entry.target.classList.remove('is-visible');
                }
            });
        }, {
            root: null,
            rootMargin: '-20% 0px -20% 0px',
            threshold: 0.3
        });

        lines.forEach(function (line) {
            observer.observe(line);
        });
    })();
    </script>

    <style>
        #{{ $uid }}.rj-lb-story {
            position: relative;
            width: 100%;
            min-height: 100vh;
            background: #3d2418;
            color: #f0c988;
            padding: 120px 24px 100px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-story-location {
            position: absolute;
            top: 60px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(240, 201, 136, 0.5);
            white-space: nowrap;
        }

        #{{ $uid }} .rj-lb-story-quote {
            position: relative;
            max-width: 1100px;
            width: 100%;
            text-align: center;
            padding: 40px 0;
        }

        #{{ $uid }} .rj-lb-quote-mark {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(80px, 10vw, 140px);
            line-height: 1;
            color: #f0c988;
            opacity: 0.4;
        }

        #{{ $uid }} .rj-lb-quote-open {
            position: absolute;
            top: -20px;
            left: 20px;
        }

        #{{ $uid }} .rj-lb-quote-close {
            position: absolute;
            bottom: -40px;
            right: 20px;
        }

        #{{ $uid }} .rj-lb-story-lines {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 0 60px;
        }

        #{{ $uid }} .rj-lb-story-line {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(32px, 5.5vw, 72px);
            font-weight: 400;
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: rgba(240, 201, 136, 0.15);
            transition: color 0.6s ease;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        #{{ $uid }} .rj-lb-story-line.is-visible {
            color: #f0c988;
        }

        #{{ $uid }} .rj-lb-story-text {
            display: inline-block;
        }

        #{{ $uid }} .rj-lb-story-comma,
        #{{ $uid }} .rj-lb-story-dot {
            color: #f0c988;
            opacity: 0.6;
        }

        #{{ $uid }} .rj-lb-story-inline-img {
            display: inline-flex;
            align-items: center;
            vertical-align: middle;
        }

        #{{ $uid }} .rj-lb-story-inline-img img {
            width: clamp(60px, 6vw, 100px);
            height: clamp(60px, 6vw, 100px);
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(240, 201, 136, 0.3);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        #{{ $uid }} .rj-lb-story-inline-img img:hover {
            transform: scale(1.08);
        }

        #{{ $uid }} .rj-lb-story-attribution {
            margin-top: 80px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(240, 201, 136, 0.5);
        }

        #{{ $uid }} .rj-lb-story-cta {
            position: absolute;
            bottom: 40px;
            right: 40px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 28px;
            background: transparent;
            border: 1.5px solid #f0c988;
            border-radius: 999px;
            color: #f0c988;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
        }

        #{{ $uid }} .rj-lb-cta-dots {
            font-size: 16px;
            letter-spacing: 2px;
            opacity: 0.6;
        }

        #{{ $uid }} .rj-lb-story-cta:hover {
            background: #f0c988;
            color: #3d2418;
        }

        @media (max-width: 768px) {
            #{{ $uid }}.rj-lb-story {
                padding: 100px 20px 80px;
            }

            #{{ $uid }} .rj-lb-story-location {
                top: 40px;
                font-size: 10px;
            }

            #{{ $uid }} .rj-lb-story-lines {
                padding: 0 20px;
            }

            #{{ $uid }} .rj-lb-quote-open {
                left: 0;
                top: 0;
            }

            #{{ $uid }} .rj-lb-quote-close {
                right: 0;
                bottom: -20px;
            }

            #{{ $uid }} .rj-lb-story-cta {
                position: relative;
                bottom: auto;
                right: auto;
                margin-top: 40px;
            }

            #{{ $uid }} .rj-lb-story-attribution {
                margin-top: 40px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-story-line {
                transition: none !important;
            }
        }
    </style>
</section>