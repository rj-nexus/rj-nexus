<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | **Español** | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [Русский](./README.ru.md)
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

[Sitio web](https://rjnexus.org) &nbsp;&bull;&nbsp; [Descargar](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [Documentación](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [Registro de cambios](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [Registro de cambios de RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [Temas y plugins](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [Discusiones](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [Código fuente](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Acerca de

**RJ Nexus** es un sistema de gestión de contenidos moderno y autoalojado, construido sobre **Laravel 12.74.0**. Lo instalas en tu propio alojamiento, conservas la propiedad total de tus datos y lo amplías mediante un sistema aislado de plugins y temas. Incluye un constructor visual de páginas ([RJBuilder](https://rjnexus.org/en/docs/rj-builder)) con más de 80 widgets, un **generador de publicaciones de marketing** integrado, un motor de IA dual ([configuración de IA](https://rjnexus.org/en/docs/ai-setup)), **64 idiomas** con URL por idioma ([idiomas compatibles](https://rj-nexus.github.io/documents/#supported-languages)), un **sistema de caché de dos capas** ([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)) y un instalador basado en el navegador que funciona en cualquier alojamiento compartido o VPS.

**RJ Nexus** es también la organización que está detrás. Aloja el núcleo del CMS y el ecosistema que lo rodea.

Sitio web oficial: **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; Descarga: **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; Documentación: **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Novedades de la v1.12.4

Esta versión añade **9 idiomas nuevos**, con lo que el total asciende a **64**. Las pestañas de traducción de los editores de entradas y páginas ahora incluyen todos los idiomas, un **modal de confirmación de eliminación** con estilo propio sustituye al cuadro de diálogo predeterminado del navegador en todo el panel de administración, y los archivos de etiquetas y categorías del frontend vuelven a funcionar. La lista completa de cambios está disponible en el [registro de cambios](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md).

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>9 idiomas nuevos &mdash; 64 en total</b><br/>
      El <b>catalán</b> (<code>ca</code>), el <b>euskera</b> (<code>eu</code>), el <b>galés</b> (<code>cy</code>), el <b>yoruba</b> (<code>yo</code>), el <b>samoano</b> (<code>sm</code>), el <b>birmano</b> (<code>my</code>), el <b>panyabí</b> (<code>pa</code>), el <b>pastún</b> (<code>ps</code>) y el <b>malgache</b> (<code>mg</code>) ya están disponibles tanto en el instalador como en el núcleo del sistema. Consulta la <a href="https://rj-nexus.github.io/documents/#supported-languages">lista completa de idiomas</a>.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/slugs.svg" width="44" height="44" alt=""/><br/>
      <b>Traducciones en los editores de entradas y páginas</b><br/>
      Las pestañas de traducción de los editores de entradas y páginas ahora incluyen todos los idiomas recién añadidos, de modo que puedes traducir el contenido a cualquiera de ellos directamente desde el editor. Consulta la <a href="https://rjnexus.org/en/docs/translations">guía de traducción</a>.
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/errors.svg" width="44" height="44" alt=""/><br/>
      <b>Modal de confirmación de eliminación personalizado</b><br/>
      Un modal con estilo propio, integrado en la aplicación, sustituye al cuadro de diálogo nativo <code>confirm()</code> del navegador en todo el panel de administración: comentarios, biblioteca de medios, registros del sistema, plantillas de RJBuilder y suscriptores del boletín. Muestra el nombre del elemento (o la cantidad) antes de eliminarlo y se cierra con <code>Escape</code>, haciendo clic fuera o con el botón <b>Cancelar</b>.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/search.svg" width="44" height="44" alt=""/><br/>
      <b>Corregido: archivos de etiquetas y categorías</b><br/>
      Las páginas de archivo como <code>/blog?term=...&amp;taxonomy=tag</code> y <code>/blog?term=...&amp;taxonomy=category</code> ya no devuelven un error 404. El filtro ahora resuelve correctamente los slugs y muestra las entradas correspondientes.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Instalación

RJ CMS se instala en cualquier alojamiento compartido o VPS sin tocar una sola línea de código.

1. **Subida.** Descarga la última versión en ZIP y extráela en tu servidor web (por ejemplo, `public_html`).
2. **Ejecuta el instalador.** Abre `https://yourdomain.com/install.php` en tu navegador.
3. **Sigue los pasos.** Elige un idioma, verifica los requisitos del servidor, introduce las credenciales de la base de datos y crea tu cuenta de administrador.
4. **Datos de demostración.** El instalador importa páginas, menús y plantillas del constructor predeterminados, de modo que tu sitio no empieza vacío.
5. **Protege el sitio.** Elimina `install.php` y la carpeta `installer/` cuando el asistente te lo pida.

Descarga el último ZIP desde [rjnexus.org/en/download](https://rjnexus.org/en/download), [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) o [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/). Encontrarás todos los detalles en la [guía de instalación](https://rjnexus.org/en/docs/installation) y la [guía de primeros pasos](https://rjnexus.org/en/docs/getting-started).

### Actualizaciones

Las actualizaciones se aplican desde el panel de administración: abre **Actualización** en la barra lateral, busca actualizaciones e instala la nueva versión. Para actualizar manualmente, consulta la [guía de actualización manual](https://rjnexus.org/en/docs/manual-update).

### Guía en vídeo

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="Guía de instalación de RJ CMS" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Características principales

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; más de 80 widgets</b><br/>
      Constructor visual de páginas al estilo Elementor con <b>más de 80 widgets listos para usar</b>, arrastrar y soltar, controles responsivos y etiquetas dinámicas. Consulta la <a href="https://rjnexus.org/en/docs/rj-builder">guía de RJBuilder</a>, la <a href="https://rjnexus.org/en/docs/widget-development">guía de desarrollo de widgets</a> y el <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">registro de cambios de RJBuilder</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>Integración de IA</b><br/>
      Generación de contenido, traducción masiva que conserva el HTML y auditorías SEO automáticas. Consulta la <a href="https://rjnexus.org/en/docs/ai-setup">configuración de IA</a> y <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>Seguridad avanzada</b><br/>
      Autenticación de dos factores, verificación de correo electrónico y limitación de peticiones.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>Roles y permisos</b><br/>
      Control de acceso detallado basado en roles para cada sección de administración.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>Registro de actividad</b><br/>
      Sigue lo que ocurre en tu panel de administración, con revisiones para entradas y páginas.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>Multilingüe y RTL</b><br/>
      <b>64 idiomas</b> con URL por idioma y representación automática de derecha a izquierda para árabe, persa, hebreo, pastún, urdu y otros idiomas RTL. Consulta la <a href="https://rj-nexus.github.io/documents/#supported-languages">lista de idiomas</a> y la <a href="https://rjnexus.org/en/docs/translations">guía de traducción</a>.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>El rendimiento primero</b><br/>
      Caché de páginas de dos capas (Response Cache + LiteSpeed LSCache), optimización WebP, carga diferida y compilación rápida de recursos con Vite. Consulta la <a href="https://rjnexus.org/en/docs/caching">guía de caché</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>Arquitectura modular</b><br/>
      Los plugins y los temas están totalmente aislados, con sus propias rutas, vistas y migraciones. Consulta las guías de <a href="https://rjnexus.org/en/docs/plugins">plugins</a> y de <a href="https://rjnexus.org/en/docs/theme-development">desarrollo de temas</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>Temas y plugins</b><br/>
      Explora el catálogo completo en la <a href="https://github.com/rj-nexus/rj-registration">lista de temas y plugins</a>.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## Demo en vivo

Puedes probar RJ Nexus en la siguiente demo.

> **Nota:** es posible que el sitio de demostración no ejecute la última versión en este momento. Se ofrece únicamente para que te hagas una idea de cómo se ve y cómo funciona RJ Nexus.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **Sitio de demostración** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **Panel de administración** | Añade `/admin` al final de la URL de la demo: [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **Correo electrónico** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **Contraseña** | `admin123` |

---

## Caché

RJ CMS incluye un sistema integrado de caché de páginas de dos capas, para que tu sitio siga siendo rápido con tráfico real, incluso en un alojamiento compartido modesto.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      Impulsado por <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>. Las respuestas completas de la aplicación se almacenan y se sirven directamente en las peticiones repetidas, lo que evita la mayor parte del trabajo del framework. Funciona en cualquier alojamiento, sin necesidad de un servidor especial.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      Impulsado por <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a>. En alojamientos LiteSpeed y OpenLiteSpeed, las páginas se almacenan en caché a nivel del servidor web y se entregan incluso antes de que PHP se inicie.
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| Paquete | `laravel-responsecache` | `litespeed/lscache-laravel` |
| Nivel de caché | Aplicación (Laravel) | Servidor web (LiteSpeed) |
| Requisito de alojamiento | Cualquier alojamiento PHP | LiteSpeed / OpenLiteSpeed |
| Ideal para | Aceleración básica universal | Máxima velocidad en alojamientos LiteSpeed |

El comportamiento de la caché se gestiona desde **Administración &rarr; Ajustes &rarr; Caché**. Consulta la [guía de caché](https://rjnexus.org/en/docs/caching).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Idiomas compatibles

Se admiten 64 idiomas, incluidas las URL por idioma (por ejemplo, `/en/about` y `/az/haqqimizda`). Consulta la [lista completa con nombres nativos y dirección del texto](https://rj-nexus.github.io/documents/#supported-languages). ¿Quieres añadir un idioma o mejorar una traducción? Lee la [guía de traducción](https://rjnexus.org/en/docs/translations).

<table>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/et.svg" width="32" alt="AM"/><br/>Amárico<br/><code>am</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/sa.svg" width="32" alt="AR"/><br/>Árabe<br/><code>ar</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/am.svg" width="32" alt="HY"/><br/>Armenio<br/><code>hy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/az.svg" width="32" alt="AZ"/><br/>Azerbaiyano<br/><code>az</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="EU"/><br/>Euskera <b>NUEVO</b><br/><code>eu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/bd.svg" width="32" alt="BN"/><br/>Bengalí<br/><code>bn</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/bg.svg" width="32" alt="BG"/><br/>Búlgaro<br/><code>bg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mm.svg" width="32" alt="MY"/><br/>Birmano <b>NUEVO</b><br/><code>my</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ad.svg" width="32" alt="CA"/><br/>Catalán <b>NUEVO</b><br/><code>ca</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cn.svg" width="32" alt="ZH"/><br/>Chino (simplificado)<br/><code>zh</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tw.svg" width="32" alt="ZH-TW"/><br/>Chino (tradicional)<br/><code>zh_TW</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cz.svg" width="32" alt="CS"/><br/>Checo<br/><code>cs</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/dk.svg" width="32" alt="DA"/><br/>Danés<br/><code>da</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/nl.svg" width="32" alt="NL"/><br/>Neerlandés<br/><code>nl</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb.svg" width="32" alt="EN"/><br/>Inglés<br/><code>en</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ee.svg" width="32" alt="ET"/><br/>Estonio<br/><code>et</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fi.svg" width="32" alt="FI"/><br/>Finés<br/><code>fi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fr.svg" width="32" alt="FR"/><br/>Francés<br/><code>fr</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ge.svg" width="32" alt="KA"/><br/>Georgiano<br/><code>ka</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/de.svg" width="32" alt="DE"/><br/>Alemán<br/><code>de</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gr.svg" width="32" alt="EL"/><br/>Griego<br/><code>el</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ht.svg" width="32" alt="HT"/><br/>Criollo haitiano<br/><code>ht</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="HA"/><br/>Hausa<br/><code>ha</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/il.svg" width="32" alt="HE"/><br/>Hebreo<br/><code>he</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="HI"/><br/>Hindi<br/><code>hi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/hu.svg" width="32" alt="HU"/><br/>Húngaro<br/><code>hu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/id.svg" width="32" alt="ID"/><br/>Indonesio<br/><code>id</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/it.svg" width="32" alt="IT"/><br/>Italiano<br/><code>it</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/jp.svg" width="32" alt="JA"/><br/>Japonés<br/><code>ja</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kz.svg" width="32" alt="KK"/><br/>Kazajo<br/><code>kk</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/rw.svg" width="32" alt="RW"/><br/>Kinyarwanda<br/><code>rw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kr.svg" width="32" alt="KO"/><br/>Coreano<br/><code>ko</code></td>
    <td align="center" width="16%"><b>KU</b><br/>Kurdo<br/><code>ku</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kg.svg" width="32" alt="KY"/><br/>Kirguís<br/><code>ky</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mg.svg" width="32" alt="MG"/><br/>Malgache <b>NUEVO</b><br/><code>mg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/my.svg" width="32" alt="MS"/><br/>Malayo<br/><code>ms</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/nz.svg" width="32" alt="MI"/><br/>Maorí<br/><code>mi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="MR"/><br/>Maratí<br/><code>mr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/no.svg" width="32" alt="NO"/><br/>Noruego<br/><code>no</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/af.svg" width="32" alt="PS"/><br/>Pastún <b>NUEVO</b><br/><code>ps</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ir.svg" width="32" alt="FA"/><br/>Persa<br/><code>fa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pl.svg" width="32" alt="PL"/><br/>Polaco<br/><code>pl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/pt.svg" width="32" alt="PT"/><br/>Portugués<br/><code>pt</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/br.svg" width="32" alt="PT-BR"/><br/>Portugués (Brasil)<br/><code>pt_BR</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="PA"/><br/>Panyabí <b>NUEVO</b><br/><code>pa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pe.svg" width="32" alt="QU"/><br/>Quechua<br/><code>qu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ro.svg" width="32" alt="RO"/><br/>Rumano<br/><code>ro</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ru.svg" width="32" alt="RU"/><br/>Ruso<br/><code>ru</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ws.svg" width="32" alt="SM"/><br/>Samoano <b>NUEVO</b><br/><code>sm</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/rs.svg" width="32" alt="SR"/><br/>Serbio<br/><code>sr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="ES"/><br/>Español<br/><code>es</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ke.svg" width="32" alt="SW"/><br/>Suajili<br/><code>sw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/se.svg" width="32" alt="SV"/><br/>Sueco<br/><code>sv</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ph.svg" width="32" alt="TL"/><br/>Tagalo<br/><code>tl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TA"/><br/>Tamil<br/><code>ta</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TE"/><br/>Telugu<br/><code>te</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/th.svg" width="32" alt="TH"/><br/>Tailandés<br/><code>th</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tr.svg" width="32" alt="TR"/><br/>Turco<br/><code>tr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ua.svg" width="32" alt="UK"/><br/>Ucraniano<br/><code>uk</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pk.svg" width="32" alt="UR"/><br/>Urdu<br/><code>ur</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/uz.svg" width="32" alt="UZ"/><br/>Uzbeko<br/><code>uz</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/vn.svg" width="32" alt="VI"/><br/>Vietnamita<br/><code>vi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb-wls.svg" width="32" alt="CY"/><br/>Galés <b>NUEVO</b><br/><code>cy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="YO"/><br/>Yoruba <b>NUEVO</b><br/><code>yo</code></td>
    <td align="center"></td>
    <td align="center"></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Capturas de pantalla

### Panel de administración

<p align="center">
  <b>Búsqueda global con IA (Ctrl+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="Captura de pantalla del cuadro de búsqueda global con IA del panel de administración" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>Panel de control</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/dashboard.png" alt="Captura de pantalla del panel de control de administración" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Centro de IA</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="Captura de pantalla del centro de IA del panel de administración" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder (más de 80 widgets)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/02.png" alt="Captura de pantalla del constructor de páginas RJBuilder" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Entradas</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="Captura de pantalla de la página de entradas de administración" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Biblioteca de medios</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/media-library-page.png" alt="Captura de pantalla de la biblioteca de medios de administración" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Gestión de KYC</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="Captura de pantalla de la página de gestión de KYC de administración" width="100%"/>
    </td>
  </tr>
</table>

#### Herramientas

<table>
  <tr>
    <td width="50%" align="center">
      <b>Generador de publicaciones de marketing</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="Captura de pantalla del generador de publicaciones de marketing" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Herramientas &rarr; Copia de seguridad</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="Captura de pantalla de la herramienta de copia de seguridad" width="100%"/>
    </td>
  </tr>
</table>

#### Ajustes

Consulta las guías de [colores](https://rjnexus.org/en/docs/colors), [notificaciones](https://rjnexus.org/en/docs/notifications) y [configuración de IA](https://rjnexus.org/en/docs/ai-setup).

<table>
  <tr>
    <td width="50%" align="center">
      <b>Ajustes &rarr; IA</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="Captura de pantalla de la página de ajustes de IA" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Ajustes &rarr; Colores</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="Captura de pantalla de la página de ajustes de colores" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Ajustes de notificaciones</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="Captura de pantalla de los ajustes de notificaciones" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Ajustes &rarr; Actualizaciones</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="Captura de pantalla de la página de ajustes de actualizaciones" width="100%"/>
    </td>
  </tr>
</table>

### Frontend

<table>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front1.png" alt="Captura de pantalla del frontend público, vista 1" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front2.png" alt="Captura de pantalla del frontend público, vista 2" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front3.png" alt="Captura de pantalla del frontend público, vista 3" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front4.png" alt="Captura de pantalla del frontend público, vista 4" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front5.png" alt="Captura de pantalla del frontend público, vista 5" width="100%"/></td>
    <td width="50%" align="center">
      <b>Cuenta de usuario</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="Captura de pantalla de la página de cuenta de usuario del frontend" width="100%"/>
    </td>
  </tr>
</table>

### Páginas de autenticación

<p align="center">
  <b>Inicio de sesión y registro</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="Grabación del flujo de inicio de sesión y registro" width="100%"/>
</p>

<p align="center">
  <b>Restablecer contraseña</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="Grabación del flujo de restablecimiento de contraseña" width="100%"/>
</p>

<p align="center">
  <b>Verificación de correo electrónico</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="Grabación del flujo de verificación de correo electrónico" width="100%"/>
</p>

<p align="center">
  <b>Contraseña olvidada</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="Grabación del flujo de contraseña olvidada" width="100%"/>
</p>

<p align="center">
  <b>Confirmar contraseña</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="Grabación del flujo de confirmación de contraseña" width="100%"/>
</p>

### Páginas de error

Consulta la [guía de páginas de error](https://rjnexus.org/en/docs/error-pages) para saber cómo funcionan y cómo personalizarlas.

<table>
  <tr>
    <td width="33%" align="center"><b>400 Solicitud incorrecta</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="Captura de pantalla de la página de error 400 Solicitud incorrecta" width="100%"/></td>
    <td width="33%" align="center"><b>401 Autenticación requerida</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="Captura de pantalla de la página de error 401 Autenticación requerida" width="100%"/></td>
    <td width="33%" align="center"><b>403 Prohibido</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="Captura de pantalla de la página de error 403 Prohibido" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 No encontrado</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="Captura de pantalla de la página de error 404 No encontrado" width="100%"/></td>
    <td width="33%" align="center"><b>405 Método de solicitud no válido</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="Captura de pantalla de la página de error 405 Método de solicitud no válido" width="100%"/></td>
    <td width="33%" align="center"><b>429 Límite de peticiones excedido</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="Captura de pantalla de la página de error 429 Límite de peticiones excedido" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 Error del servidor (modo de depuración)</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="Captura de pantalla de la página de error 500 Error del servidor en modo de depuración" width="100%"/></td>
    <td width="50%" align="center"><b>504 Tiempo de espera de la puerta de enlace agotado</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="Captura de pantalla de la página de error 504 Tiempo de espera de la puerta de enlace agotado" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Pila tecnológica

| Capa | Tecnología |
|-------|------------|
| Backend | Laravel 12.74.0, PHP 8.2 |
| Base de datos | MySQL |
| Frontend | Blade, Tailwind CSS v3, Alpine.js |
| Herramienta de compilación | Vite |
| Caché | `laravel-responsecache`, `litespeed/lscache-laravel` |
| Motor de IA | OpenRouter y Free AI Proxy |

## Recursos

| | Recurso | Descripción |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | Sitio web oficial |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Descargar](https://rjnexus.org/en/download) | Última versión en ZIP (también en [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) y [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Documentación](https://rjnexus.org/en/docs) | Guías y referencias en el sitio web oficial |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Centro de documentación](https://rj-nexus.github.io/documents/) | Todas las páginas de documentación en un solo lugar, incluidos los [idiomas compatibles](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Registro de cambios](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | Historial completo de versiones de RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [Registro de cambios de RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | Historial de versiones del constructor de páginas |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [Temas y plugins](https://github.com/rj-nexus/rj-registration) | Catálogo de temas y plugins disponibles |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [Vídeo de instalación](https://www.youtube.com/watch?v=BU4UXY2D3FU) | Guía paso a paso en YouTube |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [Código fuente](https://github.com/rj-nexus/rj-nexus) | Repositorio del núcleo de RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Discusiones](https://github.com/orgs/rj-nexus/discussions) | Preguntas, sugerencias y quejas |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Comunidad y soporte

¿Tienes una pregunta, una sugerencia o una queja? Únete a la conversación en [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions). ¿Has encontrado un error? Abre una [issue](https://github.com/rj-nexus/rj-nexus/issues). ¿Prefieres buscar respuestas primero? Consulta la [documentación](https://rjnexus.org/en/docs).

## Contribuir

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

Los informes de errores, las ideas de funcionalidades y los pull requests son bienvenidos. Abre una issue antes de empezar a trabajar en un cambio grande, haz un fork del repositorio, crea una rama de funcionalidad, sigue PSR-12 y abre un pull request con una descripción clara. Guías útiles: [desarrollo de widgets](https://rjnexus.org/en/docs/widget-development), [plugins](https://rjnexus.org/en/docs/plugins), [desarrollo de temas](https://rjnexus.org/en/docs/theme-development), [funciones auxiliares](https://rjnexus.org/en/docs/helper-functions) y la [guía de traducción](https://rjnexus.org/en/docs/translations). Consulta las [issues abiertas](https://github.com/rj-nexus/rj-nexus/issues) para encontrar algo en lo que trabajar.

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

Creado por **Ruhid Javadov** &nbsp;&bull;&nbsp; Publicado bajo la licencia MIT &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [Documentación](https://rjnexus.org/en/docs)

</div>