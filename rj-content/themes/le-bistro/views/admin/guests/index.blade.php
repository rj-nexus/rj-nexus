@extends('admin.layouts.app')

@section('title', __('Guests'))

@section('content')
@php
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

    $activeLangs = array_map(fn ($code) => [
        'code' => $code,
        'name' => rj_lang_name($code),
        'flag' => $rjFlagUrl($code),
    ], $locales ?? []);

    $baseLocale = config('app.base_locale', 'en');
    $baseLangForJs = in_array($baseLocale, $locales ?? [], true) ? $baseLocale : ($activeLangs[0]['code'] ?? $baseLocale);
@endphp

<div class="lb-gc" x-data="{
    activeTab: @js(request('tab', 'guests')),
    editingGuestId: null,
    editingCountryId: null,
    activeLang: @js($baseLangForJs),
    baseLocale: @js($baseLangForJs),
    langs: {{ Js::from($activeLangs) }},
    guests: {{ Js::from($guests->map(fn($g) => [
        'id' => $g->id,
        'translations' => $g->translations->map(fn($t) => ['locale' => $t->locale, 'name' => $t->name, 'role' => $t->role, 'quote' => $t->quote, 'meta' => $t->meta])->values(),
        'country_id' => $g->country_id,
        'sort_order' => $g->sort_order,
        'is_active' => (bool) $g->is_active,
        'photo' => $g->photo ? (str_starts_with($g->photo, 'http') ? $g->photo : asset($g->photo)) : '',
        'photo_raw' => $g->photo ?? '',
        'media' => $g->media->map(fn($m) => [
            'id' => $m->id,
            'type' => $m->type,
            'url' => $m->url,
            'sort_order' => $m->sort_order,
            'source' => 'url',
            'display_url' => ($m->type === 'image' || $m->type === 'video') ? (str_starts_with($m->url, 'http') ? $m->url : asset($m->url)) : $m->url,
        ])->values(),
    ])) }},
    countries: {{ Js::from($countries->map(fn($c) => [
        'id' => $c->id,
        'name' => $c->name,
        'flag' => $c->flag,
        'flag_url' => $c->flag && (str_starts_with($c->flag, 'images/') || str_starts_with($c->flag, 'http')) ? (str_starts_with($c->flag, 'http') ? $c->flag : asset($c->flag)) : '',
        'sort_order' => $c->sort_order,
        'is_active' => (bool) $c->is_active,
        'guests_count' => $c->guests->count(),
    ])) }},
    gForm: { translations: [], country_id: '', sort_order: 0, is_active: true },
    mediaList: [],
    showAddMedia: false,
    newMediaType: 'image',
    newMediaSource: 'url',
    newMediaUrl: '',
    newMediaFile: null,
    newMediaFileName: '',
    dragIndex: null,
    cForm: { name: '', flag_file: null, flag_preview: '', sort_order: 0, is_active: true },

    initForm() {
        this.gForm.translations = this.langs.map(l => ({ locale: l.code, name: '', role: '', quote: '', meta: '' }));
        this.gForm.country_id = '';
        this.gForm.sort_order = 0;
        this.gForm.is_active = true;
        this.mediaList = [];
    },

    focusPanel(name) {
        if (window.innerWidth > 1024) return;
        this.$nextTick(() => {
            const el = this.$refs[name];
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    },

    newGuest() {
        this.editingGuestId = null;
        this.initForm();
        this.focusPanel('guestPanel');
    },

    openGuest(id) {
        const g = this.guests.find(x => x.id === id);
        if (!g) return;
        this.editingGuestId = id;
        this.gForm.translations = this.langs.map(l => {
            const t = g.translations.find(x => x.locale === l.code);
            return {
                locale: l.code,
                name: t?.name || '',
                role: t?.role || '',
                quote: t?.quote || '',
                meta: t?.meta || ''
            };
        });
        this.gForm.country_id = g.country_id || '';
        this.gForm.sort_order = g.sort_order;
        this.gForm.is_active = g.is_active;
        this.mediaList = JSON.parse(JSON.stringify(g.media || []));
        this.showAddMedia = false;
        this.focusPanel('guestPanel');
    },

    addMedia() {
        if (this.mediaList.length >= 5) {
            alert(@js(__('Maximum 5 media items allowed.')));
            return;
        }

        let url = this.newMediaUrl.trim();
        let displayUrl = url;
        let source = 'url';
        let file = null;

        if (this.newMediaSource === 'file') {
            if (!this.newMediaFile) {
                alert(@js(__('Please select a file.')));
                return;
            }
            source = 'file';
            file = this.newMediaFile;
            url = this.newMediaFileName;
            displayUrl = URL.createObjectURL(this.newMediaFile);
        } else if (!url) {
            alert(@js(__('Please enter a URL.')));
            return;
        }

        this.mediaList.push({
            id: null,
            type: this.newMediaType,
            source: source,
            url: url,
            file: file,
            display_url: displayUrl,
            sort_order: this.mediaList.length
        });

        this.newMediaUrl = '';
        this.newMediaFile = null;
        this.newMediaFileName = '';
        this.showAddMedia = false;
    },

    onFileSelect(e) {
        const f = e.target.files[0];
        if (!f) return;
        this.newMediaFile = f;
        this.newMediaFileName = f.name;
        e.target.value = '';
    },

    removeMedia(index) {
        this.mediaList.splice(index, 1);
        this.mediaList.forEach((m, i) => m.sort_order = i);
    },

    moveMedia(index, dir) {
        const to = index + dir;
        if (to < 0 || to >= this.mediaList.length) return;
        const item = this.mediaList.splice(index, 1)[0];
        this.mediaList.splice(to, 0, item);
        this.mediaList.forEach((m, i) => m.sort_order = i);
    },

    dragStart(index) {
        this.dragIndex = index;
    },

    dragOver(e, index) {
        e.preventDefault();
        if (this.dragIndex === null || this.dragIndex === index) return;
        const item = this.mediaList.splice(this.dragIndex, 1)[0];
        this.mediaList.splice(index, 0, item);
        this.dragIndex = index;
    },

    dragEnd() {
        this.dragIndex = null;
        this.mediaList.forEach((m, i) => m.sort_order = i);
    },

    prepareMediaJson() {
        return JSON.stringify(this.mediaList.map(m => ({
            type: m.type,
            source: m.source || 'url',
            url: m.source === 'file' ? '' : (m.url || '')
        })));
    },

    prepareMediaForm() {
        const form = this.$refs.guestForm;
        if (!form) return;

        form.querySelectorAll('input[data-media-file]').forEach(el => el.remove());

        this.mediaList.forEach((m, index) => {
            if (m.source === 'file' && m.file instanceof File) {
                const input = document.createElement('input');
                input.type = 'file';
                input.name = 'media_files[' + index + ']';
                input.setAttribute('data-media-file', String(index));
                input.style.display = 'none';

                const dt = new DataTransfer();
                dt.items.add(m.file);
                input.files = dt.files;

                form.appendChild(input);
            }
        });
    },

    handleSubmit(e) {
        document.getElementById('media_json_guest').value = this.prepareMediaJson();
        this.prepareMediaForm();
    },

    guestThumb(g) {
        if (!g) return '';
        if (g.photo) return g.photo;
        if (g.media && g.media.length > 0) return g.media[0].display_url;
        return '';
    },

    newCountry() {
        this.editingCountryId = null;
        this.cForm = { name: '', flag_file: null, flag_preview: '', sort_order: 0, is_active: true };
        this.focusPanel('countryPanel');
    },

    openCountry(id) {
        const c = this.countries.find(x => x.id === id);
        if (!c) return;
        this.editingCountryId = id;
        this.cForm = {
            name: c.name,
            flag_file: null,
            flag_preview: c.flag_url || '',
            sort_order: c.sort_order,
            is_active: c.is_active
        };
        this.focusPanel('countryPanel');
    },

    onFlagSelect(e) {
        const f = e.target.files[0];
        if (!f) return;
        this.cForm.flag_file = f;
        const r = new FileReader();
        r.onload = ev => { this.cForm.flag_preview = ev.target.result; };
        r.readAsDataURL(f);
    }
}" x-init="initForm()">

    <div class="lb-gc-header">
        <div>
            <h2 class="lb-gc-h2">{{ __('Guests') }}</h2>
            <p class="lb-gc-sub">{{ __('Manage testimonials and countries') }}</p>
        </div>
    </div>

    <div class="lb-gc-tabs">
        <button type="button" @click="activeTab = 'guests'" :class="activeTab === 'guests' ? 'lb-gc-tab-active' : ''" class="lb-gc-tab">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a3 3 0 11-3-3"/></svg>
            {{ __('Guests') }}
            <span class="lb-gc-tab-count" x-text="guests.length"></span>
        </button>
        <button type="button" @click="activeTab = 'countries'" :class="activeTab === 'countries' ? 'lb-gc-tab-active' : ''" class="lb-gc-tab">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ __('Countries') }}
            <span class="lb-gc-tab-count" x-text="countries.length"></span>
        </button>
    </div>

    @if(session('success'))
        <div class="lb-gc-alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="lb-gc-alert lb-gc-alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="lb-gc-alert lb-gc-alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div x-show="activeTab === 'guests'" class="lb-gc-grid">
        <div class="lb-gc-panel">
            <div class="lb-gc-panel-head">
                <h3>{{ __('Guests List') }}</h3>
                <button type="button" @click="newGuest()" class="lb-gc-btn lb-gc-btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Add Guest') }}
                </button>
            </div>

            <div class="lb-gc-list">
                @forelse($guests as $guest)
                    <div class="lb-gc-item" tabindex="0" role="button"
                         :class="editingGuestId === {{ $guest->id }} ? 'lb-gc-item-active' : ''"
                         @click="openGuest({{ $guest->id }})"
                         @keydown.enter.self.prevent="openGuest({{ $guest->id }})">
                        <div class="lb-gc-thumb">
                            <template x-if="guestThumb(guests.find(g => g.id === {{ $guest->id }}))">
                                <img :src="guestThumb(guests.find(g => g.id === {{ $guest->id }}))" alt="" loading="lazy">
                            </template>
                            <template x-if="!guestThumb(guests.find(g => g.id === {{ $guest->id }}))">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            </template>
                        </div>
                        <div class="lb-gc-info">
                            <div class="lb-gc-name-row">
                                <h4>{{ $guest->name() }}</h4>
                                <span class="lb-gc-badge {{ $guest->is_active ? 'lb-gc-badge-on' : 'lb-gc-badge-off' }}">
                                    {{ $guest->is_active ? __('Active') : __('Inactive') }}
                                </span>
                            </div>
                            @if($guest->role())<p class="lb-gc-role">{{ $guest->role() }}</p>@endif
                            @if($guest->country)
                                <div class="lb-gc-country">
                                    @if($guest->country->flag && (str_starts_with($guest->country->flag, 'images/') || str_starts_with($guest->country->flag, 'http')))
                                        <img src="{{ str_starts_with($guest->country->flag, 'http') ? $guest->country->flag : asset($guest->country->flag) }}" alt="" class="lb-gc-flag-img" loading="lazy">
                                    @elseif($guest->country->flag)
                                        <span class="lb-gc-flag-emoji">{{ $guest->country->flag }}</span>
                                    @endif
                                    <span class="lb-gc-country-name">{{ $guest->country->name }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="lb-gc-item-actions" @click.stop>
                            <form method="POST" action="{{ route('admin.le-bistro.guests.destroy', $guest) }}" onsubmit="return confirm(@js(__('Delete this guest?')))">
                                @csrf @method('DELETE')
                                <button type="submit" class="lb-gc-icon-btn lb-gc-icon-danger" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="lb-gc-empty">{{ __('No guests yet. Add your first one!') }}</div>
                @endforelse
            </div>
        </div>

        <div class="lb-gc-panel lb-gc-form-panel" x-ref="guestPanel">
            <div class="lb-gc-form-head">
                <h3 x-text="editingGuestId ? @js(__('Edit Guest')) : @js(__('Add New Guest'))"></h3>
                <button type="button" @click="newGuest()" class="lb-gc-icon-btn" x-show="editingGuestId" aria-label="{{ __('Close') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form x-ref="guestForm"
                  :action="editingGuestId ? @js(url('admin/le-bistro/guests')) + '/' + editingGuestId : @js(url('admin/le-bistro/guests'))"
                  method="POST" enctype="multipart/form-data" class="lb-gc-form" @submit="handleSubmit($event)">
                @csrf
                <template x-if="editingGuestId"><input type="hidden" name="_method" value="PUT"></template>

                <div class="lb-gc-langbar" x-show="langs.length > 1"
                     x-data="{
                        canL: false,
                        canR: false,
                        down: false,
                        moved: false,
                        sx: 0,
                        sl: 0,
                        el() { return this.$refs.langTabs; },
                        update() {
                            const e = this.el();
                            if (!e) return;
                            this.canL = e.scrollLeft > 2;
                            this.canR = e.scrollLeft + e.clientWidth < e.scrollWidth - 2;
                            e.style.setProperty('--fl', this.canL ? '28px' : '0px');
                            e.style.setProperty('--fr', this.canR ? '28px' : '0px');
                        },
                        go(dir) {
                            const e = this.el();
                            if (!e) return;
                            e.scrollBy({ left: dir * Math.max(140, e.clientWidth * 0.6), behavior: 'smooth' });
                        },
                        reveal() {
                            this.$nextTick(() => {
                                const e = this.el();
                                const a = e ? e.querySelector('.lb-gc-lang-active') : null;
                                if (!e || !a) return;
                                e.scrollTo({ left: Math.max(0, a.offsetLeft - e.clientWidth / 2 + a.offsetWidth / 2), behavior: 'smooth' });
                            });
                        },
                        start(ev) {
                            if (ev.button !== 0) return;
                            this.down = true;
                            this.moved = false;
                            this.sx = ev.pageX;
                            this.sl = this.el().scrollLeft;
                        },
                        drag(ev) {
                            if (!this.down) return;
                            const dx = ev.pageX - this.sx;
                            if (Math.abs(dx) > 5) this.moved = true;
                            if (this.moved) {
                                ev.preventDefault();
                                this.el().scrollLeft = this.sl - dx;
                            }
                        },
                        stop() { this.down = false; },
                        pick(code) {
                            if (this.moved) { this.moved = false; return; }
                            activeLang = code;
                        }
                     }"
                     x-init="update(); $watch('activeLang', () => reveal()); reveal(); if (window.ResizeObserver) { new ResizeObserver(() => update()).observe($refs.langTabs); }"
                     @mouseup.window="stop()">

                    <button type="button" class="lb-gc-lang-arrow lb-gc-lang-arrow-l" x-show="canL" x-cloak @click="go(-1)" aria-label="{{ __('Previous') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <div class="lb-gc-lang-tabs" x-ref="langTabs" role="tablist"
                         @scroll.passive="update()"
                         @mousedown="start($event)"
                         @mousemove="drag($event)"
                         @mouseleave="stop()">
                        <template x-for="lang in langs" :key="lang.code">
                            <button type="button" role="tab"
                                    :aria-selected="activeLang === lang.code"
                                    :title="lang.name"
                                    @click="pick(lang.code)"
                                    :class="activeLang === lang.code ? 'lb-gc-lang-active' : ''"
                                    class="lb-gc-lang-btn">
                                <template x-if="lang.flag">
                                    <img :src="lang.flag" alt="" class="lb-gc-lang-flag" loading="lazy" draggable="false">
                                </template>
                                <template x-if="!lang.flag">
                                    <span class="lb-gc-lang-flag lb-gc-lang-flag-ph" x-text="lang.code.slice(0, 2).toUpperCase()"></span>
                                </template>
                                <span class="lb-gc-lang-name" x-text="lang.name"></span>
                                <span class="lb-gc-lang-code" x-text="lang.code.toUpperCase()"></span>
                                <template x-if="lang.code === baseLocale">
                                    <span class="lb-gc-lang-base" title="{{ __('Default language') }}"></span>
                                </template>
                            </button>
                        </template>
                    </div>

                    <button type="button" class="lb-gc-lang-arrow lb-gc-lang-arrow-r" x-show="canR" x-cloak @click="go(1)" aria-label="{{ __('Next') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <template x-for="trans in gForm.translations" :key="trans.locale">
                    <div x-show="trans.locale === activeLang" class="lb-gc-trans">
                        <div class="lb-gc-field">
                            <label>
                                {{ __('Name') }}
                                <template x-if="trans.locale === baseLocale"><b class="lb-gc-req">*</b></template>
                                <small class="lb-gc-lang-label" x-text="'(' + trans.locale.toUpperCase() + ')'"></small>
                            </label>
                            <input type="text" :name="'translations[' + trans.locale + '][name]'" x-model="trans.name" :required="trans.locale === baseLocale">
                        </div>
                        <div class="lb-gc-field">
                            <label>{{ __('Role') }} <small class="lb-gc-lang-label" x-text="'(' + trans.locale.toUpperCase() + ')'"></small></label>
                            <input type="text" :name="'translations[' + trans.locale + '][role]'" x-model="trans.role" placeholder="{{ __('e.g. Regular since 2019') }}">
                        </div>
                        <div class="lb-gc-field">
                            <label>{{ __('Quote') }} <small class="lb-gc-lang-label" x-text="'(' + trans.locale.toUpperCase() + ')'"></small></label>
                            <textarea :name="'translations[' + trans.locale + '][quote]'" rows="3" x-model="trans.quote" placeholder="{{ __('Guest testimonial') }}"></textarea>
                        </div>
                        <div class="lb-gc-field">
                            <label>{{ __('Meta') }} <small class="lb-gc-lang-label" x-text="'(' + trans.locale.toUpperCase() + ')'"></small></label>
                            <input type="text" :name="'translations[' + trans.locale + '][meta]'" x-model="trans.meta" placeholder="{{ __('e.g. Every Tuesday') }}">
                        </div>
                    </div>
                </template>

                <div class="lb-gc-field">
                    <label>{{ __('Country') }}</label>
                    <select name="country_id" x-model="gForm.country_id">
                        <option value="">{{ __('-- Select Country --') }}</option>
                        <template x-for="country in countries" :key="country.id">
                            <option :value="country.id" x-text="country.name"></option>
                        </template>
                    </select>
                </div>

                <div class="lb-gc-field-row">
                    <div class="lb-gc-field">
                        <label>{{ __('Sort Order') }}</label>
                        <input type="number" name="sort_order" x-model="gForm.sort_order">
                    </div>
                    <div class="lb-gc-field">
                        <label>{{ __('Active') }}</label>
                        <label class="lb-gc-toggle">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" x-model="gForm.is_active">
                            <span class="lb-gc-toggle-track"></span>
                        </label>
                    </div>
                </div>

                <div class="lb-gc-gallery">
                    <div class="lb-gc-gallery-head">
                        <label class="lb-gc-gallery-label">{{ __('Media Gallery') }}</label>
                        <span class="lb-gc-gallery-count" x-text="mediaList.length + '/5'"></span>
                    </div>

                    <div class="lb-gc-gallery-list">
                        <template x-for="(media, index) in mediaList" :key="index">
                            <div class="lb-gc-gallery-item"
                                 :class="dragIndex === index ? 'lb-gc-gallery-dragging' : ''"
                                 draggable="true"
                                 @dragstart="dragStart(index)"
                                 @dragover.prevent="dragOver($event, index)"
                                 @dragend="dragEnd()">
                                <div class="lb-gc-gallery-thumb">
                                    <template x-if="media.type === 'image'">
                                        <img :src="media.display_url" alt="" loading="lazy">
                                    </template>
                                    <template x-if="media.type === 'video'">
                                        <video :src="media.display_url" muted playsinline preload="metadata"></video>
                                    </template>
                                    <template x-if="media.type === 'youtube' || media.type === 'vimeo'">
                                        <div class="lb-gc-gallery-embed">
                                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                            <span x-text="media.type"></span>
                                        </div>
                                    </template>
                                </div>
                                <div class="lb-gc-gallery-info">
                                    <span class="lb-gc-gallery-order" x-text="'#' + (index + 1)"></span>
                                    <span class="lb-gc-gallery-type" x-text="media.source === 'file' ? @js(__('File')) : media.type"></span>
                                </div>
                                <div class="lb-gc-gallery-move">
                                    <button type="button" @click="moveMedia(index, -1)" :disabled="index === 0" title="{{ __('Move left') }}" aria-label="{{ __('Move left') }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                                    </button>
                                    <button type="button" @click="moveMedia(index, 1)" :disabled="index === mediaList.length - 1" title="{{ __('Move right') }}" aria-label="{{ __('Move right') }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                    </button>
                                </div>
                                <button type="button" @click="removeMedia(index)" class="lb-gc-gallery-remove" title="{{ __('Remove') }}" aria-label="{{ __('Remove') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </template>

                        <div x-show="mediaList.length === 0" class="lb-gc-gallery-empty">
                            {{ __('No media items yet. Add up to 5 photos or videos.') }}
                        </div>
                    </div>

                    <div x-show="mediaList.length < 5">
                        <button type="button" @click="showAddMedia = !showAddMedia" class="lb-gc-btn lb-gc-btn-secondary lb-gc-btn-block">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            <span x-text="showAddMedia ? @js(__('Hide')) : @js(__('Add Media'))"></span>
                        </button>

                        <div x-show="showAddMedia" class="lb-gc-gallery-add" x-transition>
                            <div class="lb-gc-radio-row">
                                <label><input type="radio" value="url" x-model="newMediaSource"> {{ __('URL') }}</label>
                                <label><input type="radio" value="file" x-model="newMediaSource"> {{ __('File') }}</label>
                            </div>
                            <div class="lb-gc-field-row">
                                <div class="lb-gc-field">
                                    <label>{{ __('Type') }}</label>
                                    <select x-model="newMediaType">
                                        <option value="image">{{ __('Image') }}</option>
                                        <option value="video">{{ __('Video') }}</option>
                                        <option value="youtube">YouTube</option>
                                        <option value="vimeo">Vimeo</option>
                                    </select>
                                </div>
                                <div class="lb-gc-field" x-show="newMediaSource === 'url'">
                                    <label>{{ __('URL') }}</label>
                                    <input type="text" x-model="newMediaUrl" :placeholder="newMediaType === 'youtube' ? 'https://youtube.com/watch?v=...' : newMediaType === 'vimeo' ? 'https://vimeo.com/...' : 'https://...'">
                                </div>
                            </div>
                            <div class="lb-gc-field" x-show="newMediaSource === 'file'">
                                <label>{{ __('File') }}</label>
                                <div class="lb-gc-dropzone" @click="$refs.galleryFile.click()">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                    <span x-text="newMediaFileName || @js(__('Click to select file'))"></span>
                                </div>
                                <input type="file" x-ref="galleryFile" class="lb-gc-hidden" accept="image/*,video/*" @change="onFileSelect($event)">
                            </div>
                            <button type="button" @click="addMedia()" class="lb-gc-btn lb-gc-btn-primary">
                                {{ __('Add to Gallery') }}
                            </button>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="media_json_guest" name="media_json" value="[]">

                <div class="lb-gc-form-actions">
                    <button type="button" @click="newGuest()" class="lb-gc-btn" x-show="editingGuestId">{{ __('Cancel') }}</button>
                    <button type="submit" class="lb-gc-btn lb-gc-btn-primary">
                        <span x-text="editingGuestId ? @js(__('Update Guest')) : @js(__('Add Guest'))"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="activeTab === 'countries'" class="lb-gc-grid">
        <div class="lb-gc-panel">
            <div class="lb-gc-panel-head">
                <h3>{{ __('Countries') }}</h3>
                <button type="button" @click="newCountry()" class="lb-gc-btn lb-gc-btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Add Country') }}
                </button>
            </div>

            <div class="lb-gc-list">
                @forelse($countries as $country)
                    <div class="lb-gc-item" tabindex="0" role="button"
                         :class="editingCountryId === {{ $country->id }} ? 'lb-gc-item-active' : ''"
                         @click="openCountry({{ $country->id }})"
                         @keydown.enter.self.prevent="openCountry({{ $country->id }})">
                        <div class="lb-gc-thumb">
                            @if($country->flag && (str_starts_with($country->flag, 'images/') || str_starts_with($country->flag, 'http')))
                                <img src="{{ str_starts_with($country->flag, 'http') ? $country->flag : asset($country->flag) }}" alt="" loading="lazy">
                            @elseif($country->flag)
                                <span style="font-size: 22px;">{{ $country->flag }}</span>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        <div class="lb-gc-info">
                            <div class="lb-gc-name-row">
                                <h4>{{ $country->name }}</h4>
                                <span class="lb-gc-badge {{ $country->is_active ? 'lb-gc-badge-on' : 'lb-gc-badge-off' }}">
                                    {{ $country->is_active ? __('Active') : __('Inactive') }}
                                </span>
                            </div>
                            <p class="lb-gc-role">{{ $country->guests->count() }} {{ __('guests') }}</p>
                        </div>
                        <div class="lb-gc-item-actions" @click.stop>
                            <form method="POST" action="{{ route('admin.le-bistro.countries.destroy', $country) }}" onsubmit="return confirm(@js(__('Delete this country?')))">
                                @csrf @method('DELETE')
                                <button type="submit" class="lb-gc-icon-btn lb-gc-icon-danger" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="lb-gc-empty">{{ __('No countries yet. Add your first one!') }}</div>
                @endforelse
            </div>
        </div>

        <div class="lb-gc-panel lb-gc-form-panel" x-ref="countryPanel">
            <div class="lb-gc-form-head">
                <h3 x-text="editingCountryId ? @js(__('Edit Country')) : @js(__('Add New Country'))"></h3>
                <button type="button" @click="newCountry()" class="lb-gc-icon-btn" x-show="editingCountryId" aria-label="{{ __('Close') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="editingCountryId ? @js(url('admin/le-bistro/countries')) + '/' + editingCountryId : @js(url('admin/le-bistro/countries'))"
                  method="POST" enctype="multipart/form-data" class="lb-gc-form">
                @csrf
                <template x-if="editingCountryId"><input type="hidden" name="_method" value="PUT"></template>

                <div class="lb-gc-field">
                    <label>{{ __('Country Name') }} <b class="lb-gc-req">*</b></label>
                    <input type="text" name="name" x-model="cForm.name" required>
                </div>

                <div class="lb-gc-field">
                    <label>{{ __('Flag Image') }}</label>
                    <div class="lb-gc-current" x-show="cForm.flag_preview">
                        <img :src="cForm.flag_preview" alt="" class="lb-gc-flag-preview">
                        <span class="lb-gc-current-hint">{{ __('Upload a new file to replace it') }}</span>
                    </div>
                    <div class="lb-gc-dropzone" @click="$refs.flagFile.click()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                        <span>{{ __('Click to upload flag image') }}</span>
                    </div>
                    <input type="file" name="flag_image" x-ref="flagFile" class="lb-gc-hidden" accept="image/png,image/jpeg,image/webp,image/svg+xml" @change="onFlagSelect($event)">
                </div>

                <div class="lb-gc-field-row">
                    <div class="lb-gc-field">
                        <label>{{ __('Sort Order') }}</label>
                        <input type="number" name="sort_order" x-model="cForm.sort_order">
                    </div>
                    <div class="lb-gc-field">
                        <label>{{ __('Active') }}</label>
                        <label class="lb-gc-toggle">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" x-model="cForm.is_active">
                            <span class="lb-gc-toggle-track"></span>
                        </label>
                    </div>
                </div>

                <div class="lb-gc-form-actions">
                    <button type="button" @click="newCountry()" class="lb-gc-btn" x-show="editingCountryId">{{ __('Cancel') }}</button>
                    <button type="submit" class="lb-gc-btn lb-gc-btn-primary">
                        <span x-text="editingCountryId ? @js(__('Update Country')) : @js(__('Add Country'))"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<style>
    .lb-gc { padding: 24px; max-width: 100%; overflow-x: clip; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #1f2937; }
    .lb-gc *, .lb-gc *::before, .lb-gc *::after { box-sizing: border-box; }
    .lb-gc [x-cloak] { display: none !important; }
    .lb-gc-h2 { font-size: 22px; font-weight: 700; margin: 0; }
    .lb-gc-sub { font-size: 13px; color: #6b7280; margin: 4px 0 0; }
    .lb-gc-header { margin-bottom: 20px; }

    .lb-gc-tabs { display: flex; gap: 4px; border-bottom: 2px solid #e5e7eb; margin-bottom: 20px; overflow-x: auto; scrollbar-width: none; }
    .lb-gc-tabs::-webkit-scrollbar { display: none; }
    .lb-gc-tab { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; background: none; border: none; border-bottom: 2px solid transparent; margin-bottom: -2px; font-size: 14px; font-weight: 600; color: #6b7280; cursor: pointer; transition: all .2s; white-space: nowrap; flex-shrink: 0; }
    .lb-gc-tab:hover { color: #374151; }
    .lb-gc-tab svg { width: 16px; height: 16px; }
    .lb-gc-tab-active { color: #4f46e5; border-bottom-color: #4f46e5; }
    .lb-gc-tab-count { display: inline-block; background: #eef2ff; color: #4f46e5; font-size: 11px; font-weight: 700; padding: 1px 8px; border-radius: 99px; }
    .lb-gc-tab-active .lb-gc-tab-count { background: #4f46e5; color: #fff; }

    .lb-gc-alert { display: flex; align-items: flex-start; gap: 10px; background: #ecfdf5; border-left: 4px solid #10b981; color: #065f46; padding: 12px 16px; border-radius: 0 8px 8px 0; margin-bottom: 20px; font-size: 14px; overflow-wrap: anywhere; }
    .lb-gc-alert svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 1px; }
    .lb-gc-alert-error { background: #fef2f2; border-left-color: #ef4444; color: #991b1b; }

    .lb-gc-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: 24px; align-items: start; }

    .lb-gc-panel { min-width: 0; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; scroll-margin-top: 80px; }
    .lb-gc-form-panel { --pad: 24px; padding: var(--pad); }
    .lb-gc-panel-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 16px; }
    .lb-gc-panel-head h3 { font-size: 15px; font-weight: 700; margin: 0; }
    .lb-gc-list { display: flex; flex-direction: column; gap: 10px; max-height: 640px; overflow-y: auto; }
    .lb-gc-item { display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #e5e7eb; border-radius: 10px; cursor: pointer; transition: border-color .2s, background .2s; outline: none; }
    .lb-gc-item:hover, .lb-gc-item:focus-visible { border-color: #a5b4fc; background: #eef2ff; }
    .lb-gc-item-active { border-color: #4f46e5 !important; background: #eef2ff !important; }
    .lb-gc-thumb { width: 48px; height: 48px; border-radius: 10px; background: #f3f4f6; flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; color: #9ca3af; }
    .lb-gc-thumb svg { width: 22px; height: 22px; }
    .lb-gc-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .lb-gc-info { flex: 1; min-width: 0; }
    .lb-gc-info h4 { font-size: 14px; font-weight: 600; margin: 0; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .lb-gc-name-row { display: flex; align-items: center; gap: 8px; min-width: 0; }
    .lb-gc-role { font-size: 12px; color: #6b7280; margin: 2px 0 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .lb-gc-country { display: flex; align-items: center; gap: 5px; font-size: 11px; color: #9ca3af; margin-top: 4px; min-width: 0; }
    .lb-gc-country-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .lb-gc-flag-emoji { font-size: 14px; flex-shrink: 0; }
    .lb-gc-flag-img { width: 16px; height: 12px; object-fit: cover; border-radius: 2px; flex-shrink: 0; }
    .lb-gc-badge { font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 99px; flex-shrink: 0; }
    .lb-gc-badge-on { background: #ecfdf5; color: #047857; }
    .lb-gc-badge-off { background: #f3f4f6; color: #6b7280; }
    .lb-gc-item-actions { display: flex; gap: 4px; flex-shrink: 0; }
    .lb-gc-icon-btn { width: 32px; height: 32px; border: none; background: transparent; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #9ca3af; transition: all .2s; }
    .lb-gc-icon-btn svg { width: 16px; height: 16px; }
    .lb-gc-icon-btn:hover { background: #f3f4f6; color: #374151; }
    .lb-gc-icon-danger:hover { background: #fef2f2; color: #ef4444; }
    .lb-gc-empty { text-align: center; color: #9ca3af; font-size: 13px; padding: 32px 12px; }

    .lb-gc-form-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #e5e7eb; }
    .lb-gc-form-head h3 { font-size: 16px; font-weight: 700; margin: 0; }
    .lb-gc-form { display: flex; flex-direction: column; gap: 14px; min-width: 0; }
    .lb-gc-trans { display: flex; flex-direction: column; gap: 14px; }
    .lb-gc-field { display: flex; flex-direction: column; gap: 5px; min-width: 0; }
    .lb-gc-field label { font-size: 13px; font-weight: 600; color: #374151; }
    .lb-gc-field small { font-size: 11px; color: #9ca3af; }
    .lb-gc-req { color: #ef4444; }
    .lb-gc-lang-label { font-weight: 400; color: #4f46e5; margin-left: 4px; }
    .lb-gc-field input[type="text"], .lb-gc-field input[type="number"], .lb-gc-field input[type="url"],
    .lb-gc-field textarea, .lb-gc-field select {
        width: 100%; max-width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px;
        font-size: 13px; font-family: inherit; color: #1f2937; background: #fff;
        transition: border-color .2s, box-shadow .2s; outline: none;
    }
    .lb-gc-field input:focus, .lb-gc-field textarea:focus, .lb-gc-field select:focus {
        border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, .12);
    }
    .lb-gc-field textarea { resize: vertical; }
    .lb-gc-field-row { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 14px; }

    .lb-gc-toggle { position: relative; display: inline-flex; cursor: pointer; align-self: flex-start; }
    .lb-gc-toggle input[type="checkbox"] { position: absolute; opacity: 0; width: 0; height: 0; }
    .lb-gc-toggle-track { position: relative; width: 44px; height: 24px; background: #d1d5db; border-radius: 99px; transition: background .25s; }
    .lb-gc-toggle-track::after { content: ''; position: absolute; top: 2px; left: 2px; width: 20px; height: 20px; background: #fff; border-radius: 50%; box-shadow: 0 1px 3px rgba(0, 0, 0, .25); transition: transform .25s; }
    .lb-gc-toggle input:checked + .lb-gc-toggle-track { background: #4f46e5; }
    .lb-gc-toggle input:checked + .lb-gc-toggle-track::after { transform: translateX(20px); }

    .lb-gc-langbar { position: relative; min-width: 0; border-bottom: 2px solid #e5e7eb; }
    .lb-gc-lang-tabs {
        position: relative;
        display: flex;
        gap: 4px;
        min-width: 0;
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-width: none;
        -ms-overflow-style: none;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior-x: contain;
        cursor: grab;
        -webkit-mask-image: linear-gradient(to right, transparent 0, #000 var(--fl, 0px), #000 calc(100% - var(--fr, 0px)), transparent 100%);
        mask-image: linear-gradient(to right, transparent 0, #000 var(--fl, 0px), #000 calc(100% - var(--fr, 0px)), transparent 100%);
    }
    .lb-gc-lang-tabs::-webkit-scrollbar { display: none; }
    .lb-gc-lang-tabs:active { cursor: grabbing; }
    .lb-gc-lang-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: none; border: none; border-bottom: 3px solid transparent; margin-bottom: -2px; font-size: 13px; font-weight: 600; color: #6b7280; cursor: pointer; transition: color .2s, border-color .2s; flex-shrink: 0; white-space: nowrap; user-select: none; }
    .lb-gc-lang-btn:hover { color: #374151; }
    .lb-gc-lang-active { color: #4f46e5; border-bottom-color: #4f46e5; }
    .lb-gc-lang-flag { width: 18px; height: 18px; border-radius: 50%; object-fit: cover; flex-shrink: 0; box-shadow: 0 0 0 1px rgba(15, 23, 42, .08); }
    .lb-gc-lang-flag-ph { display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 700; background: #e5e7eb; color: #6b7280; }
    .lb-gc-lang-code { font-size: 10px; font-weight: 700; text-transform: uppercase; opacity: 0.6; }
    .lb-gc-lang-base { width: 6px; height: 6px; border-radius: 50%; background: #ec4899; display: inline-block; flex-shrink: 0; }
    .lb-gc-lang-arrow { position: absolute; top: 50%; transform: translateY(-58%); z-index: 3; width: 26px; height: 26px; padding: 0; border-radius: 50%; border: 1px solid #e5e7eb; background: #fff; color: #4b5563; box-shadow: 0 2px 6px rgba(15, 23, 42, .12); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: color .2s, border-color .2s; }
    .lb-gc-lang-arrow:hover { color: #4f46e5; border-color: #a5b4fc; }
    .lb-gc-lang-arrow svg { width: 14px; height: 14px; }
    .lb-gc-lang-arrow-l { left: 0; }
    .lb-gc-lang-arrow-r { right: 0; }

    .lb-gc-radio-row { display: flex; flex-wrap: wrap; gap: 14px; }
    .lb-gc-radio-row label { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #374151; cursor: pointer; }
    .lb-gc-radio-row input[type="radio"] { width: 15px; height: 15px; accent-color: #4f46e5; }
    .lb-gc-dropzone { border: 2px dashed #d1d5db; border-radius: 10px; padding: 20px; text-align: center; cursor: pointer; color: #9ca3af; font-size: 13px; display: flex; flex-direction: column; align-items: center; gap: 6px; transition: all .2s; background: #fff; overflow-wrap: anywhere; }
    .lb-gc-dropzone:hover { border-color: #4f46e5; color: #4f46e5; background: #eef2ff; }
    .lb-gc-dropzone svg { width: 26px; height: 26px; }
    .lb-gc-hidden { display: none; }
    .lb-gc-current { display: flex; align-items: center; gap: 10px; padding: 8px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; }
    .lb-gc-current img, .lb-gc-current video { width: 44px; height: 44px; object-fit: cover; border-radius: 6px; background: #000; }
    .lb-gc-current .lb-gc-flag-preview { width: 60px; height: 40px; object-fit: cover; }
    .lb-gc-current-hint { font-size: 11px; color: #9ca3af; }

    .lb-gc-form-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 14px; border-top: 1px solid #e5e7eb; }
    .lb-gc-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 18px; border-radius: 8px; border: 1px solid #d1d5db; background: #fff; color: #374151; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s; white-space: nowrap; }
    .lb-gc-btn:hover { background: #f9fafb; }
    .lb-gc-btn svg { width: 14px; height: 14px; }
    .lb-gc-btn-primary { background: #4f46e5; border-color: #4f46e5; color: #fff; }
    .lb-gc-btn-primary:hover { background: #4338ca; }
    .lb-gc-btn-secondary { background: #f9fafb; border-color: #d1d5db; }
    .lb-gc-btn-secondary:hover { background: #f3f4f6; }
    .lb-gc-btn-block { width: 100%; margin-top: 12px; }

    .lb-gc-gallery { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 12px; min-width: 0; }
    .lb-gc-gallery-head { display: flex; align-items: center; justify-content: space-between; }
    .lb-gc-gallery-label { font-size: 13px; font-weight: 600; color: #374151; }
    .lb-gc-gallery-count { font-size: 12px; font-weight: 700; color: #4f46e5; background: #eef2ff; padding: 2px 10px; border-radius: 99px; }
    .lb-gc-gallery-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(92px, 1fr)); gap: 10px; min-height: 40px; }
    .lb-gc-gallery-item { position: relative; aspect-ratio: 1 / 1; border: 2px solid #e5e7eb; border-radius: 8px; overflow: hidden; background: #fff; cursor: grab; transition: border-color .2s, transform .2s; }
    .lb-gc-gallery-item:hover { border-color: #4f46e5; }
    .lb-gc-gallery-item:active { cursor: grabbing; }
    .lb-gc-gallery-dragging { opacity: 0.5; border-color: #4f46e5; transform: scale(1.05); }
    .lb-gc-gallery-thumb { width: 100%; height: 100%; }
    .lb-gc-gallery-thumb img, .lb-gc-gallery-thumb video { width: 100%; height: 100%; object-fit: cover; display: block; }
    .lb-gc-gallery-embed { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; background: #1a1611; color: #c9a961; font-size: 10px; font-weight: 600; text-transform: uppercase; }
    .lb-gc-gallery-embed svg { width: 24px; height: 24px; }
    .lb-gc-gallery-info { position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0, 0, 0, 0.75); color: #fff; padding: 3px 6px; font-size: 10px; display: flex; justify-content: space-between; align-items: center; pointer-events: none; }
    .lb-gc-gallery-order { font-weight: 700; color: #c9a961; }
    .lb-gc-gallery-type { text-transform: capitalize; opacity: 0.9; }
    .lb-gc-gallery-remove { position: absolute; top: 4px; right: 4px; width: 24px; height: 24px; border: none; background: rgba(239, 68, 68, 0.95); color: #fff; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background .2s, transform .2s; }
    .lb-gc-gallery-remove:hover { background: #dc2626; transform: scale(1.1); }
    .lb-gc-gallery-remove svg { width: 12px; height: 12px; }
    .lb-gc-gallery-move { position: absolute; top: 4px; left: 4px; display: none; gap: 3px; }
    .lb-gc-gallery-move button { width: 24px; height: 24px; padding: 0; border: none; border-radius: 50%; background: rgba(255, 255, 255, 0.95); color: #374151; box-shadow: 0 1px 3px rgba(0, 0, 0, .3); display: flex; align-items: center; justify-content: center; cursor: pointer; }
    .lb-gc-gallery-move button:disabled { opacity: 0.35; cursor: default; }
    .lb-gc-gallery-move svg { width: 12px; height: 12px; }
    .lb-gc-gallery-empty { grid-column: 1 / -1; text-align: center; color: #9ca3af; font-size: 12px; padding: 16px; border: 1px dashed #d1d5db; border-radius: 8px; background: #fff; }
    .lb-gc-gallery-add { margin-top: 12px; padding: 12px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; display: flex; flex-direction: column; gap: 12px; }

    @media (hover: none), (max-width: 1024px) {
        .lb-gc-gallery-move { display: flex; }
    }

    @media (max-width: 1024px) {
        .lb-gc-grid { grid-template-columns: minmax(0, 1fr); gap: 16px; }
        .lb-gc-list { max-height: none; }
        .lb-gc-form-actions {
            position: sticky;
            bottom: 0;
            z-index: 6;
            margin: 0 calc(var(--pad) * -1) calc(var(--pad) * -1);
            padding: 12px var(--pad) calc(12px + env(safe-area-inset-bottom, 0px));
            background: #fff;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 -6px 14px rgba(15, 23, 42, .06);
        }
    }

    @media (max-width: 640px) {
        .lb-gc { padding: 12px; }
        .lb-gc-h2 { font-size: 19px; }
        .lb-gc-header { margin-bottom: 14px; }
        .lb-gc-tabs { margin-bottom: 14px; }
        .lb-gc-tab { flex: 1; justify-content: center; padding: 11px 12px; font-size: 13px; }
        .lb-gc-panel { padding: 12px; }
        .lb-gc-form-panel { --pad: 14px; }
        .lb-gc-panel-head { flex-wrap: wrap; }
        .lb-gc-item { padding: 10px; gap: 10px; }
        .lb-gc-thumb { width: 44px; height: 44px; }
        .lb-gc-icon-btn { width: 40px; height: 40px; }
        .lb-gc-icon-btn svg { width: 18px; height: 18px; }
        .lb-gc-field-row { grid-template-columns: minmax(0, 1fr); }
        .lb-gc-field input[type="text"], .lb-gc-field input[type="number"], .lb-gc-field input[type="url"],
        .lb-gc-field textarea, .lb-gc-field select { font-size: 16px; padding: 11px 12px; }
        .lb-gc-btn { padding: 11px 16px; font-size: 14px; }
        .lb-gc-form-actions .lb-gc-btn { flex: 1; }
        .lb-gc-lang-name { display: none; }
        .lb-gc-lang-btn { padding: 10px 12px; }
        .lb-gc-lang-arrow { width: 30px; height: 30px; }
        .lb-gc-gallery { padding: 12px; }
        .lb-gc-gallery-list { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .lb-gc-dropzone { padding: 16px; }
        .lb-gc-form-head h3 { font-size: 15px; }
    }

    @media (max-width: 380px) {
        .lb-gc-gallery-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .lb-gc-badge { display: none; }
    }
</style>
@endsection