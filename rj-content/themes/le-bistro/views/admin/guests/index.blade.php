@extends('admin.layouts.app')

@section('title', __('Guests & Countries'))

@section('content')
<div class="lb-guests-admin" x-data="{ activeTab: 'guests', editingGuestId: null, editingCountryId: null, mediaType: 'image', mediaSource: 'upload' }">

    {{-- Header --}}
    <div class="lb-guests-header">
        <div>
            <h2 class="lb-guests-title">{{ __('Guests & Countries') }}</h2>
            <p class="lb-guests-subtitle">{{ __('Manage testimonials and country list') }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="lb-guests-alert lb-guests-alert-success">
            <svg class="lb-guests-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabs --}}
    <div class="lb-guests-tabs">
        <button @click="activeTab = 'guests'; editingGuestId = null; editingCountryId = null" 
                :class="activeTab === 'guests' ? 'lb-tab-active' : ''" class="lb-tab-btn">
            {{ __('Guests') }} ({{ $guests->count() }})
        </button>
        <button @click="activeTab = 'countries'; editingGuestId = null; editingCountryId = null" 
                :class="activeTab === 'countries' ? 'lb-tab-active' : ''" class="lb-tab-btn">
            {{ __('Countries') }} ({{ $countries->count() }})
        </button>
    </div>

    {{-- ========================================== --}}
    {{-- GUESTS TAB --}}
    {{-- ========================================== --}}
    <div x-show="activeTab === 'guests'" class="lb-guests-layout">
        
        {{-- Left: Guest List --}}
        <div class="lb-guests-sidebar">
            <div class="lb-guests-list-header">
                <h3>{{ __('Guests List') }}</h3>
                <button @click="editingGuestId = null; mediaType = 'image'; mediaSource = 'upload'" class="lb-guests-btn-primary lb-guests-btn-small">
                    + {{ __('Add Guest') }}
                </button>
            </div>

            <div class="lb-guests-list">
                @forelse($guests as $guest)
                    <div class="lb-guest-card" :class="editingGuestId === {{ $guest->id }} ? 'lb-guest-card-active' : ''" @click="editingGuestId = {{ $guest->id }}; mediaType = '{{ str_ends_with($guest->photo ?? '', '.mp4') || str_contains($guest->photo ?? '', 'youtube') ? 'video' : 'image' }}'; mediaSource = 'upload'">
                        <div class="lb-guest-media">
                            @if($guest->photo)
                                @if(str_ends_with($guest->photo, '.mp4') || str_contains($guest->photo, 'youtube') || str_contains($guest->photo, 'vimeo'))
                                    <div class="lb-guest-video-icon">
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                @else
                                    <img src="{{ $this->isExternalUrl($guest->photo) ? $guest->photo : asset($guest->photo) }}" alt="">
                                @endif
                            @else
                                <div class="lb-guest-placeholder">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="lb-guest-info">
                            <div class="lb-guest-name-row">
                                <h4 class="lb-guest-name">{{ $guest->name() }}</h4>
                                @if($guest->is_active)
                                    <span class="lb-guest-badge lb-guest-badge-active">{{ __('Active') }}</span>
                                @else
                                    <span class="lb-guest-badge lb-guest-badge-inactive">{{ __('Inactive') }}</span>
                                @endif
                            </div>
                            @if($guest->role())
                                <p class="lb-guest-role">{{ $guest->role() }}</p>
                            @endif
                            @if($guest->country)
                                <div class="lb-guest-country">
                                    <span class="lb-guest-flag">{{ $guest->country->flag ?? '🌍' }}</span>
                                    <span class="lb-guest-country-name">{{ $guest->country->name }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="lb-guest-actions" @click.stop>
                            <form method="POST" action="{{ route('admin.le-bistro.guests.destroy', $guest) }}" onsubmit="return confirm('{{ __('Delete this guest?') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="lb-guest-action-btn lb-guest-action-delete" title="{{ __('Delete') }}">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="lb-guests-empty">
                        <p>{{ __('No guests yet. Add your first one!') }}</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right: Guest Form --}}
        <div class="lb-guests-main">
            <div class="lb-guests-form-container">
                <div class="lb-guests-form-header">
                    <h3 x-text="editingGuestId ? '{{ __('Edit Guest') }}' : '{{ __('Add New Guest') }}'"></h3>
                    <button @click="editingGuestId = null" class="lb-guests-close-btn" x-show="editingGuestId">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="editingGuestId ? '{{ route('admin.le-bistro.guests.update', ':id') }}'.replace(':id', editingGuestId) : '{{ route('admin.le-bistro.guests.store') }}'" 
                      method="POST" enctype="multipart/form-data" class="lb-guests-form">
                    @csrf
                    <template x-if="editingGuestId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="lb-guests-form-grid">
                        {{-- Left: Info --}}
                        <div class="lb-guests-form-left">
                            <div class="lb-guests-field">
                                <label class="lb-guests-label">{{ __('Name') }} <span class="lb-guests-required">*</span></label>
                                <input type="text" name="name" class="lb-guests-input" value="{{ old('name') }}" required>
                            </div>

                            <div class="lb-guests-field">
                                <label class="lb-guests-label">{{ __('Role') }}</label>
                                <input type="text" name="role" class="lb-guests-input" value="{{ old('role') }}" placeholder="{{ __('e.g. Regular since 2019') }}">
                            </div>

                            <div class="lb-guests-field">
                                <label class="lb-guests-label">{{ __('Quote') }}</label>
                                <textarea name="quote" class="lb-guests-textarea" rows="3" placeholder="{{ __('Guest testimonial') }}">{{ old('quote') }}</textarea>
                            </div>

                            <div class="lb-guests-field">
                                <label class="lb-guests-label">{{ __('Meta') }}</label>
                                <input type="text" name="meta" class="lb-guests-input" value="{{ old('meta') }}" placeholder="{{ __('e.g. ☕ Every Tuesday') }}">
                            </div>

                            <div class="lb-guests-field">
                                <label class="lb-guests-label">{{ __('Country') }}</label>
                                <select name="country_id" class="lb-guests-input">
                                    <option value="">{{ __('-- Select Country --') }}</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                            {{ $country->flag ?? '🌍' }} {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="lb-guests-field-row">
                                <div class="lb-guests-field">
                                    <label class="lb-guests-label">{{ __('Sort Order') }}</label>
                                    <input type="number" name="sort_order" class="lb-guests-input" value="{{ old('sort_order', 0) }}">
                                </div>
                                <div class="lb-guests-field">
                                    <label class="lb-guests-label">{{ __('Active') }}</label>
                                    <label class="lb-guests-toggle">
                                        <input type="hidden" name="is_active" value="0">
                                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="lb-guests-checkbox">
                                        <span class="lb-guests-toggle-slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Right: Media --}}
                        <div class="lb-guests-form-right">
                            <div class="lb-guests-media-section">
                                <label class="lb-guests-label">{{ __('Media') }}</label>
                                
                                <div class="lb-guests-media-type">
                                    <label class="lb-guests-radio">
                                        <input type="radio" name="media_type" value="image" x-model="mediaType" checked>
                                        <span>{{ __('Image') }}</span>
                                    </label>
                                    <label class="lb-guests-radio">
                                        <input type="radio" name="media_type" value="video" x-model="mediaType">
                                        <span>{{ __('Video') }}</span>
                                    </label>
                                </div>

                                <template x-if="mediaType === 'image'">
                                    <div class="lb-guests-media-upload">
                                        <div class="lb-guests-upload-area" @click="$refs.imageInput.click()">
                                            <div class="lb-guests-upload-placeholder">
                                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                                <span>{{ __('Click to upload image') }}</span>
                                            </div>
                                        </div>
                                        <input type="file" name="media_file" x-ref="imageInput" class="lb-guests-file-input" accept="image/*" @change="console.log('Image selected')">
                                    </div>
                                </template>

                                <template x-if="mediaType === 'video'">
                                    <div class="lb-guests-video-section">
                                        <div class="lb-guests-video-source">
                                            <label class="lb-guests-radio">
                                                <input type="radio" name="media_source" value="upload" x-model="mediaSource">
                                                <span>{{ __('Upload') }}</span>
                                            </label>
                                            <label class="lb-guests-radio">
                                                <input type="radio" name="media_source" value="youtube" x-model="mediaSource">
                                                <span>{{ __('YouTube') }}</span>
                                            </label>
                                            <label class="lb-guests-radio">
                                                <input type="radio" name="media_source" value="vimeo" x-model="mediaSource">
                                                <span>{{ __('Vimeo') }}</span>
                                            </label>
                                            <label class="lb-guests-radio">
                                                <input type="radio" name="media_source" value="direct" x-model="mediaSource">
                                                <span>{{ __('Direct URL') }}</span>
                                            </label>
                                        </div>

                                        <template x-if="mediaSource === 'upload'">
                                            <div class="lb-guests-media-upload">
                                                <div class="lb-guests-upload-area" @click="$refs.videoInput.click()">
                                                    <div class="lb-guests-upload-placeholder">
                                                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h1.5C5.496 19.5 6 18.996 6 18.375m-3.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-1.5A1.125 1.125 0 0118 18.375M20.625 4.5H3.375m17.25 0c.621 0 1.125.504 1.125 1.125M20.625 4.5h-1.5C18.504 4.5 18 5.004 18 5.625m3.75 0v1.5c0 .621-.504 1.125-1.125 1.125M3.375 4.5c-.621 0-1.125.504-1.125 1.125M3.375 4.5h1.5C5.496 4.5 6 5.004 6 5.625m-3.75 0v1.5c0 .621.504 1.125 1.125 1.125m0 0h1.5m-1.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m1.5-3.75C5.496 8.25 6 7.746 6 7.125v-1.5M4.875 8.25C5.496 8.25 6 8.754 6 9.375v1.5m0-5.25v5.25m0-5.25C6 5.004 6.504 4.5 7.125 4.5h9.75c.621 0 1.125.504 1.125 1.125m1.125 2.625h1.5m-1.5 0A1.125 1.125 0 0118 7.125v-1.5m1.125 2.625c-.621 0-1.125.504-1.125 1.125v1.5m2.625-2.625c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125M18 5.625v5.25M7.125 12h9.75m-9.75 0A1.125 1.125 0 016 10.875M7.125 12C6.504 12 6 12.504 6 13.125m0-2.25C6 11.496 5.496 12 4.875 12M18 10.875c0 .621-.504 1.125-1.125 1.125M18 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m-12 5.25v-5.25m0 5.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125m-12 0v-1.5c0-.621-.504-1.125-1.125-1.125M18 18.375v-5.25m0 5.25v-1.5c0-.621.504-1.125 1.125-1.125M18 13.125v1.5c0 .621.504 1.125 1.125 1.125M18 13.125c0-.621.504-1.125 1.125-1.125M6 13.125v1.5c0 .621-.504 1.125-1.125 1.125M6 13.125C6 12.504 5.496 12 4.875 12m-1.5 0h1.5m-1.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M19.125 12h1.5m0 0c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h1.5m14.25 0h1.5"/></svg>
                                                        <span>{{ __('Click to upload video') }}</span>
                                                    </div>
                                                </div>
                                                <input type="file" name="media_file" x-ref="videoInput" class="lb-guests-file-input" accept="video/*">
                                            </div>
                                        </template>

                                        <template x-if="mediaSource !== 'upload'">
                                            <div class="lb-guests-field" style="margin-top: 12px;">
                                                <label class="lb-guests-label" x-text="mediaSource === 'youtube' ? '{{ __('YouTube URL') }}' : mediaSource === 'vimeo' ? '{{ __('Vimeo URL') }}' : '{{ __('Video URL') }}'"></label>
                                                <input type="url" name="media_url" class="lb-guests-input" :placeholder="mediaSource === 'youtube' ? 'https://youtube.com/watch?v=...' : mediaSource === 'vimeo' ? 'https://vimeo.com/...' : 'https://...'">
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="lb-guests-form-actions">
                        <button type="button" @click="editingGuestId = null" class="lb-guests-btn-secondary" x-show="editingGuestId">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="lb-guests-btn-primary">
                            <span x-text="editingGuestId ? '{{ __('Update Guest') }}' : '{{ __('Add Guest') }}'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- COUNTRIES TAB --}}
    {{-- ========================================== --}}
    <div x-show="activeTab === 'countries'" class="lb-countries-layout">
        
        {{-- Left: Country List --}}
        <div class="lb-guests-sidebar">
            <div class="lb-guests-list-header">
                <h3>{{ __('Countries List') }}</h3>
                <button @click="editingCountryId = null" class="lb-guests-btn-primary lb-guests-btn-small">
                    + {{ __('Add Country') }}
                </button>
            </div>

            <div class="lb-guests-list">
                @forelse($countries as $country)
                    <div class="lb-guest-card" :class="editingCountryId === {{ $country->id }} ? 'lb-guest-card-active' : ''" @click="editingCountryId = {{ $country->id }}">
                        <div class="lb-guest-media" style="font-size: 24px; display: flex; align-items: center; justify-content: center;">
                            @if($country->flag && !$this->isExternalUrl($country->flag) && File::exists(public_path($country->flag)))
                                <img src="{{ asset($country->flag) }}" alt="" style="width: 32px; height: 32px; object-fit: contain;">
                            @else
                                <span>{{ $country->flag ?? '🌍' }}</span>
                            @endif
                        </div>
                        <div class="lb-guest-info">
                            <h4 class="lb-guest-name">{{ $country->name }}</h4>
                            <p class="lb-guest-role">{{ $country->guests->count() }} {{ __('guests') }}</p>
                        </div>
                        <div class="lb-guest-actions" @click.stop>
                            <form method="POST" action="{{ route('admin.le-bistro.countries.destroy', $country) }}" onsubmit="return confirm('{{ __('Delete this country? Guests will not be deleted.') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="lb-guest-action-btn lb-guest-action-delete" title="{{ __('Delete') }}">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="lb-guests-empty">
                        <p>{{ __('No countries yet. Add your first one!') }}</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right: Country Form --}}
        <div class="lb-guests-main">
            <div class="lb-guests-form-container">
                <div class="lb-guests-form-header">
                    <h3 x-text="editingCountryId ? '{{ __('Edit Country') }}' : '{{ __('Add New Country') }}'"></h3>
                    <button @click="editingCountryId = null" class="lb-guests-close-btn" x-show="editingCountryId">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="editingCountryId ? '{{ route('admin.le-bistro.countries.update', ':id') }}'.replace(':id', editingCountryId) : '{{ route('admin.le-bistro.countries.store') }}'" 
                      method="POST" enctype="multipart/form-data" class="lb-guests-form">
                    @csrf
                    <template x-if="editingCountryId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="lb-guests-field">
                        <label class="lb-guests-label">{{ __('Country Name') }} <span class="lb-guests-required">*</span></label>
                        <input type="text" name="name" class="lb-guests-input" value="{{ old('name') }}" required placeholder="{{ __('e.g. Azerbaijan, France, 日本') }}">
                    </div>

                    <div class="lb-guests-field-row">
                        <div class="lb-guests-field">
                            <label class="lb-guests-label">{{ __('Flag Emoji') }}</label>
                            <input type="text" name="flag_emoji" class="lb-guests-input" value="{{ old('flag_emoji') }}" placeholder="🇦🇿" maxlength="10">
                            <small style="color: #6b7280; font-size: 12px;">{{ __('Paste an emoji or leave empty') }}</small>
                        </div>
                        <div class="lb-guests-field">
                            <label class="lb-guests-label">{{ __('Or Upload Flag Image') }}</label>
                            <input type="file" name="flag_image" class="lb-guests-file-input" id="flag-upload" accept="image/*">
                            <label for="flag-upload" class="lb-guests-btn-secondary" style="display: inline-block; margin-top: 6px; cursor: pointer;">
                                {{ __('Choose File') }}
                            </label>
                        </div>
                    </div>

                    <div class="lb-guests-field-row">
                        <div class="lb-guests-field">
                            <label class="lb-guests-label">{{ __('Sort Order') }}</label>
                            <input type="number" name="sort_order" class="lb-guests-input" value="{{ old('sort_order', 0) }}">
                        </div>
                        <div class="lb-guests-field">
                            <label class="lb-guests-label">{{ __('Active') }}</label>
                            <label class="lb-guests-toggle">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="lb-guests-checkbox">
                                <span class="lb-guests-toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="lb-guests-form-actions">
                        <button type="button" @click="editingCountryId = null" class="lb-guests-btn-secondary" x-show="editingCountryId">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="lb-guests-btn-primary">
                            <span x-text="editingCountryId ? '{{ __('Update Country') }}' : '{{ __('Add Country') }}'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<style>
/* (Əvvəlki CSS-i olduğu kimi saxla, yalnız bunları əlavə et) */
.lb-guests-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 24px;
    border-bottom: 2px solid #e5e7eb;
}
.lb-tab-btn {
    padding: 12px 24px;
    background: none;
    border: none;
    font-size: 15px;
    font-weight: 600;
    color: #6b7280;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
    transition: all 0.2s;
}
.lb-tab-btn:hover {
    color: #4f46e5;
}
.lb-tab-active {
    color: #4f46e5;
    border-bottom-color: #4f46e5;
}
.lb-guests-list-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}
.lb-guests-list-header h3 {
    font-size: 16px;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
}
.lb-guest-card-active {
    border-color: #4f46e5 !important;
    background: #eef2ff;
}
.lb-countries-layout {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 24px;
}
@media (max-width: 1024px) {
    .lb-countries-layout {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection