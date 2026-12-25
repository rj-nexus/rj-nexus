<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroHeroV3Widget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-hero-v3';
    }

    public function name(): string
    {
        return __('Le Bistro Hero V3');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A statement hero with a large script heading over a soft architectural sketch background, a bold italic heading on the left, and a paragraph on the right.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'script_title',
                'type' => 'text',
                'label' => __('Script Heading'),
                'default' => 'Travel to australia',
            ],
            [
                'name' => 'left_heading',
                'type' => 'textarea',
                'label' => __('Left Heading (bold italic)'),
                'default' => "Brunch every day from 9am to\n2pm at the door of Annecy's Old\nTown",
                'help' => __('Each line renders on its own row.'),
            ],
            [
                'name' => 'right_intro',
                'type' => 'textarea',
                'label' => __('Right Paragraph'),
                'default' => "Come in, put down your luggage: we'll take care of the rest. At Haven, brunch is a delightful interlude in the heart of old Annecy. But first, ladies and gentlemen, to enjoy the best possible brunch experience, we recommend making a reservation...",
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
                'default' => '#b05c3a',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Text Color'),
                'default' => '#1a1a1a',
            ],
            [
                'name' => 'sketch_color',
                'type' => 'text',
                'label' => __('Background Sketch Color'),
                'default' => '#e8d5c4',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-hero-v3', compact('settings'))->render();
    }
}