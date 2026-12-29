@extends('admin.settings.layout')

@section('settings')
<div class="space-y-6" x-data="translationsPage()">

    <div x-show="isLoading" style="position: fixed; inset: 0; z-index: 9999; background: rgba(255, 255, 255, 0.97); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center;">
        <div class="text-center max-w-md px-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-r from-rj-purple to-rj-pink mb-4 shadow-lg">
                <svg class="w-8 h-8 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/>
                    <path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/>
                </svg>
            </div>
            <h3 class="text-base font-semibold text-gray-900 mb-1">{{ __('Loading translations...') }}</h3>
            <p class="text-sm text-gray-500 mb-4">
                <span x-text="totalCount"></span> {{ __('keys') }}
            </p>
            <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-rj-purple to-rj-pink transition-all duration-300"
                     :style="`width: ${loadingProgress}%`"></div>
            </div>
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
                <span x-text="filteredCount"></span> / <span x-text="totalCount"></span>
            </span>
        </div>

        <div class="max-h-[65vh] overflow-y-auto rj-scrollbar">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr>
                        <th class="text-left font-medium text-gray-600 px-4 py-2.5 w-1/3">{{ __('Key (English)') }}</th>
                        <th class="text-left font-medium text-gray-600 px-4 py-2.5 w-2/3">{{ __('Translation') }} ({{ strtoupper($locale) }})</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="row in pagedRows" :key="'v-' + row.key">
                        <tr class="border-t border-gray-100 hover:bg-gray-50/50">
                            <td class="px-4 py-2 font-mono text-xs text-gray-700 break-all align-top pt-3" x-text="row.key"></td>
                            <td class="px-4 py-2">
                                <input type="text"
                                       x-model="row.value"
                                       placeholder="{{ __('Empty — needs translation') }}"
                                       class="w-full rounded-md border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm"
                                       :class="row.value && row.value.trim() !== '' ? '' : 'bg-red-50/50 border-red-200'">
                            </td>
                        </tr>
                    </template>

                    <tr x-show="pagedRows.length === 0">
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
                    <button type="button" @click="currentPage = 1" :disabled="currentPage === 1"
                            class="px-2 py-1 rounded border border-gray-300 text-sm disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50">«</button>
                    <button type="button" @click="currentPage--" :disabled="currentPage === 1"
                            class="px-2 py-1 rounded border border-gray-300 text-sm disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50">‹</button>
                    <span class="px-3 text-sm text-gray-700 whitespace-nowrap">
                        <span x-text="currentPage"></span> / <span x-text="totalPages"></span>
                    </span>
                    <button type="button" @click="currentPage++" :disabled="currentPage === totalPages"
                            class="px-2 py-1 rounded border border-gray-300 text-sm disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50">›</button>
                    <button type="button" @click="currentPage = totalPages" :disabled="currentPage === totalPages"
                            class="px-2 py-1 rounded border border-gray-300 text-sm disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50">»</button>
                </div>
            </div>
        </div>

        <div class="px-4 py-3 border-t border-gray-100 bg-gray-50 flex items-center justify-between sticky bottom-0">
            <div class="text-xs text-gray-500">
                <span class="inline-block w-3 h-3 bg-red-100 border border-red-200 rounded-sm mr-1 align-middle"></span>
                {{ __('Missing translation') }} ({{ __('Sort to bottom') }})
            </div>
            <button type="button" @click="submitForm()" :disabled="isSubmitting"
                    class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-medium hover:bg-gray-800 transition disabled:opacity-60">
                <svg x-show="isSubmitting" class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/>
                    <path fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"/>
                </svg>
                <span x-text="isSubmitting ? @js(__('Saving...')) : @js(__('Save Changes'))">{{ __('Save Changes') }}</span>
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
        isLoading: true,
        loadingProgress: 0,
        isSubmitting: false,
        search: '',
        filterMode: 'all',
        currentPage: 1,
        perPage: 50,
        showAddModal: false,
        newKey: '',
        newValue: '',
        rows: @json(collect($translations)->map(fn($v, $k) => ['key' => $k, 'value' => $v])->values()),

        async init() {
            this.$watch('search', () => { this.currentPage = 1; });
            this.$watch('filterMode', () => { this.currentPage = 1; });
            this.$watch('perPage', () => { this.currentPage = 1; });

            await this.sleep(200);
            this.loadingProgress = 30;
            await this.sleep(200);
            this.loadingProgress = 60;
            await this.sleep(200);
            this.loadingProgress = 90;
            await this.sleep(150);
            this.loadingProgress = 100;
            await this.sleep(100);
            this.isLoading = false;
        },

        sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        },

        get totalCount() {
            return this.rows.length;
        },

        get filteredRows() {
            const q = this.search.toLowerCase().trim();
            const filtered = this.rows.filter(r => {
                const isEmpty = !r.value || r.value.trim() === '';
                if (this.filterMode === 'missing' && !isEmpty) return false;
                if (this.filterMode === 'translated' && isEmpty) return false;
                if (q === '') return true;
                return r.key.toLowerCase().includes(q) || (r.value || '').toLowerCase().includes(q);
            });

            filtered.sort((a, b) => {
                const aEmpty = !a.value || a.value.trim() === '';
                const bEmpty = !b.value || b.value.trim() === '';
                if (aEmpty && !bEmpty) return 1;
                if (!aEmpty && bEmpty) return -1;
                return a.key.localeCompare(b.key);
            });

            return filtered;
        },

        get filteredCount() {
            return this.filteredRows.length;
        },

        get pagedRows() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filteredRows.slice(start, start + this.perPage);
        },

        get totalPages() {
            return Math.max(1, Math.ceil(this.filteredCount / this.perPage));
        },

        get pageStart() {
            if (this.filteredCount === 0) return 0;
            return (this.currentPage - 1) * this.perPage + 1;
        },

        get pageEnd() {
            return Math.min(this.currentPage * this.perPage, this.filteredCount);
        },

        addString() {
            let key = this.newKey.trim();
            if (!key) return;

            if (this.rows.some(r => r.key === key)) {
                alert('{{ __('This key already exists.') }}');
                return;
            }

            this.rows.push({ key: key, value: this.newValue.trim() });
            this.newKey = '';
            this.newValue = '';
            this.showAddModal = false;
            this.filterMode = 'all';
            this.search = '';
            this.currentPage = 1;
        },

        async submitForm() {
            if (this.isSubmitting) return;
            this.isSubmitting = true;

            try {
                const formData = new FormData();
                formData.append('_method', 'PUT');
                formData.append('_token', '{{ csrf_token() }}');

                this.rows.forEach(row => {
                    const name = 'translations[' + row.key.replace(/[\[\]]/g, '').replace(/\./g, '___DOT___') + ']';
                    formData.append(name, row.value || '');
                });

                const response = await fetch('{{ route('admin.settings.language.translations.update', $locale) }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    redirect: 'follow',
                });

                if (response.ok || response.redirected) {
                    window.location.reload();
                } else {
                    alert('{{ __('Failed to save translations.') }}');
                    this.isSubmitting = false;
                }
            } catch (e) {
                alert('{{ __('Error:') }} ' + e.message);
                this.isSubmitting = false;
            }
        },
    }
}
</script>
@endsection