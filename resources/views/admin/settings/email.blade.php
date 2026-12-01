@extends('admin.settings.layout')

@section('settings')
    <div x-data="emailSettings()" class="space-y-6">

        <form method="POST" action="{{ route('admin.settings.email.update') }}" class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-lg font-semibold text-gray-900">{{ __('Email / SMTP') }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ __('Configure how your site sends emails.') }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Mail Driver') }}</label>
                    <select name="mail_driver" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                        @foreach (['smtp', 'sendmail', 'mailgun', 'ses', 'postmark', 'log', 'array'] as $driver)
                            <option value="{{ $driver }}" @selected(old('mail_driver', $options['mail_driver'] ?? 'smtp') === $driver)>{{ $driver }}</option>
                        @endforeach
                    </select>
                    @error('mail_driver') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Mail Host') }}</label>
                    <input type="text" name="mail_host" value="{{ old('mail_host', $options['mail_host'] ?? '') }}" placeholder="smtp.mailtrap.io" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                    @error('mail_host') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Mail Port') }}</label>
                    <input type="number" name="mail_port" value="{{ old('mail_port', $options['mail_port'] ?? '') }}" placeholder="587" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                    @error('mail_port') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Mail Username') }}</label>
                    <input type="text" name="mail_username" value="{{ old('mail_username', $options['mail_username'] ?? '') }}" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                    @error('mail_username') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Mail Password') }}</label>
                    <input type="password" name="mail_password" value="{{ old('mail_password', $options['mail_password'] ?? '') }}" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                    @error('mail_password') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Mail Encryption') }}</label>
                    <select name="mail_encryption" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                        <option value="null" @selected(old('mail_encryption', $options['mail_encryption'] ?? 'null') === 'null')>{{ __('None') }}</option>
                        <option value="tls" @selected(old('mail_encryption', $options['mail_encryption'] ?? '') === 'tls')>TLS</option>
                        <option value="ssl" @selected(old('mail_encryption', $options['mail_encryption'] ?? '') === 'ssl')>SSL</option>
                    </select>
                    @error('mail_encryption') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('From Address') }}</label>
                    <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $options['mail_from_address'] ?? '') }}" placeholder="{{ config('mail.from.address', 'noreply@example.com') }}" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                    <p class="text-xs text-gray-500 mt-1">{{ __('Leave empty to use the system default.') }}</p>
                    @error('mail_from_address') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('From Name') }}</label>
                    <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $options['mail_from_name'] ?? '') }}" placeholder="{{ config('mail.from.name', 'RJ CMS') }}" class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                    <p class="text-xs text-gray-500 mt-1">{{ __('Leave empty to use the system default.') }}</p>
                    @error('mail_from_name') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                </div>

            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="bg-gradient-to-r from-rj-purple to-rj-pink text-white px-5 py-2.5 rounded-lg font-medium hover:opacity-90 transition">
                    {{ __('Save') }}
                </button>

                <button type="button" @click="showTest = true" class="border border-gray-300 text-gray-700 px-5 py-2.5 rounded-lg font-medium hover:bg-gray-50 transition">
                    {{ __('Send Test Email') }}
                </button>
            </div>
        </form>

        <div x-show="showTest" x-cloak x-transition.opacity.duration.150ms
             class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 backdrop-blur-sm p-4"
             @keydown.escape.window="showTest = false">
            <div x-show="showTest"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden"
                 @click.outside="showTest = false">

                <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-rj-purple/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-rj-purple" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base font-bold text-gray-900">{{ __('Send Test Email') }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{{ __('Enter an email address to send a test message to.') }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.settings.email.test') }}">
                    @csrf

                    <div class="p-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Recipient Email') }}</label>
                        <input type="email" name="test_email" value="{{ auth()->user()->email }}" required
                               class="w-full rounded-lg border-gray-300 focus:border-rj-purple focus:ring-rj-purple">
                    </div>

                    <div class="px-6 py-4 bg-gray-50 flex items-center justify-end gap-3 border-t border-gray-100">
                        <button type="button" @click="showTest = false"
                                class="px-4 py-2 rounded-lg bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit"
                                class="px-4 py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-sm font-medium text-white hover:opacity-90 transition">
                            {{ __('Send') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
    function emailSettings() {
        return {
            showTest: false,
        };
    }
    </script>
@endsection