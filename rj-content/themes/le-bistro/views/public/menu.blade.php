<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu — Le Bistro</title>
    
    {{-- Fontlar --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Dancing+Script:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* ---------- ƏSAS DƏYİŞƏNLƏR ---------- */
        :root {
            --bg-color: #faf6f0;
            --text-color: #2d2418;
            --ghost-color: #e8d5c4;
            --accent-color: #b05c3a;
            --gold-color: #c9a961;
            
            --font-heading: 'Playfair Display', serif;
            --font-script: 'Dancing Script', cursive;
            --font-body: 'Inter', sans-serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: var(--font-body);
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ---------- HERO HİSSƏSİ ---------- */
        .menu-hero {
            position: relative;
            padding: clamp(80px, 12vh, 140px) clamp(20px, 5vw, 80px) clamp(40px, 6vh, 80px);
            text-align: center;
            overflow: hidden;
        }

        /* Yuxarıda incə qızılı xətt */
        .menu-hero::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--gold-color), transparent);
        }

        /* Böyük solğun "MENU" yazısı */
        .ghost-title {
            font-family: var(--font-heading);
            font-weight: 900;
            font-size: clamp(90px, 20vw, 280px);
            line-height: 0.85;
            letter-spacing: 0.02em;
            color: var(--ghost-color);
            text-transform: uppercase;
            margin-bottom: -30px; /* Script yazı ilə üst-üstə düşməsi üçün */
            position: relative;
            z-index: 1;
            user-select: none;
        }

        /* Script "Le Menu" yazısı */
        .script-subtitle {
            font-family: var(--font-script);
            font-weight: 700;
            font-size: clamp(60px, 12vw, 160px);
            line-height: 1.1;
            color: var(--accent-color);
            position: relative;
            z-index: 2;
            margin-bottom: clamp(40px, 6vh, 80px);
        }

        /* İki sütunlu intro mətn */
        .hero-intro {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: clamp(30px, 5vw, 80px);
            text-align: left;
            position: relative;
            z-index: 2;
        }

        .hero-intro h3 {
            font-family: var(--font-heading);
            font-style: italic;
            font-weight: 700;
            font-size: clamp(18px, 1.6vw, 22px);
            color: var(--text-color);
            margin-bottom: 16px;
            line-height: 1.3;
        }

        .hero-intro p {
            font-size: clamp(14px, 1vw, 15px);
            line-height: 1.7;
            color: var(--text-color);
            opacity: 0.85;
            margin-bottom: 16px;
        }

        .hero-intro p:last-child {
            margin-bottom: 0;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 768px) {
            .hero-intro {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>

    {{-- HERO SECTION --}}
    <section class="menu-hero">
        <div class="ghost-title">Menu</div>
        <div class="script-subtitle">Le Menu</div>

        <div class="hero-intro">
            <div>
                <h3>Explore our carefully curated dishes</h3>
                <p>Every plate tells a story — crafted with seasonal ingredients, rooted in French bistro tradition, and served with warmth.</p>
            </div>
            <div>
                <p>We work with local producers and trusted roasters to bring you honest, flavourful food. From our signature blends to daily specials, each item is prepared with care by our kitchen team.</p>
                <p>Coffee is not your cup of tea? Try our white drinks — chai, matcha — our teas, fresh drinks and selected juices.</p>
            </div>
        </div>
    </section>

    {{-- GRID HİSSƏSİ (Addım 4-də bura əlavə olunacaq) --}}
    {{-- @include('le-bistro::public.menu-grid') --}}

</body>
</html>