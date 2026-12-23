@extends('admin.layouts.app')

@section('title', __('Guests'))

@section('content')
<div class="lb-guests-admin" x-data="{
    editingId: null,
    mediaType: 'image',
    mediaSource: 'upload',
    showForm: false,
    countrySearch: '',
    countries: @json($this->getCountry('AZ') ? [] : []),
    allCountries: @json(collect($this->countries)->map(fn($c) => $c['code'] . '|' . $c['flag'] . '|' . $c['name'])),
    filteredCountries: [],
    selectedCountry: null,

    init() {
        this.filteredCountries = this.allCountries;
    },

    filterCountries() {
        const search = this.countrySearch.toLowerCase();
        this.filteredCountries = this.allCountries.filter(c => {
            const [code, flag, name] = c.split('|');
            return name.toLowerCase().includes(search) || code.toLowerCase().includes(search);
        });
    },

    selectCountry(code) {
        const country = this.allCountries.find(c => c.startsWith(code + '|'));
        if (country) {
            const [c, flag, name] = country.split('|');
            this.selectedCountry = { code: c, flag, name };
            this.countrySearch = '';
        }
    },

    openCreate() {
        this.editingId = null;
        this.mediaType = 'image';
        this.mediaSource = 'upload';
        this.selectedCountry = null;
        this.showForm = true;
        this.$nextTick(() => {
            document.getElementById('lb-guest-form').reset();
            document.getElementById('lb-guest-preview').src = '';
            document.getElementById('lb-guest-preview').style.display = 'none';
        });
    },

    openEdit(guest) {
        this.editingId = guest.id;
        this.mediaType = guest.photo && (guest.photo.startsWith('http') || guest.photo.endsWith('.mp4')) ? 'video' : 'image';
        this.mediaSource = guest.photo && guest.photo.startsWith('http') ? 'direct' : 'upload';
        
        const country = this.allCountries.find(c => c.startsWith(guest.country_code + '|'));
        if (country) {
            const [c, flag, name] = country.split('|');
            this.selectedCountry = { code: c, flag, name };
        }

        this.showForm = true;
        this.$nextTick(() => {
            document.getElementById('guest-name').value = guest.translations[0]?.name || '';
            document.getElementById('guest-role').value = guest.translations[0]?.role || '';
            document.getElementById('guest-quote').value = guest.translations[0]?.quote || '';
            document.getElementById('guest-meta').value = guest.translations[0]?.meta || '';
            document.getElementById('guest-sort').value = guest.sort_order;
            document.getElementById('guest-active').checked = guest.is_active;

            const preview = document.getElementById('lb-guest-preview');
            if (guest.photo) {
                preview.src = guest.photo.startsWith('http') ? guest.photo : '{{ asset("") }}' + guest.photo;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        });
    },

    closeForm() {
        this.showForm = false;
    },

    previewFile(input) {
        const preview = document.getElementById('lb-guest-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    },

    getCountryFlag(code) {
        const country = this.allCountries.find(c => c.startsWith(code + '|'));
        return country ? country.split('|')[1] : '';
    }
}">

    <div class="lb-guests-header">
        <div>
            <h2 class="lb-guests-title">{{ __('Guests') }}</h2>
            <p class="lb-guests-subtitle">{{ __('Manage your guest testimonials') }}</p>
        </div>
        <button type="button" @click="openCreate()" class="lb-guests-btn-primary">
            <svg class="lb-guests-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            {{ __('Add Guest') }}
        </button>
    </div>

    @if(session('success'))
        <div class="lb-guests-alert lb-guests-alert-success">
            <svg class="lb-guests-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="lb-guests-layout">
        {{-- Sol: Siyahı --}}
        <div class="lb-guests-sidebar">
            <div class="lb-guests-list">
                @forelse($guests as $guest)
                    <div class="lb-guest-card" @click="openEdit(@json($guest))">
                        <div class="lb-guest-media">
                            @if($guest->photo)
                                @if(str_ends_with($guest->photo, '.mp4') || str_contains($guest->photo, 'youtube') || str_contains($guest->photo, 'vimeo'))
                                    <div class="lb-guest-video-icon">
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                @else
                                    <img src="{{ $guest->photo.startsWith('http') ? $guest->photo : asset($guest->photo) }}" alt="">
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
                            <div class="lb-guest-country">
                                <span class="lb-guest-flag">{{ $this->getCountry($guest->translations->first()?->locale ? 'AZ' : 'AZ')['flag'] ?? '🌍' }}</span>
                                <span class="lb-guest-country-name">{{ $guest->translations->first()?->meta ?? '' }}</span>
                            </div>
                        </div>
                        <div class="lb-guest-actions" @click.stop>
                            <button type="button" @click="openEdit(@json($guest))" class="lb-guest-action-btn lb-guest-action-edit" title="{{ __('Edit') }}">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <form method="POST" action="{{ route('admin.le-bistro.guests.destroy', $guest) }}" onsubmit="return confirm('{{ __('Are you sure?') }}')">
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
                        <svg class="lb-guests-empty-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                        <h3>{{ __('No guests yet') }}</h3>
                        <p>{{ __('Add your first guest testimonial') }}</p>
                        <button type="button" @click="openCreate()" class="lb-guests-btn-primary lb-guests-btn-small">
                            {{ __('Add Guest') }}
                        </button>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Sağ: Form --}}
        <div class="lb-guests-main" x-show="showForm" x-transition>
            <div class="lb-guests-form-container">
                <div class="lb-guests-form-header">
                    <h3 x-text="editingId ? '{{ __('Edit Guest') }}' : '{{ __('Add Guest') }}'"></h3>
                    <button type="button" @click="closeForm()" class="lb-guests-close-btn">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="editingId ? '/admin/le-bistro/guests/' + editingId : '/admin/le-bistro/guests'" method="POST" enctype="multipart/form-data" id="lb-guest-form" class="lb-guests-form">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="lb-guests-form-grid">
                        {{-- Sol: Məlumatlar --}}
                        <div class="lb-guests-form-left">
                            <div class="lb-guests-field">
                                <label class="lb-guests-label">{{ __('Name') }} <span class="lb-guests-required">*</span></label>
                                <input type="text" name="name" id="guest-name" class="lb-guests-input" required>
                            </div>

                            <div class="lb-guests-field">
                                <label class="lb-guests-label">{{ __('Role') }}</label>
                                <input type="text" name="role" id="guest-role" class="lb-guests-input" placeholder="{{ __('e.g. Regular since 2019') }}">
                            </div>

                            <div class="lb-guests-field">
                                <label class="lb-guests-label">{{ __('Quote') }}</label>
                                <textarea name="quote" id="guest-quote" class="lb-guests-textarea" rows="4" placeholder="{{ __('Guest testimonial') }}"></textarea>
                            </div>

                            <div class="lb-guests-field">
                                <label class="lb-guests-label">{{ __('Meta') }}</label>
                                <input type="text" name="meta" id="guest-meta" class="lb-guests-input" placeholder="{{ __('e.g. ☕ Every Tuesday') }}">
                            </div>

                            <div class="lb-guests-field">
                                <label class="lb-guests-label">{{ __('Country') }} <span class="lb-guests-required">*</span></label>
                                <div class="lb-guests-country-selector">
                                    <input type="hidden" name="country_code" :value="selectedCountry?.code || ''">
                                    <div class="lb-guests-country-search" x-show="!selectedCountry">
                                        <input type="text" x-model="countrySearch" @input="filterCountries()" class="lb-guests-input" placeholder="{{ __('Search country...') }}">
                                        <div class="lb-guests-country-dropdown" x-show="countrySearch && filteredCountries.length">
                                            <template x-for="country in filteredCountries.slice(0, 10)" :key="country">
                                                <div @click="selectCountry(country.split('|')[0])" class="lb-guests-country-option">
                                                    <span x-text="country.split('|')[1]"></span>
                                                    <span x-text="country.split('|')[2]"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                    <div x-show="selectedCountry" class="lb-guests-country-selected">
                                        <span class="lb-guests-flag-large" x-text="selectedCountry?.flag"></span>
                                        <span x-text="selectedCountry?.name"></span>
                                        <button type="button" @click="selectedCountry = null" class="lb-guests-country-remove">
                                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="lb-guests-field-row">
                                <div class="lb-guests-field">
                                    <label class="lb-guests-label">{{ __('Sort Order') }}</label>
                                    <input type="number" name="sort_order" id="guest-sort" class="lb-guests-input" value="0">
                                </div>

                                <div class="lb-guests-field">
                                    <label class="lb-guests-label">{{ __('Active') }}</label>
                                    <label class="lb-guests-toggle">
                                        <input type="hidden" name="is_active" value="0">
                                        <input type="checkbox" name="is_active" id="guest-active" value="1" checked class="lb-guests-checkbox">
                                        <span class="lb-guests-toggle-slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Sağ: Media --}}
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
                                            <img id="lb-guest-preview" src="" alt="" style="display: none;" class="lb-guests-preview">
                                            <div class="lb-guests-upload-placeholder" x-show="!$refs.imageInput?.files?.length && !document.getElementById('lb-guest-preview')?.src">
                                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                                <span>{{ __('Click to upload image') }}</span>
                                            </div>
                                        </div>
                                        <input type="file" name="media_file" x-ref="imageInput" class="lb-guests-file-input" accept="image/*" @change="previewFile($event.target)">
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
                                            <div class="lb-guests-field">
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
                        <button type="button" @click="closeForm()" class="lb-guests-btn-secondary">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="lb-guests-btn-primary">
                            <span x-text="editingId ? '{{ __('Update Guest') }}' : '{{ __('Add Guest') }}'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<style>
.lb-guests-admin {
    padding: 24px;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.lb-guests-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.lb-guests-title {
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
}

.lb-guests-subtitle {
    font-size: 14px;
    color: #6b7280;
    margin: 4px 0 0;
}

.lb-guests-btn-primary {
    background: #4f46e5;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background 0.2s;
}

.lb-guests-btn-primary:hover {
    background: #4338ca;
}

.lb-guests-btn-small {
    padding: 8px 16px;
    font-size: 13px;
}

.lb-guests-btn-secondary {
    background: white;
    color: #374151;
    padding: 10px 20px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}

.lb-guests-btn-secondary:hover {
    background: #f9fafb;
}

.lb-guests-icon {
    width: 16px;
    height: 16px;
}

.lb-guests-alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
}

.lb-guests-alert-success {
    background: #ecfdf5;
    color: #065f46;
    border-left: 4px solid #10b981;
}

.lb-guests-layout {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 24px;
}

.lb-guests-sidebar {
    background: white;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    padding: 20px;
    max-height: calc(100vh - 200px);
    overflow-y: auto;
}

.lb-guests-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.lb-guest-card {
    display: flex;
    gap: 12px;
    padding: 12px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
}

.lb-guest-card:hover {
    border-color: #4f46e5;
    box-shadow: 0 2px 8px rgba(79, 70, 229, 0.1);
}

.lb-guest-media {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
}

.lb-guest-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.lb-guest-video-icon {
    color: #4f46e5;
}

.lb-guest-video-icon svg {
    width: 24px;
    height: 24px;
}

.lb-guest-placeholder {
    color: #9ca3af;
}

.lb-guest-placeholder svg {
    width: 24px;
    height: 24px;
}

.lb-guest-info {
    flex: 1;
    min-width: 0;
}

.lb-guest-name-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 4px;
}

.lb-guest-name {
    font-size: 14px;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.lb-guest-badge {
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 12px;
    font-weight: 600;
    flex-shrink: 0;
}

.lb-guest-badge-active {
    background: #ecfdf5;
    color: #065f46;
}

.lb-guest-badge-inactive {
    background: #f3f4f6;
    color: #6b7280;
}

.lb-guest-role {
    font-size: 12px;
    color: #6b7280;
    margin: 0 0 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.lb-guest-country {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    color: #9ca3af;
}

.lb-guest-flag {
    font-size: 14px;
}

.lb-guest-actions {
    display: flex;
    gap: 4px;
    opacity: 0;
    transition: opacity 0.2s;
}

.lb-guest-card:hover .lb-guest-actions {
    opacity: 1;
}

.lb-guest-action-btn {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.lb-guest-action-btn svg {
    width: 14px;
    height: 14px;
}

.lb-guest-action-edit {
    background: #eef2ff;
    color: #4f46e5;
}

.lb-guest-action-edit:hover {
    background: #4f46e5;
    color: white;
}

.lb-guest-action-delete {
    background: #fef2f2;
    color: #ef4444;
}

.lb-guest-action-delete:hover {
    background: #ef4444;
    color: white;
}

.lb-guests-empty {
    text-align: center;
    padding: 40px 20px;
    color: #6b7280;
}

.lb-guests-empty-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 16px;
    color: #d1d5db;
}

.lb-guests-empty h3 {
    font-size: 16px;
    font-weight: 600;
    color: #374151;
    margin: 0 0 8px;
}

.lb-guests-empty p {
    font-size: 14px;
    margin: 0 0 20px;
}

.lb-guests-main {
    background: white;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    padding: 24px;
}

.lb-guests-form-container {
    max-width: 100%;
}

.lb-guests-form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e5e7eb;
}

.lb-guests-form-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
}

.lb-guests-close-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: none;
    background: #f3f4f6;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
}

.lb-guests-close-btn:hover {
    background: #e5e7eb;
}

.lb-guests-close-btn svg {
    width: 18px;
    height: 18px;
    color: #6b7280;
}

.lb-guests-form {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.lb-guests-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

.lb-guests-field {
    margin-bottom: 16px;
}

.lb-guests-field-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.lb-guests-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
}

.lb-guests-required {
    color: #ef4444;
}

.lb-guests-input,
.lb-guests-textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.2s;
    font-family: inherit;
}

.lb-guests-input:focus,
.lb-guests-textarea:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.lb-guests-textarea {
    resize: vertical;
    min-height: 80px;
}

.lb-guests-country-selector {
    position: relative;
}

.lb-guests-country-search {
    position: relative;
}

.lb-guests-country-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    margin-top: 4px;
    max-height: 200px;
    overflow-y: auto;
    z-index: 10;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.lb-guests-country-option {
    padding: 10px 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    transition: background 0.2s;
}

.lb-guests-country-option:hover {
    background: #f9fafb;
}

.lb-guests-country-selected {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    background: #f9fafb;
    border-radius: 8px;
    font-size: 14px;
}

.lb-guests-flag-large {
    font-size: 20px;
}

.lb-guests-country-remove {
    margin-left: auto;
    background: none;
    border: none;
    cursor: pointer;
    color: #6b7280;
    padding: 4px;
}

.lb-guests-country-remove svg {
    width: 16px;
    height: 16px;
}

.lb-guests-toggle {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 24px;
}

.lb-guests-checkbox {
    opacity: 0;
    width: 0;
    height: 0;
}

.lb-guests-toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #d1d5db;
    transition: 0.3s;
    border-radius: 24px;
}

.lb-guests-toggle-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}

.lb-guests-checkbox:checked + .lb-guests-toggle-slider {
    background-color: #4f46e5;
}

.lb-guests-checkbox:checked + .lb-guests-toggle-slider:before {
    transform: translateX(20px);
}

.lb-guests-media-section {
    background: #f9fafb;
    padding: 16px;
    border-radius: 8px;
}

.lb-guests-media-type,
.lb-guests-video-source {
    display: flex;
    gap: 12px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.lb-guests-radio {
    display: flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    font-size: 13px;
    color: #374151;
}

.lb-guests-radio input[type="radio"] {
    width: 16px;
    height: 16px;
    accent-color: #4f46e5;
}

.lb-guests-media-upload {
    margin-top: 12px;
}

.lb-guests-upload-area {
    border: 2px dashed #d1d5db;
    border-radius: 8px;
    padding: 24px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    background: white;
}

.lb-guests-upload-area:hover {
    border-color: #4f46e5;
    background: #f9fafb;
}

.lb-guests-upload-placeholder {
    color: #9ca3af;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    font-size: 13px;
}

.lb-guests-upload-placeholder svg {
    width: 32px;
    height: 32px;
}

.lb-guests-preview {
    max-width: 100%;
    max-height: 200px;
    border-radius: 8px;
}

.lb-guests-file-input {
    display: none;
}

.lb-guests-video-section {
    margin-top: 12px;
}

.lb-guests-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

@media (max-width: 1024px) {
    .lb-guests-layout {
        grid-template-columns: 1fr;
    }

    .lb-guests-sidebar {
        max-height: 400px;
    }

    .lb-guests-form-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 640px) {
    .lb-guests-admin {
        padding: 16px;
    }

    .lb-guests-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .lb-guests-field-row {
        grid-template-columns: 1fr;
    }

    .lb-guests-form-actions {
        flex-direction: column;
    }

    .lb-guests-btn-primary,
    .lb-guests-btn-secondary {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection