# Changelog

All notable changes to RJ Nexus will be documented in this file.

## [v1.12.3] - 2026-11-29

### 🔒 Security

- **Dependency security updates:** Updated Symfony components (`symfony/http-kernel`, `symfony/routing`, `symfony/mailer`) to patched versions. The updates address security advisories CVE-2026-133743, CVE-2026-133746, CVE-2026-133751, CVE-2026-133754, and CVE-2026-133755.

### ⚡ Improved

- **Laravel framework:** Updated Laravel from `12.69.3` to `12.74.0`. This is a maintenance update within Laravel 12 and contains no breaking changes.

### Upgrade

Replace the updated files (including `vendor/` and `composer.lock`) and clear the cache with `php artisan optimize:clear`. Your settings and data remain unchanged.