<div x-data="mediaPicker()" x-init="init()" x-effect="document.documentElement.style.overflow = isOpen ? 'hidden' : ''" @open-media-picker.window="open($event.detail)">

    <div x-show="isOpen" x-cloak @keydown.escape.window="close()" class="rjmp">

        <div x-show="isOpen" x-transition.opacity @click="close()" class="rjmp-backdrop"></div>

        <div x-show="isOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-4"
             class="rjmp-sheet" role="dialog" aria-modal="true">

            <div class="rjmp-head">
                <div class="rjmp-head-t">
                    <h3>{{ __('Media Library') }}</h3>
                    <p>{{ __('Select a file or upload a new one.') }}</p>
                </div>
                <button type="button" @click="close()" class="rjmp-x" aria-label="{{ __('Close') }}">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="rjmp-toolbar">
                <div class="rjmp-search">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" x-model="search" @input.debounce.300ms="page = 1; loadMedia()"
                           placeholder="{{ __('Search...') }}" autocomplete="off" autocapitalize="none" spellcheck="false">
                </div>

                <label class="rjmp-upload">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>{{ __('Upload') }}</span>
                    <input type="file" class="hidden" multiple
                           accept="image/*,video/*,audio/*,.jpg,.jpeg,.png,.gif,.webp,.svg,.bmp,.ico,.avif,.tiff,.tif,.heic,.mp4,.webm,.mov,.avi,.mkv,.m4v,.wmv,.flv,.3gp,.mpeg,.mpg,.ogv,.mp3,.wav,.ogg,.m4a,.aac,.flac,.opus,.wma,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.rtf,.odt,.ods,.odp,.zip,.rar,.7z,.tar,.gz"
                           @change="uploadFile($event)">
                </label>
            </div>

            <div class="rjmp-chips" role="tablist">
                <template x-for="t in types" :key="t.value">
                    <button type="button" role="tab" :aria-selected="filter === t.value"
                            @click="filter = t.value; page = 1; loadMedia()"
                            :class="filter === t.value ? 'is-active' : ''"
                            class="rjmp-chip" x-text="t.label"></button>
                </template>
            </div>

            <div class="rjmp-body rj-scrollbar">

                <div x-show="loading" class="rjmp-center">
                    <svg class="rjmp-spin" width="32" height="32" fill="none" viewBox="0 0 24 24"><circle opacity=".25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path opacity=".75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                </div>

                <div x-show="!loading && items.length === 0" x-cloak class="rjmp-center rjmp-empty">
                    <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p>{{ __('No media found.') }}</p>
                </div>

                <div x-show="!loading && items.length > 0" x-cloak class="rjmp-grid">
                    <template x-for="item in items" :key="item.id">
                        <button type="button" @click="select(item)"
                                :class="selected && selected.id === item.id ? 'is-selected' : ''"
                                class="rjmp-card">
                            <div class="rjmp-thumb">

                                <template x-if="item.type === 'image'">
                                    <img :src="item.url" :alt="item.original_name" loading="lazy">
                                </template>

                                <template x-if="item.type === 'video'">
                                    <svg width="40" height="40" style="color:#a855f7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </template>

                                <template x-if="item.type === 'audio'">
                                    <svg width="40" height="40" style="color:#ec4899" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/></svg>
                                </template>

                                <template x-if="item.type === 'pdf'">
                                    <svg width="40" height="40" style="color:#ef4444" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </template>

                                <template x-if="item.type === 'archive'">
                                    <svg width="40" height="40" style="color:#f59e0b" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                </template>

                                <template x-if="item.type === 'document'">
                                    <svg width="40" height="40" style="color:#3b82f6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </template>

                                <span x-show="item.type !== 'image' && item.ext" x-text="item.ext" class="rjmp-ext"></span>

                                <span x-show="selected && selected.id === item.id" x-cloak class="rjmp-check">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </div>

                            <div class="rjmp-meta">
                                <div class="rjmp-name" x-text="item.original_name"></div>
                                <div class="rjmp-size" x-text="item.size_human"></div>
                            </div>
                        </button>
                    </template>
                </div>

                <div x-show="!loading && total > items.length" x-cloak class="rjmp-more">
                    <button type="button" @click="loadMore()" class="rjmp-btn">{{ __('Load more') }}</button>
                </div>
            </div>

            <div class="rjmp-foot">
                <div class="rjmp-sel">
                    <span x-show="!selected">{{ __('No file selected.') }}</span>
                    <span x-show="selected" x-cloak class="rjmp-sel-on">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="selected?.original_name"></span>
                    </span>
                </div>

                <div class="rjmp-actions">
                    <button type="button" @click="close()" class="rjmp-btn">{{ __('Cancel') }}</button>
                    <button type="button" @click="confirm()" :disabled="!selected" class="rjmp-btn rjmp-btn-primary">{{ __('Select') }}</button>
                </div>
            </div>

        </div>
    </div>

