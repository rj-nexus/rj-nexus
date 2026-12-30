<?php

namespace XxxVerse\Widgets;

use App\Widgets\BaseWidget;

class XxxVerseHeroWidget extends BaseWidget
{
    public function id(): string
    {
        return 'xxx-verse-hero';
    }

    public function name(): string
    {
        return __('XXX Verse Hero');
    }

    public function category(): string
    {
        return 'xxx-verse';
    }

    public function description(): string
    {
        return __('Hero section with animated text on the left, PNG image on the right, and a moving rainbow wave at the bottom.');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'badge_text',
                'type' => 'text',
                'label' => __('Badge Text'),
                'default' => 'AZERBAIJANI RAP ARTIST',
            ],
            [
                'name' => 'heading',
                'type' => 'textarea',
                'label' => __('Heading (multi-line)'),
                'default' => "XPERT\nVERSE",
            ],
            [
                'name' => 'subtitle',
                'type' => 'textarea',
                'label' => __('Subtitle'),
                'default' => 'Raw bars, real stories. Made in Baku, heard everywhere.',
            ],
            [
                'name' => 'cta_text',
                'type' => 'text',
                'label' => __('CTA Text'),
                'default' => 'LISTEN NOW',
            ],
            [
                'name' => 'cta_url',
                'type' => 'text',
                'label' => __('CTA URL'),
                'default' => '/music',
            ],
            [
                'name' => 'image',
                'type' => 'media',
                'label' => __('Hero Image (transparent PNG)'),
                'default' => '',
            ],
            [
                'name' => 'show_wave',
                'type' => 'toggle',
                'label' => __('Show Animated Wave'),
                'default' => true,
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('xxx-verse::widgets.xxx-verse-hero', compact('settings'))->render();
    }
}