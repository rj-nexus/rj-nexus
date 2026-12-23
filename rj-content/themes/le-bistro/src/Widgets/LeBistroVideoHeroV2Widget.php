<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroVideoHeroV2Widget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-video-hero-v2';
    }

    public function name(): string
    {
        return __('Le Bistro Video Hero V2');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M10 9l5 3-5 3V9z"/><circle cx="18" cy="7" r="1.5"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('Video hero card (V2) — upload or link a video (Vimeo/YouTube/direct), with a poster fallback and a slow center-out reveal.');
    }

    public function fullDefaults(): array
    {
        return [
            'badge_text'       => 'GUESTS',
            'title'            => 'Nos Amis',
            'video_file'       => '',
            'video_url'        => 'https://vimeo.com/1257491901?fl=pl&fe=sh',
            'poster_image'     => '',
            'overlay_opacity'  => 35,
            'text_color'       => '#ffffff',
            'badge_bg'         => '#f0e4c8',
            'badge_text_color' => '#2d2418',
            'aspect_ratio'     => '21/9',
            'radius'           => 24,
            'reveal_duration'  => 1.4,
            'link_url'         => '',
            'bg_color'         => '#faf6f0',
        ];
    }

    public function schema(): array
    {
        return [
            ['name' => 'badge_text', 'type' => 'text', 'label' => __('Badge Text'), 'default' => 'GUESTS'],
            ['name' => 'title', 'type' => 'textarea', 'label' => __('Title (one line per row)'), 'default' => 'Nos Amis'],
            ['name' => 'video_file', 'type' => 'media', 'label' => __('Upload Video (mp4/webm)'), 'default' => '', 'help' => __('Highest priority. If set, this plays instead of the link.')],
            ['name' => 'video_url', 'type' => 'text', 'label' => __('Video Link (Vimeo / YouTube / direct)'), 'default' => 'https://vimeo.com/1257491901?fl=pl&fe=sh', 'help' => __('Used only when no file is uploaded.')],
            ['name' => 'poster_image', 'type' => 'media', 'label' => __('Poster / Fallback Image'), 'default' => '', 'help' => __('Shown behind the video and while it loads.')],
            ['name' => 'overlay_opacity', 'type' => 'number', 'label' => __('Dark Overlay (%)'), 'default' => 35, 'min' => 0, 'max' => 80],
            ['name' => 'text_color', 'type' => 'text', 'label' => __('Title Color'), 'default' => '#ffffff'],
            ['name' => 'badge_bg', 'type' => 'text', 'label' => __('Badge Background'), 'default' => '#f0e4c8'],
            ['name' => 'badge_text_color', 'type' => 'text', 'label' => __('Badge Text Color'), 'default' => '#2d2418'],
            ['name' => 'aspect_ratio', 'type' => 'select', 'label' => __('Card Ratio'), 'default' => '21/9', 'options' => ['21/9' => '21:9 Cinematic', '16/9' => '16:9 Wide', '4/3' => '4:3', '3/2' => '3:2', '1/1' => '1:1 Square']],
            ['name' => 'radius', 'type' => 'number', 'label' => __('Corner Radius (px)'), 'default' => 24, 'min' => 0, 'max' => 80],
            ['name' => 'reveal_duration', 'type' => 'number', 'label' => __('Reveal Duration (s)'), 'default' => 1.4, 'min' => 0.4, 'max' => 4, 'step' => 0.1],
            ['name' => 'link_url', 'type' => 'text', 'label' => __('Card Link (optional)'), 'default' => '', 'help' => __('If set, an "Explore" link appears bottom-right.')],
            ['name' => 'bg_color', 'type' => 'text', 'label' => __('Section Background'), 'default' => '#faf6f0'],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-video-hero-v2', compact('settings'))->render();
    }
}