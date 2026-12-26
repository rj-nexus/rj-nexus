@extends('admin.settings.layout')

@section('settings')
@php
    $default = config('app.locale');
    $btnMain = 'lng-btn lng-main bg-gradient-to-r from-rj-purple to-rj-pink';
@endphp

<div class="lng" x-data="languageSettings()" @keydown.window="keys($event)">

    <div class="lng-find" role="search">
        <input type="search" x-ref="q" x-model="q" @input="find()" placeholder="{{ __('Search') }}" aria-label="{{ __('Search') }}" autocomplete="off">
        <span x-show="q" x-cloak x-text="total ? (index + 1) + '/' + total : '0/0'"></span>
        <button type="button" class="lng-btn" @click="step(-1)" aria-label="{{ __('Previous') }}">↑</button>
        <button type="button" class="lng-btn" @click="step(1)" aria-label="{{ __('Next') }}">↓</button>
    </div>

    {{-- Quraşdırılmış dillər --}}
    <section class="lng-card">
        <header>
            <h2>{{ __('Languages') }}</h2>
            <p>{{ __('Manage installed languages and translate them.') }} ({{ count($data['locales']) }} {{ __('installed') }})</p>
        </header>

        @foreach($data['locales'] as $loc)
            @php($flag = rj_lang_flag_url($loc))
            <div class="lng-row" data-find="{{ rj_lang_name($loc) }} {{ $loc }}" x-data="{ panel: '' }">
                <div class="lng-line">
                    <div class="lng-id">
                        <span class="lng-flag">@if($flag)<img src="{{ $flag }}" alt="">@else{{ strtoupper($loc) }}@endif</span>
                        <strong>{{ rj_lang_name($loc) }}</strong>
                        <small>{{ strtoupper($loc) }}</small>
                        @if($loc === $default)<small>{{ __('Default language') }}</small>@endif
                    </div>
                    <div class="lng-actions">
                        <button type="button" class="lng-btn" @click="panel = panel === 'flag' ? '' : 'flag'">{{ __('Flag') }}</button>
                        <button type="button" class="lng-btn" @click="panel = panel === 'name' ? '' : 'name'">{{ __('Name') }}</button>
                        <a class="lng-btn" href="{{ route('admin.settings.language.translations', $loc) }}">{{ __('Translate') }}</a>
                        @if($loc !== $default)
                            <button type="button" class="lng-btn lng-danger" @click="askRemove(@js($loc), @js(rj_lang_name($loc)))" aria-label="{{ __('Remove') }}">×</button>
                        @endif
                    </div>
                </div>

                <form x-show="panel === 'flag'" x-cloak class="lng-sub" method="POST" action="{{ route('admin.settings.language.meta', $loc) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="flag" accept=".svg,.png,.jpg,.jpeg,.webp" required>
                    <button type="submit" class="{{ $btnMain }}">{{ __('Upload') }}</button>
                    <p>{{ __('Recommended: SVG or PNG, max 512KB.') }}</p>
                </form>

                <form x-show="panel === 'name'" x-cloak class="lng-sub" method="POST" action="{{ route('admin.settings.language.meta', $loc) }}">
                    @csrf
                    <input type="text" name="name" value="{{ rj_get_option('lang_name_' . $loc, '') }}" placeholder="{{ __('e.g. Azərbaycan dili') }}">
                    <button type="submit" class="{{ $btnMain }}">{{ __('Save') }}</button>
                </form>
            </div>
        @endforeach

        <form class="lng-foot" method="POST" action="{{ route('admin.settings.language.add') }}">
            @csrf
            <input type="text" name="locale" required pattern="[a-z]{2}(_[A-Z]{2})?" placeholder="{{ __('e.g. de, fr, es') }}" autocapitalize="none">
            <button type="submit" class="{{ $btnMain }}">+ {{ __('Add Language') }}</button>
            <p>{{ __('Use ISO 639-1 code (lowercase), e.g. de, fr, es, ja') }}</p>
        </form>
    </section>

    {{-- Frontend dilləri --}}
    <form class="lng-card" method="POST" action="{{ route('admin.settings.language.frontend-locales') }}">
        @csrf
        @method('PUT')
        <header>
            <h2>{{ __('Frontend Languages') }}</h2>
            <p>{{ __('Select which languages appear in the frontend language switcher. Admin panel always shows all installed languages.') }}</p>
        </header>
        <div class="lng-grid">
            @foreach($data['locales'] as $loc)
                @php($flag = rj_lang_flag_url($loc))
                <label class="lng-pick" data-find="{{ rj_lang_name($loc) }} {{ $loc }}">
                    <span class="lng-flag">@if($flag)<img src="{{ $flag }}" alt="">@else{{ strtoupper($loc) }}@endif</span>
                    <span class="lng-text">
                        <strong>{{ rj_lang_name($loc) }}</strong>
                        <small>{{ strtoupper($loc) }} @if($loc === $default) · {{ __('Default') }} @endif</small>
                    </span>
                    <input type="checkbox" name="frontend_locales[]" value="{{ $loc }}" @checked(in_array($loc, $data['frontend_locales'] ?? [], true))>
                </label>
            @endforeach
        </div>
        <div class="lng-foot">
            <p>{{ __('If none are selected, only the default language will be available in the frontend switcher.') }}</p>
            <button type="submit" class="{{ $btnMain }}">{{ __('Save') }}</button>
        </div>
    </form>

    {{-- Dil və AI parametrləri --}}
    <form method="POST" action="{{ route('admin.settings.language.update') }}" class="lng-stack">
        @csrf
        @method('PUT')

        <section class="lng-card">
            <header>
                <h2>{{ __('Language Settings') }}</h2>
                <p>{{ __('Configure admin and frontend languages.') }}</p>
            </header>
            <div class="lng-grid">
                @foreach(['admin_locale' => __('Admin Language'), 'frontend_locale' => __('Frontend Language')] as $field => $title)
                    <label class="lng-field">
                        <span>{{ $title }}</span>
                        <select name="{{ $field }}">
                            @foreach($data['locales'] as $loc)
                                <option value="{{ $loc }}" @selected(($options[$field] ?? $default) === $loc)>{{ rj_lang_name($loc) }}</option>
                            @endforeach
                        </select>
                    </label>
                @endforeach
            </div>
            @foreach([
                ['auto_detect_locale', __('Auto-detect browser language'), __('Automatically set locale based on visitor browser.')],
                ['rtl_support', __('Enable RTL support'), __('For right-to-left languages like Arabic, Hebrew.')],
            ] as [$field, $title, $hint])
                <label class="lng-switch">
                    <span><strong>{{ $title }}</strong><small>{{ $hint }}</small></span>
                    <input type="checkbox" name="{{ $field }}" value="1" @checked(($options[$field] ?? '0') === '1')>
                </label>
            @endforeach
        </section>

        <section class="lng-card">
            <header>
                <h2>{{ __('AI Translation') }}</h2>
                <p>{{ __('Translate missing strings automatically using AI.') }}</p>
            </header>
            @foreach([
                ['ai_translation_enabled', __('Enable AI translation'), __('Use OpenRouter to translate missing translation keys.')],
                ['ai_translation_auto', __('Auto-translate on save'), __('Translate new keys immediately when they are added.')],
            ] as [$field, $title, $hint])
                <label class="lng-switch">
                    <span><strong>{{ $title }}</strong><small>{{ $hint }}</small></span>
                    <input type="checkbox" name="{{ $field }}" value="1" @checked(($options[$field] ?? '0') === '1')>
                </label>
            @endforeach
            <div class="lng-foot">
                <p>{{ __('AI provider is configured in') }} <a href="{{ route('admin.settings.ai') }}" class="text-rj-purple">{{ __('Settings → AI') }}</a></p>
            </div>
        </section>

        <div class="lng-bar">
            <button type="submit" class="{{ $btnMain }}">{{ __('Save Changes') }}</button>
        </div>
    </form>

    @foreach($data['locales'] as $loc)
        @if($loc !== $default)
            <form method="POST" action="{{ route('admin.settings.language.remove', $loc) }}" id="del-lang-{{ $loc }}" hidden>
                @csrf
                @method('DELETE')
            </form>
        @endif
    @endforeach

    <div class="lng-modal" x-show="remove" x-cloak @keydown.escape.window="remove = null">
        <div @click.outside="remove = null">
            <h3>{{ __('Remove this language?') }}</h3>
            <p x-text="remove ? @js(__('Are you sure you want to remove')) + ' &quot;' + remove.name + '&quot; (' + remove.code.toUpperCase() + ')? ' + @js(__('All translation files for this language will be deleted. This action cannot be undone.')) : ''"></p>
            <div class="lng-actions">
                <button type="button" class="lng-btn" @click="remove = null">{{ __('Cancel') }}</button>
                <button type="button" class="lng-btn lng-red" @click="document.getElementById('del-lang-' + remove.code).submit()">{{ __('Remove Language') }}</button>
            </div>
        </div>
    </div>
</div>

<style>
    .lng, .lng .lng-stack { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
    .lng *, .lng *::before, .lng *::after { box-sizing: border-box; }
    .lng [x-cloak] { display: none !important; }
    .lng h2, .lng h3, .lng p { margin: 0; }
    .lng h2 { font-size: 16px; font-weight: 600; }
    .lng p, .lng small { font-size: 12px; color: #6b7280; }

    .lng .lng-find { position: sticky; top: 8px; z-index: 20; display: flex; align-items: center; gap: 6px; max-width: 420px; padding: 6px; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; }
    .lng .lng-find input { flex: 1; min-width: 0; border: 0; font-size: 16px; }

    .lng .lng-card { background: #fff; border: 1px solid #f0f0f3; border-radius: 16px; }
    .lng header, .lng .lng-row, .lng .lng-foot { padding: 14px 18px; border-bottom: 1px solid #f0f0f3; }
    .lng .lng-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; border: 0; }
    .lng .lng-line { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
    .lng .lng-id { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; min-width: 0; }
    .lng .lng-flag { display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; flex-shrink: 0; overflow: hidden; border-radius: 50%; background: #f3f4f6; font-size: 11px; font-weight: 700; }
    .lng .lng-flag img { width: 100%; height: 100%; object-fit: cover; }
    .lng .lng-actions { display: flex; gap: 6px; }

    .lng .lng-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 40px; min-height: 40px; padding: 0 12px; border: 1px solid #e5e7eb; border-radius: 9px; background-color: #fff; font-size: 13px; font-weight: 500; white-space: nowrap; cursor: pointer; }
    .lng .lng-main { border: 0; color: #fff; }
    .lng .lng-danger { color: #dc2626; font-size: 18px; }
    .lng .lng-red { border: 0; background: #dc2626; color: #fff; }

    .lng .lng-sub { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 12px; padding: 12px; background: #f9fafb; border-radius: 12px; }
    .lng .lng-sub input { flex: 1 1 200px; min-width: 0; }
    .lng .lng-sub p { flex-basis: 100%; }
    .lng input[type="text"], .lng select { width: 100%; min-height: 42px; border: 1px solid #d1d5db; border-radius: 9px; font-size: 16px; }
    .lng .lng-foot input[type="text"] { width: 180px; }

    .lng .lng-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 230px), 1fr)); gap: 12px; padding: 16px 18px; }
    .lng .lng-pick { display: flex; align-items: center; gap: 10px; margin: 0; padding: 10px 12px; border: 1px solid #e5e7eb; border-radius: 12px; cursor: pointer; }
    .lng .lng-pick:has(:checked) { border-color: #7c3aed; background: #f5f3ff; }
    .lng .lng-text { flex: 1; min-width: 0; }
    .lng .lng-text strong, .lng .lng-text small, .lng .lng-switch strong, .lng .lng-switch small { display: block; }
    .lng .lng-text strong, .lng .lng-switch strong { font-size: 14px; }
    .lng input[type="checkbox"] { width: 22px; height: 22px; flex-shrink: 0; accent-color: #7c3aed; cursor: pointer; }
    .lng .lng-field span { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; }

    .lng .lng-switch { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin: 0; padding: 14px 18px; border-top: 1px solid #f0f0f3; cursor: pointer; }
    .lng .lng-switch input[type="checkbox"] { appearance: none; position: relative; width: 48px; height: 26px; margin: 0; padding: 0; border: 0; border-radius: 99px; background: #d1d5db; transition: background-color .2s; }
    .lng .lng-switch input[type="checkbox"]::after { content: ''; position: absolute; top: 3px; inset-inline-start: 3px; width: 20px; height: 20px; border-radius: 50%; background: #fff; transition: inset-inline-start .2s; }
    .lng .lng-switch input[type="checkbox"]:checked { background: #7c3aed; }
    .lng .lng-switch input[type="checkbox"]:checked::after { inset-inline-start: 25px; }

    .lng .lng-bar { position: sticky; bottom: calc(var(--rj-bn-h, 0px) + 12px + env(safe-area-inset-bottom, 0px)); z-index: 10; display: flex; justify-content: flex-end; padding: 10px; background: #fff; border: 1px solid #f0f0f3; border-radius: 14px; box-shadow: 0 8px 24px rgba(0, 0, 0, .08); }

    .lng .lng-hit { background-color: #fef9c3 !important; }
    .lng .lng-now { outline: 2px solid #f59e0b; outline-offset: -2px; }

    .lng .lng-modal { position: fixed; inset: 0; z-index: 110; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(17, 24, 39, .6); }
    .lng .lng-modal > div { width: 100%; max-width: 420px; padding: 20px; background: #fff; border-radius: 16px; }
    .lng .lng-modal p { margin: 8px 0 18px; font-size: 14px; }
    .lng .lng-modal .lng-actions { justify-content: flex-end; }

    @media (max-width: 640px) {
        .lng .lng-actions { width: 100%; }
        .lng .lng-actions .lng-btn:not(.lng-danger) { flex: 1; padding: 0 8px; }
        .lng .lng-sub .lng-btn, .lng .lng-foot .lng-btn, .lng .lng-bar .lng-btn { width: 100%; }
        .lng .lng-foot input[type="text"] { width: 100%; }
        .lng .lng-modal { align-items: flex-end; padding: 0 0 var(--rj-bn-h, 0px); }
    }
</style>

<script>
function languageSettings() {
    // "Azərbaycan" sözü "azer" yazanda da tapılsın
    const plain = s => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/ə/g, 'e').replace(/ı/g, 'i').trim();

    return {
        remove: null,
        q: '',
        hits: [],
        total: 0,
        index: 0,

        askRemove(code, name) {
            this.remove = { code, name };
        },
        find() {
            const all = [...this.$root.querySelectorAll('[data-find]')];
            const q = plain(this.q);
            all.forEach(el => el.classList.remove('lng-hit', 'lng-now'));
            this.hits = q ? all.filter(el => plain(el.dataset.find).includes(q)) : [];
            this.hits.forEach(el => el.classList.add('lng-hit'));
            this.total = this.hits.length;
            this.index = 0;
            this.show();
        },
        show() {
            this.hits.forEach(el => el.classList.remove('lng-now'));
            const el = this.hits[this.index];
            if (!el) return;
            el.classList.add('lng-now');
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        },
        step(dir) {
            if (!this.total) return;
            this.index = (this.index + dir + this.total) % this.total;
            this.show();
        },
        // Enter / F3 növbəti, Shift ilə əvvəlki, Esc təmizləyir
        keys(e) {
            const inSearch = e.target === this.$refs.q;
            if ((e.key === 'F3' && this.q) || (e.key === 'Enter' && inSearch)) {
                e.preventDefault();
                this.step(e.shiftKey ? -1 : 1);
            } else if (e.key === 'Escape' && inSearch) {
                this.q = '';
                this.find();
            }
        },
    };
}
</script>
@endsection