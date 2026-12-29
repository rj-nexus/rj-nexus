@php
    $uid = 'lbots_' . substr(md5(uniqid('', true)), 0, 8);

    $topScript   = trim((string) ($settings['top_script'] ?? 'Icherisheher'));
    $topLabel    = trim((string) ($settings['top_label'] ?? 'THE CULINARY JOURNEY'));
    $topHeading  = trim((string) ($settings['top_heading'] ?? "As a bridge\nbetween two worlds"));
    $topBody     = trim((string) ($settings['top_body'] ?? ''));

    $bottomLabel = trim((string) ($settings['bottom_label'] ?? 'THE AMBIENCE'));
    $bottomBody  = trim((string) ($settings['bottom_body'] ?? ''));

    $bgColor     = $settings['bg_color'] ?? '#faf6f0';
    $boxColor    = $settings['box_color'] ?? '#b85c38';
    $textColor   = $settings['text_color'] ?? '#2d2418';
    $scriptColor = $settings['script_color'] ?? '#b05c3a';
    $sketchColor = $settings['sketch_color'] ?? '#e8d5c4';

    $topLines = preg_split('/\r\n|\r|\n/', $topHeading, -1, PREG_SPLIT_NO_EMPTY) ?: [];

    $renderParagraphs = function (string $text): string {
        if ($text === '') return '';
        $paragraphs = preg_split('/\n\s*\n/', $text);
        $out = [];
        foreach ($paragraphs as $para) {
            $lines = preg_split('/\r\n|\r|\n/', trim($para));
            $parts = [];
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') continue;
                $words = preg_split('/\s+/u', $line, -1, PREG_SPLIT_NO_EMPTY) ?: [];
                if (count($words) <= 4 && !preg_match('/^[—\-–]/u', $line) && !preg_match('/[.,!?;:]$/u', $line)) {
                    $parts[] = '<span class="rj-lb-ots-em">' . e($line) . '</span>';
                } else {
                    $parts[] = e($line);
                }
            }
            if (!empty($parts)) {
                $out[] = '<p>' . implode(' ', $parts) . '</p>';
            }
        }
        return implode('', $out);
    };
@endphp

