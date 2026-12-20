@extends('le-bistro::layout')

@push('styles')
    <style>
        .rj-frontend-main {
            position: relative;
            isolation: isolate;
            min-height: 100vh;
        }

        .rj-bg-video {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100vh;
            z-index: 0; pointer-events: none;
        }
        .rj-bg-video-inner {
            position: absolute; inset: 0;
            width: 100%; height: 100%;
            overflow: hidden;
        }
        .rj-bg-video-inner video {
            position: absolute; inset: 0;
            width: 100%; height: 100%;
            object-fit: cover; object-position: center center;
            filter: grayscale(0.2) brightness(0.9) blur(1px);
        }
        .rj-bg-video-tint {
            position: absolute; inset: 0;
            background: #2d2418;
            mix-blend-mode: multiply;
            opacity: 0.6;
        }
        .rj-bg-video-fade {
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(45, 36, 24, 0.3) 0%, transparent 40%, var(--rj-bg, #faf6f0) 95%);
            z-index: 2;
        }

        .rj-classic-content {
            position: relative; z-index: 1;
            max-width: var(--rj-container, 1200px);
            margin: 0 auto;
            padding: 100px 24px;
            color: var(--rj-text, #2d2418);
            font-size: 17px;
            line-height: 1.75;
        }
        .rj-classic-content h1, .rj-classic-content h2, .rj-classic-content h3 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            color: var(--rj-text, #2d2418);
            margin-top: 2em;
            margin-bottom: 0.5em;
        }
        .rj-classic-content h1 { font-size: 2.5em; }
        .rj-classic-content h2 { font-size: 2em; }
        .rj-classic-content h3 { font-size: 1.5em; }
        .rj-classic-content p { margin-bottom: 1.5em; }
        .rj-classic-content a { color: var(--rj-primary, #c9a961); text-decoration: underline; }
        .rj-classic-content img { max-width: 100%; height: auto; border-radius: var(--rj-radius, 12px); margin: 1em 0; }
        .rj-classic-content blockquote {
            border-left: 4px solid var(--rj-primary, #c9a961);
            padding-left: 1.5em;
            font-style: italic;
            color: var(--rj-muted, #8b7355);
            margin: 2em 0;
        }
    </style>
@endpush

@php
    $locale = app()->getLocale();
    $defaultBgVideo = 'https://raw.githubusercontent.com/rj-nexus/le-bistro/main/assets/video/background.mp4';
    $bgVideo = trim((string) rj_theme_mod('background_video', '', 'single_page'));
    if ($bgVideo === '') {
        $bgVideo = $defaultBgVideo;
    }
    $currentPage = $page ?? $post ?? null;
@endphp

@section('header')
    @if(isset($header) && $header)
        {!! rj_render_template($header) !!}
    @else
        @include('le-bistro::partials.header')
    @endif
@endsection

@section('content')
    <main class="rj-frontend-main">
        @if($bgVideo)
            <div class="rj-bg-video" aria-hidden="true">
                <div class="rj-bg-video-inner">
                    <video autoplay muted loop playsinline preload="auto" src="{{ $bgVideo }}"></video>
                    <div class="rj-bg-video-tint"></div>
                    <div class="rj-bg-video-fade"></div>
                </div>
            </div>
        @endif

        @if($currentPage)
            @if($currentPage->isBuilderMode() && $currentPage->hasBlocks())
                <div style="position: relative; z-index: 1;">
                    {!! rj_render_blocks($currentPage->blocks['blocks'] ?? []) !!}
                </div>
            @elseif(!empty($currentPage->content))
                <div class="rj-classic-content">
                    {!! strip_tags($currentPage->content, '<p><br><strong><b><em><i><u><a><ul><ol><li><h1><h2><h3><h4><h5><h6><img><blockquote><pre><code><span><div><table><thead><tbody><tr><th><td>') !!}
                </div>
            @endif
        @endif
    </main>
@endsection

@section('footer')
    @if(isset($footer) && $footer)
        {!! rj_render_template($footer) !!}
    @else
        @include('le-bistro::partials.footer')
    @endif
@endsection