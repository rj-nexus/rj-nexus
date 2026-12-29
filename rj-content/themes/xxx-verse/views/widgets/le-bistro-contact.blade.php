@php
    $uid = 'lbctc_' . substr(md5(uniqid('', true)), 0, 8);

    $scriptTitle = trim((string) ($settings['script_title'] ?? 'Contact Us'));
    $label       = trim((string) ($settings['label'] ?? 'CONTACT US'));
    $introText   = trim((string) ($settings['intro_text'] ?? ''));

    $c1Title     = trim((string) ($settings['card1_title'] ?? 'OUR ADDRESS'));
    $c1Body      = trim((string) ($settings['card1_body'] ?? ''));
    $c1LinkText  = trim((string) ($settings['card1_link_text'] ?? 'View on Map'));
    $c1LinkUrl   = trim((string) ($settings['card1_link_url'] ?? '#')) ?: '#';

    $c2Title     = trim((string) ($settings['card2_title'] ?? 'OPENING HOURS'));
    $c2Body      = trim((string) ($settings['card2_body'] ?? ''));
    $c2Hours     = trim((string) ($settings['card2_hours'] ?? ''));

    $c3Title     = trim((string) ($settings['card3_title'] ?? 'CONTACT & RESERVATION'));
    $c3PhonesRaw = trim((string) ($settings['card3_phones'] ?? ''));
    $c3Email     = trim((string) ($settings['card3_email'] ?? ''));

    $bgColor     = $settings['bg_color'] ?? '#faf6f0';
    $scriptColor = $settings['script_color'] ?? '#e8d5c4';
    $textColor   = $settings['text_color'] ?? '#2d2418';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';
    $cardBg      = $settings['card_bg'] ?? '#fffdf7';
    $cardBorder  = $settings['card_border'] ?? '#e8dcc4';

    $c1Lines = preg_split('/\r\n|\r|\n/', $c1Body, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $c2Lines = preg_split('/\r\n|\r|\n/', $c2Body, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $phones  = preg_split('/\r\n|\r|\n/', $c3PhonesRaw, -1, PREG_SPLIT_NO_EMPTY) ?: [];

    $channels = [
        ['key' => 'whatsapp', 'label' => __('WhatsApp'), 'url' => trim((string) ($settings['card3_whatsapp_url'] ?? ''))],
        ['key' => 'telegram', 'label' => __('Telegram'), 'url' => trim((string) ($settings['card3_telegram_url'] ?? ''))],
        ['key' => 'wechat', 'label' => __('WeChat'), 'url' => trim((string) ($settings['card3_wechat_url'] ?? ''))],
        ['key' => 'viber', 'label' => __('Viber'), 'url' => trim((string) ($settings['card3_viber_url'] ?? ''))],
        ['key' => 'signal', 'label' => __('Signal'), 'url' => trim((string) ($settings['card3_signal_url'] ?? ''))],
        ['key' => 'messenger', 'label' => __('Messenger'), 'url' => trim((string) ($settings['card3_messenger_url'] ?? ''))],
    ];
    $channels = array_values(array_filter($channels, fn ($c) => $c['url'] !== ''));

    $channelIcons = [
        'whatsapp' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
        'telegram' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>',
        'wechat' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8.691 2.188C3.891 2.188 0 5.476 0 9.53c0 2.212 1.17 4.203 3.002 5.55a.59.59 0 0 1 .213.665l-.39 1.48c-.019.07-.048.141-.048.213 0 .163.13.295.29.295a.326.326 0 0 0 .167-.054l1.903-1.114a.864.864 0 0 1 .717-.098 10.16 10.16 0 0 0 2.837.403c.276 0 .543-.027.811-.05-.857-2.578.157-4.972 1.932-6.446 1.703-1.415 3.882-1.98 5.853-1.838-.576-3.583-4.196-6.348-8.596-6.348zM5.785 5.991c.642 0 1.162.529 1.162 1.18a1.17 1.17 0 0 1-1.162 1.178A1.17 1.17 0 0 1 4.623 7.17c0-.651.52-1.18 1.162-1.18zm5.813 0c.642 0 1.162.529 1.162 1.18a1.17 1.17 0 0 1-1.162 1.178 1.17 1.17 0 0 1-1.162-1.178c0-.651.52-1.18 1.162-1.18zm5.34 2.867c-1.797-.052-3.746.512-5.28 1.786-1.72 1.428-2.687 3.72-1.78 6.22.942 2.453 3.666 4.229 6.884 4.229.826 0 1.622-.12 2.361-.336a.722.722 0 0 1 .598.082l1.584.926a.272.272 0 0 0 .14.047c.134 0 .24-.111.24-.247 0-.06-.023-.12-.038-.177l-.327-1.233a.582.582 0 0 1-.023-.156.49.49 0 0 1 .201-.398C23.024 18.48 24 16.82 24 14.98c0-3.21-2.931-5.837-6.656-6.088V8.89c-.135-.01-.27-.027-.407-.03zm-2.53 3.274c.535 0 .969.44.969.982a.976.976 0 0 1-.969.983.976.976 0 0 1-.969-.983c0-.542.434-.982.97-.982zm4.844 0c.535 0 .969.44.969.982a.976.976 0 0 1-.969.983.976.976 0 0 1-.969-.983c0-.542.434-.982.969-.982z"/></svg>',
        'viber' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.398 0C9.1.1 7.3.8 6.2 2.3 5.1 3.8 4.4 6 4.3 9.3v2.4L2.6 15c-.2.4 0 .9.5.9h2.3v3.2c0 .5.4.9.9.9h3.5c.5 0 .9-.4.9-.9v-3.2h2.3c.2 0 .4-.1.5-.3.1-.2.1-.4 0-.6l-1.7-3.3V9.3c-.1-3.3-.8-5.5-1.9-7C16.1.8 14.3.1 12 0h-.602zm.1 2c1.5 0 2.6.5 3.3 1.5.7 1 1.2 2.8 1.3 5.8v2.1c0 .2.1.4.2.6l1.2 2.3h-1.7c-.4 0-.8.3-.8.8v3.2h-2.2v-3.2c0-.4-.3-.8-.8-.8H10V11.8l1.3-2.5c.1-.2.1-.4 0-.6-.1-.2-.3-.3-.5-.3h-2.3c0-.2 0-.4.1-.6.1-2.6.6-4.2 1.4-5.2.6-.8 1.7-1.2 2.8-1.2.3 0 .6 0 .9.1-.1 0-.1.1-.2.1l-1.5 1.5c-.2.2-.3.4-.3.7 0 .3.1.5.4.7l1.8 1.3c.1.1.3.1.4.1.2 0 .3-.1.4-.2l1.1-1.7c.1-.2.1-.5-.1-.6l-1.4-1V2.7l1.2-1.2c.1-.1.2-.2.2-.4zm-5.6 5.2c-.2 0-.3.1-.4.3l-.6 1.4c-.1.2 0 .5.2.6l2 1.2c.1.1.3.1.4 0 .1-.1.2-.2.2-.3.1-.1.1-.3 0-.4l-1.4-2c-.1-.2-.2-.3-.4-.3zm1.5 3.5c-.2.1-.3.3-.2.5l.5 2c.1.2.3.3.5.3h.1c.2-.1.3-.3.3-.5l-.5-2c-.1-.2-.3-.3-.5-.3h-.2zm2.2 1.3c-.2 0-.4.2-.4.4l.2 2.1c0 .2.2.4.4.4.2 0 .4-.2.4-.4l-.2-2.1c0-.2-.2-.4-.4-.4zm2.3.5c-.2-.1-.5 0-.6.2l-.9 1.9c-.1.2 0 .5.2.6.2.1.5 0 .6-.2l.9-1.9c.1-.2 0-.5-.2-.6z"/></svg>',
        'signal' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0C5.373 0 0 5.373 0 12c0 2.16.576 4.187 1.586 5.94L.002 24l6.416-1.547A11.94 11.94 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 2.182c5.422 0 9.818 4.396 9.818 9.818s-4.396 9.818-9.818 9.818a9.787 9.787 0 0 1-5.06-1.408l-.39-.235-3.78.912.935-3.623-.256-.4A9.786 9.786 0 0 1 2.182 12c0-5.422 4.396-9.818 9.818-9.818zm-3.82 4.91v10.18h2.03v-3.87h2.24c1.67 0 2.9-1.12 2.9-3.15 0-2.03-1.23-3.16-2.9-3.16H8.18zm2.03 1.67h1.97c.75 0 1.15.4 1.15 1.48 0 1.07-.4 1.47-1.15 1.47h-1.97V8.76z"/></svg>',
        'messenger' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0C5.24 0 0 4.95 0 11.64c0 3.5 1.61 6.63 4.21 8.75v3.61l3.88-2.13c1.2.33 2.5.52 3.91.52 6.76 0 12-4.95 12-11.64C24 4.95 18.76 0 12 0zm1.19 15.68l-3.05-3.26-5.96 3.26 6.56-6.96 3.12 3.26 5.89-3.26-6.56 6.96z"/></svg>',
    ];
@endphp

<section class="rj-lb-ctc" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --ctc-accent: {{ $accentColor }}; --ctc-card: {{ $cardBg }}; --ctc-border: {{ $cardBorder }};">
    <div class="rj-lb-ctc-container">
        <div class="rj-lb-ctc-head">
            @if($scriptTitle !== '')
                <div class="rj-lb-ctc-script" style="color: {{ $scriptColor }};" aria-hidden="true">{{ $scriptTitle }}</div>
            @endif

            @if($label !== '')
                <div class="rj-lb-ctc-label">{{ __($label) }}</div>
            @endif

            @if($introText !== '')
                <p class="rj-lb-ctc-intro">{{ $introText }}</p>
            @endif
        </div>

        <div class="rj-lb-ctc-grid">
            <article class="rj-lb-ctc-card">
                <div class="rj-lb-ctc-art rj-lb-ctc-art-1">
                    <svg viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <g stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M30 210H210" />
                            <path d="M45 210V105L85 75L125 105V210" />
                            <path d="M125 210V130L155 108L185 130V210" />
                            <path d="M85 75V48M80 55H90" />
                            <path d="M62 125H108V165H62V125Z" />
                            <path d="M75 137H95V153H75V137Z" />
                            <path d="M145 150H168V180H145V150Z" />
                            <path d="M35 210V165L55 150V210" />
                            <path d="M175 210V170L200 152V210" />
                            <path d="M120 55C120 42, 148 42, 148 55C148 70, 120 86, 120 86C120 86, 92 70, 92 55C92 42, 120 42, 120 55Z" />
                            <circle cx="120" cy="55" r="6" />
                            <path d="M90 200C102 192, 118 192, 130 200" />
                            <path d="M150 95H195M150 103H188" />
                        </g>
                    </svg>
                </div>

                <div class="rj-lb-ctc-card-body">
                    @if($c1Title !== '')
                        <h3 class="rj-lb-ctc-card-title">{{ __($c1Title) }}</h3>
                    @endif

                    @if(!empty($c1Lines))
                        <address class="rj-lb-ctc-address">
                            @foreach($c1Lines as $line)
                                <span>{{ $line }}</span>
                            @endforeach
                        </address>
                    @endif

                    @if($c1LinkText !== '' && $c1LinkUrl !== '')
                        <a href="{{ $c1LinkUrl }}" target="_blank" rel="noopener noreferrer" class="rj-lb-ctc-link">
                            <span>{{ __($c1LinkText) }}</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </article>

            <article class="rj-lb-ctc-card">
                <div class="rj-lb-ctc-art rj-lb-ctc-art-2">
                    <svg viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <g stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="120" cy="118" r="56" />
                            <circle cx="120" cy="118" r="48" />
                            <path d="M120 86V118L142 132" />
                            <path d="M120 62V68M120 168V174M64 118H70M170 118H176" />
                            <path d="M50 194H190" />
                            <path d="M58 194C72 178, 92 172, 120 172C148 172, 168 178, 182 194" />
                            <path d="M72 194V188M90 194V180M108 194V175M132 194V175M150 194V180M168 194V188" />
                            <path d="M74 54C86 42, 102 36, 120 36C138 36, 154 42, 166 54" />
                            <path d="M88 64C96 56, 107 52, 120 52C133 52, 144 56, 152 64" />
                            <path d="M105 118C105 110, 112 105, 120 105C128 105, 135 110, 135 118" />
                        </g>
                    </svg>
                </div>

                <div class="rj-lb-ctc-card-body">
                    @if($c2Title !== '')
                        <h3 class="rj-lb-ctc-card-title">{{ __($c2Title) }}</h3>
                    @endif

                    @if(!empty($c2Lines))
                        <div class="rj-lb-ctc-text">
                            @foreach($c2Lines as $line)
                                <p>{{ $line }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if($c2Hours !== '')
                        <div class="rj-lb-ctc-hours">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                            </svg>
                            <span>{{ $c2Hours }}</span>
                        </div>
                    @endif
                </div>
            </article>

            <article class="rj-lb-ctc-card">
                <div class="rj-lb-ctc-art rj-lb-ctc-art-3">
                    <svg viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <g stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M54 112C54 70, 84 44, 120 44C156 44, 186 70, 186 112" />
                            <path d="M54 112V128C54 136, 60 142, 68 142H76V108H68C60 108, 54 112, 54 112Z" />
                            <path d="M186 112V128C186 136, 180 142, 172 142H164V108H172C180 108, 186 112, 186 112Z" />
                            <path d="M74 146C78 168, 98 182, 122 182H132" />
                            <rect x="126" y="174" width="24" height="14" rx="5" />
                            <path d="M84 78C94 64, 108 56, 126 54" />
                            <path d="M100 148H160V196H100V148Z" />
                            <path d="M100 162H160" />
                            <path d="M112 176H148" />
                            <path d="M112 184H136" />
                            <circle cx="146" cy="176" r="2.5" />
                            <circle cx="136" cy="184" r="2.5" />
                        </g>
                    </svg>
                </div>

                <div class="rj-lb-ctc-card-body">
                    @if($c3Title !== '')
                        <h3 class="rj-lb-ctc-card-title">{{ __($c3Title) }}</h3>
                    @endif

                    <div class="rj-lb-ctc-contacts">
                        @foreach($phones as $phone)
                            @php
                                $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
                            @endphp
                            <a href="tel:{{ $cleanPhone }}" class="rj-lb-ctc-contact-row">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.28a1 1 0 01.95.68l1.1 3.3a1 1 0 01-.27 1.05L7.8 9.3a14 14 0 006.9 6.9l1.27-1.26a1 1 0 011.05-.27l3.3 1.1a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z"/>
                                </svg>
                                <span>{{ $phone }}</span>
                            </a>
                        @endforeach

                        @if($c3Email !== '')
                            <a href="mailto:{{ $c3Email }}" class="rj-lb-ctc-contact-row">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span>{{ $c3Email }}</span>
                            </a>
                        @endif
                    </div>

                    @if(!empty($channels))
                        <div class="rj-lb-ctc-channels">
                            @foreach($channels as $ch)
                                <a href="{{ $ch['url'] }}" target="_blank" rel="noopener noreferrer" class="rj-lb-ctc-channel">
                                    {!! $channelIcons[$ch['key']] ?? '' !!}
                                    <span>{{ $ch['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </article>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-ctc {
            position: relative;
            width: 100%;
            overflow: hidden;
            box-sizing: border-box;
            padding: clamp(56px, 8vw, 120px) clamp(20px, 5vw, 64px) clamp(64px, 9vw, 130px);
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-ctc-container {
            position: relative;
            max-width: 1280px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-ctc-head {
            position: relative;
            text-align: center;
            margin-bottom: clamp(32px, 5vw, 64px);
        }

        #{{ $uid }} .rj-lb-ctc-script {
            position: relative;
            z-index: 0;
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(72px, 14vw, 210px);
            line-height: 0.86;
            letter-spacing: 0.01em;
            white-space: nowrap;
            user-select: none;
            pointer-events: none;
            margin-bottom: clamp(-28px, -3.5vw, -14px);
        }

        #{{ $uid }} .rj-lb-ctc-label {
            position: relative;
            z-index: 1;
            display: inline-block;
            font-size: clamp(11px, 0.9vw, 13px);
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--ctc-accent);
            margin-bottom: 12px;
        }

        #{{ $uid }} .rj-lb-ctc-intro {
            position: relative;
            z-index: 1;
            margin: 0 auto;
            max-width: 660px;
            font-size: clamp(15px, 1.25vw, 18px);
            line-height: 1.65;
            color: {{ $textColor }};
            opacity: 0.88;
        }

        #{{ $uid }} .rj-lb-ctc-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: clamp(22px, 3vw, 36px);
            align-items: start;
        }

        #{{ $uid }} .rj-lb-ctc-card {
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 0;
        }

        #{{ $uid }} .rj-lb-ctc-art {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--ctc-border);
            transition: transform 0.45s cubic-bezier(.2,.7,.2,1), box-shadow 0.45s ease;
        }

        #{{ $uid }} .rj-lb-ctc-card:hover .rj-lb-ctc-art {
            transform: translateY(-6px);
            box-shadow: 0 18px 40px rgba(45, 36, 24, 0.12);
        }

        #{{ $uid }} .rj-lb-ctc-art-1 {
            background: linear-gradient(145deg, #f3e7d7 0%, #eddcc6 100%);
            color: #8b5a3c;
        }

        #{{ $uid }} .rj-lb-ctc-art-2 {
            background: linear-gradient(145deg, #fbf3e4 0%, #f2e4cd 100%);
            color: var(--ctc-accent);
        }

        #{{ $uid }} .rj-lb-ctc-art-3 {
            background: linear-gradient(145deg, #f6ead8 0%, #ecd9c0 100%);
            color: #6b4226;
        }

        #{{ $uid }} .rj-lb-ctc-art svg {
            width: 78%;
            height: 78%;
            display: block;
        }

        #{{ $uid }} .rj-lb-ctc-card-body {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 0 2px;
        }

        #{{ $uid }} .rj-lb-ctc-card-title {
            margin: 0;
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-weight: 700;
            font-size: clamp(18px, 1.5vw, 22px);
            line-height: 1.25;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-ctc-address {
            display: flex;
            flex-direction: column;
            gap: 3px;
            font-style: normal;
            font-size: 14.5px;
            line-height: 1.6;
            color: {{ $textColor }};
            opacity: 0.85;
        }

        #{{ $uid }} .rj-lb-ctc-text p {
            margin: 0 0 6px;
            font-size: 14.5px;
            line-height: 1.6;
            color: {{ $textColor }};
            opacity: 0.85;
        }

        #{{ $uid }} .rj-lb-ctc-text p:last-child {
            margin-bottom: 0;
        }

        #{{ $uid }} .rj-lb-ctc-hours {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(176, 92, 58, 0.1);
            color: var(--ctc-accent);
            font-size: 13.5px;
            font-weight: 700;
            align-self: flex-start;
            margin-top: 4px;
        }

        #{{ $uid }} .rj-lb-ctc-hours svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        #{{ $uid }} .rj-lb-ctc-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 600;
            color: var(--ctc-accent);
            text-decoration: none;
            align-self: flex-start;
            transition: gap 0.25s ease, opacity 0.25s ease;
        }

        #{{ $uid }} .rj-lb-ctc-link svg {
            width: 14px;
            height: 14px;
        }

        #{{ $uid }} .rj-lb-ctc-link:hover {
            gap: 10px;
            opacity: 0.85;
        }

        #{{ $uid }} .rj-lb-ctc-contacts {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        #{{ $uid }} .rj-lb-ctc-contact-row {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 14.5px;
            line-height: 1.4;
            color: {{ $textColor }};
            text-decoration: none;
            opacity: 0.88;
            transition: color 0.2s ease, opacity 0.2s ease;
        }

        #{{ $uid }} .rj-lb-ctc-contact-row svg {
            width: 16px;
            height: 16px;
            color: var(--ctc-accent);
            flex-shrink: 0;
        }

        #{{ $uid }} .rj-lb-ctc-contact-row:hover {
            color: var(--ctc-accent);
            opacity: 1;
        }

        #{{ $uid }} .rj-lb-ctc-channels {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 6px;
        }

        #{{ $uid }} .rj-lb-ctc-channel {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid var(--ctc-border);
            background: var(--ctc-card);
            color: {{ $textColor }};
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
        }

        #{{ $uid }} .rj-lb-ctc-channel svg {
            width: 14px;
            height: 14px;
            color: var(--ctc-accent);
            flex-shrink: 0;
            transition: color 0.25s ease;
        }

        #{{ $uid }} .rj-lb-ctc-channel:hover {
            background: var(--ctc-accent);
            border-color: var(--ctc-accent);
            color: #fff;
            transform: translateY(-2px);
        }

        #{{ $uid }} .rj-lb-ctc-channel:hover svg {
            color: #fff;
        }

        #{{ $uid }} .rj-lb-ctc-channel:focus-visible {
            outline: 2px solid var(--ctc-accent);
            outline-offset: 2px;
        }

        @media (max-width: 960px) {
            #{{ $uid }} .rj-lb-ctc-grid {
                grid-template-columns: 1fr;
                max-width: 460px;
                margin: 0 auto;
            }

            #{{ $uid }} .rj-lb-ctc-script {
                white-space: normal;
                font-size: clamp(56px, 16vw, 110px);
                margin-bottom: 8px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-lb-ctc-art,
            #{{ $uid }} .rj-lb-ctc-link,
            #{{ $uid }} .rj-lb-ctc-channel {
                transition: none !important;
            }
        }
    </style>
</section>