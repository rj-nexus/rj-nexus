@php
    $uid = 'lbfilled_' . substr(md5(uniqid('', true)), 0, 8);

    $headline = trim((string) ($settings['headline_text'] ?? 'LE BISTRO'));
    if ($headline === '') {
        $headline = 'LE BISTRO';
    }

    // 8 default Le Bistro photos — one is picked automatically per headline
    $defaultImages = [
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897543/food6.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897543/food8.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897543/food7.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897544/food2.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897544/food4.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897544/food1.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897544/food3.webp',
        'https://res.cloudinary.com/mgwzqwew/image/upload/v1797897544/food5.webp',
    ];

    // If the user did not pick an image, choose one deterministically from the headline
    $pickedImage = trim((string) ($settings['image'] ?? ''));
    if ($pickedImage === '') {
        $pickedImage = $defaultImages[crc32($headline) % count($defaultImages)];
    }

    $hasImage = $pickedImage !== '';

    $align    = in_array($settings['align'] ?? 'left', ['left', 'center'], true) ? ($settings['align'] ?? 'left') : 'left';
    $autoFit  = !empty($settings['auto_fit']);
    $fontSize = max(4, min(40, (float) ($settings['font_size'] ?? 16)));

    $bgColor   = $settings['background_color'] ?? '#f7f4ef';
    $textColor = $settings['text_color'] ?? '#2d2418';
    $lineColor = $settings['line_color'] ?? '#d9c9b8';

    $subtitle    = trim((string) ($settings['subtitle'] ?? ''));
    $description = trim((string) ($settings['description'] ?? ''));
    $welcome     = trim((string) ($settings['welcome_text'] ?? ''));

    $headlineClasses = 'rj-lb-filled-headline' . ($hasImage ? ' has-image' : '');
    $headlineStyle = 'font-size:' . $fontSize . 'vw;text-align:' . $align . ';';
    if ($hasImage) {
        $headlineStyle .= "background-image:url('" . e($pickedImage) . "');";
    }
@endphp

<section class="rj-lb-filled" id="{{ $uid }}" style="background: {{ $bgColor }};">

    {{-- Decorative wavy lines --}}
    <svg class="rj-lb-filled-deco" viewBox="0 0 1200 600" preserveAspectRatio="none" aria-hidden="true">
        <path d="M60 40 C 180 20, 260 80, 380 60 S 560 20, 680 70 S 880 110, 1000 50 S 1140 30, 1180 80"
              fill="none" stroke="{{ $lineColor }}" stroke-width="2" stroke-linecap="round" opacity="0.7"/>
        <path d="M40 380 C 140 420, 220 360, 340 400 S 520 440, 640 390 S 820 350, 940 410 S 1120 440, 1180 380"
              fill="none" stroke="{{ $lineColor }}" stroke-width="2" stroke-linecap="round" opacity="0.5"/>
        <path d="M80 520 C 200 560, 320 500, 440 540 S 640 580, 760 530 S 960 490, 1100 550"
              fill="none" stroke="{{ $lineColor }}" stroke-width="2" stroke-linecap="round" opacity="0.4"/>
    </svg>

    {{-- Whole text is one window to the image --}}
    <div class="{{ $headlineClasses }}" style="{{ $headlineStyle }}"
         data-max-size="{{ $fontSize }}" data-auto-fit="{{ $autoFit ? '1' : '0' }}">
        {{ $headline }}
    </div>

    {{-- Body text block --}}
    @if($subtitle || $description || $welcome)
        <div class="rj-lb-filled-body">
            @if($subtitle)
                <div class="rj-lb-filled-subtitle">{{ $subtitle }}</div>
            @endif

            @if($description || $welcome)
                <div class="rj-lb-filled-text">
                    @if($description)
                        <p>{{ $description }}</p>
                    @endif
                    @if($welcome)
                        <p class="rj-lb-filled-welcome">{{ $welcome }}</p>
                    @endif
                </div>
            @endif
        </div>
    @endif

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;
        var el = root.querySelector('.rj-lb-filled-headline');
        if (!el) return;

        var max = parseFloat(el.dataset.maxSize) || 16;
        var autoFit = el.dataset.autoFit === '1';

        function fit() {
            if (!autoFit) {
                el.style.fontSize = max + 'vw';
                return;
            }
            var limit = el.parentElement ? el.parentElement.clientWidth : window.innerWidth;
            el.style.fontSize = max + 'vw';
            if (el.scrollWidth <= limit) return;
            var size = max;
            while (size > 3 && el.scrollWidth > limit) {
                size -= 0.25;
                el.style.fontSize = size + 'vw';
            }
        }

        fit();

        var rt;
        window.addEventListener('resize', function () {
            clearTimeout(rt);
            rt = setTimeout(fit, 150);
        });

        if (el.style.backgroundImage && el.style.backgroundImage !== 'none') {
            var img = new Image();
            img.onload = fit;
            img.src = el.style.backgroundImage.replace(/^url\(["']?/, '').replace(/["']?\)$/, '');
        }
    })();
    </script>

    <style>
        #{{ $uid }}.rj-lb-filled {
            position: relative;
            width: 100%;
            padding: clamp(40px, 6vw, 80px) clamp(16px, 4vw, 60px) clamp(40px, 6vw, 80px);
            overflow: hidden;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-filled-deco {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-filled-headline {
            position: relative;
            z-index: 1;
            display: block;
            width: 100%;
            max-width: 1200px;
            margin-inline: auto;
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: -0.01em;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: visible;
            user-select: none;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: {{ $textColor }};
        }

        /* When an image is present, the text becomes a window to it */
        #{{ $uid }} .rj-lb-filled-headline.has-image {
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
        }

        #{{ $uid }} .rj-lb-filled-body {
            position: relative;
            z-index: 1;
            margin-top: clamp(24px, 4vw, 48px);
            max-width: 1200px;
            margin-inline: auto;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: clamp(24px, 5vw, 80px);
            align-items: start;
            padding-inline: clamp(0px, 6vw, 80px);
        }

        #{{ $uid }} .rj-lb-filled-subtitle {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(22px, 2.6vw, 38px);
            font-weight: 700;
            font-style: italic;
            line-height: 1.25;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-filled-text {
            font-size: clamp(14px, 1.1vw, 17px);
            line-height: 1.7;
            color: {{ $textColor }};
            opacity: 0.85;
        }

        #{{ $uid }} .rj-lb-filled-text p {
            margin: 0 0 12px;
        }

        #{{ $uid }} .rj-lb-filled-welcome {
            font-style: italic;
            font-weight: 600;
            color: {{ $textColor }};
            opacity: 1;
        }

        @media (max-width: 768px) {
            #{{ $uid }} .rj-lb-filled-body {
                grid-template-columns: 1fr;
                gap: 20px;
                padding-inline: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-filled-headline {
                transition: none !important;
            }
        }
    </style>
</section>