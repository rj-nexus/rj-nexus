@php
    $uid = 'lb360_' . substr(md5(uniqid('', true)), 0, 8);

    $showHeader = filter_var($settings['show_header'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $scriptTitle = trim((string) ($settings['script_title'] ?? 'Explore'));
    $leftHeading = trim((string) ($settings['left_heading'] ?? "Step inside\nour world\nin 360°"));
    $rightIntro  = trim((string) ($settings['right_intro'] ?? 'Take a virtual walk through Le Bistro — from the historic Old Town hall to the terrace. Drag to look around, tap the scenes below to move between spaces, or go fullscreen for the full experience.'));
    $accentLines = trim((string) ($settings['accent_lines'] ?? "DRAG TO EXPLORE\nTAP SCENES BELOW"));

    $leftLines   = preg_split('/\r\n|\r|\n/', $leftHeading, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $accentItems = preg_split('/\r\n|\r|\n/', $accentLines, -1, PREG_SPLIT_NO_EMPTY) ?: [];

    $extractSrc = function (string $raw): string {
        $raw = trim($raw);
        if ($raw === '') return '';
        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $raw, $m)) {
            return html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5);
        }
        if (preg_match('#^https?://#i', $raw)) {
            return $raw;
        }
        return '';
    };

    $label = trim((string) ($settings['label'] ?? '360 Tour'));
    $height = max(300, min(1200, (int) ($settings['height'] ?? 560)));
    $bgColor     = $settings['bg_color'] ?? '#faf6f0';
    $scriptColor = $settings['script_color'] ?? '#e8d5c4';
    $textColor   = $settings['text_color'] ?? '#2d2418';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';

    $scenes = [];
    for ($i = 1; $i <= 3; $i++) {
        $url = $extractSrc((string) ($settings["scene{$i}_url"] ?? ''));
        $title = trim((string) ($settings["scene{$i}_title"] ?? ''));
        if ($url !== '') {
            $scenes[] = ['url' => $url, 'title' => $title];
        }
    }
@endphp

