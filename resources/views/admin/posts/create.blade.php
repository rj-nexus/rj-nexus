@extends('admin.layouts.app')

@section('title', __('Create Post'))

@section('content')
@php
    $rjTitleMax = 120;
    $rjSlugMax = 100;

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
        $isB = $l === $baseLocale;
        $keys = $isB
            ? ['title', 'slug', 'excerpt', 'content', 'seo_title', 'seo_description', 'focus_keyword']
            : ["translations.{$l}.title", "translations.{$l}.slug", "translations.{$l}.excerpt",
               "translations.{$l}.seo_title", "translations.{$l}.seo_description", "translations.{$l}.focus_keyword"];

        if ($errors->hasAny($keys)) {
            $rjErrLocales[] = $l;
        }
    }
@endphp

<style>
    .rj-cflag { display: inline-block; flex-shrink: 0; width: 22px; height: 22px; border-radius: 50%; object-fit: cover; background: #e2e8f0; box-shadow: 0 0 0 1px rgba(15, 23, 42, .08), 0 2px 5px -1px rgba(15, 23, 42, .18); transition: box-shadow .2s, transform .2s; }
    .rj-cflag-ph { display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 700; text-transform: uppercase; color: #64748b; }
    .rj-ltab.is-on .rj-cflag { box-shadow: 0 0 0 2px #8b5cf6, 0 0 0 4px rgba(139, 92, 246, .2); transform: scale(1.08); }
</style>

<div class="space-y-6" x-data="postCreator()" @pageshow.window="publishing = false" @resize.window="detectDevice()">

    <form method="POST" action="{{ route('admin.posts.store') }}" class="space-y-6" @submit="publishing = true">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <input type="hidden" name="edit_mode" :value="editMode">
        <input type="hidden" name="theme_template" :value="editMode === 'theme' ? themeTemplate : ''">
        <input type="hidden" name="open_builder" x-ref="openBuilder" value="0">
        <input type="hidden" name="builder_blocked" x-ref="builderBlocked" value="0">

        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.posts.index', ['type' => $type]) }}" class="text-gray-400 hover:text-gray-600 transition" aria-label="{{ __('Back') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <h2 class="text-base font-semibold text-gray-900">{{ $type === 'page' ? __('Create Page') : __('Create Post') }}</h2>
                    <p class="text-sm text-gray-500 mt-0.5">{{ __('Fill the basics, then choose how to design.') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.posts.index', ['type' => $type]) }}" class="text-sm text-gray-600 hover:text-gray-900">
                    {{ __('Cancel') }}
                </a>

                <template x-if="editMode !== 'builder'">
                    <button type="submit" :disabled="publishing" @click="saveAsDraft(false)"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition disabled:opacity-60 disabled:cursor-not-allowed">
                        <svg x-show="publishing" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        {{ __('Save Draft') }}
                    </button>
                </template>

                <template x-if="editMode === 'builder'">
                    <button type="submit" :disabled="publishing" @click="saveAsDraft(true)"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition disabled:opacity-60 disabled:cursor-not-allowed">
                        <svg x-show="!publishing" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
                        <svg x-show="publishing" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="isDesktop ? @js(__('Save & Open Builder')) : @js(__('Save'))"></span>
                    </button>
                </template>
            </div>
        </div>

        <div x-show="editMode === 'builder' && !isDesktop" x-cloak
             class="bg-amber-50 border-l-4 border-amber-400 text-amber-900 px-4 py-3 rounded-r-lg flex items-start gap-3" role="alert">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            <div class="text-sm">
                <p class="font-semibold">{{ __('RJ Builder is not supported on this device') }}</p>
                <p class="mt-0.5 text-amber-800">{{ __('The content will be saved as a draft, but the builder will not open. RJ Builder requires a PC or laptop.') }}</p>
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white rounded-lg shadow-sm border border-gray-100">

                    <div class="border-b border-gray-100 relative flex items-center bg-white rounded-t-lg group"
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
                                class="absolute left-1 z-10 w-6 h-6 flex items-center justify-center rounded-full bg-white shadow-sm border border-gray-200 text-gray-500 hover:text-rj-purple transition sm:opacity-0 sm:group-hover:opacity-100 focus:outline-none focus-visible:opacity-100"
                                aria-label="{{ __('Previous') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>

                        <nav class="flex gap-1 overflow-x-auto rj-scrollbar w-full px-8 pb-px"
                             x-ref="langTabs"
                             @mousedown="startDrag($event)"
                             @mouseleave="stopDrag()"
                             @mousemove="doDrag($event)"
                             style="scrollbar-width: none; -ms-overflow-style: none; cursor: grab;"
                             role="tablist">
                            @foreach ($locales as $locale)
                                @php $flag = $rjFlagUrl($locale); @endphp
                                <button type="button"
                                        role="tab"
                                        title="{{ rj_lang_name($locale) }}"
                                        @click="pick(@js($locale))"
                                        :class="activeLocale === @js($locale) ? 'is-on border-rj-purple text-rj-purple bg-rj-purple/5' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'"
                                        :aria-selected="activeLocale === @js($locale)"
                                        class="rj-ltab px-4 py-3 border-b-2 text-sm font-medium transition flex items-center gap-2 whitespace-nowrap rounded-t-lg">
                                    @if ($flag)
                                        <img src="{{ $flag }}" alt="" class="rj-cflag" loading="lazy" draggable="false">
                                    @else
                                        <span class="rj-cflag rj-cflag-ph" aria-hidden="true">{{ substr($locale, 0, 2) }}</span>
                                    @endif
                                    {{ rj_lang_name($locale) }}
                                    <span class="text-xs uppercase opacity-60">{{ $locale }}</span>
                                    @if ($locale === $baseLocale)
                                        <span class="w-1.5 h-1.5 rounded-full bg-rj-pink" title="{{ __('Default language') }}"></span>
                                    @endif
                                    @if (in_array($locale, $rjErrLocales, true))
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500" title="{{ __('This language has errors.') }}"></span>
                                    @endif
                                </button>
                            @endforeach
                        </nav>

                        <button type="button" @click="$refs.langTabs.scrollBy({ left: 200, behavior: 'smooth' })"
                                class="absolute right-1 z-10 w-6 h-6 flex items-center justify-center rounded-full bg-white shadow-sm border border-gray-200 text-gray-500 hover:text-rj-purple transition sm:opacity-0 sm:group-hover:opacity-100 focus:outline-none focus-visible:opacity-100"
                                aria-label="{{ __('Next') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>

                    </div>

                    <div class="p-6 space-y-5">
                        @foreach ($locales as $locale)
                            @php
                                $isBase = $locale === $baseLocale;
                                $titleKey = $isBase ? 'title' : "translations.{$locale}.title";
                                $slugKey = $isBase ? 'slug' : "translations.{$locale}.slug";
                                $titleCur = (string) old($titleKey, '');
                                $slugCur = (string) old($slugKey, '');
                            @endphp

                            <div x-show="activeLocale === @js($locale)" x-cloak class="space-y-5">

                                <div x-data="{ len: {{ mb_strlen($titleCur) }}, max: {{ $rjTitleMax }} }">
                                    <label for="title-{{ $locale }}" class="block text-sm font-medium text-gray-700 mb-1.5">
                                        {{ __('Title') }}
                                    </label>
                                    <input type="text"
                                           id="title-{{ $locale }}"
                                           name="{{ $isBase ? 'title' : "translations[{$locale}][title]" }}"
                                           value="{{ $titleCur }}"
                                           maxlength="{{ $rjTitleMax }}"
                                           autocomplete="off"
                                           placeholder="{{ __('Enter title...') }}"
                                           aria-describedby="title-hint-{{ $locale }}"
                                           @input="len = $event.target.value.length"
                                           :class="len > max ? 'ring-2 ring-red-300 border-red-400' : ''"
                                           class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base font-medium">
                                    <div id="title-hint-{{ $locale }}" class="flex items-start justify-between gap-3 mt-1 text-xs">
                                        @error($titleKey)
                                            <span class="text-red-500">{{ $message }}</span>
                                        @else
                                            <span class="text-gray-500">{{ __('Short and clear titles work best.') }}</span>
                                        @enderror
                                        <span class="flex-shrink-0 tabular-nums"
                                              :class="len > max ? 'text-red-600 font-semibold' : (len >= Math.floor(max * 0.9) ? 'text-amber-600 font-medium' : 'text-gray-500')">
                                            <span x-text="len"></span> / {{ $rjTitleMax }}
                                        </span>
                                    </div>
                                </div>

                                <div x-data="{ len: {{ mb_strlen($slugCur) }}, max: {{ $rjSlugMax }} }">
                                    <label for="slug-{{ $locale }}" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Slug') }}</label>
                                    <input type="text"
                                           id="slug-{{ $locale }}"
                                           name="{{ $isBase ? 'slug' : "translations[{$locale}][slug]" }}"
                                           value="{{ $slugCur }}"
                                           maxlength="{{ $rjSlugMax }}"
                                           autocomplete="off"
                                           spellcheck="false"
                                           placeholder="{{ __('auto-generated from title') }}"
                                           aria-describedby="slug-hint-{{ $locale }}"
                                           @input="len = $event.target.value.length"
                                           @blur="$el.value = slugify($el.value, max); len = $el.value.length"
                                           :class="len > max ? 'ring-2 ring-red-300 border-red-400' : ''"
                                           class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm font-mono lowercase">
                                    <div id="slug-hint-{{ $locale }}" class="flex items-start justify-between gap-3 mt-1 text-xs">
                                        @error($slugKey)
                                            <span class="text-red-500">{{ $message }}</span>
                                        @else
                                            <span class="text-gray-500">{{ __('Lowercase letters, numbers and hyphens.') }}</span>
                                        @enderror
                                        <span class="flex-shrink-0 tabular-nums"
                                              :class="len > max ? 'text-red-600 font-semibold' : (len >= Math.floor(max * 0.9) ? 'text-amber-600 font-medium' : 'text-gray-500')">
                                            <span x-text="len"></span> / {{ $rjSlugMax }}
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Excerpt') }}</label>
                                    <textarea name="{{ $isBase ? 'excerpt' : "translations[{$locale}][excerpt]" }}"
                                              rows="3"
                                              placeholder="{{ __('Short summary.') }}"
                                              class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">{{ old($isBase ? 'excerpt' : "translations.{$locale}.excerpt") }}</textarea>
                                </div>

                                @if ($isBase)
                                    <template x-if="editMode === 'classic'">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Content') }}</label>
                                            @include('admin.posts.partials.rich-editor', ['name' => 'content', 'value' => old('content', '')])
                                            <p class="text-xs text-gray-500 mt-1">{{ __('Supports HTML and RJ shortcodes.') }}</p>
                                        </div>
                                    </template>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Edit Mode') }}</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ __('Choose how to design this content.') }}</p>
                    </div>
                    <div class="p-6 space-y-3">
                        <label class="flex items-start gap-3 p-3 rounded-lg border-2 cursor-pointer transition"
                               :class="editMode === 'builder' ? 'border-rj-purple bg-rj-purple/5' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" value="builder" x-model="editMode" class="mt-0.5 text-rj-purple focus:ring-rj-purple">
                            <span class="flex-1">
                                <span class="block text-sm font-semibold text-gray-900">RJBuilder</span>
                                <span class="block text-xs text-gray-500 mt-0.5">{{ __('Drag-and-drop blocks. Visual editing.') }}</span>
                                <span x-show="!isDesktop" x-cloak class="block text-xs text-amber-600 mt-1">{{ __('Requires a PC or laptop.') }}</span>
                            </span>
                        </label>
                        <label class="flex items-start gap-3 p-3 rounded-lg border-2 cursor-pointer transition"
                               :class="editMode === 'classic' ? 'border-rj-purple bg-rj-purple/5' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" value="classic" x-model="editMode" class="mt-0.5 text-rj-purple focus:ring-rj-purple">
                            <span class="flex-1">
                                <span class="block text-sm font-semibold text-gray-900">{{ __('Classic Editor') }}</span>
                                <span class="block text-xs text-gray-500 mt-0.5">{{ __('Visual editor with HTML mode.') }}</span>
                            </span>
                        </label>
                        @if(!empty($themeTemplates))
                            <label class="flex items-start gap-3 p-3 rounded-lg border-2 cursor-pointer transition"
                                   :class="editMode === 'theme' ? 'border-rj-purple bg-rj-purple/5' : 'border-gray-200 hover:border-gray-300'">
                                <input type="radio" value="theme" x-model="editMode" class="mt-0.5 text-rj-purple focus:ring-rj-purple">
                                <span class="flex-1">
                                    <span class="block text-sm font-semibold text-gray-900">{{ __('Theme Template') }}</span>
                                    <span class="block text-xs text-gray-500 mt-0.5">{{ __('Use a pre-built page layout from your theme.') }}</span>
                                </span>
                            </label>
                            <div x-show="editMode === 'theme'" x-cloak class="pt-3 border-t border-gray-100">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Template') }}</label>
                                <select x-model="themeTemplate"
                                        class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                                    <option value="">{{ __('— Select template —') }}</option>
                                    @foreach($themeTemplates as $tpl)
                                        <option value="{{ $tpl['id'] }}">{{ $tpl['label'] }}</option>
                                    @endforeach
                                </select>
                                @foreach($themeTemplates as $tpl)
                                    <p x-show="themeTemplate === @js($tpl['id'])" x-cloak class="text-xs text-gray-500 mt-2 leading-relaxed">
                                        {{ $tpl['description'] ?? '' }}
                                    </p>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">{{ __('SEO Settings') }}</h3>
                            <p class="text-xs text-gray-500 mt-1">{{ __('Optimize for search engines.') }}</p>
                        </div>
                        <button type="button" @click="generateSeo()" :disabled="seoLoading" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 text-xs font-bold border border-purple-200 hover:bg-purple-100 transition disabled:opacity-50">
                            <svg x-show="!seoLoading" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            <svg x-show="seoLoading" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            {{ __('Auto SEO') }}
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        @foreach ($locales as $locale)
                            <div x-show="activeLocale === @js($locale)" x-cloak class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('SEO Title') }}</label>
                                    <input type="text"
                                           name="{{ $locale === $baseLocale ? 'seo_title' : "translations[{$locale}][seo_title]" }}"
                                           value="{{ old($locale === $baseLocale ? 'seo_title' : "translations.{$locale}.seo_title") }}"
                                           placeholder="{{ __('Meta title...') }}"
                                           class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('SEO Description') }}</label>
                                    <textarea name="{{ $locale === $baseLocale ? 'seo_description' : "translations[{$locale}][seo_description]" }}"
                                              rows="3"
                                              placeholder="{{ __('Meta description...') }}"
                                              class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">{{ old($locale === $baseLocale ? 'seo_description' : "translations.{$locale}.seo_description") }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Focus Keyword') }}</label>
                                    <input type="text"
                                           name="{{ $locale === $baseLocale ? 'focus_keyword' : "translations[{$locale}][focus_keyword]" }}"
                                           value="{{ old($locale === $baseLocale ? 'focus_keyword' : "translations.{$locale}.focus_keyword") }}"
                                           placeholder="{{ __('Main keyword...') }}"
                                           class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Publish Settings') }}</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Status') }}</label>
                            <select name="status" x-ref="status" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                                <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>{{ __('Draft') }}</option>
                                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>{{ __('Published') }}</option>
                                <option value="scheduled" {{ old('status') === 'scheduled' ? 'selected' : '' }}>{{ __('Scheduled') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Publish Date') }}</label>
                            <input type="datetime-local"
                                   name="published_at"
                                   value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                        </div>
                        <div class="border-t border-gray-100 pt-4 space-y-3">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="is_sticky" value="1" {{ old('is_sticky') ? 'checked' : '' }}
                                       class="mt-0.5 rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                <span>
                                    <span class="block text-sm font-medium text-gray-700">{{ __('Sticky') }}</span>
                                    <span class="block text-xs text-gray-500 mt-0.5">{{ __('Pin to top of archive.') }}</span>
                                </span>
                            </label>
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="allow_comments" value="1" {{ old('allow_comments', '1') ? 'checked' : '' }}
                                       class="mt-0.5 rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                <span>
                                    <span class="block text-sm font-medium text-gray-700">{{ __('Allow Comments') }}</span>
                                    <span class="block text-xs text-gray-500 mt-0.5">{{ __('Enable comment form.') }}</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('Featured Image') }}</h3>
                    </div>
                    <div class="p-6" x-data="{ imageUrl: @js(old('featured_image', '')) }"
                         @media-selected.window="if ($event.detail.target === $refs.imageInput) imageUrl = $event.detail.url">
                        <div x-show="imageUrl" x-cloak class="rounded-lg overflow-hidden border border-gray-200 relative mb-3">
                            <img :src="imageUrl" alt="" class="w-full h-40 object-cover">
                            <button type="button" @click="imageUrl = ''; $refs.imageInput.value = ''"
                                    aria-label="{{ __('Remove image') }}" title="{{ __('Remove image') }}"
                                    class="absolute top-2 right-2 w-7 h-7 rounded-full bg-red-600 text-white flex items-center justify-center hover:bg-red-700 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <input type="hidden" name="featured_image" x-ref="imageInput" :value="imageUrl">
                        <button type="button"
                                @click="$dispatch('open-media-picker', { value: $refs.imageInput, type: 'image' })"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border-2 border-dashed border-gray-300 text-gray-700 text-sm font-medium hover:border-rj-purple hover:bg-rj-purple/5 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span x-text="imageUrl ? @js(__('Change Image')) : @js(__('Select Image'))"></span>
                        </button>
                    </div>
                </div>

                @if($type !== 'page')
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-base font-semibold text-gray-900">{{ __('Categories') }}</h3>
                        </div>
                        <div class="p-6">
                            @if ($categories->isEmpty())
                                <p class="text-sm text-gray-500">{{ __('No categories yet.') }}
                                    <a href="{{ route('admin.posts.categories.create') }}" target="_blank" rel="noopener" class="text-rj-purple hover:underline">{{ __('Create one →') }}</a>
                                </p>
                            @else
                                <div class="max-h-64 overflow-y-auto rj-scrollbar space-y-1.5 pr-1">
                                    @foreach ($categories as $cat)
                                        <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50 cursor-pointer">
                                            <input type="checkbox" name="categories[]" value="{{ $cat->id }}"
                                                   {{ in_array($cat->id, old('categories', [])) ? 'checked' : '' }}
                                                   class="rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                            <span class="text-sm text-gray-700">{{ $cat->indented_name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-base font-semibold text-gray-900">{{ __('Tags') }}</h3>
                        </div>
                        <div class="p-6">
                            @if ($tags->isEmpty())
                                <p class="text-sm text-gray-500">{{ __('No tags yet.') }}
                                    <a href="{{ route('admin.posts.tags') }}" target="_blank" rel="noopener" class="text-rj-purple hover:underline">{{ __('Create one →') }}</a>
                                </p>
                            @else
                                <div class="max-h-48 overflow-y-auto rj-scrollbar space-y-1.5 pr-1">
                                    @foreach ($tags as $tag)
                                        <label class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-50 cursor-pointer">
                                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                                   {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}
                                                   class="rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                            <span class="text-sm text-gray-700">{{ $tag->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </form>

