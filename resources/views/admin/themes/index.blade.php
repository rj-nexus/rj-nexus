@extends('admin.layouts.app')

@section('title', __('Themes'))

@section('content')
<div class="space-y-4 sm:space-y-6" x-data="themesPage()">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div class="min-w-0">
            <h2 class="text-base font-semibold text-gray-900">{{ __('Themes') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('Manage your site appearance. Only one theme can be active at a time.') }}</p>
        </div>

        <div class="grid grid-cols-2 sm:flex items-center gap-2">
            <a href="{{ route('admin.themes.browse') }}"
               class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 active:bg-gray-100 transition">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span class="truncate">{{ __('Browse Community') }}</span>
            </a>

            <button type="button" @click="uploadOpen = true"
                    class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 active:opacity-80 transition">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                <span class="truncate">{{ __('Upload Theme') }}</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-5">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Installed') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">{{ number_format($counts['all']) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-5">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Active') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-green-600 mt-1">{{ number_format($counts['active']) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-5">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Inactive') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-gray-600 mt-1">{{ number_format($counts['inactive']) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-5">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Errors') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-red-600 mt-1">{{ number_format($counts['error']) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-5 col-span-2 sm:col-span-1">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Updates') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-amber-600 mt-1">{{ number_format($counts['updates']) }}</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">
        <div class="px-3 sm:px-4 py-3 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="relative flex-1 sm:max-w-md">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" x-model="search" placeholder="{{ __('Search themes...') }}"
                       autocomplete="off" autocapitalize="none" autocorrect="off" spellcheck="false"
                       class="w-full min-h-[44px] sm:min-h-0 pl-10 pr-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
            </div>

            <form method="POST" action="{{ route('admin.themes.check-updates') }}" class="w-full sm:w-auto">
                @csrf
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-3 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 active:bg-gray-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    {{ __('Check for Updates') }}
                </button>
            </form>
        </div>

        @if ($themes->isEmpty())
            <div class="p-8 sm:p-16 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                <p class="mt-4 text-sm text-gray-500">{{ __('No themes installed yet.') }}</p>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 mt-4">
                    <a href="{{ route('admin.themes.browse') }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 active:bg-gray-100 transition">
                        {{ __('Browse Community') }}
                    </a>
                    <button type="button" @click="uploadOpen = true"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 active:opacity-80 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        {{ __('Upload First Theme') }}
                    </button>
                </div>
            </div>
        @else
            <div class="p-3 sm:p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6">

                @foreach ($themes as $theme)
                    @php
                        $meta = $theme->metadata() ?? [];
                        $imageUrl = '';

                        if (!empty($meta['screenshots']) && is_array($meta['screenshots'])) {
                            $imageUrl = $meta['screenshots'][0];
                        } elseif (!empty($meta['screenshot'])) {
                            $imageUrl = $meta['screenshot'];
                        } elseif (!empty($meta['logo'])) {
                            $imageUrl = $meta['logo'];
                        } elseif (!empty($meta['preview'])) {
                            $imageUrl = $meta['preview'];
                        }

                        $isActive = $theme->isActive();
                        $latestVersion = $meta['latest_version'] ?? null;
                        $hasUpdate = $latestVersion && version_compare($latestVersion, $theme->version, '>');
                    @endphp

                    <div x-show="search === '' || @js(strtolower($theme->name)).includes(search.toLowerCase())"
                         class="border {{ $hasUpdate ? 'border-amber-400 ring-1 ring-amber-400/30' : ($isActive ? 'border-rj-purple ring-1 ring-rj-purple/20' : 'border-gray-200') }} rounded-xl overflow-hidden bg-white hover:shadow-lg transition group relative min-w-0">

                        <div class="relative aspect-[16/10] bg-gradient-to-br from-gray-100 to-gray-50 overflow-hidden">
                            @if ($imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $theme->name }}" loading="lazy" class="w-full h-full object-cover" referrerpolicy="no-referrer">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-16 h-16 sm:w-20 sm:h-20 text-gray-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
                                </div>
                            @endif

                            @if ($isActive)
                                <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-500 text-white text-xs font-semibold shadow-lg">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                    {{ __('Active') }}
                                </span>
                            @endif

                            @if ($hasUpdate)
                                <span class="absolute top-3 right-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500 text-white text-xs font-bold shadow-lg animate-pulse">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    {{ __('v:ver Available', ['ver' => $latestVersion]) }}
                                </span>
                            @elseif ($theme->status === 'error')
                                <span class="absolute top-3 right-3 inline-flex items-center px-2.5 py-1 rounded-full bg-red-500 text-white text-xs font-semibold shadow-lg">
                                    {{ __('Error') }}
                                </span>
                            @endif
                        </div>

                        <div class="p-4 sm:p-5">
                            <div class="flex items-start justify-between gap-3 mb-2">
                                <div class="min-w-0">
                                    <h3 class="text-base font-bold text-gray-900 truncate">{{ $theme->name }}</h3>
                                    <div class="text-xs text-gray-500 mt-0.5 break-words">
                                        {{ __('Version') }} {{ $theme->version }}
                                        @if ($theme->author)
                                            · {{ $theme->author }}
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if ($theme->description)
                                <p class="text-sm text-gray-600 line-clamp-2 mb-4">{{ $theme->description }}</p>
                            @endif

                            @if ($theme->error_message)
                                <p class="text-xs text-red-600 bg-red-50 border border-red-100 rounded-lg p-2.5 mb-4 break-words">
                                    {{ $theme->error_message }}
                                </p>
                            @endif

                            <div class="flex items-center gap-2 flex-wrap">
                                @if ($hasUpdate)
                                    <form method="POST" action="{{ route('admin.themes.update', $theme) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-lg bg-amber-500 text-white text-xs font-semibold hover:bg-amber-600 active:bg-amber-700 transition shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            {{ __('Update Now') }}
                                        </button>
                                    </form>
                                @endif

                                @if ($isActive && !$hasUpdate)
                                    <a href="{{ route('admin.themes.customizer', $theme) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-xs font-medium hover:opacity-90 active:opacity-80 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                        {{ __('Customize') }}
                                    </a>
                                @elseif (!$isActive && !$hasUpdate)
                                    <form method="POST" action="{{ route('admin.themes.activate', $theme) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-xs font-medium hover:opacity-90 active:opacity-80 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            {{ __('Activate') }}
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.themes.show', $theme) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-lg bg-white border border-gray-300 text-gray-700 text-xs font-medium hover:bg-gray-50 active:bg-gray-100 transition">
                                    {{ __('Details') }}
                                </a>

                                @if (!$isActive)
                                    <button type="button"
                                            @click="$dispatch('theme-preview', { slug: @js($theme->slug) })"
                                            class="inline-flex items-center justify-center w-10 h-10 sm:w-8 sm:h-8 rounded-lg bg-white border border-gray-300 text-gray-500 hover:bg-gray-50 hover:text-rj-purple active:bg-gray-100 transition"
                                            title="{{ __('Preview') }}" aria-label="{{ __('Preview') }}">
                                        <svg class="w-4 h-4 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7S3.73 16.06 2.46 12z"/></svg>
                                    </button>

                                    <a href="{{ route('admin.themes.export', $theme) }}"
                                       class="inline-flex items-center justify-center w-10 h-10 sm:w-8 sm:h-8 rounded-lg bg-white border border-gray-300 text-gray-500 hover:bg-gray-50 hover:text-gray-700 active:bg-gray-100 transition"
                                       title="{{ __('Export') }}" aria-label="{{ __('Export') }}">
                                        <svg class="w-4 h-4 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>

                                    <button type="button"
                                            @click="confirmDelete({{ $theme->id }}, @js($theme->name))"
                                            class="inline-flex items-center justify-center w-10 h-10 sm:w-8 sm:h-8 rounded-lg bg-white border border-gray-300 text-gray-500 hover:bg-red-50 hover:text-red-600 hover:border-red-300 active:bg-red-100 transition"
                                            title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">
                                        <svg class="w-4 h-4 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        @endif
    </div>

    @foreach ($themes as $theme)
        <form method="POST" action="{{ route('admin.themes.destroy', $theme) }}" id="del-{{ $theme->id }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    <div x-show="uploadOpen" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" @keydown.escape.window="uploadOpen = false">
        <div class="absolute inset-0 bg-black/50" @click="uploadOpen = false"></div>

        <div class="relative bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl sm:max-w-lg w-full max-h-[92vh] overflow-y-auto">
            <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base font-semibold text-gray-900">{{ __('Upload Theme') }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ __('Select a .zip file containing theme.json and views.') }}</p>
                </div>
                <button type="button" @click="uploadOpen = false" class="flex-shrink-0 w-10 h-10 -mr-2 inline-flex items-center justify-center text-gray-400 hover:text-gray-600" aria-label="{{ __('Cancel') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.themes.upload') }}" enctype="multipart/form-data"
                  @submit="uploading = true">
                @csrf

                <div class="p-4 sm:p-6 space-y-4">
                    <label class="block">
                        <span class="block text-sm font-medium text-gray-700 mb-2">{{ __('Theme ZIP') }}</span>
                        <input type="file" name="file" accept=".zip" required
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 sm:file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-rj-purple/10 file:text-rj-purple hover:file:bg-rj-purple/20 cursor-pointer">

                        @error('file')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </label>

                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 text-xs text-blue-800 leading-relaxed">
                        <strong>{{ __('Requirements:') }}</strong>
                        <ul class="mt-1 ml-4 list-disc space-y-0.5">
                            <li>{{ __('theme.json in archive root (or one level deep)') }}</li>
                            <li>{{ __('Unique slug') }}</li>
                            <li>{{ __('Max 50 MB') }}</li>
                        </ul>
                    </div>
                </div>

                <div class="px-4 sm:px-6 py-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3" style="padding-bottom:max(1rem, env(safe-area-inset-bottom));">
                    <button type="button" @click="uploadOpen = false"
                            class="w-full sm:w-auto py-2.5 sm:py-0 text-sm text-gray-600 hover:text-gray-900">
                        {{ __('Cancel') }}
                    </button>

                    <button type="submit" :disabled="uploading"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-3 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 active:opacity-80 transition disabled:opacity-60">
                        <svg x-show="!uploading" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <svg x-show="uploading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                        <span x-text="uploading ? '{{ __('Uploading...') }}' : '{{ __('Upload') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="confirm.show" x-cloak x-transition.opacity.duration.150ms
         class="fixed inset-0 z-[70] flex items-end sm:items-center justify-center bg-gray-900/60 backdrop-blur-sm p-0 sm:p-4"
         @keydown.escape.window="confirm.show = false">
        <div x-show="confirm.show"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl overflow-hidden max-h-[90vh] overflow-y-auto"
             @click.outside="confirm.show = false">
            <div class="p-5 sm:p-6">
                <div class="flex items-start gap-3 sm:gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-2.98l-6.93-12a2 2 0 00-3.48 0l-6.93 12A2 2 0 005.07 19z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base sm:text-lg font-bold text-gray-900" x-text="confirm.title"></h3>
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed break-words" x-text="confirm.message"></p>
                    </div>
                </div>
            </div>
            <div class="px-5 sm:px-6 py-4 bg-gray-50 grid grid-cols-2 sm:flex items-center sm:justify-end gap-3 border-t border-gray-100" style="padding-bottom:max(1rem, env(safe-area-inset-bottom));">
                <button type="button" @click="confirm.show = false"
                        class="px-4 py-3 sm:py-2 rounded-lg bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 active:bg-gray-100 transition">
                    {{ __('Cancel') }}
                </button>
                <button type="button" @click="confirm.onConfirm && confirm.onConfirm()"
                        class="px-4 py-3 sm:py-2 rounded-lg bg-red-600 text-sm font-medium text-white hover:bg-red-700 active:bg-red-800 transition">
                    <span x-text="confirm.confirmLabel"></span>
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function themesPage() {
    return {
        uploadOpen: false,
        uploading: false,
        search: '',

        confirm: {
            show: false,
            title: '',
            message: '',
            confirmLabel: '{{ __('Delete') }}',
            onConfirm: null,
        },

        confirmDelete(id, themeName) {
            this.confirm = {
                show: true,
                title: '{{ __('Delete this theme?') }}',
                message: '{{ __('Are you sure you want to delete') }} "' + themeName + '"? {{ __('All theme files and customizations will be removed. This action cannot be undone.') }}',
                confirmLabel: '{{ __('Delete Theme') }}',
                onConfirm: () => {
                    this.confirm.show = false;
                    document.getElementById('del-' + id).submit();
                },
            };
        },
    }
}

document.addEventListener('theme-preview', async (e) => {
    const win = window.open('', '_blank');

    try {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        const url = '{{ url('/admin/themes') }}/' + e.detail.slug + '/preview';

        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        });

        const data = await res.json();

        if (data.success && data.url) {
            if (win) {
                win.location.href = data.url;
            } else {
                window.location.href = data.url;
            }
        } else if (win) {
            win.close();
        }
    } catch (err) {
        if (win) win.close();
        console.error(err);
    }
});
</script>
@endsection