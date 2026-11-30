<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
[English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [Português](./README.pt.md) | [中文](./README.zh.md) | [Español](./README.es.md) | **한국어** | [日本語](./README.ja.md) | [Русский](./README.ru.md)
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

[웹사이트](https://rjnexus.org) &nbsp;&bull;&nbsp; [다운로드](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [문서](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [변경 내역](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [RJBuilder 변경 내역](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [테마 및 플러그인](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [토론](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [소스 코드](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 소개

**RJ Nexus**는 **Laravel 12.74.0**을 기반으로 만든 현대적인 셀프 호스팅 콘텐츠 관리 시스템입니다. 직접 운영하는 호스팅에 설치하여 데이터의 소유권을 온전히 유지하고, 독립된 플러그인 및 테마 시스템으로 기능을 확장할 수 있습니다. 80개 이상의 위젯을 갖춘 비주얼 페이지 빌더([RJBuilder](https://rjnexus.org/en/docs/rj-builder)), 내장 **마케팅 게시물 생성기**, 듀얼 AI 엔진([AI 설정](https://rjnexus.org/en/docs/ai-setup)), 언어별 URL을 지원하는 **64개 언어**([지원 언어](https://rj-nexus.github.io/documents/#supported-languages)), **2계층 캐싱 시스템**([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)), 그리고 모든 공유 호스팅과 VPS에서 동작하는 브라우저 기반 설치 프로그램이 함께 제공됩니다.

**RJ Nexus**는 이 프로젝트를 만든 조직의 이름이기도 합니다. CMS 코어와 이를 둘러싼 생태계를 운영합니다.

공식 웹사이트: **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; 다운로드: **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; 문서: **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## v1.12.4의 새로운 기능

이번 릴리스에서는 **9개의 새로운 언어**가 추가되어 총 **64개**가 되었습니다. 게시물 및 페이지 편집기의 번역 탭에 모든 언어가 포함되고, 관리자 패널 전체에서 브라우저 기본 대화 상자 대신 스타일이 적용된 **삭제 확인 모달**이 사용되며, 프런트엔드의 태그 및 카테고리 아카이브가 다시 정상적으로 작동합니다. 전체 변경 사항은 [변경 내역](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md)에서 확인할 수 있습니다.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>9개 신규 언어 &mdash; 총 64개</b><br/>
      <b>카탈루냐어</b>(<code>ca</code>), <b>바스크어</b>(<code>eu</code>), <b>웨일스어</b>(<code>cy</code>), <b>요루바어</b>(<code>yo</code>), <b>사모아어</b>(<code>sm</code>), <b>버마어</b>(<code>my</code>), <b>펀자브어</b>(<code>pa</code>), <b>파슈토어</b>(<code>ps</code>), <b>말라가시어</b>(<code>mg</code>)를 이제 설치 프로그램과 코어 시스템 모두에서 사용할 수 있습니다. <a href="https://rj-nexus.github.io/documents/#supported-languages">전체 언어 목록</a>을 확인하세요.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/slugs.svg" width="44" height="44" alt=""/><br/>
      <b>게시물 및 페이지 편집기의 번역</b><br/>
      게시물 및 페이지 편집기의 번역 탭에 새로 추가된 모든 언어가 포함되어, 편집기에서 바로 원하는 언어로 콘텐츠를 번역할 수 있습니다. <a href="https://rjnexus.org/en/docs/translations">번역 가이드</a>를 참고하세요.
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/errors.svg" width="44" height="44" alt=""/><br/>
      <b>맞춤형 삭제 확인 모달</b><br/>
      관리자 패널 전체(댓글, 미디어 라이브러리, 시스템 로그, RJBuilder 템플릿, 뉴스레터 구독자)에서 브라우저의 기본 <code>confirm()</code> 대화 상자 대신 스타일이 적용된 앱 내 모달이 표시됩니다. 삭제 전에 항목 이름(또는 개수)을 보여 주며, <code>Escape</code>, 바깥 영역 클릭 또는 <b>취소</b> 버튼으로 닫을 수 있습니다.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/search.svg" width="44" height="44" alt=""/><br/>
      <b>수정: 태그 및 카테고리 아카이브</b><br/>
      <code>/blog?term=...&amp;taxonomy=tag</code>, <code>/blog?term=...&amp;taxonomy=category</code> 같은 아카이브 페이지가 더 이상 404를 반환하지 않습니다. 이제 필터가 슬러그를 올바르게 인식하여 해당하는 게시물을 보여 줍니다.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 설치

RJ CMS는 코드를 한 줄도 수정하지 않고 모든 공유 호스팅이나 VPS에 설치할 수 있습니다.

1. **업로드.** 최신 ZIP 릴리스를 다운로드하여 웹 서버(예: `public_html`)에 압축을 풉니다.
2. **설치 프로그램 실행.** 브라우저에서 `https://yourdomain.com/install.php`를 엽니다.
3. **단계 따라 하기.** 언어를 선택하고, 서버 요구 사항을 확인하고, 데이터베이스 자격 증명을 입력한 다음 관리자 계정을 만듭니다.
4. **데모 데이터.** 설치 프로그램이 기본 페이지, 메뉴, 빌더 템플릿을 가져오므로 사이트가 빈 상태로 시작되지 않습니다.
5. **사이트 보호.** 마법사가 안내하면 `install.php`와 `installer/` 폴더를 삭제합니다.

최신 ZIP은 [rjnexus.org/en/download](https://rjnexus.org/en/download), [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) 또는 [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)에서 다운로드하세요. 자세한 내용은 [설치 가이드](https://rjnexus.org/en/docs/installation)와 [시작 가이드](https://rjnexus.org/en/docs/getting-started)를 참고하세요.

### 업데이트

업데이트는 관리자 패널에서 적용합니다. 사이드바에서 **업데이트**를 열고 업데이트를 확인한 다음 새 버전을 설치하세요. 수동으로 업데이트하려면 [수동 업데이트 가이드](https://rjnexus.org/en/docs/manual-update)를 참고하세요.

### 영상 가이드

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="RJ CMS 설치 가이드" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 주요 기능

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; 80개 이상의 위젯</b><br/>
      <b>80개 이상의 기성 위젯</b>, 드래그 앤 드롭, 반응형 제어, 동적 태그를 갖춘 Elementor 스타일의 비주얼 페이지 빌더입니다. <a href="https://rjnexus.org/en/docs/rj-builder">RJBuilder 가이드</a>, <a href="https://rjnexus.org/en/docs/widget-development">위젯 개발 가이드</a>, <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">RJBuilder 변경 내역</a>을 참고하세요.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>AI 통합</b><br/>
      콘텐츠 생성, HTML을 유지하는 일괄 번역, 자동 SEO 점검. <a href="https://rjnexus.org/en/docs/ai-setup">AI 설정</a>과 <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>를 참고하세요.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>고급 보안</b><br/>
      2단계 인증, 이메일 인증, 요청 속도 제한.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>역할 및 권한</b><br/>
      모든 관리자 섹션에 대한 세분화된 역할 기반 접근 제어.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>활동 로그</b><br/>
      관리자 패널에서 일어나는 작업을 추적하고, 게시물과 페이지의 리비전을 관리합니다.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>다국어 및 RTL</b><br/>
      언어별 URL을 지원하는 <b>64개 언어</b>와, 아랍어, 페르시아어, 히브리어, 파슈토어, 우르두어 등 RTL 언어를 위한 자동 오른쪽에서 왼쪽 표시. <a href="https://rj-nexus.github.io/documents/#supported-languages">언어 목록</a>과 <a href="https://rjnexus.org/en/docs/translations">번역 가이드</a>를 참고하세요.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>성능 최우선</b><br/>
      2계층 페이지 캐싱(Response Cache + LiteSpeed LSCache), WebP 최적화, 지연 로딩, Vite를 통한 빠른 에셋 컴파일. <a href="https://rjnexus.org/en/docs/caching">캐싱 가이드</a>를 참고하세요.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>모듈형 아키텍처</b><br/>
      플러그인과 테마는 완전히 격리되어 있으며 각자 라우트, 뷰, 마이그레이션을 가집니다. <a href="https://rjnexus.org/en/docs/plugins">플러그인</a> 및 <a href="https://rjnexus.org/en/docs/theme-development">테마 개발</a> 가이드를 참고하세요.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>테마 및 플러그인</b><br/>
      <a href="https://github.com/rj-nexus/rj-registration">테마 및 플러그인 목록</a>에서 전체 카탈로그를 살펴보세요.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## 라이브 데모

아래 데모에서 RJ Nexus를 체험해 볼 수 있습니다.

> **참고:** 데모 사이트는 현재 최신 버전으로 실행되지 않을 수 있습니다. RJ Nexus가 어떻게 보이고 어떻게 작동하는지 감을 잡을 수 있도록 제공되는 것입니다.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **데모 사이트** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **관리자 패널** | 데모 URL 끝에 `/admin`을 추가하세요: [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **이메일** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **비밀번호** | `admin123` |

---

## 캐싱

RJ CMS에는 2계층 페이지 캐싱 시스템이 기본으로 내장되어 있어, 사양이 낮은 공유 호스팅에서도 실제 트래픽 속에서 사이트를 빠르게 유지할 수 있습니다.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a> 기반입니다. 애플리케이션의 전체 응답을 저장해 두었다가 반복 요청 시 그대로 제공하므로 프레임워크 작업 대부분을 건너뜁니다. 특별한 서버 없이 모든 호스팅에서 동작합니다.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a> 기반입니다. LiteSpeed 및 OpenLiteSpeed 호스팅에서는 페이지가 웹 서버 수준에서 캐시되어 PHP가 시작되기도 전에 전달됩니다.
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| 패키지 | `laravel-responsecache` | `litespeed/lscache-laravel` |
| 캐시 수준 | 애플리케이션(Laravel) | 웹 서버(LiteSpeed) |
| 호스팅 요구 사항 | 모든 PHP 호스팅 | LiteSpeed / OpenLiteSpeed |
| 적합한 용도 | 범용 기본 속도 향상 | LiteSpeed 호스트에서 최고 속도 |

캐시 동작은 **관리자 &rarr; 설정 &rarr; 캐시**에서 관리합니다. [캐싱 가이드](https://rjnexus.org/en/docs/caching)를 참고하세요.

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 지원 언어

언어별 URL(예: `/en/about`, `/az/haqqimizda`)을 포함하여 64개 언어를 지원합니다. [고유 명칭과 텍스트 방향이 포함된 전체 목록](https://rj-nexus.github.io/documents/#supported-languages)을 확인하세요. 언어를 추가하거나 번역을 개선하고 싶으신가요? [번역 가이드](https://rjnexus.org/en/docs/translations)를 읽어 보세요.

<table>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/et.svg" width="32" alt="AM"/><br/>암하라어<br/><code>am</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/sa.svg" width="32" alt="AR"/><br/>아랍어<br/><code>ar</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/am.svg" width="32" alt="HY"/><br/>아르메니아어<br/><code>hy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/az.svg" width="32" alt="AZ"/><br/>아제르바이잔어<br/><code>az</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="EU"/><br/>바스크어 <b>신규</b><br/><code>eu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/bd.svg" width="32" alt="BN"/><br/>벵골어<br/><code>bn</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/bg.svg" width="32" alt="BG"/><br/>불가리아어<br/><code>bg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mm.svg" width="32" alt="MY"/><br/>버마어 <b>신규</b><br/><code>my</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ad.svg" width="32" alt="CA"/><br/>카탈루냐어 <b>신규</b><br/><code>ca</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cn.svg" width="32" alt="ZH"/><br/>중국어(간체)<br/><code>zh</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tw.svg" width="32" alt="ZH-TW"/><br/>중국어(번체)<br/><code>zh_TW</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/cz.svg" width="32" alt="CS"/><br/>체코어<br/><code>cs</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/dk.svg" width="32" alt="DA"/><br/>덴마크어<br/><code>da</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/nl.svg" width="32" alt="NL"/><br/>네덜란드어<br/><code>nl</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb.svg" width="32" alt="EN"/><br/>영어<br/><code>en</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ee.svg" width="32" alt="ET"/><br/>에스토니아어<br/><code>et</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fi.svg" width="32" alt="FI"/><br/>핀란드어<br/><code>fi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/fr.svg" width="32" alt="FR"/><br/>프랑스어<br/><code>fr</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ge.svg" width="32" alt="KA"/><br/>조지아어<br/><code>ka</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/de.svg" width="32" alt="DE"/><br/>독일어<br/><code>de</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gr.svg" width="32" alt="EL"/><br/>그리스어<br/><code>el</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ht.svg" width="32" alt="HT"/><br/>아이티 크리올어<br/><code>ht</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="HA"/><br/>하우사어<br/><code>ha</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/il.svg" width="32" alt="HE"/><br/>히브리어<br/><code>he</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="HI"/><br/>힌디어<br/><code>hi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/hu.svg" width="32" alt="HU"/><br/>헝가리어<br/><code>hu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/id.svg" width="32" alt="ID"/><br/>인도네시아어<br/><code>id</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/it.svg" width="32" alt="IT"/><br/>이탈리아어<br/><code>it</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/jp.svg" width="32" alt="JA"/><br/>일본어<br/><code>ja</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kz.svg" width="32" alt="KK"/><br/>카자흐어<br/><code>kk</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/rw.svg" width="32" alt="RW"/><br/>키냐르완다어<br/><code>rw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kr.svg" width="32" alt="KO"/><br/>한국어<br/><code>ko</code></td>
    <td align="center" width="16%"><b>KU</b><br/>쿠르드어<br/><code>ku</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/kg.svg" width="32" alt="KY"/><br/>키르기스어<br/><code>ky</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/mg.svg" width="32" alt="MG"/><br/>말라가시어 <b>신규</b><br/><code>mg</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/my.svg" width="32" alt="MS"/><br/>말레이어<br/><code>ms</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/nz.svg" width="32" alt="MI"/><br/>마오리어<br/><code>mi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="MR"/><br/>마라티어<br/><code>mr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/no.svg" width="32" alt="NO"/><br/>노르웨이어<br/><code>no</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/af.svg" width="32" alt="PS"/><br/>파슈토어 <b>신규</b><br/><code>ps</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ir.svg" width="32" alt="FA"/><br/>페르시아어<br/><code>fa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pl.svg" width="32" alt="PL"/><br/>폴란드어<br/><code>pl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/pt.svg" width="32" alt="PT"/><br/>포르투갈어<br/><code>pt</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/br.svg" width="32" alt="PT-BR"/><br/>포르투갈어(브라질)<br/><code>pt_BR</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="PA"/><br/>펀자브어 <b>신규</b><br/><code>pa</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pe.svg" width="32" alt="QU"/><br/>케추아어<br/><code>qu</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ro.svg" width="32" alt="RO"/><br/>루마니아어<br/><code>ro</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ru.svg" width="32" alt="RU"/><br/>러시아어<br/><code>ru</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/ws.svg" width="32" alt="SM"/><br/>사모아어 <b>신규</b><br/><code>sm</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/rs.svg" width="32" alt="SR"/><br/>세르비아어<br/><code>sr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/es.svg" width="32" alt="ES"/><br/>스페인어<br/><code>es</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ke.svg" width="32" alt="SW"/><br/>스와힐리어<br/><code>sw</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/se.svg" width="32" alt="SV"/><br/>스웨덴어<br/><code>sv</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ph.svg" width="32" alt="TL"/><br/>타갈로그어<br/><code>tl</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TA"/><br/>타밀어<br/><code>ta</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/in.svg" width="32" alt="TE"/><br/>텔루구어<br/><code>te</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/th.svg" width="32" alt="TH"/><br/>태국어<br/><code>th</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/tr.svg" width="32" alt="TR"/><br/>튀르키예어<br/><code>tr</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ua.svg" width="32" alt="UK"/><br/>우크라이나어<br/><code>uk</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/pk.svg" width="32" alt="UR"/><br/>우르두어<br/><code>ur</code></td>
  </tr>
  <tr>
    <td align="center" width="16%"><img src="https://flagcdn.com/uz.svg" width="32" alt="UZ"/><br/>우즈베크어<br/><code>uz</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/vn.svg" width="32" alt="VI"/><br/>베트남어<br/><code>vi</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/gb-wls.svg" width="32" alt="CY"/><br/>웨일스어 <b>신규</b><br/><code>cy</code></td>
    <td align="center" width="16%"><img src="https://flagcdn.com/ng.svg" width="32" alt="YO"/><br/>요루바어 <b>신규</b><br/><code>yo</code></td>
    <td align="center"></td>
    <td align="center"></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 스크린샷

### 관리자 패널

<p align="center">
  <b>AI 전역 검색(Ctrl+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="관리자 패널 AI 전역 검색 대화 상자 스크린샷" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>대시보드</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/dashboard.png" alt="관리자 패널 대시보드 스크린샷" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>AI 센터</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="관리자 패널 AI 센터 스크린샷" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder(80개 이상의 위젯)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/02.png" alt="RJBuilder 페이지 빌더 스크린샷" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>게시물</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="관리자 게시물 페이지 스크린샷" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>미디어 라이브러리</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/media-library-page.png" alt="관리자 미디어 라이브러리 스크린샷" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>KYC 관리</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="관리자 KYC 관리 페이지 스크린샷" width="100%"/>
    </td>
  </tr>
</table>

#### 도구

<table>
  <tr>
    <td width="50%" align="center">
      <b>마케팅 게시물 생성기</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="마케팅 게시물 생성기 스크린샷" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>도구 &rarr; 백업</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="백업 도구 스크린샷" width="100%"/>
    </td>
  </tr>
</table>

#### 설정

[색상](https://rjnexus.org/en/docs/colors), [알림](https://rjnexus.org/en/docs/notifications), [AI 설정](https://rjnexus.org/en/docs/ai-setup) 가이드를 참고하세요.

<table>
  <tr>
    <td width="50%" align="center">
      <b>설정 &rarr; AI</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="AI 설정 페이지 스크린샷" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>설정 &rarr; 색상</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="색상 설정 페이지 스크린샷" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>알림 설정</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="알림 설정 스크린샷" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>설정 &rarr; 업데이트</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="업데이트 설정 페이지 스크린샷" width="100%"/>
    </td>
  </tr>
</table>

### 프런트엔드

<table>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front1.png" alt="공개 프런트엔드 스크린샷, 화면 1" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front2.png" alt="공개 프런트엔드 스크린샷, 화면 2" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front3.png" alt="공개 프런트엔드 스크린샷, 화면 3" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front4.png" alt="공개 프런트엔드 스크린샷, 화면 4" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front5.png" alt="공개 프런트엔드 스크린샷, 화면 5" width="100%"/></td>
    <td width="50%" align="center">
      <b>사용자 계정</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="프런트엔드 사용자 계정 페이지 스크린샷" width="100%"/>
    </td>
  </tr>
</table>

### 인증 페이지

<p align="center">
  <b>로그인 및 회원가입</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="로그인 및 회원가입 흐름 녹화" width="100%"/>
</p>

<p align="center">
  <b>비밀번호 재설정</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="비밀번호 재설정 흐름 녹화" width="100%"/>
</p>

<p align="center">
  <b>이메일 인증</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="이메일 인증 흐름 녹화" width="100%"/>
</p>

<p align="center">
  <b>비밀번호 찾기</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="비밀번호 찾기 흐름 녹화" width="100%"/>
</p>

<p align="center">
  <b>비밀번호 확인</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="비밀번호 확인 흐름 녹화" width="100%"/>
</p>

### 오류 페이지

오류 페이지의 작동 방식과 사용자 지정 방법은 [오류 페이지 가이드](https://rjnexus.org/en/docs/error-pages)를 참고하세요.

<table>
  <tr>
    <td width="33%" align="center"><b>400 잘못된 요청</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="400 잘못된 요청 오류 페이지 스크린샷" width="100%"/></td>
    <td width="33%" align="center"><b>401 인증 필요</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="401 인증 필요 오류 페이지 스크린샷" width="100%"/></td>
    <td width="33%" align="center"><b>403 접근 금지</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="403 접근 금지 오류 페이지 스크린샷" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 찾을 수 없음</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="404 찾을 수 없음 오류 페이지 스크린샷" width="100%"/></td>
    <td width="33%" align="center"><b>405 잘못된 요청 메서드</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="405 잘못된 요청 메서드 오류 페이지 스크린샷" width="100%"/></td>
    <td width="33%" align="center"><b>429 요청 한도 초과</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="429 요청 한도 초과 오류 페이지 스크린샷" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 서버 오류(디버그 모드)</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="디버그 모드의 500 서버 오류 페이지 스크린샷" width="100%"/></td>
    <td width="50%" align="center"><b>504 게이트웨이 시간 초과</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="504 게이트웨이 시간 초과 오류 페이지 스크린샷" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 기술 스택

| 계층 | 기술 |
|-------|------------|
| 백엔드 | Laravel 12.74.0, PHP 8.2 |
| 데이터베이스 | MySQL |
| 프런트엔드 | Blade, Tailwind CSS v3, Alpine.js |
| 빌드 도구 | Vite |
| 캐싱 | `laravel-responsecache`, `litespeed/lscache-laravel` |
| AI 엔진 | OpenRouter 및 Free AI Proxy |

## 리소스

| | 리소스 | 설명 |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | 공식 웹사이트 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [다운로드](https://rjnexus.org/en/download) | 최신 ZIP 릴리스([GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) 및 [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)에서도 제공) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [문서](https://rjnexus.org/en/docs) | 공식 웹사이트의 가이드와 레퍼런스 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [문서 허브](https://rj-nexus.github.io/documents/) | [지원 언어](https://rj-nexus.github.io/documents/#supported-languages)를 포함한 모든 문서 페이지를 한곳에 모았습니다 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [변경 내역](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | RJ CMS의 전체 릴리스 내역 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [RJBuilder 변경 내역](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | 페이지 빌더의 릴리스 내역 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [테마 및 플러그인](https://github.com/rj-nexus/rj-registration) | 사용 가능한 테마와 플러그인 카탈로그 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [설치 영상](https://www.youtube.com/watch?v=BU4UXY2D3FU) | YouTube의 단계별 가이드 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [소스 코드](https://github.com/rj-nexus/rj-nexus) | RJ CMS 코어 저장소 |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [토론](https://github.com/orgs/rj-nexus/discussions) | 질문, 제안 및 불만 사항 |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## 커뮤니티 및 지원

질문, 제안 또는 불만 사항이 있으신가요? [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions)에서 대화에 참여해 보세요. 버그를 발견하셨나요? [이슈](https://github.com/rj-nexus/rj-nexus/issues)를 등록해 주세요. 먼저 답을 찾아보고 싶으신가요? [문서](https://rjnexus.org/en/docs)를 둘러보세요.

## 기여하기

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

버그 보고, 기능 아이디어, 풀 리퀘스트를 환영합니다. 큰 변경 작업을 시작하기 전에 이슈를 먼저 등록하고, 저장소를 포크하여 기능 브랜치를 만든 뒤, PSR-12를 따르고 명확한 설명과 함께 풀 리퀘스트를 열어 주세요. 도움이 되는 가이드: [위젯 개발](https://rjnexus.org/en/docs/widget-development), [플러그인](https://rjnexus.org/en/docs/plugins), [테마 개발](https://rjnexus.org/en/docs/theme-development), [헬퍼 함수](https://rjnexus.org/en/docs/helper-functions), [번역 가이드](https://rjnexus.org/en/docs/translations). 작업할 거리를 찾으려면 [열려 있는 이슈](https://github.com/rj-nexus/rj-nexus/issues)를 살펴보세요.

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

제작: **Ruhid Javadov** &nbsp;&bull;&nbsp; MIT 라이선스로 배포 &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [문서](https://rjnexus.org/en/docs)

</div>