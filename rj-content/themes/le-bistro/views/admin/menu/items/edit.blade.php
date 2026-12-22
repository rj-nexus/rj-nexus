@extends('admin.layouts.app')

@section('title', __('Edit Menu Item'))

@section('content')
@php
    $localeList = collect($locales)->values();
    $currentLocale = app()->getLocale();
    $firstLocale = $localeList->first() ?? $currentLocale;
    $requiredLocale = $localeList->contains($currentLocale) ? $currentLocale : $firstLocale;
    $errorLocale = $localeList->first(fn ($l) => $errors->has("translations.{$l}.name") || $errors->has("translations.{$l}.description"));
    $initialTab = $errorLocale ?? $requiredLocale;
@endphp

<style>
[x-cloak]{display:none!important}
@keyframes cc-spin{to{transform:rotate(360deg)}}
.cc-spin{animation:cc-spin .8s linear infinite}
.cc-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:0 20px;border-radius:8px;font-size:14px;font-weight:500;line-height:1;text-decoration:none;cursor:pointer;border:1px solid transparent;-webkit-tap-highlight-color:transparent}
.cc-btn-cancel{background:#fff;border-color:#d1d5db;color:#374151}
.cc-btn-save{background:linear-gradient(90deg,#c9a961,#8b2635);color:#fff}
.cc-btn-save:disabled{opacity:.5;cursor:not-allowed}
.cc-bar{position:sticky;bottom:0;z-index:30;display:flex;align-items:center;justify-content:flex-end;gap:12px;margin-top:16px;padding:12px 16px calc(12px + env(safe-area-inset-bottom));background:rgba(255,255,255,.96);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);border-top:1px solid #e5e7eb;box-shadow:0 -4px 16px rgba(0,0,0,.06)}
.cc-bar .cc-btn{flex:1}
.cc-top-save{flex-shrink:0;min-height:40px;padding:0 16px}
@media (min-width:1024px){
    .cc-bar{bottom:16px;border:1px solid #e5e7eb;border-radius:12px;padding:12px 16px;box-shadow:0 8px 24px rgba(0,0,0,.08)}
    .cc-bar .cc-btn{flex:none}
    .cc-top-save{display:none}
}
</style>

<div class="space-y-4 sm:space-y-6" x-data="menuItemEditForm(@js($initialTab), @js($item->image ? asset($item->image) : ''))" @pageshow.window="submitting = false">

    <div class="flex items-center gap-2 sm:gap-3">
        <a href="{{ route('admin.le-bistro.menu') }}" class="flex-shrink-0 w-11 h-11 -ml-2 sm:ml-0 sm:w-auto sm:h-auto inline-flex items-center justify-center text-gray-400 hover:text-gray-600 transition" aria-label="{{ __('Back') }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div class="min-w-0 flex-1">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">{{ __('Edit Menu Item') }}</h2>
            <p class="text-sm text-gray-500 mt-1 truncate">{{ $item->name() }}</p>
        </div>
        <button type="submit" form="menu-item-form" class="cc-btn cc-btn-save cc-top-save" :disabled="submitting">
            {{ __('Save') }}
        </button>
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

    <form id="menu-item-form" x-ref="form" method="POST" action="{{ route('admin.le-bistro.menu.update', $item) }}" enctype="multipart/form-data" novalidate @submit="onSubmit($event)">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">

            <div class="lg:col-span-2 space-y-4 sm:space-y-6 min-w-0">

                <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="border-b border-gray-100 px-3 sm:px-6 pt-3 sm:pt-4">
                        <nav class="flex gap-1 overflow-x-auto pb-px" style="-webkit-overflow-scrolling:touch; scrollbar-width:none;" role="tablist">
                            @foreach($localeList as $locale)
                                <button type="button" role="tab" @click="activeTab = @js($locale)"
                                        :class="activeTab === @js($locale) ? 'border-[#c9a961] text-[#c9a961] bg-[#c9a961]/5' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                        class="flex-shrink-0 px-3 sm:px-4 py-3 sm:py-2.5 border-b-2 text-sm font-medium transition flex items-center gap-2 whitespace-nowrap rounded-t-lg">
                                    <span class="uppercase text-xs font-bold opacity-70">{{ $locale }}</span>
                                    {{ rj_lang_name($locale) }}
                                    @if ($errors->has("translations.{$locale}.name") || $errors->has("translations.{$locale}.description"))
                                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                    @endif
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    <div class="p-4 sm:p-6 space-y-5">
                        @foreach($localeList as $locale)
                            @php
                                $existingTrans = $item->translations->firstWhere('locale', $locale);
                                $oldName = old("translations.{$locale}.name", $existingTrans?->name ?? '');
                                $oldDesc = old("translations.{$locale}.description", $existingTrans?->description ?? '');
                            @endphp
                            <div x-show="activeTab === @js($locale)" x-cloak class="space-y-5">
                                <div>
                                    <label for="name-{{ $locale }}" class="block text-sm font-medium text-gray-700 mb-1.5">
                                        {{ __('Name') }} @if ($locale === $requiredLocale)<span class="text-red-500">*</span>@endif
                                    </label>
                                    <input type="text"
                                           id="name-{{ $locale }}"
                                           name="translations[{{ $locale }}][name]"
                                           value="{{ $oldName }}"
                                           @if ($locale === $requiredLocale) data-required="1" @endif
                                           data-locale="{{ $locale }}"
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
                                              class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">{{ $oldDesc }}</textarea>
                                    @error("translations.{$locale}.description")
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-6 space-y-5">
                    <h3 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">{{ __('Details & Ingredients') }}</h3>

                    <div>
                        <label for="ingredients" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Ingredients') }}</label>
                        <textarea id="ingredients" name="ingredients" rows="3" placeholder="{{ __('e.g. Tomato, Basil, Mozzarella...') }}"
                                  class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">{{ old('ingredients', $item->ingredients) }}</textarea>
                    </div>

                    <div>
                        <label for="allergens" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Allergens') }}</label>
                        <textarea id="allergens" name="allergens" rows="2" placeholder="{{ __('e.g. Gluten, Dairy, Nuts...') }}"
                                  class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">{{ old('allergens', $item->allergens) }}</textarea>
                    </div>

                    <div>
                        <label for="preparation" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Preparation Notes') }}</label>
                        <textarea id="preparation" name="preparation" rows="2" placeholder="{{ __('Chef notes, serving suggestions...') }}"
                                  class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">{{ old('preparation', $item->preparation) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-4 sm:space-y-6 min-w-0">

                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4">{{ __('Item Image') }}</h3>
                    <div class="space-y-4">
                        <div x-show="imagePreview" x-cloak class="relative rounded-lg overflow-hidden border border-gray-200 aspect-video bg-gray-50">
                            <img :src="imagePreview" alt="" class="w-full h-full object-cover">
                            <button type="button" @click="imagePreview = ''; $refs.fileInput.value = ''"
                                    class="absolute top-2 right-2 w-9 h-9 sm:w-7 sm:h-7 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 active:bg-red-800 transition" aria-label="{{ __('Remove') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div x-show="!imagePreview" class="border-2 border-dashed border-gray-300 rounded-lg p-5 sm:p-6 text-center hover:border-[#c9a961] active:border-[#c9a961] transition cursor-pointer" @click="$refs.fileInput.click()">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                            <p class="text-sm text-gray-500">{{ __('Click to upload image') }}</p>
                        </div>
                        <input type="file" name="image" x-ref="fileInput" class="hidden" accept="image/*" @change="imagePreview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : ''">
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-6 space-y-4">
                    <h3 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">{{ __('Pricing') }}</h3>

                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Price') }} *</label>
                            <input type="number" id="price" step="0.01" inputmode="decimal" name="price" value="{{ old('price', $item->price) }}" data-required="1"
                                   class="w-full min-h-[44px] rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm @error('price') border-red-500 @enderror">
                            @error('price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="old_price" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Old Price') }}</label>
                            <input type="number" id="old_price" step="0.01" inputmode="decimal" name="old_price" value="{{ old('old_price', $item->old_price) }}"
                                   class="w-full min-h-[44px] rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label for="calories" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Calories (kcal)') }}</label>
                            <input type="number" id="calories" inputmode="numeric" name="calories" value="{{ old('calories', $item->calories) }}"
                                   class="w-full min-h-[44px] rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">
                        </div>
                        <div>
                            <label for="weight" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Weight (g)') }}</label>
                            <input type="number" id="weight" inputmode="numeric" name="weight" value="{{ old('weight', $item->weight) }}"
                                   class="w-full min-h-[44px] rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-6 space-y-4">
                    <h3 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">{{ __('Organization') }}</h3>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Category') }}</label>
                        <select id="category_id" name="category_id" class="w-full min-h-[44px] rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">
                            <option value="">{{ __('— Select Category —') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <span class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Tags') }}</span>
                        @if($tags->isEmpty())
                            <p class="text-xs text-gray-500">{{ __('No tags available. Create tags first.') }}</p>
                        @else
                            @php $selectedTags = old('tags', $item->tags->pluck('id')->toArray()); @endphp
                            <div class="max-h-48 overflow-y-auto space-y-1 pr-1 border border-gray-200 rounded-lg p-2" style="-webkit-overflow-scrolling:touch;">
                                @foreach($tags as $tag)
                                    <label class="flex items-center gap-3 cursor-pointer min-h-[40px] px-1">
                                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                               {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-[#c9a961] focus:ring-[#c9a961] h-5 w-5 sm:h-4 sm:w-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                            {{ $tag->name() }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 sm:p-6 space-y-4">
                    <h3 class="text-base font-semibold text-gray-900 border-b border-gray-100 pb-3">{{ __('Settings') }}</h3>

                    <label class="flex items-center justify-between cursor-pointer min-h-[44px]">
                        <span class="text-sm font-medium text-gray-700">{{ __('Available') }}</span>
                        <input type="hidden" name="is_available" value="0">
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', $item->is_available) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-[#c9a961] focus:ring-[#c9a961] h-6 w-6 sm:h-4 sm:w-4">
                    </label>

                    <label class="flex items-center justify-between cursor-pointer min-h-[44px]">
                        <span class="text-sm font-medium text-gray-700">{{ __('Featured') }}</span>
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $item->is_featured) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-[#c9a961] focus:ring-[#c9a961] h-6 w-6 sm:h-4 sm:w-4">
                    </label>

                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Sort Order') }}</label>
                        <input type="number" id="sort_order" inputmode="numeric" name="sort_order" value="{{ old('sort_order', $item->sort_order) }}"
                               class="w-full min-h-[44px] rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base sm:text-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="cc-bar">
            <a href="{{ route('admin.le-bistro.menu') }}" class="cc-btn cc-btn-cancel">{{ __('Cancel') }}</a>
            <button type="submit" class="cc-btn cc-btn-save" :disabled="submitting">
                <svg x-show="submitting" x-cloak class="cc-spin" width="16" height="16" fill="none" viewBox="0 0 24 24">
                    <circle opacity=".25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path opacity=".75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span x-text="submitting ? '{{ __('Saving...') }}' : '{{ __('Update Item') }}'"></span>
            </button>
        </div>
    </form>
</div>

<script>
function menuItemEditForm(initialTab, initialImage) {
    return {
        activeTab: initialTab,
        imagePreview: initialImage,
        submitting: false,

        onSubmit(e) {
            if (this.submitting) {
                e.preventDefault();
                return;
            }

            const fields = this.$refs.form.querySelectorAll('[data-required]');

            for (const el of fields) {
                if (!el.value.trim()) {
                    e.preventDefault();
                    if (el.dataset.locale) this.activeTab = el.dataset.locale;
                    this.$nextTick(() => {
                        el.focus();
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    });
                    return;
                }
            }

            this.submitting = true;
        },
    };
}
</script>
@endsection