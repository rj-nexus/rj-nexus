<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroAbout360Widget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-about-360';
    }

    public function name(): string
    {
        return __('Le Bistro About 360');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 109 9M12 3v2m0 14v2m9-9h-2M5 12H3m1.6-5.4l1.4 1.4m12 8l1.4 1.4M19.4 6.6L18 8m-12 8l-1.4 1.4M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('An atmospheric statement header with an architectural sketch background, script title, two-column text, and a Google Maps 360 tour below it.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'script_title',
                'type' => 'text',
                'label' => __('Script Title'),
                'default' => 'Discover Our Atmosphere',
            ],
            [
                'name' => 'left_heading',
                'type' => 'textarea',
                'label' => __('Left Heading (bold italic)'),
                'default' => "360° Virtual Tour\nExplore every corner",
                'help' => __('Each line renders on its own row.'),
            ],
            [
                'name' => 'right_intro',
                'type' => 'textarea',
                'label' => __('Right Paragraph'),
                'default' => 'Embark on a digital journey through our venue with the 360° Virtual Tour',
            ],

            [
                'name' => 'label',
                'type' => 'text',
                'label' => __('Corner Badge'),
                'default' => '360 Tour',
            ],
            [
                'name' => 'height',
                'type' => 'number',
                'label' => __('Height (px)'),
                'default' => 560,
                'min' => 300,
                'max' => 1200,
                'step' => 10,
            ],
            [
                'name' => 'scene1_url',
                'type' => 'textarea',
                'label' => __('Scene 1 — Google Maps Embed URL or iframe'),
                'default' => 'https://www.google.com/maps/embed?pb=!4v1700000000000!6m8!1m7!1sCAoSLEFGMVFpcE5hMXl0T3dYVVlCWldqYUJLcVBYQ0dka2N4VlB3WlExU2lFbjA4!2m2!1d2.3522!2d48.8566!3f0!4f0!5f0.7820865974627469',
                'help' => __('Paste either the full iframe code or just the src URL.'),
            ],
            [
                'name' => 'scene1_title',
                'type' => 'text',
                'label' => __('Scene 1 — Title'),
                'default' => 'Main Hall',
            ],
            [
                'name' => 'scene2_url',
                'type' => 'textarea',
                'label' => __('Scene 2 — Embed URL or iframe'),
                'default' => '',
            ],
            [
                'name' => 'scene2_title',
                'type' => 'text',
                'label' => __('Scene 2 — Title'),
                'default' => '',
            ],
            [
                'name' => 'scene3_url',
                'type' => 'textarea',
                'label' => __('Scene 3 — Embed URL or iframe'),
                'default' => '',
            ],
            [
                'name' => 'scene3_title',
                'type' => 'text',
                'label' => __('Scene 3 — Title'),
                'default' => '',
            ],

            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#faf6f0',
            ],
            [
                'name' => 'script_color',
                'type' => 'text',
                'label' => __('Script Title Color'),
                'default' => '#b05c3a',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Text Color'),
                'default' => '#2d2418',
            ],
            [
                'name' => 'accent_color',
                'type' => 'text',
                'label' => __('Accent Color'),
                'default' => '#b05c3a',
            ],
            [
                'name' => 'sketch_color',
                'type' => 'text',
                'label' => __('Sketch Line Color'),
                'default' => '#e8d5c4',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-about-360', compact('settings'))->render();
    }
}