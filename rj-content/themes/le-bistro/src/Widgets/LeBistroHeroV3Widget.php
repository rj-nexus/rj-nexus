<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroHeroV3Widget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-hero-v3';
    }

    public function name(): string
    {
        return __('Le Bistro Hero V3');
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
        return __('A bold hero with a large serif title surrounded by floating food and drink illustrations.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'title',
                'type' => 'text',
                'label' => __('Main Title'),
                'default' => 'Corporate',
            ],
            [
                'name' => 'top_label',
                'type' => 'text',
                'label' => __('Top Label'),
                'default' => 'PRIVATE',
            ],
            [
                'name' => 'bottom_label',
                'type' => 'text',
                'label' => __('Bottom Label'),
                'default' => 'IN PARIS & ROME',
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
                'name' => 'accent_color',
                'type' => 'text',
                'label' => __('Accent Color'),
                'default' => '#c9a961',
            ],
            [
                'name' => 'icon_1_url',
                'type' => 'text',
                'label' => __('Icon 1 URL (cocktail)'),
                'default' => 'https://cdn.prod.website-files.com/685193d6882b191cbbc36414/68ccf648c9c954cb1b6b37d4_cocktail.avif',
            ],
            [
                'name' => 'icon_2_url',
                'type' => 'text',
                'label' => __('Icon 2 URL'),
                'default' => 'https://cdn.prod.website-files.com/685193d6882b191cbbc36414/69388170aad60ffa280f1589_EMIP_Misc25_Icon_007.avif',
            ],
            [
                'name' => 'icon_3_url',
                'type' => 'text',
                'label' => __('Icon 3 URL (champagne)'),
                'default' => 'https://cdn.prod.website-files.com/685193d6882b191cbbc36414/68ccf6db0a9c50735a356314_glass-of-champagne.avif',
            ],
            [
                'name' => 'icon_4_url',
                'type' => 'text',
                'label' => __('Icon 4 URL'),
                'default' => 'https://cdn.prod.website-files.com/685193d6882b191cbbc36414/69388116041520f6c9ca52ea_EMIP_Misc25_Icon_005.avif',
            ],
            [
                'name' => 'icon_5_url',
                'type' => 'text',
                'label' => __('Icon 5 URL'),
                'default' => 'https://cdn.prod.website-files.com/685193d6882b191cbbc36414/6938818999ee4f95774dc7c7_EMIP_Misc25_Icon_009.avif',
            ],
            [
                'name' => 'icon_6_url',
                'type' => 'text',
                'label' => __('Icon 6 URL (sailor)'),
                'default' => 'https://cdn.prod.website-files.com/685193d6882b191cbbc36414/68ccf6b6bc9801f6cd97e165_sailor.avif',
            ],
            [
                'name' => 'icon_7_url',
                'type' => 'text',
                'label' => __('Icon 7 URL'),
                'default' => 'https://cdn.prod.website-files.com/685193d6882b191cbbc36414/693881aa358cb4f185e529bc_EMIP_Misc25_Icon_011.avif',
            ],
            [
                'name' => 'icon_8_url',
                'type' => 'text',
                'label' => __('Icon 8 URL'),
                'default' => 'https://cdn.prod.website-files.com/685193d6882b191cbbc36414/6938817ed42c66a117b15780_EMIP_Misc25_Icon_008.avif',
            ],
            [
                'name' => 'enable_animation',
                'type' => 'toggle',
                'label' => __('Enable Floating Animation'),
                'default' => true,
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-hero-v3', compact('settings'))->render();
    }
}