# Changelog

All notable changes to the Form Builder plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.4.0] - 2026-12-29

### Added

- **Multi-Language Forms:** Forms, fields, options and messages can now be translated into any number of frontend locales. Translations are stored as JSON on `rj_forms.translations` and `rj_form_fields.translations`.
- **Form-Level Translations:** Form `name`, `description`, `submit_text`, `success_message` and `error_message` can be translated per-locale. A "Translations" panel with language tabs and flag icons is shown in the form editor whenever more than one frontend locale is configured.
- **Field-Level Translations:** Field `label`, `placeholder` and `help_text` can be translated per-locale through a collapsible "Translations" section on every field row.
- **Option-Level Translations:** Select and checkbox options now store a `value` (stable identifier) and a `label` (translated per-locale). The editor exposes per-locale inputs under each option, with language flags as visual anchors.
- **Submission Locale Tracking:** New `locale` column on `rj_form_submissions` records the language a submission was entered in. Value is captured from `app()->getLocale()` at submission time.
- **Translated Submission Display:** Submissions list and detail views render field labels and option values (select/checkbox) using the submission's stored locale, with base-locale fallback for missing values. Each row in the "Form Responses" table shows a compact locale badge.
- **Language Flags in Editor:** Create and edit views include the `$rjFlagUrl` closure and `.rj-cflag` CSS, so translation tabs and field translation blocks display the flag for each locale (falls back to a 2-letter initial badge when a flag file is missing).
- **`Form::translatedName()` / `translatedDescription()`:** New helper methods returning the translated value for the current locale or falling back to the base column.
- **`FormField::translatedLabel()` / `translatedPlaceholder()` / `translatedHelpText()`:** New helper methods for retrieving translated field strings.
- **`FormField::optionList()` / `optionLabel()`:** New helper methods returning translated option lists (`[{value, label}]`) and individual option labels.
- **`FormSubmission::localeOrDefault()` / `fieldLabel()` / `displayValue()`:** New helpers used by admin views to display translated content.
- **Le Bistro Contact Form Widget:** Widget now renders translated labels, placeholders, help texts, option labels and submit button text for the active frontend locale.

### Changed

- **Options Format:** The `options` column on `rj_form_fields` now stores objects with `value` and `label` keys instead of plain strings (`[{"value": "opt_1", "label": "Option 1"}]`). Submission data continues to store the `value` (stable, language-independent), so existing submissions remain valid.
- **Backward Compatible Normalization:** Legacy string arrays in `options` are automatically converted to `[{value, label}]` on read via `FormField::normalizeOptions()` — no data migration required for existing forms.
- **Form Schema Dropdown:** Form selection dropdowns in the widget schema now display the translated form name for the current admin locale.
- **Form Submission Handler:** Uses the translated `success_message` from the form's translations (with `settings['success_message']` fallback, then the global `__()` default).
- **Widget Rendering:** `FormWidget` now passes translated form title, description, submit text and messages to the widget view. Field labels, placeholders, help text and option labels are rendered via the translated methods instead of `__()`.
- **Form Editor Dropdowns:** Field type dropdown now mirrors the full supported list (`text`, `email`, `tel`, `url`, `number`, `date`, `time`, `textarea`, `select`, `checkbox`, `file`) on both create and edit pages.

### Fixed

- **Form Builder Translations Not Applied:** Form-builder content (form name, field labels, options, submit text, messages) was previously passed through Laravel's `__()` helper which reads from `lang/{locale}.json` — a namespace that only contains core CMS strings. Plugin-owned translations were therefore never shown on the frontend. All rendering now uses the plugin's own translation helpers with proper base-locale fallback.
- **Submission Locale Not Captured:** Submissions had no way to record which language the user submitted in. The new `locale` column captures this at submission time, so admin views can display translated field labels and option labels for that specific submission.
- **Checkbox State Restoration:** The checkbox `checked` state compared the option *label* instead of the option *value*, so `old()` state restoration failed after validation errors when labels and values differed. Now compares by `value`.
- **Option Value/Label Ambiguity:** Previously the option label *was* the option value — meaning submission data depended on the display language. Now `value` is a stable slug (derived once from the base-locale label) and `label` is translated per-locale, so submissions remain language-independent.

