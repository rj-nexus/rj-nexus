<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;
use LeBistro\Models\LeBistroGuest;

class LeBistroGuestsListWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-guests-list';
    }

    public function name(): string
    {
        return __('Le Bistro Guests List');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a3 3 0 11-3-3"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('Instagram-style guest grid with story-sized cards: photo, name and role over the image, a small country flag and the quote revealed on hover, and a modal with full details on click.');
    }

    public function fullDefaults(): array
    {
        return [
            'display_count' => 8,
            'sort_by' => 'sort_order',
            'display_language' => 'auto',
            'columns' => 4,
            'gap' => 2,
            'aspect' => 'story',
            'flag_position' => 'tr',
            'flag_size' => 50,
            'bg_color' => '#0f0d0a',
            'text_color' => '#f5efe3',
            'accent_color' => '#c9a961',
            'overlay_color' => '#c9a961',
            'card_bg' => '#1a1611',
        ];
    }

    public function schema(): array
    {
        return [
            ['name' => 'display_count', 'type' => 'range', 'label' => __('Number of Guests to Display'), 'default' => 8, 'min' => 1, 'max' => 9999, 'step' => 1, 'help' => __('Set to 9999 to show all guests.')],
            ['name' => 'sort_by', 'type' => 'select', 'label' => __('Sort By'), 'default' => 'sort_order', 'options' => ['sort_order' => __('Sort Order'), 'created_at' => __('Newest First'), 'random' => __('Random')]],
            ['name' => 'display_language', 'type' => 'select', 'label' => __('Display Language'), 'default' => 'auto', 'options' => $this->resolveLanguageOptions()],
            ['name' => 'columns', 'type' => 'range', 'label' => __('Columns (desktop)'), 'default' => 4, 'min' => 2, 'max' => 6, 'step' => 1],
            ['name' => 'gap', 'type' => 'range', 'label' => __('Gap Between Photos (px)'), 'default' => 2, 'min' => 0, 'max' => 12, 'step' => 1],
            ['name' => 'aspect', 'type' => 'select', 'label' => __('Card Shape'), 'default' => 'story', 'options' => ['story' => __('Story (9:16)'), 'portrait' => __('Portrait (4:5)'), 'square' => __('Square (1:1)')]],
            ['name' => 'flag_position', 'type' => 'select', 'label' => __('Flag Position'), 'default' => 'tr', 'options' => ['tl' => __('Top left'), 'tr' => __('Top right')]],
            ['name' => 'flag_size', 'type' => 'range', 'label' => __('Flag Size (%)'), 'default' => 50, 'min' => 30, 'max' => 100, 'step' => 5],
            ['name' => 'bg_color', 'type' => 'text', 'label' => __('Background Color'), 'default' => '#0f0d0a'],
            ['name' => 'text_color', 'type' => 'text', 'label' => __('Text Color'), 'default' => '#f5efe3'],
            ['name' => 'accent_color', 'type' => 'text', 'label' => __('Accent Color'), 'default' => '#c9a961'],
            ['name' => 'overlay_color', 'type' => 'text', 'label' => __('Hover Color'), 'default' => '#c9a961'],
            ['name' => 'card_bg', 'type' => 'text', 'label' => __('Card Background'), 'default' => '#1a1611'],
        ];
    }

    public function render(array $settings): string
    {
        $count = max(1, (int) ($settings['display_count'] ?? 8));
        $sortBy = $settings['sort_by'] ?? 'sort_order';
        $displayLang = $settings['display_language'] ?? 'auto';

        $query = LeBistroGuest::with(['translations', 'country', 'media'])
            ->where('is_active', true);

        if ($sortBy === 'random') {
            $query->inRandomOrder();
        } elseif ($sortBy === 'created_at') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('sort_order', 'asc');
        }

        if ($count < 9999) {
            $query->limit($count);
        }

        $guests = $query->get();

        if ($displayLang !== 'auto') {
            $guests->each(function ($guest) use ($displayLang) {
                $guest->setDisplayLocale($displayLang);
            });
        }

        return view('le-bistro::widgets.le-bistro-guests-list', compact('guests', 'settings'))->render();
    }

    protected function resolveLanguageOptions(): array
    {
        $options = ['auto' => __('Auto (Current Language)')];

        $locales = [];
        if (function_exists('rj_frontend_locales')) {
            $locales = rj_frontend_locales();
        } elseif (function_exists('rj_available_locales')) {
            $locales = rj_available_locales();
        } elseif (config('app.locales')) {
            $locales = config('app.locales');
        } elseif (config('app.available_locales')) {
            $locales = config('app.available_locales');
        }

        foreach ((array) $locales as $value) {
            if (is_string($value)) {
                $code = $value;
                $name = function_exists('rj_lang_name') ? rj_lang_name($code) : strtoupper($code);
                $options[$code] = $name;
            } elseif (is_array($value) && isset($value['code'])) {
                $code = $value['code'];
                $name = $value['name'] ?? (function_exists('rj_lang_name') ? rj_lang_name($code) : strtoupper($code));
                $options[$code] = $name;
            }
        }

        return $options;
    }
}