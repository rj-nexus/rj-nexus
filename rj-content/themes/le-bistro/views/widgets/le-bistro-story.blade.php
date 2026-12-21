@php
    $uid = 'lbstory_' . substr(md5(uniqid('', true)), 0, 8);

    $locationText = trim((string) ($settings['location_text'] ?? '[ PRINSENGRACHT 158 · JORDAAN ]'));
    $quoteOpen = $settings['quote_open'] ?? '"';
    $quoteClose = $settings['quote_close'] ?? '"';
    $attribution = trim((string) ($settings['attribution'] ?? 'THE OWNER, CAFÉ TROEBEL'));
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
            ['text' => 'where strangers end up sharing', 'image' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797819808/story1.webp', 'alt' => 'Guests sharing a table'],
            ['text' => 'a table', 'image' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797819810/story2.webp', 'alt' => 'Friends laughing together'],
            ['text' => 'and every night ends with', 'image' => '', 'alt' => ''],
            ['text' => 'a toast', 'image' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797819812/story3.webp', 'alt' => 'A golden toast'],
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
                    @if($phrase['image'])
                        <span class="rj-lb-story-inline-img">
                            <img src="{{ $phrase['image'] }}" alt="{{ $phrase['alt'] ?: $phrase['text'] }}">
                        </span>
                    @endif
                    <span class="rj-lb-story-text">{{ $phrase['text'] }}</span>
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
            rootMargin: '-15% 0px -15% 0px',
            threshold: 0.2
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
            background: #3d2418;
            color: #f0c988;
            padding: 72px 24px 64px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-story-location {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(240, 201, 136, 0.5);
            white-space: nowrap;
            margin-bottom: 40px;
        }

        #{{ $uid }} .rj-lb-story-quote {
            position: relative;
            max-width: 960px;
            width: 100%;
            text-align: center;
            padding: 24px 0;
        }

        #{{ $uid }} .rj-lb-quote-mark {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(56px, 7vw, 96px);
            line-height: 1;
            color: #f0c988;
            opacity: 0.35;
        }

        #{{ $uid }} .rj-lb-quote-open {
            position: absolute;
            top: -16px;
            left: 16px;
        }

        #{{ $uid }} .rj-lb-quote-close {
            position: absolute;
            bottom: -28px;
            right: 16px;
        }

        #{{ $uid }} .rj-lb-story-lines {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 0 48px;
        }

        #{{ $uid }} .rj-lb-story-line {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(26px, 4vw, 52px);
            font-weight: 400;
            line-height: 1.2;
            letter-spacing: -0.01em;
            color: rgba(240, 201, 136, 0.12);
            transition: color 0.5s ease;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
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
            width: clamp(48px, 5vw, 84px);
            height: clamp(48px, 5vw, 84px);
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(240, 201, 136, 0.3);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        #{{ $uid }} .rj-lb-story-inline-img img:hover {
            transform: scale(1.08);
        }

        #{{ $uid }} .rj-lb-story-attribution {
            margin-top: 48px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(240, 201, 136, 0.5);
        }

        #{{ $uid }} .rj-lb-story-cta {
            margin-top: 32px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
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
            font-size: 14px;
            letter-spacing: 2px;
            opacity: 0.6;
        }

        #{{ $uid }} .rj-lb-story-cta:hover {
            background: #f0c988;
            color: #3d2418;
        }

        @media (max-width: 768px) {
            #{{ $uid }}.rj-lb-story {
                padding: 56px 20px 48px;
            }

            #{{ $uid }} .rj-lb-story-location {
                font-size: 10px;
                margin-bottom: 32px;
            }

            #{{ $uid }} .rj-lb-story-lines {
                padding: 0 16px;
            }

            #{{ $uid }} .rj-lb-quote-open {
                left: 0;
                top: 0;
            }

            #{{ $uid }} .rj-lb-quote-close {
                right: 0;
                bottom: -16px;
            }

            #{{ $uid }} .rj-lb-story-attribution {
                margin-top: 32px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-story-line {
                transition: none !important;
            }
        }
    </style>
</section>