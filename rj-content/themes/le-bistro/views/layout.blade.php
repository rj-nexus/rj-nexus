<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', __('Le Bistro'))</title>

    @stack('head')
    @stack('styles')
</head>
<body class="antialiased bg-[var(--background-color,#faf6f0)] text-[var(--text-color,#2d2418)] font-body">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-[var(--primary-color,#c9a961)] focus:text-white focus:rounded-md">
        {{ __('Skip to content') }}
    </a>

    <div id="page-wrapper" class="flex flex-col min-h-screen">
        <header id="site-header" class="w-full">
            @yield('header')
        </header>

        <main id="main-content" class="flex-grow w-full">
            @yield('content')
        </main>

        <footer id="site-footer" class="w-full">
            @yield('footer')
        </footer>
    </div>

    @stack('scripts')
</body>
</html>