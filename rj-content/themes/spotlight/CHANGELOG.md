## [1.1.5] - 2026-12-25

### Added

- **Full Field Type Support:** Spotlight Contact widget now renders `select` (dropdown with options), `file` (upload input with styled button), `date`, `time`, and checkbox groups with multiple options — matching the Form Builder plugin's full field set.
- **Multipart Form Encoding:** Added `enctype="multipart/form-data"` to the contact form so file uploads are submitted correctly.
- **AJAX Submission:** Contact form now submits via `fetch` + `FormData` without a page reload. Inline success and validation error messages are shown directly inside the form panel.
- **Success Message Display:** `session('success')` flash messages now render inside the form panel with dedicated success styling.
- **AJAX Error Handling:** Validation errors (422) show the first error inline; network errors show a friendly fallback message.
- **Inline Message Styles:** Added `.rj-form-success` and `.rj-form-alert` styling for the AJAX feedback box.

### Changed

- **Old Input Preservation:** Checkbox state is now preserved via `old()` on validation failure (single checkbox and checkbox groups).
- **Field Layout:** `select` and `file` fields now span the full row (same as `textarea` and `checkbox`).
- **Select Styling:** Added custom dropdown arrow matching the theme's glassmorphism style, with dark option background.

### Fixed

- **Select Fields Rendered as Text:** `select` fields were incorrectly rendered as `text` inputs, hiding their options.
- **File Fields Rendered as Text:** `file` fields were incorrectly rendered as `text` inputs and could not be submitted.
- **Date/Time Fields Rendered as Text:** `date` and `time` input types now use proper HTML5 input types.
- **Checkbox Options Ignored:** Checkbox fields with multiple options now render all options as separate checkboxes instead of a single `value="1"` checkbox.

[1.1.4] - 2026-11-24
🐛 Bug Fixes
Comment form URL: Reply and main comment forms now use url()->current() . '/comment' (stored in $commentAction) instead of route('frontend.comments.store', $post), preventing 404 errors on translated slugs.

🎨 UI
Comment form layout: Replaced Tailwind grid classes (grid grid-cols-1 md:grid-cols-2 gap-4) with the theme's own .rj-form-row class, ensuring proper stacking on mobile via the existing @media (max-width: 640px) rule.