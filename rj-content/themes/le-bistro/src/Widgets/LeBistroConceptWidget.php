<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroConceptWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-concept';
    }

    public function name(): string
    {
        return __('Le Bistro Concept');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h7"/><circle cx="19" cy="17" r="3"/></svg>';
    }

    public function category(): string
    {
        return 'content';
    }

    public function description(): string
    {
        return __('A sticky-scroll concept section where the image stays in place while the text blocks change as you scroll.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'heading',
                'type' => 'text',
                'label' => __('Section Heading'),
                'default' => 'Concept',
            ],
            [
                'name' => 'eyebrow',
                'type' => 'text',
                'label' => __('Eyebrow Text (Optional)'),
                'default' => __('Notre Histoire'),
            ],

            [
                'name' => 'block_1_title',
                'type' => 'text',
                'label' => __('Block 1 Title'),
                'default' => __('Our Philosophy'),
            ],
            [
                'name' => 'block_1_text',
                'type' => 'textarea',
                'label' => __('Block 1 Text'),
                'default' => __('A few steps from the Grand Boulevards, Le Bistro welcomes you into its tropical cocoon to transport you to Bali without leaving Paris. Here, you feel like you are at the beach, under the palm trees, in a haven of peace.'),
            ],
            [
                'name' => 'block_1_image',
                'type' => 'text',
                'label' => __('Block 1 Image URL'),
                'default' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797816603/concept01.webp',
            ],

            [
                'name' => 'block_2_title',
                'type' => 'text',
                'label' => __('Block 2 Title'),
                'default' => __('Our Ingredients'),
            ],
            [
                'name' => 'block_2_text',
                'type' => 'textarea',
                'label' => __('Block 2 Text'),
                'default' => __('Every morning our chef selects the finest produce from local markets. Seasonal, organic and full of flavor, each ingredient is chosen with care to bring authenticity and freshness to every plate we serve.'),
            ],
            [
                'name' => 'block_2_image',
                'type' => 'text',
                'label' => __('Block 2 Image URL'),
                'default' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797816603/concept02.webp',
            ],

            [
                'name' => 'block_3_title',
                'type' => 'text',
                'label' => __('Block 3 Title (Optional)'),
                'default' => '',
            ],
            [
                'name' => 'block_3_text',
                'type' => 'textarea',
                'label' => __('Block 3 Text (Optional)'),
                'default' => '',
            ],
            [
                'name' => 'block_3_image',
                'type' => 'text',
                'label' => __('Block 3 Image URL (Optional)'),
                'default' => '',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-concept', compact('settings'))->render();
    }
}