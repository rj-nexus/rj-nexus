@extends('admin.layouts.app')

@section('title', $template->name)

@section('content')

<div class="max-w-4xl mx-auto py-8" x-data="templateEdit()" x-init="init()" @resize.window="detectDevice()">

    @if (session('warning'))
        <div class="mb-4 bg-amber-50 border-l-4 border-amber-400 text-amber-900 px-4 py-3 rounded-r-lg flex items-start gap-3" role="alert">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            <div class="text-sm">
                <p class="font-semibold">{{ __('RJ Builder is not supported on this device') }}</p>
                <p class="mt-0.5 text-amber-800">{{ session('warning') }}</p>
            </div>
        </div>
    @endif

    <div x-show="builderNotice" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-4 left-4 right-4 sm:left-auto sm:right-4 sm:max-w-sm z-50 bg-amber-50 border border-amber-300 text-amber-900 rounded-lg shadow-lg px-4 py-3 flex items-start gap-3"
         role="alert">
        <svg class="w-5 h-5 flex-shrink-0 mt-0.5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        <div class="flex-1 text-sm">
            <p class="font-semibold">{{ __('RJ Builder is not supported on this device') }}</p>
            <p class="mt-0.5 text-amber-800">{{ __('RJ Builder requires a PC or laptop. Please open this page on a desktop computer.') }}</p>
        </div>
        <button type="button" @click="builderNotice = false" class="text-amber-500 hover:text-amber-700" aria-label="{{ __('Close') }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <a href="{{ route('admin.rjbuilder.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← {{ __('Back') }}</a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">{{ $template->name }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $template->typeLabel() }} · {{ $template->status }}</p>
        </div>
        <div class="flex gap-2 flex-wrap">
            @if($template->status === 'published' && $template->type === 'page')
                <a href="{{ route('frontend.preview', $template) }}" target="_blank" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                    {{ __('Preview on site') }} ↗
                </a>
            @endif

            @if(!$template->is_default)
                <form method="POST" action="{{ route('admin.rjbuilder.set-default', $template) }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 border border-amber-300 text-amber-700 rounded-lg text-sm font-medium hover:bg-amber-50">
                        {{ __('Set as Default') }}
                    </button>
                </form>
            @endif

            @if($template->status === 'published')
                <form method="POST" action="{{ route('admin.rjbuilder.unpublish', $template) }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">
                        {{ __('Unpublish') }}
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.rjbuilder.publish', $template) }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700">
                        {{ __('Publish') }}
                    </button>
                </form>
            @endif

            <a x-show="isDesktop" href="{{ route('admin.rjbuilder.build', $template) }}" class="px-5 py-2 bg-gradient-to-r from-purple-600 to-pink-500 text-white rounded-lg text-sm font-semibold hover:opacity-90">
                {{ __('Open Builder') }} →
            </a>

            <button x-show="!isDesktop" x-cloak type="button" @click="blockBuilder()" class="px-5 py-2 bg-gradient-to-r from-purple-600 to-pink-500 text-white rounded-lg text-sm font-semibold opacity-60 cursor-not-allowed">
                {{ __('Open Builder') }} →
            </button>
        </div>
    </div>

    <div x-show="!isDesktop" x-cloak
         class="mb-4 bg-amber-50 border-l-4 border-amber-400 text-amber-900 px-4 py-3 rounded-r-lg flex items-start gap-3" role="alert">
        <svg class="w-5 h-5 flex-shrink-0 mt-0.5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        <div class="text-sm">
            <p class="font-semibold">{{ __('RJ Builder is not supported on this device') }}</p>
            <p class="mt-0.5 text-amber-800">{{ __('Requires a PC or laptop.') }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-50 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded-r-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded-r-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Template Info') }}</h2>
        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-gray-500">{{ __('Name') }}</dt>
                <dd class="font-medium text-gray-900 mt-1">{{ $template->name }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">{{ __('Type') }}</dt>
                <dd class="font-medium text-gray-900 mt-1">{{ $template->typeLabel() }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">{{ __('Status') }}</dt>
                <dd class="mt-1">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $template->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ ucfirst($template->status) }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-gray-500">{{ __('Default') }}</dt>
                <dd class="font-medium text-gray-900 mt-1">
                    @if($template->is_default)
                        <span class="inline-flex items-center gap-1 text-green-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                            {{ __('Yes') }}
                        </span>
                    @else
                        {{ __('No') }}
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-gray-500">{{ __('Blocks') }}</dt>
                <dd class="font-medium text-gray-900 mt-1">{{ $template->blockCount() }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">{{ __('Updated') }}</dt>
                <dd class="font-medium text-gray-900 mt-1">{{ $template->updated_at->diffForHumans() }}</dd>
            </div>
        </dl>
    </div>

    @if($template->type === 'header')
        <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">{{ __('Header Settings') }}</h2>
                    <p class="text-xs text-gray-500 mt-1">{{ __('Configure how the header behaves on the website.') }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.rjbuilder.update', $template) }}" class="flex items-center gap-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="name" value="{{ $template->name }}">
                <input type="hidden" name="settings[sticky_header]" value="0">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="settings[sticky_header]" value="1" {{ (isset($template->settings['sticky_header']) && $template->settings['sticky_header'] == '1') ? 'checked' : '' }} class="w-4 h-4 text-purple-600 rounded border-gray-300 focus:ring-purple-500">
                    <span class="text-sm font-medium text-gray-700">{{ __('Sticky Header (Stays fixed at the top when scrolling)') }}</span>
                </label>
                <button type="submit" class="ml-auto px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-medium hover:bg-gray-800">
                    {{ __('Save Setting') }}
                </button>
            </form>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">{{ __('Display Conditions') }}</h2>
                <p class="text-xs text-gray-500 mt-1">{{ __('Choose where this template is displayed.') }}</p>
            </div>
            <button type="button" @click="openConditions()"
                    class="px-4 py-2 border border-purple-300 text-purple-700 rounded-lg text-sm font-medium hover:bg-purple-50">
                {{ __('Edit Conditions') }}
            </button>
        </div>

        <div x-show="!hasConditions" class="text-sm text-gray-500 italic">
            {{ __('No conditions set. This template will not appear anywhere by default.') }}
        </div>

        <div x-show="hasConditions" x-cloak>
            <div class="flex items-center gap-2 mb-2 text-xs text-gray-500">
                <span>{{ __('Match') }}:</span>
                <span class="font-semibold uppercase" x-text="conditions.match"></span>
            </div>
            <ul class="space-y-2">
                <template x-for="(rule, i) in (conditions.rules || [])" :key="i">
                    <li class="flex items-center gap-2 text-sm">
                        <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                        <span class="font-medium" x-text="ruleLabel(rule.type)"></span>
                        <span x-show="rule.value" class="text-gray-500" x-text="'→ ' + rule.value"></span>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">{{ __('Display Conditions') }}</h3>
                <button type="button" @click="showModal = false" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">{{ __('Match') }}</label>
                <select x-model="draft.match" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="all">{{ __('All conditions must match') }}</option>
                    <option value="any">{{ __('Any condition can match') }}</option>
                </select>
            </div>

            <div class="mb-4 space-y-2">
                <template x-for="(rule, i) in draft.rules" :key="i">
                    <div class="flex items-center gap-2">
                        <select x-model="rule.type" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <option value="entire_site">{{ __('Entire Site') }}</option>
                            <option value="front_page">{{ __('Front Page') }}</option>
                            <option value="not_front_page">{{ __('Not Front Page') }}</option>
                            <option value="search">{{ __('Search Results') }}</option>
                            <option value="url_contains">{{ __('URL Contains') }}</option>
                            <option value="url_exact">{{ __('URL Is') }}</option>
                        </select>
                        <input type="text" x-model="rule.value" x-show="rule.type === 'url_contains' || rule.type === 'url_exact'"
                               placeholder="{{ __('Value') }}"
                               class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        <button type="button" @click="draft.rules.splice(i, 1)" class="text-red-500 hover:text-red-700 px-2">✕</button>
                    </div>
                </template>
            </div>

            <button type="button" @click="addRule()" class="text-sm text-purple-600 hover:text-purple-800 font-medium mb-4">
                + {{ __('Add Condition') }}
            </button>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-200">
                <button type="button" @click="showModal = false" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">
                    {{ __('Cancel') }}
                </button>
                <button type="button" @click="saveConditions()" :disabled="saving"
                        class="px-5 py-2 bg-purple-600 text-white rounded-lg text-sm font-semibold hover:bg-purple-700 disabled:opacity-60">
                    <span x-text="saving ? '{{ __('Saving...') }}' : '{{ __('Save') }}'"></span>
                </button>
            </div>
        </div>
    </div>

    <script>
        window.__templateId = {{ $template->id }};
        window.__initialConditions = @json($template->conditions ?? []);
        window.__updateConditionsUrl = @json(route('admin.rjbuilder.conditions', $template));
        window.__csrf = @json(csrf_token());
    </script>

    <script>
        function templateEdit() {
            return {
                showModal: false,
                saving: false,
                conditions: window.__initialConditions || {},
                draft: { match: 'all', rules: [] },
                isDesktop: true,
                builderNotice: false,
                noticeTimer: null,

                init() {
                    this.detectDevice();
                },

                detectDevice() {
                    const ua = navigator.userAgent || '';
                    const mobileUa = /Android|iPhone|iPad|iPod|Mobi|Tablet|Silk|Kindle|PlayBook/i.test(ua);
                    const ipadOs = /Macintosh/i.test(ua) && navigator.maxTouchPoints > 1;
                    const coarse = window.matchMedia('(pointer: coarse)').matches;
                    const noHover = window.matchMedia('(hover: none)').matches;
                    const narrow = window.innerWidth < 1024;
                    this.isDesktop = !(mobileUa || ipadOs || coarse || noHover || narrow);
                },

                blockBuilder() {
                    this.builderNotice = true;
                    clearTimeout(this.noticeTimer);
                    this.noticeTimer = setTimeout(() => { this.builderNotice = false; }, 6000);
                },

                get hasConditions() {
                    return this.conditions && Array.isArray(this.conditions.rules) && this.conditions.rules.length > 0;
                },

                ruleLabel(type) {
                    const labels = {
                        'entire_site': '{{ __('Entire Site') }}',
                        'front_page': '{{ __('Front Page') }}',
                        'not_front_page': '{{ __('Not Front Page') }}',
                        'search': '{{ __('Search Results') }}',
                        'url_contains': '{{ __('URL Contains') }}',
                        'url_exact': '{{ __('URL Is') }}',
                    };
                    return labels[type] || type;
                },

                openConditions() {
                    this.draft = {
                        match: this.conditions.match || 'all',
                        rules: Array.isArray(this.conditions.rules) ? JSON.parse(JSON.stringify(this.conditions.rules)) : [],
                    };
                    this.showModal = true;
                },

                addRule() {
                    this.draft.rules.push({ type: 'entire_site', value: '' });
                },

                async saveConditions() {
                    this.saving = true;
                    try {
                        const res = await fetch(window.__updateConditionsUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': window.__csrf,
                            },
                            body: JSON.stringify({ conditions: this.draft }),
                        });
                        if (res.ok) {
                            this.conditions = this.draft;
                            this.showModal = false;
                        }
                    } catch (e) {
                        console.error(e);
                    } finally {
                        this.saving = false;
                    }
                },
            };
        }
    </script>
</div>

@endsection