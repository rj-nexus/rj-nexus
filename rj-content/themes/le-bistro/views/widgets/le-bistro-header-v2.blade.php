/* ---- RTL (Arabic, Hebrew, Persian...) ---- */
.rj-lb3-actions { margin-left: 0; margin-inline-start: auto; }
.rj-lb3-drop { left: auto; inset-inline-start: 0; }
.rj-lb3-lang-menu { right: auto; inset-inline-end: 0; }
.rj-lb3-lang-name { text-align: start; }

.rj-lb3-drop-link:hover,
.rj-lb3-drop-link:focus-visible,
.rj-lb3-drop-link.is-current { padding-left: 22px; padding-inline-start: 28px; }

[dir="rtl"] .rj-lb3 .rj-lb3-link,
[dir="rtl"] .rj-lb3 .rj-lb3-btn,
[dir="rtl"] .rj-lb3 .rj-lb3-lang-btn { letter-spacing: 0; }

@media (max-width: 1024px) {
    .rj-lb3-drop { padding: 0; padding-inline-start: 14px; padding-bottom: 10px; }
    .rj-lb3-drop-link:hover,
    .rj-lb3-drop-link:focus-visible,
    .rj-lb3-drop-link.is-current { padding-left: 0; padding-inline-start: 6px; }
}