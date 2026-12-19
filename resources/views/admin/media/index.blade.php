@extends('admin.layouts.app')

@section('title', __('Media Library'))

@section('content')
<div class="space-y-4 sm:space-y-6" x-data="mediaLibrary()">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div class="min-w-0">
            <h2 class="text-base font-semibold text-gray-900">{{ __('Media Library') }}</h2>
            <p class="text-sm text-gray-500 mt-1 leading-relaxed">
                {{ __('Total') }}: <strong>{{ number_format($stats['total']) }}</strong> ·
                {{ __('Images') }}: <strong>{{ number_format($stats['images']) }}</strong> ·
                {{ __('Size') }}: <strong>{{ number_format($stats['size'] / 1048576, 2) }} MB</strong>
            </p>
        </div>

        <div class="grid grid-cols-2 sm:flex sm:items-center gap-2">
            <a href="{{ route('admin.media.cleanup') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-lg border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                {{ __('Cleanup') }}
            </a>

            <a href="{{ route('admin.media.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                {{ __('Upload New') }}
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">

        <div class="px-3 sm:px-4 py-3 border-b border-gray-100 flex flex-col md:flex-row md:items-center gap-3">
            <form method="GET" action="{{ route('admin.media.index') }}" class="flex items-center gap-2 flex-1 min-w-0">
                @if (request('type'))
                    <input type="hidden" name="type" value="{{ request('type') }}">
                @endif
                <div class="relative flex-1 min-w-0">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" name="search" value="{{ request('search') }}"
                           placeholder="{{ __('Search by name, title or alt text...') }}"
                           enterkeyhint="search"
                           class="w-full pl-10 pr-3 py-2.5 sm:py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
                </div>
                <button type="submit" class="inline-flex items-center px-3 py-2.5 sm:py-2 rounded-lg bg-gray-900 text-white text-sm font-medium hover:bg-gray-800 transition flex-shrink-0">
                    {{ __('Search') }}
                </button>
            </form>

            <div class="flex items-center gap-1.5 overflow-x-auto -mx-3 px-3 sm:mx-0 sm:px-0 pb-0.5"
                 style="scrollbar-width: none; -ms-overflow-style: none; -webkit-overflow-scrolling: touch;">
                @php
                    $types = [
                        '' => __('All'),
                        'image' => __('Images'),
                        'video' => __('Videos'),
                        'audio' => __('Audio'),
                        'document' => __('Documents'),
                    ];
                @endphp
                @foreach ($types as $key => $label)
                    <a href="{{ route('admin.media.index', array_filter(['type' => $key, 'search' => request('search')])) }}"
                       class="px-3 py-2 sm:py-1.5 rounded-lg text-xs font-medium transition whitespace-nowrap flex-shrink-0 {{ request('type', '') === $key ? 'bg-rj-purple text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <form method="POST" action="{{ route('admin.media.bulk-delete') }}" id="bulkForm">
            @csrf

            <div x-show="selected.length > 0" x-cloak
                 class="sticky top-0 z-20 px-3 sm:px-4 py-2.5 bg-rj-purple/10 backdrop-blur border-b border-rj-purple/20 flex items-center justify-between gap-3">
                <span class="text-sm text-gray-700">
                    <strong x-text="selected.length"></strong> {{ __('item(s) selected') }}
                </span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="selected = []"
                            class="px-3 py-2 sm:py-1.5 rounded-lg text-xs font-medium text-gray-600 hover:text-gray-900 transition">
                        {{ __('Clear') }}
                    </button>
                    <button type="button" @click="confirmBulkDelete()"
                            class="inline-flex items-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-lg bg-red-600 text-white text-xs font-medium hover:bg-red-700 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                        {{ __('Delete Selected') }}
                    </button>
                </div>
            </div>

            @if ($media->isEmpty())
                <div class="p-10 sm:p-16 text-center">
                    <svg class="w-14 h-14 sm:w-16 sm:h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p class="mt-4 text-sm text-gray-500">{{ __('No media files yet.') }}</p>
                    <a href="{{ route('admin.media.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        {{ __('Upload First File') }}
                    </a>
                </div>
            @else
                <div class="p-3 sm:p-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2.5 sm:gap-3">
                    @foreach ($media as $item)
                        <div class="group relative rounded-lg overflow-hidden border border-gray-200 hover:border-rj-purple transition cursor-pointer bg-white flex flex-col"
                             @click="toggle({{ $item->id }})"
                             :class="selected.includes({{ $item->id }}) ? 'ring-2 ring-rj-purple border-rj-purple' : ''">

                            <input type="checkbox" name="ids[]" value="{{ $item->id }}"
                                   x-model.number="selected"
                                   @click.stop
                                   aria-label="{{ __('Select') }} {{ $item->original_name }}"
                                   class="absolute top-2 left-2 z-10 w-5 h-5 sm:w-4 sm:h-4 rounded border-gray-300 text-rj-purple focus:ring-rj-purple cursor-pointer shadow-sm">

                            <div class="aspect-square bg-gray-50 flex items-center justify-center overflow-hidden">
                                @if ($item->isImage())
                                    <img src="{{ $item->url }}" alt="{{ $item->alt_text ?? $item->original_name }}" loading="lazy" class="w-full h-full object-cover md:group-hover:scale-105 transition">
                                @elseif ($item->isVideo())
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                @elseif ($item->isAudio())
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
                                @else
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                @endif
                            </div>

                            <div class="p-2 bg-white">
                                <div class="text-xs text-gray-900 truncate font-medium" title="{{ $item->original_name }}">{{ $item->original_name }}</div>
                                <div class="text-[10px] text-gray-500 mt-0.5">{{ $item->humanSize() }}</div>
                            </div>

                            {{-- Mobile: always visible actions --}}
                            <div class="md:hidden grid grid-cols-3 border-t border-gray-100 divide-x divide-gray-100 bg-gray-50/60" @click.stop>
                                <a href="{{ route('admin.media.edit', $item) }}"
                                   class="flex items-center justify-center h-10 text-gray-600 active:bg-rj-purple/10 active:text-rj-purple"
                                   aria-label="{{ __('Edit') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <a href="{{ $item->url }}" target="_blank" rel="noopener"
                                   class="flex items-center justify-center h-10 text-gray-600 active:bg-rj-purple/10 active:text-rj-purple"
                                   aria-label="{{ __('View') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <button type="button"
                                        @click.stop="confirmDelete({{ $item->id }}, @js($item->original_name))"
                                        class="flex items-center justify-center h-10 text-red-600 active:bg-red-50"
                                        aria-label="{{ __('Delete') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            </div>

                            {{-- Desktop: hover overlay --}}
                            <div class="hidden md:flex absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition items-center justify-center gap-2"
                                 @click.stop>
                                <a href="{{ route('admin.media.edit', $item) }}"
                                   class="w-8 h-8 rounded-full bg-white flex items-center justify-center hover:bg-gray-100 transition"
                                   title="{{ __('Edit') }}">
                                    <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <a href="{{ $item->url }}" target="_blank" rel="noopener"
                                   class="w-8 h-8 rounded-full bg-white flex items-center justify-center hover:bg-gray-100 transition"
                                   title="{{ __('View') }}">
                                    <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <button type="button"
                                        @click.stop="confirmDelete({{ $item->id }}, @js($item->original_name))"
                                        class="w-8 h-8 rounded-full bg-white flex items-center justify-center hover:bg-red-50 transition"
                                        title="{{ __('Delete') }}">
                                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($media->hasPages())
                    <div class="px-3 sm:px-4 py-3 border-t border-gray-100 overflow-x-auto">
                        {{ $media->links() }}
                    </div>
                @endif
            @endif
        </form>

    </div>

    @foreach ($media as $item)
        <form method="POST" action="{{ route('admin.media.destroy', $item) }}" id="del-{{ $item->id }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    <div x-show="confirm.show" x-cloak x-transition.opacity.duration.150ms
         class="fixed inset-0 z-[70] flex items-end sm:items-center justify-center bg-gray-900/60 backdrop-blur-sm p-0 sm:p-4"
         @keydown.escape.window="confirm.show = false">
        <div x-show="confirm.show"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl overflow-hidden"
             @click.outside="confirm.show = false">
            <div class="p-5 sm:p-6">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-2.98l-6.93-12a2 2 0 00-3.48 0l-6.93 12A2 2 0 005.07 19z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-gray-900" x-text="confirm.title"></h3>
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed break-words" x-text="confirm.message"></p>
                    </div>
                </div>
            </div>
            <div class="px-5 sm:px-6 py-4 bg-gray-50 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-3 border-t border-gray-100">
                <button type="button" @click="confirm.show = false"
                        class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    {{ __('Cancel') }}
                </button>
                <button type="button" @click="confirm.onConfirm && confirm.onConfirm()"
                        class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-lg bg-red-600 text-sm font-medium text-white hover:bg-red-700 transition">
                    <span x-text="confirm.confirmLabel"></span>
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function mediaLibrary() {
    const t = {
        del: @js(__('Delete')),
        delFile: @js(__('Delete this file?')),
        delSelected: @js(__('Delete selected items?')),
        delSelectedBtn: @js(__('Delete Selected')),
        sure: @js(__('Are you sure you want to delete')),
        undo: @js(__('This action cannot be undone.')),
        itemsUndo: @js(__('item(s)? This action cannot be undone.')),
    };

    return {
        selected: [],

        confirm: {
            show: false,
            title: '',
            message: '',
            confirmLabel: t.del,
            onConfirm: null,
        },

        toggle(id) {
            const index = this.selected.indexOf(id);
            if (index === -1) {
                this.selected.push(id);
            } else {
                this.selected.splice(index, 1);
            }
        },

        confirmDelete(id, name) {
            this.confirm = {
                show: true,
                title: t.delFile,
                message: t.sure + ' "' + name + '"? ' + t.undo,
                confirmLabel: t.del,
                onConfirm: () => {
                    this.confirm.show = false;
                    document.getElementById('del-' + id).submit();
                },
            };
        },

        confirmBulkDelete() {
            if (this.selected.length === 0) return;

            this.confirm = {
                show: true,
                title: t.delSelected,
                message: t.sure + ' ' + this.selected.length + ' ' + t.itemsUndo,
                confirmLabel: t.delSelectedBtn,
                onConfirm: () => {
                    this.confirm.show = false;
                    document.getElementById('bulkForm').submit();
                },
            };
        },
    }
}
</script>
@endsection