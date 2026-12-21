@extends('admin.layouts.app')

@section('title', __('Menu Tags'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between gap-4 flex-wrap">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Menu Tags') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('Create tags to highlight special items (Halal, Spicy, Vegan, etc.).') }}</p>
        </div>
        <a href="{{ route('admin.le-bistro.tags.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-[#c9a961] to-[#8b2635] text-white text-sm font-medium hover:opacity-90 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            {{ __('Add New Tag') }}
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded-r-lg flex items-center gap-3" role="alert">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
        @if($tags->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
                <h3 class="text-lg font-medium text-gray-900 mb-1">{{ __('No tags yet') }}</h3>
                <p class="text-gray-500 mb-6">{{ __('Create tags to label your menu items.') }}</p>
                <a href="{{ route('admin.le-bistro.tags.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#c9a961] text-white text-sm font-medium hover:bg-[#b89850] transition">
                    {{ __('Create First Tag') }}
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-6">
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
                                <a href="{{ route('admin.le-bistro.tags.edit', $tag) }}" class="p-1.5 text-gray-400 hover:text-[#c9a961] hover:bg-[#c9a961]/10 rounded-lg transition" title="{{ __('Edit') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.le-bistro.tags.destroy', $tag) }}" onsubmit="return confirm('{{ __('Are you sure?') }}')">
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
                                {{ $tag->items_count ?? $tag->items->count() }} {{ __('items') }}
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
        @endif
    </div>
</div>
@endsection