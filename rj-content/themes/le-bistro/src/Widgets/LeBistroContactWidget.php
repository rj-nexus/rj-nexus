<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroContactWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-contact';
    }

    public function name(): string
    {
        return __('Le Bistro Contact');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A contact section with a large script heading, intro text, and three illustrated cards for address, opening hours, and global contact channels.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'script_title',
                'type' => 'text',
                'label' => __('Script Heading (background)'),
                'default' => 'Contact Us',
            ],
            [
                'name' => 'label',
                'type' => 'text',
                'label' => __('Section Label'),
                'default' => 'CONTACT US',
            ],
            [
                'name' => 'intro_text',
                'type' => 'textarea',
                'label' => __('Intro Text'),
                'default' => 'We await you in a place where French elegance meets flawless taste. Contact us for any inquiries or reservations.',
            ],

            [
                'name' => 'card1_title',
                'type' => 'text',
                'label' => __('Card 1 Title'),
                'default' => 'OUR ADDRESS',
            ],
            [
                'name' => 'card1_body',
                'type' => 'textarea',
                'label' => __('Card 1 Address'),
                'default' => "16 Asaf Zeynalli St.\nKichik Qala, Baku 1000\nAzerbaijan",
            ],
            [
                'name' => 'card1_link_text',
                'type' => 'text',
                'label' => __('Card 1 Link Text'),
                'default' => 'View on Map',
            ],
            [
                'name' => 'card1_link_url',
                'type' => 'text',
                'label' => __('Card 1 Map URL'),
                'default' => 'https://maps.google.com/?q=16+Asaf+Zeynalli+St,+Baku,+Azerbaijan',
            ],

            [
                'name' => 'card2_title',
                'type' => 'text',
                'label' => __('Card 2 Title'),
                'default' => 'OPENING HOURS',
            ],
            [
                'name' => 'card2_body',
                'type' => 'textarea',
                'label' => __('Card 2 Description'),
                'default' => "We are at your service 7 days a week.\nOur doors are always open for you.",
            ],
            [
                'name' => 'card2_hours',
                'type' => 'text',
                'label' => __('Card 2 Hours'),
                'default' => '09:00 – Untill the last order',
            ],

            [
                'name' => 'card3_title',
                'type' => 'text',
                'label' => __('Card 3 Title'),
                'default' => 'CONTACT & RESERVATION',
            ],
            [
                'name' => 'card3_phones',
                'type' => 'textarea',
                'label' => __('Card 3 Phones (one per line)'),
                'default' => "+994 (12) 492 36 10\n+994 (50) 266 26 68",
            ],
            [
                'name' => 'card3_email',
                'type' => 'text',
                'label' => __('Card 3 Email'),
                'default' => 'info@mercibaku.az',
            ],
            [
                'name' => 'card3_whatsapp_url',
                'type' => 'text',
                'label' => __('WhatsApp URL'),
                'default' => 'https://wa.me/994502662668',
            ],
            [
                'name' => 'card3_telegram_url',
                'type' => 'text',
                'label' => __('Telegram URL'),
                'default' => '',
            ],
            [
                'name' => 'card3_wechat_url',
                'type' => 'text',
                'label' => __('WeChat URL'),
                'default' => '',
            ],
            [
                'name' => 'card3_viber_url',
                'type' => 'text',
                'label' => __('Viber URL'),
                'default' => '',
            ],
            [
                'name' => 'card3_signal_url',
                'type' => 'text',
                'label' => __('Signal URL'),
                'default' => '',
            ],
            [
                'name' => 'card3_messenger_url',
                'type' => 'text',
                'label' => __('Messenger URL'),
                'default' => '',
            ],

            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#faf6f0',
            ],
            [
                'name' => 'script_color',
                'type' => 'text',
                'label' => __('Script Heading Color'),
                'default' => '#e8d5c4',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Text Color'),
                'default' => '#2d2418',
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
                'default' => '#fffdf7',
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
        return view('le-bistro::widgets.le-bistro-contact', compact('settings'))->render();
    }
}