<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroHeroWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-hero';
    }

    public function name(): string
    {
        return __('Le Bistro Hero');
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
        return __('A cinematic restaurant hero with three image slots, overlay text, and a scroll-triggered text fragmentation effect.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'bg_image',
                'type' => 'media',
                'label' => __('Background Image'),
                'default' => '',
            ],
            [
                'name' => 'bg_image_url',
                'type' => 'text',
                'label' => __('Background Image (External URL)'),
                'default' => '',
            ],
            [
                'name' => 'overlay_opacity',
                'type' => 'number',
                'label' => __('Overlay Darkness (0-100)'),
                'default' => 45,
            ],
            [
                'name' => 'badge_text',
                'type' => 'text',
                'label' => __('Top Badge Text'),
                'default' => __('Est. 2026 · Paris'),
            ],
            [
                'name' => 'title',
                'type' => 'text',
                'label' => __('Main Title'),
                'default' => __('A Taste of France'),
            ],
            [
                'name' => 'subtitle',
                'type' => 'textarea',
                'label' => __('Subtitle'),
                'default' => __('Where every dish tells a story and every evening becomes a memory.'),
            ],
            [
                'name' => 'btn_text',
                'type' => 'text',
                'label' => __('Button Text'),
                'default' => __('Reserve a Table'),
            ],
            [
                'name' => 'btn_url',
                'type' => 'text',
                'label' => __('Button URL'),
                'default' => '#reservation',
            ],
            [
                'name' => 'image_1_url',
                'type' => 'text',
                'label' => __('Image 1 URL'),
                'default' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797814168/01.webp',
            ],
            [
                'name' => 'image_1_position',
                'type' => 'select',
                'label' => __('Image 1 Position'),
                'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right'],
                'default' => 'left',
            ],
            [
                'name' => 'image_1_caption',
                'type' => 'text',
                'label' => __('Image 1 Caption'),
                'default' => __('Signature Dishes'),
            ],
            [
                'name' => 'image_2_url',
                'type' => 'text',
                'label' => __('Image 2 URL'),
                'default' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797814168/03.webp',
            ],
            [
                'name' => 'image_2_position',
                'type' => 'select',
                'label' => __('Image 2 Position'),
                'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right'],
                'default' => 'center',
            ],
            [
                'name' => 'image_2_caption',
                'type' => 'text',
                'label' => __('Image 2 Caption'),
                'default' => __('Fine Wines'),
            ],
            [
                'name' => 'image_3_url',
                'type' => 'text',
                'label' => __('Image 3 URL'),
                'default' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797814168/02.webp',
            ],
            [
                'name' => 'image_3_position',
                'type' => 'select',
                'label' => __('Image 3 Position'),
                'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right'],
                'default' => 'right',
            ],
            [
                'name' => 'image_3_caption',
                'type' => 'text',
                'label' => __('Image 3 Caption'),
                'default' => __('Elegant Ambiance'),
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-hero', compact('settings'))->render();
    }
}