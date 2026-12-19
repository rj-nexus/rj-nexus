@extends('admin.layouts.app')

@section('title', $theme->name . ' — ' . __('Customize'))

@section('content')
@php
    $initValues = [];
    foreach ($sections as $sk => $section) {
        $initValues[$sk] = [];
        foreach ($section['controls'] as $ck => $control) {
            $initValues[$sk][$ck] = $values[$sk][$ck] ?? ($control['default'] ?? '');
        }
    }
@endphp

@if (empty($sections))
    <div class="max-w-2xl mx-auto mt-6 sm:mt-12 bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-10 text-center">
        <div class="w-16 h-16 mx-auto rounded-full bg-amber-50 flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h2 class="text-lg font-semibold text-gray-900">{{ __('This theme does not support customization') }}</h2>
        <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
            {{ __('The active theme (:name) has not declared a customizer schema. Add a "customizer" block to theme.json to enable this feature.', ['name' => $theme->name]) }}
        </p>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 mt-6">
            <a href="{{ route('admin.themes.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-3 sm:py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                {{ __('Back to Themes') }}
            </a>
            <a href="{{ route('admin.themes.show', $theme) }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-3 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                {{ __('View Theme Details') }}
            </a>
        </div>
    </div>
@else
    <div x-data="themeCustomizer(@js($initValues))" class="space-y-4 sm:space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-900 break-words">{{ $theme->name }} — {{ __('Customize') }}</h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ __('Personalize your theme. Changes are saved per section.') }}
                </p>
            </div>

            <div class="grid grid-cols-2 sm:flex items-center gap-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center gap-2 px-3 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 active:bg-gray-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    {{ __('View Site') }}
                </a>

                <a href="{{ route('admin.themes.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-3 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 active:bg-gray-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    {{ __('Back') }}
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">

            <div class="lg:col-span-3 space-y-3 min-w-0">
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <div class="hidden lg:block px-4 py-3 border-b border-gray-100">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Sections') }}</h3>
                    </div>
                    <nav class="p-2 flex lg:block gap-1 lg:gap-0 lg:space-y-1 overflow-x-auto lg:overflow-visible" style="-webkit-overflow-scrolling:touch; scrollbar-width:none;">
                        @foreach ($sections as $sectionKey => $section)
                            <button type="button"
                                    @click="activeSection = '{{ $sectionKey }}'"
                                    :class="activeSection === '{{ $sectionKey }}'
                                        ? 'bg-gradient-to-r from-rj-purple/10 to-rj-pink/10 text-rj-purple font-medium border-rj-purple'
                                        : 'text-gray-600 hover:bg-gray-50 border-transparent'"
                                    class="flex-shrink-0 lg:w-full text-left px-3 py-2.5 lg:py-2 rounded-md text-sm transition flex items-center gap-2 whitespace-nowrap lg:whitespace-normal border-b-2 lg:border-b-0 lg:border-l-2">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                                <span class="truncate">{{ $section['label'] }}</span>
                            </button>
                        @endforeach
                    </nav>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-2">
                    <button type="button"
                            @click="importDemo()"
                            :disabled="importing"
                            class="w-full inline-flex items-center justify-center gap-2 px-3 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-sm font-medium hover:opacity-90 active:opacity-80 transition disabled:opacity-60 shadow-sm">
                        <svg x-show="!importing" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <svg x-show="importing" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                        <span x-text="importing ? @js(__('Importing...')) : @js(__('Import Demo Content'))"></span>
                    </button>

                    <button type="button"
                            @click="resetAll()"
                            :disabled="saving['__all']"
                            class="w-full inline-flex items-center justify-center gap-2 px-3 py-2.5 sm:py-2 rounded-lg bg-white border border-red-200 text-red-600 text-sm font-medium hover:bg-red-50 active:bg-red-100 transition disabled:opacity-60">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        {{ __('Restore Defaults') }}
                    </button>
                </div>
            </div>

            <div class="lg:col-span-9 min-w-0">
                @foreach ($sections as $sectionKey => $section)
                    <div x-show="activeSection === '{{ $sectionKey }}'" x-cloak
                         class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">

                        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="text-base font-semibold text-gray-900 truncate">{{ $section['label'] }}</h3>
                                <p class="text-xs text-gray-500 mt-0.5">{{ count($section['controls']) }} {{ __('setting(s)') }}</p>
                            </div>
                        </div>

                        <div class="p-4 sm:p-6 space-y-5">
                            @foreach ($section['controls'] as $controlKey => $control)
                                @php
                                    $type = $control['type'] ?? 'text';
                                    $label = $control['label'] ?? $controlKey;
                                    $model = "values['{$sectionKey}']['{$controlKey}']";
                                @endphp

                                <div class="min-w-0">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $label }}</label>

                                    @switch($type)
                                        @case('color')
                                            <div class="flex items-center gap-3">
                                                <input type="color"
                                                       x-model="{{ $model }}"
                                                       class="w-14 h-11 flex-shrink-0 rounded-lg border border-gray-300 cursor-pointer p-1">
                                                <input type="text"
                                                       x-model="{{ $model }}"
                                                       autocapitalize="none" autocorrect="off" spellcheck="false"
                                                       class="flex-1 min-w-0 min-h-[44px] px-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm font-mono">
                                            </div>
                                            @break

                                        @case('range')
                                            <div class="flex items-center gap-3 sm:gap-4">
                                                <input type="range"
                                                       x-model.number="{{ $model }}"
                                                       min="{{ $control['min'] ?? 0 }}"
                                                       max="{{ $control['max'] ?? 100 }}"
                                                       step="{{ $control['step'] ?? 1 }}"
                                                       class="flex-1 min-w-0 h-8 accent-rj-purple">
                                                <div class="min-w-[64px] sm:min-w-[80px] text-right text-sm font-medium text-gray-900">
                                                    <span x-text="{{ $model }}"></span>{{ $control['suffix'] ?? '' }}
                                                </div>
                                            </div>
                                            @break

                                        @case('select')
                                            <select x-model="{{ $model }}"
                                                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
                                                @foreach ($control['options'] ?? [] as $optValue => $optLabel)
                                                    <option value="{{ $optValue }}">{{ $optLabel }}</option>
                                                @endforeach
                                            </select>
                                            @break

                                        @case('toggle')
                                            <label class="inline-flex items-center gap-3 cursor-pointer min-h-[44px]">
                                                <input type="checkbox"
                                                       x-model="{{ $model }}"
                                                       class="w-6 h-6 sm:w-5 sm:h-5 rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                                <span class="text-sm text-gray-600">{{ __('Enable') }}</span>
                                            </label>
                                            @break

                                        @case('textarea')
                                            <textarea x-model="{{ $model }}" rows="4"
                                                      class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm"></textarea>
                                            @break

                                        @case('number')
                                            <input type="number"
                                                   inputmode="decimal"
                                                   x-model.number="{{ $model }}"
                                                   class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
                                            @break

                                        @case('url')
                                            <input type="url"
                                                   inputmode="url"
                                                   autocapitalize="none" autocorrect="off" spellcheck="false"
                                                   x-model="{{ $model }}"
                                                   placeholder="https://..."
                                                   class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
                                            @break

                                        @default
                                            <input type="text"
                                                   x-model="{{ $model }}"
                                                   class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
                                    @endswitch
                                </div>
                            @endforeach
                        </div>

                        <div class="px-4 sm:px-6 py-4 bg-gray-50 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                            <button type="button"
                                    @click="resetSection('{{ $sectionKey }}')"
                                    :disabled="saving['{{ $sectionKey }}']"
                                    class="w-full sm:w-auto py-2.5 sm:py-0 text-sm text-gray-500 hover:text-red-600 transition disabled:opacity-60">
                                {{ __('Reset this section') }}
                            </button>

                            <button type="button"
                                    @click="saveSection('{{ $sectionKey }}')"
                                    :disabled="saving['{{ $sectionKey }}']"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-3 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 active:opacity-80 transition disabled:opacity-60">
                                <svg x-show="!saving['{{ $sectionKey }}']" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <svg x-show="saving['{{ $sectionKey }}']" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                                <span x-text="saving['{{ $sectionKey }}'] ? @js(__('Saving...')) : @js(__('Save Changes'))"></span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div x-show="confirmModal.show" x-cloak x-transition.opacity.duration.150ms
             class="fixed inset-0 z-[70] flex items-end sm:items-center justify-center bg-gray-900/60 backdrop-blur-sm p-0 sm:p-4"
             @keydown.escape.window="confirmModal.show = false">
            <div x-show="confirmModal.show"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl overflow-hidden max-h-[90vh] overflow-y-auto"
                 @click.outside="confirmModal.show = false">
                <div class="p-5 sm:p-6">
                    <div class="flex items-start gap-3 sm:gap-4">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-2.98l-6.93-12a2 2 0 00-3.48 0l-6.93 12A2 2 0 005.07 19z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base sm:text-lg font-bold text-gray-900" x-text="confirmModal.title"></h3>
                            <p class="mt-2 text-sm text-gray-600 leading-relaxed break-words" x-text="confirmModal.message"></p>
                        </div>
                    </div>
                </div>
                <div class="px-5 sm:px-6 py-4 bg-gray-50 grid grid-cols-2 sm:flex items-center sm:justify-end gap-3 border-t border-gray-100" style="padding-bottom:max(1rem, env(safe-area-inset-bottom));">
                    <button type="button" @click="confirmModal.show = false"
                            class="px-4 py-3 sm:py-2 rounded-lg bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 active:bg-gray-100 transition">
                        {{ __('Cancel') }}
                    </button>
                    <button type="button" @click="confirmModal.onConfirm && confirmModal.onConfirm()"
                            class="px-4 py-3 sm:py-2 rounded-lg bg-red-600 text-sm font-medium text-white hover:bg-red-700 active:bg-red-800 transition">
                        <span x-text="confirmModal.confirmLabel"></span>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="toast.show" x-cloak
             x-transition
             role="status"
             class="fixed left-4 right-4 sm:left-auto sm:right-6 bottom-4 sm:bottom-6 px-5 py-3 rounded-xl shadow-2xl text-white text-sm font-medium text-center sm:text-left z-[80]"
             style="margin-bottom:env(safe-area-inset-bottom);"
             :style="'background:' + (toast.type === 'error' ? '#dc2626' : '#059669')"
             x-text="toast.message"></div>
    </div>

    <script>
    function themeCustomizer(initial) {
        return {
            values: initial,
            activeSection: Object.keys(initial)[0] || '',
            saving: {},
            importing: false,
            toast: { show: false, message: '', type: 'success' },

            confirmModal: {
                show: false,
                title: '',
                message: '',
                confirmLabel: '{{ __('Confirm') }}',
                onConfirm: null,
            },

            sectionLabels: {
                @foreach ($sections as $sk => $s)
                    @js($sk): @js($s['label']),
                @endforeach
            },

            csrf() {
                return document.querySelector('meta[name="csrf-token"]').content;
            },

            showToast(message, type) {
                this.toast = { show: true, message, type: type || 'success' };
                setTimeout(() => { this.toast.show = false; }, 3500);
            },

            askConfirm(opts) {
                this.confirmModal = {
                    show: true,
                    title: opts.title,
                    message: opts.message,
                    confirmLabel: opts.confirmLabel || '{{ __('Confirm') }}',
                    onConfirm: () => {
                        this.confirmModal.show = false;
                        if (opts.onConfirm) opts.onConfirm();
                    },
                };
            },

            importDemo() {
                this.askConfirm({
                    title: @js(__('Import Demo Content?')),
                    message: @js(__('This will overwrite pages with matching slugs and may set a new front page. Existing content with the same slugs will be replaced.')) + ' ' + @js(__('Continue?')),
                    confirmLabel: @js(__('Import Demo')),
                    onConfirm: () => this.performImportDemo(),
                });
            },

            async performImportDemo() {
                this.importing = true;

                try {
                    const res = await fetch('{{ route('admin.themes.customizer.import-demo', $theme) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrf(),
                        },
                    });

                    const data = await res.json().catch(() => ({}));

                    if (res.ok && data.success) {
                        this.showToast(data.message || @js(__('Import successful.')), 'success');
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        this.showToast(data.message || @js(__('Import failed.')), 'error');
                    }
                } catch (e) {
                    this.showToast(@js(__('Network error.')), 'error');
                } finally {
                    this.importing = false;
                }
            },

            async saveSection(sectionKey) {
                this.saving[sectionKey] = true;

                try {
                    const res = await fetch('{{ route('admin.themes.customizer.update', $theme) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrf(),
                            'X-HTTP-Method-Override': 'PUT',
                        },
                        body: JSON.stringify({
                            section: sectionKey,
                            settings: this.values[sectionKey] || {},
                        }),
                    });

                    const data = await res.json().catch(() => ({}));

                    if (res.ok && data.success) {
                        this.showToast(data.message || @js(__('Saved.')), 'success');
                    } else {
                        this.showToast(data.message || @js(__('Save failed.')), 'error');
                    }
                } catch (e) {
                    this.showToast(@js(__('Network error.')), 'error');
                } finally {
                    this.saving[sectionKey] = false;
                }
            },

            resetSection(sectionKey) {
                const label = this.sectionLabels[sectionKey] || sectionKey;

                this.askConfirm({
                    title: @js(__('Reset this section?')),
                    message: @js(__('Are you sure you want to reset')) + ' "' + label + '" ' + @js(__('to default values? All customizations in this section will be lost.')) ,
                    confirmLabel: @js(__('Reset Section')),
                    onConfirm: () => this.performResetSection(sectionKey),
                });
            },

            async performResetSection(sectionKey) {
                this.saving[sectionKey] = true;

                try {
                    const res = await fetch('{{ route('admin.themes.customizer.reset', $theme) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrf(),
                            'X-HTTP-Method-Override': 'DELETE',
                        },
                        body: JSON.stringify({ section: sectionKey }),
                    });

                    const data = await res.json().catch(() => ({}));

                    if (res.ok && data.success) {
                        this.showToast(data.message || @js(__('Reset.')), 'success');
                        setTimeout(() => window.location.reload(), 800);
                    } else {
                        this.showToast(data.message || @js(__('Reset failed.')), 'error');
                    }
                } catch (e) {
                    this.showToast(@js(__('Network error.')), 'error');
                } finally {
                    this.saving[sectionKey] = false;
                }
            },

            resetAll() {
                this.askConfirm({
                    title: @js(__('Restore Defaults?')),
                    message: @js(__('Are you sure you want to reset ALL customizations for')) + ' "' + @js($theme->name) + '"? ' + @js(__('Every section will be reset to its default values. This action cannot be undone.')),
                    confirmLabel: @js(__('Restore Defaults')),
                    onConfirm: () => this.performResetAll(),
                });
            },

            async performResetAll() {
                this.saving['__all'] = true;

                try {
                    const res = await fetch('{{ route('admin.themes.customizer.reset', $theme) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrf(),
                            'X-HTTP-Method-Override': 'DELETE',
                        },
                        body: JSON.stringify({}),
                    });

                    const data = await res.json().catch(() => ({}));

                    if (res.ok && data.success) {
                        this.showToast(data.message || @js(__('All customizations reset.')), 'success');
                        setTimeout(() => window.location.reload(), 800);
                    } else {
                        this.showToast(data.message || @js(__('Reset failed.')), 'error');
                    }
                } catch (e) {
                    this.showToast(@js(__('Network error.')), 'error');
                } finally {
                    this.saving['__all'] = false;
                }
            },
        };
    }
    </script>
@endif
@endsection