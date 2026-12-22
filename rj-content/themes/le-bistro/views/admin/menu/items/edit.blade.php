@extends('admin.layouts.app')

@section('title', __('Edit Menu Item'))

@section('content')
@php
    $currentLocale = app()->getLocale();
@endphp

<div class="space-y-6" x-data="{ 
    activeTab: @js($currentLocale), 
    imagePreview: @js($item->image ? asset($item->image) : ''),
    submitting: false
}">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.le-bistro.menu') }}" class="text-gray-400 hover:text-gray-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Edit Menu Item') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ $item->name() }}</p>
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

    <form method="POST" action="{{ route('admin.le-bistro.menu.update', $item) }}" enctype="multipart/form-data">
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
                                $existingTrans = $item->translations->firstWhere('locale', $locale);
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

                {{-- Təfərrüatlar --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 space-y-5">
                    <h3 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">{{ __('Details & Ingredients') }}</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Ingredients') }}</label>
                        <textarea name="ingredients" rows="3" placeholder="{{ __('e.g. Tomato, Basil, Mozzarella...') }}"
                                  class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm">{{ old('ingredients', $item->ingredients) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Allergens') }}</label>
                        <textarea name="allergens" rows="2" placeholder="{{ __('e.g. Gluten, Dairy, Nuts...') }}"
                                  class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm">{{ old('allergens', $item->allergens) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Preparation Notes') }}</label>
                        <textarea name="preparation" rows="2" placeholder="{{ __('Chef notes, serving suggestions...') }}"
                                  class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm">{{ old('preparation', $item->preparation) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Sağ Sütun: Parametrlər --}}
            <div class="space-y-6">
                
                {{-- Şəkil --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4">{{ __('Item Image') }}</h3>
                    <div class="space-y-4">
                        <div x-show="imagePreview" x-cloak class="relative rounded-lg overflow-hidden border border-gray-200 aspect-video bg-gray-50">
                            <img :src="imagePreview" class="w-full h-full object-cover">
                            <button type="button" @click="imagePreview = ''; $refs.fileInput.value = ''" 
                                    class="absolute top-2 right-2 w-7 h-7 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div x-show="!imagePreview" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#c9a961] transition cursor-pointer" @click="$refs.fileInput.click()">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                            <p class="text-sm text-gray-500">{{ __('Click to upload image') }}</p>
                        </div>
                        <input type="file" name="image" x-ref="fileInput" class="hidden" accept="image/*" @change="imagePreview = URL.createObjectURL($event.target.files[0])">
                    </div>
                </div>

                {{-- Qiymət --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 space-y-4">
                    <h3 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">{{ __('Pricing') }}</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Price') }} *</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $item->price) }}" required
                                   class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm @error('price') border-red-500 @enderror">
                            @error('price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Old Price') }}</label>
                            <input type="number" step="0.01" name="old_price" value="{{ old('old_price', $item->old_price) }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Calories (kcal)') }}</label>
                            <input type="number" name="calories" value="{{ old('calories', $item->calories) }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Weight (g)') }}</label>
                            <input type="number" name="weight" value="{{ old('weight', $item->weight) }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm">
                        </div>
                    </div>
                </div>

                {{-- Kateqoriya və Taglar --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 space-y-4">
                    <h3 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">{{ __('Organization') }}</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Category') }}</label>
                        <select name="category_id" class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm">
                            <option value="">{{ __('— Select Category —') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Tags') }}</label>
                        @if($tags->isEmpty())
                            <p class="text-xs text-gray-500">{{ __('No tags available. Create tags first.') }}</p>
                        @else
                            @php $selectedTags = old('tags', $item->tags->pluck('id')->toArray()); @endphp
                            <div class="max-h-40 overflow-y-auto space-y-2 pr-1 border border-gray-200 rounded-lg p-3">
                                @foreach($tags as $tag)
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                                               {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-[#c9a961] focus:ring-[#c9a961]">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                            {{ $tag->name() }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Parametrlər --}}
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 space-y-4">
                    <h3 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">{{ __('Settings') }}</h3>
                    
                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-sm font-medium text-gray-700">{{ __('Available') }}</span>
                        <input type="hidden" name="is_available" value="0">
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', $item->is_available) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-[#c9a961] focus:ring-[#c9a961] h-4 w-4">
                    </label>

                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-sm font-medium text-gray-700">{{ __('Featured') }}</span>
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $item->is_featured) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-[#c9a961] focus:ring-[#c9a961] h-4 w-4">
                    </label>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Sort Order') }}</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-sm">
                    </div>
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
                        <span x-text="submitting ? '{{ __('Saving...') }}' : '{{ __('Update Item') }}'"></span>
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection