# Changelog

All notable changes to the Le Bistro theme will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.4.0] - 2026-12-29

### Added
- **Menu admin: server-side search, status filter and pagination** — `LeBistroMenuController::menu()` now accepts `tab`, `q`, `status`, `items_page`, `cat_page`, `tag_page` query parameters. Search spans `slug`, `translations` (name/description/ingredients/allergens) and `category.translations.name`. Multi-word queries are split on whitespace and every word must match (`applySearch()`). Each tab paginates independently at `PER_PAGE = 20` via a shared `paginateList()` helper that provides out-of-range page fallback and `withQueryString()` so `q`, `status` and the active tab survive page navigation. The menu dashboard view (`admin/menu/dashboard.blade.php`) now uses server-side tabs (`<a href>` links) instead of Alpine tab switching, a GET search form, status filter links (All/Active/Inactive) with absolute counts, pagination per tab, and split empty states — "no items yet" (empty DB) vs. "no items found" (empty filter result, with a Clear filter action).
- **Tags admin: server-side search, status filter and pagination** — `LeBistroMenuController::indexTags()` now supports `q`, `status` (`all`/`active`/`inactive`) and `page` query parameters with independent pagination. The tags index view (`admin/menu/tags/index.blade.php`) migrated from client-side Alpine filtering to full server-side filtering. Removed the client-side `applyFilter()`, `activeFilter` state, `#lbtFilter` click handler and `#lbtSearch` input listener. The toolbar search is now a GET form (submit on Enter), filter buttons are `<a href>` links that preserve `q`, tab counts come from `$counts` (absolute totals, not the current page count), and empty states are split the same way as the menu dashboard.
- **Guests admin: server-side search, status filter and pagination** — `LeBistroGuestsController::index(Request $request)` now supports `tab` (`guests`/`countries`), `q`, `status`, `guests_page`, `countries_page`. Guest search spans `slug`, `translations.name/role/quote/meta` and `country.name`; country search spans `name`. Each tab has its own paginator at `PER_PAGE = 20`. The full country list is still passed to the view separately (as `$countries`) so the guest form dropdown and edit lookup continue to work; the paginated country list (`$countriesTab`) is used only for the countries tab display. The guests admin view (`admin/guests/index.blade.php`) migrated from Alpine `activeTab` switching to server-side `<a href>` tabs, added a search + status filter toolbar, per-tab pagination, split empty states (with "Clear filters"), and converted the FAB to a Blade-level conditional. Alpine's `guests` data now holds only the current page's items (`$guests->getCollection()`).
- **Themed 404 error page** — added a Le Bistro–styled `views/errors/404.blade.php` that matches the restaurant's visual language (Playfair Display headings, script accents, `--lb-bg` / `--lb-accent` / `--lb-gold` palette, hero styling) instead of the default framework error page. Uses the theme's existing layout and locale-aware strings so the 404 page stays consistent across languages.

### Changed
- **Public menu template: sticky category nav blended with page background** — the sticky `.lb-nav` in `views/templates/menu.blade.php` no longer renders its own opaque background, `backdrop-filter: blur`, or `border-block` separators. The nav now visually merges with the page background (`--lb-bg`), so the header's language switcher region is no longer obscured by a semi-transparent bar. Sticky positioning (`top: 0`), scroll-spy, active category highlighting, horizontal scroll, arrow buttons, drag-to-scroll and smooth category scrolling are all unchanged.

### Upgrade Notes
No database changes are required. Just update the theme files.

- Pagination controls only appear when a tab contains more than 20 rows (`PER_PAGE = 20` in both `LeBistroMenuController` and `LeBistroGuestsController`). If your database has fewer entries, no pagination controls will show — this is the expected behavior.
- Admin search on the tags and guests pages is now server-side (submit on Enter) rather than instant client-side filtering. Filters, tab switches and pagination preserve `q` and `status` via `withQueryString()`.
- If you customized `views/errors/404.blade.php` in your copy of the theme, back up your version before updating — the theme now ships its own default.
- After the update, clear the view cache if the admin pages or the public menu still render the old markup.

## [1.3.3] - 2026-12-29

### Fixed
- **Contact form widget: translations not applied to labels, placeholders, help texts, options and submit button** — the Le Bistro contact form widget previously rendered form-builder content (`$field->label`, `$field->placeholder`, `$field->help_text`, `$field->options`, submit button text) through Laravel's `__()` helper, which only reads `lang/{locale}.json` (core CMS strings). Form-builder translations live in the plugin's own `rj_forms.translations` and `rj_form_fields.translations` JSON columns, so the frontend always showed the base-locale values regardless of the active locale. The widget now uses the plugin's translation helpers — `translatedLabel()`, `translatedPlaceholder()`, `translatedHelpText()`, `optionList()` and the form-level `submit_text` translation — with base-locale fallback for missing values. Checkbox `checked` state now compares against the option's stable `value` instead of its label, so `old()` state restoration works when labels and values differ. The form dropdown in the widget schema now displays the translated form name for the current admin locale.

### Changed
- **Header: CSS refinements** — additional CSS polish applied to the site header for improved visual consistency and rendering stability across breakpoints.
- **Header V2 widget: CSS refinements** — the same CSS polish applied to the Header V2 widget so both header variants stay visually aligned.

### Upgrade Notes
No database changes are required. Just update the theme files. If the contact form still shows old labels or the header styles appear stale after the update, clear the view cache:


## [1.3.2] - 2026-12-29

### Fixed
- **Header: layout flicker on page load** — Header styles were inlined after the markup, causing a brief reflow and visible flicker on first paint. Styles are now placed above the header markup, the menu is only revealed after fonts and logo are ready, explicit sizes are set on SVG icons to prevent layout shift, and the menu is refitted on `pageshow` to handle browser back/forward cache restores. Removed leftover code comments for a cleaner output.

## [1.3.1] - 2026-12-29

### Fixed
- **Menu page: translations not applied to ingredients, allergens and preparation** — `templates/menu.blade.php` accessed `$item->ingredients`, `$item->allergens` and `$item->preparation` as Eloquent properties (which read the legacy `lb_menu_items` columns) instead of calling the translated methods `ingredients()`, `allergens()` and `preparation()`. Since admin edits only write to `lb_menu_item_translations`, the frontend kept showing stale values from the legacy columns regardless of the active locale. The template now calls the translated methods, so all per-locale values (including base locale fallback) are displayed correctly.

## [1.3.0] - 2026-12-29

### Added
- **Menu: Recommended items** — new `is_recommended` boolean column on `lb_menu_items`, fillable/cast/scope on `LeBistroMenuItem`, validation and persistence in `storeItem`/`updateItem`, checkbox in menu item create/edit forms.
- **Menu: Recommended badge** — wine-colored pill (`#8b2635`) with star icon shown on menu item cards and in item detail popup for recommended items.
- **Menu: Theme currency settings** — new `menu_general` customizer section with `currency_symbol`, `currency_position` (`after`/`before`), and `currency_decimals` (0–3). All price outputs on the menu page now use these settings instead of hardcoded `€`.
- **Le Bistro Story Card v2 widget** — `LeBistroStoryCardV2Widget` with height-based logo sizing so tall logos fit inside the arch without overlapping the card. Includes new `logo_y` and `scene_ratio` controls, registered in `LeBistroServiceProvider`.
- **Le Bistro: multi-language support** — full translations for Le Bistro sections (widgets, admin menu, admin forms).
- **Blog page: Azerbaijani font support** — fonts are now loaded for the `az` locale on the blog page.
- **Header: RTL support** — right-to-left layout adjustments; LTR design remains intact in LTR mode.
- **Menu page: star icon on selected items** — star indicator for selected/recommended items in the menu list.

### Changed
- **Menu item card layout** — item weight moved under the item name (`.lb-item-heading` column), price font size increased from `16px` to `18px`.
- **Menu item card header** — category label and recommended badge now share a `.lb-item-meta` row.
- **Theme version bumped** — `1.2.3` → `1.3.0`.

### Fixed
- **Mobile: menu popup gradient** — hero gradient reduced from `70px` to `28px`.
- **Mobile: menu popup image** — popup hero image is now square (`aspect-ratio: 1`) instead of fixed `170px` height.
- **Mobile: menu item price spacing** — price block is dropped lower (`gap: 12px` between name and price on small screens).
- **Mobile: menu item image** — gradient overlay on the item image removed on mobile.


## [1.3.0] - 2026-12-29

