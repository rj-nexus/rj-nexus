@extends('admin.layouts.app')

@section('title', __('Newsletter Subscribers'))

@section('content')
<div class="max-w-7xl mx-auto space-y-4 sm:space-y-6" x-data="newsletterPage()">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
        <div class="min-w-0">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">{{ __('Newsletter Subscribers') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('Manage your subscribers and send them emails.') }}</p>
        </div>
        <button type="button" @click="showSendModal = true" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-xl bg-gradient-to-r from-rj-purple to-rj-pink text-white font-medium hover:opacity-90 transition shadow-sm">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            {{ __('Send Newsletter') }}
        </button>
    </div>

    @if(session('success'))
        <div class="p-3 sm:p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-3 sm:p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Stats: 2 cols on mobile, last card spans full width --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-3 sm:gap-4 min-w-0">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs sm:text-sm font-medium text-gray-500 truncate">{{ __('Total Subscribers') }}</p>
                <p class="text-xl sm:text-2xl font-bold text-gray-900">{{ $totalCount }}</p>
            </div>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-3 sm:gap-4 min-w-0">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs sm:text-sm font-medium text-gray-500 truncate">{{ __('Active') }}</p>
                <p class="text-xl sm:text-2xl font-bold text-gray-900">{{ $activeCount }}</p>
            </div>
        </div>
        <div class="col-span-2 sm:col-span-1 bg-white p-4 sm:p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-3 sm:gap-4 min-w-0">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs sm:text-sm font-medium text-gray-500 truncate">{{ __('Unsubscribed') }}</p>
                <p class="text-xl sm:text-2xl font-bold text-gray-900">{{ $unsubCount }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        {{-- Filters: search on its own row on mobile --}}
        <div class="p-3 sm:p-4 border-b border-gray-100 bg-gray-50">
            <form method="GET" action="{{ route('admin.newsletter.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2 max-w-2xl">
                <div class="relative flex-1 min-w-0">
                    <svg class="w-4 h-4 text-gray-400 absolute start-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search by email or name...') }}" class="w-full ps-10 pe-3 py-2.5 sm:py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm">
                </div>

                <div class="flex items-center gap-2">
                    <select name="status" class="flex-1 sm:flex-none min-w-0 rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm py-2.5 sm:py-2">
                        <option value="">{{ __('All Statuses') }}</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="unsubscribed" {{ request('status') === 'unsubscribed' ? 'selected' : '' }}>{{ __('Unsubscribed') }}</option>
                    </select>
                    <button type="submit" class="flex-shrink-0 px-4 py-2.5 sm:py-2 bg-gray-900 text-white rounded-lg text-sm font-medium hover:bg-gray-800 transition">{{ __('Filter') }}</button>
                    @if(request()->has('search') || request()->has('status'))
                        <a href="{{ route('admin.newsletter.index') }}" class="flex-shrink-0 px-2 py-2 text-sm text-gray-500 hover:text-gray-700">{{ __('Clear') }}</a>
                    @endif
                </div>
            </form>
        </div>

        @if($subscribers->isEmpty())
            <div class="px-6 py-12 text-center text-gray-500">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <p class="text-sm">{{ __('No subscribers found.') }}</p>
            </div>
        @else

            {{-- Mobile: card list --}}
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($subscribers as $subscriber)
                    <div class="p-4 flex items-start gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <div class="text-sm font-medium text-gray-900 break-all">{{ $subscriber->email }}</div>
                                @if($subscriber->status === 'active')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-[11px] font-medium border border-green-200 flex-shrink-0">
                                        {{ __('Active') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-red-50 text-red-700 text-[11px] font-medium border border-red-200 flex-shrink-0">
                                        {{ __('Unsubscribed') }}
                                    </span>
                                @endif
                            </div>

                            @if($subscriber->name)
                                <div class="text-sm text-gray-600 mt-0.5 truncate">{{ $subscriber->name }}</div>
                            @endif

                            <div class="text-xs text-gray-400 mt-1">
                                {{ $subscriber->created_at->format('M j, Y') }}
                                @if($subscriber->source)
                                    · {{ $subscriber->source }}
                                @endif
                            </div>
                        </div>

                        <button type="button"
                                @click="confirmDelete({{ $subscriber->id }}, @js($subscriber->email))"
                                class="flex-shrink-0 inline-flex items-center justify-center w-10 h-10 rounded-lg text-gray-500 bg-gray-50 hover:bg-red-50 hover:text-red-600 transition"
                                title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                        </button>
                    </div>
                @endforeach
            </div>

            {{-- Desktop / tablet: table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-start border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-4 lg:px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Email') }}</th>
                            <th class="px-4 lg:px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Name') }}</th>
                            <th class="px-4 lg:px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                            <th class="px-4 lg:px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">{{ __('Source') }}</th>
                            <th class="px-4 lg:px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                            <th class="px-4 lg:px-6 py-3 text-end text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($subscribers as $subscriber)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 lg:px-6 py-4 text-sm font-medium text-gray-900 break-all">{{ $subscriber->email }}</td>
                                <td class="px-4 lg:px-6 py-4 text-sm text-gray-600">{{ $subscriber->name ?: '—' }}</td>
                                <td class="px-4 lg:px-6 py-4 text-sm">
                                    @if($subscriber->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-xs font-medium border border-green-200">
                                            {{ __('Active') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-red-50 text-red-700 text-xs font-medium border border-red-200">
                                            {{ __('Unsubscribed') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 lg:px-6 py-4 text-sm text-gray-500 hidden lg:table-cell">{{ $subscriber->source ?: '—' }}</td>
                                <td class="px-4 lg:px-6 py-4 text-sm text-gray-500 whitespace-nowrap">{{ $subscriber->created_at->format('M j, Y') }}</td>
                                <td class="px-4 lg:px-6 py-4 text-sm text-end">
                                    <button type="button"
                                            @click="confirmDelete({{ $subscriber->id }}, @js($subscriber->email))"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-600 transition"
                                            title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if($subscribers->hasPages())
            <div class="px-4 sm:px-6 py-3 sm:py-4 border-t border-gray-100 bg-gray-50">
                {{ $subscribers->links() }}
            </div>
        @endif
    </div>

    @foreach($subscribers as $subscriber)
        <form method="POST" action="{{ route('admin.newsletter.destroy', $subscriber) }}" id="del-{{ $subscriber->id }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    {{-- Send modal: bottom sheet on mobile, centered modal on desktop --}}
    <div x-show="showSendModal" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4"
         @keydown.escape.window="showSendModal = false">
        <div x-show="showSendModal" x-transition.opacity class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showSendModal = false"></div>

        <div x-show="showSendModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
             class="relative bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl w-full sm:max-w-2xl overflow-hidden flex flex-col max-h-[90dvh]"
             style="padding-bottom: env(safe-area-inset-bottom, 0px);">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-3 flex-shrink-0">
                <h3 class="text-lg font-bold text-gray-900">{{ __('Send Newsletter') }}</h3>
                <button type="button" @click="showSendModal = false" class="flex-shrink-0 w-9 h-9 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:text-gray-700 transition" aria-label="{{ __('Close') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.newsletter.send') }}" class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4 sm:space-y-5">
                @csrf

                <div class="bg-blue-50 text-blue-700 p-3 sm:p-4 rounded-xl text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="min-w-0 break-words">{{ __('This email will be sent to all :count active subscribers. The sending process happens in the background.', ['count' => $activeCount]) }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Subject') }}</label>
                    <input type="text" name="subject" required class="w-full rounded-xl border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm py-2.5 sm:py-2" placeholder="{{ __('Your email subject') }}">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email Body (HTML allowed)') }}</label>
                    <textarea name="body" required rows="10"
                              autocapitalize="off" autocorrect="off" spellcheck="false"
                              class="w-full rounded-xl border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm font-mono" placeholder="<h1>Hello!</h1><p>This is our latest news...</p>"></textarea>
                </div>

                <div class="pt-4 border-t border-gray-100 grid grid-cols-2 sm:flex sm:justify-end gap-3">
                    <button type="button" @click="showSendModal = false" class="px-4 py-2.5 sm:py-2 rounded-xl border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition">{{ __('Cancel') }}</button>
                    <button type="submit" class="px-4 sm:px-6 py-2.5 sm:py-2 rounded-xl bg-rj-purple text-white font-medium hover:bg-rj-purple/90 transition inline-flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span class="truncate">{{ __('Send Now') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Confirm dialog: bottom sheet on mobile, centered modal on desktop --}}
    <div x-show="confirm.show" x-cloak x-transition.opacity.duration.150ms
         class="fixed inset-0 z-[70] flex items-end sm:items-center justify-center bg-gray-900/60 backdrop-blur-sm sm:p-4"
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
function newsletterPage() {
    return {
        showSendModal: false,

        confirm: {
            show: false,
            title: '',
            message: '',
            confirmLabel: '{{ __('Delete') }}',
            onConfirm: null,
        },

        confirmDelete(id, email) {
            this.confirm = {
                show: true,
                title: '{{ __('Delete this subscriber?') }}',
                message: '{{ __('Are you sure you want to delete') }} "' + email + '"? {{ __('This action cannot be undone.') }}',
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