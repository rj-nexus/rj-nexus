@extends('admin.layouts.app')

@section('content')
@php
    $groups = [
        __('Configuration') => [
            ['admin.settings.general', __('General')],
            ['admin.settings.writing', __('Writing')],
            ['admin.settings.reading', __('Reading')],
            ['admin.settings.discussion', __('Discussion')],
            ['admin.settings.media', __('Media')],
            ['admin.settings.permalinks', __('Permalinks')],
            ['admin.settings.redirects.index', __('Redirects'), 'admin.settings.redirects.*'],
        ],
        __('Design & Content') => [
            ['admin.settings.language', __('Language'), 'admin.settings.language*'],
            ['admin.settings.colors', __('Colors')],
            ['admin.settings.seo', __('SEO')],
        ],
        __('System') => [
            ['admin.settings.email', __('Email / SMTP'), 'admin.settings.email*'],
            ['admin.settings.security', __('Security')],
            ['admin.settings.cache', __('Cache')],
            ['admin.settings.social', __('Social Login')],
            ['admin.settings.notifications', __('Notifications')],
            ['admin.settings.api', __('API & Integrations')],
            ['admin.settings.ai', __('AI Settings')],
        ],
        __('Advanced') => [
            ['admin.settings.advanced', __('Advanced')],
            ['admin.activity-log.index', __('Activity Log'), 'admin.activity-log.*'],
            ['admin.settings.roles', __('Roles')],
        ],
    ];

    $current = collect($groups)->flatten(1)->first(fn ($i) => request()->routeIs($i[2] ?? $i[0]))[1] ?? __('Settings');
@endphp

<div class="stl" x-data="{ open: false }" @keydown.escape.window="open = false">
    <aside class="stl-aside">
        <button type="button" class="stl-toggle" @click="open = !open" :aria-expanded="open">
            <span>{{ $current }}</span>
            <span class="stl-chev" :class="{ 'up': open }">▾</span>
        </button>

        <nav class="stl-nav" :class="{ 'open': open }">
            @foreach($groups as $title => $links)
                <div class="stl-group">{{ $title }}</div>
                @foreach($links as $link)
                    @php($on = request()->routeIs($link[2] ?? $link[0]))
                    <a href="{{ route($link[0]) }}" class="{{ $on ? 'on' : '' }}" @if($on) aria-current="page" @endif>{{ $link[1] }}</a>
                @endforeach
            @endforeach
        </nav>
    </aside>

    <div class="stl-main">
        @yield('settings')
    </div>
</div>

<style>
    .stl { display: flex; align-items: flex-start; gap: 24px; width: 100%; min-width: 0; }
    .stl .stl-aside { width: 256px; flex-shrink: 0; position: sticky; top: 24px; }
    .stl .stl-toggle { display: none; }
    .stl .stl-nav { max-height: calc(100vh - 48px); overflow-y: auto; padding: 10px; background: #fff; border: 1px solid #f0f0f3; border-radius: 14px; font-size: 14px; }
    .stl .stl-group { padding: 14px 12px 6px; font-size: 12px; font-weight: 700; color: #6b7280; }
    .stl .stl-group:first-child { padding-top: 6px; }
    .stl .stl-nav a { display: block; padding: 8px 12px; border-radius: 9px; color: #4b5563; }
    .stl .stl-nav a:hover { background: #f9fafb; color: #111827; }
    .stl .stl-nav a.on { background: #eef2ff; color: #4338ca; font-weight: 600; }
    .stl .stl-main { flex: 1; min-width: 0; }

    @media (max-width: 1024px) {
        .stl { flex-direction: column; align-items: stretch; gap: 14px; padding-bottom: calc(68px + env(safe-area-inset-bottom, 0px)); }
        .stl .stl-aside { position: static; width: 100%; }
        .stl .stl-toggle { display: flex; align-items: center; justify-content: space-between; width: 100%; min-height: 48px; padding: 0 16px; background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; font-size: 15px; font-weight: 600; cursor: pointer; }
        .stl .stl-chev { transition: transform .2s; }
        .stl .stl-chev.up { transform: rotate(180deg); }
        .stl .stl-nav { display: none; margin-top: 8px; max-height: 60vh; max-height: 60dvh; overscroll-behavior: contain; }
        .stl .stl-nav.open { display: block; }
        .stl .stl-nav a { display: flex; align-items: center; min-height: 44px; }
    }
</style>
@endsection