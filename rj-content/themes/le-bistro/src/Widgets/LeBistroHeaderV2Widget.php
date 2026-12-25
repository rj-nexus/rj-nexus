<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroHeaderV2Widget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-header-v2';
    }

    public function name(): string
    {
        return __('Le Bistro Header V2');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A slim, modern header with a unified wine-and-gold action dock: 360 Tour, language switcher, and booking CTA.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'logo_text',
                'type' => 'text',
                'label' => __('Logo Text'),
                'default' => 'Le Bistro',
            ],
            [
                'name' => 'logo_image',
                'type' => 'media',
                'label' => __('Logo Image'),
                'default' => '',
            ],
            [
                'name' => 'menu_id',
                'type' => 'select',
                'label' => __('Select Menu'),
                'options' => function_exists('rj_menu_options') ? rj_menu_options() : [],
                'default' => '',
            ],
            [
                'name' => 'show_language',
                'type' => 'toggle',
                'label' => __('Show Language Switcher'),
                'default' => true,
            ],
            [
                'name' => 'show_flag',
                'type' => 'toggle',
                'label' => __('Show Flag Icon'),
                'default' => true,
            ],
            [
                'name' => 'show_tour',
                'type' => 'toggle',
                'label' => __('Show 360 Tour Button'),
                'default' => true,
            ],
            [
                'name' => 'tour_text',
                'type' => 'text',
                'label' => __('360 Tour Button Text'),
                'default' => __('360 Tour'),
            ],
            [
                'name' => 'tour_url',
                'type' => 'text',
                'label' => __('360 Tour URL'),
                'default' => '#',
            ],
            [
                'name' => 'cta_text',
                'type' => 'text',
                'label' => __('CTA Button Text'),
                'default' => __('Book a Table'),
            ],
            [
                'name' => 'cta_url',
                'type' => 'text',
                'label' => __('CTA Button URL'),
                'default' => '#',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-header-v2', compact('settings'))->render();
    }
}