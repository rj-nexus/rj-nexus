# Changelog

All notable changes to this project will be documented in this file.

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