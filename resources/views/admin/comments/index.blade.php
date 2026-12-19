@extends('admin.layouts.app')

@section('title', __('Comments'))

@section('content')
@php $commentsEnabled = (bool) rj_get_option('comments_enabled', true); @endphp

<div class="space-y-4 sm:space-y-6" x-data="commentsPage()">

    <form id="bulk-form" method="POST" action="{{ route('admin.comments.bulk') }}">
        @csrf
        <input type="hidden" name="action" :value="bulkAction">
        <template x-for="id in selected" :key="id">
            <input type="hidden" name="ids[]" :value="id">
        </template>
    </form>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div class="min-w-0">
            <h2 class="text-base font-semibold text-gray-900">{{ __('Comments') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('Manage comments across your site.') }}</p>
        </div>

        <div class="grid grid-cols-2 sm:flex sm:items-center gap-2">
            <button type="button"
                    @click="$dispatch('open-ai-panel')"
                    class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l1.09 3.26L16 6.27l-2.91.97L12 10.5l-1.09-3.26L8 6.27l2.91-1.01L12 2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 15l.71 2.13L22 17.7l-2.29.71L19 20.5l-.71-2.09L16 17.7l2.29-.57L19 15z"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 14l.71 2.13L8 16.7l-2.29.71L5 19.5l-.71-2.09L2 16.7l2.29-.57L5 14z"/></svg>
                <span class="truncate">{{ __('AI Management') }}</span>
            </button>

            <form method="POST" action="{{ route('admin.comments.toggle-global') }}" class="contents sm:inline">
                @csrf
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2.5 sm:py-2 rounded-lg text-sm font-medium transition w-full {{ $commentsEnabled ? 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' : 'bg-red-50 border border-red-200 text-red-700 hover:bg-red-100' }}">
                    @if ($commentsEnabled)
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        <span class="truncate">{{ __('Disable Comments') }}</span>
                    @else
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="truncate">{{ __('Enable Comments') }}</span>
                    @endif
                </button>
            </form>
        </div>
    </div>

    @if (!$commentsEnabled)
        <div class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 text-sm text-amber-900 flex items-start gap-3">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <strong>{{ __('Comments are disabled globally.') }}</strong>
                <span class="opacity-80">{{ __('No new comments will be accepted on the frontend.') }}</span>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
        @php
            $statusCards = [
                ['key' => 'all', 'label' => __('All'), 'value' => $counts['all'], 'color' => 'text-gray-900', 'route' => 'admin.comments.index'],
                ['key' => 'pending', 'label' => __('Pending'), 'value' => $counts['pending'], 'color' => 'text-amber-600', 'route' => 'admin.comments.pending'],
                ['key' => 'approved', 'label' => __('Approved'), 'value' => $counts['approved'], 'color' => 'text-green-600', 'route' => 'admin.comments.approved'],
                ['key' => 'spam', 'label' => __('Spam'), 'value' => $counts['spam'], 'color' => 'text-red-600', 'route' => 'admin.comments.spam'],
                ['key' => 'trash', 'label' => __('Trash'), 'value' => $counts['trash'], 'color' => 'text-gray-600', 'route' => 'admin.comments.trash'],
            ];

            $currentRoute = request()->route()->getName();
        @endphp

        @foreach ($statusCards as $card)
            <a href="{{ route($card['route']) }}"
               class="bg-white rounded-lg shadow-sm border {{ $currentRoute === $card['route'] ? 'border-rj-purple ring-1 ring-rj-purple/20' : 'border-gray-100' }} p-3.5 sm:p-5 hover:border-rj-purple/50 transition {{ $loop->last ? 'col-span-2 lg:col-span-1' : '' }}">
                <div class="text-xs text-gray-500 uppercase tracking-wide">{{ $card['label'] }}</div>
                <div class="text-xl sm:text-2xl font-bold {{ $card['color'] }} mt-1">{{ number_format($card['value']) }}</div>
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">

        <div class="px-4 py-3 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ request()->url() }}" class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0">
                <div class="relative flex-1 min-w-0 sm:max-w-md">
                    <svg class="w-4 h-4 text-gray-400 absolute start-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="{{ __('Search comments...') }}"
                           class="w-full ps-10 pe-3 py-2.5 sm:py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                </div>

                <button type="submit" class="px-3 py-2.5 sm:py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-sm font-medium text-gray-700 transition flex-shrink-0">
                    {{ __('Search') }}
                </button>

                @if (request()->has('q'))
                    <a href="{{ request()->url() }}" class="text-sm text-gray-500 hover:text-gray-900 flex-shrink-0">{{ __('Clear') }}</a>
                @endif
            </form>

            @if ($comments->total() > 0)
                <div class="text-xs text-gray-500">{{ $comments->total() }} {{ __('comment(s)') }}</div>
            @endif
        </div>

        @if ($comments->isEmpty())
            <div class="p-10 sm:p-16 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <p class="mt-4 text-sm text-gray-500">
                    @if (request('q'))
                        {{ __('No comments match your search.') }}
                    @else
                        {{ __('No comments yet.') }}
                    @endif
                </p>
            </div>
        @else
            <div>
                {{-- Bulk actions bar --}}
                <div x-show="selected.length > 0" x-cloak class="sticky top-16 z-20 px-4 py-2.5 border-b border-gray-100 bg-rj-purple/5 backdrop-blur flex items-center gap-2 sm:gap-3 flex-wrap">
                    <span class="text-xs text-gray-600"><b x-text="selected.length"></b> {{ __('selected') }}</span>

                    <select x-model="bulkAction" class="flex-1 sm:flex-none min-w-0 rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-xs py-2">
                        <option value="">{{ __('Bulk Actions') }}</option>
                        <option value="approve">{{ __('Approve') }}</option>
                        <option value="unapprove">{{ __('Unapprove') }}</option>
                        <option value="spam">{{ __('Mark as Spam') }}</option>
                        <option value="trash">{{ __('Move to Trash') }}</option>
                        <option value="delete">{{ __('Delete Permanently') }}</option>
                    </select>

                    <button type="button" @click="applyBulk()" class="px-3.5 py-2 rounded-lg bg-gray-900 text-white text-xs font-medium hover:bg-gray-800 transition">
                        {{ __('Apply') }}
                    </button>
                </div>

                {{-- Mobile: select all --}}
                <label class="md:hidden flex items-center gap-3 px-4 py-2.5 bg-gray-50 border-b border-gray-100 cursor-pointer">
                    <input type="checkbox"
                           @change="selected = $event.target.checked ? [{{ $comments->pluck('id')->implode(',') }}] : []"
                           :checked="selected.length === {{ $comments->count() }} && {{ $comments->count() }} > 0"
                           class="w-5 h-5 rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                    <span class="text-xs font-medium text-gray-600">{{ __('Select all') }}</span>
                </label>

                @php
                    $statusColors = [
                        'approved' => 'bg-green-50 text-green-700',
                        'pending' => 'bg-amber-50 text-amber-700',
                        'spam' => 'bg-red-50 text-red-700',
                        'trash' => 'bg-gray-100 text-gray-600',
                    ];
                @endphp

                {{-- Mobile: card list --}}
                <div class="md:hidden divide-y divide-gray-100">
                    @foreach ($comments as $comment)
                        @php
                            $statusClass = $statusColors[$comment->status] ?? 'bg-gray-100 text-gray-600';

                            // Action buttons are rendered once and reused by the mobile card and the desktop table row.
                            ob_start();
                        @endphp
                        @if ($comment->status !== 'approved')
                            <form method="POST" action="{{ route('admin.comments.approve', $comment) }}" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center w-10 h-10 md:w-8 md:h-8 rounded-lg text-gray-500 bg-gray-50 md:bg-transparent hover:bg-green-50 hover:text-green-600 transition" title="{{ __('Approve') }}" aria-label="{{ __('Approve') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.comments.unapprove', $comment) }}" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center w-10 h-10 md:w-8 md:h-8 rounded-lg text-gray-500 bg-gray-50 md:bg-transparent hover:bg-amber-50 hover:text-amber-600 transition" title="{{ __('Unapprove') }}" aria-label="{{ __('Unapprove') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </form>
                        @endif

                        @if ($comment->status !== 'spam' && $comment->status !== 'trash')
                            <form method="POST" action="{{ route('admin.comments.spam-action', $comment) }}" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center w-10 h-10 md:w-8 md:h-8 rounded-lg text-gray-500 bg-gray-50 md:bg-transparent hover:bg-red-50 hover:text-red-600 transition" title="{{ __('Spam') }}" aria-label="{{ __('Spam') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                </button>
                            </form>
                        @endif

                        @if ($comment->status !== 'trash')
                            <form method="POST" action="{{ route('admin.comments.trash-action', $comment) }}" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center w-10 h-10 md:w-8 md:h-8 rounded-lg text-gray-500 bg-gray-50 md:bg-transparent hover:bg-gray-100 hover:text-gray-700 transition" title="{{ __('Trash') }}" aria-label="{{ __('Trash') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.comments.restore', $comment) }}" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center w-10 h-10 md:w-8 md:h-8 rounded-lg text-gray-500 bg-gray-50 md:bg-transparent hover:bg-green-50 hover:text-green-600 transition" title="{{ __('Restore') }}" aria-label="{{ __('Restore') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('admin.comments.show', $comment) }}"
                           class="inline-flex items-center justify-center w-10 h-10 md:w-8 md:h-8 rounded-lg text-gray-500 bg-gray-50 md:bg-transparent hover:bg-rj-purple/10 hover:text-rj-purple transition" title="{{ __('View') }}" aria-label="{{ __('View') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7S3.73 16.06 2.46 12z"/></svg>
                        </a>

                        <button type="button"
                                @click="confirmDelete({{ $comment->id }}, @js($comment->author_name ?: __('Anonymous')))"
                                class="inline-flex items-center justify-center w-10 h-10 md:w-8 md:h-8 rounded-lg text-gray-500 bg-gray-50 md:bg-transparent hover:bg-red-50 hover:text-red-600 transition" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l-1 13a2 2 0 01-2 2H9a2 2 0 01-2-2L6 7zM9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M10 11v7M14 11v7"/></svg>
                        </button>
                        @php $actionsHtml[$comment->id] = ob_get_clean(); @endphp

                        <div class="p-4">
                            <div class="flex items-start gap-3">
                                <input type="checkbox" :value="{{ $comment->id }}" x-model.number="selected"
                                       class="mt-2.5 w-5 h-5 flex-shrink-0 rounded border-gray-300 text-rj-purple focus:ring-rj-purple">

                                <img src="{{ $comment->avatar_url }}" alt="" class="w-10 h-10 rounded-full flex-shrink-0 border border-gray-200">

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="text-sm font-semibold text-gray-900 truncate">
                                            {{ $comment->author_name ?: __('Anonymous') }}
                                        </div>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium flex-shrink-0 {{ $statusClass }}">
                                            {{ $comment->statusLabel() }}
                                        </span>
                                    </div>
                                    @if ($comment->author_email)
                                        <a href="mailto:{{ $comment->author_email }}" class="text-xs text-gray-500 hover:text-rj-purple truncate block">
                                            {{ $comment->author_email }}
                                        </a>
                                    @endif
                                    <div class="text-xs text-gray-400 mt-0.5">
                                        {{ $comment->created_at->diffForHumans() }}
                                        @if ($comment->author_ip)
                                            · <span class="font-mono">{{ $comment->author_ip }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3">
                                @if ($comment->isReply())
                                    <div class="text-xs text-gray-500 mb-1 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                        {{ __('Reply to') }} {{ $comment->parent?->author_name ?: __('Anonymous') }}
                                    </div>
                                @endif

                                <div class="text-sm text-gray-700 break-words line-clamp-4">
                                    {{ Str::limit($comment->content, 200) }}
                                </div>

                                @if ($comment->post)
                                    <a href="{{ route('admin.posts.edit', $comment->post) }}"
                                       class="mt-2 inline-flex items-center gap-1.5 text-xs text-rj-purple hover:underline max-w-full">
                                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v8a2 2 0 01-2 2z"/></svg>
                                        <span class="truncate">{{ $comment->post->title }}</span>
                                    </a>
                                @endif
                            </div>

                            <div class="mt-3 flex items-center justify-between gap-1">
                                {!! $actionsHtml[$comment->id] !!}
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Desktop / tablet: table --}}
                <div class="hidden md:block">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="w-10 px-4 py-3">
                                    <input type="checkbox"
                                           @change="selected = $event.target.checked ? [{{ $comments->pluck('id')->implode(',') }}] : []"
                                           :checked="selected.length === {{ $comments->count() }} && {{ $comments->count() }} > 0"
                                           class="rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                </th>
                                <th class="text-start font-medium text-gray-600 px-4 py-3">{{ __('Author') }}</th>
                                <th class="text-start font-medium text-gray-600 px-4 py-3">{{ __('Comment') }}</th>
                                <th class="text-start font-medium text-gray-600 px-4 py-3 hidden lg:table-cell">{{ __('In Response To') }}</th>
                                <th class="text-center font-medium text-gray-600 px-4 py-3">{{ __('Status') }}</th>
                                <th class="text-end font-medium text-gray-600 px-4 py-3">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($comments as $comment)
                                @php $statusClass = $statusColors[$comment->status] ?? 'bg-gray-100 text-gray-600'; @endphp

                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-4 py-3 align-top">
                                        <input type="checkbox" :value="{{ $comment->id }}" x-model.number="selected"
                                               class="rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                    </td>

                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-start gap-3 min-w-0">
                                            <img src="{{ $comment->avatar_url }}" alt="" class="w-10 h-10 rounded-full flex-shrink-0 border border-gray-200">

                                            <div class="min-w-0">
                                                <div class="text-sm font-medium text-gray-900 truncate">
                                                    {{ $comment->author_name ?: __('Anonymous') }}
                                                </div>
                                                @if ($comment->author_email)
                                                    <a href="mailto:{{ $comment->author_email }}" class="text-xs text-gray-500 hover:text-rj-purple truncate block">
                                                        {{ $comment->author_email }}
                                                    </a>
                                                @endif
                                                @if ($comment->author_ip)
                                                    <div class="text-xs text-gray-400 mt-0.5 font-mono">{{ $comment->author_ip }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 align-top max-w-md">
                                        @if ($comment->isReply())
                                            <div class="text-xs text-gray-500 mb-1 inline-flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                                {{ __('Reply to') }} {{ $comment->parent?->author_name ?: __('Anonymous') }}
                                            </div>
                                        @endif

                                        <div class="text-sm text-gray-700 line-clamp-3 break-words">
                                            {{ Str::limit($comment->content, 200) }}
                                        </div>

                                        <div class="text-xs text-gray-400 mt-1.5">
                                            {{ $comment->created_at->diffForHumans() }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 align-top hidden lg:table-cell">
                                        @if ($comment->post)
                                            <a href="{{ route('admin.posts.edit', $comment->post) }}"
                                               class="text-sm text-rj-purple hover:underline line-clamp-2">
                                                {{ $comment->post->title }}
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">—</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 align-top text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                            {{ $comment->statusLabel() }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center justify-end gap-1">
                                            {!! $actionsHtml[$comment->id] !!}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($comments->hasPages())
                <div class="px-4 py-3 border-t border-gray-100">
                    {{ $comments->links() }}
                </div>
            @endif
        @endif

    </div>

    @foreach ($comments as $comment)
        <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" id="del-{{ $comment->id }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    {{-- AI panel: bottom sheet on mobile, centered modal on desktop --}}
    <div x-data="{
            aiOpen: false,
            aiLoading: false,
            aiStatus: null,
            async loadAiStatus() {
                this.aiLoading = true;
                try {
                    const res = await fetch('{{ route('admin.comments.ai.status') }}', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    this.aiStatus = await res.json();
                } catch (e) {
                    this.aiStatus = { enabled: false };
                } finally {
                    this.aiLoading = false;
                }
            }
         }"
         @open-ai-panel.window="aiOpen = true; loadAiStatus()"
         x-show="aiOpen" x-cloak
         class="fixed inset-0 z-[110] flex items-end sm:items-center justify-center sm:p-4"
         @keydown.escape.window="aiOpen = false">

        <div class="absolute inset-0 bg-black/50" @click="aiOpen = false"></div>

        <div class="relative bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl sm:max-w-lg w-full max-h-[90dvh] overflow-y-auto"
             style="padding-bottom: env(safe-area-inset-bottom, 0px);">
            <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex items-center justify-between gap-3 sticky top-0 bg-white rounded-t-2xl">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-rj-purple to-rj-pink flex items-center justify-center text-white flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l1.09 3.26L16 6.27l-2.91.97L12 10.5l-1.09-3.26L8 6.27l2.91-1.01L12 2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 15l.71 2.13L22 17.7l-2.29.71L19 20.5l-.71-2.09L16 17.7l2.29-.57L19 15z"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 14l.71 2.13L8 16.7l-2.29.71L5 19.5l-.71-2.09L2 16.7l2.29-.57L5 14z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base font-semibold text-gray-900">{{ __('AI Comment Management') }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ __('Automate moderation and replies.') }}</p>
                    </div>
                </div>
                <button type="button" @click="aiOpen = false" class="flex-shrink-0 w-9 h-9 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:text-gray-700" aria-label="{{ __('Close') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-4 sm:p-6 space-y-3">
                <div x-show="aiLoading" class="text-center py-4">
                    <svg class="w-6 h-6 mx-auto text-rj-purple animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                </div>

                <template x-if="!aiLoading && aiStatus && !aiStatus.enabled">
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 text-sm text-amber-900">
                        {{ __('AI is not configured. Go to Settings → AI to add your OpenRouter API key.') }}
                    </div>
                </template>

                <template x-if="!aiLoading && aiStatus && aiStatus.enabled">
                    <div class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-gray-50 rounded-lg p-3 text-center">
                                <div class="text-xs text-gray-500 uppercase">{{ __('Pending') }}</div>
                                <div class="text-xl font-bold text-amber-600 mt-1" x-text="aiStatus.pending_count"></div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-3 text-center">
                                <div class="text-xs text-gray-500 uppercase">{{ __('Spam') }}</div>
                                <div class="text-xl font-bold text-red-600 mt-1" x-text="aiStatus.spam_count"></div>
                            </div>
                        </div>

                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 text-xs text-blue-800 leading-relaxed">
                            {{ __('AI moderation tools are in development. Coming soon:') }}
                            <ul class="mt-2 ms-4 list-disc space-y-0.5">
                                <li>{{ __('Auto-classify pending comments') }}</li>
                                <li>{{ __('Detect spam with AI') }}</li>
                                <li>{{ __('Suggest replies to comments') }}</li>
                                <li>{{ __('Sentiment analysis') }}</li>
                            </ul>
                        </div>
                    </div>
                </template>
            </div>

            <div class="px-4 sm:px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button" @click="aiOpen = false"
                        class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-lg bg-gray-100 sm:bg-transparent text-sm font-medium text-gray-700 sm:text-gray-600 hover:text-gray-900">
                    {{ __('Close') }}
                </button>
            </div>
        </div>
    </div>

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
function commentsPage() {
    return {
        selected: [],
        bulkAction: '',

        confirm: {
            show: false,
            title: '',
            message: '',
            confirmLabel: '{{ __('Delete') }}',
            onConfirm: null,
        },

        applyBulk() {
            if (!this.bulkAction) {
                return;
            }

            if (this.selected.length === 0) {
                return;
            }

            if (this.bulkAction === 'delete') {
                this.confirm = {
                    show: true,
                    title: '{{ __('Permanently delete selected comments?') }}',
                    message: '{{ __('Are you sure you want to permanently delete') }} ' + this.selected.length + ' {{ __('comment(s)? This action cannot be undone.') }}',
                    confirmLabel: '{{ __('Delete Permanently') }}',
                    onConfirm: () => {
                        this.confirm.show = false;
                        document.getElementById('bulk-form').submit();
                    },
                };
                return;
            }

            document.getElementById('bulk-form').submit();
        },

        confirmDelete(id, authorName) {
            this.confirm = {
                show: true,
                title: '{{ __('Permanently delete comment?') }}',
                message: '{{ __('Are you sure you want to permanently delete the comment by') }} "' + authorName + '"? {{ __('This action cannot be undone.') }}',
                confirmLabel: '{{ __('Delete') }}',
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