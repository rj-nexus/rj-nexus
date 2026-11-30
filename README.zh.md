<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | **中文** | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [Русский](./README.ru.md)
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

[官方网站](https://rjnexus.org) &nbsp;&bull;&nbsp; [下载](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [文档](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [RJBuilder 更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [主题与插件](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [讨论区](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [源代码](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 关于

**RJ Nexus** 是一款基于 **Laravel 12.74.0** 构建的现代化自托管内容管理系统。您可以将它安装在自己的主机上，完全掌控自己的数据，并通过相互隔离的插件与主题系统扩展功能。它内置可视化页面构建器（[RJBuilder](https://rjnexus.org/en/docs/rj-builder)，拥有 80 多个小组件）、**营销海报生成器**、双 AI 引擎（[AI 设置](https://rjnexus.org/en/docs/ai-setup)）、支持按语言独立网址的 **64 种语言**（[支持的语言](https://rj-nexus.github.io/documents/#supported-languages)）、**双层缓存系统**（[Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)），以及可在任何共享主机或 VPS 上运行的浏览器安装程序。

**RJ Nexus** 同时也是这个项目背后的组织，负责维护 CMS 核心及其周边生态。

官方网站：**[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; 下载：**[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; 文档：**[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## v1.12.4 新功能

此版本新增了 **9 种语言**，语言总数达到 **64** 种。文章和页面编辑器中的翻译标签页现在涵盖所有语言，整个管理后台改用样式统一的**删除确认弹窗**，取代浏览器默认的对话框，同时前台的标签和分类归档页面也已恢复正常。完整的更改列表请查看[更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md)。

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>新增 9 种语言，总计 64 种</b><br/>
      <b>加泰罗尼亚语</b>（<code>ca</code>）、<b>巴斯克语</b>（<code>eu</code>）、<b>威尔士语</b>（<code>cy</code>）、<b>约鲁巴语</b>（<code>yo</code>）、<b>萨摩亚语</b>（<code>sm</code>）、<b>缅甸语</b>（<code>my</code>）、<b>旁遮普语</b>（<code>pa</code>）、<b>普什图语</b>（<code>ps</code>）和<b>马达加斯加语</b>（<code>mg</code>）现已同时支持安装程序和系统核心。查看<a href="https://rj-nexus.github.io/documents/#supported-languages">完整语言列表</a>。
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/slugs.svg" width="44" height="44" alt=""/><br/>
      <b>文章与页面编辑器中的翻译</b><br/>
      文章和页面编辑器中的翻译标签页现在包含所有新增语言，您可以直接在编辑器中将内容翻译成其中任意一种语言。查看<a href="https://rjnexus.org/en/docs/translations">翻译指南</a>。
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/errors.svg" width="44" height="44" alt=""/><br/>
      <b>自定义删除确认弹窗</b><br/>
      整个管理后台使用应用内的样式化弹窗，取代浏览器原生的 <code>confirm()</code> 对话框，涵盖评论、媒体库、系统日志、RJBuilder 模板和新闻订阅用户。删除前会显示项目名称（或数量），可通过 <code>Escape</code> 键、点击弹窗外部或 <b>取消</b> 按钮关闭。
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/search.svg" width="44" height="44" alt=""/><br/>
      <b>已修复：标签与分类归档页面</b><br/>
      诸如 <code>/blog?term=...&amp;taxonomy=tag</code> 和 <code>/blog?term=...&amp;taxonomy=category</code> 之类的归档页面不再返回 404。筛选功能现在能正确解析别名（slug），并显示对应的文章。
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 安装

RJ CMS 可以安装在任何共享主机或 VPS 上，无需修改任何一行代码。

1. **上传。** 下载最新的发布版 ZIP 压缩包，并将其解压到您的 Web 服务器（例如 `public_html`）。
2. **运行安装程序。** 在浏览器中打开 `https://yourdomain.com/install.php`。
3. **按步骤操作。** 选择语言，检查服务器环境要求，填写数据库连接信息，并创建管理员账户。
4. **演示数据。** 安装程序会导入默认的页面、菜单和构建器模板，让您的网站一开始就不是空白的。
5. **保护网站安全。** 当安装向导提示时，请删除 `install.php` 文件和 `installer/` 文件夹。

您可以从 [rjnexus.org/en/download](https://rjnexus.org/en/download)、[GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) 或 [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) 下载最新的 ZIP 压缩包。详细说明请参阅[安装指南](https://rjnexus.org/en/docs/installation)和[快速入门指南](https://rjnexus.org/en/docs/getting-started)。

### 更新

更新可在管理后台中完成：打开侧边栏中的 **Update**，检查更新并安装新版本。如需手动更新，请参阅[手动更新指南](https://rjnexus.org/en/docs/manual-update)。

### 视频教程

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="RJ CMS 安装教程" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 主要功能

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder：80 多个小组件</b><br/>
      类似 Elementor 的可视化页面构建器，拥有 <b>80 多个现成小组件</b>，支持拖放、响应式控制和动态标签。查看 <a href="https://rjnexus.org/en/docs/rj-builder">RJBuilder 指南</a>、<a href="https://rjnexus.org/en/docs/widget-development">小组件开发指南</a>以及 <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">RJBuilder 更新日志</a>。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>AI 集成</b><br/>
      内容生成、保留 HTML 的批量翻译，以及自动 SEO 审查。查看 <a href="https://rjnexus.org/en/docs/ai-setup">AI 设置</a>和 <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>高级安全</b><br/>
      双重身份验证、邮箱验证和速率限制。
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>角色与权限</b><br/>
      为管理后台的每个板块提供精细的基于角色的访问控制。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>活动日志</b><br/>
      追踪管理后台中发生的操作，并为文章和页面提供修订历史。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>多语言与 RTL</b><br/>
      <b>64 种语言</b>，支持按语言独立网址，并为阿拉伯语、波斯语、希伯来语、普什图语、乌尔都语等从右向左书写的语言自动调整排版。查看<a href="https://rj-nexus.github.io/documents/#supported-languages">语言列表</a>和<a href="https://rjnexus.org/en/docs/translations">翻译指南</a>。
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>性能优先</b><br/>
      双层页面缓存（Response Cache + LiteSpeed LSCache）、WebP 优化、懒加载，以及通过 Vite 实现的快速资源编译。查看<a href="https://rjnexus.org/en/docs/caching">缓存指南</a>。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>模块化架构</b><br/>
      插件和主题完全隔离，拥有各自的路由、视图和数据库迁移。查看<a href="https://rjnexus.org/en/docs/plugins">插件</a>和<a href="https://rjnexus.org/en/docs/theme-development">主题开发</a>指南。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>主题与插件</b><br/>
      在<a href="https://github.com/rj-nexus/rj-registration">主题与插件列表</a>中浏览完整目录。
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## 在线演示

您可以通过下面的演示体验 RJ Nexus。

> **注意：** 演示网站目前运行的可能不是最新版本。它仅用于让您大致了解 RJ Nexus 的外观和使用方式。

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **演示网站** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **管理后台** | 在演示网址末尾添加 `/admin`：[rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **邮箱** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **密码** | `admin123` |

---

## 缓存

RJ CMS 内置双层页面缓存系统，即使在配置普通的共享主机上，网站在真实流量下也能保持快速。

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      由 <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a> 提供支持。完整的应用响应会被存储下来，并在重复请求时直接返回，从而跳过框架的大部分处理工作。适用于任何主机，无需特殊服务器。
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      由 <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a> 提供支持。在 LiteSpeed 和 OpenLiteSpeed 主机上，页面会在 Web 服务器层面缓存，并在 PHP 启动之前就直接返回。
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| 软件包 | `laravel-responsecache` | `litespeed/lscache-laravel` |
| 缓存层级 | 应用层（Laravel） | Web 服务器层（LiteSpeed） |
| 主机要求 | 任何支持 PHP 的主机 | LiteSpeed / OpenLiteSpeed |
| 最适合 | 通用的基础提速 | 在 LiteSpeed 主机上获得最高速度 |

缓存行为可在 **Admin &rarr; Settings &rarr; Cache** 中管理。查看[缓存指南](https://rjnexus.org/en/docs/caching)。

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 支持的语言

共支持 64 种语言，并支持按语言独立网址（例如 `/en/about` 和 `/az/haqqimizda`）。查看[包含母语名称和文字方向的完整列表](https://rj-nexus.github.io/documents/#supported-languages)。想要添加语言或改进翻译？请阅读[翻译指南](https://rjnexus.org/en/docs/translations)。

<table>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/sa.svg" width="32" alt="AR"/><br/>阿拉伯语<br/><code>ar</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/et.svg" width="32" alt="AM"/><br/>阿姆哈拉语<br/><code>am</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/az.svg" width="32" alt="AZ"/><br/>阿塞拜疆语<br/><code>az</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ee.svg" width="32" alt="ET"/><br/>爱沙尼亚语<br/><code>et</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="EU"/><br/>巴斯克语 <b>新增</b><br/><code>eu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/bg.svg" width="32" alt="BG"/><br/>保加利亚语<br/><code>bg</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/pl.svg" width="32" alt="PL"/><br/>波兰语<br/><code>pl</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ir.svg" width="32" alt="FA"/><br/>波斯语<br/><code>fa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/dk.svg" width="32" alt="DA"/><br/>丹麦语<br/><code>da</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/de.svg" width="32" alt="DE"/><br/>德语<br/><code>de</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ru.svg" width="32" alt="RU"/><br/>俄语<br/><code>ru</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fr.svg" width="32" alt="FR"/><br/>法语<br/><code>fr</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/fi.svg" width="32" alt="FI"/><br/>芬兰语<br/><code>fi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ge.svg" width="32" alt="KA"/><br/>格鲁吉亚语<br/><code>ka</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kz.svg" width="32" alt="KK"/><br/>哈萨克语<br/><code>kk</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ht.svg" width="32" alt="HT"/><br/>海地克里奥尔语<br/><code>ht</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kr.svg" width="32" alt="KO"/><br/>韩语<br/><code>ko</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="HA"/><br/>豪萨语<br/><code>ha</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/nl.svg" width="32" alt="NL"/><br/>荷兰语<br/><code>nl</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kg.svg" width="32" alt="KY"/><br/>吉尔吉斯语<br/><code>ky</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ad.svg" width="32" alt="CA"/><br/>加泰罗尼亚语 <b>新增</b><br/><code>ca</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cz.svg" width="32" alt="CS"/><br/>捷克语<br/><code>cs</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pe.svg" width="32" alt="QU"/><br/>克丘亚语<br/><code>qu</code></td>
    <td align="center" width="16%"><b>KU</b><br/>库尔德语<br/><code>ku</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/rw.svg" width="32" alt="RW"/><br/>卢旺达语<br/><code>rw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ro.svg" width="32" alt="RO"/><br/>罗马尼亚语<br/><code>ro</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mg.svg" width="32" alt="MG"/><br/>马达加斯加语 <b>新增</b><br/><code>mg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="MR"/><br/>马拉地语<br/><code>mr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/my.svg" width="32" alt="MS"/><br/>马来语<br/><code>ms</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/nz.svg" width="32" alt="MI"/><br/>毛利语<br/><code>mi</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/bd.svg" width="32" alt="BN"/><br/>孟加拉语<br/><code>bn</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mm.svg" width="32" alt="MY"/><br/>缅甸语 <b>新增</b><br/><code>my</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/no.svg" width="32" alt="NO"/><br/>挪威语<br/><code>no</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="PA"/><br/>旁遮普语 <b>新增</b><br/><code>pa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/af.svg" width="32" alt="PS"/><br/>普什图语 <b>新增</b><br/><code>ps</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pt.svg" width="32" alt="PT"/><br/>葡萄牙语<br/><code>pt</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/br.svg" width="32" alt="PT-BR"/><br/>葡萄牙语（巴西）<br/><code>pt_BR</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/jp.svg" width="32" alt="JA"/><br/>日语<br/><code>ja</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/se.svg" width="32" alt="SV"/><br/>瑞典语<br/><code>sv</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ws.svg" width="32" alt="SM"/><br/>萨摩亚语 <b>新增</b><br/><code>sm</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/rs.svg" width="32" alt="SR"/><br/>塞尔维亚语<br/><code>sr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ke.svg" width="32" alt="SW"/><br/>斯瓦希里语<br/><code>sw</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ph.svg" width="32" alt="TL"/><br/>他加禄语<br/><code>tl</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TE"/><br/>泰卢固语<br/><code>te</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TA"/><br/>泰米尔语<br/><code>ta</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/th.svg" width="32" alt="TH"/><br/>泰语<br/><code>th</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tr.svg" width="32" alt="TR"/><br/>土耳其语<br/><code>tr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb-wls.svg" width="32" alt="CY"/><br/>威尔士语 <b>新增</b><br/><code>cy</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/pk.svg" width="32" alt="UR"/><br/>乌尔都语<br/><code>ur</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ua.svg" width="32" alt="UK"/><br/>乌克兰语<br/><code>uk</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/uz.svg" width="32" alt="UZ"/><br/>乌兹别克语<br/><code>uz</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="ES"/><br/>西班牙语<br/><code>es</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/il.svg" width="32" alt="HE"/><br/>希伯来语<br/><code>he</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gr.svg" width="32" alt="EL"/><br/>希腊语<br/><code>el</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/hu.svg" width="32" alt="HU"/><br/>匈牙利语<br/><code>hu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/am.svg" width="32" alt="HY"/><br/>亚美尼亚语<br/><code>hy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/it.svg" width="32" alt="IT"/><br/>意大利语<br/><code>it</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="HI"/><br/>印地语<br/><code>hi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/id.svg" width="32" alt="ID"/><br/>印度尼西亚语<br/><code>id</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb.svg" width="32" alt="EN"/><br/>英语<br/><code>en</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="YO"/><br/>约鲁巴语 <b>新增</b><br/><code>yo</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/vn.svg" width="32" alt="VI"/><br/>越南语<br/><code>vi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tw.svg" width="32" alt="ZH-TW"/><br/>中文（繁体）<br/><code>zh_TW</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cn.svg" width="32" alt="ZH"/><br/>中文（简体）<br/><code>zh</code></td>
    <td align="center"></td>
    <td align="center"></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 截图

### 管理后台

<p align="center">
  <b>AI 全局搜索（Ctrl+K）</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="管理后台 AI 全局搜索对话框截图" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>仪表盘</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/dashboard.png" alt="管理后台仪表盘截图" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>AI 中心</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="管理后台 AI 中心截图" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder（80 多个小组件）</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/02.png" alt="RJBuilder 页面构建器截图" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>文章</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="管理后台文章页面截图" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>媒体库</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/media-library-page.png" alt="管理后台媒体库截图" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>KYC 管理</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="管理后台 KYC 管理页面截图" width="100%"/>
    </td>
  </tr>
</table>

#### 工具

<table>
  <tr>
    <td width="50%" align="center">
      <b>营销海报生成器</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="营销海报生成器截图" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>工具 &rarr; 备份</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="备份工具截图" width="100%"/>
    </td>
  </tr>
</table>

#### 设置

查看[颜色](https://rjnexus.org/en/docs/colors)、[通知](https://rjnexus.org/en/docs/notifications)和 [AI 设置](https://rjnexus.org/en/docs/ai-setup)指南。

<table>
  <tr>
    <td width="50%" align="center">
      <b>设置 &rarr; AI</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="AI 设置页面截图" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>设置 &rarr; 颜色</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="颜色设置页面截图" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>通知设置</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="通知设置截图" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>设置 &rarr; 更新</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="更新设置页面截图" width="100%"/>
    </td>
  </tr>
</table>

### 前台

<table>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front1.png" alt="公开前台截图，视图 1" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front2.png" alt="公开前台截图，视图 2" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front3.png" alt="公开前台截图，视图 3" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front4.png" alt="公开前台截图，视图 4" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front5.png" alt="公开前台截图，视图 5" width="100%"/></td>
    <td width="50%" align="center">
      <b>用户账户</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="前台用户账户页面截图" width="100%"/>
    </td>
  </tr>
</table>

### 身份验证页面

<p align="center">
  <b>登录与注册</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="登录与注册流程录屏" width="100%"/>
</p>

<p align="center">
  <b>重置密码</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="重置密码流程录屏" width="100%"/>
</p>

<p align="center">
  <b>邮箱验证</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="邮箱验证流程录屏" width="100%"/>
</p>

<p align="center">
  <b>忘记密码</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="忘记密码流程录屏" width="100%"/>
</p>

<p align="center">
  <b>确认密码</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="确认密码流程录屏" width="100%"/>
</p>

### 错误页面

查看[错误页面指南](https://rjnexus.org/en/docs/error-pages)，了解它们的工作原理以及如何自定义。

<table>
  <tr>
    <td width="33%" align="center"><b>400 错误请求</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="400 错误请求页面截图" width="100%"/></td>
    <td width="33%" align="center"><b>401 需要身份验证</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="401 需要身份验证页面截图" width="100%"/></td>
    <td width="33%" align="center"><b>403 禁止访问</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="403 禁止访问页面截图" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 未找到</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="404 未找到页面截图" width="100%"/></td>
    <td width="33%" align="center"><b>405 请求方法无效</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="405 请求方法无效页面截图" width="100%"/></td>
    <td width="33%" align="center"><b>429 超出速率限制</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="429 超出速率限制页面截图" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 服务器错误（调试模式）</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="调试模式下 500 服务器错误页面截图" width="100%"/></td>
    <td width="50%" align="center"><b>504 网关超时</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="504 网关超时页面截图" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 技术栈

| 层级 | 技术 |
|------|------|
| 后端 | Laravel 12.74.0、PHP 8.2 |
| 数据库 | MySQL |
| 前端 | Blade、Tailwind CSS v3、Alpine.js |
| 构建工具 | Vite |
| 缓存 | `laravel-responsecache`、`litespeed/lscache-laravel` |
| AI 引擎 | OpenRouter 和 Free AI Proxy |

## 资源

| | 资源 | 说明 |
|:-:|------|------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | 官方网站 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [下载](https://rjnexus.org/en/download) | 最新发布版 ZIP 压缩包（也可从 [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) 和 [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) 获取） |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [文档](https://rjnexus.org/en/docs) | 官方网站上的指南与参考资料 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [文档中心](https://rj-nexus.github.io/documents/) | 所有文档页面集中在一处，包括[支持的语言](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | RJ CMS 的完整发布历史 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [RJBuilder 更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | 页面构建器的发布历史 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [主题与插件](https://github.com/rj-nexus/rj-registration) | 可用主题与插件目录 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [安装视频](https://www.youtube.com/watch?v=BU4UXY2D3FU) | YouTube 上的分步指南 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [源代码](https://github.com/rj-nexus/rj-nexus) | RJ CMS 核心代码仓库 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [讨论区](https://github.com/orgs/rj-nexus/discussions) | 提问、建议和反馈 |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 社区与支持

有问题、建议或意见吗？欢迎加入 [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions) 的讨论。发现了 Bug？请提交 [issue](https://github.com/rj-nexus/rj-nexus/issues)。想先自己查找答案？请浏览[文档](https://rjnexus.org/en/docs)。

## 参与贡献

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

欢迎提交 Bug 报告、功能建议和 Pull Request。开始进行较大的改动之前，请先创建 issue，然后 Fork 本仓库、创建功能分支、遵循 PSR-12 规范，并提交一份描述清晰的 Pull Request。实用指南：[小组件开发](https://rjnexus.org/en/docs/widget-development)、[插件](https://rjnexus.org/en/docs/plugins)、[主题开发](https://rjnexus.org/en/docs/theme-development)、[辅助函数](https://rjnexus.org/en/docs/helper-functions)和[翻译指南](https://rjnexus.org/en/docs/translations)。您可以浏览[未解决的 issue](https://github.com/rj-nexus/rj-nexus/issues)，找到可以参与的工作。

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

作者：**Ruhid Javadov** &nbsp;&bull;&nbsp; 基于 MIT 许可证发布 &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [文档](https://rjnexus.org/en/docs)

</div>
