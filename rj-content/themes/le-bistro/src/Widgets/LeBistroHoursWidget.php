<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroHoursWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-hours';
    }

    public function name(): string
    {
        return __('Le Bistro Opening Hours');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A ghost headline with the opening hours in a large script font, a two-column story, and a typewriter reveal animation.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'ghost_title',
                'type' => 'text',
                'label' => __('Ghost Headline (big faded word)'),
                'default' => 'BRUNCH',
                'help' => __('Shown huge and faded behind the hours. Keep it short.'),
            ],
            [
                'name' => 'display_format',
                'type' => 'select',
                'label' => __('Hours Format to Display'),
                'default' => '12',
                'options' => [
                    '12' => __('12-hour (9am – 2pm)'),
                    '24' => __('24-hour (09:00 – 14:00)'),
                ],
            ],
            [
                'name' => 'hours_12',
                'type' => 'text',
                'label' => __('Hours — 12-hour format'),
                'default' => '9am – 2pm',
            ],
            [
                'name' => 'hours_24',
                'type' => 'text',
                'label' => __('Hours — 24-hour format'),
                'default' => '09:00 – 14:00',
            ],
            [
                'name' => 'left_heading',
                'type' => 'text',
                'label' => __('Left Column — Heading'),
                'default' => 'Fresh and tasty recipes inspired by the Australian brunch scene',
            ],
            [
                'name' => 'right_text',
                'type' => 'textarea',
                'label' => __('Right Column — Text'),
                'default' => "Aussie vibes in the heart of the city — brunch means colourful, generous and creative plates, prepared with local and seasonal ingredients.",
            ],
            [
                'name' => 'right_highlight',
                'type' => 'text',
                'label' => __('Right Column — Italic Highlight'),
                'default' => 'Every season brings its own brunch!',
            ],
            [
                'name' => 'right_sub',
                'type' => 'textarea',
                'label' => __('Right Column — Sub Text'),
                'default' => 'Three months to explore new sweet and savoury recipes imagined by our chef and her team.',
            ],
            [
                'name' => 'link_text',
                'type' => 'text',
                'label' => __('Link Label'),
                'default' => 'The Aussie brunch',
            ],
            [
                'name' => 'link_url',
                'type' => 'text',
                'label' => __('Link URL'),
                'default' => '/menu',
            ],
            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#faf6f0',
            ],
            [
                'name' => 'ghost_color',
                'type' => 'text',
                'label' => __('Ghost Headline Color'),
                'default' => '#e8d5c4',
            ],
            [
                'name' => 'script_color',
                'type' => 'text',
                'label' => __('Hours (Script) Color'),
                'default' => '#b05c3a',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Body Text Color'),
                'default' => '#2d2418',
            ],
            [
                'name' => 'animate',
                'type' => 'toggle',
                'label' => __('Typewriter Reveal Animation'),
                'default' => true,
                'help' => __('Text types itself in slowly when scrolled into view.'),
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-hours', compact('settings'))->render();
    }
}