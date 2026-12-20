@extends('le-bistro::layout')

@push('styles')
    <style>
        .rj-home-section {
            max-width: var(--rj-container, 1200px);
            margin: 0 auto;
            padding: 80px 24px;
        }
        .rj-home-section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 48px;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--rj-border, #e8dcc4);
            padding-bottom: 24px;
        }
        .rj-home-section-header-text h1 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(32px, 4vw, 42px);
            font-weight: 700;
            margin: 0 0 10px;
            letter-spacing: -0.01em;
            color: var(--rj-text, #2d2418);
        }
        .rj-home-section-header-text p {
            font-size: 16px;
            color: var(--rj-muted, #8b7355);
            margin: 0;
        }
        .rj-home-section-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: var(--rj-radius-sm, 8px);
            background: var(--rj-surface, #f5ede0);
            border: 1px solid var(--rj-border, #e8dcc4);
            color: var(--rj-text, #2d2418);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .rj-home-section-link:hover {
            background: var(--rj-primary, #c9a961);
            color: #ffffff;
            border-color: var(--rj-primary, #c9a961);
        }
        .rj-home-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 28px;
        }
        .rj-home-empty {
            max-width: 640px;
            margin: 0 auto;
            padding: 120px 24px;
            text-align: center;
        }
        .rj-home-empty h2 {
            font-family: var(--rj-font-heading, 'Playfair Display', serif);
            font-size: clamp(28px, 3vw, 40px);
            font-weight: 700;
            margin: 0 0 14px;
            letter-spacing: -0.01em;
            color: var(--rj-text, #2d2418);
        }
        .rj-home-empty p {
            font-size: 16px;
            color: var(--rj-muted, #8b7355);
            line-height: 1.65;
            margin: 0 0 36px;
        }
        .rj-home-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            border-radius: var(--rj-radius-sm, 8px);
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            background: var(--rj-primary, #c9a961);
            transition: opacity 0.2s, transform 0.1s;
        }
        .rj-home-cta:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        @media (max-width: 768px) {
            .rj-home-section { padding: 64px 20px; }
            .rj-home-section-header { margin-bottom: 32px; }
            .rj-home-grid { gap: 20px; grid-template-columns: 1fr; }
            .rj-home-empty { padding: 80px 20px; }
        }
    </style>
@endpush

@php
    $locale = app()->getLocale();
    $blogUrl = route('frontend.posts.index', ['locale' => $locale]);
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
        @if($homePost)
            @if($homePost->isBuilderMode() && $homePost->hasBlocks())
                {!! rj_render_blocks($homePost->blocks['blocks'] ?? []) !!}
            @elseif($homePost->content)
                <div class="rj-container" style="padding-top:64px;padding-bottom:64px;">
                    {!! $homePost->content !!}
                </div>
            @endif
        @else
            @if(isset($latestPosts) && $latestPosts->isNotEmpty())
                <section class="rj-home-section">
                    <div class="rj-home-section-header">
                        <div class="rj-home-section-header-text">
                            <h1>{{ __('Latest from the Kitchen') }}</h1>
                            <p>{{ __('Fresh insights, seasonal menus, and culinary stories.') }}</p>
                        </div>
                        <a href="{{ $blogUrl }}" class="rj-home-section-link">
                            {{ __('View all') }}
                            <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                    <div class="rj-home-grid">
                        @foreach($latestPosts as $post)
                            @include('le-bistro::partials.loop-card', ['post' => $post])
                        @endforeach
                    </div>
                </section>
            @else
                <div class="rj-home-empty">
                    <h2>{{ __('Welcome to Le Bistro') }}</h2>
                    <p>{{ __('Your culinary stage is ready. Publish your first post or page to begin your journey.') }}</p>
                    <a href="{{ url('/admin/posts/create') }}" class="rj-home-cta">
                        {{ __('Create your first post') }}
                    </a>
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