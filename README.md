<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
**English** | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [Русский](./README.ru.md) | [فارسی](./README.fa.md) | [العربية](./README.ar.md)
<!-- README-I18N:END -->

<br/>

![Status](https://img.shields.io/badge/Status-Stable-brightgreen)
![Release](https://img.shields.io/badge/Release-RJ%20CORE%201-10b981)
[![Version](https://img.shields.io/badge/Version-v1.15.0-blue)](https://github.com/rj-nexus/rj-nexus/releases)
![License](https://img.shields.io/badge/License-MIT-green)
[![Laravel](https://img.shields.io/badge/Laravel-12.74.0-red)](https://laravel.com/docs/12.x/releases)
![PHP](https://img.shields.io/badge/PHP-8.2-purple)
[![Languages](https://img.shields.io/badge/Languages-75%2B-orange)](https://rj-nexus.github.io/documents/#supported-languages)
[![Cache](https://img.shields.io/badge/Cache-ResponseCache%20%2B%20LSCache-0ea5e9)](https://rjnexus.org/en/docs/caching)

<br/>

[Website](https://rjnexus.org) &nbsp;&bull;&nbsp; [Download](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [Documentation](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [RJBuilder Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [Themes & Plugins](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [Discussions](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [Source Code](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## About

**RJ Nexus** is a modern, self-hosted content management system built on **Laravel 12.74.0**. You install it on your own hosting, you stay the full owner of your data, and you extend it through an isolated plugin and theme system. It includes a visual page builder with more than 80 widgets ([RJBuilder](https://rjnexus.org/en/docs/rj-builder)), a built-in **Marketing Post Generator**, a dual AI engine ([AI setup](https://rjnexus.org/en/docs/ai-setup)), **75+ languages** with separate URLs per language ([supported languages](https://rj-nexus.github.io/documents/#supported-languages)), a **two-layer caching system** ([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)) and a browser-based installer that works on any shared hosting or VPS.

**RJ Nexus** is also the name of the organization behind the project. It brings together the CMS core and the ecosystem around it.

Official website: **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; Download: **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; Documentation: **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## General information

Current version: **v1.15.0**. New features, fixes and the full list of changes for every release are published in [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) and the [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md).

| | |
|---|---|
| **Current version** | [v1.15.0](https://github.com/rj-nexus/rj-nexus/releases) |
| **What's new** | [Releases](https://github.com/rj-nexus/rj-nexus/releases) and [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) |
| **License** | MIT |
| **Official website** | [rjnexus.org](https://rjnexus.org) |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Installation

RJ CMS installs on any shared hosting or VPS without touching a single line of code.

1. **Download.** Get the latest ZIP release and extract it on your web server (for example, `public_html`).
2. **Run the installer.** Open `https://yourdomain.com/install.php` in your browser.
3. **Follow the steps.** Choose a language, check the server requirements, enter your database details and create your admin account.
4. **Demo data.** The installer imports default pages, menus and builder templates, so your site does not start empty.
5. **Secure the site.** Delete `install.php` and the `installer/` folder when the wizard asks you to.

Download the latest ZIP from [rjnexus.org/en/download](https://rjnexus.org/en/download), [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) or [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/). More details are in the [installation guide](https://rjnexus.org/en/docs/installation) and the [getting started guide](https://rjnexus.org/en/docs/getting-started).

### Updates

Updates are applied from the admin panel: open the **Update** section in the sidebar, check for updates and install the new version. To update manually, see the [manual update guide](https://rjnexus.org/en/docs/manual-update).

### Video guide

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="RJ CMS installation guide" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Key features

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; 80+ widgets</b><br/>
      An Elementor-style visual page builder with <b>more than 80 ready-made widgets</b>, drag and drop, responsive controls and dynamic tags. See the <a href="https://rjnexus.org/en/docs/rj-builder">RJBuilder guide</a>, the <a href="https://rjnexus.org/en/docs/widget-development">widget development guide</a> and the <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">RJBuilder changelog</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>AI integration</b><br/>
      Content generation, bulk translation that preserves HTML, and automatic SEO audits. See <a href="https://rjnexus.org/en/docs/ai-setup">AI setup</a> and <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>Advanced security</b><br/>
      Two-factor authentication, email verification and rate limiting.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>Roles & permissions</b><br/>
      Precise role-based access control for every admin section.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>Activity log</b><br/>
      Track what happens in the admin panel, with revisions for posts and pages.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>Multilingual & RTL</b><br/>
      <b>75+ languages</b> with separate URLs per language, and automatic right-to-left display for Arabic, Persian, Hebrew, Pashto, Urdu and other RTL languages. See the <a href="https://rj-nexus.github.io/documents/#supported-languages">language list</a> and the <a href="https://rjnexus.org/en/docs/translations">translation guide</a>.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Performance first</b><br/>
      Two-layer page cache (Response Cache + LiteSpeed LSCache), WebP optimization, lazy loading and fast asset compilation with Vite. See the <a href="https://rjnexus.org/en/docs/caching">caching guide</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>Modular architecture</b><br/>
      Plugins and themes are fully isolated, with their own routes, views and migrations. See the <a href="https://rjnexus.org/en/docs/plugins">plugins</a> and <a href="https://rjnexus.org/en/docs/theme-development">theme development</a> guides.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>Themes & plugins</b><br/>
      Browse the full catalog in the <a href="https://github.com/rj-nexus/rj-registration">themes and plugins list</a>.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## Live demo

You can try RJ Nexus in the demo below.

> **Note:** The demo site may not be running the latest version at the moment. It is provided only to give you an idea of how RJ Nexus looks and works.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **Demo site** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **Admin panel** | Add `/admin` to the end of the demo URL: [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **Email** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **Password** | `admin123` |

---

## Caching

RJ CMS comes with a built-in two-layer page caching system, so your site stays fast under real traffic, even on weak shared hosting.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      Powered by <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>. Full application responses are stored and served directly on repeat requests, which removes most of the framework work. It works on any hosting, without a special server.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      Powered by <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a>. On LiteSpeed and OpenLiteSpeed hosting, pages are cached at the web server level and served before PHP even starts.
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| Package | `laravel-responsecache` | `litespeed/lscache-laravel` |
| Cache level | Application (Laravel) | Web server (LiteSpeed) |
| Hosting requirement | Any PHP hosting | LiteSpeed / OpenLiteSpeed |
| Best result | Universal baseline speed-up | Maximum speed on LiteSpeed hosting |

Cache behavior is managed in **Admin &rarr; Settings &rarr; Cache**. See the [caching guide](https://rjnexus.org/en/docs/caching).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Supported languages

<div align="center">

<a href="https://rj-nexus.github.io/documents/#supported-languages">
  <img src="https://img.shields.io/badge/Supported%20languages-75%2B-orange?style=for-the-badge" alt="75+ languages supported, view the full list"/>
</a>

**[View the full language list &rarr;](https://rj-nexus.github.io/documents/#supported-languages)**

</div>

RJ Nexus supports **75+ languages**, including separate URLs for each language (for example, `/en/about` and `/az/haqqimizda`). The full list with native names and text direction is in the [documentation center](https://rj-nexus.github.io/documents/#supported-languages). Want to add a language or improve a translation? Read the [translation guide](https://rjnexus.org/en/docs/translations).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Screenshots

### Admin panel

<p align="center">
  <b>AI global search (Ctrl+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="Screenshot of the admin panel AI global search dialog" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>Dashboard</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/dashboard.png" alt="Screenshot of the admin dashboard" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>AI Center</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="Screenshot of the admin AI center" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder (80+ widgets)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/rj-builder.png" alt="Screenshot of the RJBuilder page builder" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Posts</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="Screenshot of the admin posts page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Media library</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/gallery.png" alt="Screenshot of the admin media library" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>KYC management</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="Screenshot of the admin KYC management page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>Themes</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/theme.png" alt="Screenshot of the admin themes page" width="50%"/>
    </td>
  </tr>
</table>

#### Tools

<table>
  <tr>
    <td width="50%" align="center">
      <b>Marketing Post Generator</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="Screenshot of the marketing post generator" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Tools &rarr; Backup</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="Screenshot of the backup tool" width="100%"/>
    </td>
  </tr>
</table>

#### Settings

See the guides for [colors](https://rjnexus.org/en/docs/colors), [notifications](https://rjnexus.org/en/docs/notifications) and [AI setup](https://rjnexus.org/en/docs/ai-setup).

<table>
  <tr>
    <td width="50%" align="center">
      <b>Settings &rarr; AI</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="Screenshot of the AI settings page" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Settings &rarr; Colors</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="Screenshot of the color settings page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Notification settings</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="Screenshot of the notification settings" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Settings &rarr; Updates</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="Screenshot of the update settings page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>Settings &rarr; Redirects</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/redrice.png" alt="Screenshot of the URL redirects settings page" width="50%"/>
    </td>
  </tr>
</table>

### Frontend

<table>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front1.png" alt="Screenshot of the public frontend, view 1" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front2.png" alt="Screenshot of the public frontend, view 2" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front3.png" alt="Screenshot of the public frontend, view 3" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front4.png" alt="Screenshot of the public frontend, view 4" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front5.png" alt="Screenshot of the public frontend, view 5" width="100%"/></td>
    <td width="50%" align="center">
      <b>User account</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="Screenshot of the frontend user account page" width="100%"/>
    </td>
  </tr>
</table>

### Authentication pages

<p align="center">
  <b>Login and registration</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="Recording of the login and registration flow" width="100%"/>
</p>

<p align="center">
  <b>Password reset</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="Recording of the password reset flow" width="100%"/>
</p>

<p align="center">
  <b>Email verification</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="Recording of the email verification flow" width="100%"/>
</p>

<p align="center">
  <b>Forgot password</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="Recording of the forgot password flow" width="100%"/>
</p>

<p align="center">
  <b>Password confirmation</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="Recording of the password confirmation flow" width="100%"/>
</p>

### Error pages

See the [error pages guide](https://rjnexus.org/en/docs/error-pages) to learn how they work and how to customize them.

<table>
  <tr>
    <td width="33%" align="center"><b>400 Bad Request</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="Screenshot of the 400 Bad Request error page" width="100%"/></td>
    <td width="33%" align="center"><b>401 Unauthorized</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="Screenshot of the 401 Unauthorized error page" width="100%"/></td>
    <td width="33%" align="center"><b>403 Forbidden</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="Screenshot of the 403 Forbidden error page" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 Not Found</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="Screenshot of the 404 Not Found error page" width="100%"/></td>
    <td width="33%" align="center"><b>405 Method Not Allowed</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="Screenshot of the 405 Method Not Allowed error page" width="100%"/></td>
    <td width="33%" align="center"><b>429 Too Many Requests</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="Screenshot of the 429 Too Many Requests error page" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 Server Error (debug mode)</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="Screenshot of the 500 Server Error page in debug mode" width="100%"/></td>
    <td width="50%" align="center"><b>504 Gateway Timeout</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="Screenshot of the 504 Gateway Timeout error page" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Tech stack

| Layer | Technology |
|-------|------------|
| Backend | Laravel 12.74.0, PHP 8.2 |
| Database | MySQL |
| Frontend | Blade, Tailwind CSS v3, Alpine.js |
| Build tool | Vite |
| Caching | `laravel-responsecache`, `litespeed/lscache-laravel` |
| AI engine | OpenRouter and Free AI Proxy |

## Resources

| | Resource | Description |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | Official website |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Download](https://rjnexus.org/en/download) | Latest ZIP release (also on [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) and [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Documentation](https://rjnexus.org/en/docs) | Guides and references on the official website |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Documentation center](https://rj-nexus.github.io/documents/) | All documentation pages in one place, including [supported languages](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | Full release history of RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [RJBuilder Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | Release history of the page builder |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [Themes & Plugins](https://github.com/rj-nexus/rj-registration) | Catalog of available themes and plugins |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [Installation video](https://www.youtube.com/watch?v=BU4UXY2D3FU) | Step-by-step guide on YouTube |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [Source code](https://github.com/rj-nexus/rj-nexus) | RJ CMS core repository |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Discussions](https://github.com/orgs/rj-nexus/discussions) | Questions, suggestions and feedback |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Community & support

Have a question, suggestion or complaint? Join the conversation in [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions). Found a bug? Open an [issue](https://github.com/rj-nexus/rj-nexus/issues). Looking for an answer first? Check the [documentation](https://rjnexus.org/en/docs).

## Contributing

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

Bug reports, feature ideas and pull requests are welcome. Before starting a big change, open an issue, fork the repository, create a feature branch, follow the PSR-12 standard and open a pull request with a clear description. Useful guides: [widget development](https://rjnexus.org/en/docs/widget-development), [plugins](https://rjnexus.org/en/docs/plugins), [theme development](https://rjnexus.org/en/docs/theme-development), [helper functions](https://rjnexus.org/en/docs/helper-functions) and the [translation guide](https://rjnexus.org/en/docs/translations). To find something to work on, check the [open issues](https://github.com/rj-nexus/rj-nexus/issues).

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

Author: **Ruhid Javadov** &nbsp;&bull;&nbsp; Released under the MIT License &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [Documentation](https://rjnexus.org/en/docs)

</div>
