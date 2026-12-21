<template x-if="field.type === 'text' || field.type === 'rich_text'">
    <div class="rj-quill" x-data="{
        m: null,

        init() {
            this.m = this.mode();
        },

        isPlainOnly() {
            return field.rich === false || field.plain_only === true || /(^|_)(url|link|href|src|target|slug|anchor|class|id|email|phone)($|_)/i.test(field.name || '');
        },

        inlineOnly() {
            return field.type === 'text' || field.inline === true;
        },

        looksLikeHtml(v) {
            return /<(p|h[1-6]|strong|em|u|s|a|ul|ol|li|br|span|div|img|b|i)(\s|>|\/)/i.test(String(v || ''));
        },

        mode() {
            if (this.isPlainOnly()) return 'plain';
            const saved = currentSettings['_mode_' + field.name];
            if (saved === 'plain' || saved === 'rich') return saved;
            if (field.type === 'rich_text') return 'rich';
            return this.looksLikeHtml(fieldValue(field)) ? 'rich' : 'plain';
        },

        toPlain(v) {
            const s = String(v || '');
            if (!this.looksLikeHtml(s)) return s;
            const d = document.createElement('div');
            d.innerHTML = s.replace(/<br\s*\/?>/gi, '\n').replace(/<\/(p|h[1-6]|li|div)>/gi, '\n');
            return (d.textContent || '').replace(/\n{3,}/g, '\n\n').trim();
        },

        normalize(html) {
            if (html === '<p><br></p>') return '';
            if (!this.inlineOnly()) return html;
            return html.replace(/<\/p><p>/g, '<br>').replace(/^<p>/, '').replace(/<\/p>$/, '');
        },

        setMode(next) {
            if (next === this.m || this.isPlainOnly()) return;
            if (next === 'plain') {
                updateSetting(field.name, this.toPlain(fieldValue(field)));
            }
            this.m = next;
            updateSetting('_mode_' + field.name, next);
        },

        editor() {
            return this.$refs.quillEditor ? this.$refs.quillEditor._rjq : null;
        },

        loadQuill() {
            if (window.Quill) return Promise.resolve();
            if (window.__rjQuillPromise) return window.__rjQuillPromise;

            window.__rjQuillPromise = new Promise((resolve, reject) => {
                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.href = 'https://cdn.quilljs.com/1.3.6/quill.snow.css';
                document.head.appendChild(link);

                const script = document.createElement('script');
                script.src = 'https://cdn.quilljs.com/1.3.6/quill.js';
                script.onload = resolve;
                script.onerror = reject;
                document.head.appendChild(script);
            });

            return window.__rjQuillPromise;
        },

        initEditor() {
            this.loadQuill().then(() => this.$nextTick(() => this.setupQuill()));
        },

        fill(quill, v) {
            if (this.looksLikeHtml(v)) {
                quill.setContents(quill.clipboard.convert(v), 'silent');
            } else {
                quill.setText(v, 'silent');
            }
        },

        setupQuill() {
            const host = this.$refs.quillEditor;
            if (!host || host._rjq) return;

            const toolbar = this.inlineOnly()
                ? [
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    ['link'],
                    ['clean']
                ]
                : [
                    [{ 'header': [1, 2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    [{ 'align': [] }],
                    ['link', 'image', 'video'],
                    ['clean']
                ];

            const quill = new Quill(host, {
                theme: 'snow',
                bounds: host,
                placeholder: field.placeholder || '',
                modules: { toolbar: toolbar }
            });

            host._rjq = quill;

            const initial = fieldValue(field) || '';
            if (initial) this.fill(quill, initial);

            quill.on('text-change', () => {
                updateSetting(field.name, this.normalize(quill.root.innerHTML));
            });
        },

        syncEditor() {
            const next = fieldValue(field) || '';
            if (this.m !== 'rich') return;

            const quill = this.editor();
            if (!quill) return;

            const current = this.normalize(quill.root.innerHTML);

            if (next !== current) {
                this.fill(quill, next);
            }
        }
    }"
    x-effect="syncEditor()">

        <style>
            .rj-quill .rj-modebar {
                display: flex;
                gap: 4px;
                padding: 3px;
                margin-bottom: 8px;
                background: #15161a;
                border: 1px solid #383a43;
                border-radius: 8px;
            }
            .rj-quill .rj-modebar button {
                flex: 1;
                padding: 5px 8px;
                font-size: 12px;
                font-weight: 600;
                border: 0;
                border-radius: 6px;
                background: transparent;
                color: #b9bcc8;
                cursor: pointer;
            }
            .rj-quill .rj-modebar button[data-on="true"] {
                background: #8b5cf6;
                color: #ffffff;
            }

            .rj-quill .ql-toolbar.ql-snow {
                position: static;
                display: flex;
                flex-wrap: wrap;
                padding: 8px;
                border-color: var(--line);
                background: var(--bg2);
                border-radius: 8px 8px 0 0;
            }
            .rj-quill .ql-container.ql-snow {
                border-color: var(--line);
                border-radius: 0 0 8px 8px;
                background: #ffffff;
                color: #111827;
                font-family: inherit;
                font-size: 14px;
            }
            .rj-quill .ql-editor {
                height: 100%;
                overflow-y: auto;
                line-height: 1.7;
                font-size: 15px;
            }
            .rj-quill .ql-editor.ql-blank::before {
                color: #9ca3af;
                font-style: normal;
            }
            .rj-quill .ql-snow .ql-stroke { stroke: #e5e7eb; }
            .rj-quill .ql-snow .ql-fill { fill: #e5e7eb; }
            .rj-quill .ql-snow .ql-picker { color: #e5e7eb; }
            .rj-quill .ql-snow .ql-picker-options { background-color: var(--bg2); border-color: var(--line); }
            .rj-quill .ql-snow .ql-picker-item { color: var(--text); }
            .rj-quill .ql-snow .ql-picker-item:hover { color: #a78bfa; }
            .rj-quill .ql-snow.ql-toolbar button:hover .ql-stroke,
            .rj-quill .ql-snow.ql-toolbar button.ql-active .ql-stroke { stroke: #a78bfa; }
            .rj-quill .ql-snow.ql-toolbar button:hover .ql-fill,
            .rj-quill .ql-snow.ql-toolbar button.ql-active .ql-fill { fill: #a78bfa; }

            .rj-quill .ql-snow .ql-tooltip {
                max-width: 100%;
                box-sizing: border-box;
                white-space: normal;
            }
            .rj-quill .ql-snow .ql-tooltip a.ql-preview {
                display: inline-block;
                max-width: 120px;
                overflow: hidden;
                text-overflow: ellipsis;
                vertical-align: middle;
            }
            .rj-quill .ql-snow .ql-tooltip input[type=text] {
                width: 100%;
                box-sizing: border-box;
            }
        </style>

        <div class="rj-modebar" x-show="!isPlainOnly()">
            <button type="button" :data-on="m === 'plain'" @click="setMode('plain')" x-text="t('Plain text')"></button>
            <button type="button" :data-on="m === 'rich'" @click="setMode('rich')" x-text="t('Rich text')"></button>
        </div>

        <template x-if="m === 'plain'">
            <div>
                <template x-if="field.type === 'text' || isPlainOnly()">
                    <input type="text" class="rj-in" :value="fieldValue(field)" :placeholder="field.placeholder || ''" @input="updateSetting(field.name, $event.target.value)">
                </template>
                <template x-if="field.type !== 'text' && !isPlainOnly()">
                    <textarea class="rj-ta" rows="4" :value="fieldValue(field)" :placeholder="field.placeholder || ''" @input="updateSetting(field.name, $event.target.value)"></textarea>
                </template>
            </div>
        </template>

        <template x-if="m === 'rich'">
            <div x-init="initEditor()">
                <div x-ref="quillEditor" :style="'height:' + (inlineOnly() ? '140px' : '260px')"></div>
            </div>
        </template>
    </div>
</template>