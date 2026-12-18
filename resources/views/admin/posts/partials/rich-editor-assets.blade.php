<style>
    .rj-ed { border: 1px solid #d1d5db; border-radius: .5rem; background: #fff; }
    .rj-ed-bar { display: flex; flex-wrap: wrap; align-items: center; gap: 4px; padding: 6px; border-bottom: 1px solid #e5e7eb; background: #f9fafb; border-radius: .5rem .5rem 0 0; position: sticky; top: 0; z-index: 5; }
    .rj-tb { min-width: 30px; height: 30px; padding: 0 6px; border-radius: 6px; font-size: 13px; color: #374151; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: background .15s; }
    .rj-tb:hover { background: #e5e7eb; }
    .rj-tb.on { background: #ede9fe; color: #7c3aed; }
    .rj-tb-sep { display: inline-block; width: 1px; height: 20px; background: #d1d5db; margin: 0 4px; align-self: center; }
    .rj-mode { height: 28px; padding: 0 12px; font-size: 12px; font-weight: 600; border-radius: 6px; color: #6b7280; }
    .rj-mode.on { background: #8b5cf6; color: #fff; }
    .rj-ed-imgbar { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; padding: 6px 10px; font-size: 12px; background: #f5f3ff; border-bottom: 1px solid #ddd6fe; }
    .rj-ed-imgbar button { padding: 2px 8px; border-radius: 6px; background: #fff; border: 1px solid #ddd6fe; }
    .rj-ed-imgbar button:hover { background: #ede9fe; }
    .rj-ed-area { min-height: 360px; max-height: 70vh; overflow: auto; padding: 16px 20px; outline: none; font-size: 15px; line-height: 1.7; color: #111827; }
    .rj-ed-area:empty::before { content: attr(data-placeholder); color: #9ca3af; pointer-events: none; }
    .rj-ed-area h1 { font-size: 2em; font-weight: 700; margin: .6em 0 .4em; line-height: 1.25; }
    .rj-ed-area h2 { font-size: 1.6em; font-weight: 700; margin: .6em 0 .4em; line-height: 1.3; }
    .rj-ed-area h3 { font-size: 1.3em; font-weight: 600; margin: .6em 0 .4em; }
    .rj-ed-area h4 { font-size: 1.1em; font-weight: 600; margin: .6em 0 .4em; }
    .rj-ed-area p { margin: 0 0 .9em; }
    .rj-ed-area ul { list-style: disc; padding-left: 1.6em; margin: 0 0 .9em; }
    .rj-ed-area ol { list-style: decimal; padding-left: 1.6em; margin: 0 0 .9em; }
    .rj-ed-area a { color: #7c3aed; text-decoration: underline; }
    .rj-ed-area blockquote { border-left: 4px solid #8b5cf6; padding: .4em 1em; margin: 0 0 .9em; color: #4b5563; background: #faf5ff; }
    .rj-ed-area pre { background: #0f172a; color: #e2e8f0; padding: 12px 16px; border-radius: 8px; overflow: auto; font-family: ui-monospace, monospace; font-size: 13px; margin: 0 0 .9em; white-space: pre-wrap; }
    .rj-ed-area code { background: #f1f5f9; padding: 1px 5px; border-radius: 4px; font-size: .9em; font-family: ui-monospace, monospace; }
    .rj-ed-area hr { border: 0; border-top: 2px solid #e5e7eb; margin: 1.2em 0; }
    .rj-ed-area img { max-width: 100%; height: auto; cursor: pointer; }
    .rj-ed-area img.rj-img-sel { outline: 3px solid #8b5cf6; outline-offset: 2px; }
    .rj-ed-area table { border-collapse: collapse; width: 100%; margin-bottom: .9em; }
    .rj-ed-area td, .rj-ed-area th { border: 1px solid #cbd5e1; padding: 8px; }
    .rj-ed-code { display: block; width: 100%; border: 0; border-radius: 0; padding: 16px; font-family: ui-monospace, monospace; font-size: 13px; line-height: 1.6; background: #0f172a; color: #e2e8f0; min-height: 360px; resize: vertical; }
    .rj-ed-code:focus { outline: none; box-shadow: none; }
    .rj-ed-foot { display: flex; justify-content: space-between; gap: 12px; padding: 6px 12px; font-size: 11px; color: #6b7280; border-top: 1px solid #e5e7eb; background: #f9fafb; border-radius: 0 0 .5rem .5rem; }
    .rj-ed.rj-ed-full { position: fixed; inset: 0; z-index: 9999; border-radius: 0; display: flex; flex-direction: column; }
    .rj-ed.rj-ed-full .rj-ed-area { max-height: none; flex: 1; }
    .rj-ed.rj-ed-full .rj-ed-code { flex: 1; resize: none; }
</style>

<script>
function rjEditor(tools, i18n) {
    return {
        tools: tools,
        mode: 'visual',
        full: false,
        words: 0,
        chars: 0,
        img: null,
        imgAlt: '',
        st: {},
        block: 'p',
        range: null,
        _h: null,

        boot() {
            try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) {}
            this.$refs.area.innerHTML = this.$refs.code.value;
            this.count();
            this._h = () => this.track();
            document.addEventListener('selectionchange', this._h);
        },

        destroy() {
            if (this._h) document.removeEventListener('selectionchange', this._h);
        },

        esc(s) {
            return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        },

        inArea() {
            const s = window.getSelection();
            return !!(s && s.rangeCount && this.$refs.area.contains(s.anchorNode));
        },

        track() {
            if (this.mode !== 'visual' || !this.inArea()) return;
            this.range = window.getSelection().getRangeAt(0).cloneRange();
            try {
                ['bold', 'italic', 'underline', 'strikeThrough', 'insertUnorderedList', 'insertOrderedList',
                 'justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull'
                ].forEach(c => this.st[c] = document.queryCommandState(c));

                let v = (document.queryCommandValue('formatBlock') || '').toLowerCase().replace(/[<>]/g, '');
                const map = { 'heading 1': 'h1', 'heading 2': 'h2', 'heading 3': 'h3', 'heading 4': 'h4', 'normal': 'p', 'paragraph': 'p', 'preformatted': 'pre' };
                v = map[v] || v;
                this.block = /^(p|h[1-4]|blockquote|pre)$/.test(v) ? v : 'p';
            } catch (e) {}
        },

        focus() {
            const a = this.$refs.area;
            const was = document.activeElement === a;
            if (!was) a.focus({ preventScroll: true });
            if (!was && this.range) {
                const s = window.getSelection();
                s.removeAllRanges();
                s.addRange(this.range);
            }
        },

        exec(cmd, val = null) {
            if (this.mode !== 'visual') return;
            this.focus();
            document.execCommand(cmd, false, val);
            this.sync();
            this.track();
        },

        html(h) {
            this.focus();
            document.execCommand('insertHTML', false, h);
            this.sync();
        },

        run(t) {
            if (t.fn) { this[t.fn](); } else { this.exec(t.c); }
        },

        setBlock(tag) {
            this.exec('formatBlock', '<' + tag + '>');
        },

        quote() { this.setBlock('blockquote'); },

        code() {
            this.focus();
            const t = window.getSelection().toString();
            this.html('<code>' + this.esc(t || 'code') + '</code>');
        },

        link() {
            if (this.mode !== 'visual') return;
            this.focus();
            const url = prompt(i18n.url, 'https://');
            if (!url || /^\s*javascript:/i.test(url)) return;
            const s = window.getSelection();
            if (s && s.isCollapsed) {
                this.html('<a href="' + this.esc(url) + '">' + this.esc(url) + '</a>');
            } else {
                this.exec('createLink', url);
            }
        },

        imgMedia() {
            if (this.mode !== 'visual') return;
            this.focus();
            this.track();
            this.$dispatch('open-media-picker', { value: this.$refs.media, type: 'image' });
        },

        onMedia(e) {
            if (e.detail && e.detail.target === this.$refs.media && e.detail.url) {
                this.insertImg(e.detail.url);
            }
        },

        imgUrl() {
            if (this.mode !== 'visual') return;
            this.focus();
            const url = prompt(i18n.url, 'https://');
            if (!url || /^\s*javascript:/i.test(url)) return;
            this.insertImg(url);
        },

        insertImg(url, alt = '') {
            this.html('<img src="' + this.esc(url) + '" alt="' + this.esc(alt) + '" style="max-width:100%;height:auto;">');
        },

        table() {
            if (this.mode !== 'visual') return;
            this.focus();
            const v = prompt(i18n.rows, '3x3');
            const m = /^(\d{1,2})\s*[x×*,]\s*(\d{1,2})$/i.exec((v || '').trim());
            if (!m) return;
            const r = +m[1], c = +m[2];
            const td = '<td style="border:1px solid #cbd5e1;padding:8px;">&nbsp;</td>';
            let h = '<table style="border-collapse:collapse;width:100%;"><tbody>';
            for (let i = 0; i < r; i++) h += '<tr>' + td.repeat(c) + '</tr>';
            h += '</tbody></table><p><br></p>';
            this.html(h);
        },

        areaClick(e) {
            if (e.target && e.target.tagName === 'IMG') {
                this.unpick();
                this.img = e.target;
                this.img.classList.add('rj-img-sel');
                this.imgAlt = this.img.getAttribute('alt') || '';
            } else {
                this.unpick();
            }
        },

        unpick() {
            if (this.img) this.img.classList.remove('rj-img-sel');
            this.img = null;
        },

        imgWidth(p) {
            if (!this.img) return;
            this.img.style.width = p ? p + '%' : '';
            this.img.style.height = 'auto';
            this.sync();
        },

        imgAlign(a) {
            if (!this.img) return;
            const s = this.img.style;
            s.float = ''; s.display = ''; s.margin = '';
            if (a === 'left') { s.float = 'left'; s.margin = '0 1rem 1rem 0'; }
            if (a === 'right') { s.float = 'right'; s.margin = '0 0 1rem 1rem'; }
            if (a === 'center') { s.display = 'block'; s.margin = '0 auto'; }
            this.sync();
        },

        imgAltChange() {
            if (!this.img) return;
            this.img.setAttribute('alt', this.imgAlt);
            this.sync();
        },

        imgDel() {
            if (!this.img) return;
            this.img.remove();
            this.img = null;
            this.sync();
        },

        paste(e) {
            const html = e.clipboardData ? e.clipboardData.getData('text/html') : '';
            if (!html) return;
            e.preventDefault();
            const d = new DOMParser().parseFromString(html, 'text/html');
            d.querySelectorAll('script,style,meta,link,title,noscript').forEach(n => n.remove());
            d.body.querySelectorAll('*').forEach(el => {
                Array.from(el.attributes).forEach(a => {
                    const n = a.name.toLowerCase();
                    if (n.startsWith('on') || n === 'style' || n === 'class' || n === 'id') {
                        el.removeAttribute(a.name);
                    } else if ((n === 'href' || n === 'src') && /^\s*javascript:/i.test(a.value)) {
                        el.removeAttribute(a.name);
                    }
                });
            });
            document.execCommand('insertHTML', false, d.body.innerHTML);
            this.sync();
        },

        sync() {
            const a = this.$refs.area;
            let h = a.innerHTML.replace(/ class="rj-img-sel"/g, '').replace(/ ?rj-img-sel/g, '');
            if (!a.textContent.trim() && !a.querySelector('img,table,hr,iframe,video')) h = '';
            this.$refs.code.value = h;
            this.count();
        },

        count() {
            const t = this.$refs.code.value.replace(/<[^>]*>/g, ' ').replace(/&nbsp;/g, ' ').trim();
            this.words = t ? t.split(/\s+/).length : 0;
            this.chars = t.length;
        },

        setMode(m) {
            if (m === this.mode) return;
            if (m === 'html') {
                this.sync();
                this.unpick();
            } else {
                this.$refs.area.innerHTML = this.$refs.code.value;
                this.sync();
            }
            this.mode = m;
        },
    };
}
</script>