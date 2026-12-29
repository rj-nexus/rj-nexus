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
    .rj-404 .dome { fill: #faf6f0; }
    .rj-404 .lid { transform-box: fill-box; transform-origin: 100% 100%; animation: rj404-lift 6s ease-in-out 3.5s infinite; }
    .rj-404 .ask { stroke-width: 6; }

    @keyframes rj404-draw { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
    @keyframes rj404-blink { 50% { opacity: .85; } }
    @keyframes rj404-lift { 0%, 10%, 90%, 100% { transform: none; } 25%, 75% { transform: translateY(-120px) rotate(9deg); } }
    @media (max-width: 900px) {
        .rj-404-grid { grid-template-columns: 1fr; text-align: center; }
        .rj-404-text { order: -1; }
        .rj-404-desc { margin-inline: auto; }
        .rj-404-actions { justify-content: center; }
    }
    @media (prefers-reduced-motion: reduce) {
        .rj-404 .cf-p { animation: none; stroke-dasharray: none; }
        .rj-404 .lid { animation: none; transform: translateY(-120px) rotate(9deg); }
        .rj-404 .cf-wave, .rj-404 .cf-fx, .rj-404 .cf-tw { animation: none; }
    }
</style>

<script>
(function () {
    var box = document.querySelector('#rj-404 .rj-404-visual');
    var svg = box.querySelector('svg');
    var NS = 'http://www.w3.org/2000/svg';

    // qadın faylı yoxdursa, yalnız qapaqlı masa görünür
    if (!svg) {
        svg = box.appendChild(document.createElementNS(NS, 'svg'));
        svg.setAttribute('viewBox', '630 720 260 340');
    } else {
        svg.setAttribute('viewBox', '90 130 800 930');
    }

    function path(d, cls) {
        var p = svg.appendChild(document.createElementNS(NS, 'path'));
        p.setAttribute('d', d);
        p.setAttribute('class', cls);
        return p;
    }

    path('M645 1014 H868 M756 1014 V1048 M722 1048 H790', 'cf-p');               // masa
    path('M652 996 C652 974 860 974 860 996 C860 1018 652 1018 652 996 Z', 'cf-p'); // boş boşqab
    path('M690 996 C690 984 822 984 822 996 C822 1008 690 1008 690 996 Z', 'cf-p');
    path('M735 928 C733 896 781 896 779 924 C778 942 756 942 756 962 M756 977 v1', 'cf-p ask');

    // qapaq (cloche)
    var lid = svg.appendChild(document.createElementNS(NS, 'g'));
    lid.setAttribute('class', 'lid');
    lid.appendChild(path('M674 990 C674 866 838 866 838 990 Z', 'cf-p dome'));
    lid.appendChild(path('M743 897 C736 870 776 870 769 897', 'cf-p'));
    lid.appendChild(path('M696 960 C700 930 716 912 736 904', 'cf-p'));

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