<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroFooterV2Widget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-footer-v2';
    }

    public function name(): string
    {
        return __('Le Bistro Footer (Variant 2)');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('Editorial footer with a handwritten sign-off that types itself in, three info columns and a dark bottom bar.');
    }

    public function fullDefaults(): array
    {
        return [
            'script_text'        => 'À bientôt !',
            'script_color'       => '#e8d5c4',
            'col1_title'         => 'Le Bistro Paris',
            'col1_line1'         => '12 Rue de la Gastronomie',
            'col1_line2'         => '75008 Paris, France',
            'col1_phone'         => '+33(0)1 42 65 89 00',
            'col1_phone_url'     => 'tel:+33142658900',
            'social_instagram'   => 'https://instagram.com/lebistro',
            'social_facebook'    => 'https://facebook.com/lebistro',
            'social_tiktok'      => 'https://tiktok.com/@lebistro',
            'col2_title'         => 'Café et Pâtisseries',
            'col2_line1'         => 'Monday to Saturday',
            'col2_value1'        => '8:30am – 6:00pm',
            'col2_line2'         => 'Sunday and public holidays',
            'col2_value2'        => '8:30am – 2:00pm',
            'col3_title'         => 'Brunch',
            'col3_line1'         => 'All day',
            'col3_value1'        => '9:00am – 2:00pm',
            'btn1_label'         => 'Reserve',
            'btn1_url'           => '/reservation',
            'btn2_label'         => 'Gifting',
            'btn2_url'           => '/gift-cards',
            'bottom_copyright'   => '',
            'bottom_link1_label' => 'Join us',
            'bottom_link1_url'   => '/careers',
            'bottom_link2_label' => 'Contact us',
            'bottom_link2_url'   => '/contact',
            'bottom_link3_label' => 'Legals',
            'bottom_link3_url'   => '/legal',
            'bottom_credit'      => 'Crafted with love in Paris',
            'bg_color'           => '#faf6f0',
            'text_color'         => '#2d2418',
            'accent_color'       => '#b05c3a',
            'bar_color'          => '#2d2418',
            'bar_text_color'     => '#f5ede0',
        ];
    }

    public function schema(): array
    {
        return [
            ['name' => 'script_text', 'type' => 'text', 'label' => __('Sign-off Text (handwritten)'), 'default' => 'À bientôt !', 'help' => __('Types itself in slowly when the footer scrolls into view.')],
            ['name' => 'script_color', 'type' => 'text', 'label' => __('Sign-off Color'), 'default' => '#e8d5c4'],
            ['name' => 'col1_title', 'type' => 'text', 'label' => __('Column 1 — Title'), 'default' => 'Le Bistro Paris'],
            ['name' => 'col1_line1', 'type' => 'text', 'label' => __('Column 1 — Address Line 1'), 'default' => '12 Rue de la Gastronomie'],
            ['name' => 'col1_line2', 'type' => 'text', 'label' => __('Column 1 — Address Line 2'), 'default' => '75008 Paris, France'],
            ['name' => 'col1_phone', 'type' => 'text', 'label' => __('Column 1 — Phone (display)'), 'default' => '+33(0)1 42 65 89 00'],
            ['name' => 'col1_phone_url', 'type' => 'text', 'label' => __('Column 1 — Phone (link)'), 'default' => 'tel:+33142658900'],
            ['name' => 'social_instagram', 'type' => 'url', 'label' => __('Instagram URL'), 'default' => ''],
            ['name' => 'social_facebook', 'type' => 'url', 'label' => __('Facebook URL'), 'default' => ''],
            ['name' => 'social_tiktok', 'type' => 'url', 'label' => __('TikTok URL'), 'default' => ''],
            ['name' => 'col2_title', 'type' => 'text', 'label' => __('Column 2 — Title'), 'default' => 'Café et Pâtisseries'],
            ['name' => 'col2_line1', 'type' => 'text', 'label' => __('Column 2 — Row 1 Label'), 'default' => 'Monday to Saturday'],
            ['name' => 'col2_value1', 'type' => 'text', 'label' => __('Column 2 — Row 1 Hours'), 'default' => '8:30am – 6:00pm'],
            ['name' => 'col2_line2', 'type' => 'text', 'label' => __('Column 2 — Row 2 Label'), 'default' => 'Sunday and public holidays'],
            ['name' => 'col2_value2', 'type' => 'text', 'label' => __('Column 2 — Row 2 Hours'), 'default' => '8:30am – 2:00pm'],
            ['name' => 'col3_title', 'type' => 'text', 'label' => __('Column 3 — Title'), 'default' => 'Brunch'],
            ['name' => 'col3_line1', 'type' => 'text', 'label' => __('Column 3 — Row 1 Label'), 'default' => 'All day'],
            ['name' => 'col3_value1', 'type' => 'text', 'label' => __('Column 3 — Row 1 Hours'), 'default' => '9:00am – 2:00pm'],
            ['name' => 'btn1_label', 'type' => 'text', 'label' => __('Button 1 — Label'), 'default' => 'Reserve'],
            ['name' => 'btn1_url', 'type' => 'text', 'label' => __('Button 1 — URL'), 'default' => '/reservation'],
            ['name' => 'btn2_label', 'type' => 'text', 'label' => __('Button 2 — Label'), 'default' => 'Gifting'],
            ['name' => 'btn2_url', 'type' => 'text', 'label' => __('Button 2 — URL'), 'default' => '/gift-cards'],
            ['name' => 'bottom_copyright', 'type' => 'text', 'label' => __('Bottom Bar — Copyright'), 'default' => '', 'help' => __('Leave empty to auto-generate.')],
            ['name' => 'bottom_link1_label', 'type' => 'text', 'label' => __('Bottom Link 1 — Label'), 'default' => 'Join us'],
            ['name' => 'bottom_link1_url', 'type' => 'text', 'label' => __('Bottom Link 1 — URL'), 'default' => '/careers'],
            ['name' => 'bottom_link2_label', 'type' => 'text', 'label' => __('Bottom Link 2 — Label'), 'default' => 'Contact us'],
            ['name' => 'bottom_link2_url', 'type' => 'text', 'label' => __('Bottom Link 2 — URL'), 'default' => '/contact'],
            ['name' => 'bottom_link3_label', 'type' => 'text', 'label' => __('Bottom Link 3 — Label'), 'default' => 'Legals'],
            ['name' => 'bottom_link3_url', 'type' => 'text', 'label' => __('Bottom Link 3 — URL'), 'default' => '/legal'],
            ['name' => 'bottom_credit', 'type' => 'text', 'label' => __('Bottom Bar — Right Credit'), 'default' => 'Crafted with love in Paris'],
            ['name' => 'bg_color', 'type' => 'text', 'label' => __('Background Color'), 'default' => '#faf6f0'],
            ['name' => 'text_color', 'type' => 'text', 'label' => __('Text Color'), 'default' => '#2d2418'],
            ['name' => 'accent_color', 'type' => 'text', 'label' => __('Accent Color (buttons, rule)'), 'default' => '#b05c3a'],
            ['name' => 'bar_color', 'type' => 'text', 'label' => __('Bottom Bar Background'), 'default' => '#2d2418'],
            ['name' => 'bar_text_color', 'type' => 'text', 'label' => __('Bottom Bar Text Color'), 'default' => '#f5ede0'],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-footer-v2', compact('settings'))->render();
    }
}