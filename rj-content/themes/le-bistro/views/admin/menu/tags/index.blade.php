@extends('admin.layouts.app')

@section('title', __('Menu Tags'))

@section('content')
@php
    $defaultColor = '#c9a961';
    $palette = ['#c9a961', '#7c3aed', '#ef4444', '#f97316', '#eab308', '#22c55e', '#14b8a6', '#3b82f6', '#ec4899', '#64748b'];

    $safeColor = function ($hex) use ($defaultColor) {
        $hex = trim((string) $hex);
        return preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $hex) ? $hex : $defaultColor;
    };

    $inkOn = function ($hex) {
        $h = ltrim($hex, '#');
        if (strlen($h) === 3) {
            $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
        }
        $lum = (0.299 * hexdec(substr($h, 0, 2)) + 0.587 * hexdec(substr($h, 2, 2)) + 0.114 * hexdec(substr($h, 4, 2))) / 255;
        return $lum > 0.62 ? '#1c1917' : '#ffffff';
    };

    $rjFlagUrl = function (string $code) {
        static $cache = [];
        if (array_key_exists($code, $cache)) {
            return $cache[$code];
        }

        $names = array_values(array_unique(array_filter([
            $code,
            strtolower($code),
            str_replace('_', '-', strtolower($code)),
            strtolower(preg_split('/[-_]/', $code)[0] ?? ''),
        ])));

        foreach ($names as $n) {
            foreach (['svg', 'webp', 'png', 'jpg', 'jpeg', 'gif', 'avif'] as $e) {
                if (file_exists(public_path("images/flags/{$n}.{$e}"))) {
                    return $cache[$code] = asset("images/flags/{$n}.{$e}");
                }
            }
        }

        return $cache[$code] = null;
    };

    $activeLangs = array_map(fn ($code) => [
        'code' => $code,
        'name' => rj_lang_name($code),
        'flag' => $rjFlagUrl($code),
    ], array_values($locales ?? []));

    $baseLocale = config('app.base_locale', 'en');
    $baseLang = in_array($baseLocale, $locales ?? [], true) ? $baseLocale : ($activeLangs[0]['code'] ?? $baseLocale);

    $hasAny = ($counts['all'] ?? 0) > 0;

    $filterLink = function ($s) use ($q) {
        $p = [];
        if ($s !== 'all') $p['status'] = $s;
        if ($q !== '') $p['q'] = $q;
        return route('admin.le-bistro.tags.index', $p);
    };

    $clearLink = route('admin.le-bistro.tags.index');

    $pager = function ($p) {
        if (!$p->hasPages()) {
            return '';
        }

        $current = $p->currentPage();
        $last = $p->lastPage();
        $link = fn ($page, $text, $label) => '<a href="' . e($p->url($page)) . '" aria-label="' . e($label) . '">' . $text . '</a>';

        $html = '<nav class="lbt-pages" aria-label="' . e(__('Pagination')) . '">';

        if ($current > 1) {
            $html .= $link($current - 1, '‹', __('Previous'));
        }

        $previous = 0;
        for ($page = 1; $page <= $last; $page++) {
            if ($page !== 1 && $page !== $last && abs($page - $current) > 1) {
                continue;
            }

            if ($page - $previous > 1) {
                $html .= '<span>…</span>';
            }

            $html .= $page === $current
                ? '<span class="on" aria-current="page">' . $page . '</span>'
                : $link($page, $page, __('Page') . ' ' . $page);

            $previous = $page;
        }

        if ($current < $last) {
            $html .= $link($current + 1, '›', __('Next'));
        }

        return $html . '</nav>';
    };
@endphp

