<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | **日本語** | [Русский](./README.ru.md) | [فارسی](./README.fa.md)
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

[公式サイト](https://rjnexus.org) &nbsp;&bull;&nbsp; [ダウンロード](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [ドキュメント](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [RJBuilder 変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [テーマとプラグイン](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [ディスカッション](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [ソースコード](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 概要

**RJ Nexus** は、**Laravel 12.74.0** 上に構築された、モダンなセルフホスト型のコンテンツ管理システムです。ご自身のホスティングにインストールでき、データの完全な所有権を保ったまま、独立したプラグインとテーマの仕組みで拡張できます。80 種類以上のウィジェットを備えたビジュアルページビルダー（[RJBuilder](https://rjnexus.org/en/docs/rj-builder)）、内蔵の**マーケティング投稿ジェネレーター**、デュアル AI エンジン（[AI セットアップ](https://rjnexus.org/en/docs/ai-setup)）、言語ごとに個別の URL を持つ **75+ 言語**（[対応言語](https://rj-nexus.github.io/documents/#supported-languages)）、**2 層のキャッシュシステム**（[Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)）、そしてあらゆる共有ホスティングや VPS で動作するブラウザベースのインストーラーを備えています。

**RJ Nexus** は、このプロジェクトを運営する組織の名前でもあります。CMS のコアと、その周囲のエコシステムをひとつにまとめています。

公式サイト：**[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; ダウンロード：**[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; ドキュメント：**[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 一般情報

現在のバージョン：**v1.15.0**。各リリースの新機能、修正、変更点の全一覧は、[GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) と[変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md)で公開されています。

| | |
|---|---|
| **現在のバージョン** | [v1.15.0](https://github.com/rj-nexus/rj-nexus/releases) |
| **新着情報** | [リリース](https://github.com/rj-nexus/rj-nexus/releases)と[変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) |
| **ライセンス** | MIT |
| **公式サイト** | [rjnexus.org](https://rjnexus.org) |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## インストール

RJ CMS は、コードを 1 行も触ることなく、あらゆる共有ホスティングや VPS にインストールできます。

1. **ダウンロード。** 最新の ZIP リリースをダウンロードし、Web サーバー（例：`public_html`）に展開します。
2. **インストーラーを実行。** ブラウザで `https://yourdomain.com/install.php` を開きます。
3. **手順に従う。** 言語を選択し、サーバー要件を確認し、データベース情報を入力して、管理者アカウントを作成します。
4. **デモデータ。** インストーラーが既定のページ、メニュー、ビルダーテンプレートをインポートするため、サイトが空の状態で始まることはありません。
5. **サイトを保護。** ウィザードの指示があったら、`install.php` と `installer/` フォルダーを削除してください。

最新の ZIP は [rjnexus.org/en/download](https://rjnexus.org/en/download)、[GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases)、または [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) からダウンロードできます。詳細は[インストールガイド](https://rjnexus.org/en/docs/installation)と[はじめにガイド](https://rjnexus.org/en/docs/getting-started)をご覧ください。

### アップデート

アップデートは管理パネルから適用します。サイドバーの**アップデート**セクションを開き、更新を確認して新しいバージョンをインストールしてください。手動で更新する場合は、[手動アップデートガイド](https://rjnexus.org/en/docs/manual-update)をご覧ください。

### ビデオガイド

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="RJ CMS インストールガイド" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 主な機能

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; 80 以上のウィジェット</b><br/>
      <b>80 種類以上の既成ウィジェット</b>、ドラッグ＆ドロップ、レスポンシブ対応コントロール、動的タグを備えた Elementor 風のビジュアルページビルダーです。<a href="https://rjnexus.org/en/docs/rj-builder">RJBuilder ガイド</a>、<a href="https://rjnexus.org/en/docs/widget-development">ウィジェット開発ガイド</a>、<a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">RJBuilder 変更履歴</a>をご覧ください。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>AI 連携</b><br/>
      コンテンツ生成、HTML を保持したまま行う一括翻訳、自動 SEO 監査。<a href="https://rjnexus.org/en/docs/ai-setup">AI セットアップ</a>と <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a> をご覧ください。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>高度なセキュリティ</b><br/>
      二要素認証、メール認証、レート制限。
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>ロールと権限</b><br/>
      管理パネルの各セクションに対する、きめ細かなロールベースのアクセス制御。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>アクティビティログ</b><br/>
      管理パネルでの操作を追跡でき、投稿とページにはリビジョン機能があります。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>多言語対応と RTL</b><br/>
      言語ごとに個別の URL を持つ <b>75+ 言語</b>に対応し、アラビア語、ペルシア語、ヘブライ語、パシュトー語、ウルドゥー語などの RTL 言語は自動的に右から左へ表示されます。<a href="https://rj-nexus.github.io/documents/#supported-languages">言語一覧</a>と<a href="https://rjnexus.org/en/docs/translations">翻訳ガイド</a>をご覧ください。
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>パフォーマンス第一</b><br/>
      2 層のページキャッシュ（Response Cache + LiteSpeed LSCache）、WebP 最適化、遅延読み込み、Vite による高速なアセットコンパイル。<a href="https://rjnexus.org/en/docs/caching">キャッシュガイド</a>をご覧ください。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>モジュラーアーキテクチャ</b><br/>
      プラグインとテーマは完全に分離されており、それぞれが独自のルート、ビュー、マイグレーションを持ちます。<a href="https://rjnexus.org/en/docs/plugins">プラグイン</a>と<a href="https://rjnexus.org/en/docs/theme-development">テーマ開発</a>のガイドをご覧ください。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>テーマとプラグイン</b><br/>
      完全なカタログは<a href="https://github.com/rj-nexus/rj-registration">テーマとプラグインの一覧</a>でご覧いただけます。
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## ライブデモ

以下のデモで RJ Nexus をお試しいただけます。

> **注意：** デモサイトは、現時点で最新バージョンで動作していない場合があります。RJ Nexus の見た目と動作のイメージをつかんでいただくためだけに提供されています。

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **デモサイト** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **管理パネル** | デモ URL の末尾に `/admin` を追加します：[rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **メール** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **パスワード** | `admin123` |

---

## キャッシュ

RJ CMS には 2 層のページキャッシュシステムが組み込まれているため、性能の低い共有ホスティングでも、実際のトラフィック下でサイトを高速に保てます。

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a> を利用しています。アプリケーションの完全なレスポンスを保存し、繰り返しのリクエストでは直接返すため、フレームワークの処理の大部分を省けます。特別なサーバーは不要で、どのホスティングでも動作します。
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a> を利用しています。LiteSpeed および OpenLiteSpeed のホスティングでは、ページが Web サーバーのレベルでキャッシュされ、PHP が起動する前に配信されます。
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| パッケージ | `laravel-responsecache` | `litespeed/lscache-laravel` |
| キャッシュレベル | アプリケーション（Laravel） | Web サーバー（LiteSpeed） |
| ホスティング要件 | 任意の PHP ホスティング | LiteSpeed / OpenLiteSpeed |
| 最適な結果 | 汎用的な基本高速化 | LiteSpeed ホスティングでの最高速度 |

キャッシュの動作は **管理 &rarr; 設定 &rarr; キャッシュ** で管理します。[キャッシュガイド](https://rjnexus.org/en/docs/caching)をご覧ください。

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 対応言語

<div align="center">

<a href="https://rj-nexus.github.io/documents/#supported-languages">
  <img src="https://img.shields.io/badge/%E5%AF%BE%E5%BF%9C%E8%A8%80%E8%AA%9E-75%2B-orange?style=for-the-badge" alt="75+ 言語に対応、全一覧を見る"/>
</a>

**[対応言語の全一覧を見る &rarr;](https://rj-nexus.github.io/documents/#supported-languages)**

</div>

RJ Nexus は、言語ごとに個別の URL（例：`/en/about` と `/az/haqqimizda`）を含め、**75+ 言語**に対応しています。各言語の現地名と文字の方向を含む全一覧は、[ドキュメントセンター](https://rj-nexus.github.io/documents/#supported-languages)にあります。言語を追加したり、翻訳を改善したりしたい場合は、[翻訳ガイド](https://rjnexus.org/en/docs/translations)をお読みください。

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## スクリーンショット

### 管理パネル

<p align="center">
  <b>AI グローバル検索（Ctrl+K）</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="管理パネルの AI グローバル検索ダイアログのスクリーンショット" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>ダッシュボード</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/dashboard.png" alt="管理ダッシュボードのスクリーンショット" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>AI センター</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="管理 AI センターのスクリーンショット" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder（80 以上のウィジェット）</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/rj-builder.png" alt="RJBuilder ページビルダーのスクリーンショット" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>投稿</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="管理の投稿ページのスクリーンショット" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>メディアライブラリ</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/gallery.png" alt="管理メディアライブラリのスクリーンショット" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>KYC 管理</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="管理 KYC 管理ページのスクリーンショット" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>テーマ</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/theme.png" alt="テーマ" width="50%"/>
    </td>
  </tr>
</table>

#### ツール

<table>
  <tr>
    <td width="50%" align="center">
      <b>マーケティング投稿ジェネレーター</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="マーケティング投稿ジェネレーターのスクリーンショット" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>ツール &rarr; バックアップ</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="バックアップツールのスクリーンショット" width="100%"/>
    </td>
  </tr>
</table>

#### 設定

[カラー](https://rjnexus.org/en/docs/colors)、[通知](https://rjnexus.org/en/docs/notifications)、[AI セットアップ](https://rjnexus.org/en/docs/ai-setup)のガイドをご覧ください。

<table>
  <tr>
    <td width="50%" align="center">
      <b>設定 &rarr; AI</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="AI 設定ページのスクリーンショット" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>設定 &rarr; カラー</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="カラー設定ページのスクリーンショット" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>通知設定</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="通知設定のスクリーンショット" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>設定 &rarr; アップデート</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="アップデート設定ページのスクリーンショット" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>設定 &rarr; リダイレクト</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/redrice.png" alt="設定 &rarr; リダイレクト" width="50%"/>
    </td>
  </tr>
</table>

### フロントエンド

<table>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front1.png" alt="公開フロントエンドのスクリーンショット、ビュー 1" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front2.png" alt="公開フロントエンドのスクリーンショット、ビュー 2" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front3.png" alt="公開フロントエンドのスクリーンショット、ビュー 3" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front4.png" alt="公開フロントエンドのスクリーンショット、ビュー 4" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front5.png" alt="公開フロントエンドのスクリーンショット、ビュー 5" width="100%"/></td>
    <td width="50%" align="center">
      <b>ユーザーアカウント</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="フロントエンドのユーザーアカウントページのスクリーンショット" width="100%"/>
    </td>
  </tr>
</table>

### 認証ページ

<p align="center">
  <b>ログインと登録</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="ログインと登録の流れの録画" width="100%"/>
</p>

<p align="center">
  <b>パスワードのリセット</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="パスワードリセットの流れの録画" width="100%"/>
</p>

<p align="center">
  <b>メール認証</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="メール認証の流れの録画" width="100%"/>
</p>

<p align="center">
  <b>パスワードを忘れた場合</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="パスワードを忘れた場合の流れの録画" width="100%"/>
</p>

<p align="center">
  <b>パスワードの確認</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="パスワード確認の流れの録画" width="100%"/>
</p>

### エラーページ

仕組みとカスタマイズ方法については、[エラーページガイド](https://rjnexus.org/en/docs/error-pages)をご覧ください。

<table>
  <tr>
    <td width="33%" align="center"><b>400 不正なリクエスト</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="400 不正なリクエストのエラーページのスクリーンショット" width="100%"/></td>
    <td width="33%" align="center"><b>401 認証が必要</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="401 認証が必要のエラーページのスクリーンショット" width="100%"/></td>
    <td width="33%" align="center"><b>403 アクセス禁止</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="403 アクセス禁止のエラーページのスクリーンショット" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 見つかりません</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="404 見つかりませんのエラーページのスクリーンショット" width="100%"/></td>
    <td width="33%" align="center"><b>405 許可されていないメソッド</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="405 許可されていないメソッドのエラーページのスクリーンショット" width="100%"/></td>
    <td width="33%" align="center"><b>429 リクエスト過多</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="429 リクエスト過多のエラーページのスクリーンショット" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 サーバーエラー（デバッグモード）</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="デバッグモードでの 500 サーバーエラーページのスクリーンショット" width="100%"/></td>
    <td width="50%" align="center"><b>504 ゲートウェイタイムアウト</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="504 ゲートウェイタイムアウトのエラーページのスクリーンショット" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 技術スタック

| レイヤー | 技術 |
|-------|------------|
| バックエンド | Laravel 12.74.0, PHP 8.2 |
| データベース | MySQL |
| フロントエンド | Blade, Tailwind CSS v3, Alpine.js |
| ビルドツール | Vite |
| キャッシュ | `laravel-responsecache`, `litespeed/lscache-laravel` |
| AI エンジン | OpenRouter と Free AI Proxy |

## リソース

| | リソース | 説明 |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | 公式サイト |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [ダウンロード](https://rjnexus.org/en/download) | 最新の ZIP リリース（[GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) と [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) でも入手可能） |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [ドキュメント](https://rjnexus.org/en/docs) | 公式サイトのガイドとリファレンス |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [ドキュメントセンター](https://rj-nexus.github.io/documents/) | [対応言語](https://rj-nexus.github.io/documents/#supported-languages)を含む、すべてのドキュメントページを一か所に集約 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | RJ CMS の完全なリリース履歴 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [RJBuilder 変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | ページビルダーのリリース履歴 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [テーマとプラグイン](https://github.com/rj-nexus/rj-registration) | 利用可能なテーマとプラグインのカタログ |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [インストール動画](https://www.youtube.com/watch?v=BU4UXY2D3FU) | YouTube のステップバイステップガイド |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [ソースコード](https://github.com/rj-nexus/rj-nexus) | RJ CMS コアリポジトリ |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [ディスカッション](https://github.com/orgs/rj-nexus/discussions) | 質問、提案、フィードバック |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## コミュニティとサポート

質問、提案、ご意見はありますか？[GitHub Discussions](https://github.com/orgs/rj-nexus/discussions) の議論にご参加ください。バグを見つけた場合は、[Issue](https://github.com/rj-nexus/rj-nexus/issues) を作成してください。まずは答えを探したい場合は、[ドキュメント](https://rjnexus.org/en/docs)をご覧ください。

## コントリビュート

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

バグ報告、機能のアイデア、プルリクエストを歓迎します。大きな変更を始める前に、Issue を作成し、リポジトリをフォークし、フィーチャーブランチを作成して、PSR-12 標準に従い、わかりやすい説明を添えてプルリクエストを作成してください。参考になるガイド：[ウィジェット開発](https://rjnexus.org/en/docs/widget-development)、[プラグイン](https://rjnexus.org/en/docs/plugins)、[テーマ開発](https://rjnexus.org/en/docs/theme-development)、[ヘルパー関数](https://rjnexus.org/en/docs/helper-functions)、[翻訳ガイド](https://rjnexus.org/en/docs/translations)。取り組めるものを探すには、[オープンな Issue](https://github.com/rj-nexus/rj-nexus/issues) をご覧ください。

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

作者：**Ruhid Javadov** &nbsp;&bull;&nbsp; MIT ライセンスで公開 &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [ドキュメント](https://rjnexus.org/en/docs)

</div>