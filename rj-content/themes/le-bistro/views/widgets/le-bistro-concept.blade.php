@php
    $uid = 'lbcon_' . substr(md5(uniqid('', true)), 0, 8);

    $heading = trim((string) ($settings['heading'] ?? 'Concept'));
    $eyebrow = trim((string) ($settings['eyebrow'] ?? ''));

    $blocks = [];
    for ($i = 1; $i <= 3; $i++) {
        $title = trim((string) ($settings["block_{$i}_title"] ?? ''));
        $text = trim((string) ($settings["block_{$i}_text"] ?? ''));
        $image = trim((string) ($settings["block_{$i}_image"] ?? ''));
        if ($title || $text || $image) {
            $blocks[] = [
                'title' => $title,
                'text' => $text,
                'image' => $image,
            ];
        }
    }

    if (empty($blocks)) {
        $blocks = [
            [
                'title' => __('Our Philosophy'),
                'text' => __('A few steps from the Grand Boulevards, Le Bistro welcomes you into its tropical cocoon to transport you to Bali without leaving Paris. Here, you feel like you are at the beach, under the palm trees, in a haven of peace.'),
                'image' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797816603/concept01.webp',
            ],
            [
                'title' => __('Our Ingredients'),
                'text' => __('Every morning our chef selects the finest produce from local markets. Seasonal, organic and full of flavor, each ingredient is chosen with care to bring authenticity and freshness to every plate we serve.'),
                'image' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797816603/concept02.webp',
            ],
        ];
    }
@endphp

