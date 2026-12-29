@extends('le-bistro::layout')

@push('styles')
    <style>
        .rj-fw-main {
            width: 100%;
            max-width: 100%;
        }
        .rj-fw-main > * {
            width: 100%;
            max-width: 100%;
        }
        .rj-fw-header {
            max-width: var(--rj-container, 1200px);
            margin: 0 auto;
            padding: 72px 24px 40px;
        }
        .rj-fw-title {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(30px, 4vw, 46px);
            line-height: 1.15;
            font-weight: 700;
            letter-spacing: -0.01em;
            margin: 0;
            color: var(--rj-text, #2d2418);
        }
        .rj-fw-excerpt {
            font-size: 17px;
            line-height: 1.65;
            color: var(--rj-muted, #8b7355);
            margin: 16px 0 0;
            max-width: 680px;
        }
        .rj-fw-content {
            width: 100%;
            max-width: 100%;
        }
        .rj-fw-content-text {
            max-width: var(--rj-container, 1200px);
            margin: 0 auto;
            padding: 0 24px 96px;
            font-size: 17px;
            line-height: 1.75;
            color: var(--rj-text, #2d2418);
        }
        .rj-fw-content-text > * { margin: 0 0 24px; }
        .rj-fw-content-text > *:last-child { margin-bottom: 0; }
        .rj-fw-content-text h2 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: 28px;
            line-height: 1.25;
            margin: 48px 0 20px;
            letter-spacing: -0.01em;
            color: var(--rj-text, #2d2418);
        }
        .rj-fw-content-text h3 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: 22px;
            line-height: 1.3;
            margin: 36px 0 16px;
            color: var(--rj-text, #2d2418);
        }
        .rj-fw-content-text a {
            color: var(--rj-primary, #c9a961);
            text-decoration: underline;
            text-underline-offset: 3px;
            transition: color 0.2s;
        }
        .rj-fw-content-text a:hover { color: var(--rj-secondary, #8b2635); }
        .rj-fw-content-text img {
            border-radius: var(--rj-radius, 12px);
            max-width: 100%;
            height: auto;
        }
        .rj-fw-empty {
            max-width: 640px;
            margin: 0 auto;
            padding: 120px 24px;
            text-align: center;
        }
        .rj-fw-empty h2 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 12px;
            color: var(--rj-text, #2d2418);
        }
        .rj-fw-empty p {
            font-size: 15px;
            color: var(--rj-muted, #8b7355);
            margin: 0;
        }
        @media (max-width: 768px) {
            .rj-fw-header { padding: 48px 20px 28px; }
            .rj-fw-content-text { padding: 0 20px 64px; font-size: 16px; }
            .rj-fw-content-text h2 { font-size: 24px; margin-top: 36px; }
            .rj-fw-content-text h3 { font-size: 20px; margin-top: 28px; }
        }
    </style>
@endpush

@php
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
    <main class="rj-frontend-main rj-fw-main">
        @if($currentPage)
            @if(!empty($currentPage->title))
                <div class="rj-fw-header">
                    <h1 class="rj-fw-title">{{ $currentPage->title }}</h1>
                    @if(!empty($currentPage->excerpt))
                        <p class="rj-fw-excerpt">{{ $currentPage->excerpt }}</p>
                    @endif
                </div>
            @endif

            @if($currentPage->isBuilderMode() && $currentPage->hasBlocks())
                <div class="rj-fw-content">
                    {!! rj_render_blocks($currentPage->blocks['blocks'] ?? []) !!}
                </div>
            @elseif(!empty($currentPage->content))
                <div class="rj-fw-content-text">
                    {!! strip_tags($currentPage->content, '<p><br><strong><b><em><i><u><a><ul><ol><li><h1><h2><h3><h4><h5><h6><img><blockquote><pre><code><span><div><table><thead><tbody><tr><th><td>') !!}
                </div>
            @endif
        @else
            <div class="rj-fw-empty">
                <h2>{{ __('Page not found') }}</h2>
                <p>{{ __('The page you are looking for does not exist or has been moved.') }}</p>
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