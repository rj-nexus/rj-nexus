<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroStatementWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-statement';
    }

    public function name(): string
    {
        return __('Le Bistro Statement');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A two-column statement block with a large script heading in the background, bold italic title on the left, and a paragraph with uppercase accent lines on the right.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'script_title',
                'type' => 'text',
                'label' => __('Script Heading (background)'),
                'default' => 'Corporate',
            ],
            [
                'name' => 'left_heading',
                'type' => 'textarea',
                'label' => __('Left Heading (bold italic)'),
                'default' => "Deliver impactful solutions\nfor modern business needs\nworldwide",
                'help' => __('Each line renders on its own row.'),
            ],
            [
                'name' => 'right_intro',
                'type' => 'textarea',
                'label' => __('Right Paragraph'),
                'default' => 'Our team of experienced specialists delivers each project with precision and creativity. Inspired by global business standards, we select high-quality strategies and execute them with care to reveal their full potential.',
            ],
            [
                'name' => 'accent_lines',
                'type' => 'textarea',
                'label' => __('Accent Lines (one per line, uppercase)'),
                'default' => "MONDAY TO FRIDAY 9AM - 6PM\nSUPPORT AVAILABLE 24/7",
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
        return view('le-bistro::widgets.le-bistro-statement', compact('settings'))->render();
    }
}