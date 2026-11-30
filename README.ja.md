<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | **日本語** | [Русский](./README.ru.md)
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

[ウェブサイト](https://rjnexus.org) &nbsp;&bull;&nbsp; [ダウンロード](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [ドキュメント](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [RJBuilder 変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [テーマとプラグイン](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [ディスカッション](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [ソースコード](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 概要

**RJ Nexus** は、**Laravel 12.74.0** 上に構築された、モダンなセルフホスト型のコンテンツ管理システムです。ご自身のホスティングにインストールでき、データの所有権はすべてご自身が保持し、独立したプラグインとテーマのシステムで機能を拡張できます。80 以上のウィジェットを備えたビジュアルページビルダー（[RJBuilder](https://rjnexus.org/en/docs/rj-builder)）、内蔵の**マーケティング投稿ジェネレーター**、デュアル AI エンジン（[AI のセットアップ](https://rjnexus.org/en/docs/ai-setup)）、言語ごとの URL に対応した **64 言語**（[対応言語](https://rj-nexus.github.io/documents/#supported-languages)）、**2 層のキャッシュシステム**（[Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)）、そしてあらゆる共有ホスティングや VPS で動作するブラウザベースのインストーラーが付属します。

**RJ Nexus** は、その開発を担う組織の名称でもあります。CMS コアと、それを取り巻くエコシステムを運営しています。

公式ウェブサイト：**[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; ダウンロード：**[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; ドキュメント：**[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## v1.12.4 の新機能

このリリースでは **9 つの新しい言語**が追加され、対応言語は合計 **64** になりました。投稿エディターとページエディターの翻訳タブにすべての言語が含まれるようになり、管理パネル全体でブラウザ標準のダイアログに代わってスタイル付きの**削除確認モーダル**が使われ、フロントエンドのタグ・カテゴリーアーカイブも再び動作するようになりました。変更点の全一覧は[変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md)をご覧ください。

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>新たに 9 言語を追加 &mdash; 合計 64 言語</b><br/>
      <b>カタルーニャ語</b>（<code>ca</code>）、<b>バスク語</b>（<code>eu</code>）、<b>ウェールズ語</b>（<code>cy</code>）、<b>ヨルバ語</b>（<code>yo</code>）、<b>サモア語</b>（<code>sm</code>）、<b>ビルマ語</b>（<code>my</code>）、<b>パンジャブ語</b>（<code>pa</code>）、<b>パシュトー語</b>（<code>ps</code>）、<b>マダガスカル語</b>（<code>mg</code>）が、インストーラーとコアシステムの両方で利用できるようになりました。<a href="https://rj-nexus.github.io/documents/#supported-languages">言語の全一覧</a>をご覧ください。
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/slugs.svg" width="44" height="44" alt=""/><br/>
      <b>投稿・ページエディターでの翻訳</b><br/>
      投稿エディターとページエディターの翻訳タブに、新しく追加されたすべての言語が含まれるようになり、エディターから直接、どの言語にもコンテンツを翻訳できます。<a href="https://rjnexus.org/en/docs/translations">翻訳ガイド</a>をご覧ください。
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/errors.svg" width="44" height="44" alt=""/><br/>
      <b>カスタム削除確認モーダル</b><br/>
      管理パネル全体（コメント、メディアライブラリ、システムログ、RJBuilder テンプレート、ニュースレター購読者）で、ブラウザ標準の <code>confirm()</code> ダイアログに代わり、スタイル付きのアプリ内モーダルが表示されます。削除前に項目名（または件数）を表示し、<code>Escape</code>、外側のクリック、または <b>キャンセル</b> ボタンで閉じられます。
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/search.svg" width="44" height="44" alt=""/><br/>
      <b>修正：タグ・カテゴリーアーカイブ</b><br/>
      <code>/blog?term=...&amp;taxonomy=tag</code> や <code>/blog?term=...&amp;taxonomy=category</code> などのアーカイブページが 404 を返さなくなりました。フィルターがスラッグを正しく解決し、該当する投稿を表示します。
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## インストール

RJ CMS は、コードを 1 行も触ることなく、あらゆる共有ホスティングや VPS にインストールできます。

1. **アップロード。** 最新の ZIP リリースをダウンロードし、ウェブサーバー（例：`public_html`）に展開します。
2. **インストーラーを実行。** ブラウザで `https://yourdomain.com/install.php` を開きます。
3. **手順に従う。** 言語を選択し、サーバー要件を確認し、データベースの認証情報を入力して、管理者アカウントを作成します。
4. **デモデータ。** インストーラーが既定のページ、メニュー、ビルダーテンプレートをインポートするため、サイトが空の状態で始まることはありません。
5. **サイトを保護する。** ウィザードの指示に従い、`install.php` と `installer/` フォルダーを削除します。

最新の ZIP は [rjnexus.org/en/download](https://rjnexus.org/en/download)、[GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases)、または [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) からダウンロードしてください。詳細は[インストールガイド](https://rjnexus.org/en/docs/installation)と[はじめにガイド](https://rjnexus.org/en/docs/getting-started)をご覧ください。

### アップデート

アップデートは管理パネルから適用します。サイドバーの **アップデート** を開き、更新を確認して新しいバージョンをインストールしてください。手動で更新する場合は、[手動アップデートガイド](https://rjnexus.org/en/docs/manual-update)をご覧ください。

### 動画ガイド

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
      <b>80 以上の既成ウィジェット</b>、ドラッグ＆ドロップ、レスポンシブ制御、動的タグを備えた Elementor 風のビジュアルページビルダー。<a href="https://rjnexus.org/en/docs/rj-builder">RJBuilder ガイド</a>、<a href="https://rjnexus.org/en/docs/widget-development">ウィジェット開発ガイド</a>、<a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">RJBuilder 変更履歴</a>をご覧ください。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>AI 連携</b><br/>
      コンテンツ生成、HTML を保持した一括翻訳、自動 SEO 監査。<a href="https://rjnexus.org/en/docs/ai-setup">AI のセットアップ</a>と <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a> をご覧ください。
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
      すべての管理セクションに対する、きめ細かなロールベースのアクセス制御。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>アクティビティログ</b><br/>
      管理パネルで行われた操作を追跡でき、投稿とページにはリビジョンも残ります。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>多言語と RTL</b><br/>
      言語ごとの URL に対応した <b>64 言語</b>。アラビア語、ペルシア語、ヘブライ語、パシュトー語、ウルドゥー語などの RTL 言語では、右から左への表示が自動で行われます。<a href="https://rj-nexus.github.io/documents/#supported-languages">言語一覧</a>と<a href="https://rjnexus.org/en/docs/translations">翻訳ガイド</a>をご覧ください。
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>パフォーマンス最優先</b><br/>
      2 層のページキャッシュ（Response Cache + LiteSpeed LSCache）、WebP 最適化、遅延読み込み、Vite による高速なアセットコンパイル。<a href="https://rjnexus.org/en/docs/caching">キャッシュガイド</a>をご覧ください。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>モジュラーアーキテクチャ</b><br/>
      プラグインとテーマは完全に分離されており、それぞれ独自のルート、ビュー、マイグレーションを持ちます。<a href="https://rjnexus.org/en/docs/plugins">プラグイン</a>と<a href="https://rjnexus.org/en/docs/theme-development">テーマ開発</a>のガイドをご覧ください。
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>テーマとプラグイン</b><br/>
      <a href="https://github.com/rj-nexus/rj-registration">テーマとプラグインの一覧</a>で、全カタログをご覧いただけます。
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## ライブデモ

以下のデモで RJ Nexus をお試しいただけます。

> **注意：** デモサイトは現時点で最新バージョンで動作していない場合があります。RJ Nexus の見た目と動作のイメージをつかんでいただくためだけに提供されています。

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **デモサイト** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **管理パネル** | デモ URL の末尾に `/admin` を追加します：[rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **メール** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **パスワード** | `admin123` |

---

## キャッシュ

RJ CMS には、2 層構成のページキャッシュシステムが標準で組み込まれており、控えめな共有ホスティングでも、実際のトラフィックのもとでサイトを高速に保てます。

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a> を採用。アプリケーションの完全なレスポンスを保存し、繰り返しのリクエストでそのまま返すため、フレームワークの処理の大半を省略できます。特別なサーバーは不要で、どのホスティングでも動作します。
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a> を採用。LiteSpeed および OpenLiteSpeed のホスティングでは、ページがウェブサーバーレベルでキャッシュされ、PHP が起動するよりも前に配信されます。
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| パッケージ | `laravel-responsecache` | `litespeed/lscache-laravel` |
| キャッシュ階層 | アプリケーション（Laravel） | ウェブサーバー（LiteSpeed） |
| ホスティング要件 | 任意の PHP ホスティング | LiteSpeed / OpenLiteSpeed |
| 最適な用途 | 汎用的な基本の高速化 | LiteSpeed ホストでの最高速度 |

キャッシュの動作は **管理 &rarr; 設定 &rarr; キャッシュ** から管理します。[キャッシュガイド](https://rjnexus.org/en/docs/caching)をご覧ください。

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 対応言語

言語ごとの URL（例：`/en/about` と `/az/haqqimizda`）を含め、64 言語に対応しています。[ネイティブ名とテキスト方向を含む全一覧](https://rj-nexus.github.io/documents/#supported-languages)をご覧ください。言語の追加や翻訳の改善をご希望ですか？[翻訳ガイド](https://rjnexus.org/en/docs/translations)をお読みください。

<table>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/et.svg" width="32" alt="AM"/><br/>アムハラ語<br/><code>am</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/sa.svg" width="32" alt="AR"/><br/>アラビア語<br/><code>ar</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/am.svg" width="32" alt="HY"/><br/>アルメニア語<br/><code>hy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/az.svg" width="32" alt="AZ"/><br/>アゼルバイジャン語<br/><code>az</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="EU"/><br/>バスク語 <b>新規</b><br/><code>eu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/bd.svg" width="32" alt="BN"/><br/>ベンガル語<br/><code>bn</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/bg.svg" width="32" alt="BG"/><br/>ブルガリア語<br/><code>bg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mm.svg" width="32" alt="MY"/><br/>ビルマ語 <b>新規</b><br/><code>my</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ad.svg" width="32" alt="CA"/><br/>カタルーニャ語 <b>新規</b><br/><code>ca</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cn.svg" width="32" alt="ZH"/><br/>中国語（簡体字）<br/><code>zh</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tw.svg" width="32" alt="ZH-TW"/><br/>中国語（繁体字）<br/><code>zh_TW</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cz.svg" width="32" alt="CS"/><br/>チェコ語<br/><code>cs</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/dk.svg" width="32" alt="DA"/><br/>デンマーク語<br/><code>da</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/nl.svg" width="32" alt="NL"/><br/>オランダ語<br/><code>nl</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb.svg" width="32" alt="EN"/><br/>英語<br/><code>en</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ee.svg" width="32" alt="ET"/><br/>エストニア語<br/><code>et</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fi.svg" width="32" alt="FI"/><br/>フィンランド語<br/><code>fi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fr.svg" width="32" alt="FR"/><br/>フランス語<br/><code>fr</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ge.svg" width="32" alt="KA"/><br/>ジョージア語<br/><code>ka</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/de.svg" width="32" alt="DE"/><br/>ドイツ語<br/><code>de</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gr.svg" width="32" alt="EL"/><br/>ギリシャ語<br/><code>el</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ht.svg" width="32" alt="HT"/><br/>ハイチ・クレオール語<br/><code>ht</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="HA"/><br/>ハウサ語<br/><code>ha</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/il.svg" width="32" alt="HE"/><br/>ヘブライ語<br/><code>he</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="HI"/><br/>ヒンディー語<br/><code>hi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/hu.svg" width="32" alt="HU"/><br/>ハンガリー語<br/><code>hu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/id.svg" width="32" alt="ID"/><br/>インドネシア語<br/><code>id</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/it.svg" width="32" alt="IT"/><br/>イタリア語<br/><code>it</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/jp.svg" width="32" alt="JA"/><br/>日本語<br/><code>ja</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kz.svg" width="32" alt="KK"/><br/>カザフ語<br/><code>kk</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/rw.svg" width="32" alt="RW"/><br/>キニアルワンダ語<br/><code>rw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kr.svg" width="32" alt="KO"/><br/>韓国語<br/><code>ko</code></td>
    <td align="center" width="16%"><b>KU</b><br/>クルド語<br/><code>ku</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kg.svg" width="32" alt="KY"/><br/>キルギス語<br/><code>ky</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mg.svg" width="32" alt="MG"/><br/>マダガスカル語 <b>新規</b><br/><code>mg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/my.svg" width="32" alt="MS"/><br/>マレー語<br/><code>ms</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/nz.svg" width="32" alt="MI"/><br/>マオリ語<br/><code>mi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="MR"/><br/>マラーティー語<br/><code>mr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/no.svg" width="32" alt="NO"/><br/>ノルウェー語<br/><code>no</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/af.svg" width="32" alt="PS"/><br/>パシュトー語 <b>新規</b><br/><code>ps</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ir.svg" width="32" alt="FA"/><br/>ペルシア語<br/><code>fa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pl.svg" width="32" alt="PL"/><br/>ポーランド語<br/><code>pl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/pt.svg" width="32" alt="PT"/><br/>ポルトガル語<br/><code>pt</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/br.svg" width="32" alt="PT-BR"/><br/>ポルトガル語（ブラジル）<br/><code>pt_BR</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="PA"/><br/>パンジャブ語 <b>新規</b><br/><code>pa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pe.svg" width="32" alt="QU"/><br/>ケチュア語<br/><code>qu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ro.svg" width="32" alt="RO"/><br/>ルーマニア語<br/><code>ro</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ru.svg" width="32" alt="RU"/><br/>ロシア語<br/><code>ru</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ws.svg" width="32" alt="SM"/><br/>サモア語 <b>新規</b><br/><code>sm</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/rs.svg" width="32" alt="SR"/><br/>セルビア語<br/><code>sr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="ES"/><br/>スペイン語<br/><code>es</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ke.svg" width="32" alt="SW"/><br/>スワヒリ語<br/><code>sw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/se.svg" width="32" alt="SV"/><br/>スウェーデン語<br/><code>sv</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ph.svg" width="32" alt="TL"/><br/>タガログ語<br/><code>tl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TA"/><br/>タミル語<br/><code>ta</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TE"/><br/>テルグ語<br/><code>te</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/th.svg" width="32" alt="TH"/><br/>タイ語<br/><code>th</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tr.svg" width="32" alt="TR"/><br/>トルコ語<br/><code>tr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ua.svg" width="32" alt="UK"/><br/>ウクライナ語<br/><code>uk</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pk.svg" width="32" alt="UR"/><br/>ウルドゥー語<br/><code>ur</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/uz.svg" width="32" alt="UZ"/><br/>ウズベク語<br/><code>uz</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/vn.svg" width="32" alt="VI"/><br/>ベトナム語<br/><code>vi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb-wls.svg" width="32" alt="CY"/><br/>ウェールズ語 <b>新規</b><br/><code>cy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="YO"/><br/>ヨルバ語 <b>新規</b><br/><code>yo</code></td>
    <td align="center"></td>
    <td align="center"></td>
  </tr>
</table>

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
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/dashboard.png" alt="管理パネルのダッシュボードのスクリーンショット" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>AI センター</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="管理パネルの AI センターのスクリーンショット" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder（80 以上のウィジェット）</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/02.png" alt="RJBuilder ページビルダーのスクリーンショット" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>投稿</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="管理画面の投稿ページのスクリーンショット" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>メディアライブラリ</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/media-library-page.png" alt="管理画面のメディアライブラリのスクリーンショット" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>KYC 管理</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="管理画面の KYC 管理ページのスクリーンショット" width="100%"/>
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

[カラー](https://rjnexus.org/en/docs/colors)、[通知](https://rjnexus.org/en/docs/notifications)、[AI のセットアップ](https://rjnexus.org/en/docs/ai-setup)のガイドをご覧ください。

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
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="ログインと登録フローの録画" width="100%"/>
</p>

<p align="center">
  <b>パスワードのリセット</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="パスワードリセットフローの録画" width="100%"/>
</p>

<p align="center">
  <b>メール認証</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="メール認証フローの録画" width="100%"/>
</p>

<p align="center">
  <b>パスワードをお忘れの場合</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="パスワードを忘れた場合のフローの録画" width="100%"/>
</p>

<p align="center">
  <b>パスワードの確認</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="パスワード確認フローの録画" width="100%"/>
</p>

### エラーページ

エラーページの仕組みとカスタマイズ方法については、[エラーページガイド](https://rjnexus.org/en/docs/error-pages)をご覧ください。

<table>
  <tr>
    <td width="33%" align="center"><b>400 不正なリクエスト</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="400 不正なリクエストのエラーページのスクリーンショット" width="100%"/></td>
    <td width="33%" align="center"><b>401 認証が必要</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="401 認証が必要のエラーページのスクリーンショット" width="100%"/></td>
    <td width="33%" align="center"><b>403 アクセス禁止</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="403 アクセス禁止のエラーページのスクリーンショット" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 見つかりません</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="404 見つかりませんのエラーページのスクリーンショット" width="100%"/></td>
    <td width="33%" align="center"><b>405 無効なリクエストメソッド</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="405 無効なリクエストメソッドのエラーページのスクリーンショット" width="100%"/></td>
    <td width="33%" align="center"><b>429 レート制限超過</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="429 レート制限超過のエラーページのスクリーンショット" width="100%"/></td>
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
| バックエンド | Laravel 12.74.0、PHP 8.2 |
| データベース | MySQL |
| フロントエンド | Blade、Tailwind CSS v3、Alpine.js |
| ビルドツール | Vite |
| キャッシュ | `laravel-responsecache`、`litespeed/lscache-laravel` |
| AI エンジン | OpenRouter と Free AI Proxy |

## リソース

| | リソース | 説明 |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | 公式ウェブサイト |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [ダウンロード](https://rjnexus.org/en/download) | 最新の ZIP リリース（[GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) と [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/) でも入手可能） |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [ドキュメント](https://rjnexus.org/en/docs) | 公式ウェブサイトのガイドとリファレンス |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [ドキュメントハブ](https://rj-nexus.github.io/documents/) | [対応言語](https://rj-nexus.github.io/documents/#supported-languages)を含む、すべてのドキュメントページを 1 か所に集約 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | RJ CMS の完全なリリース履歴 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [RJBuilder 変更履歴](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | ページビルダーのリリース履歴 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [テーマとプラグイン](https://github.com/rj-nexus/rj-registration) | 利用可能なテーマとプラグインのカタログ |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [インストール動画](https://www.youtube.com/watch?v=BU4UXY2D3FU) | YouTube のステップバイステップガイド |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [ソースコード](https://github.com/rj-nexus/rj-nexus) | RJ CMS コアのリポジトリ |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [ディスカッション](https://github.com/orgs/rj-nexus/discussions) | 質問、提案、苦情 |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## コミュニティとサポート

質問、提案、苦情はありますか？[GitHub Discussions](https://github.com/orgs/rj-nexus/discussions) の議論にご参加ください。バグを見つけた場合は、[issue](https://github.com/rj-nexus/rj-nexus/issues) を作成してください。まず答えを探したい場合は、[ドキュメント](https://rjnexus.org/en/docs)をご覧ください。

## コントリビューション

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

バグ報告、機能のアイデア、プルリクエストを歓迎します。大きな変更に着手する前に issue を作成し、リポジトリをフォークして、フィーチャーブランチを作成し、PSR-12 に従って、わかりやすい説明を添えてプルリクエストを送ってください。役立つガイド：[ウィジェット開発](https://rjnexus.org/en/docs/widget-development)、[プラグイン](https://rjnexus.org/en/docs/plugins)、[テーマ開発](https://rjnexus.org/en/docs/theme-development)、[ヘルパー関数](https://rjnexus.org/en/docs/helper-functions)、[翻訳ガイド](https://rjnexus.org/en/docs/translations)。取り組めるものを探すには、[オープンな issue](https://github.com/rj-nexus/rj-nexus/issues) をご覧ください。

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

作成者：**Ruhid Javadov** &nbsp;&bull;&nbsp; MIT ライセンスで公開 &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [ドキュメント](https://rjnexus.org/en/docs)

</div>