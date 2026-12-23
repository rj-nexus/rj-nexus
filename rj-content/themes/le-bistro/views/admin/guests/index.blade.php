@extends('admin.layouts.app')

@section('title', __('Guests & Countries'))

@section('content')
<div class="p-6" x-data="{ activeTab: 'guests', editingGuestId: null, editingCountryId: null, mediaType: 'image', mediaSource: 'upload' }">

    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">{{ __('Guests & Countries') }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ __('Manage testimonials and country list') }}</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded-r-lg mb-6 flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Tabs --}}
    <div class="border-b border-gray-200 mb-6">
        <nav class="flex gap-1 -mb-px">
            <button type="button" @click="activeTab = 'guests'; editingGuestId = null; editingCountryId = null"
                    :class="activeTab === 'guests' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="px-4 py-3 border-b-2 text-sm font-medium transition">
                {{ __('Guests') }} ({{ $guests->count() }})
            </button>
            <button type="button" @click="activeTab = 'countries'; editingGuestId = null; editingCountryId = null"
                    :class="activeTab === 'countries' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="px-4 py-3 border-b-2 text-sm font-medium transition">
                {{ __('Countries') }} ({{ $countries->count() }})
            </button>
        </nav>
    </div>

    {{-- ========================================== --}}
    {{-- GUESTS TAB --}}
    {{-- ========================================== --}}
    <div x-show="activeTab === 'guests'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- Left: Guest List --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-gray-900">{{ __('Guests List') }}</h3>
                <button @click="editingGuestId = null; mediaType = 'image'; mediaSource = 'upload'" 
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Add Guest') }}
                </button>
            </div>

            <div class="space-y-3 max-h-[600px] overflow-y-auto">
                @forelse($guests as $guest)
                    <div class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition cursor-pointer"
                         :class="editingGuestId === {{ $guest->id }} ? 'border-indigo-500 bg-indigo-50' : ''"
                         @click="editingGuestId = {{ $guest->id }}; mediaType = '{{ str_ends_with($guest->photo ?? '', '.mp4') || str_contains($guest->photo ?? '', 'youtube') ? 'video' : 'image' }}'; mediaSource = 'upload'">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                            @if($guest->photo)
                                @if(str_ends_with($guest->photo, '.mp4') || str_contains($guest->photo, 'youtube') || str_contains($guest->photo, 'vimeo'))
                                    <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @else
                                    <img src="{{ str_starts_with($guest->photo, 'http') ? $guest->photo : asset($guest->photo) }}" alt="" class="w-full h-full object-cover">
                                @endif
                            @else
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="text-sm font-semibold text-gray-900 truncate">{{ $guest->name() }}</h4>
                                @if($guest->is_active)
                                    <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-xs font-medium">{{ __('Active') }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-medium">{{ __('Inactive') }}</span>
                                @endif
                            </div>
                            @if($guest->role())
                                <p class="text-xs text-gray-500 truncate">{{ $guest->role() }}</p>
                            @endif
                            @if($guest->country)
                                <div class="flex items-center gap-1 mt-1 text-xs text-gray-400">
                                    <span>{{ $guest->country->flag ?? '🌍' }}</span>
                                    <span>{{ $guest->country->name }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex-shrink-0" @click.stop>
                            <form method="POST" action="{{ route('admin.le-bistro.guests.destroy', $guest) }}" onsubmit="return confirm('{{ __('Delete this guest?') }}')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="{{ __('Delete') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500 text-sm">
                        {{ __('No guests yet. Add your first one!') }}
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right: Guest Form --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900" x-text="editingGuestId ? '{{ __('Edit Guest') }}' : '{{ __('Add New Guest') }}'"></h3>
                <button @click="editingGuestId = null" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition" x-show="editingGuestId">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="editingGuestId ? '{{ url('admin/le-bistro/guests') }}/' + editingGuestId : '{{ url('admin/le-bistro/guests') }}'" 
                  method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="editingGuestId">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Left: Info --}}
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Name') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm" value="{{ old('name') }}" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Role') }}</label>
                            <input type="text" name="role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm" value="{{ old('role') }}" placeholder="{{ __('e.g. Regular since 2019') }}">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Quote') }}</label>
                            <textarea name="quote" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm" placeholder="{{ __('Guest testimonial') }}">{{ old('quote') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Meta') }}</label>
                            <input type="text" name="meta" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm" value="{{ old('meta') }}" placeholder="{{ __('e.g. ☕ Every Tuesday') }}">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Country') }}</label>
                            <select name="country_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                                <option value="">{{ __('-- Select Country --') }}</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                        {{ $country->flag ?? '🌍' }} {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Sort Order') }}</label>
                                <input type="number" name="sort_order" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm" value="{{ old('sort_order', 0) }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Active') }}</label>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="sr-only peer">
                                    <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Right: Media --}}
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <label class="block text-sm font-medium text-gray-700 mb-3">{{ __('Media') }}</label>
                            
                            <div class="flex gap-4 mb-4">
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="media_type" value="image" x-model="mediaType" checked class="w-4 h-4 text-indigo-600">
                                    <span class="text-sm text-gray-700">{{ __('Image') }}</span>
                                </label>
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="media_type" value="video" x-model="mediaType" class="w-4 h-4 text-indigo-600">
                                    <span class="text-sm text-gray-700">{{ __('Video') }}</span>
                                </label>
                            </div>

                            <template x-if="mediaType === 'image'">
                                <div>
                                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition" @click="$refs.imageInput.click()">
                                        <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                        <span class="text-sm text-gray-500">{{ __('Click to upload image') }}</span>
                                    </div>
                                    <input type="file" name="media_file" x-ref="imageInput" class="hidden" accept="image/*">
                                </div>
                            </template>

                            <template x-if="mediaType === 'video'">
                                <div class="space-y-3">
                                    <div class="flex flex-wrap gap-3">
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="media_source" value="upload" x-model="mediaSource" class="w-4 h-4 text-indigo-600">
                                            <span class="text-sm text-gray-700">{{ __('Upload') }}</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="media_source" value="youtube" x-model="mediaSource" class="w-4 h-4 text-indigo-600">
                                            <span class="text-sm text-gray-700">{{ __('YouTube') }}</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="media_source" value="vimeo" x-model="mediaSource" class="w-4 h-4 text-indigo-600">
                                            <span class="text-sm text-gray-700">{{ __('Vimeo') }}</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="media_source" value="direct" x-model="mediaSource" class="w-4 h-4 text-indigo-600">
                                            <span class="text-sm text-gray-700">{{ __('Direct URL') }}</span>
                                        </label>
                                    </div>

                                    <template x-if="mediaSource === 'upload'">
                                        <div>
                                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition" @click="$refs.videoInput.click()">
                                                <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h1.5C5.496 19.5 6 18.996 6 18.375m-3.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-1.5A1.125 1.125 0 0118 18.375M20.625 4.5H3.375m17.25 0c.621 0 1.125.504 1.125 1.125M20.625 4.5h-1.5C18.504 4.5 18 5.004 18 5.625m3.75 0v1.5c0 .621-.504 1.125-1.125 1.125M3.375 4.5c-.621 0-1.125.504-1.125 1.125M3.375 4.5h1.5C5.496 4.5 6 5.004 6 5.625m-3.75 0v1.5c0 .621.504 1.125 1.125 1.125m0 0h1.5m-1.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m1.5-3.75C5.496 8.25 6 7.746 6 7.125v-1.5M4.875 8.25C5.496 8.25 6 8.754 6 9.375v1.5m0-5.25v5.25m0-5.25C6 5.004 6.504 4.5 7.125 4.5h9.75c.621 0 1.125.504 1.125 1.125m1.125 2.625h1.5m-1.5 0A1.125 1.125 0 0118 7.125v-1.5m1.125 2.625c-.621 0-1.125.504-1.125 1.125v1.5m2.625-2.625c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125M18 5.625v5.25M7.125 12h9.75m-9.75 0A1.125 1.125 0 016 10.875M7.125 12C6.504 12 6 12.504 6 13.125m0-2.25C6 11.496 5.496 12 4.875 12M18 10.875c0 .621-.504 1.125-1.125 1.125M18 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m-12 5.25v-5.25m0 5.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125m-12 0v-1.5c0-.621-.504-1.125-1.125-1.125M18 18.375v-5.25m0 5.25v-1.5c0-.621.504-1.125 1.125-1.125M18 13.125v1.5c0 .621.504 1.125 1.125 1.125M18 13.125c0-.621.504-1.125 1.125-1.125M6 13.125v1.5c0 .621-.504 1.125-1.125 1.125M6 13.125C6 12.504 5.496 12 4.875 12m-1.5 0h1.5m-1.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M19.125 12h1.5m0 0c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h1.5m14.25 0h1.5"/></svg>
                                                <span class="text-sm text-gray-500">{{ __('Click to upload video') }}</span>
                                            </div>
                                            <input type="file" name="media_file" x-ref="videoInput" class="hidden" accept="video/*">
                                        </div>
                                    </template>

                                    <template x-if="mediaSource !== 'upload'">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1" x-text="mediaSource === 'youtube' ? '{{ __('YouTube URL') }}' : mediaSource === 'vimeo' ? '{{ __('Vimeo URL') }}' : '{{ __('Video URL') }}'"></label>
                                            <input type="url" name="media_url" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm" :placeholder="mediaSource === 'youtube' ? 'https://youtube.com/watch?v=...' : mediaSource === 'vimeo' ? 'https://vimeo.com/...' : 'https://...'">
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="button" @click="editingGuestId = null" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition" x-show="editingGuestId">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                        <span x-text="editingGuestId ? '{{ __('Update Guest') }}' : '{{ __('Add Guest') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- COUNTRIES TAB --}}
    {{-- ========================================== --}}
    <div x-show="activeTab === 'countries'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- Left: Country List --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-gray-900">{{ __('Countries List') }}</h3>
                <button @click="editingCountryId = null" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Add Country') }}
                </button>
            </div>

            <div class="space-y-3 max-h-[600px] overflow-y-auto">
                @forelse($countries as $country)
                    <div class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition cursor-pointer"
                         :class="editingCountryId === {{ $country->id }} ? 'border-indigo-500 bg-indigo-50' : ''"
                         @click="editingCountryId = {{ $country->id }}">
                        <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0 text-2xl">
                            @if($country->flag && !str_starts_with($country->flag, 'images/') && File::exists(public_path($country->flag)))
                                <img src="{{ asset($country->flag) }}" alt="" class="w-8 h-8 object-contain">
                            @else
                                <span>{{ $country->flag ?? '🌍' }}</span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-semibold text-gray-900 truncate">{{ $country->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $country->guests->count() }} {{ __('guests') }}</p>
                        </div>
                        <div class="flex-shrink-0" @click.stop>
                            <form method="POST" action="{{ route('admin.le-bistro.countries.destroy', $country) }}" onsubmit="return confirm('{{ __('Delete this country? Guests will not be deleted.') }}')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="{{ __('Delete') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500 text-sm">
                        {{ __('No countries yet. Add your first one!') }}
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right: Country Form --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900" x-text="editingCountryId ? '{{ __('Edit Country') }}' : '{{ __('Add New Country') }}'"></h3>
                <button @click="editingCountryId = null" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition" x-show="editingCountryId">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="editingCountryId ? '{{ url('admin/le-bistro/countries') }}/' + editingCountryId : '{{ url('admin/le-bistro/countries') }}'" 
                  method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="editingCountryId">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Country Name') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm" value="{{ old('name') }}" required placeholder="{{ __('e.g. Azerbaijan, France, 日本') }}">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Flag Emoji') }}</label>
                        <input type="text" name="flag_emoji" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm" value="{{ old('flag_emoji') }}" placeholder="🇦🇿" maxlength="10">
                        <p class="text-xs text-gray-500 mt-1">{{ __('Paste an emoji or leave empty') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Or Upload Flag Image') }}</label>
                        <input type="file" name="flag_image" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/*">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Sort Order') }}</label>
                        <input type="number" name="sort_order" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm" value="{{ old('sort_order', 0) }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Active') }}</label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="sr-only peer">
                            <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="button" @click="editingCountryId = null" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition" x-show="editingCountryId">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                        <span x-text="editingCountryId ? '{{ __('Update Country') }}' : '{{ __('Add Country') }}'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection