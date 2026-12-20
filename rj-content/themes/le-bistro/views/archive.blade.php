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
            filter: grayscale(0.3) brightness(0.85) blur(1px);
        }
        .rj-bg-video-tint {
            position: absolute; inset: 0;
            background: #2d2418;
            mix-blend-mode: multiply;
            opacity: 0.6;
        }
        .rj-bg-video-fade {
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(45, 36, 24, 0.2) 0%, transparent 40%, var(--rj-bg, #faf6f0) 95%);
            z-index: 2;
        }
        .rj-home-classic {
            position: relative; z-index: 1;
            max-width: var(--rj-container, 1200px);
            margin: 0 auto;
            padding: 80px 24px;
            color: var(--rj-text, #2d2418);
        }
    </style>
@endpush

@php
    $bgVideo = trim((string) rj_theme_mod('background_video', '', 'single_page'));
    $defaultBgVideo = 'https://raw.githubusercontent.com/rj-nexus/le-bistro/main/assets/video/background.mp4';
    if ($bgVideo === '') {
        $bgVideo = $defaultBgVideo;
    }
    $homePost = $post ?? $page ?? null;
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

        @if($homePost && $homePost->isBuilderMode() && $homePost->hasBlocks())
            <div style="position: relative; z-index: 1;">
                {!! rj_render_blocks($homePost->blocks['blocks'] ?? []) !!}
            </div>
        @elseif($homePost && !empty($homePost->content))
            <div class="rj-home-classic">
                @if($homePost->featured_image)
                    <div class="mb-8 rounded-xl overflow-hidden shadow-sm">
                        <img src="{{ $homePost->featured_image }}" alt="{{ $homePost->title }}" class="w-full h-auto object-cover">
                    </div>
                @endif
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-[var(--rj-primary,#c9a961)] mb-6">
                    {{ $homePost->title }}
                </h1>
                <div class="prose prose-lg max-w-none">
                    {!! $homePost->content !!}
                </div>
            </div>
        @else
            <div class="rj-home-classic text-center py-20">
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-[var(--rj-primary,#c9a961)] mb-6">
                    {{ __('Welcome to Le Bistro') }}
                </h1>
                <p class="text-xl text-[var(--rj-muted,#8b7355)] max-w-2xl mx-auto mb-8">
                    {{ __('Experience the authentic taste of French cuisine in an elegant atmosphere.') }}
                </p>
                <a href="{{ route('frontend.posts.index') }}" class="inline-flex items-center justify-center px-8 py-3 text-base font-semibold text-[var(--rj-bg,#faf6f0)] bg-[var(--rj-primary,#c9a961)] rounded-lg hover:opacity-90 transition">
                    {{ __('View Our Menu') }}
                </a>
            </div>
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