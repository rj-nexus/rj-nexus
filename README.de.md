<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | **Deutsch** | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [Русский](./README.ru.md)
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

[Website](https://rjnexus.org) &nbsp;&bull;&nbsp; [Download](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [Dokumentation](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [Änderungsprotokoll](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [RJBuilder-Änderungsprotokoll](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [Themes & Plugins](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [Diskussionen](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [Quellcode](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Über das Projekt

**RJ Nexus** ist ein modernes, selbst gehostetes Content-Management-System auf Basis von **Laravel 12.74.0**. Sie installieren es auf Ihrem eigenen Hosting, behalten die volle Kontrolle über Ihre Daten und erweitern es über ein isoliertes Plugin- und Theme-System. Es wird mit einem visuellen Seitenbaukasten ([RJBuilder](https://rjnexus.org/en/docs/rj-builder)) mit über 80 Widgets, einem integrierten **Marketing-Post-Generator**, einer dualen KI-Engine ([KI-Einrichtung](https://rjnexus.org/en/docs/ai-setup)), **64 Sprachen** mit sprachspezifischen URLs ([unterstützte Sprachen](https://rj-nexus.github.io/documents/#supported-languages)), einem **zweistufigen Caching-System** ([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)) und einem browserbasierten Installer ausgeliefert, der auf jedem Shared Hosting und jedem VPS funktioniert.

**RJ Nexus** ist zugleich die Organisation dahinter. Sie beherbergt den CMS-Kern und das Ökosystem drumherum.

Offizielle Website: **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; Download: **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; Dokumentation: **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Neu in v1.12.4

Dieses Release fügt **9 neue Sprachen** hinzu und erhöht die Gesamtzahl auf **64**. Die Übersetzungs-Tabs in den Beitrags- und Seiten-Editoren enthalten jetzt jede Sprache, ein gestalteter **Bestätigungsdialog zum Löschen** ersetzt im gesamten Admin-Bereich den Standarddialog des Browsers, und Tag- und Kategorie-Archive im Frontend funktionieren wieder. Die vollständige Liste der Änderungen finden Sie im [Änderungsprotokoll](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md).

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>9 neue Sprachen &mdash; insgesamt 64</b><br/>
      <b>Katalanisch</b> (<code>ca</code>), <b>Baskisch</b> (<code>eu</code>), <b>Walisisch</b> (<code>cy</code>), <b>Yoruba</b> (<code>yo</code>), <b>Samoanisch</b> (<code>sm</code>), <b>Birmanisch</b> (<code>my</code>), <b>Pandschabi</b> (<code>pa</code>), <b>Paschtu</b> (<code>ps</code>) und <b>Madagassisch</b> (<code>mg</code>) sind jetzt sowohl im Installer als auch im Kernsystem verfügbar. Siehe die <a href="https://rj-nexus.github.io/documents/#supported-languages">vollständige Sprachliste</a>.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/slugs.svg" width="44" height="44" alt=""/><br/>
      <b>Übersetzungen in Beitrags- und Seiten-Editoren</b><br/>
      Die Übersetzungs-Tabs in den Beitrags- und Seiten-Editoren enthalten jetzt alle neu hinzugefügten Sprachen, sodass Sie Inhalte direkt im Editor in jede davon übersetzen können. Siehe die <a href="https://rjnexus.org/en/docs/translations">Übersetzungsanleitung</a>.
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/errors.svg" width="44" height="44" alt=""/><br/>
      <b>Eigener Bestätigungsdialog zum Löschen</b><br/>
      Ein gestalteter In-App-Dialog ersetzt im gesamten Admin-Bereich den nativen <code>confirm()</code>-Dialog des Browsers: Kommentare, Mediathek, Systemprotokolle, RJBuilder-Vorlagen und Newsletter-Abonnenten. Er zeigt vor dem Löschen den Namen (oder die Anzahl) der Elemente an und lässt sich mit <code>Escape</code>, einem Klick außerhalb oder der Schaltfläche <b>Abbrechen</b> schließen.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/search.svg" width="44" height="44" alt=""/><br/>
      <b>Behoben: Tag- und Kategorie-Archive</b><br/>
      Archivseiten wie <code>/blog?term=...&amp;taxonomy=tag</code> und <code>/blog?term=...&amp;taxonomy=category</code> liefern keinen 404-Fehler mehr. Der Filter löst Slugs jetzt korrekt auf und zeigt die passenden Beiträge an.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Installation

RJ CMS lässt sich auf jedem Shared Hosting oder VPS installieren, ohne eine einzige Zeile Code anzufassen.

1. **Hochladen.** Laden Sie das neueste ZIP-Release herunter und entpacken Sie es auf Ihrem Webserver (zum Beispiel in `public_html`).
2. **Installer starten.** Öffnen Sie `https://yourdomain.com/install.php` in Ihrem Browser.
3. **Den Schritten folgen.** Wählen Sie eine Sprache, prüfen Sie die Serveranforderungen, geben Sie die Datenbank-Zugangsdaten ein und legen Sie Ihr Admin-Konto an.
4. **Demodaten.** Der Installer importiert Standardseiten, Menüs und Builder-Vorlagen, sodass Ihre Website nicht leer startet.
5. **Website absichern.** Löschen Sie `install.php` und den Ordner `installer/`, sobald der Assistent Sie dazu auffordert.

Laden Sie das neueste ZIP von [rjnexus.org/en/download](https://rjnexus.org/en/download), den [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) oder [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) herunter. Alle Details stehen in der [Installationsanleitung](https://rjnexus.org/en/docs/installation) und der [Einstiegsanleitung](https://rjnexus.org/en/docs/getting-started).

### Updates

Updates werden über den Admin-Bereich eingespielt: Öffnen Sie in der Seitenleiste **Update**, suchen Sie nach Updates und installieren Sie die neue Version. Für ein manuelles Update siehe die [Anleitung zum manuellen Update](https://rjnexus.org/en/docs/manual-update).

### Videoanleitung

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="RJ CMS Installationsanleitung" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Hauptfunktionen

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; 80+ Widgets</b><br/>
      Visueller Seitenbaukasten im Stil von Elementor mit <b>über 80 fertigen Widgets</b>, Drag-and-drop, responsiven Einstellungen und dynamischen Tags. Siehe die <a href="https://rjnexus.org/en/docs/rj-builder">RJBuilder-Anleitung</a>, die <a href="https://rjnexus.org/en/docs/widget-development">Anleitung zur Widget-Entwicklung</a> und das <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">RJBuilder-Änderungsprotokoll</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>KI-Integration</b><br/>
      Inhaltserstellung, Massenübersetzung unter Beibehaltung von HTML und automatische SEO-Audits. Siehe <a href="https://rjnexus.org/en/docs/ai-setup">KI-Einrichtung</a> und <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>Erweiterte Sicherheit</b><br/>
      Zwei-Faktor-Authentifizierung, E-Mail-Verifizierung und Rate Limiting.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>Rollen &amp; Berechtigungen</b><br/>
      Fein abgestufte rollenbasierte Zugriffskontrolle für jeden Admin-Bereich.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>Aktivitätsprotokoll</b><br/>
      Verfolgen Sie, was in Ihrem Admin-Bereich passiert, mit Revisionen für Beiträge und Seiten.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>Mehrsprachig &amp; RTL</b><br/>
      <b>64 Sprachen</b> mit sprachspezifischen URLs und automatischer Rechts-nach-links-Darstellung für Arabisch, Persisch, Hebräisch, Paschtu, Urdu und andere RTL-Sprachen. Siehe die <a href="https://rj-nexus.github.io/documents/#supported-languages">Sprachliste</a> und die <a href="https://rjnexus.org/en/docs/translations">Übersetzungsanleitung</a>.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Performance zuerst</b><br/>
      Zweistufiges Seiten-Caching (Response Cache + LiteSpeed LSCache), WebP-Optimierung, Lazy Loading und schnelle Asset-Kompilierung über Vite. Siehe die <a href="https://rjnexus.org/en/docs/caching">Caching-Anleitung</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>Modulare Architektur</b><br/>
      Plugins und Themes sind vollständig isoliert und besitzen eigene Routen, Views und Migrationen. Siehe die Anleitungen zu <a href="https://rjnexus.org/en/docs/plugins">Plugins</a> und zur <a href="https://rjnexus.org/en/docs/theme-development">Theme-Entwicklung</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>Themes &amp; Plugins</b><br/>
      Durchsuchen Sie den vollständigen Katalog in der <a href="https://github.com/rj-nexus/rj-registration">Liste der Themes und Plugins</a>.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## Live-Demo

Sie können RJ Nexus in der folgenden Demo ausprobieren.

> **Hinweis:** Auf der Demo-Seite läuft möglicherweise nicht immer die neueste Version. Sie dient nur dazu, Ihnen einen Eindruck davon zu vermitteln, wie RJ Nexus aussieht und funktioniert.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **Demo-Seite** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **Admin-Bereich** | Hängen Sie `/admin` an die Demo-URL an: [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **E-Mail** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **Passwort** | `admin123` |

---

## Caching

RJ CMS wird mit einem integrierten, zweistufigen Seiten-Caching-System ausgeliefert, damit Ihre Website auch bei echtem Traffic schnell bleibt, selbst auf bescheidenem Shared Hosting.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      Basiert auf <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>. Vollständige Anwendungsantworten werden gespeichert und bei wiederholten Anfragen direkt ausgeliefert, wodurch der Großteil der Framework-Arbeit entfällt. Funktioniert auf jedem Hosting, ohne besonderen Server.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      Basiert auf <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a>. Auf LiteSpeed- und OpenLiteSpeed-Hosting werden Seiten auf Webserver-Ebene zwischengespeichert und ausgeliefert, noch bevor PHP gestartet wird.
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| Paket | `laravel-responsecache` | `litespeed/lscache-laravel` |
| Cache-Ebene | Anwendung (Laravel) | Webserver (LiteSpeed) |
| Hosting-Anforderung | Beliebiges PHP-Hosting | LiteSpeed / OpenLiteSpeed |
| Ideal für | Universelle Basisbeschleunigung | Maximale Geschwindigkeit auf LiteSpeed-Hosts |

Das Cache-Verhalten wird unter **Admin &rarr; Einstellungen &rarr; Cache** verwaltet. Siehe die [Caching-Anleitung](https://rjnexus.org/en/docs/caching).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Unterstützte Sprachen

64 Sprachen werden unterstützt, einschließlich sprachspezifischer URLs (zum Beispiel `/en/about` und `/az/haqqimizda`). Siehe die [vollständige Liste mit nativen Namen und Schreibrichtung](https://rj-nexus.github.io/documents/#supported-languages). Möchten Sie eine Sprache hinzufügen oder eine Übersetzung verbessern? Lesen Sie die [Übersetzungsanleitung](https://rjnexus.org/en/docs/translations).

<table>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/et.svg" width="32" alt="AM"/><br/>Amharisch<br/><code>am</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/sa.svg" width="32" alt="AR"/><br/>Arabisch<br/><code>ar</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/am.svg" width="32" alt="HY"/><br/>Armenisch<br/><code>hy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/az.svg" width="32" alt="AZ"/><br/>Aserbaidschanisch<br/><code>az</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="EU"/><br/>Baskisch <b>NEU</b><br/><code>eu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/bd.svg" width="32" alt="BN"/><br/>Bengalisch<br/><code>bn</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/bg.svg" width="32" alt="BG"/><br/>Bulgarisch<br/><code>bg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mm.svg" width="32" alt="MY"/><br/>Birmanisch <b>NEU</b><br/><code>my</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ad.svg" width="32" alt="CA"/><br/>Katalanisch <b>NEU</b><br/><code>ca</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cn.svg" width="32" alt="ZH"/><br/>Chinesisch (vereinfacht)<br/><code>zh</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tw.svg" width="32" alt="ZH-TW"/><br/>Chinesisch (traditionell)<br/><code>zh_TW</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cz.svg" width="32" alt="CS"/><br/>Tschechisch<br/><code>cs</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/dk.svg" width="32" alt="DA"/><br/>Dänisch<br/><code>da</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/nl.svg" width="32" alt="NL"/><br/>Niederländisch<br/><code>nl</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb.svg" width="32" alt="EN"/><br/>Englisch<br/><code>en</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ee.svg" width="32" alt="ET"/><br/>Estnisch<br/><code>et</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fi.svg" width="32" alt="FI"/><br/>Finnisch<br/><code>fi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fr.svg" width="32" alt="FR"/><br/>Französisch<br/><code>fr</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ge.svg" width="32" alt="KA"/><br/>Georgisch<br/><code>ka</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/de.svg" width="32" alt="DE"/><br/>Deutsch<br/><code>de</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gr.svg" width="32" alt="EL"/><br/>Griechisch<br/><code>el</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ht.svg" width="32" alt="HT"/><br/>Haitianisches Kreol<br/><code>ht</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="HA"/><br/>Hausa<br/><code>ha</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/il.svg" width="32" alt="HE"/><br/>Hebräisch<br/><code>he</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="HI"/><br/>Hindi<br/><code>hi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/hu.svg" width="32" alt="HU"/><br/>Ungarisch<br/><code>hu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/id.svg" width="32" alt="ID"/><br/>Indonesisch<br/><code>id</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/it.svg" width="32" alt="IT"/><br/>Italienisch<br/><code>it</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/jp.svg" width="32" alt="JA"/><br/>Japanisch<br/><code>ja</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kz.svg" width="32" alt="KK"/><br/>Kasachisch<br/><code>kk</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/rw.svg" width="32" alt="RW"/><br/>Kinyarwanda<br/><code>rw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kr.svg" width="32" alt="KO"/><br/>Koreanisch<br/><code>ko</code></td>
    <td align="center" width="16%"><b>KU</b><br/>Kurdisch<br/><code>ku</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kg.svg" width="32" alt="KY"/><br/>Kirgisisch<br/><code>ky</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mg.svg" width="32" alt="MG"/><br/>Madagassisch <b>NEU</b><br/><code>mg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/my.svg" width="32" alt="MS"/><br/>Malaiisch<br/><code>ms</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/nz.svg" width="32" alt="MI"/><br/>Maori<br/><code>mi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="MR"/><br/>Marathi<br/><code>mr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/no.svg" width="32" alt="NO"/><br/>Norwegisch<br/><code>no</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/af.svg" width="32" alt="PS"/><br/>Paschtu <b>NEU</b><br/><code>ps</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ir.svg" width="32" alt="FA"/><br/>Persisch<br/><code>fa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pl.svg" width="32" alt="PL"/><br/>Polnisch<br/><code>pl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/pt.svg" width="32" alt="PT"/><br/>Portugiesisch<br/><code>pt</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/br.svg" width="32" alt="PT-BR"/><br/>Portugiesisch (Brasilien)<br/><code>pt_BR</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="PA"/><br/>Pandschabi <b>NEU</b><br/><code>pa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pe.svg" width="32" alt="QU"/><br/>Quechua<br/><code>qu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ro.svg" width="32" alt="RO"/><br/>Rumänisch<br/><code>ro</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ru.svg" width="32" alt="RU"/><br/>Russisch<br/><code>ru</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ws.svg" width="32" alt="SM"/><br/>Samoanisch <b>NEU</b><br/><code>sm</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/rs.svg" width="32" alt="SR"/><br/>Serbisch<br/><code>sr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="ES"/><br/>Spanisch<br/><code>es</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ke.svg" width="32" alt="SW"/><br/>Suaheli<br/><code>sw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/se.svg" width="32" alt="SV"/><br/>Schwedisch<br/><code>sv</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ph.svg" width="32" alt="TL"/><br/>Tagalog<br/><code>tl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TA"/><br/>Tamil<br/><code>ta</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TE"/><br/>Telugu<br/><code>te</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/th.svg" width="32" alt="TH"/><br/>Thai<br/><code>th</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tr.svg" width="32" alt="TR"/><br/>Türkisch<br/><code>tr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ua.svg" width="32" alt="UK"/><br/>Ukrainisch<br/><code>uk</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pk.svg" width="32" alt="UR"/><br/>Urdu<br/><code>ur</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/uz.svg" width="32" alt="UZ"/><br/>Usbekisch<br/><code>uz</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/vn.svg" width="32" alt="VI"/><br/>Vietnamesisch<br/><code>vi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb-wls.svg" width="32" alt="CY"/><br/>Walisisch <b>NEU</b><br/><code>cy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="YO"/><br/>Yoruba <b>NEU</b><br/><code>yo</code></td>
    <td align="center"></td>
    <td align="center"></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Screenshots

### Admin-Bereich

<p align="center">
  <b>Globale KI-Suche (Strg+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="Screenshot des Dialogs der globalen KI-Suche im Admin-Bereich" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>Dashboard</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/dashboard.png" alt="Screenshot des Dashboards im Admin-Bereich" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>KI-Zentrale</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="Screenshot der KI-Zentrale im Admin-Bereich" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder (80+ Widgets)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/02.png" alt="Screenshot des Seitenbaukastens RJBuilder" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Beiträge</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="Screenshot der Beitragsseite im Admin-Bereich" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Mediathek</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/media-library-page.png" alt="Screenshot der Mediathek im Admin-Bereich" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>KYC-Verwaltung</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="Screenshot der KYC-Verwaltungsseite im Admin-Bereich" width="100%"/>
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

Siehe die Anleitungen zu [Farben](https://rjnexus.org/en/docs/colors), [Benachrichtigungen](https://rjnexus.org/en/docs/notifications) und [KI-Einrichtung](https://rjnexus.org/en/docs/ai-setup).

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
  <b>Anmeldung &amp; Registrierung</b><br/><br/>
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
  <b>Passwort bestätigen</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="Aufzeichnung des Ablaufs zur Passwortbestätigung" width="100%"/>
</p>

### Fehlerseiten

Siehe die [Anleitung zu Fehlerseiten](https://rjnexus.org/en/docs/error-pages), um zu erfahren, wie sie funktionieren und wie Sie sie anpassen können.

<table>
  <tr>
    <td width="33%" align="center"><b>400 Ungültige Anfrage</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="Screenshot der Fehlerseite 400 Ungültige Anfrage" width="100%"/></td>
    <td width="33%" align="center"><b>401 Authentifizierung erforderlich</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="Screenshot der Fehlerseite 401 Authentifizierung erforderlich" width="100%"/></td>
    <td width="33%" align="center"><b>403 Zugriff verboten</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="Screenshot der Fehlerseite 403 Zugriff verboten" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 Nicht gefunden</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="Screenshot der Fehlerseite 404 Nicht gefunden" width="100%"/></td>
    <td width="33%" align="center"><b>405 Ungültige Anfragemethode</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="Screenshot der Fehlerseite 405 Ungültige Anfragemethode" width="100%"/></td>
    <td width="33%" align="center"><b>429 Anfragelimit überschritten</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="Screenshot der Fehlerseite 429 Anfragelimit überschritten" width="100%"/></td>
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

| Schicht | Technologie |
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
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | Offizielle Website |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Download](https://rjnexus.org/en/download) | Neuestes ZIP-Release (auch auf [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) und [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Dokumentation](https://rjnexus.org/en/docs) | Anleitungen und Referenzen auf der offiziellen Website |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Dokumentationsportal](https://rj-nexus.github.io/documents/) | Alle Dokumentationsseiten an einem Ort, einschließlich der [unterstützten Sprachen](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Änderungsprotokoll](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | Vollständige Release-Historie von RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [RJBuilder-Änderungsprotokoll](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | Release-Historie des Seitenbaukastens |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [Themes & Plugins](https://github.com/rj-nexus/rj-registration) | Katalog verfügbarer Themes und Plugins |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [Installationsvideo](https://www.youtube.com/watch?v=BU4UXY2D3FU) | Schritt-für-Schritt-Anleitung auf YouTube |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [Quellcode](https://github.com/rj-nexus/rj-nexus) | Kern-Repository von RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Diskussionen](https://github.com/orgs/rj-nexus/discussions) | Fragen, Vorschläge und Beschwerden |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Community & Support

Haben Sie eine Frage, einen Vorschlag oder eine Beschwerde? Beteiligen Sie sich an den [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions). Einen Fehler gefunden? Eröffnen Sie ein [Issue](https://github.com/rj-nexus/rj-nexus/issues). Suchen Sie zuerst nach Antworten? Durchsuchen Sie die [Dokumentation](https://rjnexus.org/en/docs).

## Mitwirken

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

Fehlerberichte, Feature-Ideen und Pull Requests sind willkommen. Eröffnen Sie ein Issue, bevor Sie mit einer größeren Änderung beginnen, forken Sie das Repository, erstellen Sie einen Feature-Branch, halten Sie sich an PSR-12 und öffnen Sie einen Pull Request mit einer klaren Beschreibung. Hilfreiche Anleitungen: [Widget-Entwicklung](https://rjnexus.org/en/docs/widget-development), [Plugins](https://rjnexus.org/en/docs/plugins), [Theme-Entwicklung](https://rjnexus.org/en/docs/theme-development), [Hilfsfunktionen](https://rjnexus.org/en/docs/helper-functions) und die [Übersetzungsanleitung](https://rjnexus.org/en/docs/translations). Stöbern Sie in den [offenen Issues](https://github.com/rj-nexus/rj-nexus/issues), um eine Aufgabe zu finden.

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

Erstellt von **Ruhid Javadov** &nbsp;&bull;&nbsp; Veröffentlicht unter der MIT-Lizenz &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [Dokumentation](https://rjnexus.org/en/docs)

</div>