### Added
- **Menu: Recommended items** — new `is_recommended` boolean column on `lb_menu_items`, fillable/cast/scope on `LeBistroMenuItem`, validation and persistence in `storeItem`/`updateItem`, checkbox in menu item create/edit forms.
- **Menu: Recommended badge** — wine-colored pill (`#8b2635`) with star icon shown on menu item cards and in item detail popup for recommended items.
- **Menu: Theme currency settings** — new `menu_general` customizer section with `currency_symbol`, `currency_position` (`after`/`before`), and `currency_decimals` (0–3). All price outputs on the menu page now use these settings instead of hardcoded `€`.
- **Le Bistro Story Card v2 widget** — `LeBistroStoryCardV2Widget` with height-based logo sizing so tall logos fit inside the arch without overlapping the card. Includes new `logo_y` and `scene_ratio` controls, registered in `LeBistroServiceProvider`.
- **Le Bistro: multi-language support** — full translations for Le Bistro sections (widgets, admin menu, admin forms).
- **Blog page: Azerbaijani font support** — fonts are now loaded for the `az` locale on the blog page.
- **Header: RTL support** — right-to-left layout adjustments; LTR design remains intact in LTR mode.
- **Menu page: star icon on selected items** — star indicator for selected/recommended items in the menu list.

### Changed
- **Menu item card layout** — item weight moved under the item name (`.lb-item-heading` column), price font size increased from `16px` to `18px`.
- **Menu item card header** — category label and recommended badge now share a `.lb-item-meta` row.
- **Theme version bumped** — `1.2.3` → `1.3.0`.

### Fixed
- **Mobile: menu popup gradient** — hero gradient reduced from `70px` to `28px`.
- **Mobile: menu popup image** — popup hero image is now square (`aspect-ratio: 1`) instead of fixed `170px` height.
- **Mobile: menu item price spacing** — price block is dropped lower (`gap: 12px` between name and price on small screens).
- **Mobile: menu item image** — gradient overlay on the item image removed on mobile.

## [1.2.3] - 2026-12-26

### Fixed
- Language tabs scroll issues in admin forms (categories, items, tags, guests)
- Language flag icons not displaying correctly in admin views
- Tags section: language flags and language names now both display correctly

### Improved
- UI polish across Le Bistro admin views:
  - `admin/menu/categories/create.blade.php`
  - `admin/menu/categories/edit.blade.php`
  - `admin/menu/items/create.blade.php`
  - `admin/menu/items/edit.blade.php`
  - `admin/menu/tags/index.blade.php`
  - `admin/menu/dashboard.blade.php`
  - `admin/guests/index.blade.php`
  - `admin/menu.blade.php`
- Mobile responsiveness improved for all above admin views
- Better layout and spacing on small screens

## [1.2.2] - 2026-12-26

### Changed
- Header widget (Le Bistro): the burger menu now appears only on tablet and mobile (1024px and below). Laptops and small MacBook screens keep the full menu.

### Improved
- Header widget: spacing, font size and button padding are tightened on laptop widths (1025–1366px) so the menu, 360 Tour, language and Book a Table fit in one line.
- Header widget: if a long menu still doesn't fit on a laptop, it is tightened automatically.

## [1.2.1] - 2026-12-26

### Fixed

- **Duplicate Blog Cards:** Removed a duplicated `<article>` and `@once` style block in `partials/loop-card.blade.php` that caused every post on the Blog archive page to render twice. Each post now renders a single card as expected.

## [1.2.0] - 2026-12-26

### Added

#### New Widgets

- **Hero Logo** (`le-bistro-hero-logo`) — Cinematic hero variant with a centered **logo image** instead of text. Full animations preserved: 5s slideshow, falling leaves particles, sticky stage, scroll-triggered clip-path and button drop. Dark wine-colored CTA button with cream hover fill, per-slot Cloudinary fallback for 3 background images, and a 3-step logo fallback chain (media picker → global site logo → CDN default)
- **Book a Table** (`le-bistro-book`) — Reservation hero widget with a live booking board on the left (animated slot availability, pulsing "Live" indicator, real-time clock) and interactive booking options on the right (date picker, guest counter, time chips, seating zone chips). Includes Call, WhatsApp, and Email booking channels with auto-filled reservation summary
- **Header V2** (`le-bistro-header-v2`) — Slim alternative header with a unified wine-and-gold action dock: 360 Tour button (wine gradient, animated shine), language switcher with flag chips, and CTA pill. Sticky state with hairline gradient accent, uppercase tracked nav links with animated underline, hysteresis scroll detection, and mobile full-screen menu
- **Custom Hero** (`le-bistro-custom-hero`) — Fullscreen hero with the animated **Merci Baku** emblem (arched frame, sun rays, star, M monogram) intertwined with an SVG woman holding a glass of wine (breathing glass sway, wine wave, aroma lines, sparkles). Includes staggered word-by-word heading reveal, mouse-tilt parallax, and a subtitle below the brand

