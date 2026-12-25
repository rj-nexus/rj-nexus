<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroCustomHeroWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-custom-hero';
    }

    public function name(): string
    {
        return __('Le Bistro Custom Hero');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A full-screen signature hero with animated Merci Baku emblem, staggered headline, illustration and primary booking actions.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'logo_image',
                'type' => 'media',
                'label' => __('Merci Baku Logo (optional)'),
                'default' => '',
            ],
            [
                'name' => 'woman_image',
                'type' => 'media',
                'label' => __('Hero Illustration Image (optional)'),
                'default' => '',
            ],
            [
                'name' => 'brand_top',
                'type' => 'text',
                'label' => __('Brand Top Line'),
                'default' => 'MERCI',
            ],
            [
                'name' => 'brand_city',
                'type' => 'text',
                'label' => __('Brand City'),
                'default' => 'BAKU',
            ],
            [
                'name' => 'brand_bottom',
                'type' => 'text',
                'label' => __('Brand Bottom Line'),
                'default' => 'RESTAURANT',
            ],
            [
                'name' => 'eyebrow',
                'type' => 'text',
                'label' => __('Eyebrow Text'),
                'default' => __('Authentic Flavours in Old Baku'),
            ],
            [
                'name' => 'title_line_1',
                'type' => 'text',
                'label' => __('Heading Line 1'),
                'default' => __('Where taste meets'),
            ],
            [
                'name' => 'title_line_2',
                'type' => 'text',
                'label' => __('Heading Line 2 (accent)'),
                'default' => __('tradition'),
            ],
            [
                'name' => 'description',
                'type' => 'textarea',
                'label' => __('Description'),
                'default' => __('Discover modern Azerbaijani cuisine and timeless hospitality in the heart of Icherisheher.'),
            ],
            [
                'name' => 'cta_primary_text',
                'type' => 'text',
                'label' => __('Primary Button Text'),
                'default' => __('Book a Table'),
            ],
            [
                'name' => 'cta_primary_url',
                'type' => 'text',
                'label' => __('Primary Button URL'),
                'default' => '#book',
            ],
            [
                'name' => 'cta_secondary_text',
                'type' => 'text',
                'label' => __('Secondary Button Text'),
                'default' => __('Explore Menu'),
            ],
            [
                'name' => 'cta_secondary_url',
                'type' => 'text',
                'label' => __('Secondary Button URL'),
                'default' => '#menu',
            ],
            [
                'name' => 'badge_number',
                'type' => 'text',
                'label' => __('Floating Badge Number'),
                'default' => '24',
            ],
            [
                'name' => 'badge_label',
                'type' => 'text',
                'label' => __('Floating Badge Label'),
                'default' => __('Years of Hospitality'),
            ],
            [
                'name' => 'note_title',
                'type' => 'text',
                'label' => __('Signature Note Title'),
                'default' => __('Chef’s Signature'),
            ],
            [
                'name' => 'note_text',
                'type' => 'text',
                'label' => __('Signature Note Text'),
                'default' => __('Seasonal Tasting Menu · Old City'),
            ],
            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#f7f2e8',
            ],
            [
                'name' => 'ink_color',
                'type' => 'text',
                'label' => __('Ink / Text Color'),
                'default' => '#29231a',
            ],
            [
                'name' => 'gold_color',
                'type' => 'text',
                'label' => __('Gold Accent Color'),
                'default' => '#9b7b28',
            ],
            [
                'name' => 'wine_color',
                'type' => 'text',
                'label' => __('Accent Color'),
                'default' => '#7a1f2c',
            ],
        ];
    }

    public function render(array $settings): string
    {
        $defaults = [
            'logo_image' => '',
            'woman_image' => '',
            'brand_top' => 'MERCI',
            'brand_city' => 'BAKU',
            'brand_bottom' => 'RESTAURANT',
            'eyebrow' => __('Authentic Flavours in Old Baku'),
            'title_line_1' => __('Where taste meets'),
            'title_line_2' => __('tradition'),
            'description' => __('Discover modern Azerbaijani cuisine and timeless hospitality in the heart of Icherisheher.'),
            'cta_primary_text' => __('Book a Table'),
            'cta_primary_url' => '#book',
            'cta_secondary_text' => __('Explore Menu'),
            'cta_secondary_url' => '#menu',
            'badge_number' => '24',
            'badge_label' => __('Years of Hospitality'),
            'note_title' => __('Chef’s Signature'),
            'note_text' => __('Seasonal Tasting Menu · Old City'),
            'bg_color' => '#f7f2e8',
            'ink_color' => '#29231a',
            'gold_color' => '#9b7b28',
            'wine_color' => '#7a1f2c',
        ];

        $data = array_merge($defaults, is_array($settings) ? $settings : []);

        return view('le-bistro::widgets.le-bistro-custom-hero', ['settings' => $data])->render();
    }
}