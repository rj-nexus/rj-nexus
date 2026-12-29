<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroFooterWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-footer';
    }

    public function name(): string
    {
        return __('Le Bistro Footer');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A three-column footer with logo, menu, contact info, social media, and review links.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'logo_image',
                'type' => 'media',
                'label' => __('Logo Image'),
                'default' => '',
            ],
            [
                'name' => 'logo_text',
                'type' => 'text',
                'label' => __('Logo Text'),
                'default' => 'Le Bistro',
            ],
            [
                'name' => 'menu_id',
                'type' => 'select',
                'label' => __('Footer Menu'),
                'options' => function_exists('rj_menu_options') ? rj_menu_options() : [],
                'default' => '',
            ],
            [
                'name' => 'contact_title',
                'type' => 'text',
                'label' => __('Contact Column Title'),
                'default' => __('Contact'),
            ],
            [
                'name' => 'contact_address',
                'type' => 'textarea',
                'label' => __('Address'),
                'default' => '',
            ],
            [
                'name' => 'contact_phone',
                'type' => 'text',
                'label' => __('Phone'),
                'default' => '',
            ],
            [
                'name' => 'contact_email',
                'type' => 'text',
                'label' => __('Email'),
                'default' => '',
            ],
            [
                'name' => 'instagram',
                'type' => 'url',
                'label' => __('Instagram URL'),
                'default' => '',
            ],
            [
                'name' => 'youtube',
                'type' => 'url',
                'label' => __('YouTube URL'),
                'default' => '',
            ],
            [
                'name' => 'facebook',
                'type' => 'url',
                'label' => __('Facebook URL'),
                'default' => '',
            ],
            [
                'name' => 'twitter',
                'type' => 'url',
                'label' => __('Twitter / X URL'),
                'default' => '',
            ],
            [
                'name' => 'email_link',
                'type' => 'url',
                'label' => __('Email Link URL'),
                'default' => '',
            ],
            [
                'name' => 'tripadvisor',
                'type' => 'url',
                'label' => __('TripAdvisor URL'),
                'default' => '',
            ],
            [
                'name' => 'google_reviews',
                'type' => 'url',
                'label' => __('Google Reviews URL'),
                'default' => '',
            ],
            [
                'name' => 'yandex_reviews',
                'type' => 'url',
                'label' => __('Yandex Reviews URL'),
                'default' => '',
            ],
            [
                'name' => 'footer_text',
                'type' => 'textarea',
                'label' => __('Copyright Text'),
                'default' => '',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-footer', compact('settings'))->render();
    }
}