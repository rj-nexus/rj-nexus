<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroAboutWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-about';
    }

    public function name(): string
    {
        return __('Le Bistro About Section');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('An about section with a title and text on the left, and a slow line-drawn portrait of a woman on the right.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'title',
                'type' => 'text',
                'label' => __('Title'),
                'default' => 'About',
            ],
            [
                'name' => 'body',
                'type' => 'textarea',
                'label' => __('Body Text'),
                'default' => "Tucked inside the walls of Old Town, Le Bistro brings together Parisian bistro craft and Azerbaijani warmth. Our kitchen is led by a chef who believes every plate should tell a story — from the first glass of wine to the last spoon of dessert.",
            ],
            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#faf6f0',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Text Color'),
                'default' => '#2d2418',
            ],
            [
                'name' => 'line_color',
                'type' => 'text',
                'label' => __('Portrait Line Color'),
                'default' => '#b05c3a',
            ],
            [
                'name' => 'draw_duration',
                'type' => 'number',
                'label' => __('Drawing Duration (seconds)'),
                'default' => 4,
                'min' => 1,
                'max' => 12,
                'step' => 0.5,
                'help' => __('How long the portrait takes to draw in after the section enters the viewport.'),
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-about', compact('settings'))->render();
    }
}