# Changelog

All notable changes to RJ Nexus will be documented in this file.

## [v1.12.5] - 2026-12-02

### 🚀 Added

1. **Custom delete and reset confirmation modals in Appearance:** The browser's native confirmation dialog has been replaced with a styled in-app modal across the Appearance section:
   - **Menus:** confirmation when deleting a menu.
   - **Themes:** confirmation when deleting a theme.
   - **Customizer:** confirmation for **Restore Default**.
   - **Widgets:** confirmation screen for **Reset**.
   - **Colors:** confirmation for **Restore Defaults**.
   - **Options:** confirmation for **Restore Defaults**.

2. **Custom delete confirmation modals in Users and Settings:**
   - **Users:** deleting a user now opens the styled confirmation modal.
   - **Settings → Roles & Permissions:** deleting a role now asks for confirmation through the same modal.

3. **Missing translation strings added:** Missing strings were added for **Lithuanian** (`lt`), **Nepali** (`ne`), **Sinhala** (`si`), **Croatian** (`hr`), **Swiss German** (`de_CH`), **Belgian Dutch** (`nl_BE`) and several other languages.

### ✨ Improved

4. **Remove Language confirmation:** The delete confirmation for removing a language, including the **Default language** remove button, has been reworked. The modal now dismisses with **Cancel**, `Escape` or a click outside, and the related UI was fixed and polished.

5. **Settings → Social:** UI improvements for a cleaner and more consistent layout.

### 🐛 Fixed

6. **Post slug change causing 404:** Changing a post's slug could lead to a 404 error. This is fixed.

7. **Settings → Email / SMTP:** The bug that prevented SMTP settings from saving correctly is resolved. Settings now save and work without problems.
