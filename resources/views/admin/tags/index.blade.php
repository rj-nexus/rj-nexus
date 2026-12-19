@extends('admin.layouts.app')

@section('title', __('Tags'))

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
        if ($errors->has("translations.{$l}.name")) {
            $rjErrLocales[] = $l;
        }
    }

    $rjActive = count($rjErrLocales) ? $rjErrLocales[0] : $rjBase;
@endphp

<style>
    .rj-cflag { display: inline-block; flex-shrink: 0; width: 22px; height: 22px; border-radius: 50%; object-fit: cover; background: #e2e8f0; box-shadow: 0 0 0 1px rgba(15, 23, 42, .08), 0 2px 5px -1px rgba(15, 23, 42, .18); transition: box-shadow .2s, transform .2s; }
    .rj-cflag-ph { display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 700; text-transform: uppercase; color: #64748b; }
    .rj-ltab.is-on .rj-cflag { box-shadow: 0 0 0 2px #8b5cf6, 0 0 0 4px rgba(139, 92, 246, .2); transform: scale(1.08); }
    .rj-chip .rj-cflag { width: 16px; height: 16px; box-shadow: 0 0 0 1px rgba(15, 23, 42, .1); }
    .rj-chip .rj-cflag-ph { font-size: 6px; }
</style>

<div class="space-y-4 sm:space-y-6">

    <div>
        <h2 class="text-base font-semibold text-gray-900">{{ __('Tags') }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ __('Simple labels to group related posts. No SEO, no hierarchy.') }}</p>
    </div>

    <div class="grid grid-cols-3 gap-2 sm:gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3 sm:p-5">
            <div class="text-[11px] sm:text-xs text-gray-500 uppercase tracking-wide truncate">{{ __('Total') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total']) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3 sm:p-5">
            <div class="text-[11px] sm:text-xs text-gray-500 uppercase tracking-wide truncate">{{ __('Used') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-green-600 mt-1">{{ number_format($stats['used']) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3 sm:p-5">
            <div class="text-[11px] sm:text-xs text-gray-500 uppercase tracking-wide truncate">{{ __('Unused') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-amber-600 mt-1">{{ number_format($stats['unused']) }}</div>
        </div>
    </div>

    {{-- ===== Add new tag ===== --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-100">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
            <h3 class="text-base font-semibold text-gray-900">{{ __('Add New Tag') }}</h3>
            <p class="text-sm text-gray-500 mt-1">{{ __('Add a tag name in each language. Base language is required.') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.posts.tags.store') }}" class="p-4 sm:p-6 space-y-4"
              x-data="{ activeLocale: @js($rjActive) }">
            @csrf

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
                         this.scrollLeft = this.$refs.tagLangTabs.scrollLeft;
                     },
                     stopDrag() {
                         this.isDown = false;
                         this.$refs.tagLangTabs.classList.remove('cursor-grabbing', 'select-none');
                     },
                     doDrag(e) {
                         if (!this.isDown) return;
                         const dx = e.pageX - this.startX;
                         if (Math.abs(dx) > 5) {
                             this.moved = true;
                             this.$refs.tagLangTabs.classList.add('cursor-grabbing', 'select-none');
                         }
                         if (this.moved) {
                             e.preventDefault();
                             this.$refs.tagLangTabs.scrollLeft = this.scrollLeft - dx;
                         }
                     },
                     pick(l) {
                         if (this.moved) { this.moved = false; return; }
                         activeLocale = l;
                     },
                     reveal() {
                         this.$nextTick(() => {
                             const nav = this.$refs.tagLangTabs;
                             const el = nav ? nav.querySelector('.rj-ltab.is-on') : null;
                             if (!nav || !el) return;
                             nav.scrollTo({ left: Math.max(0, el.offsetLeft - nav.clientWidth / 2 + el.offsetWidth / 2), behavior: 'smooth' });
                         });
                     }
                 }"
                 x-init="$watch('activeLocale', () => reveal()); reveal()"
                 @mouseup.window="stopDrag()">

                <button type="button" @click="$refs.tagLangTabs.scrollBy({ left: -200, behavior: 'smooth' })"
                        class="hidden sm:flex absolute left-1 z-10 w-6 h-6 items-center justify-center rounded-full bg-white shadow-sm border border-gray-200 text-gray-500 hover:text-rj-purple transition opacity-0 group-hover:opacity-100 focus:outline-none focus-visible:opacity-100"
                        aria-label="{{ __('Previous') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <nav class="flex gap-1 overflow-x-auto rj-scrollbar w-full px-0 sm:px-8 pb-px"
                     x-ref="tagLangTabs"
                     @mousedown="startDrag($event)"
                     @mouseleave="stopDrag()"
                     @mousemove="doDrag($event)"
                     style="scrollbar-width: none; -ms-overflow-style: none; -webkit-overflow-scrolling: touch; cursor: grab;"
                     role="tablist">
                    @foreach ($locales as $locale)
                        @php $flag = $rjFlagUrl($locale); @endphp
                        <button type="button"
                                role="tab"
                                title="{{ rj_lang_name($locale) }}"
                                @click="pick(@js($locale))"
                                :class="activeLocale === @js($locale) ? 'is-on border-rj-purple text-rj-purple bg-rj-purple/5' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-gray-50'"
                                :aria-selected="activeLocale === @js($locale)"
                                class="rj-ltab px-3 sm:px-4 py-2.5 border-b-2 text-sm font-medium transition flex items-center gap-2 whitespace-nowrap rounded-t-lg flex-shrink-0">
                            @if ($flag)
                                <img src="{{ $flag }}" alt="" class="rj-cflag" loading="lazy" draggable="false">
                            @else
                                <span class="rj-cflag rj-cflag-ph" aria-hidden="true">{{ substr($locale, 0, 2) }}</span>
                            @endif
                            {{ rj_lang_name($locale) }}
                            <span class="text-xs uppercase opacity-60">{{ $locale }}</span>
                            @if ($locale === $rjBase)
                                <span class="w-1.5 h-1.5 rounded-full bg-rj-pink" title="{{ __('Default language') }}"></span>
                            @endif
                            @if (in_array($locale, $rjErrLocales, true))
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500" title="{{ __('This language has errors.') }}"></span>
                            @endif
                        </button>
                    @endforeach
                </nav>

                <button type="button" @click="$refs.tagLangTabs.scrollBy({ left: 200, behavior: 'smooth' })"
                        class="hidden sm:flex absolute right-1 z-10 w-6 h-6 items-center justify-center rounded-full bg-white shadow-sm border border-gray-200 text-gray-500 hover:text-rj-purple transition opacity-0 group-hover:opacity-100 focus:outline-none focus-visible:opacity-100"
                        aria-label="{{ __('Next') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

            </div>

            @foreach ($locales as $locale)
                <div x-show="activeLocale === @js($locale)" x-cloak>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        {{ __('Tag Name') }}
                        @if ($locale === $rjBase)
                            <span class="text-red-500">*</span>
                        @endif
                    </label>
                    <input type="text"
                           name="translations[{{ $locale }}][name]"
                           value="{{ old("translations.{$locale}.name") }}"
                           placeholder="{{ __('e.g. Laravel, Tutorial, News') }}"
                           autocomplete="off"
                           class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm"
                           {{ $locale === $rjBase ? 'required' : '' }}>
                    @error("translations.{$locale}.name")
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div class="pt-2">
                <button type="submit" class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Create Tag') }}
                </button>
            </div>
        </form>
    </div>

    {{-- ===== Tags list ===== --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-100">

        <div class="px-3 sm:px-4 py-3 border-b border-gray-100 flex items-center justify-between gap-3 sm:gap-4 flex-wrap">
            <form method="GET" action="{{ route('admin.posts.tags') }}" class="relative w-full sm:flex-1 sm:min-w-[200px] sm:max-w-md">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" name="search" value="{{ request('search') }}"
                       placeholder="{{ __('Search tags...') }}"
                       enterkeyhint="search"
                       class="w-full pl-10 pr-3 py-2.5 sm:py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
            </form>

            @if ($tags->count() > 0)
                <div class="text-xs text-gray-500">{{ $tags->count() }} {{ __('tag(s)') }}</div>
            @endif
        </div>

        @if ($tags->isEmpty())
            <div class="p-10 sm:p-16 text-center">
                <svg class="w-14 h-14 sm:w-16 sm:h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <p class="mt-4 text-sm text-gray-500">
                    @if (request('search'))
                        {{ __('No tags match your search.') }}
                    @else
                        {{ __('No tags yet. Create your first tag above.') }}
                    @endif
                </p>
            </div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach ($tags as $tag)
                    <div class="px-3 sm:px-6 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 hover:bg-gray-50/50"
                         x-data="{ editing: false, activeLocale: @js($rjBase) }">

                        {{-- View mode --}}
                        <div x-show="!editing" class="flex items-start sm:items-center gap-3 min-w-0 flex-1">
                            <div class="w-9 h-9 sm:w-8 sm:h-8 rounded-lg bg-rj-purple/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-rj-purple" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-sm font-medium text-gray-900 break-words">{{ $tag->name }}</span>
                                    <code class="text-xs text-gray-500 font-mono bg-gray-50 px-1.5 py-0.5 rounded max-w-[180px] truncate">{{ $tag->slug }}</code>
                                </div>

                                @if ($tag->translations->count() > 1)
                                    <div class="flex items-center gap-x-3 gap-y-1 mt-1 flex-wrap">
                                        @foreach ($tag->translations as $t)
                                            <span class="text-xs text-gray-400 break-words">
                                                <span class="uppercase">{{ $t->locale }}</span>: {{ $t->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <span class="inline-flex items-center justify-center min-w-[32px] px-2 py-0.5 rounded-full text-xs font-medium flex-shrink-0 {{ $tag->post_count > 0 ? 'bg-rj-purple/10 text-rj-purple' : 'bg-gray-100 text-gray-500' }}"
                                  title="{{ __('Posts') }}">
                                {{ $tag->post_count }}
                            </span>
                        </div>

                        <div x-show="!editing" class="flex items-center gap-2 sm:gap-1 flex-shrink-0">
                            <button type="button" @click="editing = true"
                                    class="inline-flex items-center justify-center gap-1.5 h-9 sm:h-8 px-3 sm:px-0 sm:w-8 rounded-lg border border-gray-200 sm:border-0 text-gray-700 sm:text-gray-500 text-xs font-medium hover:bg-rj-purple/10 hover:text-rj-purple transition"
                                    title="{{ __('Edit') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                <span class="sm:hidden">{{ __('Edit') }}</span>
                            </button>

                            <form method="POST" action="{{ route('admin.posts.tags.destroy', $tag) }}"
                                  onsubmit="return confirm(@js(__('Delete this tag?')))" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-1.5 h-9 sm:h-8 px-3 sm:px-0 sm:w-8 rounded-lg border border-gray-200 sm:border-0 text-gray-700 sm:text-gray-500 text-xs font-medium hover:bg-red-50 hover:text-red-600 transition disabled:opacity-40 sm:disabled:opacity-30 disabled:cursor-not-allowed"
                                        title="{{ __('Delete') }}"
                                        {{ $tag->post_count > 0 ? 'disabled' : '' }}>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                    <span class="sm:hidden">{{ __('Delete') }}</span>
                                </button>
                            </form>
                        </div>

                        {{-- Edit mode --}}
                        <form x-show="editing" x-cloak method="POST" action="{{ route('admin.posts.tags.update', $tag) }}" class="flex-1 space-y-3">
                            @csrf
                            @method('PUT')

                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($locales as $locale)
                                    @php $flag = $rjFlagUrl($locale); @endphp
                                    <button type="button"
                                            title="{{ rj_lang_name($locale) }}"
                                            @click="activeLocale = @js($locale)"
                                            :class="activeLocale === @js($locale) ? 'bg-rj-purple text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                            class="rj-chip inline-flex items-center gap-1.5 pl-1.5 pr-2.5 py-1 rounded-full text-xs font-medium uppercase transition">
                                        @if ($flag)
                                            <img src="{{ $flag }}" alt="" class="rj-cflag" loading="lazy" draggable="false">
                                        @else
                                            <span class="rj-cflag rj-cflag-ph" aria-hidden="true">{{ substr($locale, 0, 2) }}</span>
                                        @endif
                                        {{ $locale }}
                                    </button>
                                @endforeach
                            </div>

                            @foreach ($locales as $locale)
                                @php
                                    $t = $tag->translations->firstWhere('locale', $locale);
                                @endphp
                                <div x-show="activeLocale === @js($locale)" x-cloak>
                                    <input type="text"
                                           name="translations[{{ $locale }}][name]"
                                           value="{{ $t?->name }}"
                                           placeholder="{{ rj_lang_name($locale) }}"
                                           autocomplete="off"
                                           class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm"
                                           {{ $locale === $rjBase ? 'required' : '' }}>
                                </div>
                            @endforeach

                            <div class="flex items-center gap-2">
                                <button type="submit" class="inline-flex items-center justify-center flex-1 sm:flex-none px-4 sm:px-3 py-2.5 sm:py-1.5 rounded-lg bg-gray-900 text-white text-xs font-medium hover:bg-gray-800 transition">
                                    {{ __('Save') }}
                                </button>
                                <button type="button" @click="editing = false"
                                        class="inline-flex items-center justify-center flex-1 sm:flex-none px-4 sm:px-3 py-2.5 sm:py-1.5 rounded-lg border border-gray-200 sm:border-0 text-xs text-gray-600 hover:text-gray-800">
                                    {{ __('Cancel') }}
                                </button>
                            </div>
                        </form>

                    </div>
                @endforeach
            </div>
        @endif

    </div>

</div>
@endsection