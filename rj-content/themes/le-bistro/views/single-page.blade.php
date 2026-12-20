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
            filter: grayscale(0.4) brightness(0.7) blur(1px);
        }
        .rj-bg-video-tint {
            position: absolute; inset: 0;
            background: #2d2418;
            mix-blend-mode: multiply;
            opacity: 0.7;
        }
        .rj-bg-video-fade {
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(45, 36, 24, 0.3) 0%, transparent 40%, var(--background-color, #faf6f0) 95%);
            z-index: 2;
        }
        .rj-classic-content {
            position: relative; z-index: 1;
            max-width: var(--container-width, 1200px);
            margin: 0 auto;
            padding: 80px 24px;
            color: var(--text-color, #2d2418);
            font-size: 17px;
            line-height: 1.75;
        }
    </style>
@endpush

@php
    $currentPost = $post ?? $page ?? null;
    $bgVideo = trim((string) rj_theme_mod('background_video', '', 'single_page'));
    $defaultBgVideo = 'https://raw.githubusercontent.com/rj-nexus/le-bistro/main/assets/video/background.mp4';
    if ($bgVideo === '') {
        $bgVideo = $defaultBgVideo;
    }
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

        @if($currentPost)
            @if($currentPost->isBuilderMode() && $currentPost->hasBlocks())
                <div style="position: relative; z-index: 1;">
                    {!! rj_render_blocks($currentPost->blocks['blocks'] ?? []) !!}
                </div>
            @elseif(!empty($currentPost->content))
                <div class="rj-classic-content">
                    @if($currentPost->featured_image)
                        <div class="mb-8 rounded-xl overflow-hidden shadow-sm">
                            <img src="{{ $currentPost->featured_image }}" alt="{{ $currentPost->title }}" class="w-full h-auto object-cover">
                        </div>
                    @endif
                    <h1 class="text-4xl md:text-5xl font-heading font-bold text-[var(--primary-color,#c9a961)] mb-6">
                        {{ $currentPost->title }}
                    </h1>
                    {!! $currentPost->content !!}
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