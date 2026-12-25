@php
    $uid = 'lbrtu_' . substr(md5(uniqid('', true)), 0, 8);

    $showHero    = filter_var($settings['show_hero'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $scriptTitle = trim((string) ($settings['script_title'] ?? 'Rate Us'));
    $leftHeading = trim((string) ($settings['left_heading'] ?? "Every review helps us\ngrow stronger at the door of\nIcherisheher"));
    $rightIntro  = trim((string) ($settings['right_intro'] ?? "Your feedback shapes every breakfast we serve. Tell us about your visit to our restaurant in the heart of Icherisheher — what you loved, what could be better. Thank you for being part of our story."));
    $leftLines   = preg_split('/\r\n|\r|\n/', $leftHeading, -1, PREG_SPLIT_NO_EMPTY) ?: [];

    $columns  = (int) ($settings['columns'] ?? 3);
    $columns  = max(2, min(4, $columns));

    $bgColor     = $settings['bg_color'] ?? '#faf6f0';
    $textColor   = $settings['text_color'] ?? '#2d2418';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';
    $cardBg      = $settings['card_bg'] ?? '#fffdf7';
    $cardBorder  = $settings['card_border'] ?? '#e8dcc4';
    $sketchColor = $settings['sketch_color'] ?? '#e8d5c4';

    $icons = [
        'google' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"/></svg>',
        'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/></svg>',
        'tripadvisor' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.006 4.295c-2.67 0-5.338.784-7.645 2.353H0l1.963 2.135a5.997 5.997 0 0 0 4.04 10.43 5.976 5.976 0 0 0 4.075-1.6L12 19.705l1.922-2.09a5.972 5.972 0 0 0 4.072 1.598 6 6 0 0 0 6-5.998 5.982 5.982 0 0 0-1.957-4.432L24 6.648h-4.35a13.573 13.573 0 0 0-7.644-2.353zM12 6.255c1.531 0 3.063.303 4.504.903C13.943 8.138 12 10.43 12 13.1c0-2.671-1.942-4.962-4.504-5.942A11.72 11.72 0 0 1 12 6.256zM6.002 9.157a4.059 4.059 0 1 1 0 8.118 4.059 4.059 0 0 1 0-8.118zm11.992.002a4.057 4.057 0 1 1 .003 8.115 4.057 4.057 0 0 1-.003-8.115zm-11.992 1.93a2.128 2.128 0 0 0 0 4.256 2.128 2.128 0 0 0 0-4.256zm11.992 0a2.128 2.128 0 0 0 0 4.256 2.128 2.128 0 0 0 0-4.256z"/></svg>',
        'yelp' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="m7.6885 15.1415-3.6715.8483c-.3769.0871-.755.183-1.1452.155-.2611-.0188-.5122-.0414-.7606-.213a1.179 1.179 0 0 1-.331-.3594c-.3486-.5519-.3656-1.3661-.3697-2.0004a6.2874 6.2874 0 0 1 .3314-2.0642 1.857 1.857 0 0 1 .1073-.2474 2.3426 2.3426 0 0 1 .1255-.2165 2.4572 2.4572 0 0 1 .1563-.1975 1.1736 1.1736 0 0 1 .399-.2831 1.082 1.082 0 0 1 .4592-.0837c.2355.0016.5139.052.91.1734.0555.0191.1237.0382.1856.0572.3277.1013.7048.2404 1.1499.3987.6863.2404 1.3663.487 2.0463.7397l1.2117.4423c.2217.0807.4363.18.6412.297.174.0984.3273.2298.4512.387a1.217 1.217 0 0 1 .192.4309 1.2205 1.2205 0 0 1-.872 1.4522c-.0468.0151-.0852.0239-.1085.0293l-1.105.2553-.0031-.001zM18.8208 7.565a1.8506 1.8506 0 0 0-.2042-.1754 2.4082 2.4082 0 0 0-.2077-.1394 2.3607 2.3607 0 0 0-.2269-.109 1.1705 1.1705 0 0 0-.482-.0796 1.0862 1.0862 0 0 0-.4498.1263c-.2107.1048-.4388.2732-.742.5551-.042.0417-.0947.0886-.142.133-.2502.2351-.5286.5252-.8599.863a114.6363 114.6363 0 0 0-1.5166 1.5629l-.8962.9293a4.1897 4.1897 0 0 0-.4466.5483 1.541 1.541 0 0 0-.2364.5459 1.2199 1.2199 0 0 0 .0107.4518l.0046.02a1.218 1.218 0 0 0 1.4184.923 1.162 1.162 0 0 0 .1105-.0213l4.7781-1.104c.3766-.087.7587-.1667 1.097-.3631.2269-.1316.4428-.262.5909-.5252a1.1793 1.1793 0 0 0 .1405-.4683c.0733-.6512-.2668-1.3908-.5403-1.963a6.2792 6.2792 0 0 0-1.2001-1.7103zM8.9703.0754a8.6724 8.6724 0 0 0-.83.1564c-.2754.066-.548.1383-.8146.2236-.868.2844-2.0884.8063-2.295 1.8065-.1165.5655.1595 1.1439.3737 1.66.2595.6254.614 1.1889.9373 1.7777.8543 1.5545 1.7245 3.0993 2.5922 4.6457.259.4617.5416 1.0464 1.043 1.2856a1.058 1.058 0 0 0 .1013.0383c.2248.0851.4699.1016.7041.0471a4.3015 4.3015 0 0 0 .0418-.0097 1.2136 1.2136 0 0 0 .5658-.3397 1.1033 1.1033 0 0 0 .079-.0822c.3463-.435.3454-1.0833.3764-1.6134.1042-1.771.2139-3.5423.3009-5.3142.0332-.6712.1055-1.3333.0655-2.0096-.0328-.5579-.0368-1.1984-.3891-1.6563-.6218-.8073-1.9476-.741-2.8523-.6158zm2.084 15.9505a1.1053 1.1053 0 0 0-1.2306-.4145 1.1398 1.1398 0 0 0-.1526.0633 1.4806 1.4806 0 0 0-.2171.1354c-.1992.1475-.3668.3392-.5196.5315-.0386.049-.074.1143-.12.1562l-.7686 1.0573a113.9168 113.9168 0 0 0-1.2913 1.789c-.278.3895-.5184.7184-.7083 1.0094-.036.0547-.0734.116-.1075.1647-.2277.3522-.3566.6092-.4228.8381a1.0945 1.0945 0 0 0-.046.4721c.0211.1655.0768.3246.1635.467.046.0715.0957.1406.1487.207a2.334 2.334 0 0 0 .1754.1825 1.843 1.843 0 0 0 .2108.1732c.5304.369 1.1112.6342 1.722.8391a6.0958 6.0958 0 0 0 1.5716.3004c.091.0046.1821.0025.2728-.006a2.3878 2.3878 0 0 0 .2506-.0351 2.3862 2.3862 0 0 0 .2447-.071 1.1927 1.1927 0 0 0 .4175-.2658c.1127-.113.1994-.249.2541-.3989.0889-.2214.1473-.5026.1857-.92.0034-.0593.0118-.1305.0177-.1958.0304-.3463.0443-.7531.0666-1.2315.0375-.7357.067-1.4681.0903-2.2026 0 0 .0495-1.3053.0494-1.306.0113-.3008.002-.6342-.0814-.9336a1.396 1.396 0 0 0-.1756-.4054zm8.6754 2.0439c-.1605-.176-.3878-.3514-.7462-.5682-.0518-.0288-.1124-.0674-.1684-.1009-.2985-.1795-.658-.3684-1.078-.5965a120.7615 120.7615 0 0 0-1.9427-1.042l-1.1515-.6107c-.0597-.0175-.1203-.0607-.1766-.0878-.2212-.1058-.4558-.2045-.6992-.2498a1.4915 1.4915 0 0 0-.2545-.0265 1.1527 1.1527 0 0 0-.1648.01 1.1077 1.1077 0 0 0-.9227.9133 1.4186 1.4186 0 0 0 .0159.439c.0563.3065.1932.6096.3346.875l.615 1.1526c.3422.65.6884 1.2963 1.0435 1.9406.229.4202.4196.7799.5982 1.078.0338.056.0721.1163.1011.1682.2173.3584.392.584.569.7458.1146.1107.252.195.4026.247.1583.0525.326.071.4919.0546a2.368 2.368 0 0 0 .251-.0435c.0817-.022.1622-.048.241-.0784a1.863 1.863 0 0 0 .2475-.1143 6.1018 6.1018 0 0 0 1.2818-.9597c.4596-.4522.8659-.9454 1.182-1.51.044-.08.0819-.163.1138-.2483a2.49 2.49 0 0 0 .0773-.2411c.0186-.083.033-.1669.0429-.2513a1.188 1.188 0 0 0-.0565-.491 1.0933 1.0933 0 0 0-.248-.4041z"/></svg>',
        'trustpilot' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M17.227 16.67l2.19 6.742-7.413-5.388 5.223-1.354zM24 9.31h-9.165L12.005.589l-2.84 8.723L0 9.3l7.422 5.397-2.84 8.714 7.422-5.388 4.583-3.326L24 9.311z"/></svg>',
        'opentable' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4"/></svg>',
        'yandex' => '<svg viewBox="-128 0 512 512" fill="currentColor" aria-hidden="true" focusable="false"><path d="M153.1 315.8L65.7 512 2 512 98 302.2C52.9 279.3 22.8 237.8 22.8 161.1 22.7 53.7 90.8 0 171.7 0l82.3 0 0 512-55.1 0 0-196.2-45.8 0zM198.9 46.5l-29.4 0c-44.4 0-87.4 29.4-87.4 114.6 0 82.3 39.4 108.8 87.4 108.8l29.4 0 0-223.4z"/></svg>',
        'baidu' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M9.154 0C7.71 0 6.54 1.658 6.54 3.707c0 2.051 1.171 3.71 2.615 3.71 1.446 0 2.614-1.659 2.614-3.71C11.768 1.658 10.6 0 9.154 0zm7.025.594C14.86.58 13.347 2.589 13.2 3.927c-.187 1.745.25 3.487 2.179 3.735 1.933.25 3.175-1.806 3.422-3.364.252-1.555-.995-3.364-2.362-3.674a1.218 1.218 0 0 0-.261-.03zM3.582 5.535a2.811 2.811 0 0 0-.156.008c-2.118.19-2.428 3.24-2.428 3.24-.287 1.41.686 4.425 3.297 3.864 2.617-.561 2.262-3.68 2.183-4.362-.125-1.018-1.292-2.773-2.896-2.75zm16.534 1.753c-2.308 0-2.617 2.119-2.617 3.616 0 1.43.121 3.425 2.988 3.362 2.867-.063 2.553-3.238 2.553-3.988 0-.745-.62-2.99-2.924-2.99zm-8.264 2.478c-1.424.014-2.708.925-3.323 1.947-1.118 1.868-2.863 3.05-3.112 3.363-.25.309-3.61 2.116-2.864 5.42.746 3.301 3.365 3.237 3.365 3.237s1.93.19 4.171-.31c2.24-.495 4.17.123 4.17.123s5.233 1.748 6.665-1.616c1.43-3.364-.808-5.109-.808-5.109s-2.99-2.306-4.736-4.798c-1.072-1.665-2.348-2.268-3.528-2.257zm-2.234 3.84l1.542.024v8.197H7.758c-1.47-.291-2.055-1.292-2.13-1.462-.072-.173-.488-.976-.268-2.343.635-2.049 2.447-2.196 2.447-2.196h1.81zm3.964 2.39v3.881c.096.413.612.488.612.488h1.614v-4.343h1.689v5.782h-3.915c-1.517-.39-1.59-1.465-1.59-1.465v-4.317zm-5.458 1.147c-.66.197-.978.708-1.05.928-.076.22-.247.78-.1 1.269.294 1.095 1.248 1.144 1.248 1.144h1.37v-3.34z"/></svg>',
        'dianping' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M6.922 0c-2.407 0-3.28.25-4.16.72A4.905 4.905 0 0 0 .72 2.763C.25 3.642 0 4.515 0 6.922v10.156c0 2.407.25 3.28.72 4.16.471.88 1.162 1.57 2.042 2.041.88.47 1.753.721 4.16.721h10.156c2.407 0 3.28-.25 4.16-.72a4.907 4.907 0 0 0 2.041-2.042c.471-.88.721-1.753.721-4.16V6.922c0-2.407-.25-3.28-.72-4.16A4.905 4.905 0 0 0 21.237.72C20.358.25 19.485 0 17.078 0H6.922zm3.139 2.703a3.07 3.07 0 0 1 3.07 3.07 3.07 3.07 0 0 1-3.07 3.07 3.07 3.07 0 0 1-3.07-3.07 3.07 3.07 0 0 1 3.07-3.07zm6.994 1.617c.145.66.195 1.35.13 2.057-.17 1.88-1.105 3.52-2.48 4.656 3.177.427 5.685 2.65 6.514 5.5.08.22.148.486.217.723l-2.688.685c-.06-.222-.127-.452-.19-.67-.751-2.622-3.55-4.172-6.273-3.466-2.718.704-4.338 3.391-3.642 6.021l.199.729-2.688.687c-.07-.247-.132-.512-.195-.754a7.38 7.38 0 0 1-.215-2.554c.199-2.2 1.345-4.1 3.014-5.36-2.634-.47-4.716-2.312-5.506-4.678l2.62-.677c.566 1.534 2.012 2.689 3.8 2.84 2.446.207 4.604-1.544 4.818-3.91.036-.394.013-.78-.056-1.151l2.62-.678z"/></svg>',
        'star' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 2l2.939 5.955 6.57.955-4.754 4.637 1.122 6.545L12 17.045 6.123 20.092l1.122-6.545L2.491 8.91l6.57-.955L12 2z"/></svg>',
    ];
@endphp

<section class="rj-lb-rtu" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --rtu-accent: {{ $accentColor }}; --rtu-card: {{ $cardBg }}; --rtu-border: {{ $cardBorder }}; --rtu-sketch: {{ $sketchColor }};">
    @if($showHero)
        <div class="rj-lb-rtu-hero">
            <svg class="rj-lb-rtu-sketch" viewBox="0 0 1600 760" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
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

            <div class="rj-lb-rtu-hero-inner">
                @if($scriptTitle !== '')
                    <div class="rj-lb-rtu-script" style="color: {{ $accentColor }};">{{ $scriptTitle }}</div>
                @endif

                <div class="rj-lb-rtu-hero-cols">
                    <div class="rj-lb-rtu-hero-left">
                        @if(!empty($leftLines))
                            <h2 class="rj-lb-rtu-hero-heading">
                                @foreach($leftLines as $line)
                                    <span>{{ $line }}</span>
                                @endforeach
                            </h2>
                        @endif
                    </div>

                    <div class="rj-lb-rtu-hero-right">
                        @if($rightIntro !== '')
                            <p class="rj-lb-rtu-hero-intro">{{ $rightIntro }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="rj-lb-rtu-container">
        @if(!empty($activePlatforms))
            <div class="rj-lb-rtu-grid rj-lb-rtu-cols-{{ $columns }}">
                @foreach($activePlatforms as $platform)
                    <article class="rj-lb-rtu-card">
                        <div class="rj-lb-rtu-icon">
                            {!! $icons[$platform['icon']] ?? $icons['star'] !!}
                        </div>
                        <h3 class="rj-lb-rtu-label">{{ $platform['label'] }}</h3>
                        <a href="{{ $platform['url'] }}" target="_blank" rel="noopener noreferrer" class="rj-lb-rtu-btn">
                            <span>{{ __('Rate Us') }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/>
                            </svg>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@1,700;1,900&family=Inter:wght@400;500;600&display=swap');

        #{{ $uid }}.rj-lb-rtu {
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

        #{{ $uid }} .rj-lb-rtu-hero {
            position: relative;
            width: 100%;
            padding: clamp(64px, 9vw, 140px) clamp(20px, 5vw, 64px) clamp(48px, 6vw, 96px);
            overflow: hidden;
        }

        #{{ $uid }} .rj-lb-rtu-sketch {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            color: var(--rtu-sketch);
            opacity: 0.75;
            pointer-events: none;
            z-index: 0;
        }

        #{{ $uid }} .rj-lb-rtu-hero-inner {
            position: relative;
            z-index: 1;
            max-width: 1320px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-rtu-script {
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

        #{{ $uid }} .rj-lb-rtu-hero-cols {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: clamp(24px, 5vw, 72px);
            align-items: start;
            position: relative;
            z-index: 2;
            margin-top: clamp(-32px, -3vw, -16px);
        }

        #{{ $uid }} .rj-lb-rtu-hero-left {
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-rtu-hero-heading {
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

        #{{ $uid }} .rj-lb-rtu-hero-heading span {
            display: block;
        }

        #{{ $uid }} .rj-lb-rtu-hero-right {
            padding-top: clamp(4px, 1.4vw, 16px);
            max-width: 560px;
        }

        #{{ $uid }} .rj-lb-rtu-hero-intro {
            margin: 0;
            font-size: clamp(14px, 1.15vw, 17px);
            line-height: 1.68;
            color: {{ $textColor }};
            opacity: 0.88;
        }

        #{{ $uid }} .rj-lb-rtu-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 clamp(20px, 5vw, 64px) clamp(56px, 8vw, 120px);
        }

        #{{ $uid }} .rj-lb-rtu-grid {
            display: grid;
            gap: clamp(18px, 2.4vw, 28px);
            align-items: stretch;
        }

        #{{ $uid }} .rj-lb-rtu-cols-2 { grid-template-columns: repeat(2, 1fr); }
        #{{ $uid }} .rj-lb-rtu-cols-3 { grid-template-columns: repeat(3, 1fr); }
        #{{ $uid }} .rj-lb-rtu-cols-4 { grid-template-columns: repeat(4, 1fr); }

        #{{ $uid }} .rj-lb-rtu-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 14px;
            padding: clamp(22px, 2.6vw, 32px);
            background: var(--rtu-card);
            border: 1px solid var(--rtu-border);
            border-radius: 16px;
            transition: transform 0.35s cubic-bezier(.2,.7,.2,1), box-shadow 0.35s ease, border-color 0.3s ease;
        }

        #{{ $uid }} .rj-lb-rtu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 40px rgba(45, 36, 24, 0.1);
            border-color: var(--rtu-accent);
        }

        #{{ $uid }} .rj-lb-rtu-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(176, 92, 58, 0.08);
            color: var(--rtu-accent);
            transition: background 0.3s ease, transform 0.3s ease;
        }

        #{{ $uid }} .rj-lb-rtu-card:hover .rj-lb-rtu-icon {
            background: var(--rtu-accent);
            color: #ffffff;
            transform: scale(1.08);
        }

        #{{ $uid }} .rj-lb-rtu-icon svg {
            width: 26px;
            height: 26px;
            display: block;
        }

        #{{ $uid }} .rj-lb-rtu-label {
            margin: 0;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.35;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-rtu-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: auto;
            padding: 10px 22px;
            border-radius: 999px;
            background: var(--rtu-accent);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(176, 92, 58, 0.22);
            transition: transform 0.25s ease, opacity 0.25s ease, box-shadow 0.25s ease;
        }

        #{{ $uid }} .rj-lb-rtu-btn svg {
            width: 14px;
            height: 14px;
            transition: transform 0.25s ease;
        }

        #{{ $uid }} .rj-lb-rtu-btn:hover {
            transform: translateY(-2px);
            opacity: 0.94;
            box-shadow: 0 12px 26px rgba(176, 92, 58, 0.3);
        }

        #{{ $uid }} .rj-lb-rtu-btn:hover svg {
            transform: translateX(3px);
        }

        #{{ $uid }} .rj-lb-rtu-btn:focus-visible {
            outline: 2px solid var(--rtu-accent);
            outline-offset: 2px;
        }

        @media (max-width: 960px) {
            #{{ $uid }} .rj-lb-rtu-hero-cols {
                grid-template-columns: 1fr;
                gap: 18px;
                margin-top: 0;
            }

            #{{ $uid }} .rj-lb-rtu-hero-right {
                max-width: none;
                padding-top: 0;
            }

            #{{ $uid }} .rj-lb-rtu-script {
                font-size: clamp(52px, 15vw, 110px);
            }

            #{{ $uid }} .rj-lb-rtu-cols-3,
            #{{ $uid }} .rj-lb-rtu-cols-4 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            #{{ $uid }} .rj-lb-rtu-grid {
                grid-template-columns: 1fr !important;
            }

            #{{ $uid }} .rj-lb-rtu-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-rtu-card,
            #{{ $uid }} .rj-lb-rtu-icon,
            #{{ $uid }} .rj-lb-rtu-btn,
            #{{ $uid }} .rj-lb-rtu-btn svg {
                transition: none !important;
            }
        }
    </style>
</section>