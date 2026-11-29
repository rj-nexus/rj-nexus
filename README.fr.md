<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | **Français** | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [Русский](./README.ru.md)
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

[Site web](https://rjnexus.org) &nbsp;&bull;&nbsp; [Télécharger](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [Documentation](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [Journal des modifications](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [Journal des modifications de RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [Thèmes et extensions](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [Discussions](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [Code source](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## À propos

**RJ Nexus** est un système de gestion de contenu moderne et auto-hébergé, construit sur **Laravel 12.74.0**. Vous l'installez sur votre propre hébergement, vous gardez la pleine propriété de vos données et vous l'étendez grâce à un système de plugins et de thèmes isolés. Il est livré avec un constructeur de pages visuel ([RJBuilder](https://rjnexus.org/en/docs/rj-builder)) comptant plus de 80 widgets, un **générateur de publications marketing** intégré, un double moteur d'IA ([configuration de l'IA](https://rjnexus.org/en/docs/ai-setup)), **64 langues** avec des URL par langue ([langues prises en charge](https://rj-nexus.github.io/documents/#supported-languages)), un **système de cache à deux couches** ([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)) et un installateur fonctionnant dans le navigateur, compatible avec n'importe quel hébergement mutualisé ou VPS.

**RJ Nexus** est aussi l'organisation qui se trouve derrière le projet. Elle héberge le cœur du CMS et l'écosystème qui l'entoure.

Site officiel : **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; Téléchargement : **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; Documentation : **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Nouveautés de la v1.12.4

Cette version ajoute **9 nouvelles langues**, portant le total à **64**. Les onglets de traduction des éditeurs d'articles et de pages incluent désormais toutes les langues, une **fenêtre modale de confirmation de suppression** stylisée remplace la boîte de dialogue par défaut du navigateur dans tout le panneau d'administration, et les archives de tags et de catégories fonctionnent de nouveau sur le frontend. La liste complète des modifications est disponible dans le [journal des modifications](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md).

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>9 nouvelles langues &mdash; 64 au total</b><br/>
      Le <b>catalan</b> (<code>ca</code>), le <b>basque</b> (<code>eu</code>), le <b>gallois</b> (<code>cy</code>), le <b>yoruba</b> (<code>yo</code>), le <b>samoan</b> (<code>sm</code>), le <b>birman</b> (<code>my</code>), le <b>pendjabi</b> (<code>pa</code>), le <b>pachto</b> (<code>ps</code>) et le <b>malgache</b> (<code>mg</code>) sont désormais disponibles dans l'installateur comme dans le cœur du système. Consultez la <a href="https://rj-nexus.github.io/documents/#supported-languages">liste complète des langues</a>.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/slugs.svg" width="44" height="44" alt=""/><br/>
      <b>Traductions dans les éditeurs d'articles et de pages</b><br/>
      Les onglets de traduction des éditeurs d'articles et de pages incluent maintenant toutes les langues nouvellement ajoutées : vous pouvez traduire votre contenu dans n'importe laquelle d'entre elles directement depuis l'éditeur. Consultez le <a href="https://rjnexus.org/en/docs/translations">guide de traduction</a>.
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/errors.svg" width="44" height="44" alt=""/><br/>
      <b>Fenêtre modale de confirmation de suppression personnalisée</b><br/>
      Une fenêtre modale stylisée, intégrée à l'application, remplace la boîte de dialogue native <code>confirm()</code> du navigateur dans tout le panneau d'administration : commentaires, médiathèque, journaux système, modèles RJBuilder et abonnés à la newsletter. Elle affiche le nom de l'élément (ou leur nombre) avant la suppression et se ferme avec <code>Échap</code>, un clic à l'extérieur ou le bouton <b>Annuler</b>.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/search.svg" width="44" height="44" alt=""/><br/>
      <b>Correction : archives de tags et de catégories</b><br/>
      Les pages d'archives telles que <code>/blog?term=...&amp;taxonomy=tag</code> et <code>/blog?term=...&amp;taxonomy=category</code> ne renvoient plus d'erreur 404. Le filtre résout désormais correctement les slugs et affiche les articles correspondants.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Installation

RJ CMS s'installe sur n'importe quel hébergement mutualisé ou VPS sans toucher à une seule ligne de code.

1. **Téléversement.** Téléchargez la dernière version au format ZIP et extrayez-la sur votre serveur web (par exemple `public_html`).
2. **Lancement de l'installateur.** Ouvrez `https://yourdomain.com/install.php` dans votre navigateur.
3. **Suivez les étapes.** Choisissez une langue, vérifiez la configuration requise du serveur, saisissez les identifiants de la base de données et créez votre compte administrateur.
4. **Données de démonstration.** L'installateur importe des pages, des menus et des modèles de constructeur par défaut, afin que votre site ne démarre pas vide.
5. **Sécurisation du site.** Supprimez `install.php` et le dossier `installer/` lorsque l'assistant vous le demande.

Téléchargez le dernier ZIP depuis [rjnexus.org/en/download](https://rjnexus.org/en/download), [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) ou [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/). Tous les détails se trouvent dans le [guide d'installation](https://rjnexus.org/en/docs/installation) et le [guide de prise en main](https://rjnexus.org/en/docs/getting-started).

### Mises à jour

Les mises à jour s'appliquent depuis le panneau d'administration : ouvrez **Mise à jour** dans la barre latérale, recherchez les mises à jour et installez la nouvelle version. Pour mettre à jour manuellement, consultez le [guide de mise à jour manuelle](https://rjnexus.org/en/docs/manual-update).

### Guide vidéo

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="Guide d'installation de RJ CMS" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Fonctionnalités principales

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; plus de 80 widgets</b><br/>
      Constructeur de pages visuel de type Elementor avec <b>plus de 80 widgets prêts à l'emploi</b>, glisser-déposer, contrôles responsives et balises dynamiques. Consultez le <a href="https://rjnexus.org/en/docs/rj-builder">guide RJBuilder</a>, le <a href="https://rjnexus.org/en/docs/widget-development">guide de développement de widgets</a> et le <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">journal des modifications de RJBuilder</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>Intégration de l'IA</b><br/>
      Génération de contenu, traduction en masse qui préserve le HTML et audits SEO automatiques. Consultez la <a href="https://rjnexus.org/en/docs/ai-setup">configuration de l'IA</a> et l'<a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>Sécurité avancée</b><br/>
      Authentification à deux facteurs, vérification des e-mails et limitation du débit.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>Rôles et permissions</b><br/>
      Contrôle d'accès précis basé sur les rôles pour chaque section de l'administration.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>Journal d'activité</b><br/>
      Suivez ce qui se passe dans votre panneau d'administration, avec des révisions pour les articles et les pages.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>Multilingue et RTL</b><br/>
      <b>64 langues</b> avec des URL par langue et un rendu automatique de droite à gauche pour l'arabe, le persan, l'hébreu, le pachto, l'ourdou et d'autres langues RTL. Consultez la <a href="https://rj-nexus.github.io/documents/#supported-languages">liste des langues</a> et le <a href="https://rjnexus.org/en/docs/translations">guide de traduction</a>.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>La performance avant tout</b><br/>
      Cache de pages à deux couches (Response Cache + LiteSpeed LSCache), optimisation WebP, chargement différé et compilation rapide des ressources via Vite. Consultez le <a href="https://rjnexus.org/en/docs/caching">guide du cache</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>Architecture modulaire</b><br/>
      Les plugins et les thèmes sont entièrement isolés, avec leurs propres routes, vues et migrations. Consultez les guides sur les <a href="https://rjnexus.org/en/docs/plugins">plugins</a> et le <a href="https://rjnexus.org/en/docs/theme-development">développement de thèmes</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>Thèmes et plugins</b><br/>
      Parcourez le catalogue complet dans la <a href="https://github.com/rj-nexus/rj-registration">liste des thèmes et plugins</a>.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## Démo en ligne

Vous pouvez essayer RJ Nexus grâce à la démo ci-dessous.

> **Remarque :** le site de démonstration n'exécute pas forcément la dernière version pour le moment. Il est fourni uniquement pour vous donner un aperçu de l'apparence et du fonctionnement de RJ Nexus.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **Site de démo** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **Panneau d'administration** | Ajoutez `/admin` à la fin de l'URL de la démo : [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **E-mail** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **Mot de passe** | `admin123` |

---

## Cache

RJ CMS est livré avec un système de cache de pages intégré à deux couches, afin que votre site reste rapide sous un trafic réel, même sur un hébergement mutualisé modeste.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      Propulsé par <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>. Les réponses complètes de l'application sont stockées et servies directement lors des requêtes répétées, ce qui évite la majeure partie du travail du framework. Fonctionne sur n'importe quel hébergement, sans serveur particulier.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      Propulsé par <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a>. Sur les hébergements LiteSpeed et OpenLiteSpeed, les pages sont mises en cache au niveau du serveur web et livrées avant même le démarrage de PHP.
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| Paquet | `laravel-responsecache` | `litespeed/lscache-laravel` |
| Niveau de cache | Application (Laravel) | Serveur web (LiteSpeed) |
| Hébergement requis | Tout hébergement PHP | LiteSpeed / OpenLiteSpeed |
| Idéal pour | Accélération de base universelle | Vitesse maximale sur les hébergements LiteSpeed |

Le comportement du cache se gère depuis **Administration &rarr; Paramètres &rarr; Cache**. Consultez le [guide du cache](https://rjnexus.org/en/docs/caching).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Langues prises en charge

64 langues sont prises en charge, y compris des URL par langue (par exemple `/en/about` et `/az/haqqimizda`). Consultez la [liste complète avec les noms natifs et le sens d'écriture](https://rj-nexus.github.io/documents/#supported-languages). Vous souhaitez ajouter une langue ou améliorer une traduction ? Lisez le [guide de traduction](https://rjnexus.org/en/docs/translations).

<table>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/et.svg" width="32" alt="AM"/><br/>Amharique<br/><code>am</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/sa.svg" width="32" alt="AR"/><br/>Arabe<br/><code>ar</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/am.svg" width="32" alt="HY"/><br/>Arménien<br/><code>hy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/az.svg" width="32" alt="AZ"/><br/>Azéri<br/><code>az</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="EU"/><br/>Basque <b>NOUVEAU</b><br/><code>eu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/bd.svg" width="32" alt="BN"/><br/>Bengali<br/><code>bn</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/bg.svg" width="32" alt="BG"/><br/>Bulgare<br/><code>bg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mm.svg" width="32" alt="MY"/><br/>Birman <b>NOUVEAU</b><br/><code>my</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ad.svg" width="32" alt="CA"/><br/>Catalan <b>NOUVEAU</b><br/><code>ca</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cn.svg" width="32" alt="ZH"/><br/>Chinois (simplifié)<br/><code>zh</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tw.svg" width="32" alt="ZH-TW"/><br/>Chinois (traditionnel)<br/><code>zh_TW</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cz.svg" width="32" alt="CS"/><br/>Tchèque<br/><code>cs</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/dk.svg" width="32" alt="DA"/><br/>Danois<br/><code>da</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/nl.svg" width="32" alt="NL"/><br/>Néerlandais<br/><code>nl</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb.svg" width="32" alt="EN"/><br/>Anglais<br/><code>en</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ee.svg" width="32" alt="ET"/><br/>Estonien<br/><code>et</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fi.svg" width="32" alt="FI"/><br/>Finnois<br/><code>fi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fr.svg" width="32" alt="FR"/><br/>Français<br/><code>fr</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ge.svg" width="32" alt="KA"/><br/>Géorgien<br/><code>ka</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/de.svg" width="32" alt="DE"/><br/>Allemand<br/><code>de</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gr.svg" width="32" alt="EL"/><br/>Grec<br/><code>el</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ht.svg" width="32" alt="HT"/><br/>Créole haïtien<br/><code>ht</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="HA"/><br/>Haoussa<br/><code>ha</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/il.svg" width="32" alt="HE"/><br/>Hébreu<br/><code>he</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="HI"/><br/>Hindi<br/><code>hi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/hu.svg" width="32" alt="HU"/><br/>Hongrois<br/><code>hu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/id.svg" width="32" alt="ID"/><br/>Indonésien<br/><code>id</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/it.svg" width="32" alt="IT"/><br/>Italien<br/><code>it</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/jp.svg" width="32" alt="JA"/><br/>Japonais<br/><code>ja</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kz.svg" width="32" alt="KK"/><br/>Kazakh<br/><code>kk</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/rw.svg" width="32" alt="RW"/><br/>Kinyarwanda<br/><code>rw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kr.svg" width="32" alt="KO"/><br/>Coréen<br/><code>ko</code></td>
    <td align="center" width="16%"><b>KU</b><br/>Kurde<br/><code>ku</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kg.svg" width="32" alt="KY"/><br/>Kirghize<br/><code>ky</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mg.svg" width="32" alt="MG"/><br/>Malgache <b>NOUVEAU</b><br/><code>mg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/my.svg" width="32" alt="MS"/><br/>Malais<br/><code>ms</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/nz.svg" width="32" alt="MI"/><br/>Maori<br/><code>mi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="MR"/><br/>Marathi<br/><code>mr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/no.svg" width="32" alt="NO"/><br/>Norvégien<br/><code>no</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/af.svg" width="32" alt="PS"/><br/>Pachto <b>NOUVEAU</b><br/><code>ps</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ir.svg" width="32" alt="FA"/><br/>Persan<br/><code>fa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pl.svg" width="32" alt="PL"/><br/>Polonais<br/><code>pl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/pt.svg" width="32" alt="PT"/><br/>Portugais<br/><code>pt</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/br.svg" width="32" alt="PT-BR"/><br/>Portugais (Brésil)<br/><code>pt_BR</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="PA"/><br/>Pendjabi <b>NOUVEAU</b><br/><code>pa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pe.svg" width="32" alt="QU"/><br/>Quechua<br/><code>qu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ro.svg" width="32" alt="RO"/><br/>Roumain<br/><code>ro</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ru.svg" width="32" alt="RU"/><br/>Russe<br/><code>ru</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ws.svg" width="32" alt="SM"/><br/>Samoan <b>NOUVEAU</b><br/><code>sm</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/rs.svg" width="32" alt="SR"/><br/>Serbe<br/><code>sr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="ES"/><br/>Espagnol<br/><code>es</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ke.svg" width="32" alt="SW"/><br/>Swahili<br/><code>sw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/se.svg" width="32" alt="SV"/><br/>Suédois<br/><code>sv</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ph.svg" width="32" alt="TL"/><br/>Tagalog<br/><code>tl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TA"/><br/>Tamoul<br/><code>ta</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TE"/><br/>Télougou<br/><code>te</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/th.svg" width="32" alt="TH"/><br/>Thaï<br/><code>th</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tr.svg" width="32" alt="TR"/><br/>Turc<br/><code>tr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ua.svg" width="32" alt="UK"/><br/>Ukrainien<br/><code>uk</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pk.svg" width="32" alt="UR"/><br/>Ourdou<br/><code>ur</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/uz.svg" width="32" alt="UZ"/><br/>Ouzbek<br/><code>uz</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/vn.svg" width="32" alt="VI"/><br/>Vietnamien<br/><code>vi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb-wls.svg" width="32" alt="CY"/><br/>Gallois <b>NOUVEAU</b><br/><code>cy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="YO"/><br/>Yoruba <b>NOUVEAU</b><br/><code>yo</code></td>
    <td align="center"></td>
    <td align="center"></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Captures d'écran

### Panneau d'administration

<p align="center">
  <b>Recherche globale par IA (Ctrl+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="Capture d'écran de la boîte de dialogue de recherche globale par IA du panneau d'administration" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>Tableau de bord</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/dashboard.png" alt="Capture d'écran du tableau de bord du panneau d'administration" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Centre IA</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="Capture d'écran du centre IA du panneau d'administration" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder (plus de 80 widgets)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/02.png" alt="Capture d'écran du constructeur de pages RJBuilder" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Articles</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="Capture d'écran de la page des articles de l'administration" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Médiathèque</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/media-library-page.png" alt="Capture d'écran de la médiathèque de l'administration" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Gestion KYC</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="Capture d'écran de la page de gestion KYC de l'administration" width="100%"/>
    </td>
  </tr>
</table>

#### Outils

<table>
  <tr>
    <td width="50%" align="center">
      <b>Générateur de publications marketing</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="Capture d'écran du générateur de publications marketing" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Outils &rarr; Sauvegarde</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="Capture d'écran de l'outil de sauvegarde" width="100%"/>
    </td>
  </tr>
</table>

#### Paramètres

Consultez les guides sur les [couleurs](https://rjnexus.org/en/docs/colors), les [notifications](https://rjnexus.org/en/docs/notifications) et la [configuration de l'IA](https://rjnexus.org/en/docs/ai-setup).

<table>
  <tr>
    <td width="50%" align="center">
      <b>Paramètres &rarr; IA</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="Capture d'écran de la page des paramètres de l'IA" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Paramètres &rarr; Couleurs</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="Capture d'écran de la page des paramètres de couleurs" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Paramètres de notification</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="Capture d'écran des paramètres de notification" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Paramètres &rarr; Mises à jour</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="Capture d'écran de la page des paramètres de mises à jour" width="100%"/>
    </td>
  </tr>
</table>

### Frontend

<table>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front1.png" alt="Capture d'écran du frontend public, vue 1" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front2.png" alt="Capture d'écran du frontend public, vue 2" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front3.png" alt="Capture d'écran du frontend public, vue 3" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front4.png" alt="Capture d'écran du frontend public, vue 4" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front5.png" alt="Capture d'écran du frontend public, vue 5" width="100%"/></td>
    <td width="50%" align="center">
      <b>Compte utilisateur</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="Capture d'écran de la page de compte utilisateur du frontend" width="100%"/>
    </td>
  </tr>
</table>

### Pages d'authentification

<p align="center">
  <b>Connexion et inscription</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="Enregistrement du processus de connexion et d'inscription" width="100%"/>
</p>

<p align="center">
  <b>Réinitialisation du mot de passe</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="Enregistrement du processus de réinitialisation du mot de passe" width="100%"/>
</p>

<p align="center">
  <b>Vérification de l'e-mail</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="Enregistrement du processus de vérification de l'e-mail" width="100%"/>
</p>

<p align="center">
  <b>Mot de passe oublié</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="Enregistrement du processus de mot de passe oublié" width="100%"/>
</p>

<p align="center">
  <b>Confirmation du mot de passe</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="Enregistrement du processus de confirmation du mot de passe" width="100%"/>
</p>

### Pages d'erreur

Consultez le [guide des pages d'erreur](https://rjnexus.org/en/docs/error-pages) pour savoir comment elles fonctionnent et comment les personnaliser.

<table>
  <tr>
    <td width="33%" align="center"><b>400 Requête incorrecte</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="Capture d'écran de la page d'erreur 400 Requête incorrecte" width="100%"/></td>
    <td width="33%" align="center"><b>401 Authentification requise</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="Capture d'écran de la page d'erreur 401 Authentification requise" width="100%"/></td>
    <td width="33%" align="center"><b>403 Accès interdit</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="Capture d'écran de la page d'erreur 403 Accès interdit" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 Page introuvable</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="Capture d'écran de la page d'erreur 404 Page introuvable" width="100%"/></td>
    <td width="33%" align="center"><b>405 Méthode de requête non valide</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="Capture d'écran de la page d'erreur 405 Méthode de requête non valide" width="100%"/></td>
    <td width="33%" align="center"><b>429 Limite de débit dépassée</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="Capture d'écran de la page d'erreur 429 Limite de débit dépassée" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 Erreur serveur (mode débogage)</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="Capture d'écran de la page d'erreur 500 Erreur serveur en mode débogage" width="100%"/></td>
    <td width="50%" align="center"><b>504 Délai d'attente de la passerelle dépassé</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="Capture d'écran de la page d'erreur 504 Délai d'attente de la passerelle dépassé" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Pile technologique

| Couche | Technologie |
|-------|------------|
| Backend | Laravel 12.74.0, PHP 8.2 |
| Base de données | MySQL |
| Frontend | Blade, Tailwind CSS v3, Alpine.js |
| Outil de build | Vite |
| Cache | `laravel-responsecache`, `litespeed/lscache-laravel` |
| Moteur d'IA | OpenRouter et Free AI Proxy |

## Ressources

| | Ressource | Description |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | Site officiel |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Télécharger](https://rjnexus.org/en/download) | Dernière version ZIP (également sur [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) et [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Documentation](https://rjnexus.org/en/docs) | Guides et références sur le site officiel |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Centre de documentation](https://rj-nexus.github.io/documents/) | Toutes les pages de documentation au même endroit, y compris les [langues prises en charge](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Journal des modifications](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | Historique complet des versions de RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [Journal des modifications de RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | Historique des versions du constructeur de pages |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [Thèmes et extensions](https://github.com/rj-nexus/rj-registration) | Catalogue des thèmes et plugins disponibles |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [Vidéo d'installation](https://www.youtube.com/watch?v=BU4UXY2D3FU) | Guide pas à pas sur YouTube |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [Code source](https://github.com/rj-nexus/rj-nexus) | Dépôt du cœur de RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Discussions](https://github.com/orgs/rj-nexus/discussions) | Questions, suggestions et réclamations |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Communauté et assistance

Vous avez une question, une suggestion ou une réclamation ? Rejoignez la conversation dans les [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions). Vous avez trouvé un bogue ? Ouvrez une [issue](https://github.com/rj-nexus/rj-nexus/issues). Vous cherchez d'abord des réponses ? Parcourez la [documentation](https://rjnexus.org/en/docs).

## Contribuer

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

Les rapports de bogues, les idées de fonctionnalités et les pull requests sont les bienvenus. Ouvrez une issue avant de commencer à travailler sur une modification importante, forkez le dépôt, créez une branche de fonctionnalité, respectez la norme PSR-12 et ouvrez une pull request avec une description claire. Guides utiles : [développement de widgets](https://rjnexus.org/en/docs/widget-development), [plugins](https://rjnexus.org/en/docs/plugins), [développement de thèmes](https://rjnexus.org/en/docs/theme-development), [fonctions utilitaires](https://rjnexus.org/en/docs/helper-functions) et [guide de traduction](https://rjnexus.org/en/docs/translations). Parcourez les [issues ouvertes](https://github.com/rj-nexus/rj-nexus/issues) pour trouver une tâche sur laquelle travailler.

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

Créé par **Ruhid Javadov** &nbsp;&bull;&nbsp; Publié sous licence MIT &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [Documentation](https://rjnexus.org/en/docs)

</div>