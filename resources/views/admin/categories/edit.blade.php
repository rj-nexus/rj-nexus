@extends('admin.layouts.app')

@section('title', __('Edit Category'))

@section('content')
@php
    $rjBase = config('app.locale');

    $rjFlagUrl = function (string $code) {
        static $cache = [];
        if (array_key_exists($code, $cache)) {
            return $cache[$code];
        }

        $names = array_values(array_unique(array_filter([
            $code,
            strtolower($code),
            str_replace('_', '-', strtolower($code)),
            strtolower(preg_split('/[-_]/', $code)[0] ?? ''),
        ])));

        foreach ($names as $n) {
            foreach (['svg', 'webp', 'png', 'jpg', 'jpeg', 'gif', 'avif'] as $e) {
                if (file_exists(public_path("images/flags/{$n}.{$e}"))) {
                    return $cache[$code] = asset("images/flags/{$n}.{$e}");
                }
            }
        }

        return $cache[$code] = null;
    };

    $rjErrLocales = [];
    foreach ($locales as $l) {
        if ($errors->hasAny([
            "translations.{$l}.name",
            "translations.{$l}.description",
            "translations.{$l}.seo_title",
            "translations.{$l}.seo_description",
            "translations.{$l}.seo_image",
        ])) {
            $rjErrLocales[] = $l;
        }
    }

    $rjActive = count($rjErrLocales) ? $rjErrLocales[0] : $rjBase;
@endphp

