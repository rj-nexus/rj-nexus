<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroOurStoryWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-our-story';
    }

    public function name(): string
    {
        return __('Le Bistro Our Story');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('An "Our Story" section with an animated page-turning book on the left and a scroll-revealed narrative text on the right.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'title',
                'type' => 'text',
                'label' => __('Title'),
                'default' => 'OUR STORY',
            ],
            [
                'name' => 'intro_text',
                'type' => 'textarea',
                'label' => __('Intro Text'),
                'default' => "For centuries, the ancient walled fortress of Baku's Old City was defined by its rugged, sand-colored limestone, historic minarets, and the echoes of the Silk Road. It was a beautiful, static monument to history — waiting for a modern heartbeat.",
            ],
            [
                'name' => 'reveal_text',
                'type' => 'textarea',
                'label' => __('Reveal Text'),
                'default' => "On September 11, 2012,\nthat heartbeat arrived.\nA new concept bloomed amidst these medieval stones:\nMerci Baku.\n\nConceived as a living, breathing fusion of East and West, Merci Baku brought the lush, romantic floral elegance of a Parisian bistro directly into the ancient heart of Azerbaijan.",
                'help' => __('Revealed word by word as the user scrolls. Use line breaks freely.'),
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
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-our-story', compact('settings'))->render();
    }
}