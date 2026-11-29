# Changelog

All notable changes to RJ Nexus will be documented in this file.

## [v1.12.4] - 2026-11-29

### 🚀 Added

1. **9 new languages:** Added Catalan (`ca`), Basque (`eu`), Welsh (`cy`), Yoruba (`yo`), Samoan (`sm`), Burmese (`my`), Punjabi (`pa`), Pashto (`ps`), and Malagasy (`mg`) to both the installer and the core system. See the [full language list](https://rj-nexus.github.io/documents/#supported-languages).

2. **Translations extended to post and page editors:** The post and page translation tabs now include all newly added languages, so content can be translated into any of them directly from the editor.

3. **Custom delete confirmation modal:** Replaced the browser's native `confirm()` dialog with a styled in-app modal across the admin panel — comments, media library, system logs, RJBuilder templates, and newsletter subscribers. The modal supports `Escape`, click-outside, and a `Cancel` button to dismiss, and clearly shows the item name (or count) before deletion.

### 🐛 Fixed

4. **Tag and category archives in the frontend:** Visiting `/blog?term=...&taxonomy=tag` or `/blog?term=...&taxonomy=category` returned a 404 because the archive controller was querying the generic `Term` model instead of the dedicated `Category` and `Tag` models. The filter now correctly resolves slugs, and archive pages display the matching posts.