<section class="rj-lb-concept" id="{{ $uid }}">

    <div class="rj-lb-concept-heading">
        @if($eyebrow)
            <span class="rj-lb-concept-eyebrow">{{ $eyebrow }}</span>
        @endif
        <h2 class="rj-lb-concept-title">{{ $heading }}</h2>
    </div>

    <div class="rj-lb-concept-grid">

        {{-- Sol tərəf: Text blokları --}}
        <div class="rj-lb-concept-texts">
            @foreach($blocks as $idx => $block)
                <div class="rj-lb-concept-block" data-block="{{ $idx }}">
                    <span class="rj-lb-block-number">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    @if($block['title'])
                        <h3 class="rj-lb-block-title">{{ $block['title'] }}</h3>
                    @endif
                    @if($block['text'])
                        <p class="rj-lb-block-text">{{ $block['text'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Sağ tərəf: Sticky şəkil --}}
        <div class="rj-lb-concept-images">
            <div class="rj-lb-concept-image-wrap">
                @foreach($blocks as $idx => $block)
                    @if($block['image'])
                        <div class="rj-lb-concept-img {{ $idx === 0 ? 'is-active' : '' }}" data-img="{{ $idx }}" style="background-image: url('{{ $block['image'] }}');"></div>
                    @endif
                @endforeach
            </div>
        </div>

    </div>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var textBlocks = root.querySelectorAll('.rj-lb-concept-block');
        var images = root.querySelectorAll('.rj-lb-concept-img');
        var currentImg = 0;

        if (!textBlocks.length || !images.length) return;

        function activateBlock(idx) {
            if (idx === currentImg) return;

            images[currentImg].classList.remove('is-active');
            currentImg = idx;
            images[currentImg].classList.add('is-active');

            textBlocks.forEach(function (block, i) {
                if (i === idx) {
                    block.classList.add('is-visible');
                } else {
                    block.classList.remove('is-visible');
                }
            });
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var idx = parseInt(entry.target.dataset.block);
                    if (!isNaN(idx)) activateBlock(idx);
                }
            });
        }, {
            root: null,
            rootMargin: '-40% 0px -40% 0px',
            threshold: 0
        });

        textBlocks.forEach(function (block) {
            observer.observe(block);
        });

        if (textBlocks[0]) {
            textBlocks[0].classList.add('is-visible');
        }
    })();
    </script>

    <style>
        #{{ $uid }}.rj-lb-concept {
            position: relative;
            width: 100%;
            background: var(--rj-bg, #faf6f0);
            color: var(--rj-text, #2d2418);
            overflow: hidden;
            padding: 80px 0 0;
        }

        #{{ $uid }} .rj-lb-concept-heading {
            text-align: center;
            padding: 0 24px 80px;
            max-width: var(--rj-container, 1200px);
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-concept-eyebrow {
            display: block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--rj-primary, #c9a961);
            margin-bottom: 16px;
        }

        #{{ $uid }} .rj-lb-concept-title {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(48px, 7vw, 96px);
            font-weight: 700;
            line-height: 1;
            letter-spacing: -0.02em;
            color: var(--rj-text, #2d2418);
            margin: 0;
        }

        #{{ $uid }} .rj-lb-concept-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            max-width: 1400px;
            margin: 0 auto;
            min-height: 100vh;
        }

        #{{ $uid }} .rj-lb-concept-texts {
            position: relative;
        }

        #{{ $uid }} .rj-lb-concept-block {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px 60px;
            opacity: 0.25;
            transform: translateY(40px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        #{{ $uid }} .rj-lb-concept-block.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        #{{ $uid }} .rj-lb-block-number {
            display: block;
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: 14px;
            font-weight: 600;
            color: var(--rj-primary, #c9a961);
            letter-spacing: 0.1em;
            margin-bottom: 24px;
        }

        #{{ $uid }} .rj-lb-block-title {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(32px, 4vw, 56px);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: var(--rj-text, #2d2418);
            margin: 0 0 24px;
        }

        #{{ $uid }} .rj-lb-block-text {
            font-size: clamp(16px, 1.3vw, 20px);
            line-height: 1.7;
            color: var(--rj-muted, #8b7355);
            margin: 0;
            max-width: 520px;
        }

        #{{ $uid }} .rj-lb-concept-images {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        #{{ $uid }} .rj-lb-concept-image-wrap {
            position: relative;
            width: 100%;
            max-width: 560px;
            aspect-ratio: 4 / 5;
            border-radius: 16px;
            overflow: hidden;
            background: var(--rj-surface, #f5ede0);
        }

        #{{ $uid }} .rj-lb-concept-img {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transform: scale(1.08);
            filter: blur(8px);
            transition: opacity 1s ease, transform 1.2s ease, filter 1s ease;
        }

        #{{ $uid }} .rj-lb-concept-img.is-active {
            opacity: 1;
            transform: scale(1);
            filter: blur(0);
        }

        @media (max-width: 968px) {
            #{{ $uid }}.rj-lb-concept {
                padding: 60px 0 0;
            }

            #{{ $uid }} .rj-lb-concept-heading {
                padding: 0 20px 60px;
            }

            #{{ $uid }} .rj-lb-concept-grid {
                grid-template-columns: 1fr;
            }

            #{{ $uid }} .rj-lb-concept-texts {
                order: 2;
            }

            #{{ $uid }} .rj-lb-concept-images {
                order: 1;
                position: relative;
                height: 60vh;
                min-height: 400px;
                padding: 20px;
            }

            #{{ $uid }} .rj-lb-concept-image-wrap {
                max-width: 400px;
            }

            #{{ $uid }} .rj-lb-concept-block {
                min-height: auto;
                padding: 60px 24px;
            }

            #{{ $uid }} .rj-lb-concept-block.is-visible {
                opacity: 1;
            }

            #{{ $uid }} .rj-lb-concept-block {
                opacity: 1;
                transform: none;
            }
        }

        @media (max-width: 640px) {
            #{{ $uid }} .rj-lb-concept-title {
                font-size: clamp(36px, 10vw, 56px);
            }

            #{{ $uid }} .rj-lb-block-title {
                font-size: clamp(28px, 8vw, 40px);
            }

            #{{ $uid }} .rj-lb-concept-block {
                padding: 40px 20px;
            }

            #{{ $uid }} .rj-lb-concept-images {
                height: 50vh;
                min-height: 300px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-concept-block,
            #{{ $uid }} .rj-lb-concept-img {
                transition: none !important;
            }
        }
    </style>
</section>