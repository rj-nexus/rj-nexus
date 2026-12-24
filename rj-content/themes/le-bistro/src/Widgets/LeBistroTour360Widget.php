<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroTour360Widget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-tour-360';
    }

    public function name(): string
    {
        return __('Le Bistro 360 Tour');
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
        return __('A Google Maps 360 tour with a script-backed statement header above it, a fullscreen button, a corner badge, and previous/next scene navigation.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'show_header',
                'type' => 'toggle',
                'label' => __('Show Header'),
                'default' => true,
            ],
            [
                'name' => 'script_title',
                'type' => 'text',
                'label' => __('Script Heading (background)'),
                'default' => 'Explore',
            ],
            [
                'name' => 'left_heading',
                'type' => 'textarea',
                'label' => __('Left Heading (bold italic)'),
                'default' => "Step inside\nour world\nin 360°",
                'help' => __('Each line renders on its own row.'),
            ],
            [
                'name' => 'right_intro',
                'type' => 'textarea',
                'label' => __('Right Paragraph'),
                'default' => 'Take a virtual walk through Le Bistro — from the historic Old Town hall to the terrace. Drag to look around, tap the scenes below to move between spaces, or go fullscreen for the full experience.',
            ],
            [
                'name' => 'accent_lines',
                'type' => 'textarea',
                'label' => __('Accent Lines (one per line, uppercase)'),
                'default' => "DRAG TO EXPLORE\nTAP SCENES BELOW",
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
                'label' => __('Script Heading Color'),
                'default' => '#e8d5c4',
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
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-tour-360', compact('settings'))->render();
    }
}