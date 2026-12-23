@php
    $uid = 'lbguests_' . substr(md5(uniqid('', true)), 0, 8);

    $ghost   = trim((string) ($settings['ghost_title'] ?? ''));
    $script  = trim((string) ($settings['script_title'] ?? ''));
    $leftH   = trim((string) ($settings['left_heading'] ?? ''));
    $intro   = trim((string) ($settings['right_intro'] ?? ''));
    $emph    = trim((string) ($settings['emphasis'] ?? ''));
    $sub     = trim((string) ($settings['sub_text'] ?? ''));
    $ctaL    = trim((string) ($settings['cta_label'] ?? ''));
    $ctaU    = trim((string) ($settings['cta_url'] ?? '#')) ?: '#';

    $bg      = $settings['bg_color']     ?? '#faf6f0';
    $ghostC  = $settings['ghost_color']  ?? '#e8d5c4';
    $scriptC = $settings['script_color'] ?? '#b05c3a';
    $textC   = $settings['text_color']   ?? '#2d2418';
    $accentC = $settings['accent_color'] ?? '#8b2635';
    $cardBg  = $settings['card_bg']      ?? '#f5ede0';
    $cardBd  = $settings['card_border']  ?? '#e8dcc4';
    $speed   = max(0.2, min(2, (float) ($settings['reveal_speed'] ?? 0.7)));

    $cards = [];
    for ($i = 1; $i <= 3; $i++) {
        $n = trim((string) ($settings["card{$i}_name"] ?? ''));
        $r = trim((string) ($settings["card{$i}_role"] ?? ''));
        $q = trim((string) ($settings["card{$i}_quote"] ?? ''));
        $m = trim((string) ($settings["card{$i}_meta"] ?? ''));
        if ($n !== '' || $q !== '') {
            $cards[] = ['name' => $n, 'role' => $r, 'quote' => $q, 'meta' => $m];
        }
    }
@endphp

