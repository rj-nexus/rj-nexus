{{-- ============ LANGUAGE SEARCH ============ --}}
    @php
        $rjSearch = collect($data['locales'])->values()->map(fn ($l) => [
            'code' => $l,
            'name' => rj_lang_name($l),
            'flag' => rj_lang_flag_url($l),
        ]);
    @endphp
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-3"
         x-data="{
            q: '',
            i: 0,
            items: @js($rjSearch),
            plain(s) {
                return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/ə/g, 'e').replace(/ı/g, 'i').trim();
            },
            get results() {
                const q = this.plain(this.q);
                if (!q) return [];
                return this.items
                    .map((item, row) => ({ ...item, row }))
                    .filter(item => this.plain(item.name + ' ' + item.code).includes(q));
            },
            go(item) {
                if (!item) return;
                const el = this.$root.parentElement.querySelectorAll('div[x-data*=nameOpen]')[item.row];
                if (!el) return;
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                el.style.background = '#fef9c3';
                setTimeout(() => el.style.background = '', 1600);
            },
            next(dir) {
                const n = this.results.length;
                if (!n) return;
                this.go(this.results[this.i]);
                this.i = (this.i + dir + n) % n;
            }
         }"
         @keydown.window="if ($event.key === 'F3' && q) { $event.preventDefault(); next($event.shiftKey ? -1 : 1) }">

        <input type="search" x-model="q" @input="i = 0"
               @keydown.enter.prevent="next($event.shiftKey ? -1 : 1)"
               placeholder="{{ __('Search') }}" aria-label="{{ __('Search') }}" autocomplete="off"
               class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-base sm:text-sm py-2.5 sm:py-2">

        {{-- Nəticələr axtarış panelinin altında --}}
        <div x-show="q.trim()" x-cloak class="mt-2 max-h-64 overflow-y-auto divide-y divide-gray-100">
            <template x-for="item in results" :key="item.code">
                <button type="button" @click="go(item)" class="w-full flex items-center gap-3 px-2 py-2.5 text-start rounded-lg hover:bg-gray-50">
                    <span class="w-7 h-7 flex-shrink-0 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center text-[10px] font-semibold text-gray-500">
                        <template x-if="item.flag"><img :src="item.flag" alt="" class="w-full h-full object-cover"></template>
                        <template x-if="!item.flag"><span x-text="item.code.toUpperCase()"></span></template>
                    </span>
                    <span class="text-sm font-medium text-gray-900" x-text="item.name"></span>
                    <span class="text-[11px] text-gray-500 bg-gray-100 rounded px-1.5 py-0.5" x-text="item.code.toUpperCase()"></span>
                </button>
            </template>
            <p x-show="results.length === 0" class="px-2 py-3 text-sm text-gray-500">{{ __('No results') }}</p>
        </div>
    </div>