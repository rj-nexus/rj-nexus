@extends('admin.layouts.app')

@section('title', $type === 'page' ? __('Pages') : __('Posts'))

@section('content')
@php
    $rjTitleMax = 120;
    $rjSlugMax = 100;

    $rjFlagUrl = function (string $code) {
        static $cache = [];
        if (array_key_exists($code, $cache)) {
            return $cache[$code];
        }

        $names = array_values(array_unique(array_filter([
            $code,
            strtolower($code),
            str_replace('_', '-', strtolower($code)),
            strtolower(preg_split('/[-_]/', $code)[0] ?? ''),
        ])));

        foreach ($names as $n) {
            foreach (['svg', 'webp', 'png', 'jpg', 'jpeg', 'gif', 'avif'] as $e) {
                if (file_exists(public_path("images/flags/{$n}.{$e}"))) {
                    return $cache[$code] = asset("images/flags/{$n}.{$e}");
                }
            }
        }

        return $cache[$code] = null;
    };

    $rjTexts = [
        'trashTitle' => __('Move to trash?'),
        'trashText' => __('The post will be moved to trash. You can restore it later.'),
        'trashLabel' => __('Move to Trash'),
        'deleteTitle' => __('Delete permanently?'),
        'deleteText' => __('This cannot be undone.'),
        'deleteLabel' => __('Delete'),
        'bulkTrashText' => __(':n item(s) will be moved to trash.'),
        'bulkDeleteText' => __(':n item(s) will be permanently deleted. This cannot be undone.'),
        'failed' => __('Failed to save.'),
        'network' => __('Network error.'),
    ];
@endphp

