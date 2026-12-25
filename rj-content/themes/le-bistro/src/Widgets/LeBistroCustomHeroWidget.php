<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroCustomHeroWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-custom-hero';
    }

    public function name(): string
    {
        return __('Le Bistro Custom Hero');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A fullscreen hero with the brand emblem intertwined with a woman holding a glass, plus a subtitle.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'logo_image',
                'type' => 'media',
                'label' => __('Merci Baku Logo (optional)'),
                'default' => '',
            ],
            [
                'name' => 'woman_image',
                'type' => 'media',
                'label' => __('Hero Illustration Image (optional)'),
                'default' => '',
            ],
            [
                'name' => 'brand_top',
                'type' => 'text',
                'label' => __('Brand Top Line'),
                'default' => 'MERCI',
            ],
            [
                'name' => 'brand_city',
                'type' => 'text',
                'label' => __('Brand City'),
                'default' => 'BAKU',
            ],
            [
                'name' => 'brand_bottom',
                'type' => 'text',
                'label' => __('Brand Bottom Line'),
                'default' => 'RESTAURANT',
            ],
            [
                'name' => 'subtitle',
                'type' => 'text',
                'label' => __('Subtitle'),
                'default' => __('Authentic Flavours in Old Baku'),
            ],
            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#f7f2e8',
            ],
            [
                'name' => 'ink_color',
                'type' => 'text',
                'label' => __('Ink / Text Color'),
                'default' => '#29231a',
            ],
            [
                'name' => 'gold_color',
                'type' => 'text',
                'label' => __('Gold Accent Color'),
                'default' => '#9b7b28',
            ],
            [
                'name' => 'wine_color',
                'type' => 'text',
                'label' => __('Wine Accent Color'),
                'default' => '#7a1f2c',
            ],
        ];
    }

    public function render(array $settings): string
    {
        $defaults = [
            'logo_image' => '',
            'woman_image' => '',
            'brand_top' => 'MERCI',
            'brand_city' => 'BAKU',
            'brand_bottom' => 'RESTAURANT',
            'subtitle' => __('Authentic Flavours in Old Baku'),
            'bg_color' => '#f7f2e8',
            'ink_color' => '#29231a',
            'gold_color' => '#9b7b28',
            'wine_color' => '#7a1f2c',
        ];

        $data = array_merge($defaults, is_array($settings) ? $settings : []);

        return view('le-bistro::widgets.le-bistro-custom-hero', ['settings' => $data])->render();
    }
}