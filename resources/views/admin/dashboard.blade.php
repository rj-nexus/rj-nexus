@extends('admin.layouts.app')

@section('title', 'RJ AI v2')

@section('content')
@php
    $statsData = collect(['posts', 'pages', 'users', 'comments', 'media'])
        ->mapWithKeys(fn ($k) => [$k => (int) ($stats[$k] ?? 0)])->all();
    $quick = [
        ['key' => 'posts', 'icon' => '📝', 'label' => __('Posts'), 'q' => __('How many posts do I have?')],
        ['key' => 'pages', 'icon' => '📄', 'label' => __('Pages'), 'q' => __('How many pages do I have?')],
        ['key' => 'users', 'icon' => '👥', 'label' => __('Users'), 'q' => __('How many users are there?')],
        ['key' => 'comments', 'icon' => '💬', 'label' => __('Comments'), 'q' => __('How many comments do I have?')],
        ['key' => 'media', 'icon' => '🖼️', 'label' => __('Media'), 'q' => __('How many media files do I have?')],
        ['key' => 'overview', 'icon' => '📊', 'label' => __('Site Overview'), 'q' => __('Give me an overview of my site.')],
    ];
    $models = !empty($aiModels) ? $aiModels : [['id' => 'free', 'name' => 'Free'], ['id' => 'openrouter', 'name' => 'OpenRouter']];
    $T = [
        'error' => __('An error occurred.'), 'network' => __('Network error. Check your connection.'),
        'ready' => __('The document is ready in the canvas.'), 'saved' => __('Draft post created.'),
        'seoDone' => __('Generate SEO'), 'copied' => __('Copied'), 'empty' => __('Content is empty.'),
    ];
@endphp

