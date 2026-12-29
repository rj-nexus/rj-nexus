@extends('admin.settings.layout')

@section('settings')
@php
    $hasErrors = $errors->any();
@endphp

<div class="space-y-6" x-data="redirectsPage()" x-init="init()">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.settings.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-base font-semibold text-gray-900">{{ __('Redirects') }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ __('Manage URL redirects. Applied automatically on every request.') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            @if($totalHits > 0)
                <form method="POST" action="{{ route('admin.settings.redirects.clear-hits') }}" onsubmit="return confirm('{{ __('Clear hit statistics for all redirects?') }}')">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        {{ __('Clear Hits') }}
                    </button>
                </form>
            @endif

            <button type="button" @click="openCreate()" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                {{ __('Add Redirect') }}
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">

        <form method="GET" action="{{ route('admin.settings.redirects.index') }}" class="px-4 py-3 border-b border-gray-100 flex items-center gap-3 flex-wrap">
            <div class="relative flex-1 min-w-[220px]">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('Search URLs...') }}" class="w-full pl-10 pr-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
            </div>

            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-medium hover:bg-gray-800 transition">
                {{ __('Search') }}
            </button>

            @if(request('q'))
                <a href="{{ route('admin.settings.redirects.index') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                    {{ __('Clear') }}
                </a>
            @endif

            <span class="text-xs text-gray-500 whitespace-nowrap ml-auto">
                {{ __('Total hits:') }} <strong>{{ number_format($totalHits) }}</strong>
            </span>
        </form>

        @if($redirects->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="mt-4 text-sm text-gray-500">{{ __('No redirects yet.') }}</p>
                <button type="button" @click="openCreate()" class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                    {{ __('Create First Redirect') }}
                </button>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left font-medium text-gray-600 px-4 py-2.5">{{ __('From') }}</th>
                            <th class="text-left font-medium text-gray-600 px-4 py-2.5">{{ __('To') }}</th>
                            <th class="text-left font-medium text-gray-600 px-4 py-2.5 w-24">{{ __('Type') }}</th>
                            <th class="text-left font-medium text-gray-600 px-4 py-2.5 w-28">{{ __('Status') }}</th>
                            <th class="text-left font-medium text-gray-600 px-4 py-2.5 w-32">{{ __('Hits') }}</th>
                            <th class="text-right font-medium text-gray-600 px-4 py-2.5 w-24">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($redirects as $redirect)
                            <tr class="border-t border-gray-100 hover:bg-gray-50/50">
                                <td class="px-4 py-2.5 font-mono text-xs text-gray-900 break-all">
                                    {{ $redirect->from_url }}
                                </td>
                                <td class="px-4 py-2.5 font-mono text-xs text-gray-600 break-all">
                                    {{ $redirect->to_url }}
                                </td>
                                <td class="px-4 py-2.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $redirect->status_code === 301 ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $redirect->status_code }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5">
                                    <form method="POST" action="{{ route('admin.settings.redirects.toggle', $redirect) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-2 py-1 rounded text-xs font-medium transition {{ $redirect->is_active ? 'bg-green-50 text-green-700 hover:bg-green-100' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $redirect->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                            {{ $redirect->is_active ? __('Active') : __('Inactive') }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-2.5 text-xs text-gray-600">
                                    <div class="font-semibold text-gray-900">{{ number_format($redirect->hits) }}</div>
                                    @if($redirect->last_hit_at)
                                        <div class="text-gray-400 text-[10px]">{{ $redirect->last_hit_at->diffForHumans() }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" @click='openEdit(@js(["id" => $redirect->id, "from_url" => $redirect->from_url, "to_url" => $redirect->to_url, "status_code" => $redirect->status_code, "is_active" => (bool) $redirect->is_active]))' class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-rj-purple transition" title="{{ __('Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>

                                        <form method="POST" action="{{ route('admin.settings.redirects.destroy', $redirect) }}" onsubmit="return confirm('{{ __('Delete this redirect?') }}')" class="inline">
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

            @if($redirects->hasPages())
                <div class="px-4 py-3 border-t border-gray-100">
                    {{ $redirects->links() }}
                </div>
            @endif
        @endif
    </div>

    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center px-4" style="background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px);" @keydown.escape.window="closeModal()">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden" @click.away="closeModal()">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                <h3 class="text-base font-bold text-gray-900" x-text="editingId ? @js(__('Edit Redirect')) : @js(__('Add Redirect'))"></h3>
                <button type="button" @click="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form x-ref="form" @submit.prevent="submitForm()" class="p-6 space-y-4">

                <template x-if="errors.general">
                    <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
                        <template x-for="msg in (errors.general || [])" :key="msg">
                            <div x-text="msg"></div>
                        </template>
                    </div>
                </template>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('From URL') }} <span class="text-red-500">*</span></label>
                    <input type="text" x-model="form.from_url" name="from_url" placeholder="/diller" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm font-mono" autocomplete="off" spellcheck="false">
                    <p class="mt-1 text-xs text-gray-500">{{ __('Path relative to your site root, e.g. /diller or /promo.') }}</p>
                    <template x-if="errors.from_url">
                        <p class="mt-1 text-xs text-red-600" x-text="(errors.from_url || [])[0]"></p>
                    </template>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('To URL') }} <span class="text-red-500">*</span></label>
                    <input type="text" x-model="form.to_url" name="to_url" placeholder="/admin/settings/language" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm font-mono" autocomplete="off" spellcheck="false">
                    <p class="mt-1 text-xs text-gray-500">{{ __('Internal path (/admin/...) or full external URL (https://...).') }}</p>
                    <template x-if="errors.to_url">
                        <p class="mt-1 text-xs text-red-600" x-text="(errors.to_url || [])[0]"></p>
                    </template>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Redirect Type') }}</label>
                        <select x-model.number="form.status_code" name="status_code" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                            <option value="301">301 — Permanent</option>
                            <option value="302">302 — Temporary</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Status') }}</label>
                        <label class="inline-flex items-center gap-2 h-[38px] px-3 rounded-lg border border-gray-300 cursor-pointer hover:bg-gray-50 w-full">
                            <input type="checkbox" x-model="form.is_active" class="w-4 h-4 accent-rj-purple">
                            <span class="text-sm">{{ __('Active') }}</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="closeModal()" :disabled="saving" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition disabled:opacity-50">{{ __('Cancel') }}</button>
                    <button type="submit" :disabled="saving" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition disabled:opacity-60">
                        <svg x-show="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/>
                            <path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/>
                        </svg>
                        <span x-text="saving ? @js(__('Saving...')) : (editingId ? @js(__('Update')) : @js(__('Create')))"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function redirectsPage() {
    return {
        showModal: false,
        editingId: null,
        saving: false,
        errors: {},

        form: {
            from_url: '',
            to_url: '',
            status_code: 301,
            is_active: true,
        },

        init() {
            @if($hasErrors)
                this.showModal = true;
                this.editingId = @js(old('editing_id') ? (int) old('editing_id') : null);
                this.form = {
                    from_url: @js(old('from_url', '')),
                    to_url: @js(old('to_url', '')),
                    status_code: parseInt(@js(old('status_code', 301))) || 301,
                    is_active: @js((bool) old('is_active', true)),
                };
                this.errors = @js($errors->toArray());
            @endif
        },

        openCreate() {
            this.editingId = null;
            this.form = {
                from_url: '',
                to_url: '',
                status_code: 301,
                is_active: true,
            };
            this.errors = {};
            this.showModal = true;
        },

        openEdit(data) {
            this.editingId = data.id;
            this.form = {
                from_url: data.from_url || '',
                to_url: data.to_url || '',
                status_code: data.status_code || 301,
                is_active: !!data.is_active,
            };
            this.errors = {};
            this.showModal = true;
        },

        closeModal() {
            if (this.saving) return;
            this.showModal = false;
            this.errors = {};
        },

        async submitForm() {
            if (this.saving) return;
            this.saving = true;
            this.errors = {};

            const storeUrl = @js(route('admin.settings.redirects.store'));
            const url = this.editingId
                ? storeUrl + '/' + this.editingId
                : storeUrl;

            const fd = new FormData();
            fd.append('_token', @js(csrf_token()));
            if (this.editingId) {
                fd.append('_method', 'PUT');
            }
            fd.append('editing_id', this.editingId || '');
            fd.append('from_url', this.form.from_url);
            fd.append('to_url', this.form.to_url);
            fd.append('status_code', this.form.status_code);
            fd.append('is_active', this.form.is_active ? '1' : '0');

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    body: fd,
                    redirect: 'manual',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });

                if (res.status === 422) {
                    const data = await res.json();
                    this.errors = data.errors || { general: [data.message || 'Validation failed'] };
                    return;
                }

                if (res.status === 302 || res.type === 'opaqueredirect' || res.status === 0) {
                    window.location.reload();
                    return;
                }

                if (res.ok) {
                    window.location.reload();
                    return;
                }

                this.errors = { general: ['Unexpected response: ' + res.status] };
            } catch (e) {
                this.errors = { general: [e.message] };
            } finally {
                this.saving = false;
            }
        },
    };
}
</script>
@endsection