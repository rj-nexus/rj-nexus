@extends('admin.layouts.app')

@section('title', __('Edit Form'))

@section('content')
@php
    $locales = $locales ?? rj_frontend_locales();
    $baseLocale = config('app.base_locale', config('app.locale'));
    $translationLocales = array_values(array_diff($locales, [$baseLocale]));

    $formTranslations = is_array($form->translations) ? $form->translations : [];

    $rjFlagUrl = function (string $code) {
        static $cache = [];
        if (array_key_exists($code, $cache)) {
            return $cache[$code];
        }

        $names = array_values(array_unique(array_filter([
            $code,
            strtolower($code),
            str_replace('_', '-', strtolower($code)),
            strtolower(preg_split('/[-_]/', $code)[0] ?? ''),
        ])));

        foreach ($names as $n) {
            foreach (['svg', 'webp', 'png', 'jpg', 'jpeg', 'gif', 'avif'] as $e) {
                if (file_exists(public_path("images/flags/{$n}.{$e}"))) {
                    return $cache[$code] = asset("images/flags/{$n}.{$e}");
                }
            }
        }

        return $cache[$code] = null;
    };

    $preparedFields = $form->fields->map(function($f) use ($translationLocales) {
        $rawOptions = is_array($f->options) ? $f->options : [];
        $normalizedOptions = [];

        foreach ($rawOptions as $o) {
            if (is_array($o)) {
                $value = trim((string) ($o['value'] ?? ''));
                $label = trim((string) ($o['label'] ?? $value));
                if ($value === '' && $label === '') continue;
                $normalizedOptions[] = [
                    'value' => $value !== '' ? $value : \Illuminate\Support\Str::slug($label, '_'),
                    'label' => $label !== '' ? $label : $value,
                ];
            } elseif (is_scalar($o)) {
                $text = trim((string) $o);
                if ($text === '') continue;
                $value = \Illuminate\Support\Str::slug($text, '_');
                $normalizedOptions[] = ['value' => $value !== '' ? $value : $text, 'label' => $text];
            }
        }

        $trans = [];
        foreach ($translationLocales as $locale) {
            $tr = is_array($f->translations[$locale] ?? null) ? $f->translations[$locale] : [];
            $trans[$locale] = [
                'label' => (string) ($tr['label'] ?? ''),
                'placeholder' => (string) ($tr['placeholder'] ?? ''),
                'help_text' => (string) ($tr['help_text'] ?? ''),
            ];
        }

        $optionsWithTrans = [];
        foreach ($normalizedOptions as $o) {
            $optTrans = [];
            foreach ($translationLocales as $locale) {
                $optTrans[$locale] = (string) ($f->translations[$locale]['options'][$o['value']] ?? '');
            }
            $optionsWithTrans[] = [
                'value' => $o['value'],
                'label' => $o['label'],
                'translations' => $optTrans,
            ];
        }

        return [
            'type' => $f->type,
            'name' => $f->name,
            'label' => $f->label,
            'placeholder' => $f->placeholder ?? '',
            'help_text' => $f->help_text ?? '',
            'is_required' => (bool) $f->is_required,
            'options' => $optionsWithTrans,
            'translations' => $trans,
        ];
    })->values()->all();
@endphp

<style>
    .rj-cflag { display: inline-block; flex-shrink: 0; width: 20px; height: 20px; border-radius: 50%; object-fit: cover; background: #e2e8f0; box-shadow: 0 0 0 1px rgba(15, 23, 42, .08), 0 2px 5px -1px rgba(15, 23, 42, .18); transition: box-shadow .2s, transform .2s; }
    .rj-cflag-ph { display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 700; text-transform: uppercase; color: #64748b; }
</style>

<div class="max-w-5xl mx-auto space-y-6" x-data="formEditor(@js($preparedFields), @js($translationLocales))">

    <div class="flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.plugin.forms.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-base font-semibold text-gray-900">{{ __('Edit Form') }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $form->name }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.plugin.forms.submissions.index', $form) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-sm font-medium text-gray-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                {{ __('Submissions') }}
                <span class="px-1.5 py-0.5 rounded-full bg-white text-[10px]">{{ $form->submissions()->count() }}</span>
            </a>
            <a href="{{ route('admin.plugin.forms.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Cancel') }}</a>
            <button type="submit" form="edit-form" class="inline-flex items-center px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                {{ __('Save Form') }}
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded-r-lg">
            <ul class="text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="edit-form" method="POST" action="{{ route('admin.plugin.forms.update', $form) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <input type="hidden" name="fields" :value="JSON.stringify(payload)">

        <div class="bg-white rounded-lg shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-base font-semibold text-gray-900">{{ __('Form Details') }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">{{ rj_lang_name($baseLocale) }} — {{ __('default language') }}</p>
            </div>

            <div class="p-6 space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            {{ __('Name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $form->name) }}" required
                               class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Slug') }}</label>
                        <input type="text" name="slug" value="{{ old('slug', $form->slug) }}"
                               class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm font-mono lowercase">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Description') }}</label>
                    <textarea name="description" rows="2"
                              class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">{{ old('description', $form->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Status') }}</label>
                    <select name="status" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                        <option value="active" {{ old('status', $form->status) === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="inactive" {{ old('status', $form->status) === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                    </select>
                </div>
            </div>
        </div>

        @if(!empty($translationLocales))
        <div class="bg-white rounded-lg shadow-sm border border-gray-100" x-data="{ activeTransLocale: @js($translationLocales[0]) }">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-base font-semibold text-gray-900">{{ __('Translations') }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">{{ __('Translate form name, description and messages for other languages.') }}</p>
            </div>

            <div class="border-b border-gray-100 px-6">
                <nav class="flex gap-1 -mb-px overflow-x-auto">
                    @foreach($translationLocales as $locale)
                        @php $flag = $rjFlagUrl($locale); @endphp
                        <button type="button" @click="activeTransLocale = @js($locale)"
                                :class="activeTransLocale === @js($locale) ? 'border-rj-purple text-rj-purple' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                class="px-3 py-3 border-b-2 text-sm font-medium transition whitespace-nowrap flex items-center gap-2">
                            @if ($flag)
                                <img src="{{ $flag }}" alt="" class="rj-cflag" loading="lazy" draggable="false">
                            @else
                                <span class="rj-cflag rj-cflag-ph" aria-hidden="true">{{ substr($locale, 0, 2) }}</span>
                            @endif
                            {{ rj_lang_name($locale) }}
                            <span class="uppercase text-xs opacity-60">{{ $locale }}</span>
                        </button>
                    @endforeach
                </nav>
            </div>

            @foreach($translationLocales as $locale)
                @php $t = $formTranslations[$locale] ?? []; @endphp
                <div x-show="activeTransLocale === @js($locale)" class="p-6 space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Name') }} ({{ rj_lang_name($locale) }})</label>
                        <input type="text" name="translations[{{ $locale }}][name]" value="{{ old("translations.{$locale}.name", $t['name'] ?? '') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Description') }} ({{ rj_lang_name($locale) }})</label>
                        <textarea name="translations[{{ $locale }}][description]" rows="2"
                                  class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">{{ old("translations.{$locale}.description", $t['description'] ?? '') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Submit Button Text') }}</label>
                            <input type="text" name="translations[{{ $locale }}][submit_text]" value="{{ old("translations.{$locale}.submit_text", $t['submit_text'] ?? '') }}"
                                   placeholder="{{ __('Submit') }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Success Message') }}</label>
                            <input type="text" name="translations[{{ $locale }}][success_message]" value="{{ old("translations.{$locale}.success_message", $t['success_message'] ?? '') }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Error Message') }}</label>
                            <input type="text" name="translations[{{ $locale }}][error_message]" value="{{ old("translations.{$locale}.error_message", $t['error_message'] ?? '') }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @endif

        <div class="bg-white rounded-lg shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-900">{{ __('Form Fields') }}</h3>
                <button type="button" @click="addField()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-700 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('Add Field') }}
                </button>
            </div>

            <div class="p-6 space-y-4">
                <template x-if="fields.length === 0">
                    <div class="text-center py-8 text-sm text-gray-500">
                        {{ __('No fields added yet. Click "Add Field" to start building your form.') }}
                    </div>
                </template>

                <template x-for="(field, index) in fields" :key="index">
                    <div class="p-4 border border-gray-200 rounded-lg bg-gray-50 relative group">
                        <button type="button" @click="fields.splice(index, 1)"
                                class="absolute top-2 right-2 w-6 h-6 rounded-md bg-red-100 text-red-600 flex items-center justify-center opacity-0 group-hover:opacity-100 transition hover:bg-red-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">
                                    {{ __('Label') }} <span class="text-gray-400 font-normal">({{ $baseLocale }})</span>
                                </label>
                                <input type="text" x-model="field.label" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm" placeholder="{{ __('e.g. Full Name') }}">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">{{ __('Name (ID)') }}</label>
                                <input type="text" x-model="field.name" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm font-mono" placeholder="{{ __('e.g. full_name') }}">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">{{ __('Type') }}</label>
                                <select x-model="field.type" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                                    <option value="text">{{ __('Text') }}</option>
                                    <option value="email">{{ __('Email') }}</option>
                                    <option value="tel">{{ __('Phone') }}</option>
                                    <option value="url">{{ __('URL') }}</option>
                                    <option value="number">{{ __('Number') }}</option>
                                    <option value="date">{{ __('Date') }}</option>
                                    <option value="time">{{ __('Time') }}</option>
                                    <option value="textarea">{{ __('Textarea') }}</option>
                                    <option value="select">{{ __('Select') }}</option>
                                    <option value="checkbox">{{ __('Checkbox') }}</option>
                                    <option value="file">{{ __('File') }}</option>
                                </select>
                            </div>

                            <div class="flex items-center pt-5">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" x-model="field.is_required" class="rounded border-gray-300 text-rj-purple focus:ring-rj-purple">
                                    <span class="text-sm text-gray-700">{{ __('Required') }}</span>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div x-show="field.type !== 'file'">
                                <label class="block text-xs font-medium text-gray-700 mb-1">
                                    {{ __('Placeholder') }} <span class="text-gray-400 font-normal">({{ $baseLocale }})</span>
                                </label>
                                <input type="text" x-model="field.placeholder" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                            </div>
                            <div :class="{ 'md:col-span-2': field.type === 'file' }">
                                <label class="block text-xs font-medium text-gray-700 mb-1">
                                    {{ __('Help Text') }} <span class="text-gray-400 font-normal">({{ $baseLocale }})</span>
                                </label>
                                <input type="text" x-model="field.help_text" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                            </div>
                        </div>

                        <template x-if="field.type === 'select' || field.type === 'checkbox'">
                            <div class="mt-4 p-3 bg-white rounded-lg border border-gray-200">
                                <div class="text-xs font-bold text-gray-700 uppercase tracking-wide mb-2">
                                    {{ __('Options') }} <span class="text-gray-400 font-normal">({{ $baseLocale }})</span>
                                </div>

                                <template x-for="(opt, oi) in field.options" :key="oi">
                                    <div class="mb-3">
                                        <div class="flex gap-2 items-center">
                                            <input type="text" x-model="opt.value" placeholder="value"
                                                   class="w-32 rounded-lg border-gray-300 text-xs font-mono focus:border-rj-purple focus:ring-rj-purple">
                                            <input type="text" x-model="opt.label" placeholder="label"
                                                   class="flex-1 rounded-lg border-gray-300 text-sm focus:border-rj-purple focus:ring-rj-purple">
                                            <button type="button" @click="removeOption(field, oi)"
                                                    class="w-7 h-7 rounded bg-red-100 text-red-600 hover:bg-red-200 transition flex items-center justify-center flex-shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>

                                        @if(!empty($translationLocales))
                                        <div class="grid grid-cols-1 md:grid-cols-{{ min(count($translationLocales), 3) }} gap-2 mt-1.5">
                                            @foreach($translationLocales as $locale)
                                                @php $flag = $rjFlagUrl($locale); @endphp
                                                <div class="flex items-center gap-2">
                                                    @if ($flag)
                                                        <img src="{{ $flag }}" alt="" class="rj-cflag" loading="lazy" draggable="false" style="width:16px;height:16px;">
                                                    @else
                                                        <span class="rj-cflag rj-cflag-ph" aria-hidden="true" style="width:16px;height:16px;font-size:7px;">{{ substr($locale, 0, 2) }}</span>
                                                    @endif
                                                    <input type="text" x-model="opt.translations['{{ $locale }}']" placeholder="{{ rj_lang_name($locale) }}"
                                                           class="flex-1 rounded-lg border-gray-200 text-xs focus:border-rj-purple focus:ring-rj-purple">
                                                </div>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                </template>

                                <button type="button" @click="addOption(field)"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded bg-gray-100 hover:bg-gray-200 text-xs font-medium text-gray-700 transition">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    {{ __('Add Option') }}
                                </button>
                            </div>
                        </template>

                        @if(!empty($translationLocales))
                        <details class="mt-4">
                            <summary class="cursor-pointer text-xs font-bold text-gray-600 uppercase tracking-wide select-none">
                                {{ __('Translations') }} ({{ count($translationLocales) }})
                            </summary>

                            <div class="mt-3 space-y-3">
                                @foreach($translationLocales as $locale)
                                    @php $flag = $rjFlagUrl($locale); @endphp
                                    <div class="p-3 bg-white border border-gray-200 rounded-lg">
                                        <div class="text-xs font-bold text-gray-700 uppercase mb-2 flex items-center gap-2">
                                            @if ($flag)
                                                <img src="{{ $flag }}" alt="" class="rj-cflag" loading="lazy" draggable="false" style="width:16px;height:16px;">
                                            @else
                                                <span class="rj-cflag rj-cflag-ph" aria-hidden="true" style="width:16px;height:16px;font-size:7px;">{{ substr($locale, 0, 2) }}</span>
                                            @endif
                                            {{ rj_lang_name($locale) }}
                                            <span class="text-gray-400 font-normal">{{ $locale }}</span>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                            <div>
                                                <label class="block text-xs text-gray-600 mb-1">{{ __('Label') }}</label>
                                                <input type="text" x-model="field.translations['{{ $locale }}'].label"
                                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-rj-purple focus:ring-rj-purple"
                                                       placeholder="{{ __('Label') }}">
                                            </div>
                                            <div>
                                                <label class="block text-xs text-gray-600 mb-1">{{ __('Placeholder') }}</label>
                                                <input type="text" x-model="field.translations['{{ $locale }}'].placeholder"
                                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-rj-purple focus:ring-rj-purple"
                                                       placeholder="{{ __('Placeholder') }}">
                                            </div>
                                            <div>
                                                <label class="block text-xs text-gray-600 mb-1">{{ __('Help Text') }}</label>
                                                <input type="text" x-model="field.translations['{{ $locale }}'].help_text"
                                                       class="w-full rounded-lg border-gray-300 text-sm focus:border-rj-purple focus:ring-rj-purple"
                                                       placeholder="{{ __('Help Text') }}">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </details>
                        @endif
                    </div>
                </template>
            </div>
        </div>
    </form>

</div>

<script>
function formEditor(initialFields, translationLocales) {
    return {
        fields: initialFields,
        translationLocales: translationLocales,

        get payload() {
            return this.fields.map(f => {
                const translations = {};

                this.translationLocales.forEach(locale => {
                    const tr = f.translations?.[locale] || {};
                    const entry = {
                        label: tr.label || '',
                        placeholder: tr.placeholder || '',
                        help_text: tr.help_text || '',
                    };

                    const optMap = {};
                    (f.options || []).forEach(opt => {
                        const val = opt.translations?.[locale] || '';
                        if (opt.value && val) {
                            optMap[opt.value] = val;
                        }
                    });

                    if (Object.keys(optMap).length > 0) {
                        entry.options = optMap;
                    }

                    translations[locale] = entry;
                });

                return {
                    type: f.type,
                    name: f.name,
                    label: f.label,
                    placeholder: f.placeholder,
                    help_text: f.help_text,
                    is_required: !!f.is_required,
                    options: (f.options || []).map(o => ({ value: o.value, label: o.label })),
                    translations: translations,
                };
            });
        },

        addField() {
            const translations = {};
            this.translationLocales.forEach(locale => {
                translations[locale] = { label: '', placeholder: '', help_text: '' };
            });

            this.fields.push({
                type: 'text',
                name: '',
                label: '',
                placeholder: '',
                help_text: '',
                is_required: false,
                options: [],
                translations: translations,
            });
        },

        addOption(field) {
            const opt = {
                value: 'option_' + ((field.options?.length || 0) + 1),
                label: '',
                translations: {},
            };
            this.translationLocales.forEach(locale => opt.translations[locale] = '');
            field.options.push(opt);
        },

        removeOption(field, index) {
            field.options.splice(index, 1);
        },
    };
}
</script>
@endsection