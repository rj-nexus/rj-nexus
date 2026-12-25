@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<style>
.rj-frontend-main{--ink:#2a2522;--soft:#85776d;--coral:#d9626d;--line:rgba(42,37,34,.14);--serif:'Cormorant Garamond',Georgia,serif;background:linear-gradient(180deg,#f4e8dc 0,#fbf7f3 520px);color:var(--ink);font:300 16px/1.8 'Inter',system-ui,sans-serif}
.rj-bg-video{display:none}
.rj-single-container{max-width:1080px;margin:0 auto;padding:clamp(48px,8vw,112px) 24px 120px}

/* başlıq */
.rj-single-header{text-align:center;max-width:860px;margin:0 auto 64px}
.rj-single-breadcrumb,.rj-single-meta{display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:8px 14px;font-size:12px;letter-spacing:.08em;color:var(--soft)}
.rj-single-breadcrumb a{color:inherit;text-decoration:none}
.rj-single-title{font:300 clamp(42px,6.4vw,80px)/1.04 var(--serif);margin:28px 0;text-wrap:balance}
.rj-single-header .rj-single-title::after{content:'';display:block;width:1px;height:48px;margin:28px auto 0;background:var(--coral)}
.rj-single-meta{gap:12px 32px}
.rj-single-meta-item{display:inline-flex;align-items:center;gap:8px}
.rj-single-meta svg{width:14px;height:14px;stroke-width:1.2}
.rj-single-meta-cat,.rj-single-tag{border:1px solid var(--line);border-radius:999px;padding:3px 16px;color:var(--ink);text-decoration:none;transition:.3s}
.rj-single-meta-cat:hover,.rj-single-tag:hover{border-color:var(--coral);color:var(--coral)}

/* məqalə: qutu yoxdur, rahat oxu sütunu */
.rj-single-grid{display:block}
.rj-single-card{max-width:720px;margin:0 auto}
.rj-single-hero{margin:0 -80px 64px;padding:10px;border:1px solid var(--line);border-radius:400px 400px 0 0;overflow:hidden}
.rj-single-hero img{display:block;width:100%;height:600px;object-fit:cover;border-radius:390px 390px 0 0}
.rj-single-excerpt{font:italic 300 27px/1.45 var(--serif);text-align:center;margin:0 0 56px}
.rj-single-content{font-size:16.5px;line-height:1.95}
.rj-single-content>*{margin:0 0 28px}
.rj-single-content>p:first-of-type::first-letter{float:left;font:300 84px/.85 var(--serif);color:var(--coral);padding:6px 12px 0 0}
.rj-single-content h2,.rj-single-content h3,.rj-single-content h4{font-family:var(--serif);font-weight:400;line-height:1.2;margin:56px 0 20px}
.rj-single-content h2{font-size:38px}.rj-single-content h3{font-size:29px}
.rj-single-content a{color:var(--coral);text-underline-offset:4px;text-decoration-thickness:1px}
.rj-single-content blockquote{margin:56px 0;padding:32px 0;border-block:1px solid var(--line);text-align:center;font:italic 300 30px/1.4 var(--serif)}
.rj-single-content img{max-width:100%;height:auto}
.rj-single-content pre{overflow-x:auto}
.rj-single-tags{display:flex;flex-wrap:wrap;gap:10px;margin-top:64px;font-size:13px}
.rj-single-nav{display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-top:64px;border-block:1px solid var(--line);padding:28px 0}
.rj-single-nav-item{display:flex;flex-direction:column;color:var(--ink);text-decoration:none}
.rj-next{text-align:right}
.rj-single-nav-label{font-size:12px;color:var(--soft)}
.rj-single-nav-title{font:400 23px/1.3 var(--serif);transition:color .3s}
.rj-single-nav-item:hover .rj-single-nav-title{color:var(--coral)}

/* rəylər */
.rj-comments-wrap{margin-top:80px}
.rj-comments-heading,.rj-comment-form-box h3,.rj-widget-title,h3[style]{font:300 34px/1.2 var(--serif)!important;margin:0 0 28px!important}
.rj-comments-count{font-size:18px;color:var(--coral);margin-left:8px}
.rj-comment-item{display:flex;gap:18px;padding:24px 0;border-bottom:1px solid var(--line)}
.rj-comment-avatar img{width:44px;height:44px;border-radius:50%;object-fit:cover}
.rj-comment-body{flex:1;min-width:0}
.rj-comment-author{font-weight:500;margin-right:12px}
.rj-comment-date{font-size:12px;color:var(--soft)}
.rj-comment-children{margin-left:48px}
.rj-reply-toggle{cursor:pointer;color:var(--coral);font-size:13px}
.rj-comment-form-box{margin-top:64px}
.rj-form-row{display:grid;grid-template-columns:1fr 1fr;gap:28px}
.rj-form-group{margin-bottom:24px}
.rj-form-label{font-size:12px;color:var(--soft)}
.rj-form-input,.rj-form-textarea,.rj-search-input{width:100%;box-sizing:border-box;background:transparent;border:0;border-bottom:1px solid var(--line);border-radius:0;padding:12px 0;font:inherit;color:var(--ink);outline:0;transition:border-color .3s}
.rj-form-input:focus,.rj-form-textarea:focus,.rj-search-input:focus{border-color:var(--coral)}
.rj-form-textarea{min-height:110px;resize:vertical}
.rj-submit-btn{background:transparent;color:var(--ink);border:1px solid var(--ink);border-radius:999px;padding:12px 36px;font:400 13px 'Inter',sans-serif;cursor:pointer;transition:.3s}
.rj-submit-btn:hover{background:var(--ink);color:#fbf7f3}
.rj-alert{padding:12px 0;border-block:1px solid var(--line);margin-bottom:24px}

/* sidebar aşağıda, üç incə sütun */
.rj-sidebar{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:48px;margin-top:96px;padding-top:56px;border-top:1px solid var(--line)}
.rj-widget-title{font-size:27px!important}
.rj-search-form{display:flex;align-items:center}
.rj-search-btn{background:none;border:0;color:var(--coral);cursor:pointer}
.rj-cat-list,.rj-recent-list{list-style:none;margin:0;padding:0}
.rj-cat-list a{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--line);color:var(--ink);text-decoration:none}
.rj-cat-arrow{width:14px}
.rj-recent-item{display:flex;gap:16px;align-items:center;margin-bottom:20px}
.rj-recent-thumb{width:64px;height:80px;flex-shrink:0;object-fit:cover;border-radius:40px 40px 0 0;background:#eaded2}
.rj-recent-date{display:block;font-size:11px;color:var(--soft)}
.rj-recent-date svg{display:none}
.rj-recent-title{font:400 19px/1.25 var(--serif);color:var(--ink);text-decoration:none}

@media(max-width:900px){.rj-single-hero{margin-inline:0}.rj-single-hero img{height:420px}}
@media(max-width:600px){.rj-form-row,.rj-single-nav{grid-template-columns:1fr}.rj-next{text-align:left}.rj-comment-children{margin-left:16px}.rj-single-hero img{height:340px}}

/* köhnə qutu stillərini sıfırla */
.rj-single-card,.rj-widget{background:none;border:0;border-radius:0;box-shadow:none;padding:0;overflow:visible}
.rj-single-nav-item,.rj-comment-body,.rj-comment-form-box,.rj-cat-list a{background:none;border-width:0;border-radius:0;padding-inline:0}
.rj-cat-list a{border-bottom:1px solid var(--line)}
.rj-comment-body,.rj-comment-form-box{padding:0}
.rj-single-excerpt{border:0;padding:0}
.rj-widget-title::after{display:none}
.rj-sidebar .rj-widget{min-width:0}
</style>
@endpush