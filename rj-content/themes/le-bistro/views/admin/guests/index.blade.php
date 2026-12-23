@extends('admin.layouts.app')

@section('title', __('Guests'))

@section('content')
@php
    $activeLangs = rj_frontend_locales();
@endphp

<div class="rj-guest-admin" x-data="{
    activeTab: 'guests',
    editingGuestId: null,
    activeLang: '{{ $activeLangs[0] ?? 'az' }}',
    langs: {{ Js::from($activeLangs) }},
    guests: {{ Js::from($guests->map(fn($g) => [
        'id' => $g->id,
        'translations' => $g->translations->map(fn($t) => ['locale' => $t->locale, 'name' => $t->name, 'role' => $t->role, 'quote' => $t->quote, 'meta' => $t->meta])->values(),
        'country_id' => $g->country_id,
        'sort_order' => $g->sort_order,
        'is_active' => (bool) $g->is_active,
        'photo' => $g->photo ? (str_starts_with($g->photo, 'http') ? $g->photo : asset($g->photo)) : '',
        'photo_raw' => $g->photo ?? '',
    ])) }},
    countries: {{ Js::from($countries) }},
    gForm: { translations: {}, country_id: '', sort_order: 0, is_active: true, photo: '' },
    mediaType: 'image',
    mediaSource: 'upload',

    initForm() {
        this.gForm.translations = {};
        this.langs.forEach(l => {
            this.gForm.translations[l] = { locale: l, name: '', role: '', quote: '', meta: '' };
        });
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
        this.gForm.translations = {};
        this.langs.forEach(l => {
            const t = g.translations.find(x => x.locale === l) || {};
            this.gForm.translations[l] = {
                locale: l,
                name: t.name || '',
                role: t.role || '',
                quote: t.quote || '',
                meta: t.meta || ''
            };
        });
        this.gForm.country_id = g.country_id || '';
        this.gForm.sort_order = g.sort_order;
        this.gForm.is_active = g.is_active;
        this.gForm.photo = g.photo;
        this.mediaType = (g.photo_raw?.endsWith('.mp4') || g.photo_raw?.includes('youtube') || g.photo_raw?.includes('vimeo')) ? 'video' : 'image';
        this.mediaSource = 'upload';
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
    }
}" x-init="initForm()">

    <div class="rj-guest-admin-header">
        <div>
            <h2 class="rj-guest-admin-h2">{{ __('Guests') }}</h2>
            <p class="rj-guest-admin-sub">{{ __('Manage testimonials') }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="rj-guest-admin-alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rj-guest-admin-alert rj-guest-admin-alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            {{ $errors->first() }}
        </div>
    @endif

    <div class="rj-guest-admin-grid">

        <div class="rj-guest-admin-panel">
            <div class="rj-guest-admin-panel-head">
                <h3>{{ __('Guests List') }}</h3>
                <button type="button" @click="newGuest()" class="rj-guest-admin-btn rj-guest-admin-btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Add Guest') }}
                </button>
            </div>

            <div class="rj-guest-admin-list">
                @forelse($guests as $guest)
                    @php
                        $isVideo = $guest->photo && (str_ends_with($guest->photo, '.mp4') || str_contains($guest->photo, 'youtube') || str_contains($guest->photo, 'vimeo'));
                        $photoUrl = $guest->photo ? (str_starts_with($guest->photo, 'http') ? $guest->photo : asset($guest->photo)) : '';
                    @endphp
                    <div class="rj-guest-admin-item" :class="editingGuestId === {{ $guest->id }} ? 'rj-guest-admin-item-active' : ''" @click="openGuest({{ $guest->id }})">
                        <div class="rj-guest-admin-thumb">
                            @if($isVideo)
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @elseif($photoUrl)
                                <img src="{{ $photoUrl }}" alt="">
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            @endif
                        </div>
                        <div class="rj-guest-admin-info">
                            <div class="rj-guest-admin-name-row">
                                <h4>{{ $guest->name() }}</h4>
                                <span class="rj-guest-admin-badge {{ $guest->is_active ? 'rj-guest-admin-badge-on' : 'rj-guest-admin-badge-off' }}">
                                    {{ $guest->is_active ? __('Active') : __('Inactive') }}
                                </span>
                            </div>
                            @if($guest->role())<p class="rj-guest-admin-role">{{ $guest->role() }}</p>@endif
                            @if($guest->country)
                                <div class="rj-guest-admin-country">
                                    @if($guest->country->flag && (str_starts_with($guest->country->flag, 'images/') || str_starts_with($guest->country->flag, 'http')))
                                        <img src="{{ str_starts_with($guest->country->flag, 'http') ? $guest->country->flag : asset($guest->country->flag) }}" alt="" class="rj-guest-admin-flag-img">
                                    @else
                                        <span class="rj-guest-admin-flag-emoji">{{ $guest->country->flag ?: '🌍' }}</span>
                                    @endif
                                    <span>{{ $guest->country->name }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="rj-guest-admin-item-actions" @click.stop>
                            <form method="POST" action="{{ route('admin.le-bistro.guests.destroy', $guest) }}" onsubmit="return confirm('{{ __('Delete this guest?') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="rj-guest-admin-icon-btn rj-guest-admin-icon-danger" title="{{ __('Delete') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rj-guest-admin-empty">{{ __('No guests yet. Add your first one!') }}</div>
                @endforelse
            </div>
        </div>

        <div class="rj-guest-admin-panel rj-guest-admin-form-panel">
            <div class="rj-guest-admin-form-head">
                <h3 x-text="editingGuestId ? '{{ __('Edit Guest') }}' : '{{ __('Add New Guest') }}'"></h3>
                <button type="button" @click="newGuest()" class="rj-guest-admin-icon-btn" x-show="editingGuestId">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="editingGuestId ? '{{ url('admin/le-bistro/guests') }}/' + editingGuestId : '{{ url('admin/le-bistro/guests') }}'"
                  method="POST" enctype="multipart/form-data" class="rj-guest-admin-form">
                @csrf
                <template x-if="editingGuestId"><input type="hidden" name="_method" value="PUT"></template>

                @if(count($activeLangs) > 1)
                    <div class="rj-guest-admin-lang-tabs">
                        @foreach($activeLangs as $langCode)
                            <button type="button" @click="activeLang = '{{ $langCode }}'"
                                    :class="activeLang === '{{ $langCode }}' ? 'rj-guest-admin-lang-active' : ''"
                                    class="rj-guest-admin-lang-btn">{{ rj_lang_name($langCode) }}</button>
                        @endforeach
                    </div>
                @endif

                <template x-for="lang in langs" :key="lang">
                    <div x-show="activeLang === lang">
                        <div class="rj-guest-admin-field">
                            <label>{{ __('Name') }} <b class="rj-guest-admin-req">*</b> <small class="rj-guest-admin-lang-label" x-text="'(' + lang.toUpperCase() + ')'"></small></label>
                            <input type="text" :name="'translations[' + lang + '][name]'" x-model="gForm.translations[lang].name" required>
                            <input type="hidden" :name="'translations[' + lang + '][locale]'" :value="lang">
                        </div>
                        <div class="rj-guest-admin-field">
                            <label>{{ __('Role') }} <small class="rj-guest-admin-lang-label" x-text="'(' + lang.toUpperCase() + ')'"></small></label>
                            <input type="text" :name="'translations[' + lang + '][role]'" x-model="gForm.translations[lang].role" placeholder="{{ __('e.g. Regular since 2019') }}">
                        </div>
                        <div class="rj-guest-admin-field">
                            <label>{{ __('Quote') }} <small class="rj-guest-admin-lang-label" x-text="'(' + lang.toUpperCase() + ')'"></small></label>
                            <textarea :name="'translations[' + lang + '][quote]'" rows="3" x-model="gForm.translations[lang].quote" placeholder="{{ __('Guest testimonial') }}"></textarea>
                        </div>
                        <div class="rj-guest-admin-field">
                            <label>{{ __('Meta') }} <small class="rj-guest-admin-lang-label" x-text="'(' + lang.toUpperCase() + ')'"></small></label>
                            <input type="text" :name="'translations[' + lang + '][meta]'" x-model="gForm.translations[lang].meta" placeholder="{{ __('e.g. ☕ Every Tuesday') }}">
                        </div>
                    </div>
                </template>

                <div class="rj-guest-admin-field">
                    <label>{{ __('Country') }}</label>
                    <select name="country_id" x-model="gForm.country_id">
                        <option value="">{{ __('-- Select Country --') }}</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->flag_img ? '🖼' : ($country->flag ?: '🌍') }} {{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="rj-guest-admin-field-row">
                    <div class="rj-guest-admin-field">
                        <label>{{ __('Sort Order') }}</label>
                        <input type="number" name="sort_order" x-model="gForm.sort_order">
                    </div>
                    <div class="rj-guest-admin-field">
                        <label>{{ __('Active') }}</label>
                        <label class="rj-guest-admin-toggle">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" x-model="gForm.is_active">
                            <span class="rj-guest-admin-toggle-track"></span>
                        </label>
                    </div>
                </div>

                <div class="rj-guest-admin-media">
                    <label class="rj-guest-admin-media-label">{{ __('Media') }}</label>
                    <div class="rj-guest-admin-radio-row">
                        <label><input type="radio" name="media_type" value="image" x-model="mediaType"> {{ __('Image') }}</label>
                        <label><input type="radio" name="media_type" value="video" x-model="mediaType"> {{ __('Video') }}</label>
                    </div>

                    <div class="rj-guest-admin-current" x-show="gForm.photo && mediaSource === 'upload'">
                        <template x-if="mediaType === 'image'"><img :src="gForm.photo" alt=""></template>
                        <template x-if="mediaType === 'video'"><video :src="gForm.photo" muted playsinline></video></template>
                        <span class="rj-guest-admin-current-hint">{{ __('Upload a new file to replace it') }}</span>
                    </div>

                    <template x-if="mediaType === 'image'">
                        <div>
                            <div class="rj-guest-admin-dropzone" @click="$refs.gImage.click()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                <span>{{ __('Click to upload image') }}</span>
                            </div>
                            <input type="file" name="media_file" x-ref="gImage" class="rj-guest-admin-hidden" accept="image/*" @change="previewImage($event.target)">
                        </div>
                    </template>

                    <template x-if="mediaType === 'video'">
                        <div class="rj-guest-admin-video-box">
                            <div class="rj-guest-admin-radio-row">
                                <label><input type="radio" name="media_source" value="upload" x-model="mediaSource"> {{ __('Upload') }}</label>
                                <label><input type="radio" name="media_source" value="youtube" x-model="mediaSource"> YouTube</label>
                                <label><input type="radio" name="media_source" value="vimeo" x-model="mediaSource"> Vimeo</label>
                                <label><input type="radio" name="media_source" value="direct" x-model="mediaSource"> {{ __('Direct URL') }}</label>
                            </div>
                            <template x-if="mediaSource === 'upload'">
                                <div>
                                    <div class="rj-guest-admin-dropzone" @click="$refs.gVideo.click()">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                        <span>{{ __('Click to upload video') }}</span>
                                    </div>
                                    <input type="file" name="media_file" x-ref="gVideo" class="rj-guest-admin-hidden" accept="video/*" @change="previewVideo($event.target)">
                                </div>
                            </template>
                            <template x-if="mediaSource !== 'upload'">
                                <div class="rj-guest-admin-field">
                                    <label x-text="mediaSource === 'youtube' ? 'YouTube URL' : mediaSource === 'vimeo' ? 'Vimeo URL' : '{{ __('Video URL') }}'"></label>
                                    <input type="url" name="media_url" placeholder="https://...">
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <div class="rj-guest-admin-form-actions">
                    <button type="button" @click="newGuest()" class="rj-guest-admin-btn" x-show="editingGuestId">{{ __('Cancel') }}</button>
                    <button type="submit" class="rj-guest-admin-btn rj-guest-admin-btn-primary">
                        <span x-text="editingGuestId ? '{{ __('Update Guest') }}' : '{{ __('Add Guest') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<style>
    .rj-guest-admin { padding: 24px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #1f2937; }
    .rj-guest-admin *, .rj-guest-admin *::before, .rj-guest-admin *::after { box-sizing: border-box; }

    .rj-guest-admin-h2 { font-size: 22px; font-weight: 700; margin: 0; }
    .rj-guest-admin-sub { font-size: 13px; color: #6b7280; margin: 4px 0 0; }
    .rj-guest-admin-header { margin-bottom: 20px; }

    .rj-guest-admin-alert { display: flex; align-items: center; gap: 10px; background: #ecfdf5; border-left: 4px solid #10b981; color: #065f46; padding: 12px 16px; border-radius: 0 8px 8px 0; margin-bottom: 20px; font-size: 14px; }
    .rj-guest-admin-alert svg { width: 18px; height: 18px; flex-shrink: 0; }
    .rj-guest-admin-alert-error { background: #fef2f2; border-left-color: #ef4444; color: #991b1b; }

    .rj-guest-admin-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .rj-guest-admin-grid { grid-template-columns: 1fr; } }

    .rj-guest-admin-panel { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; }
    .rj-guest-admin-form-panel { padding: 24px; }
    .rj-guest-admin-panel-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
    .rj-guest-admin-panel-head h3 { font-size: 15px; font-weight: 700; margin: 0; }

    .rj-guest-admin-list { display: flex; flex-direction: column; gap: 10px; max-height: 640px; overflow-y: auto; }

    .rj-guest-admin-item { display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #e5e7eb; border-radius: 10px; cursor: pointer; transition: border-color .2s, background .2s; }
    .rj-guest-admin-item:hover { border-color: #a5b4fc; background: #eef2ff; }
    .rj-guest-admin-item-active { border-color: #4f46e5 !important; background: #eef2ff !important; }

    .rj-guest-admin-thumb { width: 48px; height: 48px; border-radius: 10px; background: #f3f4f6; flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; color: #9ca3af; }
    .rj-guest-admin-thumb svg { width: 22px; height: 22px; }
    .rj-guest-admin-thumb img { width: 100%; height: 100%; object-fit: cover; }

    .rj-guest-admin-info { flex: 1; min-width: 0; }
    .rj-guest-admin-info h4 { font-size: 14px; font-weight: 600; margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .rj-guest-admin-name-row { display: flex; align-items: center; gap: 8px; }
    .rj-guest-admin-role { font-size: 12px; color: #6b7280; margin: 2px 0 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .rj-guest-admin-country { display: flex; align-items: center; gap: 5px; font-size: 11px; color: #9ca3af; margin-top: 4px; }
    .rj-guest-admin-flag-emoji { font-size: 14px; }
    .rj-guest-admin-flag-img { width: 16px; height: 12px; object-fit: cover; border-radius: 2px; }

    .rj-guest-admin-badge { font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 99px; flex-shrink: 0; }
    .rj-guest-admin-badge-on { background: #ecfdf5; color: #047857; }
    .rj-guest-admin-badge-off { background: #f3f4f6; color: #6b7280; }

    .rj-guest-admin-item-actions { display: flex; gap: 4px; }
    .rj-guest-admin-icon-btn { width: 32px; height: 32px; border: none; background: transparent; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #9ca3af; transition: all .2s; }
    .rj-guest-admin-icon-btn svg { width: 16px; height: 16px; }
    .rj-guest-admin-icon-btn:hover { background: #f3f4f6; color: #374151; }
    .rj-guest-admin-icon-danger:hover { background: #fef2f2; color: #ef4444; }

    .rj-guest-admin-empty { text-align: center; color: #9ca3af; font-size: 13px; padding: 32px 12px; }

    .rj-guest-admin-form-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #e5e7eb; }
    .rj-guest-admin-form-head h3 { font-size: 16px; font-weight: 700; margin: 0; }

    .rj-guest-admin-form { display: flex; flex-direction: column; gap: 14px; }
    .rj-guest-admin-field { display: flex; flex-direction: column; gap: 5px; }
    .rj-guest-admin-field label { font-size: 13px; font-weight: 600; color: #374151; }
    .rj-guest-admin-field small { font-size: 11px; color: #9ca3af; }
    .rj-guest-admin-req { color: #ef4444; }
    .rj-guest-admin-lang-label { font-weight: 400; color: #4f46e5; margin-left: 4px; }

    .rj-guest-admin-field input[type="text"], .rj-guest-admin-field input[type="number"], .rj-guest-admin-field input[type="url"],
    .rj-guest-admin-field textarea, .rj-guest-admin-field select {
        width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px;
        font-size: 13px; font-family: inherit; color: #1f2937; background: #fff;
        transition: border-color .2s, box-shadow .2s; outline: none;
    }
    .rj-guest-admin-field input:focus, .rj-guest-admin-field textarea:focus, .rj-guest-admin-field select:focus {
        border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, .12);
    }
    .rj-guest-admin-field textarea { resize: vertical; }
    .rj-guest-admin-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    @media (max-width: 640px) { .rj-guest-admin-field-row { grid-template-columns: 1fr; } }

    .rj-guest-admin-toggle { position: relative; display: inline-flex; cursor: pointer; align-self: flex-start; }
    .rj-guest-admin-toggle input[type="checkbox"] { position: absolute; opacity: 0; width: 0; height: 0; }
    .rj-guest-admin-toggle-track { position: relative; width: 44px; height: 24px; background: #d1d5db; border-radius: 99px; transition: background .25s; }
    .rj-guest-admin-toggle-track::after { content: ''; position: absolute; top: 2px; left: 2px; width: 20px; height: 20px; background: #fff; border-radius: 50%; box-shadow: 0 1px 3px rgba(0, 0, 0, .25); transition: transform .25s; }
    .rj-guest-admin-toggle input:checked + .rj-guest-admin-toggle-track { background: #4f46e5; }
    .rj-guest-admin-toggle input:checked + .rj-guest-admin-toggle-track::after { transform: translateX(20px); }

    .rj-guest-admin-lang-tabs { display: flex; gap: 4px; margin-bottom: 16px; border-bottom: 2px solid #e5e7eb; padding-bottom: 8px; }
    .rj-guest-admin-lang-btn { padding: 6px 14px; background: none; border: none; border-bottom: 2px solid transparent; margin-bottom: -10px; font-size: 13px; font-weight: 600; color: #6b7280; cursor: pointer; transition: all .2s; }
    .rj-guest-admin-lang-btn:hover { color: #374151; }
    .rj-guest-admin-lang-active { color: #4f46e5; border-bottom-color: #4f46e5; }

    .rj-guest-admin-media { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 12px; }
    .rj-guest-admin-media-label { font-size: 13px; font-weight: 600; color: #374151; }
    .rj-guest-admin-radio-row { display: flex; flex-wrap: wrap; gap: 14px; }
    .rj-guest-admin-radio-row label { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #374151; cursor: pointer; }
    .rj-guest-admin-radio-row input[type="radio"] { width: 15px; height: 15px; accent-color: #4f46e5; }

    .rj-guest-admin-dropzone { border: 2px dashed #d1d5db; border-radius: 10px; padding: 20px; text-align: center; cursor: pointer; color: #9ca3af; font-size: 13px; display: flex; flex-direction: column; align-items: center; gap: 6px; transition: all .2s; background: #fff; }
    .rj-guest-admin-dropzone:hover { border-color: #4f46e5; color: #4f46e5; background: #eef2ff; }
    .rj-guest-admin-dropzone svg { width: 26px; height: 26px; }
    .rj-guest-admin-hidden { display: none; }

    .rj-guest-admin-current { display: flex; align-items: center; gap: 10px; padding: 8px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; }
    .rj-guest-admin-current img, .rj-guest-admin-current video { width: 44px; height: 44px; object-fit: cover; border-radius: 6px; background: #000; }
    .rj-guest-admin-current-hint { font-size: 11px; color: #9ca3af; }

    .rj-guest-admin-form-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 14px; border-top: 1px solid #e5e7eb; }
    .rj-guest-admin-btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 8px; border: 1px solid #d1d5db; background: #fff; color: #374151; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s; }
    .rj-guest-admin-btn:hover { background: #f9fafb; }
    .rj-guest-admin-btn svg { width: 14px; height: 14px; }
    .rj-guest-admin-btn-primary { background: #4f46e5; border-color: #4f46e5; color: #fff; }
    .rj-guest-admin-btn-primary:hover { background: #4338ca; }

    @media (max-width: 640px) { .rj-guest-admin { padding: 14px; } }
</style>
@endsection