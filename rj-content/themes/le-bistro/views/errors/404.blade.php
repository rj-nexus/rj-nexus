@extends('theme::layout')

@section('content')
<main class="rj-404" id="rj-404">
    <div class="rj-404-grid">
        <div class="rj-404-visual" aria-hidden="true">
            @includeIf('theme::partials.bistro-woman')
        </div>

        <div class="rj-404-text">
            <h1 class="rj-404-code">404</h1>
            <h2 class="rj-404-title">{{ __('Page not found') }}</h2>
            <p class="rj-404-desc">{{ __('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.') }}</p>
            <div class="rj-404-actions">
                <a href="{{ url('/') }}" class="rj-404-btn main">{{ __('Back to Home') }}</a>
                <a href="{{ url()->previous() }}" class="rj-404-btn" onclick="if (history.length > 1) { history.back(); return false; }">{{ __('Go Back') }}</a>
            </div>
        </div>
    </div>
</main>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;600&display=swap');

    .rj-404 { display: flex; align-items: center; min-height: 85vh; padding: clamp(56px, 8vw, 110px) 20px; background: #faf6f0; color: #2d2418; font-family: 'Inter', sans-serif; }
    .rj-404-grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: clamp(28px, 5vw, 72px); align-items: center; width: 100%; max-width: 1180px; margin: 0 auto; }
    .rj-404-visual svg { display: block; width: 100%; max-width: 540px; height: auto; margin: 0 auto; overflow: visible; fill: none; }
    .rj-404-code { margin: 0; color: #b05c3a; font: 400 clamp(120px, 18vw, 240px)/.9 'Instrument Serif', Georgia, serif; }
    .rj-404-title { margin: 8px 0 14px; color: #2d2418; font: italic 400 clamp(36px, 5vw, 60px)/1.1 'Instrument Serif', Georgia, serif; }
    .rj-404-desc { max-width: 460px; margin: 0 0 32px; line-height: 1.7; opacity: .8; }
    .rj-404-actions { display: flex; flex-wrap: wrap; gap: 12px; }
    .rj-404-btn { padding: 13px 28px; border: 1px solid #e8dcc4; border-radius: 999px; background: #fffdf7; color: #2d2418; font-size: 14.5px; font-weight: 600; text-decoration: none; }
    .rj-404-btn.main { border-color: #b05c3a; background: #b05c3a; color: #fff; box-shadow: 0 10px 24px rgba(176, 92, 58, .28); }

    /* rəsm xətləri */
    .rj-404 .cf-p { fill: none; stroke: #b05c3a; stroke-width: 3.1; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 1; animation: rj404-draw 1.2s ease both; }
    .rj-404 .cf-arch { fill: none; stroke: #b05c3a; stroke-width: 1.4; stroke-dasharray: 6 9; opacity: .3; }
    .rj-404 .cf-wave, .rj-404 .cf-fx, .rj-404 .cf-tw { fill: none; stroke: #b05c3a; stroke-width: 2.4; opacity: 0; animation: rj404-blink 3.2s ease-in-out var(--dl, 4s) infinite; }
    .rj-404 .cf-tint { fill: #b05c3a; opacity: .18; }
    .rj-404 .wine { fill: #8a2f2b; stroke: none; opacity: 0; animation: rj404-pour 1.4s ease 4.6s forwards; }

    @keyframes rj404-draw { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
    @keyframes rj404-blink { 50% { opacity: .85; } }
    @keyframes rj404-pour { to { opacity: .85; } }
    @media (max-width: 900px) {
        .rj-404-grid { grid-template-columns: 1fr; text-align: center; }
        .rj-404-text { order: -1; }
        .rj-404-desc { margin-inline: auto; }
        .rj-404-actions { justify-content: center; }
    }
    @media (prefers-reduced-motion: reduce) {
        .rj-404 .cf-p { animation: none; stroke-dasharray: none; }
        .rj-404 .wine { animation: none; opacity: .85; }
        .rj-404 .cf-wave, .rj-404 .cf-fx, .rj-404 .cf-tw { animation: none; }
    }
</style>

<script>
(function () {
    var box = document.querySelector('#rj-404 .rj-404-visual');
    var svg = box.querySelector('svg');
    var NS = 'http://www.w3.org/2000/svg';

    // qadın faylı yoxdursa, yalnız şərab masası görünür
    if (!svg) {
        svg = box.appendChild(document.createElementNS(NS, 'svg'));
        svg.setAttribute('viewBox', '640 770 240 290');
    } else {
        svg.setAttribute('viewBox', '90 130 800 930');
    }

    function path(d, cls) {
        var p = svg.appendChild(document.createElementNS(NS, 'path'));
        p.setAttribute('d', d);
        p.setAttribute('class', cls);
        return p;
    }

    path('M692 915 C695 942 708 953 722 953 C736 953 749 942 752 915 Z', 'wine'); // şərab
    path('M655 1012 H868 M762 1012 V1048 M728 1048 H796', 'cf-p');                 // masa
    path('M690 885 C688 935 700 955 722 955 C744 955 756 935 754 885 Z', 'cf-p');  // qədəh
    path('M722 955 V1008 M700 1010 H744', 'cf-p');
    path('M796 800 H814 V855 C814 873 834 879 834 907 V1010 H776 V907 C776 879 796 873 796 855 Z', 'cf-p'); // butulka
    path('M776 928 H834 M776 974 H834 M793 800 V788 H817 V800', 'cf-p');

    // xətlər növbə ilə çəkilir
    var lines = Array.prototype.slice.call(svg.querySelectorAll('.cf-p'));
    lines.sort(function (a, b) { return (a.getAttribute('data-o') || 99) - (b.getAttribute('data-o') || 99); });
    lines.forEach(function (el, i) {
        el.setAttribute('pathLength', '1');
        el.style.animationDelay = (i * 0.1).toFixed(2) + 's';
    });
})();
</script>
@endsection