<style>
    .rj-qflag { display: inline-block; flex-shrink: 0; width: 22px; height: 22px; border-radius: 50%; object-fit: cover; background: #e2e8f0; box-shadow: 0 0 0 1px rgba(15, 23, 42, .08), 0 2px 5px -1px rgba(15, 23, 42, .18); transition: box-shadow .2s, transform .2s; }
    .rj-qflag-ph { display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 700; text-transform: uppercase; color: #64748b; }
    .rj-qtab { display: inline-flex; align-items: center; gap: 8px; padding: 4px 12px 4px 4px; border-radius: 999px; border: 1px solid #e5e7eb; background: #fff; color: #4b5563; font-size: 12px; font-weight: 600; letter-spacing: .02em; text-transform: uppercase; cursor: pointer; transition: border-color .2s, background .2s, color .2s; }
    .rj-qtab:hover { border-color: rgba(139, 92, 246, .5); background: #faf5ff; }
    .rj-qtab.is-on { border-color: #8b5cf6; background: rgba(139, 92, 246, .08); color: #7c3aed; }
    .rj-qtab.is-on .rj-qflag { box-shadow: 0 0 0 2px #8b5cf6, 0 0 0 4px rgba(139, 92, 246, .2); transform: scale(1.05); }
    .rj-qtab-dot { width: 6px; height: 6px; border-radius: 50%; background: #ec4899; }

    .rj-mobonly { display: none; }
    .rj-kebab { display: none; }
    .rj-acts-head, .rj-acts-close { display: none; }
    .rj-sheet-back { position: fixed; inset: 0; z-index: 9998; background: rgba(15, 23, 42, .5); -webkit-backdrop-filter: blur(3px); backdrop-filter: blur(3px); }
    @keyframes rj-sheet-up { from { transform: translateY(100%); } to { transform: none; } }
    @media (min-width: 768px) { .rj-sheet-back { display: none !important; } }

    @media (max-width: 767px) {
        .rj-mobonly { display: flex; }

        .rj-hd-actions { width: 100%; flex-wrap: wrap; }
        .rj-hd-actions > a { flex: 1 1 100%; justify-content: center; }

        .rj-scards { gap: 10px; }
        .rj-scards > a { padding: 14px; }
        .rj-scards > a:last-child:nth-child(odd) { grid-column: 1 / -1; }

        .rj-fsearch { flex: 1 1 100% !important; width: 100%; min-width: 0 !important; max-width: none !important; }
        .rj-fsel { flex: 1 1 140px; min-width: 0; max-width: 100%; }
        .rj-fbtn { flex: 1 1 auto; }

        .rj-bulk > select { flex: 1 1 150px; min-width: 0; }
        .rj-bulk > button { flex: 1 1 auto; }

        .rj-selall { align-items: center; gap: 10px; padding: 10px 16px; border-bottom: 1px solid #f3f4f6; background: #f9fafb; font-size: 12px; font-weight: 500; color: #4b5563; }

        .rj-pt, .rj-pt tbody { display: block; width: 100%; }
        .rj-pt thead { display: none; }

        .rj-pt tr.rj-row {
            display: grid;
            grid-template-columns: 24px minmax(0, 1fr) 36px;
            column-gap: 12px;
            row-gap: 10px;
            align-items: start;
            padding: 14px;
        }
        .rj-pt tr.rj-row > td {
            display: block;
            padding: 0 !important;
            max-width: none !important;
            overflow: visible !important;
        }
        .rj-pt td.rj-c-check { grid-column: 1; grid-row: 1; padding-top: 2px !important; }
        .rj-pt td.rj-c-title { grid-column: 2; grid-row: 1; min-width: 0; }
        .rj-pt td.rj-c-act { grid-column: 3; grid-row: 1; justify-self: end; }

        .rj-kebab { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; margin: -4px -4px 0 0; padding: 0; border: 0; border-radius: 10px; background: transparent; color: #6b7280; cursor: pointer; }
        .rj-kebab:active { background: #f3f4f6; }

        .rj-pt .rj-acts {
            display: none;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            gap: 2px;
            padding: 8px 12px calc(12px + env(safe-area-inset-bottom, 0px));
            max-height: 80vh;
            overflow-y: auto;
            border-radius: 20px 20px 0 0;
            background: #fff;
            box-shadow: 0 -20px 50px -10px rgba(15, 23, 42, .35);
            animation: rj-sheet-up .28s cubic-bezier(.2, .8, .2, 1);
        }
        .rj-pt .rj-acts.is-open { display: flex; }
        .rj-pt .rj-acts::before { content: ""; align-self: center; width: 36px; height: 4px; margin: 2px 0 10px; border-radius: 4px; background: #e5e7eb; }
        .rj-pt .rj-acts-head { display: block; margin-bottom: 6px; padding: 0 12px 10px; border-bottom: 1px solid #f3f4f6; overflow: hidden; color: #6b7280; font-size: 13px; font-weight: 600; text-overflow: ellipsis; white-space: nowrap; }
        .rj-pt .rj-acts > a,
        .rj-pt .rj-acts > button { display: flex; align-items: center; justify-content: flex-start; gap: 14px; width: 100%; height: auto; padding: 13px 12px; border-radius: 12px; background: transparent; color: #111827; font-size: 15px; font-weight: 500; text-align: start; }
        .rj-pt .rj-acts > a::after,
        .rj-pt .rj-acts > button::after { content: attr(aria-label); }
        .rj-pt .rj-acts > a:active,
        .rj-pt .rj-acts > button:active { background: #f3f4f6; }
        .rj-pt .rj-acts svg { width: 20px; height: 20px; flex-shrink: 0; }
        .rj-pt .rj-acts .rj-danger { color: #dc2626; }
        .rj-pt .rj-acts > .rj-acts-close { justify-content: center; margin-top: 6px; background: #f3f4f6; color: #374151; }
        .rj-pt .rj-acts > .rj-acts-close::after { content: none; }

        .rj-pt .rj-ttl {
            display: -webkit-box !important;
            white-space: normal !important;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .rj-pt tr.rj-qrow { display: block; }
        .rj-pt tr.rj-qrow > td { display: block; padding: 16px 14px !important; }
        .rj-pt tr.rj-qrow form .flex.items-center.justify-between > div:last-child { width: 100%; }
        .rj-pt tr.rj-qrow form .flex.items-center.justify-between > div:last-child > * { flex: 1 1 0; justify-content: center; }
        .rj-pt tr.rj-qrow select,
        .rj-pt tr.rj-qrow input[type="text"] { font-size: 16px; }

        .rj-empty { padding: 40px 20px !important; }
        .rj-pager { overflow-x: auto; }
    }
</style>

<div class="space-y-6" x-data="postsList()" @keydown.escape.window="closeConfirm(); sheetId = null" @pageshow.window="busy = false; sheetId = null">

    <div class="flex items-center justify-between gap-4 flex-wrap">
        <div>
            <h2 class="text-base font-semibold text-gray-900">{{ $type === 'page' ? __('Pages') : __('Posts') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('Manage your content, drafts, and scheduled items.') }}</p>
        </div>

        <div class="rj-hd-actions flex items-center gap-3">
            @if ($type !== 'page')
                <a href="{{ route('admin.tools.marketing') }}"
                   class="group relative inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-rj-purple/10 backdrop-blur-md border border-rj-purple/30 text-sm font-bold text-rj-purple transition-all duration-300 hover:bg-gradient-to-r hover:from-rj-purple hover:to-rj-pink hover:text-white hover:border-transparent hover:shadow-lg hover:shadow-rj-purple/40 overflow-hidden">

                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/50 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>

                    <svg class="w-4 h-4 text-rj-pink group-hover:text-white group-hover:scale-110 group-hover:rotate-12 transition-all duration-300 relative z-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    <span class="relative z-10">{{ __('Create Marketing Post') }}</span>
                </a>
            @endif

            <a href="{{ route('admin.posts.create', ['type' => $type]) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                {{ __('Add New') }}
            </a>
        </div>
    </div>

    <div class="rj-scards grid grid-cols-2 lg:grid-cols-5 gap-4">
        @php
            $statusCards = [
                ['key' => 'all', 'label' => __('All'), 'value' => $counts['all'], 'color' => 'text-gray-900'],
                ['key' => 'published', 'label' => __('Published'), 'value' => $counts['published'], 'color' => 'text-green-600'],
                ['key' => 'draft', 'label' => __('Draft'), 'value' => $counts['draft'], 'color' => 'text-amber-600'],
                ['key' => 'scheduled', 'label' => __('Scheduled'), 'value' => $counts['scheduled'], 'color' => 'text-blue-600'],
                ['key' => 'trash', 'label' => __('Trash'), 'value' => $counts['trash'], 'color' => 'text-red-600'],
            ];
        @endphp

        @foreach ($statusCards as $card)
            <a href="{{ route('admin.posts.index', array_filter(['type' => $type, 'status' => $card['key'], 'category' => request('category'), 'tag' => request('tag'), 'q' => request('q')])) }}"
               class="bg-white rounded-lg shadow-sm border {{ $status === $card['key'] ? 'border-rj-purple ring-1 ring-rj-purple/20' : 'border-gray-100' }} p-5 hover:border-rj-purple/50 transition">
                <div class="text-xs text-gray-500 uppercase tracking-wide">{{ $card['label'] }}</div>
                <div class="text-2xl font-bold {{ $card['color'] }} mt-1">{{ number_format($card['value']) }}</div>
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">

        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between gap-3 flex-wrap">
            <form method="GET" action="{{ route('admin.posts.index') }}" class="flex items-center gap-3 flex-1 min-w-[200px] flex-wrap">
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="status" value="{{ $status }}">

                <div class="rj-fsearch relative flex-1 min-w-[200px] max-w-md">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="{{ __('Search posts...') }}"
                           class="w-full pl-10 pr-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                </div>

                <select name="category" class="rj-fsel rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                    <option value="">{{ __('All Categories') }}</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <select name="tag" class="rj-fsel rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                    <option value="">{{ __('All Tags') }}</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}" {{ request('tag') == $tag->id ? 'selected' : '' }}>{{ $tag->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="rj-fbtn px-3 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-sm font-medium text-gray-700 transition">
                    {{ __('Filter') }}
                </button>

                @if (request()->hasAny(['q', 'category', 'tag']))
                    <a href="{{ route('admin.posts.index', ['type' => $type, 'status' => $status]) }}"
                       class="text-sm text-gray-500 hover:text-gray-900">{{ __('Clear') }}</a>
                @endif
            </form>

            @if ($posts->total() > 0)
                <div class="text-xs text-gray-500">{{ $posts->total() }} {{ __('item(s)') }}</div>
            @endif
        </div>

        @if ($posts->isEmpty())
            <div class="rj-empty p-16 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v8a2 2 0 01-2 2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 4v6h6M8 13h8M8 17h5"/></svg>
                <p class="mt-4 text-sm text-gray-500">
                    @if (request('q') || request('category') || request('tag'))
                        {{ __('No posts match your filters.') }}
                    @elseif ($status === 'trash')
                        {{ __('Trash is empty.') }}
                    @else
                        {{ __('No posts yet. Create your first one.') }}
                    @endif
                </p>
                <a href="{{ route('admin.posts.create', ['type' => $type]) }}"
                   class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Create First Post') }}
                </a>
            </div>
        @else
            <div x-show="selected.length > 0" x-cloak class="rj-bulk px-4 py-2.5 border-b border-gray-100 bg-rj-purple/5 flex items-center gap-3 flex-wrap">
                <span class="text-xs text-gray-600"><b x-text="selected.length"></b> {{ __('selected') }}</span>

                <select x-model="bulkAction" class="rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-xs">
                    <option value="">{{ __('Bulk Actions') }}</option>
                    <option value="publish">{{ __('Publish') }}</option>
                    <option value="draft">{{ __('Move to Draft') }}</option>
                    <option value="sticky">{{ __('Mark Sticky') }}</option>
                    <option value="unsticky">{{ __('Unmark Sticky') }}</option>
                    <option value="trash">{{ __('Move to Trash') }}</option>
                    <option value="delete">{{ __('Delete Permanently') }}</option>
                </select>

                <button type="button" @click="askBulk()" :disabled="!bulkAction || busy"
                        class="px-3 py-1.5 rounded-lg bg-gray-900 text-white text-xs font-medium hover:bg-gray-800 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ __('Apply') }}
                </button>
            </div>

            <label class="rj-selall rj-mobonly">
                <input type="checkbox"
                       @change="selected = $event.target.checked ? @js($posts->pluck('id')->values()->all()) : []"
                       :checked="selected.length === {{ $posts->count() }} && {{ $posts->count() }} > 0"
                       class="rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                <span>{{ __('Select all') }}</span>
            </label>

            <table class="rj-pt w-full text-sm table-fixed" style="table-layout:fixed;width:100%;">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="w-10 px-4 py-3">
                            <input type="checkbox"
                                   aria-label="{{ __('Select all') }}"
                                   @change="selected = $event.target.checked ? @js($posts->pluck('id')->values()->all()) : []"
                                   :checked="selected.length === {{ $posts->count() }} && {{ $posts->count() }} > 0"
                                   class="rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                        </th>
                        <th class="text-left font-medium text-gray-600 px-4 py-3" style="width:auto;">{{ __('Title') }}</th>
                        <th class="w-40 text-left font-medium text-gray-600 px-4 py-3 hidden lg:table-cell">{{ __('Author') }}</th>
                        <th class="w-48 text-left font-medium text-gray-600 px-4 py-3 hidden xl:table-cell">{{ __('Categories / Tags') }}</th>
                        <th class="w-24 text-center font-medium text-gray-600 px-4 py-3 hidden md:table-cell">{{ __('Comments') }}</th>
                        <th class="w-32 text-left font-medium text-gray-600 px-4 py-3 hidden md:table-cell">{{ __('Date') }}</th>
                        <th class="w-52 text-right font-medium text-gray-600 px-3 py-3">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($posts as $post)
                        @php
                            $rjMobDate = $post->status === 'scheduled' && $post->published_at
                                ? $post->published_at->format('M d, Y H:i')
                                : ($post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y'));
                        @endphp
                        <tr class="rj-row hover:bg-gray-50/50 transition" :class="quickEditId === {{ $post->id }} ? 'bg-blue-50/40' : ''">
                            <td class="rj-c-check px-4 py-3">
                                <input type="checkbox" :value="{{ $post->id }}" x-model.number="selected"
                                       aria-label="{{ __('Select') }}"
                                       class="rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                            </td>

                            <td class="rj-c-title px-4 py-3" style="max-width:0;overflow:hidden;">
                                <div class="flex items-start gap-3" style="min-width:0;">
                                    @if ($post->featured_image)
                                        <img src="{{ Str::startsWith($post->featured_image, 'http') ? $post->featured_image : asset($post->featured_image) }}"
                                             alt="" loading="lazy" class="w-12 h-12 rounded-lg object-cover flex-shrink-0 border border-gray-200">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-rj-purple/15 to-rj-pink/15 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5 text-rj-purple/60" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v8a2 2 0 01-2 2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 4v6h6"/></svg>
                                        </div>
                                    @endif

                                    <div class="flex-1" style="min-width:0;overflow:hidden;">
                                        <div class="flex items-center gap-2" style="min-width:0;">
                                            @if ($post->is_sticky)
                                                <span title="{{ __('Sticky') }}" class="text-amber-500 flex-shrink-0">
                                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                                </span>
                                            @endif

                                            <a href="{{ route('admin.posts.edit', $post) }}"
                                               class="rj-ttl block flex-1 text-sm font-medium text-gray-900 hover:text-rj-purple" style="min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"
                                               title="{{ $post->title ?: __('(no title)') }}">
                                                {{ $post->title ?: __('(no title)') }}
                                            </a>

                                            @if ($post->status === 'draft')
                                                <span class="px-1.5 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-700 flex-shrink-0">{{ __('Draft') }}</span>
                                            @elseif ($post->status === 'scheduled')
                                                <span class="px-1.5 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 flex-shrink-0">{{ __('Scheduled') }}</span>
                                            @elseif ($post->status === 'trash')
                                                <span class="px-1.5 py-0.5 rounded text-xs font-medium bg-red-50 text-red-700 flex-shrink-0">{{ __('Trash') }}</span>
                                            @endif
                                        </div>

                                        <div class="text-xs text-gray-500 mt-0.5" style="min-width:0;overflow:hidden;" title="/{{ $post->slug }}">
                                            <code class="font-mono" style="display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">/{{ $post->slug }}</code>
                                        </div>

                                        <div class="rj-mobonly flex-wrap items-center gap-x-3 gap-y-1 mt-1.5 text-xs text-gray-500">
                                            <span>{{ $post->author->name ?? '—' }}</span>
                                            <span>{{ $rjMobDate }}</span>
                                            <span class="inline-flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                                {{ $post->comments_count ?? 0 }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-3 hidden lg:table-cell">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-rj-purple to-rj-pink flex items-center justify-center text-white text-xs font-semibold flex-shrink-0">
                                        {{ strtoupper(substr($post->author->name ?? '?', 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-gray-700 truncate">{{ $post->author->name ?? '—' }}</span>
                                </div>
                            </td>

                            <td class="px-4 py-3 hidden xl:table-cell">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($post->categories->take(2) as $cat)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-rj-purple/10 text-rj-purple text-xs font-medium truncate max-w-[80px]">
                                            {{ $cat->name }}
                                        </span>
                                    @endforeach

                                    @if ($post->categories->count() > 2)
                                        <span class="text-xs text-gray-400">+{{ $post->categories->count() - 2 }}</span>
                                    @endif

                                    @if ($post->categories->isEmpty() && $post->tags->isEmpty())
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-4 py-3 hidden md:table-cell text-center">
                                <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    {{ $post->comments_count ?? 0 }}
                                </span>
                            </td>

                            <td class="px-4 py-3 hidden md:table-cell">
                                <div class="text-xs text-gray-600 whitespace-nowrap">
                                    @if ($post->status === 'scheduled' && $post->published_at)
                                        <div class="text-blue-600 font-medium">{{ __('Scheduled') }}</div>
                                        <div>{{ $post->published_at->format('M d, Y H:i') }}</div>
                                    @elseif ($post->published_at)
                                        <div>{{ $post->published_at->format('M d, Y') }}</div>
                                        <div class="text-gray-400">{{ $post->published_at->format('H:i') }}</div>
                                    @else
                                        <div>{{ $post->created_at->format('M d, Y') }}</div>
                                        <div class="text-gray-400">{{ __('Last modified') }}</div>
                                    @endif
                                </div>
                            </td>

                            <td class="rj-c-act px-3 py-3">
                                <button type="button" class="rj-kebab" @click="sheetId = {{ $post->id }}" aria-label="{{ __('Actions') }}" aria-haspopup="true">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="12" cy="19" r="1.8"/></svg>
                                </button>
                                <div class="rj-acts flex items-center justify-end gap-0.5" :class="sheetId === {{ $post->id }} ? 'is-open' : ''" @click="if ($event.target.closest('a, button')) sheetId = null">
                                    <div class="rj-acts-head">{{ $post->title ?: __('(no title)') }}</div>
                                    @if ($post->status === 'trash')
                                        <button type="button"
                                                @click="rowSubmit(@js(route('admin.posts.restore', $post)), 'POST')"
                                                :disabled="busy"
                                                class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-gray-500 hover:bg-green-50 hover:text-green-600 transition disabled:opacity-50"
                                                title="{{ __('Restore') }}" aria-label="{{ __('Restore') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        </button>

                                        <button type="button"
                                                @click="ask({ title: T.deleteTitle, text: T.deleteText, label: T.deleteLabel, danger: true, run: () => rowSubmit(@js(route('admin.posts.destroy', $post)), 'DELETE') })"
                                                class="rj-danger inline-flex items-center justify-center w-7 h-7 rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-600 transition"
                                                title="{{ __('Delete Permanently') }}" aria-label="{{ __('Delete Permanently') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                        </button>
                                    @else
                                        <button type="button"
                                                @click="quickEditId = (quickEditId === {{ $post->id }} ? null : {{ $post->id }})"
                                                class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition"
                                                :class="quickEditId === {{ $post->id }} ? 'bg-blue-100 text-blue-600' : ''"
                                                title="{{ __('Quick Edit') }}" aria-label="{{ __('Quick Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        </button>

                                        <a href="{{ route('admin.posts.edit', $post) }}"
                                           class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-gray-500 hover:bg-rj-purple/10 hover:text-rj-purple transition"
                                           title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </a>

                                        <a href="{{ route('admin.posts.show', $post) }}"
                                           class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition"
                                           title="{{ __('View') }}" aria-label="{{ __('View') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.46 12C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7c-1.27 4.06-5.06 7-9.54 7S3.73 16.06 2.46 12z"/></svg>
                                        </a>

                                        @if ($post->status === 'published' && $post->public_url)
                                            <a href="{{ $post->public_url }}" target="_blank" rel="noopener"
                                               class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-gray-500 hover:bg-emerald-50 hover:text-emerald-600 transition"
                                               title="{{ __('View Site') }}" aria-label="{{ __('View Site') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            </a>
                                        @endif

                                        <button type="button"
                                                @click="rowSubmit(@js(route('admin.posts.duplicate', $post)), 'POST')"
                                                :disabled="busy"
                                                class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition disabled:opacity-50"
                                                title="{{ __('Duplicate') }}" aria-label="{{ __('Duplicate') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        </button>

                                        <button type="button"
                                                @click="ask({ title: T.trashTitle, text: T.trashText, label: T.trashLabel, danger: true, run: () => rowSubmit(@js(route('admin.posts.trash-action', $post)), 'POST') })"
                                                class="rj-danger inline-flex items-center justify-center w-7 h-7 rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-600 transition"
                                                title="{{ __('Move to Trash') }}" aria-label="{{ __('Move to Trash') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                        </button>
                                    @endif
                                    <button type="button" class="rj-acts-close">{{ __('Cancel') }}</button>
                                </div>
                            </td>
                        </tr>

                        @if ($post->status !== 'trash')
                            <tr class="rj-qrow" x-show="quickEditId === {{ $post->id }}" x-cloak>
                                <td colspan="7" class="px-4 py-5 bg-gradient-to-b from-blue-50/60 to-white border-b border-blue-100">
                                    <form method="POST" action="{{ route('admin.posts.quick-edit', $post) }}"
                                          x-data="{ lang: @js($baseLocale) }"
                                          @submit.prevent="quickSave($el)">
                                        @csrf

                                        <div class="flex items-center gap-2 mb-4">
                                            <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                            <h4 class="text-sm font-bold text-gray-900 flex-shrink-0">{{ __('Quick Edit') }}</h4>
                                            <span class="text-xs text-gray-500 truncate min-w-0">— {{ $post->title ?: __('(no title)') }}</span>
                                        </div>

                                        <div class="flex flex-wrap gap-2 mb-4">
                                            @foreach ($locales as $locale)
                                                @php $flag = $rjFlagUrl($locale); @endphp
                                                <button type="button"
                                                        @click="lang = @js($locale)"
                                                        :class="lang === @js($locale) ? 'is-on' : ''"
                                                        class="rj-qtab"
                                                        title="{{ rj_lang_name($locale) }}">
                                                    @if ($flag)
                                                        <img src="{{ $flag }}" alt="" class="rj-qflag" loading="lazy" draggable="false">
                                                    @else
                                                        <span class="rj-qflag rj-qflag-ph" aria-hidden="true">{{ substr($locale, 0, 2) }}</span>
                                                    @endif
                                                    <span>{{ strtoupper($locale) }}</span>
                                                    @if ($locale === $baseLocale)
                                                        <span class="rj-qtab-dot"></span>
                                                    @endif
                                                </button>
                                            @endforeach
                                        </div>

                                        <div class="mb-4">
                                            @foreach ($locales as $locale)
                                                @php
                                                    $t = $post->translations->firstWhere('locale', $locale);
                                                    $isBase = $locale === $baseLocale;
                                                @endphp
                                                <div x-show="lang === @js($locale)" @if (! $isBase) x-cloak @endif
                                                     class="grid grid-cols-1 md:grid-cols-2 gap-3 max-w-3xl">
                                                    <div class="min-w-0">
                                                        <label class="block text-[11px] font-medium text-gray-500 mb-1">{{ __('Title') }}</label>
                                                        <input type="text"
                                                               name="{{ $isBase ? 'title' : "translations[{$locale}][title]" }}"
                                                               value="{{ $isBase ? $post->title : ($t?->title) }}"
                                                               maxlength="{{ $rjTitleMax }}"
                                                               placeholder="{{ __('Title') }}"
                                                               class="w-full text-sm rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                                                    </div>

                                                    <div class="min-w-0">
                                                        <label class="block text-[11px] font-medium text-gray-500 mb-1">{{ __('Slug') }}</label>
                                                        <input type="text"
                                                               name="{{ $isBase ? 'slug' : "translations[{$locale}][slug]" }}"
                                                               value="{{ $isBase ? $post->slug : ($t?->slug) }}"
                                                               maxlength="{{ $rjSlugMax }}"
                                                               spellcheck="false"
                                                               placeholder="{{ __('Slug') }}"
                                                               @blur="$el.value = slugify($el.value, {{ $rjSlugMax }})"
                                                               class="w-full text-sm font-mono rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="flex items-center justify-between gap-3 flex-wrap">
                                            <div class="flex items-center gap-2">
                                                <label class="text-xs font-medium text-gray-700">{{ __('Status') }}:</label>
                                                <select name="status" class="text-sm rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                                                    <option value="draft" {{ $post->status === 'draft' ? 'selected' : '' }}>{{ __('Draft') }}</option>
                                                    <option value="published" {{ $post->status === 'published' ? 'selected' : '' }}>{{ __('Published') }}</option>
                                                    <option value="scheduled" {{ $post->status === 'scheduled' ? 'selected' : '' }}>{{ __('Scheduled') }}</option>
                                                </select>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <button type="button"
                                                        @click="quickEditId = null"
                                                        class="px-4 py-1.5 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                                                    {{ __('Cancel') }}
                                                </button>
                                                <button type="submit"
                                                        :disabled="quickSaving"
                                                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition disabled:opacity-60">
                                                    <svg x-show="!quickSaving" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                    <svg x-show="quickSaving" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/></svg>
                                                    <span x-text="quickSaving ? @js(__('Saving...')) : @js(__('Update'))"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>

            @if ($posts->hasPages())
                <div class="rj-pager px-4 py-3 border-t border-gray-100">
                    {{ $posts->links() }}
                </div>
            @endif
        @endif

    </div>

    <div class="rj-sheet-back" x-show="sheetId" x-cloak x-transition.opacity @click="sheetId = null"></div>

    <form x-ref="actForm" method="POST" action="" class="hidden">
        @csrf
        <input type="hidden" name="_method" x-ref="actMethod" value="POST">
    </form>

    <form x-ref="bulkForm" method="POST" action="{{ route('admin.posts.bulk') }}" class="hidden">
        @csrf
        <template x-for="id in selected" :key="id">
            <input type="hidden" name="ids[]" :value="id">
        </template>
        <input type="hidden" name="action" :value="bulkAction">
    </form>

    <div x-show="confirmBox.open" x-cloak
         class="fixed inset-0 flex items-center justify-center p-4"
         style="z-index: 9999;"
         role="alertdialog" aria-modal="true" aria-labelledby="rj-confirm-title" aria-describedby="rj-confirm-text">

        <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"
             x-show="confirmBox.open"
             x-transition.opacity
             @click="closeConfirm()"></div>

        <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-2xl p-6 text-center"
             x-show="confirmBox.open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">

            <div class="mx-auto w-12 h-12 rounded-full flex items-center justify-center mb-4"
                 :class="confirmBox.danger ? 'bg-red-50 text-red-600' : 'bg-rj-purple/10 text-rj-purple'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
            </div>

            <h3 id="rj-confirm-title" class="text-base font-semibold text-gray-900" x-text="confirmBox.title"></h3>
            <p id="rj-confirm-text" class="mt-1.5 text-sm text-gray-500" x-text="confirmBox.text"></p>

            <div class="mt-6 flex items-center justify-center gap-3">
                <button type="button" x-ref="confirmCancel" @click="closeConfirm()"
                        class="px-4 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                    {{ __('Cancel') }}
                </button>
                <button type="button" @click="runConfirm()"
                        class="px-4 py-2 rounded-lg text-white text-sm font-medium transition"
                        :class="confirmBox.danger ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-900 hover:bg-gray-800'"
                        x-text="confirmBox.label"></button>
            </div>
        </div>
    </div>

</div>

<script>
function postsList() {
    const T = @js($rjTexts);

    return {
        T: T,
        selected: [],
        bulkAction: '',
        quickEditId: null,
        quickSaving: false,
        busy: false,
        sheetId: null,
        confirmBox: { open: false, title: '', text: '', label: '', danger: true, run: null },

        init() {
            this.$watch('sheetId', (v) => {
                if (window.innerWidth < 768) document.body.style.overflow = v ? 'hidden' : '';
            });
        },

        ask(options) {
            this.confirmBox = Object.assign({ open: true, danger: true, run: null }, options);
            this.$nextTick(() => {
                if (this.$refs.confirmCancel) this.$refs.confirmCancel.focus();
            });
        },

        closeConfirm() {
            this.confirmBox.open = false;
        },

        runConfirm() {
            const run = this.confirmBox.run;
            this.confirmBox.open = false;
            if (typeof run === 'function') run();
        },

        rowSubmit(url, method) {
            if (this.busy) return;
            this.busy = true;
            this.$refs.actForm.action = url;
            this.$refs.actMethod.value = method;
            this.$refs.actForm.submit();
        },

        askBulk() {
            if (!this.selected.length || !this.bulkAction || this.busy) return;

            const n = this.selected.length;

            if (this.bulkAction === 'delete') {
                this.ask({
                    title: T.deleteTitle,
                    text: T.bulkDeleteText.replace(':n', n),
                    label: T.deleteLabel,
                    danger: true,
                    run: () => this.submitBulk()
                });
                return;
            }

            if (this.bulkAction === 'trash') {
                this.ask({
                    title: T.trashTitle,
                    text: T.bulkTrashText.replace(':n', n),
                    label: T.trashLabel,
                    danger: true,
                    run: () => this.submitBulk()
                });
                return;
            }

            this.submitBulk();
        },

        submitBulk() {
            if (this.busy) return;
            this.busy = true;
            this.$refs.bulkForm.submit();
        },

        slugify(value, max) {
            return String(value || '')
                .trim()
                .toLowerCase()
                .replace(/\s+/g, '-')
                .replace(/[^\p{L}\p{N}\-_]+/gu, '')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '')
                .slice(0, max)
                .replace(/-$/, '');
        },

        async quickSave(formEl) {
            if (this.quickSaving) return;
            this.quickSaving = true;

            try {
                const res = await fetch(formEl.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(formEl)
                });

                if (res.status === 422) {
                    const err = await res.json();
                    alert(Object.values(err.errors || {}).flat().join('\n') || T.failed);
                    return;
                }

                const data = await res.json();

                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || T.failed);
                }
            } catch (e) {
                alert(T.network);
            } finally {
                this.quickSaving = false;
            }
        }
    };
}
</script>
@endsection