#### Widget Enhancements

- **Rate Us** — Integrated statement-style hero header above the platform grid: architectural sketch background, large script title, two-column text (bold italic left heading + right paragraph), with a `show_hero` toggle to disable the header and show only the review cards. Schema gained `show_hero`, `script_title`, `left_heading`, `right_intro`, `sketch_color` fields. Default copy localized for the Icherisheher restaurant ("Breakfast every day from 9am to 2pm at the door of Icherisheher" + short paragraph). The redundant `title` / `subtitle` fields and bottom header block were removed — "Rate Us" now lives in the script heading at the top
- **Header** — Registered alongside Header V2; both remain available for existing builder layouts (no data loss for existing instances)

#### Customizer

- **Menu Page Hero** (`menu_hero` section) — New customizer section with 6 controls: `menu_hero_ghost_title`, `menu_hero_script_title`, `menu_hero_left_title`, `menu_hero_left_text`, `menu_hero_right_text_1`, `menu_hero_right_text_2`
- **Blog Single** — Added `watermark_text` (hero background script text) and `read_story_text` (CTA pill label) controls to the existing `blog_single` section

### Changed

#### Media Picker Migration (URL → Media)

All image inputs across widgets converted from raw URL text fields to **media picker** (`type: media`) with **per-item Cloudinary fallbacks**. Behavior: if a media is selected in the picker → it is used; if empty → the fallback URL kicks in per-slot. Existing Cloudinary demo URLs remain as fallbacks, not removed.

| Widget | Changed fields | Fallback |
|---|---|---|
| **Hero** | `image_1_url`, `image_2_url`, `image_3_url` → `image_1`, `image_2`, `image_3` | Per-slot: `01.webp`, `03.webp`, `02.webp` |
| **Concept** | `block_1_image`, `block_2_image`, `block_3_image` (text → media) | Per-block: `concept01.webp`, `concept02.webp` (block 3 none) |
| **Story** | `phrase_1_image` … `phrase_6_image` (text → media) | Per-phrase: `story1.webp` (phrase 2), `story2.webp` (phrase 3), `story3.webp` (phrase 5) |
| **Hero Logo** | `logo`, `image_1`, `image_2`, `image_3` (all media) | Logo → site logo → CDN; images → `logo-hero1/2/3.webp` |

#### Theme Mods Wired Into Views

- **`views/templates/menu.blade.php`** — Hero texts (`ghost_title`, `script_title`, `left_title`, `left_text`, `right_text_1`, `right_text_2`) now read from `rj_theme_mod(..., 'menu_hero')` with the previous strings kept as fallback defaults
- **`views/single-post.blade.php`** — Watermark script text and "Read the story" CTA pill label now read from `rj_theme_mod(..., 'blog_single')` with fallback defaults

#### Service Provider

- **`LeBistroServiceProvider`** — Imported and registered three new widgets: `LeBistroBookWidget`, `LeBistroHeaderV2Widget`, `LeBistroCustomHeroWidget`

### Removed Dead Schema Fields

- **Hero** — `image_1_caption`, `image_2_caption`, `image_3_caption` (were not rendered in the view)
- **Hero** — `bg_image`, `bg_image_url` (unused)
- **Rate Us** — `title` and `subtitle` controls (redundant with the script heading block at the top)

### Fixed

- **XSS hardening** across all media-driven widgets — `javascript:`, `data:`, and `vbscript:` URLs are rejected at `$resolveMedia` level
- **Media path normalization** — unified `$resolveMedia` closure across Hero, Concept, Story, Hero Logo, and other widgets: handles `http(s)://`, `media/`, `storage/`, `uploads/`, `assets/`, `rj-content/`, `images/` prefixes, and falls back to `Storage::url()` for other paths
- **Per-slot fallbacks** (Hero, Concept, Story, Hero Logo) — previously a single fallback block fired only when *all* slots were empty; now each slot has its own independent fallback, so partial selections still render correctly
- **Hero Logo default CDN URL** — `asset('images/logo-white.svg')` → `https://cdn.jsdelivr.net/gh/rj-nexus/le-bistro@main/assets/logo.png` (theme is not under `public/`, so `asset()` failed)

