<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroFilledHeroWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-filled-hero';
    }

    public function name(): string
    {
        return __('Le Bistro Filled Text Hero');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/><circle cx="18" cy="18" r="2"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A hero section where the headline text is filled with food images (background-clip effect), with subtitle and description below.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'headline_text',
                'type' => 'text',
                'label' => __('Big Headline Text'),
                'default' => 'HAVEN',
                'help' => __('Each letter will be filled with an image. Use short words for best effect.'),
            ],
            [
                'name' => 'images',
                'type' => 'textarea',
                'label' => __('Letter Images (one URL per line)'),
                'default' => '',
                'help' => __('Images are distributed across letters in order, then repeated. If empty, a placeholder is used.'),
            ],
            [
                'name' => 'background_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#f7f4ef',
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
                'label' => __('Decorative Line Color'),
                'default' => '#d9c9b8',
            ],
            [
                'name' => 'subtitle',
                'type' => 'text',
                'label' => __('Subtitle (bold italic)'),
                'default' => 'Australian Brunch & Coffee Shop in the heart of Annecy',
            ],
            [
                'name' => 'description',
                'type' => 'textarea',
                'label' => __('Description'),
                'default' => "We believe coffee and food are more than simple pleasures: they're moments to connect, to travel differently, and to feel right at home.",
            ],
            [
                'name' => 'welcome_text',
                'type' => 'text',
                'label' => __('Welcome Line (italic)'),
                'default' => 'Welcome to Haven!',
            ],
            [
                'name' => 'font_size',
                'type' => 'number',
                'label' => __('Headline Font Size (vw)'),
                'default' => 18,
                'help' => __('Controls how big the filled letters are. 18 is a good default for short words.'),
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-filled-hero', compact('settings'))->render();
    }
}