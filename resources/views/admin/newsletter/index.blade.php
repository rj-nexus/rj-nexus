@extends('admin.layouts.app')

@section('title', __('Newsletter Subscribers'))

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="newsletterPage()">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('Newsletter Subscribers') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('Manage your subscribers and send them emails.') }}</p>
        </div>
        <button type="button" @click="showSendModal = true" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-rj-purple to-rj-pink text-white font-medium hover:opacity-90 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            {{ __('Send Newsletter') }}
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">{{ __('Total Subscribers') }}</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalCount }}</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">{{ __('Active') }}</p>
                <p class="text-2xl font-bold text-gray-900">{{ $activeCount }}</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">{{ __('Unsubscribed') }}</p>
                <p class="text-2xl font-bold text-gray-900">{{ $unsubCount }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 bg-gray-50 flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.newsletter.index') }}" class="flex flex-1 items-center gap-2 max-w-lg">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Search by email or name...') }}" class="w-full pl-10 pr-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                </div>
                <select name="status" class="rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                    <option value="unsubscribed" {{ request('status') === 'unsubscribed' ? 'selected' : '' }}>{{ __('Unsubscribed') }}</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-medium hover:bg-gray-800 transition">{{ __('Filter') }}</button>
                @if(request()->has('search') || request()->has('status'))
                    <a href="{{ route('admin.newsletter.index') }}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">{{ __('Clear') }}</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Email') }}</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Name') }}</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Source') }}</th>
                        <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($subscribers as $subscriber)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $subscriber->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $subscriber->name ?: '—' }}</td>
                            <td class="px-6 py-4 text-sm">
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
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $subscriber->source ?: '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $subscriber->created_at->format('M j, Y') }}</td>
                            <td class="px-6 py-4 text-sm text-right">
                                <button type="button"
                                        @click="confirmDelete({{ $subscriber->id }}, @js($subscriber->email))"
                                        class="text-gray-400 hover:text-red-600 transition"
                                        title="{{ __('Delete') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <p>{{ __('No subscribers found.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subscribers->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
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

    <div x-show="showSendModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="showSendModal" x-transition.opacity class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showSendModal = false"></div>

        <div x-show="showSendModal" x-transition.scale.origin.center class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
                <h3 class="text-lg font-bold text-gray-900">{{ __('Send Newsletter') }}</h3>
                <button type="button" @click="showSendModal = false" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.newsletter.send') }}" class="flex-1 overflow-y-auto p-6 space-y-5">
                @csrf

                <div class="bg-blue-50 text-blue-700 p-4 rounded-xl text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p>{{ __('This email will be sent to all :count active subscribers. The sending process happens in the background.', ['count' => $activeCount]) }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Subject') }}</label>
                    <input type="text" name="subject" required class="w-full rounded-xl border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm" placeholder="{{ __('Your email subject') }}">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email Body (HTML allowed)') }}</label>
                    <textarea name="body" required rows="10" class="w-full rounded-xl border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm font-mono" placeholder="<h1>Hello!</h1><p>This is our latest news...</p>"></textarea>
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" @click="showSendModal = false" class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition">{{ __('Cancel') }}</button>
                    <button type="submit" class="px-6 py-2 rounded-xl bg-rj-purple text-white font-medium hover:bg-rj-purple/90 transition inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        {{ __('Send Now') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="confirm.show" x-cloak x-transition.opacity.duration.150ms
         class="fixed inset-0 z-[70] flex items-center justify-center bg-gray-900/60 backdrop-blur-sm p-4"
         @keydown.escape.window="confirm.show = false">
        <div x-show="confirm.show"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden"
             @click.outside="confirm.show = false">
            <div class="p-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-2.98l-6.93-12a2 2 0 00-3.48 0l-6.93 12A2 2 0 005.07 19z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-gray-900" x-text="confirm.title"></h3>
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed" x-text="confirm.message"></p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 flex items-center justify-end gap-3 border-t border-gray-100">
                <button type="button" @click="confirm.show = false"
                        class="px-4 py-2 rounded-lg bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    {{ __('Cancel') }}
                </button>
                <button type="button" @click="confirm.onConfirm && confirm.onConfirm()"
                        class="px-4 py-2 rounded-lg bg-red-600 text-sm font-medium text-white hover:bg-red-700 transition">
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