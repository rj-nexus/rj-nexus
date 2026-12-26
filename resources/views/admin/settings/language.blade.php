@extends('admin.settings.layout')

@section('settings')
@php
    $langList = collect($data['locales'])->map(fn ($l) => [$l, rj_lang_name($l)])->values();
@endphp
<style>
    /* ===== Toggle switch (pure CSS, does not rely on Tailwind peer variants) ===== */
    .rj-sw { position: relative; display: inline-block; width: 48px; height: 26px; flex-shrink: 0; }
    .rj-sw input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; z-index: 3; }
    .rj-sw-track { position: absolute; inset: 0; border-radius: 9999px; background: #d1d5db; box-shadow: inset 0 1px 3px rgba(0,0,0,.12); transition: box-shadow .25s ease; }
    .rj-sw-fill { position: absolute; inset: 0; border-radius: 9999px; opacity: 0; transition: opacity .25s ease; pointer-events: none; }
    .rj-sw-knob { position: absolute; top: 3px; inset-inline-start: 3px; width: 20px; height: 20px; border-radius: 9999px; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.3); transition: transform .25s cubic-bezier(.4,0,.2,1); pointer-events: none; z-index: 2; }
    .rj-sw input:checked ~ .rj-sw-fill { opacity: 1; }
    .rj-sw input:checked ~ .rj-sw-knob { transform: translateX(22px); }
    [dir="rtl"] .rj-sw input:checked ~ .rj-sw-knob { transform: translateX(-22px); }
    .rj-sw input:focus-visible ~ .rj-sw-track { box-shadow: 0 0 0 4px rgba(124,58,237,.22); }
    .rj-sw:active .rj-sw-knob { width: 24px; }
    .rj-sw:active input:checked ~ .rj-sw-knob { transform: translateX(18px); }
    [dir="rtl"] .rj-sw:active input:checked ~ .rj-sw-knob { transform: translateX(-18px); }

    /* ===== Frontend language cards (pure CSS) ===== */
    .rj-lc { position: relative; display: block; cursor: pointer; }
    .rj-lc input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; z-index: 3; }
    .rj-lc-sel { position: absolute; inset: 0; border-radius: 12px; opacity: 0; pointer-events: none; transition: opacity .15s ease; }
    .rj-lc-tick { opacity: 0; transform: scale(.6); transition: opacity .15s ease, transform .2s cubic-bezier(.34,1.56,.64,1); }
    .rj-lc input:checked ~ .rj-lc-sel { opacity: 1; }
    .rj-lc input:checked ~ .rj-lc-box .rj-lc-tick { opacity: 1; transform: none; }
    .rj-lc input:focus-visible ~ .rj-lc-box { outline: 2px solid rgba(124,58,237,.5); outline-offset: 2px; }

    @media (prefers-reduced-motion: reduce) {
        .rj-sw-track, .rj-sw-fill, .rj-sw-knob, .rj-lc-sel, .rj-lc-tick { transition: none; }
    }
</style>

