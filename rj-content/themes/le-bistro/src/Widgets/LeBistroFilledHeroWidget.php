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
        return __('Headline text acts as a window to one background image. Pick an image from the media library; if none is chosen, a random Le Bistro food photo is used.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'headline_text',
                'type' => 'text',
                'label' => __('Headline Text'),
                'default' => 'LE BISTRO',
                'help' => __('Try "LE BISTRO" or "MERCI BAKU". The whole text is one window to the image.'),
            ],
            [
                'name' => 'image',
                'type' => 'media',
                'label' => __('Background Image (inside the letters)'),
                'default' => '',
                'help' => __('Leave empty to use an automatic Le Bistro photo.'),
            ],
            [
                'name' => 'align',
                'type' => 'select',
                'label' => __('Headline Alignment'),
                'default' => 'left',
                'options' => [
                    'left' => __('Left (best for long words)'),
                    'center' => __('Center'),
                ],
            ],
            [
                'name' => 'auto_fit',
                'type' => 'toggle',
                'label' => __('Auto-fit to width'),
                'default' => true,
                'help' => __('Shrinks the font so the text never overflows the screen.'),
            ],
            [
                'name' => 'font_size',
                'type' => 'number',
                'label' => __('Max Font Size (vw)'),
                'default' => 16,
                'help' => __('Upper limit. Auto-fit reduces this if the text is too long.'),
            ],
            [
                'name' => 'background_color',
                'type' => 'text',
                'label' => __('Section Background Color'),
                'default' => '#f7f4ef',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Text Color (fallback if no image)'),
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
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-filled-hero', compact('settings'))->render();
    }
}