### Security

- **Translation Sanitization:** All translations saved through `FormController` are trimmed, empty values filtered out, and only accepted for known locale keys. The base locale is stripped from the `translations` JSON to avoid duplication. Option translation keys are validated against the field's actual option values so stale/unknown keys cannot be persisted.
- **Submission Locale Validation:** The `locale` column is only set from `app()->getLocale()` at submission time — it cannot be spoofed through request input.

### Upgrade Notes

- Run `php artisan migrate` to add the `translations` columns to `rj_forms` and `rj_form_fields` and the `locale` column to `rj_form_submissions`.
- Existing forms, fields, options and submissions are fully compatible — no data migration needed. Legacy string-based options are normalized on the fly when the editor loads and on save.
- If the widget or admin views still render old strings after the update, clear the view cache:

## [1.3.0] - 2026-12-25

### Added

- **File Upload Support:** Frontend form submission now accepts file uploads with a strict mime whitelist (images, documents, archives, media). Files are stored under `public/uploads/forms/{form_id}/` with randomized names.
- **Form Responses Admin Section:** New "Form Responses" menu entry and global submissions page with status tabs (All / New / Read / Archived), form filter, preview snippets and pagination.
- **Per-Form Submissions View:** Dedicated submissions listing for each form, accessible from the Forms list and from the form editor toolbar.
- **Submission Detail View:** Full submission view with field labels (from the form definition), array values (checkbox), clickable file links, status, date, IP address and user agent.
- **Auto-Read Status:** Opening a submission detail view automatically marks it as `read`.
- **AJAX Form Submission:** Widget now submits via `fetch` + `FormData`, shows inline success and validation error messages, resets the form on success and keeps the mascot in sync with server responses.
- **File Field Type in Form Editor:** Added `file`, `url`, `number`, `date` and `time` field types to the form editor dropdown (both create and edit views).
- **Options / Placeholder / Help Text UI:** Form editor now exposes inputs for `placeholder`, `help_text` and multi-line `options` (for select and checkbox fields).
- **Session Flash Display:** Widget now renders session `success`, `error` and `$errors->first()` messages inside the inline message box with dedicated success/error styles (including dark preset variants).
- **Global Form Responses Route:** Added `GET /admin/plugin/forms/submissions` (registered before the `/{form}` catch-all route).

### Changed

- **Shared Field Sync Logic:** `FormController@store` now persists `fields` (previously only `update` did). Extracted common logic into `FormController::syncFields()`.
- **Field Type Whitelist:** `FormController` now validates incoming field types against an allow-list before saving.
- **Options Sanitization:** Select and checkbox options are trimmed, filtered for empty values and stored as JSON (or `null` when empty).
- **Widget Styling:** Added styles for the file input (including `::file-selector-button`) and success/error message boxes across all design presets.

### Fixed

- **`help_text` Not Saved:** The `help_text` column on `rj_form_fields` is now persisted on create and update.
- **Widget Multipart Encoding:** Added `enctype="multipart/form-data"` to the form tag so file uploads are submitted correctly.

### Security

- **Frontend Rate Limiting:** `POST /form/{slug}` is now throttled to 10 requests per minute (`throttle:10,1`).
- **Upload Mime Whitelist:** Uploaded files are restricted to a safe list of extensions (images, documents, archives, media) via Laravel's `mimes:` validation.

## [1.2.1] - 2026-11-06

### 🛡️ Security Patch

This patch release adds an additional layer of security to the admin routes to prevent DoS (Denial of Service) and brute-force attacks.

- **Rate Limiting Added:** Applied `throttle:60,1` middleware to all admin routes (`admin/plugin/forms/*`) in `routes/admin.php` to restrict excessive requests.