<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroPrivateTripsWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-private-trips';
    }

    public function name(): string
    {
        return __('Le Bistro Private Trips');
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
        return __('Up to three private trip cards with a large serif title and short body on the left, and a media image on the right. Uses the media picker for images.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'card1_title',
                'type' => 'text',
                'label' => __('Card 1 Title'),
                'default' => 'Private Trip',
            ],
            [
                'name' => 'card1_body',
                'type' => 'textarea',
                'label' => __('Card 1 Body'),
                'default' => "Paris and Rome are for lovers—and for dreamers. Whether you're traveling with friends, family, or colleagues, our official trips can be made private for a truly personal adventure. Well, this will give you something to dream about!",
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
                'default' => 'Corporate Events',
            ],
            [
                'name' => 'card2_body',
                'type' => 'textarea',
                'label' => __('Card 2 Body'),
                'default' => 'From high-profile business luncheons and VIP client dinners to company anniversaries and networking receptions, we adapt our space and services to align perfectly with your corporate standards.',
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
                'default' => 'Bespoke Menus',
            ],
            [
                'name' => 'card3_body',
                'type' => 'textarea',
                'label' => __('Card 3 Body'),
                'default' => 'We do not rely on rigid templates. Our Chef closely collaborates with partners to create custom menus tailored to specific budget requirements, event themes, and dietary preferences.',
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
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-private-trips', compact('settings'))->render();
    }
}