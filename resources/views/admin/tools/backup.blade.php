@extends('admin.layouts.app')

@section('title', __('Backup Manager'))

@section('content')
<div class="max-w-6xl mx-auto space-y-4 sm:space-y-6 pb-12"
     x-data="backupTool(@js($settings), {{ count($localBackups) }}, {{ count($downloadBackups) }})"
     @keydown.escape.window="dialog.show = false">

    {{-- ============ HEADER ============ --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-rj-purple to-rj-pink p-4 sm:p-8 shadow-lg">
        <div class="absolute -end-16 -top-16 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
        <div class="absolute -start-10 -bottom-20 w-56 h-56 rounded-full bg-black/10 blur-2xl pointer-events-none"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 sm:gap-6">
            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white/20 ring-1 ring-white/30 backdrop-blur flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                </div>
                <div class="min-w-0">
                    <h2 class="text-xl sm:text-2xl font-bold text-white tracking-tight">{{ __('Backup Manager') }}</h2>
                    <p class="text-sm text-white/80 mt-1">{{ __('Create, download, and restore your site data.') }}</p>
                </div>
            </div>

            {{-- Create Backup with Type Selector --}}
            <div class="flex items-center gap-2 bg-white/10 p-1.5 rounded-xl backdrop-blur ring-1 ring-white/20">
                <select x-model="createType" class="flex-1 sm:flex-none min-w-0 bg-white text-gray-900 text-base sm:text-sm font-semibold border-none focus:ring-0 cursor-pointer rounded-lg py-2.5 sm:py-2 ps-3 pe-8 outline-none shadow-sm">
                    <option value="full">{{ __('Full (DB + Files)') }}</option>
                    <option value="database">{{ __('Database Only') }}</option>
                    <option value="files">{{ __('Files Only') }}</option>
                </select>
                <button type="button" @click="createBackup()" :disabled="creating"
                        class="flex-shrink-0 inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 sm:py-2 rounded-lg bg-white text-gray-900 text-sm font-bold hover:bg-gray-50 active:scale-[.98] transition shadow-md disabled:opacity-60 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <svg x-show="!creating" class="w-4 h-4 text-rj-purple" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <svg x-show="creating" x-cloak class="w-4 h-4 animate-spin text-rj-purple" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                    <span x-text="creating ? @js(__('Creating...')) : @js(__('Create Backup'))"></span>
                </button>
            </div>
        </div>

        {{-- Quick stats: 2 cols on mobile, mode card spans full width --}}
        <div class="relative grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-3 mt-4 sm:mt-6">
            <div class="rounded-xl bg-white/15 ring-1 ring-white/20 backdrop-blur px-3 sm:px-4 py-3 min-w-0">
                <div class="text-xs text-white/70 truncate">{{ __('Local Backups (Server)') }}</div>
                <div class="mt-1 flex items-baseline gap-1.5">
                    <span class="text-xl sm:text-2xl font-bold text-white tabular-nums" x-text="counts.local"></span>
                    <span class="text-sm text-white/70">/ <span class="tabular-nums" x-text="settings.local_limit"></span></span>
                </div>
            </div>
            <div class="rounded-xl bg-white/15 ring-1 ring-white/20 backdrop-blur px-3 sm:px-4 py-3 min-w-0">
                <div class="text-xs text-white/70 truncate">{{ __('Downloadable Backups') }}</div>
                <div class="mt-1 flex items-baseline gap-1.5">
                    <span class="text-xl sm:text-2xl font-bold text-white tabular-nums" x-text="counts.download"></span>
                    <span class="text-sm text-white/70">/ <span class="tabular-nums" x-text="settings.download_limit"></span></span>
                </div>
            </div>
            <div class="col-span-2 sm:col-span-1 rounded-xl bg-white/15 ring-1 ring-white/20 backdrop-blur px-3 sm:px-4 py-3">
                <div class="text-xs text-white/70">{{ __('Backup Mode') }}</div>
                <div class="mt-1 flex items-center gap-2">
                    <span class="relative flex h-2.5 w-2.5 flex-shrink-0">
                        <span x-show="settings.mode === 'auto'" class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5" :class="settings.mode === 'auto' ? 'bg-emerald-300' : 'bg-white/50'"></span>
                    </span>
                    <span class="text-lg font-bold text-white" x-text="settings.mode === 'auto' ? @js(__('Automatic')) : @js(__('Manual'))"></span>
                    <span x-show="settings.mode === 'auto'" x-cloak class="text-sm text-white/70"
                          x-text="'· ' + ({daily: @js(__('Daily')), weekly: @js(__('Weekly')), monthly: @js(__('Monthly'))}[settings.schedule] || '')"></span>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ SETTINGS ============ --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <h3 class="text-base font-bold text-gray-900">{{ __('Backup Settings') }}</h3>
        </div>

        <form @submit.prevent="saveSettings()" class="p-4 sm:p-6 space-y-6 sm:space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">

                {{-- Mode & Includes --}}
                <div class="space-y-5 sm:space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-3">{{ __('Backup Mode') }}</label>
                        <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" x-model="settings.mode" value="manual" class="peer sr-only">
                                <div class="flex items-center gap-2.5 sm:gap-3 rounded-xl border-2 border-gray-200 px-3 sm:px-4 py-3 transition hover:border-gray-300 peer-checked:border-rj-purple peer-checked:bg-rj-purple/5">
                                    <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 transition" :class="settings.mode === 'manual' ? 'bg-rj-purple text-white' : 'bg-gray-100 text-gray-500'">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/></svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900 truncate">{{ __('Manual') }}</span>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" x-model="settings.mode" value="auto" class="peer sr-only">
                                <div class="flex items-center gap-2.5 sm:gap-3 rounded-xl border-2 border-gray-200 px-3 sm:px-4 py-3 transition hover:border-gray-300 peer-checked:border-rj-purple peer-checked:bg-rj-purple/5">
                                    <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 transition" :class="settings.mode === 'auto' ? 'bg-rj-purple text-white' : 'bg-gray-100 text-gray-500'">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900 truncate">{{ __('Automatic') }}</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div x-show="settings.mode === 'auto'" x-collapse x-cloak>
                        <label class="block text-sm font-semibold text-gray-900 mb-3">{{ __('Auto Backup Schedule') }}</label>
                        <div class="inline-flex p-1 rounded-xl bg-gray-100 w-full sm:w-auto">
                            @foreach (['daily' => __('Daily'), 'weekly' => __('Weekly'), 'monthly' => __('Monthly')] as $value => $label)
                                <label class="flex-1 sm:flex-none cursor-pointer">
                                    <input type="radio" x-model="settings.schedule" value="{{ $value }}" class="peer sr-only">
                                    <span class="block text-center px-3 sm:px-5 py-2 sm:py-1.5 rounded-lg text-sm font-medium text-gray-600 transition peer-checked:bg-white peer-checked:text-gray-900 peer-checked:shadow-sm">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-5">
                        <label class="block text-sm font-semibold text-gray-900 mb-3">{{ __('Include in Backup') }}</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" x-model="settings.include_db" class="mt-0.5 w-5 h-5 sm:w-4 sm:h-4 rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                <span>
                                    <span class="block text-sm font-medium text-gray-700">{{ __('Database') }}</span>
                                    <span class="block text-xs text-gray-500 mt-0.5">{{ __('MySQL dump of all tables') }}</span>
                                </span>
                            </label>
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" x-model="settings.include_files" class="mt-0.5 w-5 h-5 sm:w-4 sm:h-4 rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                <span>
                                    <span class="block text-sm font-medium text-gray-700">{{ __('Files') }}</span>
                                    <span class="block text-xs text-gray-500 mt-0.5">{{ __('Uploads and public storage') }}</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Retention --}}
                <div class="space-y-5 sm:space-y-6">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-2">
                            <label class="text-sm font-semibold text-gray-900">{{ __('Local Backups Retention') }}</label>
                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                <input type="number" x-model.number="settings.local_limit" min="1" max="20" inputmode="numeric" class="w-16 px-2 py-1.5 sm:py-1 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm text-center font-semibold tabular-nums">
                                <span class="text-xs text-gray-500">{{ __('files') }}</span>
                            </div>
                        </div>
                        <input type="range" x-model.number="settings.local_limit" min="1" max="20" class="w-full h-2 rounded-full cursor-pointer accent-rj-purple">
                        <p class="text-xs text-gray-500 mt-1">{{ __('Keep the last N backups on the server.') }}</p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-3 mb-2">
                            <label class="text-sm font-semibold text-gray-900">{{ __('Download Backups Retention') }}</label>
                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                <input type="number" x-model.number="settings.download_limit" min="1" max="3" inputmode="numeric" class="w-16 px-2 py-1.5 sm:py-1 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm text-center font-semibold tabular-nums">
                                <span class="text-xs text-gray-500">{{ __('files') }}</span>
                            </div>
                        </div>
                        <input type="range" x-model.number="settings.download_limit" min="1" max="3" class="w-full h-2 rounded-full cursor-pointer accent-rj-purple">
                        <p class="text-xs text-gray-500 mt-1">{{ __('Backups saved for downloading.') }}</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-5 border-t border-gray-100">
                <button type="submit" :disabled="saving" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 sm:py-2.5 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800 transition disabled:opacity-60">
                    <svg x-show="!saving" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <svg x-show="saving" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                    <span x-text="saving ? @js(__('Saving...')) : @js(__('Save Settings'))"></span>
                </button>
            </div>
        </form>
    </div>

    {{-- ============ LOCAL BACKUPS ============ --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 truncate">{{ __('Local Backups (Server)') }}</h3>
                </div>
                <span class="flex-shrink-0 whitespace-nowrap inline-flex items-center px-2.5 py-1 rounded-full bg-gray-100 text-xs font-semibold text-gray-600 tabular-nums">
                    {{ count($localBackups) }} / <span x-text="settings.local_limit" class="ms-0.5"></span>&nbsp;{{ __('saved') }}
                </span>
            </div>
        </div>

        <div class="divide-y divide-gray-100">
            @forelse ($localBackups as $backup)
                <div class="group px-4 sm:px-6 py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3 sm:gap-4 hover:bg-gray-50/70 transition">
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="text-sm font-semibold text-gray-900 truncate" title="{{ $backup['filename'] }}">{{ $backup['filename'] }}</span>
                                @if ($loop->first)
                                    <span class="flex-shrink-0 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold ring-1 ring-emerald-100">{{ __('Latest') }}</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-3 mt-1 text-xs text-gray-500 flex-wrap">
                                <span>{{ $backup['created_at'] }}</span>
                                <span>{{ $backup['size_human'] }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Actions: 3 equal buttons on mobile --}}
                    <div class="grid grid-cols-3 lg:flex lg:items-center gap-2 lg:flex-shrink-0">
                        <form method="POST" action="{{ route('admin.tools.backup.restore', $backup['filename']) }}" class="contents"
                              @submit.prevent="confirmForm($el, {
                                  title: @js(__('Restore this backup?')),
                                  message: @js(__('WARNING: This will overwrite your current database and files.')),
                                  button: @js(__('Restore')),
                                  tone: 'warning'
                              })">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-2 sm:px-3.5 py-2.5 lg:py-2 rounded-lg bg-amber-50 text-amber-700 ring-1 ring-amber-100 text-xs font-semibold hover:bg-amber-100 transition">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                <span class="truncate">{{ __('Restore') }}</span>
                            </button>
                        </form>

                        <a href="{{ route('admin.tools.backup.download', ['filename' => $backup['filename'], 'type' => 'local']) }}" class="w-full inline-flex items-center justify-center gap-1.5 px-2 sm:px-3.5 py-2.5 lg:py-2 rounded-lg bg-gray-100 text-gray-700 ring-1 ring-gray-200 text-xs font-semibold hover:bg-gray-200 transition">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span class="truncate">{{ __('Download') }}</span>
                        </a>

                        <form method="POST" action="{{ route('admin.tools.backup.delete', $backup['filename']) }}" class="contents"
                              @submit.prevent="confirmForm($el, {
                                  title: @js(__('Delete backup?')),
                                  message: @js(__('Delete this backup permanently?')),
                                  button: @js(__('Delete')),
                                  tone: 'danger'
                              })">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="type" value="local">
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-2 sm:px-3.5 py-2.5 lg:py-2 rounded-lg bg-red-50 text-red-600 ring-1 ring-red-100 text-xs font-semibold hover:bg-red-100 transition">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span class="truncate">{{ __('Delete') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 sm:py-14 text-center">
                    <p class="text-sm font-medium text-gray-700">{{ __('No local backups found.') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ============ DOWNLOADABLE BACKUPS ============ --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 truncate">{{ __('Downloadable Backups') }}</h3>
            </div>
            <span class="flex-shrink-0 whitespace-nowrap inline-flex items-center px-2.5 py-1 rounded-full bg-gray-100 text-xs font-semibold text-gray-600 tabular-nums">
                {{ count($downloadBackups) }} / <span x-text="settings.download_limit" class="ms-0.5"></span>&nbsp;{{ __('saved') }}
            </span>
        </div>

        <div class="divide-y divide-gray-100">
            @forelse ($downloadBackups as $backup)
                <div class="px-4 sm:px-6 py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3 sm:gap-4 hover:bg-gray-50/70 transition">
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="block text-sm font-semibold text-gray-900 truncate" title="{{ $backup['filename'] }}">{{ $backup['filename'] }}</span>
                            <div class="flex items-center gap-3 mt-1 text-xs text-gray-500 flex-wrap">
                                <span>{{ $backup['created_at'] }}</span>
                                <span>{{ $backup['size_human'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.tools.backup.download', ['filename' => $backup['filename'], 'type' => 'download']) }}" class="w-full lg:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 lg:py-2 rounded-lg bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-xs font-semibold hover:opacity-90 transition shadow-sm">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            {{ __('Download to PC') }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 sm:py-14 text-center">
                    <p class="text-sm font-medium text-gray-700">{{ __('No downloadable backups found.') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ============ CONFIRM DIALOG: bottom sheet on mobile ============ --}}
    <div x-show="dialog.show" x-cloak class="fixed inset-0 z-[110] flex items-end sm:items-center justify-center sm:p-4">
        <div x-show="dialog.show" x-transition.opacity @click="dialog.show = false" class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"></div>
        <div x-show="dialog.show"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
             class="relative w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl p-5 sm:p-6"
             style="padding-bottom: calc(1.25rem + env(safe-area-inset-bottom, 0px));">
            <h4 class="text-base font-bold text-gray-900" x-text="dialog.title"></h4>
            <p class="text-sm text-gray-600 mt-1.5 break-words" x-text="dialog.message"></p>
            <div class="grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-2 mt-6">
                <button type="button" @click="dialog.show = false" class="px-4 py-2.5 sm:py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200">{{ __('Cancel') }}</button>
                <button type="button" @click="runDialog()" class="px-4 py-2.5 sm:py-2 rounded-lg text-white text-sm font-semibold transition" :class="{'bg-red-600': dialog.tone === 'danger', 'bg-amber-500': dialog.tone === 'warning', 'bg-rj-purple': dialog.tone === 'brand'}" x-text="dialog.button"></button>
            </div>
        </div>
    </div>

    {{-- ============ PROGRESS OVERLAY ============ --}}
    <div x-show="progress.show" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 sm:p-5">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex items-center gap-4">
                <div class="w-9 h-9 flex-none rounded-full border-[3px] border-rj-purple/20 border-t-rj-purple animate-spin" x-show="progress.status === 'processing'"></div>
                <div class="w-9 h-9 flex-none rounded-full bg-green-500 flex items-center justify-center text-white" x-show="progress.status === 'success'">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="w-9 h-9 flex-none rounded-full bg-red-500 flex items-center justify-center text-white" x-show="progress.status === 'error'">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-base font-semibold text-gray-900" x-text="progress.status === 'processing' ? @js(__('Processing...')) : (progress.status === 'success' ? @js(__('Complete')) : @js(__('Failed')))"></div>
                    <div class="text-xs text-gray-500 mt-0.5" x-text="progress.status === 'processing' ? @js(__('Please do not close this tab')) : ''"></div>
                </div>
            </div>

            <div class="px-4 sm:px-6 py-5">
                <div class="h-2 rounded-full bg-gray-100 overflow-hidden">
                    <div class="h-full w-0 rounded-full bg-gradient-to-r from-rj-purple to-rj-pink transition-all duration-500" :style="'width:' + progress.percent + '%'"></div>
                </div>
                <div class="flex justify-between gap-3 mt-2 text-xs text-gray-500">
                    <span class="min-w-0 break-words" x-text="progress.label"></span>
                    <b class="text-gray-900 flex-shrink-0" x-text="progress.percent + '%'"></b>
                </div>
            </div>

            <div class="px-4 sm:px-6 pb-5 flex justify-end">
                <button type="button" x-show="progress.status !== 'processing'" @click="window.location.reload()" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90">
                    {{ __('Reload Page') }}
                </button>
            </div>
        </div>
    </div>

    {{-- ============ TOAST: full width, above the bottom nav on mobile ============ --}}
    <div x-show="toast.show" x-cloak x-transition
         class="fixed inset-x-4 bottom-24 sm:inset-x-auto sm:bottom-6 sm:end-6 z-[120] flex items-center gap-3 ps-4 pe-5 py-3 rounded-xl shadow-2xl text-white text-sm font-medium sm:max-w-sm"
         :class="toast.type === 'error' ? 'bg-red-600' : 'bg-emerald-600'">
        <span class="min-w-0 break-words" x-text="toast.message"></span>
    </div>
</div>

<script>
function backupTool(initialSettings, localCount, downloadCount) {
    return {
        settings: {
            mode: initialSettings.mode || 'manual',
            schedule: initialSettings.schedule || 'daily',
            local_limit: initialSettings.local_limit || 5,
            download_limit: initialSettings.download_limit || 2,
            include_db: initialSettings.include_db ?? true,
            include_files: initialSettings.include_files ?? true,
        },
        counts: { local: localCount, download: downloadCount },
        createType: 'full',
        creating: false,
        saving: false,
        toast: { show: false, message: '', type: 'success' },
        dialog: { show: false, title: '', message: '', button: '', tone: 'danger', onConfirm: null },
        progress: { show: false, percent: 0, label: '', status: 'processing' },
        pollTimer: null,

        showToast(message, type) {
            this.toast = { show: true, message, type: type || 'success' };
            setTimeout(() => { this.toast.show = false; }, 3500);
        },

        ask(opts) {
            this.dialog = { show: true, title: opts.title, message: opts.message, button: opts.button, tone: opts.tone || 'danger', onConfirm: opts.onConfirm };
        },

        runDialog() {
            const fn = this.dialog.onConfirm;
            this.dialog.show = false;
            if (typeof fn === 'function') fn();
        },

        confirmForm(form, opts) {
            this.ask({ ...opts, onConfirm: () => form.submit() });
        },

        async saveSettings() {
            this.saving = true;
            try {
                const res = await fetch('{{ route('admin.tools.backup.settings') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify(this.settings),
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.success) {
                    this.showToast(data.message || @js(__('Settings saved.')), 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    this.showToast(data.message || @js(__('Save failed.')), 'error');
                }
            } catch (e) {
                this.showToast(@js(__('Network error.')), 'error');
            } finally {
                this.saving = false;
            }
        },

        createBackup() {
            this.ask({
                title: @js(__('Create Backup Now')),
                message: @js(__('Create a new backup now? This may take a few moments.')),
                button: @js(__('Create Backup Now')),
                tone: 'brand',
                onConfirm: () => this.runCreate(),
            });
        },

        async runCreate() {
            this.creating = true;
            this.progress = { show: true, percent: 0, label: @js(__('Starting...')), status: 'processing' };
            this.startPolling();

            try {
                const res = await fetch('{{ route('admin.tools.backup.create') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ type: this.createType }),
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok && data.success) {
                    this.progress.status = 'success';
                    this.progress.percent = 100;
                    this.progress.label = data.message || @js(__('Backup created successfully.'));
                    setTimeout(() => window.location.reload(), 2000);
                } else {
                    this.progress.status = 'error';
                    this.progress.label = data.message || @js(__('Creation failed.'));
                }
            } catch (e) {
                this.progress.status = 'error';
                this.progress.label = @js(__('Network error.'));
            } finally {
                this.creating = false;
                if (this.pollTimer) clearInterval(this.pollTimer);
            }
        },

        startPolling() {
            if (this.pollTimer) clearInterval(this.pollTimer);
            this.pollTimer = setInterval(async () => {
                try {
                    const res = await fetch('{{ route('admin.tools.backup.progress') }}', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await res.json();
                    if (data) {
                        this.progress.percent = data.percent || 0;
                        this.progress.label = data.label || '';
                        if (data.status === 'success') {
                            this.progress.status = 'success';
                            clearInterval(this.pollTimer);
                            setTimeout(() => window.location.reload(), 2000);
                        } else if (data.status === 'error') {
                            this.progress.status = 'error';
                            this.progress.label = data.label || @js(__('Error occurred.'));
                            clearInterval(this.pollTimer);
                        }
                    }
                } catch (e) {}
            }, 1000);
        }
    };
}
</script>
@endsection