<div class="space-y-4 sm:space-y-6" x-data="languageSettings()">

    {{-- ============ INSTALLED LANGUAGES ============ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex items-center justify-between gap-3 sm:gap-4">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-900">{{ __('Languages') }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ __('Manage installed languages and translate them.') }}</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gray-100 text-xs font-medium text-gray-600 whitespace-nowrap flex-shrink-0">
                {{ count($data['locales']) }} {{ __('installed') }}
            </span>
        </div>

        {{-- Search --}}
        <div class="px-4 sm:px-6 py-3 border-b border-gray-100">
            <input type="search" x-model="q" placeholder="{{ __('Search languages...') }}" aria-label="{{ __('Search languages...') }}"
                   class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm py-2.5 sm:py-2">
        </div>

        <div class="divide-y divide-gray-100">
            @foreach ($data['locales'] as $loc)
                <div class="px-4 sm:px-6 py-4 hover:bg-gray-50/60 transition" x-data="{ nameOpen: false, flagOpen: false }"
                     x-show="matches(q, @js($loc), @js(rj_lang_name($loc)))">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">

                        {{-- Flag + name --}}
                        <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                            @php $flag = rj_lang_flag_url($loc); @endphp
                            <div class="flex-shrink-0 w-11 h-11 rounded-full overflow-hidden bg-gray-100 ring-2 ring-white shadow-md border border-gray-200">
                                @if ($flag)
                                    <img src="{{ $flag }}" alt="{{ strtoupper($loc) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-xs font-semibold text-gray-400">
                                        {{ strtoupper($loc) }}
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-sm font-semibold text-gray-900">{{ rj_lang_name($loc) }}</span>
                                    <span class="text-[11px] font-medium text-gray-500 bg-gray-100 rounded px-1.5 py-0.5">{{ strtoupper($loc) }}</span>
                                    @if ($loc === config('app.locale'))
                                        <span class="text-[11px] font-medium text-rj-purple bg-rj-purple/10 rounded-full px-2 py-0.5">{{ __('Default language') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2 sm:flex-shrink-0">
                            <button type="button" @click="flagOpen = !flagOpen; nameOpen = false"
                                    :class="flagOpen ? 'bg-gray-100 border-gray-400' : 'border-gray-200'"
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-3 py-2.5 sm:py-1.5 rounded-lg border text-xs font-medium text-gray-700 hover:bg-gray-50 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ __('Flag') }}
                            </button>

                            <button type="button" @click="nameOpen = !nameOpen; flagOpen = false"
                                    :class="nameOpen ? 'bg-gray-100 border-gray-400' : 'border-gray-200'"
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-3 py-2.5 sm:py-1.5 rounded-lg border text-xs font-medium text-gray-700 hover:bg-gray-50 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                {{ __('Name') }}
                            </button>

                            <a href="{{ route('admin.settings.language.translations', $loc) }}"
                               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-3 py-2.5 sm:py-1.5 rounded-lg bg-rj-purple/10 text-xs font-medium text-rj-purple hover:bg-rj-purple/20 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                                {{ __('Translate') }}
                            </a>

                            @if ($loc !== config('app.locale'))
                                <button type="button"
                                        @click="confirmRemove(@js($loc), @js(rj_lang_name($loc)))"
                                        class="inline-flex items-center justify-center w-10 h-10 sm:w-8 sm:h-8 flex-shrink-0 rounded-lg text-gray-400 bg-gray-50 sm:bg-transparent hover:text-red-600 hover:bg-red-50 transition"
                                        title="{{ __('Remove') }}" aria-label="{{ __('Remove') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Flag upload panel --}}
                    <div x-show="flagOpen" x-cloak x-transition class="mt-4 sm:ps-[60px]">
                        <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 sm:p-4">
                            <form method="POST" action="{{ route('admin.settings.language.meta', $loc) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row sm:items-center gap-3">
                                @csrf
                                <input type="file" name="flag" accept=".svg,.png,.jpg,.jpeg,.webp" required
                                       class="block w-full min-w-0 text-xs text-gray-500 file:me-3 file:py-2 sm:file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-rj-purple/10 file:text-rj-purple hover:file:bg-rj-purple/20 cursor-pointer">
                                <button type="submit" class="inline-flex items-center justify-center px-3.5 py-2.5 sm:py-1.5 rounded-lg bg-gray-900 text-white text-xs font-medium hover:bg-gray-800 transition whitespace-nowrap">
                                    {{ __('Upload') }}
                                </button>
                            </form>
                            <p class="text-xs text-gray-400 mt-2">{{ __('Recommended: SVG or PNG, max 512KB.') }}</p>
                        </div>
                    </div>

                    {{-- Name panel --}}
                    <div x-show="nameOpen" x-cloak x-transition class="mt-4 sm:ps-[60px]">
                        <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 sm:p-4">
                            <form method="POST" action="{{ route('admin.settings.language.meta', $loc) }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
                                @csrf
                                <input type="text" name="name" value="{{ rj_get_option('lang_name_' . $loc, '') }}"
                                       placeholder="{{ __('e.g. Azərbaycan dili') }}"
                                       class="flex-1 min-w-0 rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm py-2.5 sm:py-2">
                                <button type="submit" class="inline-flex items-center justify-center px-3.5 py-2.5 sm:py-2 rounded-lg bg-gray-900 text-white text-xs font-medium hover:bg-gray-800 transition whitespace-nowrap">
                                    {{ __('Save') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- No results --}}
        <p x-cloak x-show="!@js($langList).some(l => matches(q, l[0], l[1]))"
           class="px-4 sm:px-6 py-6 text-center text-sm text-gray-400">{{ __('No languages found.') }}</p>

        {{-- Add language --}}
        <div class="px-4 sm:px-6 py-4 border-t border-gray-100 bg-gray-50">
            <form method="POST" action="{{ route('admin.settings.language.add') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3">
                @csrf
                <input type="text" name="locale" required placeholder="{{ __('e.g. de, fr, es') }}"
                       pattern="[a-z]{2}(_[A-Z]{2})?"
                       class="w-full sm:w-40 rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm font-mono lowercase py-2.5 sm:py-2">
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium shadow-sm hover:opacity-90 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Add Language') }}
                </button>
                <p class="text-xs text-gray-500">{{ __('Use ISO 639-1 code (lowercase), e.g. de, fr, es, ja') }}</p>
            </form>
        </div>
    </div>

    {{-- ============ FRONTEND LANGUAGES ============ --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-900">{{ __('Frontend Languages') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('Select which languages appear in the frontend language switcher. Admin panel always shows all installed languages.') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.language.frontend-locales') }}">
            @csrf
            @method('PUT')

            {{-- Search (no name attribute, so it is not submitted) --}}
            <div class="px-4 sm:px-6 pt-4">
                <input type="search" x-model="fq" @keydown.enter.prevent placeholder="{{ __('Search languages...') }}" aria-label="{{ __('Search languages...') }}"
                       class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm py-2.5 sm:py-2">
            </div>

            <div class="p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                @foreach ($data['locales'] as $loc)
                    @php
                        $isChecked = in_array($loc, $data['frontend_locales'] ?? [], true);
                        $flag = rj_lang_flag_url($loc);
                    @endphp
                    <label class="rj-lc" x-show="matches(fq, @js($loc), @js(rj_lang_name($loc)))">
                        <input type="checkbox" name="frontend_locales[]" value="{{ $loc }}" {{ $isChecked ? 'checked' : '' }}>

                        {{-- selected state overlay (shown via CSS :checked) --}}
                        <span class="rj-lc-sel border-2 border-rj-purple bg-rj-purple/5"></span>

                        <div class="rj-lc-box flex items-center gap-3 px-4 py-3 rounded-xl border border-gray-200 bg-white hover:border-gray-300 transition">
                            <div class="flex-shrink-0 w-9 h-9 rounded-full overflow-hidden bg-gray-100 ring-2 ring-white shadow border border-gray-200">
                                @if ($flag)
                                    <img src="{{ $flag }}" alt="{{ strtoupper($loc) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-[10px] font-semibold text-gray-400">
                                        {{ strtoupper($loc) }}
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium text-gray-900 truncate">{{ rj_lang_name($loc) }}</div>
                                <div class="text-[11px] text-gray-400">
                                    {{ strtoupper($loc) }}@if ($loc === config('app.locale')) · {{ __('Default') }}@endif
                                </div>
                            </div>

                            {{-- check indicator --}}
                            <div class="relative flex-shrink-0 w-5 h-5 rounded-full border border-gray-300">
                                <span class="rj-lc-tick absolute -inset-px rounded-full bg-rj-purple text-white flex items-center justify-center">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>

            <p x-cloak x-show="!@js($langList).some(l => matches(fq, l[0], l[1]))"
               class="px-4 sm:px-6 pb-6 text-center text-sm text-gray-400">{{ __('No languages found.') }}</p>

            <div class="px-4 sm:px-6 py-4 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                <p class="text-xs text-gray-500">{{ __('If none are selected, only the default language will be available in the frontend switcher.') }}</p>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium shadow-sm hover:opacity-90 transition whitespace-nowrap">
                    {{ __('Save') }}
                </button>
            </div>
        </form>
    </div>

    {{-- ============ LANGUAGE + AI SETTINGS ============ --}}
    <form method="POST" action="{{ route('admin.settings.language.update') }}" class="space-y-4 sm:space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-900">{{ __('Language Settings') }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ __('Configure admin and frontend languages.') }}</p>
            </div>

            <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Admin Language') }}</label>
                        <select name="admin_locale" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm py-2.5">
                            @foreach ($data['locales'] as $loc)
                                <option value="{{ $loc }}" {{ ($options['admin_locale'] ?? config('app.locale')) === $loc ? 'selected' : '' }}>
                                    {{ rj_lang_name($loc) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Frontend Language') }}</label>
                        <select name="frontend_locale" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm py-2.5">
                            @foreach ($data['locales'] as $loc)
                                <option value="{{ $loc }}" {{ ($options['frontend_locale'] ?? config('app.locale')) === $loc ? 'selected' : '' }}>
                                    {{ rj_lang_name($loc) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-2 divide-y divide-gray-100">
                    {{-- Auto-detect --}}
                    <label class="flex items-center justify-between gap-4 sm:gap-6 py-4 cursor-pointer">
                        <span class="min-w-0">
                            <span class="block text-sm font-medium text-gray-800">{{ __('Auto-detect browser language') }}</span>
                            <span class="block text-xs text-gray-500 mt-0.5">{{ __('Automatically set locale based on visitor browser.') }}</span>
                        </span>
                        <span class="rj-sw">
                            <input type="checkbox" name="auto_detect_locale" value="1" {{ ($options['auto_detect_locale'] ?? '0') === '1' ? 'checked' : '' }}>
                            <span class="rj-sw-track"></span>
                            <span class="rj-sw-fill bg-rj-purple"></span>
                            <span class="rj-sw-knob"></span>
                        </span>
                    </label>

                    {{-- RTL --}}
                    <label class="flex items-center justify-between gap-4 sm:gap-6 py-4 cursor-pointer">
                        <span class="min-w-0">
                            <span class="block text-sm font-medium text-gray-800">{{ __('Enable RTL support') }}</span>
                            <span class="block text-xs text-gray-500 mt-0.5">{{ __('For right-to-left languages like Arabic, Hebrew.') }}</span>
                        </span>
                        <span class="rj-sw">
                            <input type="checkbox" name="rtl_support" value="1" {{ ($options['rtl_support'] ?? '0') === '1' ? 'checked' : '' }}>
                            <span class="rj-sw-track"></span>
                            <span class="rj-sw-fill bg-rj-purple"></span>
                            <span class="rj-sw-knob"></span>
                        </span>
                    </label>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100">
                <h2 class="text-base font-semibold text-gray-900">{{ __('AI Translation') }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ __('Translate missing strings automatically using AI.') }}</p>
            </div>

            <div class="px-4 sm:px-6 divide-y divide-gray-100">
                <label class="flex items-center justify-between gap-4 sm:gap-6 py-4 cursor-pointer">
                    <span class="min-w-0">
                        <span class="block text-sm font-medium text-gray-800">{{ __('Enable AI translation') }}</span>
                        <span class="block text-xs text-gray-500 mt-0.5">{{ __('Use OpenRouter to translate missing translation keys.') }}</span>
                    </span>
                    <span class="rj-sw">
                        <input type="checkbox" name="ai_translation_enabled" value="1" {{ ($options['ai_translation_enabled'] ?? '0') === '1' ? 'checked' : '' }}>
                        <span class="rj-sw-track"></span>
                        <span class="rj-sw-fill bg-rj-purple"></span>
                        <span class="rj-sw-knob"></span>
                    </span>
                </label>

                <label class="flex items-center justify-between gap-4 sm:gap-6 py-4 cursor-pointer">
                    <span class="min-w-0">
                        <span class="block text-sm font-medium text-gray-800">{{ __('Auto-translate on save') }}</span>
                        <span class="block text-xs text-gray-500 mt-0.5">{{ __('Translate new keys immediately when they are added.') }}</span>
                    </span>
                    <span class="rj-sw">
                        <input type="checkbox" name="ai_translation_auto" value="1" {{ ($options['ai_translation_auto'] ?? '0') === '1' ? 'checked' : '' }}>
                        <span class="rj-sw-track"></span>
                        <span class="rj-sw-fill bg-rj-purple"></span>
                        <span class="rj-sw-knob"></span>
                    </span>
                </label>
            </div>

            <div class="px-4 sm:px-6 py-4 border-t border-gray-100 bg-gray-50">
                <p class="text-xs text-gray-500">
                    {{ __('AI provider is configured in') }}
                    <a href="{{ route('admin.settings.ai') }}" class="text-rj-purple font-medium hover:underline">{{ __('Settings → AI') }}</a>
                </p>
            </div>
        </div>

        {{-- Sticky save bar (sits above the mobile bottom navigation) --}}
        <div class="sticky z-10" style="bottom: calc(var(--rj-bn-h, 0px) + 16px + env(safe-area-inset-bottom, 0px));">
            <div class="flex items-center justify-end gap-3 rounded-2xl bg-white/90 backdrop-blur border border-gray-100 shadow-lg px-3 sm:px-5 py-3">
                <button type="submit" class="inline-flex items-center justify-center w-full sm:w-auto px-5 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium shadow-sm hover:opacity-90 active:scale-[.99] transition">
                    {{ __('Save Changes') }}
                </button>
            </div>
        </div>

    </form>

    @foreach ($data['locales'] as $loc)
        @if ($loc !== config('app.locale'))
            <form method="POST" action="{{ route('admin.settings.language.remove', $loc) }}" id="del-lang-{{ $loc }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endif
    @endforeach

    {{-- Confirm dialog: bottom sheet on mobile, centered modal on desktop --}}
    <div x-show="confirm.show" x-cloak x-transition.opacity.duration.150ms
         class="fixed inset-0 z-[110] flex items-end sm:items-center justify-center bg-gray-900/60 backdrop-blur-sm sm:p-4"
         @keydown.escape.window="confirm.show = false">
        <div x-show="confirm.show"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
             class="w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl overflow-hidden"
             style="padding-bottom: env(safe-area-inset-bottom, 0px);"
             @click.outside="confirm.show = false">
            <div class="p-5 sm:p-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-2.98l-6.93-12a2 2 0 00-3.48 0l-6.93 12A2 2 0 005.07 19z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-gray-900" x-text="confirm.title"></h3>
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed break-words" x-text="confirm.message"></p>
                    </div>
                </div>
            </div>
            <div class="px-5 sm:px-6 py-4 bg-gray-50 grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-3 border-t border-gray-100">
                <button type="button" @click="confirm.show = false"
                        class="px-4 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    {{ __('Cancel') }}
                </button>
                <button type="button" @click="runConfirm()"
                        class="px-4 py-2.5 sm:py-2 rounded-lg bg-red-600 text-sm font-medium text-white hover:bg-red-700 transition">
                    <span x-text="confirm.confirmLabel"></span>
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function languageSettings() {
    return {
        q: '',   // installed languages search
        fq: '',  // frontend languages search

        norm(s) {
            return String(s).toLocaleLowerCase('az')
                .replace(/ə/g, 'e').replace(/ı/g, 'i')
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        },

        matches(query, code, name) {
            const t = this.norm(query.trim());
            return !t || this.norm(code).includes(t) || this.norm(name).includes(t);
        },

        confirm: {
            show: false,
            title: '',
            message: '',
            confirmLabel: '{{ __('Confirm') }}',
            onConfirm: null,
        },

        confirmRemove(locale, langName) {
            this.confirm = {
                show: true,
                title: '{{ __('Remove this language?') }}',
                message: '{{ __('Are you sure you want to remove') }} "' + langName + '" (' + locale.toUpperCase() + ')? {{ __('All translation files for this language will be deleted. This action cannot be undone.') }}',
                confirmLabel: '{{ __('Remove Language') }}',
                onConfirm: () => {
                    this.confirm.show = false;
                    document.getElementById('del-lang-' + locale).submit();
                },
            };
        },

        runConfirm() {
            const cb = this.confirm.onConfirm;
            this.confirm.show = false;
            if (typeof cb === 'function') {
                cb();
            }
        },
    };
}
</script>
@endsection