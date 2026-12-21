<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroStoryWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-story';
    }

    public function name(): string
    {
        return __('Le Bistro Story');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A cinematic scroll-reveal story section where words appear as you scroll, with inline images between phrases.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'location_text',
                'type' => 'text',
                'label' => __('Location Tag (Top)'),
                'default' => '[ PRINSENGRACHT 158 · JORDAAN ]',
            ],
            [
                'name' => 'quote_open',
                'type' => 'text',
                'label' => __('Opening Quote Mark'),
                'default' => '"',
            ],
            [
                'name' => 'phrase_1_text',
                'type' => 'text',
                'label' => __('Phrase 1 Text'),
                'default' => 'We wanted a room that hums with life',
            ],
            [
                'name' => 'phrase_1_image',
                'type' => 'text',
                'label' => __('Phrase 1 Inline Image URL (Optional)'),
                'default' => '',
            ],
            [
                'name' => 'phrase_1_image_alt',
                'type' => 'text',
                'label' => __('Phrase 1 Image Alt Text'),
                'default' => '',
            ],
            [
                'name' => 'phrase_2_text',
                'type' => 'text',
                'label' => __('Phrase 2 Text'),
                'default' => 'where strangers end up sharing',
            ],
            [
                'name' => 'phrase_2_image',
                'type' => 'text',
                'label' => __('Phrase 2 Inline Image URL (Optional)'),
                'default' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797819808/story1.webp',
            ],
            [
                'name' => 'phrase_2_image_alt',
                'type' => 'text',
                'label' => __('Phrase 2 Image Alt Text'),
                'default' => 'Guests sharing a table',
            ],
            [
                'name' => 'phrase_3_text',
                'type' => 'text',
                'label' => __('Phrase 3 Text'),
                'default' => 'a table',
            ],
            [
                'name' => 'phrase_3_image',
                'type' => 'text',
                'label' => __('Phrase 3 Inline Image URL (Optional)'),
                'default' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797819810/story2.webp',
            ],
            [
                'name' => 'phrase_3_image_alt',
                'type' => 'text',
                'label' => __('Phrase 3 Image Alt Text'),
                'default' => 'Friends laughing together',
            ],
            [
                'name' => 'phrase_4_text',
                'type' => 'text',
                'label' => __('Phrase 4 Text'),
                'default' => 'and every night ends with',
            ],
            [
                'name' => 'phrase_4_image',
                'type' => 'text',
                'label' => __('Phrase 4 Inline Image URL (Optional)'),
                'default' => '',
            ],
            [
                'name' => 'phrase_4_image_alt',
                'type' => 'text',
                'label' => __('Phrase 4 Image Alt Text'),
                'default' => '',
            ],
            [
                'name' => 'phrase_5_text',
                'type' => 'text',
                'label' => __('Phrase 5 Text'),
                'default' => 'a toast',
            ],
            [
                'name' => 'phrase_5_image',
                'type' => 'text',
                'label' => __('Phrase 5 Inline Image URL (Optional)'),
                'default' => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797819812/story3.webp',
            ],
            [
                'name' => 'phrase_5_image_alt',
                'type' => 'text',
                'label' => __('Phrase 5 Image Alt Text'),
                'default' => 'A golden toast',
            ],
            [
                'name' => 'phrase_6_text',
                'type' => 'text',
                'label' => __('Phrase 6 Text'),
                'default' => 'to whoever\'s still here.',
            ],
            [
                'name' => 'quote_close',
                'type' => 'text',
                'label' => __('Closing Quote Mark'),
                'default' => '"',
            ],
            [
                'name' => 'attribution',
                'type' => 'text',
                'label' => __('Attribution (Bottom)'),
                'default' => 'THE OWNER, CAFÉ TROEBEL',
            ],
            [
                'name' => 'cta_text',
                'type' => 'text',
                'label' => __('CTA Button Text (Optional)'),
                'default' => 'Play the bar',
            ],
            [
                'name' => 'cta_url',
                'type' => 'text',
                'label' => __('CTA Button URL'),
                'default' => '#',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-story', compact('settings'))->render();
    }
}