@extends('admin.layouts.app')

@section('title', __('Create Category'))

@section('content')
@php
    $currentLocale = app()->getLocale();
@endphp

<div class="space-y-4 sm:space-y-6 pb-28 lg:pb-0" x-data="{
    activeTab: @js($currentLocale),
    iconPreview: '',
    submitting: false
}" @pageshow.window="submitting = false">

    <div class="flex items-center gap-2 sm:gap-3">
        <a href="{{ route('admin.le-bistro.menu') }}" class="flex-shrink-0 w-11 h-11 -ml-2 sm:ml-0 sm:w-auto sm:h-auto inline-flex items-center justify-center text-gray-400 hover:text-gray-600 transition" aria-label="{{ __('Back') }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div class="min-w-0">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">{{ __('Create Category') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('Add a new menu category.') }}</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded-r-lg" role="alert">
            <ul class="text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.le-bistro.categories.store') }}" enctype="multipart/form-data" @submit="submitting = true">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">

            <div class="lg:col-span-2 space-y-4 sm:space-y-6 min-w-0">

                <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="border-b border-gray-100 px-3 sm:px-6 pt-3 sm:pt-4">
                        <nav class="flex gap-1 overflow-x-auto pb-px" style="-webkit-overflow-scrolling:touch; scrollbar-width:none;" role="tablist">
                            @foreach($locales as $locale)
                                <button type="button" role="tab" @click="activeTab = @js($locale)"
                                        :class="activeTab === @js($locale) ? 'border-[#c9a961] text-[#c9a961] bg-[#c9a961]/5' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                        class="flex-shrink-0 px-3 sm:px-4 py-3 sm:py-2.5 border-b-2 text-sm font-medium transition flex items-center gap-2 whitespace-nowrap rounded-t-lg">
                                    <span class="uppercase text-xs font-bold opacity-70">{{ $locale }}</span>
                                    {{ rj_lang_name($locale) }}
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    <div class="p-4 sm:p-6 space-y-5">
                        @foreach($locales as $locale)
                            <div x-show="activeTab === @js($locale)" x-cloak class="space-y-5">
                                <div>
                                    <label for="name-{{ $locale }}" class="block text-sm font-medium text-gray-700 mb-1.5">
                                        {{ __('Name') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           id="name-{{ $locale }}"
                                           name="translations[{{ $locale }}][name]"
                                           value="{{ old("translations.{$locale}.name") }}"
                                           required
                                           class="w-full min-h-[44px] rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base font-medium @error("translations.{$locale}.name") border-red-500 @enderror">
                                    @error("translations.{$locale}.name")
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="desc-{{ $locale }}" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Description') }}</label>
                                    <textarea id="desc-{{ $locale }}"
                                              name="translations[{{ $locale }}][description]"
                                              rows="4"
                                              class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">{{ old("translations.{$locale}.description") }}</textarea>
                                    @error("translations.{$locale}.description")
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-4 sm:space-y-6 min-w-0">

                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4">{{ __('Category Icon') }}</h3>
                    <div class="space-y-4">
                        <div x-show="iconPreview" x-cloak class="relative rounded-lg overflow-hidden border border-gray-200 aspect-square bg-gray-50 flex items-center justify-center max-w-[220px] mx-auto lg:max-w-none">
                            <img :src="iconPreview" alt="" class="w-full h-full object-cover">
                            <button type="button" @click="iconPreview = ''; $refs.fileInput.value = ''"
                                    class="absolute top-2 right-2 w-9 h-9 sm:w-7 sm:h-7 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 active:bg-red-800 transition" aria-label="{{ __('Remove') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div x-show="!iconPreview" class="border-2 border-dashed border-gray-300 rounded-lg p-5 sm:p-6 text-center hover:border-[#c9a961] active:border-[#c9a961] transition cursor-pointer" @click="$refs.fileInput.click()">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                            <p class="text-sm text-gray-500">{{ __('Click to upload icon') }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ __('SVG, PNG, WebP (max 1MB)') }}</p>
                        </div>
                        <input type="file" name="icon" x-ref="fileInput" class="hidden" accept="image/svg+xml,image/png,image/webp,image/jpeg" @change="iconPreview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : ''">
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-6 space-y-4">
                    <h3 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">{{ __('Settings') }}</h3>

                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Sort Order') }}</label>
                        <input type="number" id="sort_order" name="sort_order" inputmode="numeric" value="{{ old('sort_order', 0) }}"
                               class="w-full min-h-[44px] rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">
                    </div>

                    <label class="flex items-center justify-between cursor-pointer min-h-[44px]">
                        <span class="text-sm font-medium text-gray-700">{{ __('Active') }}</span>
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-[#c9a961] focus:ring-[#c9a961] h-6 w-6 sm:h-4 sm:w-4">
                    </label>
                </div>

                <div class="fixed inset-x-0 bottom-0 z-40 flex items-center justify-end gap-3 bg-white/95 backdrop-blur px-4 pt-3 border-t border-gray-200 shadow-[0_-4px_16px_rgba(0,0,0,0.08)] lg:static lg:inset-auto lg:sticky lg:bottom-4 lg:p-3 lg:bg-white/80 lg:rounded-lg lg:border lg:shadow-lg"
                     style="padding-bottom:max(0.75rem, env(safe-area-inset-bottom));">
                    <a href="{{ route('admin.le-bistro.menu') }}" class="flex-1 lg:flex-none text-center px-4 py-3 lg:py-2 rounded-lg border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 active:bg-gray-100 transition">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit"
                            :disabled="submitting"
                            class="flex-1 lg:flex-none justify-center px-6 py-3 lg:py-2 rounded-lg bg-gradient-to-r from-[#c9a961] to-[#8b2635] text-white text-sm font-medium hover:opacity-90 active:opacity-80 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <svg x-show="submitting" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="submitting ? '{{ __('Creating...') }}' : '{{ __('Create Category') }}'"></span>
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection