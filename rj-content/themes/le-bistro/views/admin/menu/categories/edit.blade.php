@extends('admin.layouts.app')

@section('title', __('Edit Category'))

@section('content')
@php
    $currentLocale = app()->getLocale();
@endphp

<div class="space-y-6" x-data="{ 
    activeTab: @js($currentLocale), 
    iconPreview: @js($category->icon ? asset($category->icon) : ''),
    submitting: false
}">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.le-bistro.menu') }}" class="text-gray-400 hover:text-gray-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Edit Category') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ $category->name() }}</p>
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

    <form method="POST" action="{{ route('admin.le-bistro.categories.update', $category) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- Sol Sütun: Əsas Məlumatlar --}}
            <div class="lg:col-span-2 space-y-6">
                
                {{-- Çoxdilli Tablar --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="border-b border-gray-100 px-6 pt-4">
                        <nav class="flex gap-1 overflow-x-auto pb-px" role="tablist">
                            @foreach($locales as $locale)
                                <button type="button" role="tab" @click="activeTab = @js($locale)"
                                        :class="activeTab === @js($locale) ? 'border-[#c9a961] text-[#c9a961] bg-[#c9a961]/5' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                        class="px-4 py-2.5 border-b-2 text-sm font-medium transition flex items-center gap-2 whitespace-nowrap rounded-t-lg">
                                    <span class="uppercase text-xs font-bold opacity-70">{{ $locale }}</span>
                                    {{ rj_lang_name($locale) }}
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    <div class="p-6 space-y-5">
                        @foreach($locales as $locale)
                            @php
                                $existingTrans = $category->translations->firstWhere('locale', $locale);
                                $oldName = old("translations.{$locale}.name", $existingTrans?->name ?? '');
                                $oldDesc = old("translations.{$locale}.description", $existingTrans?->description ?? '');
                            @endphp
                            <div x-show="activeTab === @js($locale)" x-cloak class="space-y-5">
                                <div>
                                    <label for="name-{{ $locale }}" class="block text-sm font-medium text-gray-700 mb-1.5">
                                        {{ __('Name') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="name-{{ $locale }}" 
                                           name="translations[{{ $locale }}][name]" 
                                           value="{{ $oldName }}" 
                                           required
                                           class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base font-medium @error("translations.{$locale}.name") border-red-500 @enderror">
                                    @error("translations.{$locale}.name") 
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p> 
                                    @enderror
                                </div>

                                <div>
                                    <label for="desc-{{ $locale }}" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Description') }}</label>
                                    <textarea id="desc-{{ $locale }}" 
                                              name="translations[{{ $locale }}][description]" 
                                              rows="4"
                                              class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm">{{ $oldDesc }}</textarea>
                                    @error("translations.{$locale}.description") 
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p> 
                                    @enderror
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Sağ Sütun: Parametrlər --}}
            <div class="space-y-6">
                
                {{-- İkon --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4">{{ __('Category Icon') }}</h3>
                    <div class="space-y-4">
                        <div x-show="iconPreview" x-cloak class="relative rounded-lg overflow-hidden border border-gray-200 aspect-square bg-gray-50 flex items-center justify-center">
                            <img :src="iconPreview" class="w-full h-full object-cover">
                            <button type="button" @click="iconPreview = ''; $refs.fileInput.value = ''" 
                                    class="absolute top-2 right-2 w-7 h-7 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div x-show="!iconPreview" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#c9a961] transition cursor-pointer" @click="$refs.fileInput.click()">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                            <p class="text-sm text-gray-500">{{ __('Click to upload icon') }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ __('SVG, PNG, WebP (max 1MB)') }}</p>
                        </div>
                        <input type="file" name="icon" x-ref="fileInput" class="hidden" accept="image/svg+xml,image/png,image/webp,image/jpeg" @change="iconPreview = URL.createObjectURL($event.target.files[0])">
                    </div>
                </div>

                {{-- Parametrlər --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 space-y-4">
                    <h3 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">{{ __('Settings') }}</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Sort Order') }}</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm">
                    </div>

                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-sm font-medium text-gray-700">{{ __('Active') }}</span>
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-[#c9a961] focus:ring-[#c9a961] h-4 w-4">
                    </label>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-end gap-3 sticky bottom-4 bg-white/80 backdrop-blur p-3 rounded-lg border border-gray-200 shadow-lg">
                    <a href="{{ route('admin.le-bistro.menu') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" 
                            :disabled="submitting"
                            class="px-6 py-2 rounded-lg bg-gradient-to-r from-[#c9a961] to-[#8b2635] text-white text-sm font-medium hover:opacity-90 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                            @click="submitting = true">
                        <svg x-show="submitting" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="submitting ? '{{ __('Saving...') }}' : '{{ __('Update Category') }}'"></span>
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection