@extends('admin.layouts.app')

@section('title', 'Le Bistro Menu')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'items' }">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-4 flex-wrap">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Le Bistro Menu</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('Manage your restaurant menu, categories, and tags.') }}</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{ route('admin.le-bistro.menu.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-white text-sm font-semibold hover:opacity-90 transition shadow-md"
               style="background-color: #c9a961;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                {{ __('Add Dish') }}
            </a>
            <a href="{{ route('admin.le-bistro.categories.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-white text-sm font-semibold hover:opacity-90 transition shadow-md"
               style="background-color: #8b2635;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z"/></svg>
                {{ __('Add Group') }}
            </a>
            <a href="{{ route('admin.le-bistro.tags.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-white text-sm font-semibold hover:opacity-90 transition shadow-md"
               style="background-color: #7c3aed;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/></svg>
                {{ __('Add Label') }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded-r-lg flex items-center gap-3" role="alert">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 rounded-lg bg-[#c9a961]/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#c9a961]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $stats['items'] }}</div>
            <div class="text-xs text-gray-500 mt-1">{{ __('Menu Items') }}</div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 rounded-lg bg-[#8b2635]/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#8b2635]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $stats['categories'] }}</div>
            <div class="text-xs text-gray-500 mt-1">{{ __('Categories') }}</div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 rounded-lg bg-purple-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $stats['tags'] }}</div>
            <div class="text-xs text-gray-500 mt-1">{{ __('Tags') }}</div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 rounded-lg bg-green-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $stats['available'] }}</div>
            <div class="text-xs text-gray-500 mt-1">{{ __('Available') }}</div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-2">
                <div class="w-10 h-10 rounded-lg bg-amber-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $stats['featured'] }}</div>
            <div class="text-xs text-gray-500 mt-1">{{ __('Featured') }}</div>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-100">
        <div class="border-b border-gray-100 px-6">
            <nav class="flex gap-1 -mb-px">
                <button type="button" @click="activeTab = 'items'"
                        :class="activeTab === 'items' ? 'border-[#c9a961] text-[#c9a961]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="px-4 py-3 border-b-2 text-sm font-medium transition">
                    {{ __('Menu Items') }}
                </button>
                <button type="button" @click="activeTab = 'categories'"
                        :class="activeTab === 'categories' ? 'border-[#c9a961] text-[#c9a961]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="px-4 py-3 border-b-2 text-sm font-medium transition">
                    {{ __('Categories') }}
                </button>
                <button type="button" @click="activeTab = 'tags'"
                        :class="activeTab === 'tags' ? 'border-[#c9a961] text-[#c9a961]' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="px-4 py-3 border-b-2 text-sm font-medium transition">
                    {{ __('Tags') }}
                </button>
            </nav>
        </div>

        {{-- Items Tab --}}
        <div x-show="activeTab === 'items'" class="p-6">
            @if($recentItems->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">{{ __('No menu items yet') }}</h3>
                    <p class="text-gray-500 mb-6">{{ __('Get started by creating your first dish or drink.') }}</p>
                    <a href="{{ route('admin.le-bistro.menu.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#c9a961] text-white text-sm font-medium hover:bg-[#b89850] transition">
                        {{ __('Create First Item') }}
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($recentItems as $item)
                        <div class="flex items-center gap-4 p-4 border border-gray-100 rounded-lg hover:bg-gray-50 transition group">
                            @if($item->image)
                                <img src="{{ asset($item->image) }}" alt="" class="w-14 h-14 rounded-lg object-cover border border-gray-200">
                            @else
                                <div class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 flex-shrink-0">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/></svg>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <h4 class="text-sm font-semibold text-gray-900 truncate">{{ $item->name() }}</h4>
                                    @if($item->is_featured)
                                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 mt-1">
                                    @if($item->category)
                                        <span class="text-xs text-gray-500">{{ $item->category->name() }}</span>
                                        <span class="text-gray-300">·</span>
                                    @endif
                                    @if($item->calories)
                                        <span class="text-xs text-gray-500">{{ $item->calories }} kcal</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <div class="text-sm font-bold text-gray-900">${{ number_format($item->price, 2) }}</div>
                                @if($item->is_available)
                                    <span class="inline-flex items-center gap-1 mt-1 text-xs text-green-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> {{ __('Available') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 mt-1 text-xs text-gray-400">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> {{ __('Hidden') }}
                                    </span>
                                @endif
                            </div>
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition">
                                <a href="{{ route('admin.le-bistro.menu.edit', $item) }}" class="p-2 text-gray-400 hover:text-[#c9a961] hover:bg-[#c9a961]/10 rounded-lg transition" title="{{ __('Edit') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.le-bistro.menu.destroy', $item) }}" onsubmit="return confirm('{{ __('Are you sure you want to delete this item?') }}')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="{{ __('Delete') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('admin.le-bistro.menu.create') }}" class="text-sm text-[#c9a961] hover:text-[#8b2635] font-medium transition">
                        {{ __('Add More Items') }} →
                    </a>
                </div>
            @endif
        </div>

        {{-- Categories Tab --}}
        <div x-show="activeTab === 'categories'" class="p-6">
            @if($categories->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">{{ __('No categories yet') }}</h3>
                    <p class="text-gray-500 mb-6">{{ __('Create your first category to organize menu items.') }}</p>
                    <a href="{{ route('admin.le-bistro.categories.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#c9a961] text-white text-sm font-medium hover:bg-[#b89850] transition">
                        {{ __('Create First Category') }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($categories as $category)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition group">
                            <div class="flex items-start justify-between mb-3">
                                @if($category->icon)
                                    <img src="{{ asset($category->icon) }}" alt="" class="w-12 h-12 rounded-lg object-cover">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                    </div>
                                @endif
                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition">
                                    <a href="{{ route('admin.le-bistro.categories.edit', $category) }}" class="p-1.5 text-gray-400 hover:text-[#c9a961] hover:bg-[#c9a961]/10 rounded-lg transition" title="{{ __('Edit') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.le-bistro.categories.destroy', $category) }}" onsubmit="return confirm('{{ __('Are you sure you want to delete this category?') }}')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="{{ __('Delete') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <h3 class="text-base font-semibold text-gray-900 mb-1">{{ $category->name() }}</h3>
                            @if($category->description())
                                <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ $category->description() }}</p>
                            @endif
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500">
                                    {{ $category->items->count() }} {{ __('items') }}
                                </span>
                                @if($category->is_active)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-green-50 text-green-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> {{ __('Active') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-gray-50 text-gray-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> {{ __('Inactive') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('admin.le-bistro.categories.create') }}" class="text-sm text-[#c9a961] hover:text-[#8b2635] font-medium transition">
                        {{ __('Add More Categories') }} →
                    </a>
                </div>
            @endif
        </div>

        {{-- Tags Tab --}}
        <div x-show="activeTab === 'tags'" class="p-6">
            @if($tags->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">{{ __('No tags yet') }}</h3>
                    <p class="text-gray-500 mb-6">{{ __('Create tags to label your menu items.') }}</p>
                    <a href="{{ route('admin.le-bistro.tags.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-white text-sm font-medium hover:opacity-90 transition" style="background-color: #7c3aed;">
                        {{ __('Create First Tag') }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($tags as $tag)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition group">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    @if($tag->icon)
                                        <img src="{{ asset($tag->icon) }}" alt="" class="w-10 h-10 rounded-lg object-cover">
                                    @else
                                        <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-lg" style="background-color: {{ $tag->color }}">
                                            {{ strtoupper(substr($tag->name(), 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="text-base font-semibold text-gray-900">{{ $tag->name() }}</h3>
                                        <span class="text-xs text-gray-500">{{ $tag->slug }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition">
                                    <a href="{{ route('admin.le-bistro.tags.index') }}" onclick="setTimeout(() => { const btn = document.querySelector('button[onclick*=openEditModal]'); if(btn) btn.click(); }, 100);" class="p-1.5 text-gray-400 hover:text-[#c9a961] hover:bg-[#c9a961]/10 rounded-lg transition" title="{{ __('Edit') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.le-bistro.tags.destroy', $tag) }}" onsubmit="return confirm('{{ __('Are you sure you want to delete this tag?') }}')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="{{ __('Delete') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500">
                                    {{ $tag->items->count() }} {{ __('items') }}
                                </span>
                                @if($tag->is_active)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $tag->color }}"></span> {{ __('Active') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-gray-50 text-gray-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> {{ __('Inactive') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('admin.le-bistro.tags.index') }}" class="text-sm text-[#7c3aed] hover:opacity-80 font-medium transition">
                        {{ __('Manage All Tags') }} →
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Info Banner --}}
    <div class="bg-gradient-to-r from-[#c9a961] to-[#8b2635] rounded-lg p-6 text-white">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-lg bg-white/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/></svg>
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-bold mb-1">{{ __('Le Bistro Menu System') }}</h3>
                <p class="text-sm text-white/80 mb-3">{{ __('Create a beautiful, multi-language menu for your restaurant. Add dishes, organize by categories, and tag items with special labels like Halal, Vegan, or Spicy.') }}</p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.le-bistro.menu.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white text-[#8b2635] text-xs font-semibold hover:bg-white/90 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        {{ __('New Item') }}
                    </a>
                    <a href="{{ route('admin.le-bistro.categories.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/20 text-white text-xs font-semibold hover:bg-white/30 transition">
                        {{ __('Manage Categories') }}
                    </a>
                    <a href="{{ route('admin.le-bistro.tags.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/20 text-white text-xs font-semibold hover:bg-white/30 transition">
                        {{ __('Manage Tags') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection