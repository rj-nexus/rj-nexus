<?php

use App\Models\Option;

if (!function_exists('rj_get_option')) {
    function rj_get_option(string $name, $default = null)
    {
        return Option::get($name, $default);
    }
}

if (!function_exists('rj_set_option')) {
    function rj_set_option(string $name, $value, string $group = 'general', string $type = 'text', bool $autoload = true): void
    {
        Option::set($name, $value, $group, $type, $autoload);
    }
}

if (!function_exists('rj_delete_option')) {
    function rj_delete_option(string $name): void
    {
        Option::forget($name);
    }
}

if (!function_exists('rj_flush_options')) {
    function rj_flush_options(): void
    {
        Option::flush();
    }
}

if (!function_exists('rj_available_locales')) {
    function rj_available_locales(): array
    {
        $path = lang_path();
        $locales = [];

        if (is_dir($path)) {
            foreach (scandir($path) as $item) {
                if ($item === '.' || $item === '..' || $item === 'vendor') {
                    continue;
                }

                if (is_dir($path . '/' . $item)) {
                    $locales[] = $item;
                } elseif (pathinfo($item, PATHINFO_EXTENSION) === 'json') {
                    $locales[] = pathinfo($item, PATHINFO_FILENAME);
                }
            }
        }

        if (empty($locales)) {
            $locales = [config('app.locale', 'en')];
        }

        return array_values(array_unique($locales));
    }
}

if (!function_exists('rj_frontend_locales')) {
    function rj_frontend_locales(): array
    {
        $raw = rj_get_option('frontend_locales', '[]');

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $locales = is_array($decoded) ? $decoded : [];
        } else {
            $locales = is_array($raw) ? $raw : [];
        }

        $locales = array_values(array_filter($locales, fn ($l) => is_string($l) && $l !== ''));

        if (empty($locales)) {
            return [config('app.locale', 'en')];
        }

        $available = rj_available_locales();
        $locales = array_values(array_intersect($locales, $available));

        return $locales ?: [config('app.locale', 'en')];
    }
}

if (!function_exists('rj_set_frontend_locales')) {
    function rj_set_frontend_locales(array $locales): void
    {
        $available = rj_available_locales();

        $locales = array_values(array_filter(
            array_unique($locales),
            fn ($l) => in_array($l, $available, true)
        ));

        rj_set_option('frontend_locales', json_encode($locales, JSON_UNESCAPED_UNICODE));
        rj_flush_options();
    }
}

if (!function_exists('rj_is_frontend_locale')) {
    function rj_is_frontend_locale(string $locale): bool
    {
        return in_array($locale, rj_frontend_locales(), true);
    }
}

if (!function_exists('rj_lang_name')) {
    function rj_lang_name(string $locale): string
    {
        $custom = rj_get_option('lang_name_' . $locale);

        if ($custom) {
            return $custom;
        }

        if (class_exists(\Locale::class)) {
            $display = \Locale::getDisplayLanguage($locale, 'en');

            if ($display && $display !== $locale) {
                return $display;
            }
        }

        return strtoupper($locale);
    }
}

if (!function_exists('rj_lang_flag_url')) {
    function rj_lang_flag_url(string $locale): ?string
    {
        $custom = rj_get_option('lang_flag_' . $locale);

        if ($custom) {
            $custom = basename((string) $custom);

            if (file_exists(public_path('images/flags/' . $custom))) {
                return asset('images/flags/' . $custom);
            }
        }

        foreach (['svg', 'png', 'jpg', 'jpeg', 'webp'] as $ext) {
            if (file_exists(public_path("images/flags/{$locale}.{$ext}"))) {
                return asset("images/flags/{$locale}.{$ext}");
            }
        }

        return null;
    }
}

