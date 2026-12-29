<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroSeasonHeroWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-season-hero';
    }

    public function name(): string
    {
        return __('Le Bistro Season Hero');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-1.5 4-5 5-5 9a5 5 0 0010 0c0-4-3.5-5-5-9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 14h8"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A full-screen seasonal hero with a large script headline and a two-column story split by a divider.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'eyebrow',
                'type' => 'text',
                'label' => __('Eyebrow (small top label)'),
                'default' => "SAISON D'AUTOMNE · LE BISTRO",
            ],
            [
                'name' => 'headline_line1',
                'type' => 'text',
                'label' => __('Headline — Line 1'),
                'default' => 'Slow down,',
            ],
            [
                'name' => 'headline_line2',
                'type' => 'text',
                'label' => __('Headline — Line 2'),
                'default' => 'savour the moment',
            ],
            [
                'name' => 'left_title',
                'type' => 'text',
                'label' => __('Left Column — Title'),
                'default' => 'Autumn Table at Le Bistro',
            ],
            [
                'name' => 'left_text',
                'type' => 'textarea',
                'label' => __('Left Column — Text'),
                'default' => "This season, our kitchen celebrates the harvest — roasted squash, warm terrine, and pastries pulled from the oven all morning. Come as you are, stay as long as you like.",
            ],
            [
                'name' => 'left_link_text',
                'type' => 'text',
                'label' => __('Left Column — Link Label'),
                'default' => 'View the menu',
            ],
            [
                'name' => 'left_link_url',
                'type' => 'text',
                'label' => __('Left Column — Link URL'),
                'default' => '/menu',
            ],
            [
                'name' => 'right_title',
                'type' => 'text',
                'label' => __('Right Column — Title'),
                'default' => 'Guest Roast: Mokxa from Lyon',
            ],
            [
                'name' => 'right_text',
                'type' => 'textarea',
                'label' => __('Right Column — Text'),
                'default' => "Each season we invite a new roaster to our counter. This month, Mokxa — a Lyon pioneer of slow coffee — pours single-origin espresso and filter, brewed to be sipped, not rushed.",
            ],
            [
                'name' => 'right_link_text',
                'type' => 'text',
                'label' => __('Right Column — Link Label'),
                'default' => 'Coffee time',
            ],
            [
                'name' => 'right_link_url',
                'type' => 'text',
                'label' => __('Right Column — Link URL'),
                'default' => '/reservation',
            ],
            [
                'name' => 'decoration',
                'type' => 'select',
                'label' => __('Corner Decoration'),
                'default' => 'cup',
                'options' => [
                    'none' => __('None'),
                    'cup'  => __('Coffee Cup'),
                    'leaf' => __('Olive Leaf'),
                    'swirl'=> __('Swirl'),
                ],
            ],
            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#b05c3a',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Text Color'),
                'default' => '#f7f1e8',
            ],
            [
                'name' => 'accent_color',
                'type' => 'text',
                'label' => __('Accent (links + decoration)'),
                'default' => '#f0e4c8',
            ],
            [
                'name' => 'full_height',
                'type' => 'toggle',
                'label' => __('Full Screen Height'),
                'default' => true,
                'help' => __('Stretches the section to the viewport and centers the content so the card never stretches awkwardly.'),
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-season-hero', compact('settings'))->render();
    }
}