### Notes

- **No data loss:** existing widget settings using the old URL fields retain their values (same field names, just `type` changed from `text` to `media`). Cloudinary fallback URLs are hardcoded per-slot in the view
- **Backward compatibility:** older widget instances continue to render. If an admin had a Cloudinary URL in `image_1_url`, that value is now orphaned — the media picker will be empty and the fallback will show instead. Re-select the image via the picker to override
- **Migration note:** because the field name changed (`image_1_url` → `image_1`), old saved settings with URLs will silently fall back to Cloudinary defaults. If admins had custom URLs, they need to re-select via media picker
- **Rate Us title/subtitle removal:** existing widgets that had a custom `title` or `subtitle` saved in DB will silently ignore those values (fields no longer exist in schema). The "Rate Us" wording now comes from `script_title`

## [1.1.0] - 2026-12-26

### Added

#### New Widgets (18)

**Statement & Hero Suite**
- **Statement** — Two-column statement block with script background heading, bold italic title on the left, and a paragraph with uppercase accent lines on the right
- **Hero V3** — Statement-style hero with architectural sketch background, large script title, and two-column text
- **Custom Hero** — Custom hero layout with configurable elements
- **Header V2** — Alternate site header

**Story & Corporate**
- **Partnerships** — Scroll-revealed word-by-word intro (`Corporate & Private Partnerships`) with `scroll_length` control
- **Private Trips** — Sticky stacking cards with media-picker images (B2B Cooperation & Tourism)
- **Catering** — Three square attached tiles with expanding overlay on hover or tap
- **About** — Left text + animated line-drawn portrait on the right (SVG sketch with ribbon, slow draw-in)
- **Our Story** — Animated 3D page-flipping book on the left + scroll-revealed narrative text on the right
- **About 360** — Architectural sketch background header + Google Maps 360° tour below
- **Old Town Story** — Dual-part story section (light culinary journey header + terracotta ambience card) with Old City sketch background
- **Book** — Animated book visual block
- **Get in Touch** — Centered CTA block with title, body, and button

**360° & Video**
- **Tour 360** — Google Maps 360 tour with fullscreen, corner badge, and previous/next scene navigation (supports iframe code or direct URL)
- **Video Cover** — Fullscreen-style video cover with coffee-cup play button; supports YouTube, Vimeo, Dailymotion, Wistia, local video files, and custom embeds; optional poster with auto-thumbnail fallback

**Contact & Reviews**
- **Contact** — Script header + three illustrated cards (address, opening hours, contacts) with global multi-channel links (WhatsApp, Telegram, WeChat, Viber, Signal, Messenger)
- **Contact Form** — Form Builder integration with animated phone-holding illustration (draw-in SVG), full field-type support, and fallback when plugin is missing
- **Rate Us** — Hero header + grid of global review platform cards (Google Maps, Facebook, TripAdvisor, Yelp, Trustpilot, OpenTable, Yandex Maps, Baidu Maps, Dianping, Behtarino, Nazarato, Tajrobe Wiki, Brabys, Afefehub, HelloPeter)

#### New Templates
- **Menu template** (`views/templates/menu.blade.php`) — dedicated layout for the restaurant menu page

### Changed

#### Guests Admin (Refactor + UI Improvements)
- Tabbed **Guests / Countries** interface on a single page (`?tab=countries`)
- **Media gallery** with file upload via `DataTransfer` API — each item can be a URL or a file, up to 5 per guest
- **Base-locale auto-fill**: if only one language is filled, empty translations (name, role, quote, meta) are copied from the base locale
- **Dynamic language tabs** using `rj_frontend_locales()` and `rj_lang_name()` with flag icons
- **PHP upload limit detection** (`upload_max_filesize`, `post_max_size`) — friendly error messages instead of 500
- `flag_emoji` validation removed — flag images only (backward compat: existing emoji flags still render)
- **Country CRUD** moved inline into the Countries tab (previously separate page + modal)
- `photo` field preserved as backward-compatible fallback for guest thumbnails
- `media_files.*` validation dynamically uses effective PHP max upload size

#### UI Improvements
- **`single-post.blade.php`** — redesigned single post layout with improved typography and spacing
- Mobile-friendly responsive adjustments across all new widgets
- All new widgets use scoped CSS (`#uid` selector) — multiple instances per page supported
- `prefers-reduced-motion` support across all animated widgets

### Fixed

