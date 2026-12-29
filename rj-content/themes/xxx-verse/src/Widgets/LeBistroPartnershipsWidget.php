<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroPartnershipsWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-partnerships';
    }

    public function name(): string
    {
        return __('Le Bistro Partnerships');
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
        return __('A scroll-revealed statement block where the intro text fades in word by word as the user scrolls.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'intro_title',
                'type' => 'text',
                'label' => __('Title'),
                'default' => 'Corporate & Private Partnerships',
            ],
            [
                'name' => 'intro_subtitle',
                'type' => 'textarea',
                'label' => __('Subtitle'),
                'default' => 'Combining the elegant charm of a Parisian bistro with the authentic warmth of Azerbaijani hospitality.',
            ],
            [
                'name' => 'intro_body',
                'type' => 'textarea',
                'label' => __('Body'),
                'default' => "Located in the heart of the historic Old Town (Icherisheher), our restaurant is a premier destination for corporate functions, private dining, and professional culinary collaborations.\n\nWe believe in building strong, mutually beneficial relationships and are fully open to reliable, long-term partnerships with corporate clients and industry professionals.",
                'help' => __('Separate paragraphs with a blank line.'),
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
            [
                'name' => 'scroll_length',
                'type' => 'number',
                'label' => __('Scroll Length (vh)'),
                'default' => 280,
                'min' => 150,
                'max' => 500,
                'step' => 10,
                'help' => __('Higher values make the word-by-word reveal slower and smoother.'),
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-partnerships', compact('settings'))->render();
    }
}