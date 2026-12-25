@php
    $uid = 'lbabt360_' . substr(md5(uniqid('', true)), 0, 8);

    $scriptTitle = trim((string) ($settings['script_title'] ?? 'Discover Our Atmosphere'));
    $leftHeading = trim((string) ($settings['left_heading'] ?? "360° Virtual Tour\nExplore every corner"));
    $rightIntro  = trim((string) ($settings['right_intro'] ?? 'Embark on a digital journey through our venue with the 360° Virtual Tour'));

    $leftLines = preg_split('/\r\n|\r|\n/', $leftHeading, -1, PREG_SPLIT_NO_EMPTY) ?: [];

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

    $label        = trim((string) ($settings['label'] ?? '360 Tour'));
    $showBadge    = filter_var($settings['show_badge'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $height       = max(300, min(1200, (int) ($settings['height'] ?? 560)));
    $bgColor      = $settings['bg_color'] ?? '#faf6f0';
    $scriptColor  = $settings['script_color'] ?? '#b05c3a';
    $textColor    = $settings['text_color'] ?? '#2d2418';
    $accentColor  = $settings['accent_color'] ?? '#b05c3a';
    $sketchColor  = $settings['sketch_color'] ?? '#e8d5c4';

    $scenes = [];
    for ($i = 1; $i <= 3; $i++) {
        $url = $extractSrc((string) ($settings["scene{$i}_url"] ?? ''));
        $title = trim((string) ($settings["scene{$i}_title"] ?? ''));
        if ($url !== '') {
            $scenes[] = ['url' => $url, 'title' => $title];
        }
    }
@endphp

<section class="rj-lb-a360" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --t360-h: {{ $height }}px; --t360-accent: {{ $accentColor }}; --sketch: {{ $sketchColor }};">
    <div class="rj-lb-a360-header">
        <svg class="rj-lb-a360-sketch" viewBox="0 0 1600 520" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <g stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M90 520V180L140 120L190 180V520" />
                <path d="M120 180V130M140 100V160M160 180V130" />
                <path d="M140 120L120 150H160L140 120Z" />
                <path d="M110 220H170V270H110V220ZM110 290H170V340H110V290Z" />
                <path d="M125 235H155V255H125V235ZM125 305H155V325H125V305Z" />
                <path d="M70 520V320L115 290V520" />
                <path d="M30 520V380L70 355V520" />
                <path d="M90 420H140V520H90V420Z" />
                <path d="M100 440H130V470H100V440Z" />
                <path d="M190 520V260L235 230L280 260V520" />
                <path d="M210 300H260V340H210V300Z" />
                <path d="M210 360H260V400H210V360Z" />
                <path d="M225 315H245V325H225V315Z" />
                <path d="M225 375H245V385H225V375Z" />
                <path d="M280 520V360L320 335V520" />
                <path d="M310 420H355V520H310V420Z" />
                <path d="M325 445H340V480H325V445Z" />

                <path d="M1180 520V190L1245 130L1310 190V520" />
                <path d="M1245 130V70" />
                <path d="M1235 150H1255" />
                <path d="M1205 230H1285V280H1205V230Z" />
                <path d="M1205 300H1285V350H1205V300Z" />
                <path d="M1220 245H1270V265H1220V245Z" />
                <path d="M1220 315H1270V335H1220V315Z" />
                <path d="M1310 520V300L1360 270L1410 300V520" />
                <path d="M1330 340H1390V380H1330V340Z" />
                <path d="M1330 400H1390V440H1330V400Z" />
                <path d="M1410 520V360L1460 330V520" />
                <path d="M1435 400H1485V440H1435V400Z" />
                <path d="M1485 520V400L1525 375V520" />
                <path d="M1120 520V400L1165 370V520" />

                <path d="M430 520C455 470, 505 450, 555 465C605 480, 640 510, 660 520" />
                <path d="M455 520C480 485, 520 470, 560 482C595 494, 620 512, 635 520" />
                <path d="M530 468L530 430M555 467L572 435M505 462L488 432M580 478L612 456" />
                <path d="M480 430C500 410, 540 405, 565 420C580 428, 595 445, 605 465" />

                <path d="M160 520C210 495, 260 498, 310 520" />
                <path d="M380 520C410 490, 450 490, 480 520" />

                <path d="M740 520V460L790 430L840 460V520" />
                <path d="M760 480H820V500H760V480Z" />
                <path d="M920 520V470L960 445L1000 470V520" />
                <path d="M940 490H980V505H940V490Z" />
            </g>
        </svg>

        <div class="rj-lb-a360-head-inner">
            @if($scriptTitle !== '')
                <div class="rj-lb-a360-script" style="color: {{ $scriptColor }};">
                    {{ $scriptTitle }}
                </div>
            @endif

            <div class="rj-lb-a360-columns">
                <div class="rj-lb-a360-left">
                    @if(!empty($leftLines))
                        <h2 class="rj-lb-a360-heading">
                            @foreach($leftLines as $line)
                                <span>{{ $line }}</span>
                            @endforeach
                        </h2>
                    @endif
                </div>

                <div class="rj-lb-a360-right">
                    @if($rightIntro !== '')
                        <p class="rj-lb-a360-intro">{{ $rightIntro }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(!empty($scenes))
        <div class="rj-lb-a360-shell-wrap">
            <div class="rj-lb-a360-shell" data-t360>
                <div class="rj-lb-a360-stage">
                    @foreach($scenes as $i => $scene)
                        <iframe
                            src="{{ $scene['url'] }}"
                            class="rj-lb-a360-frame {{ $i === 0 ? 'is-active' : '' }}"
                            data-index="{{ $i }}"
                            loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                            allowfullscreen
                            referrerpolicy="no-referrer-when-downgrade"
                            title="{{ $scene['title'] ?: $label }}"
                        ></iframe>
                    @endforeach
                </div>

                @if($showBadge && $label !== '')
                    <div class="rj-lb-a360-badge" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 109 9M12 3v2m0 14v2m9-9h-2M5 12H3m1.6-5.4l1.4 1.4m12 8l1.4 1.4M19.4 6.6L18 8m-12 8l-1.4 1.4M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                        </svg>
                        <span>{{ __($label) }}</span>
                    </div>
                @endif

                <button type="button" class="rj-lb-a360-full" data-t360-full aria-label="{{ __('Fullscreen') }}" title="{{ __('Fullscreen') }}">
                    <svg class="ico-expand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>
                    </svg>
                    <svg class="ico-shrink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/>
                    </svg>
                </button>

                @if(count($scenes) > 1)
                    <div class="rj-lb-a360-nav">
                        <button type="button" class="rj-lb-a360-arrow" data-t360-prev aria-label="{{ __('Previous scene') }}" title="{{ __('Previous scene') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <div class="rj-lb-a360-label" data-t360-label>
                            @if($scenes[0]['title'] !== '')
                                {{ $scenes[0]['title'] }}
                            @else
                                {{ __('360 Tour') }}
                            @endif
                        </div>
                        <button type="button" class="rj-lb-a360-arrow" data-t360-next aria-label="{{ __('Next scene') }}" title="{{ __('Next scene') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@1,700;1,900&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-a360 {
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

        #{{ $uid }} .rj-lb-a360-header {
            position: relative;
            width: 100%;
            padding: clamp(48px, 6vw, 90px) clamp(20px, 5vw, 64px) clamp(28px, 4vw, 56px);
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-a360-sketch {
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 100%;
            max-width: 1800px;
            height: 100%;
            min-height: 420px;
            color: var(--sketch);
            opacity: 0.65;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-a360-head-inner {
            position: relative;
            z-index: 1;
            max-width: 1320px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-a360-script {
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(48px, 8.2vw, 128px);
            line-height: 1;
            letter-spacing: 0.01em;
            text-align: center;
            margin: 0 0 clamp(8px, 1.5vw, 18px);
            position: relative;
            z-index: 2;
            text-shadow: 0 2px 20px rgba(250, 246, 240, 0.85);
        }

        #{{ $uid }} .rj-lb-a360-columns {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: clamp(24px, 5vw, 72px);
            align-items: start;
            margin-top: clamp(-24px, -2vw, -8px);
            position: relative;
            z-index: 2;
        }

        #{{ $uid }} .rj-lb-a360-left {
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-a360-heading {
            margin: 0;
            font-family: 'Playfair Display', 'Inter', serif;
            font-style: italic;
            font-weight: 900;
            font-size: clamp(26px, 3.4vw, 50px);
            line-height: 1.16;
            letter-spacing: -0.015em;
            color: {{ $textColor }};
            display: flex;
            flex-direction: column;
            gap: 0.04em;
        }

        #{{ $uid }} .rj-lb-a360-heading span {
            display: block;
        }

        #{{ $uid }} .rj-lb-a360-right {
            padding-top: clamp(4px, 1.2vw, 14px);
            max-width: 560px;
        }

        #{{ $uid }} .rj-lb-a360-intro {
            margin: 0;
            font-size: clamp(14px, 1.15vw, 18px);
            line-height: 1.68;
            color: {{ $textColor }};
            opacity: 0.88;
        }

        #{{ $uid }} .rj-lb-a360-shell-wrap {
            position: relative;
            width: 100%;
            padding: 0 clamp(16px, 4vw, 56px) clamp(40px, 6vw, 88px);
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-a360-shell {
            position: relative;
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            height: var(--t360-h, 560px);
            border-radius: 20px;
            overflow: hidden;
            background: #0a0705;
            box-shadow: 0 20px 50px rgba(45, 36, 24, 0.14);
        }

        #{{ $uid }} .rj-lb-a360-stage {
            position: absolute;
            inset: 0;
            border-radius: 20px;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-a360-frame {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s ease;
        }

        #{{ $uid }} .rj-lb-a360-frame.is-active {
            opacity: 1;
            pointer-events: auto;
        }

        #{{ $uid }} .rj-lb-a360-badge {
            position: absolute;
            top: 14px;
            left: 14px;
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

        #{{ $uid }} .rj-lb-a360-badge svg {
            width: 16px;
            height: 16px;
            color: var(--t360-accent);
        }

        #{{ $uid }} .rj-lb-a360-full {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 3;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(30, 30, 30, 0.72);
            color: #f5efe3;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        #{{ $uid }} .rj-lb-a360-full svg {
            width: 18px;
            height: 18px;
        }

        #{{ $uid }} .rj-lb-a360-full .ico-shrink {
            display: none;
        }

        #{{ $uid }} .rj-lb-a360-full:hover {
            background: rgba(30, 30, 30, 0.92);
            border-color: var(--t360-accent);
        }

        #{{ $uid }} .rj-lb-a360-full:focus-visible {
            outline: 2px solid var(--t360-accent);
            outline-offset: 2px;
        }

        #{{ $uid }} .rj-lb-a360-nav {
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

        #{{ $uid }} .rj-lb-a360-arrow {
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

        #{{ $uid }} .rj-lb-a360-arrow svg {
            width: 16px;
            height: 16px;
        }

        #{{ $uid }} .rj-lb-a360-arrow:hover {
            background: var(--t360-accent);
            color: #0a0705;
        }

        #{{ $uid }} .rj-lb-a360-arrow:focus-visible {
            outline: 2px solid var(--t360-accent);
            outline-offset: 2px;
        }

        #{{ $uid }} .rj-lb-a360-label {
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

        #{{ $uid }} .rj-lb-a360-shell:fullscreen {
            max-width: none;
            width: 100vw;
            height: 100vh !important;
            border-radius: 0;
            box-shadow: none;
        }

        #{{ $uid }} .rj-lb-a360-shell:fullscreen .rj-lb-a360-stage {
            border-radius: 0;
        }

        @media (max-width: 900px) {
            #{{ $uid }} .rj-lb-a360-columns {
                grid-template-columns: 1fr;
                gap: 18px;
                margin-top: 0;
            }

            #{{ $uid }} .rj-lb-a360-right {
                max-width: none;
                padding-top: 0;
            }

            #{{ $uid }} .rj-lb-a360-script {
                text-align: left;
                font-size: clamp(42px, 12vw, 76px);
            }

            #{{ $uid }} .rj-lb-a360-shell-wrap {
                padding: 0 clamp(12px, 3vw, 24px) clamp(32px, 5vw, 56px);
            }

            #{{ $uid }} .rj-lb-a360-shell {
                border-radius: 16px;
            }

            #{{ $uid }} .rj-lb-a360-stage {
                border-radius: 16px;
            }
        }

        @media (max-width: 640px) {
            #{{ $uid }} .rj-lb-a360-shell {
                height: calc(var(--t360-h, 560px) * 0.72);
                min-height: 280px;
            }

            #{{ $uid }} .rj-lb-a360-label {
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

            var frames = shell.querySelectorAll('.rj-lb-a360-frame');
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