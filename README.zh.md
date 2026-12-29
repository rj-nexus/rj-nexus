<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
**中文** | [English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [Русский](./README.ru.md) | [فارسی](./README.fa.md)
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

[官方网站](https://rjnexus.org) &nbsp;&bull;&nbsp; [下载](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [文档](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [RJBuilder 更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [主题和插件](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [Discussions](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [源代码](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 关于

**RJ Nexus** 是一款基于 **Laravel 12.74.0** 构建的现代化、可自行托管的内容管理系统。您可以将它安装在自己的主机上，完全掌控自己的数据，并通过相互隔离的插件和主题系统来扩展功能。它包含拥有 80 多个小部件的可视化页面构建器（[RJBuilder](https://rjnexus.org/en/docs/rj-builder)）、内置的**营销文章生成器**、双 AI 引擎（[AI 设置](https://rjnexus.org/en/docs/ai-setup)）、支持 **75+ 种语言**并为每种语言提供独立 URL（[支持的语言](https://rj-nexus.github.io/documents/#supported-languages)）、**双层缓存系统**（[Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)），以及可在任何共享主机或 VPS 上运行的浏览器安装程序。

**RJ Nexus** 同时也是该项目背后组织的名称，它将 CMS 核心及其周边生态汇集在一起。

官方网站：**[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; 下载：**[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; 文档：**[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 基本信息

当前版本：**v1.15.0**。每个版本的新功能、修复和完整变更列表都发布在 [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) 和[更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md)中。

| | |
|---|---|
| **当前版本** | [v1.15.0](https://github.com/rj-nexus/rj-nexus/releases) |
| **最新动态** | [Releases](https://github.com/rj-nexus/rj-nexus/releases) 和[更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) |
| **许可证** | MIT |
| **官方网站** | [rjnexus.org](https://rjnexus.org) |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 安装

RJ CMS 可以安装在任何共享主机或 VPS 上，无需修改任何代码。

1. **下载。** 获取最新版本的 ZIP 压缩包，并解压到您的网站服务器（例如 `public_html`）。
2. **运行安装程序。** 在浏览器中打开 `https://yourdomain.com/install.php`。
3. **按步骤操作。** 选择语言，检查服务器环境要求，填写数据库信息，并创建管理员账户。
4. **演示数据。** 安装程序会导入默认的页面、菜单和构建器模板，因此您的网站不会一开始就是空白的。
5. **保护网站。** 当向导提示时，请删除 `install.php` 文件和 `installer/` 文件夹。

您可以从 [rjnexus.org/en/download](https://rjnexus.org/en/download)、[GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) 或 [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) 下载最新的 ZIP 压缩包。更多详情请参阅[安装指南](https://rjnexus.org/en/docs/installation)和[入门指南](https://rjnexus.org/en/docs/getting-started)。

### 更新

更新可在管理后台中完成：打开侧边栏中的 **Update** 部分，检查更新并安装新版本。如需手动更新，请参阅[手动更新指南](https://rjnexus.org/en/docs/manual-update)。

### 视频教程

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="RJ CMS 安装视频教程" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 主要功能

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; 80 多个小部件</b><br/>
      类似 Elementor 的可视化页面构建器，拥有<b>80 多个现成的小部件</b>，支持拖放、响应式控制和动态标签。请参阅 <a href="https://rjnexus.org/en/docs/rj-builder">RJBuilder 指南</a>、<a href="https://rjnexus.org/en/docs/widget-development">小部件开发指南</a>和 <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">RJBuilder 更新日志</a>。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>AI 集成</b><br/>
      内容生成、保留 HTML 的批量翻译，以及自动 SEO 审核。请参阅 <a href="https://rjnexus.org/en/docs/ai-setup">AI 设置</a>和 <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>高级安全</b><br/>
      双因素认证、邮箱验证和请求频率限制（rate limiting）。
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>角色与权限</b><br/>
      为管理后台的每个部分提供精确的基于角色的访问控制。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>活动日志</b><br/>
      跟踪管理后台中发生的操作，并为文章和页面提供修订记录。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>多语言与 RTL</b><br/>
      <b>75+ 种语言</b>，每种语言都有独立的 URL，并为阿拉伯语、波斯语、希伯来语、普什图语、乌尔都语等从右到左（RTL）的语言自动切换显示方向。请参阅<a href="https://rj-nexus.github.io/documents/#supported-languages">语言列表</a>和<a href="https://rjnexus.org/en/docs/translations">翻译指南</a>。
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>性能优先</b><br/>
      双层页面缓存（Response Cache + LiteSpeed LSCache）、WebP 优化、延迟加载（lazy loading），以及使用 Vite 的快速资源编译。请参阅<a href="https://rjnexus.org/en/docs/caching">缓存指南</a>。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>模块化架构</b><br/>
      插件和主题完全隔离，各自拥有独立的路由、视图和数据库迁移。请参阅<a href="https://rjnexus.org/en/docs/plugins">插件</a>和<a href="https://rjnexus.org/en/docs/theme-development">主题开发</a>指南。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>主题与插件</b><br/>
      在<a href="https://github.com/rj-nexus/rj-registration">主题和插件列表</a>中浏览完整目录。
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## 在线演示

您可以在下面的演示站点中体验 RJ Nexus。

> **注意：** 演示站点当前可能没有运行最新版本，仅用于让您了解 RJ Nexus 的外观和使用方式。

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **演示站点** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **管理后台** | 在演示网址末尾添加 `/admin`：[rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **邮箱** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **密码** | `admin123` |

---

## 缓存

RJ CMS 内置了双层页面缓存系统，即使在配置较低的共享主机上，网站在真实流量下也能保持快速。

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      基于 <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>。完整的应用响应会被保存下来，并在重复请求时直接返回，从而省去框架的大部分处理工作。它适用于任何主机，无需特殊服务器。
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      基于 <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a>。在 LiteSpeed 和 OpenLiteSpeed 主机上，页面在 Web 服务器层面被缓存，并在 PHP 启动之前就直接返回。
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| 软件包 | `laravel-responsecache` | `litespeed/lscache-laravel` |
| 缓存层级 | 应用层（Laravel） | Web 服务器层（LiteSpeed） |
| 主机要求 | 任何 PHP 主机 | LiteSpeed / OpenLiteSpeed |
| 最佳效果 | 通用的基础加速 | 在 LiteSpeed 主机上达到最高速度 |

缓存行为在 **Admin &rarr; Settings &rarr; Cache** 中管理。请参阅[缓存指南](https://rjnexus.org/en/docs/caching)。

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 支持的语言

<div align="center">

<a href="https://rj-nexus.github.io/documents/#supported-languages">
  <img src="https://img.shields.io/badge/Supported%20languages-75%2B-orange?style=for-the-badge" alt="支持 75+ 种语言，查看完整列表"/>
</a>

**[查看完整语言列表 &rarr;](https://rj-nexus.github.io/documents/#supported-languages)**

</div>

RJ Nexus 支持 **75+ 种语言**，并为每种语言提供独立的 URL（例如 `/en/about` 和 `/az/haqqimizda`）。包含各语言本地名称和文字方向的完整列表见[文档中心](https://rj-nexus.github.io/documents/#supported-languages)。想添加语言或改进翻译？请阅读[翻译指南](https://rjnexus.org/en/docs/translations)。

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 截图

### 管理后台

<p align="center">
  <b>AI 全局搜索（Ctrl+K）</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="管理后台 AI 全局搜索对话框的截图" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>仪表盘</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/dashboard.png" alt="管理后台仪表盘截图" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>AI 中心</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="管理后台 AI 中心截图" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder（80 多个小部件）</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/rj-builder.png" alt="RJBuilder 页面构建器截图" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>文章</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="管理后台文章页面截图" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>媒体库</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/gallery.png" alt="管理后台媒体库截图" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>KYC 管理</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="管理后台 KYC 管理页面截图" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>主题</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/theme.png" alt="主题" width="50%"/>
    </td>
  </tr>
</table>

#### 工具

<table>
  <tr>
    <td width="50%" align="center">
      <b>营销文章生成器</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="营销文章生成器截图" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>工具 &rarr; 备份</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="备份工具截图" width="100%"/>
    </td>
  </tr>
</table>

#### 设置

请参阅[颜色](https://rjnexus.org/en/docs/colors)、[通知](https://rjnexus.org/en/docs/notifications)和 [AI 设置](https://rjnexus.org/en/docs/ai-setup)指南。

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
  <tr>
    <td colspan="2" align="center">
      <b>设置 &rarr; 重定向</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/redrice.png" alt="设置 &rarr; 重定向" width="50%"/>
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

### 认证页面

<p align="center">
  <b>登录和注册</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="登录和注册流程录屏" width="100%"/>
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

请参阅[错误页面指南](https://rjnexus.org/en/docs/error-pages)，了解它们的工作方式以及如何自定义。

<table>
  <tr>
    <td width="33%" align="center"><b>400 Bad Request</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="400 Bad Request 错误页面截图" width="100%"/></td>
    <td width="33%" align="center"><b>401 Unauthorized</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="401 Unauthorized 错误页面截图" width="100%"/></td>
    <td width="33%" align="center"><b>403 Forbidden</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="403 Forbidden 错误页面截图" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 Not Found</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="404 Not Found 错误页面截图" width="100%"/></td>
    <td width="33%" align="center"><b>405 Method Not Allowed</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="405 Method Not Allowed 错误页面截图" width="100%"/></td>
    <td width="33%" align="center"><b>429 Too Many Requests</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="429 Too Many Requests 错误页面截图" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 Server Error（调试模式）</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="调试模式下 500 Server Error 错误页面截图" width="100%"/></td>
    <td width="50%" align="center"><b>504 Gateway Timeout</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="504 Gateway Timeout 错误页面截图" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 技术栈

| 层级 | 技术 |
|-------|------------|
| 后端 | Laravel 12.74.0、PHP 8.2 |
| 数据库 | MySQL |
| 前端 | Blade、Tailwind CSS v3、Alpine.js |
| 构建工具 | Vite |
| 缓存 | `laravel-responsecache`、`litespeed/lscache-laravel` |
| AI 引擎 | OpenRouter 和 Free AI Proxy |

## 资源

| | 资源 | 说明 |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | 官方网站 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [下载](https://rjnexus.org/en/download) | 最新版本 ZIP 压缩包（也可在 [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) 和 [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) 获取） |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [文档](https://rjnexus.org/en/docs) | 官方网站上的指南和参考资料 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [文档中心](https://rj-nexus.github.io/documents/) | 所有文档页面汇集于一处，包括[支持的语言](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | RJ CMS 的完整版本历史 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [RJBuilder 更新日志](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | 页面构建器的版本历史 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [主题和插件](https://github.com/rj-nexus/rj-registration) | 可用主题和插件的目录 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [安装视频](https://www.youtube.com/watch?v=BU4UXY2D3FU) | YouTube 上的分步教程 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [源代码](https://github.com/rj-nexus/rj-nexus) | RJ CMS 核心代码仓库 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Discussions](https://github.com/orgs/rj-nexus/discussions) | 提问、建议和反馈 |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 社区与支持

有问题、建议或投诉？欢迎在 [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions) 中参与讨论。发现了错误？请提交 [issue](https://github.com/rj-nexus/rj-nexus/issues)。想先查找答案？请查看[文档](https://rjnexus.org/en/docs)。

## 参与贡献

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

欢迎提交错误报告、功能建议和 pull request。在开始较大的改动之前，请先创建 issue，fork 本仓库，创建功能分支，遵循 PSR-12 标准，并提交描述清晰的 pull request。实用指南：[小部件开发](https://rjnexus.org/en/docs/widget-development)、[插件](https://rjnexus.org/en/docs/plugins)、[主题开发](https://rjnexus.org/en/docs/theme-development)、[辅助函数](https://rjnexus.org/en/docs/helper-functions)和[翻译指南](https://rjnexus.org/en/docs/translations)。想找点事情做？请查看[待处理的 issues](https://github.com/rj-nexus/rj-nexus/issues)。

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

作者：**Ruhid Javadov** &nbsp;&bull;&nbsp; 基于 MIT 许可证发布 &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [文档](https://rjnexus.org/en/docs)

</div>