<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroVideoCoverWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-video-cover';
    }

    public function name(): string
    {
        return __('Le Bistro Fullscreen Video');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A fullscreen-style video cover block without text. Supports YouTube, Vimeo, Dailymotion, Wistia, local video files, or any custom embed, with an optional poster image.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'source_type',
                'type' => 'select',
                'label' => __('Video Source'),
                'default' => 'youtube',
                'options' => [
                    'youtube' => 'YouTube',
                    'vimeo' => 'Vimeo',
                    'dailymotion' => 'Dailymotion',
                    'wistia' => 'Wistia',
                    'file' => __('Video File'),
                    'embed' => __('Custom Embed / URL'),
                ],
            ],
            [
                'name' => 'video_url',
                'type' => 'textarea',
                'label' => __('Video URL or Embed Code'),
                'default' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'help' => __('Paste the video URL or the full iframe code. Ignored when source is Video File.'),
            ],
            [
                'name' => 'video_file',
                'type' => 'media',
                'label' => __('Video File (MP4/WebM)'),
                'default' => '',
                'help' => __('Used when source is Video File.'),
            ],
            [
                'name' => 'poster_image',
                'type' => 'media',
                'label' => __('Poster / Cover Image'),
                'default' => '',
                'help' => __('Optional. If empty, YouTube/Vimeo thumbnail is used automatically when available.'),
            ],
            [
                'name' => 'height',
                'type' => 'range',
                'label' => __('Height (vh)'),
                'default' => 100,
                'min' => 40,
                'max' => 100,
                'step' => 5,
                'help' => __('100 = full viewport height.'),
            ],
            [
                'name' => 'autoplay',
                'type' => 'toggle',
                'label' => __('Autoplay'),
                'default' => false,
            ],
            [
                'name' => 'muted',
                'type' => 'toggle',
                'label' => __('Muted'),
                'default' => true,
            ],
            [
                'name' => 'loop',
                'type' => 'toggle',
                'label' => __('Loop'),
                'default' => false,
            ],
            [
                'name' => 'controls',
                'type' => 'toggle',
                'label' => __('Show Player Controls'),
                'default' => true,
            ],
            [
                'name' => 'show_play_btn',
                'type' => 'toggle',
                'label' => __('Show Play Button on Poster'),
                'default' => true,
            ],
            [
                'name' => 'overlay_darkness',
                'type' => 'range',
                'label' => __('Poster Overlay Darkness (%)'),
                'default' => 25,
                'min' => 0,
                'max' => 80,
                'step' => 5,
            ],
            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#0f0d0a',
            ],
            [
                'name' => 'accent_color',
                'type' => 'text',
                'label' => __('Accent Color'),
                'default' => '#c9a961',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-video-cover', compact('settings'))->render();
    }
}