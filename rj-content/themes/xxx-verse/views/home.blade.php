@extends('xxx-verse::layout')

@push('styles')
    <style>
        .rj-home-section {
            max-width: var(--rj-container, 1280px);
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
            border-bottom: 1px solid var(--rj-border, #2A2A2A);
            padding-bottom: 24px;
            position: relative;
        }
        .rj-home-section-header::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -1px;
            width: 64px;
            height: 2px;
            background: var(--rj-primary, #FF2E63);
            box-shadow: 0 0 12px var(--rj-primary, #FF2E63);
        }
        .rj-home-section-header-text h1 {
            font-family: var(--rj-font-heading, 'Bebas Neue', sans-serif);
            font-size: clamp(36px, 5vw, 56px);
            font-weight: 700;
            margin: 0 0 10px;
            letter-spacing: 0.02em;
            line-height: 1;
            text-transform: uppercase;
            color: var(--rj-text, #F5F5F5);
        }
        .rj-home-section-header-text p {
            font-size: 15px;
            color: var(--rj-muted, #8A8A8A);
            margin: 0;
            letter-spacing: 0.01em;
        }
        .rj-home-section-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: var(--rj-radius-sm, 6px);
            background: transparent;
            border: 1px solid var(--rj-border, #2A2A2A);
            color: var(--rj-text, #F5F5F5);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.2s;
        }
        .rj-home-section-link:hover {
            background: var(--rj-primary, #FF2E63);
            color: var(--rj-bg, #151515);
            border-color: var(--rj-primary, #FF2E63);
            box-shadow: 0 0 24px color-mix(in srgb, var(--rj-primary, #FF2E63) 45%, transparent);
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
            font-family: var(--rj-font-heading, 'Bebas Neue', sans-serif);
            font-size: clamp(32px, 4vw, 48px);
            font-weight: 700;
            margin: 0 0 14px;
            letter-spacing: 0.02em;
            line-height: 1;
            text-transform: uppercase;
            color: var(--rj-text, #F5F5F5);
        }
        .rj-home-empty p {
            font-size: 15px;
            color: var(--rj-muted, #8A8A8A);
            line-height: 1.65;
            margin: 0 0 36px;
        }
        .rj-home-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            border-radius: var(--rj-radius-sm, 6px);
            color: var(--rj-bg, #151515);
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: var(--rj-primary, #FF2E63);
            transition: opacity 0.2s, transform 0.1s, box-shadow 0.2s;
        }
        .rj-home-cta:hover {
            opacity: 0.95;
            transform: translateY(-1px);
            box-shadow: 0 0 32px color-mix(in srgb, var(--rj-primary, #FF2E63) 55%, transparent);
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
        @include('xxx-verse::partials.header')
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
                            <h1>{{ __('Latest Drops') }}</h1>
                            <p>{{ __('Fresh tracks, raw stories, and street-level dispatches.') }}</p>
                        </div>
                        <a href="{{ $blogUrl }}" class="rj-home-section-link">
                            {{ __('View all') }}
                            <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                    <div class="rj-home-grid">
                        @foreach($latestPosts as $post)
                            @include('xxx-verse::partials.loop-card', ['post' => $post])
                        @endforeach
                    </div>
                </section>
            @else
                <div class="rj-home-empty">
                    <h2>{{ __('Welcome to XXX Verse') }}</h2>
                    <p>{{ __('The stage is set. Publish your first post or page to begin the story.') }}</p>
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
        @include('xxx-verse::partials.footer')
    @endif
@endsection