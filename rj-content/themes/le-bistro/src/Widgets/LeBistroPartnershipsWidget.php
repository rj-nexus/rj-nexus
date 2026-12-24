<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroPartnershipsWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-partnerships';
    }

    public function name(): string
    {
        return __('Le Bistro Partnerships');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a3 3 0 11-3-3"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A scroll-revealed intro block followed by three partnership cards: B2B Cooperation, Professional Catering, and a Get in Touch call-to-action.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'intro_title',
                'type' => 'text',
                'label' => __('Intro Title'),
                'default' => 'Corporate & Private Partnerships',
            ],
            [
                'name' => 'intro_subtitle',
                'type' => 'textarea',
                'label' => __('Intro Subtitle'),
                'default' => 'Combining the elegant charm of a Parisian bistro with the authentic warmth of Azerbaijani hospitality.',
            ],
            [
                'name' => 'intro_body',
                'type' => 'textarea',
                'label' => __('Intro Body'),
                'default' => "Located in the heart of the historic Old Town (Icherisheher), our restaurant is a premier destination for corporate functions, private dining, and professional culinary collaborations.\n\nWe believe in building strong, mutually beneficial relationships and are fully open to reliable, long-term partnerships with corporate clients and industry professionals.",
                'help' => __('Separate paragraphs with a blank line.'),
            ],

            [
                'name' => 'b2b_title',
                'type' => 'text',
                'label' => __('B2B Card Title'),
                'default' => 'B2B Cooperation & Tourism',
            ],
            [
                'name' => 'b2b_item1_title',
                'type' => 'text',
                'label' => __('B2B Item 1 Title'),
                'default' => 'Travel Agencies & Tour Operators',
            ],
            [
                'name' => 'b2b_item1_desc',
                'type' => 'textarea',
                'label' => __('B2B Item 1 Description'),
                'default' => 'We offer dedicated partnership programs for local and international travel agencies. Merci Baku is the perfect culinary stop for tourist groups exploring the Old Town, offering them an authentic taste of local heritage combined with European refinement in a cozy, stylish atmosphere.',
            ],
            [
                'name' => 'b2b_item2_title',
                'type' => 'text',
                'label' => __('B2B Item 2 Title'),
                'default' => 'Corporate Events & Private Dining',
            ],
            [
                'name' => 'b2b_item2_desc',
                'type' => 'textarea',
                'label' => __('B2B Item 2 Description'),
                'default' => 'From high-profile business luncheons and VIP client dinners to company anniversaries and networking receptions, we adapt our space and services to align perfectly with your corporate standards.',
            ],
            [
                'name' => 'b2b_item3_title',
                'type' => 'text',
                'label' => __('B2B Item 3 Title'),
                'default' => 'Bespoke Menus',
            ],
            [
                'name' => 'b2b_item3_desc',
                'type' => 'textarea',
                'label' => __('B2B Item 3 Description'),
                'default' => 'We do not rely on rigid templates. Our Chef closely collaborates with partners to create custom menus tailored to specific budget requirements, event themes, and dietary preferences.',
            ],

            [
                'name' => 'catering_title',
                'type' => 'text',
                'label' => __('Catering Card Title'),
                'default' => 'Professional Catering Services',
            ],
            [
                'name' => 'catering_body',
                'type' => 'textarea',
                'label' => __('Catering Body'),
                'default' => 'Beyond the unique atmosphere of our Old Town venue, Merci Baku brings its exquisite cuisine, impeccable presentation, and top-tier hospitality directly to your chosen location. We handle every detail—from preparation to flawless on-site setup and service—ensuring a seamless experience for you and your guests.',
            ],
            [
                'name' => 'catering_wine_note',
                'type' => 'text',
                'label' => __('Wine Tasting Note'),
                'default' => 'We offer a curated wine tasting experience with corporate supper orders.',
            ],
            [
                'name' => 'catering_item1_title',
                'type' => 'text',
                'label' => __('Catering Item 1 Title'),
                'default' => 'Office Lunches & Executive Meetings',
            ],
            [
                'name' => 'catering_item1_desc',
                'type' => 'textarea',
                'label' => __('Catering Item 1 Description'),
                'default' => 'Premium, freshly prepared meals or elegant sharing platters delivered straight to your boardroom.',
            ],
            [
                'name' => 'catering_item2_title',
                'type' => 'text',
                'label' => __('Catering Item 2 Title'),
                'default' => 'Product Launches & Corporate Galas',
            ],
            [
                'name' => 'catering_item2_desc',
                'type' => 'textarea',
                'label' => __('Catering Item 2 Description'),
                'default' => "Sophisticated finger foods, curated canapés, and wine pairings designed to elevate your brand's image.",
            ],
            [
                'name' => 'catering_item3_title',
                'type' => 'text',
                'label' => __('Catering Item 3 Title'),
                'default' => 'Conferences & Coffee Breaks',
            ],
            [
                'name' => 'catering_item3_desc',
                'type' => 'textarea',
                'label' => __('Catering Item 3 Description'),
                'default' => 'A premium selection of fine French pastries, signature desserts, and artisanal coffee to keep your partners energized.',
            ],

            [
                'name' => 'cta_title',
                'type' => 'text',
                'label' => __('CTA Title'),
                'default' => 'Get in Touch',
            ],
            [
                'name' => 'cta_body',
                'type' => 'textarea',
                'label' => __('CTA Body'),
                'default' => 'We are ready to welcome your ideas and discuss how we can support your business, tourist groups, or next event. For detailed information regarding our corporate rates, partnership terms, and tailored menu options, please contact our management team directly.',
            ],
            [
                'name' => 'cta_button_text',
                'type' => 'text',
                'label' => __('CTA Button Text'),
                'default' => 'Contact Us',
            ],
            [
                'name' => 'cta_button_url',
                'type' => 'text',
                'label' => __('CTA Button URL'),
                'default' => '/contact',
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
                'default' => '#b05c3a',
            ],
            [
                'name' => 'card_bg',
                'type' => 'text',
                'label' => __('Card Background'),
                'default' => '#f5ede0',
            ],
            [
                'name' => 'card_border',
                'type' => 'text',
                'label' => __('Card Border'),
                'default' => '#e8dcc4',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-partnerships', compact('settings'))->render();
    }
}