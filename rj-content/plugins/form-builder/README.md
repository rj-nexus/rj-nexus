# RJ Nexus - Form Builder Plugin

A powerful and flexible form creation plugin for RJ Nexus CMS. Build dynamic forms, manage submissions, and receive email notifications without writing any code.

**Current Version:** v1.3.0

## 🚀 Features

- **Dynamic Form Builder:** Easily create forms using an intuitive interface.
- **Custom Fields:** Supports text, email, phone, number, date, time, URL, textarea, select, checkbox, and file upload fields.
- **File Uploads:** Frontend submissions accept file uploads with a strict mime whitelist. Files are stored under `public/uploads/forms/{form_id}/` with randomized names.
- **Submission Management:** View, read, and manage user submissions directly from the admin panel, with a dedicated "Form Responses" section across all forms.
- **AJAX Submission:** Forms submit via `fetch` + `FormData`, showing inline success and validation messages without a page reload.
- **Auto-Read:** Opening a submission detail view marks it as `read` automatically.
- **Security First:** Built-in protection against Mass Assignment vulnerabilities and XSS attacks.
- **Customizable:** Supports custom placeholder text, help texts, options, and required fields.

## 🔒 Security Updates

- **v1.2.1:** Mass Assignment Protection and Strict Validation — sensitive attributes (`status`, `ip_address`, `user_agent`) are protected in Eloquent models, and frontend submissions only save validated data.
- **v1.3.0:** Frontend rate limiting (`throttle:10,1`) on `POST /form/{slug}` and a safe mime whitelist on file uploads.

*We strongly recommend updating to the latest version for all production environments.*

## 📦 Installation

This plugin is bundled with RJ Nexus.
1. Navigate to **Admin Panel -> Plugins**.
2. Locate **Form Builder** and click **Activate**.
3. The plugin will automatically run its database migrations.

## 📖 Usage

1. Go to **Admin -> Forms** (or **Form Responses** to view all submissions).
2. Click **Create Form** and give your form a name.
3. Add your desired fields and save.
4. Copy the generated shortcode or use the Form Widget in RJBuilder to display the form on your site.
5. View submissions per form from the Forms list, the form editor toolbar, or the global **Form Responses** page.

## 📝 Changelog

Please see [CHANGELOG.md](CHANGELOG.md) for more information on what has changed recently.

## 🛡️ Support

For issues, feature requests, or security reports, please contact the RJ Nexus support team.