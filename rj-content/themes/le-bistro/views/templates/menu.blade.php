/* Açılan kartdakı qiymət siyahıdakı şriftlə eyni olsun */
.lb-pop-price,.lb-pop-price s,.lb-pop-stat b,.lb-price-variant .amount{font-family:var(--lb-font-body);font-variant-numeric:lining-nums tabular-nums}
.lb-pop-price{font-size:18px;font-weight:700;line-height:1.3;white-space:nowrap;inset-inline:auto 20px}

/* RTL dillər */
.lb-pop-close{inset-inline:auto 10px}
.lb-hero-intro{text-align:start}
.lb-pop-note{padding:0;padding-inline-start:12px;border-left:0;border-inline-start:2px solid var(--lb-gold)}
.lb-category-title::after{inset-inline:0 auto}

/* Uzun adlar ekrandan çıxmasın */
.lb-category-title,.lb-item-name,.lb-pop-title{overflow-wrap:anywhere}
.lb-ghost-title{font-size:clamp(64px,20vw,280px)}
.lb-script-subtitle{font-size:clamp(44px,12vw,160px)}
.lb-category-title{font-size:clamp(30px,6vw,90px)}

/* Kiçik noutbuk və yatay planşet */
@media(min-width:901px) and (max-width:1100px){.lb-menu-grid{grid-template-columns:repeat(2,1fr)}}

/* Mobil və planşetdə alttan açılan kart */
.lb-pop.is-sheet{max-width:560px;margin-inline:auto}
.lb-pop.is-sheet .lb-pop-hero{height:auto;aspect-ratio:4/3;max-height:38vh;max-height:38dvh}