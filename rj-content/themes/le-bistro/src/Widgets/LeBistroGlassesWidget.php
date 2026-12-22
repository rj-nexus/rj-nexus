<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroGlassesWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-glasses';
    }

    public function name(): string
    {
        return __('Le Bistro Glass Gallery');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 3h8l-1 7a3 3 0 01-6 0L8 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 13v5M9 21h6"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('Up to 5 images revealed inside a coffee cup or wine glass silhouette, with a slow auto-rotating carousel and hover effects.');
    }

    public function fullDefaults(): array
    {
        return [
            'title_enabled' => false,
            'title_text'    => 'Poured with love',
            'glass_style'   => 'coffee',
            'image_1'       => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797908503/gallery4.webp',
            'image_2'       => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797908504/gallery3.webp',
            'image_3'       => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797908505/gallery2.webp',
            'image_4'       => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797908506/gallery1.webp',
            'image_5'       => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797908507/gallery5.webp',
            'autoplay'      => true,
            'speed'         => 3,
            'bg_color'      => '#faf6f0',
            'line_color'    => '#2d2418',
            'accent_color'  => '#b05c3a',
            'text_color'    => '#2d2418',
        ];
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'title_enabled',
                'type' => 'toggle',
                'label' => __('Show Title'),
                'default' => false,
                'help' => __('Off by default. Turn on if you want a heading above the glasses.'),
            ],
            [
                'name' => 'title_text',
                'type' => 'text',
                'label' => __('Title Text'),
                'default' => 'Poured with love',
            ],
            [
                'name' => 'glass_style',
                'type' => 'select',
                'label' => __('Glass Shape'),
                'default' => 'coffee',
                'options' => [
                    'coffee' => __('Coffee Cup'),
                    'wine'   => __('Wine Glass'),
                ],
            ],
            [
                'name' => 'image_1',
                'type' => 'media',
                'label' => __('Image 1'),
                'default' => '',
            ],
            [
                'name' => 'image_2',
                'type' => 'media',
                'label' => __('Image 2'),
                'default' => '',
            ],
            [
                'name' => 'image_3',
                'type' => 'media',
                'label' => __('Image 3'),
                'default' => '',
            ],
            [
                'name' => 'image_4',
                'type' => 'media',
                'label' => __('Image 4'),
                'default' => '',
            ],
            [
                'name' => 'image_5',
                'type' => 'media',
                'label' => __('Image 5'),
                'default' => '',
            ],
            [
                'name' => 'autoplay',
                'type' => 'toggle',
                'label' => __('Auto-rotate'),
                'default' => true,
                'help' => __('Cycles through the images slowly. Pauses on hover.'),
            ],
            [
                'name' => 'speed',
                'type' => 'number',
                'label' => __('Seconds per Image'),
                'default' => 3,
                'min' => 1,
                'max' => 10,
            ],
            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#faf6f0',
            ],
            [
                'name' => 'line_color',
                'type' => 'text',
                'label' => __('Glass Outline Color'),
                'default' => '#2d2418',
            ],
            [
                'name' => 'accent_color',
                'type' => 'text',
                'label' => __('Accent Color (active glass)'),
                'default' => '#b05c3a',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Title Color'),
                'default' => '#2d2418',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-glasses', compact('settings'))->render();
    }
}