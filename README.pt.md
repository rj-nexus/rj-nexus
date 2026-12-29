<div align="center">

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/banner.svg" alt="RJ Nexus" width="100%"/>

<!-- README-I18N:START -->
**Português** | [English](./README.md) | [Azərbaycan](./README.az.md) | [Deutsch](./README.de.md) | [Français](./README.fr.md) | [中文](./README.zh.md) | [Español](./README.es.md) | [한국어](./README.ko.md) | [日本語](./README.ja.md) | [Русский](./README.ru.md) | [فارسی](./README.fa.md)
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

[Website](https://rjnexus.org) &nbsp;&bull;&nbsp; [Descarregar](https://rjnexus.org/en/download) &nbsp;&bull;&nbsp; [Documentação](https://rjnexus.org/en/docs) &nbsp;&bull;&nbsp; [Registo de alterações](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) &nbsp;&bull;&nbsp; [Registo de alterações do RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) &nbsp;&bull;&nbsp; [Temas e plugins](https://rj-nexus.github.io/rj-registration/) &nbsp;&bull;&nbsp; [Discussions](https://github.com/orgs/rj-nexus/discussions) &nbsp;&bull;&nbsp; [Código-fonte](https://github.com/rj-nexus/rj-nexus)

</div>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Sobre

O **RJ Nexus** é um sistema de gestão de conteúdos moderno e auto-alojado, desenvolvido em **Laravel 12.74.0**. Instala-o no seu próprio alojamento, mantém-se como o único proprietário dos seus dados e expande-o através de um sistema isolado de plugins e temas. Inclui um construtor visual de páginas com mais de 80 widgets ([RJBuilder](https://rjnexus.org/en/docs/rj-builder)), um **Gerador de Publicações de Marketing** integrado, um motor de IA duplo ([configuração da IA](https://rjnexus.org/en/docs/ai-setup)), **75+ idiomas** com URLs separados para cada idioma ([idiomas suportados](https://rj-nexus.github.io/documents/#supported-languages)), um **sistema de cache em duas camadas** ([Response Cache + LiteSpeed LSCache](https://rjnexus.org/en/docs/caching)) e um instalador no navegador que funciona em qualquer alojamento partilhado ou VPS.

**RJ Nexus** é também o nome da organização por trás do projeto. Reúne o núcleo do CMS e o ecossistema à sua volta.

Website oficial: **[rjnexus.org](https://rjnexus.org)** &nbsp;&bull;&nbsp; Descarregar: **[rjnexus.org/en/download](https://rjnexus.org/en/download)** &nbsp;&bull;&nbsp; Documentação: **[rjnexus.org/en/docs](https://rjnexus.org/en/docs)**

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Informação geral

Versão atual: **v1.15.1**. As novas funcionalidades, correções e a lista completa de alterações de cada versão são publicadas nas [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) e no [Registo de alterações](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md).

| | |
|---|---|
| **Versão atual** | [v1.15.1](https://github.com/rj-nexus/rj-nexus/releases) |
| **Novidades** | [Releases](https://github.com/rj-nexus/rj-nexus/releases) e [Registo de alterações](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) |
| **Licença** | MIT |
| **Website oficial** | [rjnexus.org](https://rjnexus.org) |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Instalação

O RJ CMS instala-se em qualquer alojamento partilhado ou VPS sem tocar numa única linha de código.

1. **Descarregue.** Obtenha o ficheiro ZIP da versão mais recente e extraia-o no seu servidor web (por exemplo, `public_html`).
2. **Execute o instalador.** Abra `https://yourdomain.com/install.php` no navegador.
3. **Siga os passos.** Escolha um idioma, verifique os requisitos do servidor, introduza os dados da base de dados e crie a sua conta de administrador.
4. **Dados de demonstração.** O instalador importa páginas, menus e modelos do construtor por defeito, para que o seu site não comece vazio.
5. **Proteja o site.** Elimine o `install.php` e a pasta `installer/` quando o assistente lhe pedir.

Descarregue o ZIP mais recente em [rjnexus.org/en/download](https://rjnexus.org/en/download), nas [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) ou no [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/). Mais detalhes estão no [guia de instalação](https://rjnexus.org/en/docs/installation) e no [guia de introdução](https://rjnexus.org/en/docs/getting-started).

### Atualizações

As atualizações são aplicadas a partir do painel de administração: abra a secção **Update** na barra lateral, procure atualizações e instale a nova versão. Para atualizar manualmente, consulte o [guia de atualização manual](https://rjnexus.org/en/docs/manual-update).

### Guia em vídeo

<a href="https://www.youtube.com/watch?v=BU4UXY2D3FU">
  <img src="https://img.youtube.com/vi/BU4UXY2D3FU/0.jpg" alt="Guia de instalação do RJ CMS" width="480"/>
</a>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Principais funcionalidades

<table>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="44" height="44" alt=""/><br/>
      <b>RJBuilder &mdash; mais de 80 widgets</b><br/>
      Um construtor visual de páginas ao estilo do Elementor, com <b>mais de 80 widgets prontos a usar</b>, arrastar e largar, controlos responsivos e etiquetas dinâmicas. Consulte o <a href="https://rjnexus.org/en/docs/rj-builder">guia do RJBuilder</a>, o <a href="https://rjnexus.org/en/docs/widget-development">guia de desenvolvimento de widgets</a> e o <a href="https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md">registo de alterações do RJBuilder</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/ai.svg" width="44" height="44" alt=""/><br/>
      <b>Integração de IA</b><br/>
      Geração de conteúdo, tradução em massa que preserva o HTML e auditorias de SEO automáticas. Consulte a <a href="https://rjnexus.org/en/docs/ai-setup">configuração da IA</a> e o <a href="https://rjnexus.org/en/docs/auto-seo">Auto SEO</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/security.svg" width="44" height="44" alt=""/><br/>
      <b>Segurança avançada</b><br/>
      Autenticação de dois fatores, verificação de e-mail e limitação de pedidos (rate limiting).
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/roles.svg" width="44" height="44" alt=""/><br/>
      <b>Funções e permissões</b><br/>
      Controlo de acesso preciso, baseado em funções, para cada secção do painel de administração.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/activity.svg" width="44" height="44" alt=""/><br/>
      <b>Registo de atividade</b><br/>
      Acompanhe o que acontece no painel de administração, com revisões para publicações e páginas.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/language.svg" width="44" height="44" alt=""/><br/>
      <b>Multilingue e RTL</b><br/>
      <b>75+ idiomas</b> com URLs separados para cada idioma e apresentação automática da direita para a esquerda para árabe, persa, hebraico, pachto, urdu e outros idiomas RTL. Consulte a <a href="https://rj-nexus.github.io/documents/#supported-languages">lista de idiomas</a> e o <a href="https://rjnexus.org/en/docs/translations">guia de tradução</a>.
    </td>
  </tr>
  <tr>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Desempenho em primeiro lugar</b><br/>
      Cache de páginas em duas camadas (Response Cache + LiteSpeed LSCache), otimização WebP, carregamento diferido (lazy loading) e compilação rápida de recursos com o Vite. Consulte o <a href="https://rjnexus.org/en/docs/caching">guia de cache</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>Arquitetura modular</b><br/>
      Os plugins e os temas são totalmente isolados, com as suas próprias rotas, vistas e migrações. Consulte os guias de <a href="https://rjnexus.org/en/docs/plugins">plugins</a> e de <a href="https://rjnexus.org/en/docs/theme-development">desenvolvimento de temas</a>.
    </td>
    <td width="33%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="44" height="44" alt=""/><br/>
      <b>Temas e plugins</b><br/>
      Explore o catálogo completo na <a href="https://github.com/rj-nexus/rj-registration">lista de temas e plugins</a>.
    </td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<a id="caching"></a>

## Demonstração ao vivo

Pode experimentar o RJ Nexus na demonstração abaixo.

> **Nota:** O site de demonstração pode não estar a executar a versão mais recente neste momento. Serve apenas para lhe dar uma ideia do aspeto e do funcionamento do RJ Nexus.

| | | |
|:-:|---|---|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/globe.svg" width="20" height="20" alt="" /> | **Site de demonstração** | [rj-nexus.onrender.com](https://rj-nexus.onrender.com) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/layers.svg" width="20" height="20" alt="" /> | **Painel de administração** | Acrescente `/admin` ao fim do URL da demonstração: [rj-nexus.onrender.com/admin](https://rj-nexus.onrender.com/admin) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file-text.svg" width="20" height="20" alt="" /> | **E-mail** | `admin@admin.com` |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/update-1.11.1/file.svg" width="20" height="20" alt="" /> | **Palavra-passe** | `admin123` |

---

## Cache

O RJ CMS inclui um sistema integrado de cache de páginas em duas camadas, para que o seu site se mantenha rápido com tráfego real, mesmo em alojamento partilhado fraco.

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/performance.svg" width="44" height="44" alt=""/><br/>
      <b>Response Cache</b><br/>
      Baseado no <a href="https://github.com/spatie/laravel-responsecache"><code>laravel-responsecache</code></a>. As respostas completas da aplicação são guardadas e servidas diretamente nos pedidos repetidos, o que elimina a maior parte do trabalho da framework. Funciona em qualquer alojamento, sem servidor especial.
    </td>
    <td width="50%" valign="top">
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="44" height="44" alt=""/><br/>
      <b>LiteSpeed Cache (LSCache)</b><br/>
      Baseado no <a href="https://github.com/litespeedtech/lscache-laravel"><code>litespeed/lscache-laravel</code></a>. Em alojamentos LiteSpeed e OpenLiteSpeed, as páginas são guardadas em cache ao nível do servidor web e servidas antes de o PHP sequer arrancar.
    </td>
  </tr>
</table>

| | Response Cache | LiteSpeed LSCache |
|---|---|---|
| Pacote | `laravel-responsecache` | `litespeed/lscache-laravel` |
| Nível da cache | Aplicação (Laravel) | Servidor web (LiteSpeed) |
| Requisito de alojamento | Qualquer alojamento PHP | LiteSpeed / OpenLiteSpeed |
| Melhor resultado | Aceleração base universal | Velocidade máxima em alojamento LiteSpeed |

O comportamento da cache é gerido em **Admin &rarr; Settings &rarr; Cache**. Consulte o [guia de cache](https://rjnexus.org/en/docs/caching).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Idiomas suportados

<div align="center">

<a href="https://rj-nexus.github.io/documents/#supported-languages">
  <img src="https://img.shields.io/badge/Supported%20languages-75%2B-orange?style=for-the-badge" alt="75+ idiomas suportados, ver a lista completa"/>
</a>

**[Ver a lista completa de idiomas &rarr;](https://rj-nexus.github.io/documents/#supported-languages)**

</div>

O RJ Nexus suporta **75+ idiomas**, incluindo URLs separados para cada idioma (por exemplo, `/en/about` e `/az/haqqimizda`). A lista completa, com os nomes nativos e a direção do texto, está no [centro de documentação](https://rj-nexus.github.io/documents/#supported-languages). Quer adicionar um idioma ou melhorar uma tradução? Leia o [guia de tradução](https://rjnexus.org/en/docs/translations).

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Capturas de ecrã

### Painel de administração

<p align="center">
  <b>Pesquisa global com IA (Ctrl+K)</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-search.png" alt="Captura de ecrã da janela de pesquisa global com IA do painel de administração" width="80%"/>
</p>

<table>
  <tr>
    <td width="50%" align="center">
      <b>Painel de controlo</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/dashboard.png" alt="Captura de ecrã do painel de controlo de administração" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Centro de IA</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/ai-center.png" alt="Captura de ecrã do centro de IA de administração" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>RJBuilder (mais de 80 widgets)</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/rj-builder.png" alt="Captura de ecrã do construtor de páginas RJBuilder" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Publicações</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/yeni_post_sehifesi.png" alt="Captura de ecrã da página de publicações de administração" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Biblioteca de multimédia</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/gallery.png" alt="Captura de ecrã da biblioteca de multimédia de administração" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Gestão de KYC</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/kyc-management-page.png" alt="Captura de ecrã da página de gestão de KYC de administração" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>Temas</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/theme.png" alt="Temas" width="50%"/>
    </td>
  </tr>
</table>

#### Ferramentas

<table>
  <tr>
    <td width="50%" align="center">
      <b>Gerador de Publicações de Marketing</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/marketin-sehifesi.png" alt="Captura de ecrã do gerador de publicações de marketing" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Ferramentas &rarr; Cópia de segurança</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/backup_page_new.png" alt="Captura de ecrã da ferramenta de cópia de segurança" width="100%"/>
    </td>
  </tr>
</table>

#### Definições

Consulte os guias de [cores](https://rjnexus.org/en/docs/colors), [notificações](https://rjnexus.org/en/docs/notifications) e [configuração da IA](https://rjnexus.org/en/docs/ai-setup).

<table>
  <tr>
    <td width="50%" align="center">
      <b>Definições &rarr; IA</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/07.png" alt="Captura de ecrã da página de definições de IA" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Definições &rarr; Cores</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/new-color-page.png" alt="Captura de ecrã da página de definições de cores" width="100%"/>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Definições de notificações</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-26-11/bildiris_ayarlari_sehifesi.png" alt="Captura de ecrã das definições de notificações" width="100%"/>
    </td>
    <td width="50%" align="center">
      <b>Definições &rarr; Atualizações</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/update-page.png" alt="Captura de ecrã da página de definições de atualizações" width="100%"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <b>Configurações &rarr; Redirecionamentos</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-29-12/redrice.png" alt="Configurações &rarr; Redirecionamentos" width="50%"/>
    </td>
  </tr>
</table>

### Frontend

<table>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front1.png" alt="Captura de ecrã do frontend público, vista 1" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front2.png" alt="Captura de ecrã do frontend público, vista 2" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front3.png" alt="Captura de ecrã do frontend público, vista 3" width="100%"/></td>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front4.png" alt="Captura de ecrã do frontend público, vista 4" width="100%"/></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/front5.png" alt="Captura de ecrã do frontend público, vista 5" width="100%"/></td>
    <td width="50%" align="center">
      <b>Conta de utilizador</b><br/><br/>
      <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/accout-page.png" alt="Captura de ecrã da página de conta de utilizador do frontend" width="100%"/>
    </td>
  </tr>
</table>

### Páginas de autenticação

<p align="center">
  <b>Início de sessão e registo</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/01.gif" alt="Gravação do fluxo de início de sessão e registo" width="100%"/>
</p>

<p align="center">
  <b>Reposição da palavra-passe</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/02.gif" alt="Gravação do fluxo de reposição da palavra-passe" width="100%"/>
</p>

<p align="center">
  <b>Verificação de e-mail</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/03.gif" alt="Gravação do fluxo de verificação de e-mail" width="100%"/>
</p>

<p align="center">
  <b>Esqueceu-se da palavra-passe</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/04.gif" alt="Gravação do fluxo de recuperação da palavra-passe" width="100%"/>
</p>

<p align="center">
  <b>Confirmação da palavra-passe</b><br/><br/>
  <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/gif/auth/05.gif" alt="Gravação do fluxo de confirmação da palavra-passe" width="100%"/>
</p>

### Páginas de erro

Consulte o [guia das páginas de erro](https://rjnexus.org/en/docs/error-pages) para saber como funcionam e como as personalizar.

<table>
  <tr>
    <td width="33%" align="center"><b>400 Bad Request</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/400-error.png" alt="Captura de ecrã da página de erro 400 Bad Request" width="100%"/></td>
    <td width="33%" align="center"><b>401 Unauthorized</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/12.png" alt="Captura de ecrã da página de erro 401 Unauthorized" width="100%"/></td>
    <td width="33%" align="center"><b>403 Forbidden</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/09.png" alt="Captura de ecrã da página de erro 403 Forbidden" width="100%"/></td>
  </tr>
  <tr>
    <td width="33%" align="center"><b>404 Not Found</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/10.png" alt="Captura de ecrã da página de erro 404 Not Found" width="100%"/></td>
    <td width="33%" align="center"><b>405 Method Not Allowed</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/11.png" alt="Captura de ecrã da página de erro 405 Method Not Allowed" width="100%"/></td>
    <td width="33%" align="center"><b>429 Too Many Requests</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screensholt/13.png" alt="Captura de ecrã da página de erro 429 Too Many Requests" width="100%"/></td>
  </tr>
</table>

<table>
  <tr>
    <td width="50%" align="center"><b>500 Server Error (modo de depuração)</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot/500-error-debug.png" alt="Captura de ecrã da página de erro 500 Server Error em modo de depuração" width="100%"/></td>
    <td width="50%" align="center"><b>504 Gateway Timeout</b><br/><br/><img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/image/screenshot-19-11/504-error.png" alt="Captura de ecrã da página de erro 504 Gateway Timeout" width="100%"/></td>
  </tr>
</table>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Stack tecnológica

| Camada | Tecnologia |
|-------|------------|
| Backend | Laravel 12.74.0, PHP 8.2 |
| Base de dados | MySQL |
| Frontend | Blade, Tailwind CSS v3, Alpine.js |
| Ferramenta de build | Vite |
| Cache | `laravel-responsecache`, `litespeed/lscache-laravel` |
| Motor de IA | OpenRouter e Free AI Proxy |

## Recursos

| | Recurso | Descrição |
|:-:|----------|-------------|
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [rjnexus.org](https://rjnexus.org) | Website oficial |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Descarregar](https://rjnexus.org/en/download) | Última versão em ZIP (também nas [GitHub Releases](https://github.com/rj-nexus/rj-nexus/releases) e no [SourceForge](https://sourceforge.net/projects/rj-nexus/files/release/)) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Documentação](https://rjnexus.org/en/docs) | Guias e referências no website oficial |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Centro de documentação](https://rj-nexus.github.io/documents/) | Todas as páginas de documentação num só lugar, incluindo os [idiomas suportados](https://rj-nexus.github.io/documents/#supported-languages) |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/changelog.svg" width="28" alt=""/> | [Registo de alterações](https://github.com/rj-nexus/rj-nexus/blob/main/CHANGELOG.md) | Histórico completo de versões do RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/builder.svg" width="28" alt=""/> | [Registo de alterações do RJBuilder](https://github.com/rj-nexus/rj-nexus/blob/main/resources/views/rjbuilder/CHANGELOG.md) | Histórico de versões do construtor de páginas |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/themes.svg" width="28" alt=""/> | [Temas e plugins](https://github.com/rj-nexus/rj-registration) | Catálogo de temas e plugins disponíveis |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/video.svg" width="28" alt=""/> | [Vídeo de instalação](https://www.youtube.com/watch?v=BU4UXY2D3FU) | Guia passo a passo no YouTube |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/modular.svg" width="28" alt=""/> | [Código-fonte](https://github.com/rj-nexus/rj-nexus) | Repositório do núcleo do RJ CMS |
| <img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/website.svg" width="28" alt=""/> | [Discussions](https://github.com/orgs/rj-nexus/discussions) | Perguntas, sugestões e comentários |

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

## Comunidade e suporte

Tem uma pergunta, sugestão ou reclamação? Participe na conversa nas [GitHub Discussions](https://github.com/orgs/rj-nexus/discussions). Encontrou um erro? Abra uma [issue](https://github.com/rj-nexus/rj-nexus/issues). Prefere procurar primeiro uma resposta? Consulte a [documentação](https://rjnexus.org/en/docs).

## Contribuir

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/contribute.svg" width="40" height="40" align="left" alt=""/>

Relatórios de erros, ideias de funcionalidades e pull requests são bem-vindos. Antes de começar uma alteração grande, abra uma issue, faça um fork do repositório, crie um branch de funcionalidade, siga o padrão PSR-12 e abra um pull request com uma descrição clara. Guias úteis: [desenvolvimento de widgets](https://rjnexus.org/en/docs/widget-development), [plugins](https://rjnexus.org/en/docs/plugins), [desenvolvimento de temas](https://rjnexus.org/en/docs/theme-development), [funções auxiliares](https://rjnexus.org/en/docs/helper-functions) e o [guia de tradução](https://rjnexus.org/en/docs/translations). Para encontrar algo em que trabalhar, consulte as [issues abertas](https://github.com/rj-nexus/rj-nexus/issues).

<br clear="left"/>

<img src="https://raw.githubusercontent.com/rj-nexus/rj-nexus.github.io/main/assets/svg/divider.svg" alt="" width="100%"/>

<div align="center">

Autor: **Ruhid Javadov** &nbsp;&bull;&nbsp; Publicado sob a Licença MIT &nbsp;&bull;&nbsp; [rjnexus.org](https://rjnexus.org) &nbsp;&bull;&nbsp; [Documentação](https://rjnexus.org/en/docs)

</div>