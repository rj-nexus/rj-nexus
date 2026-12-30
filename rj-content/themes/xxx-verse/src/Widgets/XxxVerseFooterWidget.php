<?php

namespace XxxVerse\Widgets;

use App\Widgets\BaseWidget;

class XxxVerseFooterWidget extends BaseWidget
{
    public function id(): string
    {
        return 'xxx-verse-footer';
    }

    public function name(): string
    {
        return __('XXX Verse Footer');
    }

    public function category(): string
    {
        return 'xxx-verse';
    }

    public function description(): string
    {
        return __('Street-style footer with scrolling marquee, bold CTA, navigation, and social links.');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>';
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'marquee_text',
                'type' => 'text',
                'label' => __('Marquee Text'),
                'default' => 'THE #1 RAP PLATFORM * XPERT VERSE *',
            ],
            [
                'name' => 'heading',
                'type' => 'textarea',
                'label' => __('Heading'),
                'default' => "JOIN THE\nMOVEMENT",
            ],
            [
                'name' => 'subtitle',
                'type' => 'textarea',
                'label' => __('Subtitle'),
                'default' => 'Do you want to collaborate with the platform for the new generation of music lovers?',
            ],
            [
                'name' => 'cta_text',
                'type' => 'text',
                'label' => __('CTA Text'),
                'default' => 'GET IN TOUCH',
            ],
            [
                'name' => 'cta_url',
                'type' => 'text',
                'label' => __('CTA URL'),
                'default' => '/contact',
            ],
            [
                'name' => 'menu_id',
                'type' => 'select',
                'label' => __('Footer Menu'),
                'options' => function_exists('rj_menu_options') ? rj_menu_options() : [],
                'default' => '',
            ],
            [
                'name' => 'instagram',
                'type' => 'url',
                'label' => __('Instagram URL'),
                'default' => '',
            ],
            [
                'name' => 'tiktok',
                'type' => 'url',
                'label' => __('TikTok URL'),
                'default' => '',
            ],
            [
                'name' => 'spotify',
                'type' => 'url',
                'label' => __('Spotify URL'),
                'default' => '',
            ],
            [
                'name' => 'youtube',
                'type' => 'url',
                'label' => __('YouTube URL'),
                'default' => '',
            ],
            [
                'name' => 'copyright_text',
                'type' => 'text',
                'label' => __('Copyright Text'),
                'default' => '© 2026 XXX Verse all rights reserved',
            ],
            [
                'name' => 'crafted_text',
                'type' => 'text',
                'label' => __('Crafted By Text'),
                'default' => 'Crafted by XXX Verse',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('xxx-verse::widgets.xxx-verse-footer', compact('settings'))->render();
    }
}