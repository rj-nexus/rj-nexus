<?php

namespace XxxVerse\Widgets;

use App\Widgets\BaseWidget;

class XxxVerseVideoSectorWidget extends BaseWidget
{
    public function id(): string
    {
        return 'xxx-verse-video-sector';
    }

    public function name(): string
    {
        return __('XXX Verse Video Sector');
    }

    public function category(): string
    {
        return 'xxx-verse';
    }

    public function description(): string
    {
        return __('Fullscreen video section with 4 scroll-triggered lyric lines.');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>';
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'video_source',
                'type' => 'select',
                'label' => __('Video Source'),
                'options' => ['vimeo' => __('Vimeo Link'), 'upload' => __('Upload File')],
                'default' => 'vimeo',
            ],
            [
                'name' => 'video_vimeo_url',
                'type' => 'text',
                'label' => __('Vimeo URL'),
                'default' => 'https://vimeo.com/1258685845',
            ],
            [
                'name' => 'video_file',
                'type' => 'media',
                'label' => __('Video File'),
                'default' => '',
            ],
            [
                'name' => 'line_1',
                'type' => 'text',
                'label' => __('Line 1'),
                'default' => 'Dedilər "Şəm tək əri"',
            ],
            [
                'name' => 'line_2',
                'type' => 'text',
                'label' => __('Line 2'),
                'default' => 'Dedim "Ol atəş-fəna"',
            ],
            [
                'name' => 'line_3',
                'type' => 'text',
                'label' => __('Line 3'),
                'default' => 'Axdım gözdən zərif',
            ],
            [
                'name' => 'line_4',
                'type' => 'text',
                'label' => __('Line 4'),
                'default' => 'Tellər daranan yana',
            ],
            [
                'name' => 'cta_text',
                'type' => 'text',
                'label' => __('CTA Text (shown with last line)'),
                'default' => '',
            ],
            [
                'name' => 'cta_url',
                'type' => 'text',
                'label' => __('CTA URL'),
                'default' => '/music',
            ],
            [
                'name' => 'show_wave',
                'type' => 'toggle',
                'label' => __('Show Wave'),
                'default' => false,
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('xxx-verse::widgets.xxx-verse-video-sector', compact('settings'))->render();
    }
}