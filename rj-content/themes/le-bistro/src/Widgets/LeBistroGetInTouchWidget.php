<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroGetInTouchWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-get-in-touch';
    }

    public function name(): string
    {
        return __('Le Bistro Get in Touch');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A centered call-to-action block with a title, body text, and a button.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'title',
                'type' => 'text',
                'label' => __('Title'),
                'default' => 'Get in Touch',
            ],
            [
                'name' => 'body',
                'type' => 'textarea',
                'label' => __('Body'),
                'default' => 'We are ready to welcome your ideas and discuss how we can support your business, tourist groups, or next event. For detailed information regarding our corporate rates, partnership terms, and tailored menu options, please contact our management team directly.',
            ],
            [
                'name' => 'button_text',
                'type' => 'text',
                'label' => __('Button Text'),
                'default' => 'Contact Us',
            ],
            [
                'name' => 'button_url',
                'type' => 'text',
                'label' => __('Button URL'),
                'default' => '/contact',
            ],
            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#f5efe3',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Text Color'),
                'default' => '#1a1a1a',
            ],
            [
                'name' => 'accent_color',
                'type' => 'text',
                'label' => __('Accent Color'),
                'default' => '#b05c3a',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-get-in-touch', compact('settings'))->render();
    }
}