<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroBookWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-book';
    }

    public function name(): string
    {
        return __('Le Bistro Book a Table');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A reservation hero header with a live booking board on the left and interactive table booking options with call, WhatsApp, and message channels on the right.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'show_hero',
                'type' => 'toggle',
                'label' => __('Show Hero Header'),
                'default' => true,
            ],
            [
                'name' => 'script_title',
                'type' => 'text',
                'label' => __('Script Heading'),
                'default' => 'Book a Table',
            ],
            [
                'name' => 'left_heading',
                'type' => 'textarea',
                'label' => __('Left Heading (bold italic)'),
                'default' => "Reserve your table\nat the door of\nIcherisheher",
                'help' => __('Each line renders on its own row.'),
            ],
            [
                'name' => 'right_intro',
                'type' => 'textarea',
                'label' => __('Right Paragraph'),
                'default' => "Whether it is a quiet breakfast or a warm evening dinner, reserve your spot in the heart of Icherisheher. Choose your date, time and table area below.",
            ],
            [
                'name' => 'sketch_color',
                'type' => 'text',
                'label' => __('Background Sketch Color'),
                'default' => '#e8d5c4',
            ],
            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#faf6f0',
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
            [
                'name' => 'show_live_board',
                'type' => 'toggle',
                'label' => __('Show Live Reservation Board'),
                'default' => true,
            ],
            [
                'name' => 'live_title',
                'type' => 'text',
                'label' => __('Live Board Title'),
                'default' => 'Live Reservations',
            ],
            [
                'name' => 'live_subtitle',
                'type' => 'text',
                'label' => __('Live Board Subtitle'),
                'default' => 'Today’s table availability',
            ],
            [
                'name' => 'live_slots',
                'type' => 'textarea',
                'label' => __('Live Board Slots (time|status per line)'),
                'default' => "12:00|Tables available\n14:00|Almost full\n18:00|2 tables left\n19:00|Last tables\n20:00|Available",
                'help' => __('Format: HH:MM|Status text. Each line is one slot.'),
            ],
            [
                'name' => 'phone_number',
                'type' => 'text',
                'label' => __('Phone Number'),
                'default' => '+994 12 000 00 00',
            ],
            [
                'name' => 'whatsapp_number',
                'type' => 'text',
                'label' => __('WhatsApp Number'),
                'default' => '+994 50 000 00 00',
            ],
            [
                'name' => 'email_address',
                'type' => 'text',
                'label' => __('Email Address'),
                'default' => 'reservation@example.com',
            ],
            [
                'name' => 'times',
                'type' => 'textarea',
                'label' => __('Available Time Slots (comma separated)'),
                'default' => '09:00, 10:00, 11:00, 12:00, 13:00, 14:00, 18:00, 19:00, 20:00, 21:00',
            ],
            [
                'name' => 'zones',
                'type' => 'textarea',
                'label' => __('Table Zones (one per line)'),
                'default' => "Main Hall\nTerrace\nWindow Table\nPrivate Corner",
            ],
            [
                'name' => 'max_guests',
                'type' => 'text',
                'label' => __('Max Guests'),
                'default' => '10',
            ],
        ];
    }

    public function render(array $settings): string
    {
        $times = array_values(array_filter(array_map('trim', explode(',', (string) ($settings['times'] ?? '09:00, 10:00, 11:00, 12:00, 13:00, 14:00, 18:00, 19:00, 20:00, 21:00')))));

        $zones = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($settings['zones'] ?? "Main Hall\nTerrace\nWindow Table\nPrivate Corner")))));

        $liveSlots = [];
        $rawSlots = preg_split('/\r\n|\r|\n/', (string) ($settings['live_slots'] ?? "12:00|Tables available\n14:00|Almost full\n18:00|2 tables left\n19:00|Last tables\n20:00|Available"));
        foreach ($rawSlots as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = explode('|', $line, 2);
            $liveSlots[] = [
                'time' => trim($parts[0]),
                'status' => trim($parts[1] ?? ''),
            ];
        }

        $maxGuests = max(1, (int) ($settings['max_guests'] ?? 10));
        $phone = (string) ($settings['phone_number'] ?? '+994 12 000 00 00');
        $phoneClean = preg_replace('/[^0-9+]/', '', $phone);
        $whatsappClean = preg_replace('/[^0-9]/', '', (string) ($settings['whatsapp_number'] ?? '+994 50 000 00 00'));
        $email = (string) ($settings['email_address'] ?? 'reservation@example.com');

        return view('le-bistro::widgets.le-bistro-book', compact(
            'settings',
            'times',
            'zones',
            'liveSlots',
            'maxGuests',
            'phone',
            'phoneClean',
            'whatsappClean',
            'email'
        ))->render();
    }
}