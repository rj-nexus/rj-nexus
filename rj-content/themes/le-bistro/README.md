<div align="center">

# Le Bistro

**A warm, editorial, builder-first restaurant theme for [RJ Nexus](https://rjnexus.org)**

Parisian elegance, hand-drawn line art and scroll-driven storytelling for bistros, cafés and fine dining.

![Version](https://img.shields.io/badge/version-1.2.1-B05C3A)
![RJ Nexus](https://img.shields.io/badge/RJ%20Nexus-%E2%89%A5%201.13-B05C3A)
![PHP](https://img.shields.io/badge/PHP-%E2%89%A5%208.2-777BB4)
![License](https://img.shields.io/badge/license-AGPL--3.0-2D2418)

</div>

> [!NOTE]
> **Stable release.** On activation Le Bistro creates its database tables and starter content, and gives you 30+ widgets to build with in RJ Builder, from cinematic video banners to a 360° tour and an animated "Our Story" book.

---

## Contents

- [Overview](#overview)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Theme structure](#theme-structure)
- [Widgets](#widgets)
- [Admin panel](#admin-panel)
- [Page templates](#page-templates)
- [Multilingual](#multilingual)
- [Design system](#design-system)
- [Form Builder integration](#form-builder-integration)
- [Performance and accessibility](#performance-and-accessibility)
- [Security](#security)
- [Tips and troubleshooting](#tips-and-troubleshooting)
- [Changelog](#changelog)
- [Support](#support)
- [Credits](#credits)
- [License](#license)

## Overview

Le Bistro is a self-hosted theme for the RJ Nexus CMS. It ships with:

- **30+ widgets**, from hero animations and 360° tours to multi-channel contact forms and a global review platform grid.
- **Admin CRUD** for **Guests** (testimonials) and **Countries**, with translated content.
- **Menu management** with categories, items and tags, translated per language.
- **Animated SVG line art**: portraits, a page-flipping book, coffee cups with drifting steam and architectural sketches, many of them driven by scroll.
- **Safe upgrades**: existing installations keep their data.
- **Full translatability**: every interface string is wrapped in `__()`.

Visual language:

- Cream palette (`#faf6f0`) with a terracotta accent (`#b05c3a`).
- Playfair Display and Instrument Serif for editorial headings, Dancing Script and Sacramento for handwritten accents, Inter for body text.
- Hand-drawn sketch backgrounds, thin accent lines and the four-point star mark.
- Scroll-reveal typography where words light up one by one.
- No emoji. Every icon is inline SVG.

## Requirements

| Requirement | Minimum |
|-------------|---------|
| RJ Nexus | 1.13 |
| Laravel | 12.x |
| PHP | 8.2 (8.5 recommended) |
| MySQL | 8.0 |
| PHP extensions | `gd`, `fileinfo`, `zip`, `mbstring`, `json` |

Optional:

- **Form Builder plugin** (`rj-plugin-form-builder`), required for the *Contact Form* widget.
- `upload_max_filesize` and `post_max_size` of 64 MB or more for media uploads.

## Installation

1. Put the theme into `rj-content/themes/le-bistro/`:

   ```bash
   cd rj-content/themes
   git clone https://github.com/rj-nexus/le-bistro.git
   ```

2. Go to **Admin > Appearance > Themes**.
3. Find **Le Bistro** and click **Activate**.
4. On first activation the theme:
   - runs its migrations (`lb_countries`, `lb_guests`, `lb_guests_translations`, `lb_guest_media`, `lb_menu_*`);
   - imports starter content once, guarded by the `le_bistro_starter_content_imported` option.
5. Open **Admin > Le Bistro** to manage the menu and **Admin > Guests** to manage testimonials.

Migrations are executed by `LeBistroServiceProvider::maybeRunMigrations()`. They run only while `le-bistro` is the active theme and are guarded by `Schema::hasTable()`, so running them again is safe.

## Configuration

Everything is configured in the RJ Builder widget schema and in **Admin > Appearance**. No `.env` or config file editing is required.

### Theme options

| Option | Purpose |
|--------|---------|
| `frontend_theme` | Active theme slug (`le-bistro`) |
| `le_bistro_starter_content_imported` | Starter content seed flag |
| `le_bistro_install_migrations_done` | Migration completion flag |

### Global variables

The theme uses CSS variables and respects the color presets from **Admin > Appearance > Colors**:

```css
--rj-primary       /* Primary brand color */
--rj-secondary     /* Secondary accent */
--rj-footer-bg     /* Footer background */
--rj-font-heading  /* Heading font */
--rj-font-body     /* Body font */
```

Every widget also exposes its own color controls on top of these globals.

## Theme structure

```text
le-bistro/
├── routes/
│   ├── admin.php          # Admin routes (menu, guests, countries)
│   └── web.php            # Frontend routes
├── src/
│   ├── Controllers/
│   │   └── Admin/
│   │       ├── LeBistroMenuController.php
│   │       └── LeBistroGuestsController.php
│   ├── Migrations/        # Consolidated migrations
│   ├── Models/            # Eloquent models (lb_* prefix)
│   ├── Services/
│   │   └── LeBistroStarterContent.php
│   ├── Widgets/           # Widget classes
│   └── LeBistroServiceProvider.php
├── views/
│   ├── admin/             # Admin CRUD views
│   ├── errors/            # Theme-level error pages
│   ├── partials/          # Reusable Blade partials
│   ├── templates/         # Page templates (contact, full-width, landing, menu)
│   ├── widgets/           # Widget Blade views
│   ├── archive.blade.php
│   ├── home.blade.php
│   ├── layout.blade.php
│   ├── single-page.blade.php
│   └── single-post.blade.php
├── theme.json             # Theme manifest
├── CHANGELOG.md
├── LICENSE
└── README.md
```

## Widgets

All widgets are registered in `LeBistroServiceProvider::registerWidgets()` and appear under **RJ Builder > Add Widget > Le Bistro**.

### Heroes and statements

| Widget | ID | Description |
|--------|----|-------------|
| Hero | `le-bistro-hero` | Cinematic three-image hero with scroll-triggered fragmentation. |
| Hero V3 | `le-bistro-hero-v3` | Statement hero with a hand-drawn background, script title and a two-column text. Sticker icons float and react to the cursor. |
| Custom Hero | `le-bistro-custom-hero` | Hero layout with configurable elements. |
| Filled Hero | `le-bistro-filled-hero` | Every letter of the headline is a window to its own photo. Long text shrinks to fit. |
| Season Hero | `le-bistro-season-hero` | Script headline with a croissant, a steaming coffee cup and aligned link buttons. |
| Video Hero | `le-bistro-video-hero` | Rounded background video hero. |
| Video Hero V2 | `le-bistro-video-hero-v2` | Banner that grows from the center to the edges, with the video requested as soon as the page loads. |
| Video Cover | `le-bistro-video-cover` | Fullscreen video with a coffee-cup play button. Supports YouTube, Vimeo, Dailymotion, Wistia, files and custom embeds. |
| Statement | `le-bistro-statement` | Two-column, script-headed statement block. |

### Story and corporate

| Widget | ID | Description |
|--------|----|-------------|
| About | `le-bistro-about` | Line-drawn portrait with an animated ribbon and text. |
| Our Story | `le-bistro-our-story` | Script headline, a continuously turning line-art book and a full-screen, word-by-word narrative. |
| Old Town Story | `le-bistro-old-town-story` | Two-part section: culinary journey and ambience card, with a logo marquee. |
| Partnerships | `le-bistro-partnerships` | Scroll-revealed, word-by-word introduction pinned below the header. |
| Private Trips | `le-bistro-private-trips` | Cards that stack over each other as you scroll, with media-picker images. |
| Catering | `le-bistro-catering` | Three square tiles with an expanding overlay. |
| Book | `le-bistro-book` | Animated book visual. |
| Story | `le-bistro-story` | Pinned quote where words and wide photos appear as you scroll. |
| Story Card | `le-bistro-story-card` | City-sketch background and a full-bleed terracotta card. |

### Menu and guests

| Widget | ID | Description |
|--------|----|-------------|
| Hours | `le-bistro-hours` | Ghost headline, hand-written hours that stay on one line and a slowly turning seal. |
| Glasses | `le-bistro-glasses` | Infinite carousel of coffee cups or wine glasses. On hover the photo pours into the glass. |
| Guests | `le-bistro-guests` | Manual guest testimonials. |
| Guests List | `le-bistro-guests-list` | Dynamic grid from `lb_guests` with story-style cards and a viewer modal. |
| Concept | `le-bistro-concept` | Pinned photo with alternating text blocks and a glass that fills as you scroll. |

### Contact and reviews

| Widget | ID | Description |
|--------|----|-------------|
| Get in Touch | `le-bistro-get-in-touch` | Centered call-to-action block. |
| Contact | `le-bistro-contact` | Script header, three illustrated cards and multi-channel links. |
| Contact Form | `le-bistro-contact-form` | Animated phone illustration with Form Builder integration. |
| Rate Us | `le-bistro-rate-us` | Hero and a grid of 15 global review platforms. |

### 360 tour

| Widget | ID | Description |
|--------|----|-------------|
| Tour 360 | `le-bistro-tour-360` | Embedded 360 / Street View scenes with fullscreen and scene navigation, thin-line globe artwork and a soft reveal. Scenes load only when needed. |
| About 360 | `le-bistro-about-360` | Sketch-backed header combined with the 360 tour. |

### Header and footer

| Widget | ID | Description |
|--------|----|-------------|
| Header | `le-bistro-header` | Main site header. |
| Header V2 | `le-bistro-header-v2` | Alternate header. |
| Footer | `le-bistro-footer` | Striped awning, candle-light glow that follows the cursor, a live "Open now" sign and review and map links. |
| Footer V2 | `le-bistro-footer-v2` | Alternate editorial footer. |

## Admin panel

### Le Bistro menu

**Admin > Le Bistro** provides full CRUD for:

- **Menu categories** with translations, image, sort order and active flag.
- **Menu items** with title, description, price, image, category, tags and translations.
- **Menu tags** with inline management and translations.

### Guests and Countries

**Admin > Guests** is a single page with two tabs.

**Guests tab**

- CRUD for guest testimonials (`lb_guests`).
- Translations for name, role, quote and meta.
- Base-locale auto-fill: fill one language and the empty ones are copied from it.
- Media gallery of up to 5 items per guest (URL or file upload).
- Country dropdown, sort order and active toggle.

**Countries tab**

- CRUD for countries (`lb_countries`).
- Flag image upload.
- Sort order, active toggle and guest count per country.

### Data model

| Table | Purpose |
|-------|---------|
| `lb_countries` | Countries with flag image |
| `lb_guests` | Guest records (testimonials) |
| `lb_guests_translations` | Per-locale guest content |
| `lb_guest_media` | Guest media gallery (image, video, YouTube, Vimeo) |
| `lb_menu_categories` | Menu categories |
| `lb_menu_categories_translations` | Category translations |
| `lb_menu_items` | Menu items |
| `lb_menu_items_translations` | Item translations |
| `lb_menu_tags` | Menu tags |
| `lb_menu_tags_translations` | Tag translations |

## Page templates

Available in **Admin > Pages > Edit > Theme Template**:

| Template | File | Purpose |
|----------|------|---------|
| Contact | `templates/contact.blade.php` | Contact page layout |
| Full Width | `templates/full-width.blade.php` | Edge-to-edge page |
| Landing | `templates/landing.blade.php` | Landing page without header and footer |
| Menu | `templates/menu.blade.php` | Restaurant menu page |

## Multilingual

Le Bistro supports every language installed in RJ Nexus, with automatic RTL support.

### Translation pattern

```php
// Widget schemas and views use __() everywhere
return __('Le Bistro Statement');
```

### Per-language content

Translations live in dedicated tables:

```text
lb_guests_translations            per-locale guest name, role, quote, meta
lb_menu_items_translations        per-locale item title, description
lb_menu_categories_translations
lb_menu_tags_translations
```

### Language tabs in the admin

Admin forms render a language tab bar populated from `rj_frontend_locales()`. Each tab shows:

- the flag from `public/images/flags/{code}.{ext}`;
- the display name from `rj_lang_name($code)`;
- a marker on the base language.

### Auto-fill behavior

When you create or edit a guest:

1. The base locale is `config('app.base_locale')` (usually `en`).
2. If you fill only one language (for example `az`), it becomes the source.
3. Empty name, role, quote and meta fields in other locales are copied from the source.
4. Every locale is stored as its own row, so you can edit any of them later without touching the others.

The Guests List widget has a **Display Language** option. The guest texts and the buttons inside the widget use that language, and missing translations fall back to the site fallback language.

## Design system

### Palette

| Variable | Default | Purpose |
|----------|---------|---------|
| `--rj-primary` | `#c9a961` | Primary accent |
| `--rj-secondary` | `#8b2635` | Secondary accent |
| `--rj-footer-bg` | `#2d2418` | Footer and dark surfaces |
| Theme background | `#faf6f0` | Cream |
| Theme text | `#2d2418` | Espresso |
| Theme accent | `#b05c3a` | Terracotta |

Every widget exposes these colors in its own schema, so you can override them per widget.

### Typography

```css
--rj-font-heading: 'Playfair Display', 'Instrument Serif', Georgia, serif;
--rj-font-body:    'Inter', system-ui, sans-serif;
/* Script accents use 'Dancing Script' and 'Sacramento' */
```

Fonts are loaded with `@import` inside each widget's `<style>` block.

### Scoped CSS

Every widget gets a unique `$uid` and prefixes all of its selectors with it:

```css
#lbstat_a1b2c3 .rj-lb-st-heading { ... }
```

Several instances of the same widget can therefore live on one page without style collisions.

### Animations

| Pattern | Where |
|---------|-------|
| Word-by-word scroll reveal | Partnerships, Our Story, Story |
| SVG draw-in and line art | About, Contact Form, Tour 360 |
| Continuous page turning | Our Story (book) |
| Sticky stacking | Private Trips |
| Infinite carousel | Glasses |
| Parallax and floating | Hero, Hero V3 |
| Marquee | Old Town Story (logos) |

Every animation respects `prefers-reduced-motion`: when the visitor asks for reduced motion, animation is skipped and the content is shown immediately.

## Form Builder integration

The Contact Form widget integrates with the Form Builder plugin (`rj-plugin-form-builder`).

### Detection

```php
if ($formId && class_exists('\RjPlugins\FormBuilder\Models\Form')) {
    $form = \RjPlugins\FormBuilder\Models\Form::with('fields')->find($formId);
}
```

If the plugin is not installed, the widget does not crash. The schema dropdown shows "Form Builder plugin not installed" and the view renders a fallback panel with links to the plugin. If the plugin is installed but no form is selected, the same fallback panel is shown.

### Supported field types

- `text`, `email`, `tel`, `url`, `number`, `date`, `time`
- `textarea`
- `select` (with options)
- `checkbox` (single or multiple, with options)
- `file`

### Submission

The form submits by AJAX to `route('plugin.form.submit', $form->slug)` and handles:

| Response | Behavior |
|----------|----------|
| 200 | Shows the success message and resets the form |
| 422 | Shows the first validation error |
| Other | Shows a generic error message |

## Performance and accessibility

### Performance

- Images use `loading="lazy"` where appropriate.
- Icons are inline SVG, so there are no icon-font requests.
- CSS is scoped per widget, with no global bloat.
- Animations prefer `transform` and `opacity`, and looping effects pause when a section is off screen.
- Heavy embeds (360 tours, Street View) load only when the section approaches the viewport.
- Pinned sections measure a fixed header and fit their text to the visible area.

### Accessibility

- `aria-label` on interactive buttons and `role="button"` on clickable cards.
- `aria-expanded` is toggled on expandable cards.
- `:focus-visible` outlines on all focusable elements.
- Keyboard support: Tab, Enter and Space work on cards, tabs and buttons.
- `alt` text on images, left empty where the image is decorative.
- `aria-hidden="true"` on decorative SVGs.
- `prefers-reduced-motion` is respected globally.

## Security

- Server-side validation of uploaded media (mime types and size).
- PHP upload limits (`upload_max_filesize`, `post_max_size`) are read dynamically, and overflows produce friendly errors instead of a 500.
- User content is escaped with Blade `{{ }}`.
- `javascript:`, `data:` and `vbscript:` URLs are blocked in media paths.
- CSRF tokens on all forms.
- Phone, email and URL validation on contact submissions.

## Tips and troubleshooting

| Problem | Fix |
|---------|-----|
| A pinned (sticky) section does not stay in place | No parent element may have `overflow: hidden`. Use `overflow: clip` if you must clip. |
| Pinned text hides under a fixed header | The widgets measure the header automatically. If that fails, set the `header_offset` option (in pixels) on the widget. |
| A section is cut off by the header | Check the `overlap` option of the 360 tour. It should stay `0` unless the section sits directly under a hero. |
| The Yandex Maps button shows a generic map icon | Add the official logo as `public/images/brands/yandex-maps.svg`. |
| A 360 scene is blank | The scene is loaded only when needed. Check that the embed URL allows iframes. |
| New defaults do not appear after an update | Widget values saved in the admin override defaults. Clear the field to use the new default text. |

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for the full history.

Latest (v1.1.0):

- 18 new widgets: statement, hero v3, partnerships, private trips, catering, about, our story, about 360, old town story, video cover, contact, contact form, rate us, book, get in touch and more.
- New menu template.
- Guests admin refactor: tabbed Guests and Countries, media gallery with file upload, base-locale auto-fill and dynamic languages.
- UI improvements: `single-post.blade.php` redesigned.
- PHP upload limit detection with friendly errors.
- Backward compatible: existing data stays untouched.

## Support

- Repository: <https://github.com/rj-nexus/le-bistro>
- Issues: <https://github.com/rj-nexus/le-bistro/issues>
- Discussions: <https://github.com/rj-nexus/le-bistro/discussions>
- Form Builder plugin support: <https://github.com/mr-ruhid/rj-plugin-form-builder/discussions>

For premium support, contact the RJ Nexus team directly.

## Credits

- Theme author: RJ Nexus Team.
- Fonts: Playfair Display, Dancing Script, Sacramento, Instrument Serif and Inter (Google Fonts, SIL Open Font License).
- Brand icons: Tripadvisor and Google Maps logos from [Simple Icons](https://simpleicons.org). Brand names and logos belong to their owners.
- Illustrations: original SVG sketches (line-drawn portraits, books, coffee cups and architectural scenes).

## License

Le Bistro is released under the **GNU Affero General Public License v3.0 (AGPL-3.0-only)**.

| You can | You must |
|---------|----------|
| Use the theme on unlimited personal and commercial websites | Keep the copyright notices and the license file |
| Modify the source code | Release your modified version under the same AGPL-3.0 license |
| Distribute modified versions | Provide the complete source code to anyone who uses your modified version, including over a network (for example, as a website) |

There is no warranty. See the [LICENSE](LICENSE) file for the full text.

<div align="center">

Crafted with love in Paris

</div>