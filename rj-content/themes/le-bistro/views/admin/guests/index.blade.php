@extends('admin.layouts.app')

@section('title', __('Guests'))

@section('content')
@php
    $activeLangs = function_exists('rj_languages') ? rj_languages() : [
        ['code' => 'az', 'name' => 'Azərbaycan'],
        ['code' => 'en', 'name' => 'English'],
    ];
@endphp

<div class="lb-gc" x-data="{
    activeTab: 'guests',
    editingGuestId: null,
    activeLang: '{{ $activeLangs[0]['code'] ?? 'az' }}',
    langs: {{ Js::from($activeLangs) }},
    guests: {{ Js::from($guests->map(fn($g) => [
        'id' => $g->id,
        'translations' => $g->translations->map(fn($t) => ['locale' => $t->locale, 'name' => $t->name, 'role' => $t->role, 'quote' => $t->quote, 'meta' => $t->meta])->values(),
        'country_id' => $g->country_id,
        'sort_order' => $g->sort_order,
        'is_active' => (bool) $g->is_active,
        'photo' => $g->photo ? (str_starts_with($g->photo, 'http') ? $g->photo : asset($g->photo)) : '',
        'photo_raw' => $g->photo ?? '',
        'media' => $g->media->map(fn($m) => ['id' => $m->id, 'type' => $m->type, 'url' => $m->url, 'sort_order' => $m->sort_order, 'display_url' => $m->type === 'image' || $m->type === 'video' ? (str_starts_with($m->url, 'http') ? $m->url : asset($m->url)) : $m->url])->values(),
    ])) }},
    countries: {{ Js::from($countries) }},
    gForm: { translations: [], country_id: '', sort_order: 0, is_active: true, photo: '' },
    mediaList: [],
    mediaType: 'image',
    mediaSource: 'upload',
    showAddMedia: false,
    newMediaType: 'image',
    newMediaUrl: '',
    dragIndex: null,
    showAddCountry: false,

    initForm() {
        this.gForm.translations = this.langs.map(l => ({ locale: l.code, name: '', role: '', quote: '', meta: '' }));
        this.mediaList = [];
    },

    newGuest() {
        this.editingGuestId = null;
        this.mediaType = 'image';
        this.mediaSource = 'upload';
        this.initForm();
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
        this.gForm.photo = g.photo;
        this.mediaList = JSON.parse(JSON.stringify(g.media || []));
        this.mediaType = (g.photo_raw?.endsWith('.mp4') || g.photo_raw?.includes('youtube') || g.photo_raw?.includes('vimeo')) ? 'video' : 'image';
        this.mediaSource = 'upload';
        this.showAddMedia = false;
    },

    previewImage(input) {
        if (!input.files || !input.files[0]) return;
        const r = new FileReader();
        r.onload = e => { this.gForm.photo = e.target.result; };
        r.readAsDataURL(input.files[0]);
    },

    previewVideo(input) {
        if (!input.files || !input.files[0]) return;
        this.gForm.photo = URL.createObjectURL(input.files[0]);
    },

    addMedia() {
        if (this.mediaList.length >= 5) {
            alert('{{ __('Maximum 5 media items allowed.') }}');
            return;
        }
        if (!this.newMediaUrl.trim()) {
            alert('{{ __('Please enter a URL.') }}');
            return;
        }
        this.mediaList.push({
            id: null,
            type: this.newMediaType,
            url: this.newMediaUrl.trim(),
            sort_order: this.mediaList.length,
            display_url: this.newMediaType === 'image' || this.newMediaType === 'video' ? this.newMediaUrl.trim() : this.newMediaUrl.trim()
        });
        this.newMediaUrl = '';
        this.showAddMedia = false;
    },

    removeMedia(index) {
        this.mediaList.splice(index, 1);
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
    }
}" x-init="initForm()">

    <div class="lb-gc-header">
        <div>
            <h2 class="lb-gc-h2">{{ __('Guests') }}</h2>
            <p class="lb-gc-sub">{{ __('Manage testimonials') }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="lb-gc-alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="lb-gc-alert lb-gc-alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="lb-gc-alert lb-gc-alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            {{ $errors->first() }}
        </div>
    @endif

    <div class="lb-gc-grid">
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
                    @php
                        $isVideo = $guest->photo && (str_ends_with($guest->photo, '.mp4') || str_contains($guest->photo, 'youtube') || str_contains($guest->photo, 'vimeo'));
                        $photoUrl = $guest->photo ? (str_starts_with($guest->photo, 'http') ? $guest->photo : asset($guest->photo)) : '';
                    @endphp
                    <div class="lb-gc-item" :class="editingGuestId === {{ $guest->id }} ? 'lb-gc-item-active' : ''" @click="openGuest({{ $guest->id }})">
                        <div class="lb-gc-thumb">
                            @if($isVideo)
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @elseif($photoUrl)
                                <img src="{{ $photoUrl }}" alt="">
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            @endif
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
                                        <img src="{{ str_starts_with($guest->country->flag, 'http') ? $guest->country->flag : asset($guest->country->flag) }}" alt="" class="lb-gc-flag-img">
                                    @else
                                        <span class="lb-gc-flag-emoji">{{ $guest->country->flag ?: '🌍' }}</span>
                                    @endif
                                    <span>{{ $guest->country->name }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="lb-gc-item-actions" @click.stop>
                            <form method="POST" action="{{ route('admin.le-bistro.guests.destroy', $guest) }}" onsubmit="return confirm('{{ __('Delete this guest?') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="lb-gc-icon-btn lb-gc-icon-danger" title="{{ __('Delete') }}">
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

        <div class="lb-gc-panel lb-gc-form-panel">
            <div class="lb-gc-form-head">
                <h3 x-text="editingGuestId ? '{{ __('Edit Guest') }}' : '{{ __('Add New Guest') }}'"></h3>
                <button type="button" @click="newGuest()" class="lb-gc-icon-btn" x-show="editingGuestId">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="editingGuestId ? '{{ url('admin/le-bistro/guests') }}/' + editingGuestId : '{{ url('admin/le-bistro/guests') }}'"
                  method="POST" enctype="multipart/form-data" class="lb-gc-form">
                @csrf
                <template x-if="editingGuestId"><input type="hidden" name="_method" value="PUT"></template>

                <div class="lb-gc-lang-tabs" x-show="langs.length > 1">
                    <template x-for="lang in langs" :key="lang.code">
                        <button type="button" @click="activeLang = lang.code"
                                :class="activeLang === lang.code ? 'lb-gc-lang-active' : ''"
                                class="lb-gc-lang-btn" x-text="lang.name"></button>
                    </template>
                </div>

                <template x-for="trans in gForm.translations" :key="trans.locale">
                    <div x-show="trans.locale === activeLang">
                        <div class="lb-gc-field">
                            <label>{{ __('Name') }} <b class="lb-gc-req">*</b> <small class="lb-gc-lang-label" x-text="'(' + trans.locale.toUpperCase() + ')'"></small></label>
                            <input type="text" :name="'translations[' + trans.locale + '][name]'" x-model="trans.name" required>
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
                            <input type="text" :name="'translations[' + trans.locale + '][meta]'" x-model="trans.meta" placeholder="{{ __('e.g. ☕ Every Tuesday') }}">
                        </div>
                    </div>
                </template>

                <template x-for="trans in gForm.translations" :key="'h-' + trans.locale">
                    <div style="display: none;">
                        <input type="hidden" :name="'translations[' + trans.locale + '][locale]'" :value="trans.locale">
                        <input type="hidden" :name="'translations[' + trans.locale + '][name]'" :value="trans.name">
                        <input type="hidden" :name="'translations[' + trans.locale + '][role]'" :value="trans.role">
                        <input type="hidden" :name="'translations[' + trans.locale + '][quote]'" :value="trans.quote">
                        <input type="hidden" :name="'translations[' + trans.locale + '][meta]'" :value="trans.meta">
                    </div>
                </template>

                <div class="lb-gc-field">
                    <label>{{ __('Country') }}</label>
                    <div class="lb-gc-field-row" style="align-items: flex-end;">
                        <div style="flex: 1;">
                            <select name="country_id" x-model="gForm.country_id">
                                <option value="">{{ __('-- Select Country --') }}</option>
                                <template x-for="country in countries" :key="country.id">
                                    <option :value="country.id">
                                        <span x-text="country.flag ? '🖼' : '🌍'"></span>
                                        <span x-text="country.name"></span>
                                    </option>
                                </template>
                            </select>
                        </div>
                        <button type="button" @click="showAddCountry = true" class="lb-gc-btn lb-gc-btn-secondary" style="height: 38px; margin-bottom: 1px;" title="{{ __('Add New Country') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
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

                <div class="lb-gc-media">
                    <label class="lb-gc-media-label">{{ __('Media') }}</label>
                    <div class="lb-gc-radio-row">
                        <label><input type="radio" name="media_type" value="image" x-model="mediaType"> {{ __('Image') }}</label>
                        <label><input type="radio" name="media_type" value="video" x-model="mediaType"> {{ __('Video') }}</label>
                    </div>

                    <div class="lb-gc-current" x-show="gForm.photo && mediaSource === 'upload'">
                        <template x-if="mediaType === 'image'"><img :src="gForm.photo" alt=""></template>
                        <template x-if="mediaType === 'video'"><video :src="gForm.photo" muted playsinline></video></template>
                        <span class="lb-gc-current-hint">{{ __('Upload a new file to replace it') }}</span>
                    </div>

                    <template x-if="mediaType === 'image'">
                        <div>
                            <div class="lb-gc-dropzone" @click="$refs.gImage.click()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                <span>{{ __('Click to upload image') }}</span>
                            </div>
                            <input type="file" name="media_file" x-ref="gImage" class="lb-gc-hidden" accept="image/*" @change="previewImage($event.target)">
                        </div>
                    </template>

                    <template x-if="mediaType === 'video'">
                        <div class="lb-gc-video-box">
                            <div class="lb-gc-radio-row">
                                <label><input type="radio" name="media_source" value="upload" x-model="mediaSource"> {{ __('Upload') }}</label>
                                <label><input type="radio" name="media_source" value="youtube" x-model="mediaSource"> YouTube</label>
                                <label><input type="radio" name="media_source" value="vimeo" x-model="mediaSource"> Vimeo</label>
                                <label><input type="radio" name="media_source" value="direct" x-model="mediaSource"> {{ __('Direct URL') }}</label>
                            </div>
                            <template x-if="mediaSource === 'upload'">
                                <div>
                                    <div class="lb-gc-dropzone" @click="$refs.gVideo.click()">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                        <span>{{ __('Click to upload video') }}</span>
                                    </div>
                                    <input type="file" name="media_file" x-ref="gVideo" class="lb-gc-hidden" accept="video/*" @change="previewVideo($event.target)">
                                </div>
                            </template>
                            <template x-if="mediaSource !== 'upload'">
                                <div class="lb-gc-field">
                                    <label x-text="mediaSource === 'youtube' ? 'YouTube URL' : mediaSource === 'vimeo' ? 'Vimeo URL' : '{{ __('Video URL') }}'"></label>
                                    <input type="url" name="media_url" placeholder="https://...">
                                </div>
                            </template>
                        </div>
                    </template>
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
                                        <img :src="media.display_url" alt="">
                                    </template>
                                    <template x-if="media.type === 'video'">
                                        <video :src="media.display_url" muted></video>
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
                                    <span class="lb-gc-gallery-type" x-text="media.type"></span>
                                </div>
                                <button type="button" @click="removeMedia(index)" class="lb-gc-gallery-remove" title="{{ __('Remove') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </template>

                        <div x-show="mediaList.length === 0" class="lb-gc-gallery-empty">
                            {{ __('No media items yet. Add up to 5 photos or videos.') }}
                        </div>
                    </div>

                    <div x-show="mediaList.length < 5">
                        <button type="button" @click="showAddMedia = !showAddMedia" class="lb-gc-btn lb-gc-btn-secondary" style="margin-top: 12px; width: 100%;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            <span x-text="showAddMedia ? '{{ __('Hide') }}' : '{{ __('Add Media') }}'"></span>
                        </button>

                        <div x-show="showAddMedia" class="lb-gc-gallery-add" x-transition>
                            <div class="lb-gc-field-row">
                                <div class="lb-gc-field">
                                    <label>{{ __('Type') }}</label>
                                    <select x-model="newMediaType">
                                        <option value="image">{{ __('Image URL') }}</option>
                                        <option value="video">{{ __('Video URL') }}</option>
                                        <option value="youtube">YouTube</option>
                                        <option value="vimeo">Vimeo</option>
                                    </select>
                                </div>
                                <div class="lb-gc-field">
                                    <label>{{ __('URL') }}</label>
                                    <input type="text" x-model="newMediaUrl" :placeholder="newMediaType === 'youtube' ? 'https://youtube.com/watch?v=...' : newMediaType === 'vimeo' ? 'https://vimeo.com/...' : 'https://...'">
                                </div>
                            </div>
                            <button type="button" @click="addMedia()" class="lb-gc-btn lb-gc-btn-primary">
                                {{ __('Add to Gallery') }}
                            </button>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="media_json" :value="JSON.stringify(mediaList)">

                <div class="lb-gc-form-actions">
                    <button type="button" @click="newGuest()" class="lb-gc-btn" x-show="editingGuestId">{{ __('Cancel') }}</button>
                    <button type="submit" class="lb-gc-btn lb-gc-btn-primary">
                        <span x-text="editingGuestId ? '{{ __('Update Guest') }}' : '{{ __('Add Guest') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="showAddCountry" class="lb-gc-modal-overlay" x-transition style="display: none;">
        <div class="lb-gc-modal" @click.away="showAddCountry = false">
            <h4>{{ __('Add New Country') }}</h4>
            <form action="{{ route('admin.le-bistro.countries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="lb-gc-field">
                    <label>{{ __('Country Name') }}</label>
                    <input type="text" name="name" required>
                </div>
                <div class="lb-gc-field">
                    <label>{{ __('Flag Image') }}</label>
                    <input type="file" name="flag_image" accept="image/png, image/jpeg, image/webp, image/svg+xml" required>
                </div>
                <input type="hidden" name="is_active" value="1">
                <div class="lb-gc-form-actions">
                    <button type="button" @click="showAddCountry = false" class="lb-gc-btn">{{ __('Cancel') }}</button>
                    <button type="submit" class="lb-gc-btn lb-gc-btn-primary">{{ __('Save Country') }}</button>
                </div>
            </form>
        </div>
    </div>

</div>

<style>
    .lb-gc { padding: 24px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #1f2937; }
    .lb-gc *, .lb-gc *::before, .lb-gc *::after { box-sizing: border-box; }
    .lb-gc-h2 { font-size: 22px; font-weight: 700; margin: 0; }
    .lb-gc-sub { font-size: 13px; color: #6b7280; margin: 4px 0 0; }
    .lb-gc-header { margin-bottom: 20px; }
    .lb-gc-alert { display: flex; align-items: center; gap: 10px; background: #ecfdf5; border-left: 4px solid #10b981; color: #065f46; padding: 12px 16px; border-radius: 0 8px 8px 0; margin-bottom: 20px; font-size: 14px; }
    .lb-gc-alert svg { width: 18px; height: 18px; flex-shrink: 0; }
    .lb-gc-alert-error { background: #fef2f2; border-left-color: #ef4444; color: #991b1b; }
    .lb-gc-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .lb-gc-grid { grid-template-columns: 1fr; } }
    .lb-gc-panel { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; }
    .lb-gc-form-panel { padding: 24px; }
    .lb-gc-panel-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
    .lb-gc-panel-head h3 { font-size: 15px; font-weight: 700; margin: 0; }
    .lb-gc-list { display: flex; flex-direction: column; gap: 10px; max-height: 640px; overflow-y: auto; }
    .lb-gc-item { display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #e5e7eb; border-radius: 10px; cursor: pointer; transition: border-color .2s, background .2s; }
    .lb-gc-item:hover { border-color: #a5b4fc; background: #eef2ff; }
    .lb-gc-item-active { border-color: #4f46e5 !important; background: #eef2ff !important; }
    .lb-gc-thumb { width: 48px; height: 48px; border-radius: 10px; background: #f3f4f6; flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; color: #9ca3af; }
    .lb-gc-thumb svg { width: 22px; height: 22px; }
    .lb-gc-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .lb-gc-info { flex: 1; min-width: 0; }
    .lb-gc-info h4 { font-size: 14px; font-weight: 600; margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .lb-gc-name-row { display: flex; align-items: center; gap: 8px; }
    .lb-gc-role { font-size: 12px; color: #6b7280; margin: 2px 0 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .lb-gc-country { display: flex; align-items: center; gap: 5px; font-size: 11px; color: #9ca3af; margin-top: 4px; }
    .lb-gc-flag-emoji { font-size: 14px; }
    .lb-gc-flag-img { width: 16px; height: 12px; object-fit: cover; border-radius: 2px; }
    .lb-gc-badge { font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 99px; flex-shrink: 0; }
    .lb-gc-badge-on { background: #ecfdf5; color: #047857; }
    .lb-gc-badge-off { background: #f3f4f6; color: #6b7280; }
    .lb-gc-item-actions { display: flex; gap: 4px; }
    .lb-gc-icon-btn { width: 32px; height: 32px; border: none; background: transparent; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #9ca3af; transition: all .2s; }
    .lb-gc-icon-btn svg { width: 16px; height: 16px; }
    .lb-gc-icon-btn:hover { background: #f3f4f6; color: #374151; }
    .lb-gc-icon-danger:hover { background: #fef2f2; color: #ef4444; }
    .lb-gc-empty { text-align: center; color: #9ca3af; font-size: 13px; padding: 32px 12px; }
    .lb-gc-form-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #e5e7eb; }
    .lb-gc-form-head h3 { font-size: 16px; font-weight: 700; margin: 0; }
    .lb-gc-form { display: flex; flex-direction: column; gap: 14px; }
    .lb-gc-field { display: flex; flex-direction: column; gap: 5px; }
    .lb-gc-field label { font-size: 13px; font-weight: 600; color: #374151; }
    .lb-gc-field small { font-size: 11px; color: #9ca3af; }
    .lb-gc-req { color: #ef4444; }
    .lb-gc-lang-label { font-weight: 400; color: #4f46e5; margin-left: 4px; }
    .lb-gc-field input[type="text"], .lb-gc-field input[type="number"], .lb-gc-field input[type="url"],
    .lb-gc-field textarea, .lb-gc-field select {
        width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px;
        font-size: 13px; font-family: inherit; color: #1f2937; background: #fff;
        transition: border-color .2s, box-shadow .2s; outline: none;
    }
    .lb-gc-field input:focus, .lb-gc-field textarea:focus, .lb-gc-field select:focus {
        border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, .12);
    }
    .lb-gc-field textarea { resize: vertical; }
    .lb-gc-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    @media (max-width: 640px) { .lb-gc-field-row { grid-template-columns: 1fr; } }
    .lb-gc-toggle { position: relative; display: inline-flex; cursor: pointer; align-self: flex-start; }
    .lb-gc-toggle input[type="checkbox"] { position: absolute; opacity: 0; width: 0; height: 0; }
    .lb-gc-toggle-track { position: relative; width: 44px; height: 24px; background: #d1d5db; border-radius: 99px; transition: background .25s; }
    .lb-gc-toggle-track::after { content: ''; position: absolute; top: 2px; left: 2px; width: 20px; height: 20px; background: #fff; border-radius: 50%; box-shadow: 0 1px 3px rgba(0, 0, 0, .25); transition: transform .25s; }
    .lb-gc-toggle input:checked + .lb-gc-toggle-track { background: #4f46e5; }
    .lb-gc-toggle input:checked + .lb-gc-toggle-track::after { transform: translateX(20px); }
    .lb-gc-lang-tabs { display: flex; gap: 4px; margin-bottom: 16px; border-bottom: 2px solid #e5e7eb; padding-bottom: 8px; }
    .lb-gc-lang-btn { padding: 6px 14px; background: none; border: none; border-bottom: 2px solid transparent; margin-bottom: -10px; font-size: 13px; font-weight: 600; color: #6b7280; cursor: pointer; transition: all .2s; }
    .lb-gc-lang-btn:hover { color: #374151; }
    .lb-gc-lang-active { color: #4f46e5; border-bottom-color: #4f46e5; }
    .lb-gc-media { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 12px; }
    .lb-gc-media-label { font-size: 13px; font-weight: 600; color: #374151; }
    .lb-gc-radio-row { display: flex; flex-wrap: wrap; gap: 14px; }
    .lb-gc-radio-row label { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #374151; cursor: pointer; }
    .lb-gc-radio-row input[type="radio"] { width: 15px; height: 15px; accent-color: #4f46e5; }
    .lb-gc-dropzone { border: 2px dashed #d1d5db; border-radius: 10px; padding: 20px; text-align: center; cursor: pointer; color: #9ca3af; font-size: 13px; display: flex; flex-direction: column; align-items: center; gap: 6px; transition: all .2s; background: #fff; }
    .lb-gc-dropzone:hover { border-color: #4f46e5; color: #4f46e5; background: #eef2ff; }
    .lb-gc-dropzone svg { width: 26px; height: 26px; }
    .lb-gc-hidden { display: none; }
    .lb-gc-current { display: flex; align-items: center; gap: 10px; padding: 8px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; }
    .lb-gc-current img, .lb-gc-current video { width: 44px; height: 44px; object-fit: cover; border-radius: 6px; background: #000; }
    .lb-gc-current-hint { font-size: 11px; color: #9ca3af; }
    .lb-gc-form-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 14px; border-top: 1px solid #e5e7eb; }
    .lb-gc-btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 8px; border: 1px solid #d1d5db; background: #fff; color: #374151; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s; }
    .lb-gc-btn:hover { background: #f9fafb; }
    .lb-gc-btn svg { width: 14px; height: 14px; }
    .lb-gc-btn-primary { background: #4f46e5; border-color: #4f46e5; color: #fff; }
    .lb-gc-btn-primary:hover { background: #4338ca; }
    .lb-gc-btn-secondary { background: #f9fafb; border-color: #d1d5db; }
    .lb-gc-btn-secondary:hover { background: #f3f4f6; }
    .lb-gc-gallery { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 12px; }
    .lb-gc-gallery-head { display: flex; align-items: center; justify-content: space-between; }
    .lb-gc-gallery-label { font-size: 13px; font-weight: 600; color: #374151; }
    .lb-gc-gallery-count { font-size: 12px; font-weight: 700; color: #4f46e5; background: #eef2ff; padding: 2px 10px; border-radius: 99px; }
    .lb-gc-gallery-list { display: flex; flex-wrap: wrap; gap: 10px; min-height: 40px; }
    .lb-gc-gallery-item { position: relative; width: 100px; height: 100px; border: 2px solid #e5e7eb; border-radius: 8px; overflow: hidden; background: #fff; cursor: grab; transition: border-color .2s, transform .2s; }
    .lb-gc-gallery-item:hover { border-color: #4f46e5; }
    .lb-gc-gallery-item:active { cursor: grabbing; }
    .lb-gc-gallery-dragging { opacity: 0.5; border-color: #4f46e5; transform: scale(1.05); }
    .lb-gc-gallery-thumb { width: 100%; height: 100%; }
    .lb-gc-gallery-thumb img, .lb-gc-gallery-thumb video { width: 100%; height: 100%; object-fit: cover; display: block; }
    .lb-gc-gallery-embed { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; background: #1a1611; color: #c9a961; font-size: 10px; font-weight: 600; text-transform: uppercase; }
    .lb-gc-gallery-embed svg { width: 24px; height: 24px; }
    .lb-gc-gallery-info { position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.75); color: #fff; padding: 3px 6px; font-size: 10px; display: flex; justify-content: space-between; align-items: center; }
    .lb-gc-gallery-order { font-weight: 700; color: #c9a961; }
    .lb-gc-gallery-type { text-transform: capitalize; opacity: 0.9; }
    .lb-gc-gallery-remove { position: absolute; top: 4px; right: 4px; width: 22px; height: 22px; border: none; background: rgba(239, 68, 68, 0.95); color: #fff; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background .2s, transform .2s; }
    .lb-gc-gallery-remove:hover { background: #dc2626; transform: scale(1.1); }
    .lb-gc-gallery-remove svg { width: 12px; height: 12px; }
    .lb-gc-gallery-empty { width: 100%; text-align: center; color: #9ca3af; font-size: 12px; padding: 16px; border: 1px dashed #d1d5db; border-radius: 8px; background: #fff; }
    .lb-gc-gallery-add { margin-top: 12px; padding: 12px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; display: flex; flex-direction: column; gap: 12px; }
    .lb-gc-modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50; }
    .lb-gc-modal { background: #fff; padding: 24px; border-radius: 12px; width: 100%; max-width: 400px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
    .lb-gc-modal h4 { font-size: 16px; font-weight: 700; margin: 0 0 16px 0; }
    @media (max-width: 640px) { .lb-gc { padding: 14px; } }
</style>
@endsection