if (!function_exists('rj_color_presets')) {
    function rj_color_presets(): array
    {
        return [
            'purple' => [
                'label' => 'Purple',
                'purple' => '124 58 237',
                'purple-light' => '168 85 247',
                'pink' => '236 72 153',
                'dark-1' => '26 16 48',
                'dark-2' => '35 18 67',
                'dark-3' => '45 23 84',
            ],
            'blue' => [
                'label' => 'Blue',
                'purple' => '37 99 235',
                'purple-light' => '96 165 250',
                'pink' => '14 165 233',
                'dark-1' => '15 23 42',
                'dark-2' => '30 41 59',
                'dark-3' => '51 65 85',
            ],
            'green' => [
                'label' => 'Green',
                'purple' => '16 185 129',
                'purple-light' => '52 211 153',
                'pink' => '132 204 22',
                'dark-1' => '6 24 18',
                'dark-2' => '15 42 32',
                'dark-3' => '22 61 46',
            ],
            'rose' => [
                'label' => 'Rose',
                'purple' => '225 29 72',
                'purple-light' => '251 113 133',
                'pink' => '236 72 153',
                'dark-1' => '41 15 22',
                'dark-2' => '61 22 33',
                'dark-3' => '82 30 44',
            ],
            'amber' => [
                'label' => 'Amber',
                'purple' => '217 119 6',
                'purple-light' => '245 158 11',
                'pink' => '239 68 68',
                'dark-1' => '41 30 12',
                'dark-2' => '60 43 17',
                'dark-3' => '82 58 23',
            ],
            'slate' => [
                'label' => 'Slate',
                'purple' => '71 85 105',
                'purple-light' => '100 116 139',
                'pink' => '148 163 184',
                'dark-1' => '15 23 42',
                'dark-2' => '30 41 59',
                'dark-3' => '51 65 85',
            ],
            'midnight' => [
                'label' => 'Midnight',
                'purple' => '99 102 241',
                'purple-light' => '129 140 248',
                'pink' => '168 85 247',
                'dark-1' => '10 10 30',
                'dark-2' => '20 18 50',
                'dark-3' => '30 27 75',
            ],
            'ocean' => [
                'label' => 'Ocean',
                'purple' => '8 145 178',
                'purple-light' => '34 211 238',
                'pink' => '59 130 246',
                'dark-1' => '7 30 41',
                'dark-2' => '12 45 60',
                'dark-3' => '17 62 82',
            ],
            'fuchsia' => [
                'label' => 'Fuchsia',
                'purple' => '192 38 211',
                'purple-light' => '232 121 249',
                'pink' => '244 63 94',
                'dark-1' => '36 10 44',
                'dark-2' => '56 14 68',
                'dark-3' => '78 20 94',
            ],
            'lime' => [
                'label' => 'Lime',
                'purple' => '101 163 13',
                'purple-light' => '163 230 53',
                'pink' => '250 204 21',
                'dark-1' => '20 28 8',
                'dark-2' => '32 44 12',
                'dark-3' => '46 62 18',
            ],
            'sunset' => [
                'label' => 'Sunset',
                'purple' => '249 115 22',
                'purple-light' => '251 146 60',
                'pink' => '236 72 153',
                'dark-1' => '34 16 12',
                'dark-2' => '52 24 18',
                'dark-3' => '74 34 26',
            ],
            'noir' => [
                'label' => 'Noir',
                'purple' => '115 115 115',
                'purple-light' => '212 212 212',
                'pink' => '250 250 250',
                'dark-1' => '10 10 10',
                'dark-2' => '23 23 23',
                'dark-3' => '38 38 38',
            ],
            'cyan' => [
                'label' => 'Cyan',
                'purple' => '6 182 212',
                'purple-light' => '34 211 238',
                'pink' => '103 232 249',
                'dark-1' => '8 51 68',
                'dark-2' => '22 78 99',
                'dark-3' => '21 94 117',
            ],
            'pink' => [
                'label' => 'Pink',
                'purple' => '236 72 153',
                'purple-light' => '244 114 182',
                'pink' => '249 168 212',
                'dark-1' => '80 7 36',
                'dark-2' => '131 24 67',
                'dark-3' => '157 23 77',
            ],
            'red' => [
                'label' => 'Red',
                'purple' => '220 38 38',
                'purple-light' => '248 113 113',
                'pink' => '239 68 68',
                'dark-1' => '69 10 10',
                'dark-2' => '127 29 29',
                'dark-3' => '153 27 27',
            ],
            'copper' => [
                'label' => 'Copper & Mint',
                'purple' => '194 120 62',
                'purple-light' => '232 168 110',
                'pink' => '94 234 212',
                'dark-1' => '28 18 14',
                'dark-2' => '43 28 21',
                'dark-3' => '61 40 30',
            ],
        ];
    }
}

if (!function_exists('rj_active_preset')) {
    function rj_active_preset(): array
    {
        $presets = rj_color_presets();
        $key = rj_get_option('admin_color_preset', 'purple');

        return $presets[$key] ?? $presets['purple'];
    }
}

if (!function_exists('rj_active_preset_key')) {
    function rj_active_preset_key(): string
    {
        $presets = rj_color_presets();
        $key = rj_get_option('admin_color_preset', 'purple');

        return isset($presets[$key]) ? $key : 'purple';
    }
}

if (!function_exists('rj_css_variables')) {
    function rj_css_variables(): string
    {
        $preset = rj_active_preset();

        $vars = [];
        $vars[] = '--rj-purple: ' . $preset['purple'] . ';';
        $vars[] = '--rj-purple-light: ' . $preset['purple-light'] . ';';
        $vars[] = '--rj-pink: ' . $preset['pink'] . ';';
        $vars[] = '--rj-dark-1: ' . $preset['dark-1'] . ';';
        $vars[] = '--rj-dark-2: ' . $preset['dark-2'] . ';';
        $vars[] = '--rj-dark-3: ' . $preset['dark-3'] . ';';

        return implode(' ', $vars);
    }
}

