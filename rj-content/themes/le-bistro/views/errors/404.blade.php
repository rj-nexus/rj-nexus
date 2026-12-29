@extends('theme::layout')

@section('content')
<main class="rj-404" id="rj-404">
    <div class="rj-404-wrap">
        <svg class="rj-404-art" viewBox="50 10 620 355" role="img" aria-label="404">
            <ellipse class="arch" cx="360" cy="188" rx="255" ry="172"/>
            <path class="ln four" d="M170 230 V60 L75 180 H215"/>
            <circle class="ln face" cx="360" cy="145" r="100"/>
            <g class="dial">
                <circle class="ln" cx="394.5" cy="204.8" r="13"/><circle class="ln" cx="360" cy="214" r="13"/>
                <circle class="ln" cx="325.5" cy="204.8" r="13"/><circle class="ln" cx="300.2" cy="179.5" r="13"/>
                <circle class="ln" cx="291" cy="145" r="13"/><circle class="ln" cx="300.2" cy="110.5" r="13"/>
                <circle class="ln" cx="325.5" cy="85.2" r="13"/><circle class="ln" cx="360" cy="76" r="13"/>
                <circle class="ln" cx="394.5" cy="85.2" r="13"/><circle class="ln" cx="419.8" cy="110.5" r="13"/>
            </g>
            <circle class="ln" cx="360" cy="145" r="38"/>
            <path class="ln" d="M418 171 Q445 179 462 197"/>
            <path class="ln four" style="--d:.6s" d="M600 230 V60 L505 180 H645"/>
            <g class="hang">
                <path class="ln" d="M360 245 v10 c30 4 30 24 0 22 c-30 -2 -28 -16 0 -14 c30 4 30 24 0 22 c-30 -2 -28 -16 0 -14 c30 4 30 24 0 22 c-30 -2 -28 -16 0 -14 c30 4 30 24 0 22 c-30 -2 -28 -16 0 -14 c30 4 30 24 0 22 c-30 -2 -28 -16 0 -14 c30 4 30 24 0 22 c-30 -2 -28 -16 0 -14 v15"/>
                <path class="ln" d="M282 328 C268 310 282 292 302 300 C314 306 316 318 328 318 H392 C404 318 406 306 418 300 C438 292 452 310 438 328 C420 350 300 350 282 328 Z"/>
            </g>
            <path class="wave" d="M246 109 Q228 145 246 181 M474 109 Q492 145 474 181"/>
            <path class="wave" style="--d:.25s" d="M231 98 Q205 145 231 192 M489 98 Q515 145 489 192"/>
            <g transform="translate(232 300)"><path class="fly" style="--d:0s" d="M0 8 C-15 -4 -8 -16 0 -7 C8 -16 15 -4 0 8 Z"/></g>
            <g transform="translate(490 305)"><path class="fly" style="--d:1.3s" d="M-13 -8 H13 V9 H-13 Z M-13 -8 L0 2 L13 -8"/></g>
            <g transform="translate(200 345)"><path class="fly" style="--d:2.6s" d="M-6 -6 C-6 -16 9 -15 8 -6 C7 0 0 0 0 7 M0 14 v.5"/></g>
            <g transform="translate(540 340)"><path class="fly" style="--d:3.9s" d="M0 8 C-15 -4 -8 -16 0 -7 C8 -16 15 -4 0 8 Z"/></g>
            <g class="spark"><path d="M95 62 v18 M86 71 h18"/></g>
            <g class="spark" style="--d:.9s"><path d="M640 278 c-18 -14 -10 -30 0 -19 c10 -11 18 5 0 19 Z"/></g>
            <g class="spark" style="--d:1.7s"><path d="M250 38 v14 M243 45 h14"/></g>
            <circle class="pen" r="5"/>
        </svg>

        <h1 class="rj-404-title" style="--in:.3s">{{ __('Page not found') }}</h1>
        <p class="rj-404-desc">{{ __('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.') }}</p>

        <div class="rj-404-actions">
            <a href="{{ url('/') }}" class="rj-404-btn main">{{ __('Back to Home') }} <span aria-hidden="true">→</span></a>
            <a href="{{ url()->previous() }}" class="rj-404-btn" onclick="if (history.length > 1) { history.back(); return false; }">{{ __('Go Back') }}</a>
        </div>
    </div>
</main>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@1&family=Inter:wght@400;600&display=swap');

    .rj-404 { display: flex; align-items: center; justify-content: center; min-height: 82vh; padding: clamp(64px, 9vw, 120px) 20px; background: #faf6f0; color: #2d2418; font-family: 'Inter', sans-serif; text-align: center; }
    .rj-404-wrap { width: 100%; max-width: 720px; }
    .rj-404-art { display: block; width: 100%; max-width: 640px; margin: 0 auto 28px; overflow: visible; cursor: pointer; fill: none; stroke: #b05c3a; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; }
    .rj-404 .pen { fill: #b05c3a; stroke: none; opacity: 0; }
    .rj-404 .dial { transform-origin: 360px 145px; }
    .rj-404 .is-done .dial { animation: rj404-dial 7s ease-in-out 1s infinite; }
    .rj-404 .hang { transform-origin: 360px 245px; }
    .rj-404 .is-done .hang { animation: rj404-swing 3.4s ease-in-out infinite; }
    .rj-404 .face { fill: #b05c3a; fill-opacity: 0; transition: fill-opacity 1.5s; }
    .rj-404 .is-done .face { fill-opacity: .07; }
    .rj-404 .is-done .four { animation: rj404-bob 3s ease-in-out var(--d, 0s) infinite; }
    .rj-404 .arch { stroke-width: 1.4; stroke-dasharray: 6 9; opacity: .3; animation: rj404-march 18s linear infinite; }
    .rj-404 .wave, .rj-404 .fly, .rj-404 .spark { opacity: 0; stroke-width: 2.4; }
    .rj-404 .spark, .rj-404 .fly { transform-box: fill-box; transform-origin: center; }
    .rj-404 .is-done .wave { animation: rj404-wave 7s ease-out var(--d, 0s) infinite; }
    .rj-404 .is-done .fly { animation: rj404-fly 5.2s ease-in-out var(--d, 0s) infinite; }
    .rj-404 .is-done .spark { animation: rj404-spark 3s ease-in-out var(--d, 0s) infinite; }
    .rj-404 .is-ringing { animation: rj404-ring .12s linear 7; }
    .rj-404-wrap > :not(svg) { animation: rj404-rise .8s ease both; animation-delay: var(--in, .6s); }
    .rj-404-title { margin: 0 0 14px; color: #2d2418; font-family: 'Instrument Serif', Georgia, serif; font-style: italic; font-weight: 400; font-size: clamp(36px, 5vw, 60px); line-height: 1.1; }
    .rj-404-desc { max-width: 480px; margin: 0 auto 32px; line-height: 1.7; opacity: .8; }
    .rj-404-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
    .rj-404-btn { padding: 13px 28px; border: 1px solid #e8dcc4; border-radius: 999px; background: #fffdf7; color: #2d2418; font-size: 14.5px; font-weight: 600; text-decoration: none; transition: transform .25s, box-shadow .25s; }
    .rj-404-btn.main { border-color: #b05c3a; background: #b05c3a; color: #fff; box-shadow: 0 10px 24px rgba(176, 92, 58, .28); }
    .rj-404-btn:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(176, 92, 58, .3); }

    /* disk 4, 0, 4 yığır */
    @keyframes rj404-dial { 0%, 14%, 40%, 54%, 100% { transform: rotate(0); } 8% { transform: rotate(120deg); } 26% { transform: rotate(270deg); } 48% { transform: rotate(120deg); } }
    @keyframes rj404-swing { 0%, 100% { transform: rotate(5deg); } 50% { transform: rotate(-5deg); } }
    @keyframes rj404-bob { 50% { transform: translateY(-7px); } }
    @keyframes rj404-march { to { stroke-dashoffset: -150; } }
    @keyframes rj404-wave { 0%, 56%, 80%, 100% { opacity: 0; } 60%, 68%, 76% { opacity: .9; } 64%, 72% { opacity: .15; } }
    @keyframes rj404-fly { 0% { opacity: 0; transform: translateY(20px) scale(.6); } 25% { opacity: .9; } 100% { opacity: 0; transform: translateY(-110px) rotate(14deg) scale(1.2); } }
    @keyframes rj404-ring { 25% { transform: rotate(1.6deg); } 75% { transform: rotate(-1.6deg); } }
    @keyframes rj404-rise { from { opacity: 0; transform: translateY(16px); } }
    @keyframes rj404-spark { 0%, 100% { opacity: .15; transform: scale(.7); } 50% { opacity: 1; transform: scale(1.1); } }
    @media (prefers-reduced-motion: reduce) { .rj-404 *, .rj-404-wrap > * { animation: none !important; } }
    @media (max-width: 640px) { .rj-404-btn { width: 100%; } .rj-404-art { stroke-width: 4; } }
</style>

<script>
(function () {
    var svg = document.querySelector('#rj-404 .rj-404-art');
    if (!svg || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        if (svg) svg.querySelectorAll('.spark').forEach(function (s) { s.style.opacity = 1; });
        return;
    }
    var pen = svg.querySelector('.pen');
    var total = 5000; // çəkilmə müddəti (ms)
    var sum = 0, frame;
    var items = Array.prototype.map.call(svg.querySelectorAll('.ln'), function (el) {
        var len = el.getTotalLength();
        var it = { el: el, len: len, w: Math.pow(len, 0.65) };
        sum += it.w;
        return it;
    });

    function draw() {
        cancelAnimationFrame(frame);
        svg.classList.remove('is-done');
        var at = 0;
        items.forEach(function (it) {
            it.start = at;
            it.dur = it.w / sum * total;
            at += it.dur;
            // boşluq uzunluqdan böyükdür ki, əvvəlcədən nöqtə görünməsin
            it.el.style.strokeDasharray = it.len + ' ' + (it.len + 10);
            it.el.style.strokeDashoffset = it.len + 5;
        });
        var t0 = null;
        frame = requestAnimationFrame(function tick(now) {
            if (t0 === null) t0 = now;
            var time = now - t0;
            items.forEach(function (it) {
                var t = Math.min(1, (time - it.start) / it.dur);
                if (t <= 0) return;
                it.el.style.strokeDashoffset = it.len * (1 - t);
                if (t < 1) {
                    var p = it.el.getPointAtLength(it.len * t);
                    pen.setAttribute('cx', p.x);
                    pen.setAttribute('cy', p.y);
                    pen.style.opacity = 1;
                }
            });
            if (time < total) {
                frame = requestAnimationFrame(tick);
                return;
            }
            items.forEach(function (it) { it.el.style.strokeDasharray = 'none'; });
            pen.style.opacity = 0;
            svg.classList.add('is-done');
        });
    }

    // klikləyəndə telefon zəng çalır, ikiqat klikdə rəsm yenidən çəkilir
    svg.addEventListener('click', function () {
        svg.classList.remove('is-ringing');
        svg.getBoundingClientRect();
        svg.classList.add('is-ringing');
    });
    svg.addEventListener('dblclick', draw);
    draw();
})();
</script>
@endsection