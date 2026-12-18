@php
    $reName  = $name ?? 'content';
    $reValue = (string) ($value ?? '');

    $svg = fn (string $d) => '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/></svg>';

    $tools = [
        ['c' => 'undo', 'h' => '↶', 't' => __('Undo')],
        ['c' => 'redo', 'h' => '↷', 't' => __('Redo')],
        ['sep' => true],
        ['c' => 'bold', 'h' => '<b>B</b>', 't' => __('Bold')],
        ['c' => 'italic', 'h' => '<i>I</i>', 't' => __('Italic')],
        ['c' => 'underline', 'h' => '<u>U</u>', 't' => __('Underline')],
        ['c' => 'strikeThrough', 'h' => '<s>S</s>', 't' => __('Strikethrough')],
        ['sep' => true],
        ['c' => 'insertUnorderedList', 'h' => $svg('M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01'), 't' => __('Bullet list')],
        ['c' => 'insertOrderedList', 'h' => '<span class="text-xs font-semibold">1.</span>', 't' => __('Numbered list')],
        ['c' => 'outdent', 'h' => '⇤', 't' => __('Outdent')],
        ['c' => 'indent', 'h' => '⇥', 't' => __('Indent')],
        ['sep' => true],
        ['c' => 'justifyLeft', 'h' => $svg('M3 6h18M3 10h12M3 14h18M3 18h12'), 't' => __('Align left')],
        ['c' => 'justifyCenter', 'h' => $svg('M3 6h18M6 10h12M3 14h18M6 18h12'), 't' => __('Align center')],
        ['c' => 'justifyRight', 'h' => $svg('M3 6h18M9 10h12M3 14h18M9 18h12'), 't' => __('Align right')],
        ['c' => 'justifyFull', 'h' => $svg('M3 6h18M3 10h18M3 14h18M3 18h18'), 't' => __('Justify')],
        ['sep' => true],
        ['fn' => 'quote', 'h' => '<span class="text-base font-bold">”</span>', 't' => __('Quote')],
        ['fn' => 'code', 'h' => '<span class="text-xs font-mono">&lt;/&gt;</span>', 't' => __('Inline code')],
        ['c' => 'insertHorizontalRule', 'h' => '—', 't' => __('Horizontal line')],
        ['sep' => true],
        ['fn' => 'link', 'h' => $svg('M10 14a5 5 0 007 0l3-3a5 5 0 00-7-7l-1 1M14 10a5 5 0 00-7 0l-3 3a5 5 0 007 7l1-1'), 't' => __('Insert link') . ' (Ctrl+K)'],
        ['c' => 'unlink', 'h' => $svg('M10 14a5 5 0 007 0l3-3a5 5 0 00-7-7l-1 1M14 10a5 5 0 00-7 0l-3 3a5 5 0 007 7l1-1M4 4l16 16'), 't' => __('Remove link')],
        ['fn' => 'imgMedia', 'h' => $svg('M4 16l4-4a2 2 0 013 0l5 5m-2-2l1-1a2 2 0 013 0l2 2M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'), 't' => __('Image from media library')],
        ['fn' => 'imgUrl', 'h' => '<span class="text-[10px] font-bold">URL</span>', 't' => __('Image from URL')],
        ['fn' => 'table', 'h' => $svg('M3 5h18v14H3zM3 10h18M3 15h18M9 5v14M15 5v14'), 't' => __('Insert table')],
        ['sep' => true],
        ['c' => 'removeFormat', 'h' => '<span>T<sub>x</sub></span>', 't' => __('Clear formatting')],
    ];

    $i18n = [
        'url'  => __('Enter URL'),
        'rows' => __('Rows x Columns (e.g. 3x3)'),
    ];
@endphp

<div class="rj-ed" :class="full ? 'rj-ed-full' : ''"
     x-data="rjEditor(@js($tools), @js($i18n))" x-init="boot()"
     @media-selected.window="onMedia($event)"
     @keydown.escape.window="full = false">

    <input type="hidden" x-ref="media" value="">

    <div class="rj-ed-bar">
        <div class="flex flex-wrap items-center gap-0.5" x-show="mode === 'visual'">
            <select :value="block" @change="setBlock($event.target.value)"
                    class="h-[30px] py-0 pl-2 pr-7 text-xs rounded-md border-gray-300 focus:border-rj-purple focus:ring-rj-purple mr-1">
                <option value="p">{{ __('Paragraph') }}</option>
                <option value="h1">{{ __('Heading 1') }}</option>
                <option value="h2">{{ __('Heading 2') }}</option>
                <option value="h3">{{ __('Heading 3') }}</option>
                <option value="h4">{{ __('Heading 4') }}</option>
                <option value="blockquote">{{ __('Quote') }}</option>
                <option value="pre">{{ __('Preformatted') }}</option>
            </select>

            <template x-for="(tool, i) in tools" :key="i">
                <span class="inline-flex">
                    <i x-show="tool.sep" class="rj-tb-sep"></i>
                    <button type="button" x-show="!tool.sep" class="rj-tb"
                            :class="st[tool.c] ? 'on' : ''" :title="tool.t"
                            @mousedown.prevent @click="run(tool)" x-html="tool.h"></button>
                </span>
            </template>

            <span class="rj-tb-sep"></span>

            <label class="rj-tb relative" title="{{ __('Text color') }}">
                <span style="border-bottom:3px solid #8b5cf6;line-height:1.1;font-weight:700">A</span>
                <input type="color" value="#8b5cf6" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                       @input="exec('foreColor', $event.target.value)">
            </label>
            <label class="rj-tb relative" title="{{ __('Highlight color') }}">
                <span style="background:#fde047;padding:0 4px;border-radius:3px;font-weight:700;font-size:12px">H</span>
                <input type="color" value="#fde047" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                       @input="exec('hiliteColor', $event.target.value)">
            </label>
        </div>

        <div class="ml-auto flex items-center gap-1">
            <button type="button" class="rj-mode" :class="mode === 'visual' ? 'on' : ''" @click="setMode('visual')">{{ __('Visual') }}</button>
            <button type="button" class="rj-mode" :class="mode === 'html' ? 'on' : ''" @click="setMode('html')">HTML</button>
            <button type="button" class="rj-tb" :title="@js(__('Fullscreen'))" @click="full = !full" x-text="full ? '✕' : '⛶'"></button>
        </div>
    </div>

    <div x-show="img" x-cloak class="rj-ed-imgbar">
        <span class="font-semibold text-gray-700">{{ __('Image') }}:</span>
        <button type="button" @click="imgWidth(25)">25%</button>
        <button type="button" @click="imgWidth(50)">50%</button>
        <button type="button" @click="imgWidth(75)">75%</button>
        <button type="button" @click="imgWidth(100)">100%</button>
        <button type="button" @click="imgWidth(0)">{{ __('Auto') }}</button>
        <span class="rj-tb-sep"></span>
        <button type="button" @click="imgAlign('left')">{{ __('Left') }}</button>
        <button type="button" @click="imgAlign('center')">{{ __('Center') }}</button>
        <button type="button" @click="imgAlign('right')">{{ __('Right') }}</button>
        <button type="button" @click="imgAlign('none')">{{ __('Inline') }}</button>
        <span class="rj-tb-sep"></span>
        <input type="text" x-model="imgAlt" @input="imgAltChange()" placeholder="{{ __('Alt text') }}"
               class="h-7 text-xs rounded-md border-gray-300 focus:border-rj-purple focus:ring-rj-purple w-40">
        <button type="button" class="!text-red-600" @click="imgDel()">{{ __('Remove') }}</button>
    </div>

    <div x-ref="area" x-show="mode === 'visual'" contenteditable="true" spellcheck="true"
         data-placeholder="{{ __('Start writing...') }}" class="rj-ed-area"
         @input="sync()" @blur="sync()" @click="areaClick($event)" @paste="paste($event)"
         @keyup="track()" @mouseup="track()" @keydown.ctrl.k.prevent="link()"></div>

    <textarea name="{{ $reName }}" x-ref="code" x-show="mode === 'html'" x-cloak rows="18"
              @input="count()" spellcheck="false"
              class="rj-ed-code">{{ $reValue }}</textarea>

    <div class="rj-ed-foot">
        <span><span x-text="words"></span> {{ __('words') }} · <span x-text="chars"></span> {{ __('characters') }}</span>
        <span x-show="mode === 'html'" x-cloak>{{ __('HTML mode: you can paste any HTML or RJ shortcodes.') }}</span>
    </div>
</div>