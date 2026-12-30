<?php

namespace XxxVerse\Widgets;

use App\Widgets\BaseWidget;

class XxxVerseHeaderWidget extends BaseWidget
{
    public function id(): string
    {
        return 'xxx-verse-header';
    }

    public function name(): string
    {
        return __('XXX Verse Header');
    }

    public function category(): string
    {
        return 'xxx-verse';
    }

    public function description(): string
    {
        return __('Fixed transparent header with full-screen overlay menu and hover image reveals.');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>';
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'logo_text',
                'type' => 'text',
                'label' => __('Logo Text'),
                'default' => 'XPERT',
            ],
            [
                'name' => 'logo_image',
                'type' => 'media',
                'label' => __('Logo Image'),
                'default' => '',
            ],
            [
                'name' => 'logo_url',
                'type' => 'text',
                'label' => __('Logo URL'),
                'default' => '/',
            ],
            [
                'name' => 'menu_id',
                'type' => 'select',
                'label' => __('Menu'),
                'options' => function_exists('rj_menu_options') ? rj_menu_options() : [],
                'default' => '',
            ],
            [
                'name' => 'menu_images',
                'type' => 'repeater',
                'label' => __('Menu Item Images'),
                'fields' => [
                    [
                        'name' => 'image',
                        'type' => 'media',
                        'label' => __('Image'),
                    ],
                    [
                        'name' => 'title',
                        'type' => 'text',
                        'label' => __('Menu Label'),
                    ],
                ],
            ],
            [
                'name' => 'show_language',
                'type' => 'toggle',
                'label' => __('Show Language Switcher'),
                'default' => true,
            ],
            [
                'name' => 'office_title',
                'type' => 'text',
                'label' => __('Office Title'),
                'default' => 'OFFICE',
            ],
            [
                'name' => 'office_text',
                'type' => 'textarea',
                'label' => __('Office Address'),
                'default' => '',
            ],
            [
                'name' => 'contact_title',
                'type' => 'text',
                'label' => __('Contact Title'),
                'default' => 'CONTACT',
            ],
            [
                'name' => 'contact_text',
                'type' => 'textarea',
                'label' => __('Contact Info'),
                'default' => '',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('xxx-verse::widgets.xxx-verse-header', compact('settings'))->render();
    }
}