<div id="lbt" class="lbt">

    <div class="lbt-head">
        <div class="lbt-head-l">
            <a href="{{ route('admin.le-bistro.menu') }}" class="lbt-back" aria-label="{{ __('Back') }}">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div class="lbt-head-t">
                <h2>{{ __('Menu Tags') }}</h2>
                <p>{{ __('Create tags to label your menu items (Halal, Spicy, Vegan, etc.).') }}</p>
            </div>
        </div>
        <button type="button" class="lbt-btn lbt-btn-primary lbt-head-add" data-open-create>
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            {{ __('Add Tag') }}
        </button>
    </div>

    @if (session('success'))
        <div class="lbt-alert lbt-alert-ok" role="alert">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="lbt-alert lbt-alert-err" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!$hasAny)
        <div class="lbt-panel lbt-empty">
            <div class="lbt-empty-ic">
                <svg width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
            </div>
            <h3>{{ __('No tags yet') }}</h3>
            <p>{{ __('Create your first tag to label menu items.') }}</p>
            <button type="button" class="lbt-btn lbt-btn-primary" data-open-create>{{ __('Create First Tag') }}</button>
        </div>
    @else
        <div class="lbt-toolbar">
            <form method="GET" action="{{ route('admin.le-bistro.tags.index') }}" class="lbt-search" role="search">
                @if ($status !== 'all')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" name="q" value="{{ $q }}" placeholder="{{ __('Search tags...') }}" autocomplete="off">
            </form>
            <div class="lbt-seg" role="tablist">
                <a href="{{ $filterLink('all') }}" class="{{ $status === 'all' ? 'is-active' : '' }}" role="tab" aria-selected="{{ $status === 'all' ? 'true' : 'false' }}">{{ __('All') }} <b>{{ $counts['all'] }}</b></a>
                <a href="{{ $filterLink('active') }}" class="{{ $status === 'active' ? 'is-active' : '' }}" role="tab" aria-selected="{{ $status === 'active' ? 'true' : 'false' }}">{{ __('Active') }} <b>{{ $counts['active'] }}</b></a>
                <a href="{{ $filterLink('inactive') }}" class="{{ $status === 'inactive' ? 'is-active' : '' }}" role="tab" aria-selected="{{ $status === 'inactive' ? 'true' : 'false' }}">{{ __('Inactive') }} <b>{{ $counts['inactive'] }}</b></a>
            </div>
        </div>

        @if ($tags->isEmpty())
            <div class="lbt-panel lbt-empty">
                <h3>{{ __('No tags found') }}</h3>
                <p>{{ __('Try a different search or filter.') }}</p>
                <a href="{{ $clearLink }}" class="lbt-btn lbt-btn-ghost">{{ __('Clear filters') }}</a>
            </div>
        @else
            <div class="lbt-grid">
                @foreach ($tags as $tag)
                    @php
                        $c   = $safeColor($tag->color);
                        $ink = $inkOn($c);
                        $payload = [
                            'id'           => $tag->id,
                            'color'        => $c,
                            'is_active'    => (bool) $tag->is_active,
                            'icon_url'     => $tag->icon ? asset($tag->icon) : null,
                            'translations' => $tag->translations->map(fn ($t) => ['locale' => $t->locale, 'name' => $t->name])->values(),
                        ];
                    @endphp
                    <article class="lbt-card" style="--tc: {{ $c }}; --tc-ink: {{ $ink }};"
                             data-state="{{ $tag->is_active ? 'active' : 'inactive' }}">
                        <div class="lbt-card-top">
                            <div class="lbt-ava">
                                @if ($tag->icon)
                                    <img src="{{ asset($tag->icon) }}" alt="" loading="lazy">
                                @else
                                    <span>{{ mb_strtoupper(mb_substr($tag->name(), 0, 1)) }}</span>
                                @endif
                            </div>
                            <div class="lbt-meta">
                                <h3 title="{{ $tag->name() }}">{{ $tag->name() }}</h3>
                                <code>{{ $tag->slug }}</code>
                            </div>
                            <div class="lbt-acts">
                                <button type="button" class="lbt-icon-btn" data-edit data-tag="{{ json_encode($payload) }}" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form method="POST" action="{{ route('admin.le-bistro.tags.destroy', $tag) }}" data-confirm="{{ __('Are you sure?') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="lbt-icon-btn lbt-icon-danger" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="lbt-card-bot">
                            <span class="lbt-pill"><i></i><b>{{ $tag->name() }}</b></span>
                            <span class="lbt-foot">
                                <span>{{ $tag->items->count() }} {{ __('items') }}</span>
                                <span class="lbt-state {{ $tag->is_active ? 'is-on' : '' }}"><i></i>{{ $tag->is_active ? __('Active') : __('Inactive') }}</span>
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>

            {!! $pager($tags) !!}
        @endif
    @endif

    <button type="button" class="lbt-fab" data-open-create aria-label="{{ __('Add Tag') }}">
        <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
    </button>

    <div id="tagModal" class="lbt-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="lbt-sheet">
            <div class="lbt-sheet-head">
                <button type="button" class="lbt-sheet-back" data-close aria-label="{{ __('Close') }}">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m12 19-7-7 7-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5"/></svg>
                </button>
                <h3 id="modalTitle">{{ __('Create Tag') }}</h3>
                <button type="button" class="lbt-x" data-close aria-label="{{ __('Close') }}">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="tagForm" method="POST" enctype="multipart/form-data" class="lbt-form" novalidate>
                @csrf
                <div id="methodField"></div>

                <div class="lbt-sheet-body">

                    <div class="lbt-preview">
                        <span class="lbt-preview-l">{{ __('Preview') }}</span>
                        <span class="lbt-pill" id="lbtPreview" style="--tc: {{ $defaultColor }}; --tc-ink: #ffffff;"><i></i><b id="lbtPreviewText">{{ __('Tag') }}</b></span>
                    </div>

                    <div class="lbt-field">
                        <label class="lbt-label">{{ __('Translations') }}</label>

                        <div class="lbt-langbar" id="lbtLangbar" @if (count($activeLangs) < 2) hidden @endif>
                            <button type="button" class="lbt-lang-arrow lbt-lang-arrow-l" id="lbtLangL" hidden aria-label="{{ __('Previous') }}">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                            </button>

                            <div class="lbt-lang-tabs" id="lbtLangTabs" role="tablist">
                                @foreach ($activeLangs as $lang)
                                    <button type="button" role="tab"
                                            class="lbt-lang-btn {{ $lang['code'] === $baseLang ? 'is-active' : '' }}"
                                            data-locale="{{ $lang['code'] }}"
                                            aria-selected="{{ $lang['code'] === $baseLang ? 'true' : 'false' }}"
                                            title="{{ $lang['name'] }}">
                                        @if ($lang['flag'])
                                            <img src="{{ $lang['flag'] }}" alt="" class="lbt-lang-flag" loading="lazy" draggable="false">
                                        @else
                                            <span class="lbt-lang-flag lbt-lang-flag-ph">{{ strtoupper(substr($lang['code'], 0, 2)) }}</span>
                                        @endif
                                        <span class="lbt-lang-name">{{ $lang['name'] }}</span>
                                        <span class="lbt-lang-code">{{ strtoupper($lang['code']) }}</span>
                                        @if ($lang['code'] === $baseLang)
                                            <span class="lbt-lang-base" title="{{ __('Default language') }}"></span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>

                            <button type="button" class="lbt-lang-arrow lbt-lang-arrow-r" id="lbtLangR" hidden aria-label="{{ __('Next') }}">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                            </button>
                        </div>

                        <div class="lbt-panes">
                            @foreach ($activeLangs as $lang)
                                @php $isBase = $lang['code'] === $baseLang; @endphp
                                <div class="lbt-pane {{ $isBase ? '' : 'is-hidden' }}" data-pane="{{ $lang['code'] }}">
                                    <label class="lbt-label-s">
                                        {{ __('Tag Name') }}
                                        <span class="lbt-lang-label">({{ strtoupper($lang['code']) }})</span>
                                        @if ($isBase) <span class="lbt-req">*</span>
                                        @else <span class="lbt-hint">{{ __('Leave empty to use base language') }}</span> @endif
                                    </label>
                                    <input type="text"
                                           name="translations[{{ $lang['code'] }}][name]"
                                           data-name-input
                                           data-locale="{{ $lang['code'] }}"
                                           class="lbt-input"
                                           placeholder="{{ $isBase ? __('Enter name in') . ' ' . $lang['name'] : __('Optional') }}">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="lbt-field">
                        <label class="lbt-label">{{ __('Color') }}</label>
                        <div class="lbt-swatches" id="lbtSwatches">
                            @foreach ($palette as $p)
                                <button type="button" class="lbt-sw" data-color="{{ $p }}" style="--sw: {{ $p }};" aria-label="{{ $p }}"></button>
                            @endforeach
                        </div>
                        <div class="lbt-colorrow">
                            <input type="color" id="colorPicker" name="color" value="{{ $defaultColor }}" class="lbt-color">
                            <input type="text" id="colorText" value="{{ $defaultColor }}" readonly class="lbt-input lbt-mono">
                        </div>
                        <p class="lbt-help">{{ __('Used for the tag badge background.') }}</p>
                    </div>

                    <div class="lbt-field">
                        <label class="lbt-label">{{ __('Icon') }}</label>
                        <div id="iconPreview" class="lbt-iconprev" hidden>
                            <img id="iconPreviewImg" src="" alt="">
                            <button type="button" class="lbt-iconprev-x" data-remove-icon aria-label="{{ __('Remove') }}">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <button type="button" id="iconUpload" class="lbt-drop" data-pick-icon>
                            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/></svg>
                            <span>{{ __('Click to upload icon') }}</span>
                        </button>
                        <input type="file" id="iconInput" name="icon" class="lbt-hide" accept="image/*">
                    </div>

                    <div class="lbt-toggle-row">
                        <div>
                            <span class="lbt-label">{{ __('Active') }}</span>
                            <span class="lbt-help">{{ __('Show this tag on the frontend') }}</span>
                        </div>
                        <label class="lbt-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" id="isActive" checked>
                            <span></span>
                        </label>
                    </div>
                </div>

                <div class="lbt-sheet-foot">
                    <button type="button" class="lbt-btn lbt-btn-ghost" data-close>{{ __('Cancel') }}</button>
                    <button type="submit" class="lbt-btn lbt-btn-primary"><span id="submitText">{{ __('Create Tag') }}</span></button>
                </div>
            </form>
        </div>
    </div>

    <div id="lbtConfirm" class="lbt-modal lbt-modal-sm" role="alertdialog" aria-modal="true">
        <div class="lbt-sheet lbt-sheet-sm">
            <div class="lbt-confirm-body">
                <div class="lbt-confirm-ic">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-2.98l-6.93-12a2 2 0 00-3.48 0l-6.93 12A2 2 0 005.07 19z"/></svg>
                </div>
                <div>
                    <h3>{{ __('Delete Tag') }}</h3>
                    <p id="lbtConfirmMsg"></p>
                </div>
            </div>
            <div class="lbt-sheet-foot">
                <button type="button" class="lbt-btn lbt-btn-ghost" data-confirm-cancel>{{ __('Cancel') }}</button>
                <button type="button" class="lbt-btn lbt-btn-danger" data-confirm-ok>{{ __('Delete') }}</button>
            </div>
        </div>
    </div>

