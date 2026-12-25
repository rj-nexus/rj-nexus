@extends('admin.layouts.app')

@section('title', __('Submissions') . ' — ' . $form->name)

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.plugin.forms.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-base font-semibold text-gray-900">{{ __('Submissions') }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $form->name }}</p>
            </div>
        </div>

        <a href="{{ route('admin.plugin.forms.edit', $form) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-sm font-medium text-gray-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            {{ __('Edit Form') }}
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">
        @if ($submissions->isEmpty())
            <div class="p-16 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <p class="mt-4 text-sm text-gray-500">{{ __('No submissions yet.') }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left font-medium text-gray-600 px-4 py-3">{{ __('Preview') }}</th>
                            <th class="text-center font-medium text-gray-600 px-4 py-3">{{ __('Status') }}</th>
                            <th class="text-left font-medium text-gray-600 px-4 py-3 hidden md:table-cell">{{ __('Date') }}</th>
                            <th class="text-left font-medium text-gray-600 px-4 py-3 hidden lg:table-cell">{{ __('IP') }}</th>
                            <th class="text-right font-medium text-gray-600 px-4 py-3">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($submissions as $submission)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-3">
                                    @php
                                        $preview = [];
                                        if (is_array($submission->data)) {
                                            foreach ($submission->data as $k => $v) {
                                                if (is_array($v)) { continue; }
                                                $v = (string) $v;
                                                if (preg_match('#^uploads/forms/#', $v)) {
                                                    $preview[] = __('[file]');
                                                } elseif ($v !== '') {
                                                    $preview[] = \Illuminate\Support\Str::limit($v, 28);
                                                }
                                                if (count($preview) >= 2) { break; }
                                            }
                                        }
                                    @endphp
                                    <div class="text-gray-700 text-xs">
                                        {{ $preview ? implode(' · ', $preview) : '—' }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @php
                                        $statusStyles = [
                                            'new' => 'bg-blue-50 text-blue-700',
                                            'read' => 'bg-gray-100 text-gray-600',
                                            'archived' => 'bg-amber-50 text-amber-700',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $statusStyles[$submission->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $submission->status === 'new' ? 'bg-blue-500' : ($submission->status === 'archived' ? 'bg-amber-500' : 'bg-gray-400') }}"></span>
                                        {{ ucfirst($submission->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 hidden md:table-cell text-gray-500 text-xs">
                                    {{ $submission->created_at?->format('M j, Y H:i') }}
                                </td>
                                <td class="px-4 py-3 hidden lg:table-cell text-gray-500 text-xs font-mono">
                                    {{ $submission->ip_address ?: '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.plugin.forms.submissions.show', [$form, $submission]) }}"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-rj-purple/10 hover:text-rj-purple transition" title="{{ __('View') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        <form method="POST" action="{{ route('admin.plugin.forms.submissions.destroy', [$form, $submission]) }}"
                                              onsubmit="return confirm('{{ __('Delete this submission?') }}')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-600 transition" title="{{ __('Delete') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($submissions->hasPages())
                <div class="px-4 py-3 border-t border-gray-100">
                    {{ $submissions->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection