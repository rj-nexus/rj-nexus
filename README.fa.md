<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [Русский](./README.ru.md) | **فارسی**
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

[وب‌سایت](https://rjnexus.org) &nbsp;&bull;&nbsp; [دانلود](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [مستندات](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [تغییرات نسخه‌ها](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [تغییرات RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [قالب‌ها و افزونه‌ها](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [گفتگوها](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [کد منبع](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## درباره پروژه

**RJ Nexus** یک سیستم مدیریت محتوای مدرن و خودمیزبان است که بر پایه **Laravel 12.74.0** ساخته شده است. آن را روی هاست خودتان نصب می‌کنید، مالک کامل داده‌هایتان می‌مانید و می‌توانید آن را با سیستم مستقل افزونه و قالب گسترش دهید. این سیستم یک صفحه‌ساز بصری با بیش از ۸۰ ابزارک ([RJBuilder](https://rjnexus.org/en/docs/rj-builder))، یک **تولیدکننده پست بازاریابی** داخلی، یک موتور هوش مصنوعی دوگانه ([راه‌اندازی هوش مصنوعی](https://rjnexus.org/en/docs/ai-setup))، **۷۵+ زبان** با آدرس جداگانه برای هر زبان ([زبان‌های پشتیبانی‌شده](https://rj-nexus.github.io/documents/#supported-languages))، یک **سیستم کش دولایه** ([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)) و یک نصاب تحت مرورگر دارد که روی هر هاست اشتراکی یا VPS کار می‌کند.

**RJ Nexus** همچنین نام سازمانی است که پشت این پروژه قرار دارد. این سازمان هسته CMS و اکوسیستم پیرامون آن را کنار هم می‌آورد.

وب‌سایت رسمی: **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; دانلود: **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; مستندات: **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## اطلاعات کلی

نسخه فعلی: **v1.15.0**. قابلیت‌های جدید، رفع اشکال‌ها و فهرست کامل تغییرات هر نسخه در [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) و [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) منتشر می‌شود.

| | |
|---|---|
| **نسخه فعلی** | [v1.15.0](https://github.com/rj-nexus/rj-nexus/releases) |
| **تازه‌ها** | [Releases](https://github.com/rj-nexus/rj-nexus/releases) و [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) |
| **مجوز** | MIT |
| **وب‌سایت رسمی** | [rjnexus.org](https://rjnexus.org) |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## نصب

RJ CMS روی هر هاست اشتراکی یا VPS نصب می‌شود، بدون اینکه لازم باشد حتی یک خط کد را تغییر دهید.

1. **دانلود.** آخرین نسخه فایل ZIP را دریافت کنید و روی وب‌سرور خود (برای مثال در `public_html`) استخراج کنید.
2. **اجرای نصاب.** آدرس `https://yourdomain.com/install.php` را در مرورگر باز کنید.
3. **مراحل را دنبال کنید.** زبان را انتخاب کنید، نیازمندی‌های سرور را بررسی کنید، اطلاعات پایگاه داده را وارد کنید و حساب مدیر را بسازید.
4. **داده‌های نمونه.** نصاب صفحه‌ها، منوها و قالب‌های پیش‌فرض صفحه‌ساز را وارد می‌کند تا سایت شما خالی شروع نشود.
5. **امن‌سازی سایت.** وقتی جادوگر نصب از شما خواست، `install.php` و پوشه `installer/` را حذف کنید.

آخرین فایل ZIP را از [rjnexus.org/en/download](https://rjnexus.org/en/download)، [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) یا [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) دانلود کنید. جزئیات بیشتر در [راهنمای نصب](https://rjnexus.org/en/docs/installation) و [راهنمای شروع کار](https://rjnexus.org/en/docs/getting-started) آمده است.

### به‌روزرسانی

به‌روزرسانی‌ها از پنل مدیریت انجام می‌شود: بخش **Update** را در نوار کناری باز کنید، وجود نسخه جدید را بررسی کنید و آن را نصب کنید. برای به‌روزرسانی دستی، [راهنمای به‌روزرسانی دستی](https://rjnexus.org/en/docs/manual-update) را ببینید.

### راهنمای ویدیویی

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="RJ CMS installation guide" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## قابلیت‌های کلیدی

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; بیش از ۸۰ ابزارک</b><br/>
      یک صفحه‌ساز بصری به سبک Elementor با <b>بیش از ۸۰ ابزارک آماده</b>، کشیدن و رها کردن، کنترل‌های واکنش‌گرا و برچسب‌های پویا. <a href="https://rjnexus.org/en/docs/rj-builder">راهنمای RJBuilder</a>، <a href="https://rjnexus.org/en/docs/widget-development">راهنمای توسعه ابزارک</a> و <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">تغییرات RJBuilder</a> را ببینید.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>یکپارچگی با هوش مصنوعی</b><br/>
      تولید محتوا، ترجمه انبوه با حفظ HTML و ممیزی خودکار سئو. <a href="https://rjnexus.org/en/docs/ai-setup">راه‌اندازی هوش مصنوعی</a> و <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a> را ببینید.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>امنیت پیشرفته</b><br/>
      احراز هویت دو مرحله‌ای، تأیید ایمیل و محدودسازی نرخ درخواست.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>نقش‌ها و مجوزها</b><br/>
      کنترل دقیق دسترسی مبتنی بر نقش برای هر بخش از پنل مدیریت.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>گزارش فعالیت</b><br/>
      هر اتفاقی که در پنل مدیریت می‌افتد را پیگیری کنید، همراه با نسخه‌های قبلی پست‌ها و صفحه‌ها.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>چندزبانه و راست‌به‌چپ</b><br/>
      <b>۷۵+ زبان</b> با آدرس جداگانه برای هر زبان و نمایش خودکار راست‌به‌چپ برای عربی، فارسی، عبری، پشتو، اردو و سایر زبان‌های راست‌به‌چپ. <a href="https://rj-nexus.github.io/documents/#supported-languages">فهرست زبان‌ها</a> و <a href="https://rjnexus.org/en/docs/translations">راهنمای ترجمه</a> را ببینید.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>سرعت در اولویت</b><br/>
      کش صفحه دولایه (Response Cache + LiteSpeed LSCache)، بهینه‌سازی WebP، بارگذاری تنبل و کامپایل سریع فایل‌ها با Vite. <a href="https://rjnexus.org/en/docs/caching">راهنمای کش</a> را ببینید.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>معماری ماژولار</b><br/>
      افزونه‌ها و قالب‌ها کاملاً مستقل‌اند و مسیرها، نماها و مایگریشن‌های خودشان را دارند. راهنمای <a href="https://rjnexus.org/en/docs/plugins">افزونه‌ها</a> و <a href="https://rjnexus.org/en/docs/theme-development">توسعه قالب</a> را ببینید.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>قالب‌ها و افزونه‌ها</b><br/>
      فهرست کامل را در <a href="https://github.com/rj-nexus/rj-registration">فهرست قالب‌ها و افزونه‌ها</a> مرور کنید.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## دموی زنده

می‌توانید RJ Nexus را در دموی زیر امتحان کنید.

> **توجه:** ممکن است سایت دمو در حال حاضر آخرین نسخه را اجرا نکند. این دمو فقط برای این است که تصویری از ظاهر و عملکرد RJ Nexus به شما بدهد.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **سایت دمو** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **پنل مدیریت** | `/admin` را به انتهای آدرس دمو اضافه کنید: [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **ایمیل** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **رمز عبور** | `admin123` |

---

## کش

RJ CMS یک سیستم کش صفحه دولایه داخلی دارد، تا سایت شما زیر ترافیک واقعی و حتی روی هاست‌های اشتراکی ضعیف هم سریع بماند.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      با استفاده از <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>. پاسخ کامل برنامه ذخیره می‌شود و در درخواست‌های تکراری مستقیماً ارائه می‌شود، که بیشتر کار فریمورک را حذف می‌کند. روی هر هاستی و بدون نیاز به سرور خاص کار می‌کند.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      با استفاده از <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a>. روی هاست‌های LiteSpeed و OpenLiteSpeed، صفحه‌ها در سطح وب‌سرور کش می‌شوند و حتی پیش از شروع PHP ارائه می‌شوند.
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| پکیج | `laravel-responsecache` | `litespeed/lscache-laravel` |
| سطح کش | برنامه (Laravel) | وب‌سرور (LiteSpeed) |
| نیازمندی هاست | هر هاست PHP | LiteSpeed / OpenLiteSpeed |
| بهترین نتیجه | افزایش سرعت پایه برای همه | حداکثر سرعت روی هاست LiteSpeed |

رفتار کش از مسیر **Admin &rarr; Settings &rarr; Cache** مدیریت می‌شود. [راهنمای کش](https://rjnexus.org/en/docs/caching) را ببینید.

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## زبان‌های پشتیبانی‌شده

<div align="center">

<a href="https://rj-nexus.github.io/documents/#supported-languages">
  <img src="https://img.shields.io/badge/Supported%20languages-75%2B-orange?style=for-the-badge" alt="75+ languages supported, view the full list"/>
</a>

**[مشاهده فهرست کامل زبان‌ها &rarr;](https://rj-nexus.github.io/documents/#supported-languages)**

</div>

RJ Nexus از **۷۵+ زبان** پشتیبانی می‌کند و برای هر زبان آدرس جداگانه می‌سازد (برای مثال `/en/about` و `/az/haqqimizda`). فهرست کامل همراه با نام بومی و جهت نوشتار در [مرکز مستندات](https://rj-nexus.github.io/documents/#supported-languages) آمده است. می‌خواهید زبانی اضافه کنید یا ترجمه‌ای را بهتر کنید؟ [راهنمای ترجمه](https://rjnexus.org/en/docs/translations) را بخوانید.

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## تصاویر محیط

### پنل مدیریت

<p align="center">
  <b>جستجوی سراسری هوشمند (Ctrl+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="Screenshot of the admin panel AI global search dialog" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>داشبورد</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/dashboard.png" alt="Screenshot of the admin dashboard" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>مرکز هوش مصنوعی</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="Screenshot of the admin AI center" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder (بیش از ۸۰ ابزارک)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/rj-builder.png" alt="Screenshot of the RJBuilder page builder" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>پست‌ها</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="Screenshot of the admin posts page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>کتابخانه رسانه</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/gallery.png" alt="Screenshot of the admin media library" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>مدیریت KYC</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="Screenshot of the admin KYC management page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>پوسته‌ها</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/theme.png" alt="پوسته‌ها" width="50%"/>
    </td>
  </tr>
</table>

#### ابزارها

<table>
  <tr>
    <td width="50%" align="center">
      <b>تولیدکننده پست بازاریابی</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="Screenshot of the marketing post generator" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>ابزارها &rarr; پشتیبان‌گیری</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="Screenshot of the backup tool" width="100%"/>
    </td>
  </tr>
</table>

#### تنظیمات

راهنمای [رنگ‌ها](https://rjnexus.org/en/docs/colors)، [اعلان‌ها](https://rjnexus.org/en/docs/notifications) و [راه‌اندازی هوش مصنوعی](https://rjnexus.org/en/docs/ai-setup) را ببینید.

<table>
  <tr>
    <td width="50%" align="center">
      <b>تنظیمات &rarr; هوش مصنوعی</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="Screenshot of the AI settings page" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>تنظیمات &rarr; رنگ‌ها</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="Screenshot of the color settings page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>تنظیمات اعلان‌ها</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="Screenshot of the notification settings" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>تنظیمات &rarr; به‌روزرسانی‌ها</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="Screenshot of the update settings page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>تنظیمات &rarr; تغییر مسیرها</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/redrice.png" alt="تنظیمات &rarr; تغییر مسیرها" width="50%"/>
    </td>
  </tr>
</table>

### بخش کاربری سایت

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
      <b>حساب کاربری</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="Screenshot of the frontend user account page" width="100%"/>
    </td>
  </tr>
</table>

### صفحه‌های احراز هویت

<p align="center">
  <b>ورود و ثبت‌نام</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="Recording of the login and registration flow" width="100%"/>
</p>

<p align="center">
  <b>بازنشانی رمز عبور</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="Recording of the password reset flow" width="100%"/>
</p>

<p align="center">
  <b>تأیید ایمیل</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="Recording of the email verification flow" width="100%"/>
</p>

<p align="center">
  <b>فراموشی رمز عبور</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="Recording of the forgot password flow" width="100%"/>
</p>

<p align="center">
  <b>تأیید رمز عبور</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="Recording of the password confirmation flow" width="100%"/>
</p>

### صفحه‌های خطا

برای آشنایی با نحوه کار و سفارشی‌سازی آن‌ها، [راهنمای صفحه‌های خطا](https://rjnexus.org/en/docs/error-pages) را ببینید.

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
    <td width="50%" align="center"><b>500 Server Error (حالت اشکال‌زدایی)</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="Screenshot of the 500 Server Error page in debug mode" width="100%"/></td>
    <td width="50%" align="center"><b>504 Gateway Timeout</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="Screenshot of the 504 Gateway Timeout error page" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## فناوری‌های استفاده‌شده

| لایه | فناوری |
|-------|------------|
| بک‌اند | Laravel 12.74.0, PHP 8.2 |
| پایگاه داده | MySQL |
| فرانت‌اند | Blade, Tailwind CSS v3, Alpine.js |
| ابزار ساخت | Vite |
| کش | `laravel-responsecache`, `litespeed/lscache-laravel` |
| موتور هوش مصنوعی | OpenRouter و Free AI Proxy |

## منابع

| | منبع | توضیح |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | وب‌سایت رسمی |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [دانلود](https://rjnexus.org/en/download) | آخرین نسخه ZIP (همچنین در [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) و [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [مستندات](https://rjnexus.org/en/docs) | راهنماها و مراجع در وب‌سایت رسمی |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [مرکز مستندات](https://rj-nexus.github.io/documents/) | همه صفحه‌های مستندات در یک‌جا، از جمله [زبان‌های پشتیبانی‌شده](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | تاریخچه کامل نسخه‌های RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [RJBuilder Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | تاریخچه نسخه‌های صفحه‌ساز |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [قالب‌ها و افزونه‌ها](https://github.com/rj-nexus/rj-registration) | فهرست قالب‌ها و افزونه‌های موجود |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [ویدیوی نصب](https://www.youtube.com/watch?v=BU4UXY2D3FU) | راهنمای گام‌به‌گام در یوتیوب |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [کد منبع](https://github.com/rj-nexus/rj-nexus) | مخزن هسته RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [گفتگوها](https://github.com/orgs/rj-nexus/discussions) | پرسش‌ها، پیشنهادها و بازخورد |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## جامعه کاربری و پشتیبانی

سؤال، پیشنهاد یا شکایتی دارید؟ در [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions) گفتگو را شروع کنید. به باگ برخوردید؟ یک [issue](https://github.com/rj-nexus/rj-nexus/issues) باز کنید. اول دنبال پاسخ می‌گردید؟ [مستندات](https://rjnexus.org/en/docs) را ببینید.

## مشارکت

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

گزارش باگ، پیشنهاد قابلیت و pull request خوش‌آمد است. پیش از شروع یک تغییر بزرگ، یک issue باز کنید، مخزن را fork کنید، یک شاخه (branch) جدید بسازید، استاندارد PSR-12 را رعایت کنید و یک pull request با توضیح روشن ارسال کنید. راهنماهای مفید: [توسعه ابزارک](https://rjnexus.org/en/docs/widget-development)، [افزونه‌ها](https://rjnexus.org/en/docs/plugins)، [توسعه قالب](https://rjnexus.org/en/docs/theme-development)، [توابع کمکی](https://rjnexus.org/en/docs/helper-functions) و [راهنمای ترجمه](https://rjnexus.org/en/docs/translations). برای پیدا کردن کار، [issueهای باز](https://github.com/rj-nexus/rj-nexus/issues) را ببینید.

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

نویسنده: **Ruhid Javadov** &nbsp;&bull;&nbsp; منتشرشده تحت مجوز MIT &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [مستندات](https://rjnexus.org/en/docs)

</div>
