@php
    $uid = 'lbcf_' . substr(md5(uniqid('', true)), 0, 8);

    $title       = trim((string) ($settings['title'] ?? 'Write to Us'));
    $subtitle    = trim((string) ($settings['subtitle'] ?? ''));
    $bgColor     = $settings['bg_color'] ?? '#faf6f0';
    $textColor   = $settings['text_color'] ?? '#2d2418';
    $accentColor = $settings['accent_color'] ?? '#b05c3a';
    $sketchColor = $settings['sketch_color'] ?? '#b05c3a';
    $cardBg      = $settings['card_bg'] ?? '#fffdf7';
    $cardBorder  = $settings['card_border'] ?? '#e8dcc4';

    $formAction = '#';
    if (isset($form) && $form && \Illuminate\Support\Facades\Route::has('plugin.form.submit')) {
        $formAction = route('plugin.form.submit', $form->slug);
    }
@endphp

<section class="rj-lb-cf" id="{{ $uid }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; --cf-accent: {{ $accentColor }}; --cf-sketch: {{ $sketchColor }}; --cf-card: {{ $cardBg }}; --cf-border: {{ $cardBorder }};">
    <div class="rj-lb-cf-container">
        @if($title !== '' || $subtitle !== '')
            <div class="rj-lb-cf-head">
                @if($title !== '')
                    <h2 class="rj-lb-cf-title">{{ $title }}</h2>
                @endif
                @if($subtitle !== '')
                    <p class="rj-lb-cf-subtitle">{{ $subtitle }}</p>
                @endif
            </div>
        @endif

        <div class="rj-lb-cf-grid">
            <div class="rj-lb-cf-visual" aria-hidden="true">
                <svg class="rj-lb-cf-art" viewBox="0 0 560 640" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse class="cf-p cf-arch" cx="280" cy="320" rx="230" ry="270" />
                    <path class="cf-p cf-deco" d="M90 560 C110 500, 140 450, 185 415" />
                    <path class="cf-p cf-deco" d="M140 470 C120 455, 102 452, 86 458 C104 476, 124 482, 140 470 Z" />
                    <path class="cf-p cf-deco" d="M165 435 C145 420, 128 417, 112 423 C130 441, 150 447, 165 435 Z" />
                    <path class="cf-p cf-deco" d="M455 300 C480 270, 500 235, 510 195" />
                    <path class="cf-p cf-deco" d="M485 245 C505 238, 522 240, 536 250 C518 264, 500 264, 485 245 Z" />

                    <path class="cf-p cf-hair" d="M212 205 C200 142, 258 96, 322 114 C382 132, 408 196, 388 262" />
                    <path class="cf-p cf-hair" d="M236 150 C262 122, 306 112, 344 126 C382 140, 406 176, 408 218" />
                    <path class="cf-p cf-hair" d="M196 246 C182 286, 186 332, 204 368 C216 390, 232 404, 250 410" />
                    <path class="cf-p cf-hair" d="M388 262 C398 302, 392 342, 372 372" />

                    <path class="cf-p cf-face" d="M302 188 C334 198, 354 228, 354 258 C354 270, 348 278, 342 284 C348 290, 350 298, 342 304 C336 308, 328 308, 324 312 C332 320, 332 332, 322 340 C308 352, 282 356, 260 350" />
                    <path class="cf-p cf-face" d="M260 350 C256 378, 256 400, 264 422" />
                    <path class="cf-p cf-face" d="M322 340 C316 368, 312 396, 318 422" />

                    <path class="cf-p cf-detail" d="M314 232 C322 228, 332 228, 338 232" />
                    <path class="cf-p cf-detail" d="M318 246 C324 249, 330 249, 334 246" />
                    <path class="cf-p cf-detail" d="M328 292 C334 296, 340 296, 344 292" />
                    <path class="cf-p cf-detail" d="M316 320 C322 317, 330 317, 334 320" />

                    <path class="cf-p cf-body" d="M264 422 C208 440, 158 478, 138 552 C134 574, 132 598, 134 624 L474 624 C472 582, 458 520, 422 470 C392 430, 350 416, 318 422" />
                    <path class="cf-p cf-body" d="M264 422 C282 448, 300 456, 318 422" />
                    <path class="cf-p cf-body" d="M142 520 C172 562, 212 588, 258 600" />
                    <path class="cf-p cf-body" d="M178 470 C200 496, 224 512, 252 520" />

                    <path class="cf-p cf-arm" d="M422 470 C442 496, 450 528, 432 556 C414 584, 382 588, 358 564" />
                    <path class="cf-p cf-arm" d="M358 564 C342 546, 332 514, 338 480" />
                    <path class="cf-p cf-arm" d="M338 480 C340 456, 344 436, 352 420" />
                    <path class="cf-p cf-arm" d="M352 458 C362 464, 374 466, 386 462 C394 459, 402 452, 406 444" />

                    <path class="cf-p cf-phone" d="M334 388 L384 372 L400 440 L350 456 Z" />
                    <path class="cf-p cf-phone" d="M342 398 L376 387 L387 434 L353 445 Z" />
                    <path class="cf-p cf-heart" d="M362 407 C360 402, 352 404, 354 412 C356 418, 362 422, 362 422 C362 422, 370 418, 371 412 C372 404, 364 402, 362 407 Z" />
                    <path class="cf-p cf-detail" d="M350 436 L368 430" />
                    <path class="cf-p cf-detail" d="M354 448 L374 442" />
                    <path class="cf-p cf-detail" d="M358 460 L378 454" />

                    <path class="cf-p cf-spark" d="M414 386 L426 382 M418 398 L432 398 M412 374 L420 366" />
                    <path class="cf-p cf-spark" d="M152 330 L162 330 M157 325 L157 335" />
                    <path class="cf-p cf-spark" d="M452 520 L462 520 M457 515 L457 525" />
                </svg>
            </div>

            <div class="rj-lb-cf-panel">
                @if(isset($form) && $form)
                    <form method="POST" action="{{ $formAction }}" class="rj-custom-form" enctype="multipart/form-data">
                        @csrf

                        @if(session('success'))
                            <div class="rj-form-success">{{ session('success') }}</div>
                        @endif

                        @if($errors->any())
                            <div class="rj-form-alert">
                                {{ __('Please check the fields below and try again.') }}
                            </div>
                        @endif

                        <div class="rj-form-row">
                            @foreach($form->fields as $field)
                                @php
                                    $isTextarea = $field->type === 'textarea';
                                    $isCheckbox = $field->type === 'checkbox';
                                    $isSelect = $field->type === 'select';
                                    $isFile = $field->type === 'file';
                                    $rawOptions = $field->options ?? [];
                                    if (is_string($rawOptions)) {
                                        $rawOptions = json_decode($rawOptions, true) ?: [];
                                    }
                                    $options = is_array($rawOptions) ? $rawOptions : [];
                                    $hasOptions = $isCheckbox && count($options) > 0;

                                    $isFull = $isTextarea || $isCheckbox || $isSelect || $isFile;
                                    $fieldClass = $isFull ? 'rj-form-col-full' : 'rj-form-col-half';

                                    $inputType = in_array($field->type, ['text', 'email', 'tel', 'url', 'number', 'date', 'time']) ? $field->type : 'text';
                                @endphp

                                <div class="rj-form-group {{ $fieldClass }}">
                                    @if(!$isCheckbox || $hasOptions)
                                        <label class="rj-form-label">
                                            {{ __($field->label) }}
                                            @if($field->is_required) <span class="rj-req">*</span> @endif
                                        </label>
                                    @endif

                                    @if($isTextarea)
                                        <div class="rj-form-control">
                                            <textarea name="{{ $field->name }}"
                                                      class="rj-form-input rj-form-textarea"
                                                      placeholder="{{ __($field->placeholder ?? '') }}"
                                                      {{ $field->is_required ? 'required' : '' }}
                                                      rows="4">{{ old($field->name) }}</textarea>
                                        </div>

                                    @elseif($isSelect)
                                        <div class="rj-form-control">
                                            <select name="{{ $field->name }}" class="rj-form-input rj-form-select" {{ $field->is_required ? 'required' : '' }}>
                                                <option value="">{{ __($field->placeholder ?: 'Select an option') }}</option>
                                                @foreach($options as $option)
                                                    <option value="{{ $option }}" {{ old($field->name) === (string) $option ? 'selected' : '' }}>{{ $option }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    @elseif($isFile)
                                        <div class="rj-form-control">
                                            <input type="file"
                                                   name="{{ $field->name }}"
                                                   class="rj-form-input rj-form-file"
                                                   {{ $field->is_required ? 'required' : '' }}>
                                        </div>

                                    @elseif($isCheckbox && $hasOptions)
                                        <div class="rj-form-checkbox-group">
                                            @foreach($options as $option)
                                                <label class="rj-form-checkbox-wrap">
                                                    <input type="checkbox" name="{{ $field->name }}[]" value="{{ $option }}"
                                                           {{ in_array($option, (array) old($field->name, []), true) ? 'checked' : '' }}>
                                                    <span class="rj-form-checkbox-text">{{ $option }}</span>
                                                </label>
                                            @endforeach
                                        </div>

                                    @elseif($isCheckbox)
                                        <label class="rj-form-checkbox-wrap">
                                            <input type="checkbox" name="{{ $field->name }}" value="1"
                                                   {{ old($field->name) ? 'checked' : '' }}
                                                   {{ $field->is_required ? 'required' : '' }}>
                                            <span class="rj-form-checkbox-text">
                                                {{ __($field->placeholder ?: $field->label) }}
                                                @if($field->is_required) <span class="rj-req">*</span> @endif
                                            </span>
                                        </label>

                                    @else
                                        <div class="rj-form-control">
                                            <input type="{{ $inputType }}"
                                                   name="{{ $field->name }}"
                                                   class="rj-form-input"
                                                   value="{{ old($field->name) }}"
                                                   placeholder="{{ __($field->placeholder ?? '') }}"
                                                   {{ $field->is_required ? 'required' : '' }}>
                                        </div>
                                    @endif

                                    @if($field->help_text)
                                        <div class="rj-form-help">{{ __($field->help_text) }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="rj-form-actions">
                            <button type="submit" class="rj-form-submit">
                                <span>{{ __('Send') }}</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                @else
                    <div class="rj-lb-cf-fallback">
                        <svg class="rj-lb-cf-fb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <h3 class="rj-lb-cf-fb-title">{{ __('Form is not configured or plugin is missing.') }}</h3>
                        <p class="rj-lb-cf-fb-text">{{ __('To display a form here, please ensure the Form Builder plugin is installed and a form is selected in the widget settings.') }}</p>

                        <div class="rj-lb-cf-fb-links">
                            <a href="https://github.com/mr-ruhid/rj-plugin-form-builder/releases" target="_blank" rel="noopener noreferrer" class="rj-lb-cf-fb-btn">
                                {{ __('Install Plugin') }}
                            </a>
                        </div>

                        <div class="rj-lb-cf-fb-support">
                            <p>{{ __('Having issues?') }}</p>
                            <a href="https://github.com/mr-ruhid/rj-plugin-form-builder/discussions/2" target="_blank" rel="noopener noreferrer">
                                {{ __('Plugin Support') }} ↗
                            </a>
                            <a href="https://github.com/rj-nexus/spotlight/discussions/1" target="_blank" rel="noopener noreferrer">
                                {{ __('Widget Support') }} ↗
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@400;500;600;700&display=swap');

        #{{ $uid }}.rj-lb-cf {
            position: relative;
            width: 100%;
            overflow: hidden;
            box-sizing: border-box;
            padding: clamp(56px, 8vw, 120px) clamp(20px, 5vw, 64px);
            font-family: 'Inter', var(--rj-font-body, sans-serif);
        }

        #{{ $uid }} *,
        #{{ $uid }} *::before,
        #{{ $uid }} *::after {
            box-sizing: border-box;
        }

        #{{ $uid }} .rj-lb-cf-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        #{{ $uid }} .rj-lb-cf-head {
            max-width: 720px;
            margin: 0 auto clamp(36px, 5vw, 64px);
            text-align: center;
        }

        #{{ $uid }} .rj-lb-cf-title {
            margin: 0 0 clamp(14px, 1.8vw, 22px);
            font-family: 'Instrument Serif', 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-weight: 400;
            font-size: clamp(34px, 4.4vw, 64px);
            line-height: 1.08;
            letter-spacing: -0.015em;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-cf-subtitle {
            margin: 0;
            font-size: clamp(14.5px, 1.2vw, 17px);
            line-height: 1.68;
            color: {{ $textColor }};
            opacity: 0.82;
        }

        #{{ $uid }} .rj-lb-cf-grid {
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: clamp(28px, 5vw, 72px);
            align-items: center;
        }

        #{{ $uid }} .rj-lb-cf-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        #{{ $uid }} .rj-lb-cf-art {
            width: 100%;
            max-width: 520px;
            height: auto;
            display: block;
            overflow: visible;
        }

        #{{ $uid }} .cf-p {
            stroke: var(--cf-sketch);
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
            opacity: 0.88;
        }

        #{{ $uid }} .cf-arch {
            stroke-width: 1.1;
            opacity: 0.35;
            stroke-dasharray: 6 8;
        }

        #{{ $uid }} .cf-deco {
            stroke-width: 1.3;
            opacity: 0.55;
        }

        #{{ $uid }} .cf-spark {
            stroke-width: 1.4;
            opacity: 0.65;
        }

        #{{ $uid }} .cf-hair {
            stroke-width: 1.6;
            opacity: 0.78;
        }

        #{{ $uid }} .cf-face {
            stroke-width: 1.9;
        }

        #{{ $uid }} .cf-body {
            stroke-width: 1.8;
            opacity: 0.85;
        }

        #{{ $uid }} .cf-arm {
            stroke-width: 1.9;
        }

        #{{ $uid }} .cf-phone {
            stroke-width: 2;
        }

        #{{ $uid }} .cf-heart {
            stroke-width: 1.6;
            fill: var(--cf-accent);
            fill-opacity: 0.14;
        }

        #{{ $uid }} .cf-detail {
            stroke-width: 1.4;
            opacity: 0.7;
        }

        #{{ $uid }} .rj-lb-cf-panel {
            position: relative;
            background: var(--cf-card);
            border: 1px solid var(--cf-border);
            border-radius: 24px;
            padding: clamp(24px, 3.2vw, 44px);
            box-shadow: 0 20px 50px rgba(45, 36, 24, 0.08);
        }

        #{{ $uid }} .rj-custom-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        #{{ $uid }} .rj-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 20px;
        }

        #{{ $uid }} .rj-form-col-half { grid-column: span 1; }
        #{{ $uid }} .rj-form-col-full { grid-column: 1 / -1; }

        #{{ $uid }} .rj-form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        #{{ $uid }} .rj-form-label {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: {{ $textColor }};
            opacity: 0.75;
        }

        #{{ $uid }} .rj-req {
            color: var(--cf-accent);
        }

        #{{ $uid }} .rj-form-control {
            position: relative;
        }

        #{{ $uid }} .rj-form-input {
            display: block;
            width: 100%;
            padding: 11px 14px;
            background: #ffffff;
            border: 1px solid var(--cf-border);
            border-radius: 10px;
            color: {{ $textColor }};
            font-family: inherit;
            font-size: 14.5px;
            line-height: 1.4;
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        #{{ $uid }} .rj-form-input::placeholder {
            color: {{ $textColor }};
            opacity: 0.42;
        }

        #{{ $uid }} .rj-form-input:focus {
            border-color: var(--cf-accent);
            box-shadow: 0 0 0 3px rgba(176, 92, 58, 0.14);
        }

        #{{ $uid }} .rj-form-textarea {
            resize: vertical;
            min-height: 108px;
        }

        #{{ $uid }} .rj-form-select {
            appearance: none;
            -webkit-appearance: none;
            padding-right: 36px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23b05c3a' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 15px;
            cursor: pointer;
        }

        #{{ $uid }} .rj-form-file {
            padding: 10px 12px;
            cursor: pointer;
            font-size: 13.5px;
        }

        #{{ $uid }} .rj-form-file::file-selector-button {
            margin-right: 12px;
            padding: 7px 14px;
            border: 0;
            border-radius: 8px;
            background: var(--cf-accent);
            color: #ffffff;
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s ease;
        }

        #{{ $uid }} .rj-form-file::file-selector-button:hover {
            opacity: 0.88;
        }

        #{{ $uid }} .rj-form-checkbox-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-top: 2px;
        }

        #{{ $uid }} .rj-form-checkbox-wrap {
            display: inline-flex;
            align-items: flex-start;
            gap: 10px;
            cursor: pointer;
        }

        #{{ $uid }} .rj-form-checkbox-wrap input {
            -webkit-appearance: none;
            appearance: none;
            position: relative;
            flex-shrink: 0;
            width: 19px;
            height: 19px;
            margin: 1px 0 0;
            border-radius: 5px;
            border: 1.5px solid var(--cf-border);
            background: #ffffff;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        #{{ $uid }} .rj-form-checkbox-wrap input::after {
            content: '';
            position: absolute;
            left: 6px;
            top: 2px;
            width: 4px;
            height: 9px;
            border: solid #ffffff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg) scale(0);
            transition: transform 0.25s cubic-bezier(.2, 1.4, .4, 1);
        }

        #{{ $uid }} .rj-form-checkbox-wrap input:checked {
            background: var(--cf-accent);
            border-color: var(--cf-accent);
            box-shadow: 0 4px 12px rgba(176, 92, 58, 0.25);
        }

        #{{ $uid }} .rj-form-checkbox-wrap input:checked::after {
            transform: rotate(45deg) scale(1);
        }

        #{{ $uid }} .rj-form-checkbox-wrap input:focus-visible {
            box-shadow: 0 0 0 3px rgba(176, 92, 58, 0.2);
        }

        #{{ $uid }} .rj-form-checkbox-text {
            font-size: 14px;
            line-height: 1.5;
            color: {{ $textColor }};
            opacity: 0.85;
        }

        #{{ $uid }} .rj-form-help {
            font-size: 12px;
            line-height: 1.45;
            color: {{ $textColor }};
            opacity: 0.55;
        }

        #{{ $uid }} .rj-form-actions {
            display: flex;
            justify-content: flex-start;
            padding-top: 6px;
        }

        #{{ $uid }} .rj-form-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 30px;
            border: 0;
            border-radius: 999px;
            background: var(--cf-accent);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(176, 92, 58, 0.28);
            transition: transform 0.25s ease, box-shadow 0.25s ease, opacity 0.25s ease;
        }

        #{{ $uid }} .rj-form-submit svg {
            width: 16px;
            height: 16px;
            transition: transform 0.25s ease;
        }

        #{{ $uid }} .rj-form-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(176, 92, 58, 0.36);
        }

        #{{ $uid }} .rj-form-submit:hover svg {
            transform: translateX(3px);
        }

        #{{ $uid }} .rj-form-submit:active {
            transform: translateY(0);
        }

        #{{ $uid }} .rj-form-submit.is-sending {
            opacity: 0.72;
            cursor: progress;
        }

        #{{ $uid }} .rj-form-submit:disabled {
            cursor: progress;
        }

        #{{ $uid }} .rj-form-alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.5;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.32);
            color: #991b1b;
        }

        #{{ $uid }} .rj-form-success {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.5;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #065f46;
        }

        #{{ $uid }} .rj-lb-cf-fallback {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: clamp(12px, 2vw, 24px) 0;
        }

        #{{ $uid }} .rj-lb-cf-fb-icon {
            width: 44px;
            height: 44px;
            color: var(--cf-accent);
            opacity: 0.75;
            margin-bottom: 16px;
        }

        #{{ $uid }} .rj-lb-cf-fb-title {
            margin: 0 0 10px;
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-weight: 700;
            font-size: clamp(19px, 1.8vw, 24px);
            line-height: 1.3;
            color: {{ $textColor }};
        }

        #{{ $uid }} .rj-lb-cf-fb-text {
            margin: 0 0 24px;
            max-width: 420px;
            font-size: 14.5px;
            line-height: 1.65;
            color: {{ $textColor }};
            opacity: 0.78;
        }

        #{{ $uid }} .rj-lb-cf-fb-links {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        #{{ $uid }} .rj-lb-cf-fb-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 26px;
            border-radius: 999px;
            background: var(--cf-accent);
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 8px 22px rgba(176, 92, 58, 0.25);
            transition: transform 0.25s ease, opacity 0.25s ease;
        }

        #{{ $uid }} .rj-lb-cf-fb-btn:hover {
            transform: translateY(-2px);
            opacity: 0.92;
        }

        #{{ $uid }} .rj-lb-cf-fb-support {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-top: 24px;
            padding-top: 18px;
            width: 100%;
            border-top: 1px solid var(--cf-border);
            font-size: 13px;
            color: {{ $textColor }};
            opacity: 0.65;
        }

        #{{ $uid }} .rj-lb-cf-fb-support p {
            margin: 0 0 2px;
        }

        #{{ $uid }} .rj-lb-cf-fb-support a {
            color: var(--cf-accent);
            text-decoration: none;
            opacity: 1;
        }

        #{{ $uid }} .rj-lb-cf-fb-support a:hover {
            text-decoration: underline;
        }

        @media (max-width: 960px) {
            #{{ $uid }} .rj-lb-cf-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            #{{ $uid }} .rj-lb-cf-visual {
                order: 2;
            }

            #{{ $uid }} .rj-lb-cf-panel {
                order: 1;
            }

            #{{ $uid }} .rj-lb-cf-art {
                max-width: 360px;
            }
        }

        @media (max-width: 640px) {
            #{{ $uid }} .rj-form-row {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            #{{ $uid }} .rj-form-submit {
                width: 100%;
            }

            #{{ $uid }} .rj-lb-cf-panel {
                padding: 20px 16px;
                border-radius: 18px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }} .rj-form-input,
            #{{ $uid }} .rj-form-submit,
            #{{ $uid }} .rj-form-submit svg,
            #{{ $uid }} .rj-form-checkbox-wrap input,
            #{{ $uid }} .rj-lb-cf-fb-btn {
                transition: none !important;
            }
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var paths = root.querySelectorAll('.cf-p');
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (paths.length && !reduce) {
            var items = [];
            paths.forEach(function (el, idx) {
                var len = 0;
                try { len = el.getTotalLength(); } catch (e) { len = 800; }
                if (!len) len = 800;

                el.style.strokeDasharray = len;
                el.style.strokeDashoffset = len;

                var delay = (idx % 6) * 90;
                if (el.classList.contains('cf-body') || el.classList.contains('cf-arm')) {
                    delay += 260;
                } else if (el.classList.contains('cf-phone') || el.classList.contains('cf-heart')) {
                    delay += 520;
                }

                items.push({ el: el, len: len, delay: delay });
            });

            var started = false;
            var totalDuration = 1400;

            function draw() {
                if (started) return;
                started = true;
                var startTime = performance.now();

                function tick(now) {
                    var elapsed = now - startTime;
                    var done = true;

                    items.forEach(function (item) {
                        var t = (elapsed - item.delay) / (totalDuration * 0.7);
                        if (t < 0) {
                            done = false;
                            return;
                        }
                        if (t > 1) t = 1;
                        if (t < 1) done = false;

                        var eased = 1 - Math.pow(1 - t, 3);
                        item.el.style.strokeDashoffset = (item.len * (1 - eased)).toFixed(2);
                    });

                    if (!done) {
                        requestAnimationFrame(tick);
                    }
                }

                requestAnimationFrame(tick);
            }

            if (!('IntersectionObserver' in window)) {
                draw();
            } else {
                var io = new IntersectionObserver(function (entries) {
                    if (entries[0].isIntersecting) {
                        draw();
                        io.disconnect();
                    }
                }, { threshold: 0.2 });
                io.observe(root);
            }
        }

        var form = root.querySelector('.rj-custom-form');
        if (!form) return;

        var alertEl = form.querySelector('.rj-form-alert');
        var successEl = form.querySelector('.rj-form-success');
        var submitBtn = form.querySelector('.rj-form-submit');
        var busy = false;

        function showAlert(text) {
            if (!alertEl) {
                alertEl = document.createElement('div');
                alertEl.className = 'rj-form-alert';
                form.insertBefore(alertEl, form.firstChild);
            }
            alertEl.textContent = text;
            alertEl.style.display = 'block';
            if (successEl) successEl.style.display = 'none';
        }

        function showSuccess(text) {
            if (!successEl) {
                successEl = document.createElement('div');
                successEl.className = 'rj-form-success';
                form.insertBefore(successEl, form.firstChild);
            }
            successEl.textContent = text;
            successEl.style.display = 'block';
            if (alertEl) alertEl.style.display = 'none';
        }

        function clearMessages() {
            if (alertEl) alertEl.style.display = 'none';
            if (successEl) successEl.style.display = 'none';
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (busy) return;

            busy = true;
            clearMessages();
            if (submitBtn) {
                submitBtn.classList.add('is-sending');
                submitBtn.disabled = true;
            }

            var fd = new FormData(form);
            var tokenEl = form.querySelector('input[name="_token"]');
            var headers = {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            };
            if (tokenEl) headers['X-CSRF-TOKEN'] = tokenEl.value;

            fetch(form.action, {
                method: 'POST',
                body: fd,
                headers: headers,
                credentials: 'same-origin'
            })
            .then(function (res) {
                return res.json().catch(function () { return {}; }).then(function (data) {
                    return { ok: res.ok, status: res.status, data: data };
                });
            })
            .then(function (r) {
                if (r.ok && r.data && r.data.success) {
                    showSuccess(r.data.message || @js(__('Thank you! Your message has been sent.')));
                    form.reset();
                } else if (r.status === 422 && r.data && r.data.errors) {
                    var keys = Object.keys(r.data.errors);
                    var first = keys.length ? (r.data.errors[keys[0]][0] || '') : '';
                    showAlert(first || (r.data.message || @js(__('Please check the fields below and try again.'))));
                } else {
                    showAlert((r.data && r.data.message) || @js(__('Something went wrong. Please try again.')));
                }
            })
            .catch(function () {
                showAlert(@js(__('Network error. Please try again.')));
            })
            .finally(function () {
                busy = false;
                if (submitBtn) {
                    submitBtn.classList.remove('is-sending');
                    submitBtn.disabled = false;
                }
            });
        });
    })();
    </script>
</section>