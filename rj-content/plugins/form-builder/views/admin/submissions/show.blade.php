@extends('admin.layouts.app')

@section('title', __('Submission') . ' #' . $submission->id)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.plugin.forms.submissions.index', $form) }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-base font-semibold text-gray-900">{{ __('Submission') }} #{{ $submission->id }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $form->name }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.plugin.forms.submissions.destroy', [$form, $submission]) }}"
              onsubmit="return confirm('{{ __('Delete this submission?') }}')">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-sm font-medium text-red-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                {{ __('Delete') }}
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-base font-semibold text-gray-900">{{ __('Submission Data') }}</h3>
        </div>

        <div class="p-6 space-y-5">
            @php
                $labels = [];
                foreach ($form->fields as $f) {
                    $labels[$f->name] = $f->label;
                }
                $data = is_array($submission->data) ? $submission->data : [];
                $keys = array_unique(array_merge(array_keys($labels), array_keys($data)));
            @endphp

            @forelse ($keys as $key)
                @php
                    $label = $labels[$key] ?? $key;
                    $value = $data[$key] ?? null;
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 py-3 border-b border-gray-100 last:border-0">
                    <div class="text-sm font-medium text-gray-700">{{ $label }}</div>
                    <div class="md:col-span-2 text-sm text-gray-900 break-words">
                        @if (is_array($value))
                            <ul class="space-y-1">
                                @foreach ($value as $item)
                                    <li>@if (is_string($item) && preg_match('#^uploads/forms/#', $item))
                                        <a href="{{ asset($item) }}" target="_blank" class="text-rj-purple hover:underline">{{ __('[file]') }}: {{ basename($item) }}</a>
                                    @else
                                        {{ $item }}
                                    @endif</li>
                                @endforeach
                            </ul>
                        @elseif ($value === null || $value === '')
                            <span class="text-gray-400 italic">{{ __('—') }}</span>
                        @elseif (is_string($value) && preg_match('#^uploads/forms/#', $value))
                            <a href="{{ asset($value) }}" target="_blank" class="inline-flex items-center gap-1.5 text-rj-purple hover:underline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                {{ basename($value) }}
                            </a>
                        @else
                            {{ $value }}
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-sm text-gray-500">{{ __('No data.') }}</div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-base font-semibold text-gray-900">{{ __('Metadata') }}</h3>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
            <div>
                <div class="text-gray-500 text-xs uppercase tracking-wide mb-1">{{ __('Status') }}</div>
                <div class="text-gray-900">{{ ucfirst($submission->status) }}</div>
            </div>
            <div>
                <div class="text-gray-500 text-xs uppercase tracking-wide mb-1">{{ __('Date') }}</div>
                <div class="text-gray-900">{{ $submission->created_at?->format('M j, Y H:i:s') }}</div>
            </div>
            <div>
                <div class="text-gray-500 text-xs uppercase tracking-wide mb-1">{{ __('IP Address') }}</div>
                <div class="text-gray-900 font-mono text-xs">{{ $submission->ip_address ?: '—' }}</div>
            </div>
            <div>
                <div class="text-gray-500 text-xs uppercase tracking-wide mb-1">{{ __('User Agent') }}</div>
                <div class="text-gray-900 text-xs break-all">{{ $submission->user_agent ?: '—' }}</div>
            </div>
        </div>
    </div>

</div>
@endsection