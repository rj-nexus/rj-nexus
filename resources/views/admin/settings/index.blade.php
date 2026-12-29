@extends('admin.layouts.app')

@section('title', __('Settings'))

@section('content')
@php
    $gear = 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z';

    $cards = [
        ['admin.settings.general', __('General'), __('Site name, URL, timezone, language'), $gear],
        ['admin.settings.writing', __('Writing'), __('Default category, post format, editor'), 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z'],
        ['admin.settings.reading', __('Reading'), __('Homepage, posts per page, feed'), 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['admin.settings.discussion', __('Discussion'), __('Comments, moderation, avatars'), 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
        ['admin.settings.media', __('Media'), __('Image sizes, upload folder, optimization'), 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2zm6-10a1 1 0 11-2 0 1 1 0 012 0z'],
        ['admin.settings.permalinks', __('Permalinks'), __('URL structure, custom patterns'), 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1'],
        ['admin.settings.redirects.index', __('Redirects'), __('URL redirects, 301/302, hit stats'), 'M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['admin.settings.language', __('Language'), __('Locale, RTL, translation files, AI'), 'M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129'],
        ['admin.settings.colors', __('Colors'), __('Admin theme, frontend palette, dark mode'), 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01'],
        ['admin.settings.seo', __('SEO'), __('Meta, sitemap, robots, schema, AI'), 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
        ['admin.settings.email', __('Email / SMTP'), __('Driver, host, templates, test, AI'), 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['admin.settings.security', __('Security'), __('2FA, login limit, captcha, firewall'), 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
        ['admin.settings.backup', __('Backup'), __('Auto, manual, restore, cloud'), 'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12'],
        ['admin.settings.cache', __('Cache'), __('Enable, TTL, clear, CDN'), 'M13 10V3L4 14h7v7l9-11h-7z'],
        ['admin.settings.social', __('Social Login'), __('Google, Facebook, GitHub, Apple'), 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['admin.settings.notifications', __('Notifications'), __('Email, push, SMS, webhook'), 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
        ['admin.settings.api', __('API & Integrations'), __('API keys, webhooks, OAuth'), 'M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['admin.settings.ai', __('AI'), __('Providers, models, limits, cost'), 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
        ['admin.settings.advanced', __('Advanced'), __('Custom code, debug mode, maintenance'), $gear.'M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
        ['admin.activity-log.index', __('Activity Log'), __('User actions, system events'), 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        ['admin.settings.roles', __('Roles'), __('Create roles, permission matrix'), 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
    ];
@endphp

<div class="sti">
    @foreach($cards as [$route, $title, $desc, $path])
        @continue(! \Illuminate\Support\Facades\Route::has($route))
        <a href="{{ route($route) }}" class="sti-card">
            <span class="sti-icon bg-gradient-to-br from-rj-purple to-rj-pink">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
            </span>
            <span class="sti-text">
                <strong>{{ $title }}</strong>
                <small>{{ $desc }}</small>
            </span>
        </a>
    @endforeach
</div>

<style>
    .sti { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 240px), 1fr)); gap: 16px; }
    .sti .sti-card { display: flex; flex-direction: column; gap: 14px; min-width: 0; padding: 20px; background: #fff; border: 1px solid #f0f0f3; border-radius: 14px; box-shadow: 0 1px 2px rgba(0, 0, 0, .05); transition: box-shadow .2s, border-color .2s; }
    .sti .sti-card:hover, .sti .sti-card:focus-visible { border-color: #c4b5fd; box-shadow: 0 6px 18px rgba(0, 0, 0, .08); }
    .sti .sti-icon { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; flex-shrink: 0; border-radius: 10px; color: #fff; }
    .sti .sti-icon svg { width: 20px; height: 20px; }
    .sti .sti-text { min-width: 0; }
    .sti .sti-text strong { display: block; color: #111827; font-weight: 600; }
    .sti .sti-text small { display: block; margin-top: 4px; color: #6b7280; font-size: 12px; overflow-wrap: anywhere; }

    @media (max-width: 640px) {
        .sti { grid-template-columns: minmax(0, 1fr); gap: 8px; }
        .sti .sti-card { flex-direction: row; align-items: center; padding: 14px; }
    }

    @media (max-width: 1024px) {
        .sti { padding-bottom: calc(68px + env(safe-area-inset-bottom, 0px)); }
    }
</style>
@endsection