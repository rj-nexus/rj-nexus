<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ rj_dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Le Bistro Menu — {{ config('app.name') }}</title>
    <style>
        :root {
            --lb-bg: #faf6f0;
            --lb-surface: #f5ede0;
            --lb-border: #e8dcc4;
            --lb-text: #2d2418;
            --lb-muted: #8b7355;
            --lb-primary: #c9a961;
            --lb-secondary: #8b2635;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--lb-bg);
            color: var(--lb-text);
            line-height: 1.6;
            padding: 32px 24px;
        }
        .lb-admin-page {
            max-width: 1100px;
            margin: 0 auto;
        }
        .lb-admin-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--lb-border);
        }
        .lb-admin-header h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--lb-text);
            letter-spacing: -0.02em;
        }
        .lb-admin-header p {
            font-size: 14px;
            color: var(--lb-muted);
            margin-top: 4px;
        }
        .lb-admin-header a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: var(--lb-primary);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }
        .lb-admin-header a:hover {
            background: var(--lb-secondary);
        }
        .lb-admin-card {
            background: #fff;
            border: 1px solid var(--lb-border);
            border-radius: 12px;
            padding: 32px;
            margin-bottom: 24px;
        }
        .lb-admin-card h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 20px;
            margin-bottom: 16px;
            color: var(--lb-text);
        }
        .lb-admin-card p {
            font-size: 15px;
            color: var(--lb-muted);
            margin-bottom: 12px;
        }
        .lb-admin-card ul {
            list-style: none;
            padding: 0;
        }
        .lb-admin-card ul li {
            padding: 10px 0;
            border-bottom: 1px solid var(--lb-border);
            font-size: 14px;
            color: var(--lb-text);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .lb-admin-card ul li:last-child { border-bottom: none; }
        .lb-admin-card ul li::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--lb-primary);
            flex-shrink: 0;
        }
        .lb-admin-empty {
            text-align: center;
            padding: 64px 24px;
            color: var(--lb-muted);
        }
        .lb-admin-empty svg {
            width: 48px;
            height: 48px;
            margin-bottom: 16px;
            opacity: 0.4;
        }
        .lb-admin-empty h3 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 18px;
            margin-bottom: 8px;
            color: var(--lb-text);
        }
    </style>
</head>
<body>
    <div class="lb-admin-page">

        <div class="lb-admin-header">
            <div>
                <h1>Le Bistro Menu</h1>
                <p>{{ __('Manage your restaurant menu items, categories, and pricing.') }}</p>
            </div>
            <a href="{{ url('/admin') }}">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                {{ __('Back to Admin') }}
            </a>
        </div>

        <div class="lb-admin-card">
            <h2>{{ __('Menu Management') }}</h2>
            <p>{{ __('This page will allow you to manage your restaurant menu directly from the admin panel.') }}</p>
            <ul>
                <li>{{ __('Add and organize menu categories') }}</li>
                <li>{{ __('Create menu items with descriptions and prices') }}</li>
                <li>{{ __('Upload food images') }}</li>
                <li>{{ __('Set availability and seasonal items') }}</li>
                <li>{{ __('Reorder items with drag-and-drop') }}</li>
            </ul>
        </div>

        <div class="lb-admin-empty">
            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
            </svg>
            <h3>{{ __('Coming Soon') }}</h3>
            <p>{{ __('The full menu editor is under development.') }}</p>
        </div>

    </div>
</body>
</html>