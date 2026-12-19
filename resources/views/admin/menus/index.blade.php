@extends('admin.layouts.app')

@section('title', __('Menus'))

@section('content')
<div class="space-y-4 sm:space-y-6" x-data="menusPage()">

    <div>
        <h2 class="text-base font-semibold text-gray-900">{{ __('Menus') }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ __('Create navigation menus and assign them to header, footer or custom locations.') }}</p>
    </div>

    <div class="bg-white rounded-xl sm:rounded-lg shadow-sm border border-gray-100" x-data="{ showNewLocation: false }">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
            <h3 class="text-base font-semibold text-gray-900">{{ __('Create New Menu') }}</h3>
            <p class="text-sm text-gray-500 mt-1">{{ __('Give your menu a name and assign it to a location.') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.menus.store') }}" class="p-4 sm:p-6 space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Menu Name') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="{{ __('e.g. Main Menu') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm py-2.5">
                    @error('name')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Location') }}</label>
                    <select name="location" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm py-2.5">
                        <option value="">{{ __('— Not assigned —') }}</option>
                        @foreach ($locations as $key => $label)
                            <option value="{{ $key }}" {{ old('location') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Description') }}</label>
                    <input type="text" name="description" value="{{ old('description') }}"
                           placeholder="{{ __('Optional note') }}"
                           class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm py-2.5">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-1">
                <button type="submit" class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Create Menu') }}
                </button>

                <button type="button" @click="showNewLocation = !showNewLocation"
                        class="text-sm text-rj-purple hover:underline py-1 text-center sm:text-start">
                    {{ __('+ Add custom location') }}
                </button>
            </div>
        </form>

        <div x-show="showNewLocation" x-cloak x-transition class="px-4 sm:px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-xl">
            <form method="POST" action="{{ route('admin.menus.locations.store') }}" class="grid grid-cols-1 sm:flex sm:items-end gap-3 sm:flex-wrap">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">{{ __('Key') }}</label>
                    <input type="text" name="key" required pattern="[a-z0-9_\-]+"
                           placeholder="topbar"
                           class="w-full sm:w-32 rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-xs font-mono lowercase py-2.5 sm:py-2">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">{{ __('Label') }}</label>
                    <input type="text" name="label" required
                           placeholder="{{ __('Top Bar') }}"
                           class="w-full sm:w-48 rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-xs py-2.5 sm:py-2">
                </div>
                <button type="submit" class="inline-flex items-center justify-center w-full sm:w-auto px-3 py-2.5 sm:py-2 rounded-lg bg-gray-900 text-white text-xs font-medium hover:bg-gray-800 transition">
                    {{ __('Add Location') }}
                </button>
                <p class="text-xs text-gray-500">{{ __('Lowercase letters, numbers, hyphens only.') }}</p>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl sm:rounded-lg shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
            <h3 class="text-base font-semibold text-gray-900">{{ __('Existing Menus') }}</h3>
            <span class="text-xs text-gray-500 whitespace-nowrap">{{ $menus->count() }} {{ __('menu(s)') }}</span>
        </div>

        @if ($menus->isEmpty())
            <div class="p-8 sm:p-12 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <p class="mt-3 text-sm text-gray-500">{{ __('No menus yet. Create one above.') }}</p>
            </div>
        @else
            {{-- Mobile: card list --}}
            <div class="md:hidden divide-y divide-gray-100">
                @foreach ($menus as $menu)
                    <div class="p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rj-purple/15 to-rj-pink/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-rj-purple" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-semibold text-gray-900 break-words">{{ $menu->name }}</div>
                                @if ($menu->description)
                                    <div class="text-xs text-gray-500 mt-0.5 break-words">{{ $menu->description }}</div>
                                @endif
                            </div>
                            @if ($menu->is_active)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-[11px] font-medium flex-shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    {{ __('Active') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-[11px] font-medium flex-shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                    {{ __('Inactive') }}
                                </span>
                            @endif
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            @if ($menu->location)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rj-purple/10 text-rj-purple text-xs font-medium">
                                    {{ $menu->locationLabel() }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400 italic">{{ __('Not assigned') }}</span>
                            @endif
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $menu->items_count > 0 ? 'bg-rj-purple/10 text-rj-purple' : 'bg-gray-100 text-gray-500' }}">
                                {{ $menu->items_count }} {{ __('Items') }}
                            </span>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.menus.edit', $menu) }}"
                               class="inline-flex items-center justify-center gap-2 py-2.5 rounded-lg bg-rj-purple/10 text-rj-purple text-sm font-medium active:scale-[.98] transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                {{ __('Edit') }}
                            </a>
                            <button type="button"
                                    @click="confirmDelete({{ $menu->id }}, @js($menu->name), {{ $menu->items_count }})"
                                    class="inline-flex items-center justify-center gap-2 py-2.5 rounded-lg bg-red-50 text-red-600 text-sm font-medium active:scale-[.98] transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                {{ __('Delete') }}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop / tablet: table --}}
            <div class="hidden md:block">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-start font-medium text-gray-600 px-4 py-3">{{ __('Name') }}</th>
                            <th class="text-start font-medium text-gray-600 px-4 py-3">{{ __('Location') }}</th>
                            <th class="text-center font-medium text-gray-600 px-4 py-3">{{ __('Items') }}</th>
                            <th class="text-center font-medium text-gray-600 px-4 py-3 hidden lg:table-cell">{{ __('Status') }}</th>
                            <th class="text-end font-medium text-gray-600 px-4 py-3">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($menus as $menu)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-rj-purple/15 to-rj-pink/15 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4 text-rj-purple" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-sm font-medium text-gray-900 truncate">{{ $menu->name }}</div>
                                            @if ($menu->description)
                                                <div class="text-xs text-gray-500 mt-0.5 truncate">{{ $menu->description }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    @if ($menu->location)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rj-purple/10 text-rj-purple text-xs font-medium">
                                            {{ $menu->locationLabel() }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400 italic">{{ __('Not assigned') }}</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[32px] px-2 py-0.5 rounded-full text-xs font-medium {{ $menu->items_count > 0 ? 'bg-rj-purple/10 text-rj-purple' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $menu->items_count }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center hidden lg:table-cell">
                                    @if ($menu->is_active)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-xs font-medium">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                            {{ __('Active') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-medium">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                            {{ __('Inactive') }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.menus.edit', $menu) }}"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-rj-purple/10 hover:text-rj-purple transition"
                                           title="{{ __('Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </a>

                                        <button type="button"
                                                @click="confirmDelete({{ $menu->id }}, @js($menu->name), {{ $menu->items_count }})"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-600 transition"
                                                title="{{ __('Delete') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @foreach ($menus as $menu)
        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" id="del-{{ $menu->id }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    {{-- Confirm dialog: bottom sheet on mobile, centered modal on desktop --}}
    <div x-show="confirm.show" x-cloak x-transition.opacity.duration.150ms
         class="fixed inset-0 z-[110] flex items-end sm:items-center justify-center bg-gray-900/60 backdrop-blur-sm sm:p-4"
         @keydown.escape.window="confirm.show = false">
        <div x-show="confirm.show"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
             class="w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl overflow-hidden"
             style="padding-bottom: env(safe-area-inset-bottom, 0px);"
             @click.outside="confirm.show = false">
            <div class="p-5 sm:p-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-2.98l-6.93-12a2 2 0 00-3.48 0l-6.93 12A2 2 0 005.07 19z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-gray-900" x-text="confirm.title"></h3>
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed break-words" x-text="confirm.message"></p>
                    </div>
                </div>
            </div>
            <div class="px-5 sm:px-6 py-4 bg-gray-50 grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-3 border-t border-gray-100">
                <button type="button" @click="confirm.show = false"
                        class="px-4 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    {{ __('Cancel') }}
                </button>
                <button type="button" @click="confirm.onConfirm && confirm.onConfirm()"
                        class="px-4 py-2.5 sm:py-2 rounded-lg bg-red-600 text-sm font-medium text-white hover:bg-red-700 transition">
                    <span x-text="confirm.confirmLabel"></span>
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function menusPage() {
    return {
        confirm: {
            show: false,
            title: '',
            message: '',
            confirmLabel: '{{ __('Delete') }}',
            onConfirm: null,
        },

        confirmDelete(id, name, itemsCount) {
            let msg = '{{ __('Are you sure you want to delete') }} "' + name + '"?';

            if (itemsCount > 0) {
                msg += ' ' + itemsCount + ' {{ __('item(s) inside this menu will be removed too.') }}';
            }

            msg += ' {{ __('This action cannot be undone.') }}';

            this.confirm = {
                show: true,
                title: '{{ __('Delete this menu?') }}',
                message: msg,
                confirmLabel: '{{ __('Delete Menu') }}',
                onConfirm: () => {
                    this.confirm.show = false;
                    document.getElementById('del-' + id).submit();
                },
            };
        },
    }
}
</script>
@endsection