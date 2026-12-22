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
        return __('A ghost headline with the opening hours in a large script font, a rotating "Bon Appétit" seal, a two-column story and playful reveal animations.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'ghost_title',
                'type' => 'text',
                'label' => __('Ghost Headline (big faded word)'),
                'default' => 'DÎNER',
                'help' => __('Shown huge and faded behind the hours. Keep it short.'),
            ],
            [
                'name' => 'display_format',
                'type' => 'select',
                'label' => __('Hours Format to Display'),
                'default' => '24',
                'options' => [
                    '12' => __('12-hour (6pm – 11pm)'),
                    '24' => __('24-hour (18:00 – 23:00)'),
                ],
            ],
            [
                'name' => 'hours_12',
                'type' => 'text',
                'label' => __('Hours — 12-hour format'),
                'default' => '6pm – 11pm',
            ],
            [
                'name' => 'hours_24',
                'type' => 'text',
                'label' => __('Hours — 24-hour format'),
                'default' => '18:00 – 23:00',
            ],
            [
                'name' => 'left_heading',
                'type' => 'text',
                'label' => __('Left Column — Heading'),
                'default' => 'Classic French recipes, cooked slowly and served with a little Parisian magic',
            ],
            [
                'name' => 'right_text',
                'type' => 'textarea',
                'label' => __('Right Column — Text'),
                'default' => 'A corner of Paris in the heart of the city: bistro classics, a short seasonal menu and a wine list chosen by our sommelier, all served in a warm, candle-lit room.',
            ],
            [
                'name' => 'right_highlight',
                'type' => 'text',
                'label' => __('Right Column — Italic Highlight'),
                'default' => 'Every season brings a new carte!',
            ],
            [
                'name' => 'right_sub',
                'type' => 'textarea',
                'label' => __('Right Column — Sub Text'),
                'default' => 'Three months to savour the dishes imagined by our chef and her team, from market-fresh starters to a perfect crème brûlée.',
            ],
            [
                'name' => 'link_text',
                'type' => 'text',
                'label' => __('Link Label'),
                'default' => 'Discover the menu',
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
                'default' => '#f0c988',
            ],
            [
                'name' => 'ghost_color',
                'type' => 'text',
                'label' => __('Ghost Headline Color'),
                'default' => '#f8e3bd',
            ],
            [
                'name' => 'script_color',
                'type' => 'text',
                'label' => __('Hours (Script) Color'),
                'default' => '#7a2e3a',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Body Text Color'),
                'default' => '#3d2418',
            ],
            [
                'name' => 'animate',
                'type' => 'toggle',
                'label' => __('Reveal Animation'),
                'default' => true,
                'help' => __('Letters and words appear one by one when scrolled into view. Looping effects always run.'),
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-hours', compact('settings'))->render();
    }
}