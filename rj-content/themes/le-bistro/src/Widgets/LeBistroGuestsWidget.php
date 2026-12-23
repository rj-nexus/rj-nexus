<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroGuestsWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-guests';
    }

    public function name(): string
    {
        return __('Le Bistro Our Guests');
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
        return __('An "Our Guests" section with a ghost heading, a handwritten sign-off, intro text and three staggered testimonial cards.');
    }

    public function fullDefaults(): array
    {
        return [
            'ghost_title'   => 'GUESTS',
            'script_title'  => 'Nos Amis',
            'left_heading'  => 'Every table has a story, every guest a favorite corner... a place they return to, again and again.',
            'right_intro'   => 'From regulars who have been sharing coffee with us since day one, to travelers who stumbled in from the rain and never left — our guests are the heart of Le Bistro. They bring their own traditions, their laughter, their slow Sunday mornings.',
            'emphasis'      => 'Some come for the food. They stay for the feeling.',
            'sub_text'      => 'Here are a few voices from our family — the ones who make every day worth opening the doors for.',
            'cta_label'     => 'Join our table',
            'cta_url'       => '/reservation',

            'card1_name'    => 'Camille D.',
            'card1_role'    => 'Regular since 2019',
            'card1_quote'   => 'The flat white is perfect, but it is the morning light through those windows that keeps me coming back. This place feels like a second home.',
            'card1_meta'    => '☕ Every Tuesday, 8:30am',

            'card2_name'    => 'Marcus & Léa',
            'card2_role'    => 'Anniversary guests',
            'card2_quote'   => 'We celebrated our fifth here, and the chef wrote our names on the menu card. Small things, but they stay with you forever. Merci, Le Bistro.',
            'card2_meta'    => '🍷 Wine & cheese night',

            'card3_name'    => 'Yuki T.',
            'card3_role'    => 'Traveler from Tokyo',
            'card3_quote'   => 'I was only in Annecy for two days. I came back three times. The brunch is legendary, and the people are warmer than the sun on the terrace.',
            'card3_meta'    => '🥐 Brunch, 9am – 2pm',

            'bg_color'      => '#faf6f0',
            'ghost_color'   => '#e8d5c4',
            'script_color'  => '#b05c3a',
            'text_color'    => '#2d2418',
            'accent_color'  => '#8b2635',
            'card_bg'       => '#f5ede0',
            'card_border'   => '#e8dcc4',
            'reveal_speed'  => 0.7,
        ];
    }

    public function schema(): array
    {
        return [
            ['name' => 'ghost_title', 'type' => 'text', 'label' => __('Ghost Heading (big, faded)'), 'default' => 'GUESTS'],
            ['name' => 'script_title', 'type' => 'text', 'label' => __('Handwritten Sign-off'), 'default' => 'Nos Amis', 'help' => __('Types itself in when the section scrolls into view.')],
            ['name' => 'left_heading', 'type' => 'textarea', 'label' => __('Left Heading (italic)'), 'default' => 'Every table has a story, every guest a favorite corner... a place they return to, again and again.'],
            ['name' => 'right_intro', 'type' => 'textarea', 'label' => __('Right Intro Text'), 'default' => 'From regulars who have been sharing coffee with us since day one, to travelers who stumbled in from the rain and never left — our guests are the heart of Le Bistro. They bring their own traditions, their laughter, their slow Sunday mornings.'],
            ['name' => 'emphasis', 'type' => 'text', 'label' => __('Emphasis Line (bold italic)'), 'default' => 'Some come for the food. They stay for the feeling.'],
            ['name' => 'sub_text', 'type' => 'textarea', 'label' => __('Sub Text'), 'default' => 'Here are a few voices from our family — the ones who make every day worth opening the doors for.'],

            ['name' => 'card1_name', 'type' => 'text', 'label' => __('Card 1 — Name'), 'default' => 'Camille D.'],
            ['name' => 'card1_role', 'type' => 'text', 'label' => __('Card 1 — Role'), 'default' => 'Regular since 2019'],
            ['name' => 'card1_quote', 'type' => 'textarea', 'label' => __('Card 1 — Quote'), 'default' => 'The flat white is perfect, but it is the morning light through those windows that keeps me coming back. This place feels like a second home.'],
            ['name' => 'card1_meta', 'type' => 'text', 'label' => __('Card 1 — Meta (emoji ok)'), 'default' => '☕ Every Tuesday, 8:30am'],

            ['name' => 'card2_name', 'type' => 'text', 'label' => __('Card 2 — Name'), 'default' => 'Marcus & Léa'],
            ['name' => 'card2_role', 'type' => 'text', 'label' => __('Card 2 — Role'), 'default' => 'Anniversary guests'],
            ['name' => 'card2_quote', 'type' => 'textarea', 'label' => __('Card 2 — Quote'), 'default' => 'We celebrated our fifth here, and the chef wrote our names on the menu card. Small things, but they stay with you forever. Merci, Le Bistro.'],
            ['name' => 'card2_meta', 'type' => 'text', 'label' => __('Card 2 — Meta (emoji ok)'), 'default' => '🍷 Wine & cheese night'],

            ['name' => 'card3_name', 'type' => 'text', 'label' => __('Card 3 — Name'), 'default' => 'Yuki T.'],
            ['name' => 'card3_role', 'type' => 'text', 'label' => __('Card 3 — Role'), 'default' => 'Traveler from Tokyo'],
            ['name' => 'card3_quote', 'type' => 'textarea', 'label' => __('Card 3 — Quote'), 'default' => 'I was only in Annecy for two days. I came back three times. The brunch is legendary, and the people are warmer than the sun on the terrace.'],
            ['name' => 'card3_meta', 'type' => 'text', 'label' => __('Card 3 — Meta (emoji ok)'), 'default' => '🥐 Brunch, 9am – 2pm'],

            ['name' => 'cta_label', 'type' => 'text', 'label' => __('CTA Label'), 'default' => 'Join our table'],
            ['name' => 'cta_url', 'type' => 'text', 'label' => __('CTA URL'), 'default' => '/reservation'],

            ['name' => 'bg_color', 'type' => 'text', 'label' => __('Background Color'), 'default' => '#faf6f0'],
            ['name' => 'ghost_color', 'type' => 'text', 'label' => __('Ghost Heading Color'), 'default' => '#e8d5c4'],
            ['name' => 'script_color', 'type' => 'text', 'label' => __('Sign-off Color'), 'default' => '#b05c3a'],
            ['name' => 'text_color', 'type' => 'text', 'label' => __('Text Color'), 'default' => '#2d2418'],
            ['name' => 'accent_color', 'type' => 'text', 'label' => __('Accent Color (emphasis, hover)'), 'default' => '#8b2635'],
            ['name' => 'card_bg', 'type' => 'text', 'label' => __('Card Background'), 'default' => '#f5ede0'],
            ['name' => 'card_border', 'type' => 'text', 'label' => __('Card Border'), 'default' => '#e8dcc4'],
            ['name' => 'reveal_speed', 'type' => 'number', 'label' => __('Reveal Speed (s)'), 'default' => 0.7, 'min' => 0.2, 'max' => 2, 'step' => 0.1],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-guests', compact('settings'))->render();
    }
}