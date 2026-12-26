@extends('admin.layouts.app')

@section('title', __('Plugins'))

@section('content')
<div class="space-y-4 sm:space-y-6"
     x-data="{
        uploadOpen: false, uploading: false, search: '', selected: [], bulkAction: '',
        items: @js($plugins->mapWithKeys(fn ($p) => [$p->slug => mb_strtolower($p->name . ' ' . $p->slug)])),
        matches(slug) { return this.items[slug].includes(this.search.trim().toLowerCase()) },
        get visible() { return Object.keys(this.items).filter(s => this.matches(s)) }
     }"
     x-init="$watch('search', () => selected = selected.filter(s => matches(s)))">

    {{-- Gizli Kütləvi Əməliyyat Forması --}}
    <form method="POST" action="{{ route('admin.plugins.bulk') }}" id="bulk-action-form" class="hidden">
        @csrf
        <input type="hidden" name="action" :value="bulkAction">
        <template x-for="slug in selected" :key="slug">
            <input type="hidden" name="slugs[]" :value="slug">
        </template>
    </form>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div class="min-w-0">
            <h2 class="text-base font-semibold text-gray-900">{{ __('Plugins') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('Extend your site with plugins.') }}</p>
        </div>

        <div class="grid grid-cols-2 sm:flex sm:items-center gap-2">
            <form method="POST" action="{{ route('admin.plugins.check-updates') }}" class="contents sm:inline">
                @csrf
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span class="truncate">{{ __('Check for Updates') }}</span>
                </button>
            </form>

            <a href="{{ route('admin.plugins.browse') }}"
               class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span class="truncate">{{ __('Browse Community') }}</span>
            </a>

            <button type="button" @click="uploadOpen = true"
                    class="col-span-2 sm:col-span-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                {{ __('Upload Plugin') }}
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded-r-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded-r-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Stats: 2 cols on mobile, last card spans full width --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3.5 sm:p-5">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Installed') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">{{ number_format($counts['all']) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3.5 sm:p-5">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Active') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-green-600 mt-1">{{ number_format($counts['active']) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3.5 sm:p-5">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Inactive') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-gray-600 mt-1">{{ number_format($counts['inactive']) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3.5 sm:p-5">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Errors') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-red-600 mt-1">{{ number_format($counts['error']) }}</div>
        </div>
        <div class="col-span-2 lg:col-span-1 bg-white rounded-lg shadow-sm border border-gray-100 p-3.5 sm:p-5">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Updates') }}</div>
            <div class="text-xl sm:text-2xl font-bold text-amber-600 mt-1">{{ number_format($counts['updates']) }}</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">

        <div class="px-4 py-3 border-b border-gray-100">
            <div class="relative w-full sm:max-w-md">
                <svg class="w-4 h-4 text-gray-400 absolute start-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" x-model="search" placeholder="{{ __('Search plugins...') }}"
                       class="w-full ps-10 pe-3 py-2.5 sm:py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
            </div>
        </div>

        @if ($plugins->isEmpty())
            <div class="p-10 sm:p-16 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                <p class="mt-4 text-sm text-gray-500">{{ __('No plugins installed yet.') }}</p>
            </div>
        @else
            {{-- Bulk actions bar --}}
            <div x-show="selected.length > 0" x-cloak class="sticky top-16 z-20 px-4 py-2.5 border-b border-gray-100 bg-rj-purple/5 backdrop-blur flex items-center gap-2 sm:gap-3 flex-wrap">
                <span class="text-xs text-gray-600"><b x-text="selected.length"></b> {{ __('selected') }}</span>

                <select x-model="bulkAction" class="flex-1 sm:flex-none min-w-0 rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-xs py-2">
                    <option value="">{{ __('Bulk Actions') }}</option>
                    <option value="activate">{{ __('Activate') }}</option>
                    <option value="deactivate">{{ __('Deactivate') }}</option>
                    <option value="delete">{{ __('Delete') }}</option>
                </select>

                <button type="button" :disabled="!bulkAction"
                        @click="if (bulkAction !== 'delete' || confirm(@js(__('Delete selected plugins?')))) document.getElementById('bulk-action-form').submit()"
                        class="px-3.5 py-2 rounded-lg bg-gray-900 text-white text-xs font-medium hover:bg-gray-800 transition disabled:opacity-50">
                    {{ __('Apply') }}
                </button>
            </div>

            {{-- Mobile: select all --}}
            <label class="md:hidden flex items-center gap-3 px-4 py-2.5 bg-gray-50 border-b border-gray-100 cursor-pointer">
                <input type="checkbox"
                       @change="selected = $event.target.checked ? visible : []"
                       :checked="visible.length > 0 && selected.length === visible.length"
                       class="w-5 h-5 rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                <span class="text-xs font-medium text-gray-600">{{ __('Select all') }}</span>
            </label>

            @php
                $statusColors = [
                    'active' => 'bg-green-50 text-green-700',
                    'inactive' => 'bg-gray-100 text-gray-600',
                    'error' => 'bg-red-50 text-red-700',
                ];

                // Per-plugin data and the action buttons are prepared once and reused by the mobile card and the desktop row.
                $rows = [];
                foreach ($plugins as $plugin) {
                    $meta = $plugin->metadata();
                    $hasUpdate = !empty($meta['latest_version']) && version_compare($meta['latest_version'], $plugin->version, '>');
                    $isUpdatePrerelease = !empty($meta['is_prerelease']);
                    $isInstalledBeta = str_contains(strtolower($plugin->version), 'beta') || str_contains(strtolower($plugin->version), 'alpha') || str_contains(strtolower($plugin->version), 'rc');

                    ob_start();
            @endphp
                    @if ($hasUpdate)
                        <form method="POST" action="{{ route('admin.plugins.update', $plugin) }}" class="contents">
                            @csrf
                            <button type="submit" class="flex-1 md:flex-none inline-flex items-center justify-center gap-1.5 px-3 py-2.5 md:py-1.5 rounded-lg bg-amber-500 text-white text-xs font-medium hover:bg-amber-600 transition">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <span class="truncate">{{ __('Update to') }} {{ $meta['latest_version'] }}</span>
                                @if ($isUpdatePrerelease)
                                    <span class="ms-1 px-1.5 py-0.5 rounded bg-white/20 text-[10px] font-bold uppercase tracking-wider" title="{{ __('This update is a pre-release (beta).') }}">
                                        Beta
                                    </span>
                                @endif
                            </button>
                        </form>
                    @endif

                    @if ($plugin->isActive())
                        <form method="POST" action="{{ route('admin.plugins.deactivate', $plugin) }}" class="contents">
                            @csrf
                            <button type="submit" class="flex-1 md:flex-none inline-flex items-center justify-center gap-1.5 px-3 py-2.5 md:py-1.5 rounded-lg bg-white border border-gray-300 text-gray-700 text-xs font-medium hover:bg-gray-50 transition">
                                {{ __('Deactivate') }}
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.plugins.activate', $plugin) }}" class="contents">
                            @csrf
                            <button type="submit" class="flex-1 md:flex-none inline-flex items-center justify-center gap-1.5 px-3 py-2.5 md:py-1.5 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-xs font-medium hover:opacity-90 transition">
                                {{ __('Activate') }}
                            </button>
                        </form>
                    @endif
            @php
                    $rows[$plugin->id] = [
                        'actions' => ob_get_clean(),
                        'isInstalledBeta' => $isInstalledBeta,
                        'statusClass' => $statusColors[$plugin->status] ?? 'bg-gray-100 text-gray-600',
                    ];
                }
            @endphp

            <p x-show="visible.length === 0" x-cloak class="p-10 text-center text-sm text-gray-500">
                {{ __('No plugins match your search.') }}
            </p>

            {{-- Mobile: card list --}}
            <div class="md:hidden divide-y divide-gray-100">
                @foreach ($plugins as $plugin)
                    <div x-show="matches(@js($plugin->slug))" class="p-4">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" value="{{ $plugin->slug }}" x-model="selected"
                                   class="mt-2.5 w-5 h-5 flex-shrink-0 rounded border-gray-300 text-rj-purple focus:ring-rj-purple">

                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-rj-purple/20 to-rj-pink/20 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-rj-purple" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <a href="{{ route('admin.plugins.show', $plugin) }}" class="min-w-0 text-sm font-semibold text-gray-900 hover:text-rj-purple truncate">
                                        {{ $plugin->name }}
                                    </a>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium flex-shrink-0 {{ $rows[$plugin->id]['statusClass'] }}">
                                        {{ $plugin->statusLabel() }}
                                    </span>
                                </div>

                                <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-1.5 flex-wrap">
                                    <code class="font-mono truncate max-w-full">{{ $plugin->slug }}</code>
                                    <span class="text-gray-300">·</span>
                                    <span class="font-mono">{{ $plugin->version }}</span>
                                    @if ($rows[$plugin->id]['isInstalledBeta'])
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 uppercase tracking-wider">
                                            Beta
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if ($plugin->description)
                            <p class="mt-3 text-sm text-gray-600 line-clamp-2 break-words">{{ $plugin->description }}</p>
                        @endif

                        <div class="mt-3 flex items-stretch gap-2 flex-wrap">
                            {!! $rows[$plugin->id]['actions'] !!}
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop / tablet: table --}}
            <div x-show="visible.length > 0" class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="w-10 px-4 py-3">
                                <input type="checkbox"
                                       @change="selected = $event.target.checked ? visible : []"
                                       :checked="visible.length > 0 && selected.length === visible.length"
                                       class="rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                            </th>
                            <th class="text-start font-medium text-gray-600 px-4 py-3">{{ __('Plugin') }}</th>
                            <th class="text-start font-medium text-gray-600 px-4 py-3 hidden lg:table-cell">{{ __('Description') }}</th>
                            <th class="text-start font-medium text-gray-600 px-4 py-3">{{ __('Version') }}</th>
                            <th class="text-center font-medium text-gray-600 px-4 py-3">{{ __('Status') }}</th>
                            <th class="text-end font-medium text-gray-600 px-4 py-3">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($plugins as $plugin)
                            <tr x-show="matches(@js($plugin->slug))" class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-3 align-top">
                                    <input type="checkbox" value="{{ $plugin->slug }}" x-model="selected"
                                           class="rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                </td>

                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-rj-purple/20 to-rj-pink/20 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5 text-rj-purple" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                                        </div>

                                        <div class="min-w-0">
                                            <a href="{{ route('admin.plugins.show', $plugin) }}"
                                               class="text-sm font-semibold text-gray-900 hover:text-rj-purple">
                                                {{ $plugin->name }}
                                            </a>
                                            <div class="text-xs text-gray-500 mt-0.5">
                                                <code class="font-mono">{{ $plugin->slug }}</code>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3 align-top hidden lg:table-cell max-w-md">
                                    <div class="text-sm text-gray-600 line-clamp-2">
                                        {{ $plugin->description ?: '—' }}
                                    </div>
                                </td>

                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-sm text-gray-700 font-mono">{{ $plugin->version }}</span>
                                        @if ($rows[$plugin->id]['isInstalledBeta'])
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 uppercase tracking-wider" title="{{ __('This installed version is a pre-release.') }}">
                                                Beta
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-4 py-3 align-top text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $rows[$plugin->id]['statusClass'] }}">
                                        {{ $plugin->statusLabel() }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center justify-end gap-2 flex-wrap">
                                        {!! $rows[$plugin->id]['actions'] !!}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>

    {{-- Upload modal: bottom sheet on mobile, centered modal on desktop --}}
    <div x-show="uploadOpen" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4" @keydown.escape.window="uploadOpen = false">
        <div class="absolute inset-0 bg-black/50" @click="uploadOpen = false"></div>

        <div class="relative bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl sm:max-w-lg w-full max-h-[90dvh] overflow-y-auto"
             style="padding-bottom: env(safe-area-inset-bottom, 0px);">
            <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base font-semibold text-gray-900">{{ __('Upload Plugin') }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ __('Select a .zip file containing plugin.json and src folder.') }}</p>
                </div>
                <button type="button" @click="uploadOpen = false" class="flex-shrink-0 w-9 h-9 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:text-gray-700" aria-label="{{ __('Close') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.plugins.upload') }}" enctype="multipart/form-data"
                  @submit="uploading = true">
                @csrf

                <div class="p-4 sm:p-6 space-y-4">
                    <label class="block">
                        <span class="block text-sm font-medium text-gray-700 mb-2">{{ __('Plugin ZIP') }}</span>
                        <input type="file" name="file" accept=".zip" required
                               class="w-full text-sm text-gray-500 file:me-4 file:py-2.5 sm:file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-rj-purple/10 file:text-rj-purple hover:file:bg-rj-purple/20 cursor-pointer">
                    </label>
                </div>

                <div class="px-4 sm:px-6 py-4 border-t border-gray-100 grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-3">
                    <button type="button" @click="uploadOpen = false"
                            class="px-4 py-2.5 sm:py-2 rounded-lg bg-gray-100 sm:bg-transparent text-sm font-medium text-gray-700 sm:text-gray-600 hover:text-gray-900">
                        {{ __('Cancel') }}
                    </button>

                    <button type="submit" :disabled="uploading"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition disabled:opacity-60">
                        <svg x-show="!uploading" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <svg x-show="uploading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                        <span x-text="uploading ? @js(__('Uploading...')) : @js(__('Upload'))"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection