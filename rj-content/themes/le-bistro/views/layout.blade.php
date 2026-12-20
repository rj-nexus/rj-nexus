{{-- Wine glass that follows the mouse. Styles (.rj-cursor-glass, .rj-cursor-drop) live in layout.blade.php --}}
<script>
(function () {
    // touch devices: CSS hides it anyway, so don't even build it
    if (window.matchMedia('(hover: none), (pointer: coarse)').matches) return;

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---- build the glass ----
    var glass = document.createElement('div');
    glass.className = 'rj-cursor-glass';
    glass.setAttribute('aria-hidden', 'true');
    glass.style.transformOrigin = '50% 92%';
    glass.innerHTML =
        '<svg viewBox="0 0 100 120" aria-hidden="true">' +
            '<defs><clipPath id="rj-cg-clip"><path d="M30 14 Q30 52 50 56 Q70 52 70 14 Z"/></clipPath></defs>' +
            '<g clip-path="url(#rj-cg-clip)">' +
                '<g class="rj-cg-winebox" style="transform-origin:50px 40px">' +
                    '<path class="rj-cg-wine" d="M-30 34 Q20 30 50 34 T130 34 V90 H-30 Z"/>' +
                '</g>' +
            '</g>' +
            '<path class="rj-cg-line" d="M30 14 Q30 52 50 56 Q70 52 70 14"/>' +
            '<ellipse class="rj-cg-line rj-cg-rim" cx="50" cy="14" rx="20" ry="4.5"/>' +
            '<line class="rj-cg-line" x1="50" y1="56" x2="50" y2="100"/>' +
            '<ellipse class="rj-cg-line" cx="50" cy="104" rx="16" ry="4"/>' +
        '</svg>';
    document.body.appendChild(glass);
    var wine = glass.querySelector('.rj-cg-winebox');

    // ---- state ----
    var px = 0, py = 0;          // target (mouse + offset)
    var x = 0, y = 0;            // glass position (eased)
    var rot = 0, wr = 0, wv = 0; // glass tilt, wine tilt, wine velocity
    var shown = false, raf = null, tick = 0;
    var drops = [];

    function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

    function spawn(vx, vy) {
        if (drops.length > 22) return;
        var el = document.createElement('div');
        el.className = 'rj-cursor-drop';
        var s = 3 + Math.random() * 3;
        el.style.width = el.style.height = s + 'px';
        document.body.appendChild(el);
        drops.push({
            el: el,
            x: x + 20 + (Math.random() - 0.5) * 14,   // near the rim
            y: y + 4,
            vx: -vx * 0.35 + (Math.random() - 0.5) * 4,
            vy: -(2 + Math.random() * 3),
            life: 1
        });
    }

    function frame() {
        raf = null;
        var dx = px - x, dy = py - y;
        var vx = dx * 0.22, vy = dy * 0.22;
        x += vx; y += vy;
        var speed = Math.sqrt(vx * vx + vy * vy);

        // glass leans into the movement
        rot += (clamp(vx * 2.2, -28, 28) - rot) * 0.18;

        if (!reduce) {
            // wine sloshes with a little spring
            wv += ((-rot * 1.6) - wr) * 0.18;
            wv *= 0.82;
            wr += wv;
            wine.style.transform = 'rotate(' + wr.toFixed(2) + 'deg)';

            // fast move = splash
            tick++;
            if (shown && speed > 9 && tick % 2 === 0) spawn(vx, vy);
        }

        glass.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,0) rotate(' + rot.toFixed(2) + 'deg)';

        // drops
        for (var i = drops.length - 1; i >= 0; i--) {
            var d = drops[i];
            d.vy += 0.35;
            d.x += d.vx; d.y += d.vy;
            d.life -= 0.03;
            if (d.life <= 0 || d.y > window.innerHeight) {
                d.el.remove();
                drops.splice(i, 1);
            } else {
                d.el.style.opacity = d.life.toFixed(2);
                d.el.style.transform = 'translate3d(' + d.x.toFixed(1) + 'px,' + d.y.toFixed(1) + 'px,0)';
            }
        }

        var busy = Math.abs(dx) > 0.1 || Math.abs(dy) > 0.1 || Math.abs(rot) > 0.05 ||
                   Math.abs(wv) > 0.01 || Math.abs(wr) > 0.05 || drops.length > 0;
        if (busy) raf = requestAnimationFrame(frame);
    }
    function kick() { if (!raf) raf = requestAnimationFrame(frame); }

    function show() { shown = true; glass.classList.add('rj-on'); }
    function hide() { shown = false; glass.classList.remove('rj-on'); }

    window.addEventListener('pointermove', function (e) {
        if (e.pointerType === 'touch') return;
        px = e.clientX + 14;
        py = e.clientY + 14;
        if (!shown) { x = px; y = py; show(); }
        kick();
    }, { passive: true });

    document.addEventListener('mouseleave', hide);
    document.addEventListener('mouseenter', function () { if (px || py) show(); });
    window.addEventListener('blur', hide);
})();
</script>