<section class="rj-lb-ots" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --ots-box: {{ $boxColor }}; --ots-script: {{ $scriptColor }}; --ots-sketch: {{ $sketchColor }};">
    <div class="rj-lb-ots-top">
        <svg class="rj-lb-ots-bg-sketch" viewBox="0 0 1600 620" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <g stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M60 620V340L95 300L130 340V620" />
                <path d="M95 300V240L115 215L135 240V300" />
                <path d="M115 175V230" />
                <path d="M105 200H125M105 215H125" />
                <path d="M95 240L80 268H150L135 240" />
                <path d="M75 350H115V395H75V350ZM75 420H115V465H75V420Z" />
                <path d="M88 362H102V382H88V362ZM88 432H102V452H88V432Z" />
                <path d="M130 620V400L175 370L220 400V620" />
                <path d="M145 430H205V470H145V430Z" />
                <path d="M145 495H205V535H145V495Z" />
                <path d="M160 445H190V455H160V445Z" />
                <path d="M160 510H190V520H160V510Z" />
                <path d="M220 620V460L260 435V620" />
                <path d="M245 500H285V540H245V500Z" />
                <path d="M250 550H280V620H250V550Z" />
                <path d="M20 620H310" />
                <path d="M25 620C45 595, 85 595, 105 620" />
                <path d="M185 620C210 592, 250 592, 275 620" />

                <path d="M340 620C360 580, 410 570, 455 585C495 598, 525 610, 545 620" />
                <path d="M365 620C385 592, 420 585, 450 595C475 603, 495 613, 510 620" />
                <path d="M440 582L440 545M462 586L478 552M415 576L400 542M488 595L515 572" />
                <path d="M390 550C410 528, 452 524, 478 540C492 548, 506 564, 516 582" />

                <path d="M590 620V420L630 390L670 420V620" />
                <path d="M605 450H655V485H605V450Z" />
                <path d="M605 505H655V540H605V505Z" />
                <path d="M640 620V560H665V620" />
                <path d="M570 620V500L595 480V620" />

                <path d="M1320 620V310L1390 240L1460 310V620" />
                <path d="M1390 240V175" />
                <path d="M1375 265H1405" />
                <path d="M1390 175L1378 195H1402L1390 175Z" />
                <path d="M1340 350H1430V405H1340V350Z" />
                <path d="M1340 430H1430V485H1340V430Z" />
                <path d="M1360 370H1410V388H1360V370Z" />
                <path d="M1360 450H1410V468H1360V450Z" />
                <path d="M1460 620V400L1510 365L1560 400V620" />
                <path d="M1480 435H1540V480H1480V435Z" />
                <path d="M1480 500H1540V545H1480V500Z" />
                <path d="M1220 620V450L1270 415V620" />
                <path d="M1240 490H1300V540H1240V490Z" />

                <path d="M980 420C1000 390, 1040 385, 1065 400C1080 410, 1095 425, 1105 445" />
                <path d="M1020 415V375M1048 412L1062 380M1000 410L986 380M1072 425L1098 405" />
                <path d="M1015 360C1035 340, 1072 336, 1098 352C1112 360, 1126 376, 1136 394" />
                <path d="M1090 415H1265" />
                <path d="M1090 425H1265" />
                <path d="M1120 415V395H1150V415" />
                <path d="M1190 415V390H1225V415" />
                <path d="M1110 425V465H1145V425" />
                <path d="M1185 425V465H1220V425" />

                <path d="M1440 490C1450 460, 1455 430, 1460 400" />
                <path d="M1490 500C1500 470, 1505 440, 1510 410" />
                <path d="M1430 490V545M1490 500V555M1540 520V575" />
                <path d="M1465 330C1485 315, 1515 315, 1535 330" />
                <path d="M1480 340C1495 350, 1515 350, 1530 340" />
                <path d="M1500 355V510" />
                <path d="M1520 360V500" />

                <path d="M920 620C940 585, 980 575, 1020 585" />
                <path d="M1120 620C1145 595, 1180 595, 1205 620" />
                <path d="M340 620H760" />
            </g>
        </svg>

        <div class="rj-lb-ots-top-inner">
            <div class="rj-lb-ots-top-label">{{ $topLabel }}</div>

            @if($topScript !== '')
                <div class="rj-lb-ots-top-script" aria-hidden="true">{{ $topScript }}</div>
            @endif

            <div class="rj-lb-ots-top-grid">
                <div class="rj-lb-ots-top-left">
                    @if(!empty($topLines))
                        <h2 class="rj-lb-ots-heading">
                            @foreach($topLines as $line)
                                <span>{{ $line }}</span>
                            @endforeach
                        </h2>
                    @endif
                </div>
                <div class="rj-lb-ots-top-right">
                    {!! $renderParagraphs($topBody) !!}
                </div>
            </div>
        </div>
    </div>

    <div class="rj-lb-ots-bottom-wrap">
        <div class="rj-lb-ots-bottom">
            <div class="rj-lb-ots-bottom-art" aria-hidden="true">
                <svg viewBox="0 0 620 520" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                    <g stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M40 90V320C40 350, 65 370, 100 370H230V90" />
                        <path d="M40 120H230M40 150H230" />
                        <path d="M65 60V90M95 40V90M125 55V90M155 35V90M185 60V90" />
                        <path d="M60 120L85 95L110 120M135 120L160 95L185 120" />
                        <path d="M70 170H110V220H70V170ZM130 170H170V220H130V170Z" />
                        <path d="M85 185H95V205H85V185ZM145 185H155V205H145V185Z" />
                        <path d="M75 250H115V310H75V250ZM135 250H175V310H135V250Z" />
                        <path d="M85 265H105V295H85V265ZM145 265H165V295H145V265Z" />
                        <path d="M55 370V520M215 370V520" />

                        <path d="M135 520V410C135 370, 195 370, 195 410V520" />
                        <path d="M110 390C110 340, 145 310, 175 305C210 310, 235 340, 235 390" />
                        <path d="M120 385C120 348, 148 325, 172 320C200 325, 222 348, 222 385" />
                        <path d="M145 305V280M175 302V275M205 310V285" />

                        <path d="M235 520C250 460, 290 430, 340 435C385 440, 420 475, 435 520" />
                        <path d="M260 520C275 475, 305 455, 345 460C380 465, 405 490, 415 520" />
                        <path d="M345 460V430M370 468V438M385 482L410 460" />

                        <path d="M280 260C300 230, 350 225, 380 245C400 258, 415 275, 425 300" />
                        <path d="M320 250V210M355 248L370 215M300 246L285 215M385 262L415 240" />
                        <path d="M315 190C340 168, 385 165, 415 185C432 196, 448 215, 460 238" />
                        <path d="M440 265H560" />
                        <path d="M440 278H560" />
                        <path d="M445 278V340M455 278V340" />
                        <path d="M545 278V340M555 278V340" />
                        <path d="M448 240V265M452 245H470V265H452" />

                        <path d="M465 390H590V520H465V390Z" />
                        <path d="M475 405H515V445H475V405Z" />
                        <path d="M535 405H575V445H535V405Z" />
                        <path d="M485 420H505V430H485V420Z" />
                        <path d="M545 420H565V430H545V420Z" />
                        <path d="M495 465H555V520H495V465Z" />

                        <path d="M310 340V380H340V340" />
                        <path d="M315 355H335M325 340V380" />
                        <path d="M325 305V330" />
                        <path d="M410 350C430 340, 455 340, 470 350" />
                        <path d="M425 360H455V390H425V360Z" />

                        <path d="M360 120H440V160H360V120Z" />
                        <path d="M370 130H430V142H370V130Z" />
                        <path d="M380 145H420" />
                        <path d="M400 160V185" />

                        <path d="M250 520H600" />
                        <path d="M45 520H220" />
                        <path d="M510 330H580M510 340H580" />
                        <path d="M475 315H565" />
                        <path d="M490 325C495 300, 515 290, 535 295C550 298, 560 312, 565 330" />
                        <path d="M505 295V275M525 292V272M545 300V280" />
                        <path d="M535 210H585V260H535V210Z" />
                        <path d="M550 225H570V245H550V225Z" />
                        <path d="M510 190L560 150L610 190" />
                        <path d="M560 150V110" />
                        <path d="M555 125H565" />
                    </g>
                </svg>
            </div>

            <div class="rj-lb-ots-bottom-content">
                @if($bottomLabel !== '')
                    <div class="rj-lb-ots-bottom-label">{{ $bottomLabel }}</div>
                @endif
                <div class="rj-lb-ots-bottom-text">
                    {!! $renderParagraphs($bottomBody) !!}
                </div>
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@1,700;1,900&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-ots {
            position: relative;
            width: 100%;
            overflow: hidden;
            box-sizing: border-box;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
            padding-bottom: clamp(48px, 6vw, 96px);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-ots-top {
            position: relative;
            width: 100%;
            padding: clamp(56px, 7vw, 110px) clamp(20px, 5vw, 64px) clamp(80px, 10vw, 140px);
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-ots-bg-sketch {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            color: var(--ots-sketch);
            opacity: 0.75;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-ots-top-inner {
            position: relative;
            z-index: 1;
            max-width: 1320px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-ots-top-label {
            display: inline-block;
            font-size: clamp(11px, 0.9vw, 13px);
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--ots-script);
            margin-bottom: clamp(12px, 1.5vw, 20px);
            padding-bottom: 6px;
            border-bottom: 1.5px solid var(--ots-script);
        }

        #{{ $uid }} .rj-lb-ots-top-script {
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(64px, 11vw, 176px);
            line-height: 0.92;
            color: var(--ots-script);
            opacity: 0.85;
            margin: clamp(-12px, -1.5vw, -6px) 0 clamp(10px, 2vw, 24px);
            pointer-events: none;
            user-select: none;
        }

        #{{ $uid }} .rj-lb-ots-top-grid {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: clamp(24px, 5vw, 72px);
            align-items: start;
        }

        #{{ $uid }} .rj-lb-ots-heading {
            margin: 0;
            font-family: 'Playfair Display', 'Inter', serif;
            font-style: italic;
            font-weight: 900;
            font-size: clamp(28px, 3.6vw, 54px);
            line-height: 1.14;
            letter-spacing: -0.015em;
            color: {{ $textColor }};
            display: flex;
            flex-direction: column;
            gap: 0.04em;
        }

        #{{ $uid }} .rj-lb-ots-heading span {
            display: block;
        }

        #{{ $uid }} .rj-lb-ots-top-right {
            max-width: 580px;
            padding-top: clamp(4px, 1vw, 12px);
        }

        #{{ $uid }} .rj-lb-ots-top-right p {
            margin: 0 0 16px;
            font-size: clamp(14px, 1.15vw, 17px);
            line-height: 1.68;
            color: {{ $textColor }};
            opacity: 0.88;
        }

        #{{ $uid }} .rj-lb-ots-top-right p:last-child {
            margin-bottom: 0;
        }

        #{{ $uid }} .rj-lb-ots-em {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 700;
            color: var(--ots-script);
            opacity: 1;
        }

        #{{ $uid }} .rj-lb-ots-bottom-wrap {
            position: relative;
            z-index: 2;
            max-width: 1320px;
            margin: clamp(-56px, -5vw, -32px) auto 0;
            padding: 0 clamp(20px, 5vw, 64px);
        }

        #{{ $uid }} .rj-lb-ots-bottom {
            position: relative;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: 0;
            background-color: var(--ots-box);
            color: #faf6f0;
            border-radius: 0 28px 28px 28px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(45, 36, 24, 0.16);
            min-height: 460px;
        }

        #{{ $uid }} .rj-lb-ots-bottom-art {
            position: relative;
            min-height: 340px;
            color: rgba(250, 246, 240, 0.58);
        }

        #{{ $uid }} .rj-lb-ots-bottom-art svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
        }

        #{{ $uid }} .rj-lb-ots-bottom-content {
            position: relative;
            z-index: 2;
            padding: clamp(32px, 4.5vw, 64px) clamp(24px, 4vw, 56px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: clamp(16px, 2vw, 24px);
        }

        #{{ $uid }} .rj-lb-ots-bottom-label {
            font-size: clamp(11px, 0.9vw, 13px);
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(250, 246, 240, 0.72);
        }

        #{{ $uid }} .rj-lb-ots-bottom-text p {
            margin: 0 0 14px;
            font-size: clamp(14px, 1.15vw, 16.5px);
            line-height: 1.68;
            color: rgba(250, 246, 240, 0.94);
        }

        #{{ $uid }} .rj-lb-ots-bottom-text p:last-child {
            margin-bottom: 0;
        }

        #{{ $uid }} .rj-lb-ots-bottom-text .rj-lb-ots-em {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 700;
            color: #fff;
            font-size: 1.08em;
        }

        @media (max-width: 960px) {
            #{{ $uid }} .rj-lb-ots-top-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            #{{ $uid }} .rj-lb-ots-top-right {
                max-width: none;
                padding-top: 0;
            }

            #{{ $uid }} .rj-lb-ots-top-script {
                font-size: clamp(52px, 15vw, 110px);
            }

            #{{ $uid }} .rj-lb-ots-bottom-wrap {
                margin-top: 0;
            }

            #{{ $uid }} .rj-lb-ots-bottom {
                grid-template-columns: 1fr;
                border-radius: 20px;
            }

            #{{ $uid }} .rj-lb-ots-bottom-art {
                min-height: 240px;
            }

            #{{ $uid }} .rj-lb-ots-bottom-content {
                padding: clamp(24px, 5vw, 40px);
            }
        }
    </style>
</section>