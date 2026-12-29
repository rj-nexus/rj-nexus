@extends('xxx-verse::layout')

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
            filter: grayscale(0.5) brightness(0.5) contrast(1.1) blur(1px);
        }
        .rj-bg-video-tint {
            position: absolute; inset: 0;
            background: #151515;
            mix-blend-mode: multiply;
            opacity: 0.85;
        }
        .rj-bg-video-grain {
            position: absolute; inset: 0;
            background-image: repeating-linear-gradient(
                0deg,
                rgba(255, 255, 255, 0.02) 0px,
                rgba(255, 255, 255, 0.02) 1px,
                transparent 1px,
                transparent 3px
            );
            z-index: 1;
            pointer-events: none;
        }
        .rj-bg-video-fade {
            position: absolute; inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(21, 21, 21, 0.5) 0%,
                rgba(21, 21, 21, 0.15) 35%,
                var(--rj-bg, #151515) 95%
            );
            z-index: 2;
        }
        .rj-classic-content {
            position: relative; z-index: 1;
            max-width: var(--rj-container, 1280px);
            margin: 0 auto;
            padding: 100px 24px 80px;
            color: var(--rj-text, #F5F5F5);
            font-size: 17px;
            line-height: 1.75;
        }
        .rj-classic-content h1 {
            font-family: var(--rj-font-heading, 'Bebas Neue', sans-serif);
            font-size: clamp(48px, 7vw, 96px);
            font-weight: 700;
            line-height: 0.95;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            margin: 0 0 32px;
            color: var(--rj-text, #F5F5F5);
            position: relative;
            padding-bottom: 24px;
        }
        .rj-classic-content h1::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 72px;
            height: 3px;
            background: var(--rj-primary, #FF2E63);
            box-shadow: 0 0 20px var(--rj-primary, #FF2E63);
        }
        .rj-classic-content h2,
        .rj-classic-content h3,
        .rj-classic-content h4 {
            font-family: var(--rj-font-heading, 'Bebas Neue', sans-serif);
            letter-spacing: 0.02em;
            text-transform: uppercase;
            color: var(--rj-text, #F5F5F5);
            margin: 40px 0 16px;
        }
        .rj-classic-content h2 { font-size: clamp(32px, 4vw, 48px); line-height: 1; }
        .rj-classic-content h3 { font-size: clamp(24px, 3vw, 32px); line-height: 1.05; }
        .rj-classic-content p { margin: 0 0 20px; color: var(--rj-text, #F5F5F5); }
        .rj-classic-content a {
            color: var(--rj-primary, #FF2E63);
            text-decoration: underline;
            text-decoration-color: color-mix(in srgb, var(--rj-primary, #FF2E63) 40%, transparent);
            text-underline-offset: 4px;
            transition: color .2s, text-decoration-color .2s;
        }
        .rj-classic-content a:hover {
            color: var(--rj-secondary, #00F0FF);
            text-decoration-color: var(--rj-secondary, #00F0FF);
        }
        .rj-classic-content strong { color: var(--rj-secondary, #00F0FF); }
        .rj-classic-content blockquote {
            margin: 32px 0;
            padding: 20px 28px;
            border-left: 3px solid var(--rj-primary, #FF2E63);
            background: var(--rj-surface, #1E1E1E);
            color: var(--rj-text, #F5F5F5);
            font-style: normal;
            font-size: 18px;
            line-height: 1.6;
        }
        .rj-classic-content ul,
        .rj-classic-content ol {
            margin: 0 0 24px;
            padding-left: 24px;
            color: var(--rj-text, #F5F5F5);
        }
        .rj-classic-content li { margin-bottom: 8px; }
        .rj-classic-content li::marker { color: var(--rj-primary, #FF2E63); }
        .rj-classic-content code {
            padding: 2px 8px;
            background: var(--rj-surface, #1E1E1E);
            border: 1px solid var(--rj-border, #2A2A2A);
            border-radius: 4px;
            font-size: 0.9em;
            color: var(--rj-secondary, #00F0FF);
        }
        .rj-classic-content pre {
            padding: 20px;
            background: var(--rj-surface, #1E1E1E);
            border: 1px solid var(--rj-border, #2A2A2A);
            border-radius: 8px;
            overflow-x: auto;
            font-size: 14px;
            line-height: 1.6;
        }
        .rj-classic-content pre code {
            padding: 0;
            border: 0;
            background: transparent;
            color: var(--rj-text, #F5F5F5);
        }
        .rj-classic-content img {
            border-radius: 8px;
            margin: 24px 0;
        }
        .rj-classic-content hr {
            border: 0;
            height: 1px;
            background: var(--rj-border, #2A2A2A);
            margin: 48px 0;
        }
        .rj-classic-featured {
            margin-bottom: 48px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--rj-border, #2A2A2A);
            position: relative;
        }
        .rj-classic-featured::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 60%, rgba(21, 21, 21, 0.4));
            pointer-events: none;
        }
        .rj-classic-featured img {
            display: block;
            width: 100%;
            height: auto;
            margin: 0;
            border-radius: 0;
        }
        @media (max-width: 768px) {
            .rj-classic-content { padding: 72px 20px 64px; }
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
        @include('xxx-verse::partials.header')
    @endif
@endsection

@section('content')
    <main class="rj-frontend-main">
        @if($bgVideo)
            <div class="rj-bg-video" aria-hidden="true">
                <div class="rj-bg-video-inner">
                    <video autoplay muted loop playsinline preload="auto" src="{{ $bgVideo }}"></video>
                    <div class="rj-bg-video-tint"></div>
                    <div class="rj-bg-video-grain"></div>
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
                        <div class="rj-classic-featured">
                            <img src="{{ $currentPost->featured_image }}" alt="{{ $currentPost->title }}">
                        </div>
                    @endif
                    <h1>{{ $currentPost->title }}</h1>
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
        @include('xxx-verse::partials.footer')
    @endif
@endsection