<section class="rj-lb-guests" id="{{ $uid }}" style="background-color: {{ $bg }}; color: {{ $textC }}; --speed: {{ $speed }}s;">
    <script>document.currentScript.parentNode.classList.add('anim');</script>

    {{-- Başlıq --}}
    <div class="rj-lb-g-head">
        @if($ghost !== '')
            <div class="rj-lb-g-ghost" style="color: {{ $ghostC }};">{{ $ghost }}</div>
        @endif
        @if($script !== '')
            <div class="rj-lb-g-script" data-full="{{ $script }}" style="color: {{ $scriptC }};">{{ $script }}</div>
        @endif
    </div>

    {{-- Intro --}}
    @if($leftH !== '' || $intro !== '' || $emph !== '' || $sub !== '')
        <div class="rj-lb-g-intro">
            @if($leftH !== '')
                <h3 class="rj-lb-g-left">{{ $leftH }}</h3>
            @endif
            @if($intro !== '' || $emph !== '' || $sub !== '')
                <div class="rj-lb-g-right">
                    @if($intro !== '')<p>{{ $intro }}</p>@endif
                    @if($emph !== '')<p class="rj-lb-g-emph" style="color: {{ $accentC }};">{{ $emph }}</p>@endif
                    @if($sub !== '')<p class="rj-lb-g-sub">{{ $sub }}</p>@endif
                </div>
            @endif
        </div>
    @endif

    {{-- Kartlar --}}
    @if(!empty($cards))
        <div class="rj-lb-g-cards">
            @foreach($cards as $idx => $c)
                <article class="rj-lb-g-card" data-reveal="{{ $idx + 1 }}"
                         style="background-color: {{ $cardBg }}; border-color: {{ $cardBd }};">
                    @if($c['role'] !== '')
                        <span class="rj-lb-g-role" style="color: {{ $accentC }};">{{ $c['role'] }}</span>
                    @endif
                    @if($c['quote'] !== '')
                        <p class="rj-lb-g-quote">"{{ $c['quote'] }}"</p>
                    @endif
                    <footer class="rj-lb-g-foot">
                        @if($c['name'] !== '')
                            <strong class="rj-lb-g-name">{{ $c['name'] }}</strong>
                        @endif
                        @if($c['meta'] !== '')
                            <span class="rj-lb-g-meta">{{ $c['meta'] }}</span>
                        @endif
                    </footer>
                </article>
            @endforeach
        </div>
    @endif

    {{-- CTA --}}
    @if($ctaL !== '')
        <div class="rj-lb-g-cta">
            <a href="{{ $ctaU }}" class="rj-lb-g-link" style="color: {{ $accentC }};">
                {{ $ctaL }}
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    @endif

    <script>
    (function () {
        var root = document.getElementById(@js($uid));
        if (!root) return;

        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var scriptEl = root.querySelector('.rj-lb-g-script');

        function typeScript() {
            if (!scriptEl) return;
            var full = scriptEl.getAttribute('data-full') || '';
            if (reduce) { scriptEl.textContent = full; return; }
            scriptEl.textContent = '';
            var i = 0;
            var step = function () {
                scriptEl.textContent = full.slice(0, ++i);
                if (i < full.length) setTimeout(step, 90);
            };
            step();
        }

        function go() {
            root.classList.add('is-in');
            setTimeout(typeScript, 400);
        }

        if (reduce || !('IntersectionObserver' in window)) {
            go();
            return;
        }

        var io = new IntersectionObserver(function (e) {
            if (e[0].isIntersecting) { go(); io.disconnect(); }
        }, { threshold: 0.2 });

        io.observe(root);
        setTimeout(go, 4000);
    })();
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Dancing+Script:wght@700&family=Inter:wght@400;500;600&display=swap');

        #{{ $uid }}.rj-lb-guests {
            width: 100%;
            padding: clamp(48px, 8vw, 110px) clamp(16px, 4vw, 48px);
            box-sizing: border-box;
            font-family: 'Inter', var(--rj-font-body, sans-serif);
            overflow: hidden;
        }

        /* ---- Başlıq ---- */
        #{{ $uid }} .rj-lb-g-head {
            text-align: center;
            margin-bottom: clamp(32px, 5vw, 64px);
            position: relative;
        }

        #{{ $uid }} .rj-lb-g-ghost {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: clamp(70px, 16vw, 220px);
            line-height: 0.9;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            user-select: none;
        }

        #{{ $uid }} .rj-lb-g-script {
            font-family: 'Dancing Script', cursive;
            font-weight: 700;
            font-size: clamp(40px, 7vw, 96px);
            line-height: 1;
            margin-top: -0.15em;
            position: relative;
            z-index: 2;
            display: inline-block;
            min-height: 1em;
        }

        #{{ $uid }}.anim .rj-lb-g-script::after {
            content: "";
            display: inline-block;
            width: 3px;
            height: 0.7em;
            background: {{ $scriptC }};
            margin-left: 4px;
            vertical-align: baseline;
            animation: lbGcaret 1s steps(2) infinite;
        }

        @keyframes lbGcaret { 50% { opacity: 0; } }

        /* ---- Intro ---- */
        #{{ $uid }} .rj-lb-g-intro {
            max-width: 1100px;
            margin: 0 auto clamp(40px, 6vw, 80px);
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: clamp(24px, 4vw, 64px);
            align-items: start;
        }

        #{{ $uid }} .rj-lb-g-left {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 700;
            font-size: clamp(17px, 1.8vw, 24px);
            line-height: 1.4;
            margin: 0;
        }

        #{{ $uid }} .rj-lb-g-right p {
            font-size: clamp(13px, 1vw, 15px);
            line-height: 1.7;
            margin: 0 0 14px;
            opacity: 0.9;
        }

        #{{ $uid }} .rj-lb-g-emph {
            font-weight: 700;
            font-style: italic;
            font-size: clamp(15px, 1.3vw, 19px) !important;
        }

        #{{ $uid }} .rj-lb-g-sub {
            opacity: 0.75;
        }

        /* ---- Kartlar ---- */
        #{{ $uid }} .rj-lb-g-cards {
            max-width: 1200px;
            margin: 0 auto clamp(32px, 5vw, 56px);
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: clamp(16px, 2.5vw, 32px);
        }

        #{{ $uid }} .rj-lb-g-card {
            border: 1px solid;
            border-radius: 14px;
            padding: clamp(20px, 2.5vw, 32px);
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: transform 0.35s cubic-bezier(.2,.7,.2,1), box-shadow 0.35s ease, border-color 0.3s ease;
        }

        #{{ $uid }} .rj-lb-g-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(45, 36, 24, 0.1);
            border-color: {{ $accentC }};
        }

        #{{ $uid }} .rj-lb-g-role {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        #{{ $uid }} .rj-lb-g-quote {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: clamp(15px, 1.2vw, 18px);
            line-height: 1.55;
            margin: 0;
            flex: 1;
        }

        #{{ $uid }} .rj-lb-g-foot {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-top: 12px;
            border-top: 1px solid {{ $cardBd }};
        }

        #{{ $uid }} .rj-lb-g-name {
            font-weight: 700;
            font-size: 14px;
        }

        #{{ $uid }} .rj-lb-g-meta {
            font-size: 12px;
            opacity: 0.7;
            transition: transform 0.3s ease;
        }

        #{{ $uid }} .rj-lb-g-card:hover .rj-lb-g-meta {
            transform: translateX(6px);
        }

        /* ---- CTA ---- */
        #{{ $uid }} .rj-lb-g-cta {
            text-align: center;
        }

        #{{ $uid }} .rj-lb-g-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-style: italic;
            font-size: 15px;
            letter-spacing: 0.04em;
            text-decoration: none;
            transition: gap 0.25s ease, opacity 0.2s ease;
        }

        #{{ $uid }} .rj-lb-g-link:hover { gap: 14px; opacity: 0.85; }

        /* ---- Reveal ---- */
        #{{ $uid }}.anim .rj-lb-g-ghost {
            opacity: 0;
            transform: translateY(20px);
        }
        #{{ $uid }}.anim.is-in .rj-lb-g-ghost {
            opacity: 1;
            transform: none;
            transition: opacity 1.2s ease, transform 1.2s cubic-bezier(.2,.7,.2,1);
        }

        #{{ $uid }}.anim .rj-lb-g-intro,
        #{{ $uid }}.anim .rj-lb-g-cta {
            opacity: 0;
            transform: translateY(16px);
        }
        #{{ $uid }}.anim.is-in .rj-lb-g-intro {
            opacity: 1; transform: none;
            transition: opacity var(--speed) ease .2s, transform var(--speed) cubic-bezier(.2,.7,.2,1) .2s;
        }
        #{{ $uid }}.anim.is-in .rj-lb-g-cta {
            opacity: 1; transform: none;
            transition: opacity var(--speed) ease 1s, transform var(--speed) cubic-bezier(.2,.7,.2,1) 1s;
        }

        #{{ $uid }}.anim .rj-lb-g-card {
            opacity: 0;
            transform: translateY(22px);
        }
        #{{ $uid }}.anim.is-in .rj-lb-g-card {
            opacity: 1; transform: none;
            transition: opacity var(--speed) ease, transform var(--speed) cubic-bezier(.2,.7,.2,1),
                        box-shadow 0.35s ease, border-color 0.3s ease;
        }
        #{{ $uid }}.anim.is-in .rj-lb-g-card[data-reveal="1"] { transition-delay: .45s; }
        #{{ $uid }}.anim.is-in .rj-lb-g-card[data-reveal="2"] { transition-delay: .6s; }
        #{{ $uid }}.anim.is-in .rj-lb-g-card[data-reveal="3"] { transition-delay: .75s; }

        /* ---- Responsive ---- */
        @media (max-width: 900px) {
            #{{ $uid }} .rj-lb-g-intro { grid-template-columns: 1fr; gap: 20px; }
            #{{ $uid }} .rj-lb-g-cards { grid-template-columns: 1fr; }
        }

        @media (prefers-reduced-motion: reduce) {
            #{{ $uid }}.anim .rj-lb-g-ghost,
            #{{ $uid }}.anim .rj-lb-g-intro,
            #{{ $uid }}.anim .rj-lb-g-cta,
            #{{ $uid }}.anim .rj-lb-g-card {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
            #{{ $uid }}.anim .rj-lb-g-script::after { display: none; }
            #{{ $uid }} .rj-lb-g-card:hover { transform: none; }
            #{{ $uid }} .rj-lb-g-card:hover .rj-lb-g-meta { transform: none; }
        }
    </style>
</section>