</div>

<style>
    .lbt {
        --lbt-primary: #7c3aed;
        --lbt-primary-hover: #6d28d9;
        --lbt-accent: #c9a961;
        --lbt-accent-ink: #8a6d2b;
        --lbt-base: #ec4899;
        --lbt-danger: #dc2626;
        --lbt-success: #16a34a;

        --lbt-ink: #1c1917;
        --lbt-muted: #78716c;
        --lbt-line: #e7e2d8;
        --lbt-surface: #faf8f4;
        --lbt-card: #ffffff;

        --lbt-bottom-nav: 68px;
        --lbt-radius: 16px;

        color: var(--lbt-ink);
        padding-bottom: 48px;
        max-width: 100%;
        overflow-x: clip;
    }
    .lbt *, .lbt *::before, .lbt *::after { box-sizing: border-box; }
    .lbt [hidden] { display: none !important; }
    .lbt svg { flex-shrink: 0; }
    .lbt-hide { display: none; }
    html.lbt-lock, html.lbt-lock body { overflow: hidden; }

    .lbt-head { display: flex; flex-direction: column; gap: 14px; margin-bottom: 18px; }
    .lbt-head-l { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .lbt-back { flex-shrink: 0; display: grid; place-items: center; width: 40px; height: 40px; border-radius: 12px; background: var(--lbt-surface); color: var(--lbt-muted); transition: .2s; }
    .lbt-back:hover { color: var(--lbt-ink); background: #f1ede4; }
    .lbt-head-t { min-width: 0; }
    .lbt-head-t h2 { margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -.01em; }
    .lbt-head-t p { margin: 3px 0 0; font-size: 13px; color: var(--lbt-muted); }
    @media (min-width: 640px) {
        .lbt-head { flex-direction: row; align-items: center; justify-content: space-between; }
        .lbt-head-t h2 { font-size: 26px; }
    }

    .lbt-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 20px; border: 1px solid transparent; border-radius: 12px; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; transition: .2s; white-space: nowrap; -webkit-tap-highlight-color: transparent; text-decoration: none; }
    .lbt-btn-primary { background: var(--lbt-primary); color: #fff; box-shadow: 0 8px 18px -10px var(--lbt-primary); }
    .lbt-btn-primary:hover { background: var(--lbt-primary-hover); }
    .lbt-btn-ghost { background: #fff; border-color: var(--lbt-line); color: var(--lbt-ink); }
    .lbt-btn-ghost:hover { background: var(--lbt-surface); }
    .lbt-btn-danger { background: var(--lbt-danger); color: #fff; }
    .lbt-btn-danger:hover { filter: brightness(.92); }

    .lbt-alert { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 16px; padding: 12px 14px; border-radius: 12px; font-size: 14px; overflow-wrap: anywhere; }
    .lbt-alert svg { margin-top: 1px; }
    .lbt-alert ul { margin: 0; padding: 0; list-style: none; }
    .lbt-alert li + li { margin-top: 4px; }
    .lbt-alert-ok { background: color-mix(in srgb, var(--lbt-success) 10%, #fff); color: #166534; border: 1px solid color-mix(in srgb, var(--lbt-success) 25%, #fff); }
    .lbt-alert-err { background: color-mix(in srgb, var(--lbt-danger) 8%, #fff); color: #991b1b; border: 1px solid color-mix(in srgb, var(--lbt-danger) 22%, #fff); }

    .lbt-toolbar { display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px; }
    .lbt-search { position: relative; flex: 1; margin: 0; }
    .lbt-search svg { position: absolute; inset-inline-start: 13px; top: 50%; transform: translateY(-50%); color: var(--lbt-muted); pointer-events: none; }
    .lbt-search input { width: 100%; padding: 11px 14px 11px 40px; border: 1px solid var(--lbt-line); border-radius: 12px; background: #fff; font: inherit; font-size: 16px; color: var(--lbt-ink); outline: 0; transition: .2s; }
    .lbt-search input:focus { border-color: var(--lbt-accent); box-shadow: 0 0 0 3px color-mix(in srgb, var(--lbt-accent) 22%, transparent); }
    .lbt-seg { display: flex; padding: 4px; border-radius: 12px; background: var(--lbt-surface); border: 1px solid var(--lbt-line); }
    .lbt-seg a { flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 10px; border: 0; border-radius: 9px; background: transparent; font: inherit; font-size: 13px; font-weight: 600; color: var(--lbt-muted); cursor: pointer; white-space: nowrap; transition: .2s; text-decoration: none; }
    .lbt-seg a b { font-size: 11px; padding: 1px 7px; border-radius: 999px; background: color-mix(in srgb, var(--lbt-ink) 7%, transparent); }
    .lbt-seg a.is-active { background: #fff; color: var(--lbt-ink); box-shadow: 0 1px 3px rgba(0, 0, 0, .1); }
    @media (min-width: 640px) {
        .lbt-toolbar { flex-direction: row; align-items: center; }
        .lbt-search { max-width: 360px; }
        .lbt-seg { margin-inline-start: auto; }
        .lbt-seg a { flex: none; padding: 8px 12px; }
        .lbt-search input { font-size: 14px; }
    }

    .lbt-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 14px; }
    .lbt-card {
        position: relative;
        display: flex; flex-direction: column; gap: 14px;
        min-width: 0;
        padding: 16px;
        border: 1px solid var(--lbt-line);
        border-radius: var(--lbt-radius);
        background: var(--lbt-card);
        overflow: hidden;
        transition: transform .2s, box-shadow .2s, border-color .2s;
    }
    .lbt-card::before { content: ""; position: absolute; inset: 0 0 auto 0; height: 4px; background: var(--tc); }
    .lbt-card:hover { transform: translateY(-2px); border-color: color-mix(in srgb, var(--tc) 45%, var(--lbt-line)); box-shadow: 0 16px 30px -20px var(--tc); }
    .lbt-card[data-state="inactive"] .lbt-ava,
    .lbt-card[data-state="inactive"] .lbt-pill { filter: grayscale(.85); opacity: .75; }
    .lbt-card-top { display: flex; align-items: center; gap: 12px; }
    .lbt-ava { flex-shrink: 0; display: grid; place-items: center; width: 48px; height: 48px; border-radius: 14px; background: var(--tc); color: var(--tc-ink); font-size: 20px; font-weight: 800; overflow: hidden; }
    .lbt-ava img { width: 100%; height: 100%; object-fit: cover; }
    .lbt-meta { flex: 1; min-width: 0; }
    .lbt-meta h3 { margin: 0; font-size: 16px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lbt-meta code { display: block; margin-top: 2px; font-size: 12px; color: var(--lbt-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lbt-acts { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }
    .lbt-acts form { margin: 0; }
    .lbt-icon-btn { display: grid; place-items: center; width: 40px; height: 40px; border: 0; border-radius: 10px; background: var(--lbt-surface); color: var(--lbt-muted); cursor: pointer; transition: .2s; -webkit-tap-highlight-color: transparent; }
    .lbt-icon-btn:hover { background: color-mix(in srgb, var(--lbt-accent) 16%, #fff); color: var(--lbt-accent-ink); }
    .lbt-icon-danger:hover { background: color-mix(in srgb, var(--lbt-danger) 10%, #fff); color: var(--lbt-danger); }
    @media (hover: hover) and (min-width: 1025px) {
        .lbt-icon-btn { width: 32px; height: 32px; }
        .lbt-acts { opacity: 0; transition: opacity .2s; }
        .lbt-card:hover .lbt-acts, .lbt-card:focus-within .lbt-acts { opacity: 1; }
    }

    .lbt-card-bot { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
    .lbt-foot { display: inline-flex; align-items: center; gap: 12px; font-size: 12px; color: var(--lbt-muted); }
    .lbt-state { display: inline-flex; align-items: center; gap: 6px; }
    .lbt-state i { width: 7px; height: 7px; border-radius: 50%; background: #a8a29e; }
    .lbt-state.is-on { color: var(--lbt-success); }
    .lbt-state.is-on i { background: var(--lbt-success); }

    .lbt-pill { display: inline-flex; align-items: center; gap: 7px; max-width: 100%; padding: 5px 12px; border-radius: 999px; background: color-mix(in srgb, var(--tc) 16%, #fff); color: color-mix(in srgb, var(--tc) 55%, #1c1917); font-size: 13px; font-weight: 700; }
    .lbt-pill i { flex-shrink: 0; width: 8px; height: 8px; border-radius: 50%; background: var(--tc); }
    .lbt-pill b { font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .lbt-panel { border: 1px solid var(--lbt-line); border-radius: var(--lbt-radius); background: #fff; }
    .lbt-empty { padding: 48px 20px; text-align: center; }
    .lbt-empty-ic { display: grid; place-items: center; width: 68px; height: 68px; margin: 0 auto 14px; border-radius: 50%; background: var(--lbt-surface); color: #b8ad98; }
    .lbt-empty h3 { margin: 0 0 4px; font-size: 18px; font-weight: 700; }
    .lbt-empty p { margin: 0 0 18px; font-size: 14px; color: var(--lbt-muted); }

    .lbt-pages { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px; margin-top: 20px; }
    .lbt-pages a, .lbt-pages span { display: inline-flex; align-items: center; justify-content: center; min-width: 40px; height: 40px; padding: 0 10px; border: 1px solid var(--lbt-line); border-radius: 10px; background: #fff; font-size: 14px; font-weight: 600; color: var(--lbt-muted); text-decoration: none; }
    .lbt-pages a:hover { background: var(--lbt-surface); color: var(--lbt-ink); border-color: var(--lbt-accent); }
    .lbt-pages span.on { background: var(--lbt-primary); border-color: var(--lbt-primary); color: #fff; }

    .lbt-fab { display: none; }

    .lbt-modal { position: fixed; inset: 0; z-index: 110; display: none; align-items: center; justify-content: center; padding: 16px; background: rgba(28, 25, 23, .55); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
    .lbt-modal.is-open { display: flex; }
    .lbt-modal-sm { z-index: 120; }
    .lbt-sheet { display: flex; flex-direction: column; width: 100%; max-width: 640px; max-height: 92vh; max-height: 92dvh; background: #fff; border-radius: 22px; box-shadow: 0 -20px 60px -20px rgba(0, 0, 0, .4); overflow: hidden; animation: lbt-up .28s cubic-bezier(.22, 1, .36, 1); }
    .lbt-sheet-sm { max-width: 440px; }
    @keyframes lbt-up { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: none; } }

    .lbt-sheet-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 20px; border-bottom: 1px solid var(--lbt-line); }
    .lbt-sheet-head h3 { margin: 0; flex: 1; min-width: 0; font-size: 18px; font-weight: 800; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lbt-sheet-back { display: none; }
    .lbt-x { display: grid; place-items: center; width: 36px; height: 36px; border: 0; border-radius: 50%; background: var(--lbt-surface); color: var(--lbt-muted); cursor: pointer; }
    .lbt-x:hover { color: var(--lbt-ink); }
    .lbt-form { display: flex; flex-direction: column; flex: 1; min-height: 0; }
    .lbt-sheet-body { flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; padding: 18px 20px; display: flex; flex-direction: column; gap: 20px; }
    .lbt-sheet-foot { display: flex; justify-content: flex-end; gap: 10px; padding: 14px 20px; border-top: 1px solid var(--lbt-line); background: var(--lbt-surface); }

    .lbt-preview { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 14px; border: 1px dashed var(--lbt-line); border-radius: 14px; background: var(--lbt-surface); }
    .lbt-preview-l { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--lbt-muted); }
    .lbt-preview .lbt-pill { min-width: 0; }

    .lbt-field { display: flex; flex-direction: column; gap: 10px; min-width: 0; }
    .lbt-label { display: block; font-size: 14px; font-weight: 700; }
    .lbt-label-s { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: #44403c; }
    .lbt-lang-label { font-weight: 400; color: var(--lbt-accent-ink); margin-inline-start: 2px; }
    .lbt-req { color: var(--lbt-danger); }
    .lbt-hint { font-weight: 400; font-size: 12px; color: var(--lbt-muted); margin-inline-start: 4px; }
    .lbt-help { display: block; margin: 0; font-size: 12px; color: var(--lbt-muted); }
    .lbt-input { width: 100%; padding: 11px 14px; border: 1px solid var(--lbt-line); border-radius: 12px; background: #fff; font: inherit; font-size: 16px; color: var(--lbt-ink); outline: 0; transition: .2s; }
    .lbt-input:focus { border-color: var(--lbt-accent); box-shadow: 0 0 0 3px color-mix(in srgb, var(--lbt-accent) 22%, transparent); }
    .lbt-input.is-invalid { border-color: var(--lbt-danger); box-shadow: 0 0 0 3px color-mix(in srgb, var(--lbt-danger) 18%, transparent); }
    .lbt-mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 14px; color: var(--lbt-muted); }
    @media (min-width: 640px) { .lbt-input { font-size: 14px; } }

    .lbt-langbar { position: relative; min-width: 0; border-bottom: 2px solid var(--lbt-line); }
    .lbt-lang-tabs {
        position: relative;
        display: flex;
        gap: 4px;
        min-width: 0;
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-width: none;
        -ms-overflow-style: none;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior-x: contain;
        cursor: grab;
        -webkit-mask-image: linear-gradient(to right, transparent 0, #000 var(--fl, 0px), #000 calc(100% - var(--fr, 0px)), transparent 100%);
        mask-image: linear-gradient(to right, transparent 0, #000 var(--fl, 0px), #000 calc(100% - var(--fr, 0px)), transparent 100%);
    }
    .lbt-lang-tabs::-webkit-scrollbar { display: none; }
    .lbt-lang-tabs:active { cursor: grabbing; }
    .lbt-lang-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: none; border: none; border-bottom: 3px solid transparent; margin-bottom: -2px; font: inherit; font-size: 13px; font-weight: 600; color: var(--lbt-muted); cursor: pointer; transition: color .2s, border-color .2s; flex-shrink: 0; white-space: nowrap; user-select: none; -webkit-tap-highlight-color: transparent; }
    .lbt-lang-btn:hover { color: var(--lbt-ink); }
    .lbt-lang-btn.is-active { color: var(--lbt-accent-ink); border-bottom-color: var(--lbt-accent); }
    .lbt-lang-flag { width: 18px; height: 18px; border-radius: 50%; object-fit: cover; flex-shrink: 0; box-shadow: 0 0 0 1px rgba(15, 23, 42, .08); }
    .lbt-lang-flag-ph { display: inline-flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 700; background: #e7e5e4; color: var(--lbt-muted); }
    .lbt-lang-code { font-size: 10px; font-weight: 700; text-transform: uppercase; opacity: .6; }
    .lbt-lang-base { width: 6px; height: 6px; border-radius: 50%; background: var(--lbt-base); display: inline-block; flex-shrink: 0; }
    .lbt-lang-arrow { position: absolute; top: 50%; transform: translateY(-58%); z-index: 3; width: 26px; height: 26px; padding: 0; border-radius: 50%; border: 1px solid var(--lbt-line); background: #fff; color: #57534e; box-shadow: 0 2px 6px rgba(15, 23, 42, .12); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: color .2s, border-color .2s; }
    .lbt-lang-arrow:hover { color: var(--lbt-accent-ink); border-color: var(--lbt-accent); }
    .lbt-lang-arrow-l { left: 0; }
    .lbt-lang-arrow-r { right: 0; }

    .lbt-panes { padding: 14px; border: 1px solid var(--lbt-line); border-radius: 14px; background: var(--lbt-surface); }
    .lbt-pane.is-hidden { display: none; }

    .lbt-swatches { display: flex; flex-wrap: wrap; gap: 12px; }
    .lbt-sw { position: relative; width: 36px; height: 36px; border: 0; border-radius: 50%; background: var(--sw); cursor: pointer; transition: transform .15s; -webkit-tap-highlight-color: transparent; }
    .lbt-sw:hover { transform: scale(1.12); }
    .lbt-sw.is-active::after { content: ""; position: absolute; inset: -4px; border: 2px solid var(--sw); border-radius: 50%; }
    .lbt-colorrow { display: flex; align-items: center; gap: 10px; }
    .lbt-color { flex-shrink: 0; width: 46px; height: 46px; padding: 0; border: 0; border-radius: 12px; background: transparent; cursor: pointer; }

    .lbt-iconprev { position: relative; width: 96px; height: 96px; border: 1px solid var(--lbt-line); border-radius: 16px; overflow: hidden; background: var(--lbt-surface); }
    .lbt-iconprev img { width: 100%; height: 100%; object-fit: cover; }
    .lbt-iconprev-x { position: absolute; top: 6px; inset-inline-end: 6px; display: grid; place-items: center; width: 26px; height: 26px; border: 0; border-radius: 50%; background: var(--lbt-danger); color: #fff; cursor: pointer; }
    .lbt-drop { display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 20px; border: 2px dashed var(--lbt-line); border-radius: 14px; background: #fff; font: inherit; font-size: 14px; font-weight: 600; color: var(--lbt-muted); cursor: pointer; transition: .2s; }
    .lbt-drop:hover { border-color: var(--lbt-accent); background: color-mix(in srgb, var(--lbt-accent) 6%, #fff); color: var(--lbt-accent-ink); }

    .lbt-toggle-row { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 14px; border: 1px solid var(--lbt-line); border-radius: 14px; background: var(--lbt-surface); }
    .lbt-switch { position: relative; flex-shrink: 0; width: 48px; height: 28px; cursor: pointer; }
    .lbt-switch input[type="checkbox"] { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; margin: 0; cursor: pointer; }
    .lbt-switch span { position: absolute; inset: 0; border-radius: 999px; background: #d6d3d1; transition: .2s; pointer-events: none; }
    .lbt-switch span::after { content: ""; position: absolute; top: 3px; inset-inline-start: 3px; width: 22px; height: 22px; border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, .3); transition: .2s; }
    .lbt-switch input:checked + span { background: var(--lbt-accent); }
    .lbt-switch input:checked + span::after { transform: translateX(20px); }
    [dir="rtl"] .lbt-switch input:checked + span::after { transform: translateX(-20px); }
    .lbt-switch input:focus-visible + span { box-shadow: 0 0 0 3px color-mix(in srgb, var(--lbt-accent) 30%, transparent); }

    .lbt-confirm-body { display: flex; align-items: flex-start; gap: 14px; padding: 22px 20px; }
    .lbt-confirm-ic { flex-shrink: 0; display: grid; place-items: center; width: 46px; height: 46px; border-radius: 50%; background: color-mix(in srgb, var(--lbt-danger) 10%, #fff); color: var(--lbt-danger); }
    .lbt-confirm-body h3 { margin: 0; font-size: 17px; font-weight: 800; }
    .lbt-confirm-body p { margin: 6px 0 0; font-size: 14px; color: var(--lbt-muted); overflow-wrap: anywhere; }

    @media (max-width: 1024px) {
        .lbt { padding-bottom: calc(var(--lbt-bottom-nav) + 96px + env(safe-area-inset-bottom, 0px)); }
        .lbt-head-add { display: none; }

        .lbt-fab {
            position: fixed;
            right: 16px;
            bottom: calc(18px + var(--lbt-bottom-nav) + env(safe-area-inset-bottom, 0px));
            z-index: 900;
            width: 58px;
            height: 58px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--lbt-primary);
            color: #fff;
            cursor: pointer;
            box-shadow: 0 8px 20px color-mix(in srgb, var(--lbt-primary) 40%, transparent), 0 2px 6px rgba(15, 23, 42, .2);
            -webkit-tap-highlight-color: transparent;
            transition: transform .2s ease, background .2s ease;
        }
        .lbt-fab:active { transform: scale(.94); background: var(--lbt-primary-hover); }

        .lbt-modal { z-index: 1000; padding: 0; align-items: stretch; background: #fff; -webkit-backdrop-filter: none; backdrop-filter: none; }
        .lbt-sheet {
            max-width: none;
            max-height: none;
            height: 100%;
            border-radius: 0;
            box-shadow: none;
            padding-bottom: var(--lbt-bottom-nav);
        }
        .lbt-sheet-head { padding: 10px 12px; padding-top: calc(10px + env(safe-area-inset-top, 0px)); }
        .lbt-sheet-head h3 { text-align: center; }
        .lbt-sheet-back { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border: 0; border-radius: 10px; background: var(--lbt-surface); color: #44403c; cursor: pointer; flex-shrink: 0; }
        .lbt-x { visibility: hidden; flex-shrink: 0; }
        .lbt-sheet-body { padding: 16px; }
        .lbt-sheet-foot { display: grid; grid-template-columns: 1fr 1fr; padding: 12px 16px calc(12px + env(safe-area-inset-bottom, 0px)); box-shadow: 0 -6px 14px rgba(15, 23, 42, .06); }
        .lbt-sheet-foot .lbt-btn { padding: 13px 16px; font-size: 15px; }

        .lbt-modal-sm { z-index: 1010; align-items: flex-end; padding: 0 12px calc(var(--lbt-bottom-nav) + 12px + env(safe-area-inset-bottom, 0px)); background: rgba(28, 25, 23, .55); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
        .lbt-sheet-sm { height: auto; padding-bottom: 0; border-radius: 22px; box-shadow: 0 20px 50px -10px rgba(0, 0, 0, .45); }
        .lbt-sheet-sm .lbt-sheet-foot { box-shadow: none; }
    }

    @media (max-width: 640px) {
        .lbt-lang-name { display: none; }
        .lbt-lang-btn { padding: 11px 12px; }
        .lbt-lang-arrow { display: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        .lbt * { animation: none !important; transition-duration: .01ms !important; }
    }
</style>

<script>
(function () {
    var root = document.getElementById('lbt');
    if (!root) return;

    var LOCALES = @js(array_values($locales ?? []));
    var BASE = @js($baseLang);
    var STORE_URL = @js(route('admin.le-bistro.tags.store'));
    var DEFAULT_COLOR = @js($defaultColor);
    var T = {
        create: @js(__('Create Tag')),
        edit: @js(__('Edit Tag')),
        update: @js(__('Update Tag')),
        tag: @js(__('Tag'))
    };

    var $ = function (id) { return document.getElementById(id); };
    var modal = $('tagModal');
    var form = $('tagForm');
    var picker = $('colorPicker');
    var colorText = $('colorText');
    var preview = $('lbtPreview');
    var previewText = $('lbtPreviewText');
    var iconInput = $('iconInput');
    var langTabs = $('lbtLangTabs');
    var arrowL = $('lbtLangL');
    var arrowR = $('lbtLangR');

    function lockPage() {
        var open = root.querySelector('.lbt-modal.is-open');
        document.documentElement.classList.toggle('lbt-lock', !!open);
    }

    function inkOn(hex) {
        var h = hex.replace('#', '');
        if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
        var lum = (0.299 * parseInt(h.substr(0, 2), 16) + 0.587 * parseInt(h.substr(2, 2), 16) + 0.114 * parseInt(h.substr(4, 2), 16)) / 255;
        return lum > 0.62 ? '#1c1917' : '#ffffff';
    }

    function updatePreview() {
        var inputs = form.querySelectorAll('[data-name-input]');
        var name = '';
        var baseInput = form.querySelector('input[name="translations[' + BASE + '][name]"]');
        if (baseInput && baseInput.value.trim()) {
            name = baseInput.value.trim();
        } else {
            for (var i = 0; i < inputs.length; i++) {
                if (inputs[i].value.trim()) { name = inputs[i].value.trim(); break; }
            }
        }
        previewText.textContent = name || T.tag;
        preview.style.setProperty('--tc', picker.value);
        preview.style.setProperty('--tc-ink', inkOn(picker.value));
    }

    function setColor(hex) {
        picker.value = hex;
        colorText.value = hex;
        root.querySelectorAll('.lbt-sw').forEach(function (sw) {
            sw.classList.toggle('is-active', sw.dataset.color.toLowerCase() === hex.toLowerCase());
        });
        updatePreview();
    }

    function updateBar() {
        if (!langTabs) return;
        var canL = langTabs.scrollLeft > 2;
        var canR = langTabs.scrollLeft + langTabs.clientWidth < langTabs.scrollWidth - 2;
        arrowL.hidden = !canL;
        arrowR.hidden = !canR;
        langTabs.style.setProperty('--fl', canL ? '28px' : '0px');
        langTabs.style.setProperty('--fr', canR ? '28px' : '0px');
    }

    function goBar(dir) {
        langTabs.scrollBy({ left: dir * Math.max(140, langTabs.clientWidth * 0.6), behavior: 'smooth' });
    }

    function revealActive(smooth) {
        var a = langTabs.querySelector('.lbt-lang-btn.is-active');
        if (!a) return;
        langTabs.scrollTo({
            left: Math.max(0, a.offsetLeft - langTabs.clientWidth / 2 + a.offsetWidth / 2),
            behavior: smooth ? 'smooth' : 'auto'
        });
    }

    function switchLocale(locale, smooth) {
        langTabs.querySelectorAll('.lbt-lang-btn').forEach(function (b) {
            var on = b.dataset.locale === locale;
            b.classList.toggle('is-active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        root.querySelectorAll('.lbt-pane').forEach(function (p) {
            p.classList.toggle('is-hidden', p.dataset.pane !== locale);
        });
        revealActive(smooth);
    }

    var drag = { down: false, moved: false, sx: 0, sl: 0 };

    langTabs.addEventListener('mousedown', function (e) {
        if (e.button !== 0) return;
        drag.down = true;
        drag.moved = false;
        drag.sx = e.pageX;
        drag.sl = langTabs.scrollLeft;
    });
    langTabs.addEventListener('mousemove', function (e) {
        if (!drag.down) return;
        var dx = e.pageX - drag.sx;
        if (Math.abs(dx) > 5) drag.moved = true;
        if (drag.moved) {
            e.preventDefault();
            langTabs.scrollLeft = drag.sl - dx;
        }
    });
    langTabs.addEventListener('mouseleave', function () { drag.down = false; });
    window.addEventListener('mouseup', function () { drag.down = false; });
    langTabs.addEventListener('scroll', updateBar, { passive: true });
    arrowL.addEventListener('click', function () { goBar(-1); });
    arrowR.addEventListener('click', function () { goBar(1); });

    if (window.ResizeObserver) {
        new ResizeObserver(updateBar).observe(langTabs);
    }
    window.addEventListener('resize', updateBar);

    function showIcon(src) {
        $('iconPreviewImg').src = src;
        $('iconPreview').hidden = false;
        $('iconUpload').hidden = true;
    }
    function removeIcon() {
        $('iconPreview').hidden = true;
        $('iconUpload').hidden = false;
        $('iconPreviewImg').removeAttribute('src');
        iconInput.value = '';
    }
    iconInput.addEventListener('change', function () {
        var f = this.files && this.files[0];
        if (!f) return;
        var r = new FileReader();
        r.onload = function (e) { showIcon(e.target.result); };
        r.readAsDataURL(f);
    });

    function clearInvalid() {
        form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
    }

    function openModal() {
        modal.classList.add('is-open');
        lockPage();
        requestAnimationFrame(function () {
            updateBar();
            revealActive(false);
        });
    }
    function closeModal() {
        modal.classList.remove('is-open');
        lockPage();
    }

    function openCreate() {
        $('modalTitle').textContent = T.create;
        $('submitText').textContent = T.create;
        $('methodField').innerHTML = '';
        form.action = STORE_URL;
        form.reset();
        clearInvalid();
        $('isActive').checked = true;
        removeIcon();
        setColor(DEFAULT_COLOR);
        switchLocale(BASE, false);
        openModal();
    }

    function openEdit(tag) {
        $('modalTitle').textContent = T.edit;
        $('submitText').textContent = T.update;
        $('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        form.action = STORE_URL.replace(/\/+$/, '') + '/' + tag.id;
        form.reset();
        clearInvalid();

        $('isActive').checked = !!tag.is_active;
        if (tag.icon_url) showIcon(tag.icon_url); else removeIcon();

        LOCALES.forEach(function (locale) {
            var input = form.querySelector('input[name="translations[' + locale + '][name]"]');
            if (!input) return;
            var tr = (tag.translations || []).find(function (t) { return t.locale === locale; });
            input.value = tr && tr.name ? tr.name : '';
        });

        setColor(tag.color || DEFAULT_COLOR);
        switchLocale(BASE, false);
        openModal();
    }

    var confirmEl = $('lbtConfirm');
    var pendingForm = null;
    function openConfirm(f) {
        pendingForm = f;
        $('lbtConfirmMsg').textContent = f.getAttribute('data-confirm') || '';
        confirmEl.classList.add('is-open');
        lockPage();
    }
    function closeConfirm() {
        pendingForm = null;
        confirmEl.classList.remove('is-open');
        lockPage();
    }

    root.addEventListener('click', function (e) {
        var t = e.target;

        if (t.closest('[data-open-create]')) return openCreate();

        var edit = t.closest('[data-edit]');
        if (edit) return openEdit(JSON.parse(edit.getAttribute('data-tag')));

        if (t.closest('[data-close]')) return closeModal();
        if (t === modal) return closeModal();

        var tab = t.closest('.lbt-lang-btn');
        if (tab) {
            if (drag.moved) { drag.moved = false; return; }
            return switchLocale(tab.dataset.locale, true);
        }

        var sw = t.closest('.lbt-sw');
        if (sw) return setColor(sw.dataset.color);

        if (t.closest('[data-pick-icon]')) return iconInput.click();
        if (t.closest('[data-remove-icon]')) return removeIcon();

        if (t.closest('[data-confirm-cancel]') || t === confirmEl) return closeConfirm();
        if (t.closest('[data-confirm-ok]') && pendingForm) {
            var f = pendingForm;
            closeConfirm();
            f.submit();
        }
    });

    root.addEventListener('submit', function (e) {
        var f = e.target.closest('form[data-confirm]');
        if (f) { e.preventDefault(); openConfirm(f); }
    });

    form.addEventListener('submit', function (e) {
        var base = form.querySelector('input[name="translations[' + BASE + '][name]"]');
        if (base && !base.value.trim()) {
            e.preventDefault();
            switchLocale(BASE, true);
            base.classList.add('is-invalid');
            base.focus();
        }
    });

    form.addEventListener('input', function (e) {
        if (e.target.classList && e.target.classList.contains('is-invalid')) e.target.classList.remove('is-invalid');
        if (e.target.matches('[data-name-input]')) updatePreview();
    });
    picker.addEventListener('input', function () { setColor(picker.value); });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (confirmEl.classList.contains('is-open')) closeConfirm();
        else closeModal();
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 1024 && !modal.classList.contains('is-open') && !confirmEl.classList.contains('is-open')) {
            document.documentElement.classList.remove('lbt-lock');
        }
    });

    setColor(DEFAULT_COLOR);
    updateBar();
})();
</script>
@endsection