- Translation validation: `translations.*.locale` derived from array key (removed redundant `locale` field requirement)
- Gallery file uploads persisted correctly via `DataTransfer` (previously files were not saved)
- File input reset after selection — same file can be reselected
- Upload size validation reads PHP limits dynamically (was hardcoded to 10 MB)
- Duplicate migration files removed; guest/country migrations consolidated into a single idempotent migration with `hasTable()` guards
- `LeBistroGuest` model — `string $locale = null` → `?string $locale = null` (PHP 8.4+ deprecation)
- Widget language options in `GuestsList` — dynamically resolved from `rj_frontend_locales()` instead of hardcoded `['az', 'en']`

### Removed

- Duplicate migration files: `000001/000002_create_lb_guests_translations_table`, `000003/000005_create_lb_guest_media_table`, `000000_create_lb_countries_table`, `lb_guests`
- Media section upload UI from Guests admin (media gallery covers all needs)
- Static WhatsApp button in Contact widget (replaced with multi-channel global links)
- `Controllers/Admin/LeBistroCountry.php` (was mistakenly placed — actual model already exists)
- Old media CRUD endpoints (`storeMedia`, `updateMedia`, `destroyMedia`, `reorderMedia`)

### Notes

- **Backward compatibility:** existing `photo` field on guests, emoji flags, and old migration data remain intact
- **Upgrade path:** no data loss — the consolidated guest migration uses `hasTable()` guards so existing installations skip table creation safely

---

## [Unreleased]

Nothing planned yet — stay tuned.

## [0.3.0] — 2026-12-23

### Added

**Footer**

- Brand buttons for Tripadvisor, Google Maps and Yandex Maps in place of generic icons. Tripadvisor and Google Maps load from Simple Icons, and Yandex Maps uses `public/images/brands/yandex-maps.svg` when present and a neutral map icon otherwise
- Striped French awning along the top edge
- Candle-light glow that follows the cursor
- Slowly rotating dotted ring around the logo
- Dotted menu leaders on hover, like a restaurant carte
- Live "Open now / Closed now" sign based on the opening hours and a configurable time zone

**Scroll storytelling**

- Hero: pinned scroll scene with letters that scatter, vine leaves that sweep across the screen and a photo that closes into an arched window
- Concept: image stays pinned while text blocks change, with a glass of wine that fills as you scroll
- Story: pinned quote where words are colored one by one and wide, pill-shaped photos appear in order

**New decorations and effects**

- Season: croissant and coffee cup decoration with continuously drifting steam, word-by-word headline reveal
- Hours: slowly rotating "Bon Appétit · Paris" seal and softly marching line art
- Glasses: infinite carousel of coffee cups or wine glasses, hover fill effect, bubbles and steam on hover only
- Filled Text Hero: letters arrive one by one when the section scrolls into view

**Content**

- French bistro default copy for the Filled Text Hero, Hours and Story widgets
- Optional punctuation field after each Story phrase (`phrase_N_after`)
- `bg_color` and `text_color` settings for the Story widget

**Documentation**

- README rewritten with a clearer structure, a widget overview table and updated feature descriptions

### Changed

- Video Banner now reveals the whole banner (video, overlay and text) from the center to the edges in one motion
- Video Banner requests the video as soon as the page loads and plays it while the reveal runs, so it is ready when the animation ends
- Video Banner embeds (Vimeo and YouTube) no longer use lazy loading
- Story photos now follow their own phrase instead of preceding it, and the section fits one screen while pinned
- Story default background is `#f0c988` with dark brown text when no colors are set
- Filled Text Hero auto-fit is now on by default and falls back to multiple lines when a single line would be too small
- Filled Text Hero default palette uses warm gold, brown and caramel tones
- Hours keeps the opening hours on a single line and shrinks the font to fit instead of wrapping
- Hours default copy now describes an evening French bistro (18:00 – 23:00)
- Season link buttons are aligned to opposite sides, left and right, with matching arrows and an animated underline
- Glasses cards are enlarged to roughly three per screen with tighter spacing, and the pagination dots are removed

### Fixed

- Concept image not staying pinned because the section used `overflow: hidden`. It now uses `overflow: clip`
- Concept image cut off by the site header. The pinned area now respects `--lbc-top`
- Glasses carousel not moving because it relied on Alpine.js bindings that are not loaded. It now uses plain CSS and JavaScript
- Story image and punctuation order that produced commas in the wrong places

