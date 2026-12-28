## [1.14.7] - 2026-12-29

### Fixed
- **Theme updates: stale version after successful update** — `ThemeManager::update()` extracted the new theme files into a directory named after the ZIP source folder (e.g. `le-bistro-main`) instead of the existing theme folder (`$theme->folder`). This left the old theme directory untouched, so `discover()` continued reading the old `theme.json` and reverted the displayed version to the previous release even though the update reported success. The update target is now resolved from the existing theme's `folder` attribute, with fallback to the ZIP folder name for legacy records without a stored folder.

## [1.14.6] - 2026-12-29

### Fixed
- **Menus:** `MenuItem::labelFor()` now compares against `base_locale` instead of `app.locale`, so custom link translations render correctly on the frontend when `app.locale` differs from `base_locale`.

## [1.14.5] - 2026-12-29

### Fixed
- **Roles & Permissions:** Fixed role assignment and user creation flow. Role-based permissions are now correctly resolved and enforced.
- **Roles & Permissions:** Fixed role creation logic and user-to-role assignment. Permission checks now behave consistently.
- **Menus:** Resolved frontend menu labels not being translated. Menu items now resolve their label via manual translations first, then via the linked post/page/category/tag in the current locale.
- **Menus:** Fixed menu item URLs not using localized slugs. `resolvedUrl()` now delegates to `Post::public_url`, which handles translated slugs, base-locale fallback, and front-page detection.
- **Posts / Pages:** Fixed Quick Edit not updating the displayed title in the list. Base-locale column values now take precedence over stale translation rows in `title`, `content`, and `excerpt` accessors.

## v1.14.4 — 2026-12-27

### Fixed
- Fixed `migrate failed: The "force" argument does not exist.` error during installer's Standard Install step on hosting environments where `exec()` is disabled
- Fixed `db:seed` and `DemoSeeder` artisan calls failing with the same "argument does not exist" error
- Corrected `rj_artisan()` in `installer/helpers.php` so `--force`, `--no-interaction`, and `--class=...` options are passed to Laravel's `ArrayInput` with the `--` prefix, allowing Symfony Console to recognize them as options instead of positional arguments

### Upgrade Instructions
- No action required for existing installations — this fix only affects the installer wizard (`installer/helpers.php`)
- If you are reinstalling or distributing the updated ZIP, make sure `installer/helpers.php` is replaced with the new version before running the wizard

## v1.14.3 — 2026-12-27

### Fixed
- Fixed `Target [Spatie\ResponseCache\Serializers\Serializer] is not instantiable` error on frontend pages
- Fixed `responsecache:clear` Artisan command not being registered
- Registered `Spatie\ResponseCache\ResponseCacheServiceProvider` in `bootstrap/providers.php` so the package loads reliably on every install (previously depended on auto-discovery, which could fail after a fresh bootstrap)

### Upgrade Instructions
- After updating, go to **Admin Panel → Settings → Cache → Response Cache** and select **Full page HTML cache** to enable full-page caching
- If the cache was already enabled before this update, it will resume automatically once the provider is registered — no manual reconfiguration needed

## [1.14.2] - 2026-12-26

### Improved
- Media picker optimized for mobile devices
- Sidebar → Setting improved for mobile
- Sidebar → Setting: sidebar settings adapted for mobile layout
- Sidebar → Setting → Language section: language search logic added in this version

## [v1.14.0] - 2026-12-26

### Added

- **RJ Builder Mobile/Tablet Notice:** Added a clear notification on Post Create, Post Edit, and the Sidebar RJ Builder edit entry when opened on mobile or tablet viewports — explains that RJ Builder screen size is not supported on these devices instead of failing silently.
- **Sidebar Theme Category:** Theme management now has its own dedicated sidebar category alongside Plugins instead of being nested under the Plugin section — clearer separation between plugins and themes.

### Changed

- **Sidebar UI:** Refined sidebar layout, spacing, and visual hierarchy across all admin sections.
- **Plugins Page UI:** Polished the Plugins listing page — improved spacing, alignment, and overall visual clarity.

### Perf

- **General Optimizations:** Various performance improvements across the admin panel.

### Notes

- RJ Builder is maintained as a separate system with its own changelog. Builder-side updates for this release are documented in `resources/views/rjbuilder/CHANGELOG.md`.

## [v1.13.1] - 2026-12-20

### 📱 Mobile Update
The admin panel and the installer are now optimized for mobile devices, together with UI improvements, new languages and bug fixes.

### 🚀 Added
- **Visual Editor with HTML Mode:** The Post and Page create/edit screens now include a new visual editor with an HTML mode.
- **Keyboard Detection:** Added keyboard detection to the Dashboard.
- **New Languages:** Added 5 new languages to the core system and the installer: **Albanian (sq)**, **Gujarati (gu)**, **Zulu (zu)**, **Guarani (gn)** and **Javanese (jv)**, including their flags.
- **Installer Translations:** Added new languages to the installer and completed the missing installer translations.
- **Translations:** New translation keys are translated in all existing languages.

### 📱 Mobile Support
- **Navigation:** Improved the Sidebar for mobile devices.
- **Posts and Pages:** Post and Page list, create and edit screens.
- **Categories:** Category list, create and edit screens.
- **Tags:** Tags page.
- **Media:** Media library, Media Cleanup and Media Create screens.
- **Appearance:** Menus, Menu Edit, Options, Customize and Themes pages.
- **Comments:** Comments list and Comment Show pages.
- **Users and Plugins:** Users and Plugins pages.
- **Dashboard:** Dashboard layout.
- **Backup:** Backup page.
- **AI Center:** Overview and Tools pages.
- **Settings:** General and Language settings pages.
- **Tools:** Diagnostics and Site Health pages.
- **KYC:** KYC screen.
- **Installer:** Language selection screen.

### 🎨 UI Improvements
- **Sidebar:** Refined the Sidebar UI.
- **Dashboard:** Improved the Dashboard UI, including its mobile layout.
- **Categories:** Improved the UI of the Category create and edit pages.
- **Tags:** Improved the Tags page UI, including its mobile layout.
- **Language Settings:** Improved the UI of the Language settings page.
- **Installer:** Improved the UI of the installer language screen, including its mobile layout.

### 🐛 Fixed
- **Post/Page Save Error:** Fixed an error in the save process on the Post and Page create/edit screens.
- **Language Settings UI:** Fixed UI problems on the Language settings page.
- **Sinhala Flag:** Added the Sri Lanka flag icon for Sinhala (`si`).

## [v1.13.0] - 2026-12-02

### 🚀 Added

1. **Flags for 6 languages:** Added flag icons for **Lithuanian** (`lt`), **Nepali** (`ne`), **Sinhala** (`si`), **Croatian** (`hr`), **Swiss German** (`de_CH`) and **Belgian Dutch** (`nl_BE`), so these languages now display their flags correctly across the admin panel.