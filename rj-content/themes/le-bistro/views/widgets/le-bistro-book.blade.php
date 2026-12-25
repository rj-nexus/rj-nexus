@php
    $uid = 'lbbk_' . substr(md5(uniqid('', true)), 0, 8);

    $showHero    = filter_var($settings['show_hero'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $scriptTitle = trim((string) ($settings['script_title'] ?? 'Book a Table'));
    $leftHeading = trim((string) ($settings['left_heading'] ?? "Reserve your table\nat the door of\nIcherisheher"));
    $rightIntro  = trim((string) ($settings['right_intro'] ?? "Whether it is a quiet breakfast or a warm evening dinner, reserve your spot in the heart of Icherisheher. Choose your date, time and table area below."));
    $leftLines   = preg_split('/\r\n|\r|\n/', $leftHeading, -1, PREG_SPLIT_NO_EMPTY) ?: [];

    $bgColor     = $settings['bg_color'] ?? '#faf6f0';
    $textColor   = $settings['text_color'] ?? '#2d2418';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';
    $cardBg      = $settings['card_bg'] ?? '#fffdf7';
    $cardBorder  = $settings['card_border'] ?? '#e8dcc4';
    $sketchColor = $settings['sketch_color'] ?? '#e8d5c4';

    $showLiveBoard = filter_var($settings['show_live_board'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $liveTitle     = trim((string) ($settings['live_title'] ?? 'Live Reservations'));
    $liveSubtitle  = trim((string) ($settings['live_subtitle'] ?? 'Today’s table availability'));

    $times    = $times ?? [];
    $zones    = $zones ?? [];
    $liveSlots = $liveSlots ?? [];
    $maxGuests = $maxGuests ?? 10;
    $phone     = $phone ?? '+994 12 000 00 00';
    $phoneClean = $phoneClean ?? preg_replace('/[^0-9+]/', '', $phone);
    $whatsappClean = $whatsappClean ?? '';
    $email     = $email ?? 'reservation@example.com';

    $defaultTime = !empty($times) ? $times[0] : '';
    $defaultZone = !empty($zones) ? $zones[0] : '';
@endphp

<section class="rj-lb-bk" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --bk-accent: {{ $accentColor }}; --bk-card: {{ $cardBg }}; --bk-border: {{ $cardBorder }}; --bk-sketch: {{ $sketchColor }};">
    @if($showHero)
        <div class="rj-lb-bk-hero">
            <svg class="rj-lb-bk-sketch" viewBox="0 0 1600 760" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <g stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M0 0 L520 160 L1080 160 L1600 0" />
                    <path d="M520 160 L520 760" />
                    <path d="M1080 160 L1080 760" />
                    <path d="M40 240 L520 240" />
                    <path d="M1080 240 L1560 240" />
                    <path d="M40 320 L520 320" />
                    <path d="M1080 320 L1560 320" />
                    <path d="M40 400 L520 400" />
                    <path d="M1080 400 L1560 400" />
                    <path d="M40 480 L520 480" />
                    <path d="M1080 480 L1560 480" />
                    <path d="M40 560 L520 560" />
                    <path d="M1080 560 L1560 560" />
                    <path d="M40 640 L520 640" />
                    <path d="M1080 640 L1560 640" />

                    <path d="M620 760 L620 320 L780 280 L780 760" />
                    <path d="M640 360 L640 760" />
                    <path d="M760 330 L760 760" />
                    <path d="M620 320 L780 280" />

                    <path d="M660 400 L660 760 L740 760 L740 380 Z" />

                    <path d="M640 240 L820 210 L840 270 L660 300 Z" />
                    <path d="M665 252 L800 232" />
                    <path d="M675 265 L810 245" />
                    <path d="M685 278 L820 258" />

                    <path d="M780 520 L1080 470 L1120 560 L820 610 Z" />
                    <path d="M790 525 L1085 476" />
                    <path d="M810 595 L1110 545" />
                    <path d="M820 610 L1120 560 L1140 620 L840 670 Z" />
                    <path d="M850 640 L1090 600" />

                    <path d="M950 535 L1020 523 L1030 555 L960 567 Z" />
                    <path d="M960 545 L1015 535" />
                    <path d="M970 555 L1020 546" />
                    <path d="M905 568 L1030 548" />
                    <path d="M1020 525 L1050 590 L1085 583 L1055 518 Z" />
                    <path d="M1030 535 L1060 600" />
                    <path d="M1045 530 L1075 595" />

                    <path d="M870 552 C878 542, 894 542, 902 552 C908 560, 904 568, 892 568 C880 568, 864 560, 870 552 Z" />
                    <path d="M888 552 C894 546, 906 548, 910 556 C912 562, 906 566, 898 566" />
                    <path d="M900 568 L918 568" />

                    <path d="M790 760 L820 610" />
                    <path d="M1090 760 L1120 560" />

                    <path d="M100 200 L100 760" />
                    <path d="M140 200 L140 760" />
                    <path d="M180 200 L180 760" />
                    <path d="M1420 200 L1420 760" />
                    <path d="M1460 200 L1460 760" />
                    <path d="M1500 200 L1500 760" />

                    <path d="M120 360 L126 380 L146 386 L126 392 L120 412 L114 392 L94 386 L114 380 Z" />
                    <path d="M1420 540 L1425 555 L1440 560 L1425 565 L1420 580 L1415 565 L1400 560 L1415 555 Z" />
                    <path d="M180 620 L184 632 L196 636 L184 640 L180 652 L176 640 L164 636 L176 632 Z" />
                </g>
            </svg>

            <div class="rj-lb-bk-hero-inner">
                @if($scriptTitle !== '')
                    <div class="rj-lb-bk-script" style="color: {{ $accentColor }};">{{ $scriptTitle }}</div>
                @endif

                <div class="rj-lb-bk-hero-cols">
                    <div class="rj-lb-bk-hero-left">
                        @if(!empty($leftLines))
                            <h2 class="rj-lb-bk-hero-heading">
                                @foreach($leftLines as $line)
                                    <span>{{ $line }}</span>
                                @endforeach
                            </h2>
                        @endif
                    </div>

                    <div class="rj-lb-bk-hero-right">
                        @if($rightIntro !== '')
                            <p class="rj-lb-bk-hero-intro">{{ $rightIntro }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="rj-lb-bk-container">
        <div class="rj-lb-bk-layout {{ $showLiveBoard ? '' : 'rj-lb-bk-single' }}">

            @if($showLiveBoard)
                <aside class="rj-lb-bk-board">
                    <div class="rj-lb-bk-board-head">
                        <div class="rj-lb-bk-board-titles">
                            <span class="rj-lb-bk-live">
                                <span class="rj-lb-bk-live-dot"></span>
                                {{ __('Live') }}
                            </span>
                            <h3 class="rj-lb-bk-board-title">{{ $liveTitle }}</h3>
                            @if($liveSubtitle !== '')
                                <p class="rj-lb-bk-board-sub">{{ $liveSubtitle }}</p>
                            @endif
                        </div>
                        <div class="rj-lb-bk-clock" data-lb-clock>--:--</div>
                    </div>

                    <div class="rj-lb-bk-slots">
                        @forelse($liveSlots as $slot)
                            @php
                                $statusLower = mb_strtolower($slot['status']);
                                $stateClass = 'rj-slot-open';
                                if (str_contains($statusLower, 'last') || str_contains($statusLower, 'full') || str_contains($statusLower, 'sold')) {
                                    $stateClass = str_contains($statusLower, 'almost') ? 'rj-slot-warn' : 'rj-slot-hot';
                                } elseif (str_contains($statusLower, 'left') || str_contains($statusLower, 'few') || str_contains($statusLower, 'limited')) {
                                    $stateClass = 'rj-slot-warn';
                                }
                            @endphp
                            <button type="button"
                                    class="rj-lb-bk-slot {{ $stateClass }}"
                                    data-slot-time="{{ $slot['time'] }}">
                                <span class="rj-lb-bk-slot-time">{{ $slot['time'] }}</span>
                                <span class="rj-lb-bk-slot-status">{{ $slot['status'] }}</span>
                                <span class="rj-lb-bk-slot-dot"></span>
                            </button>
                        @empty
                            <div class="rj-lb-bk-slot-empty">{{ __('No live slots configured.') }}</div>
                        @endforelse
                    </div>

                    <div class="rj-lb-bk-board-foot">
                        <div class="rj-lb-bk-foot-item">
                            <span class="rj-lb-bk-foot-label">{{ __('Direct Call') }}</span>
                            <a href="tel:{{ $phoneClean }}" class="rj-lb-bk-foot-val">{{ $phone }}</a>
                        </div>
                        @if($whatsappClean)
                            <div class="rj-lb-bk-foot-item">
                                <span class="rj-lb-bk-foot-label">{{ __('WhatsApp') }}</span>
                                <a href="https://wa.me/{{ $whatsappClean }}" target="_blank" rel="noopener noreferrer" class="rj-lb-bk-foot-val">{{ $settings['whatsapp_number'] ?? $whatsappClean }}</a>
                            </div>
                        @endif
                    </div>
                </aside>
            @endif

            <div class="rj-lb-bk-panel">
                <div class="rj-lb-bk-form-head">
                    <h3 class="rj-lb-bk-form-title">{{ __('Reservation Details') }}</h3>
                    <p class="rj-lb-bk-form-sub">{{ __('Select your preferred date, time, party size and seating zone.') }}</p>
                </div>

                <div class="rj-lb-bk-grid">
                    <div class="rj-lb-bk-field">
                        <label class="rj-lb-bk-label" for="{{ $uid }}-date">{{ __('Date') }}</label>
                        <input type="date" id="{{ $uid }}-date" class="rj-lb-bk-input" data-lb-date value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                    </div>

                    <div class="rj-lb-bk-field">
                        <label class="rj-lb-bk-label" for="{{ $uid }}-guests">{{ __('Guests') }}</label>
                        <select id="{{ $uid }}-guests" class="rj-lb-bk-input" data-lb-guests>
                            @for($i = 1; $i <= $maxGuests; $i++)
                                <option value="{{ $i }}" {{ $i === 2 ? 'selected' : '' }}>{{ $i }} {{ $i === 1 ? __('Guest') : __('Guests') }}</option>
                            @endfor
                        </select>
                    </div>

                    @if(!empty($times))
                        <div class="rj-lb-bk-field rj-lb-bk-field-full">
                            <label class="rj-lb-bk-label">{{ __('Time') }}</label>
                            <div class="rj-lb-bk-chips" data-lb-times>
                                @foreach($times as $t)
                                    <button type="button"
                                            class="rj-lb-bk-chip {{ $t === $defaultTime ? 'is-active' : '' }}"
                                            data-time="{{ $t }}">{{ $t }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($zones))
                        <div class="rj-lb-bk-field rj-lb-bk-field-full">
                            <label class="rj-lb-bk-label">{{ __('Seating Zone') }}</label>
                            <div class="rj-lb-bk-chips" data-lb-zones>
                                @foreach($zones as $z)
                                    <button type="button"
                                            class="rj-lb-bk-chip {{ $z === $defaultZone ? 'is-active' : '' }}"
                                            data-zone="{{ $z }}">{{ $z }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="rj-lb-bk-summary">
                    <div class="rj-lb-bk-summary-row">
                        <span class="rj-lb-bk-summary-label">{{ __('Selected') }}</span>
                        <span class="rj-lb-bk-summary-val" data-lb-summary></span>
                    </div>
                </div>

                <div class="rj-lb-bk-actions">
                    @if($whatsappClean)
                        <a href="https://wa.me/{{ $whatsappClean }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="rj-lb-bk-btn rj-lb-bk-btn-primary"
                           data-lb-wa>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4-.84L3 20l1.3-3.9A7.5 7.5 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <span>{{ __('Book via WhatsApp') }}</span>
                        </a>
                    @endif

                    <a href="tel:{{ $phoneClean }}" class="rj-lb-bk-btn rj-lb-bk-btn-ghost">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.28a1 1 0 01.95.68l1.2 3.6a1 1 0 01-.27 1.02l-1.5 1.5a14.5 14.5 0 006.54 6.54l1.5-1.5a1 1 0 011.02-.27l3.6 1.2a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ __('Call Us') }}</span>
                    </a>

                    <a href="mailto:{{ $email }}" class="rj-lb-bk-btn rj-lb-bk-btn-ghost" data-lb-mail>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ __('Email Request') }}</span>
                    </a>
                </div>

                <p class="rj-lb-bk-note">{{ __('Your reservation details will be pre-filled automatically in the selected channel.') }}</p>
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@1,700;1,900&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-bk {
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

        #{{ $uid }} .rj-lb-bk-hero {
            position: relative;
            width: 100%;
            padding: clamp(64px, 9vw, 140px) clamp(20px, 5vw, 64px) clamp(48px, 6vw, 96px);
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-bk-sketch {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            color: var(--bk-sketch);
            opacity: 0.75;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-bk-hero-inner {
            position: relative;
            z-index: 1;
            max-width: 1320px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-bk-script {
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(64px, 11vw, 176px);
            line-height: 0.95;
            letter-spacing: 0.01em;
            text-align: center;
            margin: 0 0 clamp(16px, 2.4vw, 32px);
            position: relative;
            z-index: 2;
        }

        #{{ $uid }} .rj-lb-bk-hero-cols {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: clamp(24px, 5vw, 72px);
            align-items: start;
            position: relative;
            z-index: 2;
            margin-top: clamp(-32px, -3vw, -16px);
        }

        #{{ $uid }} .rj-lb-bk-hero-left {
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-bk-hero-heading {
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

        #{{ $uid }} .rj-lb-bk-hero-heading span {
            display: block;
        }

        #{{ $uid }} .rj-lb-bk-hero-right {
            padding-top: clamp(4px, 1.4vw, 16px);
            max-width: 560px;
        }

        #{{ $uid }} .rj-lb-bk-hero-intro {
            margin: 0;
            font-size: clamp(14px, 1.15vw, 17px);
            line-height: 1.68;
            color: {{ $textColor }};
            opacity: 0.88;
        }

        #{{ $uid }} .rj-lb-bk-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 clamp(20px, 5vw, 64px) clamp(56px, 8vw, 120px);
        }

        #{{ $uid }} .rj-lb-bk-layout {
            display: grid;
            grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.15fr);
            gap: clamp(22px, 3vw, 36px);
            align-items: start;
        }

        #{{ $uid }} .rj-lb-bk-single {
            grid-template-columns: minmax(0, 1fr);
            max-width: 760px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-bk-board {
            position: relative;
            padding: clamp(22px, 2.6vw, 30px);
            border-radius: 20px;
            background: var(--bk-card);
            border: 1px solid var(--bk-border);
            box-shadow: 0 16px 36px rgba(45, 36, 24, 0.07);
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-bk-board::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--bk-accent), transparent);
        }

        #{{ $uid }} .rj-lb-bk-board-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        #{{ $uid }} .rj-lb-bk-live {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--bk-accent);
            margin-bottom: 6px;
        }

        #{{ $uid }} .rj-lb-bk-live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--bk-accent);
            box-shadow: 0 0 0 0 rgba(176, 92, 58, 0.5);
            animation: lbBkPulse 1.8s ease-out infinite;
        }

        #{{ $uid }} .rj-lb-bk-board-title {
            margin: 0;
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-weight: 700;
            font-size: clamp(20px, 2vw, 26px);
            line-height: 1.2;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-bk-board-sub {
            margin: 4px 0 0;
            font-size: 13px;
            color: {{ $textColor }};
            opacity: 0.7;
        }

        #{{ $uid }} .rj-lb-bk-clock {
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(176, 92, 58, 0.08);
            border: 1px solid rgba(176, 92, 58, 0.18);
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 12px;
            font-weight: 600;
            color: var(--bk-accent);
            white-space: nowrap;
        }

        #{{ $uid }} .rj-lb-bk-slots {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        #{{ $uid }} .rj-lb-bk-slot {
            display: grid;
            grid-template-columns: 64px 1fr auto;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid var(--bk-border);
            background: rgba(255, 255, 255, 0.65);
            color: {{ $textColor }};
            text-align: left;
            cursor: pointer;
            font: inherit;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-bk-slot:hover {
            transform: translateX(3px);
            border-color: var(--bk-accent);
            background: #ffffff;
            box-shadow: 0 8px 18px rgba(45, 36, 24, 0.06);
        }

        #{{ $uid }} .rj-lb-bk-slot.is-selected {
            border-color: var(--bk-accent);
            background: rgba(176, 92, 58, 0.08);
            box-shadow: inset 0 0 0 1px var(--bk-accent);
        }

        #{{ $uid }} .rj-lb-bk-slot-time {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 14px;
            font-weight: 700;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-bk-slot-status {
            font-size: 12.5px;
            font-weight: 500;
            color: {{ $textColor }};
            opacity: 0.78;
        }

        #{{ $uid }} .rj-lb-bk-slot-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #2f9e44;
            box-shadow: 0 0 0 3px rgba(47, 158, 68, 0.18);
        }

        #{{ $uid }} .rj-slot-warn .rj-lb-bk-slot-dot {
            background: #d97706;
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.18);
        }

        #{{ $uid }} .rj-slot-hot .rj-lb-bk-slot-dot {
            background: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.18);
        }

        #{{ $uid }} .rj-lb-bk-slot::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: -50%;
            width: 35%;
            background: linear-gradient(100deg, transparent, rgba(176, 92, 58, 0.08), transparent);
            transform: skewX(-15deg);
            animation: lbBkScan 6s ease-in-out infinite;
            pointer-events: none;
        }

        #{{ $uid }} .rj-lb-bk-slot-empty {
            padding: 18px;
            border-radius: 12px;
            border: 1px dashed var(--bk-border);
            font-size: 13px;
            color: {{ $textColor }};
            opacity: 0.65;
            text-align: center;
        }

        #{{ $uid }} .rj-lb-bk-board-foot {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid var(--bk-border);
        }

        #{{ $uid }} .rj-lb-bk-foot-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-bk-foot-label {
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: {{ $textColor }};
            opacity: 0.55;
        }

        #{{ $uid }} .rj-lb-bk-foot-val {
            font-size: 13px;
            font-weight: 600;
            color: var(--bk-accent);
            text-decoration: none;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        #{{ $uid }} .rj-lb-bk-foot-val:hover {
            text-decoration: underline;
        }

        #{{ $uid }} .rj-lb-bk-panel {
            position: relative;
            padding: clamp(24px, 3vw, 34px);
            border-radius: 22px;
            background: var(--bk-card);
            border: 1px solid var(--bk-border);
            box-shadow: 0 20px 44px rgba(45, 36, 24, 0.08);
        }

        #{{ $uid }} .rj-lb-bk-form-head {
            margin-bottom: 20px;
        }

        #{{ $uid }} .rj-lb-bk-form-title {
            margin: 0 0 6px;
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-weight: 700;
            font-size: clamp(22px, 2.2vw, 28px);
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-bk-form-sub {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.55;
            color: {{ $textColor }};
            opacity: 0.75;
        }

        #{{ $uid }} .rj-lb-bk-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        #{{ $uid }} .rj-lb-bk-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-bk-field-full {
            grid-column: 1 / -1;
        }

        #{{ $uid }} .rj-lb-bk-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: {{ $textColor }};
            opacity: 0.65;
        }

        #{{ $uid }} .rj-lb-bk-input {
            width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid var(--bk-border);
            background: #ffffff;
            color: {{ $textColor }};
            font: inherit;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        #{{ $uid }} .rj-lb-bk-input:focus {
            border-color: var(--bk-accent);
            box-shadow: 0 0 0 3px rgba(176, 92, 58, 0.14);
        }

        #{{ $uid }} .rj-lb-bk-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        #{{ $uid }} .rj-lb-bk-chip {
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid var(--bk-border);
            background: #ffffff;
            color: {{ $textColor }};
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        #{{ $uid }} .rj-lb-bk-chip:hover {
            border-color: var(--bk-accent);
            transform: translateY(-1px);
        }

        #{{ $uid }} .rj-lb-bk-chip.is-active {
            background: var(--bk-accent);
            border-color: var(--bk-accent);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(176, 92, 58, 0.26);
        }

        #{{ $uid }} .rj-lb-bk-summary {
            margin-top: 18px;
            padding: 12px 16px;
            border-radius: 12px;
            background: rgba(176, 92, 58, 0.07);
            border: 1px solid rgba(176, 92, 58, 0.18);
        }

        #{{ $uid }} .rj-lb-bk-summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        #{{ $uid }} .rj-lb-bk-summary-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--bk-accent);
        }

        #{{ $uid }} .rj-lb-bk-summary-val {
            font-size: 13.5px;
            font-weight: 600;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-bk-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        #{{ $uid }} .rj-lb-bk-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 999px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.22s ease, box-shadow 0.22s ease, background 0.22s ease, border-color 0.22s ease;
        }

        #{{ $uid }} .rj-lb-bk-btn svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        #{{ $uid }} .rj-lb-bk-btn-primary {
            background: var(--bk-accent);
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(176, 92, 58, 0.26);
            flex: 1 1 auto;
        }

        #{{ $uid }} .rj-lb-bk-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(176, 92, 58, 0.34);
        }

        #{{ $uid }} .rj-lb-bk-btn-ghost {
            background: #ffffff;
            color: {{ $textColor }};
            border: 1px solid var(--bk-border);
        }

        #{{ $uid }} .rj-lb-bk-btn-ghost:hover {
            border-color: var(--bk-accent);
            color: var(--bk-accent);
            transform: translateY(-2px);
        }

        #{{ $uid }} .rj-lb-bk-note {
            margin: 14px 0 0;
            font-size: 12px;
            color: {{ $textColor }};
            opacity: 0.6;
        }

        @keyframes lbBkPulse {
            0% { box-shadow: 0 0 0 0 rgba(176, 92, 58, 0.55); }
            70% { box-shadow: 0 0 0 8px rgba(176, 92, 58, 0); }
            100% { box-shadow: 0 0 0 0 rgba(176, 92, 58, 0); }
        }

        @keyframes lbBkScan {
            0%, 65% { left: -50%; }
            100% { left: 140%; }
        }

        @media (max-width: 960px) {
            #{{ $uid }} .rj-lb-bk-hero-cols {
                grid-template-columns: 1fr;
                gap: 18px;
                margin-top: 0;
            }

            #{{ $uid }} .rj-lb-bk-hero-right {
                max-width: none;
                padding-top: 0;
            }

            #{{ $uid }} .rj-lb-bk-script {
                font-size: clamp(52px, 15vw, 110px);
            }

            #{{ $uid }} .rj-lb-bk-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            #{{ $uid }} .rj-lb-bk-grid {
                grid-template-columns: 1fr;
            }

            #{{ $uid }} .rj-lb-bk-board-foot {
                grid-template-columns: 1fr;
            }

            #{{ $uid }} .rj-lb-bk-btn {
                width: 100%;
            }

            #{{ $uid }} .rj-lb-bk-slot {
                grid-template-columns: 56px 1fr auto;
                padding: 10px 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} *,
            #{{ $uid }} *::before,
            #{{ $uid }} *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>

    <script>
        (function () {
            var root = document.getElementById('{{ $uid }}');
            if (!root) return;

            var dateEl   = root.querySelector('[data-lb-date]');
            var guestsEl = root.querySelector('[data-lb-guests]');
            var summary  = root.querySelector('[data-lb-summary]');
            var waEl     = root.querySelector('[data-lb-wa]');
            var mailEl   = root.querySelector('[data-lb-mail]');
            var clockEl  = root.querySelector('[data-lb-clock]');
            var slots    = Array.prototype.slice.call(root.querySelectorAll('[data-slot-time]'));
            var timeBtns = Array.prototype.slice.call(root.querySelectorAll('[data-lb-times] [data-time]'));
            var zoneBtns = Array.prototype.slice.call(root.querySelectorAll('[data-lb-zones] [data-zone]'));

            var state = {
                date: dateEl ? dateEl.value : '',
                guests: guestsEl ? guestsEl.value : '2',
                time: timeBtns.length ? (timeBtns.find(function (b) { return b.classList.contains('is-active'); }) || timeBtns[0]).getAttribute('data-time') : '',
                zone: zoneBtns.length ? (zoneBtns.find(function (b) { return b.classList.contains('is-active'); }) || zoneBtns[0]).getAttribute('data-zone') : ''
            };

            function updateClock() {
                if (!clockEl) return;
                var now = new Date();
                var h = String(now.getHours()).padStart(2, '0');
                var m = String(now.getMinutes()).padStart(2, '0');
                clockEl.textContent = h + ':' + m;
            }

            function formatDate(iso) {
                if (!iso) return '';
                var p = iso.split('-');
                if (p.length !== 3) return iso;
                return p[2] + '.' + p[1] + '.' + p[0];
            }

            function update() {
                var parts = [];
                if (state.date) parts.push(formatDate(state.date));
                if (state.time) parts.push(state.time);
                if (state.guests) parts.push(state.guests + ' ' + (state.guests === '1' ? @js(__('Guest')) : @js(__('Guests'))));
                if (state.zone) parts.push(state.zone);

                if (summary) summary.textContent = parts.join(' · ');

                var text = @js(__('Table Reservation Request')) + ': ' + parts.join(', ');

                if (waEl) {
                    var base = waEl.getAttribute('data-base') || waEl.href.split('?')[0];
                    waEl.setAttribute('data-base', base);
                    waEl.href = base + '?text=' + encodeURIComponent(text);
                }

                if (mailEl) {
                    var mailBase = mailEl.getAttribute('data-base') || mailEl.getAttribute('href').split('?')[0];
                    mailEl.setAttribute('data-base', mailBase);
                    var subject = encodeURIComponent(@js(__('Table Reservation Request')));
                    var body = encodeURIComponent(text);
                    mailEl.href = mailBase + '?subject=' + subject + '&body=' + body;
                }

                timeBtns.forEach(function (btn) {
                    btn.classList.toggle('is-active', btn.getAttribute('data-time') === state.time);
                });

                zoneBtns.forEach(function (btn) {
                    btn.classList.toggle('is-active', btn.getAttribute('data-zone') === state.zone);
                });

                slots.forEach(function (btn) {
                    btn.classList.toggle('is-selected', btn.getAttribute('data-slot-time') === state.time);
                });
            }

            if (dateEl) {
                dateEl.addEventListener('change', function () {
                    state.date = dateEl.value;
                    update();
                });
            }

            if (guestsEl) {
                guestsEl.addEventListener('change', function () {
                    state.guests = guestsEl.value;
                    update();
                });
            }

            timeBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    state.time = btn.getAttribute('data-time');
                    update();
                });
            });

            zoneBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    state.zone = btn.getAttribute('data-zone');
                    update();
                });
            });

            slots.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var t = btn.getAttribute('data-slot-time');
                    if (!t) return;
                    var match = timeBtns.find(function (b) { return b.getAttribute('data-time') === t; });
                    if (match) {
                        state.time = t;
                    } else {
                        state.time = t;
                    }
                    update();
                });
            });

            updateClock();
            setInterval(updateClock, 30000);
            update();
        })();
    </script>
</section>