if (!function_exists('rj_logo_mask_url')) {
    function rj_logo_mask_url(): ?string
    {
        foreach (['svg', 'png', 'webp'] as $ext) {
            $path = public_path("images/logo-white.{$ext}");

            if (file_exists($path)) {
                return asset("images/logo-white.{$ext}");
            }
        }

        return null;
    }
}

if (!function_exists('rj_social_providers')) {
    function rj_social_providers(): array
    {
        return [
            'google' => [
                'label' => 'Google', 'region' => 'global', 'color' => '#4285F4',
                'docs' => 'https://console.cloud.google.com/apis/credentials',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'facebook' => [
                'label' => 'Facebook', 'region' => 'global', 'color' => '#1877F2',
                'docs' => 'https://developers.facebook.com/apps',
                'fields' => [
                    'client_id' => ['label' => 'App ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'App Secret', 'type' => 'password'],
                ],
            ],
            'apple' => [
                'label' => 'Apple', 'region' => 'global', 'color' => '#000000',
                'docs' => 'https://developer.apple.com/account/resources/identifiers',
                'fields' => [
                    'client_id' => ['label' => 'Service ID', 'type' => 'text'],
                    'team_id' => ['label' => 'Team ID', 'type' => 'text'],
                    'key_id' => ['label' => 'Key ID', 'type' => 'text'],
                    'private_key' => ['label' => 'Private Key (.p8)', 'type' => 'textarea'],
                ],
            ],
            'microsoft' => [
                'label' => 'Microsoft', 'region' => 'global', 'color' => '#00A4EF',
                'docs' => 'https://portal.azure.com/#blade/Microsoft_AAD_RegisteredApps',
                'fields' => [
                    'client_id' => ['label' => 'Application ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                    'tenant' => ['label' => 'Tenant (common)', 'type' => 'text'],
                ],
            ],
            'github' => [
                'label' => 'GitHub', 'region' => 'global', 'color' => '#181717',
                'docs' => 'https://github.com/settings/developers',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'linkedin' => [
                'label' => 'LinkedIn', 'region' => 'global', 'color' => '#0A66C2',
                'docs' => 'https://www.linkedin.com/developers/apps',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'x' => [
                'label' => 'X (Twitter)', 'region' => 'global', 'color' => '#000000',
                'docs' => 'https://developer.x.com/en/portal/dashboard',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'discord' => [
                'label' => 'Discord', 'region' => 'global', 'color' => '#5865F2',
                'docs' => 'https://discord.com/developers/applications',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'yandex' => [
                'label' => 'Yandex ID', 'region' => 'russia', 'color' => '#FC3F1D',
                'docs' => 'https://oauth.yandex.com/client/new',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'vk' => [
                'label' => 'VK ID', 'region' => 'russia', 'color' => '#0077FF',
                'docs' => 'https://id.vk.com/about/business/go',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'wechat' => [
                'label' => 'WeChat', 'region' => 'china', 'color' => '#07C160',
                'docs' => 'https://open.weixin.qq.com',
                'fields' => [
                    'client_id' => ['label' => 'App ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'App Secret', 'type' => 'password'],
                ],
            ],
            'huawei' => [
                'label' => 'Huawei ID', 'region' => 'china', 'color' => '#CF0A2C',
                'docs' => 'https://developer.huawei.com/consumer/en/console',
                'fields' => [
                    'client_id' => ['label' => 'App ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'App Secret', 'type' => 'password'],
                ],
            ],
            'alipay' => [
                'label' => 'Alipay', 'region' => 'china', 'color' => '#1677FF',
                'docs' => 'https://open.alipay.com',
                'fields' => [
                    'client_id' => ['label' => 'App ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Private Key', 'type' => 'textarea'],
                ],
            ],
            'kakao' => [
                'label' => 'Kakao', 'region' => 'korea', 'color' => '#FEE500',
                'docs' => 'https://developers.kakao.com/console/app',
                'fields' => [
                    'client_id' => ['label' => 'REST API Key', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'naver' => [
                'label' => 'Naver', 'region' => 'korea', 'color' => '#03C75A',
                'docs' => 'https://developers.naver.com/apps',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'line' => [
                'label' => 'LINE', 'region' => 'japan', 'color' => '#00C300',
                'docs' => 'https://developers.line.biz/console',
                'fields' => [
                    'client_id' => ['label' => 'Channel ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Channel Secret', 'type' => 'password'],
                ],
            ],
            'yahoo_japan' => [
                'label' => 'Yahoo! Japan', 'region' => 'japan', 'color' => '#FF0033',
                'docs' => 'https://developer.yahoo.co.jp',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'shad' => [
                'label' => 'Shad', 'region' => 'iran', 'color' => '#00B5A5',
                'docs' => 'https://shad.ir',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
            'donbaler' => [
                'label' => 'Donbaler', 'region' => 'iran', 'color' => '#6E3FFF',
                'docs' => 'https://donbaler.ir',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                    'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                ],
            ],
        ];
    }
}

if (!function_exists('rj_social_regions')) {
    /**
     * Regions used to group social login providers.
     *
     * - `cc`    : ISO 3166-1 alpha-2 code of the embedded fallback SVG flag (null = globe).
     * - `files` : file names (without extension) looked up in public/images/flags/.
     *
     * Render the icon with {!! rj_social_region_icon($key) !!}. No emoji is used anywhere.
     */
    function rj_social_regions(): array
    {
        return [
            'global' => ['label' => 'Global', 'cc' => null, 'files' => ['globe', 'global', 'world']],
            'russia' => ['label' => 'Russia & CIS', 'cc' => 'ru', 'files' => ['ru']],
            'china' => ['label' => 'China', 'cc' => 'cn', 'files' => ['cn', 'zh']],
            'korea' => ['label' => 'South Korea', 'cc' => 'kr', 'files' => ['kr', 'ko']],
            'japan' => ['label' => 'Japan', 'cc' => 'jp', 'files' => ['jp', 'ja']],
            'iran' => ['label' => 'Iran', 'cc' => 'ir', 'files' => ['ir', 'fa']],
        ];
    }
}

if (!function_exists('rj_globe_svg')) {
    /**
     * Colored "Earth" icon as inline SVG (no emoji, no external requests).
     */
    function rj_globe_svg(int $size = 20): string
    {
        $size = max(8, $size);

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '"'
            . ' class="rj-region-icon" role="img" aria-label="Global" style="display:inline-block;vertical-align:middle">'
            . '<circle cx="12" cy="12" r="10" fill="#2f80ed"/>'
            . '<path fill="#43a047" d="M4.2 7.5c1-.9 2.4-.9 3.2-.2.4 1-.6 1.6-.9 2.5-.6.9-.2 2-.9 2.9-.8.6-1.9-.1-2.2-1.1-.3-1.5-.4-3.3.8-4.1z"/>'
            . '<path fill="#43a047" d="M11 4.5c1.2-.5 2.6-.3 3.4.5-.4.8-1.3 1-1.9 1.4-.9.4-1.2 1.4-2.2 1.3-.9-.6-.8-2.5.7-3.2z"/>'
            . '<path fill="#43a047" d="M10.5 9c1.3-.4 3 .2 3.8 1.3.9 1.3.5 2.7.9 4-.4 1.7-1.8 3.4-3.3 4-.9-.6-1.1-2-1.3-3.1-.2-1.4-1.6-2.1-1.8-3.5-.2-1.2.4-2.3 1-2.7z"/>'
            . '<path fill="#43a047" d="M16.5 7c1.2-.3 2.5.3 3 1.3-.3 1-1.4 1.3-2.3 1.1-1-.4-1.6-1.8-.7-2.4z"/>'
            . '<circle cx="12" cy="12" r="10" fill="none" stroke="#1565c0" stroke-width="0.8"/>'
            . '</svg>';
    }
}

if (!function_exists('rj_flag_svg_inner')) {
    /**
     * Hand-drawn SVG flags (viewBox 0 0 640 480), embedded so no internet access is needed.
     * Supported: ru, cn, kr, jp, ir.
     */
    function rj_flag_svg_inner(string $cc): ?string
    {
        $star = 'M0 -1L.2245 -.309L.951 -.309L.363 .118L.588 .809L0 .382L-.588 .809L-.363 .118L-.951 -.309L-.2245 -.309Z';

        $solid = '<rect x="-40" y="-6" width="80" height="12"/>';
        $broken = '<rect x="-40" y="-6" width="34" height="12"/><rect x="6" y="-6" width="34" height="12"/>';
        $trigram = function (string $top, string $mid, string $bot) {
            return '<g transform="translate(0 -22)">' . $top . '</g><g>' . $mid . '</g><g transform="translate(0 22)">' . $bot . '</g>';
        };

        switch (strtolower($cc)) {
            case 'ru':
                return '<rect width="640" height="160" fill="#fff"/>'
                    . '<rect y="160" width="640" height="160" fill="#0039a6"/>'
                    . '<rect y="320" width="640" height="160" fill="#d52b1e"/>';

            case 'jp':
                return '<rect width="640" height="480" fill="#fff"/>'
                    . '<circle cx="320" cy="240" r="144" fill="#bc002d"/>';

            case 'cn':
                return '<rect width="640" height="480" fill="#de2910"/>'
                    . '<g transform="translate(0 26.67) scale(21.333)" fill="#ffde00">'
                    . '<path transform="translate(5 5) scale(3)" d="' . $star . '"/>'
                    . '<path transform="translate(10 2) rotate(-121) scale(1)" d="' . $star . '"/>'
                    . '<path transform="translate(12 4) rotate(-98) scale(1)" d="' . $star . '"/>'
                    . '<path transform="translate(12 7) rotate(-74) scale(1)" d="' . $star . '"/>'
                    . '<path transform="translate(10 9) rotate(-51) scale(1)" d="' . $star . '"/>'
                    . '</g>';

            case 'kr':
                return '<rect width="640" height="480" fill="#fff"/>'
                    . '<g transform="rotate(-33.69 320 240)">'
                    . '<path d="M200 240a120 120 0 0 1 240 0z" fill="#cd2e3a"/>'
                    . '<path d="M200 240a120 120 0 0 0 240 0z" fill="#0047a0"/>'
                    . '<circle cx="260" cy="240" r="60" fill="#cd2e3a"/>'
                    . '<circle cx="380" cy="240" r="60" fill="#0047a0"/>'
                    . '</g>'
                    . '<g fill="#000">'
                    . '<g transform="translate(168 126) rotate(-53.13)">' . $trigram($solid, $solid, $solid) . '</g>'
                    . '<g transform="translate(472 126) rotate(53.13)">' . $trigram($broken, $solid, $broken) . '</g>'
                    . '<g transform="translate(168 354) rotate(-126.87)">' . $trigram($solid, $broken, $solid) . '</g>'
                    . '<g transform="translate(472 354) rotate(-53.13)">' . $trigram($broken, $broken, $broken) . '</g>'
                    . '</g>';

            case 'ir':
                return '<rect width="640" height="480" fill="#fff"/>'
                    . '<rect width="640" height="160" fill="#239f40"/>'
                    . '<rect y="320" width="640" height="160" fill="#da0000"/>'
                    . '<g fill="none" stroke="#da0000" stroke-width="12" stroke-linecap="round">'
                    . '<path d="M288 278a34 34 0 0 1 0-76"/>'
                    . '<path d="M352 278a34 34 0 0 0 0-76"/>'
                    . '<path d="M320 196v88"/>'
                    . '<path d="M302 226q18-24 36 0"/>'
                    . '</g>';
        }

        return null;
    }
}

if (!function_exists('rj_social_region_icon')) {
    /**
     * Returns ready-to-print HTML (use with {!! !!}) for a social region icon.
     *
     * 1. If a file exists in public/images/flags/ (svg, png, webp...) it is used as <img>.
     * 2. Otherwise an embedded inline SVG is used (colored globe for "global", flag for countries).
     */
    function rj_social_region_icon(string $region, int $size = 20): string
    {
        $regions = rj_social_regions();
        $size = max(8, $size);

        if (!isset($regions[$region])) {
            return rj_globe_svg($size);
        }

        $info = $regions[$region];
        $isGlobe = empty($info['cc']);
        $height = $isGlobe ? $size : (int) round($size * 0.75);

        foreach ($info['files'] ?? [] as $name) {
            foreach (['svg', 'png', 'webp', 'jpg', 'jpeg'] as $ext) {
                if (file_exists(public_path("images/flags/{$name}.{$ext}"))) {
                    return '<img src="' . e(asset("images/flags/{$name}.{$ext}")) . '" alt="' . e($info['label']) . '"'
                        . ' width="' . $size . '" height="' . $height . '" loading="lazy" class="rj-region-icon"'
                        . ' style="display:inline-block;vertical-align:middle;object-fit:contain;'
                        . ($isGlobe ? '' : 'border-radius:2px;') . '">';
                }
            }
        }

        if ($isGlobe) {
            return rj_globe_svg($size);
        }

        $inner = rj_flag_svg_inner($info['cc']);

        if (!$inner) {
            return rj_globe_svg($size);
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 480" width="' . $size . '" height="' . $height . '"'
            . ' class="rj-region-icon" role="img" aria-label="' . e($info['label']) . '"'
            . ' style="display:inline-block;vertical-align:middle;border-radius:2px;box-shadow:0 0 0 1px rgba(0,0,0,.15)">'
            . $inner
            . '</svg>';
    }
}

if (!function_exists('rj_menu_options')) {
    function rj_menu_options(): array
    {
        if (!class_exists(\App\Models\Menu::class)) {
            return [];
        }

        return \App\Models\Menu::orderBy('name')
            ->get()
            ->mapWithKeys(function ($menu) {
                $loc = $menu->location ? ' — ' . $menu->locationLabel() : '';
                return [$menu->id => $menu->name . $loc];
            })
            ->toArray();
    }
}

if (!function_exists('rj_menu_tree')) {
    function rj_menu_tree(): array
    {
        if (!class_exists(\App\Models\Menu::class)) {
            return [];
        }

        $menus = \App\Models\Menu::with('items.children')->get();
        $result = [];

        foreach ($menus as $menu) {
            $roots = $menu->items->whereNull('parent_id')->sortBy('sort_order')->values();

            $result[$menu->id] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'location' => $menu->location,
                'items' => $roots->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'label' => $item->label,
                        'url' => $item->resolvedUrl(),
                        'target' => $item->target,
                        'children' => $item->children->sortBy('sort_order')->values()->map(function ($child) {
                            return [
                                'id' => $child->id,
                                'label' => $child->label,
                                'url' => $child->resolvedUrl(),
                                'target' => $child->target,
                                'children' => [],
                            ];
                        })->toArray(),
                    ];
                })->toArray(),
            ];
        }

        return $result;
    }
}

if (!function_exists('rj_global_colors')) {
    function rj_global_colors(): array
    {
        $raw = rj_get_option('global_colors', '[]');

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }

        return is_array($raw) ? $raw : [];
    }
}

if (!function_exists('rj_global_fonts')) {
    function rj_global_fonts(): array
    {
        $raw = rj_get_option('global_fonts', '[]');

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }

        return is_array($raw) ? $raw : [];
    }
}

if (!function_exists('rj_global_spacing')) {
    function rj_global_spacing(): array
    {
        $raw = rj_get_option('global_spacing', '[]');

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }

        return is_array($raw) ? $raw : [];
    }
}

if (!function_exists('rj_global_color_css')) {
    function rj_global_color_css(): string
    {
        $vars = [];

        foreach (rj_global_colors() as $c) {
            if (empty($c['id']) || empty($c['color'])) {
                continue;
            }
            $id = preg_replace('/[^a-z0-9_-]/i', '', $c['id']);
            $color = preg_replace('/[^#\w(),.%\s-]/', '', $c['color']);
            $vars[] = '--rj-gc-' . $id . ':' . $color . ';';
        }

        return $vars ? ':root{' . implode('', $vars) . '}' : '';
    }
}

if (!function_exists('rj_default_global_colors')) {
    function rj_default_global_colors(): array
    {
        return [
            ['id' => 'primary', 'name' => 'Primary', 'color' => '#7c3aed'],
            ['id' => 'secondary', 'name' => 'Secondary', 'color' => '#ec4899'],
            ['id' => 'accent', 'name' => 'Accent', 'color' => '#06b6d4'],
            ['id' => 'text', 'name' => 'Text', 'color' => '#111827'],
            ['id' => 'muted', 'name' => 'Muted', 'color' => '#6b7280'],
            ['id' => 'background', 'name' => 'Background', 'color' => '#ffffff'],
            ['id' => 'success', 'name' => 'Success', 'color' => '#10b981'],
            ['id' => 'danger', 'name' => 'Danger', 'color' => '#ef4444'],
            ['id' => 'warning', 'name' => 'Warning', 'color' => '#f59e0b'],
            ['id' => 'info', 'name' => 'Info', 'color' => '#3b82f6'],
        ];
    }
}

if (!function_exists('rj_save_global_colors')) {
    function rj_save_global_colors(array $colors): void
    {
        $clean = [];

        foreach ($colors as $c) {
            $id = preg_replace('/[^a-z0-9_-]/i', '', (string) ($c['id'] ?? ''));
            $name = trim((string) ($c['name'] ?? ''));
            $color = trim((string) ($c['color'] ?? ''));

            if ($id === '' || $name === '' || $color === '') {
                continue;
            }

            $clean[] = ['id' => $id, 'name' => $name, 'color' => $color];
        }

        rj_set_option('global_colors', json_encode($clean, JSON_UNESCAPED_UNICODE));
        rj_flush_options();
    }
}

if (!function_exists('rj_reset_global_colors')) {
    function rj_reset_global_colors(): void
    {
        rj_delete_option('global_colors');
        rj_flush_options();
    }
}

if (!function_exists('rj_site_options_defaults')) {
    function rj_site_options_defaults(): array
    {
        return [
            'logo_light' => '',
            'logo_dark' => '',
            'favicon' => '',
            'og_image' => '',
            'custom_css' => '',
            'custom_js' => '',
            'head_html' => '',
            'body_start_html' => '',
            'body_end_html' => '',
            'ga4_id' => '',
            'gtm_id' => '',
            'fb_pixel_id' => '',
            'tracking_script' => '',
        ];
    }
}

if (!function_exists('rj_site_option')) {
    function rj_site_option(string $key, $default = '')
    {
        $defaults = rj_site_options_defaults();

        $fallback = array_key_exists($key, $defaults) ? $defaults[$key] : $default;

        $value = rj_get_option('site_opt_' . $key, $fallback);

        return $value === null ? $fallback : $value;
    }
}

if (!function_exists('rj_set_site_option')) {
    function rj_set_site_option(string $key, $value): void
    {
        rj_set_option('site_opt_' . $key, $value);
    }
}

if (!function_exists('rj_flush_site_options')) {
    function rj_flush_site_options(): void
    {
        rj_flush_options();
    }
}

if (!function_exists('rj_site_options_all')) {
    function rj_site_options_all(): array
    {
        $out = [];

        foreach (array_keys(rj_site_options_defaults()) as $key) {
            $out[$key] = rj_site_option($key);
        }

        return $out;
    }
}

if (!function_exists('rj_breakpoints')) {
    function rj_breakpoints(): array
    {
        $raw = rj_get_option('rj_breakpoints', '[]');

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }

        return is_array($raw) ? $raw : [];
    }
}

if (!function_exists('rj_breakpoint_css')) {
    function rj_breakpoint_css(): string
    {
        $bp = rj_breakpoints();

        $mobile = (int) ($bp['mobile']['max'] ?? 560);
        $tablet = (int) ($bp['tablet']['max'] ?? 860);

        return ":root{--rj-bp-mobile:{$mobile};--rj-bp-tablet:{$tablet};}";
    }
}

if (!function_exists('rj_widget_settings')) {
    function rj_widget_settings(): array
    {
        $raw = rj_get_option('rj_widget_settings', '{}');

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }

        return is_array($raw) ? $raw : [];
    }
}

if (!function_exists('rj_widget_setting')) {
    function rj_widget_setting(string $id, string $key, $default = null)
    {
        $settings = rj_widget_settings();
        return $settings[$id][$key] ?? $default;
    }
}

if (!function_exists('rj_widget_save_settings')) {
    function rj_widget_save_settings(string $id, array $data): void
    {
        $settings = rj_widget_settings();
        $settings[$id] = array_merge($settings[$id] ?? [], $data);

        rj_set_option('rj_widget_settings', json_encode($settings, JSON_UNESCAPED_UNICODE));
    }
}

if (!function_exists('rj_widget_reset_settings')) {
    function rj_widget_reset_settings(string $id): void
    {
        $settings = rj_widget_settings();
        unset($settings[$id]);

        rj_set_option('rj_widget_settings', json_encode($settings, JSON_UNESCAPED_UNICODE));
    }
}

if (!function_exists('rj_widget_enabled')) {
    function rj_widget_enabled(string $id): bool
    {
        return (bool) rj_widget_setting($id, 'enabled', true);
    }
}

if (!function_exists('rj_widget_category')) {
    function rj_widget_category(string $id, string $fallback = 'custom'): string
    {
        $override = rj_widget_setting($id, 'category');
        return $override ? (string) $override : $fallback;
    }
}

if (!function_exists('rj_widget_contexts')) {
    function rj_widget_contexts(string $id): array
    {
        $contexts = rj_widget_setting($id, 'contexts');

        if (is_array($contexts) && !empty($contexts)) {
            return array_values($contexts);
        }

        return array_keys(rj_widget_contexts_list());
    }
}

if (!function_exists('rj_widget_contexts_list')) {
    function rj_widget_contexts_list(): array
    {
        return [
            'page' => ['label' => __('Page'), 'icon' => 'document'],
            'header' => ['label' => __('Header'), 'icon' => 'top'],
            'footer' => ['label' => __('Footer'), 'icon' => 'bottom'],
            'popup' => ['label' => __('Popup'), 'icon' => 'window'],
            'block' => ['label' => __('Block'), 'icon' => 'cube'],
        ];
    }
}

if (!function_exists('rj_widgets_for_context')) {
    function rj_widgets_for_context(string $context): array
    {
        $result = [];

        if (!class_exists(\App\Widgets\WidgetRegistry::class)) {
            return [];
        }

        foreach (\App\Widgets\WidgetRegistry::discover() as $widget) {
            $id = $widget->id();

            if (!rj_widget_enabled($id)) {
                continue;
            }

            if (!in_array($context, rj_widget_contexts($id), true)) {
                continue;
            }

            $result[] = $widget;
        }

        return $result;
    }
}

if (!function_exists('rj_is_rtl')) {
    function rj_is_rtl(?string $locale = null): bool
    {
        $locale = $locale ?: app()->getLocale();
        // ps (Pashto) added: it is written right-to-left like ar/fa/he/ur.
        $rtlLocales = ['ar', 'fa', 'he', 'ur', 'yi', 'ps'];

        return in_array(strtolower(substr($locale, 0, 2)), $rtlLocales, true);
    }
}

if (!function_exists('rj_dir')) {
    function rj_dir(?string $locale = null): string
    {
        return rj_is_rtl($locale) ? 'rtl' : 'ltr';
    }
}

if (!function_exists('rj_locale_url')) {
    function rj_locale_url(string $path = ''): string
    {
        $locale = app()->getLocale();
        $path = '/' . ltrim($path, '/');

        if ($path === '/') {
            return url('/' . $locale);
        }

        return url('/' . $locale . $path);
    }
}

if (!function_exists('rj_set_env')) {
    function rj_set_env(string $key, string $value): bool
    {
        if (!preg_match('/^[A-Z_][A-Z0-9_]*$/', $key)) {
            return false;
        }

        if (preg_match('/[\r\n]/', $value)) {
            return false;
        }

        $path = base_path('.env');

        if (!file_exists($path)) {
            return false;
        }

        // Values with spaces or "#" must be quoted, otherwise .env breaks.
        if ($value !== '' && !preg_match('/^(["\']).*\1$/s', $value) && preg_match('/[\s#]/', $value)) {
            $value = '"' . addcslashes($value, '"\\') . '"';
        }

        try {
            $content = file_get_contents($path);

            if ($content === false) {
                return false;
            }

            $pattern = '/^' . preg_quote($key, '/') . '=.*/m';

            if (preg_match($pattern, $content)) {
                // preg_replace_callback: a plain replacement string would treat "$1" or "\\" in the value as backreferences.
                $newContent = preg_replace_callback(
                    $pattern,
                    fn () => $key . '=' . $value,
                    $content,
                    1
                );

                if ($newContent === null) {
                    return false;
                }

                $content = $newContent;
            } else {
                $content = rtrim($content, "\n") . "\n" . $key . '=' . $value . "\n";
            }

            $tmpPath = $path . '.tmp_' . bin2hex(random_bytes(8));

            if (file_put_contents($tmpPath, $content) === false) {
                return false;
            }

            if (!rename($tmpPath, $path)) {
                @unlink($tmpPath);
                return false;
            }

            try {
                \Illuminate\Support\Facades\Artisan::call('config:clear');
            } catch (\Throwable $e) {
            }

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}

if (!function_exists('rj_theme_mods_all')) {
    function rj_theme_mods_all(): array
    {
        return \Illuminate\Support\Facades\Cache::rememberForever('rj_theme_customizations', function () {
            $out = [];

            foreach (\App\Models\Theme::all() as $theme) {
                foreach ($theme->customizations()->get() as $row) {
                    $decoded = json_decode($row->value, true);
                    $value = json_last_error() === JSON_ERROR_NONE ? $decoded : $row->value;
                    $out[$theme->slug][$row->section][$row->key] = $value;
                }
            }

            return $out;
        });
    }
}

if (!function_exists('rj_theme_mod')) {
    function rj_theme_mod(string $key, $default = null, ?string $section = null)
    {
        $theme = \App\Models\Theme::active();

        if (!$theme) {
            return $default;
        }

        $all = rj_theme_mods_all();
        $mods = $all[$theme->slug] ?? [];

        if ($section !== null) {
            return $mods[$section][$key] ?? $default;
        }

        foreach ($mods as $items) {
            if (array_key_exists($key, $items)) {
                return $items[$key];
            }
        }

        return $default;
    }
}

if (!function_exists('rj_theme_mod_section')) {
    function rj_theme_mod_section(string $section): array
    {
        $theme = \App\Models\Theme::active();

        if (!$theme) {
            return [];
        }

        $all = rj_theme_mods_all();

        return $all[$theme->slug][$section] ?? [];
    }
}

if (!function_exists('rj_set_theme_mod')) {
    function rj_set_theme_mod(string $section, string $key, $value): void
    {
        $theme = \App\Models\Theme::active();

        if (!$theme) {
            return;
        }

        $theme->setCustomization($section, $key, $value);

        \Illuminate\Support\Facades\Cache::forget('rj_theme_customizations');
    }
}

if (!function_exists('rj_flush_theme_mods')) {
    function rj_flush_theme_mods(): void
    {
        \Illuminate\Support\Facades\Cache::forget('rj_theme_customizations');
    }
}

if (!function_exists('rj_proxy_status')) {
    function rj_proxy_status(): array
    {
        $request = request();
        $remoteAddr = $request->server('REMOTE_ADDR');
        $cfIp = $request->header('CF-Connecting-IP');
        $forwardedFor = $request->header('X-Forwarded-For');
        $laravelIp = $request->ip();

        $behindProxy = !empty($cfIp) || !empty($forwardedFor);
        $trusted = $laravelIp !== $remoteAddr;

        return [
            'behind_proxy' => $behindProxy,
            'trusted' => $trusted,
            'remote_addr' => $remoteAddr ?? 'Unknown',
            'laravel_ip' => $laravelIp ?? 'Unknown',
            'cf_ip' => $cfIp,
            'forwarded_for' => $forwardedFor,
        ];
    }
}