</div>

<style>
    .rjmp { --rjmp-bottom-nav: 68px; position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 1rem; }
    .rjmp *, .rjmp *::before, .rjmp *::after { box-sizing: border-box; }
    .rjmp [x-cloak] { display: none !important; }
    .rjmp svg { flex-shrink: 0; }
    .rjmp-backdrop { position: absolute; inset: 0; background: rgba(0, 0, 0, .6); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
    .rjmp-sheet { position: relative; display: flex; flex-direction: column; width: 100%; max-width: 64rem; max-height: 90vh; max-height: 90dvh; background: #fff; border-radius: 1rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, .35); overflow: hidden; }

    .rjmp-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 24px; border-bottom: 1px solid #f3f4f6; flex-shrink: 0; }
    .rjmp-head-t { min-width: 0; }
    .rjmp-head h3 { margin: 0; font-size: 16px; font-weight: 600; color: #111827; }
    .rjmp-head p { margin: 2px 0 0; font-size: 12px; color: #6b7280; }
    .rjmp-x { display: grid; place-items: center; width: 40px; height: 40px; flex-shrink: 0; border: 0; border-radius: 10px; background: transparent; color: #9ca3af; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    .rjmp-x:hover, .rjmp-x:active { background: #f3f4f6; color: #4b5563; }

    .rjmp-toolbar { display: flex; align-items: center; gap: 12px; padding: 12px 24px; flex-shrink: 0; }
    .rjmp-search { position: relative; flex: 1; min-width: 0; }
    .rjmp-search svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none; }
    .rjmp-search input { width: 100%; padding: 10px 12px 10px 38px; border: 1px solid #d1d5db; border-radius: 10px; font: inherit; font-size: 14px; color: #111827; background: #fff; outline: 0; -webkit-appearance: none; appearance: none; }
    .rjmp-search input:focus { border-color: var(--rj-purple, #7c3aed); box-shadow: 0 0 0 3px rgba(124, 58, 237, .15); }
    .rjmp-upload { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 16px; border-radius: 10px; background: linear-gradient(90deg, #7c3aed, #ec4899); color: #fff; font-size: 14px; font-weight: 500; cursor: pointer; white-space: nowrap; -webkit-tap-highlight-color: transparent; transition: opacity .2s; }
    .rjmp-upload:hover { opacity: .9; }

    .rjmp-chips { display: flex; gap: 8px; padding: 0 24px 12px; overflow-x: auto; scrollbar-width: none; -webkit-overflow-scrolling: touch; flex-shrink: 0; border-bottom: 1px solid #f3f4f6; }
    .rjmp-chips::-webkit-scrollbar { display: none; }
    .rjmp-chip { flex-shrink: 0; padding: 7px 14px; border: 1px solid #e5e7eb; border-radius: 999px; background: #fff; font: inherit; font-size: 13px; font-weight: 500; color: #4b5563; cursor: pointer; white-space: nowrap; transition: all .15s; -webkit-tap-highlight-color: transparent; }
    .rjmp-chip:hover { border-color: #a78bfa; color: #6d28d9; }
    .rjmp-chip.is-active { background: #7c3aed; border-color: #7c3aed; color: #fff; }

    .rjmp-body { flex: 1; min-height: 200px; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; padding: 16px; }
    .rjmp-center { display: grid; place-items: center; padding: 48px 0; text-align: center; color: #9ca3af; }
    .rjmp-empty p { margin: 12px 0 0; font-size: 14px; color: #6b7280; }
    .rjmp-spin { color: #7c3aed; animation: rjmp-spin .8s linear infinite; }
    @keyframes rjmp-spin { to { transform: rotate(360deg); } }

    .rjmp-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; }
    .rjmp-card { position: relative; display: block; width: 100%; padding: 0; border: 1px solid #e5e7eb; border-radius: 10px; background: #fff; text-align: left; overflow: hidden; cursor: pointer; font: inherit; transition: border-color .15s, box-shadow .15s; -webkit-tap-highlight-color: transparent; }
    .rjmp-card:hover { border-color: #7c3aed; }
    .rjmp-card.is-selected { border-color: #7c3aed; box-shadow: 0 0 0 2px #7c3aed; }
    .rjmp-thumb { position: relative; display: grid; place-items: center; aspect-ratio: 1 / 1; background: #f9fafb; overflow: hidden; }
    .rjmp-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .3s; }
    .rjmp-card:hover .rjmp-thumb img { transform: scale(1.05); }
    .rjmp-ext { position: absolute; left: 8px; bottom: 8px; padding: 2px 6px; border-radius: 4px; background: rgba(17, 24, 39, .75); color: #fff; font-size: 9px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
    .rjmp-check { position: absolute; top: 8px; right: 8px; display: grid; place-items: center; width: 26px; height: 26px; border-radius: 50%; background: #7c3aed; color: #fff; box-shadow: 0 2px 6px rgba(0, 0, 0, .25); }
    .rjmp-meta { padding: 8px 10px; }
    .rjmp-name { font-size: 12px; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rjmp-size { margin-top: 2px; font-size: 10px; color: #6b7280; }
    .rjmp-more { margin-top: 16px; text-align: center; }

    .rjmp-foot { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 14px 24px; border-top: 1px solid #f3f4f6; background: #f9fafb; flex-shrink: 0; }
    .rjmp-sel { min-width: 0; flex: 1; font-size: 12px; color: #6b7280; }
    .rjmp-sel-on { display: flex; align-items: center; gap: 8px; min-width: 0; color: #111827; }
    .rjmp-sel-on svg { color: #16a34a; }
    .rjmp-sel-on span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .rjmp-actions { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
    .rjmp-btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border: 1px solid #d1d5db; border-radius: 10px; background: #fff; font: inherit; font-size: 14px; font-weight: 500; color: #374151; cursor: pointer; white-space: nowrap; transition: all .15s; -webkit-tap-highlight-color: transparent; }
    .rjmp-btn:hover { background: #f9fafb; }
    .rjmp-btn-primary { border-color: transparent; background: linear-gradient(90deg, #7c3aed, #ec4899); color: #fff; }
    .rjmp-btn-primary:hover { background: linear-gradient(90deg, #7c3aed, #ec4899); opacity: .9; }
    .rjmp-btn-primary:disabled { opacity: .5; cursor: not-allowed; }

    @media (min-width: 1025px) {
        .rjmp { left: 16rem; }
    }

    @media (max-width: 1024px) {
        .rjmp { padding: 0; align-items: stretch; }
        .rjmp-backdrop { display: none; }
        .rjmp-sheet { max-width: none; max-height: none; height: 100%; border-radius: 0; box-shadow: none; padding-bottom: var(--rjmp-bottom-nav); }
        .rjmp-head { padding: 10px 12px 10px 16px; padding-top: calc(10px + env(safe-area-inset-top, 0px)); }
        .rjmp-toolbar { padding: 12px 16px; }
        .rjmp-chips { padding: 0 16px 12px; }
        .rjmp-body { padding: 12px; }
        .rjmp-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
        .rjmp-foot { flex-direction: column; align-items: stretch; gap: 10px; padding: 12px 16px calc(12px + env(safe-area-inset-bottom, 0px)); box-shadow: 0 -6px 14px rgba(15, 23, 42, .06); }
        .rjmp-sel { flex: none; }
        .rjmp-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .rjmp-btn { padding: 13px 16px; font-size: 15px; }
    }

    @media (max-width: 640px) {
        .rjmp-search input { font-size: 16px; padding: 12px 12px 12px 38px; }
        .rjmp-upload { padding: 12px 14px; }
        .rjmp-upload span { display: none; }
        .rjmp-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (min-width: 641px) and (max-width: 1024px) {
        .rjmp-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }

    @media (prefers-reduced-motion: reduce) {
        .rjmp-spin { animation: none; }
        .rjmp-thumb img { transition: none; }
    }
</style>

<script>
function mediaPicker() {
    return {
        isOpen: false,
        target: null,
        search: '',
        filter: '',
        items: [],
        total: 0,
        page: 1,
        loading: false,
        selected: null,

        types: [
            { value: '', label: @js(__('All types')) },
            { value: 'image', label: @js(__('Images')) },
            { value: 'video', label: @js(__('Videos')) },
            { value: 'audio', label: @js(__('Audio')) },
            { value: 'pdf', label: @js(__('PDF')) },
            { value: 'document', label: @js(__('Documents')) },
            { value: 'archive', label: @js(__('Archives')) },
        ],

        init() {},

        open(detail) {
            this.target = detail.value;
            this.selected = null;
            this.items = [];
            this.page = 1;
            this.search = '';
            this.filter = detail.type
                || (detail.value && detail.value.dataset ? (detail.value.dataset.mediaType || '') : '');
            this.isOpen = true;
            this.loadMedia();
        },

        close() {
            this.isOpen = false;
            this.selected = null;
        },

        async loadMedia(append = false) {
            this.loading = true;
            try {
                const params = new URLSearchParams({
                    page: this.page,
                    search: this.search || '',
                    type: this.filter || '',
                });
                const res = await fetch(`{{ route('admin.media.picker') }}?${params}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                this.items = append ? [...this.items, ...data.items] : data.items;
                this.total = data.total;
            } catch (e) {
                console.error(e);
            } finally {
                this.loading = false;
            }
        },

        loadMore() {
            this.page++;
            this.loadMedia(true);
        },

        select(item) {
            this.selected = item;
        },

        confirm() {
            if (!this.selected || !this.target) return;
            this.target.value = this.selected.url;
            window.dispatchEvent(new CustomEvent('media-selected', {
                detail: { url: this.selected.url, item: this.selected, target: this.target }
            }));
            this.close();
        },

        async uploadFile(event) {
            const files = Array.from(event.target.files || []);
            if (!files.length) return;

            const formData = new FormData();
            files.forEach(function (f) { formData.append('files[]', f); });

            this.loading = true;
            try {
                const res = await fetch(`{{ route('admin.media.store') }}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData,
                });

                if (res.status === 422) {
                    const data = await res.json();
                    alert(Object.values(data.errors || {}).flat().join('\n') || '{{ __('Upload failed.') }}');
                } else if (res.status === 413) {
                    alert('{{ __('File is too large.') }}');
                } else if (res.ok || res.redirected) {
                    this.page = 1;
                    await this.loadMedia();
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.loading = false;
                event.target.value = '';
            }
        }
    }
}
</script>