</div>

@include('admin.posts.partials.rich-editor-assets')

<script>
function postCreator() {
    const baseLocale = @js($baseLocale);
    const errLocales = @js($rjErrLocales);

    return {
        activeLocale: errLocales.length ? errLocales[0] : baseLocale,
        baseLocale: baseLocale,
        editMode: @js(old('edit_mode', $type === 'page' ? 'builder' : 'classic')),
        themeTemplate: @js(old('theme_template', '')),
        publishing: false,
        seoLoading: false,
        isDesktop: true,

        init() {
            this.detectDevice();
        },

        detectDevice() {
            const ua = navigator.userAgent || '';
            const mobileUa = /Android|iPhone|iPad|iPod|Mobi|Tablet|Silk|Kindle|PlayBook/i.test(ua);
            const ipadOs = /Macintosh/i.test(ua) && navigator.maxTouchPoints > 1;
            const coarse = window.matchMedia('(pointer: coarse)').matches;
            const noHover = window.matchMedia('(hover: none)').matches;
            const narrow = window.innerWidth < 1024;
            this.isDesktop = !(mobileUa || ipadOs || coarse || noHover || narrow);
        },

        saveAsDraft(openBuilder) {
            this.detectDevice();
            const blocked = openBuilder && !this.isDesktop;
            this.$refs.openBuilder.value = (openBuilder && this.isDesktop) ? '1' : '0';
            this.$refs.builderBlocked.value = blocked ? '1' : '0';
            if ((!openBuilder || blocked) && this.$refs.status) {
                this.$refs.status.value = 'draft';
            }
        },

        slugify(value, max) {
            return String(value || '')
                .trim()
                .toLowerCase()
                .replace(/\s+/g, '-')
                .replace(/[^\p{L}\p{N}\-_]+/gu, '')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '')
                .slice(0, max)
                .replace(/-$/, '');
        },

        async generateSeo() {
            const isBase = this.activeLocale === this.baseLocale;
            const titleName = isBase ? 'title' : 'translations[' + this.activeLocale + '][title]';

            const titleInput = document.querySelector('[name="' + titleName + '"]');
            const contentInput = isBase ? document.querySelector('[name="content"]') : null;

            const title = titleInput ? titleInput.value : '';
            const content = contentInput ? contentInput.value : '';

            if (!title) {
                alert(@js(__('Please enter a title first.')));
                return;
            }

            this.seoLoading = true;

            try {
                const res = await fetch(@js(route('admin.posts.ai.generate-seo')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @js(csrf_token()),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        title: title,
                        content: content,
                        locale: this.activeLocale
                    })
                });
                const data = await res.json();

                if (data.success) {
                    const n = (f) => isBase ? f : 'translations[' + this.activeLocale + '][' + f + ']';
                    const setVal = (field, val) => {
                        const el = document.querySelector('[name="' + n(field) + '"]');
                        if (el) {
                            el.value = val;
                            el.dispatchEvent(new Event('input'));
                        }
                    };

                    setVal('seo_title', data.seo_title);
                    setVal('seo_description', data.seo_description);
                    setVal('focus_keyword', data.focus_keyword);
                } else {
                    alert(data.message || @js(__('AI generation failed.')));
                }
            } catch (e) {
                alert(@js(__('Network error.')));
            } finally {
                this.seoLoading = false;
            }
        }
    };
}
</script>
@endsection