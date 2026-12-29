<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
**Русский** | [English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [فارسی](./README.fa.md)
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

[Сайт](https://rjnexus.org) &nbsp;&bull;&nbsp; [Скачать](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [Документация](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [Список изменений](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [Список изменений RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [Темы и плагины](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [Discussions](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [Исходный код](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## О проекте

**RJ Nexus** — современная самостоятельно размещаемая система управления контентом на базе **Laravel 12.74.0**. Вы устанавливаете её на собственный хостинг, остаётесь полноправным владельцем своих данных и расширяете возможности через изолированную систему плагинов и тем. В неё входят визуальный конструктор страниц с более чем 80 виджетами ([RJBuilder](https://rjnexus.org/en/docs/rj-builder)), встроенный **генератор маркетинговых публикаций**, двойной ИИ-движок ([настройка ИИ](https://rjnexus.org/en/docs/ai-setup)), **75+ языков** с отдельными URL для каждого языка ([поддерживаемые языки](https://rj-nexus.github.io/documents/#supported-languages)), **двухуровневая система кэширования** ([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)) и браузерный установщик, который работает на любом виртуальном хостинге или VPS.

**RJ Nexus** — также название организации, которая стоит за проектом. Она объединяет ядро CMS и всю экосистему вокруг него.

Официальный сайт: **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; Скачать: **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; Документация: **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Общая информация

Текущая версия: **v1.15.1**. Новые возможности, исправления и полный список изменений каждого релиза публикуются в [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) и в [списке изменений](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md).

| | |
|---|---|
| **Текущая версия** | [v1.15.1](https://github.com/rj-nexus/rj-nexus/releases) |
| **Что нового** | [Releases](https://github.com/rj-nexus/rj-nexus/releases) и [список изменений](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) |
| **Лицензия** | MIT |
| **Официальный сайт** | [rjnexus.org](https://rjnexus.org) |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Установка

RJ CMS устанавливается на любой виртуальный хостинг или VPS без единой правки кода.

1. **Скачайте.** Возьмите ZIP-архив последнего релиза и распакуйте его на веб-сервере (например, в `public_html`).
2. **Запустите установщик.** Откройте в браузере `https://yourdomain.com/install.php`.
3. **Следуйте шагам.** Выберите язык, проверьте требования к серверу, введите данные базы данных и создайте учётную запись администратора.
4. **Демо-данные.** Установщик импортирует страницы, меню и шаблоны конструктора по умолчанию, чтобы сайт не был пустым.
5. **Защитите сайт.** Удалите `install.php` и папку `installer/`, когда мастер попросит об этом.

Скачайте последний ZIP-архив на [rjnexus.org/en/download](https://rjnexus.org/en/download), в [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) или на [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/). Подробности есть в [руководстве по установке](https://rjnexus.org/en/docs/installation) и в [руководстве по началу работы](https://rjnexus.org/en/docs/getting-started).

### Обновления

Обновления устанавливаются из панели администратора: откройте раздел **Update** в боковом меню, проверьте наличие обновлений и установите новую версию. Чтобы обновить вручную, см. [руководство по ручному обновлению](https://rjnexus.org/en/docs/manual-update).

### Видеоинструкция

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="Видеоинструкция по установке RJ CMS" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Основные возможности

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; более 80 виджетов</b><br/>
      Визуальный конструктор страниц в стиле Elementor с <b>более чем 80 готовыми виджетами</b>, перетаскиванием, адаптивными настройками и динамическими тегами. См. <a href="https://rjnexus.org/en/docs/rj-builder">руководство по RJBuilder</a>, <a href="https://rjnexus.org/en/docs/widget-development">руководство по разработке виджетов</a> и <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">список изменений RJBuilder</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>Интеграция ИИ</b><br/>
      Генерация контента, массовый перевод с сохранением HTML и автоматический SEO-аудит. См. <a href="https://rjnexus.org/en/docs/ai-setup">настройку ИИ</a> и <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>Расширенная безопасность</b><br/>
      Двухфакторная аутентификация, подтверждение электронной почты и ограничение частоты запросов (rate limiting).
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>Роли и права доступа</b><br/>
      Точное управление доступом на основе ролей для каждого раздела панели администратора.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>Журнал действий</b><br/>
      Отслеживайте, что происходит в панели администратора, с версиями (ревизиями) для публикаций и страниц.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>Многоязычность и RTL</b><br/>
      <b>75+ языков</b> с отдельными URL для каждого языка и автоматическим отображением справа налево для арабского, персидского, иврита, пушту, урду и других RTL-языков. См. <a href="https://rj-nexus.github.io/documents/#supported-languages">список языков</a> и <a href="https://rjnexus.org/en/docs/translations">руководство по переводу</a>.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Скорость прежде всего</b><br/>
      Двухуровневый кэш страниц (Response Cache + LiteSpeed LSCache), оптимизация WebP, отложенная загрузка (lazy loading) и быстрая сборка ресурсов с помощью Vite. См. <a href="https://rjnexus.org/en/docs/caching">руководство по кэшированию</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>Модульная архитектура</b><br/>
      Плагины и темы полностью изолированы и имеют собственные маршруты, представления и миграции. См. руководства по <a href="https://rjnexus.org/en/docs/plugins">плагинам</a> и <a href="https://rjnexus.org/en/docs/theme-development">разработке тем</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>Темы и плагины</b><br/>
      Полный каталог можно посмотреть в <a href="https://github.com/rj-nexus/rj-registration">списке тем и плагинов</a>.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## Живая демонстрация

Вы можете попробовать RJ Nexus в демо ниже.

> **Примечание:** на демо-сайте может быть установлена не последняя версия. Он нужен только для того, чтобы дать представление о внешнем виде и работе RJ Nexus.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **Демо-сайт** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **Панель администратора** | Добавьте `/admin` в конец адреса демо: [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **Электронная почта** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **Пароль** | `admin123` |

---

## Кэширование

В RJ CMS встроена двухуровневая система кэширования страниц, поэтому сайт остаётся быстрым при реальной нагрузке, даже на слабом виртуальном хостинге.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      Работает на <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>. Полные ответы приложения сохраняются и отдаются напрямую при повторных запросах, что убирает большую часть работы фреймворка. Работает на любом хостинге, без специального сервера.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      Работает на <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a>. На хостингах LiteSpeed и OpenLiteSpeed страницы кэшируются на уровне веб-сервера и отдаются ещё до запуска PHP.
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| Пакет | `laravel-responsecache` | `litespeed/lscache-laravel` |
| Уровень кэша | Приложение (Laravel) | Веб-сервер (LiteSpeed) |
| Требование к хостингу | Любой PHP-хостинг | LiteSpeed / OpenLiteSpeed |
| Лучший результат | Универсальное базовое ускорение | Максимальная скорость на хостинге LiteSpeed |

Работой кэша управляют в **Admin &rarr; Settings &rarr; Cache**. См. [руководство по кэшированию](https://rjnexus.org/en/docs/caching).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Поддерживаемые языки

<div align="center">

<a href="https://rj-nexus.github.io/documents/#supported-languages">
  <img src="https://img.shields.io/badge/Supported%20languages-75%2B-orange?style=for-the-badge" alt="Поддерживается 75+ языков, посмотреть полный список"/>
</a>

**[Посмотреть полный список языков &rarr;](https://rj-nexus.github.io/documents/#supported-languages)**

</div>

RJ Nexus поддерживает **75+ языков**, включая отдельные URL для каждого языка (например, `/en/about` и `/az/haqqimizda`). Полный список с названиями на родном языке и направлением текста находится в [центре документации](https://rj-nexus.github.io/documents/#supported-languages). Хотите добавить язык или улучшить перевод? Прочитайте [руководство по переводу](https://rjnexus.org/en/docs/translations).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Скриншоты

### Панель администратора

<p align="center">
  <b>Глобальный поиск с ИИ (Ctrl+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="Скриншот окна глобального поиска с ИИ в панели администратора" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>Панель управления</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/dashboard.png" alt="Скриншот панели управления администратора" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>ИИ-центр</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="Скриншот ИИ-центра в панели администратора" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder (более 80 виджетов)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/rj-builder.png" alt="Скриншот конструктора страниц RJBuilder" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Публикации</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="Скриншот страницы публикаций в панели администратора" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Медиабиблиотека</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/gallery.png" alt="Скриншот медиабиблиотеки в панели администратора" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Управление KYC</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="Скриншот страницы управления KYC в панели администратора" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>Темы</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/theme.png" alt="Темы" width="50%"/>
    </td>
  </tr>
</table>

#### Инструменты

<table>
  <tr>
    <td width="50%" align="center">
      <b>Генератор маркетинговых публикаций</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="Скриншот генератора маркетинговых публикаций" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Инструменты &rarr; Резервное копирование</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="Скриншот инструмента резервного копирования" width="100%"/>
    </td>
  </tr>
</table>

#### Настройки

См. руководства по [цветам](https://rjnexus.org/en/docs/colors), [уведомлениям](https://rjnexus.org/en/docs/notifications) и [настройке ИИ](https://rjnexus.org/en/docs/ai-setup).

<table>
  <tr>
    <td width="50%" align="center">
      <b>Настройки &rarr; ИИ</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="Скриншот страницы настроек ИИ" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Настройки &rarr; Цвета</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="Скриншот страницы настроек цветов" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Настройки уведомлений</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="Скриншот настроек уведомлений" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Настройки &rarr; Обновления</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="Скриншот страницы настроек обновлений" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>Настройки &rarr; Перенаправления</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/redrice.png" alt="Настройки &rarr; Перенаправления" width="50%"/>
    </td>
  </tr>
</table>

### Фронтенд

<table>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front1.png" alt="Скриншот публичной части сайта, вид 1" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front2.png" alt="Скриншот публичной части сайта, вид 2" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front3.png" alt="Скриншот публичной части сайта, вид 3" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front4.png" alt="Скриншот публичной части сайта, вид 4" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front5.png" alt="Скриншот публичной части сайта, вид 5" width="100%"/></td>
    <td width="50%" align="center">
      <b>Учётная запись пользователя</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="Скриншот страницы учётной записи пользователя на сайте" width="100%"/>
    </td>
  </tr>
</table>

### Страницы аутентификации

<p align="center">
  <b>Вход и регистрация</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="Запись процесса входа и регистрации" width="100%"/>
</p>

<p align="center">
  <b>Сброс пароля</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="Запись процесса сброса пароля" width="100%"/>
</p>

<p align="center">
  <b>Подтверждение электронной почты</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="Запись процесса подтверждения электронной почты" width="100%"/>
</p>

<p align="center">
  <b>Забыли пароль</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="Запись процесса восстановления пароля" width="100%"/>
</p>

<p align="center">
  <b>Подтверждение пароля</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="Запись процесса подтверждения пароля" width="100%"/>
</p>

### Страницы ошибок

Как они работают и как их настроить, см. в [руководстве по страницам ошибок](https://rjnexus.org/en/docs/error-pages).

<table>
  <tr>
    <td width="33%" align="center"><b>400 Bad Request</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="Скриншот страницы ошибки 400 Bad Request" width="100%"/></td>
    <td width="33%" align="center"><b>401 Unauthorized</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="Скриншот страницы ошибки 401 Unauthorized" width="100%"/></td>
    <td width="33%" align="center"><b>403 Forbidden</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="Скриншот страницы ошибки 403 Forbidden" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 Not Found</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="Скриншот страницы ошибки 404 Not Found" width="100%"/></td>
    <td width="33%" align="center"><b>405 Method Not Allowed</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="Скриншот страницы ошибки 405 Method Not Allowed" width="100%"/></td>
    <td width="33%" align="center"><b>429 Too Many Requests</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="Скриншот страницы ошибки 429 Too Many Requests" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 Server Error (режим отладки)</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="Скриншот страницы ошибки 500 Server Error в режиме отладки" width="100%"/></td>
    <td width="50%" align="center"><b>504 Gateway Timeout</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="Скриншот страницы ошибки 504 Gateway Timeout" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Технологический стек

| Слой | Технология |
|-------|------------|
| Бэкенд | Laravel 12.74.0, PHP 8.2 |
| База данных | MySQL |
| Фронтенд | Blade, Tailwind CSS v3, Alpine.js |
| Сборка | Vite |
| Кэширование | `laravel-responsecache`, `litespeed/lscache-laravel` |
| ИИ-движок | OpenRouter и Free AI Proxy |

## Ресурсы

| | Ресурс | Описание |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | Официальный сайт |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Скачать](https://rjnexus.org/en/download) | Последний релиз в виде ZIP (также в [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) и на [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Документация](https://rjnexus.org/en/docs) | Руководства и справочники на официальном сайте |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Центр документации](https://rj-nexus.github.io/documents/) | Все страницы документации в одном месте, включая [поддерживаемые языки](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Список изменений](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | Полная история релизов RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [Список изменений RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | История релизов конструктора страниц |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [Темы и плагины](https://github.com/rj-nexus/rj-registration) | Каталог доступных тем и плагинов |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [Видео об установке](https://www.youtube.com/watch?v=BU4UXY2D3FU) | Пошаговая инструкция на YouTube |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [Исходный код](https://github.com/rj-nexus/rj-nexus) | Репозиторий ядра RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Discussions](https://github.com/orgs/rj-nexus/discussions) | Вопросы, предложения и отзывы |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Сообщество и поддержка

Есть вопрос, предложение или жалоба? Присоединяйтесь к обсуждению в [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions). Нашли ошибку? Откройте [issue](https://github.com/rj-nexus/rj-nexus/issues). Хотите сначала поискать ответ? Загляните в [документацию](https://rjnexus.org/en/docs).

## Участие в разработке

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

Отчёты об ошибках, идеи новых функций и pull request'ы приветствуются. Перед началом крупного изменения откройте issue, сделайте fork репозитория, создайте ветку для новой функции, следуйте стандарту PSR-12 и откройте pull request с понятным описанием. Полезные руководства: [разработка виджетов](https://rjnexus.org/en/docs/widget-development), [плагины](https://rjnexus.org/en/docs/plugins), [разработка тем](https://rjnexus.org/en/docs/theme-development), [вспомогательные функции](https://rjnexus.org/en/docs/helper-functions) и [руководство по переводу](https://rjnexus.org/en/docs/translations). Чтобы найти, чем заняться, посмотрите [открытые issues](https://github.com/rj-nexus/rj-nexus/issues).

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

Автор: **Ruhid Javadov** &nbsp;&bull;&nbsp; Распространяется по лицензии MIT &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [Документация](https://rjnexus.org/en/docs)

</div>