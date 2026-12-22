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
        return __('Every letter of the headline is a window to its own image. Pick images from the media library; empty slots use the default Le Bistro food photos.');
    }

    public function schema(): array
    {
        $fields = [
            [
                'name' => 'headline_text',
                'type' => 'text',
                'label' => __('Headline Text'),
                'default' => 'LE BISTRO',
                'help' => __('Try "LE BISTRO" or "MERCI BAKU". Every letter shows its own image.'),
            ],
        ];

        for ($i = 1; $i <= 8; $i++) {
            $field = [
                'name' => 'letter_image_' . $i,
                'type' => 'media',
                'label' => __('Letter Image :n', ['n' => $i]),
                'default' => '',
            ];

            if ($i === 1) {
                $field['help'] = __('Letters use images 1-8 in order and then repeat. Empty slots use the default Le Bistro photos.');
            }

            $fields[] = $field;
        }

        return array_merge($fields, [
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
                'default' => '#f0c988',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Text Color (fallback if no image)'),
                'default' => '#3d2418',
            ],
            [
                'name' => 'line_color',
                'type' => 'text',
                'label' => __('Decorative Line Color'),
                'default' => '#d9a766',
            ],
            [
                'name' => 'subtitle',
                'type' => 'text',
                'label' => __('Subtitle (bold italic)'),
                'default' => 'A French bistro in the heart of Paris, where every table tells a story',
            ],
            [
                'name' => 'description',
                'type' => 'textarea',
                'label' => __('Description'),
                'default' => "We believe a table is more than a meal: it's a moment to gather, to savour slowly, and to feel at home, the French way.",
            ],
            [
                'name' => 'welcome_text',
                'type' => 'text',
                'label' => __('Welcome Line (italic)'),
                'default' => 'Bienvenue au Bistro !',
            ],
        ]);
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-filled-hero', compact('settings'))->render();
    }
}