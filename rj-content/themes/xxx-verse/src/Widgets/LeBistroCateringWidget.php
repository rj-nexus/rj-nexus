<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroCateringWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-catering';
    }

    public function name(): string
    {
        return __('Le Bistro Catering');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18zm0 0v-9m0 0l4-4m-4 4l-4-4"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('Catering services section with intro text and three square image tiles that expand an overlay with details on hover or tap.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'section_title',
                'type' => 'text',
                'label' => __('Section Title'),
                'default' => 'Professional Catering Services',
            ],
            [
                'name' => 'intro_text',
                'type' => 'textarea',
                'label' => __('Intro Text'),
                'default' => 'Beyond the unique atmosphere of our Old Town venue, Merci Baku brings its exquisite cuisine, impeccable presentation, and top-tier hospitality directly to your chosen location. We handle every detail—from preparation to flawless on-site setup and service—ensuring a seamless experience for you and your guests.',
            ],
            [
                'name' => 'wine_note',
                'type' => 'text',
                'label' => __('Wine Note'),
                'default' => 'We offer a curated wine tasting experience with corporate supper orders.',
            ],

            [
                'name' => 'card1_title',
                'type' => 'text',
                'label' => __('Card 1 Title'),
                'default' => 'Office Lunches & Executive Meetings',
            ],
            [
                'name' => 'card1_desc',
                'type' => 'textarea',
                'label' => __('Card 1 Description'),
                'default' => 'Premium, freshly prepared meals or elegant sharing platters delivered straight to your boardroom.',
            ],
            [
                'name' => 'card1_image',
                'type' => 'media',
                'label' => __('Card 1 Image'),
                'default' => '',
            ],

            [
                'name' => 'card2_title',
                'type' => 'text',
                'label' => __('Card 2 Title'),
                'default' => 'Product Launches & Corporate Galas',
            ],
            [
                'name' => 'card2_desc',
                'type' => 'textarea',
                'label' => __('Card 2 Description'),
                'default' => "Sophisticated finger foods, curated canapés, and wine pairings designed to elevate your brand's image.",
            ],
            [
                'name' => 'card2_image',
                'type' => 'media',
                'label' => __('Card 2 Image'),
                'default' => '',
            ],

            [
                'name' => 'card3_title',
                'type' => 'text',
                'label' => __('Card 3 Title'),
                'default' => 'Conferences & Coffee Breaks',
            ],
            [
                'name' => 'card3_desc',
                'type' => 'textarea',
                'label' => __('Card 3 Description'),
                'default' => 'A premium selection of fine French pastries, signature desserts, and artisanal coffee to keep your partners energized.',
            ],
            [
                'name' => 'card3_image',
                'type' => 'media',
                'label' => __('Card 3 Image'),
                'default' => '',
            ],

            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#f5efe3',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Text Color'),
                'default' => '#1a1a1a',
            ],
            [
                'name' => 'overlay_color',
                'type' => 'text',
                'label' => __('Overlay Color'),
                'default' => '#2d2418',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-catering', compact('settings'))->render();
    }
}