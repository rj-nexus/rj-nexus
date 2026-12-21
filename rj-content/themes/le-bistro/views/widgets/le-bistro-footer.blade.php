{{-- Footer əlavəsi: </style> teqindən sonra @include edin ($uid footer-dən gəlir) --}}
<style>
    /* Fransız markizi (tente) */
    #{{ $uid }}.rj-lb-footer { padding-top: 104px; }
    #{{ $uid }}.rj-lb-footer::after {
        content: ''; position: absolute; top: 0; left: 0; right: 0; height: 40px;
        background: repeating-linear-gradient(90deg, #f5ede0 0 40px, var(--rj-secondary, #8b2635) 40px 80px);
        -webkit-mask: linear-gradient(#000 0 0) top / 100% 20px no-repeat,
                      radial-gradient(circle at 20px 0, #000 19.5px, transparent 20px) 0 20px / 40px 20px repeat-x;
        mask: linear-gradient(#000 0 0) top / 100% 20px no-repeat,
              radial-gradient(circle at 20px 0, #000 19.5px, transparent 20px) 0 20px / 40px 20px repeat-x;
    }

    /* Kursoru izləyən şam işığı */
    #{{ $uid }}.rj-lb-footer::before {
        background-image: radial-gradient(420px circle at var(--mx, 50%) var(--my, 30%), rgba(255, 184, 92, .13), transparent 70%);
    }

    /* Loqo ətrafında fırlanan nöqtəli halqa */
    #{{ $uid }} .rj-lb-footer-logo { position: relative; padding: 34px; }
    #{{ $uid }} .rj-lb-footer-logo::before {
        content: ''; position: absolute; top: 50%; left: 50%; width: 180px; height: 180px; margin: -90px;
        border: 2px dotted rgba(201, 169, 97, .45); border-radius: 50%;
        animation: lbSpin 60s linear infinite;
    }
    #{{ $uid }} .rj-lb-footer-logo:hover::before { border-color: var(--rj-primary, #c9a961); animation-duration: 12s; }
    #{{ $uid }} .rj-lb-ornament-diamond { animation: lbSpin 8s linear infinite; }

    /* Menyu: restoran kartındakı kimi nöqtəli xətt */
    #{{ $uid }} .rj-lb-footer-menu a { display: flex; font-family: var(--rj-font-heading, 'Playfair Display', serif); }
    #{{ $uid }} .rj-lb-footer-menu a::after {
        content: ''; flex: 1; max-width: 0; border-bottom: 2px dotted var(--rj-primary, #c9a961);
        transition: max-width .45s ease;
    }
    #{{ $uid }} .rj-lb-footer-menu a:is(:hover, :focus-visible)::after { max-width: 120px; }

    /* Rəy və xəritə düymələri */
    #{{ $uid }} .rj-lb-footer-social::after { content: ''; order: 1; flex-basis: 100%; }
    #{{ $uid }} .rj-lb-review-link {
        order: 2; width: auto; height: 42px; padding: 0 16px; gap: 9px; border-radius: 22px;
        opacity: 1; text-decoration: none; font-size: 13px; font-weight: 600;
    }
    #{{ $uid }} .rj-lb-review-link svg { display: none; }
    #{{ $uid }} .rj-lb-review-link::before { content: ''; width: 20px; height: 20px; background: currentColor; }
    #{{ $uid }} .rj-lb-review-link::after { content: attr(aria-label); }

    #{{ $uid }} [aria-label="Tripadvisor"]::before { --logo: url('https://cdn.jsdelivr.net/npm/simple-icons@15.22.0/icons/tripadvisor.svg'); }
    #{{ $uid }} [aria-label="Google"]::before { --logo: url('https://cdn.jsdelivr.net/npm/simple-icons@15.22.0/icons/googlemaps.svg'); }
    #{{ $uid }} :is([aria-label="Tripadvisor"], [aria-label="Google"])::before {
        -webkit-mask: var(--logo) center / contain no-repeat; mask: var(--logo) center / contain no-repeat;
    }
    #{{ $uid }} [aria-label="Google"]::after { content: 'Google Maps'; }
    #{{ $uid }} [aria-label="Yandex"]::after { content: 'Yandex Maps'; }
    /* Yandex: rəsmi loqo faylını bu ünvana qoyun */
    #{{ $uid }} [aria-label="Yandex"]::before {
        background: url('{{ asset('images/brands/yandex-maps.svg') }}') center / contain no-repeat;
    }

    #{{ $uid }} [aria-label="Tripadvisor"]:hover { background: #34e0a1; border-color: #34e0a1; color: #000; }
    #{{ $uid }} [aria-label="Google"]:hover { background: #1a73e8; border-color: #1a73e8; color: #fff; }
    #{{ $uid }} [aria-label="Yandex"]:hover { background: #fff; border-color: #fc3f1d; color: #000; }

    /* "Açıqdır" neon lövhəsi */
    #{{ $uid }} .rj-lb-footer-hours[data-status]::after {
        content: attr(data-status); align-self: flex-end; margin-top: 8px; padding: 6px 16px;
        border: 1px solid currentColor; border-radius: 4px; font-style: italic;
        font-family: var(--rj-font-heading, 'Playfair Display', serif); color: #a8998a;
    }
    #{{ $uid }} .rj-lb-footer-hours[data-open="1"]::after {
        color: #ffd58a; text-shadow: 0 0 8px #ffae34; box-shadow: 0 0 14px rgba(255, 174, 52, .45);
        animation: lbNeon 5s infinite;
    }

    @keyframes lbSpin { to { transform: rotate(360deg); } }
    @keyframes lbNeon { 0%, 92%, 96%, 100% { opacity: 1; } 94%, 98% { opacity: .45; } }

    @media (max-width: 968px) {
        #{{ $uid }} .rj-lb-footer-hours[data-status]::after { align-self: flex-start; }
    }
    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} *, #{{ $uid }} *::before, #{{ $uid }} *::after { animation: none !important; transition: none !important; }
    }
</style>

<script>
(() => {
    const footer = document.getElementById(@json($uid));
    if (!footer) return;

    footer.addEventListener('pointermove', e => {
        const r = footer.getBoundingClientRect();
        footer.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        footer.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });

    // İş saatları: Çərşənbə axşamı – Bazar, 18:00–23:00
    const TIME_ZONE = 'Europe/Paris'; // Bakı üçün: 'Asia/Baku'
    const hours = footer.querySelector('.rj-lb-footer-hours');
    const update = () => {
        const p = Object.fromEntries(new Intl.DateTimeFormat('en-GB', {
            timeZone: TIME_ZONE, weekday: 'short', hour: '2-digit', hourCycle: 'h23'
        }).formatToParts(new Date()).map(x => [x.type, x.value]));
        const open = p.weekday !== 'Mon' && +p.hour >= 18 && +p.hour < 23;
        hours.dataset.open = open ? '1' : '0';
        hours.dataset.status = open ? @json(__('Open now')) : @json(__('Closed now'));
    };
    if (hours) { update(); setInterval(update, 60000); }
})();
</script>