<style>
[x-cloak]{display:none!important}
.ai{--bg:#fff;--soft:#f3f6f4;--line:#e5e9e7;--ink:#0f172a;--mute:#64748b;--go:#16a34a;--tint:#e8f8ee;position:relative;display:flex;height:calc(100dvh - 8rem);min-height:500px;overflow:hidden;border:1px solid var(--line);border-radius:24px;background:var(--bg);color:var(--ink)}
html.dark .ai{--bg:#0f1412;--soft:#1a211e;--line:#29332e;--ink:#e8efeb;--mute:#93a29a;--tint:#143222}
.ai button{font:inherit;cursor:pointer;color:inherit;border:0;background:none}
.ai button:disabled{opacity:.45;cursor:not-allowed}
.ai :focus-visible{outline:2px solid var(--go);outline-offset:2px}
.ai svg{width:18px;height:18px;flex-shrink:0;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.ai-chat{flex:1;display:flex;flex-direction:column;min-width:0;background:radial-gradient(70% 45% at 50% 108%,#22c55e1c,transparent),radial-gradient(40% 35% at 85% 100%,#0ea5e91a,transparent)}
.ai.split .ai-chat{flex:0 0 40%}
.ai-top{display:flex;align-items:center;gap:10px;padding:12px 18px}
.ai-top h2{margin:0;font-size:16px;font-weight:700;white-space:nowrap}
.ai-v{padding:1px 8px;border-radius:99px;background:var(--tint);color:var(--go);font-size:11px;font-weight:800}
.ai .ai-new{display:flex;align-items:center;gap:6px;margin-inline-start:auto;padding:7px 12px;border-radius:99px;background:var(--soft);font-size:13px;font-weight:600}
.ai-orb{display:inline-block;flex-shrink:0;width:28px;height:28px;border-radius:50%;background:radial-gradient(circle at 35% 30%,#ffffffd0,#fff0 45%),conic-gradient(from 40deg,#16a34a,#22d3ee,#3b82f6,#8b5cf6,#16a34a);box-shadow:0 0 18px #22c55e66}
.ai-orb.busy{animation:ai-spin 1s linear infinite}
.ai-orb.big{width:72px;height:72px;margin-bottom:16px;animation:ai-breathe 4s ease-in-out infinite}
.ai-body{flex:1;min-height:0;overflow-y:auto;padding:10px 18px}
.ai-wrap{max-width:760px;margin:0 auto}
.ai-hello{display:flex;flex-direction:column;align-items:center;text-align:center}
.ai-hello h3{margin:0 0 22px;font-size:clamp(24px,3.4vw,36px);font-weight:700;letter-spacing:-.02em;background:linear-gradient(90deg,#16a34a,#0ea5e9,#8b5cf6);-webkit-background-clip:text;background-clip:text;color:transparent}
.ai-chat.empty{justify-content:center}
.ai-chat.empty .ai-top{margin-bottom:auto}
.ai-chat.empty .ai-body{flex:0 1 auto}
.ai-chips{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;max-width:760px;margin:16px auto 0}
.ai .ai-chips button{display:flex;gap:7px;padding:9px 14px;border:1px solid var(--line);border-radius:99px;background:var(--bg);font-size:13px;transition:.2s}
.ai .ai-chips button:hover{border-color:var(--go);background:var(--tint);transform:translateY(-2px)}
.ai-chat.empty .ai-foot{margin-bottom:auto}
.ai-msg{display:flex;gap:12px;margin-bottom:24px;animation:ai-in .3s ease both}
.ai-msg.user{justify-content:flex-end}
.ai-col{min-width:0;flex:1}
.ai-bub{line-height:1.7;overflow-wrap:anywhere}
.ai-msg.user .ai-col{flex:0 1 auto;max-width:80%}
.ai-msg.user .ai-bub{padding:11px 18px;border-radius:22px 22px 6px 22px;background:var(--tint);white-space:pre-wrap}
.ai-bub p{margin:0 0 10px}
.ai-bub ul,.ai-md ul{list-style:disc;padding-left:22px}
.ai-bub ol{list-style:decimal;padding-left:22px}
.ai-bub pre,.ai-md pre{overflow:auto;padding:12px;border-radius:12px;background:#0f172a;color:#e2e8f0;font-size:13px}
.ai .ai-doc{display:flex;align-items:center;gap:12px;width:100%;max-width:400px;margin-top:8px;padding:14px;border:1px solid var(--line);border-radius:16px;background:var(--soft);text-align:start}
.ai .ai-doc:hover{border-color:var(--go)}
.ai-act{display:flex;flex-wrap:wrap;align-items:center;gap:2px;margin-top:6px;color:var(--mute);font-size:11.5px}
.ai .ai-ic{display:inline-grid;place-items:center;flex-shrink:0;width:34px;height:34px;border-radius:50%}
.ai .ai-ic:hover{background:var(--soft)}
.ai-think{display:flex;gap:12px;align-items:center;font-weight:600;color:var(--go);animation:ai-pulse 1.4s ease-in-out infinite}
.ai-foot{padding:8px 18px 12px}
.ai-box{position:relative;max-width:760px;margin:0 auto;padding:10px 12px;border:1px solid var(--line);border-radius:28px;background:var(--soft);transition:.2s}
.ai-box:focus-within{border-color:var(--go);box-shadow:0 8px 30px -12px #16a34a80}
.ai-box textarea{display:block;width:100%;max-height:140px;padding:6px 8px;border:0;outline:0;box-shadow:none;background:none;color:inherit;resize:none;font:inherit;font-size:16px}
.ai-tools{display:flex;align-items:center;gap:6px}
.ai .ai-pick{display:flex;align-items:center;gap:6px;margin-inline-start:auto;padding:8px 14px;border-radius:99px;background:var(--bg);font-size:13px;font-weight:600}
.ai-menu{position:absolute;bottom:calc(100% + 8px);z-index:20;width:280px;max-width:100%;max-height:300px;overflow-y:auto;padding:8px;border:1px solid var(--line);border-radius:20px;background:var(--bg);box-shadow:0 18px 50px -15px #0006;animation:ai-in .18s ease both}
.ai .ai-menu button{display:flex;align-items:center;gap:12px;width:100%;padding:10px 12px;border-radius:12px;text-align:start;font-size:14px}
.ai .ai-menu button:hover{background:var(--soft)}
.ai-menu small{display:block;color:var(--mute);font-size:12px}
.ai .ai-send{display:grid;place-items:center;width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#16a34a,#0ea5e9);color:#fff}
.ai-note{margin:8px 0 0;text-align:center;color:var(--mute);font-size:11px}
.ai-canvas{flex:1;display:flex;flex-direction:column;min-width:0;margin:10px;overflow:hidden;border:1px solid var(--line);border-radius:18px;background:var(--bg);box-shadow:0 12px 40px -20px #0005;animation:ai-slide .35s cubic-bezier(.22,1,.36,1) both}
.ai-bar{display:flex;flex-wrap:wrap;align-items:center;gap:6px;padding:10px 12px;border-bottom:1px solid var(--line);background:var(--soft)}
.ai-title{flex:1;min-width:0;border:0;background:none;color:inherit;font-weight:700;font-size:15px}
.ai-seg{display:flex;padding:3px;border-radius:99px;background:var(--bg)}
.ai .ai-seg button{padding:4px 12px;border-radius:99px;font-size:12.5px;font-weight:600}
.ai .ai-seg button.on{background:var(--tint);color:var(--go)}
.ai .ai-btn{padding:7px 14px;border:1px solid var(--line);border-radius:99px;background:var(--bg);font-size:12.5px;font-weight:600;text-decoration:none;color:var(--ink)}
.ai .ai-btn.main{border-color:var(--go);background:var(--go);color:#fff}
.ai-pane{flex:1;min-height:0;overflow:auto;padding:28px;border:0;background:none;color:inherit;line-height:1.8}
textarea.ai-pane{resize:none;outline:0;font-family:ui-monospace,monospace;font-size:13.5px}
.ai-md h1{margin:0 0 14px;font-size:28px;font-weight:800;line-height:1.25}
.ai-md h2{margin:22px 0 8px;font-size:20px;font-weight:700}
.ai-md h3{margin:16px 0 6px;font-size:16px;font-weight:700}
.ai-md p{margin:0 0 12px}
.ai-seo{display:grid;gap:8px;max-height:40%;overflow:auto;padding:12px;border-top:1px solid var(--line);font-size:12px}
.ai-seo input,.ai-seo textarea{width:100%;padding:7px 10px;border:1px solid var(--line);border-radius:10px;background:var(--soft);color:inherit}
.ai-toast{position:fixed;bottom:90px;left:50%;transform:translateX(-50%);z-index:100;padding:10px 18px;border-radius:99px;background:#0f172a;color:#fff;font-size:13px}
@keyframes ai-spin{to{transform:rotate(360deg)}}
@keyframes ai-breathe{50%{transform:scale(1.08);box-shadow:0 0 40px #22c55e88}}
@keyframes ai-pulse{50%{opacity:.45}}
@keyframes ai-in{from{opacity:0;transform:translateY(8px)}}
@keyframes ai-slide{from{opacity:0;transform:translateX(30px)}}
@media (max-width:1023px){.ai.split .ai-chat{display:none}}
@media (max-width:640px){
html:has(.ai),html:has(.ai) body{overflow:hidden;overscroll-behavior:none}
.ai{position:fixed;z-index:30;top:4rem;left:0;right:0;height:calc(var(--vh,100dvh) - 8rem - env(safe-area-inset-bottom,0px));min-height:0;border:0;border-radius:0}
.ai.kb{z-index:60;height:calc(var(--vh,100dvh) - 4rem)}
.ai.split{z-index:70;top:0;height:var(--vh,100dvh)}
.ai-top{min-height:46px;padding:6px 12px}
.ai-top h2,.ai-top>.ai-orb{display:none}
.ai-body{padding:4px 12px;overscroll-behavior:contain}
.ai-chat.empty .ai-top{margin-bottom:0}
.ai-chat.empty .ai-body{flex:1;display:flex;flex-direction:column}
.ai-chat.empty .ai-wrap{width:100%;margin:auto 0}
.ai-chat.empty .ai-foot{margin-bottom:0}
.ai-orb.big{width:52px;height:52px;margin-bottom:10px}
.ai-hello h3{margin-bottom:14px;font-size:21px}
.ai-chips{display:grid;grid-template-columns:1fr 1fr;width:100%;margin:0}
.ai .ai-chips button{align-items:center;padding:11px 12px;border-radius:14px;text-align:start}
.ai-chips b{margin-inline-start:auto}
.ai-msg{gap:8px;margin-bottom:16px}
.ai-msg>.ai-orb{width:22px;height:22px}
.ai-msg.user .ai-col{max-width:88%}
.ai-foot{padding:6px 8px 8px}
.ai-box{display:grid;grid-template-columns:auto minmax(0,1fr) auto;grid-template-areas:"pick pick pick" "plus text send";align-items:end;column-gap:4px;padding:6px;border-radius:24px}
.ai-tools{display:contents}
.ai-box textarea{grid-area:text;padding:7px 4px;line-height:1.5}
.ai-tools>.ai-ic{grid-area:plus;width:38px;height:38px}
.ai .ai-pick{grid-area:pick;justify-self:start;margin:0 0 4px;padding:5px 12px;font-size:12px}
.ai-tools>.ai-send{grid-area:send;width:38px;height:38px}
.ai-menu{width:100%;max-height:45vh}
.ai-note{display:none}
.ai-canvas{margin:0;border:0;border-radius:0}
.ai-bar{padding:calc(8px + env(safe-area-inset-top,0px)) 10px 8px}
.ai-title{flex:1 1 100%;padding:4px}
.ai .ai-btn{padding:6px 11px}
.ai-pane{padding:16px}
.ai-seo{padding-bottom:calc(12px + env(safe-area-inset-bottom,0px))}
}
@media (prefers-reduced-motion:reduce){.ai *{animation:none!important;transition:none!important}}
/* v2 yazı qutusu */
@property --ai-a{syntax:'<angle>';inherits:false;initial-value:0deg}
.ai .ai-box textarea,.ai .ai-box textarea:focus,.ai .ai-box textarea:focus-visible{outline:0!important;border:0!important;box-shadow:none!important;background:transparent!important;--tw-ring-shadow:0 0 #0000;caret-color:var(--go)}
.ai .ai-box{border:2px solid transparent;background:linear-gradient(var(--bg),var(--bg)) padding-box,linear-gradient(var(--line),var(--line)) border-box;box-shadow:0 10px 30px -18px #0f172a55;transition:box-shadow .3s,transform .3s}
.ai .ai-box:focus-within{background:linear-gradient(var(--bg),var(--bg)) padding-box,conic-gradient(from var(--ai-a),#16a34a,#22d3ee,#3b82f6,#8b5cf6,#16a34a) border-box;box-shadow:-10px 12px 34px -16px #22c55e99,10px 12px 34px -16px #8b5cf699;transform:translateY(-2px);animation:ai-ring 5s linear infinite}
.ai .ai-pick{background:var(--soft)}
.ai .ai-tools>.ai-ic{background:var(--soft);transition:transform .25s}
.ai .ai-tools>.ai-ic[aria-expanded="true"]{transform:rotate(45deg)}
.ai .ai-send{border-radius:14px;transition:transform .2s,border-radius .2s}
.ai .ai-send:not(:disabled):hover{transform:scale(1.07);border-radius:50%}
.ai .ai-send:disabled{background:var(--soft);color:var(--mute);opacity:1}
@keyframes ai-ring{to{--ai-a:360deg}}
</style>

<script>
window.aiChat = function (stats, T, quick, models, fallback) {
    const esc = (s) => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    const post = async (url, body) => {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify(body),
        });
        return res.json();
    };
    return {
        stats, T, quick, models, model: fallback,
        messages: [], input: '', loading: false, typing: false, halt: false, uid: 0,
        menu: '', kb: false, open: false, doc: null,
        prompts: @js([__('Write a blog post'), __('Write a page'), __('Make an SEO plan')]), view: 'preview', saving: false, seoBusy: false, toast: '',

        init() {
            const vv = window.visualViewport;
            if (vv) {
                const root = this.$el;
                const fit = () => {
                    root.style.setProperty('--vh', vv.height + 'px');
                    this.kb = window.innerHeight - vv.height > 120;
                    if (this.kb && matchMedia('(max-width: 640px)').matches) window.scrollTo(0, 0);
                };
                vv.addEventListener('resize', fit);
                fit();
            }
            let saved = null;
            try { saved = localStorage.getItem('rjai_model'); } catch (e) {}
            const ok = (id) => this.models.some((m) => m.id === id);
            this.model = ok(saved) ? saved : (ok(this.model) ? this.model : this.models[0].id);
            this.$watch('model', (v) => { try { localStorage.setItem('rjai_model', v); } catch (e) {} });
        },
        get busy() { return this.loading || this.typing; },
        notify(text) {
            this.toast = text;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => { this.toast = ''; }, 3000);
        },
        local(text) {
            const t = text.toLowerCase();
            const exact = this.quick.find((x) => x.q.toLowerCase() === t);
            if (!exact) return null;
            const line = (x) => x.icon + ' ' + esc(x.label) + ': <strong>' + this.stats[x.key] + '</strong>';
            return exact.key === 'overview' ? this.quick.filter((x) => x.key !== 'overview').map(line).join('<br>') : line(exact);
        },
        async send(override) {
            const text = (override || this.input).trim();
            if (!text || this.busy) return;
            const current = this.open && this.doc ? { title: this.doc.title, content: this.doc.content } : null;
            this.messages.push({ id: ++this.uid, role: 'user', html: esc(text) });
            this.input = '';
            this.$refs.field.style.height = 'auto';
            this.loading = true;
            this.scroll();
            let html = this.local(text), data = {};
            if (html === null) {
                try {
                    data = await post(@js(route('admin.ask-ai')), { question: text, model: this.model, canvas: current });
                    html = data.answer || data.message || this.T.error;
                } catch (e) {
                    html = this.T.network;
                }
            }
            const isDoc = data.success && data.mode === 'canvas' && data.raw_md;
            this.messages.push({
                id: ++this.uid, role: 'ai', q: text, html: '', doc: null,
                raw: data.success ? (data.raw_md || '') : '', title: data.title || '',
                model: data.model_name || '', sources: data.sources || [],
            });
            const msg = this.messages[this.messages.length - 1];
            this.loading = false;
            if (isDoc) {
                msg.html = esc(this.T.ready);
                this.openDoc(msg);
            } else {
                await this.type(msg, String(html));
            }
            this.scroll();
        },
        async type(msg, html) {
            this.typing = true;
            this.halt = false;
            // Teqləri və entity-ləri bölmədən hissə-hissə yaz
            const parts = html.match(/<[^>]*>|&#?\w+;|[^<&]{1,6}|[<&]/g) || [];
            for (const part of parts) {
                if (this.halt) break;
                msg.html += part;
                if (part[0] !== '<') {
                    this.scroll();
                    await new Promise((r) => setTimeout(r, 14));
                }
            }
            msg.html = html;
            this.typing = false;
        },
        scroll() {
            this.$nextTick(() => { const el = this.$refs.list; if (el) el.scrollTop = el.scrollHeight; });
        },
        openDoc(msg) {
            if (!msg.doc) {
                msg.doc = { title: msg.title, content: msg.raw, seo: null, postId: null, editUrl: null };
            }
            this.doc = msg.doc;
            this.view = 'preview';
            this.open = true;
        },
        reset() {
            if (this.busy) return;
            this.open = false;
            this.doc = null;
            this.messages = [];
        },
        retry(i) {
            const q = this.messages[i].q;
            if (this.messages[i].doc === this.doc) this.open = false;
            this.messages.splice(i - 1, 2);
            this.send(q);
        },
        download() {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([this.doc.content], { type: 'text/markdown' }));
            a.download = (this.doc.title || 'rj-ai') + '.md';
            a.click();
            setTimeout(() => URL.revokeObjectURL(a.href), 1000);
        },
        async copy(text) {
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const a = document.createElement('textarea');
                    a.value = text;
                    document.body.appendChild(a);
                    a.select();
                    const ok = document.execCommand('copy');
                    a.remove();
                    if (!ok) throw new Error('copy');
                }
                this.notify(this.T.copied);
            } catch (e) {
                this.notify(this.T.error);
            }
        },
        plain(html) {
            return new DOMParser().parseFromString(html.replace(/<br\s*\/?>/g, '\n'), 'text/html').body.textContent;
        },
        md(src) {
            const inline = (t) => t.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                .replace(/`([^`]+)`/g, '<code>$1</code>')
                .replace(/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>');
            let code = false;
            return esc(src).split('\n').map((l) => {
                if (l.startsWith('```')) { code = !code; return code ? '<pre>' : '</pre>'; }
                if (code) return l + '\n';
                const h = l.match(/^(#{1,3}) (.*)/);
                if (h) return '<h' + h[1].length + '>' + inline(h[2]) + '</h' + h[1].length + '>';
                if (/^[-*] /.test(l)) return '<ul><li>' + inline(l.slice(2)) + '</li></ul>';
                return l.trim() ? '<p>' + inline(l) + '</p>' : '';
            }).join('').replace(/<\/ul><ul>/g, '');
        },
        async save() {
            const d = this.doc;
            if (!d.content.trim()) return this.notify(this.T.empty);
            this.saving = true;
            try {
                const r = await post(@js(route('admin.ai-chat.save-draft')), { title: d.title, content: d.content, seo_title: '', seo_description: '', focus_keyword: '', ...(d.seo || {}) });
                if (r.success) {
                    d.postId = r.post_id;
                    d.editUrl = r.edit_url;
                }
                this.notify(r.success ? this.T.saved : (r.message || this.T.error));
            } catch (e) {
                this.notify(this.T.network);
            }
            this.saving = false;
        },
        async seo() {
            const d = this.doc;
            if (!d.content.trim()) return this.notify(this.T.empty);
            this.seoBusy = true;
            try {
                const r = await post(@js(route('admin.ai-chat.generate-seo')), { title: d.title, content: d.content, locale: @js(config('app.locale')) });
                if (r.success) {
                    d.seo = { seo_title: r.seo_title || '', seo_description: r.seo_description || '', focus_keyword: r.focus_keyword || '' };
                }
                this.notify(r.success ? this.T.seoDone + ' ✓' : (r.message || this.T.error));
            } catch (e) {
                this.notify(this.T.network);
            }
            this.seoBusy = false;
        },
    };
};
</script>

<div class="ai" :class="{ split: open, kb: kb }" x-data="aiChat(@js($statsData), @js($T), @js($quick), @js($models), @js($aiDefault ?? 'free'))" @keydown.escape.window="menu = ''">
    <section class="ai-chat" :class="!messages.length && !loading && 'empty'">
        <header class="ai-top">
            <span class="ai-orb" :class="busy && 'busy'"></span>
            <h2>RJ AI Assistant</h2><span class="ai-v">v2</span>
            <button type="button" class="ai-new" x-show="messages.length" x-cloak :disabled="busy" @click="reset()"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>{{ __('New chat') }}</button>
        </header>

        <div class="ai-body" x-ref="list">
            <div class="ai-wrap">
                <div class="ai-hello" x-show="!messages.length && !loading">
                    <span class="ai-orb big"></span>
                    <h3>{{ __('How can I help you today?') }}</h3>
            <div class="ai-chips">
                <template x-for="c in quick" :key="c.key">
                    <button type="button" @click="send(c.q)"><span x-text="c.icon"></span><span x-text="c.label"></span><b x-text="stats[c.key] ?? ''"></b></button>
                </template>
            </div>
                </div>
                <template x-for="(msg, i) in messages" :key="msg.id">
                    <div class="ai-msg" :class="msg.role">
                        <template x-if="msg.role === 'ai'"><span class="ai-orb"></span></template>
                        <div class="ai-col">
                            <div class="ai-bub" x-html="msg.html"></div>
                            <template x-if="msg.doc">
                                <button type="button" class="ai-doc" @click="openDoc(msg)"><svg viewBox="0 0 24 24"><path d="M14 3H6v18h12V7zM14 3v4h4M9 13h6M9 17h6"/></svg><b x-text="msg.doc.title || @js(__('Title'))"></b></button>
                            </template>
                            <div class="ai-act" x-show="msg.role === 'ai'">
                                <button type="button" class="ai-ic" title="{{ __('Copy') }}" @click="copy(msg.doc ? msg.doc.content : plain(msg.html))"><svg viewBox="0 0 24 24"><path d="M9 9h11v11H9zM5 15H4V4h11v1"/></svg></button>
                                <button type="button" class="ai-ic" title="{{ __('Regenerate') }}" x-show="i === messages.length - 1" :disabled="busy" @click="retry(i)"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 11-3-6.7M21 4v5h-5"/></svg></button>
                                <button type="button" class="ai-ic" title="{{ __('Expand') }}" x-show="!msg.doc && msg.raw && msg.raw.length > 100" @click="openDoc(msg)"><svg viewBox="0 0 24 24"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></button>
                                <span x-show="msg.model" x-text="msg.model"></span>
                                <span x-show="msg.sources && msg.sources.length" x-text="@js(__('Sources')) + ': ' + (msg.sources || []).slice(0, 4).join(', ')"></span>
                            </div>
                        </div>
                    </div>
                </template>
                <div class="ai-think" x-show="loading" x-cloak role="status"><span class="ai-orb busy"></span>{{ __('Thinking...') }}</div>
            </div>
        </div>

        <div class="ai-foot">
            <div class="ai-box" @click.outside="menu = ''">
                <div class="ai-menu" x-show="menu === 'plus'" x-cloak style="left:0">
                    <template x-for="p in prompts" :key="p">
                        <button type="button" x-text="p" @click="input = p + ': '; menu = ''; $refs.field.focus()"></button>
                    </template>
                </div>
                <div class="ai-menu" x-show="menu === 'model'" x-cloak style="right:0">
                    <template x-for="m in models" :key="m.id">
                        <button type="button" :aria-pressed="model === m.id" @click="model = m.id; menu = ''">
                            <span style="width:16px;color:var(--go)" x-text="model === m.id ? '✓' : ''"></span>
                            <span><span x-text="m.name"></span><small x-text="m.description || (String(m.id).includes('free') ? @js(__('Free')) : 'OpenRouter')"></small></span>
                        </button>
                    </template>
                </div>
                <textarea x-ref="field" x-model="input" rows="1" placeholder="{{ __('Ask anything...') }}"
                    @input="$el.style.height = 'auto'; $el.style.height = Math.min($el.scrollHeight, 140) + 'px'"
                    @keydown.enter="if (!$event.shiftKey && !$event.isComposing && !matchMedia('(pointer: coarse)').matches) { $event.preventDefault(); send(); }"></textarea>
                <div class="ai-tools">
                    <button type="button" class="ai-ic" aria-label="{{ __('Suggestions') }}" :aria-expanded="menu === 'plus'" @click="menu = menu === 'plus' ? '' : 'plus'"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></button>
                    <button type="button" class="ai-pick" :disabled="busy" :aria-expanded="menu === 'model'" @click="menu = menu === 'model' ? '' : 'model'"><span x-text="(models.find(m => m.id === model) || {}).name"></span><svg viewBox="0 0 24 24"><path d="M6 15l6-6 6 6"/></svg></button>
                    <button type="button" class="ai-send" aria-label="{{ __('Send') }}" x-show="!typing" :disabled="loading || !input.trim()" @click="send()"><svg viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>
                    <button type="button" class="ai-send" aria-label="{{ __('Stop') }}" x-show="typing" x-cloak @click="halt = true">■</button>
                </div>
            </div>
            <p class="ai-note" x-show="messages.length">{{ __('AI can make mistakes. Check important info.') }}</p>
        </div>
    </section>

    <template x-if="open && doc">
        <section class="ai-canvas">
            <header class="ai-bar">
                <input class="ai-title" x-model="doc.title" placeholder="{{ __('Title') }}">
                <div class="ai-seg">
                    <button type="button" :class="view === 'preview' && 'on'" @click="view = 'preview'">{{ __('Preview') }}</button>
                    <button type="button" :class="view === 'edit' && 'on'" @click="view = 'edit'">{{ __('Edit') }}</button>
                </div>
                <button type="button" class="ai-btn" @click="copy(doc.content)">{{ __('Copy') }}</button>
                <button type="button" class="ai-btn" @click="download()">{{ __('Download') }}</button>
                <button type="button" class="ai-btn" :disabled="seoBusy" @click="seo()">{{ __('Generate SEO') }}</button>
                <button type="button" class="ai-btn main" :disabled="saving || !!doc.postId" @click="save()">{{ __('Save as Draft') }}</button>
                <template x-if="doc.editUrl"><a class="ai-btn" :href="doc.editUrl" target="_blank">{{ __('Open post') }}</a></template>
                <button type="button" class="ai-btn" @click="open = false" aria-label="{{ __('Back') }}">✕</button>
            </header>
            <div class="ai-pane ai-md" x-show="view === 'preview'" x-html="md(doc.content)"></div>
            <textarea class="ai-pane" x-show="view === 'edit'" x-model="doc.content" spellcheck="false"></textarea>
            <template x-if="doc.seo">
                <div class="ai-seo">
                    <label>{{ __('SEO Title') }}<input x-model="doc.seo.seo_title"></label>
                    <label>{{ __('Focus Keyword') }}<input x-model="doc.seo.focus_keyword"></label>
                    <label>{{ __('SEO Description') }}<textarea rows="3" x-model="doc.seo.seo_description"></textarea></label>
                </div>
            </template>
        </section>
    </template>

    <div class="ai-toast" x-show="toast" x-cloak x-text="toast" role="status"></div>
</div>
@endsection