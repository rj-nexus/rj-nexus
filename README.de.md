<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | **Deutsch** | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [Русский](./README.ru.md) | [فارسی](./README.fa.md)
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

[Webseite](https://rjnexus.org) &nbsp;&bull;&nbsp; [Download](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [Dokumentation](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [RJBuilder-Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [Themes & Plugins](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [Diskussionen](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [Quellcode](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Über das Projekt

**RJ Nexus** ist ein modernes, selbst gehostetes Content-Management-System auf Basis von **Laravel 12.74.0**. Sie installieren es auf Ihrem eigenen Hosting, bleiben vollständiger Eigentümer Ihrer Daten und erweitern es über ein isoliertes Plugin- und Theme-System. Enthalten sind ein visueller Seitenbaukasten mit über 80 Widgets ([RJBuilder](https://rjnexus.org/en/docs/rj-builder)), ein integrierter **Marketing-Post-Generator**, eine duale KI-Engine ([KI-Einrichtung](https://rjnexus.org/en/docs/ai-setup)), **75+ Sprachen** mit eigenen URLs pro Sprache ([unterstützte Sprachen](https://rj-nexus.github.io/documents/#supported-languages)), ein **zweistufiges Caching-System** ([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)) sowie ein browserbasierter Installer, der auf jedem Shared Hosting oder VPS funktioniert.

**RJ Nexus** ist außerdem der Name der Organisation hinter dem Projekt. Sie vereint den CMS-Kern und das Ökosystem drumherum.

Offizielle Webseite: **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; Download: **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; Dokumentation: **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Allgemeine Informationen

Aktuelle Version: **v1.15.1**. Neuerungen, Korrekturen und die vollständige Liste der Änderungen zu jeder Version werden in den [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) und im [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) veröffentlicht.

| | |
|---|---|
| **Aktuelle Version** | [v1.15.1](https://github.com/rj-nexus/rj-nexus/releases) |
| **Neuerungen** | [Releases](https://github.com/rj-nexus/rj-nexus/releases) und [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) |
| **Lizenz** | MIT |
| **Offizielle Webseite** | [rjnexus.org](https://rjnexus.org) |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Installation

RJ CMS lässt sich auf jedem Shared Hosting oder VPS installieren, ohne eine einzige Zeile Code anzufassen.

1. **Download.** Laden Sie das neueste ZIP-Release herunter und entpacken Sie es auf Ihrem Webserver (zum Beispiel in `public_html`).
2. **Installer starten.** Öffnen Sie `https://yourdomain.com/install.php` im Browser.
3. **Den Schritten folgen.** Wählen Sie eine Sprache, prüfen Sie die Serveranforderungen, geben Sie die Datenbankdaten ein und erstellen Sie Ihr Admin-Konto.
4. **Demodaten.** Der Installer importiert Standardseiten, Menüs und Builder-Vorlagen, damit Ihre Seite nicht leer startet.
5. **Seite absichern.** Löschen Sie `install.php` und den Ordner `installer/`, sobald der Assistent Sie dazu auffordert.

Laden Sie das neueste ZIP von [rjnexus.org/en/download](https://rjnexus.org/en/download), den [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) oder [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) herunter. Weitere Details finden Sie in der [Installationsanleitung](https://rjnexus.org/en/docs/installation) und im [Einstiegsleitfaden](https://rjnexus.org/en/docs/getting-started).

### Updates

Updates werden im Admin-Bereich eingespielt: Öffnen Sie in der Seitenleiste den Bereich **Update**, suchen Sie nach Updates und installieren Sie die neue Version. Für ein manuelles Update lesen Sie die [Anleitung zum manuellen Update](https://rjnexus.org/en/docs/manual-update).

### Video-Anleitung

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="RJ CMS Installationsanleitung" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Hauptfunktionen

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; über 80 Widgets</b><br/>
      Ein visueller Seitenbaukasten im Elementor-Stil mit <b>über 80 fertigen Widgets</b>, Drag-and-drop, responsiven Einstellungen und dynamischen Tags. Siehe den <a href="https://rjnexus.org/en/docs/rj-builder">RJBuilder-Leitfaden</a>, den <a href="https://rjnexus.org/en/docs/widget-development">Leitfaden zur Widget-Entwicklung</a> und den <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">RJBuilder-Changelog</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>KI-Integration</b><br/>
      Inhaltserstellung, Massenübersetzung unter Erhalt des HTML und automatische SEO-Audits. Siehe <a href="https://rjnexus.org/en/docs/ai-setup">KI-Einrichtung</a> und <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>Erweiterte Sicherheit</b><br/>
      Zwei-Faktor-Authentifizierung, E-Mail-Verifizierung und Ratenbegrenzung.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>Rollen & Berechtigungen</b><br/>
      Präzise rollenbasierte Zugriffskontrolle für jeden Admin-Bereich.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>Aktivitätsprotokoll</b><br/>
      Verfolgen Sie, was im Admin-Bereich passiert, mit Revisionen für Beiträge und Seiten.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>Mehrsprachig & RTL</b><br/>
      <b>75+ Sprachen</b> mit eigenen URLs pro Sprache und automatische Rechts-nach-links-Darstellung für Arabisch, Persisch, Hebräisch, Paschtu, Urdu und weitere RTL-Sprachen. Siehe die <a href="https://rj-nexus.github.io/documents/#supported-languages">Sprachliste</a> und den <a href="https://rjnexus.org/en/docs/translations">Übersetzungsleitfaden</a>.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Performance zuerst</b><br/>
      Zweistufiger Seiten-Cache (Response Cache + LiteSpeed LSCache), WebP-Optimierung, Lazy Loading und schnelle Asset-Kompilierung mit Vite. Siehe den <a href="https://rjnexus.org/en/docs/caching">Caching-Leitfaden</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>Modulare Architektur</b><br/>
      Plugins und Themes sind vollständig isoliert und besitzen eigene Routen, Views und Migrationen. Siehe die Leitfäden zu <a href="https://rjnexus.org/en/docs/plugins">Plugins</a> und <a href="https://rjnexus.org/en/docs/theme-development">Theme-Entwicklung</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>Themes & Plugins</b><br/>
      Den vollständigen Katalog finden Sie in der <a href="https://github.com/rj-nexus/rj-registration">Liste der Themes und Plugins</a>.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## Live-Demo

Sie können RJ Nexus in der folgenden Demo ausprobieren.

> **Hinweis:** Die Demo-Seite läuft möglicherweise derzeit nicht auf der neuesten Version. Sie dient nur dazu, einen Eindruck davon zu vermitteln, wie RJ Nexus aussieht und funktioniert.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **Demo-Seite** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **Admin-Bereich** | Hängen Sie `/admin` an die Demo-URL an: [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **E-Mail** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **Passwort** | `admin123` |

---

## Caching

RJ CMS bringt ein integriertes zweistufiges Seiten-Caching-System mit, damit Ihre Seite auch unter realem Traffic schnell bleibt, selbst auf schwachem Shared Hosting.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      Basiert auf <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>. Vollständige Anwendungsantworten werden gespeichert und bei wiederholten Anfragen direkt ausgeliefert, was einen Großteil der Framework-Arbeit einspart. Funktioniert auf jedem Hosting, ganz ohne Spezialserver.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      Basiert auf <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a>. Auf LiteSpeed- und OpenLiteSpeed-Hosting werden Seiten auf Webserver-Ebene gecacht und ausgeliefert, noch bevor PHP startet.
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| Paket | `laravel-responsecache` | `litespeed/lscache-laravel` |
| Cache-Ebene | Anwendung (Laravel) | Webserver (LiteSpeed) |
| Hosting-Anforderung | Beliebiges PHP-Hosting | LiteSpeed / OpenLiteSpeed |
| Bestes Ergebnis | Universelle Grundbeschleunigung | Maximale Geschwindigkeit auf LiteSpeed-Hosting |

Das Cache-Verhalten wird unter **Admin &rarr; Einstellungen &rarr; Cache** verwaltet. Siehe den [Caching-Leitfaden](https://rjnexus.org/en/docs/caching).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Unterstützte Sprachen

<div align="center">

<a href="https://rj-nexus.github.io/documents/#supported-languages">
  <img src="https://img.shields.io/badge/Unterst%C3%BCtzte%20Sprachen-75%2B-orange?style=for-the-badge" alt="75+ Sprachen unterstützt, vollständige Liste ansehen"/>
</a>

**[Vollständige Sprachliste ansehen &rarr;](https://rj-nexus.github.io/documents/#supported-languages)**

</div>

RJ Nexus unterstützt **75+ Sprachen**, einschließlich eigener URLs für jede Sprache (zum Beispiel `/en/about` und `/az/haqqimizda`). Die vollständige Liste mit Muttersprachennamen und Schreibrichtung finden Sie im [Dokumentationszentrum](https://rj-nexus.github.io/documents/#supported-languages). Sie möchten eine Sprache hinzufügen oder eine Übersetzung verbessern? Lesen Sie den [Übersetzungsleitfaden](https://rjnexus.org/en/docs/translations).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Screenshots

### Admin-Bereich

<p align="center">
  <b>KI-Globalsuche (Strg+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="Screenshot des KI-Globalsuche-Dialogs im Admin-Bereich" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>Dashboard</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/dashboard.png" alt="Screenshot des Admin-Dashboards" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>KI-Center</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="Screenshot des KI-Centers im Admin-Bereich" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder (über 80 Widgets)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/rj-builder.png" alt="Screenshot des RJBuilder-Seitenbaukastens" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Beiträge</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="Screenshot der Beitragsseite im Admin-Bereich" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Medienbibliothek</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/gallery.png" alt="Screenshot der Medienbibliothek im Admin-Bereich" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>KYC-Verwaltung</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="Screenshot der KYC-Verwaltungsseite im Admin-Bereich" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>Themes</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/theme.png" alt="Themes" width="50%"/>
    </td>
  </tr>
</table>

#### Werkzeuge

<table>
  <tr>
    <td width="50%" align="center">
      <b>Marketing-Post-Generator</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="Screenshot des Marketing-Post-Generators" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Werkzeuge &rarr; Backup</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="Screenshot des Backup-Werkzeugs" width="100%"/>
    </td>
  </tr>
</table>

#### Einstellungen

Siehe die Leitfäden zu [Farben](https://rjnexus.org/en/docs/colors), [Benachrichtigungen](https://rjnexus.org/en/docs/notifications) und [KI-Einrichtung](https://rjnexus.org/en/docs/ai-setup).

<table>
  <tr>
    <td width="50%" align="center">
      <b>Einstellungen &rarr; KI</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="Screenshot der KI-Einstellungsseite" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Einstellungen &rarr; Farben</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="Screenshot der Farbeinstellungsseite" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Benachrichtigungseinstellungen</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="Screenshot der Benachrichtigungseinstellungen" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Einstellungen &rarr; Updates</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="Screenshot der Update-Einstellungsseite" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>Einstellungen &rarr; Weiterleitungen</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/redrice.png" alt="Einstellungen &rarr; Weiterleitungen" width="50%"/>
    </td>
  </tr>
</table>

### Frontend

<table>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front1.png" alt="Screenshot des öffentlichen Frontends, Ansicht 1" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front2.png" alt="Screenshot des öffentlichen Frontends, Ansicht 2" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front3.png" alt="Screenshot des öffentlichen Frontends, Ansicht 3" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front4.png" alt="Screenshot des öffentlichen Frontends, Ansicht 4" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front5.png" alt="Screenshot des öffentlichen Frontends, Ansicht 5" width="100%"/></td>
    <td width="50%" align="center">
      <b>Benutzerkonto</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="Screenshot der Benutzerkonto-Seite im Frontend" width="100%"/>
    </td>
  </tr>
</table>

### Authentifizierungsseiten

<p align="center">
  <b>Anmeldung und Registrierung</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="Aufzeichnung des Anmelde- und Registrierungsablaufs" width="100%"/>
</p>

<p align="center">
  <b>Passwort zurücksetzen</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="Aufzeichnung des Ablaufs zum Zurücksetzen des Passworts" width="100%"/>
</p>

<p align="center">
  <b>E-Mail-Verifizierung</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="Aufzeichnung des E-Mail-Verifizierungsablaufs" width="100%"/>
</p>

<p align="center">
  <b>Passwort vergessen</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="Aufzeichnung des Ablaufs bei vergessenem Passwort" width="100%"/>
</p>

<p align="center">
  <b>Passwortbestätigung</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="Aufzeichnung des Passwortbestätigungsablaufs" width="100%"/>
</p>

### Fehlerseiten

Im [Leitfaden zu Fehlerseiten](https://rjnexus.org/en/docs/error-pages) erfahren Sie, wie sie funktionieren und wie Sie sie anpassen.

<table>
  <tr>
    <td width="33%" align="center"><b>400 Ungültige Anfrage</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="Screenshot der Fehlerseite 400 Ungültige Anfrage" width="100%"/></td>
    <td width="33%" align="center"><b>401 Nicht autorisiert</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="Screenshot der Fehlerseite 401 Nicht autorisiert" width="100%"/></td>
    <td width="33%" align="center"><b>403 Verboten</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="Screenshot der Fehlerseite 403 Verboten" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 Nicht gefunden</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="Screenshot der Fehlerseite 404 Nicht gefunden" width="100%"/></td>
    <td width="33%" align="center"><b>405 Methode nicht erlaubt</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="Screenshot der Fehlerseite 405 Methode nicht erlaubt" width="100%"/></td>
    <td width="33%" align="center"><b>429 Zu viele Anfragen</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="Screenshot der Fehlerseite 429 Zu viele Anfragen" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 Serverfehler (Debug-Modus)</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="Screenshot der Fehlerseite 500 Serverfehler im Debug-Modus" width="100%"/></td>
    <td width="50%" align="center"><b>504 Gateway-Zeitüberschreitung</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="Screenshot der Fehlerseite 504 Gateway-Zeitüberschreitung" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Technologie-Stack

| Ebene | Technologie |
|-------|------------|
| Backend | Laravel 12.74.0, PHP 8.2 |
| Datenbank | MySQL |
| Frontend | Blade, Tailwind CSS v3, Alpine.js |
| Build-Tool | Vite |
| Caching | `laravel-responsecache`, `litespeed/lscache-laravel` |
| KI-Engine | OpenRouter und Free AI Proxy |

## Ressourcen

| | Ressource | Beschreibung |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | Offizielle Webseite |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Download](https://rjnexus.org/en/download) | Neuestes ZIP-Release (auch auf [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) und [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Dokumentation](https://rjnexus.org/en/docs) | Leitfäden und Referenzen auf der offiziellen Webseite |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Dokumentationszentrum](https://rj-nexus.github.io/documents/) | Alle Dokumentationsseiten an einem Ort, einschließlich der [unterstützten Sprachen](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | Vollständiger Release-Verlauf von RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [RJBuilder-Changelog](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | Release-Verlauf des Seitenbaukastens |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [Themes & Plugins](https://github.com/rj-nexus/rj-registration) | Katalog verfügbarer Themes und Plugins |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [Installationsvideo](https://www.youtube.com/watch?v=BU4UXY2D3FU) | Schritt-für-Schritt-Anleitung auf YouTube |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [Quellcode](https://github.com/rj-nexus/rj-nexus) | Kern-Repository von RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Diskussionen](https://github.com/orgs/rj-nexus/discussions) | Fragen, Vorschläge und Feedback |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Community & Support

Sie haben eine Frage, einen Vorschlag oder eine Beschwerde? Beteiligen Sie sich an den [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions). Einen Fehler gefunden? Eröffnen Sie ein [Issue](https://github.com/rj-nexus/rj-nexus/issues). Suchen Sie zuerst eine Antwort? Schauen Sie in die [Dokumentation](https://rjnexus.org/en/docs).

## Mitwirken

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

Fehlerberichte, Funktionsideen und Pull Requests sind willkommen. Bevor Sie eine größere Änderung beginnen, eröffnen Sie ein Issue, forken Sie das Repository, erstellen Sie einen Feature-Branch, halten Sie den PSR-12-Standard ein und öffnen Sie einen Pull Request mit einer klaren Beschreibung. Nützliche Leitfäden: [Widget-Entwicklung](https://rjnexus.org/en/docs/widget-development), [Plugins](https://rjnexus.org/en/docs/plugins), [Theme-Entwicklung](https://rjnexus.org/en/docs/theme-development), [Hilfsfunktionen](https://rjnexus.org/en/docs/helper-functions) und der [Übersetzungsleitfaden](https://rjnexus.org/en/docs/translations). Um etwas zum Mitarbeiten zu finden, schauen Sie in die [offenen Issues](https://github.com/rj-nexus/rj-nexus/issues).

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

Autor: **Ruhid Javadov** &nbsp;&bull;&nbsp; Veröffentlicht unter der MIT-Lizenz &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [Dokumentation](https://rjnexus.org/en/docs)

</div>