<section class="rj-lb-t360" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --t360-h: {{ $height }}px; --t360-accent: {{ $accentColor }}; --t360-bg: {{ $bgColor }}; --t360-text: {{ $textColor }};">
    @if($showHeader)
        <div class="rj-lb-t360-head">
            @if($scriptTitle !== '')
                <div class="rj-lb-t360-script" style="color: {{ $scriptColor }};" aria-hidden="true">{{ $scriptTitle }}</div>
            @endif

            <div class="rj-lb-t360-head-inner">
                <div class="rj-lb-t360-head-left">
                    @if(!empty($leftLines))
                        <h2 class="rj-lb-t360-heading">
                            @foreach($leftLines as $line)
                                <span>{{ $line }}</span>
                            @endforeach
                        </h2>
                    @endif
                </div>

                <div class="rj-lb-t360-head-right">
                    @if($rightIntro !== '')
                        <p class="rj-lb-t360-intro">{{ $rightIntro }}</p>
                    @endif

                    @if(!empty($accentItems))
                        <div class="rj-lb-t360-accent" style="color: {{ $accentColor }};">
                            @foreach($accentItems as $item)
                                <span>{{ mb_strtoupper($item) }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if(!empty($scenes))
        <div class="rj-lb-t360-shell" data-t360>
            <div class="rj-lb-t360-stage">
                @foreach($scenes as $i => $scene)
                    <iframe
                        src="{{ $scene['url'] }}"
                        class="rj-lb-t360-frame {{ $i === 0 ? 'is-active' : '' }}"
                        data-index="{{ $i }}"
                        loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        title="{{ $scene['title'] ?: $label }}"
                    ></iframe>
                @endforeach
            </div>

            @if($label !== '')
                <div class="rj-lb-t360-badge" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 109 9M12 3v2m0 14v2m9-9h-2M5 12H3m1.6-5.4l1.4 1.4m12 8l1.4 1.4M19.4 6.6L18 8m-12 8l-1.4 1.4M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                    <span>{{ __($label) }}</span>
                </div>
            @endif

            <button type="button" class="rj-lb-t360-full" data-t360-full aria-label="{{ __('Fullscreen') }}" title="{{ __('Fullscreen') }}">
                <svg class="ico-expand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>
                </svg>
                <svg class="ico-shrink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/>
                </svg>
            </button>

            @if(count($scenes) > 1)
                <div class="rj-lb-t360-nav">
                    <button type="button" class="rj-lb-t360-arrow" data-t360-prev aria-label="{{ __('Previous scene') }}" title="{{ __('Previous scene') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <div class="rj-lb-t360-label" data-t360-label>
                        @if($scenes[0]['title'] !== '')
                            {{ $scenes[0]['title'] }}
                        @else
                            {{ __('360 Tour') }}
                        @endif
                    </div>
                    <button type="button" class="rj-lb-t360-arrow" data-t360-next aria-label="{{ __('Next scene') }}" title="{{ __('Next scene') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@1,700;1,900&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-t360 {
            position: relative;
            width: 100%;
            overflow: hidden;
            box-sizing: border-box;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-t360-head {
            position: relative;
            padding: clamp(48px, 7vw, 100px) clamp(20px, 5vw, 64px) clamp(28px, 4vw, 56px);
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-t360-script {
            position: absolute;
            top: clamp(8px, 2vw, 24px);
            left: 50%;
            transform: translateX(-50%);
            width: max-content;
            max-width: 96%;
            text-align: center;
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(84px, 18vw, 260px);
            line-height: 0.86;
            letter-spacing: 0.01em;
            white-space: nowrap;
            pointer-events: none;
            user-select: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-t360-head-inner {
            position: relative;
            z-index: 1;
            max-width: 1240px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: clamp(28px, 6vw, 96px);
            align-items: start;
            padding-top: clamp(36px, 6vw, 88px);
        }

        #{{ $uid }} .rj-lb-t360-head-left {
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-t360-heading {
            margin: 0;
            font-family: 'Playfair Display', 'Inter', serif;
            font-style: italic;
            font-weight: 900;
            font-size: clamp(30px, 4.2vw, 60px);
            line-height: 1.12;
            letter-spacing: -0.015em;
            display: flex;
            flex-direction: column;
            gap: 0.04em;
            text-wrap: balance;
        }

        #{{ $uid }} .rj-lb-t360-heading span {
            display: block;
        }

        #{{ $uid }} .rj-lb-t360-head-right {
            padding-top: clamp(4px, 1.8vw, 20px);
            max-width: 560px;
        }

        #{{ $uid }} .rj-lb-t360-intro {
            margin: 0 0 clamp(26px, 3.5vw, 42px);
            font-size: clamp(15px, 1.25vw, 19px);
            line-height: 1.68;
            font-weight: 400;
        }

        #{{ $uid }} .rj-lb-t360-accent {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: clamp(13px, 1.05vw, 16px);
            font-weight: 700;
            letter-spacing: 0.045em;
            line-height: 1.4;
        }

        #{{ $uid }} .rj-lb-t360-accent span {
            display: block;
        }

        #{{ $uid }} .rj-lb-t360-shell {
            position: relative;
            width: 100%;
            height: var(--t360-h, 560px);
            overflow: hidden;
            background: #0a0705;
        }

        #{{ $uid }} .rj-lb-t360-stage {
            position: absolute;
            inset: 0;
        }

        #{{ $uid }} .rj-lb-t360-frame {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s ease;
        }

        #{{ $uid }} .rj-lb-t360-frame.is-active {
            opacity: 1;
            pointer-events: auto;
        }

        #{{ $uid }} .rj-lb-t360-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(10, 7, 5, 0.72);
            color: #f5efe3;
            font: 600 12px/1 'Inter', sans-serif;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-t360-badge svg {
            width: 16px;
            height: 16px;
            color: var(--t360-accent);
        }

        #{{ $uid }} .rj-lb-t360-full {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 3;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(10, 7, 5, 0.72);
            color: #f5efe3;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        #{{ $uid }} .rj-lb-t360-full svg {
            width: 18px;
            height: 18px;
        }

        #{{ $uid }} .rj-lb-t360-full .ico-shrink {
            display: none;
        }

        #{{ $uid }} .rj-lb-t360-full:hover {
            background: rgba(10, 7, 5, 0.9);
            border-color: var(--t360-accent);
            transform: scale(1.05);
        }

        #{{ $uid }} .rj-lb-t360-full:focus-visible {
            outline: 2px solid var(--t360-accent);
            outline-offset: 2px;
        }

        #{{ $uid }} .rj-lb-t360-nav {
            position: absolute;
            left: 50%;
            bottom: 18px;
            transform: translateX(-50%);
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px;
            border-radius: 999px;
            background: rgba(10, 7, 5, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #f5efe3;
        }

        #{{ $uid }} .rj-lb-t360-arrow {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            background: transparent;
            color: #f5efe3;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.25s ease, color 0.25s ease;
        }

        #{{ $uid }} .rj-lb-t360-arrow svg {
            width: 16px;
            height: 16px;
        }

        #{{ $uid }} .rj-lb-t360-arrow:hover {
            background: var(--t360-accent);
            color: #0a0705;
        }

        #{{ $uid }} .rj-lb-t360-arrow:focus-visible {
            outline: 2px solid var(--t360-accent);
            outline-offset: 2px;
        }

        #{{ $uid }} .rj-lb-t360-label {
            min-width: 120px;
            max-width: 260px;
            text-align: center;
            font: 600 12px/1.2 'Inter', sans-serif;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #f5efe3;
            padding: 0 8px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        #{{ $uid }} .rj-lb-t360-shell:fullscreen {
            height: 100vh !important;
        }

        #{{ $uid }} .rj-lb-t360-shell:fullscreen .rj-lb-t360-frame {
            width: 100%;
            height: 100%;
        }

        @media (max-width: 900px) {
            #{{ $uid }} .rj-lb-t360-head-inner {
                grid-template-columns: 1fr;
                gap: 24px;
                padding-top: clamp(48px, 14vw, 96px);
            }

            #{{ $uid }} .rj-lb-t360-script {
                font-size: clamp(64px, 22vw, 140px);
                top: 12px;
            }

            #{{ $uid }} .rj-lb-t360-head-right {
                max-width: none;
                padding-top: 0;
            }

            #{{ $uid }} .rj-lb-t360-intro {
                margin-bottom: 24px;
            }
        }

        @media (max-width: 640px) {
            #{{ $uid }} .rj-lb-t360-shell {
                height: calc(var(--t360-h, 560px) * 0.7);
                min-height: 280px;
            }

            #{{ $uid }} .rj-lb-t360-label {
                display: none;
            }
        }
    </style>

    @if(!empty($scenes))
        <script>
        (function () {
            var root = document.getElementById(@js($uid));
            if (!root) return;

            var shell = root.querySelector('[data-t360]');
            if (!shell) return;

            var frames = shell.querySelectorAll('.rj-lb-t360-frame');
            var fullBtn = shell.querySelector('[data-t360-full]');
            var prevBtn = shell.querySelector('[data-t360-prev]');
            var nextBtn = shell.querySelector('[data-t360-next]');
            var labelEl = shell.querySelector('[data-t360-label]');
            var titles = @json(collect($scenes)->pluck('title')->all());

            var current = 0;
            var total = frames.length;

            function setActive(idx) {
                if (idx < 0) idx = total - 1;
                if (idx >= total) idx = 0;
                if (idx === current) return;

                frames[current].classList.remove('is-active');
                current = idx;
                frames[current].classList.add('is-active');

                if (labelEl && titles[current]) {
                    labelEl.textContent = titles[current];
                } else if (labelEl) {
                    labelEl.textContent = @json(__('360 Tour'));
                }
            }

            if (prevBtn) prevBtn.addEventListener('click', function () { setActive(current - 1); });
            if (nextBtn) nextBtn.addEventListener('click', function () { setActive(current + 1); });

            if (fullBtn) {
                fullBtn.addEventListener('click', function () {
                    if (document.fullscreenElement) {
                        document.exitFullscreen();
                    } else if (shell.requestFullscreen) {
                        shell.requestFullscreen();
                    } else if (shell.webkitRequestFullscreen) {
                        shell.webkitRequestFullscreen();
                    }
                });
            }

            document.addEventListener('fullscreenchange', function () {
                var isFs = document.fullscreenElement === shell;
                if (fullBtn) {
                    fullBtn.classList.toggle('is-fs', isFs);
                    var expand = fullBtn.querySelector('.ico-expand');
                    var shrink = fullBtn.querySelector('.ico-shrink');
                    if (expand && shrink) {
                        expand.style.display = isFs ? 'none' : '';
                        shrink.style.display = isFs ? '' : 'none';
                    }
                }
            });

            var startX = null;
            var startY = null;

            shell.addEventListener('touchstart', function (e) {
                if (!e.touches || e.touches.length !== 1) return;
                startX = e.touches[0].clientX;
                startY = e.touches[0].clientY;
            }, { passive: true });

            shell.addEventListener('touchend', function (e) {
                if (startX === null) return;
                var endX = (e.changedTouches && e.changedTouches[0]) ? e.changedTouches[0].clientX : startX;
                var endY = (e.changedTouches && e.changedTouches[0]) ? e.changedTouches[0].clientY : startY;
                var dx = endX - startX;
                var dy = endY - startY;
                startX = null;
                startY = null;
                if (Math.abs(dx) > 60 && Math.abs(dx) > Math.abs(dy)) {
                    if (dx > 0) setActive(current - 1);
                    else setActive(current + 1);
                }
            }, { passive: true });
        })();
        </script>
    @endif
</section>