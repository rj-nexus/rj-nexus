<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | **Русский**
<!-- README-I18N:END -->

<br/>

![Status](https://img.shields.io/badge/Status-Stable-brightgreen)
![Release](https://img.shields.io/badge/Release-RJ%20CORE%201-10b981)
[![Version](https://img.shields.io/badge/Version-v1.12.4-blue)](https://github.com/rj-nexus/rj-nexus/releases)
![License](https://img.shields.io/badge/License-MIT-green)
[![Laravel](https://img.shields.io/badge/Laravel-12.74.0-red)](https://laravel.com/docs/12.x/releases)
![PHP](https://img.shields.io/badge/PHP-8.2-purple)
[![Languages](https://img.shields.io/badge/Languages-64-orange)](https://rj-nexus.github.io/documents/#supported-languages)
[![Cache](https://img.shields.io/badge/Cache-ResponseCache%20%2B%20LSCache-0ea5e9)](https://rjnexus.org/en/docs/caching)

<br/>

[Сайт](https://rjnexus.org) &nbsp;&bull;&nbsp; [Скачать](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [Документация](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [История изменений](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [История изменений RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [Темы и плагины](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [Обсуждения](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [Исходный код](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## О проекте

**RJ Nexus** — это современная система управления контентом с самостоятельным размещением, созданная на **Laravel 12.74.0**. Вы устанавливаете её на собственный хостинг, полностью сохраняете владение своими данными и расширяете возможности через изолированную систему плагинов и тем. В комплект входят визуальный конструктор страниц ([RJBuilder](https://rjnexus.org/en/docs/rj-builder)) с более чем 80 виджетами, встроенный **генератор маркетинговых публикаций**, двойной ИИ-движок ([настройка ИИ](https://rjnexus.org/en/docs/ai-setup)), **64 языка** с отдельными URL для каждого языка ([поддерживаемые языки](https://rj-nexus.github.io/documents/#supported-languages)), **двухуровневая система кэширования** ([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)) и установщик в браузере, который работает на любом виртуальном хостинге или VPS.

**RJ Nexus** — это также организация, которая стоит за проектом. Она размещает ядро CMS и экосистему вокруг него.

Официальный сайт: **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; Скачать: **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; Документация: **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Что нового в v1.12.4

В этом выпуске добавлено **9 новых языков**, и общее число достигло **64**. Вкладки перевода в редакторах записей и страниц теперь включают все языки, стилизованное **модальное окно подтверждения удаления** заменяет стандартный диалог браузера во всей панели администратора, а архивы меток и рубрик на сайте снова работают. Полный список изменений доступен в [истории изменений](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md).

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>9 новых языков: всего 64</b><br/>
      <b>Каталанский</b> (<code>ca</code>), <b>баскский</b> (<code>eu</code>), <b>валлийский</b> (<code>cy</code>), <b>йоруба</b> (<code>yo</code>), <b>самоанский</b> (<code>sm</code>), <b>бирманский</b> (<code>my</code>), <b>панджаби</b> (<code>pa</code>), <b>пушту</b> (<code>ps</code>) и <b>малагасийский</b> (<code>mg</code>) теперь доступны и в установщике, и в ядре системы. Смотрите <a href="https://rj-nexus.github.io/documents/#supported-languages">полный список языков</a>.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/slugs.svg" width="44" height="44" alt=""/><br/>
      <b>Переводы в редакторах записей и страниц</b><br/>
      Вкладки перевода в редакторах записей и страниц теперь включают все недавно добавленные языки, поэтому вы можете переводить контент на любой из них прямо в редакторе. Смотрите <a href="https://rjnexus.org/en/docs/translations">руководство по переводу</a>.
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/errors.svg" width="44" height="44" alt=""/><br/>
      <b>Собственное окно подтверждения удаления</b><br/>
      Стилизованное окно внутри приложения заменяет встроенный диалог браузера <code>confirm()</code> во всей панели администратора: комментарии, медиатека, системные журналы, шаблоны RJBuilder и подписчики рассылки. Перед удалением оно показывает название элемента (или их количество) и закрывается клавишей <code>Escape</code>, щелчком вне окна или кнопкой <b>Отмена</b>.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/search.svg" width="44" height="44" alt=""/><br/>
      <b>Исправлено: архивы меток и рубрик</b><br/>
      Страницы архивов, такие как <code>/blog?term=...&amp;taxonomy=tag</code> и <code>/blog?term=...&amp;taxonomy=category</code>, больше не возвращают ошибку 404. Фильтр теперь правильно определяет слаги и показывает подходящие записи.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Установка

RJ CMS устанавливается на любой виртуальный хостинг или VPS без единой правки кода.

1. **Загрузка.** Скачайте последний ZIP-архив выпуска и распакуйте его на веб-сервере (например, в `public_html`).
2. **Запуск установщика.** Откройте в браузере `https://yourdomain.com/install.php`.
3. **Следуйте шагам.** Выберите язык, проверьте требования к серверу, введите данные для доступа к базе данных и создайте учётную запись администратора.
4. **Демо-данные.** Установщик импортирует страницы, меню и шаблоны конструктора по умолчанию, чтобы сайт не начинался с пустого места.
5. **Защита сайта.** Удалите `install.php` и папку `installer/`, когда мастер установки предложит это сделать.

Скачайте последний ZIP-архив на [rjnexus.org/en/download](https://rjnexus.org/en/download), в [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) или на [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/). Подробности смотрите в [руководстве по установке](https://rjnexus.org/en/docs/installation) и [руководстве по началу работы](https://rjnexus.org/en/docs/getting-started).

### Обновления

Обновления применяются из панели администратора: откройте **Update** в боковом меню, проверьте наличие обновлений и установите новую версию. Чтобы обновить вручную, см. [руководство по ручному обновлению](https://rjnexus.org/en/docs/manual-update).

### Видеоруководство

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="Руководство по установке RJ CMS" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Основные возможности

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder: более 80 виджетов</b><br/>
      Визуальный конструктор страниц в духе Elementor с <b>более чем 80 готовыми виджетами</b>, перетаскиванием, адаптивными настройками и динамическими тегами. Смотрите <a href="https://rjnexus.org/en/docs/rj-builder">руководство по RJBuilder</a>, <a href="https://rjnexus.org/en/docs/widget-development">руководство по разработке виджетов</a> и <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">историю изменений RJBuilder</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>Интеграция ИИ</b><br/>
      Генерация контента, массовый перевод с сохранением HTML и автоматический SEO-аудит. Смотрите <a href="https://rjnexus.org/en/docs/ai-setup">настройку ИИ</a> и <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>Расширенная безопасность</b><br/>
      Двухфакторная аутентификация, подтверждение адреса электронной почты и ограничение частоты запросов.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>Роли и права доступа</b><br/>
      Гибкое управление доступом на основе ролей для каждого раздела панели администратора.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>Журнал действий</b><br/>
      Отслеживайте всё, что происходит в панели администратора, с ревизиями для записей и страниц.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>Многоязычность и RTL</b><br/>
      <b>64 языка</b> с отдельными URL для каждого языка и автоматическим отображением справа налево для арабского, персидского, иврита, пушту, урду и других RTL-языков. Смотрите <a href="https://rj-nexus.github.io/documents/#supported-languages">список языков</a> и <a href="https://rjnexus.org/en/docs/translations">руководство по переводу</a>.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Высокая производительность</b><br/>
      Двухуровневое кэширование страниц (Response Cache + LiteSpeed LSCache), оптимизация WebP, отложенная загрузка и быстрая сборка ресурсов через Vite. Смотрите <a href="https://rjnexus.org/en/docs/caching">руководство по кэшированию</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>Модульная архитектура</b><br/>
      Плагины и темы полностью изолированы и имеют собственные маршруты, представления и миграции. Смотрите руководства по <a href="https://rjnexus.org/en/docs/plugins">плагинам</a> и <a href="https://rjnexus.org/en/docs/theme-development">разработке тем</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>Темы и плагины</b><br/>
      Полный каталог доступен в <a href="https://github.com/rj-nexus/rj-registration">списке тем и плагинов</a>.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## Живая демонстрация

Попробовать RJ Nexus можно в демонстрации ниже.

> **Примечание:** на демо-сайте в данный момент может быть установлена не последняя версия. Он предназначен только для того, чтобы дать представление о внешнем виде и работе RJ Nexus.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **Демо-сайт** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **Панель администратора** | Добавьте `/admin` в конец URL демо-сайта: [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **Электронная почта** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **Пароль** | `admin123` |

---

## Кэширование

RJ CMS поставляется со встроенной двухуровневой системой кэширования страниц, поэтому сайт остаётся быстрым при реальной нагрузке даже на скромном виртуальном хостинге.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      Работает на <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>. Полные ответы приложения сохраняются и отдаются напрямую при повторных запросах, что позволяет пропустить большую часть работы фреймворка. Подходит для любого хостинга, особый сервер не требуется.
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
| Требования к хостингу | Любой хостинг с PHP | LiteSpeed / OpenLiteSpeed |
| Лучше всего подходит для | Универсального базового ускорения | Максимальной скорости на хостингах LiteSpeed |

Поведением кэша можно управлять в разделе **Admin &rarr; Settings &rarr; Cache**. Смотрите [руководство по кэшированию](https://rjnexus.org/en/docs/caching).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Поддерживаемые языки

Поддерживается 64 языка, включая отдельные URL для каждого языка (например, `/en/about` и `/az/haqqimizda`). Смотрите [полный список с названиями на родных языках и направлением текста](https://rj-nexus.github.io/documents/#supported-languages). Хотите добавить язык или улучшить перевод? Прочитайте [руководство по переводу](https://rjnexus.org/en/docs/translations).

<table>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/az.svg" width="32" alt="AZ"/><br/>Азербайджанский<br/><code>az</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/et.svg" width="32" alt="AM"/><br/>Амхарский<br/><code>am</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb.svg" width="32" alt="EN"/><br/>Английский<br/><code>en</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/sa.svg" width="32" alt="AR"/><br/>Арабский<br/><code>ar</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/am.svg" width="32" alt="HY"/><br/>Армянский<br/><code>hy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="EU"/><br/>Баскский <b>NEW</b><br/><code>eu</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/bd.svg" width="32" alt="BN"/><br/>Бенгальский<br/><code>bn</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mm.svg" width="32" alt="MY"/><br/>Бирманский <b>NEW</b><br/><code>my</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/bg.svg" width="32" alt="BG"/><br/>Болгарский<br/><code>bg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb-wls.svg" width="32" alt="CY"/><br/>Валлийский <b>NEW</b><br/><code>cy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/hu.svg" width="32" alt="HU"/><br/>Венгерский<br/><code>hu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/vn.svg" width="32" alt="VI"/><br/>Вьетнамский<br/><code>vi</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ht.svg" width="32" alt="HT"/><br/>Гаитянский креольский<br/><code>ht</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gr.svg" width="32" alt="EL"/><br/>Греческий<br/><code>el</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ge.svg" width="32" alt="KA"/><br/>Грузинский<br/><code>ka</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/dk.svg" width="32" alt="DA"/><br/>Датский<br/><code>da</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/il.svg" width="32" alt="HE"/><br/>Иврит<br/><code>he</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/id.svg" width="32" alt="ID"/><br/>Индонезийский<br/><code>id</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="ES"/><br/>Испанский<br/><code>es</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/it.svg" width="32" alt="IT"/><br/>Итальянский<br/><code>it</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="YO"/><br/>Йоруба <b>NEW</b><br/><code>yo</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kz.svg" width="32" alt="KK"/><br/>Казахский<br/><code>kk</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ad.svg" width="32" alt="CA"/><br/>Каталанский <b>NEW</b><br/><code>ca</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pe.svg" width="32" alt="QU"/><br/>Кечуа<br/><code>qu</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/rw.svg" width="32" alt="RW"/><br/>Киньяруанда<br/><code>rw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kg.svg" width="32" alt="KY"/><br/>Киргизский<br/><code>ky</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tw.svg" width="32" alt="ZH-TW"/><br/>Китайский (традиционный)<br/><code>zh_TW</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cn.svg" width="32" alt="ZH"/><br/>Китайский (упрощённый)<br/><code>zh</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kr.svg" width="32" alt="KO"/><br/>Корейский<br/><code>ko</code></td>
    <td align="center" width="16%"><b>KU</b><br/>Курдский<br/><code>ku</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/mg.svg" width="32" alt="MG"/><br/>Малагасийский <b>NEW</b><br/><code>mg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/my.svg" width="32" alt="MS"/><br/>Малайский<br/><code>ms</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/nz.svg" width="32" alt="MI"/><br/>Маори<br/><code>mi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="MR"/><br/>Маратхи<br/><code>mr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/de.svg" width="32" alt="DE"/><br/>Немецкий<br/><code>de</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/nl.svg" width="32" alt="NL"/><br/>Нидерландский<br/><code>nl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/no.svg" width="32" alt="NO"/><br/>Норвежский<br/><code>no</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="PA"/><br/>Панджаби <b>NEW</b><br/><code>pa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ir.svg" width="32" alt="FA"/><br/>Персидский<br/><code>fa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pl.svg" width="32" alt="PL"/><br/>Польский<br/><code>pl</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pt.svg" width="32" alt="PT"/><br/>Португальский<br/><code>pt</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/br.svg" width="32" alt="PT-BR"/><br/>Португальский (Бразилия)<br/><code>pt_BR</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/af.svg" width="32" alt="PS"/><br/>Пушту <b>NEW</b><br/><code>ps</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ro.svg" width="32" alt="RO"/><br/>Румынский<br/><code>ro</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ru.svg" width="32" alt="RU"/><br/>Русский<br/><code>ru</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ws.svg" width="32" alt="SM"/><br/>Самоанский <b>NEW</b><br/><code>sm</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/rs.svg" width="32" alt="SR"/><br/>Сербский<br/><code>sr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ke.svg" width="32" alt="SW"/><br/>Суахили<br/><code>sw</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ph.svg" width="32" alt="TL"/><br/>Тагальский<br/><code>tl</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/th.svg" width="32" alt="TH"/><br/>Тайский<br/><code>th</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TA"/><br/>Тамильский<br/><code>ta</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TE"/><br/>Телугу<br/><code>te</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tr.svg" width="32" alt="TR"/><br/>Турецкий<br/><code>tr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/uz.svg" width="32" alt="UZ"/><br/>Узбекский<br/><code>uz</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ua.svg" width="32" alt="UK"/><br/>Украинский<br/><code>uk</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pk.svg" width="32" alt="UR"/><br/>Урду<br/><code>ur</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fi.svg" width="32" alt="FI"/><br/>Финский<br/><code>fi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fr.svg" width="32" alt="FR"/><br/>Французский<br/><code>fr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="HA"/><br/>Хауса<br/><code>ha</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="HI"/><br/>Хинди<br/><code>hi</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/cz.svg" width="32" alt="CS"/><br/>Чешский<br/><code>cs</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/se.svg" width="32" alt="SV"/><br/>Шведский<br/><code>sv</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ee.svg" width="32" alt="ET"/><br/>Эстонский<br/><code>et</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/jp.svg" width="32" alt="JA"/><br/>Японский<br/><code>ja</code></td>
    <td align="center"></td>
    <td align="center"></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Скриншоты

### Панель администратора

<p align="center">
  <b>Глобальный ИИ-поиск (Ctrl+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="Скриншот окна глобального ИИ-поиска в панели администратора" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>Панель управления</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/dashboard.png" alt="Скриншот панели управления администратора" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>ИИ-центр</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="Скриншот ИИ-центра в панели администратора" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder (более 80 виджетов)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/02.png" alt="Скриншот конструктора страниц RJBuilder" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Записи</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="Скриншот страницы записей в панели администратора" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Медиатека</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/media-library-page.png" alt="Скриншот медиатеки в панели администратора" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Управление KYC</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="Скриншот страницы управления KYC в панели администратора" width="100%"/>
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

Смотрите руководства по [цветам](https://rjnexus.org/en/docs/colors), [уведомлениям](https://rjnexus.org/en/docs/notifications) и [настройке ИИ](https://rjnexus.org/en/docs/ai-setup).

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
</table>

### Публичная часть сайта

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
      <b>Личный кабинет</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="Скриншот страницы личного кабинета пользователя на сайте" width="100%"/>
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
  <b>Забыли пароль?</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="Запись процесса восстановления пароля" width="100%"/>
</p>

<p align="center">
  <b>Подтверждение пароля</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="Запись процесса подтверждения пароля" width="100%"/>
</p>

### Страницы ошибок

Смотрите [руководство по страницам ошибок](https://rjnexus.org/en/docs/error-pages), чтобы узнать, как они работают и как их настроить.

<table>
  <tr>
    <td width="33%" align="center"><b>400 Неверный запрос</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="Скриншот страницы ошибки 400 «Неверный запрос»" width="100%"/></td>
    <td width="33%" align="center"><b>401 Требуется аутентификация</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="Скриншот страницы ошибки 401 «Требуется аутентификация»" width="100%"/></td>
    <td width="33%" align="center"><b>403 Доступ запрещён</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="Скриншот страницы ошибки 403 «Доступ запрещён»" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 Не найдено</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="Скриншот страницы ошибки 404 «Не найдено»" width="100%"/></td>
    <td width="33%" align="center"><b>405 Недопустимый метод запроса</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="Скриншот страницы ошибки 405 «Недопустимый метод запроса»" width="100%"/></td>
    <td width="33%" align="center"><b>429 Превышен лимит запросов</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="Скриншот страницы ошибки 429 «Превышен лимит запросов»" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 Ошибка сервера (режим отладки)</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="Скриншот страницы ошибки 500 «Ошибка сервера» в режиме отладки" width="100%"/></td>
    <td width="50%" align="center"><b>504 Тайм-аут шлюза</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="Скриншот страницы ошибки 504 «Тайм-аут шлюза»" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Технологии

| Уровень | Технология |
|---------|------------|
| Бэкенд | Laravel 12.74.0, PHP 8.2 |
| База данных | MySQL |
| Фронтенд | Blade, Tailwind CSS v3, Alpine.js |
| Инструмент сборки | Vite |
| Кэширование | `laravel-responsecache`, `litespeed/lscache-laravel` |
| ИИ-движок | OpenRouter и Free AI Proxy |

## Ресурсы

| | Ресурс | Описание |
|:-:|--------|----------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | Официальный сайт |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Скачать](https://rjnexus.org/en/download) | Последний ZIP-архив выпуска (также в [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) и на [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Документация](https://rjnexus.org/en/docs) | Руководства и справочники на официальном сайте |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Центр документации](https://rj-nexus.github.io/documents/) | Все страницы документации в одном месте, включая [поддерживаемые языки](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [История изменений](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | Полная история выпусков RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [История изменений RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | История выпусков конструктора страниц |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [Темы и плагины](https://github.com/rj-nexus/rj-registration) | Каталог доступных тем и плагинов |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [Видео по установке](https://www.youtube.com/watch?v=BU4UXY2D3FU) | Пошаговое руководство на YouTube |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [Исходный код](https://github.com/rj-nexus/rj-nexus) | Репозиторий ядра RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Обсуждения](https://github.com/orgs/rj-nexus/discussions) | Вопросы, предложения и жалобы |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Сообщество и поддержка

Есть вопрос, предложение или жалоба? Присоединяйтесь к обсуждению в [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions). Нашли ошибку? Создайте [issue](https://github.com/rj-nexus/rj-nexus/issues). Хотите сначала поискать ответ? Загляните в [документацию](https://rjnexus.org/en/docs).

## Участие в разработке

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

Отчёты об ошибках, идеи новых функций и pull request приветствуются. Прежде чем браться за крупное изменение, создайте issue, сделайте форк репозитория, создайте ветку для новой функции, следуйте стандарту PSR-12 и откройте pull request с понятным описанием. Полезные руководства: [разработка виджетов](https://rjnexus.org/en/docs/widget-development), [плагины](https://rjnexus.org/en/docs/plugins), [разработка тем](https://rjnexus.org/en/docs/theme-development), [вспомогательные функции](https://rjnexus.org/en/docs/helper-functions) и [руководство по переводу](https://rjnexus.org/en/docs/translations). Просмотрите [открытые issue](https://github.com/rj-nexus/rj-nexus/issues), чтобы найти задачу для работы.

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

Автор: **Ruhid Javadov** &nbsp;&bull;&nbsp; Распространяется по лицензии MIT &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [Документация](https://rjnexus.org/en/docs)

</div>