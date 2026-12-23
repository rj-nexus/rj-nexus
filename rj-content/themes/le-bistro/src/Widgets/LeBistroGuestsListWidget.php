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
        return __('Interactive guest cards pulled from the Guests database — muted video autoplay, hover overlay, full-screen modal on click.');
    }

    public function fullDefaults(): array
    {
        return [
            'display_count' => 6,
            'sort_by' => 'sort_order',
            'display_language' => 'auto',
            'bg_color' => '#faf6f0',
            'text_color' => '#2d2418',
            'accent_color' => '#b05c3a',
            'card_bg' => '#ffffff',
        ];
    }

    public function schema(): array
    {
        // Aktiv dilləri çək
        $locales = [];
        
        if (function_exists('rj_languages')) {
            $locales = rj_languages();
        } elseif (config('app.locales')) {
            $locales = config('app.locales');
        } elseif (config('app.available_locales')) {
            $locales = config('app.available_locales');
        } else {
            $locales = ['az', 'en'];
        }
        
        // $locales formatını normallaşdır
        $languageOptions = [];
        if (is_array($locales) && !empty($locales)) {
            if (is_string(reset($locales))) {
                $languageOptions = array_combine($locales, $locales);
            } elseif (is_array(reset($locales))) {
                $languageOptions = collect($locales)->pluck('name', 'code')->toArray();
            }
        }
        
        if (empty($languageOptions)) {
            $languageOptions = ['az' => 'Azərbaycan', 'en' => 'English'];
        }
        
        $languageOptions = ['auto' => __('Auto (Current Language)')] + $languageOptions;

        return [
            ['name' => 'display_count', 'type' => 'range', 'label' => __('Number of Guests to Display'), 'default' => 6, 'min' => 1, 'max' => 24, 'step' => 1],
            ['name' => 'sort_by', 'type' => 'select', 'label' => __('Sort By'), 'default' => 'sort_order', 'options' => ['sort_order' => 'Sort Order', 'created_at' => 'Newest First', 'random' => 'Random']],
            ['name' => 'display_language', 'type' => 'select', 'label' => __('Display Language'), 'default' => 'auto', 'options' => $languageOptions],
            ['name' => 'bg_color', 'type' => 'text', 'label' => __('Background Color'), 'default' => '#faf6f0'],
            ['name' => 'text_color', 'type' => 'text', 'label' => __('Text Color'), 'default' => '#2d2418'],
            ['name' => 'accent_color', 'type' => 'text', 'label' => __('Accent Color'), 'default' => '#b05c3a'],
            ['name' => 'card_bg', 'type' => 'text', 'label' => __('Card Background'), 'default' => '#ffffff'],
        ];
    }

    public function render(array $settings): string
    {
        $count = max(1, min(24, (int) ($settings['display_count'] ?? 6)));
        $sortBy = $settings['sort_by'] ?? 'sort_order';
        $displayLang = $settings['display_language'] ?? 'auto';

        $query = LeBistroGuest::with(['translations', 'country'])
            ->where('is_active', true);

        if ($sortBy === 'random') {
            $query->inRandomOrder();
        } elseif ($sortBy === 'created_at') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('sort_order', 'asc');
        }

        $guests = $query->limit($count)->get();

        // Dil seçimi
        if ($displayLang !== 'auto') {
            $guests->each(function ($guest) use ($displayLang) {
                $guest->setDisplayLocale($displayLang);
            });
        }

        return view('le-bistro::widgets.le-bistro-guests-list', compact('guests', 'settings'))->render();
    }
}