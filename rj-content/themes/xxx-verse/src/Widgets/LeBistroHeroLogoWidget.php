<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroHeroLogoWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-hero-logo';
    }

    public function name(): string
    {
        return __('Le Bistro Hero Logo');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A cinematic restaurant hero with a centered logo instead of text, three background image slots, and a scroll-triggered effect.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'overlay_opacity',
                'type' => 'number',
                'label' => __('Overlay Darkness (0-100)'),
                'default' => 45,
            ],
            [
                'name' => 'logo',
                'type' => 'media',
                'label' => __('Logo'),
                'default' => '',
                'help' => __('Leave empty to use the theme logo.'),
            ],
            [
                'name' => 'btn_text',
                'type' => 'text',
                'label' => __('Button Text'),
                'default' => __('Reserve a Table'),
            ],
            [
                'name' => 'btn_url',
                'type' => 'text',
                'label' => __('Button URL'),
                'default' => '#reservation',
            ],
            [
                'name' => 'image_1',
                'type' => 'media',
                'label' => __('Image 1'),
                'default' => '',
            ],
            [
                'name' => 'image_1_position',
                'type' => 'select',
                'label' => __('Image 1 Position'),
                'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right'],
                'default' => 'left',
            ],
            [
                'name' => 'image_2',
                'type' => 'media',
                'label' => __('Image 2'),
                'default' => '',
            ],
            [
                'name' => 'image_2_position',
                'type' => 'select',
                'label' => __('Image 2 Position'),
                'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right'],
                'default' => 'center',
            ],
            [
                'name' => 'image_3',
                'type' => 'media',
                'label' => __('Image 3'),
                'default' => '',
            ],
            [
                'name' => 'image_3_position',
                'type' => 'select',
                'label' => __('Image 3 Position'),
                'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right'],
                'default' => 'right',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-hero-logo', compact('settings'))->render();
    }
}