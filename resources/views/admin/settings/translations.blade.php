@extends('admin.settings.layout')

@section('settings')
<div class="space-y-6" x-data="translationsPage()" x-init="init()">

    <div x-show="flashMessage" x-transition.opacity.duration.200ms
         class="fixed top-4 right-4 z-[60] px-4 py-3 rounded-lg shadow-lg text-sm font-medium max-w-sm"
         :class="{
             'bg-green-50 text-green-800 border border-green-200': flashType === 'success',
             'bg-red-50 text-red-800 border border-red-200': flashType === 'error',
             'bg-blue-50 text-blue-800 border border-blue-200': flashType === 'info',
         }"
         x-text="flashMessage"></div>

    <div x-show="showLoading" x-transition.opacity.duration.150ms
         style="position: fixed; inset: 0; z-index: 9999; background: rgba(255, 255, 255, 0.97); backdrop-filter: blur(4px);"
         class="flex items-center justify-center">
        <div class="text-center max-w-md px-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-r from-rj-purple to-rj-pink mb-4 shadow-lg">
                <svg class="w-8 h-8 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/>
                    <path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/>
                </svg>
            </div>
            <h3 class="text-base font-semibold text-gray-900 mb-1">{{ __('Loading translations...') }}</h3>
            <p class="text-sm text-gray-500">
                <span x-text="totalRows"></span> {{ __('keys') }}
            </p>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.settings.language') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-base font-semibold text-gray-900">
                    {{ __('Translations') }}: <span class="uppercase text-rj-purple">{{ $locale }}</span>
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ __('Search, edit manually, or use AI to translate missing keys.') }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" @click="showAddModal = true" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                {{ __('Add String') }}
            </button>

            <form method="POST" action="{{ route('admin.settings.language.ai-translate', $locale) }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    {{ __('AI Translate Missing') }}
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">

        <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-3">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" x-model="search" placeholder="{{ __('Search keys or translations...') }}"
                       class="w-full pl-10 pr-3 py-2 rounded-lg border border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
            </div>

            <select x-model="filterMode" class="rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                <option value="all">{{ __('All') }}</option>
                <option value="missing">{{ __('Missing only') }}</option>
                <option value="translated">{{ __('Translated only') }}</option>
            </select>

            <span class="text-xs text-gray-500 whitespace-nowrap">
                <span x-text="filteredCount"></span> / <span x-text="totalRows"></span>
            </span>
        </div>

        <div class="max-h-[65vh] overflow-y-auto rj-scrollbar" x-show="!showLoading">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr>
                        <th class="text-left font-medium text-gray-600 px-4 py-2.5 w-1/3">{{ __('Key (English)') }}</th>
                        <th class="text-left font-medium text-gray-600 px-4 py-2.5 w-2/3">{{ __('Translation') }} ({{ strtoupper($locale) }})</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="row in rows" :key="row.key">
                        <tr class="border-t border-gray-100 hover:bg-gray-50/50">
                            <td class="px-4 py-2 font-mono text-xs text-gray-700 break-all align-top pt-3" x-text="row.key"></td>
                            <td class="px-4 py-2">
                                <input type="text"
                                       x-model="row.value"
                                       @input="onInput(row.key, row.value)"
                                       placeholder="{{ __('Empty — needs translation') }}"
                                       class="w-full rounded-md focus:border-rj-purple focus:ring-rj-purple text-sm"
                                       :class="dirty[row.key] !== undefined
                                           ? 'ring-2 ring-amber-400 border-amber-400 bg-amber-50/30'
                                           : ((!row.value || row.value.trim() === '') ? 'bg-red-50/50 border-red-200' : 'border-gray-300')">
                            </td>
                        </tr>
                    </template>

                    <tr x-show="rows.length === 0">
                        <td colspan="2" class="px-4 py-8 text-center text-gray-400 text-sm">
                            {{ __('No results.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between gap-3 flex-wrap">
            <div class="text-xs text-gray-500">
                {{ __('Showing') }} <span x-text="pageStart"></span>–<span x-text="pageEnd"></span>
                {{ __('of') }} <span x-text="filteredCount"></span>
            </div>

            <div class="flex items-center gap-2">
                <select x-model.number="perPage" class="rounded border-gray-300 text-xs py-1">
                    <option :value="25">25</option>
                    <option :value="50">50</option>
                    <option :value="100">100</option>
                    <option :value="200">200</option>
                </select>
                <span class="text-xs text-gray-500">{{ __('per page') }}</span>

                <div class="flex items-center gap-1 ml-2">
                    <button type="button" @click="goToPage(1)" :disabled="currentPage === 1"
                            class="px-2 py-1 rounded border border-gray-300 text-sm disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50">«</button>
                    <button type="button" @click="goToPage(currentPage - 1)" :disabled="currentPage === 1"
                            class="px-2 py-1 rounded border border-gray-300 text-sm disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50">‹</button>
                    <span class="px-3 text-sm text-gray-700 whitespace-nowrap">
                        <span x-text="currentPage"></span> / <span x-text="totalPages"></span>
                    </span>
                    <button type="button" @click="goToPage(currentPage + 1)" :disabled="currentPage === totalPages"
                            class="px-2 py-1 rounded border border-gray-300 text-sm disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50">›</button>
                    <button type="button" @click="goToPage(totalPages)" :disabled="currentPage === totalPages"
                            class="px-2 py-1 rounded border border-gray-300 text-sm disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50">»</button>
                </div>
            </div>
        </div>

        <div class="px-4 py-3 border-t border-gray-100 bg-gray-50 flex items-center justify-between sticky bottom-0">
            <div class="text-xs text-gray-500 flex items-center gap-3">
                <span>
                    <span class="inline-block w-3 h-3 bg-red-100 border border-red-200 rounded-sm mr-1 align-middle"></span>
                    {{ __('Missing translation') }}
                </span>
                <span x-show="dirtyCount > 0">
                    <span class="inline-block w-3 h-3 bg-amber-100 border border-amber-400 rounded-sm mr-1 align-middle"></span>
                    <span x-text="dirtyCount"></span> {{ __('unsaved') }}
                </span>
            </div>
            <button type="button" @click="save()" :disabled="saving"
                    class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-medium hover:bg-gray-800 transition disabled:opacity-60">
                <svg x-show="saving" class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/>
                    <path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/>
                </svg>
                <span x-text="saving ? @js(__('Saving...')) : (dirtyCount > 0 ? @js(__('Save Changes')) + ' (' + dirtyCount + ')' : @js(__('Save Changes')))"></span>
            </button>
        </div>
    </div>

    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center px-4" style="background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden" @click.away="showAddModal = false">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                <h3 class="text-base font-bold text-gray-900">{{ __('Add New String') }}</h3>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Key (English)') }} <span class="text-red-500">*</span></label>
                    <input type="text" x-model="newKey" placeholder="e.g. custom_theme_title" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Translation') }} ({{ strtoupper($locale) }})</label>
                    <input type="text" x-model="newValue" placeholder="{{ __('Optional, you can add later') }}" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end gap-3">
                <button type="button" @click="showAddModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition">{{ __('Cancel') }}</button>
                <button type="button" @click="addString()" class="px-4 py-2 rounded-lg bg-rj-purple text-white text-sm font-medium hover:bg-rj-purple/90 transition">{{ __('Add to List') }}</button>
            </div>
        </div>
    </div>

</div>

<script>
function translationsPage() {
    return {
        dataUrl: @js(route('admin.settings.language.translations.data', $locale)),
        saveUrl: @js(route('admin.settings.language.translations.update', $locale)),
        csrf: @js(csrf_token()),

        showLoading: true,
        saving: false,

        search: '',
        filterMode: 'all',
        currentPage: 1,
        perPage: 50,
        totalPages: 1,
        totalRows: 0,
        filteredCount: 0,

        rows: [],
        original: {},
        dirty: {},

        showAddModal: false,
        newKey: '',
        newValue: '',

        flashMessage: '',
        flashType: 'success',
        flashTimeout: null,

        searchTimeout: null,
        fetchController: null,

        async init() {
            this.$watch('search', () => {
                clearTimeout(this.searchTimeout);
                this.searchTimeout = setTimeout(() => this.fetchData(true), 300);
            });

            this.$watch('filterMode', () => this.fetchData(true));
            this.$watch('perPage', () => this.fetchData(true));

            const startTime = Date.now();
            await this.fetchData();

            const elapsed = Date.now() - startTime;
            if (elapsed < 400) {
                await this.sleep(400 - elapsed);
            }

            this.showLoading = false;
        },

        sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        },

        async fetchData(resetPage = false) {
            if (resetPage) this.currentPage = 1;

            if (this.fetchController) {
                this.fetchController.abort();
            }
            this.fetchController = new AbortController();

            const params = new URLSearchParams({
                page: this.currentPage,
                per_page: this.perPage,
                search: this.search || '',
                filter: this.filterMode,
            });

            try {
                const res = await fetch(`${this.dataUrl}?${params}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: this.fetchController.signal,
                });

                if (!res.ok) throw new Error('HTTP ' + res.status);

                const data = await res.json();

                this.rows = (data.rows || []).map(row => {
                    if (this.original[row.key] === undefined) {
                        this.original[row.key] = row.value;
                    }

                    return {
                        key: row.key,
                        value: this.dirty[row.key] !== undefined ? this.dirty[row.key] : row.value,
                    };
                });

                this.totalRows = data.total || 0;
                this.filteredCount = data.filtered || 0;
                this.currentPage = data.page || 1;
                this.totalPages = data.total_pages || 1;
            } catch (e) {
                if (e.name === 'AbortError') return;
                console.error(e);
                this.flash('Failed to load translations', 'error');
            }
        },

        onInput(key, value) {
            if (this.original[key] === value) {
                delete this.dirty[key];
            } else {
                this.dirty[key] = value;
            }
        },

        get dirtyCount() {
            return Object.keys(this.dirty).length;
        },

        async save() {
            if (this.saving) return;

            if (this.dirtyCount === 0) {
                this.flash(@js(__('No changes to save')), 'info');
                return;
            }

            this.saving = true;
            this.showLoading = true;

            const startTime = Date.now();

            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('_token', this.csrf);

            for (const [key, value] of Object.entries(this.dirty)) {
                const encodedKey = key.replace(/[\[\]]/g, '').replace(/\./g, '___DOT___');
                formData.append(`translations[${encodedKey}]`, value);
            }

            try {
                const res = await fetch(this.saveUrl, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!res.ok) throw new Error('HTTP ' + res.status);

                const data = await res.json();

                if (data.success) {
                    this.dirty = {};
                    this.original = {};

                    await this.fetchData();

                    this.flash(data.message || @js(__('Translations saved')), 'success');
                } else {
                    this.flash(data.message || @js(__('Failed to save')), 'error');
                }
            } catch (e) {
                console.error(e);
                this.flash('Error: ' + e.message, 'error');
            } finally {
                this.saving = false;

                const elapsed = Date.now() - startTime;
                if (elapsed < 400) {
                    await this.sleep(400 - elapsed);
                }

                this.showLoading = false;
            }
        },

        goToPage(page) {
            if (page < 1 || page > this.totalPages) return;
            this.currentPage = page;
            this.fetchData();
        },

        addString() {
            const key = this.newKey.trim();
            if (!key) return;

            const exists = this.rows.some(r => r.key === key) || this.original[key] !== undefined;
            if (exists) {
                alert(@js(__('This key already exists.')));
                return;
            }

            const value = this.newValue.trim();

            this.rows.unshift({ key: key, value: value });
            this.dirty[key] = value;

            this.newKey = '';
            this.newValue = '';
            this.showAddModal = false;

            this.flash(@js(__('Key added — remember to save')), 'info');
        },

        flash(message, type = 'success') {
            this.flashMessage = message;
            this.flashType = type;

            clearTimeout(this.flashTimeout);
            this.flashTimeout = setTimeout(() => {
                this.flashMessage = '';
            }, 3500);
        },

        get pageStart() {
            if (this.filteredCount === 0) return 0;
            return (this.currentPage - 1) * this.perPage + 1;
        },

        get pageEnd() {
            return Math.min(this.currentPage * this.perPage, this.filteredCount);
        },
    }
}
</script>
@endsection