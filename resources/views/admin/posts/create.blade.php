@extends('admin.layouts.app')

@section('title', $type === 'page' ? __('Create Page') : __('Create Post'))

@section('content')
@php
    $rjTitleMax = 120;
    $rjSlugMax = 100;

    $rjFlagUrl = function (string $code) {
        $names = array_unique([$code, strtolower($code), str_replace('_', '-', strtolower($code)), strtolower(preg_split('/[-_]/', $code)[0])]);
        foreach ($names as $n) {
            foreach (['svg', 'webp', 'png', 'jpg', 'jpeg', 'gif', 'avif'] as $e) {
                if (file_exists(public_path("images/flags/{$n}.{$e}"))) {
                    return asset("images/flags/{$n}.{$e}");
                }
            }
        }
        return null;
    };

    $rjErrLocales = [];
    foreach ($locales as $l) {
        $fields = ['title', 'slug', 'excerpt', 'content', 'seo_title', 'seo_description', 'focus_keyword'];
        $keys = $l === $baseLocale ? $fields : array_map(fn ($f) => "translations.{$l}.{$f}", $fields);
        if ($errors->hasAny($keys)) {
            $rjErrLocales[] = $l;
        }
    }

    $rjErrTab = null;
    if ($errors->hasAny(['seo_title', 'seo_description', 'focus_keyword'])) {
        $rjErrTab = 'seo';
    } elseif ($errors->hasAny(['title', 'slug', 'excerpt', 'content'])) {
        $rjErrTab = 'content';
    }

    $back = route('admin.posts.index', ['type' => $type]);

    $icon = function (string $name) {
        $paths = [
            'back' => 'M19 12H5M12 19l-7-7 7-7',
            'left' => 'M15 18l-6-6 6-6',
            'right' => 'M9 18l6-6-6-6',
            'x' => 'M18 6L6 18M6 6l12 12',
            'phone' => 'M8 2h8a2 2 0 012 2v16a2 2 0 01-2 2H8a2 2 0 01-2-2V4a2 2 0 012-2zM11 18h2',
            'monitor' => 'M4 4h16a2 2 0 012 2v9a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2zM8 21h8M12 17v4',
            'spark' => 'M12 3l1.9 5.6L19.5 10l-5.6 1.9L12 17.5l-1.9-5.6L4.5 10l5.6-1.4z',
            'check' => 'M20 6L9 17l-5-5',
            'alert' => 'M12 7v6M12 17h.01',
        ];

        return '<svg class="pcp-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $paths[$name] . '"/></svg>';
    };

    // Şəkil seçmə sahəsi (SEO, OG, Twitter, Featured üçün eyni)
    $imageField = function (string $name, string $label) use ($icon) {
        $close = $icon('x');
        $value = e(json_encode((string) old(str_replace(['[', ']'], ['.', ''], $name), '')));
        $name = e($name);
        $label = e($label);
        $select = e(__('Select Image'));
        $change = e(__('Change Image'));
        $remove = e(__('Remove image'));

        return <<<HTML
        <div class="pcp-field" x-data="{ image: {$value} }" x-init="\$watch('image', () => \$nextTick(() => \$dispatch('pcp-refresh')))"
             @media-selected.window="if (\$event.detail.target === \$refs.input) image = \$event.detail.url">
            <span class="pcp-label">{$label}</span>
            <div class="pcp-thumb" x-show="image" x-cloak>
                <img :src="image" alt="">
                <button type="button" @click="image = ''" aria-label="{$remove}">{$close}</button>
            </div>
            <input type="hidden" name="{$name}" x-ref="input" :value="image">
            <button type="button" class="pcp-drop" @click="\$dispatch('open-media-picker', { value: \$refs.input, type: 'image' })">
                <span x-show="!image">{$select}</span><span x-show="image" x-cloak>{$change}</span>
            </button>
        </div>
        HTML;
    };
@endphp

<div class="pcp" x-data="postCreator()" @pageshow.window="publishing = false" @resize.window.debounce.150ms="detectDevice()" @pcp-refresh="refreshPreview()">
<form method="POST" action="{{ route('admin.posts.store') }}" class="pcp-stack" @submit="publishing = true" @input="refreshPreview()" @change="refreshPreview()">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="edit_mode" :value="editMode">
    <input type="hidden" name="theme_template" :value="editMode === 'theme' ? themeTemplate : ''">
    <input type="hidden" name="open_builder" x-ref="openBuilder" value="0">
    <input type="hidden" name="builder_blocked" x-ref="builderBlocked" value="0">

    <div class="pcp-head">
        <a href="{{ $back }}" class="pcp-icon" aria-label="{{ __('Back') }}">{!! $icon('back') !!}</a>
        <div>
            <h2>{{ $type === 'page' ? __('Create Page') : __('Create Post') }}</h2>
            <p class="pcp-muted">{{ __('Fill the basics, then choose how to design.') }}</p>
        </div>
    </div>

    <div class="pcp-note pcp-warn" x-show="editMode === 'builder' && !isDesktop" x-cloak role="alert">
        <strong>{{ __('RJ Builder is not supported on this device') }}</strong>
        <div>{{ __('The content will be saved as a draft, but the builder will not open. RJ Builder requires a PC or laptop.') }}</div>
    </div>

    @if($errors->any())
        <div class="pcp-note pcp-error" role="alert">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div class="pcp-grid">
        <div class="pcp-stack">
            <div class="pcp-card pcp-nav">
                <div class="pcp-tabs" role="tablist">
                    @foreach(['content' => __('Content'), 'seo' => __('SEO'), 'social' => __('Social'), 'advanced' => __('Advanced')] as $key => $label)
                        <button type="button" role="tab" @click="activeTab = '{{ $key }}'" :class="{ 'on': activeTab === '{{ $key }}' }">{{ $label }}</button>
                    @endforeach
                </div>

                <div class="pcp-langs" x-show="activeTab !== 'advanced'">
                    <button type="button" class="pcp-arrow" @click="scrollLangs(-1)" aria-label="{{ __('Previous') }}">{!! $icon('left') !!}</button>
                    <div class="pcp-langlist" x-ref="langs" role="tablist"
                         @wheel="if (Math.abs($event.deltaY) > Math.abs($event.deltaX) && $el.scrollWidth > $el.clientWidth) { $event.preventDefault(); $el.scrollLeft += $event.deltaY }"
                         @pointerdown="dragStart($event)" @pointermove.window="dragMove($event)" @pointerup.window="down = false" @pointercancel.window="down = false"
                         @click.capture="if (moved) { $event.stopPropagation(); moved = false }" @dragstart.prevent>
                        @foreach($locales as $locale)
                            @php
                                $flag = $rjFlagUrl($locale);
                            @endphp
                            <button type="button" role="tab" data-lang="{{ $locale }}" class="pcp-lang"
                                    @click="activeLocale = @js($locale)" :class="{ 'on': activeLocale === @js($locale) }">
                                @if($flag)<img src="{{ $flag }}" alt="">@else<i>{{ strtoupper(substr($locale, 0, 2)) }}</i>@endif
                                <span>{{ rj_lang_name($locale) }}</span>
                                <small>{{ strtoupper($locale) }}</small>
                                @if($locale === $baseLocale)<em class="pcp-dot base" title="{{ __('Default language') }}"></em>@endif
                                @if(in_array($locale, $rjErrLocales, true))<em class="pcp-dot err" title="{{ __('This language has errors.') }}"></em>@endif
                            </button>
                        @endforeach
                    </div>
                    <button type="button" class="pcp-arrow" @click="scrollLangs(1)" aria-label="{{ __('Next') }}">{!! $icon('right') !!}</button>
                </div>
            </div>

            {{-- ===== Content ===== --}}
            <div class="pcp-card pcp-body" x-show="activeTab === 'content'">
                @foreach($locales as $locale)
                    @php
                        $isBase = $locale === $baseLocale;
                        $n = fn ($f) => $isBase ? $f : "translations[{$locale}][{$f}]";
                        $o = fn ($f) => $isBase ? $f : "translations.{$locale}.{$f}";
                    @endphp
                    <div class="pcp-stack" x-show="activeLocale === @js($locale)" x-cloak>
                        @foreach([['title', __('Title'), $rjTitleMax, __('Enter title...'), __('Short and clear titles work best.')], ['slug', __('Slug'), $rjSlugMax, __('auto-generated from title'), __('Lowercase letters, numbers and hyphens.')]] as [$f, $label, $max, $holder, $hint])
                            <label class="pcp-field" x-data="{ len: {{ mb_strlen((string) old($o($f), '')) }} }">
                                <span class="pcp-label">{{ $label }}</span>
                                <input type="text" name="{{ $n($f) }}" value="{{ old($o($f)) }}" maxlength="{{ $max }}" placeholder="{{ $holder }}" autocomplete="off"
                                       @input="len = $el.value.length"
                                       @if($f === 'slug') @blur="$el.value = slugify($el.value, {{ $max }}); len = $el.value.length; refreshPreview()" spellcheck="false" autocapitalize="none" @endif>
                                <span class="pcp-hint">
                                    @error($o($f))<b>{{ $message }}</b>@else<span>{{ $hint }}</span>@enderror
                                    <span><span x-text="len"></span> / {{ $max }}</span>
                                </span>
                            </label>
                        @endforeach

                        <label class="pcp-field">
                            <span class="pcp-label">{{ __('Excerpt') }}</span>
                            <textarea name="{{ $n('excerpt') }}" rows="3" placeholder="{{ __('Short summary. Auto-used for SEO description if empty.') }}">{{ old($o('excerpt')) }}</textarea>
                        </label>

                        @if($isBase)
                            <template x-if="editMode === 'classic'">
                                <div class="pcp-field">
                                    <span class="pcp-label">{{ __('Content') }}</span>
                                    @include('admin.posts.partials.rich-editor', ['name' => 'content', 'value' => old('content', '')])
                                    <span class="pcp-hint">{{ __('Supports HTML and RJ shortcodes.') }}</span>
                                </div>
                            </template>
                            <template x-if="editMode === 'builder'">
                                <div class="pcp-note pcp-info"><strong>{{ __('RJBuilder mode active') }}</strong> — {{ __('Save the draft, then click "Open Builder" to design visually.') }}</div>
                            </template>
                            <template x-if="editMode === 'theme'">
                                <div class="pcp-note pcp-info"><strong>{{ __('Theme Template mode active') }}</strong> — {{ __('Content structure comes from the theme. Fill in Title and Excerpt to customize the page.') }}</div>
                            </template>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- ===== SEO ===== --}}
            <div class="pcp-stack" x-show="activeTab === 'seo'" x-cloak>
                <section class="pcp-card pcp-body pcp-stack">
                    <div class="pcp-title">
                        <div>
                            <h3>{{ __('Search Engine Optimization') }}</h3>
                            <p class="pcp-muted">{{ __('Control how this page appears in search results.') }}</p>
                        </div>
                        <button type="button" class="pcp-btn" @click="generateSeo()" :disabled="seoLoading">
                            <span x-show="!seoLoading">{!! $icon('spark') !!}</span><span x-show="seoLoading" x-cloak>…</span> {{ __('Auto SEO') }}
                        </button>
                    </div>

                    @foreach($locales as $locale)
                        @php
                            $isBase = $locale === $baseLocale;
                            $n = fn ($f) => $isBase ? $f : "translations[{$locale}][{$f}]";
                            $o = fn ($f) => $isBase ? $f : "translations.{$locale}.{$f}";
                        @endphp
                        <div class="pcp-stack" x-show="activeLocale === @js($locale)" x-cloak>
                            <label class="pcp-field">
                                <span class="pcp-label">{{ __('Focus Keyword') }}</span>
                                <input type="text" name="{{ $n('focus_keyword') }}" value="{{ old($o('focus_keyword')) }}" placeholder="{{ __('e.g. laravel tutorial') }}">
                            </label>
                            @foreach([['seo_title', __('SEO Title'), 255, 40, 60, __('Recommended: 50-60 chars'), __('Meta title...')], ['seo_description', __('SEO Description'), 500, 140, 160, __('Recommended: 150-160 chars'), __('Meta description...')]] as [$f, $label, $max, $min, $best, $hint, $holder])
                                <label class="pcp-field" x-data="{ len: 0 }" x-init="len = $refs.f.value.length" @input="len = $refs.f.value.length">
                                    <span class="pcp-label">{{ $label }}</span>
                                    @if($f === 'seo_title')
                                        <input type="text" x-ref="f" name="{{ $n($f) }}" value="{{ old($o($f)) }}" maxlength="{{ $max }}" placeholder="{{ $holder }}">
                                    @else
                                        <textarea x-ref="f" name="{{ $n($f) }}" rows="3" maxlength="{{ $max }}" placeholder="{{ $holder }}">{{ old($o($f)) }}</textarea>
                                    @endif
                                    <span class="pcp-meter"><i :style="`width:${Math.min(100, len / {{ $best }} * 100)}%`" :class="len >= {{ $min }} && len <= {{ $best + 5 }} ? 'good' : (len > {{ $best + 5 }} ? 'long' : '')"></i></span>
                                    <span class="pcp-hint"><span>{{ $hint }}</span><span><span x-text="len"></span> / {{ $best }}</span></span>
                                </label>
                            @endforeach
                            {!! $imageField($n('seo_image'), __('SEO Image')) !!}
                        </div>
                    @endforeach

                    {{-- Google preview: mobil / PC --}}
                    <div class="pcp-preview">
                        <div class="pcp-title">
                            <h4>{{ __('Google SERP Preview') }}</h4>
                            <div class="pcp-switch" role="group">
                                <button type="button" @click="device = 'mobile'" :class="{ 'on': device === 'mobile' }" :aria-pressed="device === 'mobile'">{!! $icon('phone') !!} {{ __('Mobile') }}</button>
                                <button type="button" @click="device = 'desktop'" :class="{ 'on': device === 'desktop' }" :aria-pressed="device === 'desktop'">{!! $icon('monitor') !!} {{ __('Desktop') }}</button>
                            </div>
                        </div>
                        <div class="pcp-device" :class="device">
                        <div class="pcp-serp" :class="device">
                            <div class="pcp-serp-site">
                                <i x-text="siteName.charAt(0).toUpperCase()"></i>
                                <div><b x-text="siteName"></b><span x-text="previewUrl"></span></div>
                            </div>
                            <div class="pcp-serp-title" x-text="previewTitle"></div>
                            <div class="pcp-serp-row">
                                <p x-text="previewDescription || @js(__('No description set yet.'))"></p>
                                <template x-if="serpImage"><img :src="serpImage" alt=""></template>
                            </div>
                        </div>
                        </div>
                        <p class="pcp-muted">{{ __('Approximate preview. Actual search results may vary.') }}</p>
                    </div>

                    <div class="pcp-preview">
                        <div class="pcp-title"><h4>{{ __('SEO Checklist') }}</h4><b x-text="checks.filter(c => c.ok).length + ' / ' + checks.length"></b></div>
                        <ul class="pcp-checks">
                            <template x-for="c in checks" :key="c.label">
                                <li :class="{ 'ok': c.ok }"><i><span x-show="c.ok">{!! $icon('check') !!}</span><span x-show="!c.ok">{!! $icon('alert') !!}</span></i><span x-text="c.label"></span></li>
                            </template>
                        </ul>
                    </div>
                </section>

                <section class="pcp-card pcp-body">
                    @foreach($locales as $locale)
                        @php
                            $isBase = $locale === $baseLocale;
                            $n = fn ($f) => $isBase ? $f : "translations[{$locale}][{$f}]";
                            $o = fn ($f) => $isBase ? $f : "translations.{$locale}.{$f}";
                            $robots = old($o('robots'), 'index,follow');
                            $schema = old($o('schema_type'), 'Article');
                        @endphp
                        <div class="pcp-stack" x-show="activeLocale === @js($locale)" x-cloak>
                            <div class="pcp-two">
                                <label class="pcp-field">
                                    <span class="pcp-label">{{ __('Robots') }}</span>
                                    <select name="{{ $n('robots') }}">
                                        @foreach(['index,follow' => __('Index, Follow'), 'noindex,follow' => __('No Index, Follow'), 'index,nofollow' => __('Index, No Follow'), 'noindex,nofollow' => __('No Index, No Follow')] as $v => $text)
                                            <option value="{{ $v }}" @selected($robots === $v)>{{ $text }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label class="pcp-field">
                                    <span class="pcp-label">{{ __('Schema Type') }}</span>
                                    <select name="{{ $n('schema_type') }}">
                                        @foreach(['Article', 'BlogPosting', 'WebPage', 'AboutPage', 'ContactPage', 'FAQPage', 'Product', 'NewsArticle'] as $st)
                                            <option value="{{ $st }}" @selected($schema === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </div>
                            <label class="pcp-field">
                                <span class="pcp-label">{{ __('Canonical URL') }}</span>
                                <input type="text" name="{{ $n('canonical_url') }}" value="{{ old($o('canonical_url')) }}" placeholder="{{ __('Leave empty to use the default URL') }}">
                            </label>
                        </div>
                    @endforeach
                </section>
            </div>

            {{-- ===== Social: hər preview öz sahələrinin altında ===== --}}
            <div class="pcp-stack" x-show="activeTab === 'social'" x-cloak>
                @foreach([
                    'og' => [__('Open Graph (Facebook, LinkedIn)'), __('OG Title'), __('OG Description'), __('OG Image'), __('Fallback to SEO title'), __('Fallback to SEO description')],
                    'twitter' => [__('Twitter / X Card'), __('Twitter Title'), __('Twitter Description'), __('Twitter Image'), __('Fallback to OG title'), __('Fallback to OG description')],
                ] as $net => [$heading, $titleLabel, $descLabel, $imageLabel, $titleHolder, $descHolder])
                    <section class="pcp-card pcp-body pcp-stack">
                        <h3>{{ $heading }}</h3>
                        @foreach($locales as $locale)
                            @php
                                $isBase = $locale === $baseLocale;
                                $n = fn ($f) => $isBase ? $f : "translations[{$locale}][{$f}]";
                                $o = fn ($f) => $isBase ? $f : "translations.{$locale}.{$f}";
                                $card = old($o('twitter_card'), 'summary_large_image');
                            @endphp
                            <div class="pcp-stack" x-show="activeLocale === @js($locale)" x-cloak>
                                @if($net === 'twitter')
                                    <label class="pcp-field">
                                        <span class="pcp-label">{{ __('Card Type') }}</span>
                                        <select name="{{ $n('twitter_card') }}">
                                            <option value="summary" @selected($card === 'summary')>Summary</option>
                                            <option value="summary_large_image" @selected($card === 'summary_large_image')>Summary with Large Image</option>
                                        </select>
                                    </label>
                                @endif
                                <label class="pcp-field">
                                    <span class="pcp-label">{{ $titleLabel }}</span>
                                    <input type="text" name="{{ $n($net.'_title') }}" value="{{ old($o($net.'_title')) }}" placeholder="{{ $titleHolder }}">
                                </label>
                                <label class="pcp-field">
                                    <span class="pcp-label">{{ $descLabel }}</span>
                                    <textarea name="{{ $n($net.'_description') }}" rows="2" placeholder="{{ $descHolder }}">{{ old($o($net.'_description')) }}</textarea>
                                </label>
                                {!! $imageField($n($net.'_image'), $imageLabel) !!}
                            </div>
                        @endforeach

                        <div class="pcp-preview">
                            <div class="pcp-title">
                                <h4>{{ $net === 'og' ? __('Facebook / WhatsApp Preview') : __('Twitter / X Preview') }}</h4>
                                <div class="pcp-switch" role="group">
                                <button type="button" @click="device = 'mobile'" :class="{ 'on': device === 'mobile' }" :aria-pressed="device === 'mobile'">{!! $icon('phone') !!} {{ __('Mobile') }}</button>
                                <button type="button" @click="device = 'desktop'" :class="{ 'on': device === 'desktop' }" :aria-pressed="device === 'desktop'">{!! $icon('monitor') !!} {{ __('Desktop') }}</button>
                            </div>
                            </div>
                            <div class="pcp-device" :class="device">
                            <div class="pcp-share" @if($net === 'twitter') :class="{ 'small': twitterCard === 'summary' }" @endif>
                                <div class="pcp-share-img">
                                    <template x-if="{{ $net }}Image"><img :src="{{ $net }}Image" alt=""></template>
                                    <span x-show="!{{ $net }}Image">{{ __('No image') }}</span>
                                </div>
                                <div class="pcp-share-text">
                                    <small x-text="siteName"></small>
                                    <b x-text="{{ $net }}Title"></b>
                                    <p x-text="{{ $net }}Description"></p>
                                </div>
                            </div>
                            </div>
                            <p class="pcp-muted">{{ __('Approximate preview. Actual results may vary by platform.') }}</p>
                        </div>
                    </section>
                @endforeach
            </div>

            {{-- ===== Advanced ===== --}}
            <div class="pcp-card pcp-body pcp-stack" x-show="activeTab === 'advanced'" x-cloak>
                <div>
                    <h3>{{ __('Custom CSS / JS') }}</h3>
                    <p class="pcp-muted">{{ __('Per-post overrides. Leave empty to skip.') }}</p>
                </div>
                @foreach(['custom_css' => [__('Custom CSS'), '.my-class { color: red; }'], 'custom_js' => [__('Custom JS'), "console.log('hello');"]] as $f => [$label, $holder])
                    <label class="pcp-field">
                        <span class="pcp-label">{{ $label }}</span>
                        <textarea class="pcp-code" name="settings[{{ $f }}]" rows="5" placeholder="{{ $holder }}" spellcheck="false">{{ old('settings.'.$f) }}</textarea>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- ===== Sidebar ===== --}}
        <aside class="pcp-stack">
            <section class="pcp-card pcp-body pcp-stack">
                <h3>{{ __('Edit Mode') }}</h3>
                @php
                    $modes = ['builder' => ['RJBuilder', __('Drag-and-drop blocks. Visual editing.')], 'classic' => [__('Classic Editor'), __('Visual editor with HTML mode.')]];
                    if (! empty($themeTemplates)) {
                        $modes['theme'] = [__('Theme Template'), __('Use a pre-built page layout from your theme.')];
                    }
                @endphp
                @foreach($modes as $mode => [$title, $hint])
                    <label class="pcp-choice" :class="{ 'on': editMode === '{{ $mode }}' }">
                        <input type="radio" value="{{ $mode }}" x-model="editMode">
                        <span>
                            <b>{{ $title }}</b><small>{{ $hint }}</small>
                            @if($mode === 'builder')<small class="pcp-amber" x-show="!isDesktop" x-cloak>{{ __('Requires a PC or laptop.') }}</small>@endif
                        </span>
                    </label>
                @endforeach
                @if(! empty($themeTemplates))
                    <label class="pcp-field" x-show="editMode === 'theme'" x-cloak>
                        <span class="pcp-label">{{ __('Template') }}</span>
                        <select x-model="themeTemplate">
                            <option value="">{{ __('— Select template —') }}</option>
                            @foreach($themeTemplates as $tpl)<option value="{{ $tpl['id'] }}">{{ $tpl['label'] }}</option>@endforeach
                        </select>
                        @foreach($themeTemplates as $tpl)
                            <span class="pcp-hint" x-show="themeTemplate === @js($tpl['id'])" x-cloak>{{ $tpl['description'] ?? '' }}</span>
                        @endforeach
                    </label>
                @endif
            </section>

            <section class="pcp-card pcp-body pcp-stack">
                <h3>{{ __('Publish Settings') }}</h3>
                <label class="pcp-field">
                    <span class="pcp-label">{{ __('Status') }}</span>
                    <select name="status" x-ref="status">
                        @foreach(['draft' => __('Draft'), 'published' => __('Published'), 'scheduled' => __('Scheduled')] as $v => $text)
                            <option value="{{ $v }}" @selected(old('status', 'draft') === $v)>{{ $text }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="pcp-field">
                    <span class="pcp-label">{{ __('Publish Date') }}</span>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}">
                </label>
                <label class="pcp-check">
                    <input type="checkbox" name="is_sticky" value="1" @checked(old('is_sticky'))>
                    <span><b>{{ __('Sticky') }}</b><small>{{ __('Pin to top of archive.') }}</small></span>
                </label>
                <label class="pcp-check">
                    <input type="checkbox" name="allow_comments" value="1" @checked(old('allow_comments', '1'))>
                    <span><b>{{ __('Allow Comments') }}</b><small>{{ __('Enable comment form.') }}</small></span>
                </label>
            </section>

            <section class="pcp-card pcp-body">
                {!! $imageField('featured_image', __('Featured Image')) !!}
            </section>

            @if($type !== 'page')
                <section class="pcp-card pcp-body pcp-stack">
                    <h3>{{ __('Categories') }}</h3>
                    @if($categories->isEmpty())
                        <p class="pcp-muted">{{ __('No categories yet.') }} <a href="{{ route('admin.posts.categories.create') }}" target="_blank" rel="noopener">{{ __('Create one →') }}</a></p>
                    @else
                        <div class="pcp-list">
                            @foreach($categories as $cat)
                                <label class="pcp-check">
                                    <input type="checkbox" name="categories[]" value="{{ $cat->id }}" @checked(in_array($cat->id, old('categories', [])))>
                                    <span>{{ $cat->indented_name }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="pcp-card pcp-body pcp-stack">
                    <h3>{{ __('Tags') }}</h3>
                    @if($tags->isEmpty())
                        <p class="pcp-muted">{{ __('No tags yet.') }} <a href="{{ route('admin.posts.tags') }}" target="_blank" rel="noopener">{{ __('Create one →') }}</a></p>
                    @else
                        <div class="pcp-list">
                            @foreach($tags as $tag)
                                <label class="pcp-check">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tags', [])))>
                                    <span>{{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif
        </aside>
    </div>

    <div class="pcp-bar">
        <a href="{{ $back }}" class="pcp-btn">{{ __('Cancel') }}</a>
        <button type="submit" class="pcp-btn pcp-main" :disabled="publishing" @click="saveAsDraft(editMode === 'builder')"
                x-text="publishing ? '…' : (editMode !== 'builder' ? @js(__('Save Draft')) : (isDesktop ? @js(__('Save & Open Builder')) : @js(__('Save'))))">{{ __('Save Draft') }}</button>
    </div>
</form>
</div>

<style>
    .pcp { --accent: #7c3aed; --line: #e8e8ee; min-width: 0; color: #1f2937; }
    .pcp *, .pcp *::before, .pcp *::after { box-sizing: border-box; }
    .pcp [x-cloak] { display: none !important; }
    .pcp h2, .pcp h3, .pcp h4, .pcp p, .pcp ul { margin: 0; }
    .pcp h2 { font-size: 20px; font-weight: 700; }
    .pcp h3 { font-size: 15px; font-weight: 700; }
    .pcp h4 { font-size: 13px; font-weight: 700; }
    .pcp small { display: block; font-size: 12px; color: #6b7280; }
    .pcp .pcp-muted { font-size: 12px; color: #6b7280; }
    .pcp .pcp-muted a { color: var(--accent); }
    .pcp .pcp-svg { width: 18px; height: 18px; flex-shrink: 0; vertical-align: middle; }
    .pcp .pcp-checks .pcp-svg { width: 12px; height: 12px; display: block; }
    .pcp .pcp-switch button { display: inline-flex; align-items: center; gap: 6px; }
    .pcp .pcp-stack { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
    .pcp .pcp-head, .pcp .pcp-title { display: flex; align-items: center; gap: 12px; }
    .pcp .pcp-title { justify-content: space-between; flex-wrap: wrap; }
    .pcp .pcp-icon { display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: #f3f4f6; font-size: 20px; }
    .pcp .pcp-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 16px; align-items: start; }
    .pcp .pcp-card { min-width: 0; background: #fff; border: 1px solid var(--line); border-radius: 16px; }
    .pcp .pcp-body { padding: 18px; }

    .pcp .pcp-nav { contain: inline-size; width: 100%; padding: 8px; }
    .pcp .pcp-tabs { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 4px; padding: 4px; background: #f3f4f6; border-radius: 12px; }
    .pcp .pcp-tabs button, .pcp .pcp-switch button { min-height: 40px; border: 0; border-radius: 9px; background: none; font-size: 13px; font-weight: 600; color: #6b7280; cursor: pointer; }
    .pcp .pcp-tabs button.on, .pcp .pcp-switch button.on { background: #fff; color: var(--accent); box-shadow: 0 1px 3px rgba(0, 0, 0, .12); }
    .pcp .pcp-langs { display: flex; gap: 6px; margin-top: 8px; }
    .pcp .pcp-langlist { position: relative; display: flex; flex: 1 1 0; min-width: 0; gap: 6px; overflow-x: auto; scrollbar-width: none; touch-action: pan-x pan-y; cursor: grab; user-select: none; }
    .pcp .pcp-lang { display: inline-flex; flex: 0 0 auto; align-items: center; gap: 7px; min-height: 42px; padding: 0 12px; border: 1px solid var(--line); border-radius: 10px; background: #fff; font-size: 13px; white-space: nowrap; cursor: pointer; }
    .pcp .pcp-lang.on { border-color: var(--accent); background: #f5f3ff; color: var(--accent); font-weight: 600; }
    .pcp .pcp-lang img, .pcp .pcp-lang i { width: 20px; height: 20px; border-radius: 50%; object-fit: cover; background: #e5e7eb; font-size: 8px; font-style: normal; line-height: 20px; text-align: center; }
    .pcp .pcp-dot { width: 7px; height: 7px; border-radius: 50%; }
    .pcp .pcp-dot.base { background: #ec4899; }
    .pcp .pcp-dot.err { background: #ef4444; }
    .pcp .pcp-arrow { flex: 0 0 34px; border: 1px solid var(--line); border-radius: 10px; background: #fff; font-size: 20px; cursor: pointer; }

    .pcp .pcp-field { display: flex; flex-direction: column; gap: 6px; min-width: 0; margin: 0; }
    .pcp .pcp-label { font-size: 13px; font-weight: 600; }
    .pcp input[type="text"], .pcp input[type="datetime-local"], .pcp select, .pcp .pcp-field textarea { width: 100%; min-width: 0; min-height: 44px; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 10px; font-size: 16px; background-color: #fff; }
    .pcp .pcp-field textarea.pcp-code { font-family: monospace; font-size: 14px; }
    .pcp .pcp-hint { display: flex; justify-content: space-between; gap: 10px; font-size: 12px; color: #6b7280; }
    .pcp .pcp-hint b { color: #ef4444; font-weight: 500; }
    .pcp .pcp-meter { height: 4px; border-radius: 9px; background: #eee; overflow: hidden; }
    .pcp .pcp-meter i { display: block; height: 100%; background: #9ca3af; transition: width .2s; }
    .pcp .pcp-meter i.good { background: #16a34a; }
    .pcp .pcp-meter i.long { background: #f59e0b; }
    .pcp .pcp-two { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); gap: 12px; }

    .pcp .pcp-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-height: 44px; padding: 0 18px; border: 1px solid #d1d5db; border-radius: 10px; background: #fff; font-size: 14px; font-weight: 600; cursor: pointer; }
    .pcp .pcp-main { border: 0; background: linear-gradient(90deg, #7c3aed, #db2777); color: #fff; }
    .pcp .pcp-btn:disabled { opacity: .55; }
    .pcp .pcp-note { padding: 12px 14px; border-radius: 12px; font-size: 13px; }
    .pcp .pcp-warn { background: #fffbeb; color: #92400e; }
    .pcp .pcp-error { background: #fef2f2; color: #991b1b; }
    .pcp .pcp-info { background: #eff6ff; color: #1e40af; }
    .pcp .pcp-thumb { position: relative; }
    .pcp .pcp-thumb img { width: 100%; height: 160px; object-fit: cover; border-radius: 12px; }
    .pcp .pcp-thumb button { position: absolute; top: 8px; right: 8px; width: 36px; height: 36px; border: 0; border-radius: 50%; background: #dc2626; color: #fff; font-size: 20px; cursor: pointer; }
    .pcp .pcp-drop { min-height: 48px; border: 2px dashed #d1d5db; border-radius: 12px; background: none; font-size: 13px; font-weight: 600; cursor: pointer; }

    .pcp .pcp-preview { display: flex; flex-direction: column; gap: 10px; padding: 14px; border-radius: 14px; background: #f8f8fb; }
    .pcp .pcp-switch { display: flex; gap: 3px; padding: 3px; border-radius: 11px; background: #ececf2; }
    .pcp .pcp-switch button { padding: 0 14px; min-height: 34px; }
    .pcp .pcp-serp { width: 100%; max-width: 620px; padding: 14px; background: #fff; border: 1px solid var(--line); border-radius: 10px; overflow-wrap: anywhere; font-family: Arial, sans-serif; }
    .pcp .pcp-serp.mobile { border: 0; border-radius: 0; }
    .pcp .pcp-serp-site { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
    .pcp .pcp-serp-site i { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 28px; height: 28px; border-radius: 50%; background: #eef2ff; font-style: normal; font-weight: 700; }
    .pcp .pcp-serp-site div { min-width: 0; font-size: 12px; }
    .pcp .pcp-serp-site b, .pcp .pcp-serp-site span { display: block; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .pcp .pcp-serp-title { color: #1a0dab; font-size: 20px; line-height: 1.3; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .pcp .pcp-serp.mobile .pcp-serp-title { font-size: 18px; white-space: normal; }
    .pcp .pcp-serp-title, .pcp .pcp-serp p { margin-bottom: 4px; }
    .pcp .pcp-serp.mobile .pcp-serp-title, .pcp .pcp-serp p, .pcp .pcp-share b, .pcp .pcp-share p { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; }
    .pcp .pcp-serp p { flex: 1; font-size: 14px; color: #4d5156; line-height: 1.5; }
    .pcp .pcp-serp.mobile p { -webkit-line-clamp: 3; }
    .pcp .pcp-serp-row { display: flex; gap: 10px; }
    .pcp .pcp-serp-row img { width: 82px; height: 82px; object-fit: cover; border-radius: 10px; }
    .pcp .pcp-checks { display: grid; gap: 8px; padding: 0; list-style: none; font-size: 13px; }
    .pcp .pcp-checks li { display: flex; align-items: center; gap: 8px; }
    .pcp .pcp-checks i { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 20px; height: 20px; border-radius: 50%; background: #fef3c7; color: #92400e; font-style: normal; font-size: 11px; font-weight: 700; }
    .pcp .pcp-checks li.ok i { background: #dcfce7; color: #166534; }

    .pcp .pcp-share { width: 100%; max-width: 480px; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 14px; overflow-wrap: anywhere; }
    .pcp .pcp-share-img { display: flex; align-items: center; justify-content: center; aspect-ratio: 1.91 / 1; overflow: hidden; background: #f3f4f6; font-size: 12px; color: #9ca3af; }
    .pcp .pcp-share-img img { width: 100%; height: 100%; object-fit: cover; }
    .pcp .pcp-share-text { min-width: 0; padding: 12px; }
    .pcp .pcp-share p { font-size: 13px; color: #6b7280; }
    .pcp .pcp-share.small { display: flex; }
    .pcp .pcp-share.small .pcp-share-img { flex: 0 0 110px; aspect-ratio: 1; }

    .pcp .pcp-choice, .pcp .pcp-check { display: flex; align-items: flex-start; gap: 10px; margin: 0; cursor: pointer; font-size: 14px; }
    .pcp .pcp-choice { padding: 12px; border: 2px solid var(--line); border-radius: 12px; }
    .pcp .pcp-choice.on { border-color: var(--accent); background: #f5f3ff; }
    .pcp .pcp-check { min-height: 36px; align-items: center; }
    .pcp .pcp-check input, .pcp .pcp-choice input { flex-shrink: 0; width: 20px; height: 20px; accent-color: var(--accent); }
    .pcp .pcp-check b, .pcp .pcp-choice b { display: block; font-size: 14px; }
    .pcp .pcp-amber { color: #b45309; }
    .pcp .pcp-list { max-height: 240px; overflow-y: auto; }

    .pcp .pcp-bar { position: sticky; bottom: 12px; z-index: 30; display: flex; justify-content: flex-end; gap: 10px; padding: 10px; background: #fff; border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 8px 24px rgba(0, 0, 0, .1); }

    .pcp .pcp-device { display: flex; justify-content: center; width: 100%; }
    .pcp .pcp-device.desktop > * { max-width: 620px; }
    .pcp .pcp-device.mobile { display: block; max-width: 375px; margin: 0 auto; }

    /* PC-də mobil görünüş: telefon çərçivəsi */
    @media (min-width: 641px) {
        .pcp .pcp-device.mobile { min-height: 520px; padding: 40px 8px 16px; position: relative; border: 10px solid #111827; border-radius: 42px; background: #fff; box-shadow: 0 18px 40px -18px rgba(0, 0, 0, .45); }
        .pcp .pcp-device.mobile::before { content: ''; position: absolute; top: 10px; left: 50%; width: 96px; height: 20px; border-radius: 99px; background: #111827; transform: translateX(-50%); }
    }

    @media (min-width: 1024px) {
        .pcp .pcp-grid { grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr); }
    }

    @media (max-width: 1023px) {
        .pcp .pcp-bar { bottom: calc(var(--rj-bn-h, 68px) + env(safe-area-inset-bottom, 0px) + 8px); }
        .pcp .pcp-bar .pcp-btn { flex: 1; min-width: 0; padding: 0 8px; }
        .pcp { padding-bottom: calc(var(--rj-bn-h, 68px) + env(safe-area-inset-bottom, 0px)); }
    }

    @media (max-width: 640px) {
        .pcp .pcp-body { padding: 14px; }
        .pcp .pcp-arrow { display: none; }
        .pcp .pcp-switch { display: none; }
        .pcp .pcp-title .pcp-btn { width: 100%; }
    }
</style>

@include('admin.posts.partials.rich-editor-assets')

<script>
function postCreator() {
    const baseLocale = @js($baseLocale);
    const errLocales = @js($rjErrLocales);

    return {
        activeTab: @js($rjErrTab) || 'content',
        activeLocale: errLocales[0] || baseLocale,
        editMode: @js(old('edit_mode', $type === 'page' ? 'builder' : 'classic')),
        themeTemplate: @js(old('theme_template', '')),
        siteName: String(@js(rj_get_option('site_name', config('app.name')))),
        isPost: @js($type === 'post'),
        publishing: false,
        seoLoading: false,
        isDesktop: true,
        device: window.innerWidth <= 640 ? 'mobile' : 'desktop',
        checks: [],
        previewTitle: '', previewDescription: '', previewUrl: '',
        ogTitle: '', ogDescription: '', ogImage: '', serpImage: '',
        twitterCard: 'summary_large_image', twitterTitle: '', twitterDescription: '', twitterImage: '',
        down: false, moved: false, startX: 0, startLeft: 0,

        box: null,

        init() {
            this.box = this.$el;
            this.detectDevice();
            this.$watch('activeTab', () => this.$nextTick(() => { this.reveal(); this.refreshPreview(); }));
            this.$watch('activeLocale', () => this.$nextTick(() => { this.reveal(); this.refreshPreview(); }));
            this.$nextTick(() => { this.reveal(); this.refreshPreview(); });
        },

        detectDevice() {
            const ua = navigator.userAgent || '';
            const mobileUa = /Android|iPhone|iPad|iPod|Mobi|Tablet|Silk|Kindle|PlayBook/i.test(ua);
            const ipadOs = /Macintosh/i.test(ua) && navigator.maxTouchPoints > 1;
            const touch = window.matchMedia('(pointer: coarse)').matches || window.matchMedia('(hover: none)').matches;
            this.isDesktop = !(mobileUa || ipadOs || touch || window.innerWidth < 1024);
        },

        saveAsDraft(openBuilder) {
            this.detectDevice();
            const blocked = openBuilder && !this.isDesktop;
            this.$refs.openBuilder.value = (openBuilder && this.isDesktop) ? '1' : '0';
            this.$refs.builderBlocked.value = blocked ? '1' : '0';
            if ((!openBuilder || blocked) && this.$refs.status) this.$refs.status.value = 'draft';
        },

        scrollLangs(dir) {
            this.$refs.langs.scrollBy({ left: dir * 200, behavior: 'smooth' });
        },
        reveal() {
            const nav = this.$refs.langs;
            const el = nav.querySelector('[data-lang="' + this.activeLocale + '"]');
            if (el) nav.scrollTo({ left: el.offsetLeft - (nav.clientWidth - el.offsetWidth) / 2, behavior: 'smooth' });
        },
        dragStart(e) {
            this.moved = false;
            if (e.pointerType !== 'mouse' || e.button !== 0) return;
            this.down = true;
            this.startX = e.clientX;
            this.startLeft = this.$refs.langs.scrollLeft;
        },
        dragMove(e) {
            if (!this.down) return;
            const dx = e.clientX - this.startX;
            if (Math.abs(dx) > 5) this.moved = true;
            if (this.moved) this.$refs.langs.scrollLeft = this.startLeft - dx;
        },

        slugify(value, max) {
            return String(value || '').trim().toLowerCase()
                .replace(/\s+/g, '-')
                .replace(/[^\p{L}\p{N}\-_]+/gu, '')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '')
                .slice(0, max)
                .replace(/-$/, '');
        },

        field(name) {
            const loc = this.activeLocale;
            return this.box.querySelector('[name="' + (loc === baseLocale ? name : 'translations[' + loc + '][' + name + ']') + '"]');
        },

        refreshPreview() {
            const loc = this.activeLocale;
            const val = (name) => {
                const own = (this.field(name)?.value || '').trim();
                if (own || loc === baseLocale) return own;
                return (this.box.querySelector('[name="' + name + '"]')?.value || '').trim();
            };

            const title = val('title');
            const slug = val('slug') || this.slugify(title, 100);
            const seoTitle = val('seo_title');
            const seoDesc = val('seo_description');

            this.previewTitle = seoTitle || title || 'Untitled';
            this.previewDescription = seoDesc || val('excerpt');
            this.previewUrl = val('canonical_url') || window.location.origin + '/' + loc + (slug ? (this.isPost ? '/blog/' : '/') + slug : '');

            const featured = this.box.querySelector('[name="featured_image"]')?.value || '';
            this.ogTitle = val('og_title') || this.previewTitle;
            this.ogDescription = val('og_description') || this.previewDescription;
            this.serpImage = val('seo_image') || featured;
            this.ogImage = val('og_image') || this.serpImage;
            this.twitterCard = val('twitter_card') || 'summary_large_image';
            this.twitterTitle = val('twitter_title') || this.ogTitle;
            this.twitterDescription = val('twitter_description') || this.ogDescription;
            this.twitterImage = val('twitter_image') || this.ogImage;

            const kw = val('focus_keyword').toLowerCase();
            const has = (text) => kw !== '' && text.toLowerCase().includes(kw);
            this.checks = [
                { label: @js(__('SEO title is 40-65 characters')), ok: this.previewTitle.length >= 40 && this.previewTitle.length <= 65 },
                { label: @js(__('Description is 140-165 characters')), ok: this.previewDescription.length >= 140 && this.previewDescription.length <= 165 },
                { label: @js(__('Focus keyword is set')), ok: kw !== '' },
                { label: @js(__('Keyword appears in the title')), ok: has(this.previewTitle) },
                { label: @js(__('Keyword appears in the description')), ok: has(this.previewDescription) },
                { label: @js(__('Keyword appears in the URL')), ok: kw !== '' && this.previewUrl.toLowerCase().includes(this.slugify(kw, 100)) },
                { label: @js(__('Share image is selected')), ok: this.ogImage !== '' },
            ];
        },

        async generateSeo() {
            const locale = this.activeLocale;
            const title = this.field('title')?.value || '';
            const content = locale === baseLocale ? (this.field('content')?.value || '') : '';

            if (!title) {
                alert(@js(__('Please enter a title first.')));
                return;
            }

            this.seoLoading = true;
            try {
                const res = await fetch(@js(route('admin.posts.ai.generate-seo')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': @js(csrf_token()), 'Accept': 'application/json' },
                    body: JSON.stringify({ title, content, locale }),
                });
                const data = await res.json();

                if (!data.success) {
                    alert(data.message || @js(__('AI generation failed.')));
                    return;
                }
                ['seo_title', 'seo_description', 'focus_keyword'].forEach((name) => {
                    const el = this.box.querySelector('[name="' + (locale === baseLocale ? name : 'translations[' + locale + '][' + name + ']') + '"]');
                    if (el) {
                        el.value = data[name] || '';
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                });
            } catch (e) {
                alert(@js(__('Network error.')));
            } finally {
                this.seoLoading = false;
            }
        },
    };
}
</script>
@endsection