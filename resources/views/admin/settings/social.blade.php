@extends('admin.settings.layout')

@section('settings')
@php
    $socialProviders = $data['providers'];
    $socialRegions = $data['regions'];

    $isOn = fn ($key) => ($options['social_' . $key . '_enabled'] ?? '0') === '1';
    $enabledCount = collect($socialProviders)->filter(fn ($p, $k) => $isOn($k))->count();
    $masterOn = ($options['social_enabled'] ?? '0') === '1';
    $defaultRole = $options['social_default_role'] ?? 'user';
    $regionCounts = collect($socialProviders)->groupBy('region')->map->count();
@endphp

<div class="space-y-6" x-data="{ region: 'all', master: @js($masterOn), role: @js($defaultRole) }">

    <div class="bg-white rounded-lg shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-gray-900">{{ __('Social Login') }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ __('Let users log in with their social accounts. Enable only the providers you need and enter API keys.') }}</p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-medium text-gray-600">
                <span class="w-1.5 h-1.5 rounded-full {{ $enabledCount > 0 ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                {{ __(':enabled of :total providers enabled', ['enabled' => $enabledCount, 'total' => count($socialProviders)]) }}
            </span>
        </div>

        <form method="POST" action="{{ route('admin.settings.social.update') }}" class="p-6 space-y-6" id="socialForm">
            @csrf
            @method('PUT')

            {{-- Master switch --}}
            <label class="flex items-center justify-between gap-4 rounded-xl border px-4 py-3 cursor-pointer transition"
                   :class="master ? 'border-rj-purple bg-white' : 'border-gray-200 bg-gray-50'">
                <span>
                    <span class="block text-sm font-medium text-gray-900">{{ __('Enable social login') }}</span>
                    <span class="block text-xs text-gray-500 mt-0.5">{{ __('Master switch for all social login providers.') }}</span>
                </span>
                <span class="relative inline-flex items-center flex-shrink-0">
                    <input type="checkbox" name="social_enabled" value="1" role="switch"
                           x-model="master"
                           {{ $masterOn ? 'checked' : '' }}
                           class="sr-only peer">
                    <span class="w-10 h-6 rounded-full bg-gray-300 peer-checked:bg-rj-purple peer-focus-visible:ring-2 peer-focus-visible:ring-rj-purple peer-focus-visible:ring-offset-2 transition"></span>
                    <span class="absolute left-0.5 top-0.5 w-5 h-5 rounded-full bg-white shadow transition peer-checked:translate-x-4"></span>
                </span>
            </label>

            <p x-show="!master" x-cloak class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">
                {{ __('Social login is off. Your provider settings are kept, but no provider will appear on the login page.') }}
            </p>

            <div class="space-y-6 transition" :class="master ? '' : 'opacity-60'">

                {{-- Registration rules --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="flex items-start justify-between gap-4 rounded-xl border border-gray-200 px-4 py-3 cursor-pointer">
                        <span>
                            <span class="block text-sm font-medium text-gray-700">{{ __('Auto-register new users') }}</span>
                            <span class="block text-xs text-gray-500 mt-0.5">{{ __('Create account automatically on first social login.') }}</span>
                        </span>
                        <span class="relative inline-flex items-center flex-shrink-0 mt-0.5">
                            <input type="checkbox" name="social_auto_register" value="1" role="switch"
                                   {{ ($options['social_auto_register'] ?? '1') === '1' ? 'checked' : '' }}
                                   class="sr-only peer">
                            <span class="w-9 h-5 rounded-full bg-gray-300 peer-checked:bg-rj-purple peer-focus-visible:ring-2 peer-focus-visible:ring-rj-purple peer-focus-visible:ring-offset-2 transition"></span>
                            <span class="absolute left-0.5 top-0.5 w-4 h-4 rounded-full bg-white shadow transition peer-checked:translate-x-4"></span>
                        </span>
                    </label>

                    <label class="flex items-start justify-between gap-4 rounded-xl border border-gray-200 px-4 py-3 cursor-pointer">
                        <span>
                            <span class="block text-sm font-medium text-gray-700">{{ __('Auto-link by email') }}</span>
                            <span class="block text-xs text-gray-500 mt-0.5">{{ __('Link social account to existing user with same email.') }}</span>
                        </span>
                        <span class="relative inline-flex items-center flex-shrink-0 mt-0.5">
                            <input type="checkbox" name="social_auto_link" value="1" role="switch"
                                   {{ ($options['social_auto_link'] ?? '1') === '1' ? 'checked' : '' }}
                                   class="sr-only peer">
                            <span class="w-9 h-5 rounded-full bg-gray-300 peer-checked:bg-rj-purple peer-focus-visible:ring-2 peer-focus-visible:ring-rj-purple peer-focus-visible:ring-offset-2 transition"></span>
                            <span class="absolute left-0.5 top-0.5 w-4 h-4 rounded-full bg-white shadow transition peer-checked:translate-x-4"></span>
                        </span>
                    </label>
                </div>

                <div>
                    <label for="social_default_role" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Default role for new users') }}</label>
                    <select id="social_default_role" name="social_default_role" x-model="role"
                            class="w-full md:w-64 rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-sm">
                        <option value="user" {{ $defaultRole === 'user' ? 'selected' : '' }}>{{ __('User') }}</option>
                        <option value="editor" {{ $defaultRole === 'editor' ? 'selected' : '' }}>{{ __('Editor') }}</option>
                        <option value="admin" {{ $defaultRole === 'admin' ? 'selected' : '' }}>{{ __('Admin') }}</option>
                    </select>
                    <p x-show="role === 'admin'" x-cloak class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800 md:max-w-xl">
                        {{ __('Anyone who signs up with a social account will get full admin access. Use this only on a private site.') }}
                    </p>
                </div>

                {{-- Region filter --}}
                <div class="border-t border-gray-100 pt-5 flex flex-wrap items-center gap-2" role="group" aria-label="{{ __('Filter by region:') }}">
                    <span class="text-xs text-gray-500 mr-2">{{ __('Filter by region:') }}</span>

                    <button type="button" @click="region = 'all'"
                            :aria-pressed="region === 'all'"
                            :class="region === 'all' ? 'bg-rj-purple text-white border-rj-purple' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-xs font-medium transition">
                        {{ __('All') }}
                        <span class="opacity-75">{{ count($socialProviders) }}</span>
                    </button>

                    @foreach ($socialRegions as $regionKey => $regionInfo)
                        <button type="button" @click="region = @js($regionKey)"
                                :aria-pressed="region === @js($regionKey)"
                                :class="region === @js($regionKey) ? 'bg-rj-purple text-white border-rj-purple' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-xs font-medium transition">
                            {!! rj_social_region_icon($regionKey, 16) !!}
                            {{ __($regionInfo['label']) }}
                            <span class="opacity-75">{{ $regionCounts[$regionKey] ?? 0 }}</span>
                        </button>
                    @endforeach
                </div>

                {{-- Providers --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
                    @foreach ($socialProviders as $key => $provider)
                        @php
                            $enabled = $isOn($key);
                            $regionKey = isset($socialRegions[$provider['region'] ?? '']) ? $provider['region'] : 'global';

                            $color = preg_match('/^#[0-9a-fA-F]{6}$/', $provider['color'] ?? '') ? $provider['color'] : '#6b7280';
                            [$cr, $cg, $cb] = sscanf($color, '#%02x%02x%02x');
                            $avatarText = (0.299 * $cr + 0.587 * $cg + 0.114 * $cb) > 160 ? '#111827' : '#ffffff';

                            $callbackUrl = url('/auth/' . $key . '/callback');
                        @endphp

                        <div x-show="region === 'all' || region === @js($regionKey)"
                             x-data="{ enabled: @js($enabled), open: @js($enabled) }"
                             class="border rounded-xl overflow-hidden bg-white transition"
                             :class="enabled ? 'border-rj-purple' : 'border-gray-200 hover:border-gray-300'">

                            <div class="flex items-center justify-between gap-3 px-4 py-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 font-bold text-sm"
                                         style="background-color: {{ $color }}; color: {{ $avatarText }};">
                                        {{ strtoupper(substr($provider['label'], 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-medium text-gray-900 truncate">{{ $provider['label'] }}</span>
                                            <span x-show="enabled" x-cloak class="rounded-full bg-green-100 px-2 py-0.5 text-[11px] font-medium text-green-700">{{ __('Enabled') }}</span>
                                            <span x-show="!enabled" class="rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-500">{{ __('Disabled') }}</span>
                                        </div>
                                        <div class="mt-0.5 flex items-center gap-1.5 text-xs text-gray-500">
                                            {!! rj_social_region_icon($regionKey, 14) !!}
                                            {{ __($socialRegions[$regionKey]['label']) }}
                                        </div>
                                    </div>
                                </div>

                                <label class="relative inline-flex items-center flex-shrink-0 cursor-pointer" title="{{ __('Enable') }} {{ $provider['label'] }}">
                                    <input type="hidden" name="providers[{{ $key }}][enabled]" value="0">
                                    <input type="checkbox" name="providers[{{ $key }}][enabled]" value="1" role="switch"
                                           aria-label="{{ __('Enable') }} {{ $provider['label'] }}"
                                           x-model="enabled"
                                           @change="if (enabled) open = true"
                                           {{ $enabled ? 'checked' : '' }}
                                           class="sr-only peer">
                                    <span class="w-9 h-5 rounded-full bg-gray-300 peer-checked:bg-rj-purple peer-focus-visible:ring-2 peer-focus-visible:ring-rj-purple peer-focus-visible:ring-offset-2 transition"></span>
                                    <span class="absolute left-0.5 top-0.5 w-4 h-4 rounded-full bg-white shadow transition peer-checked:translate-x-4"></span>
                                </label>
                            </div>

                            <div class="flex items-center justify-between gap-3 px-4 py-2 border-t border-gray-100 bg-gray-50/50">
                                <button type="button" @click="open = !open" :aria-expanded="open"
                                        class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 hover:text-gray-900 transition">
                                    <svg class="w-4 h-4 transition" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                    <span x-show="!open">{{ __('Configure') }}</span>
                                    <span x-show="open" x-cloak>{{ __('Hide settings') }}</span>
                                </button>

                                <a href="{{ $provider['docs'] }}" target="_blank" rel="noopener noreferrer"
                                   class="text-xs text-rj-purple hover:underline inline-flex items-center gap-1">
                                    {{ __('Docs') }}
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>

                            <div x-show="open" x-cloak x-transition class="px-4 py-4 border-t border-gray-100 space-y-3">
                                @foreach ($provider['fields'] as $field => $meta)
                                    @php
                                        $fieldName = 'social_' . $key . '_' . $field;
                                        $fieldValue = $options[$fieldName] ?? '';
                                        $fieldId = 'social_' . $key . '_' . $field;
                                    @endphp

                                    <div x-data="{ show: false }">
                                        <label for="{{ $fieldId }}" class="block text-xs font-medium text-gray-700 mb-1">{{ __($meta['label']) }}</label>

                                        @if ($meta['type'] === 'textarea')
                                            <textarea id="{{ $fieldId }}" name="providers[{{ $key }}][{{ $field }}]" rows="3"
                                                      class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-xs font-mono">{{ $fieldValue }}</textarea>
                                        @elseif ($meta['type'] === 'password')
                                            <div class="relative">
                                                <input id="{{ $fieldId }}" type="password" :type="show ? 'text' : 'password'"
                                                       name="providers[{{ $key }}][{{ $field }}]"
                                                       value="{{ $fieldValue }}"
                                                       autocomplete="new-password"
                                                       class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-xs font-mono pr-16">
                                                <button type="button" @click="show = !show"
                                                        class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-gray-500 hover:text-gray-800 transition">
                                                    <span x-show="!show">{{ __('Show') }}</span>
                                                    <span x-show="show" x-cloak>{{ __('Hide') }}</span>
                                                </button>
                                            </div>
                                        @else
                                            <input id="{{ $fieldId }}" type="{{ $meta['type'] }}"
                                                   name="providers[{{ $key }}][{{ $field }}]"
                                                   value="{{ $fieldValue }}"
                                                   autocomplete="off"
                                                   class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple text-xs font-mono">
                                        @endif
                                    </div>
                                @endforeach

                                <div x-data="{ copied: false }" class="pt-1">
                                    <span class="block text-xs font-medium text-gray-700 mb-1">{{ __('Redirect URI:') }}</span>
                                    <div class="flex items-center gap-2">
                                        <code class="flex-1 min-w-0 truncate font-mono text-xs bg-gray-50 px-2 py-1.5 rounded-lg border border-gray-200">{{ $callbackUrl }}</code>
                                        <button type="button"
                                                @click="navigator.clipboard.writeText(@js($callbackUrl)).then(() => { copied = true; setTimeout(() => copied = false, 1500) })"
                                                class="flex-shrink-0 rounded-lg border border-gray-300 px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition">
                                            <span x-show="!copied">{{ __('Copy') }}</span>
                                            <span x-show="copied" x-cloak>{{ __('Copied') }}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="sticky bottom-0 z-10 -mx-6 -mb-6 px-6 py-4 bg-white border-t border-gray-100 rounded-b-lg flex flex-wrap items-center gap-3">
                <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition">
                    {{ __('Save Changes') }}
                </button>
                <span class="text-xs text-gray-500">{{ __('Only enabled providers will appear on the login page.') }}</span>
            </div>

        </form>
    </div>

</div>
@endsection