### Removed

- Video Banner shimmer poster, loading bar and the "wait until the video is ready" step
- Story call-to-action button
- Hours typewriter animation and glowing letter effects

## [0.2.0] — 2026-12-23

### Added

**Public Menu System**

- Locale-prefixed public routes (`/menu`, `/en/menu`, `/az/menu`, etc.)
- `publicMenu()` and `publicMenuDetail()` controller methods with eager loading
- Custom `Menu Page` template with ghost title, script subtitle, category sections and hover overlay cards
- Menu page registered in `theme.json` custom_templates

**New Widgets**

- `LeBistroStoryCardWidget` — city-sketch background with SVG fallback generator, centered logo, full-bleed terracotta card, scroll-triggered reveal
- `LeBistroFooterV2Widget` — editorial footer with typewriter sign-off, animated rule, staggered columns, dark bottom bar
- `LeBistroVideoHeroWidget` — rounded video hero with badge, serif title, three-layer video priority (file > link > poster), center-out reveal
- `LeBistroVideoHeroV2Widget` — enhanced V2 with line-by-line title reveal, shimmer poster, loading bar, mobile aspect ratio, privacy-friendly YouTube embed
- `LeBistroGuestsWidget` — ghost heading, typewriter script sign-off, staggered testimonial cards

**Guests & Countries System**

- New models: `LeBistroGuest`, `LeBistroGuestTranslation`, `LeBistroCountry`
- Migrations: `lb_countries`, `lb_guests` (with `country_id` FK), `lb_guests_translations`
- Two-tab admin interface (Guests + Countries) with Tailwind CSS
- Country selector with emoji flag or uploaded image
- Full CRUD for guests and countries from a single page
- Media handling: image upload, video upload, YouTube/Vimeo/direct URL
- Model-backed widget — no widget bloat even with 120+ guests

**Menu Admin CRUD**

- Full admin dashboard for menu items, categories and tags
- Translations, image uploads, prices, calories, weight, ingredients, allergens
- Tag system with custom colors and icons

**Custom Templates**

- `Menu Page` — multi-column menu layout with hover overlays
- `Reservation Page` — full-width layout for booking forms
- `Full Width` — edge-to-edge content

**Infrastructure**

- `LeBistroGuestsController` with Guests and Countries CRUD
- All widget files registered via `require_once` in ServiceProvider
- `maybeRunMigrations()` simplified — Laravel handles pending migrations naturally
- `users` icon SVG added to `iconSvg()` helper
- Guests admin menu entry registered (position 30)

**Documentation**

- Comprehensive `README.md` with features, installation, admin panel docs, custom templates and multilingual support
- Logo updated to `screenshot.webp` via jsDelivr CDN

### Changed

- `theme.json` — removed duplicate `provides.admin_menu` (now handled by ServiceProvider filter)
- StoryCard bottom card uses viewport-bleed technique for true full-width
- VideoHero iframe uses aspect-aware cover sizing for Vimeo/YouTube

### Fixed

- Missing `LeBistroCountry` model causing admin panel crash
- Widget files not being required, preventing registration in builder
- Duplicate admin menu entries from `theme.json` and ServiceProvider

## [0.1.0-beta] — 2026-12-20

### Added

**Theme Foundation**

- Initial Le Bistro theme structure with RJ Nexus compatibility
- `LeBistroServiceProvider` with migration, view, route and widget registration
- `theme.json` with customizer sections (colors, typography, layout, blog, header, footer, social)

**First Widget**

- `LeBistroHeroWidget` — the original cinematic hero that started it all

**Core Models**

- `LeBistroMenuCategory`, `LeBistroMenuCategoryTranslation`
- `LeBistroMenuTag`, `LeBistroMenuTagTranslation`
- `LeBistroMenuItem`, `LeBistroMenuItemTranslation`

**Migrations**

- `lb_menu_categories`, `lb_menu_categories_translations`
- `lb_menu_tags`, `lb_menu_tags_translations`
- `lb_menu_items`, `lb_menu_items_translations`

**Admin Menu**

- "Le Bistro" entry in admin sidebar (position 25)

**Design System**

- Le Bistro palette: cream (`#faf6f0`), dark coffee (`#2d2418`), terracotta (`#b05c3a`), pale gold (`#e8d5c4`), burgundy (`#8b2635`)
- Typography: Playfair Display (headings), Inter (body)
- `prefers-reduced-motion` accessibility support