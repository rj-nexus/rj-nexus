<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [Русский](./README.ru.md) | [فارسی](./README.fa.md) | **العربية**
<!-- README-I18N:END -->

<br/>

![Status](https://img.shields.io/badge/Status-Stable-brightgreen)
![Release](https://img.shields.io/badge/Release-RJ%20CORE%201-10b981)
[![Version](https://img.shields.io/badge/Version-v1.15.1-blue)](https://github.com/rj-nexus/rj-nexus/releases)
![License](https://img.shields.io/badge/License-MIT-green)
[![Laravel](https://img.shields.io/badge/Laravel-12.74.0-red)](https://laravel.com/docs/12.x/releases)
![PHP](https://img.shields.io/badge/PHP-8.2-purple)
[![Languages](https://img.shields.io/badge/Languages-75%2B-orange)](https://rj-nexus.github.io/documents/#supported-languages)
[![Cache](https://img.shields.io/badge/Cache-ResponseCache%20%2B%20LSCache-0ea5e9)](https://rjnexus.org/en/docs/caching)

<br/>

[الموقع](https://rjnexus.org) &nbsp;&bull;&nbsp; [التنزيل](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [التوثيق](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [سجل التغييرات](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [سجل تغييرات RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [القوالب والإضافات](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [النقاشات](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [الكود المصدري](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## نبذة عن المشروع

**RJ Nexus** هو نظام حديث لإدارة المحتوى يعمل على استضافتك الخاصة (self-hosted)، ومبني على **Laravel 12.74.0**. تثبّته على استضافتك، وتظل المالك الكامل لبياناتك، وتوسّعه من خلال نظام معزول للإضافات والقوالب. ويتضمن منشئ صفحات بصريًا يضم أكثر من 80 عنصر واجهة (widgets) ([RJBuilder](https://rjnexus.org/en/docs/rj-builder))، و**مولّد منشورات تسويقية** مدمجًا، ومحرك ذكاء اصطناعي مزدوجًا ([إعداد الذكاء الاصطناعي](https://rjnexus.org/en/docs/ai-setup))، و**75+ لغة** بروابط منفصلة لكل لغة ([اللغات المدعومة](https://rj-nexus.github.io/documents/#supported-languages))، و**نظام تخزين مؤقت من طبقتين** ([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching))، ومثبّتًا يعمل من المتصفح على أي استضافة مشتركة أو خادم افتراضي (VPS).

**RJ Nexus** هو أيضًا اسم المنظمة التي تقف وراء المشروع، وهي تجمع بين نواة نظام إدارة المحتوى والمنظومة المحيطة به.

الموقع الرسمي: **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; التنزيل: **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; التوثيق: **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## معلومات عامة

الإصدار الحالي: **v1.15.1**. تُنشر المزايا الجديدة والإصلاحات والقائمة الكاملة بالتغييرات لكل إصدار في [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) وفي [سجل التغييرات](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md).

| | |
|---|---|
| **الإصدار الحالي** | [v1.15.1](https://github.com/rj-nexus/rj-nexus/releases) |
| **ما الجديد** | [الإصدارات](https://github.com/rj-nexus/rj-nexus/releases) و[سجل التغييرات](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) |
| **الرخصة** | MIT |
| **الموقع الرسمي** | [rjnexus.org](https://rjnexus.org) |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## التثبيت

يُثبَّت RJ CMS على أي استضافة مشتركة أو خادم افتراضي (VPS) دون لمس سطر واحد من الكود.

1. **التنزيل.** احصل على أحدث إصدار بصيغة ZIP وفكّ ضغطه على خادم الويب الخاص بك (مثل `public_html`).
2. **تشغيل المثبّت.** افتح `https://yourdomain.com/install.php` في متصفحك.
3. **اتباع الخطوات.** اختر اللغة، وتحقق من متطلبات الخادم، وأدخل بيانات قاعدة البيانات، وأنشئ حساب المدير.
4. **البيانات التجريبية.** يستورد المثبّت صفحات وقوائم وقوالب منشئ افتراضية، حتى لا يبدأ موقعك فارغًا.
5. **تأمين الموقع.** احذف `install.php` ومجلد `installer/` عندما يطلب منك المعالج ذلك.

نزّل أحدث ملف ZIP من [rjnexus.org/en/download](https://rjnexus.org/en/download) أو [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) أو [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/). تجد مزيدًا من التفاصيل في [دليل التثبيت](https://rjnexus.org/en/docs/installation) و[دليل البدء](https://rjnexus.org/en/docs/getting-started).

### التحديثات

تُطبَّق التحديثات من لوحة التحكم: افتح قسم **التحديث** في الشريط الجانبي، وتحقق من وجود تحديثات، وثبّت الإصدار الجديد. وللتحديث يدويًا، راجع [دليل التحديث اليدوي](https://rjnexus.org/en/docs/manual-update).

### دليل بالفيديو

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="RJ CMS installation guide" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## المزايا الرئيسية

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; أكثر من 80 عنصر واجهة</b><br/>
      منشئ صفحات بصري بأسلوب Elementor يضم <b>أكثر من 80 عنصر واجهة جاهزًا</b>، مع السحب والإفلات، وعناصر تحكم للتجاوب مع الشاشات، ووسوم ديناميكية. راجع <a href="https://rjnexus.org/en/docs/rj-builder">دليل RJBuilder</a> و<a href="https://rjnexus.org/en/docs/widget-development">دليل تطوير عناصر الواجهة</a> و<a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">سجل تغييرات RJBuilder</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>تكامل الذكاء الاصطناعي</b><br/>
      توليد المحتوى، والترجمة الجماعية التي تحافظ على HTML، وتدقيق SEO تلقائيًا. راجع <a href="https://rjnexus.org/en/docs/ai-setup">إعداد الذكاء الاصطناعي</a> و<a href="https://rjnexus.org/en/docs/auto-seo">SEO التلقائي</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>أمان متقدم</b><br/>
      مصادقة ثنائية العامل، وتأكيد البريد الإلكتروني، وتحديد معدل الطلبات.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>الأدوار والصلاحيات</b><br/>
      تحكم دقيق في الوصول حسب الدور لكل قسم من أقسام الإدارة.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>سجل النشاط</b><br/>
      تتبّع ما يحدث في لوحة التحكم، مع مراجعات للمقالات والصفحات.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>تعدد اللغات ودعم RTL</b><br/>
      <b>75+ لغة</b> بروابط منفصلة لكل لغة، وعرض تلقائي من اليمين إلى اليسار للعربية والفارسية والعبرية والبشتو والأردية وغيرها من لغات RTL. راجع <a href="https://rj-nexus.github.io/documents/#supported-languages">قائمة اللغات</a> و<a href="https://rjnexus.org/en/docs/translations">دليل الترجمة</a>.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>الأداء أولًا</b><br/>
      تخزين مؤقت للصفحات من طبقتين (Response Cache + LiteSpeed LSCache)، وتحسين WebP، وتحميل كسول، وتجميع سريع للملفات باستخدام Vite. راجع <a href="https://rjnexus.org/en/docs/caching">دليل التخزين المؤقت</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>بنية معيارية</b><br/>
      الإضافات والقوالب معزولة بالكامل، ولها مساراتها وعروضها وترحيلاتها الخاصة. راجع دليلي <a href="https://rjnexus.org/en/docs/plugins">الإضافات</a> و<a href="https://rjnexus.org/en/docs/theme-development">تطوير القوالب</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>القوالب والإضافات</b><br/>
      تصفّح الكتالوج الكامل في <a href="https://github.com/rj-nexus/rj-registration">قائمة القوالب والإضافات</a>.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## العرض التجريبي المباشر

يمكنك تجربة RJ Nexus في العرض التجريبي أدناه.

> **ملاحظة:** قد لا يعمل موقع العرض التجريبي بأحدث إصدار في الوقت الحالي، وهو متاح فقط ليعطيك فكرة عن شكل RJ Nexus وطريقة عمله.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **موقع العرض التجريبي** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **لوحة التحكم** | أضف `/admin` إلى نهاية رابط العرض التجريبي: [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **البريد الإلكتروني** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **كلمة المرور** | `admin123` |

---

## التخزين المؤقت

يأتي RJ CMS بنظام مدمج للتخزين المؤقت للصفحات من طبقتين، فيظل موقعك سريعًا تحت حركة مرور حقيقية، حتى على استضافة مشتركة ضعيفة.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      يعمل بواسطة <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>. تُخزَّن استجابات التطبيق الكاملة وتُقدَّم مباشرة عند تكرار الطلبات، ما يلغي معظم عمل إطار العمل. ويعمل على أي استضافة، دون الحاجة إلى خادم خاص.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      يعمل بواسطة <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a>. على استضافات LiteSpeed وOpenLiteSpeed، تُخزَّن الصفحات مؤقتًا على مستوى خادم الويب وتُقدَّم قبل أن يبدأ PHP أصلًا.
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| الحزمة | `laravel-responsecache` | `litespeed/lscache-laravel` |
| مستوى التخزين المؤقت | التطبيق (Laravel) | خادم الويب (LiteSpeed) |
| متطلبات الاستضافة | أي استضافة PHP | LiteSpeed / OpenLiteSpeed |
| أفضل نتيجة | تسريع أساسي يعمل في كل مكان | أقصى سرعة على استضافة LiteSpeed |

يُدار سلوك التخزين المؤقت من **الإدارة &larr; الإعدادات &larr; التخزين المؤقت**. راجع [دليل التخزين المؤقت](https://rjnexus.org/en/docs/caching).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## اللغات المدعومة

<div align="center">

<a href="https://rj-nexus.github.io/documents/#supported-languages">
  <img src="https://img.shields.io/badge/Supported%20languages-75%2B-orange?style=for-the-badge" alt="75+ languages supported, view the full list"/>
</a>

**[عرض قائمة اللغات الكاملة &larr;](https://rj-nexus.github.io/documents/#supported-languages)**

</div>

يدعم RJ Nexus **75+ لغة**، مع روابط منفصلة لكل لغة (مثل `/en/about` و`/az/haqqimizda`). وتوجد القائمة الكاملة بالأسماء الأصلية واتجاه النص في [مركز التوثيق](https://rj-nexus.github.io/documents/#supported-languages). هل تريد إضافة لغة أو تحسين ترجمة؟ اقرأ [دليل الترجمة](https://rjnexus.org/en/docs/translations).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## لقطات الشاشة

### لوحة التحكم

<p align="center">
  <b>البحث العام بالذكاء الاصطناعي (Ctrl+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="Screenshot of the admin panel AI global search dialog" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>لوحة المعلومات</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/dashboard.png" alt="Screenshot of the admin dashboard" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>مركز الذكاء الاصطناعي</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="Screenshot of the admin AI center" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder (أكثر من 80 عنصر واجهة)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/rj-builder.png" alt="Screenshot of the RJBuilder page builder" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>المقالات</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="Screenshot of the admin posts page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>مكتبة الوسائط</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/gallery.png" alt="Screenshot of the admin media library" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>إدارة KYC</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="Screenshot of the admin KYC management page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>القوالب</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/theme.png" alt="القوالب" width="50%"/>
    </td>
  </tr>
</table>

#### الأدوات

<table>
  <tr>
    <td width="50%" align="center">
      <b>مولّد المنشورات التسويقية</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="Screenshot of the marketing post generator" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>الأدوات &larr; النسخ الاحتياطي</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="Screenshot of the backup tool" width="100%"/>
    </td>
  </tr>
</table>

#### الإعدادات

راجع أدلة [الألوان](https://rjnexus.org/en/docs/colors) و[الإشعارات](https://rjnexus.org/en/docs/notifications) و[إعداد الذكاء الاصطناعي](https://rjnexus.org/en/docs/ai-setup).

<table>
  <tr>
    <td width="50%" align="center">
      <b>الإعدادات &larr; الذكاء الاصطناعي</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="Screenshot of the AI settings page" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>الإعدادات &larr; الألوان</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="Screenshot of the color settings page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>إعدادات الإشعارات</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="Screenshot of the notification settings" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>الإعدادات &larr; التحديثات</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="Screenshot of the update settings page" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>الإعدادات &rarr; إعادة التوجيه</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/redrice.png" alt="الإعدادات &rarr; إعادة التوجيه" width="50%"/>
    </td>
  </tr>
</table>

### الواجهة الأمامية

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
      <b>حساب المستخدم</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="Screenshot of the frontend user account page" width="100%"/>
    </td>
  </tr>
</table>

### صفحات المصادقة

<p align="center">
  <b>تسجيل الدخول وإنشاء الحساب</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="Recording of the login and registration flow" width="100%"/>
</p>

<p align="center">
  <b>إعادة تعيين كلمة المرور</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="Recording of the password reset flow" width="100%"/>
</p>

<p align="center">
  <b>تأكيد البريد الإلكتروني</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="Recording of the email verification flow" width="100%"/>
</p>

<p align="center">
  <b>نسيت كلمة المرور</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="Recording of the forgot password flow" width="100%"/>
</p>

<p align="center">
  <b>تأكيد كلمة المرور</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="Recording of the password confirmation flow" width="100%"/>
</p>

### صفحات الأخطاء

راجع [دليل صفحات الأخطاء](https://rjnexus.org/en/docs/error-pages) لتعرف كيف تعمل وكيف تخصصها.

<table>
  <tr>
    <td width="33%" align="center"><b>400 طلب غير صالح</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="Screenshot of the 400 Bad Request error page" width="100%"/></td>
    <td width="33%" align="center"><b>401 غير مصرّح</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="Screenshot of the 401 Unauthorized error page" width="100%"/></td>
    <td width="33%" align="center"><b>403 ممنوع</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="Screenshot of the 403 Forbidden error page" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 غير موجود</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="Screenshot of the 404 Not Found error page" width="100%"/></td>
    <td width="33%" align="center"><b>405 الطريقة غير مسموحة</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="Screenshot of the 405 Method Not Allowed error page" width="100%"/></td>
    <td width="33%" align="center"><b>429 طلبات كثيرة جدًا</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="Screenshot of the 429 Too Many Requests error page" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 خطأ في الخادم (وضع التصحيح)</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="Screenshot of the 500 Server Error page in debug mode" width="100%"/></td>
    <td width="50%" align="center"><b>504 انتهت مهلة البوابة</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="Screenshot of the 504 Gateway Timeout error page" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## التقنيات المستخدمة

| الطبقة | التقنية |
|-------|------------|
| الواجهة الخلفية | Laravel 12.74.0, PHP 8.2 |
| قاعدة البيانات | MySQL |
| الواجهة الأمامية | Blade, Tailwind CSS v3, Alpine.js |
| أداة البناء | Vite |
| التخزين المؤقت | `laravel-responsecache`, `litespeed/lscache-laravel` |
| محرك الذكاء الاصطناعي | OpenRouter وFree AI Proxy |

## الموارد

| | المورد | الوصف |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | الموقع الرسمي |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [التنزيل](https://rjnexus.org/en/download) | أحدث إصدار ZIP (متاح أيضًا على [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) و[SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [التوثيق](https://rjnexus.org/en/docs) | أدلة ومراجع على الموقع الرسمي |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [مركز التوثيق](https://rj-nexus.github.io/documents/) | كل صفحات التوثيق في مكان واحد، بما فيها [اللغات المدعومة](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [سجل التغييرات](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | سجل الإصدارات الكامل لـ RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [سجل تغييرات RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | سجل إصدارات منشئ الصفحات |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [القوالب والإضافات](https://github.com/rj-nexus/rj-registration) | كتالوج القوالب والإضافات المتاحة |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [فيديو التثبيت](https://www.youtube.com/watch?v=BU4UXY2D3FU) | دليل خطوة بخطوة على YouTube |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [الكود المصدري](https://github.com/rj-nexus/rj-nexus) | مستودع نواة RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [النقاشات](https://github.com/orgs/rj-nexus/discussions) | الأسئلة والاقتراحات والملاحظات |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## المجتمع والدعم

هل لديك سؤال أو اقتراح أو شكوى؟ انضم إلى الحوار في [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions). وجدت خطأً؟ افتح [issue](https://github.com/rj-nexus/rj-nexus/issues). تبحث عن إجابة أولًا؟ راجع [التوثيق](https://rjnexus.org/en/docs).

## المساهمة

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

نرحب بتقارير الأخطاء وأفكار المزايا وطلبات السحب (pull requests). قبل بدء تغيير كبير، افتح issue، واعمل fork للمستودع، وأنشئ فرعًا للميزة، واتبع معيار PSR-12، وافتح طلب سحب بوصف واضح. أدلة مفيدة: [تطوير عناصر الواجهة](https://rjnexus.org/en/docs/widget-development) و[الإضافات](https://rjnexus.org/en/docs/plugins) و[تطوير القوالب](https://rjnexus.org/en/docs/theme-development) و[الدوال المساعدة](https://rjnexus.org/en/docs/helper-functions) و[دليل الترجمة](https://rjnexus.org/en/docs/translations). وللعثور على شيء تعمل عليه، راجع [الـ issues المفتوحة](https://github.com/rj-nexus/rj-nexus/issues).

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

المؤلف: **Ruhid Javadov** &nbsp;&bull;&nbsp; صدر برخصة MIT &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [التوثيق](https://rjnexus.org/en/docs)

</div>
