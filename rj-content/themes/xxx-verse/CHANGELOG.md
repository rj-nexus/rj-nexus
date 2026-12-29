# Changelog

All notable changes to the **XXX Verse** theme will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.0-beta] - 2026-12-29

### Added
- Initial release of the **XXX Verse** theme, adapted from the `le-bistro` codebase.
- Dark street-inspired visual identity with neon accent palette.
- Theme manifest (`theme.json`) with namespace `XxxVerse` and provider `XxxVerse\XxxVerseServiceProvider`.
- Customizer sections for colors, typography, layout, blog list, blog single, static pages, menu, header, footer, and social links.
- Custom page templates: `menu`, `contact`, `landing`, and `full-width`.
- Multi-language support via JSON translation structure.
- Builder-first architecture for header, footer, page, and popup builders.
- Menu manager (categories, items, tags) with translatable fields.
- Guest list manager with media and translations.

### Changed
- Renamed theme from `le-bistro` to `xxx-verse` (namespace `LeBistro` → `XxxVerse`).
- Default color palette switched from warm gold/burgundy to dark/neon:
  - `primary_color` → `#FF2E63`
  - `secondary_color` → `#00F0FF`
  - `background_color` → `#0A0A0A`
  - `surface_color` → `#141414`
  - `border_color` → `#2A2A2A`
  - `text_color` → `#F5F5F5`
  - `muted_color` → `#8A8A8A`
- Default typography:
  - Heading font → `Bebas Neue`
  - Body font → `Inter`
  - Line height → `1.6`
- Default container width increased from `1200` to `1280`.
- Default currency symbol changed from `€` to `₼` (AZN).
- Footer background darkened to `#050505`.
- Manifest `version` set to `0.1.0-beta`.
- Manifest `description` rewritten for the new theme identity.
- Manifest `repo` and `logo` URLs updated to `rj-nexus/xxx-verse`.
- Default hero watermark text changed from `Our Stories` to `The Verse`.
- Default menu hero subtitle changed from `Le Menu` to `The Tracklist`.

### Removed
- `reservation` custom template entry from `theme.json` (referenced a non-existent `views/templates/reservation.blade.php` file, which was already absent in the source `le-bistro` theme).
- Le Bistro-specific branding strings from customizer defaults.

### Fixed
- Missing template view reference in `custom_templates` — replaced the broken `reservation` entry with working `contact` and `landing` templates.

[0.1.0-beta]: https://github.com/rj-nexus/xxx-verse/releases/tag/v0.1.0-beta