<style>
    .rj-cflag { display: inline-block; flex-shrink: 0; width: 20px; height: 20px; border-radius: 50%; object-fit: cover; background: #e2e8f0; box-shadow: 0 0 0 1px rgba(15, 23, 42, .08), 0 2px 5px -1px rgba(15, 23, 42, .18); transition: box-shadow .2s, transform .2s; }
    .rj-cflag-ph { display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 700; text-transform: uppercase; color: #64748b; }
    .rj-ltab.is-on .rj-cflag { box-shadow: 0 0 0 2px #8b5cf6, 0 0 0 4px rgba(139, 92, 246, .2); transform: scale(1.08); }
</style>

<div class="space-y-4 sm:space-y-6" x-data="{ activeLocale: @js($rjActive) }">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('admin.posts.categories') }}" class="text-gray-400 hover:text-gray-600 transition flex-shrink-0 p-1 -m-1" aria-label="{{ __('Back') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-900 truncate">{{ __('Edit Category') }}</h2>
                <p class="text-sm text-gray-500 mt-0.5 truncate">{{ $category->name }} · <code class="text-xs font-mono">{{ $category->slug }}</code></p>
            </div>
        </div>

        <a href="{{ route('admin.posts.categories.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-lg border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition w-full sm:w-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            {{ __('Add New') }}
        </a>
    </div>

    <form method="POST" action="{{ route('admin.posts.categories.update', $category) }}" class="space-y-4 sm:space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">

            <div class="lg:col-span-2 space-y-4 sm:space-y-6">

                <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Translations') }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ __('Category name and description in each language.') }}</p>
                    </div>

                    <div class="border-b border-gray-100 relative flex items-center bg-white group"
                         x-data="{
                             isDown: false,
                             moved: false,
                             startX: 0,
                             scrollLeft: 0,
                             startDrag(e) {
                                 this.isDown = true;
                                 this.moved = false;
                                 this.startX = e.pageX;
                                 this.scrollLeft = this.$refs.langTabs.scrollLeft;
                             },
                             stopDrag() {
                                 this.isDown = false;
                                 this.$refs.langTabs.classList.remove('cursor-grabbing', 'select-none');
                             },
                             doDrag(e) {
                                 if (!this.isDown) return;
                                 const dx = e.pageX - this.startX;
                                 if (Math.abs(dx) > 5) {
                                     this.moved = true;
                                     this.$refs.langTabs.classList.add('cursor-grabbing', 'select-none');
                                 }
                                 if (this.moved) {
                                     e.preventDefault();
                                     this.$refs.langTabs.scrollLeft = this.scrollLeft - dx;
                                 }
                             },
                             pick(l) {
                                 if (this.moved) { this.moved = false; return; }
                                 activeLocale = l;
                             },
                             reveal() {
                                 this.$nextTick(() => {
                                     const nav = this.$refs.langTabs;
                                     const el = nav ? nav.querySelector('.rj-ltab.is-on') : null;
                                     if (!nav || !el) return;
                                     nav.scrollTo({ left: Math.max(0, el.offsetLeft - nav.clientWidth / 2 + el.offsetWidth / 2), behavior: 'smooth' });
                                 });
                             }
                         }"
                         x-init="$watch('activeLocale', () => reveal()); reveal()"
                         @mouseup.window="stopDrag()">

                        <button type="button" @click="$refs.langTabs.scrollBy({ left: -200, behavior: 'smooth' })"
                                class="hidden sm:flex absolute left-1 z-10 w-6 h-6 items-center justify-center rounded-full bg-white shadow-sm border border-gray-200 text-gray-500 hover:text-rj-purple transition opacity-0 group-hover:opacity-100 focus:outline-none focus-visible:opacity-100"
                                aria-label="{{ __('Previous') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>

                        <nav class="flex gap-1 overflow-x-auto rj-scrollbar w-full px-2 sm:px-8 pb-px"
                             x-ref="langTabs"
                             @mousedown="startDrag($event)"
                             @mouseleave="stopDrag()"
                             @mousemove="doDrag($event)"
                             style="scrollbar-width: none; -ms-overflow-style: none; -webkit-overflow-scrolling: touch; cursor: grab;"
                             role="tablist">
                            @foreach ($locales as $locale)
                                @php
                                    $tr = $category->translations->firstWhere('locale', $locale);
                                    $hasTranslation = $tr && $tr->name;
                                    $flag = $rjFlagUrl($locale);
                                @endphp
                                <button type="button"
                                        role="tab"
                                        title="{{ rj_lang_name($locale) }}"
                                        @click="pick(@js($locale))"
                                        :class="activeLocale === @js($locale) ? 'is-on border-rj-purple text-rj-purple bg-rj-purple/5' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'"
                                        :aria-selected="activeLocale === @js($locale)"
                                        class="rj-ltab px-3 sm:px-4 py-2.5 sm:py-3 border-b-2 text-sm font-medium transition flex items-center gap-2 whitespace-nowrap rounded-t-lg flex-shrink-0">
                                    @if ($flag)
                                        <img src="{{ $flag }}" alt="" class="rj-cflag" loading="lazy" draggable="false">
                                    @else
                                        <span class="rj-cflag rj-cflag-ph" aria-hidden="true">{{ substr($locale, 0, 2) }}</span>
                                    @endif
                                    {{ rj_lang_name($locale) }}
                                    <span class="text-xs uppercase opacity-60">{{ $locale }}</span>
                                    @if ($locale === $rjBase)
                                        <span class="w-1.5 h-1.5 rounded-full bg-rj-pink" title="{{ __('Default language') }}"></span>
                                    @elseif ($hasTranslation)
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500" title="{{ __('Translated') }}"></span>
                                    @endif
                                    @if (in_array($locale, $rjErrLocales, true))
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500" title="{{ __('This language has errors.') }}"></span>
                                    @endif
                                </button>
                            @endforeach
                        </nav>

                        <button type="button" @click="$refs.langTabs.scrollBy({ left: 200, behavior: 'smooth' })"
                                class="hidden sm:flex absolute right-1 z-10 w-6 h-6 items-center justify-center rounded-full bg-white shadow-sm border border-gray-200 text-gray-500 hover:text-rj-purple transition opacity-0 group-hover:opacity-100 focus:outline-none focus-visible:opacity-100"
                                aria-label="{{ __('Next') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>

                    </div>

                    <div class="p-4 sm:p-6 space-y-5">
                        @foreach ($locales as $locale)
                            @php
                                $t = $category->translations->firstWhere('locale', $locale);
                            @endphp

                            <div x-show="activeLocale === @js($locale)" x-cloak class="space-y-5">

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                        {{ __('Name') }}
                                        @if ($locale === $rjBase)
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>
                                    <input type="text"
                                           name="translations[{{ $locale }}][name]"
                                           value="{{ old("translations.{$locale}.name", $t?->name) }}"
                                           class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm"
                                           {{ $locale === $rjBase ? 'required' : '' }}>
                                    @error("translations.{$locale}.name")
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Description') }}</label>
                                    <textarea name="translations[{{ $locale }}][description]" rows="4"
                                              class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">{{ old("translations.{$locale}.description", $t?->description) }}</textarea>
                                    <p class="text-xs text-gray-500 mt-1">{{ __('Shown on category archive pages. Optional.') }}</p>
                                </div>

                                <div class="border-t border-gray-100 pt-5">
                                    <h4 class="text-sm font-semibold text-gray-900 mb-4">{{ __('SEO') }}</h4>

                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('SEO Title') }}</label>
                                            <input type="text"
                                                   name="translations[{{ $locale }}][seo_title]"
                                                   value="{{ old("translations.{$locale}.seo_title", $t?->seo_title) }}"
                                                   maxlength="255"
                                                   class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
                                            <p class="text-xs text-gray-500 mt-1">{{ __('Recommended: 50-60 characters.') }}</p>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('SEO Description') }}</label>
                                            <textarea name="translations[{{ $locale }}][seo_description]" rows="3"
                                                      maxlength="500"
                                                      class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">{{ old("translations.{$locale}.seo_description", $t?->seo_description) }}</textarea>
                                            <p class="text-xs text-gray-500 mt-1">{{ __('Recommended: 150-160 characters.') }}</p>
                                        </div>

                                        <div x-data="{ seoImage: @js(old("translations.{$locale}.seo_image", $t?->seo_image ?? '')) }"
                                             @media-selected.window="if ($event.detail.target === $refs.seoImageInput) seoImage = $event.detail.url">
                                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('SEO Image') }}</label>
                                            <p class="text-xs text-gray-500 mb-3">{{ __('Open Graph image for social sharing.') }}</p>

                                            <div x-show="seoImage" x-cloak class="rounded-lg overflow-hidden border border-gray-200 relative mb-3">
                                                <img :src="seoImage" alt="SEO" class="w-full h-32 object-cover">
                                                <button type="button" @click="seoImage = ''; $refs.seoImageInput.value = ''"
                                                        aria-label="{{ __('Remove image') }}"
                                                        class="absolute top-2 right-2 w-8 h-8 sm:w-7 sm:h-7 rounded-full bg-red-600 text-white flex items-center justify-center hover:bg-red-700 transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>

                                            <input type="hidden" name="translations[{{ $locale }}][seo_image]" x-ref="seoImageInput" :value="seoImage">

                                            <button type="button"
                                                    @click="$dispatch('open-media-picker', { value: $refs.seoImageInput })"
                                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 sm:py-2.5 rounded-lg border-2 border-dashed border-gray-300 text-gray-700 text-sm font-medium hover:border-rj-purple hover:bg-rj-purple/5 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <span x-text="seoImage ? @js(__('Change Image')) : @js(__('Select from Media Library'))"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <div class="space-y-4 sm:space-y-6">

                <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Publish') }}</h3>
                    </div>

                    <div class="p-4 sm:p-6 space-y-4">

                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1"
                                   {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                                   class="mt-0.5 rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                            <span>
                                <span class="block text-sm font-medium text-gray-700">{{ __('Active') }}</span>
                                <span class="block text-xs text-gray-500 mt-0.5">{{ __('Visible on the site.') }}</span>
                            </span>
                        </label>

                        <div class="border-t border-gray-100 pt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Sort Order') }}</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}"
                                   min="0" max="99999" inputmode="numeric"
                                   class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
                            <p class="text-xs text-gray-500 mt-1">{{ __('Lower numbers appear first.') }}</p>
                        </div>

                        @if ($category->post_count > 0)
                            <div class="border-t border-gray-100 pt-4">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500">{{ __('Posts in category') }}</span>
                                    <span class="font-medium text-gray-900">{{ $category->post_count }}</span>
                                </div>
                            </div>
                        @endif

                    </div>

                    <div class="px-4 sm:px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-lg flex flex-col-reverse sm:flex-row sm:items-center gap-2 sm:gap-3">
                        <a href="{{ route('admin.posts.categories') }}" class="inline-flex items-center justify-center py-2 sm:py-0 text-sm text-gray-600 hover:text-gray-900">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition sm:order-first">
                            {{ __('Save Changes') }}
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Hierarchy') }}</h3>
                    </div>

                    <div class="p-4 sm:p-6 space-y-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Parent Category') }}</label>
                            <select name="parent_id" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
                                <option value="">{{ __('— None (root category) —') }}</option>
                                @foreach ($categories as $item)
                                    <option value="{{ $item->id }}" {{ old('parent_id', $category->parent_id) == $item->id ? 'selected' : '' }}>
                                        {{ $item->indented_name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">{{ __('Cannot select self or descendants.') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Slug') }}</label>
                            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}"
                                   pattern="[a-z0-9\-]+"
                                   autocapitalize="none" autocomplete="off" spellcheck="false"
                                   class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm font-mono lowercase">
                            @error('slug')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <div class="text-xs text-gray-500">
                                <div class="flex justify-between gap-3 mb-1">
                                    <span>{{ __('Created') }}</span>
                                    <span class="text-gray-700">{{ $category->created_at->format('Y-m-d H:i') }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span>{{ __('Updated') }}</span>
                                    <span class="text-gray-700">{{ $category->updated_at->format('Y-m-d H:i') }}</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100"
                     x-data="{ imageUrl: @js(old('image', $category->image ?? '')) }"
                     @media-selected.window="if ($event.detail.target === $refs.imageInput) imageUrl = $event.detail.url">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Featured Image') }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ __('Category thumbnail (any language).') }}</p>
                    </div>

                    <div class="p-4 sm:p-6 space-y-4">

                        <div x-show="imageUrl" x-cloak class="rounded-lg overflow-hidden border border-gray-200 relative">
                            <img :src="imageUrl" alt="Featured" class="w-full h-40 object-cover">
                            <button type="button" @click="imageUrl = ''; $refs.imageInput.value = ''"
                                    aria-label="{{ __('Remove image') }}"
                                    class="absolute top-2 right-2 w-8 h-8 sm:w-7 sm:h-7 rounded-full bg-red-600 text-white flex items-center justify-center hover:bg-red-700 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <input type="hidden" name="image" x-ref="imageInput" :value="imageUrl">

                        <button type="button"
                                @click="$dispatch('open-media-picker', { value: $refs.imageInput })"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 sm:py-2.5 rounded-lg border-2 border-dashed border-gray-300 text-gray-700 text-sm font-medium hover:border-rj-purple hover:bg-rj-purple/5 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span x-text="imageUrl ? @js(__('Change Image')) : @js(__('Select from Media Library'))"></span>
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-red-100">
                    <div class="px-4 sm:px-6 py-4 border-b border-red-100">
                        <h3 class="text-base font-semibold text-red-700">{{ __('Danger Zone') }}</h3>
                    </div>

                    <div class="p-4 sm:p-6">
                        @if ($category->children->count() > 0)
                            <p class="text-xs text-gray-500 mb-3">{{ __('Cannot delete — category has subcategories. Delete or move them first.') }}</p>
                        @endif

                        <button type="button"
                                onclick="if(confirm(@js(__('Delete this category? This cannot be undone.')))) document.getElementById('deleteForm').submit()"
                                {{ $category->children->count() > 0 ? 'disabled' : '' }}
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 sm:py-2.5 rounded-lg border-2 border-red-200 text-red-600 text-sm font-medium hover:bg-red-50 transition disabled:opacity-40 disabled:cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                            {{ __('Delete Category') }}
                        </button>
                    </div>
                </div>

            </div>

        </div>

    </form>

    <form method="POST" action="{{ route('admin.posts.categories.destroy', $category) }}" id="deleteForm" class="hidden">
        @csrf
        @method('DELETE')
    </form>

</div>
@endsection