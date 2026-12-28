<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroStoryCardV2Widget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-story-card-v2';
    }

    public function name(): string
    {
        return __('Le Bistro Story Card v2');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M5 8h14M5 16h14"/><rect x="9" y="9" width="6" height="6" rx="1"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('Same city-sketch story card as v1, but the logo is sized by height so tall logos fit the arch without overlapping the card.');
    }

    public function fullDefaults(): array
    {
        return [
            'logo_image'        => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797924032/logo_LA_B%C4%B0STRO.png',
            'background_sketch' => '',
            'bg_color_top'      => '#faf6f0',
            'bg_color_bottom'   => '#b05c3a',
            'text_color'        => '#faf6f0',
            'sketch_color'      => '#e8d5c4',
            'left_heading'      => 'A warm place, a passionate team... a story to share in the heart of the city',
            'right_text'        => "Le Bistro promises a French-inspired escape, between tradition and modernity, where passion and people are at the centre of everything. Let's share together a love for flavour and craftsmanship.",
            'link_text'         => 'Bon appétit',
            'link_url'          => '/menu',
            'logo_size'         => 34,
            'logo_y'            => 38,
            'scene_ratio'       => 1.55,
        ];
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'background_sketch',
                'type' => 'media',
                'label' => __('Background Sketch (city drawing)'),
                'default' => '',
                'help' => __('A line-art city or bistro sketch. Transparent PNG or SVG works best. If empty, a simple SVG fallback is shown.'),
            ],
            [
                'name' => 'logo_image',
                'type' => 'media',
                'label' => __('Center Logo'),
                'default' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797924032/logo_LA_B%C4%B0STRO.png',
                'help' => __('Placed in the middle of the sketch area. Sized by height in v2, so tall logos fit the arch.'),
            ],
            [
                'name' => 'logo_size',
                'type' => 'number',
                'label' => __('Logo Height (% of scene)'),
                'default' => 34,
                'min' => 10,
                'max' => 70,
            ],
            [
                'name' => 'logo_y',
                'type' => 'number',
                'label' => __('Logo Vertical Position (%)'),
                'default' => 38,
                'min' => 20,
                'max' => 70,
            ],
            [
                'name' => 'scene_ratio',
                'type' => 'number',
                'label' => __('Scene Aspect Ratio (width / height)'),
                'default' => 1.55,
                'min' => 1,
                'max' => 3,
            ],
            [
                'name' => 'bg_color_top',
                'type' => 'text',
                'label' => __('Top Background Color'),
                'default' => '#faf6f0',
            ],
            [
                'name' => 'bg_color_bottom',
                'type' => 'text',
                'label' => __('Bottom Card Color'),
                'default' => '#b05c3a',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Card Text Color'),
                'default' => '#faf6f0',
            ],
            [
                'name' => 'sketch_color',
                'type' => 'text',
                'label' => __('Sketch Line Color (fallback)'),
                'default' => '#e8d5c4',
            ],
            [
                'name' => 'left_heading',
                'type' => 'text',
                'label' => __('Left Heading (italic)'),
                'default' => 'A warm place, a passionate team... a story to share in the heart of the city',
            ],
            [
                'name' => 'right_text',
                'type' => 'textarea',
                'label' => __('Right Text'),
                'default' => "Le Bistro promises a French-inspired escape, between tradition and modernity, where passion and people are at the centre of everything. Let's share together a love for flavour and craftsmanship.",
            ],
            [
                'name' => 'link_text',
                'type' => 'text',
                'label' => __('Link Label'),
                'default' => 'Bon appétit',
            ],
            [
                'name' => 'link_url',
                'type' => 'text',
                'label' => __('Link URL'),
                'default' => '/menu',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-story-card-v2', compact('settings'))->render();
    }
}