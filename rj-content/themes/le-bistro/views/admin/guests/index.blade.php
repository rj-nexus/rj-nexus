@extends('admin.layouts.app')

@section('title', __('Guests & Countries'))

@section('content')
@php
    $guestsData = $guests->map(fn ($g) => [
        'id' => $g->id,
        'name' => $g->name(),
        'role' => $g->role(),
        'quote' => $g->quote(),
        'meta' => $g->meta(),
        'country_id' => $g->country_id ?? '',
        'sort_order' => $g->sort_order,
        'is_active' => (bool) $g->is_active,
        'photo_raw' => $g->photo ?? '',
        'photo' => $g->photo ? (str_starts_with($g->photo, 'http') ? $g->photo : asset($g->photo)) : '',
    ])->values();

    $countriesData = $countries->map(fn ($c) => [
        'id' => $c->id,
        'name' => $c->name,
        'flag' => $c->flag ?? '',
        'flag_img' => $c->flag && (str_starts_with($c->flag, 'images/') || str_starts_with($c->flag, 'http'))
            ? (str_starts_with($c->flag, 'http') ? $c->flag : asset($c->flag))
            : '',
        'guests_count' => $c->guests->count(),
        'sort_order' => $c->sort_order,
        'is_active' => (bool) $c->is_active,
    ])->values();
@endphp

<div class="lb-gc" x-data="{
    activeTab: 'guests',
    editingGuestId: null,
    editingCountryId: null,
    mediaType: 'image',
    mediaSource: 'upload',
    guests: {{ Js::from($guestsData) }},
    countries: {{ Js::from($countriesData) }},
    gForm: {
        name: '{{ old('name') }}',
        role: '{{ old('role') }}',
        quote: '{{ old('quote') }}',
        meta: '{{ old('meta') }}',
        country_id: '{{ old('country_id') }}',
        sort_order: {{ old('sort_order', 0) }},
        is_active: {{ old('is_active', '1') == '1' ? 'true' : 'false' }},
        photo: ''
    },
    cForm: {
        name: '{{ old('name') }}',
        flag_emoji: '{{ old('flag_emoji') }}',
        flag_preview: '',
        sort_order: {{ old('sort_order', 0) }},
        is_active: {{ old('is_active', '1') == '1' ? 'true' : 'false' }}
    },

    previewImage(input, target) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => { this[target].photo = e.target.result; };
        reader.readAsDataURL(input.files[0]);
    },

    previewVideo(input) {
        if (!input.files || !input.files[0]) return;
        this.gForm.photo = URL.createObjectURL(input.files[0]);
    },

    previewFlag(input) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => { this.cForm.flag_preview = e.target.result; };
        reader.readAsDataURL(input.files[0]);
    },

    newGuest() {
        this.editingGuestId = null;
        this.mediaType = 'image';
        this.mediaSource = 'upload';
        this.gForm = { name: '', role: '', quote: '', meta: '', country_id: '', sort_order: 0, is_active: true, photo: '' };
    },
    openGuest(id) {
        const g = this.guests.find(x => x.id === id);
        if (!g) return;
        this.editingGuestId = id;
        this.gForm = {
            name: g.name, role: g.role, quote: g.quote, meta: g.meta,
            country_id: g.country_id, sort_order: g.sort_order,
            is_active: g.is_active, photo: g.photo
        };
        this.mediaType = (g.photo_raw.endsWith('.mp4') || g.photo_raw.includes('youtube') || g.photo_raw.includes('vimeo')) ? 'video' : 'image';
        this.mediaSource = 'upload';
    },
    newCountry() {
        this.editingCountryId = null;
        this.cForm = { name: '', flag_emoji: '', flag_preview: '', sort_order: 0, is_active: true };
    },
    openCountry(id) {
        const c = this.countries.find(x => x.id === id);
        if (!c) return;
        this.editingCountryId = id;
        this.cForm = {
            name: c.name,
            flag_emoji: c.flag_img ? '' : c.flag,
            flag_preview: c.flag_img,
            sort_order: c.sort_order,
            is_active: c.is_active
        };
    }
}">

    <div class="lb-gc-header">
        <div>
            <h2 class="lb-gc-h2">{{ __('Guests & Countries') }}</h2>
            <p class="lb-gc-sub">{{ __('Manage testimonials and country list') }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="lb-gc-alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="lb-gc-alert lb-gc-alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            {{ $errors->first() }}
        </div>
    @endif

    <div class="lb-gc-tabs">
        <button type="button" @click="activeTab = 'guests'" :class="activeTab === 'guests' ? 'lb-gc-tab-active' : ''" class="lb-gc-tab">
            {{ __('Guests') }} ({{ $guests->count() }})
        </button>
        <button type="button" @click="activeTab = 'countries'" :class="activeTab === 'countries' ? 'lb-gc-tab-active' : ''" class="lb-gc-tab">
            {{ __('Countries') }} ({{ $countries->count() }})
        </button>
    </div>

    {{-- ================= GUESTS ================= --}}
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

                <div class="lb-gc-field">
                    <label>{{ __('Name') }} <b class="lb-gc-req">*</b></label>
                    <input type="text" name="name" x-model="gForm.name" required>
                </div>
                <div class="lb-gc-field">
                    <label>{{ __('Role') }}</label>
                    <input type="text" name="role" x-model="gForm.role" placeholder="{{ __('e.g. Regular since 2019') }}">
                </div>
                <div class="lb-gc-field">
                    <label>{{ __('Quote') }}</label>
                    <textarea name="quote" rows="3" x-model="gForm.quote" placeholder="{{ __('Guest testimonial') }}"></textarea>
                </div>
                <div class="lb-gc-field">
                    <label>{{ __('Meta') }}</label>
                    <input type="text" name="meta" x-model="gForm.meta" placeholder="{{ __('e.g. ☕ Every Tuesday') }}">
                </div>
                <div class="lb-gc-field">
                    <label>{{ __('Country') }}</label>
                    <select name="country_id" x-model="gForm.country_id">
                        <option value="">{{ __('-- Select Country --') }}</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->flag_img ? '🖼' : ($country->flag ?: '🌍') }} {{ $country->name }}</option>
                        @endforeach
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

                <div class="lb-gc-media">
                    <label class="lb-gc-media-label">{{ __('Media') }}</label>

                    <div class="lb-gc-radio-row">
                        <label><input type="radio" name="media_type" value="image" x-model="mediaType"> {{ __('Image') }}</label>
                        <label><input type="radio" name="media_type" value="video" x-model="mediaType"> {{ __('Video') }}</label>
                    </div>

                    {{-- Preview --}}
                    <div class="lb-gc-current" x-show="gForm.photo && mediaSource === 'upload'">
                        <template x-if="mediaType === 'image'">
                            <img :src="gForm.photo" alt="">
                        </template>
                        <template x-if="mediaType === 'video'">
                            <video :src="gForm.photo" muted playsinline></video>
                        </template>
                        <span class="lb-gc-current-hint">{{ __('Upload a new file to replace it') }}</span>
                    </div>

                    <template x-if="mediaType === 'image'">
                        <div>
                            <div class="lb-gc-dropzone" @click="$refs.gImage.click()">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                <span>{{ __('Click to upload image') }}</span>
                            </div>
                            <input type="file" name="media_file" x-ref="gImage" class="lb-gc-hidden" accept="image/*" @change="previewImage($event.target, 'gForm')">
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

                <div class="lb-gc-form-actions">
                    <button type="button" @click="newGuest()" class="lb-gc-btn" x-show="editingGuestId">{{ __('Cancel') }}</button>
                    <button type="submit" class="lb-gc-btn lb-gc-btn-primary">
                        <span x-text="editingGuestId ? '{{ __('Update Guest') }}' : '{{ __('Add Guest') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= COUNTRIES ================= --}}
    <div x-show="activeTab === 'countries'" class="lb-gc-grid">

        <div class="lb-gc-panel">
            <div class="lb-gc-panel-head">
                <h3>{{ __('Countries List') }}</h3>
                <button type="button" @click="newCountry()" class="lb-gc-btn lb-gc-btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Add Country') }}
                </button>
            </div>

            <div class="lb-gc-list">
                @forelse($countries as $country)
                    <div class="lb-gc-item" :class="editingCountryId === {{ $country->id }} ? 'lb-gc-item-active' : ''" @click="openCountry({{ $country->id }})">
                        <div class="lb-gc-thumb lb-gc-thumb-flag">
                            @if($country->flag && (str_starts_with($country->flag, 'images/') || str_starts_with($country->flag, 'http')))
                                <img src="{{ str_starts_with($country->flag, 'http') ? $country->flag : asset($country->flag) }}" alt="">
                            @else
                                <span>{{ $country->flag ?: '🌍' }}</span>
                            @endif
                        </div>
                        <div class="lb-gc-info">
                            <h4>{{ $country->name }}</h4>
                            <p class="lb-gc-role">{{ $country->guests->count() }} {{ __('guests') }}</p>
                        </div>
                        <div class="lb-gc-item-actions" @click.stop>
                            <form method="POST" action="{{ route('admin.le-bistro.countries.destroy', $country) }}" onsubmit="return confirm('{{ __('Delete this country? Guests will not be deleted.') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="lb-gc-icon-btn lb-gc-icon-danger" title="{{ __('Delete') }}">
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

        <div class="lb-gc-panel lb-gc-form-panel">
            <div class="lb-gc-form-head">
                <h3 x-text="editingCountryId ? '{{ __('Edit Country') }}' : '{{ __('Add New Country') }}'"></h3>
                <button type="button" @click="newCountry()" class="lb-gc-icon-btn" x-show="editingCountryId">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="editingCountryId ? '{{ url('admin/le-bistro/countries') }}/' + editingCountryId : '{{ url('admin/le-bistro/countries') }}'"
                  method="POST" enctype="multipart/form-data" class="lb-gc-form">
                @csrf
                <template x-if="editingCountryId"><input type="hidden" name="_method" value="PUT"></template>

                <div class="lb-gc-field">
                    <label>{{ __('Country Name') }} <b class="lb-gc-req">*</b></label>
                    <input type="text" name="name" x-model="cForm.name" required placeholder="{{ __('e.g. Azerbaijan, France, 日本') }}">
                </div>

                <div class="lb-gc-field-row">
                    <div class="lb-gc-field">
                        <label>{{ __('Flag Emoji') }}</label>
                        <input type="text" name="flag_emoji" x-model="cForm.flag_emoji" placeholder="🇦🇿" maxlength="10">
                        <small>{{ __('Paste an emoji or leave empty') }}</small>
                    </div>
                    <div class="lb-gc-field">
                        <label>{{ __('Or Upload Flag Image') }}</label>
                        <input type="file" name="flag_image" accept="image/*" class="lb-gc-file" @change="previewFlag($event.target)">
                    </div>
                </div>

                {{-- Flag preview --}}
                <div class="lb-gc-current" x-show="cForm.flag_preview">
                    <img :src="cForm.flag_preview" alt="" style="width: 44px; height: 30px; object-fit: cover; border-radius: 4px;">
                    <span class="lb-gc-current-hint">{{ __('Uploaded flag preview') }}</span>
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
                        <span x-text="editingCountryId ? '{{ __('Update Country') }}' : '{{ __('Add Country') }}'"></span>
                    </button>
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

    .lb-gc-tabs { display: flex; gap: 4px; border-bottom: 2px solid #e5e7eb; margin-bottom: 24px; }
    .lb-gc-tab { padding: 12px 22px; background: none; border: none; border-bottom: 2px solid transparent; margin-bottom: -2px; font-size: 14px; font-weight: 600; color: #6b7280; cursor: pointer; transition: color .2s, border-color .2s; }
    .lb-gc-tab:hover { color: #374151; }
    .lb-gc-tab-active { color: #4f46e5; border-bottom-color: #4f46e5; }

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
    .lb-gc-thumb-flag { font-size: 26px; }
    .lb-gc-thumb-flag img { width: 32px; height: 32px; object-fit: contain; }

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
    .lb-gc-toggle input:focus-visible + .lb-gc-toggle-track { box-shadow: 0 0 0 3px rgba(79, 70, 229, .25); }

    .lb-gc-media { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 12px; }
    .lb-gc-media-label { font-size: 13px; font-weight: 600; color: #374151; }
    .lb-gc-radio-row { display: flex; flex-wrap: wrap; gap: 14px; }
    .lb-gc-radio-row label { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #374151; cursor: pointer; }
    .lb-gc-radio-row input[type="radio"] { width: 15px; height: 15px; accent-color: #4f46e5; }

    .lb-gc-dropzone { border: 2px dashed #d1d5db; border-radius: 10px; padding: 20px; text-align: center; cursor: pointer; color: #9ca3af; font-size: 13px; display: flex; flex-direction: column; align-items: center; gap: 6px; transition: all .2s; background: #fff; }
    .lb-gc-dropzone:hover { border-color: #4f46e5; color: #4f46e5; background: #eef2ff; }
    .lb-gc-dropzone svg { width: 26px; height: 26px; }
    .lb-gc-hidden { display: none; }
    .lb-gc-file { font-size: 12px; }

    .lb-gc-current { display: flex; align-items: center; gap: 10px; padding: 8px; background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; }
    .lb-gc-current img, .lb-gc-current video { width: 44px; height: 44px; object-fit: cover; border-radius: 6px; background: #000; }
    .lb-gc-current-hint { font-size: 11px; color: #9ca3af; }

    .lb-gc-form-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 14px; border-top: 1px solid #e5e7eb; }
    .lb-gc-btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 8px; border: 1px solid #d1d5db; background: #fff; color: #374151; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s; }
    .lb-gc-btn:hover { background: #f9fafb; }
    .lb-gc-btn svg { width: 14px; height: 14px; }
    .lb-gc-btn-primary { background: #4f46e5; border-color: #4f46e5; color: #fff; }
    .lb-gc-btn-primary:hover { background: #4338ca; }

    @media (max-width: 640px) { .lb-gc { padding: 14px; } }
</style>
@endsection